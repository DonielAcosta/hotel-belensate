<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Pretab extends Controller {
	var $mModulo = 'PRETAB';
	var $titp    = 'PRENOMINA';
	var $tits    = 'PRENOMINA';
	var $url     = 'nomina/pretab/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PRETAB', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'716','titulo'=>'Prenomina','mensaje'=>'Prenomina','panel'=>'TRANSACCIONES','ejecutar'=>'nomina/pretab','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//  Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'genepre',  'img'=>'images/engrana.png',              'alt'=>'Genera Prenomina',      'label'=>'Genera Prenomina',    'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'respalda', 'img'=>'images/database_link.png',        'alt'=>'Respaldar Prenominas',  'label'=>'Respaldar/Recuperar', 'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'irecibos', 'img'=>'assets/default/images/print.png', 'alt'=>'Imprimir Recibos',      'label'=>'Imprimir Recibos',    'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'genenom',  'img'=>'images/databaseadd.png',          'alt'=>'Guardar la Pre Nomina', 'label'=>'Guardar la PreNom',   'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'regene',   'img'=>'images/repara.png',               'alt'=>'Regenerar Pre Nomina',  'label'=>'Regenerar PreNom',    'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'cargar',   'img'=>'images/agregatodo4.png',          'alt'=>'Cargar desde Bonos',    'label'=>'Cargar Bono',         'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'carganom3','img'=>'images/crucealto.png',            'alt'=>'Carga los Descuentos en Nominas de Terceros', 'label'=>'Dctos Nomina 3eros', 'tema'=>'anexos'));
		
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('PRETAB', 'JQ');
		$param['otros']       = $this->datasis->otros('PRETAB', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	function griddep(){
		$grid = $this->defgrid();
		print_r($grid->deploy());
	}

	//******************************************************************
	//  Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script>';

		// Prepara Prenomina
		$mSQL="SELECT a.codigo, CONCAT(a.codigo,' ', a.tipo, ' ', a.nombre) AS descrip
			FROM noco AS a
			LEFT JOIN pers AS b ON b.contrato=a.codigo AND b.status='A'
			WHERE (b.contrato IS NOT NULL OR a.tipo='O')
			GROUP BY a.codigo
			ORDER BY (IF(a.tipo='S',0,IF(a.tipo='Q',1,IF(a.tipo='B',2,3)))),a.codigo";
		$noco = $this->datasis->llenaopciones($mSQL, false, 'mcontrato');
		$noco = str_replace('"',"'",$noco);

		$mSQL="SELECT a.codigo, CONCAT(a.codigo,' ', a.tipo, ' ', a.nombre) AS descrip
			FROM noco AS a
			JOIN pers AS b ON b.contrato=a.codigo
			WHERE a.tipo<>'O' AND b.status='A'
			GROUP BY a.codigo
			ORDER BY a.codigo";
		$mpers = $this->datasis->llenaopciones($mSQL, false, 'mpers');
		$mpers = str_replace('"',"'",$mpers);
		$tasa = $this->datasis->tasafecha('','oficial', 'USD');

		$bodyscript .= '
		var editid  = 0;
		var mcome1 = "<h1>Generar Pre-Nomina</h1>"+
			"<div style=\'text-align:center\'><p style=\'margin-bottom: 0;font-weight: bold;\'>Seleccione el Contrato:</p>"+"'.$noco.'</div><br>"+
			"<div id=\'preno_pers\' style=\'text-align:center;background-color:#E3DCB2; border-radius: 5px;\'><p style=\'margin-bottom: 0;font-weight: bold;\'>Aplicado a los trabajadores de:</p>"+"'.$mpers.'</div><br>"+
			"<table align=\'center\'>"+
			"<tr><td style=\'font-weight: bold;\'>Fecha de Corte: </td><td><input type=\'text\' id=\'mfechac\' name=\'mfechac\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr>"+
			"<tr><td style=\'font-weight: bold;\'>Fecha de Pago:  </td><td><input type=\'text\' id=\'mfechap\' name=\'mfechap\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr>"+
			"<tr><td style=\'font-weight: bold;\'>Tasa Dolar:  </td><td><input type=\'text\' id=\'mtasa\' name=\'mtasa\' size=\'10\' class=\'inputnum\' value=\''.$tasa.'\'></td></tr>"+
			"</table>";

		var mprepanom ={
			state0: {
				html: mcome1,
				buttons: { Generar: true, Cancelar: false },
				submit: function(e,v,m,f){
					mnuevo = f.mcodigo;
					if(v){
						$.prompt.goToState(\'state2\');
						$.post("'.site_url('nomina/prenom/geneprenom').'/", { contrato: f.mcontrato, fechac: f.mfechac, fechap: f.mfechap, pers: f.mpers, tasa: f.mtasa },
							function(data){
								$.prompt.goToState(\'state1\');
								$(\'#in_prome2\').text(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
						});
						return false;
					}
				}
			},
			state1: {
				html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
				focus: 1,
				buttons: { Ok:true },
				submit: function(e,v,m,f){
					window.location.reload();
				}
			},
			state2: {
				html: "<h1>Generando la nomina</h1> Por favor espere...",
				buttons: {},
				submit: function(e,v,m,f){ return false; }
			}
		};
		';

		$bodyscript .= '
		$("#genepre").click( function(){
			var pron = $.prompt(mprepanom);
			$("#mfechac").datepicker({dateFormat:"dd/mm/yy"});
			$("#mfechap").datepicker({dateFormat:"dd/mm/yy"});
			$("#mcontrato").change(function() {
				var s     = $("#mcontrato :selected").text();
				var arr_s = s.split(" ");
				if(arr_s[1]=="O"){
					$("#preno_pers").show();
				}else{
					$("#preno_pers").hide();
				}
			});
			$("#mcontrato").change();
		});
		';

		$bodyscript .= '
		$("#regene").click( function(){
			var mrege =
			{
				state0: {
					html: "<h1>Regenerar Pre Nomina </h1>Regenera la nomina si se hicieron cambios en los trabajadores, contratos o conceptos.",
					buttons: { Regenerar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							$.post("'.site_url('nomina/prenom/regenepre').'", function(data){
								var json = JSON.parse(data);
								if (json.status == "A"){
									$(\'#in_prome3\').text(json.mensaje);
									$.prompt.goToState(\'state1\');
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}else{
									$(\'#in_prome3\').text(json.mensaje);
									$.prompt.goToState(\'state1\');
								}
							});
							return false;
						}
					}
				},
				state1: {
					html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>",
					focus: 1,
					buttons: { Ok:true }
				}
			};
			$.prompt(mrege);
		});';

		// Guarda Nomina
		$bodyscript .= '
		var mguardanom = {
			state0: {
				html: "<h1>Guarda la Nomina</h1>Guarda la nomina al historico y genera los movimientos correspondientes en cuentas por cobrar y pagar.",
				buttons: { Generar: true, Cancelar: false },
				submit: function(e,v,m,f){
					mnuevo = f.mcodigo;
					if (v) {
						$.post("'.site_url($this->url.'nomina').'/",
							function(data){
								$.prompt.goToState(\'state1\');
								$(\'#in_prome1\').text(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
						});
						return false;
					}
				}
			},
			state1: {
				html: "<h1>Resultado</h1><span id=\'in_prome1\'></span>",
				focus: 1,
				buttons: { Ok:true }
			}
		};
		$("#genenom").click( function(){
			$.prompt(mguardanom);
		});';

		$mSQL = 'SELECT a.concepto, concat(a.concepto," ",a.descrip) descrip FROM conc a JOIN prenom b ON a.concepto=b.concepto WHERE a.descrip LIKE "BONO%" OR a.descrip LIKE "BONIFICA%" GROUP BY a.concepto ORDER BY descrip';
		$concep = $this->datasis->llenaopciones($mSQL, true, 'mconcep');
		$concep = str_replace('"',"'",$concep);

		// Cargar Bonos
		$bodyscript .= '
		var mcargar = {
			state0: {
				html: "<h1>Cargar desde la tabla de Bonos</h1>Concepto: '.$concep.'",
				buttons: { Cargar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.post("'.site_url($this->url.'cargabon').'/"+f.mconcep,
							function(data){
								$.prompt.goToState(\'state1\');
								$(\'#in_prome1\').text(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
						});
						return false;
					}
				}
			},
			state1: {
				html: "<h1>Resultado</h1><span id=\'in_prome1\'></span>",
				focus: 1,
				buttons: { Ok:true }
			}
		};
		$("#cargar").click( function(){
			$.prompt(mcargar);
		});';

		$contador = $this->datasis->dameval('SELECT count(*) FROM prenom');
		if ($contador>0) {
			$bodyscript .= '$( document ).ready(function() {
				$("#carganom3").show();	
			});';
		}else{
			$bodyscript .= '$( document ).ready(function() {
				$("#carganom3").hide();
			});';
		};

	/*
		$mSQL = 'SELECT numero, numero descrip FROM pbono GROUP BY numero DESC LIMIT 10';
		$numero = $this->datasis->llenaopciones($mSQL, true, 'mnumero');
		$numero = str_replace('"',"'",$numero);
	*/
	
		$bodyscript .= '
		$("#carganom3").click( function(){
			$.prompt("<h1>¿Cargar deudas de empleados con terceros?</h1>Carga las deudas adquiridas por los empleados con terceros <br>segun la relacion ",{
			buttons: { Si: 1, No: 2 },
			submit: function(e,v,m,f){
				if(v == 1){
					$.post("'.site_url($this->url.'cargadeuda').'/"+f.mnumero, function(data){
						$.prompt("<h1>"+data+"</h1>");
					});
				}
			}})
		});';


		//Busca nominas respaldadas
		$query = $this->db->query("SHOW TABLES LIKE 'PRENOM%'");
		
		$respaldos = '';
		if($query->num_rows() > 0){
			$respaldos .= '<center><select id=\'mtabla\' name=\'mtabla\'>';
			$respaldos .= '<option value=\'\'>Seleccione un Respaldo</option>';
			foreach( $query->result_array() as $row ) {
				$tabla   = substr(current($row),6);
				$dbtabla = $this->db->escape($tabla);

				$value   = htmlspecialchars(current($row));
				$value   = str_replace(array("'", '"'), array("&#39;", "&quot;"), $value);

				$respaldos .= '<option value=\''.$value.'\'>';
				$respaldos .= dbdate_to_human($this->datasis->dameval("SELECT fecha FROM `".current($row)."` LIMIT 1"))." ";

				$nom = htmlspecialchars($this->datasis->dameval("SELECT CONCAT(codigo,' ',nombre) AS nomina FROM noco WHERE codigo=${dbtabla}"));
				$nom = str_replace(array("'", '"'), array("&#39;", "&quot;"), $nom);
				$respaldos .= $nom;
				$respaldos .= '</option>';
			}
			$respaldos .= '</select></center>';
		}

		// Respaldar y Recuperar Nomina
		$bodyscript .= '
		var mcome = "<h1>Respaldar y Recuperar Pre-Nominas</h1>"+
			"<p>Si va a respaldar solo presione el boton de RESPALDAR.</p>"+
			"<p>Para traer un respaldo seleccionelo y presione el boton RECUPERAR </p>'.$respaldos.'";

		var mcontenido =
		{
			state0: {
				html: mcome,
				buttons: { Respaldar:1, Recuperar:2, salir:false},
				submit: function(e,v,m,f){
					mnuevo = f.mcodigo;
					if (v == 1 ) {
						$.post("'.site_url($this->url.'respalda').'/",
							function(data){
								$.prompt.goToState(\'state1\');
								$(\'#in_prom\').text(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
						});
						return false;

					} else if ( v == 2 ) {
						$.post("'.site_url($this->url.'recupera').'/"+f.mtabla,
							function(data){
								$.prompt.goToState(\'state1\');
								$(\'#in_prome\').text(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
						});
						return false;
					}
				}
			},
			state1: {
				html: "<h1>Resultado</h1><span id=\'in_prome\'></span>",
				focus: 1,
				buttons: { Ok:true }
			}
		};

		$("#respalda").click( function(){
			$.prompt(mcontenido);
		});
		';

		$bodyscript .= '
		$("#irecibos").click( function() {
			var cpers = $("#newapi'.$grid0.'").getGridParam("records");
			var vals  = 20;
			if(cpers<=30) vals = cpers;
			$.prompt("<h2>N&uacute;mero de recibos por impresi&oacute;n?</h2><center><input class=\'inputnum\' type=\'text\' id=\'ilimite\' name=\'ilimite\' value=\'"+vals+"\' maxlength=\'2\' size=\'10\' > <b>/"+cpers+"</b>",{
				buttons: { Imprimir: true, Salir: false },
				loaded:  function(e){ $("#ilimite").numeric(); },
				submit:  function(e,v,m,f){
					if(v){
						$.post("'.site_url($this->url.'irecibos').'/"+f.ilimite,
						function (data){
							$("#fshow").html(data);
							$("#fshow").dialog( "open" );
						});
					}
				}
			});
		});';


		$bodyscript .= '
		function frecibo(id){
			$.ajax({
				url: "'.site_url($this->url.'recibo').'/"+id,
				success: function(msg){
					$("#ladicional").html(msg);
				}
			});
		};
		';


		$bodyscript .= '
		function pretabadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function pretabedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				editid = id;
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog("open");
				});
			} else {
				editid = 0;
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function pretabshow(){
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
		function pretabdel(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var sid = $("#newapi'.$grid0.'").jqGrid("getGridParam","selarrrow");
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'borrar').'", { selec : sid }).done(function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminados");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
								location.reload();
							}else{
								apprise("Registro no puede ser eliminado");
							}
						}catch(e){
							apprise("Error Eliminando Registro!!");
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
			var tips = $(".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';


		$titulo = $this->datasis->dameval("SELECT CONCAT_WS(' ',b.codigo, b.nombre, 'Fecha:', a.fecha) contrato FROM prenom a JOIN noco b ON a.contrato=b.codigo LIMIT 1");

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 550, width: 800, modal: true, title: "'.$titulo.'",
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
									$.post("'.base_url().'nomina/prenom/calcula/"+json.pk,function(){
										grid.trigger("reloadGrid",[{current:true}]);
										if(editid > 0){
											var ret = grid.jqGrid(\'getRowData\',editid);
											frecibo(editid);
										}
									});
									$( "#fedita" ).dialog( "close" );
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
		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	// Cargar Bono
	function cargabon($concepto = ''){
		if ( !empty($concepto) ){
			$mes = $this->datasis->dameval('SELECT max(mes) FROM pbono');
			$mSQL = '
			UPDATE prenom a 
			JOIN pbono  b ON a.codigo = b.codigo 
			SET a.monto = ROUND(b.ajustado/2,2) 
			WHERE a.concepto = "'.$concepto.'" AND b.mes='.$mes;
			$this->db->query($mSQL);
			//echo  $mSQL;die();
			$mSQL = '
			UPDATE pretab a 
			JOIN pbono b ON a.codigo = b.codigo 
			SET c'.$concepto.'=b.ajustado/2, total=b.ajustado/2
			WHERE b.mes='.$mes;
			
			$this->db->query($mSQL);
			echo 'Bonos Cargados';
		} else {
			echo 'Concepto no especificado';
		}
		
	}

	// Borrar empleado
	function borrar(){ // $id = 0){
		$selec = $this->input->post('selec');
		if(is_array($selec)){
			foreach($selec as $id){
				$id = intval($id);
				if($id > 0){
					$codigo  = $this->datasis->dameval('SELECT codigo FROM pretab WHERE id='.$id);
					$dbcodigo= $this->db->escape($codigo);
					$this->db->query('DELETE FROM pretab WHERE codigo='.$dbcodigo);
					$this->db->query('DELETE FROM prenom WHERE codigo='.$dbcodigo);
				}
				
			}
			$rt=array(
				'status'  => 'A',
				'mensaje' => 'Persona Eliminada',
				'pk'      => $selec
			);
		}else{
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'No hay personas seleccionadas',
				'pk'      => null
			);
		}
	
		echo json_encode($rt);
		
	}

	// Fracciona los recibos para no sobrecargar el servidor
	//
	function irecibos($limite = 10){
		$limite = intval($limite);
		if($limite <= 4) $limite = 10;

		$formato = $this->datasis->dameval('SELECT b.formato FROM prenom a JOIN noco b ON a.contrato=b.codigo JOIN formatos c ON b.formato=c.nombre LIMIT 1');
		if(empty($formato)){
			$formato = 'RECIBO';
		}

		$msalida  = '<script type="text/javascript">
		function mandaimp(desde,hasta){
			'.$this->datasis->jwinopen(site_url('formatos/ver/'.$formato)."/'+desde+'/'+hasta").';
		}
		</script>';

		$msalida .= '<h1>IMPRIMIR RECIBOS DE NOMINA</h1>';
		$cantidad = intval($this->datasis->dameval('SELECT COUNT(*) FROM pretab'));
		if($cantidad <= 0){
			echo 'Nomina sin trabajadores';
			return false;
		}

		$grupos   = ceil($cantidad/$limite);
		$msalida .= '<div align="center">
<style scoped>
.botonir {
	border-top: 1px solid #96d1f8;
	background: #65a9d7;
	background: -webkit-gradient(linear, left top, left bottom, from(#3e779d), to(#65a9d7));
	background: -webkit-linear-gradient(top, #3e779d, #65a9d7);
	background: -moz-linear-gradient(top, #3e779d, #65a9d7);
	background: -ms-linear-gradient(top, #3e779d, #65a9d7);
	background: -o-linear-gradient(top, #3e779d, #65a9d7);
	padding: 9.5px 19px;
	-webkit-border-radius: 7px;
	-moz-border-radius: 7px;
	border-radius: 7px;
	-webkit-box-shadow: rgba(0,0,0,1) 0 1px 0;
	-moz-box-shadow: rgba(0,0,0,1) 0 1px 0;
	box-shadow: rgba(0,0,0,1) 0 1px 0;
	text-shadow: rgba(0,0,0,.4) 0 1px 0;
	color: white;
	font-size: 15px;
	font-family: Helvetica, Arial, Sans-Serif;
	text-decoration: none;
	vertical-align: middle;
	width:150px;
	}
.botonir:hover {border-top-color: #28597a;background: #28597a;color: #ccc;}
.botonir:active {border-top-color: #1b435e;background: #1b435e;}
</style>';

		for($i=1;$i<=$grupos;$i++){
			$desde = $i*$limite-$limite+1;
			$hasta = $i*$limite;
			if($hasta > $cantidad) $hasta = $cantidad;
			$msalida .= '<button class="botonir" onclick="mandaimp('.($desde-1).','.$limite.')"><strong style="color:yellow">'.$i.'</strong> del '.$desde.' al '.$hasta.'</button>';
		}
		$msalida .= '</div>';

		echo $msalida;
	}

	//******************************************************************
	//  Recibo de Nomina
	//
	function recibo($id){
		$this->load->library('pnomina');

		$row = $this->datasis->damerow("SELECT TRIM(a.codigo) AS codigo, CONCAT_WS(', ',TRIM(b.apellido),TRIM(b.nombre)) AS nombre, CONCAT(b.nacional,b.cedula) ci, b.enlace, b.cuotafija FROM pretab a JOIN pers b ON a.codigo=b.codigo WHERE a.id=${id}");
		if(empty($row)){
			echo 'Recibo no encontrado';
			return '';
		}

		$codigo    = $row['codigo'];
		$nombre    = ucwords(mb_strtolower($row['nombre']));
		$nombre    = (preg_match('//u', $row['nombre'])? $nombre : utf8_encode($nombre));
		$cedula    = empty($row['ci'])? '~':$row['ci'];
		$cod_cli   = $row['enlace'];
		$cuotafija = $row['cuotafija'];

		$fecha   = date('Y-m-d');
		$mPRESTA = 0;
		$mSALDO  = 0;

		$mSQL = "SELECT a.concepto, b.descrip, a.tipo, a.monto, a.valor, a.fecha, a.monto FROM prenom a JOIN conc b ON a.concepto=b.concepto WHERE MID(a.concepto,1,1)<>'9' AND a.valor<>0 AND a.codigo=".$this->db->escape($codigo)." ORDER BY tipo, a.concepto";
		$query = $this->db->query($mSQL);

		//$data = $query->row();
		$salida = '';
		$salida  .= '<table width="90%" style="background:#FBEC88;" align="center">';
		$salida  .= '<tr><td>Cod: '.$codigo.'</td><td>C.I. '.$cedula.'</td></tr>';
		$salida  .= '<tr><td colspan="2">'.$nombre.'</td></tr>';
		$salida  .= '</table>';

		$salida  .= '<table width="90%" border="1" align="center" cellspacing="0" cellpadding="0">';
		$total = 0;

		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$salida .= "<tr><td title='".$row->concepto."'>".$row->descrip."</td>";
				if($row->valor < 0)
					$salida .= "<td align='right' style='color:red;' title='".$row->monto."'>".nformat($row->valor)."</td>";
				else
					$salida .= "<td align='right' title='".$row->monto."'>".nformat($row->valor)."</td>";
				$salida .= "</tr>";

				$total += $row->valor;
				$fecha = $row->fecha;
			}
		}
		$salida .= "<tr style='background:#BAF202;'><td>Total a Pagar</td><td align='right'>".nformat($total)."</td></tr>\n";
		$salida .= "</table>\n";

		// PRESTAMOS
		// revisa si el contrato contempla descuento de prestamos
		$prestamos = $this->datasis->dameval("SELECT b.prestamos FROM prenom a JOIN noco b ON a.contrato=b.codigo GROUP BY a.contrato");
		if(!empty($cod_cli) && $prestamos == 'S'){
			$mSQL  = "SELECT a.tipo_doc, a.numero, b.monto, b.abonos, a.cuota, b.monto-b.abonos saldo ";
			$mSQL .= "FROM pres a JOIN smov b ON a.cod_cli=b.cod_cli AND a.tipo_doc=b.tipo_doc AND a.numero=b.numero ";
			$mSQL .= "WHERE a.cod_cli='".$cod_cli."' AND b.monto>b.abonos AND a.apartir<='".$fecha."'";
			$query = $this->db->query($mSQL);
			$deuda = 0;
			if ($query->num_rows() > 0){
				$salida .= '<table width="90%" border="0" align="center" style="border:1px solid; background:#E4E4E4;">';
				$salida .= '<tr><td colspan="3" align="center">PRESTAMOS</td></tr>';
				foreach ($query->result() as $row){
					$salida .= '<tr><td>'.$row->tipo_doc.$row->numero.'</td><td>'.nformat($row->saldo).'</td><td>'.nformat($row->cuota).'</td></tr>';
					$mSALDO += $row->cuota;
					$deuda  += $row->saldo;
				}
				if ( $cuotafija > 0 ){
					if ( $cuotafija > $deuda )
						$salida .= "<tr style='background:#BAF202;'><td>Neto a Pagar</td><td align='right' colspan='2'>".nformat($total-$deuda)."</td></tr>\n";
					else
						$salida .= "<tr style='background:#BAF202;'><td>Neto a Pagar</td><td align='right' colspan='2'>".nformat($total-$cuotafija)."</td></tr>\n";
				} else
					$salida .= "<tr style='background:#BAF202;'><td>Neto a Pagar</td><td align='right' colspan='2'>".nformat($total-$mSALDO)."</td></tr>\n";
				$salida .= "</table>\n";
			}
		}
		$this->pnomina->CODIGO = $codigo;
		$anti = $this->pnomina->ANTIGUEDAD();
		$salida .= "<center>Antiguedad ".$anti[0].' A&ntilde;os '.$anti[1].' Meses '.$anti[2]." D&iacute;as</center>";
		echo $salida;
	}


	//******************************************************************
	// Respalda Nomina Activa
	function respalda(){
		$mCONTRATO = $this->datasis->dameval("SELECT TRIM(contrato) contrato FROM prenom LIMIT 1");
		$mTABLA    = strtoupper("PRENOM".$mCONTRATO);
		$this->db->query("DROP TABLE IF EXISTS ".$mTABLA);
		$this->db->query("CREATE TABLE ".$mTABLA." SELECT * FROM prenom");
		echo "Nomina Respaldada ".$mCONTRATO;

	}


	//******************************************************************
	// carga deuda de los empleados con terceros
	//
	function cargadeuda($numero=''){
		if (!empty($numero)){
			$this->db->simple_query('CALL sp_transdeuda()');
			$afectados = ($this->db->affected_rows())/2;
			echo 'Deuda Cargada a '.$this->db->affected_rows(). ' empleados';
		} else {
			echo 'Numero errado';
		}
	}


	//******************************************************************
	// Recupera Nomina Guardada
	function recupera($nomina){
		$this->load->library('pnomina');
		$this->db->query('TRUNCATE TABLE prenom');
		$this->db->query("INSERT INTO prenom SELECT * FROM $nomina");
		$this->pnomina->creapretab();
		$this->pnomina->llenapretab();
		$mreg = $this->datasis->damereg("SELECT contrato, fecha FROM prenom LIMIT 1");
		echo "Nomina Restaurada para el Contrato ".$mreg['contrato']." de Fecha ".dbdate_to_human($mreg['fecha']);
	}


	//******************************************************************
	//  Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('frec');
		$grid->label('Frec');
		$grid->params(array(
			'search'        => 'true',
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('total');
		$grid->label('Total');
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

		$query = $this->db->query('DESCRIBE pretab');
		$i = 0;
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				if(substr($row->Field,0,1) == 'c' && $row->Field != 'codigo'){

					$etiq = $this->datasis->dameval("SELECT CONCAT(TRIM(encab1), ' ', encab2 ) encabeza FROM conc WHERE concepto=".$this->db->escape(substr($row->Field,1,4)));
					$grid->addField($row->Field);
					$grid->label($etiq);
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
				}
			}
		}

		$titulo='';
		$row = $this->datasis->damerow("SELECT b.codigo, b.nombre, a.fecha FROM prenom a JOIN noco b ON a.contrato=b.codigo LIMIT 1");
		if(!empty($row)){
			$titulo .= '('.htmlentities(trim($row['codigo'])).') '.htmlentities(trim($row['nombre'])).' Fecha: '.dbdate_to_human($row['fecha']);
		}

		$cana   = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM pretab');

		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight(290);
		$grid->setHeight('$("#RightPane").height()-100');
		$grid->setTitle($titulo.' Trabajadores: <span id="canapers">'.$cana.'</span>');
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);

		$grid->setOnSelectRow('
		function(id){
			if (id){
				var ret = $(gridId1).jqGrid(\'getRowData\',id);
				frecibo(id);
			}
		}');

		$grid->setloadComplete('
		function(r){
			if(r != null && typeof r.records != "undefined" && typeof r.totrec != "undefined"){
				$("#info_tabla").html("Trabajadores: <span style=\'font-weight:bold;color:#0000FF;font-size:1.4em;\'>"+r.records+"</span> / <b>"+r.totrec+"</b>")
				$("#canapers").text(r.totrec);
			}
		}');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(   false);
		$grid->setEdit(  $this->datasis->sidapuede('PRETAB','MODIFICA%'));
		$grid->setDelete($this->datasis->sidapuede('PRETAB','BORR_REG%'));
		$grid->setSearch($this->datasis->sidapuede('PRETAB','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: pretabadd, editfunc: pretabedit, delfunc: pretabdel, viewfunc: pretabshow');
		$grid->setOndblClickRow(',ondblClickRow: function(id){ pretabedit(); return; }');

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
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('pretab');

		$response   = $grid->getData('pretab', array(array()), array(), false, $mWHERE );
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
		$mcodp  = 'numero';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM pretab WHERE `${mcodp}`=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('pretab', $data);
					echo 'Registro Agregado';

					logusu('PRETAB','Registro numero INCLUIDO');
				} else
					echo "Ya existe un registro con ese ${mcodp}";
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT ${mcodp} FROM pretab WHERE id=${id}");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM pretab WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE pretab SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("pretab", $data);
				logusu('PRETAB',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('pretab', $data);
				logusu('PRETAB',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM pretab WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM pretab WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->simple_query("DELETE FROM pretab WHERE id=$id ");
				//logusu('PRETAB',"Registro numero ELIMINADO");
				echo "Registro Eliminado";

			}
		}
	}

	//******************************************************************
	//
	function dataedit(){
		$this->rapyd->load('dataform');

		if($this->uri->segment($this->uri->total_segments()) != 'process'){
			$id = intval($this->uri->segment($this->uri->total_segments()));
		}else{
			$id = intval($this->uri->segment($this->uri->total_segments()-1));
		}

		$edit = new DataForm('nomina/pretab/dataedit/'.$id.'/process');

		$mReg = $this->datasis->damereg("SELECT codigo, frec, fecha, nombre, total FROM pretab WHERE id=${id}");
		if(empty($mReg)){
			echo 'Registro no encontrado';
			return false;
		}
		$codigo = $mReg['codigo'];

		$edit->back_url = site_url('nomina/pretab/index');

		if(empty($mReg)){
			echo 'Registro no encontrado '.$id;
			return true;
		}

		$edit->id = new hiddenField('ID','id');
		$edit->id->insertValue = $id;

		$edit->codigo = new inputField('C&oacute;digo','codigo');
		$edit->codigo->rule        = '';
		$edit->codigo->size        = 10;
		$edit->codigo->maxlength   = 15;
		$edit->codigo->insertValue = $codigo;

		$edit->frec = new inputField('Frecuencia','frec');
		$edit->frec->rule        = '';
		$edit->frec->size        =  3;
		$edit->frec->maxlength   =  1;
		$edit->frec->insertValue = $mReg['frec'];

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule      = 'chfecha';
		$edit->fecha->mode      = 'autohide';
		$edit->fecha->size      = 10;
		$edit->fecha->maxlength =  8;
		$edit->fecha->calendar  = false;
		$edit->fecha->insertValue = $mReg['fecha'];

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule      = '';
		$edit->nombre->size      = 30;
		$edit->nombre->maxlength = 30;
		$edit->nombre->insertValue = $mReg['nombre'];

		$edit->total = new inputField('Total','total');
		$edit->total->rule      = 'numeric';
		$edit->total->css_class = 'inputnum';
		$edit->total->size      = 12;
		$edit->total->maxlength = 12;
		$edit->total->insertValue = $mReg['total'];

		$arr_concs = array();
		$query = $this->db->query('DESCRIBE pretab');
		if($query->num_rows() > 0){
			$dbcodigo = $this->db->escape($codigo);
			foreach($query->result() as $row){
				if(substr($row->Field,0,1) == 'c' && $row->Field != 'codigo' && substr($row->Field,1,1) != '9' ) {
					$concepto  = substr($row->Field,1,4);
					$dbconcepto= $this->db->escape($concepto);
					$reg = $this->datasis->damereg('SELECT descrip descrip, formula FROM conc WHERE concepto='.$dbconcepto);
					if(empty($reg)){
						$nombre  = 'CONCEPTO NO ENCONTRADO '.$concepto;
						$formula = '';
					}else{
						$nombre  = $reg['descrip'];
						$formula = $reg['formula'];
					}
					$arr_concs[$concepto] = $formula;
					$dReg = $this->datasis->damereg('SELECT monto, valor, formula FROM prenom WHERE codigo='.$dbcodigo.' AND concepto='.$dbconcepto);
					if(empty($dReg)){
						$obj = $row->Field;
						$edit->$obj = new freeField($nombre,$nombre,'--');

						$obj = 'f'.$row->Field;
						$edit->$obj = new freeField($nombre,$nombre,"Concepto ${concepto} no aplica para este trabajador");
					}else{
						$obj = $row->Field;
						if(strpos($formula, 'MONTO')) {
							$edit->$obj = new inputField($nombre, $obj);
							$edit->$obj->rule      = 'numeric';
							$edit->$obj->css_class = 'inputnum';
							$edit->$obj->size      = 13;
							$edit->$obj->maxlength = 15;
							$edit->$obj->insertValue = $dReg['monto'];
						} else {
							$edit->$obj = new freeField($nombre,$nombre,$dReg['monto']);
						}

						$obj = 'f'.$row->Field;
						$edit->$obj = new inputField('', $obj);
						$edit->$obj->size      = 60;
						$edit->$obj->maxlength = 250;
						$edit->$obj->insertValue = $dReg['formula'];
					}

				}
			}
		}
		$edit->build_form();

		if($edit->on_success()){
			$codigo   = $edit->codigo->newValue;
			$dbcodigo = $this->db->escape($codigo);
			foreach($arr_concs as $concepto=>$formula){
				$concepto  = (string) $concepto;
				$dbconcepto= $this->db->escape($concepto);

				$obj = 'c'.$concepto;
				$monto = 0;
				if ( isset($edit->$obj->newValue) )
					$monto = floatval($edit->$obj->newValue);

				if(empty($monto)){
					$monto=0;
				}
				$mSQL='UPDATE prenom SET monto='.$monto.' WHERE codigo='.$dbcodigo.' AND concepto='.$dbconcepto;
				$this->db->query($mSQL);

				// Modifica las formulas
				$objf    = 'fc'.$concepto;
				$formula = $this->datasis->dameval('SELECT formula FROM conc WHERE concepto='.$dbconcepto);
				if(isset($edit->$objf->newValue)){
					$formula = $this->db->escape($edit->$objf->newValue);
					$this->db->query('UPDATE prenom SET formula='.$formula.' WHERE codigo='.$dbcodigo.' AND concepto='.$dbconcepto);
				}
			}
			$rt=array(
				'status'  => 'A',
				'mensaje' => 'Registro guardado',
				'pk'      => $codigo
			);
			echo json_encode($rt);
		}else{
			$conten=array();
			$conten['arr_concs']=  array_keys($arr_concs);
			$conten['form']     =& $edit;
			$this->load->view('view_pretab', $conten);

		}
	}


	//******************************************************************
	// GENERA LA NOMINA
	//
	function nomina(){
		$mSQL = 'UPDATE prenom SET valor=ABS(valor) WHERE MID(concepto,1,1)="9"';
		$this->db->query($mSQL);
		
		$mSQL = '
			SELECT a.fecha, a.contrato, a.trabaja, a.fechap, b.prestamos 
			FROM prenom a 
			JOIN noco b ON a.contrato = b.codigo 
			LIMIT 1';
		$mreg = $this->datasis->damereg($mSQL);

		if( empty($mreg)){
			echo 'Prenomina no encontrada';
			return false;
		}

		$fecha      = $mreg['fecha'];
		$contrato   = $mreg['contrato'];
		$trabaja    = $mreg['trabaja'];
		$fechap     = $mreg['fechap'];
		$pprestamo  = $mreg['prestamos'];

		$dbfecha    = $this->db->escape($fecha   );
		$dbcontrato = $this->db->escape($contrato);
		$dbtrabaja  = $this->db->escape($trabaja );
		$dbfechap   = $this->db->escape($fechap  );

		$mSQL = '
			SELECT GROUP_CONCAT( DISTINCT b.ctaac) AS proveed, GROUP_CONCAT( DISTINCT a.concepto) AS concepto,COUNT(*) AS cana
			FROM prenom a
			JOIN conc b ON a.concepto=b.concepto
			JOIN pers c ON a.codigo=c.codigo
			LEFT JOIN sprv d ON b.ctaac=d.proveed
			WHERE valor<>0 AND tipod="P" AND tipoa="P" AND d.proveed IS NULL';
		$row = $this->datasis->damerow($mSQL);
		if(!empty($row)){
			if(intval($row['cana'])>0){
				echo 'Nomina no se puede guardar, faltan los proveedores '.$row['proveed'].' asignados a los conceptos: '.$row['concepto'];
				return false;
			}
		}

		$mSQL = '
			SELECT GROUP_CONCAT( DISTINCT b.ctaac) AS proveed, GROUP_CONCAT( DISTINCT a.concepto) AS concepto,COUNT(*) AS cana
			FROM prenom AS a
			JOIN conc AS b ON a.concepto=b.concepto
			LEFT JOIN sprv AS d ON ctaac=d.proveed
			WHERE valor<>0 AND tipod="G" AND d.proveed IS NULL';
		$row = $this->datasis->damerow($mSQL);
		if(!empty($row)){
			if(intval($row['cana'])>0){
				echo 'Nomina no se puede guardar, faltan los proveedores '.$row['proveed'].' asignados a los conceptos: '.$row['concepto'];
				return false;
			}
		}

		$mSQL = '
			SELECT GROUP_CONCAT( DISTINCT b.ctade) AS mgas,GROUP_CONCAT( DISTINCT b.concepto) AS conc, COUNT(*) AS cana
			FROM prenom a
			JOIN conc b ON a.concepto=b.concepto
			JOIN pers c ON a.codigo=c.codigo
			JOIN depa d ON c.depto=d.departa
			LEFT JOIN mgas AS e ON b.ctade=e.codigo
			WHERE a.valor<>0 AND b.tipod=\'G\' AND e.codigo IS NULL';
		$row = $this->datasis->damerow($mSQL);
		if(!empty($row)){
			if(intval($row['cana'])>0){
				echo 'Nomina no se puede guardar, faltan el maestro de gasto para los codigos: '.$row['mgas'].' asociados a los conceptos: '.$row['conc'].' como cuenta deudora.';
				return false;
			}
		}

		$tipo   = trim($this->datasis->dameval("SELECT tipo FROM noco WHERE codigo=${dbcontrato}"));
		
		$mSQL = "
			SELECT COUNT(*) AS cana 
			FROM nomina 
			WHERE contrato=${dbcontrato} AND fecha=${dbfecha} AND trabaja=${dbtrabaja}";
		$existe = intval($this->datasis->dameval($mSQL));

		if($existe > 0 && $tipo <> 'O'){
			echo 'Nomina ya Guardada debe eliminarla primero';
			return false;
		}

		$mNOMINA  = $this->datasis->fprox_numero('nnomina');
		$mGSERNUM = $this->datasis->fprox_numero('ngser');
		$mFREC    = $tipo;
		$dbmFREC  = $this->db->escape($mFREC);

		$transac  = $this->datasis->fprox_numero('ntransa');
		$estampa  = date('Ymd');
		$hora     = date('H:i:s');
		$usuario  = $this->session->userdata('usuario');
		$dbusuario= $this->db->escape($usuario);

		// GENERAR ITEMS GITSER
		$mGSER = $this->datasis->fprox_numero('ngser');
		$mSQL= "INSERT INTO gitser (fecha, numero, proveed, codigo, descrip, precio,   iva, importe, unidades, fraccion, almacen, departa, sucursal, usuario, estampa, transac)
				SELECT fechap fecha, '${mNOMINA}' numero, ctaac proveed, ctade codigo, CONCAT(RTRIM(b.descrip),' ',COALESCE(d.depadesc,'')),SUM(valor),0,SUM(valor),0,0,'',d.enlace,c.sucursal,${dbusuario},'${estampa}','${transac}'
				FROM prenom a
				JOIN conc      b ON a.concepto = b.concepto
				JOIN pers      c ON a.codigo   = c.codigo
				LEFT JOIN depa d ON c.depto    = d.departa
				WHERE a.valor<>0 AND b.tipod='G'
				GROUP BY ctaac,ctade, d.enlace ";
		$this->db->query($mSQL);

		// CALCULA LAS DEDUCCIONES
		$mSQL = "SELECT SUM(valor) total
				FROM prenom a
				JOIN conc b ON a.concepto=b.concepto
				JOIN pers c ON a.codigo=c.codigo
				WHERE valor<>0 AND tipod!='G' ";

		$mDEDU = $this->datasis->dameval($mSQL);
		$mDEDU = floatval($mDEDU);

		// CALCULA LOS PRESTAMOS
		$mSQL = "
			SELECT SUM(pres) pres FROM (
			SELECT IF( SUM(b.monto-b.abonos) - c.cuotafija >0, c.cuotafija, SUM(b.monto-b.abonos)) AS pres
			FROM pres a
			JOIN smov b ON a.cod_cli=b.cod_cli AND a.tipo_doc=b.tipo_doc AND a.numero=b.numero
			JOIN pers c ON a.codigo = c.codigo
			WHERE a.codigo IN (SELECT codigo FROM prenom GROUP BY codigo)
			AND b.monto>b.abonos AND c.cuotafija > 0 AND a.apartir<=${dbfecha}
			GROUP BY a.cod_cli
			UNION ALL
			SELECT SUM(IF(b.monto-b.abonos-a.cuota>0,a.cuota,b.monto-b.abonos)) AS pres
			FROM pres a
			JOIN smov b ON a.cod_cli=b.cod_cli AND a.tipo_doc=b.tipo_doc AND a.numero=b.numero
			JOIN pers c ON a.codigo = c.codigo
			WHERE a.codigo IN (SELECT codigo FROM prenom GROUP BY codigo)
			AND b.monto>b.abonos AND c.cuotafija<=0 AND a.apartir<=${dbfecha}
			) aaa";

		if ($pprestamo == 'S' ){
			$mPRE   = $this->datasis->dameval($mSQL);
			$mPRE   = floatval($mPRE);
		} else $mPRE   = 0;

		$mDEDU  = abs($mDEDU)+$mPRE;

		$smNOMI  = "
			SELECT a.ctaac, COUNT(*) cuantos 
			FROM conc a 
			JOIN itnoco b ON a.concepto=b.concepto AND codigo=${dbcontrato}
			WHERE a.tipo='A' AND a.ctaac IS NOT NULL AND a.ctaac<>'' 
			GROUP BY a.ctaac 
			ORDER BY cuantos desc LIMIT 1;		
		";
		$mNOMI  = $this->datasis->dameval($smNOMI);
		if($mNOMI == '' && $mDEDU > 0 && $mPRE==0){
			$mNOMI = 'NOMI';
		}
		$dbmNOMI= $this->db->escape($mNOMI);
		
		// GENERA EL ENCABEZADO DE GSER
		$mSQL = "
			INSERT INTO gser (fecha, numero, proveed, nombre, vence, totpre, totiva, totbruto, reten, totneto,  monto1, credito, anticipo, orden, tipo_doc, usuario, estampa, transac)
			SELECT a.fechap, '${mNOMINA}', b.ctaac proveed, d.nombre, a.fechap vence, 
				SUM(a.valor) totpre, 
				0 totiva, 
				SUM(a.valor) totbruto, 
				0 reten, 
				SUM(a.valor) totneto, 
				${mDEDU}*(b.ctaac=${dbmNOMI}) monto1, 
				SUM(a.valor)-${mDEDU}*(b.ctaac=${dbmNOMI}) credito, 
				0 anticipo, '' orden, 'GA' tipo_doc,
				${dbusuario} usuario, '${estampa}' estampa, '${transac}' transac
			FROM prenom a
			JOIN conc b ON a.concepto=b.concepto
			JOIN pers c ON a.codigo=c.codigo
			LEFT JOIN sprv d ON b.ctaac=d.proveed
			WHERE valor<>0 AND tipod='G'
			GROUP BY ctaac";
		$this->db->query($mSQL);

		// GENERA CXP
		$mNUMCXP = $mNOMINA;
		$mSQL ="INSERT INTO sprm (tipo_doc, fecha, numero, cod_prv, nombre, vence, monto, impuesto, tipo_ref, num_ref, codigo, descrip, usuario, estampa, transac, observa1 )
				SELECT 'ND' tipo_doc, fecha, CONCAT('N',MID(numero,2,7)), proveed, nombre, vence, credito, 0, 'GA', '' ,'NOCON', 'NOMINA', ${dbusuario}, '${estampa}', '${transac}', 'NOMINA '
				FROM gser
				WHERE tipo_doc='GA' AND numero='${mNOMINA}' AND transac='${transac}'";
		$this->db->query($mSQL);

		// GENERA LAS ND EN PROVEEDORES SPRM
		$mSQL= "SELECT b.ctaac, a.fechap fecha, SUM(valor) valor, d.nombre, b.descrip
				FROM prenom a
				JOIN conc b ON a.concepto=b.concepto
				JOIN pers c ON a.codigo=c.codigo
				LEFT JOIN sprv d ON ctaac=d.proveed
				WHERE valor<>0 AND tipod='P' AND tipoa='P'
				GROUP BY ctaac ";
		$query  = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$mCONTROL = $this->datasis->fprox_numero('nsprm');
				$mNOTADEB = $this->datasis->fprox_numero('num_nd');

				$data = array();
				$data['cod_prv']  = $row->ctaac;
				$data['nombre']   = $row->nombre;
				$data['tipo_doc'] = 'ND';
				$data['numero']   = $mNOTADEB;
				$data['fecha']    = $row->fecha;
				$data['monto']    = abs($row->valor);
				$data['impuesto'] = 0;
				$data['vence']    = $row->fecha;
				$data['abonos']   = 0;
				$data['tipo_ref'] = 'GA';
				$data['num_ref']  = $mNOMINA;
				$data['observa1'] = $row->descrip;
				$data['observa2'] = 'NOMINA';
				$data['control']  = $mCONTROL;
				$data['reteiva']  = 0;
				$data['codigo']   = 'NOCON';
				$data['descrip']  = 'NOMINA';
				$data['usuario']  = $usuario;
				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$data['transac']  = $transac;

				$this->db->insert('sprm',$data);
			}
		}

		$mPRESTAMO = array();

		// PARA PREVENIR
		$this->db->query('UPDATE pers SET cuotafija = 0 WHERE cuotafija IS NULL');

		// PRESTAMOS SIN CUOTA FIJA
		$mSQL= "SELECT b.cod_cli, b.nombre, b.tipo_doc, b.numero, b.fecha, a.codigo, a.nombre,
						IF(b.monto-b.abonos-a.cuota>0,a.cuota,b.monto-b.abonos) cuota, b.monto
				FROM pres a
				JOIN smov b ON a.cod_cli=b.cod_cli AND a.tipo_doc=b.tipo_doc AND a.numero=b.numero
				JOIN pers c ON a.codigo = c.codigo
				WHERE a.codigo IN (SELECT codigo FROM prenom GROUP BY codigo) AND c.cuotafija=0
				AND b.monto>b.abonos AND a.apartir<=${dbfecha}";
		$query  = $this->db->query($mSQL);

		if($query->num_rows() > 0 && $pprestamo == 'S'){
			foreach($query->result() as $row){

				$mCONTROL = $this->datasis->fprox_numero('nsmov');
				//$mNOTACRE = $this->datasis->fprox_numero('nccli');
				$mNOTACRE = 'I'.$this->datasis->fprox_numero('ncint',-1);

				$data = array();
				$data['cod_cli']  = $row->cod_cli;
				$data['nombre']   = $row->nombre;
				$data['tipo_doc'] = 'NC';
				$data['numero']   = $mNOTACRE;
				$data['fecha']    = $fechap;
				$data['monto']    = abs($row->cuota);
				$data['impuesto'] = 0;
				$data['vence']    = $fechap;
				$data['abonos']   = abs($row->cuota);
				$data['tipo_ref'] = 'GA';
				$data['num_ref']  = $mNOMINA;
				$data['observa1'] = 'PAGO A '.$row->tipo_doc.$row->numero;
				$data['observa2'] = 'POR DESCUENTO DE NOMINA';
				$data['control']  = $mCONTROL;
				$data['codigo']   = 'NOCON';
				$data['descrip']  = 'NOMINA';
				$data['usuario']  = $usuario;
				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$data['transac']  = $transac;

				$this->db->insert('smov',$data);

				$dbcod_cli = $this->db->escape($row->cod_cli);
				// ACTUALIZA EL DOCUMENTO ORIGEN
				$mSQL = "UPDATE smov SET abonos=abonos+".abs($row->cuota)."
				WHERE tipo_doc='".$row->tipo_doc."' AND numero='".$row->numero."'
				AND cod_cli=${dbcod_cli} AND fecha='".$row->fecha."' LIMIT 1";
				$this->db->query($mSQL);

				$data = array();
				$data['numccli']  = $mNOTACRE;
				$data['tipoccli'] = 'NC';
				$data['cod_cli']  = $row->cod_cli;
				$data['tipo_doc'] = $row->tipo_doc;
				$data['numero']   = $row->numero;
				$data['fecha']    = $row->fecha;
				$data['monto']    = $row->monto;
				$data['abono']    = abs($row->cuota);
				$data['usuario']  = $usuario;
				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$data['transac']  = $transac;
				$this->db->insert('itccli',$data);
				$mPRESTAMO[] = array( $row->codigo, $row->nombre, floatval($row->cuota) );
			}
		}

		// PRESTAMOS CON CUOTA FIJA
		$mSQL= "SELECT b.cod_cli, b.nombre, b.tipo_doc, b.numero, b.fecha, a.codigo, a.nombre,
					   b.monto-b.abonos cuota, b.monto, c.cuotafija
				FROM pres a
				JOIN smov b ON a.cod_cli=b.cod_cli AND a.tipo_doc=b.tipo_doc AND a.numero=b.numero
				JOIN pers c ON a.codigo = c.codigo
				WHERE a.codigo IN (SELECT codigo FROM prenom GROUP BY codigo) AND c.cuotafija > 0
				AND b.monto>b.abonos AND a.apartir<=${dbfecha}
				ORDER BY b.cod_cli, b.fecha ";
		$query     = $this->db->query($mSQL);
		$cuotafija = 0;
		$cod_cli   = '1QAZXSW2';

		if($query->num_rows() > 0 && $pprestamo == 'S' ){
			foreach($query->result() as $row){
				if($cod_cli != $row->cod_cli){
					$cuotafija = $row->cuotafija;
					$cod_cli   = $row->cod_cli;
				}

				if($cuotafija > $row->cuota){
					$monto = $row->cuota;
				}else{
					$monto = $cuotafija;
				}

				if($monto > 0){
					$mCONTROL = $this->datasis->fprox_numero('nsmov');
					$mNOTACRE = 'I'.$this->datasis->fprox_numero('ncint',-1);

					$data = array();
					$data['cod_cli']  = $row->cod_cli;
					$data['nombre']   = $row->nombre;
					$data['tipo_doc'] = 'NC';
					$data['numero']   = $mNOTACRE;
					$data['fecha']    = $fechap;
					$data['monto']    = $monto;
					$data['impuesto'] = 0;
					$data['vence']    = $fechap;
					$data['abonos']   = $monto;
					$data['tipo_ref'] = 'GA';
					$data['num_ref']  = $mNOMINA;
					$data['observa1'] = 'PAGO A '.$row->tipo_doc.$row->numero;
					$data['observa2'] = 'POR DESCUENTO DE NOMINA';
					$data['control']  = $mCONTROL;
					$data['codigo']   = 'NOCON';
					$data['descrip']  = 'NOMINA';
					$data['usuario']  = $usuario;
					$data['estampa']  = $estampa;
					$data['hora']     = $hora;
					$data['transac']  = $transac;

					$this->db->insert('smov',$data);

					$dbcod_cli = $this->db->escape($row->cod_cli);
					// ACTUALIZA EL DOCUMENTO ORIGEN
					$mSQL = "UPDATE smov SET abonos=abonos+".$monto."
					WHERE tipo_doc='".$row->tipo_doc."' AND numero='".$row->numero."'
					AND cod_cli=${dbcod_cli} AND fecha='".$row->fecha."' LIMIT 1";
					$this->db->query($mSQL);

					$data = array();
					$data['numccli']  = $mNOTACRE;
					$data['tipoccli'] = 'NC';
					$data['cod_cli']  = $row->cod_cli;
					$data['tipo_doc'] = $row->tipo_doc;
					$data['numero']   = $row->numero;
					$data['fecha']    = $row->fecha;
					$data['monto']    = $row->monto;
					$data['abono']    = $monto;
					$data['usuario']  = $usuario;
					$data['estampa']  = $estampa;
					$data['hora']     = $hora;
					$data['transac']  = $transac;
					$this->db->insert('itccli',$data);
					$mPRESTAMO[] = array( $row->codigo, $row->nombre, floatval($monto) );

					$cuotafija = $cuotafija - $monto;
				}
			}
		}

		// MANDA LA NOMINA AL HISTORICO
		$mSQL= "INSERT INTO nomina (numero, frecuencia,        contrato,   depto,   codigo,   nombre,   concepto,   tipo,   descrip,   grupo,   formula,   monto,   fecha,   valor, estampa, usuario,          transac,      hora, fechap, trabaja )
				SELECT '${mNOMINA}' numa, ${dbmFREC} frecu, a.contrato, b.depto, a.codigo, a.nombre, a.concepto, a.tipo, a.descrip, a.grupo, a.formula, a.monto, a.fecha, a.valor, now(), ${dbusuario}, '${transac}', CURTIME(), a.fechap,${dbtrabaja}
				FROM prenom a
				JOIN pers b ON a.codigo=b.codigo
				WHERE a.valor<>0 ";
		$this->db->query($mSQL);

		// MANDA LOS PRESTAMOS
		foreach($mPRESTAMO as $meco){
			$dbcodpr = $this->db->escape($meco[0]);
			$mDEPTO  = $this->datasis->dameval("SELECT depto FROM pers WHERE codigo=${dbcodpr}");

			$data = array();
			$data['numero']     = $mNOMINA;
			$data['frecuencia'] = $mFREC;
			$data['contrato']   = $contrato;
			$data['depto']      = $mDEPTO;
			$data['codigo']     = $meco[0];
			$data['nombre']     = $meco[1];
			$data['concepto']   = 'PRES';
			$data['tipo']       = 'D';
			$data['descrip']    = 'PAGO DE PRESTAMO';
			$data['grupo']      = '';
			$data['formula']    = '';
			$data['monto']      = 0;
			$data['fecha']      = $fecha;
			$data['valor']      = -1*$meco[2];
			$data['estampa']    = $estampa;
			$data['usuario']    = $usuario;
			$data['transac']    = $transac;
			$data['hora']       = $hora;
			$data['fechap']     = $fechap;
			$data['trabaja']    = $trabaja;
			$this->db->insert('nomina', $data);
		}

		$this->db->query('TRUNCATE prenom');
		$this->db->query('TRUNCATE pretab');
		logusu('nomi',"Nomina ${mNOMINA} guardada, fecha: ${fecha}, contrato: ${contrato}, F.Pago: ${fechap}, Descuenta Prestamos: ${pprestamo}");

		echo 'Nomina Guardada';
	}

	//******************************************************************
	// Arregla las bd
	function instalar(){
		$campos=$this->db->list_fields('monecam');
		if(!in_array('prenom',   $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN prenom DECIMAL(18,2) NOT NULL DEFAULT '0.00' COMMENT 'Usado para prenomina'");
		
		//Tabla historico dolarcambio en nomina
		if(!$this->db->table_exists('nomig')){
			$mSQL="
			CREATE TABLE nomig (
				numero CHAR(8) NULL DEFAULT NULL,
				tasa   DECIMAL(17,2) NULL DEFAULT '0.00',
				id     INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			)
			ENGINE=MyISAM;";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('pretab')){
			$mSQL="CREATE TABLE pretab (
				codigo CHAR(15)  NOT NULL DEFAULT '',
				frec   CHAR(1)   NULL DEFAULT NULL,
				fecha  DATE      NULL DEFAULT NULL,
				nombre CHAR(80)  NULL DEFAULT NULL,
				total  DECIMAL(17,2) NULL DEFAULT '0.00',
				id     INT(11)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigo (codigo)
			)
			ENGINE=MyISAM;";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('pretab');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE pretab DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE pretab ADD UNIQUE INDEX codigo (codigo)');
			$this->db->simple_query('ALTER TABLE pretab ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		if(!in_array('dolarcambio',   $campos)) $this->db->query("ALTER TABLE pretab ADD COLUMN dolarcambio DECIMAL(18,2) NOT NULL DEFAULT '0.00' COMMENT 'Tasa de cambio'");

		$campos=$this->db->list_fields('conc');
		if(!in_array('minicial',$campos)){
			$this->db->query('ALTER TABLE conc ADD COLUMN minicial VARCHAR(50) NULL DEFAULT NULL AFTER psueldo');
		}

		$campos=$this->db->list_fields('noco');
		if(!in_array('prestamos',$campos)) $this->db->query("ALTER TABLE noco ADD COLUMN prestamos  CHAR(1) NULL DEFAULT 'S' AFTER observa2");
		if(!in_array('formato'  ,$campos)) $this->db->query('ALTER TABLE `noco` ADD COLUMN `formato` VARCHAR(10) NULL AFTER `tipo`');

		$campos=$this->db->list_fields('prenom');
		if(!in_array('dolarcambio',   $campos)) $this->db->query("ALTER TABLE prenom ADD COLUMN dolarcambio DECIMAL(18,2) NOT NULL DEFAULT '0.00' COMMENT 'Tasa de cambio'");
		
		$campos=$this->db->list_fields('nomina');
		if(!in_array('dolarcambio',   $campos)) $this->db->query("ALTER TABLE nomina ADD COLUMN dolarcambio DECIMAL(18,2) NOT NULL DEFAULT '0.00' COMMENT 'Tasa de cambio'");

	}
}
