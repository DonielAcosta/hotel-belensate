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

	function Smov(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_id('525',1);
		$this->genesal=true;
		//$this->db2 = $this->load->database('picasnte', TRUE);
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'525','titulo'=>'Movimiento de Clientes','mensaje'=>'Movimiento de Clientes','panel'=>'CLIENTES','ejecutar'=>'finanzas/smov','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>1100,'alto'=>600));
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

		$readyLayout = $grid->readyLayout2( 212, 140, $param['grids'][0]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'bimpri',    'img'=>'assets/default/images/print.png', 'alt' => 'Formato PDF',     'label'=>'Imprimir Doc.'  ));
		$grid->wbotonadd(array('id'=>'prinlote',   'img'=>'assets/default/images/print.png',   'alt' => 'Imprimir Lote',           'label'=>'Imprimir Lote'));

		if($this->datasis->sidapuede('SMOV','INCLUIR%')){
			$grid->wbotonadd(array('id'=>'cobro' ,    'img'=>'images/dinero.png', 'alt' => 'Cobro a cliente', 'label'=>'Cobro a Cliente'));

			//Separa boton de cobranza de N.E.
			if($this->datasis->traevalor('RM','(S/N)')=='S'){
				$smovnean=$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');
				if($smovnean=='S')$grid->wbotonadd(array('id'=>'cobrone' ,  'img'=>'images/snte.png',   'alt' => 'Cobro de N.E.',   'label'=>'Cobro de N.E.'));

				$grid->wbotonadd(array('id'=>'fajuste',   'img'=>'images/repara.png',    'alt' => 'Nota de Ajuste',  'label'=>'Nota de Ajuste' ));
				$picapuede = $this->datasis->sidapuede('SMOVOTR','SMOVPICADA%');
				if($picapuede){
					$grid->wbotonadd(array('id'=>'fpicada', 'img'=>'images/RedoGreen.png', 'alt' => 'Exportar NE', 'label'=>'Exportar NE' ));
				}
			}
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
	//
	function bodyscript($grid0){

		$bodyscript  = '<script type="text/javascript">';

		/*
		$bodyscript .= '
		$("#fpicada").hide();
		';
		*/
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

		//Para cobro de N.E.
		$bodyscript .= '
		function selscli() {
			$.post("'.site_url($this->url.'selscline/').'/"+id,
				function(data){
					$("#fscliselne").html(data);
					$("#fscliselne").dialog( "open" );
				}
			);
		};';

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
		// Imprimir lote
		$bodyscript .= '
			$("#prinlote").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					btns = { "PDF": "S","Texto":"N"};
					$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
						buttons: btns,
						submit: function(e,v,m,f){
							if(v=="S"){
								window.open(\''.site_url($this->url.'smovprintl').'/\'+id+\'/\'+v, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
							}else{
								window.open(\''.site_url($this->url.'smovprintl').'/\'+id+\'/\'+v, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
							}
						}
					})
				} else { $.prompt("<h1>Por favor Seleccione un Movimiento</h1>");}
			});';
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

		//$mfecha = $this->datasis->dameval('SELECT MIN(fecha) FROM smov WHERE fecha IS NOT NULL');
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

		// Cambia cliente de factura pendiente a credito
		$bodyscript .= '
		$("#fajuste").click( function(){
			var id = $("newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				var ret = $("newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Generar Ajuste:</h1><br/><center><table><tr><td>Cliente:</td><td><div id=\'tono\'><input type=\'text\' name=\'mcliente\' value=\'\' id=\'mcliente\' class=\'input\' size=\'20\' autocomplete=\'off\' /></td></tr><tr><td>Nombre: </td><td><div id=\'mnombrec\'></div></td></tr><tr><td>Tipo:</td><td><select id=\'mtipo\' name=\'mtipo\'><option value=\'FC\'>Factura</option><option value=\'NC\'>Nota de Cr&eacute;dito</option><option value=\'ND\'>Nota de D&eacute;bito</option></select></td></tr><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.dbdate_to_human($mfecha).'\' size=\'10\' /></td></tr><tr><td>Monto:</td><td><input class=\'inputnum\' type=\'text\' id=\'mmonto\' name=\'mmonto\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr> <tr><td>IVA:</td><td><input class=\'inputnum\' type=\'text\' id=\'miva\' name=\'miva\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr> <tr><td>Numero:</td><td><input class=\'inputnum\' type=\'text\' id=\'mnumero\' name=\'mnumero\' value=\'\' size=\'12\' autocomplete=\'off\' /></td></tr></table></center>",{
					buttons: { Aplicar: true, Cancelar: false },
					position: { width: 450, arrow: \'lm\' },
					submit: function(e,v,m,f){
						if (v) {
							$.post(\''.site_url($this->url.'fajuste').'\', { cliente:f.mcliente, fecha:f.mfecha, monto:f.mmonto, iva:f.miva, abonado:0, tipo_doc:f.mtipo, numero:f.mnumero }).done(function(data){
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
							data: {"q":req.term},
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
				autoOpen: false, height: 600, width: 1100, modal: true,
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

		//Picada
		$bodyscript .= '
			$("#fpicada").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					$.prompt("<h1>Exportar Nota de Entrega</h1>Numero: <b>"+ret.num_ref+"</b><br>Fecha: <b>"+ret.fecha+"</b> <br>Cliente: <b>"+ret.cod_cli+"</b> <br>MontoBs: <b>"+ret.monto+"</b> <br>Monto$: <b>"+ret.montod+"</b> <br>Clave: <b><input class=\'inputnum\' type=\'password\' id=\'mclave\' name=\'mclave\' value=\'\' maxlengh=\'10\' size=\'15\' autocomplete=\'off\'></b>" ,{
					buttons: { Exportar: 1, Salir: 0},
						submit: function(e,v,m,f){
							if( v == 1 && f.mclave!=""){
								$.post("'.site_url($this->url.'exportane').'/"+id+"/"+f.mclave, function(data){
									alert("Resultado: "+data);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								});
							}else{
								alert("Debe introducir la clave de autorizacion");
							}
						}
					});
				} else {
					$.prompt("<h1>Por favor Seleccione una Nota de Entrega</h1>");
				}
			});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}
	//Impresion Abonos Lote
	function smovprintl($id){
		$dbid = $this->db->escape($id);
		$mSQL = "SELECT num_ref FROM smov WHERE id=${dbid}";
		$lote = $this->datasis->dameval($mSQL);
		if($lote==0 || $lote==''){
			echo 'El documento no contiene lote';
		}else{
			redirect('formatos/descargar/SMOVLOTE/'.$lote);
		}
	}
	//******************************************************************
	//Exportar NE
	//
	function exportane($id,$clave){
		$dbid = $this->db->escape($id);

		//Validacion de clave
		if(empty($clave)){
			echo 'No introdujo la clave de autorizacion';
			return false;
		}else{
			$clavepica = $this->datasis->traevalor('SNTEPICA','Para picada de N.E.');
			if($clave!=$clavepica){
				echo 'Clave invalida';
				return false;
			}
		}

		//Valida que ya no exista en el paralelo
		$dbnumref = $this->db->escape($this->datasis->dameval('SELECT num_ref FROM smov WHERE id='.$dbid));
		$mSQL     = $this->db2->query('SELECT COUNT(*) cuenta FROM smov WHERE numorigen='.$dbnumref);
		foreach($mSQL->result() as $fila){
			$existe = $fila->cuenta;
		}
		if($existe>0){
			echo 'Ya existe la nota en el sistema paralelo, favor pida soporte';
			return false;
		}

		$dbabonos    = $this->datasis->dameval('SELECT abonos FROM smov WHERE id='.$dbid);
		$countmone   = $this->datasis->dameval('SELECT COUNT(*) FROM mone WHERE funcional = "S"');
		if($countmone!=1){
			echo 'Problemas con la moneda funcional, solicite soporte';
		}else{
			$dbfuncional = $this->datasis->dameval('SELECT moneda FROM mone WHERE funcional="S"');
			if($dbabonos>0){
				echo 'La NE tiene abonos, no puede ser exportada';
			}else{
				//Verifica la conexion con BD destino
				if(!$this->db2){
					echo 'Problemas al conectar con la BD destino, por favor contacte a soporte';
				}else{
					//Valida que existan las tablas en BD destino
					if(!$this->db2->table_exists('smov')){
						echo 'Por favor verifique que exista la tabla "smov" en la BD destino, contacte a soporte';
					}else{
						if(!$this->db2->table_exists('sfac')){
							echo 'Por favor verifique que exista la tabla "sfac" en la BD destino, contacte a soporte';
						}else{
							if(!$this->db2->table_exists('sitems')){
								echo 'Por favor verifique que exista la tabla "sitems" en la BD destino, contacte a soporte';
							}else{
								if(!$this->db2->table_exists('nsfac')){
									echo 'Por favor verifique que exista la tabla "nsfac" en la BD destino, contacte a soporte';
								}else{
									if(!$this->db2->table_exists('ntransa')){
										echo 'Por favor verifique que exista la tabla "ntransa" en la BD destino, contacte a soporte';
									}else{
										//Obtiene ultimos numeradores
										$mSQL = 'SELECT numero FROM ntransa ORDER BY numero DESC LIMIT 1';
										$sql  = $this->db2->query($mSQL);
										foreach($sql->result() as $row){
											$dbntransac = $row->numero;
										}
										$mSQL = 'SELECT numero FROM nsfac ORDER BY numero DESC LIMIT 1';
										$sql  = $this->db2->query($mSQL);
										foreach($sql->result() as $row){
											$dbnsfac = $row->numero;
										}
										//Arma la data del encabezado a insertar a partir de la NE seleccionada
										$mSQL     = 'SELECT * FROM snte WHERE numero='.$dbnumref;
										$rowsnte  = $this->datasis->damerow($mSQL);

										$data = array();
										$data['tipo_doc']    = 'F';
										$data['numero']      = str_pad($dbnsfac+1, 8, "0", STR_PAD_LEFT);
										$data['fecha']       = $rowsnte['fecha'];
										$data['vd']          = $rowsnte['vende'];
										$data['cod_cli']     = $rowsnte['cod_cli'];
										$dbcodcli = $this->db->escape($rowsnte['cod_cli']);
										$data['rifci']       = $this->datasis->dameval('SELECT rifci FROM scli WHERE cliente='.$dbcodcli);
										$data['almacen']     = $rowsnte['almacen'];
										$data['nombre']      = $rowsnte['nombre'];
										$data['direc']       = $rowsnte['dir_cli'];
										$data['dire1']       = $rowsnte['dir_cl1'];
										if($dbfuncional=='VES'){
											$data['totals']      = $rowsnte['stotal'];
											$data['iva']         = $rowsnte['impuesto'];
											$data['totalg']      = $rowsnte['gtotal'];
										}else{
											$data['totals']      = round($rowsnte['stotal']/$rowsnte['dolarcambio'],2);
											$data['iva']         = round($rowsnte['impuesto']/$rowsnte['dolarcambio'],2);
											$data['totalg']      = round($rowsnte['gtotal']/$rowsnte['dolarcambio'],2);
										}

										$data['cajero']      = $rowsnte['cajero'];
										$data['peso']        = $rowsnte['peso'];
										$data['estampa']     = $rowsnte['estampa'];
										$data['usuario']     = $rowsnte['usuario'];
										$data['hora']        = $rowsnte['hora'];
										$data['transac']     = str_pad($dbntransac+1, 8, "0", STR_PAD_LEFT);
										$data['dolarcambio'] = $rowsnte['dolarcambio'];
										$data['docorigen']   = 'NE';
										$data['numorigen']   = $rowsnte['numero'];
										$data['usuariopica'] = $this->session->userdata('usuario');

										//Inserta la data en sfac de la BD destino
										$this->db2->insert('sfac', $data);

										//Arma la data para el detalle en sitems de la BD destino
										$mSQL      = 'SELECT * FROM itsnte WHERE numero='.$dbnumref;
										$rowitsnte = $this->db->query($mSQL);

										foreach($rowitsnte->result() as $row){
											$data = array();
											$data['tipoa']       = 'F';
											$data['numa']        = str_pad($dbnsfac+1, 8, "0", STR_PAD_LEFT);
											$data['codigoa']     = $row->codigo;
											$data['desca']       = $row->desca;
											$data['cana']        = $row->cana;
											if($dbfuncional=='VES'){
												$data['preca'] = $row->precio;
												$data['tota']  = $row->importe;
												$data['costo'] = $row->ultimo;
												$data['ultimo']= $row->ultimo;
											}else{
												$data['preca'] = round($row->precio/$row->dolarcambio,2);
												$data['tota']  = round($row->importe/$row->dolarcambio,2);
												$data['costo'] = round($row->ultimo/$row->dolarcambio,2);
												$data['ultimo']= round($row->ultimo/$row->dolarcambio,2);
											}
											$data['iva']         = $row->iva;
											$data['fecha']       = $rowsnte['fecha'];
											$data['vendedor']    = $rowsnte['vende'];
											$data['usuario']     = $rowsnte['usuario'];
											$data['estampa']     = $rowsnte['estampa'];
											$data['hora']        = $rowsnte['hora'];
											$data['transac']     = str_pad($dbntransac+1, 8, "0", STR_PAD_LEFT);
											$data['despacha']    = 'N';
											$dbcodigo  = $row->codigo;
											$dbprecio4 = $this->datasis->dameval("SELECT precio4 FROM sinv WHERE codigo='$dbcodigo'");
											$data['precio4']     = $dbprecio4;
											$data['dolarcambio'] = $row->dolarcambio;
											$dbnumero  = str_pad($dbnsfac+1, 8, "0", STR_PAD_LEFT);
											$buscaid   = $this->db2->query("SELECT id FROM sfac WHERE numero='$dbnumero'");
											foreach($buscaid->result() as $rowid){
												$dbidsfac = $rowid->id;
											}
											$data['id_sfac']     = $dbidsfac;
											$data['docorigen']   = 'NE';
											$data['numorigen']   = $rowsnte['numero'];
											$data['usuariopica'] = $this->session->userdata('usuario');

											//Inserta la data en sitems de la BD destino
											$this->db2->insert('sitems', $data);
										}

										//Arma data para smov en la BD destino
										$rowsmov = $this->datasis->damerow('SELECT * FROM smov WHERE id='.$dbid);

										$data = array();
										$data['cod_cli']     = $rowsmov['cod_cli'];
										$data['nombre']      = $rowsmov['nombre'];
										$data['dire1']       = $rowsmov['dire1'];
										$data['dire2']       = $rowsmov['dire2'];
										$data['tipo_doc']    = 'FC';
										$data['numero']      = str_pad($dbnsfac+1, 8, "0", STR_PAD_LEFT);
										$data['fecha']       = $rowsmov['fecha'];
										if($dbfuncional=='VES'){
											$data['monto']       = $rowsmov['monto'];
											$data['impuesto']    = $rowsmov['impuesto'];
											$data['abonos']      = $rowsmov['abonos'];
											$data['reteiva']     = $rowsmov['reteiva'];
											$data['montasa']     = $rowsmov['montasa'];
											$data['monredu']     = $rowsmov['monredu'];
											$data['monadic']     = $rowsmov['monadic'];
											$data['tasa']        = $rowsmov['tasa'];
											$data['reducida']    = $rowsmov['reducida'];
											$data['sobretasa']   = $rowsmov['sobretasa'];
											$data['exento']      = $rowsmov['exento'];
											$data['reduiva']     = $rowsmov['reduiva'];
											$data['rebamonto']   = $rowsmov['rebamonto'];
										}else{
											$data['monto']       = round($rowsmov['monto']/$rowsmov['dolarcambio'],2);
											$data['impuesto']    = round($rowsmov['impuesto']/$rowsmov['dolarcambio'],2);
											$data['abonos']      = round($rowsmov['abonos']/$rowsmov['dolarcambio'],2);
											$data['reteiva']     = round($rowsmov['reteiva']/$rowsmov['dolarcambio'],2);
											$data['montasa']     = round($rowsmov['montasa']/$rowsmov['dolarcambio'],2);
											$data['monredu']     = round($rowsmov['monredu']/$rowsmov['dolarcambio'],2);
											$data['monadic']     = round($rowsmov['monadic']/$rowsmov['dolarcambio'],2);
											$data['tasa']        = round($rowsmov['tasa']/$rowsmov['dolarcambio'],2);
											$data['reducida']    = round($rowsmov['reducida']/$rowsmov['dolarcambio'],2);
											$data['sobretasa']   = round($rowsmov['sobretasa']/$rowsmov['dolarcambio'],2);
											$data['exento']      = round($rowsmov['exento']/$rowsmov['dolarcambio'],2);
											$data['reduiva']     = round($rowsmov['reduiva']/$rowsmov['dolarcambio'],2);
											$data['rebamonto']   = round($rowsmov['rebamonto']/$rowsmov['dolarcambio'],2);
										}

										$data['vence']       = $rowsmov['vence'];
										$data['tipo_ref']    = '';
										$data['num_ref']     = $rowsmov['num_ref'];
										$data['observa1']    = $rowsmov['observa1'];
										$data['observa2']    = $rowsmov['observa2'];
										$data['servicio']    = $rowsmov['servicio'];
										$data['banco']       = $rowsmov['banco'];
										$data['tipo_op']     = $rowsmov['tipo_op'];
										$data['fecha_op']    = $rowsmov['fecha_op'];
										$data['num_op']      = $rowsmov['num_op'];
										$data['ppago']       = $rowsmov['ppago'];
										$data['reten']       = $rowsmov['reten'];
										$data['codigo']      = $rowsmov['codigo'];
										$data['descrip']     = $rowsmov['descrip'];
										$data['control']     = $rowsmov['control'];
										$data['usuario']     = $rowsmov['usuario'];
										$data['estampa']     = $rowsmov['estampa'];
										$data['hora']        = $rowsmov['hora'];
										$data['transac']     = str_pad($dbntransac+1, 8, "0", STR_PAD_LEFT);
										$data['origen']      = $rowsmov['origen'];
										$data['cambio']      = $rowsmov['cambio'];
										$data['mora']        = $rowsmov['mora'];
										$data['vendedor']    = $rowsmov['vendedor'];
										$data['nfiscal']     = $rowsmov['nfiscal'];
										$data['fecdoc']      = $rowsmov['fecdoc'];
										$data['nroriva']     = $rowsmov['nroriva'];
										$data['sclisucu']    = $rowsmov['sclisucu'];
										$data['emiriva']     = $rowsmov['emiriva'];
										$data['codcp']       = $rowsmov['codcp'];
										$data['depto']       = $rowsmov['depto'];
										$data['sucursal']    = $rowsmov['sucursal'];
										$data['maqfiscal']   = $rowsmov['maqfiscal'];
										$data['ningreso']    = $rowsmov['ningreso'];
										$data['ncredito']    = $rowsmov['ncredito'];
										$data['nroex']       = $rowsmov['nroex'];
										$data['nromanual']   = $rowsmov['nromanual'];
										$data['moneref']     = $rowsmov['moneref'];
										$data['dolar']       = $rowsmov['dolar'];
										$data['dolarcambio'] = $rowsmov['dolarcambio'];
										$data['docorigen']   = 'NE';
										$data['numorigen']   = $rowsnte['numero'];
										$data['usuariopica'] = $this->session->userdata('usuario');

										//Inserta la data en sitems de la BD destino
										$this->db2->insert('smov', $data);

										//Aumenta numeradores en BD destino
										$data = array();
										$data['usuario'] = $rowsmov['usuario'];
										$this->db2->insert('nsfac', $data);

										$data = array();
										$data['usuario'] = $rowsmov['usuario'];
										$this->db2->insert('ntransa', $data);

										//Se asegura que todo esta bien antes de eliminar del real
										$mSQL = 'SELECT COUNT(*) AS existe FROM sfac WHERE numorigen='.$dbnumref;
										$sql  = $this->db2->query($mSQL);
										foreach($sql->result() as $rows){
											$checksfac = $rows->existe;
										}
										$mSQL = 'SELECT COUNT(*) AS existe FROM sitems WHERE numorigen='.$dbnumref;
										$sql  = $this->db2->query($mSQL);
										foreach($sql->result() as $rows){
											$checksitems = $rows->existe;
										}
										$mSQL = 'SELECT COUNT(*) AS existe FROM smov WHERE numorigen='.$dbnumref;
										$sql  = $this->db2->query($mSQL);
										foreach($sql->result() as $rows){
											$checksmov = $rows->existe;
										}

										if($checksfac==0 || $checksitems==0 || $checksmov==0){
											echo 'Ocurrio un problema con la exportacion, solicite soporte';
										}else{
											//Borra de smov la NE en el real
											$mSQL = 'DELETE FROM smov WHERE id='.$dbid;
											$this->db->query($mSQL);
											echo 'Listo!!!';
										}
									}
								}
							}
						}
					}
				}
			}
		}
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

		//Coloca orden en al grid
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
				var ret = $(gridId1).jqGrid(\'getRowData\',id);
				if(ret.tipo_ref=="NE"){
					$("#fpicada").show();
				}else{
					$("#fpicada").hide();
				}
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
		$cambio     = $do->get('cambio');
		$fechadoc	= $do->get('fecha');
		$fechadp	= $do->get('fechadp');
		$num_op		= $do->get('num_op');
		$laplica    = array();
		$afecta     = '';

		$dbtransac  = $this->db->escape($transac);
		$dbtipo_doc = $this->db->escape($tipo_doc);
		$dbnumero   = $this->db->escape($numero);

		//Para fecha anterios con dff
		$hayan 	= 0;
		$fechaa	= 'N';
		$tranacn= '';
		$mSQL 	= "SELECT COUNT(*) FROM smov WHERE numero LIKE '%A%' AND transac = ${dbtransac} AND tipo_doc = 'ND' AND codigo = 'DFCPF'";
		$hayan	= floatval($this->datasis->dameval($mSQL));
		if($hayan > 0){
			$fechaa = 'S';
			$tranacn= $this->datasis->dameval("SELECT num_op FROM smov WHERE numero LIKE '%A%' AND transac = ${dbtransac} AND tipo_doc = 'ND' AND codigo = 'DFCPF'");
		}

		//Coloca los tipos como van orginalmente
		$smovan = $this->datasis->traevalor('SMOVAN','(S/N)Incluye AN en cobranza');
		if($smovan=='S'){
			$mSQL = "SELECT tipo_doc,numero,numccli,tipoccli,monto,abono,cod_cli,fecha FROM itccli WHERE transac=${dbtransac}";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $row){
				$tipoccli = $row->tipoccli;
				$tipo_doc = $row->tipo_doc;
				if($tipoccli=='AN' && $tipo_doc=='FC'){
					$mSQL = "UPDATE itccli SET tipoccli = 'AB', tipo_doc = 'AN', numero = numccli WHERE tipoccli = 'AN' AND transac=${dbtransac}";
					$this->db->query($mSQL);
				}
				if($tipoccli=='NC' && $tipo_doc=='FC'){
					$mSQL = "UPDATE itccli SET tipoccli = 'AB', tipo_doc = 'NC' WHERE tipoccli = 'NC' AND transac=${dbtransac}";
					$this->db->query($mSQL);
				}
			}
		}

		//Deshace las aplicaciones del efecto a eliminar
		$mSQL = "SELECT tipo_doc,numero,numccli,tipoccli,monto,ppago,abono,abonod,cod_cli,fecha FROM itccli WHERE transac=${dbtransac}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$it_tipo_doc= $this->db->escape($row->tipo_doc);
			$it_cod_cli = $this->db->escape($row->cod_cli);
			$it_numero  = $this->db->escape($row->numero);
			$it_fecha   = $this->db->escape($row->fecha);
			$it_ppago   = floatval($row->ppago);
			$it_abono   = floatval($row->abono);
			$it_abonod  = floatval($row->abonod);
			$laplica[]  = $row->tipo_doc.$row->numero.'/'.$it_abono;

			$smovf = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
			if($smovf!='S'){
				$mSQL="UPDATE smov SET abonos=abonos-(${it_abono}) WHERE tipo_doc=${it_tipo_doc} AND numero=${it_numero} AND cod_cli=${it_cod_cli}";
				$ban=$this->db->simple_query($mSQL);
				$mSQL="UPDATE smov SET abonosd=abonosd-(${it_abonod}) WHERE tipo_doc=${it_tipo_doc} AND numero=${it_numero} AND cod_cli=${it_cod_cli}";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'smov'); }
				if(empty($afecta)) $afecta = $it_numero;
			}else{
				//if($row->tipoccli!='NC'){
					$mSQL="UPDATE smov SET abonos=abonos-(${it_abono}) WHERE tipo_doc=${it_tipo_doc} AND numero=${it_numero} AND cod_cli=${it_cod_cli}";
					$ban=$this->db->simple_query($mSQL);
					$mSQL="UPDATE smov SET abonosd=abonosd-(${it_abono}) WHERE tipo_doc=${it_tipo_doc} AND numero=${it_numero} AND cod_cli=${it_cod_cli}";
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'smov'); }
					if(empty($afecta)) $afecta = $it_numero;
				//}
			}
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

		$smovf = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
		if($smovf=='S'){
			//Resta reparto
			$sql = $this->db->query("SELECT numero FROM itccli WHERE transac=${dbtransac} AND tipo_doc='GI' AND tipoccli='AB'");
			if($sql->num_rows()>0){
				foreach($sql->result() as $row){
					$giro = trim($row->numero);
					$this->db->set('reparto', 'reparto-1', FALSE);
					$this->db->where('numero', $giro);
					$this->db->where('tipo_doc', 'GI');
					$this->db->update('smov');
				}
			}
		}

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

		if($tipo_doc=='AB' && $cambio>0){
			$mSQL="DELETE FROM otin WHERE tipo_doc='ND' AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'smov'); }

			$mSQL="DELETE FROM itotin WHERE tipo_doc='ND' AND transac=${dbtransac}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'smov'); }
		}

		//Elimina igtfp
		$mSQL = 'UPDATE pigtf SET tipo_doc = "XX" WHERE transac = '.$this->db->escape($transac);
		$this->db->query($mSQL);

		//Para financiadora
		$smovf = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
		if($smovf=='S'){
			$this->db->query("DELETE FROM otin   WHERE transac=${dbtransac}");
			$this->db->query("DELETE FROM itotin WHERE transac=${dbtransac}");
		}

		//Boraa documentos realacionados con fecha anterior
		if($fechaa == 'S'){
			$this->db->where('transac', $tranacn);
			$this->db->delete('smov');

			$this->db->where('transac', $tranacn);
			$this->db->delete('otin');

			$this->db->where('transac', $tranacn);
			$this->db->delete('itotin');
		}

		$lista   = implode(', ',$laplica);
		$mmonto  = $do->get('monto');
		$primary = implode(',',$do->pk);
		logusu('smov',"Cobro a cliente ${tipo_doc} ${numero} ELIMINADO, Cliente: ${cod_cli}, Monto: ${mmonto}, Transac: ${transac}, Aplicaciones: ${lista}, Transacan: ${tranacn}");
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
		//$form->saldo  = new freeField('Monto de la deuda','saldo','<b style="font-size:2em" id=\'saldo_val\'></b>');
		$form->saldo  = new freeField('Monto de la deuda','saldo','<b style="font-size:2em;cursor: pointer;" id=\'saldo_val\' onclick=\'verdivisas($("#cod_cli").val())\'></b>');
		$form->container = new containerField('info','<div style="text-align:center" id="info"></div>');
		$form->divisas  = new containerField('divisas','<table id="dialog3"> </table>');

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

		$form->haber  = new freeField('Monto aplicable','aplsando','<b style="font-size:1em;color:#04B404;" id=\'haber_val\'></b>');
		//$form->saldo  = new freeField('Monto de la deuda','saldo','<b style="font-size:2em" id=\'saldo_val\'></b>');
		$form->saldo  = new freeField('Monto de la deuda','saldo','<b style="font-size:2em;cursor: pointer;" id=\'saldo_val\' onclick=\'verdivisas($("#cod_cli").val())\'></b>');
		$form->container = new containerField('info','<div style="text-align:center" id="info"></div>');
		$form->divisas  = new containerField('divisas','<table id="dialog2"> </table>');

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
			//Se agrega la excepcion de N.E.
			$smovnean=$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');
			if($smovnean=='S')$this->db->where('a.tipo_ref !=', 'NE');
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
	//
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
	// Movimiento de Ajuste
	//
	function fajuste(){
		$this->load->library('validation');

		$rt=array('status'=>'B','msj'=>'');

		$cliente   = $this->input->post('cliente');
		$tipo_doc  = $this->input->post('tipo_doc');
		$monto     = floatval($this->input->post('monto'));
		$iva       = floatval($this->input->post('iva'));
		$numero    = $this->input->post('numero');
		$abonado   = floatval($this->input->post('abonado'));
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
		if($tipo_doc!='FC')$numero   = 'A'.$this->datasis->fprox_numero('najuste',-1);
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
		$id_scli=intval($id_scli);
		$smovf = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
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

		//Tasa Dolar
		$edit->tasaaplica = new inputField('Tasa USD','tasaaplica');
		$edit->tasaaplica->rule = 'required';
		$edit->tasaaplica->style= 'width:90%;text-align:right;font-weight:bold;color:#000000;background-color:#DBEBFA;border-width: 1px;border-style: rige;';
		$edit->tasaaplica->insertValue=number_format($this->datasis->tasadolar(), 5, '.', '');
		$edit->tasaaplica->size = 15;
		$edit->tasaaplica->maxlength = 28;

		//Tasa Euro
		$edit->tasaaplicae = new inputField('Tasa EUR','tasaaplicae');
		$edit->tasaaplicae->rule = 'required';
		$edit->tasaaplicae->style= 'width:90%;text-align:right;font-weight:bold;color:#000000;background-color:#DBEBFA;border-width: 1px;border-style: rige;';
		$edit->tasaaplicae->insertValue=number_format($this->datasis->tasaeuro(), 5, '.', '');
		$edit->tasaaplicae->size = 15;
		$edit->tasaaplicae->maxlength = 28;

		//Tasa Pesos
		$edit->tasaaplicap = new inputField('Tasa COP','tasaaplicap');
		$edit->tasaaplicap->rule = 'required';
		$edit->tasaaplicap->style= 'width:90%;text-align:right;font-weight:bold;color:#000000;background-color:#DBEBFA;border-width: 1px;border-style: rige;';
		$edit->tasaaplicap->insertValue=number_format($this->datasis->tasapeso(), 6, '.', '');
		$edit->tasaaplicap->size = 15;
		$edit->tasaaplicap->maxlength = 28;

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
		$edit->vendedor->option('OMEGA','OMEGA DIAZ');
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
		$edit->fecdoc->maxlength =8;
		$edit->fecdoc->insertValue=date('Y-m-d');
		$edit->fecdoc->calendar = false;
		$edit->fecdoc->rule ='chfecha|chfechafut|required|callback_chcierre';
		$edit->fecdoc->onchange = 'fechadocu();';

		$edit->monto = new inputField('Total A Pagar Bs','monto');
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

		$edit->nroex = new inputField('Ref. Externa','nroex');
		$edit->nroex->rule='max_length[15]';
		$edit->nroex->size =15;
		$edit->nroex->maxlength =15;

		$edit->asumido = new checkboxField('IGTF Asumido', 'asumido', 'S','N');
		$edit->asumido->insertValue='N';
		$edit->asumido->rule='enum[S,N]';
		$edit->asumido->onchange = "igtfasumido();";
		//$edit->asumido->onchange = "doalert2('a');";

		$edit->fechadp = new DateonlyField('Fecha Del Pago', 'fechadp','d/m/Y');
		$edit->fechadp->insertValue = date('Y-m-d');
		$edit->fechadp->rule = 'required';
		$edit->fechadp->mode = 'autohide';
		$edit->fechadp->calendar = false;
		$edit->fechadp->size = 10;
		$edit->fechadp->onchange = 'fechapago();';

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
		$edit->moneref->option('','Seleccionar Moneda Ref.');
		$edit->moneref->options('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d FROM mone WHERE activo=\'S\' AND omision=\'N\' ORDER BY descrip');
		$edit->moneref->style='width:280px;background-color:#D5F5E3;';
		$edit->moneref->onchange='chmoneref()';
		$edit->moneref->insertValue = 'USD';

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

		//Fin de los campos a usar en las NC


		//inicio detalle itccli
		$smovan=$this->datasis->traevalor('SMOVAN','(S/N)Incluye AN en cobranza');
		if($smovan=='N'){
		//Sin AN
			$i=0;
			$arr_ivas=$arr_parr=array();
			$edit->detail_expand_except('itccli');
			$sel=array('a.vence AS fechav','DATE_FORMAT(a.vence, "%d/%m/%Y") vence','a.ppago','a.tipo_doc','a.numero','a.fecha','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(c.nfiscal,a.nfiscal) AS nfiscal','c.manual','a.reteiva','c.id AS sfacid','c.nromanual','a.montod','a.dolarcambio','a.tipo_ref');
			
			// Si $smovf == 'S', agregamos la placa mediante una subconsulta limpia en el SELECT
			if($smovf == 'S') {
			    //$sel[] = '(SELECT placa FROM fpcm WHERE factura = RIGHT(a.observa1, 8) LIMIT 1) AS placa';
				$sel[] = '(SELECT placa FROM fpcm WHERE factura = RIGHT(a.observa1, 8) OR (a.tipo_doc = \'FC\' AND factura = a.numero) LIMIT 1) AS placa';
			}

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
				//Se agrega la excepcion de N.E.
				$smovnean=$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');
				if($smovnean=='S')$this->db->where('a.tipo_ref !=','NE');
			}

			if($smovf != 'S'){
				$this->db->order_by('a.fecha');
			}else{
				$this->db->order_by('a.vence','ASC');
			}

			$query = $this->db->get();
		}

		if($smovan=='S'){
			//Con AN
				$i=0;
				$arr_ivas=$arr_parr=array();
				$edit->detail_expand_except('itccli');
				$sel=array('a.vence AS fechav','DATE_FORMAT(a.vence, "%d/%m/%Y") vence','a.ppago','a.tipo_doc','a.numero','a.fecha','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(c.nfiscal,a.nfiscal) AS nfiscal','c.manual','a.reteiva','c.id AS sfacid','c.nromanual','a.montod','a.dolarcambio','a.tipo_ref');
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
					//Se agrega la excepcion de N.E.
					$smovnean=$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');
					if($smovnean=='S')$this->db->where('a.tipo_ref !=','NE');
				}

				$query1 = $this->db->_compile_select();
				$this->db->_reset_select();

				//segundo query
				$sel2=array('a.vence AS fechav','DATE_FORMAT(a.vence, "%d/%m/%Y") vence','a.ppago','a.tipo_doc','a.numero','a.fecha','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(a.nfiscal) AS nfiscal','a.numero','a.reteiva','a.numero','a.numero','a.montod','a.dolarcambio','a.tipo_ref');
				$this->db->select($sel2);
				$this->db->from('smov AS a');
				$this->db->where('a.monto > a.abonos');
				$this->db->where_in('a.tipo_doc',array('AN'));
				$this->db->where('a.cod_cli',$cliente);
				$this->db->not_like('observa1','NDI');
				//$this->db->order_by('fecha');
				$this->db->order_by('a.vence','ASC');

				$query2 = $this->db->_compile_select();
				$this->db->_reset_select();


				$query  = $this->db->query($query1. ' UNION ALL ' .$query2);
			}



		//echo $this->db->last_query();
		foreach($query->result() as $row){
			//En caso de dolarcambio estar en 0 busca tasa
			if($row->dolarcambio==0){
				$dbfecha = $row->fecha;
				$mSQL = "
				SELECT
				ROUND(IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)= '$dbfecha' AND moneda = 'USD' LIMIT 1) IS NULL,
				(SELECT cambio FROM monecam WHERE fecha < '$dbfecha' AND moneda = 'USD' ORDER BY fecha DESC LIMIT 1),
				(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)= '$dbfecha' AND moneda = 'USD' LIMIT 1)),2) AS cambio
				FROM monecam
				LIMIT 1
				";
				$tasadoc = $this->datasis->dameval($mSQL);
				$row->dolarcambio = $tasadoc;
			}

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
			$edit->$obj->maxlength =22;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';

			//$obj='saldo_'.$i;
			//$edit->$obj = new freeField($obj,$obj,nformat($row->saldo));
			//$edit->$obj->ind = $i;

			$obj='saldo_'.$i;
			$edit->$obj = new inputField('Saldo',$obj);
			//$edit->$obj->db_name='monto';
			//$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue=$row->saldo;
			$edit->$obj->maxlength =22;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';

			//Monto$, saldo en $ y dias de vencimiento

			//Dias de vencimiento
			$hoy = date("Y-m-d");
			$diaspost = $this->datasis->traevalor('SMOVDIAS','Numero de dias vencimiento posterior al reparto');
			if(empty($diaspost))$diaspost=0;

			if($row->tipo_doc=='FC' || $row->tipo_doc=='GI'){
				$numerodoc = $row->numero;
				$idreparto = $this->datasis->dameval("SELECT reparto FROM sfac WHERE numero = '$numerodoc'");
				if($idreparto<>0){
					$fentrega = $this->datasis->dameval("SELECT entregado FROM reparto WHERE id = $idreparto");
					if($fentrega > '0000-00-00'){
						$dias = (strtotime($fentrega)-strtotime($hoy))/86400;
						$dias = abs($dias); $dias = floor($dias);
						$diasvence = $dias;
					}else{
						$dias = (strtotime($row->fecha)-strtotime($hoy))/86400;
						$dias = abs($dias); $dias = floor($dias);
						$diasvence = $dias;
					}
				}else{
					$dias = (strtotime($row->fecha)-strtotime($hoy))/86400;
					$dias = abs($dias); $dias = floor($dias);
					$diasvence = $dias;
				}
			}

			if($row->tipo_doc!='FC' && $row->tipo_doc!='GI'){
				$diasvence = 0;
			}
			//Fin dias de vencimiento


			if($row->montod==0){
				$row->montod = $row->monto/$row->dolarcambio;
			}

			//$obj='montod_'.$i;
			//$edit->$obj = new freeField($obj,$obj,nformat($row->montod));
			//$edit->$obj->ind = $i;

			$obj='montoddd_'.$i;
			$edit->$obj = new inputField('Montoo',$obj);
			//$edit->$obj->db_name='monto';
			//$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[18]';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue=$row->montod;
			$edit->$obj->maxlength =28;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';

			if($row->saldo>0 && $row->dolarcambio>0){
				$row->saldod = $row->saldo/$row->dolarcambio;
			}else{
				$row->saldod = 0;
			}

			//$obj='saldod_'.$i;
			//$edit->$obj = new freeField($obj,$obj,nformat($row->saldod));
			//$edit->$obj->ind = $i;

			$obj='saldod_'.$i;
			$edit->$obj = new inputField('Saldo$',$obj);
			//$edit->$obj->db_name='monto';
			//$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[22]';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue=$row->saldod;
			$edit->$obj->maxlength =22;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';

			$obj='vence_'.$i;
			$edit->$obj = new freeField($obj,$obj,$diasvence);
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
			$dbhoy = $this->db->escape(date("Y-m-d"));

			if($smovf=='S'){
				$edit->$obj->onkeyup  = 'repasasaldo(this);';
				$dbtipod= $this->db->escape($row->tipo_doc);
				$dbnrod	= $this->db->escape($row->numero);
				$mSQL 	= "SELECT reparto FROM smov WHERE numero = ${dbnrod} AND tipo_doc = ${dbtipod}";
				$nrepart= floatval($this->datasis->dameval($mSQL));
				if($nrepart==0)$mppago = floatval($row->ppago);
				if($nrepart!=0)$mppago = 0;
				$edit->$obj->onfocus  = 'itsaldo(this,'.round($row->saldo,2).','.round($mppago,2).','.$this->db->escape($row->fechav).','.$dbhoy.');';
			}else{
				$edit->$obj->onfocus  = 'itsaldo(this,'.round($row->saldo,2).','.round($row->ppago,2).','.$this->db->escape($row->fechav).','.$dbhoy.');';
			}

			$mppago=0;
			if($smovf=='S'){
				$obj='fvence_'.$i;
				$edit->$obj = new freeField($obj,$obj,$row->vence);
				$edit->$obj->ind = $i;

				$obj='gtoadmon_'.$i;
				$edit->$obj = new inputField('Gto Admon',$obj);
				$edit->$obj->db_name      = 'gtoadmon';
				$edit->$obj->rel_id       = 'itccli';
				$edit->$obj->rule         = "max_length[18]|numeric|callback_chabono[$i]";
				$edit->$obj->css_class    = 'inputnum';
				$edit->$obj->showformat   = 'decimal';
				$edit->$obj->autocomplete = false;
				$edit->$obj->disable_paste= true;
				$edit->$obj->size         = 15;
				$edit->$obj->maxlength    = 18;
				$edit->$obj->ind          = $i;
				$edit->$obj->onkeyup  = 'repasasaldo(this);';

				$obj='placa_'.$i;
				$edit->$obj = new freeField($obj,$obj,$row->placa);
				$edit->$obj->ind = $i;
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
			$edit->$obj->style = 'background-color:#D6EAF8';
			$edit->$obj->onchange     = "itppago(this,'$i');";
			if($row->tipo_doc=='ND'){
				$edit->$obj->style = 'display: none;';
			}

	        $obj='itcambio_'.$i;
			$edit->$obj = new inputField('Dif.Cambio',$obj);
			$edit->$obj->db_name      = 'cambio';
			$edit->$obj->rel_id       = 'itccli';
			//$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chcambio[$i]";
			$edit->$obj->rule         = "max_length[18]|numeric|callback_chcambio[$i]";

			//Permite cobrar diferencia en cambio a ND
			$smovdifnd=$this->datasis->traevalor('SMOVDIFND','(S/N)Permite cobrar diferencia en cambio para ND');
			if($smovdifnd<>'S'){
				$edit->$obj->css_class    = ($row->tipo_doc=='ND')?'':'inputnum';
			}else{
				$edit->$obj->css_class    = ($row->tipo_doc=='HH')?'':'inputnum';
			}

			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#D5F5E3';
			$edit->$obj->onkeyup      = 'totaliza();';
			$edit->$obj->onfocus      = 'itcambio(this);';

			//Permite cobrar diferencia en cambio a ND
			$smovdifnd=$this->datasis->traevalor('SMOVDIFND','(S/N)Permite cobrar diferencia en cambio para ND');
			if($smovdifnd<>'S'){
				if($row->tipo_doc=='ND'){
					$edit->$obj->style = 'display: none;';
				}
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

		//**************************************************************
		//fin de campos para detalle,inicio detalle2 sfpa
		//
		$edit->tipo = new  dropdownField('Tipo <#o#>', 'tipo_<#i#>');
		$edit->tipo->option('','Ninguno');
		$edit->tipo->option('RD','REDONDEO');
		//$edit->tipo->option('PI','PIGTF');
		$edit->tipo->options('SELECT tipo, nombre FROM tarjeta WHERE activo=\'S\' AND tipo NOT IN (\'FD\',\'RP\') ORDER BY nombre');
		$edit->tipo->db_name  = 'tipo';
		$edit->tipo->rel_id   = 'sfpa';
		$edit->tipo->style    = 'width:160px;';
		$edit->tipo->rule     = 'condi_required|callback_chsfpatipo[<#i#>]';
		$edit->tipo->insertValue='EF';
		$edit->tipo->onchange = 'sfpatipo(<#i#>)';

		//**************************************************************
		//Multimoneda
		$edit->monedaa = new inputField('Monda <#o#>', 'monedaa_<#i#>');
	    $edit->monedaa->db_name   = 'moneda';
	    $edit->monedaa->rel_id    = 'sfpa';
	    $edit->monedaa->size      = 3;
	    //$edit->monedaa->rule      = 'required';
	    $edit->monedaa->status    = 'modify';
	    //$edit->monedaa->build();

	    $edit->requerido = new inputField('Requerido <#o#>', 'requerido_<#i#>');
	    $edit->requerido->db_name   = 'requerido';
	    $edit->requerido->css_class = 'inputnum';
	    $edit->requerido->rel_id    = 'sfpa';
	    $edit->requerido->size      = 10;
	    $edit->requerido->showformat= 'decimal';
	    $edit->requerido->status    = 'modify';
	    $edit->requerido->style     = 'font-weight:bold;width:80px;';
	    //$edit->requerido->build();

	    $edit->montod = new inputField('Divisa <#o#>', 'montod_<#i#>');
	    $edit->montod->db_name   = 'montod';
	    $edit->montod->css_class = 'inputnum';
	    $edit->montod->rel_id    = 'sfpa';
	    $edit->montod->size      = 10;
	    //$edit->montod->rule      = 'required|mayorcero';
	    $edit->montod->showformat= 'decimal';
	    $edit->montod->status    = 'modify';
	    $edit->montod->onkeyup   = 'sfpabolivar(<#i#>)';
	    $edit->montod->style     = 'Background-color: #EAEAC9;font-weight:bold;width:80px;';
		//**************************************************************

		/*$edit->sfpafecha = new dateonlyField('Fecha','sfpafecha_<#i#>');
		$edit->sfpafecha->rel_id   = 'sfpa';
		$edit->sfpafecha->db_name  = 'fecha';
		$edit->sfpafecha->size     = 12;
		$edit->sfpafecha->maxlength= 8;
		$edit->sfpafecha->calendar = false;
		$edit->sfpafecha->rule ='condi_required|chitfecha|callback_chtipo[<#i#>]';*/

		$edit->numref = new inputField('Numero <#o#>', 'num_ref_<#i#>');
		$edit->numref->size     = 15;
		$edit->numref->maxlength= 12;
		$edit->numref->db_name  = 'num_ref';
		$edit->numref->rel_id   = 'sfpa';
		$edit->numref->rule     = 'trim|condi_required|callback_chtipo[<#i#>]';

		$edit->banco = new dropdownField('Banco <#o#>', 'banco_<#i#>');
		$edit->banco->option('','Ninguno');
		$edit->banco->options('
		SELECT cod_banc, CONCAT(cod_banc," ",nomb_banc) nomb_banc FROM tban WHERE cod_banc<>\'CAJ\' AND activo=\'S\'
		UNION ALL
		SELECT codbanc,CONCAT_WS(\' \',codbanc,TRIM(banco),numcuent) FROM banc
		WHERE tbanco <> \'CAJ\' ORDER BY nomb_banc');

		$edit->banco->db_name='banco';
		$edit->banco->rel_id ='sfpa';
		$edit->banco->style  ='width:200px;';
		$edit->banco->rule   = 'condi_required|callback_chtipopago[<#i#>]';
		$edit->banco->onchange = 'bancos(<#i#>)';
		//IGTF percibido
		$edit->igtf = new inputField('IGTF <#o#>', 'igtf_<#i#>');
		$edit->igtf->size        = 8;
		$edit->igtf->db_name     = 'igtf';
		$edit->igtf->rel_id      = 'sfpa';
		$edit->igtf->css_class   = 'inputnum';
		$edit->igtf->rule        = '';
		$edit->igtf->status      = 'modify';
		$edit->igtf->insertValue = '0.00';
		$edit->igtf->style       = 'Background-color: #A52A2A;color:#FFFFFF;font-weight:bold;';

		//Abono sin igtf
		$edit->itmonto2 = new inputField('Monto <#o#>', 'itmonto2_<#i#>');
		$edit->itmonto2->css_class   = 'inputnum';
		$edit->itmonto2->db_name     = 'itmonto2';
		$edit->itmonto2->rel_id      = 'sfpa';
		$edit->itmonto2->size        = 14;
		$edit->itmonto2->rule        = 'condi_required|callback_chmontosfpa[<#i#>]';
		$edit->itmonto2->showformat  = 'decimal';
		$edit->itmonto2->insertValue = '0.00';
		$edit->itmonto2->autocomplete= false;

		$multimon = $this->datasis->traevalor('SFACMULTIMONEDA');
		if($multimon=='S'){
			$edit->cambio = new hiddenField('Cambio <#o#>', 'cambio_<#i#>');
			$edit->cambio->db_name   = 'cambio';
			$edit->cambio->rel_id    = 'sfpa';
			$edit->cambio->showformat ='decimal';
			//$edit->cambio->rule      = 'callback_chreqmon';

			$demone='';
			$edit->moneda = new dropdownField('Moneda <#o#>', 'moneda_<#i#>');
			$edit->moneda->db_name='moneda';
			$edit->moneda->rel_id ='sfpa';
			$edit->moneda->onchange= 'monedachan(<#i#>);';
			$edit->moneda->style  ='width:100px;display:none;';
			$qq = $this->db->query('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d, omision FROM mone WHERE activo=\'S\'');
			foreach($qq->result() as $rr){
				if($rr->omision=='S'){ $demone =  $rr->c; }
				$edit->moneda->option($rr->c,$rr->d);
			}
			$edit->moneda->insertValue=empty($demone)? 'VES' : $demone;

			$edit->montodiv = new inputField('Monto <#o#>', 'montodiv_<#i#>');
			$edit->montodiv->db_name   = 'montodiv';
			$edit->montodiv->css_class = 'inputnum';
			$edit->montodiv->rel_id    = 'sfpa';
			$edit->montodiv->size      = 15;
			$edit->montodiv->showformat= 'decimal';
			$edit->montodiv->onkeyup   = 'montodivchan(<#i#>);';
			$edit->montodiv->style     = 'display:none;';
			//$edit->montodiv->rule      = 'callback_chreqmon';
		}else{
			$edit->cambio = new hiddenField('', 'cambio_<#i#>');
			$edit->cambio->db_name   = 'cambio';
			$edit->cambio->rel_id    = 'sfpa';
			$edit->cambio->insertValue=1;

			$edit->moneda = new hiddenField('', 'moneda_<#i#>');
			$edit->moneda->db_name='moneda';
			$edit->moneda->rel_id ='sfpa';
			$edit->moneda->insertValue = 'VES';

			$edit->montodiv = new hiddenField('', 'montodiv_<#i#>');
			$edit->montodiv->db_name   = 'montodiv';
			$edit->montodiv->rel_id ='sfpa';
		}


		$edit->itmonto = new inputField('Monto <#o#>', 'itmonto_<#i#>');
		$edit->itmonto->db_name     = 'monto';
		$edit->itmonto->css_class   = 'inputnum';
		$edit->itmonto->rel_id      = 'sfpa';
		$edit->itmonto->size        = 14;
		$edit->itmonto->rule        = 'condi_required|callback_chmontosfpa[<#i#>]';
		$edit->itmonto->showformat  = 'decimal';
		$edit->itmonto->onkeyup   = 'montochan(<#i#>);';
		$edit->itmonto->autocomplete= false;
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

			echo json_encode($rt);
		}else{

			if($this->genesal){
				$conten['smovf']   	= $this->db->escape($this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora'));
				$conten['igtfpuede']= $this->db->escape($this->datasis->sidapuede('SMOVOTR','igtfasume%'));
				$conten['cobrane'] 	= 'N';
				$conten['cana']  	= $i;
				$conten['form']  	= & $edit;
				$conten['title'] 	= heading("Cobro a cliente: (${cliente}) ${scli_nombre} ${scli_rif}");
				$conten['json_ivas']= json_encode($arr_ivas);
				$conten['arr_parr'] = $arr_parr;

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
	//
	function ccline($id_scli){
		$id_scli=intval($id_scli);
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

		//Mascara en Divisa
		$edit->mascadivi = new  dropdownField ('En Divisas', 'mascadivi');
		$edit->mascadivi->rule = 'required';
		$edit->mascadivi->style= 'width:50px;';
		$edit->mascadivi->option('S','SI');
		$edit->mascadivi->option('N','NO');
		$edit->mascadivi->insertValue = 'N';
		$edit->mascadivi->onchange   = 'mascaradivisas()';

		//Tasa Dolar
		$edit->tasaaplica = new inputField('Tasa USD','tasaaplica');
		$edit->tasaaplica->rule = 'required';
		$edit->tasaaplica->style= 'width:120px;text-align:right;font-weight:bold;font-size:11px;color:#008000;';
		$edit->tasaaplica->insertValue=number_format($this->datasis->tasadolar(), 2, '.', '');
		$edit->tasaaplica->size = 20;
		$edit->tasaaplica->maxlength = 28;

		//Tasa Euro
		$edit->tasaaplicae = new inputField('Tasa EUR','tasaaplicae');
		$edit->tasaaplicae->rule = 'required';
		$edit->tasaaplicae->style= 'width:120px;text-align:right;font-weight:bold;font-size:11px;color:#1C1C8E;';
		$edit->tasaaplicae->insertValue=number_format($this->datasis->tasaeuro(), 2, '.', '');
		$edit->tasaaplicae->size = 20;
		$edit->tasaaplicae->maxlength = 28;

		//Tasa Pesos
		$edit->tasaaplicap = new inputField('Tasa COP','tasaaplicap');
		$edit->tasaaplicap->rule = 'required';
		$edit->tasaaplicap->style= 'width:120px;text-align:right;font-weight:bold;font-size:11px;color:#A97413;';
		$edit->tasaaplicap->insertValue=number_format($this->datasis->tasapeso(), 6, '.', '');
		$edit->tasaaplicap->size = 20;
		$edit->tasaaplicap->maxlength = 28;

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
		$edit->vendedor->option('OMEGA','OMEGA DIAZ');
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
		$edit->fecdoc->maxlength =8;
		$edit->fecdoc->insertValue=date('Y-m-d');
		$edit->fecdoc->calendar = false;
		$edit->fecdoc->rule ='chfecha|chfechafut|required|callback_chcierre';
		$edit->fecdoc->onchange = 'fechadocu();';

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
		$edit->moneref->option('','Seleccionar Moneda Ref.');
		//$edit->moneref->options('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d FROM mone WHERE activo=\'S\' AND omision=\'N\' ORDER BY descrip');
		$edit->moneref->style='width:280px;background-color:#D5F5E3;';
		$edit->moneref->onchange='chmoneref()';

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

		//Fin de los campos a usar en las NC

		//**************************************************************
		//inicio detalle itccli
		//
		$i=0;
		$arr_ivas=$arr_parr=array();
		$edit->detail_expand_except('itccli');
		$sel=array('a.num_ref','a.tipo_doc','a.numero','a.fecha','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(c.nfiscal,a.nfiscal) AS nfiscal','c.manual','a.reteiva','c.id AS sfacid','c.nromanual');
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
			$this->db->where_in('a.tipo_doc',array('ND'));
			$this->db->where('a.tipo_ref','NE');
		}
		$this->db->order_by('a.fecha');
		$query = $this->db->get();
		//echo $this->db->last_query();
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

			$obj='numeronota_'.$i;
			$edit->$obj = new inputField('Numeronota',$obj);
			$edit->$obj->db_name='num_ref';
			$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[8]';
			$edit->$obj->insertValue=$row->num_ref;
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
			$edit->$obj->maxlength =22;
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
			$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo,2).');';
			$edit->$obj->onkeyup	  = 'cambiabs(this);';

			//Abonos en divisa
			$obj='abonod_'.$i;
			$edit->$obj = new inputField('Abono',$obj);
			$edit->$obj->db_name      = 'abonod';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->onfocus      = 'itsaldod(this,'.round($row->saldo,2).');';
			$edit->$obj->onkeyup	  = 'cambiadi(this);';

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
			$edit->$obj->style = 'background-color:#D6EAF8';
			$edit->$obj->onchange     = "itppago(this,'$i');";
			if($row->tipo_doc=='ND'){
				$edit->$obj->style = 'display: none;';
			}

	        $obj='itcambio_'.$i;
			$edit->$obj = new inputField('Dif.Cambio',$obj);
			$edit->$obj->db_name      = 'cambio';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chcambio[$i]";

			//Permite cobrar diferencia en cambio a ND
			$smovdifnd=$this->datasis->traevalor('SMOVDIFND','(S/N)Permite cobrar diferencia en cambio para ND');
			if($smovdifnd<>'S'){
				$edit->$obj->css_class    = ($row->tipo_doc=='ND')?'':'inputnum';
			}else{
				$edit->$obj->css_class    = ($row->tipo_doc=='HH')?'':'inputnum';
			}

			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#D5F5E3';
			$edit->$obj->onkeyup      = 'totaliza();';
			$edit->$obj->onfocus      = 'itcambio(this);';

			//Permite cobrar diferencia en cambio a ND
			$smovdifnd=$this->datasis->traevalor('SMOVDIFND','(S/N)Permite cobrar diferencia en cambio para ND');
			if($smovdifnd<>'S'){
				if($row->tipo_doc=='ND'){
					$edit->$obj->style = 'display: none;';
				}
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

		//**************************************************************
		//fin de campos para detalle,inicio detalle2 sfpa
		//
		$edit->tipo = new  dropdownField('Tipo <#o#>', 'tipo_<#i#>');
		$edit->tipo->option('','Ninguno');
		$edit->tipo->option('RD','REDONDEO');
		$edit->tipo->options('SELECT tipo, nombre FROM tarjeta WHERE activo=\'S\' AND tipo NOT IN (\'FD\',\'RP\') ORDER BY nombre');
		$edit->tipo->db_name  = 'tipo';
		$edit->tipo->rel_id   = 'sfpa';
		$edit->tipo->style    = 'width:160px;';
		$edit->tipo->rule     = 'condi_required|callback_chsfpatipo[<#i#>]';
		$edit->tipo->insertValue='EF';
		$edit->tipo->onchange = 'sfpatipo(<#i#>)';

		//**************************************************************
		//fin de campos para detalle,inicio detalle2 sfpa
		//
		$edit->tipo = new  dropdownField('Tipo <#o#>', 'tipo_<#i#>');
		$edit->tipo->option('','Ninguno');
		$edit->tipo->option('RD','REDONDEO');
		$edit->tipo->options('SELECT tipo, nombre FROM tarjeta WHERE activo=\'S\' AND tipo NOT IN (\'FD\',\'RP\') ORDER BY nombre');
		$edit->tipo->db_name  = 'tipo';
		$edit->tipo->rel_id   = 'sfpa';
		$edit->tipo->style    = 'width:160px;';
		$edit->tipo->rule     = 'condi_required|callback_chsfpatipo[<#i#>]';
		$edit->tipo->insertValue='EF';
		$edit->tipo->onchange = 'sfpatipo(<#i#>)';

		//**************************************************************
		//Multimoneda
		$edit->monedaa = new inputField('Monda <#o#>', 'monedaa_<#i#>');
	    $edit->monedaa->db_name   = 'moneda';
	    $edit->monedaa->rel_id    = 'sfpa';
	    $edit->monedaa->size      = 3;
	    //$edit->monedaa->rule      = 'required';
	    $edit->monedaa->status    = 'modify';
	    //$edit->monedaa->build();

	    $edit->requerido = new inputField('Requerido <#o#>', 'requerido_<#i#>');
	    $edit->requerido->db_name   = 'requerido';
	    $edit->requerido->css_class = 'inputnum';
	    $edit->requerido->rel_id    = 'sfpa';
	    $edit->requerido->size      = 10;
	    $edit->requerido->showformat= 'decimal';
	    $edit->requerido->status    = 'modify';
	    $edit->requerido->style    = 'font-weight:bold;width:80px;';
	    //$edit->requerido->build();

	    $edit->montod = new inputField('Divisa <#o#>', 'montod_<#i#>');
	    $edit->montod->db_name   = 'montod';
	    $edit->montod->css_class = 'inputnum';
	    $edit->montod->rel_id    = 'sfpa';
	    $edit->montod->size      = 10;
	    //$edit->montod->rule      = 'required|mayorcero';
	    $edit->montod->showformat= 'decimal';
	    $edit->montod->status    = 'modify';
	    $edit->montod->onkeyup   = 'sfpabolivar(<#i#>)';
	    $edit->montod->style     = 'Background-color: #E5E509;font-weight:bold;width:80px;';
		//**************************************************************

		/*$edit->sfpafecha = new dateonlyField('Fecha','sfpafecha_<#i#>');
		$edit->sfpafecha->rel_id   = 'sfpa';
		$edit->sfpafecha->db_name  = 'fecha';
		$edit->sfpafecha->size     = 12;
		$edit->sfpafecha->maxlength= 8;
		$edit->sfpafecha->calendar = false;
		$edit->sfpafecha->rule ='condi_required|chitfecha|callback_chtipo[<#i#>]';*/

		$edit->numref = new inputField('Numero <#o#>', 'num_ref_<#i#>');
		$edit->numref->size     = 15;
		$edit->numref->maxlength= 12;
		$edit->numref->db_name  = 'num_ref';
		$edit->numref->rel_id   = 'sfpa';
		$edit->numref->rule     = 'trim|condi_required|callback_chtipo[<#i#>]';

		$edit->banco = new dropdownField('Banco <#o#>', 'banco_<#i#>');
		$edit->banco->option('','Ninguno');
		$edit->banco->options('
		SELECT cod_banc, CONCAT(cod_banc," ",nomb_banc) nomb_banc FROM tban WHERE cod_banc<>\'CAJ\' AND activo=\'S\'
		UNION ALL
		SELECT codbanc,CONCAT_WS(\' \',codbanc,TRIM(banco),numcuent) FROM banc
		WHERE tbanco <> \'CAJ\' ORDER BY nomb_banc');

		$edit->banco->db_name='banco';
		$edit->banco->rel_id ='sfpa';
		$edit->banco->style  ='width:200px;';
		$edit->banco->rule   = 'condi_required|callback_chtipopago[<#i#>]';

		$multimon = $this->datasis->traevalor('SFACMULTIMONEDA');
		if($multimon=='S'){
			$edit->cambio = new hiddenField('Cambio <#o#>', 'cambio_<#i#>');
			$edit->cambio->db_name   = 'cambio';
			$edit->cambio->rel_id    = 'sfpa';
			$edit->cambio->showformat ='decimal';
			//$edit->cambio->rule      = 'callback_chreqmon';

			$demone='';
			$edit->moneda = new dropdownField('Moneda <#o#>', 'moneda_<#i#>');
			$edit->moneda->db_name='moneda';
			$edit->moneda->rel_id ='sfpa';
			$edit->moneda->onchange= 'monedachan(<#i#>);';
			$edit->moneda->style  ='width:100px;display:none;';
			$qq = $this->db->query('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d, omision FROM mone WHERE activo=\'S\'');
			foreach($qq->result() as $rr){
				if($rr->omision=='S'){ $demone =  $rr->c; }
				$edit->moneda->option($rr->c,$rr->d);
			}
			$edit->moneda->insertValue=empty($demone)? 'VES' : $demone;

			$edit->montodiv = new inputField('Monto <#o#>', 'montodiv_<#i#>');
			$edit->montodiv->db_name   = 'montodiv';
			$edit->montodiv->css_class = 'inputnum';
			$edit->montodiv->rel_id    = 'sfpa';
			$edit->montodiv->size      = 15;
			$edit->montodiv->showformat= 'decimal';
			$edit->montodiv->onkeyup   = 'montodivchan(<#i#>);';
			$edit->montodiv->style     = 'display:none;';
			//$edit->montodiv->rule      = 'callback_chreqmon';
		}else{
			$edit->cambio = new hiddenField('', 'cambio_<#i#>');
			$edit->cambio->db_name   = 'cambio';
			$edit->cambio->rel_id    = 'sfpa';
			$edit->cambio->insertValue=1;

			$edit->moneda = new hiddenField('', 'moneda_<#i#>');
			$edit->moneda->db_name='moneda';
			$edit->moneda->rel_id ='sfpa';
			$edit->moneda->insertValue = 'VES';

			$edit->montodiv = new hiddenField('', 'montodiv_<#i#>');
			$edit->montodiv->db_name   = 'montodiv';
			$edit->montodiv->rel_id ='sfpa';
		}


		$edit->itmonto = new inputField('Monto <#o#>', 'itmonto_<#i#>');
		$edit->itmonto->db_name     = 'monto';
		$edit->itmonto->css_class   = 'inputnum';
		$edit->itmonto->rel_id      = 'sfpa';
		$edit->itmonto->size        = 14;
		$edit->itmonto->rule        = 'condi_required|callback_chmontosfpa[<#i#>]';
		$edit->itmonto->showformat  = 'decimal';
		$edit->itmonto->onkeyup   = 'montochan(<#i#>);';
		$edit->itmonto->autocomplete= false;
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

			echo json_encode($rt);
		}else{

			if($this->genesal){
				$conten['cobrane'] = 'S';
				$conten['igtfpuede']= $this->db->escape($this->datasis->sidapuede('SMOVOTR','igtfasume%'));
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
		$smovf 	 = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
		$smovan  = $this->datasis->traevalor('SMOVAN','(S/N)Incluye AN en cobranza');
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
		$fechadp = $do->get('fechadp');

		$concepto= $do->get('observa1');
		$codigo  = $do->get('codigo');
		$vendedor= $do->get('vendedor');
		$itabono = $sfpamonto=$ppagomonto=$impuesto=$ppimpuesto=$itcambio=0;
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
			$dban 	  = 'N';
			$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero = $do->get_rel($rel, 'numero'  , $i);

			$itaabono = $do->get_rel($rel, 'abono' , $i);
			$pppago   = $do->get_rel($rel, 'ppago' , $i);
			$itccambio= $do->get_rel($rel, 'cambio', $i);

			if(empty($itaabono) || $itaabono==0){
				$do->rel_rm($rel,$i);
			}else{
				$smovf = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
				if($smovf!='S'){
					if($tipo_doc=='NC' && $ittipo!='FC'){
						$do->error_message_ar['pre_ins']='Las NC solo pueden afectar facturas';
						return false;
					}
				}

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
			}

			if($ittipo=='AN')$dban = 'S';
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

			$smovf = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
			if($smovf!='S'){
				if(round($exento,2)  > round($titexento,2)){
					$do->error_message_ar['pre_ins']='El monto del exento debe ser menor o igual a '.nformat($titexento).' y coloco '.nformat($exento);
					return false;
				}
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


		$soloncde=true; // Indica si la forma de pago es solo NC o DE (Entran directo a banco sin pasar por cajero)
		//Totaliza lo pagado
		$sumigtf = 0;
		$rel='sfpa';
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$sfpatipo  = trim($do->get_rel($rel, 'tipo', $i));
			$dbsfpa_tipo= $this->db->escape($sfpatipo);
			$sfpamonto+= $do->get_rel($rel, 'monto', $i);
			$sfpaigtf  = $do->get_rel($rel, 'igtf', $i);
			$sumigtf   = $sumigtf+$sfpaigtf;

			$fpa_mone	= trim($this->datasis->dameval("SELECT moneda FROM tarjeta WHERE tipo=${dbsfpa_tipo}"));



			if($sfpatipo=='EF'){
				$do->set_rel($rel, 'banco' ,'', $i);
				$do->set_rel($rel, 'numero','', $i);
			}
			$do->set_rel($rel, 'fecha',$fecha, $i);
			$do->set_rel($rel, 'fechadp',$fechadp, $i);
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
				$dbfecha  = $this->db->escape($fechadp);
				$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM rcaj WHERE cajero=${dbcajero} AND fecha=${dbfecha}"));
				if($cana>0){
					$do->error_message_ar['pre_ins']="Ya existe un procedimiento de cierre para el cajero ${cajero} en la fecha ".dbdate_to_human($fechadp);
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
			//Original
			/*
			if(abs(($sfpamonto-$sumigtf)-($itabono+$itcambio))>0.01){
				if($dban=='N'){
					$do->error_message_ar['pre_ins']='El monto cobrado no coincide con el monto de la la transacci&oacute;n';
					return false;
				}
			}
			*/

			//Modificado
			if($smovf!='S'){
				if(abs(($sfpamonto-$sumigtf)-($itabono+$itcambio))>0.01){
					if($dban=='N'){
						$do->error_message_ar['pre_ins']='El monto cobrado no coincide con el monto de la la transacci&oacute;n';
						return false;
					}
				}
			}else{
				if(abs(($sfpamonto-$sumigtf)-($itabono+$itcambio-$ppagomonto))>0.01){
					if($dban=='N'){
						$do->error_message_ar['pre_ins']='El monto cobrado no coincide con el monto de la la transacci&oacute;n';
						//$do->error_message_ar['pre_ins']='sfpamonto: '.$sfpamonto.' sumigtf: '.$sumigtf.' itabono: '.$itabono.' itcambio: '.$itcambio.' ppagomonto: '.$ppagomonto;
						return false;
					}
				}
			}
			//Fin modificado

			if($itabono==0){
				$do->error_message_ar['pre_ins']='Un Abono tiene que estar relacionado con una deuda, de lo contrario seria un anticipo.';
				return false;
			}
		}
		//fin de las validaciones
		$do->set('monto',$itabono+$itcambio);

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

			$bcontador = 'nccli'.$prefijo;
			$antnum = $this->datasis->fant_sql($bcontador);
			//Verifica que sea consecutivo
			if(intval($antnum) > 0){
				$dbantnum=$this->db->escape($antnum);
				$sql = "SELECT COUNT(*) AS n FROM smov WHERE tipo_doc='NC' AND numero=${dbantnum}";
				$num = $this->datasis->dameval($sql);
				$num = intval($num);

				$daaanul    = $antnum;
				$daaanul[0] = 'D';
				$dbdaaanul=$this->db->escape($daaanul);
				$sql = "SELECT COUNT(*) AS n FROM sfac WHERE tipo_doc='X' AND numero=${dbdaaanul}";
				$nun = $this->datasis->dameval($sql);
				$num +=intval($nun);

				$sql = "SELECT COUNT(*) AS n FROM sfac WHERE tipo_doc='D' AND numero=${dbantnum}";
				$nun = $this->datasis->dameval($sql);
				$num +=intval($nun);

				$sql = "SELECT COUNT(*) AS n FROM smovanula WHERE tipo_doc='NC' AND numero=${dbantnum}";
				$nun = $this->datasis->dameval($sql);
				$num +=intval($nun);
				if($num==0){
					$canafac = $this->datasis->dameval("SELECT COUNT(*) AS a FROM sfac WHERE tipo_doc='D'");
					$canafac = intval($canafac);

					$canamov = $this->datasis->dameval("SELECT COUNT(*) AS a FROM smov WHERE tipo_doc='NC' AND transac IS NOT NULL AND transac<>''");
					$canamov = intval($canamov);
					$smovf 	 = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
					if($smovf!='S'){
						if(($canafac+$canamov)>0){
							logusu('smov',"Problemas con la numeracion: TipoDoc: ${tipo_doc}, Ant-Numero: ${antnum}, Num: ${num}, CasaFac: ${canafac}, CanaSmov: ${canamov}");
							$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Problemas con la numeraci&oacute;n, solicite soporte ('.$antnum.')';
							return false;
						}
					}
				}
			}
			//Fin de la verificacion consecutiva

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
		$do->set('vence'  , $fecha);
		$do->set('numero' , $mnum);
		$do->set('transac', $transac);
		$do->set('control', $control);

		$rel='itccli';
		$observa=$this->it_cambio=array();
		$cana = $do->count_rel($rel);
		if($cana>0){
			$iis=array_keys($do->data_rel[$rel]);
			foreach($iis as $i){
				$itabono  = floatval($do->get_rel($rel, 'abono'   , $i));
				$itccambio= floatval($do->get_rel($rel, 'cambio'  , $i));
				$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
				$itnumero = $do->get_rel($rel, 'numero'  , $i);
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

				$impuesto  += ($itabono+$itccambio)*$itimpuesto/$itmonto;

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

				if($itcambio>0){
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

				if($itcambio<0){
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
				$do->set('observa1' , $observa);
			}
		}else{
			$do->set('observa1' , $concepto);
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
		$do->set('reteiva' ,0);
		$do->set('cambio'  ,$itcambio);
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
		$smovf 	  = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
		$smovan   = $this->datasis->traevalor('SMOVAN','(S/N)Incluye AN en cobranza');
		$tasahoy  = $this->datasis->tasadolar();
		$numero   = $do->get('numero');
		$cliente  = $do->get('cod_cli');
		$dbcliente= $this->db->escape($cliente);
		$impuesto = $do->get('impuesto');
		$ttipo_doc= $do->get('tipo_doc');
		$concepto = $do->get('observa1');
		$ningreso = $do->get('ningreso');
		$ffecha    = $do->get('fecha');
		$fechadp  = $do->get('fechadp');
		$transac  = $do->get('transac');
		$mmonto   = $do->get('monto');
		$cajero   = $do->get('cajero');
		$cambio   = floatval($do->get('cambio'));
		$dbffecha  = $this->db->escape($ffecha);
		$cobra    = $do->get('vendedor');


		// 1. Verificar si hay EFECTIVO en los datos enviados por el usuario
    $tiene_efectivo = false;

    // Accedemos directamente a lo que viene del formulario
    $sfpa_data = $this->input->post('sfpa');

    if (is_array($sfpa_data)) {
        foreach ($sfpa_data as $pago) {
            // Validamos si el campo 'tipo' es 'EF' (Efectivo)
            // Nota: a veces el post trae una fila vacía al final, por eso validamos 'tipo'
            if (isset($pago['tipo']) && $pago['tipo'] == 'EF' && $pago['monto'] > 0) {
                $tiene_efectivo = true;
                break;
            }
        }
    }

    // Aplicar la validación solo si es AN/AB Y tiene efectivo
    if(in_array($ttipo_doc, array('AN', 'AB')) && $tiene_efectivo){
        $dbcajero  = $this->db->escape($cajero);
        $dbfechadp = $this->db->escape($fechadp);

        $cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM rcaj WHERE cajero=${dbcajero} AND fecha=${dbfechadp}"));

        if($cana > 0){
            $do->error_message_ar['pre_ins'] = "El cajero ${cajero} ya realizó el cierre para la fecha de depósito ".dbdate_to_human($fechadp).". No se puede procesar efectivo.";
            return false;
        }
    }
			//Para transferencias con DF antes de fecha
		$fechante = 'N';
		if($fechadp < $ffecha && $cambio > 0){
			$fechante = 'S';
		}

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
				//$dbdata['reduiva']    = round($this->ppagodata['rebamonto']*100/$this->ppagodata['montasa'],2);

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

				$mSQL="UPDATE smov SET abonos=abonos+${dbmonto} WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND cod_cli=${dbcliente} LIMIT 1";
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
				if($tipo_doc=='ND' && substr($numero,0,1) == 'R' ){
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

		//DIFERENCIA EN CAMBIO CUANDO ES NEGATIVA <> DE OMEGA
		if($cambio<0 && $cobra<>'OMEGA'){
			//$this->db->query("UPDATE itccli SET cambio=(-1)*cambio WHERE transac=$transac AND cambio<0");

			$botrcod   	  = 'DFCAC';
			$dbbotrcod 	  = $this->db->escape($botrcod);
			$botrdes   	  = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
			//$ndnumero  	  = $this->datasis->fprox_numero('ndcli');
			$suma_iva  	  = 0; //Variable usada en la sumatoria de los impuestos en itotin con diferencia
			$conteo    	  = 0; //Variable usada para saber cuantas veces corre el for y permite guardar una sola ND en itccli
			$monto_itccli = 0; //Suma los montos del itccli al correr el for
			$documentos   = ''; //Variable que almacena los documentos para observacion y larga
			$conteo2      = 0; //Variable usada para conteo de for en itotin, si es mas de 1 coloca * en afecta
			$conteo3      = 0; //Variable usada para saber el total de vueltas del for, ayuda en itccli junto con $conteo
			$tipomontonoan= 0; //Variable para monto no AN que determina tipo_doc
			$tipomontosian= 0; //Variable para monto si AN que determina tipo_doc

			foreach($this->it_cambio as $ind=>$itdata){
				$conteo3 = $conteo3+1;

				//Pasa asignar tipo_doc
				if($itdata['tipo']<>'AN'){
					$tipomontonoan = $tipomontonoan+$itdata['monto'];
				}else{
					$tipomontosian = $tipomontosian+$itdata['monto'];
				}
			}

			//Determina tipo_doc
			$tipomontosian = (-1)*$tipomontosian;
			$montoneto     = $tipomontonoan+$tipomontosian;
			if($montoneto>0){
				$tipodocu = 'ND';
				$ndnumero = $this->datasis->fprox_numero('ndcli');
			}else{
				$tipodocu = 'NC';
				$ndnumero = $this->datasis->fprox_numero('nccli');
			}

			$conteo3 = $conteo3-1;
			//var_dump($this->it_cambio);
			foreach($this->it_cambio as $ind=>$itdata){
				//if($itdata['monto']<=0) continue;

				$dbanumero   = $this->db->escape($itdata['numero']);
				$dbatipo_doc = $this->db->escape($itdata['tipo']);
				$fcvend      = $this->datasis->dameval("SELECT vd FROM sfac WHERE numero=${dbanumero} AND tipo_doc=${dbatipo_doc}");
				$documentos .= $itdata['tipo'].$itdata['numero'].', ';
				$conteo2     = $conteo2+1;
				$fecha_doc   = $itdata['fecha'];
				$dbmonto	 = $itdata['monto'];
				$numtransac = $do->get('transac');

				$data=array();
				$data['tipo_doc'] = 'NC';
				//$data['tipo_doc'] = $tipodocu;
				$data['numero']   = $ndnumero;
				$data['codigo']   = $botrcod;
				$data['descrip']  = $botrdes;
				$data['transac']  = $do->get('transac');
				$data['usuario']  = $do->get('usuario');
				$data['estampa']  = $do->get('estampa');
				$data['hora']     = $do->get('hora');
				$data['cantidad'] = 1;
				//$data['larga']    = 'DIFERENCIA EN CAMBIO '.$itdata['tipo'].$itdata['numero'];
				$data['afecta']   = $itdata['numero'];
				$data['fafecta']  = $itdata['fecha'];

				if($itdata['tipo']<>'AN'){
					if($itdata['montasa']>0){
						$data['precio']   = (-1)*$itdata['montasa'];
						$data['impuesto'] = (-1)*$itdata['tasa'];
						$suma_iva         = (-1)*$suma_iva+$itdata['tasa'];
						$data['importe']  = (-1)*($itdata['montasa']+$itdata['tasa']);

						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}elseif($itdata['monadic']>0){
						$data['precio']   = (-1)*$itdata['monadic'];
						$data['impuesto'] = (-1)*$itdata['adicional'];
						$suma_iva         = (-1)*$suma_iva+$itdata['adicional'];
						$data['importe']  = (-1)*($itdata['monadic']+$itdata['adicional']);

						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}elseif($itdata['monredu']>0){
						$data['precio']   = (-1)*$itdata['monredu'];
						$data['impuesto'] = (-1)*$itdata['educida'];
						$suma_iva         = (-1)*$suma_iva+$itdata['educida'];
						$data['importe']  = (-1)*($itdata['monredu']+$itdata['educida']);

						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}elseif($itdata['montasa']==0 && $itdata['monadic']==0 && $itdata['monredu']==0){
						$data['precio']   = (-1)*$itdata['monto'];
						//$data['impuesto'] = 0;
						$data['impuesto'] = (-1)*$itdata['tasa'];
						$data['importe']  = (-1)*$itdata['monto'];
						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}else{
						$nuafecta = $itdata['numero'];
						$sql = "
						SELECT ROUND(IF(a.cambio>0,(a.montasa*b.cambio)/a.monto,(-1)*((a.montasa*b.cambio)/a.monto)),2) AS montasa,
						ROUND(IF(a.cambio>0,(a.monredu*b.cambio)/a.monto,(-1)*((a.monredu*b.cambio)/a.monto)),2) AS monredu,
						ROUND(IF(a.cambio>0,(a.monadic*b.cambio)/a.monto,(-1)*((a.monadic*b.cambio)/a.monto)),2) AS monadic,
						ROUND(IF(a.cambio>0,(a.tasa*b.cambio)/a.monto,(-1)*((a.tasa*b.cambio)/a.monto)),2) AS tasa,
						ROUND(IF(a.cambio>0,(a.reducida*b.cambio)/a.monto,(-1)*((a.reducida*b.cambio)/a.monto)),2) AS reducida,
						ROUND(IF(a.cambio>0,(a.sobretasa*b.cambio)/a.monto,(-1)*((a.sobretasa*b.cambio)/a.monto)),2) AS sobretasa,
						ROUND(IF(a.cambio>0,(a.exento*b.cambio)/a.monto,(-1)*((a.exento*b.cambio)/a.monto)),2) AS exento,
						IF(b.cambio>0,b.cambio,(-1)*b.cambio) AS cambio
						FROM smov AS a
						JOIN itccli AS b
						ON a.numero=b.numero
						AND b.tipo_doc='FC'
						WHERE a.numero = $nuafecta AND b.transac=$numtransac
						";
						$resultado=$this->datasis->damerow($sql);
						$data['precio']   = $resultado['montasa'];
						$data['impuesto'] = $resultado['tasa'];
						$data['importe']  = $resultado['montasa']+$resultado['tasa'];
						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
						/*
						$data['precio']   = (-1)*$itdata['monto'];
						$data['impuesto'] = (-1)*$itdata['tasa'];
						$data['importe']  = (-1)*($itdata['monto']+$itdata['tasa']);
						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
						* */
					}
				}else{
					if($itdata['montasa']>0){
						$data['precio']   = (-1)*$itdata['montasa'];
						$data['impuesto'] = (-1)*$itdata['tasa'];
						$suma_iva         = (-1)*($suma_iva+$itdata['tasa']);
						$data['importe']  = (-1)*($itdata['montasa']+$itdata['tasa']);

						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}elseif($itdata['monadic']>0){
						$data['precio']   = (-1)*$itdata['monadic'];
						$data['impuesto'] = (-1)*$itdata['adicional'];
						$suma_iva         = (-1)*($suma_iva+$itdata['adicional']);
						$data['importe']  = (-1)*($itdata['monadic']+$itdata['adicional']);

						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}elseif($itdata['monredu']>0){
						$data['precio']   = (-1)*$itdata['monredu'];
						$data['impuesto'] = (-1)*$itdata['educida'];
						$suma_iva         = (-1)*($suma_iva+$itdata['educida']);
						$data['importe']  = (-1)*($itdata['monredu']+$itdata['educida']);

						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}elseif($itdata['montasa']==0 && $itdata['monadic']==0 && $itdata['monredu']==0){
						$data['precio']   = (-1)*$itdata['monto'];
						$data['impuesto'] = 0;
						$data['importe']  = (-1)*$itdata['monto'];
						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}else{
						$data['precio']   = (-1)*$itdata['monto'];
						$data['impuesto'] = 0;
						$data['importe']  = (-1)*$itdata['monto'];
						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}
				}

			}

			foreach($this->it_cambio as $ind=>$itdata){
				$dbanumero   = $itdata['numero'];
				$dbatipo_doc = $this->db->escape($itdata['tipo']);
				$fcvend      = $this->datasis->dameval("SELECT vd FROM sfac WHERE numero=${dbanumero} AND tipo_doc=${dbatipo_doc}");
				$data=array();
				$data['cod_cli']   = $cliente;
				$data['nombre']    = $do->get('nombre');
				$data['dire1']     = $do->get('dire1');
				$data['dire2']     = $do->get('dire2');
				$data['tipo_doc']  = 'NC';
				//$data['tipo_doc']  = $tipodocu;
				$data['numero']    = $ndnumero;
				$data['fecha']     = $do->get('fecha');
				$data['monto']     = $cambio*(-1);
				$data['impuesto']  = $suma_iva;
				$data['abonos']    = $cambio*(-1);
				$data['vence']     = $do->get('fecha');
				$data['tipo_ref']  = '';
				$data['num_ref']   = '';
				$data['vendedor']  = $fcvend;
				$data['observa1']  = 'DIFERENCIA EN CAMBIO EN: '.$documentos;
				$data['observa2']  = '';
				$data['fecha_op']  = date('Y-m-d');
				$data['control']   = $do->get('control');
				$data['transac']   = $do->get('transac');
				$data['usuario']   = $do->get('usuario');
				$data['estampa']   = $do->get('estampa');
				$data['hora']      = $do->get('hora');
				$data['codigo']    = $botrcod;
				$data['descrip']   = $botrdes;
				$data['exento']    = $itdata['exento']*(-1);
				$data['tasa']      = $itdata['tasa']*(-1);
				$data['reducida']  = $itdata['reducida']*(-1);
				$data['sobretasa'] = $itdata['sobretasa']*(-1);
				$data['montasa']   = $itdata['montasa']*(-1);
				$data['monredu']   = $itdata['monredu']*(-1);
				$data['monadic']   = $itdata['monadic']*(-1);
				$data['reduiva']   = 0;
				$data['rebamonto'] = $itdata['rebamonto']*(-1);

				$mSQL = $this->db->insert_string('smov', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				$data=array();
				$data['tipo_doc']  = 'NC';
				//$data['tipo_doc']  = $tipodocu;
				$data['numero']    = $ndnumero;
				$data['fecha']     = $do->get('fecha');
				$data['orden']     = '';
				$data['cod_cli']   = $cliente;
				$data['rifci']     = $this->datasis->dameval("SELECT TRIM(rifci) AS v FROM scli WHERE cliente=${dbcliente}");
				$data['nombre']    = $do->get('nombre');
				$data['direc']     = $do->get('dire1');
				$data['dire1']     = $do->get('dire2');
				$data['totals']    = round((-1)*($cambio-$suma_iva),2);
				$data['iva']       = (-1)*$suma_iva;
				$data['totalg']    = (-1)*$cambio;
				//$data['vence']     = $fecha;
				$data['vence']     = $do->get('fecha');
				$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA'.$documentos;
				$data['observa2']  = '';
				$data['transac']   = $do->get('transac');
				$data['usuario']   = $do->get('usuario');
				$data['estampa']   = $do->get('estampa');
				$data['hora']      = $do->get('hora');
				$data['nfiscal']   = '';
				$data['maqfiscal'] = '';
				if($conteo2>1){
					$data['afecta']    = '*';
					$data['fafecta']   = '0000-00-00';
				}else{
					$data['afecta']    = $itdata['numero'];
					$data['fafecta']   = $itdata['fecha'];
				}
				$data['montasa']   = (-1)*$itdata['montasa'];
				$data['monredu']   = (-1)*$itdata['monredu'];
				$data['monadic']   = (-1)*$itdata['monadic'];
				$data['tasa']      = (-1)*$itdata['tasa'];
				$data['reducida']  = (-1)*$itdata['reducida'];
				$data['sobretasa'] = (-1)*$itdata['sobretasa'];
				$data['exento']    = (-1)*$itdata['exento'];
				$data['sucu']      = $this->secu->getsucursal();
				$data['depto']     = '';
				$data['libro']     = 'S';
				$data['reduiva']   = 0;
				$data['rebamonto'] = 0;

				$mSQL = $this->db->insert_string('otin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				/*$conteo  = $conteo+1;
				$monto_itccli = $monto_itccli+$itdata['monto'];*/
				//agrrga en ittccli
				$data=array();
					//$data['tipoccli'] = $ttipo_doc;
					$data['tipoccli'] = 'NC';
					//$data['numccli']  = $do->get('numero');
					$data['numccli']  = $ndnumero;
					$data['cod_cli']  = $cliente;
					//$data['tipo_doc'] = 'ND';

					$data['tipo_doc'] = $itdata['tipo']; //aqui tipo_doc
					$data['fecha']    = $do->get('fecha');
					$data['numero']   = $itdata['numero'];

					$data['abono']    =  (-1)*$itdata['monto'];
					$data['cambio']   =  (-1)*$itdata['monto'];
					$data['monto']    =  (-1)*$itdata['monto'];

					$data['transac']  = $do->get('transac');
					$data['usuario']  = $do->get('usuario');
					$data['estampa']  = $do->get('estampa');
					$data['hora']     = $do->get('hora');
					$data['ppago']    = $data['reten'] = $data['mora'] = 0;

					$mSQL = $this->db->insert_string('itccli', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
			}

			//**********************************************************
			//Verifica exentos
			//
			$numtransac = $do->get('transac');
			$origen     = 'ncdiferencia';
			$this->verificaexentos($numtransac);
			$this->ndexento($numtransac,$origen);
			//
			//**********************************************************
		}

		//DIFERENCIA EN CAMBIO VENDEDOR <> DE OMEGA
		if($cambio>0 && $cobra<>'OMEGA'){
			/*
			$botrcod   = 'DFCAC';
			$dbbotrcod = $this->db->escape($botrcod);
			$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
			foreach($this->it_cambio as $ind=>$itdata){
				if($itdata['monto']<=0) continue;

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
				$data['observa2']  = '';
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
				$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA '.$itdata['tipo'].$itdata['numero'];
				$data['observa2']  = '';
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
				if($itdata['montasa']>0){
					$data['precio']   = $itdata['montasa'];
					$data['impuesto'] = $itdata['tasa'];
					$data['importe']  = $itdata['montasa']+$itdata['tasa'];

					$mSQL = $this->db->insert_string('itotin', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}elseif($itdata['monadic']>0){
					$data['precio']   = $itdata['monadic'];
					$data['impuesto'] = $itdata['adicional'];
					$data['importe']  = $itdata['monadic']+$itdata['adicional'];

					$mSQL = $this->db->insert_string('itotin', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}elseif($itdata['monredu']>0){
					$data['precio']   = $itdata['monredu'];
					$data['impuesto'] = $itdata['educida'];
					$data['importe']  = $itdata['monredu']+$itdata['educida'];

					$mSQL = $this->db->insert_string('itotin', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}else{
					$data['precio']   = round($itdata['monto']-$itdata['impuesto'],2);
					$data['impuesto'] = $itdata['impuesto'];
					$data['importe']  = $itdata['monto'];

					$mSQL = $this->db->insert_string('itotin', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}

				$data=array();
				$data['tipoccli'] = $ttipo_doc;
				$data['numccli']  = $do->get('numero');
				$data['cod_cli']  = $cliente;
				$data['tipo_doc'] = 'ND';
				$data['fecha']    = $itdata['fecha'];
				$data['numero']   = $ndnumero;
				$data['abono']    = $itdata['monto'];
				$data['cambio']   = $itdata['monto'];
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
			*/

			$botrcod   	  = 'DFCAC';
			$dbbotrcod 	  = $this->db->escape($botrcod);
			$botrdes   	  = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
			//$ndnumero  	  = $this->datasis->fprox_numero('ndcli');
			$suma_iva  	  = 0; //Variable usada en la sumatoria de los impuestos en itotin con diferencia
			$conteo    	  = 0; //Variable usada para saber cuantas veces corre el for y permite guardar una sola ND en itccli
			$monto_itccli = 0; //Suma los montos del itccli al correr el for
			$documentos   = ''; //Variable que almacena los documentos para observacion y larga
			$conteo2      = 0; //Variable usada para conteo de for en itotin, si es mas de 1 coloca * en afecta
			$conteo3      = 0; //Variable usada para saber el total de vueltas del for, ayuda en itccli junto con $conteo
			$tipomontonoan= 0; //Variable para monto no AN que determina tipo_doc
			$tipomontosian= 0; //Variable para monto si AN que determina tipo_doc

			foreach($this->it_cambio as $ind=>$itdata){
				$conteo3 = $conteo3+1;

				//Pasa asignar tipo_doc
				if($itdata['tipo']<>'AN'){
					$tipomontonoan = $tipomontonoan+$itdata['monto'];
				}else{
					$tipomontosian = $tipomontosian+$itdata['monto'];
				}
			}

			//Determina tipo_doc
			$tipomontosian = (-1)*$tipomontosian;
			$montoneto     = $tipomontonoan+$tipomontosian;
			if($fechante == 'N'){
				if($montoneto>0){
					$tipodocu = 'ND';
					$ndnumero = $this->datasis->fprox_numero('ndcli');
				}else{
					$tipodocu = 'NC';
					$ndnumero = $this->datasis->fprox_numero('nccli');
				}


				$conteo3 = $conteo3-1;

				foreach($this->it_cambio as $ind=>$itdata){
					//if($itdata['monto']<=0) continue;

					$dbanumero   = $this->db->escape($itdata['numero']);
					$dbatipo_doc = $this->db->escape($itdata['tipo']);
					$fcvend      = $this->datasis->dameval("SELECT vd FROM sfac WHERE numero=${dbanumero} AND tipo_doc=${dbatipo_doc}");

					$totalg      = $this->datasis->dameval("SELECT totalg FROM sfac WHERE numero=${dbanumero} AND tipo_doc='F'");
					$totalg = floatval($totalg);
					$documentos .= $itdata['tipo'].$itdata['numero'].', ';
					$conteo2     = $conteo2+1;
					$fecha_doc   = $itdata['fecha'];
					$dbmonto	 = $itdata['monto'];


					$data=array();
					//$data['tipo_doc'] = 'ND';
					$data['tipo_doc'] = $tipodocu;
					$data['numero']   = $ndnumero;
					$data['codigo']   = $botrcod;
					$data['descrip']  = $botrdes;
					$data['transac']  = $do->get('transac');
					$data['usuario']  = $do->get('usuario');
					$data['estampa']  = $do->get('estampa');
					$data['hora']     = $do->get('hora');
					$data['cantidad'] = 1;
					$dbtra 		= $this->db->escape($do->get('transac'));
					$tipccli 	= $this->datasis->dameval("SELECT numero FROM itccli WHERE tipo_doc='GI' AND transac=${dbtra}");
					if(!empty($tipccli)){
						$dbtipccli 	= $this->db->escape($tipccli);
						$trafc		= $this->datasis->dameval("SELECT transac FROM smov WHERE numero=${dbtipccli} AND tipo_doc='GI'");
						$dbtrafc	= $this->db->escape($trafc);
						$nrofc		= $this->datasis->dameval("SELECT numero FROM sfac WHERE transac=${dbtrafc}");
						$data['larga']    = 'DIFERENCIA EN CAMBIO FC'.$nrofc;
						$data['afecta']   = $nrofc;
					}else{
						//$data['larga']    = 'DIFERENCIA EN CAMBIO '.$itdata['tipo'].$itdata['numero'];
						$data['afecta']   = $itdata['numero'];
						$data['sfacmonto']  = $totalg;
					}

					$data['fafecta']  = $itdata['fecha'];
					if($itdata['tipo']<>'AN'){
						if($itdata['montasa']>0){
							$data['precio']   = $itdata['montasa'];
							$data['impuesto'] = $itdata['tasa'];
							$suma_iva         = $suma_iva+$itdata['tasa'];
							$data['importe']  = $itdata['montasa']+$itdata['tasa'];

							$mSQL = $this->db->insert_string('itotin', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
						}

						elseif($itdata['monadic']>0){
							$data['precio']   = $itdata['monadic'];
							$data['impuesto'] = $itdata['adicional'];
							$suma_iva         = $suma_iva+$itdata['adicional'];
							$data['importe']  = $itdata['monadic']+$itdata['adicional'];

							$mSQL = $this->db->insert_string('itotin', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
						}

						elseif($itdata['monredu']>0){
							$data['precio']   = $itdata['monredu'];
							$data['impuesto'] = $itdata['educida'];
							$suma_iva         = $suma_iva+$itdata['educida'];
							$data['importe']  = $itdata['monredu']+$itdata['educida'];

							$mSQL = $this->db->insert_string('itotin', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
						}

						elseif($itdata['montasa']==0 && $itdata['monadic']==0 && $itdata['monredu']==0){
							$data['precio']   = $itdata['monto'];
							$data['impuesto'] = 0;
							$data['importe']  = $itdata['monto'];
							$mSQL = $this->db->insert_string('itotin', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
							}
						else{

							$data['precio']   = $itdata['montasa'];
							$data['impuesto'] = $itdata['tasa'];
							$suma_iva         = $suma_iva+$itdata['tasa'];
							$data['importe']  = $itdata['montasa']+$itdata['tasa'];

							$mSQL = $this->db->insert_string('itotin', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
						}
					}else{
						if($itdata['montasa']>0){
							$data['precio']   = (-1)*$itdata['montasa'];
							$data['impuesto'] = (-1)*$itdata['tasa'];
							$suma_iva         = (-1)*($suma_iva+$itdata['tasa']);
							$data['importe']  = (-1)*($itdata['montasa']+$itdata['tasa']);

							$mSQL = $this->db->insert_string('itotin', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
						}

						if($itdata['monadic']>0){
							$data['precio']   = (-1)*$itdata['monadic'];
							$data['impuesto'] = (-1)*$itdata['adicional'];
							$suma_iva         = (-1)*($suma_iva+$itdata['adicional']);
							$data['importe']  = (-1)*($itdata['monadic']+$itdata['adicional']);

							$mSQL = $this->db->insert_string('itotin', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
						}

						if($itdata['monredu']>0){
							$data['precio']   = (-1)*$itdata['monredu'];
							$data['impuesto'] = (-1)*$itdata['educida'];
							$suma_iva         = (-1)*($suma_iva+$itdata['educida']);
							$data['importe']  = (-1)*($itdata['monredu']+$itdata['educida']);

							$mSQL = $this->db->insert_string('itotin', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
						}

						if($itdata['montasa']==0 && $itdata['monadic']==0 && $itdata['monredu']==0){
							$data['precio']   = (-1)*$itdata['monto'];
							$data['impuesto'] = 0;
							$data['importe']  = (-1)*$itdata['monto'];
							$mSQL = $this->db->insert_string('itotin', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
						}
					}
				}


				foreach($this->it_cambio as $ind=>$itdata){

					$data=array();
					$data['cod_cli']   = $cliente;
					$data['nombre']    = $do->get('nombre');
					$data['dire1']     = $do->get('dire1');
					$data['dire2']     = $do->get('dire2');
					//$data['tipo_doc']  = 'ND';
					$data['tipo_doc']  = $tipodocu;
					$data['numero']    = $ndnumero;
					$data['fecha']     = $do->get('fecha');
					$data['monto']     = $cambio;
					$data['impuesto']  = $suma_iva;
					$data['abonos']    = $cambio;
					$data['vence']     = $do->get('fecha');
					$data['tipo_ref']  = '';
					$data['num_ref']   = '';
					$data['vendedor']  = $fcvend;
					$data['observa1']  = 'DIFERENCIA EN CAMBIO EN: '.$documentos;
					$data['observa2']  = '';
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
					//$data['tipo_doc']  = 'ND';
					$data['tipo_doc']  = $tipodocu;
					$data['numero']    = $ndnumero;
					$data['fecha']     = $do->get('fecha');
					$data['orden']     = '';
					$data['cod_cli']   = $cliente;
					$data['rifci']     = $this->datasis->dameval("SELECT TRIM(rifci) AS v FROM scli WHERE cliente=${dbcliente}");
					$data['nombre']    = $do->get('nombre');
					$data['direc']     = $do->get('dire1');
					$data['dire1']     = $do->get('dire2');
					$data['totals']    = round($cambio-$suma_iva,2);
					$data['iva']       = $suma_iva;
					$data['totalg']    = $cambio;
					//$data['vence']     = $fecha;
					$data['vence']     = $do->get('fecha');
					if(!empty($nrofc)){
						$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA FC'.$nrofc;
						if($conteo2>1){
							$data['afecta']    = '*';
							$data['fafecta']   = '0000-00-00';
						}else{
							$data['afecta']    = $nrofc;
							$data['fafecta']   = $itdata['fecha'];
						}
					}else{
						$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA '.$documentos;
						$data['observa1']  = $itdata['monto'];
						if($conteo2>1){
							$data['afecta']    = '*';
							$data['fafecta']   = '0000-00-00';
						}else{
							$data['afecta']    = $itdata['numero'];
							$data['fafecta']   = $itdata['fecha'];
						}
					}
					$data['observa2']  = '';
					$data['transac']   = $do->get('transac');
					$data['usuario']   = $do->get('usuario');
					$data['estampa']   = $do->get('estampa');
					$data['hora']      = $do->get('hora');
					$data['nfiscal']   = '';
					$data['maqfiscal'] = '';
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

					$conteo  = $conteo+1;
					$monto_itccli = $monto_itccli+$itdata['monto'];
					if($conteo>$conteo3){
						$data=array();
						$data['tipoccli'] = $ttipo_doc;
						$data['numccli']  = $do->get('numero');
						$data['cod_cli']  = $cliente;
						//$data['tipo_doc'] = 'ND';
						$data['tipo_doc'] = $tipodocu;
						$data['fecha']    = $do->get('fecha');
						$data['numero']   = $ndnumero;
						$data['abono']    = $monto_itccli;
						$data['cambio']   = $monto_itccli;
						$data['monto']    = $monto_itccli;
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
			}

			//**********************************************************
			//Verifica exentos
			//
			$numtransac = $do->get('transac');
			$origen     = 'ncdiferencia';
			$this->verificaexentos($numtransac);
			$this->ndexento($numtransac,$origen);
			//
			//**********************************************************
		}

		//DIFERENCIA EN CAMBIO VENDEDOR = DE OMEGA
		if($cambio>0 && $cobra=='OMEGA'){
			$botrcod   = 'DFCAC';
			$dbbotrcod = $this->db->escape($botrcod);
			$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
			foreach($this->it_cambio as $ind=>$itdata){
				if($itdata['monto']<=0) continue;

				$dbanumero   = $this->db->escape($itdata['numero']);
				$dbatipo_doc = $this->db->escape($itdata['tipo']);
				$fcvend      = $this->datasis->dameval("SELECT vd FROM sfac WHERE numero=${dbanumero} AND tipo_doc=${dbatipo_doc}");

				$ndnumero = 'O'.$this->datasis->fprox_numero('ndcli2',-1);

				$data=array();
				$data['cod_cli']   = $cliente;
				$data['nombre']    = $do->get('nombre');
				$data['dire1']     = $do->get('dire1');
				$data['dire2']     = $do->get('dire2');
				$data['tipo_doc']  = 'ND';
				$data['numero']    = $ndnumero;
				$data['fecha']     = $do->get('fecha');
				$data['monto']     = round($itdata['monto']-$itdata['impuesto'],2);
				//$data['monto']     = $itdata['monto'];
				//$data['impuesto']  = $itdata['impuesto'];
				//data['abonos']    = $itdata['monto'];
				$data['abonos']    = round($itdata['monto']-$itdata['impuesto'],2);
				$data['vence']     = $do->get('fecha');
				$data['tipo_ref']  = '';
				$data['num_ref']   = '';
				$data['vendedor']  = $fcvend;
				$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA: '.$itdata['tipo'].$itdata['numero'];
				$data['observa2']  = '';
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
				//$data['iva']       = $itdata['impuesto'];
				$data['totalg']    = round($itdata['monto']-$itdata['impuesto'],2);
				//$data['vence']     = $fecha;
				$data['vence']     = $do->get('fecha');
				$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA '.$itdata['tipo'].$itdata['numero'];
				$data['observa2']  = '';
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
				//$data['exento']    = $itdata['exento'];
				$data['exento']    = $itdata['impuesto'];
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
				//$data['larga']    = 'DIFERENCIA EN CAMBIO '.$itdata['tipo'].$itdata['numero'];
				//if($itdata['montasa']>0){
					//$data['precio']   = round($itdata['monto']-$itdata['impuesto'],2);
					//$data['impuesto'] = 0;
					//$data['importe']  = round($itdata['monto']-$itdata['impuesto'],2);

					////$mSQL = $this->db->insert_string('itotin', $data);
					////$ban=$this->db->simple_query($mSQL);
					////if($ban==false){ memowrite($mSQL,'ccli'); }
				//}

				//if($itdata['monadic']>0){
					//$data['precio']   = round($itdata['monto']-$itdata['impuesto'],2);
					//$data['impuesto'] = 0;
					//$data['importe']  = round($itdata['monto']-$itdata['impuesto'],2);

					////$mSQL = $this->db->insert_string('itotin', $data);
					////$ban=$this->db->simple_query($mSQL);
					////if($ban==false){ memowrite($mSQL,'ccli'); }
				//}

				//if($itdata['monredu']>0){
					//$data['precio']   = round($itdata['monto']-$itdata['impuesto'],2);
					//$data['impuesto'] = 0;
					//$data['importe']  = round($itdata['monto']-$itdata['impuesto'],2);

					////$mSQL = $this->db->insert_string('itotin', $data);
					////$ban=$this->db->simple_query($mSQL);
					////if($ban==false){ memowrite($mSQL,'ccli'); }
				//}

				$data['precio']   = round($itdata['monto']-$itdata['impuesto'],2);
				$data['impuesto'] = 0;
				$data['importe']  = round($itdata['monto']-$itdata['impuesto'],2);
				$data['sfacmonto']  = $totalg;
				$mSQL = $this->db->insert_string('itotin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				$data=array();
				$data['tipoccli'] = $ttipo_doc;
				$data['numccli']  = $do->get('numero');
				$data['cod_cli']  = $cliente;
				$data['tipo_doc'] = 'ND';
				$data['fecha']    = $itdata['fecha'];
				$data['numero']   = $ndnumero;
				$data['abono']    = $itdata['monto'];
				$data['cambio']   = $itdata['monto'];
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

			//**********************************************************
			//Verifica exentos
			//
			$numtransac = $do->get('transac');
			$origen     = 'ncdiferencia';
			$this->verificaexentos($numtransac);
			$this->ndexento($numtransac,$origen);
			//
			//**********************************************************

		}

		//En caso de cancelar una N.E.
		$smovnean=$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');
		if($smovnean=='S'){
			$dbnumero = $this->datasis->dameval('SELECT numero FROM itccli WHERE tipoccli="AB" AND transac='.$transac);
			if(!empty($dbnumero)){
				$dbtiporef = $this->datasis->dameval("SELECT tipo_ref FROM smov WHERE numero='$dbnumero'");
				if($dbtiporef=='NE'){
					$data=array();
					$data['tipoccli'] = 'AN';
					$this->db->where('transac', $transac);
					$this->db->update('itccli', $data);

					$data=array();
					$data['tipo_doc'] = 'AN';
					$this->db->where('transac', $transac);
					$this->db->update('sfpa', $data);

					$data=array();
					$data['tipo_doc'] = 'AN';
					$this->db->where('transac', $transac);
					$this->db->update('smov', $data);
				}
			}
		}

		//Campos en divisa
		$numsmov = $this->datasis->dameval("SELECT numero FROM itccli WHERE transac = '$transac'");
		$mSQL="
		UPDATE smov SET abonosd = abonos/dolarcambio WHERE numero = '$numsmov';
		";
		$this->db->query($mSQL);

		//Nueva tasa en snte
		$numsnte   = $this->datasis->dameval("SELECT num_ref FROM smov WHERE numero='$numsmov'");
		$tasanueva = $this->datasis->dameval("SELECT monto/montod FROM smov WHERE numero='$numsmov'");
		if($numsnte && $tasanueva>0){
			$this->db->query("UPDATE snte SET dolarcambio = $tasanueva WHERE numero = $numsnte");
			$this->db->query("UPDATE itsnte SET dolarcambio = $tasanueva WHERE numero = $numsnte");
			$mSQL="
			UPDATE snte SET
			stotal = stotald*dolarcambio,
			impuesto = impuestod*dolarcambio,
			gtotal = gtotald*dolarcambio
			WHERE numero = $numsnte
			";
			$this->db->query($mSQL);

			$mSQL="
			UPDATE itsnte SET
			precio = preciod*dolarcambio,
			importe = imported*dolarcambio,
			mostrado = mostradod*dolarcambio
			WHERE numero = $numsnte
			";
			$this->db->query($mSQL);

			$mSQL="
			UPDATE smov SET
			dolarcambio = $tasanueva
			WHERE num_ref = $numsnte AND abonos>0
			";
			$this->db->query($mSQL);
		}

		//En caso de ser AN dolariza campos
		if($ttipo_doc=='AN'){
			$cdolar= $this->input->post('tasaaplica');
			$tasa 	   = $this->datasis->tasadolar();
			$decimales = $this->datasis->decimalesdolar();
			$mSQL ="
				UPDATE smov
				SET

				montod      = ROUND(IF(monto=0,0,monto/$cdolar),$decimales),
				impuestod   = ROUND(IF(impuesto=0,0,impuesto/$cdolar),$decimales),
				abonosd     = ROUND(IF(abonos=0,0,abonos/$cdolar),$decimales),
				cambiod     = ROUND(IF(cambio=0,0,cambio/$cdolar),$decimales),
				reteivad    = ROUND(IF(reteiva=0,0,reteiva/$cdolar),$decimales),
				montasad    = ROUND(IF(montasa=0,0,montasa/$cdolar),$decimales),
				monredud    = ROUND(IF(monredu=0,0,monredu/$cdolar),$decimales),
				monadicd    = ROUND(IF(monadic=0,0,monadic/$cdolar),$decimales),
				tasad       = ROUND(IF(tasa=0,0,tasa/$cdolar),$decimales),
				reducidad   = ROUND(IF(reducida=0,0,reducida/$cdolar),$decimales),
				sobretasad  = ROUND(IF(sobretasa=0,0,sobretasa/$cdolar),$decimales),
				exentod     = ROUND(IF(exento=0,0,exento/$cdolar),$decimales),
				rebamontod  = ROUND(IF(rebamonto=0,0,rebamonto/$cdolar),$decimales),
				dolarcambio = $cdolar

				WHERE transac='$transac'";

			$this->db->query($mSQL);
		}
		//En caso de contener AN
		if($smovan=='S'){
			$mSQL = "SELECT COUNT(*) FROM itccli WHERE tipo_doc = 'AN' AND transac = '$transac'";
			$sql  = $this->datasis->dameval($mSQL);
			if($sql>0){
				//Modifica montos en smov
				$mSQL			 = "SELECT SUM(abono) FROM itccli WHERE tipo_doc = 'AN'  AND transac = '$transac'";
				$dbmontoan		 = $this->datasis->dameval($mSQL);
				$mSQL			 = "SELECT SUM(cambio) FROM itccli WHERE tipo_doc = 'AN' AND transac = '$transac'";
				$dbmontoancambio = $this->datasis->dameval($mSQL);
				$sumaan			 = $dbmontoan+$dbmontoancambio;

				$mSQL			 = "SELECT SUM(abono) FROM itccli WHERE tipo_doc = 'FC'  AND transac = '$transac'";
				$dbmontofc		 = $this->datasis->dameval($mSQL);
				$mSQL			 = "SELECT SUM(cambio) FROM itccli WHERE tipo_doc = 'FC' AND transac = '$transac'";
				$dbmontofccambio = $this->datasis->dameval($mSQL);
				$sumafc			 = $dbmontofc+$dbmontofccambio;

				$mSQL = "UPDATE smov SET monto = $sumafc-$sumaan WHERE tipo_doc = 'AB' AND transac = '$transac'";
				$this->db->query($mSQL);

				//Llena campos anticipo y anticipod
				$mSQL	   = "UPDATE smov SET anticipo  = $dbmontoan WHERE transac = '$transac' AND tipo_doc = 'AB'";
				$this->db->query($mSQL);
				$mSQL	   = "UPDATE smov SET anticipod = $dbmontoan/$tasahoy WHERE transac = '$transac' AND tipo_doc = 'AB'";
				$this->db->query($mSQL);

				//Ajusta otros montos
				$mSQL 		= "SELECT SUM(importe) FROM itotin WHERE transac = '$transac'";
				$montodif 	= $this->datasis->dameval($mSQL);
				$mSQL 		= "UPDATE smov SET monto   = $montodif WHERE transac  = '$transac' AND observa1 LIKE '%CAMBIO%'";
				$this->db->query($mSQL);
				$mSQL 		= "UPDATE smov SET abonos  = $montodif WHERE transac  = '$transac' AND observa1 LIKE '%CAMBIO%'";
				$this->db->query($mSQL);
				$mSQL 		= "UPDATE itccli SET monto = $montodif WHERE transac  = '$transac' AND tipo_doc IN ('ND','NC')";
				$this->db->query($mSQL);
				$mSQL 		= "UPDATE itccli SET abono = $montodif WHERE transac  = '$transac' AND tipo_doc IN ('ND','NC')";
				$this->db->query($mSQL);
				$mSQL 		= "UPDATE itccli SET cambio = $montodif WHERE transac = '$transac' AND tipo_doc IN ('ND','NC')";
				$this->db->query($mSQL);
				$mSQL 		= "UPDATE otin   SET totals = $montodif WHERE transac = '$transac'";
				$this->db->query($mSQL);
				$mSQL 		= "UPDATE otin   SET totalg = $montodif WHERE transac = '$transac'";
				$this->db->query($mSQL);

				//Cambia numccli y tipoccli del AN en itccli
				$dbnumfc = $this->datasis->dameval("SELECT numero FROM itccli WHERE transac = '$transac' AND tipo_doc = 'FC' LIMIT 1");
				$mSQL    = "SELECT numero FROM itccli WHERE transac = '$transac' AND tipo_doc = 'AN'";
				$query   = $this->db->query($mSQL);
				foreach($query->result() as $row){
					$dbnumero = $row->numero;
					$mSQL = "UPDATE itccli SET numccli = '$dbnumero' WHERE transac = '$transac' AND numero = '$dbnumero' AND tipo_doc = 'AN'";
					$this->db->query($mSQL);
					$mSQL = "UPDATE itccli SET tipo_doc= 'FC', numero = '$dbnumfc', tipoccli = 'AN' WHERE transac = '$transac' AND numero = '$dbnumero' AND tipo_doc = 'AN'";
					$this->db->query($mSQL);
				}

				//Cambia numccli y tipoccli del NC en itccli
				$dbnumfc = $this->datasis->dameval("SELECT numero FROM itccli WHERE transac = '$transac' AND tipo_doc = 'FC' LIMIT 1");
				$mSQL    = "SELECT numero FROM itccli WHERE transac = '$transac' AND tipo_doc = 'NC'";
				$query   = $this->db->query($mSQL);
				foreach($query->result() as $row){
					$dbnumero = $row->numero;
					$mSQL = "UPDATE itccli SET numero = '$dbnumero' WHERE transac = '$transac' AND tipo_doc = 'NC'";
					$this->db->query($mSQL);
					$mSQL = "UPDATE itccli SET tipo_doc= 'FC', numero = '$dbnumfc', tipoccli = 'NC' WHERE transac = '$transac' AND numero = '$dbnumero' AND tipo_doc = 'NC'";
					$this->db->query($mSQL);
				}

				//Cambia el signo de la NC
				$mSQL = "UPDATE itccli SET monto = (-1)*monto, abono = (-1)*abono WHERE transac = '$transac' AND tipoccli = 'NC'";
				$this->db->query($mSQL);
				$totalotin = $this->datasis->dameval("SELECT totalg FROM otin WHERE transac = '$transac'");
				if($totalotin<0){
					$mSQL = "UPDATE otin SET totalg = (-1)*totalg, totals = (-1)*totals WHERE transac = '$transac'";
					$this->db->query($mSQL);
				}
				$totalsmov = $this->datasis->dameval("SELECT monto FROM smov WHERE transac = '$transac' AND tipo_doc = 'NC'");
				if($totalsmov<0){
					$mSQL = "UPDATE smov SET monto = (-1)*monto, abonos = (-1)*abonos WHERE transac = '$transac' AND tipo_doc = 'NC'";
					$this->db->query($mSQL);
				}

				//Ajusta abonos en itccli
				//$abonosmov = $this->datasis->dameval("SELECT monto FROM smov WHERE transac = '$transac' AND tipo_doc = 'AB'");
				//$this->db->query("UPDATE itccli SET abono = $abonosmov WHERE transac = '$transac' AND tipoccli = 'AB'");
			}
		}

		//Ajusta la moneda correcta
		$mSQL = "SELECT id,tipo,banco FROM sfpa WHERE transac='$transac'";
		$query= $this->db->query($mSQL);
		foreach($query->result() as $row){
			$dbid   = $row->id;
			$dbtipo = $row->tipo;
			$dbbanco = $row->banco;
			if($dbtipo=='DE' ||  $dbtipo=='NC'){
				$dbmone = $this->datasis->dameval("SELECT moneda FROM banc WHERE codbanc='$dbbanco'");
				$this->db->query("UPDATE sfpa SET moneda = '$dbmone' WHERE id='$dbid'");
			}else{
			$dbmone = $this->datasis->dameval("SELECT moneda FROM tarjeta WHERE tipo='$dbtipo'");
			$this->db->query("UPDATE sfpa SET moneda = '$dbmone' WHERE id='$dbid'");
			}

		}

		//Dolarizacion de campos
		$tasa	   = $this->datasis->tasadolar();
		$decimales = $this->datasis->decimalesdolar();
		$cdolar= $this->input->post('tasaaplica');
		$mSQL="
		UPDATE smov
		SET

		montod      = ROUND(IF(monto=0,0,monto/$cdolar),$decimales),
		impuestod   = ROUND(IF(impuesto=0,0,impuesto/$cdolar),$decimales),
		abonosd     = ROUND(IF(abonos=0,0,abonos/$cdolar),$decimales),
		cambiod     = ROUND(IF(cambio=0,0,cambio/$cdolar),$decimales),
		reteivad    = ROUND(IF(reteiva=0,0,reteiva/$cdolar),$decimales),
		montasad    = ROUND(IF(montasa=0,0,montasa/$cdolar),$decimales),
		monredud    = ROUND(IF(monredu=0,0,monredu/$cdolar),$decimales),
		monadicd    = ROUND(IF(monadic=0,0,monadic/$cdolar),$decimales),
		tasad       = ROUND(IF(tasa=0,0,tasa/$cdolar),$decimales),
		reducidad   = ROUND(IF(reducida=0,0,reducida/$cdolar),$decimales),
		sobretasad  = ROUND(IF(sobretasa=0,0,sobretasa/$cdolar),$decimales),
		exentod     = ROUND(IF(exento=0,0,exento/$cdolar),$decimales),
		rebamontod  = ROUND(IF(rebamonto=0,0,rebamonto/$cdolar),$decimales),
		dolarcambio = $cdolar

		WHERE transac='$transac'";

		$this->db->query($mSQL);

		$mSQL="
		UPDATE bmov
		SET

		montod      = ROUND(IF(monto=0,0,monto/$cdolar),$decimales),
		mdivisa     = ROUND(IF(monto=0,0,monto/$cdolar),$decimales)

		WHERE transac='$transac'";

		$this->db->query($mSQL);

		//Crea otin y itotin en caso de ser NC fiscal
		if($ttipo_doc=='NC'){
			$dbtransac = $this->db->escape($do->get('transac'));
			$mSQL      = 'SELECT tipo_doc,numero,cod_cli,monto,impuesto,ROUND(monto-impuesto,2) as totals,vence,observa1,
						  observa2,montasa,monredu,monadic,exento,tasa,reducida,sobretasa
						  FROM smov WHERE transac='.$dbtransac.' AND tipo_doc NOT LIKE "%DIFERENCIA EN CAMBIO%"';
			$itsmov    = $this->datasis->damerow($mSQL);
			$dbcliente = $itsmov['cod_cli'];
			$candoc    = $this->datasis->dameval('SELECT COUNT(*) FROM itccli WHERE transac='.$dbtransac.' AND tipo_doc="FC"');
			//Llena otin
			$data=array();
			$data['tipo_doc']  = $itsmov['tipo_doc'];
			$data['numero']    = $itsmov['numero'];
			$data['fecha']     = $do->get('fecha');
			$data['orden']     = '';
			$data['cod_cli']   = $itsmov['cod_cli'];
			$data['rifci']     = $this->datasis->dameval("SELECT TRIM(rifci) AS v FROM scli WHERE cliente='$dbcliente'");
			$data['nombre']    = $do->get('nombre');
			$data['direc']     = $do->get('dire1');
			$data['dire1']     = $do->get('dire2');
			$data['totals']    = $itsmov['totals'];
			$data['iva']       = $itsmov['impuesto'];
			$data['totalg']    = $itsmov['monto'];
			$data['vence']     = $itsmov['vence'];
			$data['observa1']  = $itsmov['observa1'];
			$data['observa2']  = $itsmov['observa1'];
			$data['transac']   = $do->get('transac');
			$data['usuario']   = $do->get('usuario');
			$data['estampa']   = $do->get('estampa');
			$data['hora']      = $do->get('hora');
			$data['nfiscal']   = '';
			$data['maqfiscal'] = '';
			if($candoc>1) $data['afecta'] = '*';
			if($candoc==1)$data['afecta'] = $itsmov['numero'];
			$data['fafecta']   = $do->get('fecha');
			$data['montasa']   = $itsmov['montasa'];
			$data['monredu']   = $itsmov['monredu'];
			$data['monadic']   = $itsmov['monadic'];
			$data['tasa']      = $itsmov['tasa'];
			$data['reducida']  = $itsmov['reducida'];
			$data['sobretasa'] = $itsmov['sobretasa'];
			$data['exento']    = $itsmov['exento'];
			$data['sucu']      = $this->secu->getsucursal();
			$data['depto']     = '';
			$data['libro']     = 'S';
			$data['reduiva']   = 0;
			$data['rebamonto'] = 0;

			$mSQL = $this->db->insert_string('otin', $data);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'ccli'); }

			$smovf 	= $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
			if($smovf!='S'){
				$mSQL   = 'SELECT a.tipo_doc,a.tipoccli,a.numccli,b.codigo,b.descrip,b.observa1,a.numero,a.fecha,c.totals,
						 c.iva,c.totalg,a.monto,a.abono as abonos,c.iva as impuesto
						FROM itccli AS a
						JOIN smov AS b
						ON a.transac = b.transac
						JOIN sfac AS c
						ON c.numero = a.numero
						WHERE a.transac='.$dbtransac.'
						AND a.tipo_doc IN ("FC")';
			}else{
				$mSQL	= 'SELECT a.tipo_doc,a.tipoccli,a.numccli,b.codigo,b.descrip,b.observa1,a.numero,
						a.fecha,b.monto totals,b.impuesto iva,b.monto totalg,b.monto,b.abonos,b.impuesto
						FROM itccli  AS a
						JOIN smov  AS b  ON a.transac = b.transac
						WHERE a.transac='.$dbtransac.'  AND a.tipo_doc IN ("GI")';
			}

			$itccli = $this->db->query($mSQL);
			foreach($itccli->result() AS $row){
				$data=array();
				$data['tipo_doc'] = $row->tipoccli;
				$data['numero']   = $row->numccli;
				$data['codigo']   = $row->codigo;
				$data['descrip']  = $row->descrip;
				$data['transac']  = $do->get('transac');
				$data['usuario']  = $do->get('usuario');
				$data['estampa']  = $do->get('estampa');
				$data['hora']     = $do->get('hora');
				$data['cantidad'] = 1;
				$data['larga']    = $row->observa1;
				$data['afecta']   = $row->numero;
				$data['fafecta']  = $row->fecha;
				//$data['precio']   = $row->monto-$row->impuesto;
				$data['precio']   = $row->abonos;
				$data['impuesto'] = $row->impuesto;
				$data['importe']  = $row->abonos;

				$mSQL = $this->db->insert_string('itotin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
			}


			//Verifica exentos
			$numtransac = $do->get('transac');
			$origen     = 'ncfiscal';
			$this->verificaexentos($numtransac);
			//$this->ndexento($numtransac,$origen);

		}

		//Actualiza base anticipo

		if ($ttipo_doc=='AN'){

		$mSQL = "SELECT sum(itmonto2) as itmonto2 FROM sfpa WHERE transac=$transac";
		$montoanti = $this->datasis->dameval($mSQL);

		//$this->db->query("UPDATE smov SET monto=$montoanti, montod=$montoanti/$tasa WHERE transac=$transac");

		}


		//IGFTP
		$tipo_rete = $this->datasis->traevalor('CONTRIBUYENTE');
		if($tipo_rete == 'ESPECIAL'){
			$transac = $do->get('transac');
			$this->igtfp($transac);
		}

		//Para financiadora
		if($smovf=='S'){
			$dbtransac	= $this->db->escape($transac);
			$arraygi	= array();
			$giros		= '';

			//Ajusta monto en itccli
			$mSQL = "UPDATE itccli SET abono = abono-ppago WHERE transac=${dbtransac} AND tipoccli='AB' AND tipo_doc='GI'";
			$this->db->query($mSQL);

			//Recorre giros en itccli
			$mSQL	= "SELECT numero FROM itccli WHERE transac=${dbtransac} AND tipoccli='AB' AND tipo_doc='GI'";
			$sql	= $this->db->query($mSQL);
			if($sql->num_rows()>0){
				foreach($sql->result() as $row){
					$dbgiro = $this->db->escape($row->numero);

					$mSQL 	= "SELECT SUM(abono) FROM itccli WHERE tipo_doc = 'GI' AND numero = ${dbgiro}";
					$totaab = floatval($this->datasis->dameval($mSQL));
					if($totaab>0){
						//Ajusta ab de giros en smov
						$mSQL = "UPDATE smov SET abonos = $totaab, abonosd = $totaab WHERE numero = ${dbgiro} AND tipo_doc='GI'";
						$this->db->query($mSQL);
					}

					$nrodoc = trim($row->numero);
					$giros .= 'GI'.$nrodoc.',';
					$arraygi[]=$nrodoc;
				}

				if(!empty($arraygi)){
					$this->creancinteres($do,$arraygi,$giros,$transac);
				}
			}

			//Recorre facturas en itccli
			$mSQL	= "SELECT numero FROM itccli WHERE transac=${dbtransac} AND tipoccli IN ('AB','AN') AND tipo_doc='FC'";
			$sql	= $this->db->query($mSQL);
			if($sql->num_rows()>0){
				foreach($sql->result() as $row){
					$dbfc = $this->db->escape($row->numero);

					$mSQL 		= "SELECT SUM(abono) FROM itccli WHERE tipo_doc = 'FC' AND numero = ${dbfc} AND tipoccli IN ('AB','AN')";
					$totaabfc 	= floatval($this->datasis->dameval($mSQL));
					if($totaabfc>0){
						//Ajusta ab de giros en smov
						$mSQL = "UPDATE smov SET abonos = $totaabfc, abonosd = $totaabfc WHERE numero = ${dbfc} AND tipo_doc='FC'";
						$this->db->query($mSQL);
					}
				}
			}

			//Ajusta monto de AB en smov
			$mSQL 	= "SELECT SUM(abono) FROM itccli WHERE tipo_doc IN ('GI','FC') AND transac = ${dbtransac} AND tipoccli IN ('AB','AN')";
			$abmonto= floatval($this->datasis->dameval($mSQL));
			if($abmonto>0){
				$mSQL = "UPDATE smov SET monto = $abmonto, montod = $abmonto WHERE transac = ${dbtransac} AND tipo_doc='AB'";
				$this->db->query($mSQL);
			}
		}
		//Fin para financiadora

		//***************************************
		//IGTF asumido

		//Valores
		$transac  	= $do->get('transac');
		$asumido  	= $do->get('asumido');
		$dbtransac	= $this->db->escape($transac);
		$ids 		= [];
		$montsfpa	= [];
		$msmov		= 0;
		$mitmont2	= 0;
		$docs		= '';

		//Query inicial
		$mSQL ="SELECT a.cod_cli, b.nombre, a.dire1, a.numero, a.fecha, a.monto, a.usuario, a.estampa, a.hora, a.dolarcambio
				FROM smov AS a
				LEFT JOIN scli AS b ON a.cod_cli = b.cliente
				WHERE a.transac = ${dbtransac}
				AND a.tipo_doc = 'AB'";

		$rsmov	= $this->datasis->damerow($mSQL);
		if(!empty($rsmov)){
			$abono	= floatval($rsmov['monto']);
		}else{
			$abono = 0;
		}


		//Decide si el IGTF es asumido
		if($asumido == 'S' && $abono > 0){
			//Determina los registros a modificar
			$mSQL = "SELECT id FROM smov WHERE transac = ${dbtransac} AND tipo_doc = 'AB'";
			$ids['smov'][]= intval($this->datasis->dameval($mSQL));

			$mSQL	= "SELECT id FROM sfpa WHERE transac = ${dbtransac} AND moneda != 'VES' AND tipo NOT IN ('TX','PI')";
			$query	= $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$ids['sfpa'][]= intval($row->id);
				}
			}

			//Modifica registros existentes
			if(!empty($ids)){
				//Modifica sfpa
				foreach($ids as $tabla => $nroid){
					if($tabla == 'sfpa'){
						foreach($nroid as $nroid){
							//$this->db->set('monto', 'monto*1.03', FALSE);
							$this->db->set('percepcion', 3);
							$this->db->set('igtf', 'round((monto*3)/100,2)', FALSE);
							$this->db->where('id', $nroid);
							$this->db->update($tabla);
						}
					}
				}

				//Modifica abono en smov
				$mSQL = "SELECT igtf, itmonto2 FROM sfpa WHERE transac = ${dbtransac} AND igtf > 0";
				$query= $this->db->query($mSQL);
				if($query->num_rows() > 0){
					foreach($query->result() as $row){
						$montsfpa[]	= floatval($row->igtf);
						$itmonto2	= floatval($row->itmonto2);
						$mitmont2	= floatval($mitmont2+$itmonto2);
					}

					if(!empty($montsfpa)){
						foreach($montsfpa as $row){
							$msmov = floatval($msmov+$row);
						}

						if($msmov > 0){
							$msmov = round($msmov, 2);
							foreach($ids as $tabla => $nroid){
								if($tabla == 'smov'){
									foreach($nroid as $nroid){
										$this->db->set('monto', "monto+$msmov", FALSE);
										$this->db->set('igtfp', $msmov);
										$this->db->where('id', $nroid);
										$this->db->update('smov');
									}
								}
							}
						}
					}
				}

				//Agrega items en sfpa
				if($msmov > 0){
					$dolar = floatval($rsmov['dolarcambio']);
					$montod= floatval($msmov/$dolar);

					//Inserta tipo PI
					$data = [
						'tipo_doc'	=> 'AB',
						'numero'	=> trim($rsmov['numero']),
						'tipo'		=> 'PI',
						'monto'		=> floatval((-1)*$msmov),
						'fecha'		=> trim($rsmov['fecha']),
						'f_factura'	=> trim($rsmov['fecha']),
						'cod_cli'	=> trim($rsmov['cod_cli']),
						'cobrador'	=> trim($this->datasis->dameval("SELECT cobrador FROM sfpa WHERE transac = ${dbtransac} LIMIT 1")),
						'cobro'		=> trim($rsmov['fecha']),
						'cambio'	=> 1,
						'transac'	=> trim($transac),
						'usuario'	=> trim($rsmov['usuario']),
						'estampa'	=> trim($rsmov['estampa']),
						'hora'		=> trim($rsmov['hora']),
						'moneda'	=> 'VES',
						'montod'	=> $montod,
						'itmonto2'	=> floatval((-1)*$msmov),
						'nrlote'	=> 0,
						'dpauto'	=> 'N'
					];

					$this->db->insert('sfpa', $data);

					//Inserta tipo TX
					$data = [
						'tipo_doc'	=> 'AB',
						'numero'	=> trim($rsmov['numero']),
						'tipo'		=> 'TX',
						'monto'		=> $msmov,
						'fecha'		=> trim($rsmov['fecha']),
						'f_factura'	=> trim($rsmov['fecha']),
						'cod_cli'	=> trim($rsmov['cod_cli']),
						'cobrador'	=> trim($this->datasis->dameval("SELECT cobrador FROM sfpa WHERE transac = ${dbtransac} LIMIT 1")),
						'cobro'		=> trim($rsmov['fecha']),
						'cambio'	=> 1,
						'transac'	=> trim($transac),
						'usuario'	=> trim($rsmov['usuario']),
						'estampa'	=> trim($rsmov['estampa']),
						'hora'		=> trim($rsmov['hora']),
						'moneda'	=> 'VES',
						'montod'	=> $montod,
						'itmonto2'	=> $msmov,
						'nrlote'	=> 0,
						'dpauto'	=> 'N'
					];

					$this->db->insert('sfpa', $data);

					//Iserta data en pigtf
					$data = [
						'numero'	=> $this->datasis->fprox_numero('nigtf'),
						'fecha'		=> trim($rsmov['fecha']),
						'tipo_doc'	=> 'AB',
						'no_doc'	=> trim($rsmov['numero']),
						'cod_cli'	=> trim($rsmov['cod_cli']),
						'base_imp'	=> $mitmont2,
						'tasa'		=> 3,
						'percepcion'=> $msmov,
						'transac'	=> trim($transac)
					];

					$this->db->insert('pigtf', $data);

					//Crea ND sprm
					$mSQL = "SELECT tipo_doc, numero FROM itccli WHERE transac = ${dbtransac} AND tipoccli = 'AB'";
					$query= $this->db->query($mSQL);
					if($query->num_rows() > 0){
						foreach($query->result() as $row){
							$docs .= trim($row->tipo_doc.$row->numero);
						}
					}

					$data = [
						'tipo_doc'	=> 'ND',
						'numero'	=> 'P'.$this->datasis->fprox_numero('npigtf',-1),
						'cod_prv'	=> 'PIGTF',
						'nombre'	=> 'IGTF PERCIBIDO POR ENTERAR',
						'fecha'		=> trim($rsmov['fecha']),
						'monto'		=> $msmov,
						'impuesto'	=> 0,
						'vence'		=> date('Ymd',mktime(0, 0, 0, substr($rsmov['fecha'],5,2)+1, 3, substr($rsmov['fecha'],0,4))),
						'observa1'	=> 'PIGTF VTAS M.E, '.$docs,
						'tipo_op'	=> '',
						'reten'		=> 0,
						'ppago'		=> 0,
						'control'	=> '',
						'cambio'	=> 0,
						'mora'		=> 0,
						'abonos'	=> 0,
						'transac'	=> trim($transac),
						'usuario'	=> trim($rsmov['usuario']),
						'estampa'	=> trim($rsmov['estampa']),
						'hora'		=> trim($rsmov['hora'])
					];

					$this->db->insert('sprm', $data);

					//Crea ND en itccli
					$ndnumero = 'G'.$this->datasis->fprox_numero('ndpigtf',-1);

					$data = [
						'numccli'	=> trim($rsmov['numero']),
						'tipoccli'	=> 'AB',
						'cod_cli'	=> trim($rsmov['cod_cli']),
						'tipo_doc'	=> 'ND',
						'numero'	=> $ndnumero,
						'fecha'		=> trim($rsmov['fecha']),
						'monto'		=> $msmov,
						'abono'		=> $msmov,
						'ppago'		=> 0,
						'reten'		=> 0,
						'cambio'	=> 0,
						'mora'		=> 0,
						'transac'	=> trim($transac),
						'usuario'	=> trim($rsmov['usuario']),
						'estampa'	=> trim($rsmov['estampa']),
						'hora'		=> trim($rsmov['hora']),
						'reteiva'	=> 0,
						'abonod'	=> 0,
						'gtoadmon'	=> 0
					];

					$this->db->insert('itccli', $data);

					//Crea ND en smov
					$data = [
						'cod_cli'		=> trim($rsmov['cod_cli']),
						'nombre'		=> trim($rsmov['nombre']),
						'dire1'			=> trim($rsmov['dire1']),
						'tipo_doc'		=> 'ND',
						'numero'		=> $ndnumero,
						'fecha'			=> trim($rsmov['fecha']),
						'monto'			=> $msmov,
						'impuesto'		=> 0,
						'abonos'		=> $msmov,
						'vence'			=> trim($rsmov['fecha']),
						'observa1'		=> 'IGTFP PERCIBIDO',
						'fecha_op'		=> trim($rsmov['fecha']),
						'codigo'		=> 'IGTFP',
						'descrip'		=> 'IGTFP PERCIBIDO',
						'transac'		=> trim($transac),
						'usuario'		=> trim($rsmov['usuario']),
						'estampa'		=> trim($rsmov['estampa']),
						'hora'			=> trim($rsmov['hora']),
						'reteiva'		=> 0,
						'montasa'		=> 0,
						'monredu'		=> 0,
						'monadic'		=> 0,
						'tasa'			=> 0,
						'reducida'		=> 0,
						'sobretasa'		=> 0,
						'exento'		=> 0,
						'reduiva'		=> 0,
						'rebamonto'		=> 0,
						'moneref'		=> 0,
						'dolar'			=> 0,
						'dolarcambio'	=> $dolar,
						'impuestod'		=> 0,
						'abonosd'		=> $montod,
						'cambiod'		=> 0,
						'reteivad'		=> 0,
						'montasad'		=> 0,
						'monredud'		=> 0,
						'monadicd'		=> 0,
						'tasad'			=> 0,
						'reducidad'		=> 0,
						'sobretasad'	=> 0,
						'exentod'		=> 0,
						'rebamontod'	=> 0,
						'preabonod'		=> 0,
						'mascara'		=> 0,
						'montobs'		=> 0,
						'igtfp'			=> 0,
						'montoprv'		=> 0,
						'dolarcambio2'	=> 0,
						'reparto'		=> 0
					];

					$this->db->insert('smov', $data);

					//Crea ND en bmov
					$mSQL = "SELECT COUNT(*) FROM bmov WHERE transac = ${dbtransac}";
					$ebmov= floatval($this->datasis->dameval($mSQL));

					if($ebmov > 0){
						$data = [
							'codbanc'	=> 'DF',
							'moneda'	=> 'VES',
							'numcuent'	=> 'IGTFP PERCIBIDO',
							'banco'		=> 'CAJA',
							'saldo'		=> 0,
							'tipo_op'	=> 'ND',
							'numero'	=> $this->datasis->fprox_numero('nBANDF'),
							'fecha'		=> trim($rsmov['fecha']),
							'clipro'	=> 'C',
							'codcp'		=> trim($rsmov['cod_cli']),
							'nombre'	=> trim($rsmov['nombre']),
							'monto'		=> $msmov,
							'concepto'	=> 'IGTFP PERCIBIDO',
							'concilia'	=> '0000-00-00',
							'liable'	=> 'S',
							'transac'	=> trim($transac),
							'usuario'	=> trim($rsmov['usuario']),
							'estampa'	=> trim($rsmov['estampa']),
							'hora'		=> trim($rsmov['hora']),
							'anulado'	=> 'N',
							'mdivisa'	=> 0,
							'montod'	=> 0,
							'saldod'	=> 0,
							'montobs'	=> 0,
							'igtfp'		=> 0,
							'montoprv'	=> 0,
							'nrlote'	=> 0,
							'montodc'	=> 0
						];

						$this->db->insert('bmov', $data);
					}
				}
			}
		}

		//Fin IGTF asumido
		//***************************************

		//***************************************
		//Fecha de AB anterior
		if($fechante == 'S'){
			//Variables
			$transac	= $do->get('transac');
			$dbtransac	= $this->db->escape($transac);
			$arrayitccli= [];
			$arrayitotin= [];
			$arrayotin	= [];
			$tasad		= $this->datasis->tasadolarfecha($fechadp);
			$docsafecta = '';
			$nroafecta	= 0;
			$nrogiros	= [];

			//Query inicial
			$mSQL= "SELECT a.numccli, a.tipoccli, a.cod_cli, b.rifci, b.nombre, b.dire11, a.tipo_doc, a.numero, a.fecha,
					a.monto, a.abono, a.cambio, a.transac, a.estampa, a.hora, a.usuario
					FROM itccli AS a
					JOIN scli AS b ON a.cod_cli = b.cliente
					WHERE a.transac = ${dbtransac} AND a.tipo_doc IN ('FC','GI') AND a.cambio > 0";
			$query	= $this->db->query($mSQL);
			if($query->num_rows() > 0){
				####################
				### PRIMERA FASE ###
				####################

				//Llena arreglo con los datos de los doc afectados
				foreach($query->result() as $row){
					$arrayitccli['numccli'][]	= trim($row->numccli);
					$arrayitccli['tipoccli'][]	= trim($row->tipoccli);
					$arrayitccli['cod_cli'][]	= trim($row->cod_cli);
					$arrayitccli['rifci'][]		= trim($row->rifci);
					$arrayitccli['nombre'][]	= trim($row->nombre);
					$arrayitccli['dire11'][]	= trim($row->dire11);
					$arrayitccli['tipo_doc'][]	= trim($row->tipo_doc);
					$arrayitccli['numero'][]	= trim($row->numero);
					$arrayitccli['fecha'][]		= trim($row->fecha);
					$arrayitccli['monto'][]		= floatval($row->monto);
					$arrayitccli['abono'][]		= floatval($row->abono);
					$arrayitccli['cambio'][]	= floatval($row->cambio);
					$arrayitccli['transac'][]	= trim($row->transac);
					$arrayitccli['estampa']		= trim($row->estampa);
					$arrayitccli['hora'][]		= trim($row->hora);
					$arrayitccli['usuario'][]	= trim($row->usuario);
				}

				//Llenar tablas
				$num_elementos = count($arrayitccli['numccli']);
				for ($i = 0; $i < $num_elementos; $i++) {
					$ndnumero = 'A'.$this->datasis->fprox_numero('ndclia',-1);

					//Llena itccli
					$data = [
						'numccli'	=> $arrayitccli['numccli'][$i],
						'tipoccli'	=> $arrayitccli['tipoccli'][$i],
						'cod_cli'	=> $arrayitccli['cod_cli'][$i],
						'tipo_doc'	=> 'ND',
						'numero'	=> $ndnumero,
						'fecha'		=> $do->get('fechadp'),
						'monto'		=> $arrayitccli['cambio'][$i],
						'abono'		=> $arrayitccli['cambio'][$i],
						'ppago'		=> 0,
						'reten'		=> 0,
						'cambio'	=> $arrayitccli['cambio'][$i],
						'mora'		=> 0,
						'transac'	=> trim($transac),
						'usuario'	=> trim($arrayitccli['usuario'][$i]),
						'estampa'	=> date('Y-m-d'),
						'hora'		=> trim($arrayitccli['hora'][$i]),
						'reteiva'	=> 0,
						'abonod'	=> floatval(round($arrayitccli['cambio'][$i]/$tasad,2)),
						'gtoadmon'	=> 0
					];

					$this->db->insert('itccli', $data);

					//Llena itotin
					$data = [
						'tipo_doc'	=> 'OC',
						'numero'	=> $ndnumero,
						'codigo'	=> 'DFCAC',
						'descrip'	=> 'DIFERENCIA /CAMBIO CLIENTES',
						'precio'	=> $arrayitccli['cambio'][$i],
						'impuesto'	=> 0,
						'importe'	=> $arrayitccli['cambio'][$i],
						'transac'	=> trim($transac),
						'usuario'	=> trim($arrayitccli['usuario'][$i]),
						'estampa'	=> date('Y-m-d'),
						'hora'		=> trim($arrayitccli['hora'][$i]),
						'cantidad'	=> 1,
						'larga'		=> 'DIFERENCIA EN CAMBIO '.$arrayitccli['tipo_doc'][$i].$arrayitccli['numero'][$i],
						'afecta'	=> $arrayitccli['numero'][$i]
					];

					$this->db->insert('itotin', $data);

					//Llena otin
					$data = [
						'tipo_doc'	=> 'OC',
						'numero'	=> $ndnumero,
						'fecha'		=> $do->get('fechadp'),
						'cod_cli'	=> $arrayitccli['cod_cli'][$i],
						'rifci'		=> $arrayitccli['rifci'][$i],
						'nombre'	=> $arrayitccli['nombre'][$i],
						'direc'		=> $arrayitccli['dire11'][$i],
						'totals'	=> $arrayitccli['cambio'][$i],
						'iva'		=> 0,
						'totalg'	=> $arrayitccli['cambio'][$i],
						'vence'		=> date('Y-m-d'),
						'observa1'	=> 'DIFERENCIA EN CAMBIO PARA '.$arrayitccli['tipo_doc'][$i].$arrayitccli['numero'][$i],
						'transac'	=> trim($transac),
						'usuario'	=> trim($arrayitccli['usuario'][$i]),
						'estampa'	=> date('Y-m-d'),
						'hora'		=> trim($arrayitccli['hora'][$i]),
						'afecta'	=> $arrayitccli['numero'][$i],
						'fafecta'	=> $arrayitccli['fecha'][$i],
						'montasa'	=> $arrayitccli['cambio'][$i],
						'monredu'	=> 0,
						'monadic'	=> 0,
						'tasa'		=> 0,
						'reducida'	=> 0,
						'sobretasa'	=> 0,
						'exento'	=> 0,
						'libro'		=> 'S',
						'reduiva'	=> 0,
						'rebamonto'	=> 0
					];

					$this->db->insert('otin', $data);

					//Llena smov
					$data = [
						'cod_cli'		=> $arrayitccli['cod_cli'][$i],
						'nombre'		=> $arrayitccli['nombre'][$i],
						'dire1'			=> $arrayitccli['dire11'][$i],
						'tipo_doc'		=> 'ND',
						'numero'		=> $ndnumero,
						'fecha'			=> $do->get('fechadp'),
						'monto'			=> $arrayitccli['cambio'][$i],
						'impuesto'		=> 0,
						'abonos'		=> $arrayitccli['cambio'][$i],
						'vence'			=> $do->get('fechadp'),
						'tipo_ref'		=> $arrayitccli['tipo_doc'][$i],
						'num_ref'		=> $arrayitccli['numero'][$i],
						'observa1'		=> 'DIFERENCIA EN CAMBIO POR FACTURAR '.$arrayitccli['tipo_doc'][$i].$arrayitccli['numero'][$i],
						'fecha_op'		=> date('Y-m-d'),
						'codigo'		=> 'DFCPF',
						'descrip'		=> 'DIFERENCIA CAMBIO POR FACTURAR',
						'control'		=> $this->datasis->fprox_numero('nsmov'),
						'transac'		=> trim($transac),
						'usuario'		=> trim($arrayitccli['usuario'][$i]),
						'estampa'		=> date('Y-m-d'),
						'hora'			=> trim($arrayitccli['hora'][$i]),
						'cambio'		=> 0,
						'mora'			=> 0,
						'reteiva'		=> 0,
						'montasa'		=> 0,
						'monredu'		=> 0,
						'monadic'		=> 0,
						'tasa'			=> 0,
						'reducida'		=> 0,
						'sobretasa'		=> 0,
						'exento'		=> $arrayitccli['cambio'][$i],
						'sucursal'		=> '00',
						'reduiva'		=> 0,
						'rebamonto'		=> 0,
						'moneref'		=> 'VES',
						'dolar'			=> 0,
						'dolarcambio'	=> $tasad,
						'montod'		=> floatval(round($arrayitccli['cambio'][$i]/$tasad,2)),
						'impuestod'		=> 0,
						'abonosd'		=> floatval(round($arrayitccli['cambio'][$i]/$tasad,2)),
						'cambiod'		=> 0,
						'reteivad'		=> 0,
						'montasad'		=> 0,
						'monredud'		=> 0,
						'monadicd'		=> 0,
						'tasad'			=> 0,
						'reducidad'		=> 0,
						'sobretasad'	=> 0,
						'exentod'		=> floatval(round($arrayitccli['cambio'][$i]/$tasad,2)),
						'rebamontod'	=> 0,
						'preabonod'		=> 0,
						'mascara'		=> 'VES',
						'montobs'		=> 0,
						'igtfp'			=> 0,
						'montoprv'		=> 0,
						'dolarcambio2'	=> 0,
						'reparto'		=> 0,
						'asumido'		=> 'N',
						'fechadp'		=> $do->get('fechadp')
					];

					$this->db->insert('smov', $data);
				}

				//Ajusta fechas en bmov
				$this->db->set('fecha', $do->get('fechadp'));
				$this->db->where('transac', $transac);
				$this->db->update('bmov');

				//Ajusta fechas en sfpa
				$this->db->set('fecha', $do->get('fechadp'));
				$this->db->set('f_factura', $do->get('fechadp'));
				$this->db->set('cobro', $do->get('fechadp'));
				$this->db->where('transac', $transac);
				$this->db->update('sfpa');

				//Ajusta fechas de AB en smov
				$this->db->set('fecha', $do->get('fechadp'));
				$this->db->set('vence', $do->get('fechadp'));
				$this->db->where('transac', $transac);
				$this->db->where('tipo_doc', 'AB');
				$this->db->update('smov');

				####################
				### SEGUNDA FASE ###
				####################

				//Query inicial
				$mSQL= "SELECT a.numero, a.afecta,
						(SELECT tipo_doc
						FROM itccli
						WHERE transac = a.transac AND numero = a.afecta) tipo,
						a.precio, a.impuesto, a.importe, a.usuario, a.hora, b.cod_cli, b.rifci, b.nombre, b.direc
						FROM itotin AS a
						LEFT JOIN otin AS b ON a.transac = b.transac
						WHERE a.transac = ${dbtransac} AND a.tipo_doc = 'OC' AND a.numero LIKE 'A%'
						GROUP BY a.numero";

				$query	= $this->db->query($mSQL);

				if($query->num_rows() > 0){
					//Llena arreglo con los datos de los doc afectados
					foreach($query->result() as $row){
						$arrayitotin['numero'][]	= trim($row->numero);
						$arrayitotin['afecta'][]	= trim($row->afecta);
						$arrayitotin['tipo'][]		= trim($row->tipo);
						$arrayitotin['precio'][]	= floatval($row->precio);
						$arrayitotin['impuesto'][]	= floatval($row->impuesto);
						$arrayitotin['importe'][]	= floatval($row->importe);
						$arrayitotin['usuario'][]	= trim($row->usuario);
						$arrayitotin['hora'][]		= trim($row->hora);
						$arrayitotin['cod_cli'][]	= trim($row->cod_cli);
						$arrayitotin['rifci'][]		= trim($row->rifci);
						$arrayitotin['nombre'][]	= trim($row->nombre);
						$arrayitotin['direc'][]		= trim($row->direc);
					}

					$nroafecta = $query->num_rows();

					//Valores
					$newtransac = $this->datasis->fprox_numero('ntransa');
					$newnrond 	= $this->datasis->fprox_numero('ndcli');

					$num_elementos = count($arrayitotin['afecta']);
					for ($i = 0; $i < $num_elementos; $i++) {
						//Llena NC en smov
						$data = [
							'cod_cli'		=> $arrayitotin['cod_cli'][$i],
							'nombre'		=> $arrayitotin['nombre'][$i],
							'dire1'			=> $arrayitotin['direc'][$i],
							'tipo_doc'		=> 'NC',
							'numero'		=> $arrayitotin['numero'][$i],
							'fecha'			=> date('Y-m-d'),
							'monto'			=> $arrayitotin['importe'][$i],
							'impuesto'		=> $arrayitotin['impuesto'][$i],
							'abonos'		=> $arrayitotin['importe'][$i],
							'vence'			=> $do->get('fechadp'),
							'tipo_ref'		=> 'ND',
							'num_ref'		=> $newnrond,
							'observa1'		=> 'DIFERENCIA EN CAMBIO CAUSADA FACTURADA'.$arrayitotin['tipo'][$i].$arrayitotin['afecta'][$i],
							'observa2'		=> 'CORRECCION MONETARIA',
							'fecha_op'		=> date('Y-m-d'),
							'codigo'		=> 'DFCPF',
							'descrip'		=> 'DIFERENCIA CAMBIO POR FACTURAR',
							'control'		=> $this->datasis->fprox_numero('nsmov'),
							'transac'		=> $newtransac,
							'usuario'		=> $arrayitotin['usuario'][$i],
							'estampa'		=> date('Y-m-d'),
							'hora'			=> $arrayitotin['hora'][$i],
							'cambio'		=> 0,
							'mora'			=> 0,
							'reteiva'		=> 0,
							'montasa'		=> 0,
							'monredu'		=> 0,
							'monadic'		=> 0,
							'tasa'			=> 0,
							'reducida'		=> 0,
							'sobretasa'		=> 0,
							'exento'		=> $arrayitotin['precio'][$i],
							'sucursal'		=> '00',
							'reduiva'		=> 0,
							'rebamonto'		=> 0,
							'moneref'		=> 'VES',
							'dolar'			=> 0,
							'dolarcambio'	=> $tasad,
							'montod'		=> floatval(round($arrayitotin['importe'][$i]/$tasad,2)),
							'impuestod'		=> 0,
							'abonosd'		=> floatval(round($arrayitotin['importe'][$i]/$tasad,2)),
							'cambiod'		=> 0,
							'reteivad'		=> 0,
							'montasad'		=> 0,
							'monredud'		=> 0,
							'monadicd'		=> 0,
							'tasad'			=> 0,
							'reducidad'		=> 0,
							'sobretasad'	=> 0,
							'exentod'		=> floatval(round($arrayitotin['importe'][$i]/$tasad,2)),
							'rebamontod'	=> 0,
							'preabonod'		=> 0,
							'mascara'		=> 'VES',
							'montobs'		=> 0,
							'igtfp'			=> 0,
							'montoprv'		=> 0,
							'dolarcambio2'	=> 0,
							'reparto'		=> 0,
							'asumido'		=> 'N',
							'fechadp'		=> $do->get('fechadp')
						];

						$this->db->insert('smov', $data);

						//Llena itotin
						$data = [
							'tipo_doc'	=> 'ND',
							'numero'	=> $newnrond,
							'codigo'	=> 'DFCAC',
							'descrip'	=> 'AJUSTE DE PRECIO POR DIFERENCIA CAMBIARIA '.$arrayitotin['tipo'][$i].$arrayitotin['afecta'][$i],
							'precio'	=> $arrayitotin['precio'][$i],
							'impuesto'	=> $arrayitotin['impuesto'][$i],
							'importe'	=> $arrayitotin['importe'][$i],
							'transac'	=> $newtransac,
							'usuario'	=> $arrayitotin['usuario'][$i],
							'estampa'	=> date('Y-m-d'),
							'hora'		=> $arrayitotin['hora'][$i],
							'cantidad'	=> 1,
							'larga'		=> $arrayitotin['tipo'][$i].$arrayitotin['afecta'][$i],
							'afecta'	=> $arrayitotin['afecta'][$i],
							'fafecta'	=> date('Y-m-d'),
							'origen'	=> $arrayitotin['tipo'][$i].$arrayitotin['afecta'][$i]
						];

						$this->db->insert('itotin', $data);

						$docsafecta .= ','.$arrayitotin['tipo'][$i].$arrayitotin['afecta'][$i];

						//Solo para GI. Aplica en cuarta fase
						if($arrayitotin['tipo'][$i]=='GI'){
							$nrogiros[] = $arrayitotin['afecta'][$i];
						}
					}

					#######################
					### TERCERA FASE 	###
					### ND FISCAL UNICA ###
					#######################

					//Query inicial
					$mSQL= "SELECT a.cod_cli, a.rifci, a.nombre, a.direc, SUM(a.totals) precio, SUM(a.iva) impuesto,
							SUM(a.totalg) importe, a.usuario, a.hora,
							(SELECT tipo_doc
							FROM itccli
							WHERE transac = a.transac AND numero = a.afecta) tipo, a.afecta
							FROM otin AS a
							WHERE a.transac = ${dbtransac} AND a.numero LIKE 'A%' AND a.tipo_doc = 'OC'";

					$query	= $this->db->query($mSQL);
					if($query->num_rows() > 0){
						//Llena arreglo con los datos de los doc afectados
						foreach($query->result() as $row){
							$arrayotin['cod_cli'][]		= trim($row->cod_cli);
							$arrayotin['rifci'][]		= trim($row->rifci);
							$arrayotin['nombre'][]		= trim($row->nombre);
							$arrayotin['direc'][]		= trim($row->direc);
							$arrayotin['precio'][]		= floatval($row->precio);
							$arrayotin['impuesto'][]	= floatval($row->impuesto);
							$arrayotin['importe'][]		= floatval($row->importe);
							$arrayotin['usuario'][]		= trim($row->usuario);
							$arrayotin['hora'][]		= trim($row->hora);
							$arrayotin['tipo'][]		= trim($row->tipo);
							$arrayotin['afecta'][]		= trim($row->afecta);
						}

						$num_elementos = count($arrayotin['afecta']);
						for ($i = 0; $i < $num_elementos; $i++) {
							//Llena otin
							if($nroafecta > 1){
								$af = '*';
							}else{
								$af = $arrayotin['afecta'][$i];
							}

							$data = [
								'tipo_doc'	=> 'ND',
								'numero'	=> $newnrond,
								'fecha'		=> date('Y-m-d'),
								'cod_cli'	=> $arrayotin['cod_cli'][$i],
								'rifci'		=> $arrayotin['rifci'][$i],
								'nombre'	=> $arrayotin['nombre'][$i],
								'direc'		=> $arrayotin['direc'][$i],
								'totals'	=> $arrayotin['precio'][$i],
								'iva'		=> $arrayotin['impuesto'][$i],
								'totalg'	=> $arrayotin['importe'][$i],
								'vence'		=> date('Y-m-d'),
								'observa1'	=> 'DIFERENCIA EN CAMBIO '.$arrayotin['tipo'][$i].$arrayotin['afecta'][$i],
								'transac'	=> $newtransac,
								'usuario'	=> $arrayotin['usuario'][$i],
								'estampa'	=> date('Y-m-d'),
								'hora'		=> $arrayotin['hora'][$i],
								'afecta'	=> $af,
								'fafecta'	=> date('Y-m-d'),
								'montasa'	=> $arrayotin['precio'][$i],
								'monredu'	=> 0,
								'monadic'	=> 0,
								'tasa'		=> 0,
								'reducida'	=> 0,
								'sobretasa'	=> 0,
								'exento'	=> $arrayotin['precio'][$i],
								'libro'		=> 'S',
								'reduiva'	=> 0,
								'rebamonto'	=> 0
							];

							$this->db->insert('otin', $data);

							//Llena ND en smov
							$data = [
								'cod_cli'		=> $arrayotin['cod_cli'][$i],
								'nombre'		=> $arrayotin['nombre'][$i],
								'dire1'			=> $arrayotin['direc'][$i],
								'tipo_doc'		=> 'ND',
								'numero'		=> $newnrond,
								'fecha'			=> date('Y-m-d'),
								'monto'			=> $arrayotin['importe'][$i],
								'impuesto'		=> $arrayotin['impuesto'][$i],
								'abonos'		=> $arrayotin['importe'][$i],
								'vence'			=> date('Y-m-d'),
								'tipo_ref'		=> '',
								'num_ref'		=> '',
								'observa1'		=> 'AJUSTE MONETARIO '.$docsafecta,
								'observa2'		=> 'CORRECCION MONETARIA',
								'fecha_op'		=> date('Y-m-d'),
								'codigo'		=> 'DFCAC',
								'descrip'		=> 'DIFERENCIA /CAMBIO CLIENTES',
								'control'		=> $this->datasis->fprox_numero('nsmov'),
								'transac'		=> $newtransac,
								'usuario'		=> $arrayotin['usuario'][$i],
								'estampa'		=> date('Y-m-d'),
								'hora'			=> $arrayotin['hora'][$i],
								'cambio'		=> 0,
								'mora'			=> 0,
								'reteiva'		=> 0,
								'montasa'		=> 0,
								'monredu'		=> 0,
								'monadic'		=> 0,
								'tasa'			=> 0,
								'reducida'		=> 0,
								'sobretasa'		=> 0,
								'exento'		=> $arrayotin['precio'][$i],
								'sucursal'		=> '00',
								'reduiva'		=> 0,
								'rebamonto'		=> 0,
								'moneref'		=> 'VES',
								'dolar'			=> 0,
								'dolarcambio'	=> $tasad,
								'montod'		=> floatval(round($arrayotin['importe'][$i]/$tasad,2)),
								'impuestod'		=> 0,
								'abonosd'		=> floatval(round($arrayotin['importe'][$i]/$tasad,2)),
								'cambiod'		=> 0,
								'reteivad'		=> 0,
								'montasad'		=> 0,
								'monredud'		=> 0,
								'monadicd'		=> 0,
								'tasad'			=> 0,
								'reducidad'		=> 0,
								'sobretasad'	=> 0,
								'exentod'		=> floatval(round($arrayotin['importe'][$i]/$tasad,2)),
								'rebamontod'	=> 0,
								'preabonod'		=> 0,
								'mascara'		=> 'VES',
								'montobs'		=> 0,
								'igtfp'			=> 0,
								'montoprv'		=> 0,
								'dolarcambio2'	=> 0,
								'reparto'		=> 0,
								'asumido'		=> 'N',
								'fechadp'		=> $do->get('fechadp')
							];

							$this->db->insert('smov', $data);
						}

						//Ajusta fechas de AB en smov
						$this->db->set('num_op', $newtransac);
						$this->db->where('transac', $transac);
						$this->db->where('tipo_doc', 'ND');
						$this->db->update('smov');

						//Borra los OC temporales
						$this->db->where('transac', $transac);
						$this->db->where('tipo_doc', 'OC');
						$this->db->delete('otin');

						$this->db->where('transac', $transac);
						$this->db->where('tipo_doc', 'OC');
						$this->db->delete('itotin');

						##########################
						## CUARTA FASE 		   ###
						## SUSTITUYE NRO DE GI ###
						## POR NRO DE FC 	   ###
						##########################

						//Verifica si arreglo esta vacio
						//var_dump($nrogiros);
						if(!empty($nrogiros)){
							//Recorre arreglo
							foreach($nrogiros as $row){
								$dbgiro = $this->db->escape($row);
								//Obtiene nro de fc
								$mSQL ="SELECT b.numero
										FROM smov AS a
										JOIN sfac AS b ON a.transac = b.transac
										WHERE a.numero = ${dbgiro} AND a.tipo_doc = 'GI' AND b.tipo_doc = 'F'";
								$fcgi = $this->datasis->dameval($mSQL);

								//Sustituye nro de gi por nro fc
								if(!empty($fcgi)){
									//Sustituye en itotin
									$tipofcgi = 'FC'.$fcgi;
									$this->db->set('larga', $tipofcgi);
									$this->db->set('afecta', $fcgi);
									$this->db->where('transac', $newtransac);
									$this->db->where('afecta', $row);
									$this->db->update('itotin');

									//Sustituye en otin
									$dbntransac	= $this->db->escape($newtransac);
									$mSQL		= "SELECT observa1 FROM otin WHERE transac = ${dbntransac} AND tipo_doc = 'ND'";
									$observa	= trim($this->datasis->dameval($mSQL));

									if(!empty($observa)){
										$cadena_original = $observa;
										$subcadena_a_reemplazar = 'GI'.$row;
										$nueva_subcadena = $tipofcgi;

										$cadena_modificada = str_replace(
											$subcadena_a_reemplazar,
											$nueva_subcadena,
											$cadena_original
										);

										$this->db->set('observa1', $cadena_modificada);
										$this->db->set('afecta', $fcgi);
										$this->db->where('transac', $newtransac);
										$this->db->where('tipo_doc', 'ND');
										$this->db->update('otin');
									}

									//Sustituye en smov
									$sel = array('observa1', 'id');
									$this->db->select($sel);
									$this->db->from('smov');
									$this->db->where('transac', $newtransac);
									$query = $this->db->get();

									if($query->num_rows()>0){
										foreach($query->result() as $rows){
											$filaid = intval($rows->id);
											$cadena_original = trim($rows->observa1);
											$subcadena_a_reemplazar = 'GI'.$row;
											$nueva_subcadena = $tipofcgi;

											$cadena_modificada = str_replace(
												$subcadena_a_reemplazar,
												$nueva_subcadena,
												$cadena_original
											);

											$this->db->set('observa1', $cadena_modificada);
											$this->db->where('transac', $newtransac);
											$this->db->where('id', $filaid);
											$this->db->update('smov');
										}
									}
								}
							}
						}

						#########################
						### QUINTA FASE 	  ###
						### ARREGLA IVA	EN ND ###
						#########################
						//Variables
						$docums 	= [];
						$stasa		= 0;
						$smontasa	= 0;
						$sexento	= 0;
						$stotalg	= 0;
						$dtasa		= 0;
						$dmontasa	= 0;
						$dexento	= 0;
						$mtasa		= 0;
						$mmontasa	= 0;
						$mexento	= 0;
						$dbntransac	= $this->db->escape($newtransac);

						//Ubica montos de ND final en otin
						$mSQL = "SELECT totalg FROM otin WHERE transac = ${dbntransac} AND tipo_doc = 'ND'";
						$totnd= floatval($this->datasis->dameval($mSQL));

						if($totnd > 0){
							//Ubica documentos originales y llena arreglo
							$mSQL = "SELECT tipo_ref, num_ref FROM smov where transac = ${dbtransac} AND numero LIKE '%A%' AND tipo_ref IN ('FC','GI')";
							$query= $this->db->query($mSQL);
							if($query->num_rows()>0){
								foreach($query->result() as $rows){
									$docums['tipo'][]	= trim($rows->tipo_ref);
									$docums['numero'][]	= trim($rows->num_ref);
								}

								//Recorre arreglo de documentos originales y totaliza
								$num_elementos = count($docums['numero']);
								for ($i = 0; $i < $num_elementos; $i++) {
									$tipo		= $docums['tipo'][$i];
									$numero		= $docums['numero'][$i];
									$dbnumero	= $this->db->escape($numero);
									$dbtipo		= $this->db->escape($tipo);

									$mSQL 		= "SELECT monto,tasa,montasa,exento FROM smov WHERE numero = ${dbnumero} AND tipo_doc = ${dbtipo}";
									$rows 		= $this->datasis->damerow($mSQL);
									$stasa		= floatval($rows['tasa']+$stasa);
									$smontasa	= floatval($rows['montasa']+$smontasa);
									$sexento	= floatval($rows['exento']+$sexento);
									$stotalg	= floatval($rows['monto']+$stotalg);
								}

								//Calcula porcentajes
								$dtasa		= floatval($stasa/$stotalg);
								$dmontasa	= floatval($smontasa/$stotalg);
								$dexento	= floatval($sexento/$stotalg);

								//Calcula montos
								$mtasa		= floatval($totnd*$dtasa);
								$mmontasa	= floatval($totnd*$dmontasa);
								$mexento	= floatval($totnd*$dexento);

								//Ajusta otin
								$this->db->set('totals', 'totalg -'.$mtasa, FALSE);
								$this->db->set('iva', $mtasa);
								$this->db->set('tasa', $mtasa);
								$this->db->set('montasa', $mmontasa);
								$this->db->set('exento', $mexento);
								//$this->db->set('observa2', 'tasa: '.$dtasa.' Montasa: '.$mmontasa.'Exento: '.$mexento);
								//$this->db->set('observa2', 'tota: '.$stotalg.' suma: '.$smontasa.' divi: '.$dmontasa.' multi: '.$mexento);
								//$this->db->set('observa2',$dtasa.' '.$dmontasa.' '.$dexento);
								$this->db->where('transac', $newtransac);
								$this->db->where('tipo_doc', 'ND');
								$this->db->where('numero', $newnrond);
								$this->db->update('otin');

								//Ajusta smov
								$this->db->set('impuesto', $mtasa);
								$this->db->set('tasa', $mtasa);
								$this->db->set('montasa', $mmontasa);
								$this->db->set('exento', $mexento);
								$this->db->set('tasad', $mtasa.' / dolarcambio', FALSE);
								$this->db->set('montasad', $mmontasa.' / dolarcambio', FALSE);
								$this->db->set('exentod', $mexento.' / dolarcambio', FALSE);
								$this->db->set('impuestod', 'impuesto / dolarcambio', FALSE);
								$this->db->where('transac', $newtransac);
								$this->db->where('tipo_doc', 'ND');
								$this->db->where('numero', $newnrond);
								$this->db->update('smov');
							}
						}

						#######################
						### SEXTA FASE 	  	###
						### AJUSTA FECHAS	###
						#######################

						//Ajusta fecha de PIGTF
						$this->db->set('fecha', $do->get('fechadp'));
						$this->db->where('transac', $transac);
						$this->db->where('cod_prv', 'PIGTF');
						$this->db->update('sprm');

						$this->db->set('fecha', $do->get('fechadp'));
						$this->db->where('transac', $transac);
						$this->db->like('observa1', 'IGTFP');
						$this->db->update('smov');

						$this->db->set('fecha', $do->get('fechadp'));
						$this->db->where('transac', $transac);
						$this->db->like('numero', 'G');
						$this->db->update('itccli');

						/*
						//Variables
						$docums 	= [];
						$sumaiva	= 0;
						$sontasasmov= 0;
						$sexentosmov= 0;
						$dbntransac	= $this->db->escape($newtransac);

						//Ubica totalg de ND final en otin
						$mSQL = "SELECT totalg FROM otin WHERE transac = ${dbntransac} AND tipo_doc = 'ND'";
						$totnd= floatval($this->datasis->dameval($mSQL));

						if($totnd > 0){
							//Llena arreglo con documentos originarios
							$mSQL = "SELECT tipo_ref, num_ref FROM smov where transac = ${dbtransac} AND numero LIKE '%A%' AND tipo_ref IN ('FC','GI')";
							$query= $this->db->query($mSQL);
							if($query->num_rows()>0){
								foreach($query->result() as $rows){
									$docums['tipo'][]	= trim($rows->tipo_ref);
									$docums['numero'][]	= trim($rows->num_ref);
								}

								//Ubica documentos y suma campos
								if(!empty($docums)){
									//Para itotin
									$num_elementos = count($docums['numero']);
									for ($i = 0; $i < $num_elementos; $i++) {
										$tipo		= $docums['tipo'][$i];
										$numero		= $docums['numero'][$i];
										$dbnumero	= $this->db->escape($numero);
										$dbtipo		= $this->db->escape($tipo);
										$tiponro	= $tipo.$numero;
										$dbtiponro	= $this->db->escape($tiponro);

										//Obtiene monto de ND final en itotin
										$mSQL 	= "SELECT importe FROM itotin WHERE transac = ${dbntransac} AND origen = ${dbtiponro}";
										$tototin= floatval($this->datasis->dameval($mSQL));

										if($tototin > 0){
											$mSQL	= "SELECT monto, tasa FROM smov WHERE numero = ${dbnumero} AND tipo_doc = ${dbtipo}";
											$rowsmov= $this->datasis->damerow($mSQL);
											$totsmov= floatval($rowsmov['monto']);
											$ivasmov= floatval($rowsmov['tasa']);

											//Si tiene IVA
											if($totsmov > 0 && $ivasmov > 0){
												$porc = floatval(($tototin/$totsmov)*100);
												if($porc > 0){
													$porc = round($porc, 2);

													//Calcula IVA
													$paso1	= floatval($porc/100);
													$paso2	= floatval($paso1*$ivasmov);
													$iva	= round($paso2, 2);
													$sumaiva= floatval($sumaiva+$iva);

													//Modifica itotin
													$this->db->set('impuesto', $iva);
													$this->db->set('precio', 'importe - ' . $iva, FALSE);
													$this->db->where('origen', $tiponro);
													$this->db->where('transac', $newtransac);
													$this->db->update('itotin');
												}
											}else{
												//Si es 100% exenta

											}
										}
									}

									//Ajusta otin y smov
									if($sumaiva > 0){
										//Calcula montasa y exento
										$num_elementos = count($docums['numero']);
										for ($i = 0; $i < $num_elementos; $i++) {
											$tipo		= $docums['tipo'][$i];
											$numero		= $docums['numero'][$i];
											$dbnumero	= $this->db->escape($numero);
											$dbtipo		= $this->db->escape($tipo);

											$mSQL			= "SELECT montasa, exento FROM smov WHERE numero = ${dbnumero} AND tipo_doc = ${dbtipo}";
											$rowsmov		= $this->datasis->damerow($mSQL);
											$montasasmov	= floatval($rowsmov['montasa']);
											$exentosmov		= floatval($rowsmov['exento']);
											$sontasasmov	= floatval($sontasasmov+$montasasmov);
											$sexentosmov	= floatval($sexentosmov+$exentosmov);
										}

										//Calcula montasa
										$paso1	= floatval($porc/100);
										$paso2	= floatval($paso1*$sontasasmov);
										$valor1	= round($paso2, 2);

										//Calcula exento
										$valor2 = floatval($totnd-($valor1+$sumaiva));

										//En caso de negativos
										if($sumaiva < 0)$sumaiva = 0;
										if($valor1 < 0)$valor1 = 0;
										if($valor2 < 1)$valor2 = 0;

										if($iva == 0)$valor1 = 0;

										//Ajusta otin
										$this->db->set('totals', 'totalg -'.$sumaiva, FALSE);
										$this->db->set('iva', $sumaiva);
										$this->db->set('tasa', $sumaiva);
										$this->db->set('montasa', $valor1);
										$this->db->set('exento', $valor2);
										$this->db->where('transac', $newtransac);
										$this->db->where('tipo_doc', 'ND');
										$this->db->where('numero', $newnrond);
										$this->db->update('otin');

										//Ajusta smov
										$this->db->set('impuesto', $sumaiva);
										$this->db->set('tasa', $sumaiva);
										$this->db->set('montasa', $valor1);
										$this->db->set('exento', $valor2);
										$this->db->set('tasad', $sumaiva.' / dolarcambio', FALSE);
										$this->db->set('montasad', $valor1.' / dolarcambio', FALSE);
										$this->db->set('exentod', $valor2.' / dolarcambio', FALSE);
										$this->db->set('impuestod', 'impuesto / dolarcambio', FALSE);
										$this->db->where('transac', $newtransac);
										$this->db->where('tipo_doc', 'ND');
										$this->db->where('numero', $newnrond);
										$this->db->update('smov');
									}else{
										//Ajusta otin
										$this->db->set('iva', 0);
										$this->db->set('tasa', 0);
										$this->db->set('montasa', 0);
										$this->db->set('exento', 'totals', FALSE);
										$this->db->where('transac', $newtransac);
										$this->db->where('tipo_doc', 'ND');
										$this->db->where('numero', $newnrond);
										$this->db->update('otin');

										//Ajusta smov
										$this->db->set('impuesto', 0);
										$this->db->set('tasa', 0);
										$this->db->set('montasa', 0);
										$this->db->set('exento', 'monto', FALSE);
										$this->db->set('tasad', 0);
										$this->db->set('montasad', 0);
										$this->db->set('exentod', 'monto / dolarcambio', FALSE);
										$this->db->set('impuestod', 0);
										$this->db->where('transac', $newtransac);
										$this->db->where('tipo_doc', 'ND');
										$this->db->where('numero', $newnrond);
										$this->db->update('smov');
									}
								}
							}
						}*/
					}
				}
			}
		}
		//Fin fecha de AB anterior
		//***************************************

		$numero = $do->get('numero');
		logusu('smov',"Cobro a cliente ${ttipo_doc} ${numero} CREADO, Cliente: ${cliente}, Monto: ${mmonto}, Transac ${transac}");
	}

	function creancinteres($do,$arraygi,$giros,$transac){
		$sel=array('a.cod_cli','b.nombre','a.dire1','a.fecha','a.vence','b.rifci','a.reparto');
		$this->db->select($sel);
		$this->db->from('smov AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente');
		$this->db->where('a.transac',$transac);
		$this->db->where('a.tipo_doc','AB');
		$query 	= $this->db->get();
		$itdata	= $query->row_array();

		//Crea los documentos
		if($query->num_rows()>0){
			foreach($arraygi as $row){
				$dbnrogi= $this->db->escape($row);
				$reparto= floatval($this->datasis->dameval("SELECT reparto FROM smov WHERE numero=${dbnrogi} AND tipo_doc='GI'"));
				if($reparto==0){
					$mora	= floatval($this->datasis->dameval("SELECT mora FROM smov WHERE numero=${dbnrogi} AND tipo_doc='GI'"));
					//$nrond= $this->datasis->fprox_numero('ndcli');
					$nrond = 'F'.$this->datasis->fprox_numero('nfinac',-1);

					//Crea ND
					$data=array();
					$data['cod_cli']   = $itdata['cod_cli'];
					$data['nombre']    = $itdata['nombre'];
					$data['dire1']     = $itdata['dire1'];
					$data['tipo_doc']  = 'ND';
					$data['numero']    = $nrond;
					$data['fecha']     = $itdata['fecha'];
					$data['monto']     = $mora;
					$data['impuesto']  = 0;
					$data['abonos']    = $mora;
					$data['vence']     = $itdata['vence'];
					$data['tipo_ref']  = 'GI';
					$data['num_ref']   = $row;
					$data['vendedor']  = '';
					$data['observa1']  = 'INTERESES REALIZADOS DEL GIRO '.$row;
					$data['observa2']  = '';
					$data['fecha_op']  = date('Y-m-d');
					$data['control']   = $do->get('control');
					$data['transac']   = $do->get('transac');
					$data['usuario']   = $do->get('usuario');
					$data['estampa']   = $do->get('estampa');
					$data['hora']      = $do->get('hora');
					$data['codigo']    = 'INTF';
					$data['descrip']   = 'INTERESES REALIZADOS';
					$data['exento']    = $mora;
					$data['tasa']      = 0;
					$data['reducida']  = 0;
					$data['sobretasa'] = 0;
					$data['montasa']   = 0;
					$data['monredu']   = 0;
					$data['monadic']   = 0;
					$data['reduiva']   = 0;
					$data['rebamonto'] = 0;

					if($mora>0)$this->db->insert('smov',$data);

					//Crea NC
					$data=array();
					$data['cod_cli']   = $itdata['cod_cli'];
					$data['nombre']    = $itdata['nombre'];
					$data['dire1']     = $itdata['dire1'];
					$data['tipo_doc']  = 'NC';
					$data['numero']    = 'F'.$this->datasis->fprox_numero('nfinac',-1);
					$data['fecha']     = $itdata['fecha'];
					$data['monto']     = $mora;
					$data['impuesto']  = 0;
					$data['abonos']    = $mora;
					$data['vence']     = $itdata['vence'];
					$data['tipo_ref']  = 'ND';
					$data['num_ref']   = $nrond;
					$data['vendedor']  = '';
					$data['observa1']  = 'INTERESES FACTURADOS YA REALIZADOS';
					$data['observa2']  = '';
					$data['fecha_op']  = date('Y-m-d');
					$data['control']   = $do->get('control');
					$data['transac']   = $do->get('transac');
					$data['usuario']   = $do->get('usuario');
					$data['estampa']   = $do->get('estampa');
					$data['hora']      = $do->get('hora');
					$data['codigo']    = 'RINT';
					$data['descrip']   = 'INTERESES FACTURADOS CAUSADOS';
					$data['exento']    = $mora;
					$data['tasa']      = 0;
					$data['reducida']  = 0;
					$data['sobretasa'] = 0;
					$data['montasa']   = 0;
					$data['monredu']   = 0;
					$data['monadic']   = 0;
					$data['reduiva']   = 0;
					$data['rebamonto'] = 0;

					if($mora>0)$this->db->insert('smov',$data);

					//Llena otin
					$dbrow=$this->db->escape($row);
					$fafecta=$this->datasis->dameval("SELECT fecha FROM sfac WHERE numero={$dbrow} AND tipo_doc='GI'");

					$data=array();
					$data['tipo_doc']  	= 'ND';
					$data['numero']    	= $nrond;
					$data['fecha']     	= $itdata['fecha'];
					$data['orden']     	= '';
					$data['cod_cli']   	= $itdata['cod_cli'];
					$data['rifci']     	= $itdata['rifci'];
					$data['nombre']    	= $itdata['nombre'];
					$data['direc']     	= $itdata['dire1'];
					$data['totals']    	= $mora;
					$data['iva']       	= 0;
					$data['totalg']    	= $mora;
					$data['vence']     	= $itdata['vence'];
					$data['observa1']  	= 'INTERESES REALIZADOS DEL GIRO '.$row;
					$data['observa2']  	= '';
					$data['transac']   	= $do->get('transac');
					$data['usuario']   	= $do->get('usuario');
					$data['estampa']   	= $do->get('estampa');
					$data['hora']      	= $do->get('hora');
					$data['nfiscal']    	= '';
					$data['maqfiscal']  	= '';
					$data['afecta']		= $row;
					$data['fafecta']   	= trim($fafecta);
					$data['montasa']   	= 0;
					$data['monredu']   	= 0;
					$data['monadic']   	= 0;
					$data['tasa']      	= 0;
					$data['reducida']  	= 0;
					$data['sobretasa'] 	= 0;
					$data['exento']    	= $mora;
					$data['sucu']      	= $this->secu->getsucursal();
					$data['depto']     	= '';
					$data['libro']     	= 'S';
					$data['reduiva']   	= 0;
					$data['rebamonto'] 	= 0;

					if($mora>0)$this->db->insert('otin',$data);

					//Llena itotin
					$data=array();
					$data['tipo_doc'] = 'ND';
					$data['numero']   = $nrond;
					$data['codigo']   = 'INTF';
					$data['descrip']  = 'INTERESES REALIZADOS DEL GIRO '.$row;
					$data['transac']  = $do->get('transac');
					$data['usuario']  = $do->get('usuario');
					$data['estampa']  = $do->get('estampa');
					$data['hora']     = $do->get('hora');
					$data['cantidad'] = 1;
					$data['larga']    = 'INTERESES REALIZADOS DEL GIRO '.$row;
					$data['afecta']   = $row;
					$data['fafecta']  = trim($fafecta);
					$data['precio']   = $mora;
					$data['impuesto'] = 0;
					$data['importe']  = $mora;

					if($mora>0)$this->db->insert('itotin',$data);
				}

				$this->db->set('reparto', 'reparto+1', FALSE);
				$this->db->where('numero', $row);
				$this->db->where('tipo_doc', 'GI');
				$this->db->update('smov');
			}
		}
	}

	//******************************************************************
	// IGTF percibido
	//
	function igtfp($transac){
		$dbtransac 	= $this->db->escape($transac);
		$mSQL 		= 'SELECT SUM(monto) AS base, numero, fecha, cod_cli, tipo_doc, moneda, sum(igtf) AS igtf  FROM sfpa WHERE transac = '.$dbtransac.' AND moneda IN ("USD", "COP", "EUR")';
		$rows		= $this->datasis->damerow($mSQL);
		$dbmoneda	= $this->db->escape($rows['moneda']);

		$mSQL 		= 'SELECT percepcion FROM tarjeta WHERE moneda = '.$dbmoneda;
		$tasa       = $this->datasis->dameval($mSQL);

		$mSQL		= 'SELECT monto FROM smov WHERE tipo_doc = "AB" AND transac = '.$dbtransac;
		$base       = $this->datasis->dameval($mSQL);


		if($rows['igtf'] > 0){

			//Llena pigtf
			$numero = $this->datasis->fprox_numero('nigtf');

			$data=array();
			$data['numero']   	= $numero;
			$data['fecha']    	= $rows['fecha'];
			$data['tipo_doc'] 	= $rows['tipo_doc'];
			$data['no_doc']   	= $rows['numero'];
			$data['cod_cli']  	= $rows['cod_cli'];
			$data['base_imp']  	= round($rows['igtf']/0.03, 2);
			$data['tasa']     	= $tasa;
			$data['percepcion'] = $rows['igtf'];
			$data['transac']   	= $transac;

			$this->db->insert('pigtf', $data);


			$mSQL = "UPDATE sfpa SET percepcion = $tasa WHERE transac = '$transac' AND moneda IN ('USD', 'COP', 'EUR')";
			$this->db->query($mSQL);

			$mSQL			 = "SELECT COALESCE(SUM(percepcion), 0) FROM pigtf WHERE tipo_doc = 'AB' AND transac = '$transac'";
			$dbmontofcpigtf= $this->datasis->dameval($mSQL);

			//aregla monto ABONO AQUI
			$mSQL = "UPDATE smov SET monto = monto+$dbmontofcpigtf WHERE transac = '$transac' and tipo_doc='AB'";
			$this->db->query($mSQL);

			//arregla monto anticipo aqui
			$mSQL			 = "SELECT COALESCE(SUM(percepcion), 0) FROM pigtf WHERE tipo_doc = 'AN' AND transac = '$transac'";
			$pigtfan= $this->datasis->dameval($mSQL);


			$mSQL = "UPDATE smov SET monto = monto-$pigtfan WHERE transac = '$transac' and tipo_doc='AN'";
			$this->db->query($mSQL);
			/*$mSQL = "UPDATE itccli SET abono = abono+$dbmontofcpigtf WHERE transac = '$transac'";
			$this->db->query($mSQL);*/
			/*
			//Modifica sfpa
			$mSQL = '
			UPDATE sfpa AS t
			LEFT JOIN (
				SELECT a.moneda, a.transac,
				(SELECT percepcion FROM tarjeta WHERE moneda = a.moneda AND moneda != "VES" LIMIT 1) AS tasa
				FROM sfpa AS a
				WHERE a.transac = '.$dbtransac.' AND a.moneda != "VES"
			) AS m ON t.transac = m.transac
			SET t.percepcion = m.tasa,
			t.igtf = (t.monto*m.tasa)/100
			WHERE t.transac = '.$dbtransac.' AND t.moneda != "VES"
			';

			$this->db->query($mSQL);
			*/

			$this->igtfpnd($transac);

			//Arregla itccli
			$mSQL = 'UPDATE itccli SET monto = abono WHERE transac = '.$dbtransac;
			$this->db->query($mSQL);
		}
	}

	//******************************************************************
	//Crea ND por IGTF Percibido
	//
	function igtfpnd($transac){

		$ndnumero = 'G'.$this->datasis->fprox_numero('ndpigtf',-1);
		$cod_cli  = $this->datasis->dameval("SELECT cod_cli    FROM pigtf WHERE transac = '$transac'");
		$nombre   = $this->datasis->dameval("SELECT nombre     FROM scli  WHERE cliente = '$cod_cli'");
		$dire11   = $this->datasis->dameval("SELECT dire11     FROM scli  WHERE cliente = '$cod_cli'");
		$dire12   = $this->datasis->dameval("SELECT dire12     FROM scli  WHERE cliente = '$cod_cli'");
		$fecha    = $this->datasis->dameval("SELECT fecha      FROM pigtf WHERE transac = '$transac'");
		$monto    = $this->datasis->dameval("SELECT percepcion FROM pigtf WHERE transac = '$transac'");
		$vende    = $this->datasis->dameval("SELECT vendedor   FROM smov  WHERE transac = '$transac'");
		$observa  = $this->datasis->dameval("SELECT observa1   FROM smov  WHERE transac = '$transac'");
		$tipoccli = $this->datasis->dameval("SELECT tipo_doc   FROM smov  WHERE transac = '$transac'");
		$numsmov = $this->datasis->dameval("SELECT numero   FROM smov  WHERE tipo_doc='AB' AND  transac = '$transac'");
		$num_an   = $this->datasis->dameval("SELECT numero  FROM smov  WHERE tipo_doc='AN' AND  transac ='$transac'");

		//Llena smov

	if($tipoccli!='AN'){

		$data=array();
		$data['cod_cli']   = $cod_cli;
		$data['nombre']    = $nombre;
		$data['dire1']     = $dire11;
		$data['dire2']     = $dire12;
		$data['tipo_doc']  = 'ND';
		$data['numero']    = $ndnumero;
		$data['fecha']     = date('Y-m-d');
		$data['monto']     = $monto;
		$data['impuesto']  = 0;
		$data['abonos']    = $monto;
		$data['vence']     = date('Y-m-d');
		$data['tipo_ref']  = '';
		$data['num_ref']   = '';
		$data['vendedor']  = $vende;
		$data['observa1']  = 'IGTFP PERCIBIDO ';
		$data['observa2']  = '';
		$data['fecha_op']  = date('Y-m-d');
		$data['control']   = '';
		$data['transac']   = $transac;
		$data['usuario']   = $this->session->userdata('usuario');
		$data['estampa']   = date('Y-m-d');
		$data['hora']      = date('H:i:s');
		$data['codigo']    = 'IGTFP';
		$data['descrip']   = 'IGTFP PERCIBIDO';
		$data['exento']    = 0;
		$data['tasa']      = 0;
		$data['reducida']  = 0;
		$data['sobretasa'] = 0;
		$data['montasa']   = 0;
		$data['monredu']   = 0;
		$data['monadic']   = 0;
		$data['reduiva']   = 0;
		$data['rebamonto'] = 0;

		$this->db->insert('smov', $data);

		$data=array();
		$data['tipoccli'] = $tipoccli;
		$data['numccli']  =  $numsmov;
		$data['cod_cli']  = $cod_cli;
		//$data['tipo_doc'] = 'ND';
		$data['tipo_doc'] = 'ND';
		$data['fecha']    = date('Y-m-d');
		$data['numero']   = $ndnumero;
		$data['abono']    = $monto;
		$data['cambio']   = 0;
		$data['monto']    = $monto;
		$data['transac']  = $transac;
		$data['usuario']  = $this->session->userdata('usuario');;
		$data['estampa']  =  date('Y-m-d');
		$data['hora']     = date('H:i:s');
		$data['ppago']    = 0;
		$data['reten']    = 0;
		$data['mora']    = 0;

		$this->db->insert('itccli', $data);


	}




		//Hace la ND en sprm


		$mmSQL 		= 'SELECT SUM(percepcion) AS monto ,fecha FROM pigtf WHERE transac = '.$this->db->escape($transac);
		$qquery 	= $this->db->query($mmSQL);
		$XNUMERO 	= 'P'.$this->datasis->fprox_numero('npigtf',-1);

		//Busca las fc relacionadas
		if($tipoccli!='AN'){

			$mSQL = 'SELECT numero FROM itccli WHERE transac = '.$this->db->escape($transac);
			$query = $this->db->query($mSQL);

			if($query->num_rows() > 0){
				$afectadas = '';
				foreach($query->result() as $row){
					$afectadas .= $row->numero.',';
				}

			}

				foreach ($qquery->result() as $rrow){
					$data=array();
					$data['tipo_doc'] = 'ND';
					$data['numero']   = $XNUMERO;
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

		}else {

			foreach ($qquery->result() as $rrow){
				$data=array();
				$data['tipo_doc'] = 'ND';
				$data['numero']   = $XNUMERO;
				$data['cod_prv']  = 'PIGTF';
				$data['nombre']   = 'IGTF PERCIBIDO POR ENTERAR';
				$data['fecha']    = $rrow->fecha;
				$data['monto']    = $rrow->monto;
				$data['impuesto'] = 0;
				$data['vence']    = date('Ymd',mktime(0, 0, 0, substr($rrow->fecha,5,2)+1, 3, substr($rrow->fecha,0,4)));
				$data['observa1'] = 'PIGTF ANTICIPO M.E, AN- ' .$num_an;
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




	}

	//******************************************************************
	//Verifica Exentos
	//
	function verificaexentos($numtransac){
		$sumcalculo = 0;
		#Verifica cantidad de FC involucradas
		$canfact = $this->datasis->dameval("SELECT COUNT(*) FROM itotin WHERE transac=$numtransac");
		if($canfact>1){
			#si es mas de una FC calcula
			$sql = $this->db->query("SELECT afecta FROM itotin WHERE transac=$numtransac");
			foreach($sql->result() as $row){
				$dbafecta = $row->afecta;
				#Revisa si la FC presenta exento
				$fcexet = $this->datasis->dameval("SELECT exento FROM sfac WHERE numero='$dbafecta' AND tipo_doc='F'");
				if($fcexet>0){
					#Si presenta exento hace el calculo y llena sumador
					$valorcambio = $this->datasis->dameval("SELECT cambio   FROM itccli WHERE numero=$dbafecta AND tipo_doc='FC' and transac=$numtransac");
					$valorprecio = $this->datasis->dameval("SELECT precio   FROM itotin WHERE afecta=$dbafecta AND transac=$numtransac");
					$valoriva    = $this->datasis->dameval("SELECT impuesto FROM itotin WHERE afecta=$dbafecta AND transac=$numtransac");
					$calculo     = $valorcambio-$valorprecio-$valoriva;
					$sumcalculo  = $sumcalculo+$calculo;
				}
			}
		}
		if($sumcalculo>0){
			#Actualiza el campo exento en otin
			$this->db->query("UPDATE otin SET exento=$sumcalculo WHERE transac=$numtransac");
		}
	}

	//******************************************************************
	//Agrega en itotin item exento si existe
	//
	function ndexento($transac,$origen){
		//Busca las fc involucradas
		$mSQL = "SELECT numero,fecha FROM itccli WHERE transac = $transac AND tipo_doc = 'FC'";
		$rows = $this->db->query($mSQL);

		foreach($rows->result() as $row){
			$dbnumero = $row->numero;
			$dbfecha  = $row->fecha;

			//Busca si existes item exentos
			$mSQL = $this->datasis->dameval("SELECT COUNT(*) FROM sitems WHERE numa = $dbnumero AND iva = 0");

			/*
			if($mSQL==0){
				return false;
			}
			*/

			if($mSQL!=0){



				$botrcod   = 'DFCAC';
				$dbbotrcod = $this->db->escape($botrcod);
				$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
				$usuario   = $this->session->userdata('usuario');
				$fecha     = date("Y/m/d");
				$hora  	   = date("h:i:sa");
				$ndnumero  = $this->datasis->dameval("SELECT numero FROM otin WHERE transac = $transac");

				$data=array();
				if($origen=='ncfiscal')	   $tipodocu = $this->datasis->dameval("SELECT tipo_doc FROM smov WHERE transac = $transac");
				if($origen=='ncdiferencia')$tipodocu = $this->datasis->dameval("SELECT tipo_doc FROM smov WHERE transac = $transac AND observa1 LIKE '%DIFERENCIA EN CAMBIO%'");

				//Inserta en itotin el item exento
				//$dbexento  = $this->datasis->dameval("SELECT exento FROM otin WHERE transac = $transac");
				if($tipodocu=='ND' || $origen=='ncfiscal'){
					$dbexento  = $this->datasis->dameval("
					SELECT a.cambio-b.importe
					FROM itccli AS a
					JOIN itotin AS b
					ON a.transac=b.transac
					WHERE a.transac = $transac
					AND a.numero = $dbnumero
					AND b.afecta = $dbnumero
					AND b.impuesto != 0
					AND a.tipo_doc = 'FC'
					");
				}elseif($tipodocu=='NC' && $origen=='ncdiferencia'){
					$dbexento = $this->datasis->dameval("
					SELECT ROUND(IF(a.cambio>0,(a.exento*b.cambio)/a.monto,(-1)*((a.exento*b.cambio)/a.monto)),2) AS exento
					FROM smov AS a
					JOIN itccli AS b
					ON a.numero=b.numero
					AND b.tipo_doc='FC'
					WHERE a.numero = $dbnumero
					");
				}else{
					$dbexento = 0;
				}

				if($dbexento !=0 && !empty($dbexento)){
					//$data['tipo_doc'] = 'ND';
					$data['tipo_doc'] = $tipodocu;
					$data['numero']   = $ndnumero;
					$data['codigo']   = $botrcod;
					$data['descrip']  = $botrdes;
					$data['transac']  = $transac;
					$data['usuario']  = $usuario;
					$data['estampa']  = $fecha;
					$data['hora']     = $hora;
					$data['cantidad'] = 1;
					$data['larga']    = 'DIFERENCIA EN CAMBIO FC'.$dbnumero;
					$data['afecta']   = $dbnumero;
					$data['fafecta']  = $dbfecha;
					$data['precio']   = $dbexento;
					$data['impuesto'] = 0;
					$data['importe']  = $dbexento;



					if($dbexento!=0){
						$mSQL = $this->db->insert_string('itotin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }
					}
				}
			}
		}

		//Suma montasa
		$mSQL = "SELECT SUM(precio) FROM itotin WHERE transac=$transac AND impuesto!=0";
		$suma = $this->datasis->dameval($mSQL);
		$mSQL = "SELECT numero FROM itotin WHERE transac=$transac AND impuesto!=0";
		$numeroti = $this->datasis->dameval($mSQL);
		if(!empty($suma))$this->db->query("UPDATE otin SET montasa=$suma WHERE transac=$transac");
		if(!empty($suma))$this->db->query("UPDATE smov SET montasa=$suma WHERE numero=$numeroti AND transac=$transac");//impusto smov aqui
		//Suma tasa
		$mSQL = "SELECT SUM(impuesto) FROM itotin WHERE transac=$transac AND impuesto!=0";
		$suma = $this->datasis->dameval($mSQL);
		$mSQL = "SELECT numero FROM itotin WHERE transac=$transac AND impuesto!=0";
		$numeroti = $this->datasis->dameval($mSQL);
		if(!empty($suma))$this->db->query("UPDATE otin SET tasa=$suma WHERE transac=$transac");
		if(!empty($suma))$this->db->query("UPDATE smov SET tasa=$suma WHERE numero=$numeroti AND transac=$transac");//impusto smov aqui
		if(!empty($suma))$this->db->query("UPDATE smov SET impuesto=$suma WHERE numero=$numeroti AND transac=$transac");//impusto smov aqui
		//Suma precio
		$mSQL = "SELECT SUM(precio) FROM itotin WHERE transac=$transac";
		$suma = $this->datasis->dameval($mSQL);
		if(!empty($suma))$this->db->query("UPDATE otin SET totals=$suma WHERE transac=$transac");
		//Suma iva
		$mSQL = "SELECT SUM(impuesto) FROM itotin WHERE transac=$transac";
		$suma = $this->datasis->dameval($mSQL);
		$mSQL = "SELECT numero FROM itotin WHERE transac=$transac AND impuesto!=0";
		$numeroti = $this->datasis->dameval($mSQL);
		if(!empty($suma))$this->db->query("UPDATE otin SET iva=$suma WHERE transac=$transac");
		//Suma total
		$mSQL = "SELECT SUM(importe) FROM itotin WHERE transac=$transac";
		$suma = $this->datasis->dameval($mSQL);
		if(!empty($suma))$this->db->query("UPDATE otin SET totalg=$suma WHERE transac=$transac");
		//Suma exentos
		$mSQL = "SELECT SUM(precio) FROM itotin WHERE transac=$transac AND impuesto=0";
		$suma = $this->datasis->dameval($mSQL);
		if(!empty($suma))$this->db->query("UPDATE otin SET exento=$suma WHERE transac=$transac");
	}

	function _pre_ccli_update($do){
		return false;
	}

	function _pre_ccli_delete($do){
		return false;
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
		$smovf 	= $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
		if($smovf!='S'){
			if($tipo=='NC' && $monto>0){
				$this->validation->set_message('chppago', "No se puede hacer pronto pago cuando el tipo de documento es una nota de cr&eacute;dito");
				return false;
			}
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

		$this->db->select(array('monto - abonos AS saldo'));
		$this->db->from('smov');
		$this->db->where('tipo_doc',$tipo);
		$this->db->where('numero'  ,$numero);
		$this->db->where('fecha'   ,$fecha);
		$this->db->where('cod_cli' ,$cod_cli);

		$query = $this->db->get();
		$row   = $query->row();

		if($query->num_rows() == 0) return false;
		$saldo = $row->saldo;

		$monto = floatval($monto);
		$ppago = floatval($ppago);

		//Modificado
		$smovf = $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');
		if($smovf!='S'){
			if(($monto+$ppago)<=$saldo){
				return true;
			}else{
				$this->validation->set_message('chabono', "No se le puede abonar al efecto $tipo-$numero un monto mayor al saldo");
				return false;
			}
		}else{
			return true;
		}

		//Original
		/*
		if(($monto+$ppago)<=$saldo){
			return true;
		}else{
			$this->validation->set_message('chabono', "No se le puede abonar al efecto $tipo-$numero un monto mayor al saldo");
			return false;
		}*/
	}

	//************************************
	// Fin cobro a clientes
	//************************************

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

		//Acomoda la ND si tiene exento
		if($tipo_doc=='ND'){
			$dbobserva = $this->datasis->dameval("SELECT COUNT(*) FROM smov WHERE transac=$transac AND tipo_doc='ND' AND observa1 LIKE'%DIFERENCIA EN CAMBIO%'");
			if($dbobserva>0){
				//$this->ndexento($transac);
			}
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
		$mSQL = "SELECT tipo_doc, numero,if(tipoccli='NC', (-1)*monto,monto) AS monto,
		if(tipoccli='NC', (-1)*abono,abono) AS abono FROM itccli WHERE transac=${dbtransac} AND estampa=${dbestampa}";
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
			$edit->container = new containerField('impresion','Elija el formato:
			'.anchor('formatos/descargar/CCLIAB/'.$uid,'PDF'));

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
	//Devuelve valores de banco
	//
	function smovbanco(){
		// Array paso json
		$data = array();

		// Para mensaje
		$data['msj'] = 'A';

		// Valores POST
		$banco	= $this->input->post('banco');
		$tipo	= $this->input->post('tipo');
		$dbbanco= $this->db->escape($banco);
		$dbtipo	= $this->db->escape($tipo);

		// Variables
		$moneda	= '';
		$igtf	= 0;
		$data['proxnumin']='';
		$smovf 	= $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');

		// Query's
		if(!empty($banco)){
			#CAP-Modificado para campo entrada de dinero
			$rows 		= $this->datasis->damerow("SELECT moneda, igtfme  FROM banc WHERE codbanc = ${dbbanco}");
			$moneda		= trim($rows['moneda']);
			$igtf		= floatval($rows['igtfme']);
			if($smovf == 'S'){
				$data['proxnumin'] = $this->datasis->banproxin($banco);
			}
		}elseif(empty($blanco) && !empty($tipo)){
			$rows	= $this->datasis->damerow("SELECT moneda, percepcion FROM tarjeta WHERE tipo = ${dbtipo}");
			$moneda	= trim($rows['moneda']);
			$igtf	= floatval($rows['percepcion']);
		}else{
			$data['msj'] = 'Ocurrió un error interno. Por favor, solicite soporte.';
		}

		$data['moneda']    = $moneda;
		$data['igtfme']    = $igtf;

		if(empty($moneda) || $moneda === ''){
			$data['msj'] = 'Ocurrió un error interno. Por favor, solicite soporte.';
		}

		// Retorna json
		echo json_encode($data);
	}

	function instalar(){
		if(!$this->db->table_exists('ndclia')){
			$mSQL = "
			CREATE TABLE `ndclia` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL,
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);
		}


		//Acceso IGTF asumido
		$this->db->where('proteo', 'igtfasume');
		$filas = $this->db->count_all_results('tmenus');

		if($filas == 0){
			$data = [
				'modulo'	=> 'SMOVOTR',
				'secu'		=> 0,
				'titulo'	=> 'IGTF Asumido',
				'mensaje'	=> 'IGTF Asumido',
				'proteo'	=> 'igtfasume'
			];

			$this->db->insert('tmenus', $data);
		}

		//Crea tipo TX para igtf asumido
		$mSQL= 'SELECT COUNT(*) FROM tarjeta WHERE tipo = "TX"';
		$sql = floatval($this->datasis->dameval($mSQL));
		if($sql == 0){
			$data = array();
			$data['tipo']		= 'TX';
			$data['nombre']		= 'IGTF ASUMIDO';
			$data['comision']	= 0;
			$data['impuesto']	= 0;
			$data['monto']		= 0;
			$data['cantidad']	= 0;
			$data['neto']		= 0;
			$data['cambio']		= 0;
			$data['mensaje']	= NULL;
			$data['moneda']		= 'VES';
			$data['medioe']		= 'S';
			$data['activo']		= 'S';
			$data['caja']		= 'DF';
			$data['percepcion']	= 0;
			$data['lotedp']		= 'N';
			$data['lotetipo']	= 'NC';
			$data['codprv']		= NULL;

			$this->db->insert('tarjeta', $data);
		}

		//Financiadora
		$this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');

		if(!$this->db->table_exists('nfinac')){
			$mSQL = "
			CREATE TABLE `nfinac` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL,
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);
		}

		//Crea contador para ND de igtf
		if(!$this->db->table_exists('ndpigtf')){
			$mSQL = "
			CREATE TABLE `ndpigtf` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL,
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}

		//Revisa si existe el proveedor
		$provexiste = $this->datasis->dameval('SELECT COUNT(*) FROM sprv WHERE proveed = "PIGTF"');
		if($provexiste == 0){
			//Crea el proveedor
			$mSQL = "
			INSERT INTO `sprv` (`proveed`, `nombre`, `ncorto`, `rif`, `tipo`, `grupo`, `cuenta`, `copre`, `ocompra`, `dcredito`, `despacho`, `visita`, `cate`, `gr_desc`,
			`direc1`, `direc2`, `direc3`, `telefono`, `contacto`, `cliente`, `observa`, `nit`, `codigo`, `email`, `url`, `banco1`, `cuenta1`, `banco2`, `cuenta2`, `tiva`,
			`nomfis`, `canticipo`, `reteiva`, `prefpago`, `modificado`, `estado`, `aniversario`, `registrado`, `email1`, `email2`, `email3`, `auxiliar`,
			`usuario`, `clave`) VALUES ('PIGTF', 'PERCEPCION IGTF', NULL, 'G200003030', '1', '05', '2.1.2.03.09', NULL, NULL, 0, NULL, NULL, NULL,
			'', '', '', '', '', '', '', '', NULL, '', '', '', '', '', '', '', 'N', '', '', 75.00, 'T', '2022-03-29 16:21:18', 0, NULL, NULL, '', '', '',
			'', NULL, NULL);
			";
			$this->db->query($mSQL);
		}

		//Crea tabla PIGTF
		if(!$this->db->table_exists('pigtf')){
			$mSQL = "
			CREATE TABLE `pigtf` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`numero` CHAR(8) NULL DEFAULT NULL COMMENT 'Número de IGTF' COLLATE 'utf8mb4_general_ci',
				`fecha` DATE NULL DEFAULT NULL,
				`tipo_doc` CHAR(2) NULL DEFAULT NULL COMMENT 'Tipo de documento' COLLATE 'utf8mb4_general_ci',
				`no_doc` CHAR(8) NULL DEFAULT NULL COMMENT 'Número de documento' COLLATE 'utf8mb4_general_ci',
				`cod_cli` VARCHAR(5) NULL DEFAULT NULL COMMENT 'Código del cliente' COLLATE 'utf8mb4_general_ci',
				`base_imp` DECIMAL(17,2) NULL DEFAULT NULL COMMENT 'Monto Base',
				`tasa` DECIMAL(2,0) NULL DEFAULT NULL COMMENT 'Tasa del IGTF',
				`percepcion` DECIMAL(17,2) NULL DEFAULT NULL COMMENT 'Percepción del IGTF',
				`transac` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `Numero` (`numero`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";

			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('npigtf')){
			$mSQL = "
			CREATE TABLE `npigtf` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`fecha` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				PRIMARY KEY (`numero`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";

			$this->db->query($mSQL);
		}



		//Clave picada NE
		$pica = $this->datasis->traevalor('SNTEPICA','Para picada de N.E.');

		//Crea campos en sistema paralelo para picada de NE
		if(!empty($pica)){
			if($this->db2){
				$campos=$this->db2->list_fields('smov');
				if(!in_array('docorigen'    ,$campos)) $this->db2->query("ALTER TABLE smov ADD COLUMN docorigen   CHAR(2)  NULL DEFAULT NULL COMMENT 'Tipo de documento origen'");
				if(!in_array('numorigen'    ,$campos)) $this->db2->query("ALTER TABLE smov ADD COLUMN numorigen   CHAR(12) NULL DEFAULT NULL COMMENT 'Numero del documento origen'");
				if(!in_array('usuariopica'  ,$campos)) $this->db2->query("ALTER TABLE smov ADD COLUMN usuariopica CHAR(12) NULL DEFAULT NULL COMMENT 'Usuario que hizo la picada'");

				$campos=$this->db2->list_fields('sfac');
				if(!in_array('docorigen'    ,$campos)) $this->db2->query("ALTER TABLE sfac ADD COLUMN docorigen   CHAR(2)  NULL DEFAULT NULL COMMENT 'Tipo de documento origen'");
				if(!in_array('numorigen'    ,$campos)) $this->db2->query("ALTER TABLE sfac ADD COLUMN numorigen   CHAR(12) NULL DEFAULT NULL COMMENT 'Numero del documento origen'");
				if(!in_array('usuariopica'  ,$campos)) $this->db2->query("ALTER TABLE sfac ADD COLUMN usuariopica CHAR(12) NULL DEFAULT NULL COMMENT 'Usuario que hizo la picada'");

				$campos=$this->db2->list_fields('sitems');
				if(!in_array('docorigen'    ,$campos)) $this->db2->query("ALTER TABLE sitems ADD COLUMN docorigen   CHAR(2)  NULL DEFAULT NULL COMMENT 'Tipo de documento origen'");
				if(!in_array('numorigen'    ,$campos)) $this->db2->query("ALTER TABLE sitems ADD COLUMN numorigen   CHAR(12) NULL DEFAULT NULL COMMENT 'Numero del documento origen'");
				if(!in_array('usuariopica'  ,$campos)) $this->db2->query("ALTER TABLE sitems ADD COLUMN usuariopica CHAR(12) NULL DEFAULT NULL COMMENT 'Usuario que hizo la picada'");
			}
		}

		//Crea acceso en tmenus para picada
		$sql = $this->datasis->dameval('SELECT COUNT(*) FROM tmenus WHERE ejecutar="SMOVPICADA()" AND modulo="SMOVOTR"');
		if($sql==0){
			$data=array();
			$data['modulo']    = 'SMOVOTR';
			$data['secu']      = '0';
			$data['titulo']    = 'PICADA DE NE';
			$data['mensaje']   = 'PICADA DE NE';
			$data['ejecutar']  = 'SMOVPICADA()';
			$data['wejecutar'] = 'SMOVPICADA()';
			//$data['proteo']    = 'picada';
			$this->db->insert('tmenus',$data);
		}

		//Valor para dias de vencimiento
		$this->datasis->traevalor('SMOVDIAS','Numero de dias vencimiento posterior al reparto');

		//Opcion para incluir AN en smov
		$smovan = $this->datasis->traevalor('SMOVAN','(S/N)Incluye AN en cobranza');

		//Crea contador para notas con cobrador OMEGA
		if(!$this->db->table_exists('ndcli2')){
			$mSQL = "
			CREATE TABLE `ndcli2` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";

			$this->db->query($mSQL);
		}

		//Determina si separa el boton de cobro de N.E. y crea anticipo
		$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');

		//Determina si se cobra con diferencial cambiario para las ND
		$this->datasis->traevalor('SMOVDIFND','(S/N)Permite cobrar diferencia en cambio para ND');

		$campos=$this->db->list_fields('smov');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE `smov` DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE `smov` ADD UNIQUE INDEX `unico` (`cod_cli`, `tipo_doc`, `numero`, `fecha`)');
			$this->db->simple_query('ALTER TABLE `smov` ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!in_array('modificado', $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN modificado  TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(), ADD INDEX modificado (modificado)');
		if(!in_array('nroex'    ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN nroex    VARCHAR(15) NULL AFTER ncredito');
		if(!in_array('sucursal' ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN sucursal VARCHAR(2)  NULL AFTER depto');
		if(!in_array('sclisucu' ,$campos)) $this->db->simple_query('ALTER TABLE `smov` ADD COLUMN `sclisucu` INT(11) NULL DEFAULT NULL AFTER `nroriva`;');
		if(!in_array('reduiva'  ,$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN reduiva  DECIMAL(10,2) NULL DEFAULT '0.00'");
		if(!in_array('rebamonto',$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN rebamonto DECIMAL(17,2) NULL DEFAULT '0.00' AFTER `reduiva`");
		if(!in_array('nromanual',$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN `nromanual` VARCHAR(50) NULL AFTER `rebamonto`");
		if(!in_array('moneref'  ,$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN moneref CHAR(3) NULL DEFAULT 'VES'");
		if(!in_array('dolar'    ,$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN dolar DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('dolarcambio',$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN dolarcambio DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('modificado',$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN modificado  TIMESTAMP NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(), ADD INDEX modificado (modificado)');
		if(!in_array('asumido'  ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN asumido VARCHAR(1) NULL DEFAULT NULL');
		if(!in_array('fechadp'  ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN fechadp DATE NOT NULL DEFAULT "0000-00-00"');

		if($smovan=='S'){
			if(!in_array('anticipo'  ,$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN anticipo  DECIMAL(28,2) NULL DEFAULT '0'");
			if(!in_array('anticipod' ,$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN anticipod DECIMAL(18,2) NULL DEFAULT '0'");
		}


		$itcampos=$this->db->list_fields('itccli');
		if(!in_array('id',$itcampos)){
			$mSQL="ALTER TABLE `itccli` ADD COLUMN `id` INT(11) NOT NULL AUTO_INCREMENT AFTER `recriva`, ADD PRIMARY KEY (`id`)";
			$this->db->simple_query($mSQL);
		}

		$itbanc=$this->db->list_fields('banc');
		#CAP-Numero entrada de dinero
		if(!in_array('proxnumin' ,$itbanc)) $this->db->query("ALTER TABLE banc ADD COLUMN proxnumin VARCHAR(12) NULL DEFAULT NULL COMMENT 'Numero entrada de dinero'");

		if(!$this->db->table_exists('smovanula')){
			$mSQL="CREATE TABLE `smovanula` (
				`cod_cli` CHAR(5) NOT NULL,
				`nombre` VARCHAR(40) NULL DEFAULT NULL,
				`tipo_doc` CHAR(2) NOT NULL DEFAULT '',
				`numero` VARCHAR(8) NOT NULL DEFAULT '',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00',
				`monto` DECIMAL(17,2) NULL DEFAULT NULL,
				`impuesto` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				`vence` DATE NULL DEFAULT NULL,
				`observa1` VARCHAR(200) NULL DEFAULT NULL,
				`observa2` VARCHAR(50) NULL DEFAULT NULL,
				`tipo_op` CHAR(2) NULL DEFAULT NULL,
				`fecha_op` DATE NULL DEFAULT NULL,
				`num_op` VARCHAR(12) NULL DEFAULT NULL,
				`codigo` VARCHAR(6) NULL DEFAULT NULL,
				`descrip` VARCHAR(30) NULL DEFAULT NULL,
				`usuario` VARCHAR(12) NULL DEFAULT NULL,
				`estampa` DATE NULL DEFAULT NULL,
				`hora` VARCHAR(8) NULL DEFAULT NULL,
				`transac` VARCHAR(8) NULL DEFAULT NULL,
				`vendedor` VARCHAR(5) NULL DEFAULT NULL,
				`nfiscal` VARCHAR(8) NULL DEFAULT NULL,
				`montasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`monredu` DECIMAL(17,2) NULL DEFAULT NULL,
				`monadic` DECIMAL(17,2) NULL DEFAULT NULL,
				`tasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`reducida` DECIMAL(17,2) NULL DEFAULT NULL,
				`sobretasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`exento` DECIMAL(17,2) NULL DEFAULT NULL,
				`afecta` VARCHAR(8) NOT NULL DEFAULT '',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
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
			$this->db->simple_query("ALTER TABLE `smovanula` ADD COLUMN `sucursal` CHAR(2) NULL DEFAULT NULL AFTER `afecta`");
		}

		$campos=$this->db->list_fields('sfpa');
		if(!in_array('moneda',$campos)){
			$this->db->query("ALTER TABLE `sfpa` ADD COLUMN `moneda` CHAR(3) NULL DEFAULT 'VES' AFTER `cuentach`, ADD COLUMN `montodiv` DECIMAL(18,2) NULL AFTER `moneda`");
		}

		$campos=$this->db->list_fields('itccli');
		if(!in_array('abonod'    ,$campos)) $this->db->query("ALTER TABLE itccli ADD COLUMN abonod  DECIMAL(18,4) NULL DEFAULT '0'");
		if(!in_array('num_ref'   ,$campos)) $this->db->query("ALTER TABLE itccli ADD COLUMN num_ref CHAR(20) NULL");
		//if($this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora')=='S'){
		if(!in_array('gtoadmon',$campos)) $this->db->query("ALTER TABLE itccli ADD COLUMN gtoadmon DECIMAL(22,2) NOT NULL DEFAULT '0'");
		//}

		$campos=$this->db->list_fields('sfpa');
		if(!in_array('moneda',$campos)){
			$this->db->query("ALTER TABLE `sfpa` ADD COLUMN `moneda` CHAR(3) NULL DEFAULT 'VES' AFTER `cuentach`, ADD COLUMN `montodiv` DECIMAL(18,2) NULL AFTER `moneda`");
		}
		if(!in_array('requerido',$campos)){
			$this->db->query("ALTER TABLE `sfpa` ADD COLUMN `requerido` DECIMAL(19.2) DEFAULT 0 ");
		}
		if(!in_array('itmonto2',$campos)){
			$this->db->query("ALTER TABLE `sfpa` ADD COLUMN `itmonto2` DECIMAL(19.2) DEFAULT 0 ");
		}
		if(!in_array('fechadp'  ,$campos)) $this->db->query('ALTER TABLE sfpa ADD COLUMN fechadp DATE NOT NULL DEFAULT "0000-00-00"');
		$campos=$this->db->list_fields('bmov');
		if(!in_array('montod'    ,$campos)) $this->db->query("ALTER TABLE bmov ADD COLUMN montod  DECIMAL(18,4) NULL DEFAULT '0'");


		//Proceso crea itotin por diferencia en cambio si no existe
		$sql = $this->datasis->traevalor('SMOVITOTIN','(S/N)COMPLETA ITOTIN');
		if($sql=='S'){
			$campos=$this->db->list_fields('itotin');
			if(!in_array('afecta'    ,$campos)) $this->db->query('ALTER TABLE itotin ADD COLUMN afecta  VARCHAR(8) NULL DEFAULT NULL');
			if(!in_array('fafecta'   ,$campos)) $this->db->query('ALTER TABLE itotin ADD COLUMN fafecta DATE NOT NULL DEFAULT "0000-00-00"');
			if(!in_array('origen'    ,$campos)) $this->db->query('ALTER TABLE itotin ADD COLUMN origen  VARCHAR(20) NULL DEFAULT NULL');

			$mSQL = '
			SELECT t1.numero
			FROM otin t1
			WHERE NOT EXISTS (SELECT NULL
				FROM itotin t2
				WHERE t1.transac = t2.transac)
			AND t1.observa1 LIKE "%DIFERENCIA EN CAMBIO%"
			AND t1.tipo_doc = "ND"
			';

			$query = $this->db->query($mSQL);

			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$dbnumero = $row->numero;
					$mSQL = 'SELECT * FROM otin WHERE numero='.$dbnumero.' AND observa1 LIKE "%DIFERENCIA EN CAMBIO%" AND tipo_doc = "ND"';
					$dbotin = $this->db->query($mSQL);
					if($dbotin->num_rows() > 0){
						foreach($dbotin->result() as $rows){
							$data=array();
							$data['tipo_doc']	= 'ND';
							$data['numero']  	= $rows->numero;
							$data['codigo']		= 'DFCAC';
							$data['descrip']	= 'DIFERENCIA EN CAMBIO CLIENTES';
							$data['precio']  	= $rows->totals;
							$data['impuesto']  	= $rows->iva;
							$data['importe']  	= $rows->totalg;
							$data['transac']  	= $rows->transac;
							$data['usuario']  	= $rows->usuario;
							$data['estampa']  	= $rows->estampa;
							$data['hora']  		= $rows->hora;
							$data['cantidad']	= '1';
							$data['larga']		= 'DIFERENCIA EN CAMBIO FC'.$rows->afecta;
							$data['afecta']  	= $rows->afecta;
							$data['fafecta']  	= $rows->fafecta;
							$this->db->insert('itotin',$data);
						}
					}
				}
			}
		}

	}
}
