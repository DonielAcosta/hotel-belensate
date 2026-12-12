<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
include('common.php');
class gser extends Controller {

	var $mModulo = 'GSER';
	var $titp    = 'Gastos y Egresos';
	var $tits    = 'Gastos y Egresos';
	var $url     = 'finanzas/gser/';
	var $genesal = true;
	var $solo    = false;

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->mcred = '_CR';
		$this->load->library('pi18n');
		$this->datasis->modulo_nombre( 'GSER', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 990, 700, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//   Layout en la Ventana
	//
	function jqdatag(){
		$grid = $this->defgrid();
		//$grid->setHeight('$(".centro-centro").height()-100');
		//$grid->setHeight('235');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		//$grid->setHeight('170');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		$WpAdic = "
		<tr><td><div class=\"anexos\"><table id=\"bpos1\"></table></div><div id='pbpos1'></div></td></tr>\n
		<tr><td><div class=\"anexos\">
			<table cellpadding='0' cellspacing='0' style='width:95%;' align='center'>
				<tr>
					<td style='vertical-align:center;border:1px solid #AFAFAF;' rowspan='2'><div class='botones'>".img(array('src' =>'assets/default/images/print.png', 'height'=>28, 'alt'=>'Imprimir','title'=>'Imprimir', 'border'=>'0', 'onclick'=>'allprint();'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;' href='#' id='imprimir'>Egreso</a></div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;text-align:center;' href='#' id='princheque'>Cheque</a></div></td>
				</tr><tr>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;' href='#' id='reteprint'>R.I.V.A.</a></div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;' href='#' id='reteislrprint'>R.I.S.L.R.</a></div></td>
				</tr>
			</table>";

		if($this->db->table_exists('fcorreo')){
			$cc = $this->datasis->dameval("SELECT COUNT(*) AS v FROM fcorreo WHERE nombre IN ('RIVA','RISLR') AND mensaje IS NOT NULL AND mensaje<>''");
			$cc = intval($cc);
			if($cc>0){
				$WpAdic .= "<table cellpadding='0' cellspacing='0' style='width:95%;' align='center'>
					<tr>
						<td style='vertical-align:center;border:1px solid #AFAFAF;' rowspan='2'><div class='botones'>".img(array('src' =>'images/e_mail.png', 'width'=>26, 'height'=>24, 'alt'=>'Enviar por correo','title'=>'Imprimir', 'border'=>'0', 'onclick'=>'allprint();'))."</div></td>
						<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;background:#759AE6;' href='#' id='retemail'>R.I.V.A.</a></div></td>
						<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;background:#759AE6;' href='#' id='islrmail'>R.I.S.L.R.</a></div></td>
					</tr>
				</table>";
			}
		}


		$WpAdic.= "</div>
		</td></tr>\n";

		$grid->setWpAdicional($WpAdic);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'creamga', 'img'=>'images/agrega4.png', 'alt' => 'Crear concepto de gasto', 'label'=>'Crear concepto de gasto', 'tema'=>'proteo' ));
		$grid->wbotonadd(array('id'=>'creaprv', 'img'=>'images/agrega4.png', 'alt' => 'Crear proveedor',         'label'=>'Crear Proveedor',         'tema'=>'proteo'   ));
		$grid->wbotonadd(array('id'=>'creauso', 'img'=>'images/agrega4.png', 'alt' => 'Crear Cargos',            'label'=>'Crear Cargos',            'tema'=>'proteo'   ));
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fgasto', 'title'=>'Agregar/Editar Gasto/Egreso'),
			array('id'=>'fshow' , 'title'=>'Mostrar registro'),
			array('id'=>'fimpri', 'title'=>'Imprimir Gasto/Egreso'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro'),
			array('id'=>'fusol',  'title'=>'Cargos'),
			array('id'=>'fsprv',  'title'=>'Agregar Proveedor')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']    = $WestPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('GSER', 'JQ');
		$param['otros']        = $this->datasis->otros('GSER', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
		$param['temas']        = array('proteo','darkness','anexos');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;

		//$param['funciones']    = $funciones;

		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	//Funciones de los Botones
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function tconsulta(transac){
			if (transac)	{
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};';

		$bodyscript .= '
		function gseradd(){
			$.post("'.site_url('finanzas/gser/solo/create').'",
			function(data){
				$("#fgasto").html(data);
				$("#fgasto").dialog({height: 590, width: 880, title: "Agregar Gasto/Egreso"});
				$("#fgasto" ).dialog( "open" );
			})
		};';

		$bodyscript .= '
		function gseredit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.cajachi!="S"){
					$.post("'.site_url('finanzas/gser/solo/modify').'/"+id, function(data){
						$("#fgasto").html(data);
						$("#fgasto").dialog({height: 570, width: 880, title: "Agregar Egreso"});
						$("#fgasto").dialog( "open" );
					});
				}else{
					$.prompt("<h1>No puede modificar un gasto de caja chica o gasto agrupado</h1>");
				}
			}else{ $.prompt("<h1>Por favor Seleccione un Gasto</h1>");}
		};';

		$bodyscript .= '
		function gsershow(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				$.post("'.site_url($this->url.'solo/show').'/"+id,
					function(data){
						$("#fshow").html(data);
						$("#fshow").dialog( "open" );
					});
			} else {
				$.prompt("<h1>Por favor Seleccione un gasto</h1>");
			}
		};';

		$bodyscript .= '
		function gserdel(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm("Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, 
					function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Gasto eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise("Registro no se puede eliminado");
							}
						}catch(e){
							apprise(data);
						}
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function allprint(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				fullprint(id);
			}else{ $.prompt("<h1>Por favor Seleccione un Egreso</h1>");}
		};';

		$canatxt=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre=\'GSER\'   AND LENGTH(txt)>0'));
		$tfirma1=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre=\'RIVA\'   AND proteo LIKE \'%$sfirma%\''));
		$tfirma2=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre=\'GSERRT\' AND proteo LIKE \'%$sfirma%\''));
		$bodyscript .='
		function fullprint(id){
			var imprimeex = {
				state0: {
					html : "<h1>Imprimir Documentos</h1>Seleccion el documento que desea imprimir.<br/><br/>",
					buttons: {"Gasto":1,';
					if($canatxt>0){
						$bodyscript .= '"G.TXT":4,';
					}
					$bodyscript .= ' "Ret. IVA":2, "Ret. ISLR":3},
					focus: 0,
					submit: function(e,v,m,f){
						e.preventDefault();
						if(v==1){
							'.$this->datasis->jwinopen(site_url('formatos/ver/GSER').'/\'+id+\'/id\'').';
						}else if(v==2){';
							if($tfirma1>0)
								$bodyscript .= '$.prompt.goToState("state1");';
							else
								$bodyscript .= 'window.open(\''.site_url($this->url.'printrete').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');';
							$bodyscript .= '}else if(v==3){';
							if($tfirma2>0)
								$bodyscript .= '$.prompt.goToState("state2");';
							else
								$bodyscript .= 'window.open(\''.site_url('formatos/ver/GSERRT/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');';
							$bodyscript .= '
						}else if(v==4){
							window.open(\''.site_url('formatos/descargartxt/GSER/').'/\'+id, \'_blank\', \'width=10,height=10,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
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
							window.open(\''.site_url('formatos/ver/GSERRT/').'/\'+id+\'/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v==1){
							window.open(\''.site_url('formatos/ver/GSERRT/').'/\'+id+\'/N\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else{
							$.prompt.goToState("state0");
						}
					}
				}
			};
			$.prompt(imprimeex);
		}';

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
		$("#princheque").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url($this->url.'impcheque').'/\'+id, \'_blank\', \'width=300,height=400,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-200), screeny=((screen.availWidth/2)-150)\');
			} else { $.prompt("<h1>Por favor Seleccione un Egreso</h1>");}
		});';

		//Agrgaga mgas
		$bodyscript .= '
		$("#creamga").click(function(){
			$.post("'.site_url('finanzas/mgas/dataedit/create').'",
			function(data){
				$("#fsprv").html(data);
				$("#fsprv").dialog({height: 400, width: 700, title: "Agregar Gasto"});
				$("#fsprv").dialog( "open" );
			});
		});';

		// Agregar Proveedor
		$bodyscript .= '
		$("#creaprv").click(
			function(){
			$.post("'.site_url('compras/sprv/dataedit/create').'",
			function(data){
				$("#fsprv").html(data);
				$("#fsprv").dialog({height: 400, width: 720, title: "Agregar Proveedor"});
				$("#fsprv").dialog( "open" );
			})
		});';

		// Agregar Cargo
		$bodyscript .= '
		$("#creauso").click(function(){
			$.post("'.site_url('inventario/usol/usolform').'",
			function(data){
				$("#fusol").html(data);
				$("#fusol").dialog({height: 450, width: 510, title: "Cargos"});
				$("#fusol").dialog( "open" );
			});
		});';

		$bodyscript .= '
		$("#agregar").click( function(){
			window.open(\''.site_url('finanzas/gser/dataedit/create').'\', \'_blank\', \'width=900,height=700,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-350)\');
		});';

		$bodyscript .= '
		$("#modifica").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url('finanzas/gser/dataedit/modify').'/\'+id, \'_blank\', \'width=900,height=700,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-350)\');
			} else { $.prompt("<h1>Por favor Seleccione un Gasto</h1>");}
		});';


		$bodyscript.= '
		$("#imprimir").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url('formatos/ver/GSER/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
			} else { $.prompt("<h1>Por favor Seleccione una gasto</h1>");}
		});';

		// IMPRIME LA RETENCION DE IVA
		$bodyscript .= '
		$("#reteprint").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(Number(ret.reteiva) > 0){
					reteiva(id,"N");
				}else{
					$.prompt("<h1>El gasto seleccionado no tiene retenci&oacute;n de iva</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un gasto</h1>");
			}
		});';


		//Imprimir retencion
		$bodyscript .= '
		function reteiva( id, correo ){';
			if($tfirma1>0){
				$bodyscript .= '
				btns={ "Con firma": "S","Sin firma":"N"};
				$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
					buttons: btns,
					submit: function(e,v,m,f){
						if(v=="S"){
							if (correo == "S"){
								$.post(\''.site_url($this->url.'printrete').'/\'+id+\'/S/N/\'+correo,
									function( adjunto ){
										retecorreo( adjunto, id );
									});
							}else{
								window.open(\''.site_url($this->url.'printrete').'/\'+id+\'/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
							}
						}else{
							if (correo == "S"){
								$.post(\''.site_url($this->url.'printrete').'/\'+id+\'/N/N/\'+correo,
									function( adjunto ){
										retecorreo( adjunto, id );
									});
							}else{
								window.open(\''.site_url($this->url.'printrete').'/\'+id+\'/N/\'+correo, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
							}
						}
					}
				});';
			}else{
				$bodyscript .= '
					if (correo == "S"){
						$.post(\''.site_url($this->url.'printrete').'/\'+id+\'/N/N/\'+correo,
							function( adjunto ){
								retecorreo( adjunto, id );
							});
					}else{
						window.open(\''.site_url($this->url.'printrete').'/\'+id+\'/N/\'+correo, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');

					}';

			}
			$bodyscript .= '
		};';


		$bodyscript .= '
		function retecorreo( adjunto, id ){
			$.post("'.site_url('finanzas/gser/notifica').'",
				{ reg : id, forma : "RIVA", "adjunto": adjunto }).done(
				function(data){
					alert("Retencion enviada");
				});
		};
		';

		$bodyscript .= '
		$("#retemail").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(Number(ret.reteiva) > 0){
					reteiva(id,"S");
				}else{
					$.prompt("<h1>El gasto seleccionado no tiene retenci&oacute;n de iva</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un gasto</h1>");
			}
		});';



		//Imprime retencion islr
		$bodyscript .= '
		$("#reteislrprint").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(Number(ret.reten) > 0){
					reteislrp(id, "N")
				}else{
					$.prompt("<h1>El gasto seleccionado no tiene retenci&oacute;n ISLR</h1>");
				}
			} else { $.prompt("<h1>Por favor Seleccione un gasto</h1>");}
		});';

		//Imprime retencion islr
		$bodyscript .= '
		function reteislrp(id, correo){';
				if($tfirma2 > 0){
					$bodyscript .= '
					btns = { "Con firma": "S","Sin firma":"N"};
					$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
						buttons: btns,
						submit: function(e,v,m,f){
							if(v=="S"){
								if ( correo=="S"){
									$.post(\''.site_url('formatos/archivo/GSERRT').'/\'+id+\'/S\',
										function( adjunto ){
											$.post("'.site_url('finanzas/gser/notifica').'",
											{ reg : id, forma : "RISLR", "adjunto": adjunto }).done(
											function(data){
												alert("Retencion enviada");
											});
									});
								}else{
									window.open(\''.site_url('formatos/ver/GSERRT/').'/\'+id+\'/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}
							}else{
								if ( correo=="S"){
									$.post(\''.site_url('formatos/archivo/GSERRT').'/\'+id+\'/N\',
										function( adjunto ){
											$.post("'.site_url('finanzas/gser/notifica').'",
											{ reg : id, forma : "RISLR", "adjunto": adjunto }).done(
											function(data){
												alert("Retencion enviada");
											});
									});
								}else{
									window.open(\''.site_url('formatos/ver/GSERRT/').'/\'+id+\'/N\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}
							}
						}
					});';
				} else {
					$bodyscript .= '
					if ( correo=="S"){
						$.post(\''.site_url('formatos/archivo/GSERRT').'/\'+id,
							function( adjunto ){
								$.post("'.site_url('finanzas/gser/notifica').'",
								{ reg : id, forma : "RISLR", "adjunto": adjunto }).done(
								function(data){
									alert("Retencion enviada");
								});
						});
					}else{
						window.open(\''.site_url('formatos/ver/GSERRT/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
					}
				';
				}
				$bodyscript .= '
		};';


		$bodyscript .= '
		$("#islrmail").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(Number(ret.reten) > 0){
					reteislrp(id,"S")
				}else{
					$.prompt("<h1>El gasto seleccionado no tiene retenci&oacute;n ISLR</h1>");
				}
			} else { $.prompt("<h1>Por favor Seleccione un gasto</h1>");}
		});';


		$bodyscript .= '
		$("#agregar").click( function(){
			window.open(\''.site_url('finanzas/gser/dataedit/create').'\', \'_blank\', \'width=900,height=700,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-350)\');
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 500, width: 900, modal: true,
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
			$("#fgasto").dialog({
				autoOpen: false, height:500, width: 900, modal: true, closeOnEscape: false,
				buttons: {
					"Guardar": function(){
						$("div[aria-describedby=\'fgasto\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
						var bValid = true;
						var murl = $("#df1").attr("action");
						allFields.removeClass( "ui-state-error" );
						$.ajax({
							type: "POST", dataType: "html", async: false,
							url: murl,
							data: $("#df1").serialize(),
							error: function (xhr, ajaxOptions, thrownError) {
								$("div[aria-describedby=\'fgasto\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
							},
							success: function(r,s,x){
								$("div[aria-describedby=\'fgasto\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
								try{
									var json = JSON.parse(r);
									if (json.status == "A"){
										$("#fgasto").dialog( "close" );
										grid.trigger("reloadGrid");
										fullprint(json.pk.id);
										return true;
									}else{
										alert(json.mensaje);
									}
								}catch(e){
									$("#fgasto").html(r);
								}
							}
						});
					},
					Cancelar: function(){
						$(this).dialog("close");
						$("#fgasto").html("");
					}
				},
				close: function(){
					$("div[aria-describedby=\'fgasto\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
					allFields.val("").removeClass( "ui-state-error" );
					$("#fgasto").html("");
				},
				open: function(e,u){
					$("div[aria-describedby=\'fgasto\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
				}
			});';

		$bodyscript .= '
		function impgser(id){
			'.$this->datasis->jwinopen(site_url('formatos/ver/GSER').'/\'+id+\'/id\'').';
		}';

		$bodyscript .= '
			$("#fusol").dialog({
				autoOpen: false, height: 450, width: 900, modal: true, closeOnEscape: false,
				buttons: {
					"Cerrar": function() {
						$(this).dialog( "close" );
						$("#fusol").html("");
					}
				},
				close: function() {
					allFields.val("").removeClass( "ui-state-error" );
					$("#fusol").html("");
				}
			});';

		$bodyscript .= '
			$("#fsprv").dialog({
				autoOpen: false, height: 450, width: 900, modal: true, closeOnEscape: false,
				buttons: {
					"Guardar": function() {
						var bValid = true;
						var murl = $("#df1").attr("action");
						allFields.removeClass( "ui-state-error" );
						if ( bValid ) {
							$.ajax({
								type: "POST", dataType: "html", async: false,
								url: murl,
								data: $("#df1").serialize(),
								success: function(r,s,x){
									try{
										var json = JSON.parse(r);
										if (json.status == "A"){
											$("#fsprv").dialog( "close" );
											grid.trigger("reloadGrid");
											return true;
										}else{
											apprise(json.mensaje);
										}
									}catch(e){
										$("#fsprv").html(r);
									}
								}
							});
						}
					},
					Cancelar: function() {
						$(this).dialog( "close" );
						$("#fsprv").html("");
					}
				},
				close: function() {
					allFields.val("").removeClass( "ui-state-error" );
					$("#fsprv").html("");
				}
			});';

		$bodyscript .= '
			$("#fimpri").dialog({
				autoOpen: false, height: 590, width: 950, modal: true,
				buttons: {
					"R. IVA": function() {


					},
					"R. ISLR": function() {


					},
					"Cancelar": function() {
						$(this).dialog( "close" );
						$("#fimpri").html("");
					}
				},
				close: function() {
					allFields.val("").removeClass( "ui-state-error" );
					$("#fimpri").html("");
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

		$bodyscript .= '
		function impislr(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){';
				if($tfirma2 > 0){
					$bodyscript .= '
					btns = { "Con firma": "S","Sin firma":"N"};
					$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
						buttons: btns,
						submit: function(e,v,m,f){
							if(v=="S"){
								window.open(\''.site_url('formatos/ver/GSERRT/').'/\'+id+\'/S/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
							}else{
								window.open(\''.site_url('formatos/ver/GSERRT/').'/\'+id+\'/N/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
							}
						}
					});';
				} else {
					$bodyscript .= 'window.open(\''.site_url('formatos/ver/GSERRT/').'/\'+id+\'/N/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');';
				}
				$bodyscript .= '
				}
		};';


		$bodyscript .= '
		function teriva(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){';
			if($tfirma1>0){
				$bodyscript .= '
				btns={ "Con firma": "S","Sin firma":"N"};
				$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
					buttons: btns,
					submit: function(e,v,m,f){
						if(v=="S"){
							window.open(\''.site_url($this->url.'printrete').'/\'+id+\'/S/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else{
							window.open(\''.site_url($this->url.'printrete').'/\'+id+\'/N/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}
					}
				});';
			}else{
				$bodyscript .= 'window.open(\''.site_url($this->url.'printrete').'/\'+id+\'/N/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');';
			}
			$bodyscript .= '
		}};';

		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('moneda');
		$grid->label('Mon');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 30,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));

		$grid->addField('tipo_doc');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 30,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 10 }',
			'formoptions'   => '{ label:"Nro. de Factura" }'
		));

		$grid->addField('serie');
		$grid->label('Serie');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 140,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:20, maxlength: 40 }',
			'formoptions'   => '{ label:"Nro. de Factura" }'
		));

		$grid->addField('proveed');
		$grid->label('Prov.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre del Proveedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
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

		$grid->addField('totpre');
		$grid->label('Base');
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

		$grid->addField('totiva');
		$grid->label('IVA');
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

		$grid->addField('totbruto');
		$grid->label('Importe');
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

		$grid->addField('reten');
		$grid->label('R.ISLR');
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
		$grid->label('R.IVA');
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

		$grid->addField('igtf');
		$grid->label('IGTF');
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

/*
		$grid->addField('totneto');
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

		$grid->addField('reduiva');
		$grid->label('Reb. IVA G.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('rebamonto');
		$grid->label('R.Monto IVA G.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('tipo1');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));

		$grid->addField('codb1');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));


		$grid->addField('cheque1');
		$grid->label('N.Cheque');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('comprob1');
		$grid->label('Comprobante');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 6 }',
		));
*/
		$grid->addField('credito');
		$grid->label('Cr&eacute;dito');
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


		$grid->addField('orden');
		$grid->label('Orden');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('cnd');
		$grid->label('Iva deducible');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'center'",
			'edittype'      => "'checkbox'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ value:"S:N" }',
			//'hidden'        => 'true'
		));
/*
		$grid->addField('anticipo');
		$grid->label('Anticipo');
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
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));
*/

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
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
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('transac');
		$grid->label('Transaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
			'formatter'     => 'ltransac'
		));
/*
		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('preten');
		$grid->label('% Retenci&oacute;n');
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


		$grid->addField('creten');
		$grid->label('Cod.Retenci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 4 }',
		));
*/

		$grid->addField('breten');
		$grid->label('Base.Retenci&oacute;n');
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
		$grid->label('N.Fiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
			'formoptions'   => '{ label:"Nro Fiscal" }'
		));

		$grid->addField('cajachi');
		$grid->label('C.Chica');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));
/*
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
		$grid->label('Tasa G.');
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
		$grid->label('Tasa R.');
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
		$grid->label('Tasa A.');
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

		$mSQL = "SELECT COUNT(*) FROM banc WHERE activo='S' AND tbanco='FO' ORDER BY codbanc ";
		if ( $this->datasis->dameval($mSQL) > 0 ){
			$mSQL = "SELECT codbanc, concat( codbanc, ' ',TRIM(banco)) nombre FROM banc WHERE activo='S' AND tbanco='FO' ORDER BY codbanc ";
			$afondo  = $this->datasis->llenajqselect($mSQL, true );
			$grid->addField('fondo');
			$grid->label('Fondo');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 50,
				'edittype'      => "'select'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{ value: '.$afondo.',  style:"width:200px"}',
				'stype'         => "'text'",
			));
		}


			$mSQL = 'SELECT proveed AS fp,TRIM(CONCAT_WS("-",proveed,nombre)) AS label FROM sprv WHERE fp="S" ORDER BY proveed';
			$afp  = $this->datasis->llenajqselect($mSQL, true );
			$grid->addField('fp');
			$grid->label('FP');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 100,
				'edittype'      => "'select'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{ value: '.$afp.',  style:"width:200px"}',
				'stype'         => "'text'",
			));


		/*	$grid->addField('fp');
			$grid->label('FP');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 100,
				'edittype'      => "'select'",
				'editrules'     => '{ required:false}',
			
			));*/
		

/*
		$grid->addField('modificado');
		$grid->label('Modificado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('retesimple');
		$grid->label('Rete.Simple');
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

		$grid->addField('negreso');
		$grid->label('N.Egreso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('ncausado');
		$grid->label('N.Causado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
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
		$grid->setHeight('240');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			},afterInsertRow:
			function( rid, aData, rowe){
				if(aData.tipo_doc == "XX"){
					$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#C90623" });
				}else if(aData.cajachi == "S"){
					$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#000000", background:"#E4E4E4" });
				} 
				if(aData.moneda == "USD"){
					$(this).jqGrid( "setCell", rid, "moneda","", { background:"#16F416" });
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 400, height:250, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 400, height:250, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('GSER','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('GSER','GSERMOD%' ) || $this->datasis->sidapuede('GSER','MODIFICA%' ));
		$grid->setDelete( $this->datasis->sidapuede('GSER','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('GSER','BUSQUEDA%'));

		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: gseradd, editfunc: gseredit, viewfunc: gsershow, delfunc: gserdel');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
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
		$mWHERE = $grid->geneTopWhere('gser');

		$response   = $grid->getData('gser', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;

		if($id>0){
			if(isset($data['oper'])) unset($data['oper']);
			if(isset($data['id']))   unset($data['id']);

			if($oper == 'add'){
				echo 'Deshabilitado.';
				return false;
			}elseif($oper == 'edit'){
				if(!$this->datasis->sidapuede('GSER','INCLUIR%')){
					echo 'No tiene acceso a modificar';
					return false;
				}

				$posibles=array('nfiscal','serie','fondo','cnd','fp');
				foreach($data as $ind=>$val){
					if(!in_array($ind,$posibles)){
						echo 'Campo no permitido ('.$ind.')';
						return false;
					}else{
						$data[$ind]=trim($data[$ind]);
					}
				}

				$dbid = $this->db->escape($id);

				$row = $this->datasis->damerow("SELECT fecha,tipo_doc, TRIM(numero) AS numero, proveed, transac, cajachi, fondo, totbruto,cnd FROM gser WHERE id=${dbid}");
				if(!empty($row)){

					$data['numero'] = substr($data['serie'],-8);
					$transac = $row['transac'];
					if($row['cajachi']=='S'){
						echo 'No se puede modificar un gasto de caja chica o gasto agrupado';
						return false;
					}

					if($row['tipo_doc'] == 'GA'){
						if(isset($data['serie']))   unset($data['serie']);
						if(isset($data['nfiscal'])) unset($data['nfiscal']);
						if(isset($data['numero']))  unset($data['numero']);
						
					} else {
						if($row['tipo_doc'] != 'FC'){
							echo 'Solo se le pueden cambiar los valores a las facturas';
							return false;
						}
					}


					if($row['tipo_doc'] != 'GA'){
						if($data['numero'] !== $row['numero']){
							//Chequea si puede cambiar los valores
							$this->db->from('gser');
							$this->db->where('id <>',   $id);
							$this->db->where('fecha',   $row['fecha']);
							$this->db->where('tipo_doc',$row['tipo_doc']);
							$this->db->where('numero',  $data['numero']);
							$this->db->where('proveed', $row['proveed']);
							$cana = $this->db->count_all_results();
							if(!empty($cana)){
								echo 'Ya existe un registro con el mismo numero.';
								return false;
							}
						}
					}

					//Reversa el fondo si lo hay
					if(isset($data['fondo'])){
						$fondo = $row['fondo'];
						if ( $row['fondo'] <> $data['fondo'] ){
							// Elimina el movimiento en banco
							$mSQL = "SELECT b.id FROM gser a JOIN bmov b ON a.transac = b.transac AND b.codbanc=a.fondo WHERE a.id=${id} ";
							$hay = $this->datasis->dameval($mSQL);
							$this->datasis->reverbmov($hay);
							// Elimina el cargo en cxp
							$mSQL = "DELETE FROM sprm WHERE transac='".$row['transac']."' AND cod_prv='".$row['fondo']."'";
							$this->db->query($mSQL);
							$mSQL = "DELETE FROM bmov WHERE transac='".$row['transac']."' AND codbanc='".$row['fondo']."'";
							$this->db->query($mSQL);
						}
					}

					//Cambia el gasto
					$this->db->where('id'   ,$id);
					$this->db->update('gser',$data);

					//Cambia el detalle
					if($row['tipo_doc'] != 'GA'){
						$this->db->where('idgser' ,$id);
						$this->db->update('gitser',array('numero'=>$data['numero']));

						if($data['numero'] !== $row['numero']){
							//Cambia la retencion ISLR
							$this->db->where('idd'     ,$id);
							$this->db->where('origen'  ,'GSER');
							$this->db->update('gereten',array('numero'=>$data['numero']));
	
							//Cambia las aplicaciones
							$this->db->where('numero'  ,$row['numero']);
							$this->db->where('tipo_doc',$row['tipo_doc']);
							$this->db->where('cod_prv' ,$row['proveed']);
							$this->db->update('itppro' ,array('numero'=>$data['numero']));
						}
						//Cambia la retencion de IVA
						$this->db->where('transac',$transac);
						$this->db->update('riva'  ,array('numero'=>$data['numero'],'nfiscal'=>$data['nfiscal']));

						//Cambia la CxC
						$this->db->where('transac' ,$transac);
						$this->db->where('tipo_doc',$row['tipo_doc']);
						$this->db->where('fecha'   ,$row['fecha']);
						$this->db->where('cod_prv' ,$row['proveed']);
						$this->db->update('sprm'   ,array('numero'=>$data['numero'],'nfiscal'=>$data['nfiscal']));
					
						if(isset($data['fondo'])){
							$mSQL = "
							INSERT IGNORE INTO sprm (cod_prv, nombre, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, transac, estampa, hora, usuario, reteiva, reten, montasa, monredu, monadic, tasa, reducida, sobretasa, exento)
							SELECT a.fondo proveed, b.banco nombre, 'NC' tipo_doc, a.numero, a.fecha, a.totbruto monto, 0 impuesto, 0 abonos, a.vence, a.transac, a.estampa, a.hora, a.usuario, 0 reteiva, 0 reten, 0 montasa, 0 monredu, 0 monadic, 0 tasa, 0 reducida, 0 sobretasa, 0 exento
							FROM gser a JOIN banc b ON a.fondo=b.codbanc
							WHERE a.id=${id} ";
							$this->db->query($mSQL);
	
							$num = $this->datasis->banprox($row['fondo']);
							$mSQL = "
							INSERT INTO bmov (codbanc, codcp, banco, negreso, numero, fecha, monto, benefi, transac, tipo_op, concepto)
							SELECT fondo, proveed codcp, fondo, 0 negreso, ${num} cheque, fecha, totbruto,
							'FONDOS' benefi, transac, 'ND' tipo_op,
							CONCAT('DESCARGO DEL FONDO SEGUN FACTURA' ,numero)  concepto
							FROM gser WHERE id=${id} ";
							$this->db->query($mSQL);
							$this->datasis->actusal($row['fondo'], $row['fecha'], -$row['totbruto'] );
	
						}
					}
					logusu('GSER','Gasto/Egreso '.$row['fecha'].'-'.$row['tipo_doc'].'-'.$row['numero'].'-'.$row['proveed'].' MODIFICADO');
					echo 'Gasto Modificado';
					return true;
				}else{
					echo 'Registro no encontrado';
					return false;
				}

			} elseif($oper == 'del') {
				echo 'Deshabilitado.';
				return false;
			}
		}else{
			echo 'Id no valido';
			return false;
		}
	}


	//******************************************************************
	//  Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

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


		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('proveed');
		$grid->label('Proveedor');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));


		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{'.$grid->autocomplete(site_url('ajax/automgas'), 'codigo','ncodigo','<div id=\"ncodigo\"><b>"+ui.item.label+"</b></div>').', size:10}',
			//'editoptions'   => '{ size:30, maxlength: 6 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 50 }',
		));


		$grid->addField('precio');
		$grid->label('Precio');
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

		$grid->addField('iva');
		$grid->label('IVA');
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

		$grid->addField('importe');
		$grid->label('Importe');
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

		$mSQL    = "SELECT TRIM(depto) AS codigo, CONCAT_WS('-',depto,TRIM(descrip)) AS label FROM dpto WHERE tipo IN ('G','A') ORDER BY depto";
		$departa = $this->datasis->llenajqselect($mSQL, true );
		$grid->addField('departa');
		$grid->label('Depto.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ value: '.$departa.',  style:"width:200px"}',
		));

		$grid->addField('tasaiva');
		$grid->label('Tasa IVA');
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



		$mSQL   = "SELECT id, CONCAT(codigo, ' ', nombre) nombre FROM usol ORDER BY codigo";
		$cargo = $this->datasis->llenajqselect($mSQL, true, '0' );
		$grid->addField('gcargo');
		$grid->label('Cargo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: '.$cargo.',  style:"width:200px"}',
			'stype'         => "'text'",
		));


/*
		$grid->addField('feprox');
		$grid->label('Feprox');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));
*/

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
		$grid->label('Tasa G.');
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
		$grid->label('Tasa R.');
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
		$grid->label('Tasa A.');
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

/*
		$grid->addField('R. ICA');
		$grid->label('Reteica');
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

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('170');
		//$grid->setTitle($this->titp);
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(true);
		$grid->setEdit(true);
		$grid->setDelete(true);
		$grid->setSearch(true);
		$grid->setRowNum(30);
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

	/**
	* Busca la data en el Servidor por json
	*/
	function getdatait(){
		$id = $this->uri->segment(4);
		if ($id === false ){
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM gser');
		}
		if(empty($id)) return '';
		$dbid = $this->db->escape(intval($id));

		$row = $this->datasis->damerow('SELECT vence,proveed,numero,fecha,transac FROM gser WHERE id='.$dbid);

		if(!empty($row)){
			$proveed = $this->db->escape($row['proveed']);
			$numero  = $this->db->escape($row['numero']);
			$fecha   = $this->db->escape($row['fecha']);
			$vence   = $this->db->escape($row['vence']);
			$transac = $this->db->escape($row['transac']);
		}else{
			return '';
		}

		$orderby = 'ORDER BY codigo ';
		$sidx    = $this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('gitser');
			if(in_array($sidx,$campos)){
				$sidx    = trim($sidx);
				$sord    = $this->input->post('sord');
				$orderby = "ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM gitser WHERE numero=${numero} AND proveed={$proveed} AND fecha=${fecha} AND transac=${transac} ${orderby}";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait(){
		$this->load->library('jqdatagrid');
		$oper = $this->input->post('oper');
		$id   = intval($this->input->post('id'));
		$data = $_POST;

		if($id>0){
			if(isset($data['oper'])) unset($data['oper']);
			if(isset($data['id']))   unset($data['id']);

			if($oper == 'add'){
				echo 'Deshabilitado';
			}elseif($oper == 'edit'){
				if(!($this->datasis->sidapuede('GSER','MODIFICA%')  || $this->datasis->sidapuede('GSER','GSERMODI%'))){
					echo 'No tiene acceso a modificar';
					return false;
				}

				$posibles=array('descrip','codigo','gcargo','departa');
				foreach($data as $ind=>$val){
					if(!in_array($ind,$posibles)){
						echo 'Campo no permitido ('.$ind.')';
						return false;
					}
				}
				if(isset($data['codigo'])){
					$dbcodigo = $this->db->escape($data['codigo']);
					$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM mgas WHERE codigo=${dbcodigo}");
					if($cana==0){
						echo 'Codigo no valido';
						return false;
					}
				}

				$this->db->where('id', $id);
				$this->db->update('gitser', $data);
				logusu('GITSER','Item Modificado '.$id.' MODIFICADO');
				echo "${id} Modificado";
				return true;

			} elseif($oper == 'del') {
				echo 'No esta previsto eliminar items individuales';
				return false;
			}
		}else{
			echo 'Id no valido';
			return false;
		}
	}

	function solo(){
		$this->solo = true;
		$id = $this->uri->segment($this->uri->total_segments());

		//Creando Gasto
		if($id == 'create'){
			$this->dataedit();
		}elseif($id == 'insert'){
			$this->genesal = false;
			$rt = $this->dataedit();
			$rt = str_replace("\n",'<br>',$rt);

			$arr_rt=array('status' =>'','id'=>'','mensaje'=>'');
			if($rt == 'Gasto Guardado'){
				$status='E';
			}else{
				$status='E';
			}
			if(strlen($rt) > 0){
				$arr_rt['status'] = $status;
				$arr_rt['id']     = $id;
				$arr_rt['mensaje']= strip_tags($rt);
				echo json_encode($arr_rt);
			}
		}elseif($id == 'process'){
			$control = $this->uri->segment($this->uri->total_segments()-1);
			$rt = $this->actualizar($control);
			$rt = str_replace("\n",'<br>',$rt);
			if(strlen($rt[1]) > 0){
				$p = ($rt[0] === false)? 'E' : 'A';
			}
			$arr_rt['status'] = $p;
			$arr_rt['id']     = $control;
			$arr_rt['mensaje']= heading($rt[1]);
			echo json_encode($arr_rt);
		}else{
			$modo = $this->uri->segment($this->uri->total_segments()-1);

			if($modo == 'update') $this->genesal = false;
			$rt = $this->dataedit();

			$rt = str_replace("\n",'<br>',$rt);
			if($rt == 'Gasto Guardado'){
				$status='A';
			}else{
				$status='E';
			}
			if(strlen($rt)>0){
				$arr_rt['status']  = $status;
				$arr_rt['id']      = $id;
				$arr_rt['mensaje'] = strip_tags($rt);
				echo json_encode($arr_rt);
			} else {
				$arr_rt['status']  = $status;
				$arr_rt['id']      = $id;
				$arr_rt['mensaje'] = "Vacio";
				//echo json_encode($arr_rt);
			}
		}
	}

	function gserserie(){
		$serie = $this->uri->segment($this->uri->total_segments());
		$id    = intval($this->uri->segment($this->uri->total_segments()-1));
		if(!empty($serie) && $id>0){
			$dbserie = $this->db->escape($serie);
			$this->db->simple_query("UPDATE gser SET serie=${dbserie} WHERE id=${id}");
			echo ' con exito ';
		}else{
			echo ' NO se guardo ';
		}
		logusu('GSER',"Cambia Nro. Serie ${id} ->  ${serie}");
	}

	function gserfiscal(){
		$serie = $this->uri->segment($this->uri->total_segments());
		$id    = intval($this->uri->segment($this->uri->total_segments()-1));
		if(!empty($serie) && $id>0){
			$dbserie = $this->db->escape($serie);
			$this->db->simple_query("UPDATE gser SET nfiscal=${dbserie} WHERE id=${id}");
			echo " con exito ";
		}else{
			echo " NO se guardo ";
		}
		logusu('GSER',"Cambia Nro. Fiscal ${id} ->  ${serie}");
	}


	function impcheque($id_gser){
		$dbid=$this->db->escape($id_gser);
		$fila=$this->datasis->damerow('SELECT a.codb1,a.cheque1,a.benefi,a.nombre,monto1 ,tipo1 FROM gser AS a JOIN sprv AS b ON a.proveed=b.proveed WHERE a.id='.$dbid);
		$fila['benefi'] = trim($fila['benefi']);
		$fila['nombre'] = trim($fila['nombre']);

		$banco = Common::_traetipo($fila['codb1']);
		$tipo  = trim($fila['tipo1']);

		if($banco!='CAJ' && $tipo=='C'){
			$this->load->library('cheques');
			$nombre = (empty($fila['benefi']))? $fila['nombre']: $fila['benefi'];
			$monto  = $fila['monto1'];
			$fecha  = date('Y-m-d');
			$banco  = $banco;
			$this->cheques->genera($nombre,$monto,$banco,$fecha,true);
		}else{
			if($tipo=='D'){
				echo 'Egreso fue pagado por transferencia bancaria';
			}else{
				echo 'Egreso no fue pagado con cheque de banco';
			}
		}
	}

	function agregar(){
		$data['content'] = '<div align="center" id="maso" >';

		$data['content'].= '<div class="box" style="width:240px;background-color: #F9F7F9;">'.br();
		$data['content'].= '<a href="'.base_url().'finanzas/gser/gserchi"><img border=0 src="'.base_url().'images/cajachica.gif'.'" height="80px"></a>'.br();
		$data['content'].= '<p>Incluir gastos pagados con dinero de caja chica para ser relacionados al cierre y/o reposicion</p>'.br();
		//$data['content'].= anchor('finanzas/gser/gserchi'  ,'Gastos de Caja Chica').br();
		$data['content'].= '</div>'.br();

		$data['content'].= '<div  class="box" style="width:240px;background-color: #F9F7F9;" class="box">'.br();
		$data['content'].= '<a href="'.base_url().'finanzas/gser/cierregserchi">';
		$data['content'].= '<img border=0 src="'.base_url().'images/rendicion.jpg'.'" height="90px"></a>'.br();
		$data['content'].= '<p>Reposicion de caja con las facturas ingresadas</p>'.br();
		//$data['content'].= anchor('finanzas/gser/cierregserchi'  ,'Cerrar Caja Chica').br();
		$data['content'].= '</div>'.br();

		$data['content'].= '</div><center>';

		$data['title']   = heading('Agregar Gastos');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas_masonry', $data);
	}

	//Para Caja chica
	function gserchi(){
		$this->rapyd->load('datafilter','datagrid');
		$this->rapyd->uri->keep_persistence();

		$filter = new DataFilter('Filtro de gastos de cajas chicas','gserchi');
		$select=array('numfac','fechafac','proveedor',
		'tasa + sobretasa + reducida AS totiva',
		'exento + montasa + monadic + monredu AS totneto',
		'exento + montasa + monadic + monredu + tasa + sobretasa + reducida AS total',
		'ngasto');
		$filter->db->select($select);

		$filter->codbanc = new dropdownField('Codigo de la caja','codbanc');
		$filter->codbanc->option('','Todos');
		$filter->codbanc->options("SELECT codbanc, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE tbanco='CAJ' AND codbanc<>'00' ORDER BY codbanc");

		$filter->fechad = new dateonlyField('Fecha desde', 'fechad','d/m/Y');
		$filter->fechah = new dateonlyField('Fecha hasta', 'fechah','d/m/Y');
		$filter->fechad->clause  = $filter->fechah->clause ='where';
		$filter->fechad->db_name = $filter->fechah->db_name='fechafac';
		$filter->fechah->size=$filter->fechad->size=10;
		$filter->fechad->operator='>=';
		$filter->fechah->operator='<=';

		$filter->numero = new inputField('Numero', 'numfac');

		$filter->proveed = new inputField('Proveedor', 'proveedor');
		//$filter->proveed->append($boton);
		$filter->proveed->db_name = 'proveedor';

		$filter->aceptado = new dropdownField('Aceptados','aceptado');
		$filter->aceptado->option('' ,'Todos');
		$filter->aceptado->option('S','Aceptados');
		$filter->aceptado->option('N','No aceptados');
		$filter->aceptado->style = 'width:120px';

		$action = "javascript:window.location='".site_url('finanzas/gser/agregar')."'";
		$filter->button('btn_regresa', 'Regresar', $action, 'TR');

		$filter->buttons('reset','search');
		$filter->build();

		$uri  = anchor('finanzas/gser/datagserchi/show/<#id#>','<#numfac#>');

		function checker($id,$conci,$ngasto){
			if(empty($ngasto)){
				if($conci=='S'){
					return form_checkbox('nn'.$id,$id,true);
				}else{
					return form_checkbox('nn'.$id,$id,false);
				}
			}else{
				return $ngasto;
			}
		}

		$grid = new DataGrid();
		$grid->use_function('checker');
		$grid->order_by('numfac','desc');
		$grid->per_page = 15;
		$grid->column_orderby('Caja','codbanc','caja');
		$grid->column_orderby('Numero',$uri,'numfac');
		$grid->column_orderby('Fecha' ,'<dbdate_to_human><#fechafac#></dbdate_to_human>','fechafac','align=\'center\'');
		$grid->column_orderby('Proveedor','proveedor','proveedor');
		$grid->column_orderby('IVA'   ,'totiva'    ,'totiva'  ,'align=\'right\'');
		$grid->column_orderby('Monto' ,'totneto'   ,'totneto' ,'align=\'right\'');
		$grid->column_orderby('Aceptado','<checker><#id#>|<#aceptado#>|<#ngasto#></checker>','aceptado','align=\'center\'');

		$grid->add('finanzas/gser/datagserchi/create','Agregar nueva factura');
		$grid->build();
		//echo $grid->db->last_query();

		$this->rapyd->jquery[]='$(":checkbox").change(function(){
			name=$(this).attr("name");
			$.post("'.site_url('finanzas/gser/gserchiajax').'",{ id: $(this).val()},
			function(data){
					if(data=="1"){
					return true;
				}else{
					$("input[name=\'"+name+"\']").removeAttr("checked");
					alert("Hubo un error, comuniquese con soporte tecnico: "+data);
					return false;
				}
			});
		});';

		$data['content'] = $filter->output.$grid->output;
		$data['head']    = script('jquery.js');
		$data['head']   .= $this->rapyd->get_head();
		$data['title']   = heading('Agregar/Modificar facturas de Caja Chica');
		$this->load->view('view_ventanas', $data);
	}

	function gserchiajax(){
		$id   = $this->input->post('id');
		$dbid = $this->db->escape($id);
		$rt='0';
		if($id!==false){
			$mSQL="UPDATE gserchi SET aceptado=IF(aceptado='S','N','S') WHERE id=$dbid AND ngasto IS NULL";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){
				$rt='0';
			}else{
				$rt='1';
			}
		}
		echo $rt;
	}

	//******************************************************************
	//
	function datagserchi(){
		$this->rapyd->load('dataedit');
		$mgas=array(
			'tabla'   => 'mgas',
			'columnas'=> array('codigo' =>'Codigo','descrip'=>'Descripcion','tipo'=>'Tipo'),
			'filtro'  => array('descrip'=>'Descripcion'),
			'retornar'=> array('codigo' =>'codigo','descrip'=>'descrip'),
			'titulo'  => 'Buscar enlace administrativo');
		$bcodigo=$this->datasis->modbus($mgas);

		$ivas=$this->datasis->ivaplica();

		$tasa      = $ivas['tasa']/100;
		$redutasa  = $ivas['redutasa']/100;
		$sobretasa = $ivas['sobretasa']/100;

		$consulrif=$this->datasis->traevalor('CONSULRIF');

		$script = "
		function consulrif(){
			vrif=$('#rif').val();
			if(vrif.length==0){
				alert('Debe introducir primero un RIF');
			}else{
				vrif=vrif.toUpperCase();
				$('#rif').val(vrif);
				window.open('$consulrif'+'?p_rif='+vrif,'CONSULRIF','height=350,width=410');
			}
		}
		";

		$script .= "
		function poneiva(tipo){
			if(tipo==1){
				ptasa = $redutasa;
				campo = 'reducida';
				monto = 'monredu';
			} else if (tipo==3){
				ptasa = $sobretasa;
				campo = 'sobretasa';
				monto = 'monadic'
			} else {
				ptasa = $tasa;
				campo = 'tasa';
				monto = 'montasa';
			}
			if($('#'+monto).val().length>0)  base=parseFloat($('#'+monto).val());   else  base  =0;
			$('#'+campo).val(roundNumber(base*ptasa,2));
			totaliza();
		}
		";

		$script .= "
		function totaliza(){
			if($('#montasa').val().length>0)   montasa  =parseFloat($('#montasa').val());   else  montasa  =0;
			if($('#tasa').val().length>0)      tasa     =parseFloat($('#tasa').val());      else  tasa     =0;
			if($('#monredu').val().length>0)   monredu  =parseFloat($('#monredu').val());   else  monredu  =0;
			if($('#reducida').val().length>0)  reducida =parseFloat($('#reducida').val());  else  reducida =0;
			if($('#monadic').val().length>0)   monadic  =parseFloat($('#monadic').val());   else  monadic  =0;
			if($('#sobretasa').val().length>0) sobretasa=parseFloat($('#sobretasa').val()); else  sobretasa=0;
			if($('#exento').val().length>0)    exento   =parseFloat($('#exento').val());    else  exento   =0;

			total=roundNumber(montasa+tasa+monredu+reducida+monadic+sobretasa+exento,2);
			$('#importe').val(total);
			$('#importe_val').text(nformat(total));
		}
		";

		$script .= "
		$('#codigo').autocomplete({
			source: function( req, add){
				$.ajax({
					url:  '".site_url('ajax/automgas')."',
					type: 'POST',
					dataType: 'json',
					data: 'q='+encodeURIComponent(req.term),
					success:
						function(data){
							var sugiere = [];

							if(data.length==0){
								$('#codigo').val('');
								$('#descrip').val('');
							}else{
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
			minLength: 1,
			select: function( event, ui ) {
				$('#codigo').attr('readonly', 'readonly');

				$('#codigo').val(ui.item.codigo);
				$('#descrip').val(ui.item.descrip);
				setTimeout(function() {  $('#codigo').removeAttr('readonly'); }, 1500);
			}
		});
		";

		$script .= "
		$('#importe_val').css('font-size','2em');
		$('#importe_val').css('font-weight','bold');
		";

		$edit = new DataEdit('Gastos de caja chica', 'gserchi');
		$edit->back_url = site_url('finanzas/gser/gserchi');
		$edit->script($script,'create');
		$edit->script($script,'modify');
		$edit->pre_process('insert' ,'_pre_gserchi');
		$edit->pre_process('update' ,'_pre_gserchi');

		$edit->codbanc = new dropdownField('Codigo de la caja','codbanc');
		$edit->codbanc->option('','Seleccionar');
		$edit->codbanc->options('SELECT codbanc, CONCAT_WS("-",codbanc,banco) AS label FROM banc WHERE tbanco="CAJ" AND activo="S" AND codbanc<>"00" ORDER BY codbanc');
		$edit->codbanc->rule='max_length[5]|required';

		$edit->fechafac = new dateField('Fecha de la factura','fechafac');
		$edit->fechafac->rule        = 'max_length[10]|required';
		$edit->fechafac->size        = 12;
		$edit->fechafac->insertValue = date('Y-m-d');
		$edit->fechafac->maxlength   = 10;

		$edit->numfac = new inputField('Numero de la factura','numfac');
		$edit->numfac->rule         = 'max_length[8]|required';
		$edit->numfac->size         = 10;
		$edit->numfac->maxlength    = 12;
		$edit->numfac->autocomplete = false;

		$edit->nfiscal = new inputField('Control fiscal','nfiscal');
		$edit->nfiscal->rule         = 'max_length[12]|required';
		$edit->nfiscal->size         = 14;
		$edit->nfiscal->maxlength    = 16;
		$edit->nfiscal->autocomplete = false;

		$lriffis='<a href="javascript:consulrif();" title="Consultar RIF en el SENIAT" onclick="">Consultar RIF en el SENIAT</a>';
		$edit->rif = new inputField('RIF','rif');
		$edit->rif->rule='max_length[13]|required';
		$edit->rif->size =13;
		$edit->rif->maxlength =13;
		$edit->rif->group='Datos del proveedor';
		$edit->rif->append(HTML::button('traesprv', 'Consultar Proveedor', '', 'button', 'button'));
		$edit->rif->append($lriffis);

		$edit->proveedor = new inputField('Nombre del proveedor','proveedor');
		$edit->proveedor->rule='max_length[40]|strtoupper';
		$edit->proveedor->size =40;
		$edit->proveedor->group='Datos del proveedor';
		$edit->proveedor->maxlength =40;

		$edit->codigo = new inputField('Codigo del gasto','codigo');
		$edit->codigo->rule ='max_length[6]|required';
		$edit->codigo->size =6;
		$edit->codigo->maxlength =8;
		$edit->codigo->append($bcodigo);

		$edit->descrip = new inputField('Descripcion','descrip');
		$edit->descrip->rule='max_length[50]|strtoupper';
		$edit->descrip->size =50;
		$edit->descrip->maxlength =50;

		$alicuota=$this->datasis->ivaplica(date('Y-m-d'));

		$arr=array(
			'exento'   =>'Monto <b>Exento</b>|Base exenta',
			'montasa'  =>'Montos con Alicuota <b>general</b> '.  $ivas['tasa'].'%|Base imponible',
			'tasa'     =>'Montos con Alicuota <b>general</b> '.  $ivas['tasa'].'%|Monto del IVA',
			'monredu'  =>'Montos con Alicuota <b>reducida</b> '. $ivas['redutasa'].'%|Base imponible',
			'reducida' =>'Montos con Alicuota <b>reducida</b> '. $ivas['redutasa'].'%|Monto del IVA',
			'monadic'  =>'Montos con Alicuota <b>adicional</b> '.$ivas['sobretasa'].'%|Base imponible',
			'sobretasa'=>'Montos con Alicuota <b>adicional</b> '.$ivas['sobretasa'].'%|Monto del IVA',
			'importe'  =>'Importe total');

		foreach($arr as $obj=>$label){
			$pos = strrpos($label, '|');
			if($pos!==false){
				$piv=explode('|',$label);
				$label=$piv[1];
				$grupo=$piv[0];
			}else{
				$grupo='';
			}

			$edit->$obj = new inputField($label,$obj);
			$edit->$obj->rule='max_length[17]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->insertValue =0;
			$edit->$obj->size =17;
			$edit->$obj->maxlength =17;
			$edit->$obj->group=$grupo;
			$edit->$obj->autocomplete=false;
		}
		$edit->$obj->readonly=true;

		$edit->tasa->rule     ='condi_required|max_length[17]|callback_chtasa';
		$edit->reducida->rule ='condi_required|max_length[17]|callback_chreducida';
		$edit->sobretasa->rule='condi_required|max_length[17]|callback_chsobretasa';
		//$edit->importe->rule  ='max_length[17]|numeric|positive';
		$edit->importe->rule  ='max_length[17]|numeric';
		$edit->importe->type  ='inputhidden';
		$edit->importe->label ='<b style="font-size:2em">Total</b>';

		$edit->sucursal = new dropdownField('Sucursal','sucursal');
		$edit->sucursal->options('SELECT codigo, sucursal FROM sucu ORDER BY sucursal');
		$edit->sucursal->rule='max_length[2]|required';

		$edit->departa = new dropdownField('Departamento','departa');
		$edit->departa->options("SELECT codigo, CONCAT_WS('-',codigo,departam) AS label FROM dept ORDER BY codigo");
		$edit->departa->rule='max_length[2]';

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:m:s'), date('H:m:s'));

		$edit->buttons('modify', 'save', 'undo', 'delete', 'back');
		$edit->build();

		$url=site_url('finanzas/gser/ajaxsprv');
		//$this->rapyd->jquery[]='$(".inputnum").bind("keyup",function() { totaliza(); })';
		$this->rapyd->jquery[]='$(".inputnum").numeric(".");';
		$this->rapyd->jquery[]='$("#exento"   ).bind("keyup",function() { totaliza(); })';
		$this->rapyd->jquery[]='$("#montasa"  ).bind("keyup",function() { poneiva(2); })';
		$this->rapyd->jquery[]='$("#tasa"     ).bind("keyup",function() { totaliza(); })';
		$this->rapyd->jquery[]='$("#monredu"  ).bind("keyup",function() { poneiva(1); })';
		$this->rapyd->jquery[]='$("#reducida" ).bind("keyup",function() { totaliza(); })';
		$this->rapyd->jquery[]='$("#monadic"  ).bind("keyup",function() { poneiva(3); })';
		$this->rapyd->jquery[]='$("#sobretasa").bind("keyup",function() { totaliza(); })';

		$this->rapyd->jquery[]='$("input[name=\'traesprv\']").click(function() {
			rif=$("#rif").val();
			if(rif.length > 0){
				$.post("'.$url.'", { rif: rif },function(data){
					$("#proveedor").val(data);
				});
			}else{
				alert("Debe introducir un rif");
			}
		});';

		$data['content'] = $edit->output;
		$data['title']   = heading('Agregar/Modificar facturas de Caja Chica');
		$data['head']    = $this->rapyd->get_head();
		//$data['head']   .= phpscript('nformat.js');
		$this->load->view('view_ventanas', $data);
	}

	function _pre_gserchi($do){
		$rif   =$do->get('rif');
		$dbrif = $this->db->escape($rif);
		$nombre=$do->get('proveedor');
		$fecha =date('Y-m-d');
		$csprv =$this->datasis->dameval('SELECT COUNT(*) FROM sprv WHERE rif='.$dbrif);
		if($csprv==0){
			$mSQL ='INSERT IGNORE INTO provoca (rif,nombre,fecha) VALUES ('.$dbrif.','.$this->db->escape($nombre).','.$this->db->escape($fecha).')';
			$this->db->simple_query($mSQL);
		}

		$total  = 0;
		$total += $do->get('exento')   ;
		$total += $do->get('montasa')  ;
		$total += $do->get('tasa')     ;
		$total += $do->get('monredu')  ;
		$total += $do->get('reducida') ;
		$total += $do->get('monadic')  ;
		$total += $do->get('sobretasa');

		if($total>0){
			$do->set('importe',$total);
			return true;
		}else{
			$do->error_message_ar['pre_ins'] = $do->error_message_ar['pre_upd'] = 'No se puede guardar un gasto con monto cero';
			return false;
		}
	}

	//Para Caja chica
	function cierregserchi(){
		$this->rapyd->load('datafilter','datagrid');
		$this->rapyd->uri->keep_persistence();

		$uri  = anchor('finanzas/gser/gserchipros/<#codbanc#>','<#codbanc#>');

		$grid = new DataGrid('');
		$select=array('MAX(fechafac) AS fdesde',
					  'MIN(fechafac) AS fhasta',
					  'SUM(tasa+sobretasa+reducida) AS totiva',
					  'SUM(montasa+monadic+monredu+tasa+sobretasa+reducida+exento) AS total',
					  'TRIM(codbanc) AS codbanc',
					  'COUNT(*) AS cana');
		$grid->db->select($select);
		$grid->db->from('gserchi');
		$grid->db->where('ngasto IS NULL');
		$grid->db->where('aceptado','S');
		$grid->db->groupby('codbanc');

		$grid->order_by('codbanc','desc');
		$grid->per_page = 15;
		$grid->column_orderby('Caja',$uri,'codbanc');
		$grid->column('N.facturas','cana','align=\'center\'');
		$grid->column_orderby('Fecha inicial','<dbdate_to_human><#fdesde#></dbdate_to_human>','fdesde','align=\'center\'');
		$grid->column_orderby('Fecha final'  ,'<dbdate_to_human><#fhasta#></dbdate_to_human>','fdesde','align=\'center\'');
		$grid->column_orderby('IVA'   ,'<nformat><#totiva#></nformat>'  ,'totiva' ,'align=\'right\'');
		$grid->column_orderby('Monto' ,'<nformat><#total#></nformat>' ,'total','align=\'right\'');

		$action = "javascript:window.location='".site_url('finanzas/gser/agregar')."'";
		$grid->button('btn_regresa', 'Regresar', $action, 'TR');
		$grid->build();
		//echo $grid->db->last_query();

		$data['content'] = $grid->output;
		$data['head']    = $this->rapyd->get_head();
		$data['title']   = heading('Cajas pendientes por cerrar');
		$this->load->view('view_ventanas', $data);
	}

	//Convierte los gastos en caja chica
	//
	function gserchipros($codbanc=null){
		if(empty($codbanc)) show_error('Faltan parametros');
		$dbcodbanc=$this->db->escape($codbanc);
		$mSQL='SELECT COUNT(*) AS cana, SUM(exento+montasa+monadic+monredu+tasa+sobretasa+reducida) AS monto FROM gserchi WHERE ngasto IS NULL AND aceptado="S" AND codbanc='.$dbcodbanc;
		$r   =$this->datasis->damerow($mSQL);
		if($r['cana']==0) show_error('Caja sin gastos');

		$mSQL="SELECT a.codprv, b.nombre FROM banc AS a JOIN sprv AS b ON a.codprv=b.proveed WHERE a.codbanc=$dbcodbanc";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$row    = $query->row();
			$nombre = $row->nombre;
			$codprv = $row->codprv;
		}else{
			$nombre =$codprv = '';
		}

		$sql='SELECT TRIM(a.codbanc) AS codbanc,tbanco FROM banc AS a';
		$query = $this->db->query($sql);
		$comis=array();
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$ind='_'.$row->codbanc;
				$comis[$ind]['tbanco']  =$row->tbanco;
			}
		}
		$json_comis=json_encode($comis);

		$this->rapyd->load('dataform','datagrid');

		$modbus=array(
			'tabla'   =>'sprv',
			'columnas'=>array(
				'proveed' =>'Codigo Proveedor',
				'nombre'  =>'Nombre',
				'rif'     =>'RIF'),
			'filtro'  =>array('proveed'=>'Codigo Proveedor','nombre'=>'Nombre'),
			'retornar'=>array('proveed'=>'codprv','nombre'=>'nombre'),
			'titulo'  =>'Buscar Proveedor',
			'script'  =>array('post_modbus()')
		);
		$bsprv=$this->datasis->modbus($modbus);

		$script='var comis = '.$json_comis.';

		$(document).ready(function() {
			desactivacampo("");
			$("#codprv").autocomplete({
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasprv').'",
						type: "POST",
						dataType: "json",
						data: "q="+req.term,
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#nombre").val("");
									$("#nombre_val").text("");
									$("#codprv").val("");
								}else{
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
				select: function( event, ui ) {
					$("#codprv").attr("readonly", "readonly");

					$("#nombre").val(ui.item.nombre);
					$("#nombre_val").text(ui.item.nombre);
					$("#codprv").val(ui.item.proveed);

					setTimeout(function(){ $("#codprv").removeAttr("readonly"); }, 1500);
				}
			});

		});

		function post_modbus(){
			nombre=$("#nombre").val();
			$("#nombre_val").text(nombre);
		}

		function desactivacampo(codb1){
			if(codb1.length>0 && codb1!="'.$this->mcred.'"){
				eval("tbanco=comis._"+codb1+".tbanco;"  );
				if(tbanco=="CAJ"){
					$("#cheque").attr("disabled","disabled");
					$("#benefi").attr("disabled","disabled");
				}else{
					$("#cheque").removeAttr("disabled");
					$("#benefi").removeAttr("disabled");
				}
			}else{
				$("#cheque").attr("disabled","disabled");
				$("#benefi").attr("disabled","disabled");
			}
		}';

		$form = new DataForm('finanzas/gser/gserchipros/'.$codbanc.'/process');
		$form->title("Numero de facturas aceptadas $r[cana], monto total <b>".nformat($r['monto']).'</b>');
		$form->script($script);

		$form->codprv = new inputField('Proveedor', 'codprv');
		$form->codprv->rule='required';
		$form->codprv->insertValue=$codprv;
		$form->codprv->size=8;
		$form->codprv->append($bsprv);

		$form->nombre = new inputField('Nombre', 'nombre');
		$form->nombre->rule='required';
		$form->nombre->insertValue=$nombre;
		$form->nombre->in = 'codprv';
		$form->nombre->type='inputhidden';

		$form->cargo = new dropdownField('Con cargo a','cargo');
		$form->cargo->option($this->mcred,'Credito');
		$form->cargo->options("SELECT codbanc, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE activo='S' AND codbanc<>'00' ORDER BY codbanc");
		$form->cargo->onchange='desactivacampo(this.value)';
		$form->cargo->rule='max_length[5]|required';

		$form->cheque = new inputField('Numero de cheque', 'cheque');
		$form->cheque->rule='condi_required|callback_chobligaban';
		$form->cheque->append('Aplica  solo si el cargo es a un banco');

		$form->benefi = new inputField('Beneficiario', 'benefi');
		$form->benefi->insertValue=$nombre;
		$form->benefi->rule='condi_required|callback_chobligaban';
		$form->benefi->append('Aplica  solo si el cargo es a un banco');

		$action = "javascript:window.location='".site_url('finanzas/gser/cierregserchi/'.$codbanc)."'";
		$form->button('btn_regresa', 'Regresar', $action, 'BR');

		$form->submit('btnsubmit','Procesar');
		$form->build_form();

		$grid = new DataGrid('Lista de Gastos','gserchi');
		$select=array('exento + montasa + monadic + monredu + tasa + sobretasa + reducida AS totneto',
					  'tasa + sobretasa + reducida AS totiva','proveedor','fechafac','numfac','codbanc' );
		$grid->db->select($select);
		$grid->db->where('aceptado','S');
		$grid->db->where('ngasto IS NULL');
		$grid->db->where('codbanc',$codbanc);

		$grid->order_by('numfac','desc');
		$grid->per_page = 15;
		$grid->column('Caja','codbanc');
		$grid->column('Numero','numfac');
		$grid->column('Fecha' ,'<dbdate_to_human><#fechafac#></dbdate_to_human>','align=\'center\'');
		$grid->column('Proveedor','proveedor');
		$grid->column('IVA'   ,'totiva'    ,'align=\'right\'');
		$grid->column('Monto' ,'totneto'   ,'align=\'right\'');

		//$grid->add('finanzas/gser/datagserchi/create','Agregar nueva factura');
		$grid->build();

		if($form->on_success()){
			$codprv  = $form->codprv->newValue;
			$cargo   = $form->cargo->newValue;
			$nombre  = $form->nombre->newValue;
			$benefi  = $form->benefi->newValue;
			$cheque  = $form->cheque->newValue;

			$rt=$this->_gserchipros($codbanc,$cargo,$codprv,$benefi,$cheque);
			//var_dump($rt);
			if($rt){
				redirect('finanzas/gser/listo/n');
			}else{
				redirect('finanzas/gser/listo/s');
			}
		}

		$data['content'] = $form->output.$grid->output;
		$data['title']   = heading('Reposicion de caja chica '.$codbanc);
		$data['head']    = $this->rapyd->get_head().script('jquery.js');
		$data['head']   .= script('jquery-ui.js');
		$data['head']   .= style('redmond/jquery-ui-1.8.1.custom.css');
		//$data['head']   .= phpscript('nformat.js');
		$this->load->view('view_ventanas', $data);
	}

	function chnumero($val){
		$tipo_doc = $this->input->post('tipo_doc');
		if( in_array($tipo_doc,array('FC','AC','GA')) && empty($val)){
			$this->validation->set_message('chnumero', 'El campo %s es obligatorio.');

			$proveed = trim($this->input->post('proveed'));
			if(!empty($proveed)){
				$dbproveed = $this->db->escape($proveed);
				$tipo      = intval($this->datasis->dameval("SELECT tipo FROM sprv WHERE proveed=${dbproveed}"));
				if($tipo_doc=='FC' && $tipo==5){
					return true;
				}
			}

			return false;
		}
		return true;
	}

	function chdupli($numero){
		$sprv      = $this->input->post('proveed');
		$tipo_doc  = $this->input->post('tipo_doc');
		$dbsprv    = $this->db->escape($sprv);
		$dbnumero  = $this->db->escape(substr($numero,(-1)*$this->datasis->long));
		$dbtipo_doc= $this->db->escape($tipo_doc);

		if($tipo_doc=='FC'){
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scst WHERE proveed=${dbsprv} AND numero=${dbnumero} AND tipo_doc='FC'"));
			if($cana>0){
				$this->validation->set_message('chdupli','Ya existe una compra registrada con el mismo numero y proveedor');
				return false;
			}
		}

		$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM gser WHERE proveed=${dbsprv} AND numero=${dbnumero} AND tipo_doc=${dbtipo_doc}"));
		if($cana>0){
			$this->validation->set_message('chdupli','Ya existe un gasto registrado con el mismo numero y proveedor');
			return false;
		}

		$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sprm WHERE cod_prv=${dbsprv} AND numero=${dbnumero} AND tipo_doc=${dbtipo_doc}"));
		if($cana>0){
			$this->validation->set_message('chdupli','Ya existe una CxP registrado con el mismo numero y proveedor');
			return false;
		}

		return true;
	}

	function chtipoe($tipoe){
		$eenvia = $this->input->post('codb1');
		if(!empty($eenvia)){
			$envia  = common::_traetipo($eenvia);

			if($envia=='CAJ' && $tipoe!='D'){
				$this->validation->set_message('chtipoe', 'Cuando el gasto se carga a una caja el %s debe ser nota de debito.');
				return false;
			}elseif($envia!='CAJ' && empty($tipoe)){
				$this->validation->set_message('chtipoe', 'Cuando el gasto se carga a un banco el %s es obligatorio.');
				return false;
			}else{
				return true;
			}
		}else{
			return true;
		}
	}

	function chcodb($codb1){
		$monto1=$this->input->post('monto1');
		if($monto1>0 && empty($codb1)){
			$this->validation->set_message('chcodb', 'El campo %s es obligatorio cuando se paga un monto al contado');
			return false;
		}
	}

	function chobligaban($val){
		$ban=$this->input->post('codb1');
		if($ban==$this->mcred) return true;
		$tipo=common::_traetipo($ban);
		if($tipo!='CAJ'){
			if(empty($val)){
				$this->validation->set_message('chobligaban', 'El campo %s es obligatorio cuando el cargo es a un banco');
				return false;
			}
		}
		return true;
	}

	//Chequea que el iva retenido sea 100, 0, 75%
	function chreteiva($monto){
		$totiva = round($this->input->post('totiva'),2);
		$monto  = round($monto,2);
		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$rebamonto = floatval($this->input->post('rebamonto'));
			$totiva    = $totiva-$rebamonto;
		}

		if($totiva<=0 && $monto>0){
			$this->validation->set_message('chreteiva', 'Esta reteniendo iva a una factura que no tiene impuesto');
			return false;
		}

		if($totiva>0){
			$porcent = round($monto/$totiva,2);
		}else{
			$porcent = 0;
		}
		$this->validation->set_message('chreteiva', 'El campo %s tiene que ser 75% o 100% del monto del iva y se esta reteniendo '.nformat($porcent,2).'%');
		if($porcent==0 || $porcent=1 || $porcent==0.75){
			return true;
		}else{
			return false;
		}
	}

	function chobliganumero($val){
		return $this->_chobliganumero($val,'cargo','chobliganumero');
	}

	function chobliganumerog($val){
		$ban =$this->input->post('codb1');
		if(empty($ban)) return true;
		$tipo=common::_traetipo($ban);
		if($tipo!='CAJ'){
			if(empty($val)){
				$this->validation->set_message('chobliganumerog', 'El campo %s es obligatorio cuando el cargo es a un banco');
				return false;
			}

			$dbcodban=$this->db->escape($ban);
			$tipo1   =$this->input->post('tipo1');
			if(empty($tipo1)){
				$this->validation->set_message('chobliganumerog', 'Falta el tipo de transaccion');
				return false;
			}
			if($tipo1=='D'){
				$tipo_op='ND';
			}else{
				$tipo_op='CH';
			}
			$dbtipo = $this->db->escape($tipo_op);

			$pnumche  = str_replace('\'','',$val);
			$pnumche  = str_replace('"','',$pnumche);
			$pnumche  = str_replace('`','',$pnumche);
			$pnumche  = preg_quote($pnumche);
			$dbnumche = preg_replace('/^0+/', '',trim($pnumche));

			$mSQL = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op=${dbtipo} AND numero REGEXP '^0*${dbnumche} *$' AND codbanc=${dbcodban}";
			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);

			if ($this->uri->segment($this->uri->total_segments()-1) == 'update') $cana=0;

			if($cana>0){
				$this->validation->set_message('chobliganumerog', 'Ya existe un pago registrado con los mismos datos ');
				return false;
			}
		}
		return true;
	}

	function _chobliganumero($val,$campo,$func){
		$ban=$this->input->post($campo);
		if(empty($ban)) return true;
		$tipo=common::_traetipo($ban);
		if($tipo!='CAJ'){
			if(empty($val)){
				$this->validation->set_message($func, 'El campo %s es obligatorio cuando el cargo es a un banco');
				return false;
			}
		}
		return true;
	}

	function _gserchipros($codbanc,$cargo,$codprv,$benefi,$numeroch=null){
		$dbcodprv = $this->db->escape($codprv);
		$nombre   = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$dbcodprv);
		$fecha    = date('Y-m-d');
		$numeroch = str_pad($numeroch, 12, '0', STR_PAD_LEFT);
		$sp_fecha = str_replace('-','',$fecha);
		$dbcodbanc= $this->db->escape($codbanc);
		$error    = 0;
		$cr       = $this->mcred; //Marca para el credito

		$databan  = common::_traebandata($codbanc);
		$datacar  = common::_traebandata($cargo);
		if(!is_null($datacar)){
			$tipo  = $datacar['tbanco'];
			$moneda= $datacar['moneda'];
		}

		$mSQL='SELECT codbanc,fechafac,numfac,nfiscal,rif,proveedor,codigo,descrip,
		  moneda,montasa,tasa,monredu,reducida,monadic,sobretasa,exento,importe,sucursal,departa,usuario,estampa,hora
		FROM gserchi WHERE ngasto IS NULL AND aceptado="S" AND codbanc='.$dbcodbanc;

		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$transac  = $this->datasis->fprox_numero('ntransa');
			$numero   = $this->datasis->fprox_numero('ngser');
			$cheque   = ($tipo=='CAJ')? $this->datasis->banprox($codbanc): $numeroch ;

			$montasa=$monredu=$monadic=$tasa=$reducida=$sobretasa=$exento=$totpre=$totiva=0;
			foreach ($query->result() as $row){
				$data = array();
				$data['fecha']      = $fecha;
				$data['numero']     = $numero;
				$data['proveed']    = $codprv;
				$data['codigo']     = $row->codigo;
				$data['descrip']    = $row->descrip;
				$data['precio']     = $row->montasa+$row->monredu+$row->monadic+$row->exento;
				$data['iva']        = $row->tasa+$row->reducida+$row->sobretasa;
				$data['importe']    = $data['precio']+$data['iva'];
				$data['unidades']   = 1;
				$data['fraccion']   = 0;
				$data['almacen']    = '';
				$data['sucursal']   = $row->sucursal;
				$data['departa']    = $row->departa ;
				$data['transac']    = $transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['huerfano']   = '';
				$data['rif']        = $row->rif      ;
				$data['proveedor']  = $row->proveedor;
				$data['numfac']     = $row->numfac   ;
				$data['fechafac']   = $row->fechafac ;
				$data['nfiscal']    = $row->nfiscal  ;
				$data['feprox']     = '';
				$data['dacum']      = '';
				$data['residual']   = '';
				$data['vidau']      = '';
				$data['montasa']    = $row->montasa  ;
				$data['monredu']    = $row->monredu  ;
				$data['monadic']    = $row->monadic  ;
				$data['tasa']       = $row->tasa     ;
				$data['reducida']   = $row->reducida ;
				$data['sobretasa']  = $row->sobretasa;
				$data['exento']     = $row->exento   ;
				$data['reteica']    = 0;
				//$data['idgser']     = '';

				$sql=$this->db->insert_string('gitser', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'gser'); $error++;}

				$montasa  +=$row->montasa  ;
				$monredu  +=$row->monredu  ;
				$monadic  +=$row->monadic  ;
				$tasa     +=$row->tasa     ;
				$reducida +=$row->reducida ;
				$sobretasa+=$row->sobretasa;
				$exento   +=$row->exento   ;
			}
			$totpre = $montasa+$monredu+$monadic+$exento;
			$totiva = $tasa+$reducida+$sobretasa;
			$totneto= $totpre+$totiva;

			if($cargo==$cr){ //si el cargo va a credito
				$nombre  = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($codprv));
				$tipo1   = '';
				$credito = $totneto;
				$causado = $this->datasis->fprox_numero('ncausado');

				$data=array();
				$data['cod_prv']    = $codprv;
				$data['nombre']     = $nombre;
				$data['tipo_doc']   = 'FC';
				$data['numero']     = $numero ;
				$data['fecha']      = $fecha ;
				$data['monto']      = $totneto;
				$data['impuesto']   = $totiva ;
				$data['abonos']     = 0;
				$data['vence']      = $vence;
				$data['observa1']   = 'REPOSICION DE CAJA CHICA '.$codbanc;

				$data['transac']    = $transac;
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['usuario']    = $this->session->userdata('usuario');
				$data['reteiva']    = 0;
				$data['montasa']    = $montasa;
				$data['monredu']    = $monredu;
				$data['monadic']    = $monadic;
				$data['tasa']       = $tasa;
				$data['reducida']   = $reducida;
				$data['sobretasa']  = $sobretasa;
				$data['exento']     = $exento;
				$data['causado']    = $causado;

				$sql=$this->db->insert_string('sprm', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'gser'); $error++;}
				$cargo   = '';
				$cheque  = '';
				$negreso = '';
			}else{
				$ttipo  = $datacar['tbanco'];
				$tipo1  = ($ttipo=='CAJ') ? 'D': 'C';
				$negreso= $this->datasis->fprox_numero('negreso');
				$credito= 0;
				$causado='';

				$data=array();
				$data['codbanc']    = $cargo;
				$data['moneda']     = $moneda;
				$data['numcuent']   = $datacar['numcuent'];
				$data['banco']      = $datacar['banco'];
				$data['saldo']      = $datacar['saldo'];
				$data['tipo_op']    = ($ttipo=='CAJ') ? 'ND': 'CH';
				$data['numero']     = $cheque;
				$data['fecha']      = $fecha;
				$data['clipro']     = 'P';
				$data['codcp']      = $codprv;
				$data['nombre']     = $nombre;
				$data['monto']      = $totneto;
				$data['concepto']   = 'REPOSICION DE CAJA CHICA '.$codbanc;
				$data['benefi']     = $benefi;
				$data['posdata']    = '';
				$data['abanco']     = '';
				$data['liable']     = ($ttipo=='CAJ') ? 'N': 'S';
				$data['transac']    = $transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['anulado']    = 'N';
				$data['susti']      = '';
				$data['negreso']    = $negreso;

				$sql=$this->db->insert_string('bmov', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'gser'); $error++;}

				$this->datasis->actusal($cargo,$sp_fecha,(-1)*$totneto);


			}

			$data = array();
			$data['fecha']      = $fecha;
			$data['numero']     = $numero;
			$data['proveed']    = $codprv;
			$data['nombre']     = $nombre;
			$data['vence']      = $vence;
			$data['totpre']     = $totpre;
			$data['totiva']     = $totiva;
			$data['totbruto']   = $totneto;
			$data['reten']      = 0;
			$data['totneto']    = $totneto;//totneto=totbruto-reten
			$data['codb1']      = $cargo;
			$data['tipo1']      = $tipo1;
			$data['cheque1']    = $cheque;
			$data['credito']    = $credito;
			$data['tipo_doc']   = 'FC';
			$data['orden']      = '';
			$data['anticipo']   = 0;
			$data['benefi']     = $benefi;
			$data['mdolar']     = '';
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['transac']    = $transac;
			$data['preten']     = '';
			$data['creten']     = '';
			$data['breten']     = '';
			$data['huerfano']   = '';
			$data['reteiva']    = 0;
			$data['nfiscal']    = '';
			$data['afecta']     = '';
			$data['fafecta']    = '';
			$data['ffactura']   = '';
			$data['cajachi']    = 'S';
			$data['montasa']    = $montasa;
			$data['monredu']    = $monredu;
			$data['monadic']    = $monadic;
			$data['tasa']       = $tasa;
			$data['reducida']   = $reducida;
			$data['sobretasa']  = $sobretasa;
			$data['exento']     = $exento;
			$data['compra']     = '';
			$data['serie']      = '';
			$data['reteica']    = 0;
			$data['retesimple'] = 0;
			$data['negreso']    = $negreso;
			$data['ncausado']   = $causado;
			$data['tipo_or']    = '';
			$data['fp']    = $fpromo;


			$sql=$this->db->insert_string('gser', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'gser'); $error++;}
			$idgser=$this->db->insert_id();

			$data = array('idgser' => $idgser);
			$dbfecha  = $this->db->escape($fecha);
			$dbnumero = $this->db->escape($numero);
			$dbcodprv = $this->db->escape($codprv);
			$where = "fecha=$dbfecha AND proveed=$dbcodprv AND  numero=$dbnumero";
			$mSQL = $this->db->update_string('gitser', $data, $where);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'gser'); $error++; }

			$data = array('ngasto' => $numero);
			$where = "ngasto IS NULL AND  codbanc=$dbcodbanc";
			$mSQL = $this->db->update_string('gserchi', $data, $where);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'gser'); $error++; }
		}
		return ($error==0)? true : false;
	}

	//******************************************************************
	// Factura afectada
	function fcennd() {
		header('Content-Type: application/json');
		$mid = $this->input->post('afct');
		$afe = $this->db->escape($mid);

		$dafecta  = $this->datasis->dameval('SELECT a.numero FROM sprm a WHERE a.afecta='.$afe);
		$dafecta2 = $this->datasis->dameval('SELECT a.numero FROM gser a WHERE a.afecta='.$afe);

		$rt = array('status'=>'A','msj'=>'','nfact'=>'');

		if($dafecta==''){
			$rt['nfact']= $dafecta2;
		}else if($dafecta2==''){
			$rt['nfact']= $dafecta;
		}else{
			$rt['nfact']= $dafecta2;
		}

		if(!empty($dafecta) || !empty($dafecta2)) {
			$exit = '';
			$exit .= '<div style="background:#1E90FF;text-align:center;font-weight:bold;font-size:10pt;">FACTURA EN OTRA ND</div>';
			$exit .= '<table style="width:100%;border:1px solid grey;" >';
			$exit .= '<tr><td>ESTA FACTURA YA ESTA AFECTADA POR OTRA ND</td></tr>';
			$exit .= '</table>';

			$rt['msj'] = $exit;
		}
		echo json_encode($rt);		
	}

	//******************************************************************************************
	//Busca las facturas del proveedor
	//
	function buscagser() {
		$codprv	  = $this->input->post('proveed');
		$tdoc     = $this->input->post('tipo_doc');
		$mid   = $this->input->post('q');
		$exit = '';

		$data = '[ ]';

		if(!empty($codprv)) {
			$dbcodprv = $this->db->escape($codprv);
			$afectado = $this->db->escape('%'.$mid.'%');
			$afe	  = $this->db->escape($mid);

			$retArray = $retorno = array();

			$mSQL= "SELECT a.numero,a.cod_prv,a.nombre,a.tipo_doc,a.fecha,a.monto,a.afecta
			FROM sprm a
			WHERE a.cod_prv =${dbcodprv} AND a.numero LIKE ${afectado} AND tipo_doc='FC'
			ORDER BY numero DESC LIMIT 50
			";

			$dafecta  = $this->datasis->dameval('SELECT a.numero FROM sprm a WHERE a.afecta='.$afe);
			$dafecta2 = $this->datasis->dameval('SELECT a.numero FROM gser a WHERE a.afecta='.$afe);

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['numero'];
					$retArray['label']   = $row['numero'].' ('.$row['fecha'].') '.' '.$row['monto'];
					$retArray['proveed']  = $row['cod_prv']; 
					$retArray['fecha']   = $row['fecha'];
					$retArray['tipo']    = $row['tipo_doc'];
					$retArray['total']  = $row['monto'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			} else {
				$retArray[0]['value']   = '';
				$retArray[0]['label']   = 'No se consiguieron facturas';
				$retArray[0]['nombre']   = '';
				$retArray[0]['fecha']   = '';
				$retArray[0]['tipo']     = '';
				$retArray[0]['total'] = 0;
				$data = json_encode($retArray);
			}

		} else {
			$retArray[0]['label']   = 'Por favor seleccione un proveedor primero';
			$retArray[0]['value']   = '';
			$retArray[0]['nombre']   = '';
			$retArray[0]['fecha']   = '';
			$retArray[0]['tipo']     = '';
			$retArray[0]['total'] = 0;
			$data = json_encode($retArray);
		}
		echo $data;
	}


	//******************************************************************
	//Crea la retencion
	//
	function _gserrete($fecha,$tipo,$fechafac,$numero,$nfiscal,$afecta,$clipro,$montasa,$monredu,$monadic,$tasa,$reducida,$sobretasa,$exento,$reiva,$transac,$reduiva=0,$rebamonto=0){
		$dbclipro= $this->db->escape($clipro);
		$sp_fecha= str_replace('-','',$fecha);
		$row     = $this->datasis->damerow('SELECT nombre,rif FROM sprv WHERE proveed='.$dbclipro);
		$totpre  = $montasa+$monredu+$monadic+$exento;
		$totiva  = $tasa+$reducida+$sobretasa;
		$totneto = $totpre+$totiva;
		$error   = 0;

		$creariva= true;
		$scstret = $this->datasis->traevalor('SCSTNRETIVA');

		//Revisa si puede revivir la retencion anulada
		if($scstret!='S' && isset($this->mTRANULA) && !empty($this->mTRANULA)){
			$dbrivanula = $this->db->escape($this->mTRANULA);
			$sql = "SELECT tasaredu, tasaadic, tasa, afecta,fecha,nfiscal,numero,
				general, geneimpu, adicional, adicimpu, reducida, reduimpu, reiva,
				stotal, impuesto, gtotal, tipo_doc, emision,clipro,exento,id
			FROM riva
			WHERE transac=${dbrivanula} AND clipro=${dbclipro}";
			$rivarow = $this->datasis->damerow($sql);
			if(!empty($rivarow)){
				$chck  = 0;
				$chck += (str_replace('-','',$rivarow['emision']) == str_replace('-','',$fecha));
				$chck += (str_replace('-','',$rivarow['fecha'])   == str_replace('-','',$fechafac));
				$chck += (floatval($rivarow['reiva'])     == $reiva);
				$chck += (floatval($rivarow['exento'])    == $exento);
				$chck += (floatval($rivarow['general'])   == floatval($montasa));
				$chck += (floatval($rivarow['geneimpu'])  == floatval($tasa));
				$chck += (floatval($rivarow['adicional']) == floatval($monadic));
				$chck += (floatval($rivarow['adicimpu'])  == floatval($sobretasa));
				$chck += (floatval($rivarow['reducida'])  == floatval($monredu));
				$chck += (floatval($rivarow['reduimpu'])  == floatval($reducida));
				$chck += (floatval($rivarow['stotal'])    == floatval($totpre));
				$chck += (floatval($rivarow['impuesto'])  == floatval($totiva));
				$chck += (floatval($rivarow['gtotal'])    == floatval($totneto));
				$chck += (trim($rivarow['tipo_doc'])  == trim($tipo));
				$chck += (trim($rivarow['afecta'])    == trim($afecta));

				if($chck==15){
					$ddata = array(
						'transac' => $transac,
						'numero'  => $numero,
						'nfiscal' => $nfiscal
					);
					$mSQL= $this->db->update_string('riva', $ddata, 'id='.$rivarow['id']);
					$ban = $this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }
					$creariva=false;
				}
			}
		}
		//Fin del chequeo de la retencion anulada

		if($creariva){
			$ivaactual = $this->datasis->ivaplica($fechafac);
			if(count($ivaactual)>0){
				$tasag = floatval($ivaactual['tasa']);
				$tasar = floatval($ivaactual['redutasa']);
				$tasaa = floatval($ivaactual['sobretasa']);
			}else{
				$tasag = ($montasa>0)? round($tasa*100/$montasa,2)      : 0;
				$tasar = ($monadic>0)? round($sobretasa*100/$monadic,2) : 0;
				$tasaa = ($monredu>0)? round($reducida*100/$monredu,2)  : 0;
			}

			$nrocomp = $this->datasis->fprox_numero('niva');

			$data['nrocomp']    = $nrocomp;
			$data['emision']    = $fecha;
			$data['periodo']    = substr($sp_fecha,0,6);
			$data['tipo_doc']   = $tipo;
			$data['fecha']      = $fechafac;
			$data['numero']     = $numero;
			$data['nfiscal']    = $nfiscal;
			$data['afecta']     = $afecta;
			$data['clipro']     = $clipro;
			$data['nombre']     = $row['nombre'];
			$data['rif']        = $row['rif'];
			$data['exento']     = $exento;
			$data['tasa']       = $tasag;
			$data['general']    = $montasa;
			$data['geneimpu']   = $tasa;
			$data['tasaadic']   = $tasaa;
			$data['adicional']  = $monadic;
			$data['adicimpu']   = $sobretasa;
			$data['tasaredu']   = $tasar;
			$data['reducida']   = $monredu;
			$data['reduimpu']   = $reducida;
			$data['stotal']     = $totpre;
			$data['impuesto']   = $totiva;
			$data['gtotal']     = $totneto;
			$data['reiva']      = $reiva;
			$data['transac']    = $transac;
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['usuario']    = $this->session->userdata('usuario');
			$data['reduiva']    = $reduiva;
			$data['rebamonto']  = $rebamonto;

			$sql=$this->db->insert_string('riva', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'gser'); $error++;}
		}

		return ($error==0)? true : false;
	}

	function _rm_gserrete($transac){
		$dbtransac= $this->db->escape($transac);
		$mTRANULA = '';
		$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM riva WHERE transac=${dbtransac}");
		$cana = intval($cana);
		if($cana > 0){
			$mTRANULA = '_'.$this->datasis->fprox_numero('rivanula',7);
			$this->db->simple_query("UPDATE riva SET transac='${mTRANULA}' WHERE transac=${dbtransac}");
		}
		$this->mTRANULA = $mTRANULA;

		//$dbtransac = $this->db->escape($transac);
		//$mSQL      = 'UPDATE riva SET transac = CONCAT("_",MID(transac,2)) WHERE transac='.$dbtransac;
		//$this->db->simple_query($mSQL);
	}

	//Crea la cuenta por pagar en caso de que el gasto sea a credito
	function _gsersprm($vence,$codbanc,$codprv,$numero,$fecha,$montasa,$monredu,$monadic,$tasa,$reducida,$sobretasa,$exento,$causado,$transac,$abono=0){
		$nombre  = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($codprv));
		$totpre = $montasa+$monredu+$monadic+$exento;
		$totiva = $tasa+$reducida+$sobretasa;
		$totneto= $totpre+$totiva;
		$error  = 0;

		$data=array();
		$data['cod_prv']    = $codprv;
		$data['nombre']     = $nombre;
		$data['tipo_doc']   = 'FC';
		$data['numero']     = $numero ;
		$data['fecha']      = $fecha ;
		$data['monto']      = $totneto;
		$data['impuesto']   = $totiva ;
		$data['abonos']     = $abono;
		$data['vence']      = $vence;
		$data['observa1']   = 'EGRESO NRO. '.$numero.' PROVEEDOR '.$nombre;
		$data['transac']    = $transac;
		$data['estampa']    = date('Y-m-d');
		$data['hora']       = date('H:i:s');
		$data['usuario']    = $this->session->userdata('usuario');
		$data['reteiva']    = 0;
		$data['montasa']    = $montasa;
		$data['monredu']    = $monredu;
		$data['monadic']    = $monadic;
		$data['tasa']       = $tasa;
		$data['reducida']   = $reducida;
		$data['sobretasa']  = $sobretasa;
		$data['exento']     = $exento;
		$data['causado']    = $causado;

		$sql=$this->db->insert_string('sprm', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'gser'); $error++;}

		return ($error==0)? true : false;
	}

	//Reversa la transaccion en sprm
	function _rm_gsersprm($transac){
		$this->db->delete('sprm', array('transac' => $transac));
	}

	//genera el movimiento de banco cuando el pago es al contado
	function _bmovgser($codbanc,$codprv,$cargo,$negreso,$cheque,$fecha,$totneto,$benefi,$transac,$tipo_op,$msj='', $cidb = 'S', $igtf=0){
		$nombre  = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($codprv));
		$datacar = common::_traebandata($cargo);
		$sp_fecha = str_replace('-','',$fecha);
		$ttipo   = $datacar['tbanco'];
		$error   = 0;

		$data=array();
		$data['codbanc']    = $cargo;
		$data['moneda']     = $datacar['moneda'];
		$data['numcuent']   = $datacar['numcuent'];
		$data['banco']      = $datacar['banco'];
		$data['saldo']      = $datacar['saldo'];
		$data['tipo_op']    = ($ttipo=='CAJ') ? 'ND': $tipo_op;
		$data['numero']     = str_pad($cheque, 12, '0', STR_PAD_LEFT);
		$data['fecha']      = $fecha;
		$data['clipro']     = 'P';
		$data['codcp']      = $codprv;
		$data['nombre']     = $nombre;
		$data['monto']      = $totneto+$igtf;
		$data['concepto']   = $msj;
		$data['benefi']     = $benefi;
		$data['posdata']    = '';
		$data['abanco']     = '';
		$data['liable']     = ($ttipo=='CAJ') ? 'N': 'S';
		$data['transac']    = $transac;
		$data['usuario']    = $this->session->userdata('usuario');
		$data['estampa']    = date('Y-m-d');
		$data['hora']       = date('H:i:s');
		$data['anulado']    = 'N';
		$data['susti']      = '';
		$data['negreso']    = $negreso;

		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'gser'); $error++;}

		$this->datasis->actusal($cargo,$sp_fecha,(-1)*($totneto+$igtf));

		if ( $cidb == 'S')
			$this->datasis->cargaidb( $cargo, $fecha, $totneto, $cheque, $transac, $benefi);

		if ( $igtf > 0 )
			$this->cargaigtf( $cargo, $fecha, $igtf, $cheque, $transac, $benefi);

		return ($error==0)? true : false;
	}

	//******************************************************************
	// Carga la percepcion de IGTF
	function cargaigtf( $mcodbanc, $mfecha, $mmonto, $mnumche, $mtransac = '', $benefi = '') {

		//Numeradores
		$gser      = $this->datasis->damereg('SELECT * FROM gser WHERE transac='.$mtransac.' AND tipo_doc<>"RE"');
		$contribuyente = $this->datasis->dameval('SELECT fiscal FROM sprv WHERE proveed = '.$this->db->escape($gser['proveed']));
		if ($contribuyente <> 'E') return;

		$numrecibo = 'I'.$this->datasis->fprox_numero('num_nd',7);
		$ncausado  = $this->datasis->fprox_numero('ncausado');
		$numabono  = $gser['numero'];

		//Graba en gser
		$data=array();
		$data['fecha']      = $mfecha;
		$data['numero']     = $numrecibo;
		$data['proveed']    = $gser['proveed'];
		$data['nombre']     = $gser['nombre'];
		$data['vence']      = $mfecha;
		$data['totpre']     = $mmonto;
		$data['totiva']     = 0;
		$data['totbruto']   = $mmonto;
		$data['reten']      = 0;
		$data['totneto']    = $mmonto;
		$data['codb1']      = '';
		$data['tipo1']      = '';
		$data['cheque1']    = '';
		$data['credito']    = $mmonto;
		$data['tipo_doc']   = 'RE';
		$data['orden']      = '';
		$data['anticipo']   = 0;
		$data['benefi']     = 'IGTFP';
		$data['mdolar']     = 0;
		$data['usuario']    = $this->session->userdata('usuario');
		$data['estampa']    = date('Y-m-d');
		$data['hora']       = date('H:i:s');
		$data['transac']    = $mtransac;
		$data['preten']     = '';
		$data['creten']     = '';
		$data['breten']     = '';
		$data['huerfano']   = '';
		$data['reteiva']    = 0;
		$data['nfiscal']    = $mmonto;
		$data['afecta']     = '';
		$data['fafecta']    = '';
		$data['ffactura']   = $mfecha;
		$data['cajachi']    = 'N';
		$data['montasa']    = 0;
		$data['monredu']    = 0;
		$data['monadic']    = 0;
		$data['tasa']       = 0;
		$data['reducida']   = 0;
		$data['sobretasa']  = 0;
		$data['exento']     = $mmonto;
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
		$data['fecha']      = $mfecha;
		$data['numero']     = $numrecibo;
		$data['proveed']    = $gser['proveed'];
		$data['codigo']     = $this->datasis->dameval('SELECT gastoidb FROM banc WHERE codbanc = '.$this->db->escape($gser['codb1']));
		$data['descrip']    = 'IGTF EN PAGO A PROVEEDOR';
		$data['precio']     = $mmonto;
		$data['iva']        = 0;
		$data['importe']    = $mmonto;
		$data['unidades']   = '';
		$data['fraccion']   = '';
		$data['almacen']    = '';
		$data['sucursal']   = '00';
		$data['departa']    = '97';
		$data['transac']    = $mtransac;
		$data['usuario']    = $this->session->userdata('usuario');
		$data['estampa']    = date('Y-m-d');
		$data['hora']       = date('H:i:s');
		$data['huerfano']   = '';
		$data['rif']        = '';
		$data['proveedor']  = '';
		$data['numfac']     = '';
		$data['fechafac']   = $mfecha;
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
		$data['exento']     = $mmonto;
		$data['reteica']    = 0;
		
		$this->db->insert('gitser', $data);
		
		//Graba en sprm
		$ndnumero = 'G'.$this->datasis->fprox_numero('ndpigtf',-1);
		
		$data=array();
		$data['tipo_doc'] = 'ND';
		$data['numero']   = $ndnumero;
		$data['cod_prv']  = $gser['proveed'];
		$data['nombre']   = $gser['nombre'];
		$data['fecha']    = date('Y-m-d');
		$data['monto']    = $mmonto;
		$data['impuesto'] = 0;
		$data['vence']    = date('Y-m-d');
		$data['observa1'] = 'PIGTF';
		$data['tipo_op']  = '';
		$data['reten']    = 0 ;
		$data['ppago']    = 0 ;
		$data['control']  = '';
		$data['cambio']   = 0 ;
		$data['mora']     = 0 ;
		$data['abonos']   = $mmonto;
		$data['transac']  = $mtransac;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['estampa']  = date('Y-m-d');
		$data['hora']     = date('H:i:s'); 
		
		$this->db->insert('sprm', $data);
			
		//$mSQL = "UPDATE sprm SET igtf = $igtfp WHERE transac = '$transac' AND tipo_doc = 'AB'";
		//$this->db->query($mSQL);
		
	}

	// Elimina mov en bancos
	function _rm_bmovgser($transac,$anula=true){
		$sel=array('codbanc','tipo_op','numero','monto');
		$this->db->select($sel);
		$this->db->from('bmov');
		$this->db->where('transac',$transac);

		$query = $this->db->get();
		foreach ($query->result() as $row){

			$this->db->where('codbanc', $row->codbanc);
			$this->db->where('tipo_op', $row->tipo_op);
			$this->db->where('numero' , $row->numero);
			$this->db->where('transac', $transac);

			if($row->tipo_op=='CH' && $anula){
				$data = array('anulado' => 'S');

				$this->db->update('bmov', $data);
			}else{
				$this->db->delete('bmov');
			}

			$cargo   =$row->codbanc;
			$totneto =$row->monto;
			$sp_fecha=date('Ymd');

			$this->datasis->actusal($cargo,$sp_fecha,$totneto);
		}
	}

	function ajaxsprv(){
		$rif=$this->input->post('rif');
		if($rif!==false){
			$dbrif=$this->db->escape($rif);
			$nombre=$this->datasis->dameval("SELECT nombre FROM provoca WHERE rif=$dbrif");
			if(empty($nombre))
				$nombre=$this->datasis->dameval("SELECT nombre FROM sprv WHERE rif=$dbrif");
			echo $nombre;
		}
	}

	function listo($error,$numero=null){
		if($error=='n'){
			$data['content'] = 'Transaccion completada ';
			if(!empty($numero)){
				$url='formatos/verhtml/';

				$data['content'] .= ', puede <a href="#" onclick="fordi.print();">imprimirla</a>';
				$data['content'] .= ' o '.anchor('finanzas/gser/index','Regresar');
				$data['content'] .= "<iframe name='fordi' src ='$url' width='100%' height='450'><p>Tu navegador no soporta iframes.</p></iframe>";
			}else{
				$data['content'] .= anchor('finanzas/gser/index','Regresar');
			}
		}else{
			$data['content'] = 'Lo siento pero hubo algun error en la transaccion, se genero un centinela '.anchor('finanzas/gser/index','Regresar');
		}
		$data['title']   = heading('Transferencias entre cajas');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	//
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$tipo_rete = $this->datasis->traevalor('CONTRIBUYENTE');
		$rif       = $this->datasis->traevalor('RIF');

		$fields = $this->db->field_data('gser');
		$url_pk = $this->uri->segment_array();
		$coun   = 0; 
		$pk     = array();
		foreach ($fields as $field){
			if($field->primary_key==1){
				$coun++;
				$pk[]=$field->name;
			}
		}
		$values = array_slice($url_pk,-$coun);
		$claves = array_combine (array_reverse($pk) ,$values );

		// Asegura la relacion por id en gitser
		$query="
			UPDATE gitser AS a
			JOIN gser AS b on a.numero=b.numero and a.fecha = b.fecha and a.proveed = b.proveed
			SET a.idgser=b.id
			WHERE a.id=".$claves['id'];
		$this->db->simple_query($query);

		$mSPRV=array(
			'tabla'   =>'sprv',
			'columnas'=> array('proveed' =>'Coodigo', 'nombre' => 'Nombre', 'rif'=>'Rif'),
			'filtro'  => array('proveed' =>'Codigo',  'nombre' => 'Nombre'),
			'retornar'=> array('proveed' =>'proveed', 'nombre' => 'nombre','tipo'=>'sprvtipo','reteiva'=>'sprvreteiva'),
			'script'  => array('post_sprv_modbus()'),
			'titulo'  => 'Buscar Proveedor');
		$bSPRV = $this->datasis->modbus($mSPRV);

		$do = new DataObject('gser');
		$do->pointer('sprv' ,'sprv.proveed=gser.proveed','sprv.tipo AS sprvtipo, sprv.reteiva AS sprvreteiva','left');
		$do->rel_one_to_many('gitser' ,'gitser' ,array('id'=>'idgser'));
		$do->rel_one_to_many('gereten','gereten',array('id'=>'idd'));
		$do->where_rel_one_to_many('gereten',array('gereten.origen','GSER'));
		//$do->rel_pointer('rete','rete','gereten.codigorete=rete.codigo','rete.pama1 AS retepama1');
		$do->order_by('gitser','gitser.id','asc');

		$edit = new DataDetails('Gastos', $do);
		if($edit->_status == 'show'){
			$edit->back_url = site_url('finanzas/gser/filteredgrid');
		}else{
			$edit->back_url = site_url('finanzas/gser/agregar');
		}

		$edit->set_rel_title('gitser','Gasto <#o#>');

		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->tipo_doc =  new dropdownField('Tipo', 'tipo_doc');
		$edit->tipo_doc->style='width:80px';
		$edit->tipo_doc->option('FC','Factura');
		$edit->tipo_doc->option('ND','N. Debito');
		$edit->tipo_doc->option('RE','Recibo');
		if($edit->_status=='show'){
			$edit->tipo_doc->option('XX','Anulado');
			$edit->tipo_doc->option('AD','Amortizacion');
			$edit->tipo_doc->option('GA','Gasto Agrupado');
		}

		$edit->ffactura = new DateonlyField('Fecha', 'ffactura','d/m/Y');
		$edit->ffactura->insertValue = date('Y-m-d');
		$edit->ffactura->size = 12;
		$edit->ffactura->rule = 'required';
		$edit->ffactura->calendar = false;

		$edit->fecha = new DateonlyField('Registro', 'fecha');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size = 12;
		$edit->fecha->rule = 'required';
		$edit->fecha->calendar = false;

		$edit->vence = new DateonlyField('Vence', 'vence','d/m/Y');
		$edit->vence->insertValue = date('Y-m-d');
		$edit->vence->size = 12;
		$edit->vence->calendar = false;

		$edit->compra = new inputField('Doc.Asociado','compra');
		$edit->compra->rule='max_length[8]';
		$edit->compra->size =10;
		$edit->compra->maxlength =8;

		$edit->afecta = new inputField('Doc.Afectado','afecta');
		$edit->afecta->rule='';
		$edit->afecta->size =10;

		$edit->numero = new inputField('Numero', 'serie');
		$edit->numero->size = 10;
		$edit->numero->maxlength=30;
		$edit->numero->autocomplete=false;
		$edit->numero->rule='condi_required|callback_chnumero|callback_chdupli|trim';

		$edit->proveed = new inputField('Proveedor','proveed');
		$edit->proveed->size = 6;
		$edit->proveed->append($bSPRV);
		$edit->proveed->rule= 'existesprv|required';

		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->option('VES','Bolivar');
		$edit->moneda->option('USD','US dolar');
		$edit->moneda->style='width:80px;';
		$edit->moneda->onchange='cmoneda()';

		$edit->cdolar  = new inputField('Cambio', 'cdolar');
		$edit->cdolar->size = 12;
		$edit->cdolar->css_class   = 'inputnum';
		$tasa = $this->datasis->tasafecha('','oficial');
		$edit->cdolar->insertValue = "$tasa";

		$edit->tercero = new inputField('Facturado a nombre de Tercero','tercero');
		$edit->tercero->size = 6;
		$edit->tercero->rule= 'existesprv';

		$edit->reteter = new inputField('Ret IVA Bs','reteter');
		$edit->reteter->rule = 'numeric|positive';
		$edit->reteter->size = 12;
		$edit->reteter->maxlength=17;
		$edit->reteter->css_class='inputnum';
		$edit->reteter->showformat ='decimal';
		$edit->reteter->autocomplete=false;
		$edit->reteter->type='inputhidden';

		$edit->nfiscal  = new inputField('Control Fiscal', 'nfiscal');
		$edit->nfiscal->size = 10;
		$edit->nfiscal->autocomplete=false;
		$edit->nfiscal->maxlength=20;

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->size = 30;
		$edit->nombre->maxlength=40;
		$edit->nombre->type='inputhidden';
		$edit->nombre->rule= 'required';

		$edit->sprvtipo = new hiddenField('','sprvtipo');
		$edit->sprvtipo->db_name = 'sprvtipo';
		$edit->sprvtipo->pointer = true;

		$edit->sprvreteiva = new hiddenField('','sprvreteiva');
		$edit->sprvreteiva->db_name = 'sprvreteiva';
		$edit->sprvreteiva->insertValue=($tipo_rete=='ESPECIAL' && strtoupper($rif[0])!='V') ? '75':'0';
		$edit->sprvreteiva->pointer = true;

		$edit->totpre  = new inputField('Sub.Total', 'totpre');
		$edit->totpre->size       = 12;
		$edit->totpre->css_class  = 'inputnum';
		$edit->totpre->readonly   = true;
		$edit->totpre->showformat = 'decimal';
		$edit->totpre->type       = 'inputhidden';

		$edit->totbruto= new inputField('Total', 'totbruto');
		$edit->totbruto->size       = 12;
		$edit->totbruto->css_class  = 'inputnum';
		$edit->totbruto->showformat = 'decimal';
		$edit->totbruto->type       = 'inputhidden';

		$edit->totiva = new inputField('Total IVA', 'totiva');
		$edit->totiva->css_class  = 'inputnum';
		$edit->totiva->size       = 12;
		$edit->totiva->showformat = 'decimal';
		$edit->totiva->type       = 'inputhidden';

		$edit->reteica = new inputField('Ret. ICA', 'reteica');
		$edit->reteica->css_class  = 'inputnum';
		$edit->reteica->when       = array('show');
		$edit->reteica->size       = 10;
		$edit->reteica->showformat = 'decimal';

		$edit->retesimple = new inputField('Ret', 'retesimple');
		$edit->retesimple->css_class  = 'inputnum';
		$edit->retesimple->when       = array('show');
		$edit->retesimple->size       = 10;
		$edit->retesimple->showformat ='decimal';

		$edit->codb1 = new dropdownField('Caja/Banco','codb1');
		$edit->codb1->option('','Ninguno');
		$edit->codb1->options("SELECT TRIM(codbanc) AS ind, CONCAT_WS('-',codbanc,banco,percepcion) AS label FROM banc WHERE activo='S' AND codbanc<>'00' ORDER BY codbanc");
		$edit->codb1->rule     = 'max_length[5]|callback_chcodb|condi_required';
		$edit->codb1->style    = 'width:120px';
		$edit->codb1->onchange = "esbancaja(this.value)";

		$edit->fondo = new dropdownField('Fondo','fondo');
		$edit->fondo->option('','Ninguno');
		$edit->fondo->options("SELECT TRIM(codbanc) AS ind, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE activo='S' AND codbanc<>'00' AND tbanco='FO' ORDER BY codbanc");
		$edit->fondo->style = 'width:170px';

		$edit->tipo1 =  new dropdownField('Tipo', 'tipo1');
		$edit->tipo1->option('' ,'Ninguno');
		$edit->tipo1->option('D','N.Debito');
		$edit->tipo1->option('C','Cheque');
		$edit->tipo1->rule ='condi_required|callback_chtipoe';
		$edit->tipo1->style='width:70px';

		$edit->cheque1 = new inputField('N&uacute;mero','cheque1');
		$edit->cheque1->rule = 'condi_required|callback_chobliganumerog';
		$edit->cheque1->size = 12;
		$edit->cheque1->maxlength=20;

		$edit->benefi = new inputField('Beneficiario','benefi');
		$edit->benefi->size = 41;
		$edit->benefi->maxlength=50;

		$edit->monto1= new inputField('Contado', 'monto1');
		$edit->monto1->rule         = 'numeric|positive';
		$edit->monto1->size         = 12;
		$edit->monto1->css_class    = 'inputnum';
		$edit->monto1->onkeyup      = 'contado()';
		$edit->monto1->rule         = 'condi_required|callback_chmontocontado|positive';
		$edit->monto1->autocomplete = false;
		$edit->monto1->showformat   = 'decimal';

		$edit->igtf= new inputField('IGTF', 'igtf');
		$edit->igtf->rule       = 'numeric|positive';
		$edit->igtf->size       = 12;
		$edit->igtf->css_class  = 'inputnum';
		//$edit->igtf->onkeyup='contado()';
		//$edit->igtf->rule = 'condi_required|callback_chmontocontado|positive';
		$edit->igtf->autocomplete = false;
		$edit->igtf->showformat   = 'decimal';

		$edit->credito= new inputField('Cr&eacute;dito', 'credito');
		$edit->credito->rule = 'numeric|positive';
		$edit->credito->size = 12;
		$edit->credito->showformat ='decimal';
		$edit->credito->css_class='inputnum';
		$edit->credito->onkeyup='ccredito()';
		$edit->credito->autocomplete=false;
		//$edit->credito->readonly=true;

		$edit->reten = new inputField('Ret. ISLR','reten');
		$edit->reten->rule = 'numeric|positive';
		$edit->reten->size = 12;
		$edit->reten->maxlength=17;
		$edit->reten->css_class='inputnum';
		//$edit->reten->when=array('show');
		$edit->reten->showformat ='decimal';
		$edit->reten->type='inputhidden';

		$edit->reteiva = new inputField('Retencion de IVA','reteiva');
		$edit->reteiva->size = 12;
		$edit->reteiva->maxlength=17;
		$edit->reteiva->rule = 'callback_chreteiva';
		$edit->reteiva->onchange ='totalizar()';
		$edit->reteiva->css_class='inputnum';
		$edit->reteiva->showformat ='decimal';
		$edit->reteiva->autocomplete=false;
		//$edit->reteiva->onkeyup="reteiva()";

		$edit->cnd = new checkboxField('IVA Deducible', 'cnd', 'S','N');
		$cnd = $this->datasis->traevalor('GSERCND','Valor por defecto en cnd');
		$edit->cnd->insertValue = 'S';
		if ($cnd == 'N') $edit->cnd->insertValue = 'N';

		$edit->cargaidb = new checkboxField('Cargar IDB', 'cargaidb', 'S','N');
		$edit->cargaidb->insertValue = 'S';

/*
		$edit->reteica = new inputField('Ret. ICA','reteica');
		$edit->reteica->size = 10;
		$edit->reteica->maxlength=17;
		//$edit->reteica->rule = 'callback_chreteiva';
		$edit->reteica->css_class='inputnum';
		$edit->reteica->when=array('show');
*/
		$edit->totneto = new inputField('Monto Neto','totneto');
		$edit->totneto->rule = 'numeric|positive';
		$edit->totneto->size = 12;
		$edit->totneto->maxlength=17;
		$edit->totneto->css_class='inputnum';
		$edit->totneto->readonly=true;
		$edit->totneto->showformat ='decimal';
		//$edit->totneto->type='inputhidden';

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$vreduiva = $this->datasis->traevalor('REDUIVA','Aplica reduccion del iva');
		if($vreduiva=='S'){
			$edit->pelectro = new checkboxField('Rebaja IVA', 'pelectro', 'S','N');
			$edit->pelectro->insertValue = 'N';
			$edit->pelectro->rule        = 'enum[S,N]';
			$edit->pelectro->onchange    = 'man_reduiva = false;aplivatar(true);';

			$edit->reduiva = new inputField('', 'reduiva');
			$edit->reduiva->type='inputhidden';
			$edit->reduiva->insertValue = '0';
			$edit->reduiva->showformat = 'integer';

			$edit->rebamonto = new inputField('','rebamonto');
			$edit->rebamonto->type='inputhidden';
			$edit->rebamonto->insertValue = '0';
			$edit->rebamonto->showformat = 'decimal';
		}

		//-------------------------------\\
		//   Campos para el detalle 1
		$edit->codigo = new inputField('Codigo <#o#>', 'codigo_<#i#>');
		$edit->codigo->size=7;
		$edit->codigo->db_name='codigo';
		//$edit->codigo->append($btn);
		$edit->codigo->rule  = 'required|existemgas';
		$edit->codigo->rel_id= 'gitser';

		$edit->descrip = new inputField('Descripcion <#o#>', 'descrip_<#i#>');
		$edit->descrip->size=40;
		$edit->descrip->db_name='descrip';
		$edit->descrip->maxlength=50;
		$edit->descrip->rel_id='gitser';

		$edit->precio = new inputField('Precio <#o#>', 'precio_<#i#>');
		$edit->precio->db_name='precio';
		$edit->precio->css_class='inputnum';
		$edit->precio->size=12;
		//$edit->precio->rule='required|positive';
		$edit->precio->rule='required';
		$edit->precio->rel_id='gitser';
		$edit->precio->autocomplete=false;
		$edit->precio->onkeyup='importe(<#i#>)';
		$edit->precio->showformat ='decimal';


		$ffecha=$edit->get_from_dataobjetct('ffactura');
		$ivas = $this->datasis->ivaplica(($ffecha==false)? null : $ffecha);
		$edit->tasaiva =  new dropdownField('IVA <#o#>', 'tasaiva_<#i#>');
		$edit->tasaiva->option($ivas['tasa']     ,nformat($ivas['tasa'],2).'%');
		$edit->tasaiva->option($ivas['redutasa'] ,nformat($ivas['redutasa'],2).'%');
		$edit->tasaiva->option($ivas['sobretasa'],nformat($ivas['sobretasa'],2).'%');
		$edit->tasaiva->option('0.00',nformat(0).'%');
		//$edit->tasaiva->rule='positive';
		$edit->tasaiva->style='30px';
		$edit->tasaiva->rel_id ='gitser';
		$edit->tasaiva->db_name='tasaiva';
		$edit->tasaiva->onchange ='importe(<#i#>)';

		$edit->iva = new inputField('importe <#o#>', 'iva_<#i#>');
		$edit->iva->db_name='iva';
		$edit->iva->css_class='inputnum';
		$edit->iva->rel_id   ='gitser';
		$edit->iva->size=12;
		//$edit->iva->rule='positive|callback_chretiva';
		$edit->iva->rule='callback_chretiva';
		$edit->iva->onkeyup='valida(<#i#>)';
		$edit->iva->showformat ='decimal';
		//$edit->iva->type='inputhidden';

		$edit->importe = new inputField('importe <#o#>', 'importe_<#i#>');
		$edit->importe->db_name='importe';
		$edit->importe->css_class='inputnum';
		$edit->importe->rel_id   ='gitser';
		$edit->importe->size=12;
		$edit->importe->onkeyup='valida(<#i#>)';
		$edit->importe->showformat ='decimal';
		$edit->importe->type='inputhidden';

		$edit->departa =  new dropdownField('Departamento <#o#>', 'departa_<#i#>');
		$edit->departa->option( '', 'Seleccionar' );
		$edit->departa->options("SELECT TRIM(depto) AS codigo, CONCAT_WS('-',depto,TRIM(descrip)) AS label FROM dpto WHERE tipo IN ('G','A') ORDER BY depto");
		$edit->departa->db_name  = 'departa';
		$edit->departa->rule     = 'required';
		$edit->departa->style    = 'width:70px';
		$edit->departa->rel_id   = 'gitser';
		$edit->departa->onchange='gdeparta(this.value)';

		$edit->sucursal =  new dropdownField('Sucursal <#o#>', 'sucursal_<#i#>');
		$edit->sucursal->options('SELECT codigo,codigo AS sucursal FROM sucu ORDER BY codigo');
		$edit->sucursal->db_name='sucursal';
		$edit->sucursal->rule     = 'required';
		$edit->sucursal->style    = 'width:50px';
		$edit->sucursal->title    = 'Sucursal';
		$edit->sucursal->rel_id   = 'gitser';
		$edit->sucursal->onchange = 'gsucursal(this.value)';

		$edit->cargo =  new dropdownField('Cargo <#o#>', 'cargo_<#i#>');
		$edit->cargo->option( '', 'Seleccionar' );
		$edit->cargo->options("SELECT id, CONCAT(codigo,' ',nombre) nombre FROM usol WHERE activo='S' ORDER BY codigo");
		$edit->cargo->db_name    = 'gcargo';
		$edit->cargo->style      = 'width:50px';
		$edit->cargo->title      = 'Cargo';
		$edit->cargo->rel_id     = 'gitser';
		$edit->cargo->onchange   = 'gcargo(this.value)';

		$edit->ivater = new checkboxField('ivater','ivater_<#i#>','S','N');
		$edit->ivater->insertValue = 'N';
		$edit->ivater->rel_id ='gitser';
		$edit->ivater->rule   ='max_length[1]|enum[S,N]';
		$edit->ivater->db_name='ivater';
		$edit->ivater->style   ='display:none';
		$edit->ivater->title   ='Tildar si aplica retencion a tercero';
		$edit->ivater->onchange='totalizar()';
		//================= Fin de campos para detalle =================


		//------------------------------------\\
		//   Campos para el detalle reten
		$edit->codigorete = new dropdownField('','codigorete_<#i#>');
		$edit->codigorete->option('','Seleccionar');
		$edit->codigorete->options('SELECT TRIM(codigo) AS codigo,TRIM(CONCAT_WS("-",tipo,codigo,activida)) AS activida FROM rete WHERE activo="S" ORDER BY tipo,codigo');
		$edit->codigorete->db_name='codigorete';
		$edit->codigorete->rule   ='max_length[4]';
		$edit->codigorete->style  ='width: 300px';
		$edit->codigorete->rel_id ='gereten';
		$edit->codigorete->onchange='post_codigoreteselec(<#i#>,this.value)';

		$edit->fpromo = new dropdownField('','fpromo');
		$edit->fpromo->option('','Seleccionar');
		$edit->fpromo->options('SELECT proveed AS fp,TRIM(CONCAT_WS("-",proveed,nombre)) AS label FROM sprv WHERE fp="S" ORDER BY proveed');
		$edit->fpromo->db_name='fp';
		$edit->fpromo->rule   ='max_length[5]';
		$edit->fpromo->style  ='width: 200px';
	
		$edit->itorigen = new autoUpdateField('origen','GSER','GSER');
		$edit->itorigen->rel_id ='gereten';

		$edit->base = new inputField('base','base_<#i#>');
		$edit->base->db_name='base';
		$edit->base->rule='numeric'; //|positive';
		$edit->base->css_class='inputnum';
		$edit->base->size =12;
		$edit->base->autocomplete=false;
		$edit->base->rel_id    ='gereten';
		$edit->base->maxlength =17;
		$edit->base->onkeyup   ='importerete(<#i#>)';
		$edit->base->showformat ='decimal';

		$edit->porcen = new inputField('porcen','porcen_<#i#>');
		$edit->porcen->db_name='porcen';
		$edit->porcen->rule='max_length[5]|numeric'; //|positive';
		$edit->porcen->css_class='inputnum';
		$edit->porcen->size =7;
		$edit->porcen->rel_id    ='gereten';
		$edit->porcen->readonly  = true;
		$edit->porcen->maxlength =5;
		$edit->porcen->showformat ='decimal';
		$edit->porcen->type='inputhidden';

		$edit->monto = new inputField('monto','monto_<#i#>');
		$edit->monto->db_name='monto';
		$edit->monto->rule='numeric'; //|positive';
		$edit->monto->css_class='inputnum';
		$edit->monto->rel_id    ='gereten';
		$edit->monto->size =13;
		$edit->monto->readonly  = true;
		$edit->monto->maxlength =17;
		$edit->monto->showformat ='decimal';
		$edit->monto->type='inputhidden';

		$edit->terceroi = new checkboxField('terceroi','terceroi_<#i#>','S','N');
		$edit->terceroi->insertValue = 'N';
		$edit->terceroi->rel_id ='gereten';
		$edit->terceroi->rule   ='max_length[1]|enum[S,N]';
		$edit->terceroi->db_name='tercero';
		$edit->terceroi->style   ='display:none';
		$edit->terceroi->title   ='Tildar si aplica retencion a tercero';

		$edit->itorigen = new autoUpdateField('origen','GSER','GSER');
		$edit->itorigen->rel_id ='gereten';
		//----------------------------------\\
		// Fin de campos para detalle

		$edit->buttons('add_rel');

		$edit->on_save_redirect=false;
		$edit->build();

		if($edit->on_success()){
			$rt=array('status' =>'A', 'mensaje'=>'Registro guardado', 'pk'=>$edit->_dataobject->pk);
			echo json_encode($rt);
			//return;
		}else{
			if($this->genesal){
				$ffecha=$edit->get_from_dataobjetct('ffactura');
				$conten['alicuota'] = $this->datasis->ivaplica(($ffecha==false)? null : $ffecha);
				$conten['form']     =& $edit;
				$conten['solo']     = $this->solo;

				if($this->solo){
					$this->load->view('view_gser', $conten);
				} else {
					$data['script']  = script('jquery.js');
					$data['script'] .= script('jquery-ui.js');
					$data['script'] .= script('plugins/jquery.numeric.pack.js');
					$data['script'] .= script('plugins/jquery.floatnumber.js');
					$data['script'] .= script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
					//$data['script'] .= phpscript('nformat.js');
					$data['head']    = $this->rapyd->get_head();
					$data['head']   .= style('redmond/jquery-ui-1.8.1.custom.css');
					$data['content'] = $this->load->view('view_gser', $conten, true);
					$data['title']   = heading('Gastos');
					$this->load->view('view_ventanas', $data);
				}


			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=> html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string)),
					'pk'     =>''
				);
				echo json_encode($rt);
				//return true;
			}
		}
	}

	//******************************************************************
	//Calcula las retenciones para enviarlas por ajax
	function calcularete(){
		$post    = $_POST;

		if(!isset($post['proveed'])){
			return;
		}
		$proveed = $post['proveed'];

		$data=array();
		foreach($post as $ind=>$val){
			$subject = 'abcdef';
			$pattern = '/^def/';
			if(preg_match('/^codigo_(?P<id>\d+)+/',$ind, $match)>0){
				$id=$match['id'];
				$pivot=array('codigo'=>$post['codigo_'.$id] , 'monto'=>$post['precio_'.$id]);
				$data[]=$pivot;
			}
		}

		$tiposprv= $this->datasis->dameval('SELECT tipo FROM sprv WHERE proveed='.$this->db->escape($proveed));
		$campo   = ($tiposprv=='1')? 'retej' : 'reten';

		$greten=$pgreten=array();
		foreach($data as $cgas){
			$codigo = $cgas['codigo'];
			$precio = $cgas['monto'];
			$mmsql="SELECT b.codigo ,a.descrip, b.base1,b.tari1,b.activida,b.pama1
						FROM mgas AS a
						LEFT JOIN rete AS b ON a.${campo}=b.codigo
					WHERE a.codigo=".$this->db->escape($codigo)." LIMIT 1";

			$fila=$this->datasis->damerow($mmsql);
			if(!empty($fila['pama1'])){
				if($precio>=$fila['base1']){
					$itbase= $precio*($fila['base1']/100);
					$itret = $itbase*($fila['tari1']/100);
					if($itret>0){
						$gind=$fila['codigo'];
						if(isset($pgreten[$gind])){
							$pgreten[$gind][0]+= $itbase;
							$pgreten[$gind][2]+= $itret;
						}else{
							$pgreten[$gind]= array($itbase,$fila['tari1'],$itbase*$fila['tari1']/100);
						}

					}
				}
			}
		}
		$pivot=array();
		if(count($pgreten)>0){
			foreach($pgreten as $ind=>$vals){
				$pivot['codigo']= $ind;
				$pivot['base']  = round($vals[0],2);
				$pivot['porcen']= round($vals[1],2);
				$pivot['monto'] = round($vals[2],2);
				$greten[]=$pivot;
			}

		}
		echo json_encode($greten);
	}

	function mgserdataedit(){
		$this->rapyd->load('dataedit');
		$this->rapyd->uri->keep_persistence();

		$sprv=array(
			'tabla'   =>'sprv',
			'columnas'=>array(
			'proveed' =>'Codigo Proveedor',
			'nombre'=>'Nombre',
			'rif'=>'RIF'),
			'filtro'  =>array('proveed'=>'Codigo Proveedor','nombre'=>'Nombre'),
			'retornar'=>array('proveed'=>'proveed','nombre'=>'nombre'),
			'titulo'  =>'Buscar Proveedor');

		$bsprv=$this->datasis->modbus($sprv);

		$edit = new DataEdit('Correccion','gser');
		//$edit->back_save  =true;
		//$edit->back_cancel=true;
		$edit->back_cancel_save=true;
		$edit->pre_process( 'create','_pre_mgsercreate' );
		$edit->pre_process( 'update','_pre_mgserupdate' );
		$edit->post_process('update','_post_mgserupdate');
		$edit->back_url = 'finanzas/gser';

		$edit->fecha = new dateonlyField('Fecha Recepcion', 'fecha');
		$edit->fecha->size = 10;
		$edit->fecha->rule= 'required';

		$edit->ffactura = new dateonlyField('Fecha Documento', 'ffactura');
		$edit->ffactura->size = 10;
		$edit->ffactura->rule= 'required';

		$edit->vence = new dateonlyField('Fecha Vencimiento', 'vence');
		$edit->vence->size = 10;
		$edit->vence->rule= 'required';

		$edit->serie = new inputField('Numero', 'serie');
		$edit->serie->size = 20;
		$edit->serie->rule= 'required|trim';
		$edit->serie->maxlength=40;

		$edit->nfiscal = new inputField('Control Fiscal', 'nfiscal');
		$edit->nfiscal->size = 20;
		$edit->nfiscal->rule= 'required|max_length[12]|trim';
		$edit->nfiscal->maxlength=20;

		$edit->proveed = new inputField('Codigo', 'proveed');
		$edit->proveed->size =8;
		$edit->proveed->maxlength=5;
		$edit->proveed->append($bsprv);
		$edit->proveed->rule = 'required|trim';
		//$edit->proveed->group='Datos Proveedor';

		$edit->nombre = new inputField('Nombre ', 'nombre');
		$edit->nombre->size =  50;
		$edit->nombre->maxlength=40;
		$edit->nombre->readonly = true;
		$edit->nombre->rule= 'required';
		//$edit->nombre->group='Datos Proveedor';

		$edit->codb1 = new inputField('Codigo del banco', 'codb1');
		$edit->codb1->mode='autohide';
		$edit->codb1->group='Datos finacieros';

		$edit->tipo1 = new dropdownField('Tipo de operacion', 'tipo1');
		$edit->tipo1->option('N','Nota de debito');
		$edit->tipo1->option('C','Cheque');
		$edit->tipo1->mode='autohide';
		$edit->tipo1->group='Datos finacieros';

		$edit->cheque1 = new inputField('Numero', 'cheque1');
		$edit->cheque1->mode='autohide';
		$edit->cheque1->group='Datos finacieros';

		$edit->totpre = new inputField('Monto neto', 'totpre');
		$edit->totpre->mode='autohide';
		$edit->totpre->group='Montos';
		$edit->totpre->size =12;

		$edit->totiva = new inputField('Impuesto', 'totiva');
		$edit->totiva->mode='autohide';
		$edit->totiva->group='Montos';

		$edit->credito = new inputField('Monto a Credito', 'credito');
		$edit->credito->mode='autohide';
		$edit->credito->group='Montos';

		$edit->totbruto = new inputField('Monto total', 'totbruto');
		$edit->totbruto->mode='autohide';
		$edit->totbruto->group='Montos';

		$edit->buttons('save');
		$edit->build();

		$conten['form']  =&  $edit;
		$data['content'] = $this->load->view('view_gsermgser', $conten,true);

		//$data['content'] = $edit->output;
		$data['head']    = $this->rapyd->get_head();
		$data['title']   = heading('Correccion de Egresos');
		$this->load->view('view_ventanas', $data);
	}

	function _pre_mgserupdate($do){
		$serie   = $do->get('serie');
		$nnumero = substr($serie,-8);
		$do->set('numero',$nnumero);
	}

	function _post_mgserupdate($do) {
		$fecha     = $this->db->escape($do->get('fecha'));
		$vence     = $this->db->escape($do->get('vence'));
		$proveed   = $this->db->escape($do->get('proveed'));
		$nombre    = $this->db->escape($do->get('nombre'));
		$transac   = $do->get('transac');
		$dbtransac = $this->db->escape($transac);
		$numero    = $this->db->escape($do->get('numero'));

		$update="UPDATE gser SET serie=$numero WHERE transac=$dbtransac";
		$this->db->query($update);

		$update2="UPDATE gitser SET fecha=$fecha, proveed=$proveed,numero=${numero} WHERE transac=${dbtransac}";
		$this->db->query($update2);

		//MODIFICA SPRM
		$update3="UPDATE sprm SET fecha=$fecha,vence=$vence, numero=${numero}, cod_prv=${proveed},nombre=$nombre WHERE tipo_doc='FC' AND transac=${dbtransac}";
		$this->db->query($update3);

		//MODIFICA BMOV
		$update4="UPDATE bmov SET fecha=$fecha, numero=${numero}, codcp=${proveed},nombre=${nombre} WHERE clipro='P' AND transac=${dbtransac}";
		$this->db->query($update4);

		//MODIFICA RIVA
		$update5="UPDATE riva SET fecha=${fecha}, numero=${numero},clipro=${proveed},nombre=${nombre} WHERE transac=${dbtransac}";
		$this->db->query($update5);

		logusu('GSER',"Gasto ${numero} CAMBIADO");
		return true;
	}

	function _pre_mgsercreate($do){
		return false;
	}

	//******************************************************************
	// Antes de guardar
	function _pre_insert($do){
		$fecha    = $do->get('fecha');
		$usuario  = $do->get('usuario');
		$proveed  = trim($do->get('proveed'));
		$ffecha   = $do->get('ffactura');
		$codb1    = $do->get('codb1');
		$tipo1    = $do->get('tipo1');
		$benefi   = $do->get('benefi');
		$nombre   = $do->get('nombre');
		$nfiscal  = $do->get('nfiscal');
		$tipo_doc = $do->get('tipo_doc');
		$monto1   = floatval($do->get('monto1'));
		$serie    = $do->get('serie');
		$fondo    = $do->get('fondo');
		$tercero  = trim($do->get('tercero'));
		$fpromo  = $do->get('fp');
		$moneda   = $do->get('moneda');
		$cdolar   = $do->get('cdolar');
		$igtf     = $do->get('igtf');
		$igtf     = floatval($igtf);

		// Asegura que el proveedor sea Especial
		$especial = $this->datasis->dameval('SELECT fiscal FROM sprv WHERE proveed='.$this->db->escape($proveed));
		if ( $especial <> 'E'){
			$igtf = 0;
			$do->set('igtf',$igtf);
		}

		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$reduiva = floatval($do->get('reduiva'));
		}else{
			$reduiva = 0;
		}

		if($tercero==$proveed){
			$do->error_message_ar['pre_ins'] = $do->error_message_ar['insert']='El tercero debe ser diferente al proveedor.';
			return false;
		}

		if($tipo_doc=='FC' || $tipo_doc=='RE'){
			$do->set('afecta','');
		}

		if(empty($serie) && ($tipo_doc='ND' || $tipo_doc='RE')){
			//$serie = $this->datasis->fprox_numero('ngser');
			$serie = $this->datasis->fprox_numero('num_nd');
			$do->set('serie',$serie);
		}

		if(empty($serie) && $tipo_doc='FC'){
			$serie = $this->datasis->fprox_numero('ngser');
			$do->set('serie',$serie);
		}

		if(empty($serie) && $tipo_doc='RE'){
			$serie = $this->datasis->fprox_numero('ngser');
			$do->set('serie',$serie);
		}

		$numero  = trim(substr($serie,-8));
		$do->set('numero',$numero);

		$dbproveed = $this->db->escape($proveed);
		$dbnumero  = $this->db->escape($numero);
		$dbtipo_doc= $this->db->escape($tipo_doc);

		$rivaex  = $this->input->post('_rivaex');
		if(empty($monto1)){
			$monto1 = 0;
		}else{
			$monto1 = floatval($monto1);
		}

		$_tipo = common::_traetipo($codb1);

		if(empty($benefi) && $tipo1=='C'){
			$do->set('benefi',$nombre);
		}

		if(strlen($nfiscal)==0){
			$do->set('nfiscal',$numero);
		}

		if($_tipo=='CAJ'){
			$nn=$this->datasis->banprox($codb1);
			$do->set('cheque1',$nn);
		}else{
			if(!empty($codb1)){
				$cheque=$do->get('cheque1');
				$cheque=str_pad($cheque, 12, '0', STR_PAD_LEFT);
				$do->set('cheque1',$cheque);
			}
		}

		$mSQL='SELECT COUNT(*) AS cana FROM gser WHERE proveed='.$dbproveed.' AND numero='.$dbnumero.' AND fecha='.$this->db->escape($fecha).' AND tipo_doc='.$dbtipo_doc;
		$ca  =$this->datasis->dameval($mSQL);
		$ca  =intval($ca);
		if($ca>0){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['insert']='Al parecer ya esta registrado un gasto con la misma fecha de recepcion, numero y proveedor.';
			return false;
		}

		$ttercero=false;
		//Totaliza las retenciones (exepto la de iva)
		$retemonto=$rete_cana_vacio=$retebase=0;
		$rete_cana=$do->count_rel('gereten');
		for($i=0;$i<$rete_cana;$i++){
			$codigorete = $do->get_rel('gereten','codigorete',$i);
			if(!empty($codigorete)){
				if(empty($tercero)){
					$do->set_rel('gereten','tercero', 'N',$i);
				}else{
					$itter = $do->get_rel('gereten','tercero',$i);
					if($itter=='S') $ttercero=true;
				}
				$importe = floatval($do->get_rel('gereten','base'  ,$i));
				$monto   = floatval($do->get_rel('gereten','monto' ,$i));
				$porcen  = $do->get_rel('gereten','porcen',$i);

				$do->set_rel('gereten','numero'  ,$serie  ,$i);
				$do->set_rel('gereten','origen'  ,'GSER'  ,$i);
				$do->set_rel('gereten','proveed',$proveed ,$i);
				$retemonto += $monto;
				$retebase  += $importe;
			}else{
				$rete_cana_vacio++;
			}
		}

		$do->set('reten',$retemonto);
		if($rete_cana_vacio==$rete_cana){
			$do->unset_rel('gereten'); //si no hay retencion elimina la relacion
		}elseif($rete_cana-$rete_cana_vacio == 1){
			//Cuando la retencion es una sola
			$do->set('creten',$codigorete);
			$do->set('breten',$importe   );
			$do->set('preten',$porcen    );
		}
		$retemonto=round($retemonto,2);
		//Fin de las retenciones exepto iva

		$ivat = $subt=$total=0;
		$tasa = $reducida=$sobretasa=$montasa=$monredu=$monadic=$exento=0;
		$con  = $this->datasis->ivaplica($ffecha);
		$t=$con['tasa'];$rt=$con['redutasa'];$st=$con['sobretasa'];

		$cana=$do->count_rel('gitser');
		for($i=0;$i<$cana;$i++){
			if(empty($tercero)){
				$do->set_rel('gitser','ivater', 'N',$i);
			}else{
				$itter = $do->get_rel('gitser','ivater',$i);
				if($itter=='S') $ttercero=true;
			}

			$codigo = $do->get_rel('gitser','codigo',          $i);
			$auxt   = floatval($do->get_rel('gitser','tasaiva',$i));
			$precio = floatval($do->get_rel('gitser','precio', $i));
			$iva    = floatval($do->get_rel('gitser','iva',    $i));

			$importe=round($iva+$precio,2);
			$total += $importe;
			$subt  += $precio;

			$do->set_rel('gitser','iva'    ,round($iva,2),$i);
			$do->set_rel('gitser','importe',$importe,$i);
			$ivat += round($iva,2);

			if($auxt-$t==0){
				$tasa    += $iva;
				$montasa += $precio;
			}elseif($auxt-$rt==0){
				$reducida+=$iva;
				$monredu +=$precio;
			}elseif($auxt-$st==0){
				$sobretasa+=$iva;
				$monadic  +=$precio;
			}elseif($auxt==0){
				$exento+=$precio;
			}else{
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Alicuotas no reconocida '.$auxt;
				return false;
			}
		}
		if($montasa==0 && $reduiva>0){
			$do->set('reduiva',0);
			$reduiva = 0;
		}

		$ivat = round($ivat,2);
		$rebamonto = round($montasa*$reduiva/100,2);
		$do->set('rebamonto',$rebamonto);

		if($retebase-$subt>0.01){
			$do->error_message_ar['pre_ins'] ='El monto base de la retencion no puede ser mayor que la base de la factura';
			return false;
		}

		if(!empty($tercero) && !$ttercero){
			$do->error_message_ar['pre_ins'] ='Selecciono un tercero pero no tiene efectos aplicados al tercero';
			return false;
		}

		//Calcula la retencion del iva si aplica
		$rif      = strtoupper(trim($this->datasis->traevalor('RIF')));
		$contribu = strtoupper($this->datasis->traevalor('CONTRIBUYENTE'));
		if($contribu=='ESPECIAL' && $rif[0]!='V' &&  $rivaex!='S'){
			$prete=$this->datasis->dameval('SELECT reteiva FROM sprv WHERE proveed='.$dbproveed);
			if(is_null($prete)){
				$prete=75;
			}else{
				$prete=floatval($prete);
			}
			$reteiva=($ivat-$rebamonto)*$prete/100;
		}else{
			$reteiva=$prete=0;
		}
		$reteiva=round($reteiva,2);
		$do->set('reteiva', $reteiva);
		//Fin del calculo de la retencion de iva

		//Chequea que el monto retenido no sea mayor a la base del gasto
		if($retemonto+$reteiva-$rebamonto>$subt){
			$do->error_message_ar['pre_ins'] = $do->error_message_ar['insert']='No se puede cargar un gasto cuyas retenciones sean mayores a la base del mismo.';
			return false;
		}

		//Calcula los totales
		$atotneto = floatval($do->get('totneto'));
		$totneto=$total-$retemonto-$reteiva-$rebamonto;
		$do->set('totpre'  ,$subt );
		$do->set('totbruto',$total);
		$do->set('totiva'  ,$ivat );

		//Ajuste por problemas de decimas
		if(($atotneto-$totneto)!=0){
			$do->set('totneto' ,$totneto);
			if($atotneto==$monto1){
				$do->set('monto1'  ,$totneto);
				$monto1=$totneto;
			}
		}
		//Fin del ajuste por decimas
		$credito = $totneto-$monto1;
		$do->set('credito' ,$credito);

		//Verifica que no este repetido en CxP
		if($credito>0){
			$mSQL="SELECT COUNT(*) AS cana FROM sprm WHERE cod_prv=${dbproveed} AND tipo_doc=${dbtipo_doc} AND numero=${dbnumero}";
			$ca=$this->datasis->dameval($mSQL);
			$ca=intval($ca);
			if($ca>0){
				$do->error_message_ar['pre_ins'] = $do->error_message_ar['insert']='Ya existe un documento igual en Cuentas por Pagar '.$tipo_doc.$numero;
				return false;
			}
		}
		//Fin validaciones

		// Calcula montos segun tipo de moneda
		// Ajusta los montos segun la Moneda
		if ($moneda =='USD') {
			$totpre    = round($do->get('totpre')*$cdolar,2);
			$totiva    = round($do->get('totiva')*$cdolar,2);
			$totbruto  = round($do->get('totbruto')*$cdolar,2);
			$reten     = round($do->get('reten')*$cdolar,2);
			$totneto   = round($do->get('totneto')*$cdolar,2);
			$credito   = round($do->get('credito')*$cdolar,2);
			$monto1    = round($do->get('monto1')*$cdolar,2);

			$totpred   = $do->get('totpre');
			$totivad   = $do->get('totiva');
			$totbrutod = $do->get('totbruto');
			$totnetod  = $do->get('totneto');
			$creditod  = $do->get('credito');
			$monto1d   = $do->get('monto1');
		} else {
			$totpre    = $do->get('totpre');
			$totiva    = $do->get('totiva');
			$totbruto  = $do->get('totbruto');
			$reten     = $do->get('reten');
			$totneto   = $do->get('totneto');
			$credito   = $do->get('credito');
			$monto1    = $do->get('monto1');

			$totpred   = round($do->get('totpre')/$cdolar,2);
			$totivad   = round($do->get('totiva')/$cdolar,2);
			$totbrutod = round($do->get('totbruto')/$cdolar,2);
			$totnetod  = round($do->get('totneto')/$cdolar,2);
			$creditod  = round($do->get('credito')/$cdolar,2);
			$monto1d   = round($do->get('monto1')/$cdolar,2);
		}
		$do->set('totpre',   $totpre);
		$do->set('totiva',   $totiva);
		$do->set('totbruto', $totbruto);
		$do->set('reten',    $reten);
		$do->set('totneto',  $totneto);
		$do->set('credito',  $credito);
		$do->set('monto1',   $monto1);

		$do->set('totpred',   $totpred);
		$do->set('totivad',   $totivad);
		$do->set('totbrutod', $totbrutod);
		$do->set('totnetod',  $totnetod);
		$do->set('creditod',  $creditod);
		$do->set('monto1d',   $monto1d);

		if ($moneda =='USD') {
			for($i=0;$i<$cana;$i++){
				$precio  = $do->get_rel('gitser','precio',  $i);
				$iva     = $do->get_rel('gitser','iva',     $i);
				$importe = $do->get_rel('gitser','importe', $i);
				
				$do->set_rel('gitser','precio', round($precio*$cdolar,2), $i);
				$do->set_rel('gitser','iva',    round($iva   *$cdolar,2), $i);
				$do->set_rel('gitser','importe',round($importe*$cdolar,2),$i);
			}
			$do->set('reten',   round($retemonto*$cdolar,2));
			$do->set('reteiva', round($reteiva*$cdolar,2));

			$rete_cana=$do->count_rel('gereten');
			for($i=0;$i<$rete_cana;$i++){
				$codigorete = $do->get_rel('gereten','codigorete',$i);
				if(!empty($codigorete)){
					$importe = floatval($do->get_rel('gereten','base'  ,$i));
					$monto   = floatval($do->get_rel('gereten','monto' ,$i));
					
					$do->set_rel('gereten','base',   $importe*$cdolar,$i);
					$do->set_rel('gereten','monto',  $monto*$cdolar,  $i);
					$do->set_rel('gereten','based',  $importe, $i);
					$do->set_rel('gereten','montod', $monto,   $i);
				}
			}

		}
		// Fin de cambio de moneda


		//Calcula la tasa particulares
		$teriva = 0;
		$this->arr_ter = array(
			'tasa'     =>0, 'montasa'  =>0,
			'reducida' =>0, 'monredu'  =>0,
			'sobretasa'=>0, 'monadic'  =>0,
			'exento'   =>0, 'reteiva'  =>0,
		);
		$trans=$this->datasis->fprox_numero('ntransa');
		$do->set('transac',$trans);
		for($i=0;$i<$cana;$i++){
			$ivater = $do->get_rel('gitser','ivater' ,$i);
			$auxt   = $do->get_rel('gitser','tasaiva',$i);
			$precio = $do->get_rel('gitser','precio' ,$i);
			$iva    = $do->get_rel('gitser','iva'    ,$i);
			if($auxt-$t==0){
				if($ivater=='S'){
					$this->arr_ter['tasa']    += $iva;
					$this->arr_ter['montasa'] += $precio;
				}
				$do->set_rel('gitser','tasa'     ,$iva   ,$i);
				$do->set_rel('gitser','montasa'  ,$precio,$i);
			}elseif($auxt-$rt==0){
				if($ivater=='S'){
					$this->arr_ter['reducida']+=$iva;
					$this->arr_ter['monredu'] +=$precio;
				}
				$do->set_rel('gitser','reducida' ,$iva   ,$i);
				$do->set_rel('gitser','monredu'  ,$precio,$i);
			}elseif($auxt-$st==0) {
				if($ivater=='S'){
					$this->arr_ter['sobretasa']+=$iva;
					$this->arr_ter['monadic']  +=$precio;
				}
				$do->set_rel('gitser','sobretasa',$iva   ,$i);
				$do->set_rel('gitser','monadic'  ,$precio,$i);
			}else{
				if($ivater=='S'){
					$this->arr_ter['exento']+=$precio;
				}
				$do->set_rel('gitser','exento'   ,$precio,$i);
			}

			$do->set_rel('gitser','fecha'   ,$fecha  ,$i);
			$do->set_rel('gitser','numero'  ,$numero ,$i);
			$do->set_rel('gitser','transac' ,$trans  ,$i);
			$do->set_rel('gitser','usuario' ,$usuario,$i);
			$do->set_rel('gitser','proveed' ,$proveed,$i);
			$do->set_rel('gitser','fechafac',$ffecha ,$i);
			if($ivater=='S'){
				$teriva += $iva;
			}
		}
		$rebamontoter = round($this->arr_ter['montasa']*$reduiva/100,2);
		$this->arr_ter['reteiva'] = ($teriva-$rebamontoter)*$prete/100;
		$do->set('reteter',$this->arr_ter['reteiva']);


		if ($moneda =='USD') {
			$do->set('tasa',     round($tasa*$cdolar,2));
			$do->set('montasa',  round($montasa*$cdolar,2));
			$do->set('reducida', round($reducida*$cdolar,2));
			$do->set('monredu',  round($monredu*$cdolar,2));
			$do->set('sobretasa',round($sobretasa*$cdolar,2));
			$do->set('monadic',  round($monadic*$cdolar,2));
			$do->set('exento',   round($exento*$cdolar,2));
		} else {
			$do->set('tasa'     ,$tasa     );
			$do->set('montasa'  ,$montasa  );
			$do->set('reducida' ,$reducida );
			$do->set('monredu'  ,$monredu  );
			$do->set('sobretasa',$sobretasa);
			$do->set('monadic'  ,$monadic  );
			$do->set('exento'   ,$exento   );
		}

		$rete_cana = $do->count_rel('gereten');
		for($i=0;$i<$rete_cana;$i++){
			$codigorete = $do->get_rel('gereten','codigorete',$i);
			if(!empty($codigorete)){
				$do->set_rel('gereten','transac' ,$trans,$i);
			}
		}

		if($monto1>0){
			$negreso  = $this->datasis->fprox_numero('negreso');
			$ncausado = '';
			// Determina si tiene IGTF
			
		}else{
			$ncausado = $this->datasis->fprox_numero('ncausado');
			$negreso  = '';
		}
		$do->set('negreso' ,$negreso );
		$do->set('ncausado',$ncausado);

		return true;
	}

	//******************************************************************
	//
	function _post_insert($do){
		$codbanc  = $do->get('codb1');
		$codprv   = $do->get('proveed');
		$numero   = $do->get('numero');
		$fecha    = $do->get('fecha');
		$vence    = $do->get('vence');
		$fechafac = $do->get('ffactura');
		$montasa  = $do->get('montasa');
		$monredu  = $do->get('monredu');
		$monadic  = $do->get('monadic');
		$tasa     = $do->get('tasa');
		$reducida = $do->get('reducida');
		$sobretasa= $do->get('sobretasa');
		$exento   = $do->get('exento');
		$causado  = $do->get('ncausado');
		$negreso  = $do->get('negreso');
		$transac  = $do->get('transac');
		$cheque   = $do->get('cheque1');
		$monto1   = $do->get('monto1');
		$tipo1    = $do->get('tipo1');
		$codb1    = $do->get('codb1');
		$reiva    = $do->get('reteiva');
		$reten    = $do->get('reten');
		$nfiscal  = $do->get('nfiscal');
		$tipo     = $do->get('tipo_doc');
		$afecta   = $do->get('afecta');
		$estampa  = $do->get('estampa');
		$usuario  = $do->get('usuario');
		$hora     = $do->get('hora');
		$nombre   = $do->get('nombre');
		$totiva   = $do->get('totiva');
		$credito  = $do->get('credito');
		$fondo    = $do->get('fondo');
		$reteter  = $do->get('reteter');
		$tercero  = $do->get('tercero');
		$cidb     = $do->get('cargaidb');
		$igtf     = $do->get('igtf');
		$igtf     = floatval($igtf);
		$error    = 0;

		$totbruto = $do->get('totbruto');
		$totneto  = $do->get('totneto');
		$totcred  = round($totneto-$monto1,2);
		$rebamonto= floatval($do->get('rebamonto'));
		$reduiva  = floatval($do->get('reduiva'));

		$moneda = $do->get('moneda');
		$cdolar = $do->get('cdolar');

		if ($tipo != 'RE'){
			//Crea el movimiento para la retencion ISLR
			if($reten>0){
				$mnsprm  = $this->datasis->fprox_numero('num_nd');
				$control = $this->datasis->fprox_numero('nsprm');
	
				$data=array();
				$data['cod_prv']    = 'RETEN';
				$data['nombre']     = 'RETENCIONES POR ENTERAR';
				$data['tipo_doc']   = 'ND';
				$data['numero']     = $mnsprm;
				$data['fecha']      = $fecha;
				$data['monto']      = $reten;
				$data['impuesto']   = 0;
				$data['abonos']     = 0;
				$data['vence']      = $vence;
				$data['tipo_ref']   = $tipo;
				$data['num_ref']    = $numero;
				$data['observa1']   = 'RET/I.S.L.R. CAUSADA EN';
				$data['observa2']   = 'FACTURA # '.$numero.' DE FECHA '.$fechafac;
				$data['transac']    = $transac;
				$data['estampa']    = $estampa;
				$data['hora']       = $hora;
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
				if($ban==false){ memowrite($sql,'gser');}
			}
			//Fin de la retencion ISLR

			//Crea el movimiento para la retencion de IVA
			if($reiva>0){
				$mnsprm  = $this->datasis->fprox_numero('num_nd');
				$control = $this->datasis->fprox_numero('nsprm');
	
				$data=array();
				$data['cod_prv']    = 'REIVA';
				$data['nombre']     = 'RETENCIONES POR ENTERAR';
				$data['tipo_doc']   = 'ND';
				$data['numero']     = $mnsprm;
				$data['fecha']      = $fecha;
				$data['monto']      = $reiva;
				$data['impuesto']   = 0;
				$data['abonos']     = 0;
				$data['vence']      = $vence;
				$data['tipo_ref']   = $tipo;
				$data['num_ref']    = $numero;
				$data['observa1']   = 'RET/IVA CAUSADA EN';
				$data['observa2']   = 'FACTURA # '.$numero.' DE FECHA '.$fechafac;
				$data['transac']    = $transac;
				$data['estampa']    = $estampa;
				$data['hora']       = $hora;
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
				$data['afecta']		= $afecta;
	
				$sql=$this->db->insert_string('sprm', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'gser'); }
	
				// Si es por cuenta de tercero
				if($reteter>0 && !empty($tercero)){
					if($reiva==$reteter){ //Hace la retencion a nombre del tercero
						$this->_gserrete($fecha,$tipo,$fechafac,$numero,$nfiscal,$afecta,$tercero,$montasa,$monredu,$monadic,$tasa,$reducida,$sobretasa,$exento,$reiva,$transac,$reduiva,$rebamonto);
					}else{
						$rebamontoter = round($this->arr_ter['montasa']*$reduiva/100,2);
						$rebamontoman = $rebamonto-$rebamontoter;
						$this->_gserrete($fecha,$tipo,$fechafac,$numero,$nfiscal,$afecta,$tercero,$this->arr_ter['montasa'],$this->arr_ter['monredu'],$this->arr_ter['monadic'],$this->arr_ter['tasa'],$this->arr_ter['reducida'],$this->arr_ter['sobretasa'],$this->arr_ter['exento'],$this->arr_ter['reteiva'],$transac,$reduiva,$rebamontoter);
						$this->_gserrete($fecha,$tipo,$fechafac,$numero,$nfiscal,$afecta,$codprv,$montasa-$this->arr_ter['montasa'],$monredu-$this->arr_ter['monredu'],$monadic-$this->arr_ter['monadic'],$tasa-$this->arr_ter['tasa'],$reducida-$this->arr_ter['reducida'],$sobretasa-$this->arr_ter['sobretasa'],$exento-$this->arr_ter['exento'],$reiva-$this->arr_ter['reteiva'],$transac,$reduiva,$rebamontoman);
					}
				}else{
					$this->_gserrete($fecha,$tipo,$fechafac,$numero,$nfiscal,$afecta,$codprv,$montasa,$monredu,$monadic,$tasa,$reducida,$sobretasa,$exento,$reiva,$transac,$reduiva,$rebamonto);
				}
	
			}
			//Fin de la retencion de IVA
		}

		//Crea el movimiento en banco del monto al contado
		if($monto1 > 0.00){
			$benefi=$do->get('benefi');
			$msj = "EGRESO AL CONTADO SEGUN FACTURA ${numero}";
			if($tipo1=='D'){
				$tipo_op='ND';
			}else{
				$tipo_op='CH';
			}
			$this->_bmovgser($codbanc,$codprv,$codbanc,$negreso,$cheque,$fecha,$monto1,$benefi,$transac,$tipo_op,$msj,$cidb,$igtf);
		}
		//Fin del movimiento en el banco

		//Crea el movimiento en el fondo
		if($fondo){
			$benefi= 'FONDOS';
			$msj = "DESCARGO DEL FONDO SEGUN FACTURA ${numero}";
			$tipo_op='ND';
			$num = $this->datasis->banprox($row['fondo']);
			$this->_bmovgser($fondo,$codprv,$fondo,$negreso,$num,$fecha,$monto1,$benefi,$transac,$tipo_op,$msj,'N');

			// Crea la NC en proveedores
			$control = $this->datasis->fprox_numero('nsprm');
			$nfondo  = $this->datasis->dameval('SELECT banco FROM banc WHERE codbanc='.$this->db->escape($fondo));

			$data=array();
			$data['cod_prv']    = $fondo;
			$data['nombre']     = $nfondo;
			$data['tipo_doc']   = 'NC';
			$data['numero']     = $numero ;
			$data['fecha']      = $fecha;
			$data['monto']      = $totbruto;
			$data['impuesto']   = $totiva ;
			$data['abonos']     = 0;
			$data['vence']      = $vence;
			$data['observa1']   = '';
			$data['transac']    = $transac;
			$data['estampa']    = $estampa;
			$data['hora']       = $hora;
			$data['usuario']    = $usuario;
			$data['reteiva']    = $reiva;
			$data['reten']      = $reten;
			$data['montasa']    = $montasa;
			$data['monredu']    = $monredu;
			$data['monadic']    = $monadic;
			$data['tasa']       = $tasa;
			$data['reducida']   = $reducida;
			$data['sobretasa']  = $sobretasa;
			$data['exento']     = $exento;
			$data['control']    = $control;
			$data['afecta']		= $afecta;

			// En dolares
			$data['cdolar']      = $cdolar;
			$data['montod']      = $data['monto']/$cdolar;
			$data['impuestod']   = $data['impuesto']/$cdolar;
			$data['abonosd']     = $data['abonos']/$cdolar;
			$data['reteivad']    = $data['reteiva']/$cdolar;
			$data['montasad']    = $data['montasa']/$cdolar;
			$data['monredud']    = $data['monredu']/$cdolar;
			$data['monadicd']    = $data['monadic']/$cdolar;
			$data['tasad']       = $data['tasa']/$cdolar;
			$data['reducidad']   = $data['reducida']/$cdolar;
			$data['sobretasad']  = $data['sobretasa']/$cdolar;
			$data['exentod']     = $data['exento']/$cdolar;

			$sql=$this->db->insert_string('sprm', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'gser');}
		}
		//Fin del movimiento en el banco

		//Crea la cuenta por pagar si es necesario
		if($totcred > 0.0){
			$causado = $this->datasis->fprox_numero('ncausado');
			$control = $this->datasis->fprox_numero('nsprm');

			$data=array();
			$data['cod_prv']    = $codprv;
			$data['nombre']     = $nombre;
			$data['tipo_doc']   = ($tipo == 'RE') ? 'ND' : $tipo;
			$data['numero']     = $numero ;
			$data['fecha']      = $fecha ;
			$data['monto']      = $totbruto-$rebamonto;
			$data['impuesto']   = $totiva ;
			$data['abonos']     = $monto1+$reten+$reiva;
			$data['vence']      = $vence;
			$data['observa1']   = '';
			$data['transac']    = $transac;
			$data['estampa']    = $estampa;
			$data['hora']       = $hora;
			$data['usuario']    = $usuario;
			$data['reteiva']    = $reiva;
			$data['reten']      = $reten;
			$data['montasa']    = $montasa;
			$data['monredu']    = $monredu;
			$data['monadic']    = $monadic;
			$data['tasa']       = $tasa;
			$data['reducida']   = $reducida;
			$data['sobretasa']  = $sobretasa;
			$data['exento']     = $exento;
			$data['causado']    = $causado;
			$data['control']    = $control;
			$data['rebamonto']  = $rebamonto;
			$data['reduiva']    = $reduiva;
			$data['afecta']		= $afecta;

			// En dolares
			$data['cdolar']      = $cdolar;
			$data['montod']      = $data['monto']/$cdolar;
			$data['impuestod']   = $data['impuesto']/$cdolar;
			$data['abonosd']     = $data['abonos']/$cdolar;
			$data['reteivad']    = $data['reteiva']/$cdolar;
			$data['montasad']    = $data['montasa']/$cdolar;
			$data['monredud']    = $data['monredu']/$cdolar;
			$data['monadicd']    = $data['monadic']/$cdolar;
			$data['tasad']       = $data['tasa']/$cdolar;
			$data['reducidad']   = $data['reducida']/$cdolar;
			$data['sobretasad']  = $data['sobretasa']/$cdolar;
			$data['exentod']     = $data['exento']/$cdolar;


			$sql=$this->db->insert_string('sprm', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'gser');}

			//Crea el abono si lo tiene
			if($monto1 > 0){
				$absprm  = $this->datasis->fprox_numero('num_ab');
				$control = $this->datasis->fprox_numero('nsprm');

				$data=array();
				$data['cod_prv']    = $codprv;
				$data['nombre']     = $nombre;
				$data['tipo_doc']   = 'AB';
				$data['numero']     = $absprm;
				$data['fecha']      = $fecha ;
				$data['monto']      = $monto1;
				$data['impuesto']   = 0 ;
				$data['abonos']     = $monto1;
				$data['vence']      = $vence;
				$data['observa1']   = 'ABONA A '.$tipo.$numero;
				$data['transac']    = $transac;
				$data['estampa']    = $estampa;
				$data['hora']       = $hora;
				$data['usuario']    = $usuario;
				$data['banco']      = $codb1;
				$data['tipo_op']    = ($tipo1=='C')? 'CH' :'DE';
				$data['numche']     = $cheque;
				$data['reteiva']    = 0;
				$data['montasa']    = 0;
				$data['monredu']    = 0;
				$data['monadic']    = 0;
				$data['tasa']       = 0;
				$data['reducida']   = 0;
				$data['sobretasa']  = 0;
				$data['exento']     = 0;
				$data['control']    = $control;
				$data['afecta']		= $afecta;

				// En dolares
				$data['cdolar']      = $cdolar;
				$data['montod']      = $data['monto']/$cdolar;
				$data['impuestod']   = $data['impuesto']/$cdolar;
				$data['abonosd']     = $data['abonos']/$cdolar;
				$data['reteivad']    = $data['reteiva']/$cdolar;
				$data['montasad']    = $data['montasa']/$cdolar;
				$data['monredud']    = $data['monredu']/$cdolar;
				$data['monadicd']    = $data['monadic']/$cdolar;
				$data['tasad']       = $data['tasa']/$cdolar;
				$data['reducidad']   = $data['reducida']/$cdolar;
				$data['sobretasad']  = $data['sobretasa']/$cdolar;
				$data['exentod']     = $data['exento']/$cdolar;

				$sql=$this->db->insert_string('sprm', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'gser');}

				//Aplica el AB a la FC
				$itppro=array();
				$itppro['numppro']    = $absprm;
				$itppro['tipoppro']   = 'AB';
				$itppro['cod_prv']    = $codprv;
				$itppro['tipo_doc']   = 'FC';
				$itppro['numero']     = $numero;
				$itppro['fecha']      = $fecha;
				$itppro['monto']      = $monto1;
				$itppro['abono']      = $monto1;
				$itppro['ppago']      = 0;
				$itppro['reten']      = 0;
				$itppro['cambio']     = 0;
				$itppro['mora']       = 0;
				$itppro['transac']    = $transac;
				$itppro['estampa']    = $estampa;
				$itppro['hora']       = $hora;
				$itppro['usuario']    = $usuario;
				$itppro['preten']     = 0;
				$itppro['creten']     = 0;
				$itppro['breten']     = 0;
				$itppro['reteiva']    = 0;

				// En dolares
				$itppro['montod']   = $itppro['monto']/$cdolar;
				$itppro['abonod']   = $itppro['abono']/$cdolar;


				$mSQL = $this->db->insert_string('itppro', $itppro);
				$ban=$this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'gser'); $error++;}
			}
			//Fin de la creacion del abono

			if ($tipo != 'RE'){
				//Si tiene retencion de IVA
				if($reiva>0){
					$ncsprm = $this->datasis->fprox_numero('num_nc');
					$data=array();
					$data['cod_prv']    = $codprv;
					$data['nombre']     = $nombre;
					$data['tipo_doc']   = 'NC';
					$data['numero']     = $ncsprm ;
					$data['fecha']      = $fecha ;
					$data['monto']      = $reiva;
					$data['impuesto']   = 0;
					$data['tipo_ref']   = $tipo;
					$data['num_ref']    = $numero;
					$data['abonos']     = $reiva;
					$data['vence']      = $vence;
					$data['observa1']   = 'RET/IVA CAUSADA EN';
					$data['observa2']   = 'FACTURA # '.$numero.' DE FECHA '.$fechafac;
					$data['transac']    = $transac;
					$data['estampa']    = $estampa;
					$data['hora']       = $hora;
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

					// En dolares
					$data['cdolar']      = $cdolar;
					$data['montod']      = $data['monto']/$cdolar;
					$data['impuestod']   = $data['impuesto']/$cdolar;
					$data['abonosd']     = $data['abonos']/$cdolar;
					$data['reteivad']    = $data['reteiva']/$cdolar;
					$data['montasad']    = $data['montasa']/$cdolar;
					$data['monredud']    = $data['monredu']/$cdolar;
					$data['monadicd']    = $data['monadic']/$cdolar;
					$data['tasad']       = $data['tasa']/$cdolar;
					$data['reducidad']   = $data['reducida']/$cdolar;
					$data['sobretasad']  = $data['sobretasa']/$cdolar;
					$data['exentod']     = $data['exento']/$cdolar;
	
					$sql=$this->db->insert_string('sprm', $data);
					$ban=$this->db->simple_query($sql);
					if($ban==false){ memowrite($sql,'gser');}
	
					//Aplica la NC a la FC
					$itppro=array();
					$itppro['numppro']    = $ncsprm;
					$itppro['tipoppro']   = 'NC';
					$itppro['cod_prv']    = $codprv;
					$itppro['tipo_doc']   = 'FC';
					$itppro['numero']     = $numero;
					$itppro['fecha']      = $vence;
					$itppro['monto']      = $reiva;
					$itppro['abono']      = $reiva;
					$itppro['ppago']      = 0;
					$itppro['reten']      = 0;
					$itppro['cambio']     = 0;
					$itppro['mora']       = 0;
					$itppro['transac']    = $transac;
					$itppro['estampa']    = $estampa;
					$itppro['hora']       = $hora;
					$itppro['usuario']    = $usuario;
					$itppro['preten']     = 0;
					$itppro['creten']     = 0;
					$itppro['breten']     = 0;
					$itppro['reteiva']    = 0;

					// En dolares
					$itppro['montod']   = $itppro['monto']/$cdolar;
					$itppro['abonod']   = $itppro['abono']/$cdolar;

					$mSQL = $this->db->insert_string('itppro', $itppro);
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'gser'); $error++;}
				}
				//Fin de la retencion de IVA

				//Si tiene ISLR
				if($reten>0){
					$ncsprm = $this->datasis->fprox_numero('num_nc');
					$data=array();
					$data['cod_prv']    = $codprv;
					$data['nombre']     = $nombre;
					$data['tipo_doc']   = 'NC';
					$data['numero']     = $ncsprm ;
					$data['fecha']      = $fecha ;
					$data['monto']      = $reten;
					$data['impuesto']   = 0;
					$data['tipo_ref']   = $tipo;
					$data['num_ref']    = $numero;
					$data['abonos']     = $reten;
					$data['vence']      = $vence;
					$data['observa1']   = 'RET/I.S.L.R. CAUSADA EN';
					$data['observa2']   = 'FACTURA # '.$numero.' DE FECHA '.$fechafac;
					$data['transac']    = $transac;
					$data['estampa']    = $estampa;
					$data['hora']       = $hora;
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

					// En dolares
					$data['cdolar']      = $cdolar;
					$data['montod']      = $data['monto']/$cdolar;
					$data['impuestod']   = $data['impuesto']/$cdolar;
					$data['abonosd']     = $data['abonos']/$cdolar;
					$data['reteivad']    = $data['reteiva']/$cdolar;
					$data['montasad']    = $data['montasa']/$cdolar;
					$data['monredud']    = $data['monredu']/$cdolar;
					$data['monadicd']    = $data['monadic']/$cdolar;
					$data['tasad']       = $data['tasa']/$cdolar;
					$data['reducidad']   = $data['reducida']/$cdolar;
					$data['sobretasad']  = $data['sobretasa']/$cdolar;
					$data['exentod']     = $data['exento']/$cdolar;

					$sql=$this->db->insert_string('sprm', $data);
					$ban=$this->db->simple_query($sql);
					if($ban==false){ memowrite($sql,'gser');}
	
					//Aplica la NC a la FC
					$itppro=array();
					$itppro['numppro']    = $ncsprm;
					$itppro['tipoppro']   = 'NC';
					$itppro['cod_prv']    = $codprv;
					$itppro['tipo_doc']   = 'FC';
					$itppro['numero']     = $numero;
					$itppro['fecha']      = $fecha;
					$itppro['monto']      = $reten;
					$itppro['abono']      = $reten;
					$itppro['ppago']      = 0;
					$itppro['reten']      = 0;
					$itppro['cambio']     = 0;
					$itppro['mora']       = 0;
					$itppro['transac']    = $transac;
					$itppro['estampa']    = $estampa;
					$itppro['hora']       = $hora;
					$itppro['usuario']    = $usuario;
					$itppro['preten']     = 0;
					$itppro['creten']     = 0;
					$itppro['breten']     = 0;
					$itppro['reteiva']    = 0;
					
					// En dolares
					$itppro['montod']   = $itppro['monto']/$cdolar;
					$itppro['abonod']   = $itppro['abono']/$cdolar;

					$mSQL = $this->db->insert_string('itppro', $itppro);
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'gser'); $error++;}
				}
				//Fin de la retencion ISLR
			}
		}
		//Fin de la cuenta por pagar

		logusu('gser',"Gasto ${numero} ${codprv} ${fecha} CREADO");
		return true;
	}

	//******************************************************************
	//
	function _pre_delete($do,$rt=false){
		$transac   = $do->get('transac');
		$dbtransac = $this->db->escape($transac);
		$id        = $do->get('id');

		// Solo es confiable la trannasc y el id, el resto pudo modificarse
		$orig      = $this->datasis->damereg('SELECT * FROM gser WHERE id='.$this->db->escape($id));
		$tipo_doc  = $orig['tipo_doc'];
		$cod_prv   = $orig['proveed'];
		$numero    = $orig['numero'];
		$fecha     = $orig['fecha'];


		if( $orig['tipo_doc'] == 'XX'){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='El gasto ya fue anulado.';
			return false;
		}

		if( $orig['tipo_doc'] == 'AD'){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='El gasto pertenece a una amotrizacion, solo se puede eliminar reversandola.';
			return false;
		}

		if( $orig['tipo_doc'] == 'GA'){
			$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM nomina WHERE transac=${dbtransac}");
			$cana = intval($cana);
			if($cana>0){
				$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='El gasto pertenece a una nomina, solo se puede eliminar reversandola.';
				return false;
			}
		}

		if($this->datasis->traevalor('CPLAESTRICTO','Permite modificar asi este contabilizado') <> 'N' ) {
			$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM casi WHERE comprob=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='El efecto ya esta en contabilidad, no puede ser modificado ni eliminado (Asiento '.$transac.').';
				return false;
			}
		}

		$this->db->select(array('cod_prv','tipo_doc','monto','abonos','numero'));
		$this->db->from('sprm');
		$this->db->where('transac',$transac);
		$query = $this->db->get();

		$verif  = true;
		$abs    = 0;
		$fcs    = 0;
		$ntipod = $orig['tipo_doc'];
		if ($query->num_rows() > 0){

			foreach ($query->result() as $row){
				if( $row->tipo_doc=='NC' || $row->tipo_doc=='AB'){
					$abs += $row->monto;
				}
				if( $row->tipo_doc == 'ND' && $row->abonos != 0 && $row->cod_prv != $orig['proveed'] ){
					$verif = false;
					break;
				}
				if ($ntipod=='RE') $ntipod='ND';
				if($row->tipo_doc == $ntipod && $row->cod_prv == $orig['proveed'] ){
					$fcs = $row->abonos;
				}
				
			}
			if(round( $fcs-$abs,2) != 0.00){
				$verif=false;
			}
		}

		if(!$verif){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede anular el gasto por tener abonos, eliminelos antes de continuar.';
			return false;
		}

		//Chequea que no este conciliado
		$mSQL = "SELECT COUNT(*) AS cana
			FROM bmov AS a
			JOIN banc AS b ON a.codbanc=b.codbanc
			WHERE a.concilia >= fecha AND a.liable='S' AND a.transac=${dbtransac} AND a.status IS NOT NULL AND status<>'P' AND b.tbanco<>'CAJ'";

		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);
		if($cana>0){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede anular el gasto por pagos ya conciliados.';
			return false;
		}
		//Fin del chequeo de la conciliacion

		$this->db->delete('sprm'  , array('transac' => $transac));
		$this->db->delete('itppro', array('transac' => $transac));

		//Anula la retencion de iva
		$this->_rm_gserrete($transac);
		if(isset($this->mTRANULA)){
			$mTRANULA = $this->mTRANULA;
		}else{
			$mTRANULA = '';
		}
		//Fin de la anulacion de la retencion de iva

		$this->_rm_bmovgser($transac);

		$dbcod_prv = $this->db->escape($cod_prv);
		$dbnumero  = $this->db->escape($numero);
		$dbfecha   = $this->db->escape($fecha);
		$dbtransac = $this->db->escape($transac);

		//Borra los articulos
		$mSQL="DELETE FROM gitser WHERE numero=${dbnumero} AND fecha=${dbfecha} AND proveed=${dbcod_prv} AND transac=${dbtransac}";
		$this->db->simple_query($mSQL);

		//Borra el IDB asociado
		$mSQL="DELETE FROM gser WHERE numero LIKE 'IDB%' AND transac=${dbtransac}";
		$this->db->query($mSQL);
		$mSQL="DELETE FROM gitser WHERE numero LIKE 'IDB%' AND transac=${dbtransac}";
		$this->db->query($mSQL);
		

		//Borra las retenciones islr
		$mSQL='DELETE FROM gereten WHERE origen="GSER" AND idd='.$id;
		$this->db->simple_query($mSQL);

		//Revisa si fue anulado previamente para borrar el registro y evitar registro duplicado
		$query     = $this->db->query("SELECT id, transac FROM gser WHERE tipo_doc='XX' AND fecha=${dbfecha} AND numero=${dbnumero} AND proveed=${dbcod_prv}");
		foreach($query->result() as $row){
			$dbitid     = $this->db->escape($row->id);
			$dbittransac= $this->db->escape($row->transac);

			$mSQL='DELETE FROM gser WHERE id='.$dbitid;
			$this->db->simple_query($mSQL);

			$mSQL="DELETE FROM gitser WHERE numero=${dbnumero} AND fecha=${dbfecha} AND proveed=${dbcod_prv} AND transac=${dbittransac}";
			$this->db->simple_query($mSQL);
		}
		//Fin de la eliminacion del registro

		//Revisa si es caja chica
		$cchica=trim($do->get('cajachi'));
		if($cchica=='S'){
			$mSQL="UPDATE gserchi SET ngasto=NULL WHERE ngasto=${dbnumero}";
			$this->db->simple_query($mSQL);
		}

		$gseragr = $this->datasis->dameval("SELECT COUNT(*) AS val FROM gseragr WHERE ngasto=${dbnumero}");
		$gseragr = intval($gseragr);
		if($gseragr>0){
			$mSQL="UPDATE gseragr SET ngasto=NULL WHERE ngasto=${dbnumero}";
			$this->db->simple_query($mSQL);
		}

		$this->db->where( 'id'  , $id);
		$this->db->update('gser', array('tipo_doc'=>'XX','rivanula'=>$mTRANULA));

		$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='Gasto Anulado.';
		logusu('gser',"Gasto ${numero} fecha ${fecha} proveed ${cod_prv} Anulado");
		return $rt;
	}

	function _pre_update($do){
		$fecha     = $do->get('fecha');
		$usuario   = $do->get('usuario');
		$proveed   = $do->get('proveed');
		$ffecha    = $do->get('ffactura');
		$codb1     = $do->get('codb1');
		$tipo1     = $do->get('tipo1');
		$benefi    = $do->get('benefi');
		$nombre    = $do->get('nombre');
		$nfiscal   = $do->get('nfiscal');
		$tipo_doc  = $do->get('tipo_doc');
		$monto1    = floatval($do->get('monto1'));
		$serie     = $do->get('serie');
		$fondo     = $do->get('fondo');
		$numero    = $do->get('numero');
		$tipo_op   = $do->get('tipo_op');
		$tipo_doc  = $do->get('tipo_doc');
		$transac   = $do->get('transac');
		$cajachi   = $do->get('cajachi');

		$dbtransac  = $this->db->escape($transac);
		$dbtipo     = $this->db->escape($tipo_op);
		$dbtipo_doc = $this->db->escape($tipo_doc);

		$dbproveed = $this->db->escape($proveed);
		$dbnumero  = $this->db->escape($numero);

		$orig      = $this->datasis->damereg('SELECT * FROM gser WHERE transac='.$dbtransac);


		$ttercero = false;
		$tercero  = trim($do->get('tercero'));
		if($tercero==$proveed){
			$do->error_message_ar['pre_upd'] = $do->error_message_ar['insert']='El tercero debe ser diferente al proveedor.';
			return false;
		}

		if($cajachi == 'S'){
			$do->error_message_ar['pre_upd'] = $do->error_message_ar['delete']='Gasto de caja chica, no se puede modificar.';
			return false;
		}

		$gseragr = $this->datasis->dameval("SELECT COUNT(*) AS val FROM gseragr WHERE ngasto=${dbnumero}");
		$gseragr = intval($gseragr);
		if($gseragr>0){
			$do->error_message_ar['pre_upd'] = $do->error_message_ar['delete']='Gasto agrupado, no se puede modificar.';
			return false;
		}

		if($orig['tipo_doc'] == 'XX'){
			$do->error_message_ar['pre_upd'] = $do->error_message_ar['delete']='Gasto ya anulado, no se puede modificar.';
			return false;
		}

		if($orig['tipo_doc'] == 'AD'){
			$do->error_message_ar['pre_upd'] = $do->error_message_ar['update']='Gasto de amotrizacion, solo se puede eliminar reversandola.';
			return false;
		}

		if($orig['tipo_doc'] == 'GA'){
			$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM nomina WHERE transac=${dbtransac}");
			$cana = intval($cana);
			if($cana>0){
				$do->error_message_ar['pre_upd'] = $do->error_message_ar['update']='Gasto de nomina, solo se puede modificar reversando la nomina.';
				return false;
			}
		}

		//Totaliza las retenciones (exepto la de iva)
		$retemonto = $rete_cana_vacio = $retebase = 0;
		$rete_cana = $do->count_rel('gereten');

		for( $i = 0; $i < $rete_cana; $i++){
			$codigorete = $do->get_rel('gereten','codigorete',$i);
			if(!empty($codigorete)){
				if(empty($tercero)){
					$do->set_rel('gereten','tercero', 'N',$i);
				}else{
					$itter   = $do->get_rel('gereten','tercero',$i);
					if($itter=='S') $ttercero=true;
				}

				$importe    = floatval($do->get_rel('gereten','base'  ,$i));
				$monto      = floatval($do->get_rel('gereten','monto' ,$i));
				$porcen     = $do->get_rel('gereten','porcen',$i);
				$retemonto += $monto;
				$retebase  += $importe;
			}else{
				$rete_cana_vacio++;
			}
		}
		$retemonto = round($retemonto,2);

		//Fin de las retenciones exepto iva
		$ivat = $subt = $total = 0;
		$tasa = $reducida = $sobretasa = $montasa = $monredu = $monadic = $exento = 0;
		$con  = $this->datasis->ivaplica($ffecha);
		$t=$con['tasa'];$rt=$con['redutasa'];$st=$con['sobretasa'];

		$cana=$do->count_rel('gitser');

		for($i=0;$i<$cana;$i++){
			if(empty($tercero)){
				$do->set_rel('gitser','ivater', 'N',$i);
			}else{
				$itter = $do->get_rel('gitser','ivater',$i);
				if($itter=='S') $ttercero=true;
			}

			$codigo = $do->get_rel('gitser','codigo' ,$i);
			$auxt   = floatval($do->get_rel('gitser','tasaiva',$i));
			$precio = floatval($do->get_rel('gitser','precio' ,$i));
			$iva    = $precio*($auxt/100);

			$importe=round($iva+$precio,2);
			$total += $importe;
			$subt  += $precio;

			$do->set_rel('gitser','iva'    ,round($iva,2),$i);
			$do->set_rel('gitser','importe',$importe,$i);
			$ivat += round($iva,2);
		}
		$ivat=round($ivat,2);

		if($retebase > $subt){
			$do->error_message_ar['pre_upd'] ='El monto base de la retencion no puede ser mayor que la base de la factura';
			return false;
		}

		if(!empty($tercero) && !$ttercero){
			$do->error_message_ar['pre_upd'] ='Selecciono un tercero pero no tiene efectos aplicados al tercero';
			return false;
		}

		// Valida para evitar eliminar antes
		$puede = false;
		$this->db->select(array('cod_prv','tipo_doc','monto','abonos','numero'));
		$this->db->from('sprm');
		$this->db->where('transac',$transac);
		$query = $this->db->get();

		$verif = true;
		$abs   = 0;
		$fcs   = 0;
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				if( $row->tipo_doc=='NC' || $row->tipo_doc=='AB'){
					$abs += $row->monto;
				}
				if( $row->tipo_doc == 'ND' && $row->abonos != 0 && $row->cod_prv != $orig['proveed'] ){
					$verif = false;
					break;
				}
				if($row->tipo_doc == $orig['tipo_doc'] && $row->cod_prv == $orig['proveed']){
					$fcs = $row->abonos;
				}
			}
			if(round($fcs-$abs,2) != 0.00){
				$verif=false;
			}
		}
		if(!$verif){
			$do->error_message_ar['pre_upd'] = $do->error_message_ar['delete']='No se puede modificar el gasto por tener abonos, eliminelos antes de continuar.'.$row->tipo_doc.' '.$row->abonos.' '.$row->cod_prv.' '.$proveed ;
			return false;
		}

		//Chequea que no este conciliado
		$mSQL = "SELECT COUNT(*) AS cana
			FROM bmov AS a
			JOIN banc AS b ON a.codbanc=b.codbanc
			WHERE a.concilia >= fecha AND a.liable='S' AND a.transac=${dbtransac} AND a.status IS NOT NULL AND status<>'P' AND b.tbanco<>'CAJ'";

		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);
		if($cana>0){
			$do->error_message_ar['pre_upd'] = $do->error_message_ar['update']='No se puede modificar el gasto por pagos ya conciliados.';
			return false;
		}
		//Fin del chequeo de la conciliacion

		$puede = $this->_pre_delete($do,true);
		if($puede){
			$puede = $this->_pre_insert($do);
			if(!$puede){
				$do->error_message_ar['pre_upd'] = $do->error_message_ar['pre_ins'];
			} else {
				//Elimina los impuestos relacionados
				$this->db->query('DELETE FROM gser   WHERE tipo_doc="RE" AND transac='.$this->db->escape($transac));
				$this->db->query('DELETE FROM gitser WHERE numero<>'.$this->db->escape($numero).' AND transac='.$this->db->escape($transac));

			}
		}else{
			$do->error_message_ar['pre_upd'] = $do->error_message_ar['pre_del'];
		}

		return $puede;
	}

	function _post_update($do){
		$this->_post_insert($do);
		$codigo=$do->get('numero');
		logusu('gser',"Gasto ${codigo} Modificado");
	}

	function _post_delete($do){
		$codigo=$do->get('numero');
		logusu('gser',"Gasto ${codigo} ELIMINADO");
	}

	//Chequea que exista un monto cuando se seleccion un banco/caja
	function chmontocontado($val){
		$codb1 = $this->input->post('codb1');
		if(!empty($codb1)){
			if( $val <= 0 ){
				$this->validation->set_message('chmontocontado', 'El campo %s no puede ser menor o igual a cero si selecciono una caja o banco');
				return false;
			}
		}
		return true;
	}

	function chtasa($monto){
		$iva   = $this->input->post('montasa');
		$iva   = (empty($iva))?   0: $iva  ;
		$monto = (empty($monto))? 0: $monto;
		if(!is_numeric($monto)){
			$this->validation->set_message('chtasa', 'El campo %s general debe contener n&uacute;meros.');
			return false;
		}

		if($monto>0 && $iva>0){
			return true;
		}elseif($monto==0 && $iva==0){
			return true;
		}else{
			$this->validation->set_message('chtasa', 'Si la base general es mayor que cero debe generar impuesto');
			return false;
		}
	}

	function chreducida($monto){
		$iva=$this->input->post('monredu');
		$iva   = (empty($iva))?   0: $iva  ;
		$monto = (empty($monto))? 0: $monto;
		if(!is_numeric($monto)){
			$this->validation->set_message('chreducida', 'El campo %s reducida debe contener numeros.');
			return false;
		}

		if($monto>0 && $iva>0){
			return true;
		}elseif($monto==0 && $iva==0){
			return true;
		}else{
			$this->validation->set_message('chreducida', 'Si la base reducida es mayor que cero debe generar impuesto');
			return false;
		}
	}

	function chsobretasa($monto){
		$iva=$this->input->post('monadic');
		$iva   = (empty($iva))?   0: $iva  ;
		$monto = (empty($monto))? 0: $monto;
		if(!is_numeric($monto)){
			$this->validation->set_message('chsobretasa', 'El campo %s adicional debe contener numeros.');
			return false;
		}

		if($monto>0 && $iva>0){
			return true;
		}elseif($monto==0 && $iva==0){
			return true;
		}else{
			$this->validation->set_message('chsobretasa', 'Si la base adicional es mayor que cero debe generar impuesto');
			return false;
		}
	}

	function printrete( $id_gser, $firma='N', $tercero='N', $correo='N'){
		$sel=array('b.id');
		$this->db->select($sel);
		$this->db->from('gser AS a');
		$this->db->join('riva AS b','a.transac=b.transac');
		$this->db->where('a.id' , $id_gser);
		if($tercero=='S'){
			$this->db->where('a.tercero = b.clipro');
		}else{
			$this->db->where('a.proveed = b.clipro');
		}
		$mSQL_1 = $this->db->get();

		if ($mSQL_1->num_rows() == 0){ show_error('Retención no encontrada');}

		$row = $mSQL_1->row();
		$id  = $row->id;
		if(!($firma=='N' || $firma=='S')){
			$firma='N';
		}
		if ( $correo == 'N')
			redirect("formatos/ver/RIVA/${id}/${firma}/${tercero}");
		else
			redirect("formatos/archivo/RIVA/${id}/${firma}/${tercero}");

	}

	function sprvbu(){
		$control  = $this->uri->segment(4);
		$dbcontrol= $this->db->escape($control);
		$id = $this->datasis->dameval("SELECT b.id FROM gser a JOIN sprv b ON a.proveed=b.proveed WHERE control=${dbcontrol}");
		redirect('compras/sprv/dataedit/show/'.$id);
	}

	function tabla(){
		$id       = $this->uri->segment($this->uri->total_segments());
		$dbid     = intval($id);
		if($id==0){ return false; }

		$rrow     = $this->datasis->damerow("SELECT transac,credito,tipo_doc,tercero,totneto,monto1 FROM gser WHERE id=${dbid}");
		if(empty($rrow)) return false;
		$transac  = $rrow['transac'];
		$credito  = floatval($rrow['credito']);
		$tipo_doc = $rrow['tipo_doc'];
		$tercero  = trim($rrow['tercero']);
		$totcred  = floatval($rrow['totneto'])-floatval($rrow['monto1']);

		$codprv   = 'XXXXXXXXXXXXXXXX';
		$salida   = '';
		$saldo    = 0;

		$dbtransac= $this->db->escape($transac);
		$mSQL     = "SELECT cod_prv, MID(CONCAT(TRIM(cod_prv),' ',nombre),1,25) nombre, tipo_doc, numero, monto, abonos FROM sprm WHERE transac=${dbtransac} ORDER BY cod_prv";
		$query    = $this->db->query($mSQL);
		if($query->num_rows()>0){
			if(!empty($tercero)){
				$tislr = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM gereten WHERE tercero="S" AND idd='.$dbid);
				$tislr = intval($tislr);
				if($tislr>0){
					$salida.= '<button onclick="impislr()" style="width:100%;font-size:12pt;background:#0099FF;" >Ret. ISLR a Terceros </button>';
				}

				$tiva = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM gitser WHERE ivater="S" AND idgser='.$dbid);
				$tiva = intval($tiva);
				if($tiva>0){
					$salida .= '<button onclick="teriva()" style="width:100%;font-size:12pt;background:#00FF00;" >Ret. IVA a Terceros </button>';
				}
			}

			$salida .= '<br><table width=\'100%\' border=\'1\'>';
			$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Tp</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';

			foreach ($query->result_array() as $row){
				if($codprv != $row['cod_prv']){
					$codprv = $row['cod_prv'];
					$salida .= '<tr bgcolor=\'#c7d3c7\'>';
					$salida .= '<td colspan=\'4\'>'.trim($row['nombre']).'</td>';
					$salida .= '</tr>';
				}
				if($row['tipo_doc']=='FC'){
					$saldo = $row['monto']-$row['abonos'];
				}
				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo_doc'].'</td>';
				$salida .= '<td>'.$row['numero'].  '</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '<tr bgcolor=\'#d7c3c7\'><td colspan=\'4\' align=\'center\'>Saldo : '.nformat($saldo).'</td></tr>';
			$salida .= '</table>';
		}

		$mSQL = "SELECT codbanc, banco, tipo_op, numero, monto, anulado,concilia,status,fecha FROM bmov WHERE transac=${dbtransac} ORDER BY codbanc";
		$query = $this->db->query($mSQL);
		$salida .= "\n";
		if($query->num_rows() > 0){
			$salida .= '<br><table width=\'100%\' border=\'1\'>';
			$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Tipo</td><td align=\'center\'>Banco</td><td align=\'center\'>Monto</td></tr>';
			foreach ($query->result_array() as $row){
				$concilia = intval(preg_replace('/[^0-9]+/', '' , $row['concilia']));
				$fecha    = dbdate_to_human($row['fecha']);

				if($row['anulado']=='S'){
					$title = 'Anulado';
					$color = 'red';
				}elseif($concilia>0){
					$title = 'Conciliado para la fecha '.dbdate_to_human($row['concilia']);
					$color = 'MediumSeaGreen';
				}else{
					$title = '';
					$color = 'white';
				}

				$salida .= '<tr style=\'background-color:'.$color.'\' title=\''.$title.'\'>';
				$salida .= '<td title=\'N&uacute;mero: '.$row['numero'].' - '.$fecha.'\'>'.$row['tipo_op'].'</td>';
				$salida .= '<td>'.$row['codbanc'].'-'.$row['banco'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table>';
		}

		echo $salida;
	}

	//******************************************************************
	// Notificar por Correo
	function notifica(){
		$id     = $this->input->post('reg');
		$forma  = $this->input->post('forma');
		$adjunto= $this->input->post('adjunto');

		$id = intval($id);
		$mSQL = 'SELECT a.id, a.numero, b.email correo, a.fecha, a.totneto, a.serie, a.nfiscal, a.tipo_doc
		FROM gser a
		JOIN sprv b ON a.proveed = b.proveed
		WHERE a.id='.$id;

		if($id > 0) $this->datasis->mandaemail( $id, $forma, $mSQL, array() ,$adjunto );
	}


	//******************************************************************
	// Crea y/o actualiza las tablas
	function instalar(){
		$campos=$this->db->list_fields('gser');
		if(!in_array('reteica',   $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN reteica    DECIMAL(17,2) NULL DEFAULT '0'");
		if(!in_array('retesimple',$campos)) $this->db->query("ALTER TABLE gser ADD COLUMN retesimple DECIMAL(17,2) NULL DEFAULT '0'");
		if(!in_array('negreso',   $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN negreso    CHAR(8)       NULL DEFAULT NULL");
		if(!in_array('ncausado',  $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN ncausado   VARCHAR(8)    NULL DEFAULT NULL");
		if(!in_array('fondo',     $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN fondo      CHAR(2)       NULL DEFAULT NULL");
		if(!in_array('cnd',       $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN cnd        CHAR(1)       NULL DEFAULT NULL");
		if(!in_array('tercero',   $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN tercero    CHAR(5)       NULL DEFAULT NULL");
		if(!in_array('reteter',   $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN reteter    DECIMAL(17,2) NULL DEFAULT '0'");
		if(!in_array('cargaidb',  $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN cargaidb   CHAR(1)       NULL DEFAULT 'S'");
		if(!in_array('rivanula',  $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN rivanula   VARCHAR(8)    NULL DEFAULT NULL AFTER `cargaidb`");
		if(!in_array('pelectro',  $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN pelectro   CHAR(1)       NULL DEFAULT 'N' COMMENT 'Pago Electronico'");
		if(!in_array('reduiva',   $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN reduiva    DECIMAL(10,2) NULL DEFAULT '0.00'");
		if(!in_array('rebamonto', $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN rebamonto  DECIMAL(17,2) NULL DEFAULT '0.00' AFTER `reduiva`");
		if(!in_array('igtf',      $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN igtf       DECIMAL(17,2) NULL DEFAULT '0.00' ");
		if(!in_array('fp',        $campos)) $this->db->query("ALTER TABLE gser ADD COLUMN fp         VARCHAR(5)    NULL DEFAULT NULL");

		if(!in_array('id',$campos)){
			$query="ALTER TABLE `gser` DROP PRIMARY KEY";
			$this->db->query($query);
			$query="ALTER TABLE `gser` ADD UNIQUE INDEX `gser` (`fecha`, `numero`, `proveed`)";
			$this->db->query($query);
			$query="ALTER TABLE `gser` ADD COLUMN `id` INT(15) UNSIGNED NULL AUTO_INCREMENT,  ADD PRIMARY KEY (`id`)";
			$this->db->query($query);
			$query="UPDATE gitser AS a
				JOIN gser AS b on a.numero=b.numero and a.fecha = b.fecha and a.proveed = b.proveed
				SET a.idgser=b.id  WHERE a.idgser IS NULL";
			$this->db->query($query);
		}

		// Dolar
		if(!in_array('moneda',   $campos)) $this->db->query('ALTER TABLE gser ADD COLUMN moneda    VARCHAR(3) NOT NULL DEFAULT "VES" COMMENT "Moneda"');
		if(!in_array('totpred',  $campos)) $this->db->query('ALTER TABLE gser ADD COLUMN totpred   DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('totivad',  $campos)) $this->db->query('ALTER TABLE gser ADD COLUMN totivad   DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('totbrutod',$campos)) $this->db->query('ALTER TABLE gser ADD COLUMN totbrutod DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('totnetod', $campos)) $this->db->query('ALTER TABLE gser ADD COLUMN totnetod  DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('monto1d',  $campos)) $this->db->query('ALTER TABLE gser ADD COLUMN monto1d   DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('creditod', $campos)) $this->db->query('ALTER TABLE gser ADD COLUMN creditod  DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('anticipod',$campos)) $this->db->query('ALTER TABLE gser ADD COLUMN anticipod DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('exentod',  $campos)) $this->db->query('ALTER TABLE gser ADD COLUMN exentod   DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('retend',  $campos)) $this->db->query('ALTER TABLE gser ADD COLUMN retend   DECIMAL(17,2) NULL DEFAULT "0.00"');

		if(!in_array('cdolar',   $campos)){ 
			$this->db->query('ALTER TABLE gser ADD COLUMN cdolar    DECIMAL(17,2) NULL DEFAULT "0.00" COMMENT "Cambio asignado a la factura"');
			// Llena todos con el dolar correspondiente
			$fechad = $this->datasis->dameval('SELECT MIN(fecha) FROM monecam WHERE moneda="USD"');

			$mSQL = '
			UPDATE gser 
			SET cdolar = (SELECT oficial FROM monecam WHERE monecam.fecha<=gser.fecha ORDER BY monecam.fecha DESC LIMIT 1)
			WHERE gser.fecha>"'.$fechad.'" AND cdolar=0';
			$this->db->query($mSQL);
			// Calcula los montos en $

			$mSQL = '
			UPDATE gser SET 
			totpred   = totpre/cdolar,
			totivad   = totiva/cdolar,
			totbrutod = totbruto/cdolar,
			totnetod  = totneto/cdolar,
			monto1d   = monto1/cdolar,
			creditod  = credito/cdolar,
			anticipod = anticipo/cdolar,
			exentod   = exento/cdolar
			WHERE cdolar>0';
			$this->db->query($mSQL);
		}

		
		$itcampos=$this->db->list_fields('gitser');
		if(!in_array('id',$itcampos)){
			$this->db->query("ALTER TABLE gitser ADD COLUMN id INT(15) UNSIGNED NULL AUTO_INCREMENT, ADD PRIMARY KEY (`id`);");
		}
		if(!in_array('idgser', $itcampos)){$this->db->query("ALTER TABLE gitser ADD COLUMN idgser  INT(11)       UNSIGNED NOT NULL DEFAULT '0' AFTER id,     ADD INDEX idgser (idgser)");}
		if(!in_array('gcargo', $itcampos)){$this->db->query("ALTER TABLE gitser ADD COLUMN gcargo  INT(11)       UNSIGNED NOT NULL DEFAULT '0' AFTER idgser, ADD INDEX gcargo (gcargo)");}
		if(!in_array('tasaiva',$itcampos)){$this->db->query("ALTER TABLE gitser ADD COLUMN tasaiva DECIMAL(10,2) UNSIGNED NOT NULL DEFAULT '0' AFTER gcargo");}

		// Dolar
		if(!in_array('preciod',  $itcampos)) $this->db->query('ALTER TABLE gitser ADD COLUMN preciod   DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('ivad',     $itcampos)) $this->db->query('ALTER TABLE gitser ADD COLUMN ivad      DECIMAL(17,2) NULL DEFAULT "0.00"'); 
		if(!in_array('imported', $itcampos)) $this->db->query('ALTER TABLE gitser ADD COLUMN imported  DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('retend',   $itcampos)) $this->db->query('ALTER TABLE gitser ADD COLUMN retend    DECIMAL(17,2) NULL DEFAULT "0.00"');

		if(!in_array('ivater', $itcampos)){
			$this->db->query("ALTER TABLE gitser ADD COLUMN ivater CHAR(1) NULL DEFAULT 'N' COMMENT 'Si la retencion va a cuenta de tercero'");
			$this->db->query("ALTER TABLE `riva` DROP INDEX `rivatra`, ADD INDEX `rivatra` (`transac`)");
		}
		if(!in_array('pelectro', $itcampos)){
			$mSQL="ALTER TABLE `gitser`
			ADD COLUMN `pelectro` CHAR(1) NULL DEFAULT 'N' AFTER `ivater`,
			ADD COLUMN `reduiva` DECIMAL(10,2) NULL DEFAULT '0' AFTER `pelectro`,
			ADD COLUMN `rebamonto` DECIMAL(17,2) NULL DEFAULT '0' AFTER `reduiva`";
			$this->db->query($mSQL);
		}

/*
		if(!$this->db->table_exists('gcargo')){
			$query="
			CREATE TABLE gcargo (
				id      INT(11) NOT  NULL AUTO_INCREMENT,
				cargo   VARCHAR(20)  NULL DEFAULT NULL,
				descrip VARCHAR(150) NULL DEFAULT NULL,
				PRIMARY KEY (`id`)
			)
			COMMENT='Cargos de Gastos'
			ENGINE=MyISAM
			AUTO_INCREMENT=1
			DEFAULT CHARSET=latin1
			ROW_FORMAT=DYNAMIC";
			$this->db->query($query);
		}
*/

		$query="UPDATE gitser AS a
			JOIN gser AS b on a.numero=b.numero AND a.fecha = b.fecha AND a.proveed = b.proveed
			SET a.idgser=b.id WHERE a.idgser IS NULL OR a.idgser=0";
		$this->db->query($query);

		if(!$this->db->table_exists('gereten')){
			$mSQL="
			CREATE TABLE gereten (
				id         INT(10) NOT   NULL AUTO_INCREMENT,
				idd        INT(11)       NULL DEFAULT NULL,
				origen     CHAR(4)       NULL DEFAULT NULL,
				numero     VARCHAR(25)   NULL DEFAULT NULL,
				codigorete VARCHAR(4)    NULL DEFAULT NULL,
				actividad  VARCHAR(45)   NULL DEFAULT NULL,
				base       DECIMAL(17,2) NULL DEFAULT NULL,
				porcen     DECIMAL(5,2)  NULL DEFAULT NULL,
				monto      DECIMAL(17,2) NULL DEFAULT NULL,
				transac    VARCHAR(8)    NULL DEFAULT NULL,
				PRIMARY KEY (id),
				INDEX transac (transac)
			)
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}

		$gcampos=$this->db->list_fields('gereten');
		if(!in_array('transac',$gcampos)){
			$query="ALTER TABLE `gereten` ADD COLUMN `transac` VARCHAR(8) NULL DEFAULT NULL AFTER `monto`";
			$this->db->query($query);
			$query="ALTER TABLE `gereten` ADD INDEX `transac` (`transac`)";
			$this->db->query($query);
		}

		if(!in_array('tercero',$gcampos)){
			$query="ALTER TABLE gereten ADD COLUMN tercero CHAR(1) NULL DEFAULT 'N' AFTER codigorete";
			$this->db->query($query);
		}

		if(!in_array('proveed',$gcampos)){
			$query="ALTER TABLE `gereten` ADD COLUMN `proveed` VARCHAR(5) NULL DEFAULT NULL AFTER `transac`";
			$this->db->simple_query($query);
			$query="ALTER TABLE `gereten` ADD INDEX `idd` (`idd`)";
			$this->db->simple_query($query);
		}

		if(!$this->db->table_exists('gserchi')){
			$query="
			CREATE TABLE IF NOT EXISTS gserchi (
				codbanc   VARCHAR(5)    NOT NULL DEFAULT '',
				fechafac  DATE DEFAULT  NULL,
				numfac    VARCHAR(8)    DEFAULT NULL,
				nfiscal   VARCHAR(12)   DEFAULT NULL,
				rif       VARCHAR(13)   DEFAULT NULL,
				proveedor VARCHAR(40)   DEFAULT NULL,
				codigo    VARCHAR(6)    DEFAULT NULL,
				descrip   VARCHAR(50)   DEFAULT NULL,
				moneda    CHAR(2)       DEFAULT NULL,
				montasa   DECIMAL(17,2) DEFAULT '0.00',
				tasa      DECIMAL(17,2) DEFAULT NULL,
				monredu   DECIMAL(17,2) DEFAULT '0.00',
				reducida  DECIMAL(17,2) DEFAULT NULL,
				monadic   DECIMAL(17,2) DEFAULT '0.00',
				sobretasa DECIMAL(17,2) DEFAULT NULL,
				exento    DECIMAL(17,2) DEFAULT '0.00',
				importe   DECIMAL(12,2) DEFAULT NULL,
				sucursal  CHAR(2)       DEFAULT NULL,
				departa   CHAR(2)       DEFAULT NULL,
				usuario   VARCHAR(12)   DEFAULT NULL,
				estampa   DATE          DEFAULT NULL,
				hora      VARCHAR(8)    DEFAULT NULL,
				id        INT(11)       UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
				)
			ENGINE=MyISAM";
			$this->db->query($query);
		}

		$gcampos=$this->db->list_fields('gserchi');
		if(!in_array('ngasto',  $gcampos)) $this->db->query("ALTER TABLE gserchi ADD COLUMN ngasto   VARCHAR(8) NULL DEFAULT NULL AFTER departa");
		if(!in_array('aceptado',$gcampos)) $this->db->query("ALTER TABLE gserchi ADD COLUMN aceptado CHAR(1)    NULL DEFAULT NULL AFTER ngasto");
		if(!in_array('cnd',     $gcampos)) $this->db->query("ALTER TABLE gserchi ADD COLUMN cnd      CHAR(1)    NULL DEFAULT NULL AFTER aceptado");
		if(!in_array('pelectro',$gcampos)){
			$mSQL="ALTER TABLE `gserchi`
			ADD COLUMN `pelectro` CHAR(1) NULL DEFAULT 'N',
			ADD COLUMN `reduiva` DECIMAL(10,2) NULL DEFAULT '0' AFTER `pelectro`,
			ADD COLUMN `rebamonto` DECIMAL(17,2) NULL DEFAULT '0' AFTER `reduiva`";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('rica')) {
			$query="
			CREATE TABLE rica (
				codigo CHAR(5)      NOT  NULL,
				activi CHAR(14)     NULL DEFAULT NULL,
				aplica CHAR(100)    NULL DEFAULT NULL,
				tasa   DECIMAL(8,2) NULL DEFAULT NULL,
				PRIMARY KEY (codigo)
			)
			ENGINE=MyISAM
			AUTO_INCREMENT=1
			DEFAULT CHARSET=latin1
			ROW_FORMAT=DYNAMIC";
			$this->db->query($query);
		}

		if(!$this->db->table_exists('usol')){
			$mSQL="CREATE TABLE `usol` (
				`codigo` CHAR(2) NOT NULL DEFAULT '',
				`nombre` CHAR(30) NULL DEFAULT NULL,
				`gasto` CHAR(6) NULL DEFAULT NULL,
				`depto` CHAR(3) NULL DEFAULT NULL,
				`sucursal` CHAR(2) NULL DEFAULT NULL,
				`activo` CHAR(1) NULL DEFAULT 'S',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `codigo` (`codigo`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);

			$this->db->simple_query("INSERT INTO `usol` (`codigo`, `nombre`, `gasto`, `depto`, `sucursal`) VALUES ('01', 'PERDIDAS, ROBOS Y DESTRUCCION', '', '', '01')");
			$this->db->simple_query("INSERT INTO `usol` (`codigo`, `nombre`, `gasto`, `depto`, `sucursal`) VALUES ('02', 'COMPRAS Y COSTEOS'            , '', '', '01')");
			$this->db->simple_query("INSERT INTO `usol` (`codigo`, `nombre`, `gasto`, `depto`, `sucursal`) VALUES ('03', 'SOBRANTE DE INVENTARIO'       , '', '', '01')");
		}

		$campos = $this->db->list_fields('usol');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE usol DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE usol ADD UNIQUE INDEX codigo (codigo)');
			$this->db->simple_query('ALTER TABLE usol ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		if(!in_array('activo',$campos)){$this->db->query('ALTER TABLE usol ADD COLUMN activo CHAR(1) NULL DEFAULT "S" AFTER sucursal');}

		$campos = $this->db->list_fields('formatos');
		if(!in_array('txt',  $campos)) $this->db->query("ALTER TABLE formatos ADD COLUMN txt TEXT NULL DEFAULT NULL");

		$campos=$this->db->list_fields('rete');
		if(!in_array('activo',$campos)) $this->db->simple_query('ALTER TABLE rete ADD COLUMN activo CHAR(1) NULL DEFAULT "S" ');

		if(!$this->db->table_exists('gseragr')){
			$mSQL="CREATE TABLE gseragr (
				codbanc    VARCHAR(5)       NOT NULL DEFAULT '',
				fechafac   DATE             DEFAULT NULL,
				numfac     VARCHAR(20)      DEFAULT NULL,
				nfiscal    VARCHAR(20)      DEFAULT NULL,
				rif        VARCHAR(13)      DEFAULT NULL,
				proveedor  VARCHAR(40)      DEFAULT NULL,
				codigo     VARCHAR(6)       DEFAULT NULL,
				descrip    VARCHAR(50)      DEFAULT NULL,
				moneda     CHAR(2)          DEFAULT NULL,
				montasa    DECIMAL(17,2)    DEFAULT '0.00',
				tasa       DECIMAL(17,2)    DEFAULT NULL,
				monredu    DECIMAL(17,2)    DEFAULT '0.00',
				reducida   DECIMAL(17,2)    DEFAULT NULL,
				monadic    DECIMAL(17,2)    DEFAULT '0.00',
				sobretasa  DECIMAL(17,2)    DEFAULT NULL,
				exento     DECIMAL(17,2)    DEFAULT '0.00',
				importe    DECIMAL(12,2)    DEFAULT NULL,
				sucursal   CHAR(2)          DEFAULT NULL,
				departa    CHAR(2)          DEFAULT NULL,
				ngasto     VARCHAR(8)       DEFAULT NULL,
				usuario    VARCHAR(12)      DEFAULT NULL,
				estampa    DATE             DEFAULT NULL,
				hora       VARCHAR(8)       DEFAULT NULL,
				aceptado   CHAR(1)          DEFAULT NULL,
				codigorete CHAR(4)          NULL DEFAULT NULL,
				base       DECIMAL(12,2)    NULL DEFAULT NULL,
				porcen     DECIMAL(12,2)    NULL DEFAULT NULL,
				reten      DECIMAL(12,2)    NULL DEFAULT NULL,
				apagar     DECIMAL(12,2)    NULL DEFAULT NULL,
				id        INT(11) UNSIGNED  NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id)
			) ENGINE=MyISAM CHARSET=latin1";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('riva');
		if(!in_array('entrega',  $campos)) $this->db->query("ALTER TABLE riva ADD COLUMN entrega DATE NULL DEFAULT NULL");
		if(!in_array('reduiva',  $campos)) $this->db->query("ALTER TABLE `riva` ADD COLUMN `reduiva` DECIMAL(10,2) NULL DEFAULT NULL AFTER `entrega`");
		if(!in_array('rebamonto',$campos)) $this->db->query("ALTER TABLE `riva` ADD COLUMN `rebamonto` DECIMAL(15,2) NULL DEFAULT NULL AFTER `reduiva`");

		$campos=$this->db->list_fields('sprv');
		if(!in_array('fp',         $campos)) $this->db->query('ALTER TABLE sprv ADD COLUMN fp          CHAR(1)      NULL DEFAULT "N"  COMMENT "Proveedor con Fondo Promocional"');
	}
}
/*
// PARA AGREGAR EN CXP
INSERT IGNORE INTO sprm (
cod_prv, nombre, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, observa1, transac,
estampa, hora, usuario, reteiva, reten, montasa, monredu, monadic, tasa, reducida, sobretasa,
exento)
SELECT
a.proveed cod_prv, a.nombre, a.tipo_doc, a.numero, a.fecha, a.totbruto monto, a.totiva impuesto,
a.monto1+a.reten+a.reteiva abonos, a.fecha vence, ' ' observa1, a.transac, a.estampa, a.hora, a.usuario,
a.reteiva, a.reten, a.montasa, a.monredu, a.monadic, a.tasa, a.reducida, a.sobretasa, a.exento
FROM gser a
LEFT JOIN sprm b ON a.transac = b.transac
WHERE b.cod_prv IS NULL AND a.credito > 0 AND monto1 = 0 AND a.tipo_doc <> 'XX'


INSERT INTO bmov (codbanc, moneda, numcuent, banco, saldo, tipo_op, numero, fecha, clipro, codcp, nombre, monto, concepto, benefi, posdata, abanco, liable, transac, usuario, estampa, hora, anulado, susti, negreso)
SELECT a.banco codbanc, 'Bs' moneda, b.numcuent, b.banco, b.saldo, a.tipo_op, a.numche numero, a.fecha, 'P' clipro,
a.cod_prv codcp, a.nombre, a.monto, a.observa1 concepto, a.benefi, '' posdata, '' abanco, 'S' liable,
a.transac, a.usuario, a.estampa, a.hora, 'N' anulado , '' susti, a.negreso
FROM sprm a
JOIN banc b on a.banco = b.codbanc
WHERE a.fecha=20170502 AND a.tipo_doc = 'AB' AND tipo_op = 'ND'


*/
