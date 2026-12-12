<?php
/**
	ProteoERP
	
	@autor    Andres Hocevar
	@license  GNU GPL v3
*/

require_once(BASEPATH.'application/controllers/validaciones.php');
class Pers extends Controller {
	var $mModulo='PERS';
	var $titp='Personal Trabajador';
	var $tits='Personal Trabajador';
	var $url ='nomina/pers/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		//$this->load->library('pnomina');
		$this->datasis->modulo_nombre( 'PERS', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1), 'PERS', 'PERSONAL TRABAJADOR' );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();


		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'a1',     'img'=>'assets/default/images/print.png',  'alt' => 'Constancia de trabajo',  'label'=>'Constancia Trab.'));
		$grid->wbotonadd(array('id'=>'bonos',  'img'=>'images/engrana.png',     'alt' => 'Calculo de Bonos',                 'label'=>'Calculo de Bonos'));
		$grid->wbotonadd(array('id'=>'bonosde','img'=>'images/engrana.png',     'alt' => 'Calculo de Bonos por departamento','label'=>'Bonos X Dpto'));
		$grid->wbotonadd(array('id'=>'bonosca','img'=>'images/engrana.png',     'alt' => 'Calculo de Bonos por cargo',       'label'=>'Bonos X Cargo'));
		$grid->wbotonadd(array('id'=>'persfoto','img'=>'images/foto.gif',       'alt' => 'Subir foto del Personal',          'label'=>'Fotos Carnet'));
		$grid->wbotonadd(array('id'=>'bsubir',  'img'=>'images/engrana.png',    'alt' => 'Subir archivos adjuntos',          'label'=>'Adjuntos'));
		$WpAdic = "
		<tr><td><div class=\"anexos\">
			<table cellpadding='0' cellspacing='0'>
				<tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='reposo'  >Reposo</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='vacacion'>Vacaciones</a></div></td>
				</tr><tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='pislr'  >ARC/ARI</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='gcheck' title='Documentos Consignados'>D/Consig</a></div></td>		
				</tr><tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='hijos'  >Familiares</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='historico'  >Historico</a></div></td>
				</tr>
			</table>
			</div>
		</td></tr>\n
		";

		$grid->setWpAdicional($WpAdic);
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel']   = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('PERS', 'JQ');
		$param['otros']       = $this->datasis->otros('PERS', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$this->load->view('jqgrid/crud2',$param);
	}


	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript($grid0){
		$bodyscript = '<script type="text/javascript">';

		$mSQL = "SELECT nombre codigo, if(descrip IS NULL, nombre, descrip) nombre FROM formatos WHERE nombre LIKE 'PERS%' ORDER BY nombre";
		$formato = $this->datasis->llenaopciones($mSQL, false, 'mforma');
		$formato = str_replace('"',"'",$formato);

		$bodyscript .= '
		$("#a1").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<b>Dirigido a:</b><br><input type=\'text\' id=\'ddirigido\' name=\'ddirigido\' value=\'\' size=\'40\'>Formato: '.$formato.'",{
					buttons: { "Aceptar": true},
					submit: function(e,v,m,f){
						var w = window.open("'.site_url('ajax/dummy').'","ctrabajo", \'width=400,height=300,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-200), screeny=((screen.availWidth/2)-150)\');
						var url = \''.site_url('formatos/ver/').'/\'+f.mforma+\'/\'+id;
						var fform  = document.createElement("form");
						fform.setAttribute("target", "ctrabajo");
						fform.setAttribute("method", "post");
						fform.setAttribute("action", url);

						var iinput = document.createElement("input");
						iinput.setAttribute("type", "hidden");
						iinput.setAttribute("name", "dirigido");
						iinput.setAttribute("value",$("#ddirigido").val());
						fform.appendChild(iinput);

						var cuerpo = document.getElementsByTagName("body")[0];
						cuerpo.appendChild(fform);
						fform.submit();
						w.focus();
						cuerpo.removeChild(fform);
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un trabajador</h1>");
			}
		});';


		// ARC
		$bodyscript.= '
		$("#pislr").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt( "Periodo:</h1>",
				{
					buttons: { "1er Trimestre": 1, "2do": 2,"3ero": 3,"4to Trim": 4, "Todo":5, "ARI":6,Cancelar: false },
					submit: function(e,v,m,f){
						if (v == 1) {
							window.open(\''.site_url('formatos/ver/RISLRNOMI/').'/\'+id+\'/1\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v == 2){
							window.open(\''.site_url('formatos/ver/RISLRNOMI/').'/\'+id+\'/2\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v == 3){
							window.open(\''.site_url('formatos/ver/RISLRNOMI/').'/\'+id+\'/3\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v == 4){
							window.open(\''.site_url('formatos/ver/RISLRNOMI/').'/\'+id+\'/4\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v == 5){
							window.open(\''.site_url('formatos/ver/RISLRNOMI/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v == 6){
							$.post("'.site_url('nomina/persarc/planilla/').'/"+id,
							function(data){
								planilla(data);
							});
						}
					}
				})
			}else{
				$.prompt("Selecciones un trabajador");
			}
		});';

		$bodyscript .='
			function planilla(data){
				$.prompt( "<h1>"+data+"</h1>");
			}';

		//Fotos personal
		$bodyscript .='
			$("#persfoto").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					window.open(\''.site_url('nomina/pers/persfot'). '/\'+id, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
				}else{
					$.prompt("<h1>Seleccione un registro</h1>");
				}
			})
		';

		// Profesiones
		$bodyscript .= '
		function profes(){
			$.post("'.site_url('nomina/pers/profeform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"PROFESIONES", width: 410, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		}
		';

		// Cargos
		$bodyscript .= '
		function cargos(){
			$.post("'.site_url('nomina/pers/cargoform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"CARGOS", width: 410, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		}
		';


		// Grupos Salariales
		$bodyscript .= '
		function grupsal(){
			$.post("'.site_url('nomina/pers/gsalform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"Grupos Salariales", width: 410, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		}
		';
		

		// Divisiones
		$bodyscript .= '
		function divisi(){
			$.post("'.site_url('nomina/pers/diviform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"DIVISIONES", width: 410, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		}
		';

		// Departamentos
		$bodyscript .= '
		//$("#gdepa").click(
			function deptos(){
				$.post("'.site_url('nomina/pers/depaform').'",
				function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( { title:"DEPARTAMENTOS", width: 690, height: 400, modal: true } );
					$("#fshow").dialog( "open" );
				});
			}//);
		';

		// Reposo
		$bodyscript .= '
		$("#reposo").click(
			function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					$.post("'.site_url('nomina/pers/reposoform').'/"+id,
					function(data){
						$("#fshow").html(data);
						$("#fshow").dialog( { title:"ASIGNACION DE REPOSO", width: 690, height: 400, modal: true } );
						$("#fshow").dialog( "open" );
					});
				} else { $.prompt("<h1>Por favor Seleccione una Persona</h1>");}
			});
		';

		// Hijos
		$bodyscript .= '
		$("#hijos").click(
			function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					$.post("'.site_url('nomina/pers/hijosform').'/"+id,
					function(data){
						$("#fshow").html(data);
						$("#fshow").dialog( { title:"HIJOS DEL PERSONAL", width: 590, height: 300, modal: true } );
						$("#fshow").dialog( "open" );
					});
				} else { $.prompt("<h1>Por favor Seleccione una Persona</h1>");}
			});
		';


		// Vacaciones
		$bodyscript .= '
		$("#vacacion").click(
			function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					$.post("'.site_url('nomina/pers/vacaform').'/"+id,
					function(data){
						$("#fshow").html(data);
						$("#fshow").dialog( { title:"VACACIONES", width: 690, height: 400, modal: true } );
						$("#fshow").dialog( "open" );
					});
				} else { $.prompt("<h1>Por favor Seleccione una Persona</h1>");}
			});
		';

		// Discapacidades
		$bodyscript .= '
			function discap(){
				$.post("'.site_url('nomina/pers/discaform').'",
				function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( { title:"DISCAPACIDADES", width: 310, height: 420, modal: true } );
					$("#fshow").dialog( "open" );
				});
			}
		';

		// Titulos
		$bodyscript .= '
			function titulo(){
				$.post("'.site_url('nomina/pers/tituform').'",
				function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( { title:"TITULOS", width: 310, height: 420, modal: true } );
					$("#fshow").dialog( "open" );
				});
			}
		';

		// Nivel educativo
		$bodyscript .= '
			function educac(){
				$.post("'.site_url('nomina/pers/eduform').'",
				function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( { title:"EDUCACION", width: 310, height: 420, modal: true } );
					$("#fshow").dialog( "open" );
				});
			}
		';

		// Check list
		$bodyscript .= '
		$("#gcheck").click(
			function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					window.open(\''.site_url('nomina/persdoc/principal').'/\'+id, \'_blank\', \'width=400,height=500,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
				} else { $.prompt("<h1>Por favor Seleccione una Persona</h1>");}
			});
		';

		// Historico
		$bodyscript .= '
		$("#historico").click(
			function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					window.open(\''.site_url('formatos/ver/FICHATRA').'/\'+id, \'_blank\', \'width=800,height=700,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
				} else { $.prompt("<h1>Por favor Seleccione una Persona</h1>");}
			});
		';
		

		// Funciones CheckList
		$bodyscript .= '
		//$("#gfunc").click(
			function cdocum(){
				$.post("'.site_url('nomina/pers/funcform').'",
				function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( { title:"Documentos", width: 310, height: 420, modal: true } );
					$("#fshow").dialog( "open" );
				});
			}//);
		';

		//ARCHIVOS ADJUNTOS
		$bodyscript .='
		$("#bsubir").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				window.open(\''.site_url('nomina/pers/adjuntos'). '/\'+id, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Seleccione un registro</h1>");
			}
		})
		';
		


		$fvari = '"<h1>Variables del Trabajador</h1>Cliente: <b>"+ret.nombre+"</b><br><br><table align=center><tr><td>';
		$fvari .= $this->datasis->traevalor('NOMVARI1').':</td><td> <input type=\'text\' id=\'xvari1\' name=\'xvari1\' size=\'6\' maxlength=\'5\' value=\""+ret.vari1+"\"></td></tr><tr><td>';
		$fvari .= $this->datasis->traevalor('NOMVARI2').':</td><td> <input type=\'text\' id=\'xvari2\' name=\'xvari2\' size=\'6\' maxlength=\'5\' value=\""+ret.vari2+"\"></td></tr><tr><td>';
		$fvari .= $this->datasis->traevalor('NOMVARI3').':</td><td> <input type=\'text\' id=\'xvari3\' name=\'xvari3\' size=\'6\' maxlength=\'5\' value=\""+ret.vari3+"\"></td></tr><tr><td>';
		$fvari .= $this->datasis->traevalor('NOMVARI4').':</td><td> <input type=\'text\' id=\'xvari4\' name=\'xvari4\' size=\'6\' maxlength=\'5\' value=\""+ret.vari4+"\"></td></tr><tr><td>';
		$fvari .= $this->datasis->traevalor('NOMVARI5').':</td><td> <input type=\'text\' id=\'xvari5\' name=\'xvari5\' size=\'6\' maxlength=\'5\' value=\""+ret.vari5+"\"></td></tr><tr><td>';
		$fvari .= $this->datasis->traevalor('NOMVARI6').':</td><td> <input type=\'text\' id=\'xvari6\' name=\'xvari6\' size=\'6\' maxlength=\'5\' value=\""+ret.vari6+"\"></td></tr></table>"';

		$bodyscript .= '
		function variables(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var mnuevo = "";
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				$.prompt('.$fvari.',{
					buttons: { Cambiar:true, Salir:false},
					callback: function(e,v,m,f){
						mvari1 = f.xvari1;
						mvari2 = f.xvari2;
						mvari3 = f.xvari3;
						mvari4 = f.xvari4;
						mvari5 = f.xvari5;
						mvari6 = f.xvari6;
						if (v) {
							$.ajax({
								url: "'.site_url('nomina/pers/variables').'",
								global: false,
								type: "POST",
								data: ({ mid: id, xvari1 : encodeURIComponent(mvari1), xvari2 : encodeURIComponent(mvari2), xvari3 : encodeURIComponent(mvari3), xvari4 : encodeURIComponent(mvari4), xvari5 : encodeURIComponent(mvari5), xvari6 : encodeURIComponent(mvari6) }),
								dataType: "text",
								async: false,
								success: function(sino) {
									apprise(sino);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								},
								error: function(h,t,e) { apprise("Error..codigo="+yurl+" ",e) }
							});
						}
					}
				});
			} else
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
		}
		';

		$bodyscript .= '
		function persadd() {
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function persedit() {
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		};';


		//Bonos por Departamento
		$bodyscript .= '
		$("#bonosde").click( function(){
			$.prompt("<h1>Bonos por Departamento</h1>Factor de cambio: <input type=\'text\' id=\'mcambio\' name=\'mcambio\' size=\'6\' maxlength=\'5\' value=\'1\'>",{
				buttons: { Aceptar: 1, Salir: 0},
				submit: function(e,v,m,f){
					if ( v == 1 ){
						window.open(\''.site_url($this->url.'cbonosde').'/\'+f.mcambio, \'_blank\', \'width=600, height=500, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
					}}
			})
		});';


		//Bonos por Cargo
		$bodyscript .= '
		$("#bonosca").click( function(){
			$.prompt("<h1>Bonos por Cargo</h1>Factor de cambio: <input type=\'text\' id=\'mcambio\' name=\'mcambio\' size=\'6\' maxlength=\'5\' value=\'1\'>",{
				buttons: { Aceptar: 1, Salir: 0},
				submit: function(e,v,m,f){
					if ( v == 1 ){
						window.open(\''.site_url($this->url.'cbonosca').'/\'+f.mcambio, \'_blank\', \'width=600, height=500, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
					}}
			})
		});';


		$mSQL = 'SELECT YEAR(curdate()) ano, YEAR(curdate()) mano UNION ALL SELECT YEAR(curdate())-1 ano, YEAR(curdate())-1 mano UNION ALL SELECT YEAR(curdate())+1 ano, YEAR(curdate())+1 mano';
		$mano = $this->datasis->llenaopciones($mSQL, false, 'mano');
		$mano = str_replace('"',"'",$mano);

		$mmes = $this->datasis->llenaopsel($this->datasis->ames(), false, $id='mmes' );
		$mmes = str_replace('"',"'",$mmes);

		$mdesde = $this->datasis->llenaopsel(array('1'=>'Cargos','2'=>'Departamento'), false, $id='mdesde' );
		$mdesde = str_replace('"',"'",$mdesde);


		// Bonos 
		$bodyscript .= '
		$("#bonos").click( function(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			$.prompt("<h1>Asignacion de Bonos</h1> Fecha: '.$mmes.' / '.$mano.'<br>Porcentaje de aumento: <input type=\'text\' id=\'mcambio\' name=\'mcambio\' size=\'6\' maxlength=\'5\' value=\'1\'>",{
				buttons: { Aceptar: 1, "Actualizar Bono": 2, Salir: 0},
				submit: function(e,v,m,f){
					if ( v > 0 ){
						window.open(\''.site_url($this->url.'cbonos').'/\'+f.mano+\'/\'+f.mmes+\'/\'+f.mcambio, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
					}}
			})
		});';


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
			autoOpen: false, height: 550, width: 700, modal: true,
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
								'.$this->datasis->jwinopen(site_url('formatos/ver/PERS').'/\'+res.id+\'/id\'').';
								return true;
							} else {
								apprise(json.mensaje);
							}
						}catch(e){
							$("#fedita").html(r);
						}
					}
			})},
			"Cancelar": function() { $( this ).dialog( "close" ); }
			},
			close: function() { allFields.val( "" ).removeClass( "ui-state-error" );}
		});';
		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';
		$linea = 1;

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 15 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$grid->addField('apellido');
		$grid->label('Apellido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$linea = $linea + 1;
		$grid->addField('nacional');
		$grid->label('Nac.');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"V":"Venezolana","E":"Extranjera","P":"Pasaporte" }, style:"width:120px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label: "Nacionalidad" }'
		));

		$linea = $linea + 1;
		$grid->addField('cedula');
		$grid->label('C&eacute;dula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label: "C.I./Pasaporte" }'
		));

/*
		$grid->addField('direc1');
		$grid->label('Direcci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));
*/

		$linea = $linea + 1;
		$grid->addField('tipo');
		$grid->label('Frec.');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"Q":"Quincenal","S":"Semanal","B":"Bisemanal","M":"Mensual","O":"Otro" }, style:"width:120px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label: "Frecuencia" }'
		));
/*
		$grid->addField('direc2');
		$grid->label('Direcci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));
*/

		$linea = $linea + 1;
		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"A":"Activo","V":"Vacaciones","I":"Inactivo","R":"Retirado","P":"Permiso" }, style:"width:120px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label: "Frecuencia" }'
		));

/*
		$grid->addField('direc3');
		$grid->label('Direcci&oacute;n 3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));
*/

		$linea = $linea + 1;
		$grid->addField('nacimi');
		$grid->label('Nacio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Nacimiento" }'
		));

		$grid->addField('telefono');
		$grid->label('Tel&eacute;fono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));


		$linea = $linea + 1;
		$grid->addField('sexo');
		$grid->label('Sexo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"F":"Femenino","M":"Masculino","O":"Otro" }, style:"width:120px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label: "Sexo" }'
		));

		//$mSQL  = "SELECT division, CONCAT(division, ' ', descrip) descrip FROM divi ORDER BY division ";
		//$adivi = $this->datasis->llenajqselect($mSQL, false );
		$grid->addField('divi');
		$grid->label('Divi');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			//'editoptions'   => '{ value: '.$adivi.',  style:"width:250px"}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label: "Division" }'
		));

		$linea = $linea + 1;
		$grid->addField('civil');
		$grid->label('Edo.Civil');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"S":"Soltero","C":"Casado","D":"Divorciado","V":"Viudo" }, style:"width:120px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label: "Estado Civil" }'
		));

		//$mSQL  = "SELECT departa, CONCAT(departa, ' ', depadesc) descrip FROM depa ORDER BY departa ";
		//$adepa = $this->datasis->llenajqselect($mSQL, false );
		$grid->addField('depto');
		$grid->label('Depto.');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'select'",
			//'editoptions'   => '{ value: '.$adepa.',  style:"width:250px"}',
			'stype'         => "'text'",
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label:"Departamento" }'
		));

		$linea = $linea + 1;
		$grid->addField('ingreso');
		$grid->label('Ingreso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Fecha Ingreso" }'
		));

		//$mSQL  = "SELECT cargo, CONCAT(cargo, ' ', descrip) descrip FROM carg ORDER BY cargo ";
		//$acargo = $this->datasis->llenajqselect($mSQL, false );
		$grid->addField('cargo');
		$grid->label('Cargo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'select'",
			//'editoptions'   => '{ value: '.$acargo.',  style:"width:250px"}',
			'stype'         => "'text'",
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label:"Cargo" }'
		));

		$grid->addField('moneda');
		$grid->label('Mone');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$linea = $linea + 1;
		$grid->addField('sueldo');
		$grid->label('Sueldo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Sueldo" }'
		));

		//$mSQL  = "SELECT codigo, profesion FROM prof ORDER BY profesion ";
		//$aprof = $this->datasis->llenajqselect($mSQL, false );
		$grid->addField('profes');
		$grid->label('Profesi&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'select'",
			//'editoptions'   => '{ value: '.$aprof.',  style:"width:250px"}',
			'stype'         => "'text'",
			//'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label:"Profesion" }'
		));

		$linea = $linea + 1;
		$grid->addField('niveled');
		$grid->label('Nivel Formaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"01":"Primaria","02":"Bachillerato","03":"Tecnico Medio","04":"T.S.U.","05":"Universitario","06":"PHD/Master" }, style:"width:150px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label: "Formacion" }'
		));


		$grid->addField('cuenta');
		$grid->label('Cuenta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 20 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label: "Cta. Bancaria" }'
		));


		$linea = $linea + 1;
		$grid->addField('dialib');
		$grid->label('Dias libres');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 2 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Dias Libres" }'
		));


		$grid->addField('contrato');
		$grid->label('Contrato');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'stype'         => "'text'",
		));
/*
		$grid->addField('banco');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
		));


		$grid->addField('vari1');
		$grid->label('Vari1');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:false }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('vari2');
		$grid->label('Vari2');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:false }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('vari3');
		$grid->label('Vari3');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:false }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('vari4');
		$grid->label('Vari4');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:false }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('vari5');
		$grid->label('Vari5');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false, date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('vari6');
		$grid->label('Vari6');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:false }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));
*/

		$grid->addField('carnet');
		$grid->label('Carnet');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 10 }',
		));


		$linea = $linea + 1;
		$grid->addField('enlace');
		$grid->label('Enlace');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Enlace" }'
		));


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false,date:true}',
			'formoptions'   => '{ label:"Vencimiento" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2, label:"Vencimiento" }'
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('380');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setonSelectRow('
			function(id){
				$.ajax({
					url: "'.site_url($this->url.'tabla').'/"+id,
					success: function(msg){
					
						$("#ladicional").html(msg);
					}
				});
			}
		');

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				if(aData.status=="R" || aData.status=="I"){
					$(this).jqGrid( "setCell", rid, "codigo","", { color:"#FFFFFF", background:"#C90623" });
				}else if(aData.status=="V" || aData.status=="P"){
					$(this).jqGrid( "setCell", rid, "codigo","", { color:"#000000", background:"#FFDD00" });
				}
				if(aData.moneda !== undefined){
					if(aData.moneda == "USD"){
						$(this).jqGrid( "setCell", rid, "moneda","", {"font-weight":"bold",color:"#008000", background:"#CDF9CD"});
					}else {
						$(this).jqGrid( "setCell", rid, "moneda","", {"font-weight":"bold",color:"#060080", background:"none" });
					}
				}

			}

		');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 700, height:450, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 700, height:450, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('PERS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PERS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PERS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PERS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		$grid->setOndblClickRow('');

		$grid->setBarOptions('addfunc: persadd, editfunc: persedit');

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

	function tabla($id){
		$this->load->library('path');

		$pers = $this->datasis->damereg('SELECT codigo, carnet FROM pers WHERE id='.$id);
		$ci   = $this->datasis->dameval('SELECT CONCAT(nacional, cedula) ci FROM pers WHERE id='.$id).".jpg";

		$foto = $_SERVER['DOCUMENT_ROOT']. base_url(). '/uploads/nomina/fotos/'.$ci;
		

		if (empty($pers['carnet']))
			$this->gcarnet($pers['codigo']);
		echo '';

		if(file_exists($foto)){
			$salida = '<div style="text-align:center"><img src="'.site_url('uploads/nomina/fotos/').'/'.$ci.'" width="160" ></div><div id="textofoto" style="text-align:center;"></div>';			
		}else{
			$salida = '<div style="text-align:center"><img src="'.site_url('images/ndisp.jpg/').'" width="160" ></div><div id="textofoto" style="text-align:center;"></div>';
		}
		echo $salida;

	}

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('pers');

		$response   = $grid->getData('pers', array(array()), array(), false, $mWHERE, 'status IN ("I","R")' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = 'codigo';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM pers WHERE ${mcodp}=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('pers', $data);
					echo "Registro Agregado";
					logusu('PERS',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM pers WHERE id=$id");
			unset($data[$mcodp]);
			$this->db->where("id", $id);
			$this->db->update('pers', $data);
			logusu('PERS',"Personal  ".$nuevo." MODIFICADO");
			echo "$nuevo Modificado";


		} elseif($oper == 'del') {
			$codigo = $this->datasis->dameval("SELECT codigo FROM pers WHERE id=$id");
			$check  = $this->datasis->dameval("SELECT COUNT(*) FROM nomina WHERE codigo=".$this->db->escape($codigo));
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->simple_query("DELETE FROM prenom WHERE codigo=".$this->db->escape($codigo));
				$this->db->simple_query("DELETE FROM pretab WHERE codigo=".$this->db->escape($codigo));
				$this->db->simple_query("DELETE FROM pers WHERE id=$id ");
				logusu('PERS',"Registro $codigo ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	function variables() {
		$id      = $_REQUEST['mid'];
		$mvari1  = $_REQUEST['xvari1'];
		$mvari2  = $_REQUEST['xvari2'];
		$mvari3  = $_REQUEST['xvari3'];
		$mvari4  = $_REQUEST['xvari4'];
		$mvari5  = $_REQUEST['xvari5'];
		$mvari6  = $_REQUEST['xvari6'];

		$this->db->where('id', $id);
		$this->db->update('pers', array( 'vari1'=>$mvari1, 'vari2'=>$mvari2, 'vari3'=>$mvari3, 'vari4'=>$mvari4, 'vari5'=>$mvari5, 'vari6'=>$mvari6 ));

		echo "Trabajador Avtualizado";
		//ELIMINAR DE SCLI
	}

	//******************************************************************
	//  DataEdit
	//
	function dataedit(){
		$this->rapyd->load('dataedit');

		$consulrif=$this->datasis->traevalor('CONSULRIF');
		$script ='
		function consulrif(){
				vrif=$("#rif").val();
				if(vrif.length==0){
					alert("Debe introducir primero un RIF");
				}else{
					vrif=vrif.toUpperCase();
					$("#rif").val(vrif);
					window.open("'.$consulrif.'"+"?p_rif="+vrif,"CONSULRIF","height=350,width=410");
				}
		}';

		$edit = new DataEdit('Personal', 'pers');
		$edit->on_save_redirect=false;
		$edit->script($script, 'create');
		$edit->script($script, 'modify');

		$edit->pre_process( 'delete','_pre_delete');
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$sucu=array(
		'tabla'   =>'sucu',
		'columnas'=>array(
		'codigo'  =>'C&oacute;digo de Sucursal',
		'sucursal'=>'Sucursal'),
		'filtro'  =>array('codigo'=>'C&oacute;digo de Sucursal','sucursal'=>'Sucursal'),
		'retornar'=>array('codigo'=>'sucursal'),
		'titulo'  =>'Buscar Sucursal');
		$boton=$this->datasis->modbus($sucu);

		$cargo=array(
		'tabla'   =>'carg',
		'columnas'=>array(
			'cargo'  =>'C&oacute;digo de Cargo',
			'descrip'=>'Descripci&oacute;n'
		),
		'filtro'  =>array('codigo'=>'C&oacute;digo de Cargo','descrip'=>'Descripcion'),
		'retornar'=>array('cargo'=>'cargo'),
		'titulo'  =>'Buscar Cargo');
		$boton1=$this->datasis->modbus($cargo);

		$scli=array(
		'tabla'   =>'scli',
		'columnas'=>array(
			'cliente' =>'C&oacute;digo Cliente',
			'nombre'  =>'Nombre',
			'rifci'   =>'Rif/CI',
			'contacto'=>'Contacto'),
		'filtro'  =>array('cliente'=>'C&oacute;digo Cliente','nombre'=>'Nombre','rifci'=>'Rif/CI'),
		'retornar'=>array('cliente'=>'enlace'),
		'titulo'  =>'Buscar Empleado');
		$cboton=$this->datasis->modbus($scli);

		$edit->codigo = new inputField('C&oacute;digo', 'codigo');
		$edit->codigo->rule='trim|alpha_numeric|required|callback_chexiste';
		$edit->codigo->mode='autohide';
		$edit->codigo->maxlength=15;
		$edit->codigo->size=10;

		$edit->nacional = new dropdownField('C&eacute;dula', 'nacional');
		$edit->nacional->style = 'width:100px;';
		$edit->nacional->option('V','Venezolano');
		$edit->nacional->option('E','Extranjero');
		$edit->nacional->group = 'Datos del Trabajador';

		$edit->tipo = new dropdownField('Frecuencia','tipo');
		$edit->tipo->options(array('Q'=> 'Quincenal','M'=>'Mensual','S'=>'Semanal','B'=>'BiSemanal'));
		$edit->tipo->group = 'Relaci&oacute;n Laboral';
		$edit->tipo->style = 'width:150px;';

		$edit->cedula = new inputField('', 'cedula');
		$edit->cedula->size = 9;
		$edit->cedula->maxlength= 8;
		$edit->cedula->in = 'nacional';
		$edit->cedula->rule='trim|required';
		$edit->cedula->css_class='inputnum';

		$edit->rif = new inputField('RIF', 'rif');
		$edit->rif->rule      = 'trim|strtoupper|callback_chrif';
		$edit->rif->maxlength = 13;
		$edit->rif->size      = 12;
		$edit->rif->group     = 'Datos del Trabajador';

		$edit->nombre =  new inputField('Nombre', 'nombre');
		$edit->nombre->group = 'Datos del Trabajador';
		$edit->nombre->size  = 30;
		$edit->nombre->maxlength=30;
		$edit->nombre->rule='trim|required';

		$edit->apellido = new inputField('Apellidos', 'apellido');
		$edit->apellido->group = 'Datos del Trabajador';
		$edit->apellido->size = 30;
		$edit->apellido->maxlength=30;
		$edit->apellido->rule='trim|required';

		$edit->sexo = new dropdownField('Sexo', 'sexo');
		$edit->sexo->option('F','Femenino');
		$edit->sexo->option('M','Masculino');
		$edit->sexo->option('O','Otro');
		$edit->sexo->option('N','No dice');
		$edit->sexo->group = 'Datos del Trabajador';
		$edit->sexo->style = 'width:80px';

		$edit->civil = new dropdownField('Estado Civil', 'civil');
		$edit->civil->option('S','Soltero');
		$edit->civil->option('C','Casado');
		$edit->civil->option('D','Divorciado');
		$edit->civil->option('V','Viudo');
		$edit->civil->group = 'Datos del Trabajador';
		$edit->civil->style = 'width:100px;';

		$edit->direc1 = new textareaField('Direcci&oacute;n', 'direc1');
		$edit->direc1->group = 'Datos del Trabajador';
		$edit->direc1->cols = 85;
		$edit->direc1->rows = 1;
		$edit->direc1->rule='trim|strtoupper';

		$edit->direc2 = new inputField('&nbsp;', 'direc2');
		$edit->direc2->size =30;
		$edit->direc2->group = 'Datos del Trabajador';
		$edit->direc2->maxlength=30;
		$edit->direc2->rule='trim|strtoupper';

		$edit->direc3 = new inputField('&nbsp;', 'direc3');
		$edit->direc3->size =30;
		$edit->direc3->group = 'Datos del Trabajador';
		$edit->direc3->maxlength=30;
		$edit->direc3->rule='trim|strtoupper';

		$edit->telefono = new inputField('Tel&eacute;fono', 'telefono');
		$edit->telefono->size =30;
		$edit->telefono->group = 'Datos del Trabajador';
		$edit->telefono->maxlength=30;
		$edit->telefono->rule='trim|strtoupper';

		$edit->email = new inputField('Email','email');
		$edit->email->size =20;
		$edit->email->group = 'Datos del Trabajador';
		$edit->email->maxlength=50;
		$edit->email->rule='trim';

		$edit->civil = new dropdownField('Estado Civil', 'civil');
		$edit->civil->style = 'width:80px;';
		$edit->civil->option('S','Soltero');
		$edit->civil->option('C','Casado');
		$edit->civil->option('D','Divorciado');
		$edit->civil->option('V','Viudo');
		$edit->civil->group = 'Datos del Trabajador';

		$edit->profes = new dropdownField('Profesi&oacute;n','profes');
		$edit->profes->options('SELECT TRIM(codigo) AS codigo,profesion FROM prof ORDER BY profesion');
		$edit->profes->style = 'width:200px;';

		$edit->nacimi = new DateonlyField('Nacimiento', 'nacimi','d/m/Y');
		$edit->nacimi->size = 10;
		$edit->nacimi->rule ='required';
		$edit->nacimi->calendar=false;
		$edit->nacimi->rule='chfecha';

		$edit->sucursal = new dropdownField('Sucursal', 'sucursal');
		$edit->sucursal->style ='width:120px;';
		$edit->sucursal->options("SELECT TRIM(codigo) AS codigo, CONCAT(codigo,' ',sucursal) desrip FROM sucu ORDER BY sucursal");
		$edit->sucursal->group = 'Relaci&oacute;n Laboral';
		$edit->sucursal->style = 'width:90px';

		$edit->divi = new dropdownField('Divisi&oacute;n', 'divi');
		$edit->divi->option('','Seleccionar');
		$edit->divi->options('SELECT division,descrip FROM divi ORDER BY division');
		$edit->divi->onchange = 'get_depto();';
		$edit->divi->group = 'Relaci&oacute;n Laboral';
		$edit->divi->style = 'width:150px';

		$edit->depa = new dropdownField('Departamento', 'depto');
		//$edit->depa->option('','Seleccionar');
		$edit->depa->group = 'Relaci&oacute;n Laboral';
		$edit->depa->style = 'width:150px';
		$edit->depa->rule  = 'required';
		$divi=$edit->getval('divi');
		if($divi !== false){
			$dbdivi=$this->db->escape($divi);
			$edit->depa->options("SELECT departa,depadesc FROM depa WHERE division=${dbdivi} ORDER BY division");
		}else{
			$edit->depa->option('','Seleccione un Division');
		}

		$edit->contrato = new dropdownField('Contrato','contrato');
		$edit->contrato->style ='width:250px;';
		$edit->contrato->option('','Ninguno');
		$edit->contrato->options("SELECT codigo,CONCAT_WS('-',codigo,nombre) AS nombre FROM noco WHERE tipo<>'O' ORDER BY codigo");

		$edit->vencimiento = new DateonlyField('Vencimiento', 'vence','d/m/Y');
		$edit->vencimiento->size = 10;
		$edit->vencimiento->group = 'Relaci&oacute;n Laboral';
		$edit->vencimiento->rule  = 'trim|chfecha';
		$edit->vencimiento->calendar = false;

		$edit->cargo = new dropdownField('Cargo', 'cargo');
		$edit->cargo->style = 'width:250px;';
		$edit->cargo->group = 'Relaci&oacute;n Laboral';
		$edit->cargo->options("SELECT cargo, CONCAT(descrip, ' ', cargo) descrip FROM carg ORDER BY cargo");

		$edit->enlace = new inputField('Enlace','enlace');
		$edit->enlace->size =11;
		$edit->enlace->maxlength=5;
		$edit->enlace->group = 'Relaci&oacute;n Laboral';
		//$edit->enlace->append($cboton);
		$edit->enlace->rule='trim|strtoupper';

		$edit->sso = new inputField('Nro. SSO', 'sso');
		$edit->sso->size =13;
		$edit->sso->maxlength=11;
		$edit->sso->group = 'Relaci&oacute;n Laboral';
		$edit->sso->css_class='inputnum';

		$edit->observa = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->rule  = 'trim';
		$edit->observa->cols  = 70;
		$edit->observa->rows  = 3;
		$edit->observa->group = 'Relaci&oacute;n Laboral';

		$edit->ingreso = new DateonlyField('Fecha de Ingreso', 'ingreso','d/m/Y');
		$edit->ingreso->size  = 10;
		$edit->ingreso->group = 'Relaci&oacute;n Laboral';
		$edit->ingreso->rule  = 'trim|chfecha';
		$edit->ingreso->calendar = false;

		$edit->label2 = new freeField('Edo. C','edoci',"<id class='littletableheader'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Fecha de Retiro&nbsp;&nbsp; </id>");
		$edit->label2->in = 'ingreso';

		$edit->retiro =  new DateonlyField('Fecha de Retiro', 'retiro','d/m/Y');
		$edit->retiro->size = 10;
		$edit->retiro->in = 'ingreso';
		$edit->retiro->rule='trim|chfecha';
		$edit->retiro->calendar = false;

		$edit->dialib = new inputField('D&iacute;as libres', 'dialib');
		$edit->dialib->group = 'Relaci&oacute;n Laboral';
		$edit->dialib->size =4;
		$edit->dialib->maxlength=2;
		$edit->dialib->rule='trim|numeric';
		$edit->dialib->css_class='inputnum';

		$edit->label3 = new freeField('DL','DL',"<id class='littletableheader'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Dias Laborables&nbsp;&nbsp; </id>");
		$edit->label3->in = 'dialib';

		$edit->dialab =  new inputField('Dias laborables', 'dialab');
		$edit->dialab->group = 'Relaci&oacute;n Laboral';
		$edit->dialab->size =4;
		$edit->dialab->maxlength=2;
		$edit->dialab->in = 'dialib';

		$edit->status = new dropdownField('Estatus', 'status');
		$edit->status->options(array('A'=> 'Activo','V'=>'Vacaciones','R'=>'Retirado','I'=>'Inactivo','P'=>'Permiso'));
		$edit->status->group = 'Relaci&oacute;n Laboral';
		$edit->status->style = 'width:100px;';

		$edit->carnet =  new inputField('Nro. Carnet', 'carnet');
		$edit->carnet->size = 13;
		$edit->carnet->maxlength=10;
		$edit->carnet->group = 'Relaci&oacute;n Laboral';
		$edit->carnet->rule='trim';

		$edit->turno = new dropdownField('Turno', 'turno');
		$edit->turno->option('','');
		$edit->turno->options(array('D'=> 'Diurno','N'=>'Nocturno'));
		$edit->turno->group = 'Relaci&oacute;n Laboral';
		$edit->turno->style = 'width:100px;';

		$edit->horame  = new inputField('Turno Ma&ntilde;ana','horame');
		$edit->horame->maxlength=8;
		$edit->horame->size=10;
		$edit->horame->rule='trim|callback_chhora';
		$edit->horame->append('hh:mm:ss');
		$edit->horame->group='Relaci&oacute;n Laboral';

		$edit->horams  = new inputField('Turno Ma&ntilde;ana','horams');
		$edit->horams->maxlength=8;
		$edit->horams->size=10;
		$edit->horams->rule='trim|callback_chhora';
		$edit->horams->append('hh:mm:ss');
		$edit->horams->in='horame';
		$edit->horams->group='Relaci&oacute;n Laboral';

		$edit->horate  = new inputField('Turno Tarde','horate');
		$edit->horate->maxlength=8;
		$edit->horate->size=10;
		$edit->horate->rule='trim|callback_chhora';
		$edit->horate->append('hh:mm:ss');
		$edit->horate->group='Relaci&oacute;n Laboral';

		$edit->horats  = new inputField('Turno Tarde','horats');
		$edit->horats->maxlength=8;
		$edit->horats->size=10;
		$edit->horats->rule='trim|callback_chhora';
		$edit->horats->append('hh:mm:ss');
		$edit->horats->in='horate';
		$edit->horats->group='Relaci&oacute;n Laboral';

		$edit->sueldo = new inputField('Sueldo','sueldo');
		$edit->sueldo->group = 'Relaci&oacute;n Laboral';
		$edit->sueldo->size =18;
		$edit->sueldo->maxlength=22;
		$edit->sueldo->rule='trim|numeric';
		$edit->sueldo->css_class='inputnum';

		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->option('VES','Bolivares');
		$edit->moneda->option('USD','US dolares');
		$edit->moneda->rule     = 'required';
		$edit->moneda->style    = 'width:85px;';

		$edit->gsal = new dropdownField('Grupo Salarial','gsal');
		$edit->gsal->group = 'Relaci&oacute;n Laboral';
		$edit->gsal->option('','Ninguno');
		$edit->gsal->size =15;
		$edit->gsal->maxlength=18;
		$edit->gsal->style = 'width:150px;';
		$edit->gsal->options("SELECT id, CONCAT(descrip,' (',format(asigna,2),')') FROM gsal ORDER BY descrip");

		$edit->tipocuent = new dropdownField('Tipo Cuenta', 'tipoe');
		$edit->tipocuent->option('','');
		$edit->tipocuent->options(array('A'=> 'Ahorro','C'=>'Corriente'));
		$edit->tipocuent->group = 'Datos Cuenta Bancaria';
		$edit->tipocuent->style = 'width:100px;';

		$edit->cuentab = new inputField('Nro. Cuenta', 'cuentab');
		$edit->cuentab->group = 'Datos Cuenta Bancaria';
		$edit->cuentab->size =20;
		$edit->cuentab->maxlength=40;
		$edit->cuentab->title='Nro. Cuenta del trabajador';

		$edit->banco = new dropdownField('Banco', 'banco');
		$edit->banco->option('','Seleccionar banco');
		$edit->banco->options("SELECT cod_banc, nomb_banc FROM tban WHERE cod_banc<>'CAJ' ORDER BY nomb_banc");
		$edit->banco->style = 'width:160px';

		$vari1 = $this->datasis->traevalor('NOMVARI1');
		$vari2 = $this->datasis->traevalor('NOMVARI2');
		$vari3 = $this->datasis->traevalor('NOMVARI3');
		$vari4 = $this->datasis->traevalor('NOMVARI4');
		$vari5 = $this->datasis->traevalor('NOMVARI5');
		$vari6 = $this->datasis->traevalor('NOMVARI6');

		$vari1 = (empty($vari1))? 'No asignada' : $vari1;
		$vari2 = (empty($vari2))? 'No asignada' : $vari2;
		$vari3 = (empty($vari3))? 'No asignada' : $vari3;
		$vari4 = (empty($vari4))? 'No asignada' : $vari4;
		$vari5 = (empty($vari5))? 'No asignada' : $vari5;
		$vari6 = (empty($vari6))? 'No asignada' : $vari6;

		$edit->vari1 = new inputField($vari1, 'vari1');
		$edit->vari1->group = 'Variables';
		$edit->vari1->size =10;
		$edit->vari1->maxlength=14;
		$edit->vari1->rule='trim|numeric';
		$edit->vari1->css_class='inputnum';

		$edit->vari2 = new inputField($vari2, 'vari2');
		$edit->vari2->group = 'Variables';
		$edit->vari2->size =10;
		$edit->vari2->maxlength=14;
		$edit->vari2->rule='trim|numeric';
		$edit->vari2->css_class='inputnum';

		$edit->vari3 = new inputField($vari3, 'vari3');
		$edit->vari3->group = 'Variables';
		$edit->vari3->size =10;
		$edit->vari3->maxlength=14;
		$edit->vari3->rule='trim|numeric';
		$edit->vari3->css_class='inputnum';

		$edit->vari4 = new inputField($vari4, 'vari4');
		$edit->vari4->group = 'Variables';
		$edit->vari4->size =10;
		$edit->vari4->maxlength=11;
		$edit->vari4->rule='trim|numeric';
		$edit->vari4->css_class='inputnum';

		$edit->vari5 = new DateField($vari5, 'vari5');
		$edit->vari5->group = 'Variables';
		$edit->vari5->size =10;
		$edit->vari5->maxlength=12;
		$edit->vari5->rule='trim|chfecha';
		$edit->vari5->calendar=false;

		$edit->vari6 = new inputField($vari6, 'vari6');
		$edit->vari6->group = 'Variables';
		$edit->vari6->size =10;
		$edit->vari6->maxlength=14;
		$edit->vari6->rule='trim|numeric';
		$edit->vari6->css_class='inputnum';

		$edit->cuotafija = new inputField('Cuota fija de prestamos','cuotafija');
		$edit->cuotafija->group = 'Cuota fija para descuento prestamo';
		$edit->cuotafija->size =10;
		$edit->cuotafija->maxlength=15;
		$edit->cuotafija->rule='trim|numeric';
		$edit->cuotafija->css_class='inputnum';

		$edit->mac = new inputField('MAC del Movil', 'mac');
		$edit->mac->size =20;
		$edit->mac->maxlength=40;
		$edit->mac->title='Identificacion (mac) del telefono para accesos';

		$edit->uuid = new inputField('UUID del Movil','uuid');
		$edit->uuid->rule ='unique';
		$edit->uuid->size =20;
		$edit->uuid->maxlength =100;
		$edit->uuid->title = 'ID del dispositivo movil';

		$edit->evalua = new dropdownField('Es Evaluador', 'evalua');
		$edit->evalua->option('N','No');
		$edit->evalua->option('S','Si');
		$edit->evalua->style = 'width:90px;';

		$edit->evaluador = new dropdownField('Evaluador','evaluador');
		$edit->evaluador->option('' , 'Ninguna');
		$edit->evaluador->options('SELECT codigo, CONCAT(codigo," ",nombre," ",apellido) FROM pers WHERE evalua="S"');
		$edit->evaluador->style ='width:100px';

		$edit->discapacidad = new dropdownField('Discapacidad','discapacidad');
		$edit->discapacidad->option('' , 'Ninguna');
		$edit->discapacidad->options('SELECT id, descrip FROM disca');
		$edit->discapacidad->style ='width:100px';
	
		$edit->educacion = new dropdownField('Educacion','educacion');
		//$edit->educacion->option(0 , '');
		$edit->educacion->options('SELECT id, descrip FROM educa');
		$edit->educacion->style ='width:100px';

		$edit->titulo = new dropdownField('Titulo','titulo');
		//$edit->titulo->option(0 , '');
		$edit->titulo->options('SELECT id, descrip FROM titulo');
		$edit->titulo->style ='width:100px';

		$edit->estado = new dropdownField('Estado','estado');
		$edit->estado->style='width:166px;';
		$edit->estado->rule ='required';
		$edit->estado->option('','Seleccione un Estado');
		$edit->estado->options('SELECT codigo, entidad FROM estado ORDER BY entidad');
		$edit->estado->insertValue=$this->datasis->dameval("SELECT codigo FROM estado WHERE entidad=".$this->db->escape(trim($this->datasis->traevalor('ESTADO'))));

		$edit->municipio = new dropdownField('Municipio', 'municipio');
		$edit->municipio->style='width:166px;';
		$edit->municipio->rule ='required';
		$edo = $edit->getval('estado');
		if( $edo !== false ){
			$dbedo = $this->db->escape($edo);
			$edit->municipio->options("SELECT id, municipio FROM municipios WHERE entidad=${dbedo} ORDER BY municipio");
		}else{
			$edit->municipio->option('','Seleccione un Estado primero');
		}

		$edit->parroquia = new dropdownField('Parroquia', 'parroquia');
		$edit->parroquia->style='width:166px;';

		$mun = $edit->getval('municipio');
		if($mun !== false){
			$dbmun = $this->db->escape($mun);
			$edit->parroquia->options("SELECT a.id, a.parroquia FROM parroquias a JOIN municipios b ON a.municipio=b.codigo WHERE b.id=${dbmun} ORDER BY parroquia");
		}else{
			$edit->parroquia->option('','Seleccione un municipio primero');
		}

		$edit->cpostal = new inputField('Codigo postal','cpostal');
		$edit->cpostal->rule='';
		$edit->cpostal->size =10;
		$edit->cpostal->maxlength =30;

		$edit->hmotriz = new dropdownField('Habilidad Motriz','hmotriz');
		$edit->hmotriz->option("Z",'Zurdo');
		$edit->hmotriz->option("D",'Derecho');
		$edit->hmotriz->option("A",'Ambidiestro');
		$edit->hmotriz->style ='width:70px';

		$edit->alergias = new textareaField('Alergias','alergias');
		$edit->alergias->rule='';
		$edit->alergias->cols = 25;
		$edit->alergias->rows = 4;
		
		$edit->enfermedades = new textareaField('Enfermedades','enfermedades');
		$edit->enfermedades->rule='';
		$edit->enfermedades->cols = 25;
		$edit->enfermedades->rows = 4;
		
		$edit->antefam = new textareaField('Antecedentes Familiares','antefam');
		$edit->antefam->rule='';
		$edit->antefam->cols = 25;
		$edit->antefam->rows = 4;

		$edit->tsangre = new dropdownField('Grupo Sanguineo','tsangre');
		$edit->tsangre->option("A+",'A+');
		$edit->tsangre->option("A-",'A-');
		$edit->tsangre->option("B+",'B+');
		$edit->tsangre->option("B-",'B-');
		$edit->tsangre->option("O+",'O+');
		$edit->tsangre->option("O-",'O-');
		$edit->tsangre->option("AB+",'AB+');
		$edit->tsangre->option("AB-",'AB-');
		$edit->tsangre->style = 'width:70px';

		$edit->tipofamil1 = new dropdownField('Relacion','tipofamil1');
		$edit->tipofamil1->option("",'Ninguno');
		$edit->tipofamil1->option("M",'Madre');
		$edit->tipofamil1->option("P",'Padre');
		$edit->tipofamil1->option("E",'Esposo/a');
		$edit->tipofamil1->option("H",'Hermano/a');
		$edit->tipofamil1->option("T",'Tio/a');
		$edit->tipofamil1->option("A",'Amigo');
		$edit->tipofamil1->option("V",'Vecino');
		$edit->tipofamil1->style = 'width:100px';

		$edit->tipofamil2 = new dropdownField('Relacion','tipofamil2');
		$edit->tipofamil2->option("",'Ninguno');
		$edit->tipofamil2->option("M",'Madre');
		$edit->tipofamil2->option("P",'Padre');
		$edit->tipofamil2->option("E",'Esposo/a');
		$edit->tipofamil2->option("H",'Hermano/a');
		$edit->tipofamil2->option("T",'Tio/a');
		$edit->tipofamil2->option("A",'Amigo');
		$edit->tipofamil2->option("V",'Vecino');
		$edit->tipofamil2->style = 'width:100px';
		
		$edit->tipofamil3 = new dropdownField('Relacion','tipofamil3');
		$edit->tipofamil3->option("",'Ninguno');
		$edit->tipofamil3->option("M",'Madre');
		$edit->tipofamil3->option("P",'Padre');
		$edit->tipofamil3->option("E",'Esposo/a');
		$edit->tipofamil3->option("H",'Hermano/a');
		$edit->tipofamil3->option("T",'Tio/a');
		$edit->tipofamil3->option("A",'Amigo');
		$edit->tipofamil3->option("V",'Vecino');
		$edit->tipofamil3->style = 'width:100px';
		
		$edit->tipofamil4 = new dropdownField('Relacion','tipofamil4');
		$edit->tipofamil4->option("",'Ninguno');
		$edit->tipofamil4->option("M",'Madre');
		$edit->tipofamil4->option("P",'Padre');
		$edit->tipofamil4->option("E",'Esposo/a');
		$edit->tipofamil4->option("H",'Hermano/a');
		$edit->tipofamil4->option("T",'Tio/a');
		$edit->tipofamil4->option("A",'Amigo');
		$edit->tipofamil4->option("V",'Vecino');
		$edit->tipofamil4->style = 'width:100px';
		
		$edit->tipofamil5 = new dropdownField('Relacion','tipofamil5');
		$edit->tipofamil5->option("",'Ninguno');
		$edit->tipofamil5->option("M",'Madre');
		$edit->tipofamil5->option("P",'Padre');
		$edit->tipofamil5->option("E",'Esposo/a');
		$edit->tipofamil5->option("H",'Hermano/a');
		$edit->tipofamil5->option("T",'Tio/a');
		$edit->tipofamil5->option("A",'Amigo');
		$edit->tipofamil5->option("V",'Vecino');
		$edit->tipofamil5->style = 'width:100px';
		
		$edit->nombref1 = new inputField('Nombre ','nombref1');
		$edit->nombref1->rule='';
		$edit->nombref1->size =25;
		$edit->nombref1->maxlength =80;

		$edit->nombref2 = new inputField('Nombre ','nombref2');
		$edit->nombref2->rule='';
		$edit->nombref2->size =25;
		$edit->nombref2->maxlength =80;

		$edit->nombref3 = new inputField('Nombre ','nombref3');
		$edit->nombref3->rule='';
		$edit->nombref3->size =25;
		$edit->nombref3->maxlength =80;

		$edit->nombref4 = new inputField('Nombre ','nombref4');
		$edit->nombref4->rule='';
		$edit->nombref4->size =25;
		$edit->nombref4->maxlength =80;

		$edit->nombref5 = new inputField('Nombre ','nombref5');
		$edit->nombref5->rule='';
		$edit->nombref5->size =25;
		$edit->nombref5->maxlength =80;

		$edit->tlffamil1 = new inputField('Telefono ','tlffamil1');
		$edit->tlffamil1->rule='';
		$edit->tlffamil1->size =20;
		$edit->tlffamil1->maxlength =30;

		$edit->tlffamil2 = new inputField('Telefono ','tlffamil2');
		$edit->tlffamil2->rule='';
		$edit->tlffamil2->size =20;
		$edit->tlffamil2->maxlength =30;

		$edit->tlffamil3 = new inputField('Telefono ','tlffamil3');
		$edit->tlffamil3->rule='';
		$edit->tlffamil3->size =20;
		$edit->tlffamil3->maxlength =30;

		$edit->tlffamil4 = new inputField('Telefono ','tlffamil4');
		$edit->tlffamil4->rule='';
		$edit->tlffamil4->size =20;
		$edit->tlffamil4->maxlength =30;

		$edit->tlffamil5 = new inputField('Telefono ','tlffamil5');
		$edit->tlffamil5->rule='';
		$edit->tlffamil5->size =20;
		$edit->tlffamil5->maxlength =30;

		$edit->cifamil1 = new inputField('Cedula','cifamil1');
		$edit->cifamil1->rule='';
		$edit->cifamil1->size =8;
		$edit->cifamil1->maxlength =50;

		$edit->cifamil2 = new inputField('Cedula','cifamil2');
		$edit->cifamil2->rule='';
		$edit->cifamil2->size =8;
		$edit->cifamil2->maxlength =50;

		$edit->cifamil3 = new inputField('Cedula','cifamil3');
		$edit->cifamil3->rule='';
		$edit->cifamil3->size =8;
		$edit->cifamil3->maxlength =50;

		$edit->cifamil4 = new inputField('Cedula','cifamil4');
		$edit->cifamil4->rule='';
		$edit->cifamil4->size =8;
		$edit->cifamil4->maxlength =50;

		$edit->cifamil5 = new inputField('Cedula','cifamil5');
		$edit->cifamil5->rule='';
		$edit->cifamil5->size =8;
		$edit->cifamil5->maxlength =50;

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		} else {
			$conten['form']  =& $edit;
			$this->load->view('view_pers', $conten);
		}
	}

	function depto($divi=NULL){
		$this->rapyd->load('fields');
		$depa = new dropdownField('Departamento', 'depto');
		$depa->status = 'modify';
		$depa->style  = 'width:150px;';
		//echo 'de nuevo:'.$tipoa;
		if ($divi!==false){
			$dbdivi=$this->db->escape($divi);
			$depa->options("SELECT departa,depadesc FROM depa where division=${dbdivi} ORDER BY division");
		}else{
			$depa->option('Seleccione un Division');
		}
		$depa->build();
		echo $depa->output;
	}

	function _pre_delete($do) {
		$codigo  =$do->get('codigo');
		$dbcodigo=$this->db->escape($codigo);
		$check =  $this->datasis->dameval("SELECT COUNT(*) FROM nomina WHERE codigo=${dbcodigo}");
		$check += $this->datasis->dameval("SELECT COUNT(*) FROM asig   WHERE codigo=${dbcodigo}");

		if($check>0){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='Trabajador con Movimiento no puede ser Borrado';
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$codigo   = $do->get('codigo');
		$nombre   = $do->get('nombre');
		$enlace   = $do->get('enlace');
		$vari1    = trim($do->get('vari1'));
		$vari2    = trim($do->get('vari2'));
		$vari3    = trim($do->get('vari3'));
		$vari4    = trim($do->get('vari4'));
		$vari5    = trim($do->get('vari5'));
		$vari6    = trim($do->get('vari6'));
		$sueldo   = $do->get('sueldo');
		$contrato = $do->get('contrato');
		$cedula   = $do->get('cedula');
		$ingreso  = $do->get('ingreso');

		// Revisa si tiene cliente creado
		$rifci = $do->get('nacional').$do->get('cedula');

		// Genera la clave 
		//$mSQL = "UPDATE pers SET carnet = LPAD(ROUND(RAND(cedula)*100000000,0),10,'0') WHERE codigo=".$this->db->escape($codigo);
		//$this->db->query($mSQL);
		$this->gcarnet($codigo);

		logusu('pers',"Personal ${codigo} CREADO, Nombre: ${nombre}, Cedula: ${cedula}, Contrato: ${contrato}, Enlace: ${enlace}, Sueldo: ${sueldo}, Ingreso: ${ingreso}, Variables: ${vari1}:${vari2}:${vari3}:${vari4}:${vari5}:${vari6}");
	}

	// Genera un carnet nuevo
	function gcarnet($codigo){
		$hay = 100;
		$i = 0;
		while ($hay > 0){
			$mSQL   = "SELECT LPAD(ROUND(RAND(cedula+${i})*100000000,0),10,'0') FROM pers WHERE codigo=".$this->db->escape($codigo);
			$carnet = $this->datasis->dameval($mSQL);
			$hay    = $this->datasis->dameval('SELECT count(*) FROM pers WHERE carnet="'.$carnet.'"');
			$i++;
		}
		$mSQL = "UPDATE pers SET carnet = '".$carnet."' WHERE codigo=".$this->db->escape($codigo);
		$this->db->query($mSQL);
	}

	function _post_update($do){
		$codigo  = $do->get('codigo');
		$nombre  = $do->get('nombre');
		$enlace  = $do->get('enlace');
		$vari1   = trim($do->get('vari1'));
		$vari2   = trim($do->get('vari2'));
		$vari3   = trim($do->get('vari3'));
		$vari4   = trim($do->get('vari4'));
		$vari5   = trim($do->get('vari5'));
		$vari6   = trim($do->get('vari6'));
		$sueldo  = $do->get('sueldo');
		$contrato= $do->get('contrato');
		$cedula  = $do->get('cedula');
		$ingreso = $do->get('ingreso');

		// Revisa si tiene cliente creado
		$rifci   = $do->get('nacional').$do->get('cedula');
		$dbrifci = $this->db->escape($rifci);
		$cod_cli = $this->datasis->dameval("SELECT cliente FROM scli WHERE rifci=${dbrifci} LIMIT 1");
		if($cod_cli){
			//Asocia el Cliente al Trabajador
			$do->set('enlace',$cod_cli);
		}else{
			// Si coloco un enlace crea el Cliente
			if(!empty($enlace)){
				$dbenlace = $this->db->escape($enlace);
				$esta = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM scli WHERE cliente='.$dbenlace);
				if($esta==0){
					$nombre = trim($do->get('nombre')).' '.trim($do->get('apellido'));
					$data = array (
						'cliente'    => $enlace,
						'rifci'      => $rifci,
						'nombre'     => $nombre,
						'nomfis'     => $nombre,
						'tipo'       => '1',
						'tiva'       => 'N',
						'zona'       => $this->datasis->traevalor('ZONAXDEFECTO'),
						'grupo'      => $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "%EMPLEADO%" OR gr_desc like "%TRABAJADOR%"'),
						'dire11'     => $do->get('direc1'),
						'dire12'     => $do->get('direc2'),
						'ciudad1'    => $this->datasis->traevalor('CIUDAD'),
						'telefono'   => $do->get('telefono')
					);
					$this->db->insert('scli', $data);
				}
			}
		}

		logusu('pers',"Personal ${codigo} MODIFICADO, Nombre: ${nombre}, Cedula: ${cedula}, Contrato: ${contrato}, Enlace: ${enlace}, Sueldo: ${sueldo}, Ingreso: ${ingreso}, Variables: ${vari1}:${vari2}:${vari3}:${vari4}:${vari5}:${vari6}");
	}

	function _post_delete($do){
		$codigo=$do->get('codigo');
		$nombre=$do->get('nombre');
		logusu('pers',"Personal ${codigo} ELIMINADO, Nombre: ${nombre}");
	}

	function chexiste($codigo){
		$codigo  = $this->input->post('codigo');
		$dbcodigo= $this->db->escape($codigo);
		$check   = $this->datasis->dameval("SELECT COUNT(*) AS c FROM pers WHERE codigo=${dbcodigo}");
		if ($check > 0){
			$nombre=$this->datasis->dameval("SELECT nombre FROM pers WHERE codigo=${dbcodigo}");
			$this->validation->set_message('chexiste',"Personal con el codigo ${codigo} nombre ${nombre} ya existe");
			return false;
		}else {
			return true;
		}
	}


	//******************************************************************
	// Forma de Profesiones
	//
	function profeform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
		));

		$grid->addField('profesion');
		$grid->label('Profesion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 350,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
		));


		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('390');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/prof/getdata/'));
		$grid->setUrlput(site_url('nomina/prof/setdata/'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}


	//******************************************************************
	// Forma de Cargos
	//
	function cargoform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('cargo');
		$grid->label('Cargo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 8 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 300,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
		));


		$grid->addField('sueldo');
		$grid->label('Sueldo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('390');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/carg/getdata/'));
		$grid->setUrlput(site_url('nomina/carg/setdata/'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}


	//******************************************************************
	// Forma de Cargos
	//
	function gsalform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'false',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 40,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));
		
		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 100,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('asigna');
		$grid->label('Asignacion');
		$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 70,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('390');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/pers/getgsal/'));
		$grid->setUrlput(site_url('nomina/pers/setgsal/'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}


	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getgsal(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('gsal');
		$response   = $grid->getData('gsal', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setgsal(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "id";
		$check  = 0;
	
		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$this->db->insert('gsal', $data);
				logusu('GSAL',"Registro INCLUIDO");
			} else
			echo "Fallo Agregado!!!";
	
		} elseif($oper == 'edit') {
			$this->db->where("id", $id);
			$this->db->update('gsal', $data);
			logusu('GSAL',"Grupo Salarial  ".${id}." MODIFICADO");
			echo "${id} Modificado";
			
			
		} elseif($oper == 'del') {
			$check =  $this->datasis->dameval("SELECT COUNT(*) FROM pers WHERE gsal='$id' ");
			if ($check > 0){
					echo " El registro no puede ser eliminado; tiene personal asociado ";
			} else {
					$this->db->query("DELETE FROM gsal WHERE id=$id ");
					logusu('GSAL',"Registro ${id} ELIMINADO");
					echo "Registro Eliminado";
			}
		};
	}



	//******************************************************************
	// Forma de Divisiones
	//
	function diviform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('division');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 8 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 300,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('390');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/divi/getdata/'));
		$grid->setUrlput(site_url('nomina/divi/setdata/'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Forma de Departamento
	//
	function depaform(){
		$editar = 'true';

		$mSQL = "SELECT division, CONCAT(division, ' ', descrip) descrip FROM divi ORDER BY division ";
		$adivision = $this->datasis->llenajqselect($mSQL, false );

		$mSQL  = "SELECT depto, CONCAT( depto, ' ', descrip) nombre FROM dpto WHERE tipo='G' ORDER BY depto ";
		$aenlace   = $this->datasis->llenajqselect($mSQL, false );

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));


		$grid->addField('departa');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'align'    => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('depadesc');
		$grid->label('Departamento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('division');
		$grid->label('Divisi&oacute;n');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 240,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: '.$adivision.',  style:"width:250px"}',
			'stype'         => "'text'",
		));

		$grid->addField('enlace');
		$grid->label('Enlace');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 240,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: '.$aenlace.',  style:"width:250px"}',
			'stype'         => "'text'"
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('670');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/depa/getdata/'));
		$grid->setUrlput(site_url('nomina/depa/setdata/'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';
		echo $msalida;
	}


	//******************************************************************
	// Forma de Reposo
	//
	function reposoform( $id=0){
		$editar = "true";

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Numero');
		$grid->params(array(
//			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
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


		$grid->addField('inicio');
		$grid->label('Inicio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('final');
		$grid->label('Reincorporacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('descontar');
		$grid->label('Descontar');
		$grid->params(array(
			'hidden'        => 'false',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"S":"Descontar","N":"Exonerar" }, style:"width:100px" }',
			'stype'         => "'text'",
		));


		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => $editar,
			//'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "{rows:2, cols:80}",
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('670');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/pers/repoget/'.$id));
		$grid->setUrlput(site_url('nomina/pers/reposet/'.$id));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';
		echo $msalida;
	}

	//******************************************************************
	// Traer Data
	//
	function repoget( $id = 0 ){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('preposo');
		$codigo = $this->datasis->dameval("SELECT codigo FROM pers WHERE id=$id");

		$mWHERE[] = array('=', 'codigo', $codigo, '' );

		$response   = $grid->getData('preposo', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function reposet( $idper = 0 ){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;
		$codigo = $this->datasis->dameval("SELECT codigo FROM pers WHERE id=$idper");

		$data['codigo'] = $codigo;
		$data['fecha']  = date('Ymd');

		unset($data['oper']);
		unset($data['id']);

		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM preposo WHERE codigo=".$this->db->escape($codigo)." AND final>".$this->db->escape($data['inicio']) );
				if ( $check == 0 ){
					$data['usuario']  = $this->secu->usuario();
					$data['estampa']  = date('Ymd');
					$data['hora']     = date('H:i:s');
					$this->db->insert('preposo', $data);
					echo "Registro Agregado";

					logusu('PREPOSO',"Registro  INCLUIDO");
				} else
					echo "Ya existe un registro con esa fecha";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$this->db->where("id", $id);
			$this->db->update('preposo', $data);
			logusu('PREPOSO',"Reposo de Nomina  ".$nuevo." MODIFICADO");
			echo "Registro Modificado";

		} elseif($oper == 'del') {
			//$meco = $this->datasis->dameval("SELECT  FROM preposo WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM preposo WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				//$this->db->simple_query("DELETE FROM preposo WHERE id=$id ");
				//logusu('PREPOSO',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Forma de Reposo
	//
	function hijosform( $id=0){
		$editar = "true";

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Numero');
		$grid->params(array(
			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('cedula');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'left'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
//			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'left'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:20, maxlength: 150 }',
		));

		$grid->addField('sexo');
		$grid->label('Sexo');
		$grid->params(array(
//			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 30,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:4, maxlength: 15 }',
		));

		$grid->addField('parentesco');
		$grid->label('Parentesco');
		$grid->params(array(
			'hidden'        => 'false',
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"Padre":"Padre","Madre":"Madre","Hijo":"Hijo","Tio":"Tio","Primo":"Primo","Esposo/a":"Esposo/a","Hermano":"Hermano" }, style:"width:60px" }',
			'stype'         => "'text'",
		));

		$grid->addField('nacim');
		$grid->label('Nacimiento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('570');
		$grid->setHeight('180');

		$grid->setUrlget(site_url('nomina/pers/hijosget/'.$id));
		$grid->setUrlput(site_url('nomina/pers/hijosset/'.$id));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';
		echo $msalida;
	}

	//******************************************************************
	// Traer Data
	//
	function hijosget( $id = 0 ){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('hijos');
		$codigo = $this->datasis->dameval("SELECT codigo FROM pers WHERE id=$id");

		$mWHERE[] = array('=', 'codigo', $codigo, '' );

		$response   = $grid->getData('hijos', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function hijosset( $idper = 0 ){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;
		$codigo = $this->datasis->dameval("SELECT codigo FROM pers WHERE id=$idper");

		$data['codigo'] = $codigo;
		//$data['nacim']  = date('Ymd');

		unset($data['oper']);
		unset($data['id']);

		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM hijos WHERE codigo=".$this->db->escape($codigo)." AND nombre=".$this->db->escape($data['nombre']) );
				if ( $check == 0 ){
					$data['usuario']  = $this->secu->usuario();
					$data['estampa']  = date('Ymd');
					$data['hora']     = date('H:i:s');
					$this->db->insert('hijos', $data);
					echo "Registro Agregado";

					logusu('HIJOS',"Registro  INCLUIDO");
				} else
					echo "Ya existe un registro con ese nombre";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$this->db->where("id", $id);
			$this->db->update('hijos', $data);
			logusu('HIJOS',"Reposo de Nomina  ".$nuevo." MODIFICADO");
			echo "Registro Modificado";

		} elseif($oper == 'del') {
			//$meco = $this->datasis->dameval("SELECT  FROM preposo WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM preposo WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->simple_query("DELETE FROM hijos WHERE id=$id ");
				logusu('HIJOS',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Forma de Discapacidades
	//
	function discaform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('descrip');
		$grid->label('Discapacidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('297');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/pers/discaget'));
		$grid->setUrlput(site_url('nomina/pers/discaset'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	/**********************************
	* Guarda la informacion en el grid o tabla
	* 
	*/
	function discaget()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('disca');

		$response   = $grid->getData('disca', array(array()), array(), false, $mWHERE, 'id' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Put information
	*/
	function discaset()
	{
		$this->load->library('jqdatagrid');
		$oper  = $this->input->post('oper');
		$id    = $this->input->post('id');
		$data  = $_POST;
		$check = 0;

		$id    = str_replace('jqg','',$id);

		// ver si puede borrar
		if ($oper == 'del') {
			// si tiene registros no puede borrar
			$id   = $this->input->post('id');
			$mSQL = "SELECT COUNT(*) FROM itdisca WHERE id=$id";
			if ($this->datasis->dameval($mSQL) == 0 ){
				$grid      = $this->jqdatagrid;
				$response  = $grid->operations('disca','id');
				echo 'Registro Borrado!!!';
			} else {
				echo 'No se puede borrar, existen productos con esta unidad';
			}			
		} else {
			$grid       = $this->jqdatagrid;
			$response   = $grid->operations('disca','id');
			echo 'Registro Actualizado';
		}
	}

	//******************************************************************
	// Forma de educacion
	//
	function eduform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('descrip');
		$grid->label('Tipo de educacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('297');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/pers/eduget'));
		$grid->setUrlput(site_url('nomina/pers/eduset'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Guarda la informacion en el grid o tabla 
	function eduget(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('educa');

		$response   = $grid->getData('educa', array(array()), array(), false, $mWHERE, 'id' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Put information
	function eduset(){
		$this->load->library('jqdatagrid');
		$oper  = $this->input->post('oper');
		$id    = $this->input->post('id');
		$data  = $_POST;
		$check = 0;

		$id    = str_replace('jqg','',$id);

		// ver si puede borrar
		if ($oper == 'del') {
			// si tiene registros no puede borrar
			$id   = $this->input->post('id');
			$mSQL = "SELECT COUNT(*) FROM persa WHERE id=$id";
			if ($this->datasis->dameval($mSQL) == 0 ){
				$grid      = $this->jqdatagrid;
				$response  = $grid->operations('educa','id');
				echo 'Registro Borrado!!!';
			} else {
				echo 'No se puede borrar, existen productos con esta unidad';
			}			
		} else {
			$grid       = $this->jqdatagrid;
			$response   = $grid->operations('educa','id');
			echo 'Registro Actualizado';
		}
	}

	//******************************************************************
	// Forma de Titulos
	//
	function tituform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('descrip');
		$grid->label('Titulo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('297');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/pers/tituget'));
		$grid->setUrlput(site_url('nomina/pers/tituset'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Guarda la informacion en el grid o tabla
	function tituget(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('titulo');

		$response   = $grid->getData('titulo', array(array()), array(), false, $mWHERE, 'id' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Put information
	function tituset(){
		$this->load->library('jqdatagrid');
		$oper  = $this->input->post('oper');
		$id    = $this->input->post('id');
		$data  = $_POST;
		$check = 0;

		$id    = str_replace('jqg','',$id);

		// ver si puede borrar
		if ($oper == 'del') {
			// si tiene registros no puede borrar
			$id   = $this->input->post('id');
			$mSQL = "SELECT COUNT(*) FROM ittitu WHERE titulo=$id";
			if ($this->datasis->dameval($mSQL) == 0 ){
				$grid      = $this->jqdatagrid;
				$response  = $grid->operations('titulo','id');
				echo 'Registro Borrado!!!';
			} else {
				echo 'No se puede borrar, existen productos con esta unidad';
			}			
		} else {
			$grid       = $this->jqdatagrid;
			$response   = $grid->operations('titulo','id');
			echo 'Registro Actualizado';
		}
	}



	//******************************************************************
	// Forma de Reposo
	function vacaform( $id=0){
		$editar = "true";

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Numero');
		$grid->params(array(
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('periodo');
		$grid->label('Periodo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'center'",
			'edittype'      => "'text'",
			//'editoptions' => '{readonly:true,size:5}'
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

		$grid->addField('inicio');
		$grid->label('Salida');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('final');
		$grid->label('Ingreso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('incorpora');
		$grid->label('Incorpora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('dias');
		$grid->label('Dias');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editable'      => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('descanso');
		$grid->label('Descanso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editable'      => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('feriados');
		$grid->label('Feriado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => $editar,
			//'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "{rows:2, cols:80}",
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('670');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/pers/vacaget/'.$id));
		$grid->setUrlput(site_url('nomina/pers/vacaset/'.$id));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';
		echo $msalida;
	}


	//******************************************************************
	// Traer Data
	function vacaget( $id = 0 ){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('prevaca');
		$codigo = $this->datasis->dameval("SELECT codigo FROM pers WHERE id=$id");

		$mWHERE[] = array('=', 'codigo', $codigo, '' );

		$response   = $grid->getData('prevaca', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	function vacaset( $idper = 0 ){
		$this->load->library('pnomina');
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;
		$ultimodia = date('Y-m-d');
		$codigo = $this->datasis->dameval("SELECT codigo FROM pers WHERE id=${idper}");

		$data['codigo'] = $codigo;
		$data['fecha']  = date('Ymd');

		unset($data['oper']);
		unset($data['id']);

		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM prevaca WHERE codigo=".$this->db->escape($codigo)." AND final>".$this->db->escape($data['inicio']) );
				if ( $check == 0 ){
					$data['usuario']  = $this->secu->usuario();
					$data['estampa']  = date('Ymd');
					$data['hora']     = date('H:i:s');

					$this->db->insert('prevaca', $data);
					$id = $this->db->insert_id()  ;
					echo "Registro Agregado";
					logusu('prevaca',"Registro  INCLUIDO");
				} else
					echo "Ya existe un registro con esa fecha";
			} else
				echo "Fallo Agregado!!! ";

		} elseif($oper == 'edit') {
			$this->db->where("id", $id);
			$this->db->update('prevaca', $data);
			logusu('prevaca',"Vacaciones  ".$codigo." id=".$id." MODIFICADO");
			echo "Registro Modificado ";

		} elseif($oper == 'del') {
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento asosciado ";
			} else {
				$this->db->query("DELETE FROM prevaca WHERE id=${id}");
				echo "Registro Eliminado ";
			}
		};

		if($oper != 'del'){
			// Calcula los annos
			$this->pnomina->CODIGO = $codigo;
			$anti     = $this->pnomina->ANTIGUEDAD();
			// Resta la diferencia
			
			$restano = date('Y')-$data['periodo'];
			if($restano <0) $restano = 0;

			if( $anti[0] > 16) $anti[0] = 16;
			$diatotal = $anti[0]+15 - $restano;
			//Calcula los dias de descanso
			$salida   = $data['inicio'];
			$i        = 0;
			$dia      = 0;
			$descanso = 0;
			$fin      = true;
			$audita   = '';
			while ( $dia < $diatotal-1 ) {
				$diava = strtotime($data['inicio']. ' + '.$i.' days');
				$esferiado = $this->esferiado($diava);
				//Busca si esta en el calendario como libre
				$audita .= date('Y-m-d',$diava);
				if ( $esferiado ){
					$descanso++;
					$audita .= '  Descando'."\n";
				}else{
					$dia++;
					$audita .= '  Trabajo'."\n";
					$ultimodia = date('Y-m-d',$diava);
				}
				$i++;
			}

			// Si el regreso es en un dia libre aumenta al proximo dia de trabajo
			//$diasem = date('w', strtotime($data['inicio']. ' + '.$i.' days'));
			
			$final  = date('Y-m-d', strtotime($data['inicio'].' + '.($i).' days'));
			$audita .= $final."  Final\n";

			$i++;  // Dia de incorporacion

			$incorp = date('Y-m-d', strtotime($data['inicio'].' + '.$i.' days'));
			$es     = $this->esferiado(strtotime($data['inicio']. ' + '.$i.' days'));
			$audita .= $incorp."  Incorporar\n";
			if ($es){  //regresa dia feriado busca el siguiente no feriado
				while ( $es ){
					$i++;
					$incorp = date('Y-m-d', strtotime($data['inicio'].' + '.$i.' days'));
					$es     = $this->esferiado(strtotime($data['inicio']. ' + '.$i.' days'));
					$audita .= $incorp."  Incorporar\n";
				}
			}
		
			$incorp = date('Y-m-d', strtotime($data['inicio'].' + '.$i.' days'));
			$this->db->where("id", $id);
			$this->db->update('prevaca', array( 
				'dias'     => $dia, //total-$data['feriados'], 
				'descanso' => $descanso, 
				'final'    => $ultimodia, //$final,
				'incorpora'=> $incorp
				));

			//echo date('Y-m-d',$diava).' '.$i." ".$diatotal." dias ".$diatotal." descanso ".$descanso." feriados ".$dia.' final ' ;
			echo $audita."\n Total de dias ".$diatotal; 
		}
	}

	//******************************************************************
	// Revisa si es feriado
	function esferiado($diao){
		$diasem = date('w', $diao);
		$dia    = date('d', $diao);
		$mes    = date('m', $diao);
		$fecha  = date('Y-m-d', $diao);
		$es     = 0;

		if ( $diasem == 6 ) return true; //Sabado
		if ( $diasem == 0 ) return true; //Domingo
		// Busca en el calendario fijo
		$mSQL = "
			SELECT COUNT(*) 
			FROM cale 
			WHERE fijo='S' AND DAY(feria)=${dia} AND MONTH(feria)=${mes}";
		$es   = $this->datasis->dameval($mSQL); 
		// Busca en el calendario anual
		$mSQL = "SELECT COUNT(*) FROM cale WHERE fijo='N' AND feria='$fecha' ";
		$es  += $this->datasis->dameval($mSQL); 
		if ($es > 0 ) 
			return true;
		else
			return false;
	}
	
	//******************************************************************
	// Forma de educacion
	function funcform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'true',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('descrip');
		$grid->label('Documento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 50 }',
		));

		$grid->addField('status');
		$grid->label('Status');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 20,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('297');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('nomina/pers/funcget'));
		$grid->setUrlput(site_url('nomina/pers/funcset'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	/**********************************
	* Guarda la informacion en el grid o tabla
	* 
	*/

	function funcget()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('cdoc');

		$response   = $grid->getData('cdoc', array(array()), array(), false, $mWHERE, 'id' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Put information
	*/
	function funcset()
	{
		$this->load->library('jqdatagrid');
		$oper  = $this->input->post('oper');
		$id    = $this->input->post('id');
		$data  = $_POST;
		$check = 0;

		$id    = str_replace('jqg','',$id);

		// ver si puede borrar
		if ($oper == 'del') {
			// si tiene registros no puede borrar
			$id   = $this->input->post('id');
			$mSQL = "SELECT COUNT(*) FROM persa WHERE id=$id";
			if ($this->datasis->dameval($mSQL) == 0 ){
				$grid      = $this->jqdatagrid;
				$response  = $grid->operations('cdoc','id');
				echo 'Registro Borrado!!!';
			} else {
				echo 'No se puede borrar, existen productos con esta unidad';
			}			
		} else {
			$grid       = $this->jqdatagrid;
			$response   = $grid->operations('cdoc','id');
			echo 'Registro Actualizado';
		}
	}

	//******************************************************************
	// Busca Trabajadores
	//
	function persbusca() {
		$start   = isset($_REQUEST['start'])  ? $_REQUEST['start']  :  0;
		$limit   = isset($_REQUEST['limit'])  ? $_REQUEST['limit']  : 15;
		$codigo  = isset($_REQUEST['codigo']) ? $_REQUEST['codigo'] : '';
		$semilla = isset($_REQUEST['query'])  ? $_REQUEST['query']  : '';

		$semilla = trim($semilla);

		$mSQL = "SELECT codigo item, CONCAT(codigo, ' ', TRIM(nombre),' ',TRIM(apellido)) valor, sueldo FROM pers WHERE codigo IS NOT NULL ";
		if ( strlen($semilla)>0 ){
			$mSQL .= " AND ( codigo LIKE '$semilla%' OR nombre LIKE '%$semilla%' OR  apellido LIKE '%$semilla%') ";
		} else {
			if ( strlen($codigo)>0 ) $mSQL .= " AND (codigo LIKE '$codigo%' OR nombre LIKE '%$codigo%' OR  apellido LIKE '%$codigo%') ";
		}
		$mSQL .= "ORDER BY nombre ";
		$results = $this->db->count_all('pers');

		if ( empty($mSQL)) {
			echo '{success:true, message:"mSQL vacio, Loaded data", results: 0, data:'.json_encode(array()).'}';
		} else {
			$mSQL .= " limit ${start}, ${limit} ";
			$query = $this->db->query($mSQL);
			$arr = array();
			foreach ($query->result_array() as $row){
				$meco = array();
				foreach( $row as $idd=>$campo ) {
					$meco[$idd] = utf8_encode($campo);
				}
				$arr[] = $meco;
			}
			echo '{success:true, message:"Todo bien", results:'. $results.', data:'.json_encode($arr).'}';
		}
	}

/*
	//******************************************************************
	// Leer pedido desde excell
	function cargar($origen='N'){
		$this->load->library('path');
		$this->load->helper('html');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'cargar/'.$origen.'/process');
		$form->title('Importar Archivos');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");
		$form->container = new containerField('adver','Solo archivos en formato EXCEL, asegurese de que la informaci&oacute;n que desea importar este en la hoja 1.');

		$form->archivo   = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'xlsx';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		$form->archivo->append('Solo archivos en formato xls/xlsx');

		$form->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$form->fecha->insertValue = date('Y-m-d');
		$form->fecha->rule = 'required';
		$form->fecha->size = 10;
		$form->fecha->calendar=false;

		if($origen=='S'){
			$accion="javascript:window.location='".site_url('inventario/sinvactu/jqdatag')."'";
			$form->button('btn_regre','Regresar',$accion);
		}

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$arch= '/tmp/'.$form->archivo->upload_data['file_name'];
			$cod_cli = $form->cod_cli->newValue;
			$fecha   = $form->fecha->newValue;
			$mSQL = 'SELECT COUNT(*) FROM impedido WHERE cliente='.$this->db->escape($cod_cli).'  AND fecha="'.$fecha.'"';
			$hay = $this->datasis->dameval($mSQL);
			$rt=$this->_xlsread($arch,'impedido',$cod_cli,$fecha);
			$rti=$repe."<p>${rt}</p>";
		}

		//Limpia la data vieja
		$this->db->simple_query("DELETE FROM impedido WHERE estampa <= DATE_ADD(NOW(), INTERVAL -1 DAY)");

		$listaul = '';
		$lista   = '';

		$mSQL='
			SELECT a.pedido, a.cliente, b.nombre, b.ciudad1, COUNT(*) AS cana, sum(cantidad) cantidad, c.nombre nzona
			FROM impedido a 
			JOIN scli     b ON a.cliente = b.cliente
			JOIN zona     c ON b.zona    = c.codigo
			JOIN pfac     d ON a.pedido = d.numero
			WHERE d.usuario='.$this->db->escape($this->secu->usuario()).'
			GROUP BY pedido 
			ORDER BY pedido DESC LIMIT 10;
		';
		$query = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			$lista = '
			<table width="80%">
				<tr style="background:#ADD8E6;"><th>Pedido</th><th>Cliente</th><th>Nombre</th><th>Zona</th><th>Items</th><th>Cant.</th></tr>
			';
			foreach ($query->result() as $row){
				$lista .= '<tr><td>'.$row->pedido.'</td><td>'.$row->cliente.'</td><td>'.$row->nombre.'</td><td style="text-align:center;">'.$row->nzona.'</td><td style="text-align:center;">'.$row->cana.'</td><td style="text-align:center;">'.nformat($row->cantidad,0).'</td></tr>';
			}
			$lista .= '</table>';

			$listaul= '<h2>Lista de tablas ya importadas</h2>'.ul($lista);
		}

		$script = "
<script>
$(function(){
			$('#cod_cli').autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  '".site_url('ajax/buscascli')."',
						type: 'POST',
						dataType: 'json',
						data: {'q':req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$('#nombre').val('');
									$('#cod_cli').val('');
								}else{
									$.each(data,
										function(i, val){sugiere.push( val );}
									);
									add(sugiere);
								}
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$('#cod_cli').attr('readonly', 'readonly');
					$('#nombre').val(ui.item.nombre);
					$('#cod_cli').val(ui.item.cod_cli);
					setTimeout(function() {  $('#cod_cli').removeAttr('readonly'); }, 1500);
				}
			});
			$('#fecha').datepicker({ dateFormat: 'dd/mm/yy' });
})
</script>";


		$data['script']  = $script;
		$data['content'] = $rti.$form->output.$listaul;
		$data['title']   = heading('Importaci&oacute;n de data desde archivos');

		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= styledi('rapyd.css');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}
*/

	//******************************************************************
	// Lee Archivo de ARC
	function ariexcel(){
		$arch = "./formrep/FORMATOS_TI_01_AR-I.xls";
		$pinfo = pathinfo($arch);
		$wb = \PhpOffice\PhpSpreadsheet\IOFactory::load($arch);
		$ws = $wb->setActiveSheetIndex(0);
		$ws->setCellValue('A14','Meco el Orejon');
		$ws->setCellValue('K14','99922200');
		$writer = new Xlsx($wb);
		$writer->save($arch);
	}


	//******************************************************************
	// Cuotas por trabajador
	//
	function cbonos(){
		$this->rapyd->load('datagrid','dataform','fields');

		$ano    = $this->uri->segment(4);
		$mes    = $this->uri->segment(5);
		$cambio = $this->uri->segment(6);


		$ultimo = $this->datasis->dameval('SELECT MAX(mes) FROM pbono');

		// Trae la evaluacion anterior
		$mSQL = '
		INSERT IGNORE INTO pbono (codigo, mes, bono, evalua, ajustado, estampa, usuario) 
		SELECT a.codigo, '.$ano.$mes.' mes,  round(a.bono*(100+'.$cambio.')/100,2) bono, 0 evalua, 0 ajustado, now() estampa, '.$this->db->escape($this->session->userdata('usuario')).' usuario 
		FROM pbono a
		WHERE mes='.$ultimo;
		$this->db->query($mSQL);

		// Inserta los nuevos
		$mSQL = '
		INSERT IGNORE INTO pbono (codigo, mes, bono, evalua, ajustado, estampa, usuario) 
		SELECT a.codigo, '.$ano.$mes.' mes,  0 bono, 0 evalua, 0 ajustado, now() estampa, '.$this->db->escape($this->session->userdata('usuario')).' usuario 
		FROM pers a
		WHERE status <> "R"';

		function caja($codigo,$fila,$ccana){
			$campo = new inputField2('Title', 'bono');
			$campo->status   = 'create';
			$campo->css_class='inputnum';
			$campo->size=15;
			$campo->rule='numeric';
			$campo->insertValue = $ccana;
			$campo->name = 'I_'.$codigo;
			$campo->id   = 'I_'.$codigo;
			$campo->onchange = 'totaliza('.$codigo.')';
			$campo->build();
			return $campo->output;
		}

		function cevalu($codigo,$fila,$ccana){
			$campo = new inputField2('Title', 'evalua');
			$campo->status   = 'create';
			$campo->css_class='inputnum';
			$campo->size=10;
			$campo->rule='numeric';
			$campo->insertValue = $ccana;
			$campo->name = 'E_'.$codigo;
			$campo->id   = 'E_'.$codigo;
			$campo->onchange = 'tevalua('.$codigo.')';
			$campo->build();
			return $campo->output;
		}

		function ahtml($str){
			return $datasis->us_ascii2html($str);
		}

		$grid = new DataGrid('Bonos por Depto '.$mes.'-'.$ano);
		$grid->table_id = 'reglastabla';
		$grid->use_function('caja','cevalu');

		$grid->db->_escape_char='';
		$grid->db->_protect_identifiers=false;

		$grid->db->select('
			a.id idpe, 
			a.codigo, 
			CONCAT(b.nombre," ",b.apellido) nombre, 
			a.evalua, 
			a.bono, 
			CONCAT(b.depto," ",
			c.depadesc) depto, 
			b.contrato 
		');
		$grid->db->from('pbono a');
		$grid->db->join('pers b','a.codigo=b.codigo');
		$grid->db->join('depa c','b.depto=c.departa');
		$grid->db->where('a.mes',$ano.$mes);
		$grid->db->orderby('depto,nombre');

		$cana = 0;
		$grid->column('Depto',    'depto');
		$grid->column('Contrato', 'contrato');
		$grid->column('Codigo',   'codigo'     );
		$grid->column('Nombre',   '<ahtml><#nombre#></ahtml>');

		//$grid->column('Org',  'bono');
		$grid->column('Bono',  '<caja><#idpe#>|<#dg_row_id#>|<#bono#></caja>');
		$grid->column('Evalua','<cevalu><#idpe#>|<#dg_row_id#>|<#evalua#></cevalu>');

		$grid->build();

		$data['script']="
		<script type='text/javascript'>
			function nada(){}
			
			function totaliza(idz){
				var sum=0;
				$(\".inputnum\").each(function(){
					if($(this).val() !== '')
						sum += parseInt($(this).val(), 10);   
				});
				$(\"#total\").html(sum);
				$.post( \"".site_url($this->url.'/actual')."\", { midz: idz, monto: $(\"#I_\"+idz).val(), campo:\"B\" } );
			}

			function tevalua(idz){
				var sum=0;
				$.post( \"".site_url($this->url.'/actual')."\", { midz: idz, monto: $(\"#E_\"+idz).val(), campo:\"E\" } );
			}
			
			$(\".inputnum\").on(\"blur\", function(){
				alert('aaa');
			});
		</script>";

		$data['extras']="<div id='preloader' style='display: none;	position:absolute; left:40%; top:40%; font-family:Verdana, Arial, Helvetica, sans-serif;'>
			<center>".image('loading4.gif')."<br>".image('loadingBarra.gif')."<br>
			<b>Generando . . . </b>
			</center>
		</div>";
		$total = nformat($this->datasis->dameval('SELECT SUM(bono) cana FROM pbono WHERE mes='.$mes));
		$data['content'] = $grid->output."<table><tr><td><input type=button value='Salir' onclick='salir()'></td><td>Total Bonos del Mes:</td><td><div id='total'>${total}</div></td></tr></table>";
		$data['head']    = $this->rapyd->get_head().'<style type="text/css">#reglastabla tr:hover { background-color: #ffff99; }</style>';
		$data['head']   .= script('jquery.js').script('plugins/jquery.numeric.pack.js');
		$data['title']   = heading('Bonos por Trabajador '.substr($mes,-2).'-'.substr($mes,0,4));
		$this->load->view('view_ventanas', $data);
	}

	function actual(){
		$mid   = $this->input->post('midz');
		$monto = $this->input->post('monto');
		$campo = $this->input->post('campo');
		echo $campo.'  '.$midz.' '.$monto;
		if ($campo == 'E'){
			$this->db->where('id',$mid);
			$this->db->update('pbono', array('evalua'=>$monto));
		} else {
			$this->db->where('id',$mid);
			$this->db->update('pbono', array('bono'=>$monto));
		}
	}

	//******************************************************************
	// Cuotas por departamento
	//
	function cbonosde(){
		$this->rapyd->load('datagrid','dataform','fields');
		$factor = abs(floatval($this->uri->segment($this->uri->total_segments())));
		$checkbox =  '<input type="checkbox" name="genera[]" value="<#departa#>" CHECKED>';

		if ( $factor > 0){
			$this->db->query('UPDATE depa SET bono=bono*'.$factor);
		}

		function caja($codigo,$fila,$ccana){
			$campo = new inputField2('Title', 'meta');
			$campo->status   = 'create';
			$campo->css_class='inputnum';
			$campo->size=15;
			$campo->rule='numeric';
			$campo->insertValue = $ccana;
			$campo->name = 'I_'.$codigo;
			$campo->id   = 'I_'.$codigo;
			$campo->onchange = 'totaliza('.$codigo.')';
			$campo->build();
			return $campo->output;
		}

		$grid = new DataGrid('Bonos por Depto ');
		$grid->table_id = 'reglastabla';
		$grid->use_function('caja');
		$grid->db->select('a.id idde, a.division, a.departa, a.depadesc, a.bono');
		$grid->db->from('depa a');
		//$grid->db->where('a.mes',$mes);
		$grid->db->orderby('a.depadesc');

		$cana = 0;
		$grid->column('Div.',   'division'     );
		$grid->column('Depto',  'departa'     );
		$grid->column('Nombre', 'depadesc');

		$grid->column('Bono','<caja><#idde#>|<#dg_row_id#>|<#bono#></caja>');

		$grid->build();

		$data['script']="
		<script type='text/javascript'>
			function nada(){}
			
			function totaliza(idz){
				var sum=0;
				$(\".inputnum\").each(function(){
					if($(this).val() !== '')
						sum += parseInt($(this).val(), 10);   
				});
				$(\"#total\").html(sum);
				$.post( \"".site_url($this->url.'/actualbd')."\", { midz: idz, monto: $(\"#I_\"+idz).val() } );
			}

			$(\".inputnum\").on(\"blur\", function(){
				alert('aaa');
			});
		
		</script>";

		$data['extras']="<div id='preloader' style='display: none;	position:absolute; left:40%; top:40%; font-family:Verdana, Arial, Helvetica, sans-serif;'>
			<center>".image('loading4.gif')."<br>".image('loadingBarra.gif')."<br>
			<b>Generando . . . </b>
			</center>
		</div>";
		$total = nformat($this->datasis->dameval('SELECT SUM(bono) cana FROM depa'));
		$data['content'] = $grid->output."<table><tr><td><input type=button value='Salir' onclick='salir()'></td><td>Bonos por Departamento:</td><td><div id='total'>${total}</div></td></tr></table>";
		$data['head']    = $this->rapyd->get_head().'<style type="text/css">#reglastabla tr:hover { background-color: #ffff99; }</style>';
		$data['head']   .= script('jquery.js').script('plugins/jquery.numeric.pack.js');
		$data['title']   = heading('Bonos por Departamento ');
		$this->load->view('view_ventanas', $data);

	}

	//******************************************************************
	// Actualiza bono por departamento
	function actualbd(){
		$midz  = $this->input->post('midz');
		$monto = $this->input->post('monto');
		echo $midz.' '.$monto;
		$this->db->where('id',$midz);
		$this->db->update('depa', array('bono'=>$monto));
	}


	//******************************************************************
	// Cuotas por departamento
	//
	function cbonosca(){
		$this->rapyd->load('datagrid','dataform','fields');
		$factor = abs(floatval($this->uri->segment($this->uri->total_segments())));

		if ( $factor > 0){
			$this->db->query('UPDATE carg SET bono=bono*'.$factor);
		}

		function caja($codigo,$fila,$ccana){
			$campo = new inputField2('Title', 'bono');
			$campo->status   = 'create';
			$campo->css_class='inputnum';
			$campo->size=15;
			$campo->rule='numeric';
			$campo->insertValue = $ccana;
			$campo->name = 'I_'.$codigo;
			$campo->id   = 'I_'.$codigo;
			$campo->onchange = 'totaliza('.$codigo.')';
			$campo->build();
			return $campo->output;
		}

		$grid = new DataGrid('Bonos por Cargo');
		$grid->table_id = 'reglastabla';
		$grid->use_function('caja');
		$grid->db->select('a.id idca, a.cargo, a.descrip, a.sueldo, a.bono');
		$grid->db->from('carg a');
		$grid->db->orderby('a.descrip');

		$cana = 0;
		$grid->column('Codigo', 'cargo'   );
		$grid->column('Cargo',  'descrip' );
		$grid->column('Sueldo', 'sueldo', 'style=\'text-align:right;\'' );
		$grid->column('Bono','<caja><#idca#>|<#dg_row_id#>|<#bono#></caja>');

		$grid->build();

		$data['script']="
		<script type='text/javascript'>
			function nada(){}
			
			function totaliza(idz){
				var sum=0;
				$(\".inputnum\").each(function(){
					if($(this).val() !== '')
						sum += parseInt($(this).val(), 10);   
				});
				$(\"#total\").html(sum);
				$.post( \"".site_url($this->url.'/actualca')."\", { midz: idz, monto: $(\"#I_\"+idz).val() } );
			}

			$(\".inputnum\").on(\"blur\", function(){
				alert('aaa');
			});
		
		</script>";

		$data['extras']="<div id='preloader' style='display: none;	position:absolute; left:40%; top:40%; font-family:Verdana, Arial, Helvetica, sans-serif;'>
			<center>".image('loading4.gif')."<br>".image('loadingBarra.gif')."<br>
			<b>Generando . . . </b>
			</center>
		</div>";
		$total = nformat($this->datasis->dameval('SELECT SUM(bono) bono FROM carg'));
		$data['content'] = $grid->output."<table><tr><td><input type=button value='Salir' onclick='salir()'></td><td>Bonos por Departamento:</td><td><div id='total'>${total}</div></td></tr></table>";
		$data['head']    = $this->rapyd->get_head().'<style type="text/css">#reglastabla tr:hover { background-color: #ffff99; }</style>';
		$data['head']   .= script('jquery.js').script('plugins/jquery.numeric.pack.js');
		$data['title']   = heading('Bonos por Departamento ');
		$this->load->view('view_ventanas', $data);

	}

	//******************************************************************
	// Actualiza bono por departamento
	function actualca(){
		$midz  = $this->input->post('midz');
		$monto = $this->input->post('monto');
		echo $midz.' '.$monto;
		$this->db->where('id',$midz);
		$this->db->update('carg', array('bono'=>$monto));
	}


	//******************************************************************
	// Cargar Foto
	function persfot($id){
		$id = $this->uri->segment(4);
		$pers = $this->datasis->damereg('SELECT * FROM pers WHERE id='. $id);

		$this->load->library('path');
		$this->load->helper('html');
		$this->load->helper('file');
		$this->write = is_writeable('uploads/nomina/fotos');

		$path=new Path();
		$path->setPath($this->config->item('base_url'));
		$path->append('/uploads/nomina/fotos');
		$upload_path = $path->getPath().'/';

		$this->rapyd->load('dataform');

		if($this->write){
			$destino = $pers['nacional'].$pers['cedula'].'.jpg';
			
			$form = new DataForm($this->url.'persfot/'.$id.'/process');

			$form->archivo                = new uploadField('Foto','foto');
			$form->archivo->upload_path   = $upload_path;
			$form->archivo->allowed_types = 'jpg|png';
			$form->archivo->delete_file   = false;
			$form->archivo->rule          = 'required';
			$form->archivo->append('Solo imagenes jpg, png');

			//$form->archivo->upload_root   = $upload_path;//'/srv/www/htdocs/proteoerp/uploads/nomina/fotos/';
			$form->archivo->file_name = $destino;

			$form->submit('btnsubmit','Subir');
			$form->build_form();
			$arch = '';
			$fotoc = '';
			if ($form->on_success()){
				$arch = $form->archivo->upload_data['full_path'];
				$tipo = $form->archivo->upload_data['image_type'];
			}

			$this->load->library('table');

			$i=0;
			$pivot=array();
			$globl=glob('uploads/nomina/fotos/*.png');
			if(is_array($globl)){
				foreach($globl as $nombre_archivo){
					$nn=explode('_',basename($nombre_archivo));
					$url=site_url("nomina/pers/traer/$nn[0].png");
					$pivot[]="<img src='".$url."' alt='${nombre_archivo}'>";
					$i++;
					if($i%3==0){
						$this->table->add_row($pivot);
						$pivot=array();
					}
				}
			}
			if($i==0)  $pivot[]="<img src='".site_url('nomina/pers/traer/'.$pers['cedula'].'.png')."' alt='logo.jpg'>";
			if(count($pivot)>0) $this->table->add_row($pivot);
			$img=$this->table->generate();

			$antes = '<h1>Trabajador: '.$pers['nombre'].' '.$pers['apellido'].'</h1>';
			$antes .= '<h2>Cedula: '.$pers['nacional'].' '.$pers['cedula'].'</h2>';

			$data['content'] = $antes.$form->output.br().$arch.'<br>'.$fotoc;
		}else{
			$data['content'] = "El directorio 'uploads/nomina/fotos' no se puede escribir.";
		}

		$data['title']   = heading('SUBIR FOTO DE TRABAJADOR');

		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= styledi('rapyd.css');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Cargar Adjuntos
	function adjuntos($id){
		$id = $this->uri->segment(4);
		$pers = $this->datasis->damereg('SELECT * FROM pers WHERE id='. $id);

		if (!is_dir('uploads/nomina/adjuntos/')) {
			mkdir('uploads/nomina/adjuntos/', 0777, true);
		}
		$route = 'uploads/nomina/adjuntos/';
		$this->load->library('path');
		$this->load->helper('html');
		$this->load->helper('file');
		$this->write = is_writeable('uploads/nomina/adjuntos');

		if (!file_exists($route.$pers['codigo'])) {
			mkdir($route.$pers['codigo'], 0777, true);
		}
		
		$path=new Path();
		$path->setPath($this->config->item('base_url'));
		$path->append('/uploads/nomina/adjuntos');
		$upload_path = $path->getPath().'/';
		
		$this->rapyd->load('dataform');

		if($this->write){
		//	$destino = $pers['codigo'].'.pdf';
			
			$form = new DataForm($this->url.'adjuntos/'.$id.'/process');

			$form->archivo   = new uploadField('Archivo','foto');
			$form->archivo->upload_path   = '';
			$form->archivo->allowed_types = 'pdf';
			$form->archivo->delete_file   = false;
			$form->archivo->rule          = 'required';
			$form->archivo->append('Solo archivos pdf');
			$form->archivo->upload_root   = $route.$pers['codigo'];
			//$form->archivo->file_name = $destino;

			$form->submit('btnsubmit','Subir');
			$form->build_form();
			$arch = '';
			$fotoc = '';
			if ($form->on_success()){
				$arch = $form->archivo->upload_data['full_path'];
				$tipo = $form->archivo->upload_data['image_type'];
			}

			$this->load->library('table');

			$i     = 0;
			$pivot = array();
			$globl = glob('uploads/nomina/adjuntos/*.pdf');
			if(is_array($globl)){
				foreach($globl as $nombre_archivo){
					$nn      = explode('_',basename($nombre_archivo));
					$url     = site_url("nomina/pers/traer/$nn[0].pdf");
					$pivot[] = "<img src='".$url."' alt='${nombre_archivo}'>";
					$i++;
					if($i%3==0){
						$this->table->add_row($pivot);
						$pivot=array();
					}
				}
			}
			//if($i==0)  $pivot[]="<img src='".site_url('nomina/pers/traer/'.$pers['codigo'].'.pdf')."' alt='logo.jpg'>";
			//if(count($pivot)>0) $this->table->add_row($pivot);
			//$img=$this->table->generate();

			$antes = '<h1>'.$pers['nombre'].' '.$pers['nacional'].$pers['cedula'].'</h1>';

			$data['content'] = $antes.$form->output.br().$arch.'<br>'.$fotoc;
		}else{
			$data['content'] = "El directorio 'uploads/nomina/adjuntos' no se puede escribir.";
		}
		
		//Lista de letras abecedario
		$letras  = array('0','1','2','3','4','5','6','7','8','9','A','B','C','D','E','F','G','H','I','J','K','L','M','N','Ñ','O','P','Q','R','S','T','U','V','W','X','Y','Z');
		$carpeta = $pers['codigo'];
		$ruta    = $route.$carpeta;
		$directorio=opendir($ruta);
		$antes3 = "<h2>Archivos subidos</h2>";
		$data['content'] .= $antes3;
		//recoger los  datos
		$datos=array();
		while ($archivo = readdir($directorio)) { 
			if(($archivo != '.')&&($archivo != '..')){
				$datos[]=$archivo; 
			} 
		}
		closedir($directorio);
		
		for($j=0;$j<count($letras);$j++){
			$antes2  = "<div class='cuerpo'>";
			$antes2 .= "<ul>";
			//imprimir datos
			for($i=0;$i<count($datos);$i++){
				$archivo   = $datos[$i];
				$archivo2  = explode("." , $archivo);
				
				if($archivo[0] == $letras[$j]){
					$antes2 .= "<li><a href=${upload_path}". $pers['codigo'].'/'.$archivo." title='".$archivo2[0]."'>".$archivo2[0]."</a></li>";
				}
			}
			$antes2 .= "</ul>";
			$antes2 .= "</div>";
			$data['content'] .= $antes2;
		}; 

		$data['title']   = heading('SUBIR ARCHIVOS ADJUNTOS');

		$data['head']  = $this->rapyd->get_head();
		$data['head'] .= script('jquery-min.js');
		$data['head'] .= script('jquery-migrate-min.js');
		$data['head'] .= phpscript('nformat.js');
		$data['head'] .= script('jquery-ui.custom.min.js');
		$data['head'] .= script('jquery.ui.selectmenu.js');
		$data['head'] .= script('jquery-impromptu.js');
		$data['head'] .= style('jquery.ui.selectmenu.css');
		$data['head'] .= style('jquery.timeentry.css');
		$data['head'] .= style('themes/ui.jqgrid.css');
		$data['head'] .= styledi('rapyd.css');
		$data['head'] .= styledi('ventanas.css');
		$data['head'] .= style('themes/proteo/proteo.css');
		$data['head'] .= style('impromptu/default.css');
		$this->load->view('view_ventanas', $data);
	}

/*
	function traer($nombre= ''){
		$this->load->helper('file');
		if(preg_match('/(?<nom>[a-zA-Z]+)(?<tam>\d*)\.(?<tip>(gif|jpg|png))/', $nombre, $match)>0){
			$arch="uploads/nomina/fotos/${nombre}";
			$mime= get_mime_by_extension($nombre);
			header("Content-type: ${mime}");
			if(!file_exists($arch)){
				if(empty($match['tam'])) $match['tam']=127;
				$this->_crear($arch,$match['tam'],$match['tip'],$match['nom']);
			}
			if($this->write) echo read_file($arch);
		}else{
			show_404('');
		}
	}

	function _crear($path,$medida=127,$formato='jpg',$nombre,$vert=false){
		$nom =basename($path,'.'.$formato);
		$gene=$nombre.'_generatriz.gd2';

		$dir =dirname($path).'/'.$gene;
		if(file_exists($dir)){  //si existe la generatriz
			$image = imagecreatefromgd2($dir);
			imagealphablending($image, true);
			$oancho= imagesx($image);
			$oalto = imagesy($image);
			if($vert){
				$ancho=$medida;
				$alto =round($ancho*$oalto/$oancho);
			}else{
				$alto = $medida;
				$ancho=round($alto*$oancho/$oalto);
			}

			$im = imagecreatetruecolor($ancho, $alto);
			imagecopyresampled($im, $image, 0, 0, 0, 0, $ancho, $alto, $oancho, $oalto);
		}else{ //si no existe la generatriz
			$rif  = $this->datasis->traevalor('RIF');
			$titu = (empty($rif)) ? 'Logotipo' : $rif;
			if($vert){
				$ancho=$medida;
				$alto  = 80;
			}else{
				$alto = $medida;
				$ancho=127;
			}
			$im    = imagecreate($ancho, $alto);
			$white = imagecolorallocate($im, 255, 255, 255);
			$black = imagecolorallocate($im, 0, 0, 0);
			$font_ancho   = imagefontwidth(5); // para calcular el grosor de la fuente
			$string_alto  = imagefontheight(5);
			$string_ancho = $font_ancho*strlen($titu);
			//imagefill($im, 0, 0, $white);      //Se crea una imagen con un unico color
			$x=floor(($ancho-$string_ancho)/2);
			$y=floor(($alto-$string_alto)/2);

			imagestring($im, 5,$x ,$y , $titu, $black); //El 5 viene a ser el tamaño de la letra 1-5
			imageline($im, $x, $y,$x+$string_ancho, $y, $black);
			imageline($im, $x, $y+$string_alto,$x+$string_ancho, $y+$string_alto, $black);
		}
		if(!$this->write) $path=null;
		switch ($formato){
			case 'jpg':
				$blanco = imagecolorallocate($im,255,255,255);
				imagefill($im, 0, 0, $blanco);
				imagejpeg($im,$path);
				break;
			case 'gif':
				imagegif($im,$path);
				break;
			case 'png':
				imagealphablending($im,false);
                imagesavealpha($im,true);
				imagepng($im,$path);
				break;
		}
		imagedestroy($im);
	}
*/
	// Fin de carga de foto



	//******************************************************************
	// Instalar
	//
	function instalar(){
		$this->datasis->creaentmenus( 'PERSOTR', 'profes', 'Profesiones',    'Profesiones' );
		$this->datasis->creaentmenus( 'PERSOTR', 'cargos', 'Cargos',         'Cargos' );
		$this->datasis->creaentmenus( 'PERSOTR', 'divisi', 'Divisiones',     'Divisiones' );
		$this->datasis->creaentmenus( 'PERSOTR', 'deptos', 'Departamentos',  'Departamentos' );
		$this->datasis->creaentmenus( 'PERSOTR', 'discap', 'Discapacidades', 'Discapacidades' );
		$this->datasis->creaentmenus( 'PERSOTR', 'titulo', 'Titulos',        'Titulos' );
		$this->datasis->creaentmenus( 'PERSOTR', 'educac', 'Educacion',      'Educacion' );
		$this->datasis->creaentmenus( 'PERSOTR', 'cdocum', 'Documentos',     'Documentos' );
		$this->datasis->creaentmenus( 'PERSOTR', 'grupsal', 'Grupos Salariales','Grupos Salariales' );

		$campos=$this->db->list_fields('pers');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE pers DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE pers ADD UNIQUE INDEX codigo (codigo)');
			$this->db->simple_query('ALTER TABLE pers ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!in_array('email',        $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN email         VARCHAR(100) NULL');
		if(!in_array('tipoe',        $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tipoe         VARCHAR(10)');
		if(!in_array('escritura',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN escritura     VARCHAR(25)');
		if(!in_array('rif',          $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN rif           VARCHAR(15)');
		if(!in_array('observa',      $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN observa       TEXT');
		if(!in_array('turno',        $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN turno         CHAR(2) NULL');
		if(!in_array('horame',       $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN horame        VARCHAR(10)');
		if(!in_array('horams',       $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN horams        VARCHAR(10)');
		if(!in_array('horate',       $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN horate        VARCHAR(10)');
		if(!in_array('horats',       $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN horats        VARCHAR(10)');
		if(!in_array('cuotafija',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN cuotafija     DECIMAL(12,2) NULL DEFAULT 0 AFTER vence');
		if(!in_array('modificado',   $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN modificado    TIMESTAMP     NULL DEFAULT CURRENT_TIMESTAMP');
		if(!in_array('mac',          $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN mac           VARCHAR(20)   NULL DEFAULT NULL');
		if(!in_array('uuid',         $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN uuid          VARCHAR(100)  NULL DEFAULT NULL');
		if(!in_array('evalua',       $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN evalua        VARCHAR(1)    NULL DEFAULT "N"');
		if(!in_array('titulo',       $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN titulo        VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('educacion',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN educacion     VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('discapacidad', $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN discapacidad  VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('estado',       $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN estado        VARCHAR(20)  NULL DEFAULT NULL');
		if(!in_array('municipio',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN municipio     VARCHAR(20)  NULL DEFAULT NULL');
		if(!in_array('parroquia',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN parroquia     VARCHAR(20)  NULL DEFAULT NULL');
		if(!in_array('cpostal',      $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN cpostal       VARCHAR(30)   NULL DEFAULT NULL');
		if(!in_array('hmotriz',      $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN hmotriz       VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('tsangre',      $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tsangre       VARCHAR(8)    NULL DEFAULT NULL');
		if(!in_array('alergias',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN alergias      TEXT          NULL DEFAULT NULL');
		if(!in_array('enfermedades', $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN enfermedades  TEXT          NULL DEFAULT NULL');
		if(!in_array('antefam',      $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN antefam       TEXT          NULL DEFAULT NULL');
		if(!in_array('tipofamil1',   $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tipofamil1    VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('tipofamil2',   $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tipofamil2    VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('tipofamil3',   $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tipofamil3    VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('tipofamil4',   $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tipofamil4    VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('tipofamil5',   $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tipofamil5    VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('cifamil1',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN cifamil1      VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('cifamil2',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN cifamil2      VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('cifamil3',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN cifamil3      VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('cifamil4',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN cifamil4      VARCHAR(50)   NULL DEFAULT NULL');
		if(!in_array('cifamil5',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN cifamil5      VARCHAR(50)   NULL DEFAULT NULL'); 
		if(!in_array('nombref1',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN nombref1      VARCHAR(200)  NULL DEFAULT NULL');
		if(!in_array('nombref2',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN nombref2      VARCHAR(200)  NULL DEFAULT NULL');
		if(!in_array('nombref3',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN nombref3      VARCHAR(200)  NULL DEFAULT NULL');
		if(!in_array('nombref4',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN nombref4      VARCHAR(200)  NULL DEFAULT NULL');
		if(!in_array('nombref5',     $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN nombref5      VARCHAR(200)  NULL DEFAULT NULL');
		if(!in_array('tlffamil1',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tlffamil1     VARCHAR(50)   NULL DEFAULT NULL');	
		if(!in_array('tlffamil2',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tlffamil2     VARCHAR(50)   NULL DEFAULT NULL');	
		if(!in_array('tlffamil3',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tlffamil3     VARCHAR(50)   NULL DEFAULT NULL');	
		if(!in_array('tlffamil4',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tlffamil4     VARCHAR(50)   NULL DEFAULT NULL');	
		if(!in_array('tlffamil5',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN tlffamil5     VARCHAR(50)   NULL DEFAULT NULL');	
		if(!in_array('evaluador',    $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN evaluador     VARCHAR(15)   NULL DEFAULT NULL');	
		if(!in_array('gsal',         $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN gsal          INT(11)       NULL DEFAULT NULL');	

		if(!in_array('moneda', $campos)){ 
			$this->db->query('ALTER TABLE pers ADD COLUMN moneda VARCHAR(3) NULL DEFAULT "VES"');
			$this->db->query('UPDATE pers SET moneda="VES" WHERE moneda IS NULL OR moneda=""');
		}

		$tablas = $this->db->list_tables();
		if(!in_array('tipot',$tablas))
			$this->db->query("CREATE TABLE tipot (codigo int(10) unsigned NOT NULL AUTO_INCREMENT,tipo varchar(50) DEFAULT NULL,PRIMARY KEY (codigo) ) ENGINE=MyISAM DEFAULT CHARSET=latin1");

		if(!in_array('posicion',$tablas))
			$this->db->simple_query("CREATE TABLE `posicion`(`codigo` varchar(10) NOT NULL,`posicion` varchar(30) DEFAULT NULL,PRIMARY KEY (`codigo`))");

		if(!in_array('tipoe',$tablas))
			$this->db->simple_query("CREATE TABLE tipoe (codigo varchar(10) NOT NULL DEFAULT '', tipo varchar(50) DEFAULT NULL, PRIMARY KEY (codigo))");

		if(!in_array('nedu',$tablas)){
			$this->db->simple_query("CREATE TABLE IF NOT EXISTS nedu (codigo varchar(4) NOT NULL, nivel varchar(40) DEFAULT NULL, PRIMARY KEY (`codigo`)) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC");
			$this->db->simple_query("INSERT INTO nedu (codigo, nivel) VALUES ('00', 'Sin Educacion Formal'),('01', 'Primaria'),('02', 'Secundaria'),('03', 'Tecnico'),	('04', 'T.S.U.'),('05', 'Universitario'),('06', 'Post Universitario'),('07', 'Doctor'),('08', 'Guru')");
		}

		if ( !$this->datasis->iscampo('prof','id') ) {
			$this->db->simple_query('ALTER TABLE prof DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE prof ADD UNIQUE INDEX codigo (codigo)');
			$this->db->simple_query('ALTER TABLE prof ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};

		if ( !$this->datasis->iscampo('carg','id') ) {
			$this->db->simple_query('ALTER TABLE carg DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE carg ADD UNIQUE INDEX cargo (cargo)');
			$this->db->simple_query('ALTER TABLE carg ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};

		if ( !$this->datasis->iscampo('depa','id') ) {
			$this->db->simple_query('ALTER TABLE depa DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE depa ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id) ');
			$this->db->simple_query('ALTER TABLE depa ADD UNIQUE INDEX dividepa (division, departa)');
		};

		if ( !$this->datasis->iscampo('divi','id') ) {
			$this->db->simple_query('ALTER TABLE divi DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE divi ADD UNIQUE INDEX division (division)');
			$this->db->simple_query('ALTER TABLE divi ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};


		if (!$this->db->table_exists('prevaca')) {
			$mSQL='
				CREATE TABLE prevaca (
					id        INT(15)      UNSIGNED NOT NULL AUTO_INCREMENT,
					codigo    VARCHAR(15)  NULL DEFAULT NULL,
					periodo   INT(11)      NULL DEFAULT NULL,
					fecha     DATE         NULL DEFAULT NULL,
					inicio    DATE         NULL DEFAULT NULL,
					final     DATE         NULL DEFAULT NULL,
					dias      INT(11)      NULL DEFAULT NULL,
					descanso  INT(11)      NULL DEFAULT NULL,
					feriados  INT(11)      NULL DEFAULT NULL,
					incorpora DATE         NULL DEFAULT NULL,
					observa   VARCHAR(100) NULL DEFAULT NULL,
					usuario   VARCHAR(12)  NULL DEFAULT NULL,
					estampa   DATE         NULL DEFAULT NULL,
					hora      VARCHAR(8)   NULL DEFAULT NULL,
					PRIMARY KEY (id),
					UNIQUE INDEX ordi (codigo, inicio)
				)
				ENGINE=MyISAM';
			$this->db->query($mSQL);
		}
		$campos = $this->db->list_fields('prevaca');
		if(!in_array('incorpora', $campos)) $this->db->query('ALTER TABLE prevaca ADD COLUMN incorpora DATE  NULL DEFAULT NULL AFTER feriados');
		if(!in_array('periodo',   $campos)) $this->db->query('ALTER TABLE prevaca ADD COLUMN periodo INT(11) NULL DEFAULT NULL AFTER codigo');

		if (!$this->db->table_exists('preposo')) {
			$mSQL='
				CREATE TABLE preposo (
					codigo   varchar(15) NOT NULL,
					fecha    date        NOT NULL,
					inicio   date        NOT NULL,
					final    date        NOT NULL,
					observa  text,
					estampa  date        DEFAULT NULL,
					usuario  varchar(12) DEFAULT NULL,
					hora     varchar(8)  DEFAULT NULL,
					id       int(11)     NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					KEY codigo (codigo)
				)
				ENGINE=MyISAM';
			$this->db->simple_query($mSQL);
		}
		$campos=$this->db->list_fields('preposo');
		if(!in_array('descontar', $campos)) $this->db->query("ALTER TABLE preposo ADD COLUMN descontar CHAR(1) DEFAULT 'S'");


		if (!$this->db->table_exists('pbono')) {
			$mSQL="
				CREATE TABLE pbono (
					codigo   VARCHAR(15)   NULL DEFAULT NULL COMMENT 'Codigo del Empleado',
					mes      INT(11)       NULL DEFAULT NULL COMMENT 'Mes que corresponde',
					bono     DECIMAL(18,2) NULL DEFAULT NULL COMMENT 'Bono 100%',
					evalua   DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Evaluacion',
					ajustado DECIMAL(18,2) NULL DEFAULT NULL COMMENT 'Bono ajustado',
					estampa  DATE          NULL DEFAULT NULL,
					usuario  VARCHAR(12)   NULL DEFAULT NULL,
					id       INT(11)   NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					UNIQUE INDEX codigomes (codigo, mes)
				)
				COMMENT='Bonos '
				ENGINE=MyISAM";
				
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('depa');
		if(!in_array('bono', $campos)) $this->db->query('ALTER TABLE depa ADD COLUMN bono DECIMAL(18,2) NULL DEFAULT NULL COMMENT "Bonos para calculo" AFTER enlace');

		$campos=$this->db->list_fields('carg');
		if(!in_array('bono', $campos)) $this->db->query('ALTER TABLE carg ADD COLUMN bono DECIMAL(18,2) NULL DEFAULT NULL COMMENT "Bonos para calculo" AFTER sueldo');

		if (!$this->db->table_exists('peval')) {
			$mSQL="
				CREATE TABLE peval (
					desde  DECIMAL(10,2) NULL DEFAULT NULL,
					hasta  DECIMAL(10,2) NULL DEFAULT NULL,
					aplica DECIMAL(10,2) NULL DEFAULT NULL,
					id     INT(11)   NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id)
				)
				COMMENT='Rango de porcentajes de evaluacion'
				ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('hijos')) {
			$mSQL="
			CREATE TABLE hijos (
				id         INT(11) NOT  NULL AUTO_INCREMENT,
				codigo     VARCHAR(50)  NULL DEFAULT NULL,
				cedula     VARCHAR(50)  NULL DEFAULT NULL,
				nombre     VARCHAR(150) NULL DEFAULT NULL,
				nacim      DATE         NULL DEFAULT NULL,
				parestesco VARCHAR(50)  NULL DEFAULT NULL,
				sexo       CHAR(1)      NULL DEFAULT NULL,
				usuario    VARCHAR(12)  NULL DEFAULT NULL,
				hora       VARCHAR(8)   NULL DEFAULT NULL,
				estampa    DATE         NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)
			COMMENT='Hijos del personal trabajador'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		$campos2=$this->db->list_fields('hijos');
		if(!in_array('parentesco',$campos2)) $this->db->query('ALTER TABLE hijos  ADD COLUMN parentesco VARCHAR(50) NULL DEFAULT NULL');
		if(!in_array('sexo',      $campos2)) $this->db->query('ALTER TABLE hijos  ADD COLUMN sexo       CHAR(1)     NULL DEFAULT NULL');
		

		if (!$this->db->table_exists('disca')) {
			$mSQL="
			CREATE TABLE disca (
				id      INT(11)  NOT NULL AUTO_INCREMENT,
				descrip VARCHAR(200) NULL DEFAULT NULL,
				PRIMARY KEY (id)			
			)
			ENGINE=MyISAM ";
			$this->db->query($mSQL);

			$mSQL="INSERT INTO disca (descrip) VALUES
			('Visual'),('Auditiva'),('Motriz'),('Psicologica');";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('educa')) {
			$mSQL="
			CREATE TABLE educa (
				id      INT(11)  NOT NULL AUTO_INCREMENT,
				descrip VARCHAR(200) NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)ENGINE=MyISAM ";
			$this->db->query($mSQL);

			$mSQL="INSERT INTO educa (descrip) VALUES
			('Primaria'),('Diversificada'),	('Universitario'), ('Doctorado');";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('titulo')) {
			$mSQL="
			CREATE TABLE titulo (
				id      INT(11) NOT NULL AUTO_INCREMENT,
				descrip VARCHAR(200) NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)ENGINE=MyISAM";
			$this->db->query($mSQL);

			$mSQL = "INSERT INTO titulo (descrip) VALUES
			('Bachiller'), ('Tecnico medio'), ('Ingeniero'), ('Medico');";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('cdoc')){
			$mSQL="
			CREATE TABLE cdoc (
				id      INT(11) NOT NULL AUTO_INCREMENT,
				descrip VARCHAR(200) NULL DEFAULT NULL,
				status  VARCHAR(1) NULL DEFAULT 'A',
			PRIMARY KEY (id)			
			) ENGINE=MyISAM ";
			$this->db->query($mSQL);

			$mSQL="INSERT INTO cdoc ( descrip) VALUES
			('Curriculum Vitae'),('Cedula de identidad'),('Contancia de RIF'),('Partida de Nacimiento'),
			('Titulo'),('Constancia de trabajos anteriores'),('Constancia de cursos realizados'),
			('Certificado de salud'),('Certificado vehicular'),('Copia de la licencia')";
			$this->db->query($mSQL);
		}
		
		if(!$this->db->table_exists('itcdoc')){
			$mSQL="
			CREATE TABLE itcdoc (
				documento  INT(11) NOT NULL,
				codigo     VARCHAR(50) NULL DEFAULT NULL,
				entregado  VARCHAR(1) NULL DEFAULT NULL,
				id         INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX doccod (documento, codigo)
			) ENGINE=MyISAM ";
			$this->db->simple_query($mSQL);
		}
		
		if (!$this->db->table_exists('gsal')) {
			$mSQL="
			CREATE TABLE gsal (
				descrip  VARCHAR(50)   DEFAULT NULL,
				asigna   DECIMAL(13,2) DEFAULT NULL,
				id       INT(11)       NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id))
			ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}
		//$campos=this->db->list_fields('gsal');
		//if(!in_array('<#campo#>',$campos)){ }


	}
}
