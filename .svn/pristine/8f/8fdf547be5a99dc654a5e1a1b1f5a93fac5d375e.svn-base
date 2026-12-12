<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Scli extends Controller {
	var $genesal = true;
	var $mModulo = 'SCLI';
	var $titp    = 'Clientes';
	var $tits    = 'Clientes';
	var $url     = 'ventas/scli/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->load->library('svggraf');
		$this->load->library('pi18n');
		$this->datasis->modulo_nombre( 'SCLI', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 1000, 650, 'ventas/scli' );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		$funciones = $this->funciones($param['grids'][0]['gridname']);

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'vistacliente', 'img'=>'images/cliente.jpg','alt' => 'Resumen del cliente','label'=>'Resumen del cliente'));
		$grid->wbotonadd(array('id'=>'vistagrupo', 'img'=>'images/tux1.png','alt' => 'Resumen del Grupo','label'=>'Resumen del Grupo'));

		$grid->wbotonadd(array('id'=>'recalim', 'img'=>'images/dinero.png','alt' => 'Recalcular Limites',            'label'=>'Recalcular Limites'));

		// Boton imprimir contrato
		if($this->datasis->traevalor('SCLICONTRATO','(S)Coloca en scli campos extra para contrato y permite generarlo')=='S') {
			$grid->wbotonadd(array('id'=>'imprimec', 'img'=>'assets/default/images/print.png','alt' => 'Imprimir Contrato', 'label'=>'Contrato'));
		}

		$sobres = $this->datasis->traevalor('SCLIENCOMIENDA','Activa las encomiendas en clientes (s/N)');
		if($sobres == 'S'){
			$grid->wbotonadd(array('id'=>'sobre'  , 'img'=>'assets/default/images/print.png','alt' => 'Sobre de envio', 'label'=>'Sobre'));
		}

		$cabeza  = "<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#'";
		$cabeza1 = "<td style='vertical-align:top;'><div class='botones'><a style='text-align:left;vertical-align:top;' href='#'";

		$cola   = "</a></div></td>";
		$srutas = $this->datasis->llenaopciones('SELECT ruta, CONCAT(RUTA," ",descrip," (",vende,")") FROM sclirut ORDER BY ruta', true, 'rutactual', 'width:150px');

		if($this->datasis->sidapuede('SCLI','OTROS%')){
			$WpAdic = "
			<tr><td><div class=\"anexos\">
				<table cellpadding='0' cellspacing='0'>
					<tr>
					${cabeza} id='editacr'>".img(array('src' =>'images/check.png',   'height' => 15, 'alt' => 'Cambiar limite de credito', 'title' => 'Cambiar limite de credito', 'border'=>'0'))." Cr&eacute;dito</a></div></td>
					${cabeza} id='gclave'>".img(array('src' =>'images/candado.png','height' => 15, 'alt'=>'Cambio de Clave.', 'title' => 'Cambio de Clave', 'border'=>'0'))." Clave</a></div></td>
					</tr><tr>
					${cabeza} id='gciud' >".img(array('src' =>'images/star.png',   'height' => 15, 'alt'=>'Ciudades',         'title' => 'Ciudades',        'border'=>'0'))." Ciudad</a></div></td>
					${cabeza} id='express'>".img(array('src' =>'images/despachoexp1.png','height' => 13, 'alt'=>'Cambio de Clave.', 'title' => 'Cambio de Clave', 'border'=>'0'))." Express</a></div></td>
					</tr><tr>
					${cabeza} id='edocta'> ".img(array('src' =>'assets/default/images/print.png',   'height' => 15, 'alt' => 'Estado de Cuenta', 'title' => 'Estado de Cuenta', 'border'=>'0'))." E/Cta</a></div></td>
					${cabeza} id='imprime'>".img(array('src' =>'assets/default/images/print.png','height' => 15, 'alt'=>'Referencia comercial', 'title' => 'Referencia comercial', 'border'=>'0'))." R/Com</a></div></td>
					</tr><tr>
					${cabeza} id='bvinculos'>".img(array('src' =>'images/grupo.jpg', 'height' => 15, 'alt' => 'Estado de Cuenta', 'title' => 'Estado de Cuenta', 'border'=>'0'))." Vinculo</a></div></td>
					${cabeza} id='bvincular'>".img(array('src' =>'images/grupo.jpg', 'height' => 15, 'alt'=>'Referencia comercial', 'title' => 'Referencia comercial', 'border'=>'0'))." Vincula</a></div></td>
					</tr>
					";

			$smod = $this->datasis->sidapuede('SCLI','MODIFICA%');
			$WpAdic .= "
					<tr>
						<td colspan='2'>
							<table style='border-collapse:collapse;padding:0px;width:99%;border:1px solid #AFAFAF;'><tr>
								<td style='vertical-align:top;'><a id='verutas'>".img(array('src' =>'images/camion.png', 'height'=>30, 'alt'=>'Ver de Rutas', 'title'=> 'Ver Rutas', 'border'=>'0'))."</a></td>
								${cabeza1} id='rutas'>Rutas</a></div></td>";

			if($smod){
				$WpAdic .= "	<td style='vertical-align:center;'><a id='sumarutas' >".img(array('src' =>'images/agrega4.png',     'height'=> 25, 'alt'=>'Asignacion de Rutas',           'title'=>'Agregar cliente a ruta',        'border'=>'0'))."</a></td>
								<td style='vertical-align:center;'><a id='restarutas'>".img(array('src' =>'images/elimina4.png',    'height'=> 25, 'alt'=>'Elimina el cliente de la ruta', 'title'=>'Elimina el cliente de la ruta', 'border'=>'0'))."</a></td>
								<td style='vertical-align:center;'><a id='todorutas' >".img(array('src' =>'images/agregatodo4.png', 'height'=> 25, 'alt'=>'Agrega todo lo seleccionado',   'title'=>'Agrega todo lo seleccionado',   'border'=>'0'))."</a></td>";
			}else{
				$WpAdic .= "<td></td><td></td><td></td>";
			}

			$WpAdic .= "</tr><tr>
								<td colspan='5'>Ruta: ${srutas} </td>
							</tr>
							</table>
						</td>
					</tr>
					";

			$WpAdic .= "
				</table>
				</div>
			</td></tr>\n
			";

			$grid->setWpAdicional($WpAdic);
		}

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',   'title'=>'Agregar/Editar Cliente'  ),
			array('id'=>'feditcr',  'title'=>'Cambia Limite de Credito'),
			array('id'=>'feditex',  'title'=>'Preferencias de Entregas'),
			array('id'=>'fshow',    'title'=>'Mostrar Registro'        ),
			array('id'=>'fborra',   'title'=>'Eliminar Registro'       ),
			array('id'=>'fciud',    'title'=>'Gestionar ciudades'      ),
			array('id'=>'fruta',    'title'=>'Gestionar Rutas'         ),
			array('id'=>'fasocia',  'title'=>'Clientes Vinculados'     ),
			array('id'=>'fvincular','title'=>'Vincular clientes'       )
		);

		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['script']      = script('sinvmaes.js');
		$param['script']     .= script('chosen.jquery.min.js');
		$param['style']       = style('chosen.min.css');

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['funciones']   = $funciones;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SCLI', 'JQ');
		$param['otros']       = $this->datasis->otros('SCLI', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['postready']   = $this->postready();
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Despues del document ready
	function postready(){
		$consulrif=trim($this->datasis->traevalor('CONSULRIF'));
		// Busca la cedula en el CNE
		$postready = '
		function consulcne(campo){
			vrif=$("#"+campo).val();
			naci="V";
			if(vrif.length==0){
				alert("Debe introducir primero una Cedua de Identidad");
			}else{
				vrif=vrif.toUpperCase();
				$("#riffis").val(vrif);
				window.open("http://www.cne.gov.ve/web/registro_electoral/ce.php?nacionalidad="+vrif.substr(0,1)+"&cedula="+vrif.substr(1),"CONSULCNE","height=400,width=510");
			}
		};';

		// Buscar en el SENIAT
		$postready .= '
		function consulrif(campo){
			vrif=$("#"+campo).val();
			if(vrif.length==0){
				alert("Debe introducir primero un RIF");
			}else{
				vrif=vrif.toUpperCase();
				$("#riffis").val(vrif);
				window.open("'.$consulrif.'"+"?p_rif="+vrif,"CONSULRIF","height=350,width=410");
			}
		};';

		return $postready;
	}

	//******************************************************************
	// Funciones de los Botones
	function bodyscript($grid0){
		$this->datasis->creaentmenus( 'SCLIOTR', 'cambiadias', 'Dias de Credito', 'Dias de Credito');
		$bodyscript = '<script type="text/javascript"> var xestatus = ""; var xurl = "'.site_url($this->url.'dataedit').'";';
		$ngrid = '#newapi'.$grid0;

		$mSQL = 'SELECT nombre, nombre descrip FROM formatos WHERE nombre LIKE "SCLI%"';
		$refeco = $this->datasis->llenaopciones($mSQL, false, 'refeco');
		$refeco = str_replace('"',"'",$refeco);
		//$refeco = str_replace('Seleccione',"Ninguno",$refeco);

		$bodyscript .= '
		$("#imprime").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<b>Dirigido a:</b><br><input type=\'text\' id=\'ddirigido\' name=\'ddirigido\' value=\'\' size=\'40\'><br><br>Seleccione un Formato: '.$refeco.'",{
					buttons: { "Aceptar": true},
					submit: function(e,v,m,f){
						var url = \''.site_url('formatos/ver').'/\'+f.refeco+\'/\'+id;
						var w = window.open("'.site_url('ajax/dummy').'","ctrabajo", \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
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
				$.prompt("<h1>Por favor Seleccione un cliente</h1>");
			}
		});';

		// Boton imprimir contrato
		if($this->datasis->traevalor('SCLICONTRATO','(S)Coloca en scli campos extra para contrato y permite generarlo')=='S') {
			$bodyscript .= '
			$("#imprimec").click(function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
	
					var url = \''.site_url('formatos/ver/SCLIC').'/\'+id;
					$.prompt("<b>Dirigido a:</b><br><input type=\'text\' id=\'ddirigido\' name=\'ddirigido\' value=\'\' size=\'40\'>",{
						buttons: { "Aceptar": true},
						submit: function(e,v,m,f){
							var w = window.open("'.site_url('ajax/dummy').'","ctrabajo", \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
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
					$.prompt("<h1>Por favor Seleccione un cliente</h1>");
				}
			});';

		}
		// Fin Boton imprimir contrato

		$this->datasis->creaentmenus('SCLIOTR', 'sincrosuc', 'Sincro Sucursal', 'Sincro Sucursal' );
		$bodyscript .= '
		function sincrosuc(){
			$.prompt("<h1>Sincronizar clientes con la sucursal</h1>",
			{
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.blockUI({message: "<h1>Sincronizando.....</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
						$.post("'.site_url('ventas/scli/sincrosuc').'",
						function(data){ 
							$.unblockUI()
							alert("Sincronizacion concluida") 
						});
					}
				}
			});
		};';



		$sobres = $this->datasis->traevalor('SCLIENCOMIENDA');
		if($sobres == 'S'){
			$bodyscript .= '
			$("#sobre").click( function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					window.open("'.site_url('formatos/ver/SCLISOBRE').'/"+id,"csobre", \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
				}else{
					$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
				}
			});';
		}

		$bodyscript .= '
		$("#recalim").click( function(){
			$.prompt("<h1>Recalcular limites segun la tasa de cambio?</h1>",{
				buttons: { Aceptar: 1, Salir: 0},
				submit: function(e,v,m,f){
					if ( v == 1 ){
						$.post("'.site_url($this->url.'recalim').'",
						function(data){
							alert(data);
						});
					}
				}
			});

		});
		';

		$bodyscript .= '
		$("#vistacliente").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url('ventas/scli/vistacliente/').'/\'+ret.id, \'_blank\', \'width=1000, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
			}
		});
		';

		$mSQL='SELECT codigo, CONCAT(codigo," ",nombre) nombre FROM sclicm ORDER BY codigo';

		$cmatriz = $this->datasis->llenaopciones($mSQL, false, 'grupo');
		$cmatriz = str_replace('"',"'",$cmatriz);

		$bodyscript .= '
		$("#vistagrupo").click(function () {
			$.prompt(
				"<h1>Seleccione el grupo a consultar</h1>" +
					"'.$cmatriz.'",
				{
					buttons: { Aceptar: 1, Salir: 0 },
					submit: function (e, v, m, f) {
						if (v === 1) { 
							window.open(\''.site_url('ventas/scli/vistagrupo/').'/\'+f.grupo, \'_blank\', \'width=1000, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
						}
				}
			});
		});

		';

		$bodyscript .= '
		$("#edocta").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
				'.$this->datasis->jwinopen(site_url('reportes/ver/SMOVECU/SCLI/').'/\'+ret.cliente').';
			} else { $.prompt("<h1>Por favor Seleccione un Cliente</h1>");}
		});
		';

		// Creditos
		$smod = $this->datasis->sidapuede('SCLI','MODIFICA%');
		$plim = $this->datasis->sidapuede('SCLIOTR', 'SCLILIMITE()');   //
		$pext = $this->datasis->sidapuede('SCLIOTR', 'SCLITOLERA()');   //Extra credito
		$paxt = $this->datasis->sidapuede('SCLIOTR', 'SCLIMAXTOLE()');  //Asigna Extra credito
		if($smod || $plim || $paxt || $pext){
			$bodyscript .= '
			$("#editacr").click( function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id){
					var ret = $("'.$ngrid.'").getRowData(id);
					mId = id;
					$.post("'.site_url('ventas/scli/creditoedit/modify').'/"+id, function(data){
						$("#fedita").html("");
						$("#fvincular").html("");
						$("#feditcr").html(data);
						$("#feditcr").dialog({height: 390, width: 650, title: "Cambia Limite de Credito"});
						$("#feditcr").dialog( "open" );
					});
				} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
			});';
		} else {
			$bodyscript .= '
			$("#editacr").click( function(){
				$.prompt("<h1>No tiene privilegios para cambiar Limite de Creditos</h1>");
			});';
		}

		//Privilegios express
		$bodyscript .= '
		$("#express").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				var ret = $("'.$ngrid.'").getRowData(id);
				mId = id;
				$.post("'.site_url('ventas/scli/expressedit/modify').'/"+id, function(data){
					$("#fedita").html("");
					$("#feditex").html(data);
					$("#feditex").dialog({height: 200, width: 450});
					$("#feditex").dialog( "open" );
				});
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		});';

		// Clave de Acceso
		$bodyscript .= '
		$("#gclave").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("'.$ngrid.'").getRowData(id);
				mId = id;
				$.post("'.site_url('ventas/scli/claveedit/modify').'/"+id, function(data){
					$("#fedita").html("");
					$("#fvincular").html("");
					$("#feditcr").html(data);
					$("#feditcr").dialog({height: 300, width: 400, title: "Cambiar la clave"});
					$("#feditcr").dialog( "open" );
				});
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		});';

		$bodyscript .= '
		function scliadd(){
			xestatus = "add";
			$.post("'.site_url('ventas/scli/dataedit/create').'",
			function(data){
				$("#feditcr").html("");
				$("#fvincular").html("");
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function scliedit() {
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				xestatus = "edit";
				var ret  = $("'.$ngrid.'").getRowData(id);
				mId = id;
				$.post("'.site_url('ventas/scli/dataedit/modify').'/"+id, function(data){
					$("#feditcr").html("");
					$("#fvincular").html("");
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		};';

		$bodyscript .= '
		function sclidel() {
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				xestatus = "del";
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("'.$ngrid.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								$.prompt("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								$.prompt("Registro no se puede eliminado");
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
		function sclishow(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				xestatus = "show";
				var ret  = $("'.$ngrid.'").getRowData(id);
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog({height: 450, width: 700, title: "Mostrar"});
					$("#fshow").dialog("open");
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$botones ='"C.N.E.": function() { consulcne("rifci"); },';

		// Ciudad
		$bodyscript .= '
		$("#gciud").click(function(){
			$.post("'.site_url($this->url.'ciuform').'",
			function(data){
				$("#fciud").html(data);
				$("#fciud").dialog({height: 400, width: 320, title: "Ciudades"});
				$("#fciud").dialog( "open" );
			});
		});';

		// Rutas
		$bodyscript .= '
		$("#rutas").click(function(){
			$.post("'.site_url($this->url.'rutasform').'",
			function(data){
				$("#fruta").html(data);
				$("#fruta").dialog({height: 450, width: 650});
				$("#fruta").dialog( "open" );
			});
		});';

		// Ver Rutas
		$bodyscript .= '
		$("#verutas").click(function(){
			var ruta = $("#rutactual").val();
			if(ruta == "-"){
				$.prompt("<h1>Por favor Seleccione una Ruta para ver</h1>");
				return false;
			}
			$.post("'.site_url($this->url.'rutasver').'/"+ruta,
			function(data){
				$("#fciud").html(data);
				$("#fciud").dialog({height: 470, width: 580, title: "Clientes en Rutas"});
				$("#fciud").dialog( "open" );
			});
		});';

		$dias = $this->datasis->llenadias();

		// Suma Rutas
		$bodyscript .= '
		$("#sumarutas").click(function(){
			var id   = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			var ruta = $("#rutactual").val();
			if(ruta == "-"){
				$.prompt("<h1>Por favor Seleccione una Ruta</h1>");
				return false;
			}
			if(id){
				$.prompt("<b>Agregar cliente a Ruta para el Dia: </b> '.$dias.' ",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
							$.post("'.site_url($this->url.'rutasuma').'/"+id+"/"+ruta+"/"+f.fdias,
							function(data){

							});
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		// Suma todos a la Rutas
		$bodyscript .= '
		$("#todorutas").click(function(){
			var id   = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			var ruta = $("#rutactual").val();
			if(ruta == "-"){
				$.prompt("<h1>Por favor Seleccione una Ruta</h1>");
			}else{
				$.post("'.site_url($this->url.'rutatodo').'/"+ruta,
				function(data){
					$("#fciud").html(data);
					$("#fciud").dialog({height: 450, width: 610, title: "Rutas"});
					$("#fciud").dialog( "open" );
				});
			}
		});';

		// Resta Rutas
		$bodyscript .= '
		$("#restarutas").click(function(){
			var id   = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			var ruta = $("#rutactual").val();
			if(ruta == "-"){
				$.prompt("<h1>Por favor Seleccione una Ruta</h1>");
				return false;
			}
			if(id){
				$.post("'.site_url($this->url.'rutaresta').'/"+id+"/"+ruta,
				function(data){
					//$("#fciud").html(data);
					//$("#fciud").dialog({height: 450, width: 610, title: "Rutas"});
					//$("#fciud").dialog( "open" );
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		// Vinculos
		$bodyscript .= '
		$("#bvinculos").click(function(){
			$.post("'.site_url($this->url.'asociaform').'",
			function(data){
				$("#fasocia").html(data);
				$("#fasocia").dialog({height: 450, width: 650});
				$("#fasocia").dialog( "open" );
			});
		});';

		// Vincular
		$bodyscript .= '
		$("#bvincular").click( function(){
			$.post("'.site_url('ventas/scli/vincular/modify').'/", function(data){
				$("#fedita").html("");
				$("#fvincular").html(data);
				$("#fvincular").dialog({height: 450, width: 600, title: "Vincular clientes"});
				$("#fvincular").dialog( "open" );
			});
		});';

		$bodyscript .= '
		$("#fvincular").dialog({
			autoOpen: false, height: 400, width: 650, modal: true,
			buttons: {
				"Vincular": function(){
					var murl = $("#df1").attr("action");
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							if(r.length == 0){
								$.prompt("Cambio Guardado");
								$("#cliente").val();
								$("#nombre").val();
								$("#rifci").val();
								return true;
							}else{
								$("#fvincular").html(r);
							}
						}
				})},
				"Salir": function(){
					$("#fvincular").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#fvincular").html("");
			}
		});';


		$bodyscript .= '
		$("#feditcr").dialog({
			autoOpen: false, height: 400, width: 650, modal: true,
			buttons: {
				"Guardar": function(){
					var murl = $("#df1").attr("action");
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							if(r.length == 0){
								$.prompt("Cambio Guardado");
								$("#feditcr").dialog( "close" );
								grid.trigger("reloadGrid",[{current:true}]);
								return true;
							}else{
								$("#feditcr").html(r);
							}
						}
				})},
				"Cancelar": function(){
					$("#feditcr").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#feditcr").html("");
			}
		});';


		$bodyscript .= '
		$("#feditex").dialog({
			autoOpen: false, height: 400, width: 650, modal: true,
			buttons: {
				"Guardar": function(){
					var murl = $("#df1").attr("action");
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							if(r.length == 0){
								$.prompt("Cambio Guardado");
								$("#feditex").dialog( "close" );
								grid.trigger("reloadGrid",[{current:true}]);
								return true;
							}else{
								$("#feditex").html(r);
							}
						}
				})},
				"Cancelar": function(){
					$("#feditex").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#feditex").html("");
			}
		});';


		$bodyscript .= '
		$("#fciud").dialog({
			autoOpen: false, height: 400, width: 320, modal: true,
			close: function() {
				$("#fciud").html("");
			}
		});';

		$bodyscript .= '
		$("#fruta").dialog({
			autoOpen: false, height: 400, width: 320, modal: true,
			close: function() {
				setselectvals();
				$("#fruta").html("");
			}
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 550, width: 830 , modal: true,
			buttons: {
				"Guardar": function() {
					var murl = $("#df1").attr("action");
					var mapli = "";
					var marea = "";
					var mdata = $("#df1").serializeArray();
					mdata.forEach(	function ( cv, indice){
						if (cv.name == "aplicacion"){ mapli += cv.value+", ";}
					});
					mdata.forEach(	function ( cv, indice){
						if (cv.name == "aplicacion"){ cv.value = mapli;}
					});
					mdata.forEach(	function ( cv, indice){
						if (cv.name == "area"){	marea += cv.value+", ";	}
					});
					mdata.forEach(	function ( cv, indice){
						if (cv.name == "area"){	cv.value = marea;}
					});
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: mdata, //$("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid",[{current:true}]);
									idactual = json.pk.id;
									return true;
								} else {
									$.prompt(json.mensaje);
								}
							} catch(e) {
								$("#fedita").html(r);
							}
						}
					})
				},
				"Guardar y Seguir": function(){
					var murl = $("#df1").attr("action");
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									$.prompt("<h1>Registro Guardado con exito</h1>",{
										submit: function(e,v,m,f){
											setTimeout(function(){ $("'.$ngrid.'").jqGrid(\'setSelection\',json.pk.id);}, 500);
										}}
									);
									grid.trigger("reloadGrid");
									idactual = json.pk.id;
									if(xestatus == "add"){
										$.post(xurl+"/create/"+idactual,function(ddata){
											$("#fedita").html(ddata);
										});
									} else {
										$( "#fedita" ).dialog( "close" );
									};
									return true;
								} else {
									$.prompt(json.mensaje);
								}
							} catch(e) {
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
			}
		});';


		$bodyscript .= $this->jqdatagrid->bsfshow( $height = '370', $width = '700' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '300' );

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}



	//****************************************
	// funciones
	//
	function funciones($grid){
		$forma = 'No tiene Acceso a Modificar Credito';
		if ( $this->datasis->puede_ejecuta('SCLILIMITE', 'SCLI') ) {
			if ( $this->datasis->puede_ejecuta('SCLITOLERA', 'SCLI') ) {
				if ( $this->datasis->puede_ejecuta('SCLIMAXTOLE', 'SCLI')) {
					$forma .= "<table align='center' width='95%'>";
					$forma .= "<tr><td>Tiene Cr&eacute;dito:</td><td> <select name='credito' id='credito' title='Asignar o suspender Credito' value='\"+ret.credito+\"'><option value='S'>Activo</option><option value='N'>Suspender</option></select></td></tr>";
					$forma .= "<tr><td>D&iacute;as de Cr&eacute;dito: </td><td><input class='inputnum' type='text' id='formap' name='formap' value='\"+ret.formap+\"' size='3' style='text-align:right;'></td></tr>";
					$forma .= "<tr><td>Monto L&iacute;mite: </td><td><input class='inputnum' type='text' id='limite' name='limite' value='\"+ret.limite+\"' size='7' style='text-align:right;'></td></tr>";
					$forma .= "<tr><td>Margen de Tolerancia:</td><td><input class='inputnum' type='text' id='tolera' name='tolera' value='\"+ret.tolera+\"' size='7' style='text-align:right;'>%</td></tr>";
					$forma .= "<tr><td>M&aaacute;xima Tolerancia:</td><td><input class='inputnum' type='text' id='maxtole' name='maxtole' value='\"+ret.maxtole+\"' size='7' style='text-align:right;'>%</td></tr>";
				} else {
					$forma .= "<table align=\'center\' width=\'95%\'>";
					$forma .= "<tr><td>Tiene Cr&eacute;dito:</td><td> <select name=\'credito\' id=\'credito\' title=\'Asignar o suspender Credito\' value=\'\"+ret.credito+\"\'><option value=\'S\'>Activo</option><option value=\'N\'>Suspender</option></select></td></tr>";
					$forma .= "<tr><td>D&iacute;as de Cr&eacute;dito: </td><td><input class=\'inputnum\' type=\'text\' id=\'formap\' name=\'formap\' value=\'\"+ret.formap+\"\' size=\'3\' style=\'text-align:right;\'></td></tr>";
					$forma .= "<tr><td>Monto L&iacute;mite: </td><td><span style=\'text-align:right;\'>\"+ret.limite+\"</span></td></tr>";
					$forma .= "<tr><td>Margen de Tolerancia:</td><td><input class=\'inputnum\' type=\'text\' id=\'tolera\' name=\'tolera\' value=\'\"+ret.tolera+\"\' size=\'7\' style=\'text-align:right;\'>%</td></tr>";
					$forma .= "<tr><td>M&aacute;xima Tolerancia:</td><td><span style=\'text-align:right;font-size:130%;\'>\"+ret.maxtole+\"%</td></tr>";
				}
			} else {
				$forma .= "<table align=\'center\' width=\'95%\'>";
				$forma .= "<tr><td width=\'40%\'>Tiene Credito:</td><td>\"+mcredito+\"</td></tr>";
				$forma .= "<tr><td>D&iacute;as de Cr&eacute;dito:</td><td><input class=\'inputnum\' type=\'text\' id=\'formap\' name=\'formap\' value=\'\"+ret.formap+\"\' size=\'3\' style=\'text-align:right;\'></td></tr>";
				$forma .= "<tr><td>Monto L&iacute;mite:</td><td><span  style=\'text-align:right;font-size:130%;\'>\"+ret.limite+\"</td></tr>";
				$forma .= "<tr><td>Margen de Tolerancia:</td><td><span style=\'text-align:right;font-size:130%;\'>\"+ret.tolera+\"%</td></tr>";
				$forma .= "<tr><td>M&aacute;xima Tolerancia:</td><td><span style=\'text-align:right;font-size:130%;\'>\"+ret.maxtole+\"%</td></tr>";
			}
			$forma .= "<tr><td colspan=\'2\'>Observaciones: </td></tr><tr><td colspan=\'2\'><textarea id=\'observa\' name=\'observa\' rows=\'3\' cols=\'50\' ></textarea></td></tr>";
			$forma .= "</table>";
		}

		// Busca el RIF en el SENIAT
		$funciones = '
		$("#tiva").change(function () { anomfis(); }).change();
		$("#maintabcontainer").tabs();
		';

		// Valida RIF o Cedula
		$funciones .= '
		function chrif(rif){
			rif.toUpperCase();
			var patt=/((^[VEJG][0-9])|(^[P][A-Z0-9]))/;
			if(patt.test(rif)){
				return true;
			}else{
				return false;
			}
		};';

		// Valida RIF o CI con mensaje
		$funciones .= '
		function rchrifci(value, colname) {
			value.toUpperCase();
			var patt=/((^[VEJG][0-9])|(^[P][A-Z0-9]))/;
			if( !patt.test(value) )
				return [false,"El Rif colocado no es correcto, por favor verifique con el SENIAT."];
			else
				return [true,""];
		};';

		// Fusionar Cliente
		$funciones .= '
		function fusionar(){
			var yurl = "";
			var id = $("#newapi'.$grid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mnuevo = "";
				var ret = $("#newapi'.$grid.'").jqGrid(\'getRowData\',id);
				var mviejo = ret.cliente;
				$.prompt("<h1>Cambiar C&oacute;digo</h1>Cliente: <b>"+ret.nombre+"</b><br>C&oacute;digo Actual: <b>"+ret.cliente+"</b><br><br>C&oacute;digo Nuevo <input type=\'text\' id=\'codnuevo\' name=\'mcodigo\' size=\'6\' maxlength=\'5\' autocomplete=\'off\'>",{
					buttons: { Cambiar: true, Salir: false},
					submit: function(e,v,m,f){
						mnuevo = f.mcodigo;
						if(v==1){
							if(mnuevo==""){
								apprise("El c&oacute;digo nuevo es obligatorio",e);
							}else{
								$.ajax({
									url: "'.site_url('ventas/scli/scliexiste').'",
									global: false,
									type: "POST",
									data: {\'codigo\' : mnuevo },
									dataType: "text",
									async: false,
									success: function(sino) {
										sclicambia(sino, mviejo, mnuevo, ret.nombre);
									},
									error: function(h,t,e){
										apprise("Error..codigo="+mnuevo+" ",e);
									}
								});
							}
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
			}
		};
		';

		$funciones .= '
		function sclicambia( sino, mviejo, mnuevo, nviejo ) {
			//$.prompt(sino+" "+mviejo+" "+mnuevo);
			var aprueba = false;
			if (sino.substring(0,1)=="S"){
				apprise("<h1>FUSIONAR: Ya existe el cliente</h1><h2 style=\"background: #ffdddd;text-align:center;\">("+mnuevo+") "+sino.substring(1)+"</h2><p style=\"font-size:130%\">Si prosigue se eliminara el cliente ("+mviejo+") "+nviejo+"<br>y los movimientos seran agregados a ("+mnuevo+") </p> <p style=\"font-size:2em;color:red;text-align:center\">**Tenga en cuenta de que este procedimiento es irreversible**</p> <p style=\"align:center;font-size:150%\">Desea <strong>Fusionarlos?</"+"strong></"+"p>",
					{ "confirm":true, "textCancel":"Salir", "textOk":"Proseguir"},
					function(v){
						if (v) {
							sclifusdef(mnuevo, mviejo)
							$(gridId1).trigger("reloadGrid");
						}
					}
				);
			} else {
				apprise("<h1>Sustituir c&oacute;digo actual</h1> <center><h2 style=\"background: #ddeedd\">"+mviejo+" por "+mnuevo+"</"+"h2></"+"center> <p style=\"font-size:130%\">Al cambiar de codigo del cliente, todos los movimientos y estadisticas <br>se cambiaran correspondientemente.</p><p style=\"font-size:2em;color:red;text-align:center\">**Tenga en cuenta de que este procedimiento es irreversible**</p> ",
					{ "confirm":true, "textCancel":"Salir", "textOk":"Proseguir"},
					function(v){
						if (v) {
							sclifusdef(mnuevo, mviejo);
							$(gridId1).trigger("reloadGrid");
						}
					}
				)
			}
		};

		function sclifusdef(mnuevo, mviejo){
			$.ajax({
				url: "'.site_url('ventas/scli/sclifusion').'",
				global: false,
				type: "POST",
				data: { mviejo: mviejo, mnuevo:mnuevo },
				dataType: "text",
				async: false,
				success: function(sino) {
					alert(sino,"Finalizado Exitosamente");
				},
				error: function(h,t,e) {
					alert("Error..","Finalizado con Error" );
				}
			});
		};';

		// Ubicar en Mapa
		$funciones .= '
		function mapa(){
			var id = $("#newapi'.$grid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				window.open("'.site_url('ventas/scli/mapa').'/"+id, "mapa", "directories=no, location=no, menubar=no, scrollbars=yes, statusbar=no, tittlebar=no, width=605, height=610");
			}else{
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
			}
		};';

		// Memo del cliente
		$funciones .= '
		function sclimemo(){
			var id = $("#newapi'.$grid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var mmensaje = "";
				var ret = $("#newapi'.$grid.'").jqGrid(\'getRowData\',id);
				mmensaje = ret.mensaje;
				$.prompt("<h1>Observaciones:</h1>Cliente: <b>"+ret.nombre+"</b><br><textarea id=\'mensaje\' name=\'mensaje\' cols=\'50\' rows=\'5\' >"+ret.observa+"</textarea>",{
					buttons: { Guardar:true, Salir:false},
					callback: function(e,v,m,f){
						if (v) {
							$.ajax({
								url: "'.site_url('ventas/scli/sclimemo').'",
								global: false,
								type: "POST",
								data: ({ mensaje : encodeURIComponent(f.mensaje), mid:id }),
								dataType: "text",
								async: false,
								success: function(sino) {
									apprise(sino);
									$(gridId1).trigger("reloadGrid");
								},
								error: function(h,t,e) { apprise("Error....."+e) }
							});
						}
					}
				});
			} else
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
		}';

		// Limite de Credito
		$funciones .= '
		function sclilimite(){
			var id = $("#newapi'.$grid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid.'").jqGrid(\'getRowData\',id);
				var mcredito;
				mcredito = ( ret.credito == "S" ) ? "Activo":"Suspendido";
				$.prompt("<h1>Limite de Credito</h1>'.$forma.'",{
					buttons: { Guardar:true, Salir:false},
					callback: function(e,v,m,f){
						var data  = "";
						var forma = "";
						if (v) {
							if (f.credito != "undefined") data = data+"&credito="+f.credito;
							if (f.formap  != "undefined") data = data+"&formap="+ f.formap;
							if (f.limite  != "undefined") data = data+"&limite="+ f.limite;
							if (f.tolera  != "undefined") data = data+"&tolera="+ f.tolera;
							if (f.maxtole != "undefined") data = data+"&maxtole="+f.maxtole;
							if (f.observa != "undefined") data = data+"&observa="+encodeURIComponent(f.observa);
							data = data+"&mid="+id;
							$.ajax({
								url: "'.site_url('ventas/scli/sclilimite').'",
								global: false,
								type: "POST",
								data: data,
								dataType: "text",
								async: false,
								success: function(sino) {
									apprise(sino);
									$(gridId1).trigger("reloadGrid",[{current:true}]);
								},
								error: function(h,t,e) { apprise("Error....."+e) }
							});
						}
					}
				});
			} else
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
		}';


		// Inactivar Clientes sin movimiento
		$mSQL   = "SELECT grupo, CONCAT(grupo,' ', gr_desc) nombre FROM grcl ORDER BY grupo";
		$mgrupo = $this->datasis->llenaopciones($mSQL, true, 'mgrupo');
		$mgrupo = str_replace('"',"'",$mgrupo);
		$mgrupo = str_replace('Seleccione',"Todos",$mgrupo);

		$menvia = $this->datasis->llenaopciones($mSQL, true, 'menvia');
		$menvia = str_replace('"',"'",$menvia);
		$menvia = str_replace('Seleccione',"Ninguno",$menvia);

		$funciones .= '
		function inactivar(){
			var mcome1 = "<h1>Inactivar clientes sin compras desde:</h1>"+
				"<table align=\'center\'>"+
				"<tr><td style=\'font-weight: bold;\'>Fecha: </td><td><input id=\'mdesde\' name=\'mdesde\' size=\'10\' class=\'input\' value=\''.date('d/m/Y', strtotime('-1 year')).'\'></td></tr>"+
				"<tr><td style=\'font-weight: bold;\'>Inactivar grupo: </td><td><center>'.$mgrupo.'</center></td></tr>"+
				"<tr><td style=\'font-weight: bold;\'>Enviar al grupo: </td><td><center>'.$menvia.'</center></td></tr></table>";
			var mgene = {
			state0: {
				html: mcome1,
				buttons: {Reversar: 2, Cancelar: 0, Aceptar: 1 },
				focus: 1,
				submit:function(e,v,m,f){
					if(v == 1 ){
						e.preventDefault();
						$.ajax({
							url: \''.site_url('ventas/scli/inactivar').'\',
							global: false,
							type: "POST",
							data: ({ fecha: f.mdesde, grupo: f.mgrupo, envia: f.menvia } ),
							dataType: "text",
							async: false,
							success: function(sino) {
									alert(sino);
									$.prompt.close();
							},
							error: function(h,t,e) { alert("Error.. ",e) }
						});
						return false;
					} else if ( v == 2){
						$.post(\''.site_url('ventas/scli/reveracti').'\');
					}
				}
			}};
			$.prompt(mgene);
			$("#mdesde").datepicker({dateFormat:"dd/mm/yy"});
		};';


		// Cambiar dias de credito
		$funciones .= '
		function cambiadias(){
			$.prompt("<h1>Cambiar dias de credito a:</h1><center><input class=\'inputnum\' type=\'text\' id=\'mdias\' name=\'mdias\' value=\'\' maxlengh=\'10\' size=\'10\' > <br>Tenga en cuenta de que esta operacion es irreversible.</center><br/>", {
				buttons: { Cambiar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						if( f.mdias > 0 ) {
							$.post("'.site_url('ventas/scli/cambiadias').'/"+f.mdias,
								function(data){
									alert(data); 
								}
							);
						} else {
							alert("Debe colocar un numero mayor que 0");
						}
					}
				}
			});
		};';

		// Cambiar de vendedor
		$mSQL = "SELECT vendedor, CONCAT(vendedor,' ', nombre) nombre FROM vend ORDER BY vendedor";
		$mven = $this->datasis->llenaopciones($mSQL, true, 'mven');
		$mven = str_replace('"',"'",$mven);
		$funciones .= '
		function cambiovd(){
			var id = $("#newapi'.$grid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (!id){  
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
				return false;
			}
			$.prompt(`<h1>Cambiar de vendedor a:</h1><center>
				<div class="form-controls">
					<label for="mven">Vendedor:</label>
			 		'.$mven.'<br>
					<label for="mvenfecha">Fecha desde: </label>
			 		<input id=\'mvenfecha\' name=\'mvenfecha\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'>
					<label for="mvenhfecha">Fecha hasta: </label>
			 		<input id=\'mvenhfecha\' name=\'mvenhfecha\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'>
					<br><p style="color:red">Tenga en cuenta de que esta operacion es irreversible.</p>
				</div></center><br/>`, {
					buttons: { Cambiar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.post("'.site_url('ventas/scli/cambiovd').'/"+id,f).done(
							function(data){
								alert(data); }
						);
					}
				}
			});
		$("#mvenfecha").datepicker({dateFormat:"dd/mm/yy"});
		$("#mvenhfecha").datepicker({dateFormat:"dd/mm/yy"});
		};';

		return $funciones;
	}
	
	//******************************************************************
	// Cambia el vendedor y la factura desde la fecha
	function cambiovd($id = null){
		$mven      = $this->input->post('mven',FALSE);
		$mvenfecha = $this->input->post('mvenfecha',FALSE);
		$mvenhfecha = $this->input->post('mvenhfecha',FALSE);
		$result    = $this->datasis->dameval('SELECT count(*) as c FROM vend WHERE vendedor =?',[$mven]);
		if($result != 1) {
			echo "Vendedor no encontrado. ${mven}";
			return false;
		}

		if(!$id) {
			echo "Cliente no encontrado/a. ${id}";
			return false;
		}

		$vendedor = $this->datasis->dameval('SELECT vendedor FROM scli WHERE id =?',[$id]);
		$fecha    = substr(human_to_dbdate($mvenfecha),0,10);
		$hfecha   = substr(human_to_dbdate($mvenhfecha),0,10);		

		$this->db->where('fecha >=',$fecha)->
		where('fecha <=',$hfecha)->
		where('vd',$vendedor)->update('sfac',[
			'vd'=>$mven
		]);
		$Sfac = $this->db->affected_rows();

		$this->db->where('id',$id)->update('scli',[
			'vendedor'=>$mven
		]);
		logusu('SCLI',"Cambio ${Sfac} facturas del cliente: ${id} del vendededor: ${vendedor} a ${mven}");

		echo " Cambios realizados Facturas afectadas: ${Sfac}";
	}

	//******************************************************************
	// Cambia los dias de credito
	function cambiadias($mdias){
		$data  = $this->datasis->damesesion();
		if(isset($data['data1'])){
			$where = $data['data1'];
		}else{
			echo 'Error en el filtro, intente de nuevo...  ';
			return false;
		}
		$mdias = intval($mdias);
		if ( $mdias > 0 ){
			$mSQL = 'UPDATE scli SET formap='.$mdias.' '.$where;
			$this->db->query($mSQL);
			echo 'Registros actualizados '; //.$this->db->affected_rows();
		} else {
			echo 'Los Dias de credito debe ser mayor a 0';
		}
	}

	//******************************************************************
	// Reversar ultima inactivacion
	function reveracti(){
		$mSQL = 'UPDATE scli a JOIN sclinac b ON a.cliente=b.cliente SET a.tipo=b.tipo, a.grupo=b.grupo';
		$this->db->query($mSQL);
	}

	//******************************************************************
	// Recalcular Limites
	function recalim(){
		$dbusr = $this->db->escape($this->session->userdata('usuario'));
		$cambio = $this->datasis->dameval('SELECT referencia FROM monecam WHERE moneda="USD" ORDER BY fecha DESC LIMIT 1');
		if ($cambio <= 0){
			echo 'Error en la tasa de cambio '.$cambio;
			return;
		}
		
		// Llenar el log sclibitalimit
		$mSQL = '
		INSERT INTO sclibitalimit (cliente,credito,creditoant,limite,limiteant,tolera,toleraant,maxtol,formap,formapsant,diastole,diastoleant,maxtolant,motivo,estampa,usuario,limdol,tasadol)
		SELECT cliente, credito, credito creditoant,'.$cambio.'*limited limite,
		limite limiteant, tolera, tolera toleraant, maxtole maxtol, formap, formap formapsant, diastole, diastole diastoleant, maxtole maxtolant, "Homologacion a cambio actual '.$cambio.'" motivo, curdate() estampa, 
		'.$dbusr.' usuario, limdol, '.$cambio.' tasadol
		FROM scli a WHERE limited > 0 ';
		$this->db->query($mSQL);
		
		$mSQL   = 'UPDATE scli SET limite=limited*'.$cambio.' WHERE limited>0'; 
		$this->db->query($mSQL);
		
		logusu('SCLI',"Homologado limites al cambio actual ${cambio}");
		echo 'Calculo concluido, Cambio: '.$cambio;   
	}

	//******************************************************************
	// Inactivar
	function inactivar(){
		$fecha   = $this->input->post('fecha');
		$fecha   = substr(human_to_dbdate($fecha),0,10);
		$dbfecha = $this->db->escape($fecha);

		$grupo   = $this->input->post('grupo');
		$dbgrupo = $this->db->escape($grupo);

		$envia   = $this->input->post('envia');
		$dbenvia = $this->db->escape($envia);

		if ( $grupo == '-' )
			$where = 'WHERE tipo<>"0" AND fecha2<'.$dbfecha;
		else
			$where = 'WHERE tipo<>"0" AND fecha2<'.$dbfecha.' AND grupo='.$dbgrupo;

		$mSQL  = 'DROP TABLE IF EXISTS sclinac';
		$this->db->query($mSQL);
		$mSQL  = 'CREATE TABLE sclinac SELECT curdate() fecha, cliente, tipo, grupo FROM scli '.$where;
		$this->db->query($mSQL);
		$cuenta = $this->datasis->dameval('SELECT COUNT(*) FROM sclinac');

		if ( $envia == '-' )
			$mSQL  = 'UPDATE scli SET tipo="0" '.$where;
		else
			$mSQL  = 'UPDATE scli SET tipo="0", grupo='.$this->db->escape($envia).' '.$where;

		$this->db->query($mSQL);
		logusu('SCLI',"Clientes INACTIVADOS");
		echo "Inactivados ".$cuenta." clientes sin movimiento desde el ".$this->input->post('fecha');
	}

	//******************************************************************
	//  Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$i       = 1;
		$editar  = 'false';
		$linea   = 1;

		$link   = site_url('ajax/buscacpla');

		$mSQL = "SELECT grupo, CONCAT(grupo, ' ', gr_desc) banco FROM grcl ORDER BY grupo ";
		$agrupo  = $this->datasis->llenajqselect($mSQL, false);

		$mSQL = "SELECT codigo, CONCAT(codigo, ' ', nombre) nombre FROM zona ORDER BY codigo ";
		$azona  = $this->datasis->llenajqselect($mSQL, false);

		$mSQL = "SELECT TRIM(ciudad) ciudad, TRIM(ciudad) nombre FROM ciud ORDER BY ciudad ";
		$aciudad  = $this->datasis->llenajqselect($mSQL, false);

		$mSQL = "SELECT vendedor, concat( vendedor, ' ',TRIM(nombre)) nombre FROM vend ORDER BY nombre ";
		$avende  = $this->datasis->llenajqselect($mSQL, true);


		$grid  = new $this->jqdatagrid;

		$grid->addField('cliente');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:6, maxlength: 5 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$grid->addField('grupo');
		$grid->label('Grupo');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: '.$agrupo.',  style:"width:250px"}',
			'stype'         => "'text'",
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$linea = $linea + 1;
		$grid->addField('rifci');
		$grid->label('RIF/C.I.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ custom:true, custom_func: rchrifci }',
			'editoptions'   => '{ size:13, maxlength: 13 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"RIF o C.I." }'
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 45 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"1":"Precio 1","2":"Precio 2","3":"Precio 3","4":"Precio 4", "5":"Mayor 5", "0":"Inactivo 0" }, style:"width:150px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$linea = $linea + 1;
		$grid->addField('contacto');
		$grid->label('Contacto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			//'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$linea = $linea + 1;
		$grid->addField('tiva');
		$grid->label('Condici&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"C":"Contribuyente","E":"Especial","N":"No Contribuyente","R":"R. Exento", "O":"Otro"}, style:"width:150px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$linea = $linea + 1;
		$grid->addField('ftp');
		$grid->label('FTP');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"C":"Contribuyente","E":"Especial","N":"No Contribuyente","R":"R. Exento", "O":"Otro"}, style:"width:150px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$linea = $linea + 1;
		$grid->addField('cuenta');
		$grid->label('Cta.Contable');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			//'editoptions'   => '{'.$grid->autocomplete($link, 'cuenta','cucucu','<div id=\"cucucu\"><b>"+ui.item.descrip+"</b></div>').'}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));


/*		$grid->addField('auxiliar');
		$grid->label('Auxiliar');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:8, maxlength: 6 }'
		));
*/

		$grid->addField('canticipo');
		$grid->label('Cta.Anticipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			//'editoptions'   => '{'.$grid->autocomplete($link, 'canticipo','cacaca','<div id=\"cacaca\"><b>"+ui.item.descrip+"</b></div>').'}',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));


		$grid->addField('dire11');
		$grid->label('Direcci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));
/*
		$grid->addField('credito');
		$grid->label('Cr&eacute;dito');
		$grid->params(array(
			//'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"S":"Activo","N":"Suspendido" }, style:"width:100px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$linea = $linea + 1;
		$grid->addField('dire12');
		$grid->label('Direcci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editoptions'   => '{ size:40, maxlength: 40 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));
*/

		$grid->addField('mmargen');
		$grid->label('% Mayor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:false }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{ decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1, label:"Desc. Mayor %" }'
		));

		$grid->addField('formap');
		$grid->label('Dias CR');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editoptions'   => '{ size:5, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$linea = $linea + 1;
		$grid->addField('ciudad1');
		$grid->label('Ciudad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: '.$aciudad.', style:"width:300px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$grid->addField('zona');
		$grid->label('Zona');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'select'",
			'editrules'     => '{ edithidden:true, required:true }',
			'editoptions'   => '{ value: '.$azona.',  style:"width:220px"}',
			'stype'         => "'text'",
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$linea = $linea + 1;
		$grid->addField('vendedor');
		$grid->label('Vendedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: '.$avende.',  style:"width:220px"}',
			'stype'         => "'text'",
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$grid->addField('telefono');
		$grid->label('Tel&eacute;fono 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editoptions'   => '{ size:30, maxlength: 30 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$linea = $linea + 1;
		$grid->addField('telefon2');
		$grid->label('Tel&eacute;fono 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editoptions'   => '{ size:30, maxlength: 25 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$grid->addField('porvend');
		$grid->label('Comisi&oacute;n V %');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:false }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$grid->addField('socio');
		$grid->label('Socio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$linea = $linea + 1;
		$grid->addField('cmatriz');
		$grid->label('Vinculo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			//'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 18 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$grid->addField('fecha2');
		$grid->label('U.Venta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('cobrador');
		$grid->label('Cobrador');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: '.$avende.',  style:"width:220px"}',
			'type'         => "'text'",
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$grid->addField('credito');
		$grid->label('Cr&eacute;dito');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"S":"Activo","N":"Suspendido" }, style:"width:100px" }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$grid->addField('limite');
		$grid->label('L&iacute;mite');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$linea = $linea + 1;
		$grid->addField('email');
		$grid->label('Email');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			//'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 18 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:2 }'
		));

		$linea = $linea + 1;
		$grid->addField('url');
		$grid->label('URL');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 18 }',
			'formoptions'   => '{ rowpos:'.$linea.', colpos:1 }'
		));

		$grid->addField('observa');
		$grid->label('Observaci&oacute;n');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "{rows:2, cols:60}",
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

		$grid->addField('sucursal');
		$grid->label('Sucursal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));

		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('385');
		$grid->setHeight('$("#RightPane").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
		function(id){
			if (id){
				var ret = $(gridId1).jqGrid(\'getRowData\',id);
				var uve = " U. Venta "+ret.fecha2;
				if(ret.fecha2==""){
					uve = "";
				}

				$(gridId1).jqGrid("setCaption", ret.nombre+uve);
				$.ajax({
					url: "'.base_url().$this->url.'resumen/"+id,
					success: function(msg){
						msg += "<center><img src=\''.site_url($this->url.'vcard').'/'.'"+id+"\' alt=\'vCard\' height=\'130\' width=\'130\'></center>";
						$("#ladicional").html(msg);
					}
				});
			}
		},
		afterInsertRow: function( rid, aData, rowe){
			if(aData.tipo=="0"){
				$(this).jqGrid( "setCell", rid, "cliente","", {color:"#FFFFFF", \'background-color\':"#AF1001" });
				$(this).jqGrid( "setCell", rid, "nombre", "", {color:"#FFFFFF", \'background-color\':"#AF1001" });
			}
		}'
		);

		$grid->setAfterSubmit('$.prompt(\'Respuesta:\'+a.responseText); return [true, a ];');

		//$grid->setOndblClickRow('');
		$grid->setAdd(    $this->datasis->sidapuede('SCLI','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SCLI','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SCLI','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SCLI','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: scliadd, editfunc: scliedit, delfunc: sclidel, viewfunc: sclishow');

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

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('scli');

		$response = $grid->getData('scli', array(array()), array('*','(tipo=0) AS od'), false, $mWHERE,'od, id','asc');
		$rs = $grid->jsonresult( $response);

		//Guarda en la BD el Where para usarlo luego
		$querydata = array('data1' => $this->session->userdata('dtgQuery'));
		$emp = strpos($querydata['data1'],'WHERE ');
		if($emp > 0){
			$querydata['data1'] = substr( $querydata['data1'], $emp );
			$emp = strpos($querydata['data1'],'ORDER BY ');
			if($emp > 0){
				$querydata['data1'] = substr( $querydata['data1'], 0, $emp );
			}
		}else{
			$querydata['data1'] = '';
		}
		$ids = $this->datasis->guardasesion($querydata);

		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData(){
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'Deshabilitado';

		}elseif($oper == 'edit'){
			$posibles=array('clave','grupo');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}
			$this->db->where('id', $id);
			$this->db->update('scli', $data);
			logusu('SCLI',"Cliente id:${id} MODIFICADO");
			echo "Cliente Modificado";

		} elseif($oper == 'del') {
			echo 'Deshabilitado';
		}
	}


	//******************************************************************
	//  SUGIERE UN CODIGO DE CLIENTE
	//
	function proxcli( $mrifci='' ){
		$mcliente = $this->datasis->proxcli($mrifci);
		return $mcliente;
	}

	//******************************************************************
	//  Suma a las rutas
	//
	function rutasuma(){
		$smod = $this->datasis->sidapuede('SCLI','MODIFICA%');
		if(!$smod){
			echo 'No tiene permiso';
			return false;
		}
		$salida = 'Guardado';
		$id     = $this->uri->segment($this->uri->total_segments()-2);
		$ruta   = $this->uri->segment($this->uri->total_segments()-1);
		$dia    = $this->uri->segment($this->uri->total_segments());
		$dbid   = $this->db->escape($id);
		$dbruta = $this->db->escape($ruta);
		$dbdia  = $this->db->escape($dia);

		// Comprueba si existe el cliente
		$mSQL = "SELECT COUNT(*) AS cana FROM scli WHERE id=${dbid}";
		$rcli = intval($this->datasis->dameval($mSQL));
		// Comprueba si existe la Ruta
		$vend = $this->datasis->dameval("SELECT TRIM(vende) AS vende FROM sclirut WHERE ruta=${dbruta}");
		if(!empty($vend)){
			$resta = 1;
		}else{
			$resta = 0;
		}
		if($resta == 1 && $rcli == 1){
			$mSQL      = "SELECT cliente FROM scli WHERE id=${dbid}";
			$cliente   = $this->datasis->dameval($mSQL);
			$dbcliente = $this->db->escape($cliente);
			$mSQL="SELECT b.vende,a.ruta FROM sclitrut AS a JOIN sclirut AS b ON a.ruta=b.ruta WHERE a.cliente=${dbcliente} AND b.ruta<>${dbruta}";
			$query = $this->db->query($mSQL);
			$cherr=false;
			foreach($query->result() as $row){
				if($row->vende==$vend){
					$cherr  = true;
					$salida = 'El cliente ya pertenece a la ruta '.$row->ruta.' asignada al vendedor '.$vend;
				}
			}
			if(!$cherr){
				$mSQL = "INSERT IGNORE INTO sclitrut (cliente, ruta, dia) VALUES ( ${dbcliente}, ${dbruta}, ${dbdia} ) ";
				$this->db->query($mSQL);
			}
		}else{
			$salida = 'Error en los datos ';
		}
		echo $salida;
	}

	//******************************************************************
	//  Resta a las rutas
	//
	function rutaresta($id) {
		$salida = 'Guardado';
		$id     = intval($id);
		$smod = $this->datasis->sidapuede('SCLI','MODIFICA%');
		if(!$smod){
			echo 'No tiene permisos';
			return false;
		}

		if($id>0){
			$dbid = $this->db->escape($id);
			$mSQL = "SELECT ruta,dia FROM sclitrut WHERE id=${dbid}";
			$row  = $this->datasis->damerow($mSQL);
			if(!empty($row)){
				$ruta   = $row['ruta'];
				$dia    = intval($row['dia']);

				$dbruta = $this->db->escape($ruta);
				$mSQL   = "DELETE FROM sclitrut WHERE id=${dbid}";
				$ban    = $this->db->simple_query($mSQL);

				if($ban){
					//Arregla la secuencia
					$pos    = 0;
					$mSQL   = "SELECT id,ruta,dia,pos FROM sclitrut WHERE ruta=${dbruta} AND dia=${dia} ORDER BY pos";
					$query  = $this->db->query($mSQL);
					foreach($query->result() as $row){
						$pos++;
						if(intval($row->pos)!=$pos){
							$sql = "UPDATE sclitrut SET pos=${pos} WHERE id=".$row->id;
							$this->db->simple_query($sql);
						}
					}
				}
			}else{
				$salida = 'Error en los datos';
			}
		}else{
			$salida = 'Id no valido';
		}
		echo $salida;
		return true;
	}


	//******************************************************************
	//  Suma a todas las rutas
	//
	function rutatodo(){
		$smod = $this->datasis->sidapuede('SCLI','MODIFICA%');
		if(!$smod){
			echo 'No tiene permisos';
			return false;
		}

		$data   = $this->datasis->damesesion();
		if(isset($data['data1'])){
			$where  = $data['data1'];
			$ruta   = $this->uri->segment($this->uri->total_segments());
			$dbruta = $this->db->escape($ruta);
			$salida = 'Guardado';
			$maxres = 300;
			$where  = preg_replace('/LIMIT +[0-9]+/','' , $where);
			$where .= ' AND tipo>0';

			// Comprueba si existe la Ruta y son menos de 300
			$resta  = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sclirut WHERE ruta=${dbruta}"));
			$cana   = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scli ${where}"));

			if($cana <= $maxres){
				if($resta == 1){
					$cinse = 0;
					$sql   = "SELECT cliente, ${dbruta} ruta FROM scli ${where}";
					$query = $this->db->query($sql);
					foreach($query->result_array() as $i=>$row){
						$row['dia'] = ($i % 5)+2;
						$mSQL = $this->db->insert_string('sclitrut', $row);
						$mSQL = str_replace('INSERT INTO','REPLACE INTO',$mSQL);
						$this->db->simple_query($mSQL);
						$cinse += $this->db->affected_rows();
					}
					$salida.= " (${cinse}).";
				}else{
					$salida = 'No ha seleccionado la ruta o no existe';
				}
			}else{
				$salida = 'Demasiados resultados para agregar en una ruta, max '.$maxres.'. ('.$cana.')';
			}
		}else{
			$salida = 'No hay clientes seleccionados';
		}
		echo $salida;
	}

	function rutasdia(){
		$id   = intval($this->input->post('id'));
		$dia  = intval($this->input->post('dia'));
		$rt   = array('status'=>'B', 'msj'=>'');
		$smod = $this->datasis->sidapuede('SCLI','MODIFICA%');
		if(!$smod){
			$rt['msj']='No tiene permisos';
			echo json_encode($rt);
			return false;
		}

		if($id>0){
			$row  = $this->datasis->damerow("SELECT a.dia,a.cliente,a.ruta FROM sclitrut AS a WHERE a.id=${id}");
			if(!empty($row)){
				$adia     = intval($row['dia']);
				$cliente  = trim($row['cliente']);
				$ruta     = trim($row['ruta']);
				$dbcliente= $this->db->escape($cliente);
				$dbruta   = $this->db->escape($ruta   );
				$cana     = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM sclitrut WHERE dia=${dia} AND cliente=${dbcliente} AND ruta=${dbruta}");
				$cana     = intval($cana);
				if($cana>0){
					$rt['msj'] = 'Ya el cliente esta asignado el mismo dia.';
				}else{
					if($adia != $dia){
						$pos = $this->datasis->dameval("SELECT MAX(pos) AS ppos FROM sclitrut WHERE dia=${dia}");
						$pos = intval($pos)+1;
						$sql = "UPDATE sclitrut SET dia=${dia}, pos=${pos} WHERE id=${id}";
						$ban = $this->db->simple_query($sql);
						if($ban){
							$this->_securuta($ruta);
							$sql = "SELECT pos,dia FROM sclitrut WHERE id=${id}";
							$rrow = $this->datasis->damerow($sql);
							if(!empty($rrow)){
								$rt['status'] = 'A';
								//$rt['data'] = json_encode($rrow);
								$rt['pos'] = $rrow['pos'];
								$rt['dia'] = $rrow['dia'];
							}else{
								$rt['status'] = 'B';
								$rt['msj']    = 'Informacion no disponible';
							}
						}else{
							$rt['msj']    = 'Error de SQL, se creo un centinela.';
							memowrite($sql,'sclirut');
						}
					}
				}
			}else{
				$rt['msj'] = 'Error en los datos de entrada.';
			}
		}else{
			$rt['msj'] = 'Id no valido.';
		}
		echo json_encode($rt);
	}

	//******************************************************************
	//  Resumen rapido desde Presupuesto spre
	function respres() {
		$id    = $this->uri->segment($this->uri->total_segments());
		$dbid  = $this->db->escape($id);
		$idcli = $this->datasis->dameval("SELECT b.id FROM spre a JOIN scli b ON a.cod_cli=b.cliente WHERE a.id=${dbid}");
		$salida = $this->_resumen($idcli);
		echo $salida;
	}


	//******************************************************************
	//  Resumen rapido desde Pedidos pfac
	function respfac() {
		$id    = $this->uri->segment($this->uri->total_segments());
		$dbid  = $this->db->escape($id);
		$idcli = intval($this->datasis->dameval("SELECT b.id FROM pfac a JOIN scli b ON a.cod_cli=b.cliente WHERE a.id=${dbid}"));
		if($idcli>0){
			$salida = $this->_resumen($idcli);
			echo $salida;
		}
	}

	//******************************************************************
	//  Resumen rapido desde Solicitud
	function ressnin() {
		$id    = $this->uri->segment($this->uri->total_segments());
		$dbid  = $this->db->escape($id);
		$snin  = $this->datasis->damereg("SELECT b.id, a.stotal FROM snin a JOIN scli b ON a.cod_cli=b.cliente WHERE a.id=${dbid}");
		$idcli = intval($snin['id']);
		if( $idcli > 0 ){
			$salida = $this->_resumen( $idcli, $snin['stotal']);
			echo $salida;
		}
	}

	//******************************************************************
	//  Resumen rapido
	function resumen() {
		$id     = $this->uri->segment($this->uri->total_segments());
		$salida = $this->_resumen($id);
		echo $salida;
	}

	//******************************************************************
	//  Resumen rapido
	function _resumen($id, $solicita=0){
		$id  = intval($id);

		if($id <= 0) return false; 

		$mSQL = "
			SELECT cliente, credito, formap, limite, tolera, maxtole, observa, tipo, ftp, ftpclave
			FROM scli 
			WHERE id=${id}";
		
		$row = $this->datasis->damereg($mSQL);
		if(empty($row)) return false;

		$cod_cli  = $row['cliente'];
		$credito  = $row['credito'];
		$formap   = $row['formap'];
		$limite   = floatval($row['limite']);
		$tolera   = floatval($row['tolera']);
		$maxtole  = floatval($row['maxtole']);
		$observa  = $row['observa'];
		$tipo     = $row['tipo'];

		$dbcod_cli = $this->db->escape($cod_cli);

		if($credito == 'S'){
			$mcredito = 'Activo';
		}elseif($credito == 'N'){
			$mcredito = '<span style=\'color:red\'>Suspendido</span>';
		}elseif($credito == 'A'){
			$mcredito = 'Variable';
		}else{
			$mcredito = 'Otro';
		}

		$saldo    = floatval($this->datasis->saldoclitot($cod_cli));
		$pedido   = floatval($this->datasis->dameval("SELECT SUM(totalg) saldo FROM pfac WHERE status NOT IN('C','B') AND cod_cli=${dbcod_cli}"));
		$pedidokg = floatval($this->datasis->dameval("SELECT SUM(peso)   saldo FROM pfac WHERE status NOT IN('C','B') AND cod_cli=${dbcod_cli}"));
		$pauto    = floatval($this->datasis->dameval("SELECT SUM(totalg) saldo FROM pfac WHERE status NOT IN('C','B') AND autoriza='S' AND cod_cli=${dbcod_cli}"));
		$backorder= floatval($this->datasis->dameval("SELECT SUM(IF(b.cana-b.entregado>0,b.cana-b.entregado,0)*b.preca*(1+(b.iva/100))) saldo FROM pfac AS a JOIN itpfac AS b ON a.numero=b.numa WHERE a.status='B' AND a.cod_cli=${dbcod_cli}"));

		$salida = '<style>@keyframes blink { to { background-color: yellow;} }</style>';
		$rutas = $this->datasis->dameval("SELECT GROUP_CONCAT(ruta) AS ruta FROM sclitrut WHERE cliente=${dbcod_cli}");
		if(!empty($rutas)){
			$trut='';
			$arrutas = explode(',',$rutas);
			foreach($arrutas as $rut){
				$trut.='<a href="#" onclick="$(\'#rutactual\').val(\''.addslashes($rut).'\');$(\'#verutas\').click();return false;">'.$rut.'</a> ';
			}
			$salida  .= '<table width="100%" cellspacing="0"><tr><td>Rutas: '.$trut.'</td></tr></table>';
		}

		$salida  .= '<table width="100%" cellspacing="0">';
		if($tipo == '0'){
			$salida .= '<tr style="background-color:#AF1001; color:#FFFFFF; font-size:14px;font-weight:bold;"><td colspan="2" align="center">CLIENTE INACTIVO</td></tr>'."\n";
		}

		if($tipo == 'S'){
			$salida .= "<tr style='background-color:#AAEEAA;'><td colspan='2' align='center'><b>Cr&eacute;dito ${mcredito}</b> (${cod_cli})</td></tr>\n";
		}else{
			$salida .= "<tr style='background-color:#CCCCBB;'><td colspan='2' align='center'><b>Cr&eacute;dito ${mcredito}</b> (${cod_cli})</td></tr>\n";
		}

		$salida .= "<tr style='background-color:#FFFFFF;'><td>L&iacute;mite     </td><td align='right'>".nformat($limite)."  </td></tr>\n";
		$salida .= "<tr style='background-color:#EEEEEE;'><td>Tolerancia        </td><td align='right'>${tolera}% <b>/</b> ${maxtole}%  </td></tr>\n";
		$salida .= "<tr style='background-color:#EEEEEE;'><td>Saldo Actual      </td><td align='right'>".nformat($saldo)."   </td></tr>\n";
		$salida .= "<tr style='background-color:#FBEC88;'><td>Cr&eacute;dito Disponible</td><td align='right'><b>".nformat($limite-$saldo)."</b></td></tr>\n";

		if($solicita > 0 ){
			if ($limite-$saldo >= $solicita)
				$salida .= "<tr style='background-color:#008000;color:#FFFFFF'><td>Tiene Disponible</td><td align='right' style='font-weight:bold;font-size:1.1em'>".nformat($limite-$saldo-$solicita)."</td></tr>\n";
			else
				$salida .= "<tr style='background-color:#FF0000;'><td>No tiene Disponibilidad</td><td align='right' style='font-weight:bold;font-size:1.1em'>".nformat($limite-$saldo-$solicita)."</td></tr>\n";
		}

		if($pedido <> 0){
			$salida .= "<tr style='background-color:#FFFFFF;'><td>Pedidos         </td><td align='right'>".nformat($pedido)."  </td></tr>\n";
			if($pedidokg>0){
				$salida .= "<tr style='background-color:#FFFFFF;'><td>Pedidos Kg.     </td><td align='right'>".nformat($pedidokg)."  </td></tr>\n";
			}

			$cssval = ($limite<$saldo+$pedido)? 'background-color: red; animation: blink 1s steps(2, start) infinite;':'background-color:#FAA78F;';
			$salida .= "<tr style='${cssval}'><td>Saldo - Pedidos </td><td align='right' style='font-weight:bold;font-size:1.1em'>".nformat($limite-$saldo-$pedido)."</td></tr>\n";
		}

		if($backorder>0){
			$salida .= "<tr style='background-color:#FFFFFF;'><td>Backorder         </td><td align='right'>".nformat($backorder)."  </td></tr>\n";
		}

		if($pauto <> 0){
			$salida .= "<tr style='background-color:#FFFFFF;'><td>Pedidos Autorizado</td><td align='right'>".nformat($pauto)."  </td></tr>\n";
			$salida .= "<tr style='background-color:#FAD78F;'><td>Saldo Disponible   </td><td align='right'>".nformat($limite-$saldo-$pauto)."  </td></tr>\n";
		}


		$salida .= "</table>\n";

		$mSQL="SELECT a.numero,a.totalg,DATE_FORMAT(a.fecha,'%d/%m/%Y') AS fecha,DATEDIFF(CURDATE(),a.fecha) AS dias
			FROM sfac AS a JOIN smov AS b ON a.numero=b.numero AND a.transac=b.transac
			WHERE b.monto>b.abonos AND b.tipo_doc='FC' AND b.cod_cli=${dbcod_cli}";
		$_query = $this->db->query($mSQL);
		if($_query->num_rows() > 0){
			$salida .= '<table>';
			foreach($_query->result() as $_row){
				$salida .= '<tr><td>'.$_row->numero.'</td><td>'.$_row->fecha.'-<b style="color:blue" title="D&iacute;as">'.$_row->dias.'</b></td><td style="text-align:right">'.nformat($_row->totalg).'</td></tr>';
			}
			$salida .= "</table>\n";
		}

		$meses=3;
		$fdesde = date('Ymd',mktime(0, 0, 0, date('n')-$meses,1));
		$fhasta = date('Ymd',mktime(0, 0, 0, date('n'), 0));
		$mSQL="SELECT DATE_FORMAT(fecha,'%m-%Y') AS fval,
			SUM(totals*(referen ='C')*IF(tipo_doc='D',-1,1)) AS cre,
			SUM(totals*(referen<>'C')*IF(tipo_doc='D',-1,1)) AS con
		FROM sfac
		WHERE fecha BETWEEN ${fdesde} AND ${fhasta} AND cod_cli=${dbcod_cli} AND tipo_doc<>'X' AND referen<>'P'
		GROUP BY fval";
		$_query = $this->db->query($mSQL);
		if($_query->num_rows() > 0){
			$salida .= '<table><tr><th colspan="3">&Uacute;ltimas ventas ('.$meses.' meses)</th></tr>';
			$salida .= '<tr style="font-size:0.9em"><td>Mes</td><td style="text-align:right">Cr&eacute;dito</td><td style="text-align:right">Contado</td></tr>';
			foreach($_query->result() as $_row){
				$salida .= '<tr><td>'.$_row->fval.'</td><td style="text-align:right">'.nformat($_row->cre).'</td><td style="text-align:right">'.nformat($_row->con).'</td></tr>';
			}
			$minfech = $this->datasis->dameval("SELECT MIN(fecha) AS v FROM sfac WHERE cod_cli=${dbcod_cli} AND tipo_doc='F'");
			if(!empty($minfech) && $minfech!='0000-00-00'){
				$salida .= '<tr><td colspan="3" style="text-align:center;font-size:0.9em">Primera compra: <b>'.dbdate_to_human($minfech).'</b></td></tr>';
			}
			$salida .= "</table>\n";
		}


		if(!empty($observa)){
			$salida .= "<br><b>Observaciones:</b><textarea cols='25' rows='4' readonly='readonly'>${observa}</textarea>\n";
		}

		$ftpurl = $this->datasis->traevalor('SCLIFTP','Direccion FTP para clientes');
		if ( $row['ftp'] == 'S' && !empty($ftpurl)){
			$salida .= '<div style="text-align:center;background:#0AF618;"><a target="_blank" href="ftp://C'.urlencode($row['cliente']).':'.urlencode($row['ftpclave']).'@'.$ftpurl.'/"><b>Revisar FTP</b></a></div>';
		}

		// Agregar que tan buen pagador es colocando los dias 
		// 0-11 AZUL   12-20 amarillo 21-30 mostaza  31+ rojo
		// ultimo 3 meses por factura
		// 

		return $salida;
	}

	//******************************************************************
	//  Dataedit
	function dataedit(){
		$this->pi18n->cargar('scli','dataedit');
		$this->rapyd->load('datadetails');

		$mSCLId=array(
			'tabla'    => 'scli',
			'columnas' => array(
				'cliente'  => 'C&oacute;digo Socio',
				'nombre'   => 'Nombre',
				'cirepre'  => 'Rif/Cedula',
				'dire11'   => 'Direcci&oacute;n'),
			'filtro'   => array('cliente'=>'C&oacute;digo Socio','nombre'=>'Nombre'),
			'retornar' => array('cliente'=>'socio'),
			'titulo'   => 'Buscar Socio');

		$qformato=$this->datasis->formato_cpla();

		$mCPLA=array(
			'tabla'    => 'cpla',
			'columnas' => array(
				'codigo'   => 'C&oacute;digo',
				'descrip'  => 'Descripci&oacute;n'),
			'filtro'   => array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar' => array('codigo'=>'cuenta'),
			'titulo'   => 'Buscar Cuenta',
			'where'    => "codigo LIKE \"$qformato\"");

		$mANTI=array(
			'tabla'    => 'cpla',
			'columnas' => array(
				'codigo'   => 'C&oacute;digo',
				'descrip'  => 'Descripci&oacute;n'),
			'filtro'   => array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar' => array('codigo'=>'canticipo'),
			'titulo'   => 'Buscar Cuenta',
			'where'    => "codigo LIKE \"${qformato}\"");


		$mTARIFA=array(
			'tabla'     => 'tarifa',
			'columnas'  => array(
				'id'        => 'Codigo',
				'actividad' => 'Actividad'),
			'filtro'   => array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar' => array('tarifa'=>'id'),
			'titulo'   => 'Buscar Tarifa');

		$boton = $this->datasis->modbus($mSCLId);
		$bcpla = $this->datasis->modbus($mCPLA);
		$banti = $this->datasis->modbus($mANTI,'canticipo');

		$consulrif     = trim($this->datasis->traevalor('CONSULRIF'));
		$lcuenta       = site_url('contabilidad/cpla/autocomplete/codigo');
		$lsocio        = site_url('ventas/scli/autocomplete/cliente');

		$link20=site_url('ventas/scli/scliexiste');
		$link21=site_url('ventas/scli/sclicodigo');

		$do = new DataObject('scli');
		$do->pointer('tarifa' ,'tarifa.id = scli.tarifa', 'tarifa.actividad AS tactividad, tarifa.minimo AS tminimo', 'left');
		$do->rel_one_to_many('sclicuent', 'sclicuent', 'cliente');
		$do->rel_one_to_many('sclisucu',  'sclisucu',  'cliente');
		$do->rel_one_to_many('sclicontacto', 'sclicontacto', 'cliente');

		$edit = new DataDetails('Clientes', $do);
		//$edit = new DataEdit('Clientes', $do);
		$edit->on_save_redirect=false;
		$edit->pre_process('delete','_pre_del');
		$edit->pre_process('insert','_pre_ins');
		$edit->pre_process('update','_pre_udp');
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->cliente = new inputField('C&oacute;digo', 'cliente');
		$edit->cliente->rule = 'trim|strtoupper|alpha_dash_slash|callback_chexiste';
		$edit->cliente->mode = 'autohide';
		$edit->cliente->size = 8;
		$edit->cliente->maxlength = 5;

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->rule = 'trim|strtoupper|required';
		$edit->nombre->size = 45;
		$edit->nombre->maxlength = 45;
		$edit->nombre->style = 'width:100%;';

		$edit->nomfis = new textareaField('Raz&oacute;n Social', 'nomfis');
		$edit->nomfis->rule = 'trim';
		$edit->nomfis->cols = 43;
		$edit->nomfis->rows =  2;
		$edit->nomfis->maxlength =200;
		$edit->nomfis->style = 'width:100%;';

		$edit->contacto = new inputField('Contacto', 'contacto');
		$edit->contacto->rule = 'trim';
		$edit->contacto->size = 45;
		$edit->contacto->maxlength = 40;
		$edit->contacto->style = 'width:100%;';

		$grcl = $this->datasis->traevalor('SCLIGRUP','Grupo de clientes por omision');
		if(empty($grcl)) $grcl =$this->datasis->dameval('SELECT TRIM(grupo) AS val FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');
		$edit->grupo = new dropdownField('Grupo', 'grupo');
		$edit->grupo->option('','Seleccione un grupo');
		$edit->grupo->options('SELECT TRIM(grupo) AS grupo, CONCAT(TRIM(grupo)," ",TRIM(gr_desc)) gr_desc FROM grcl ORDER BY gr_desc');
		$edit->grupo->rule = 'required';
		$edit->grupo->size = 6;
		$edit->grupo->maxlength = 4;
		$edit->grupo->style = 'width:200px';
		$edit->grupo->insertValue = $grcl;

		$edit->rifci = new inputField($this->pi18n->msj('rifci','RIF/CI'), 'rifci');
		$edit->rifci->rule = 'trim|strtoupper|required|chci';
		$edit->rifci->maxlength =13;
		$edit->rifci->size =13;

		$edit->nomfis = new textareaField('Raz&oacute;n Social', 'nomfis');
		$edit->nomfis->rule = 'trim';
		$edit->nomfis->cols = 43;
		$edit->nomfis->rows =  2;
		$edit->nomfis->maxlength =200;
		$edit->nomfis->style = 'width:100%;';

		$edit->dire11 = new textareaField('Oficina','dire11');
		$edit->dire11->rule = 'trim';
		$edit->dire11->cols = 43;
		$edit->dire11->rows =  2;
		$edit->dire11->maxlength =200;
		$edit->dire11->style = 'width:100%;';

		$edit->ciudad1 = new dropdownField('Ciudad','ciudad1');
		$edit->ciudad1->rule = 'trim';
		$edit->ciudad1->option('','Seleccionar');
		$edit->ciudad1->options('SELECT TRIM(ciudad) codigo, TRIM(ciudad) AS ciudad FROM ciud ORDER BY ciudad');
		$edit->ciudad1->style = 'width:200px';
		$edit->ciudad1->insertValue = trim($this->datasis->traevalor('CIUDAD'));

		$edit->dire21 = new textareaField('Env&iacute;o','dire21');
		$edit->dire21->rule = 'trim';
		$edit->dire21->cols = 43;
		$edit->dire21->rows =  2;
		$edit->dire21->maxlength =200;
		$edit->dire21->style = 'width:100%;';

		$edit->ciudad2 = new dropdownField('Ciudad','ciudad2');
		$edit->ciudad2->rule = 'trim';
		$edit->ciudad2->option('','Seleccionar');
		$edit->ciudad2->options('SELECT TRIM(ciudad) codigo, TRIM(ciudad) AS ciudad FROM ciud ORDER BY ciudad');
		$edit->ciudad2->style = 'width:200px';

		//Moneda de negociacion
		$edit->moneda = new  dropdownField ('Moneda', 'moneda');
		//$edit->moneda->rule = 'required';
		$edit->moneda->style= 'width:100px;';
		$edit->moneda->options('SELECT moneda, CONCAT(moneda," ",descrip) descrip FROM mone WHERE mascara="S" ORDER BY moneda');
		//$edit->moneda->options('SELECT moneda, CONCAT(moneda,\' \',descrip) descrip FROM mone WHERE acivo="S" ORDER BY moneda');
		$edit->moneda->insertValue = 'VES';
		$edit->moneda->updateValue = 'VES';
		$edit->moneda->onchange   = 'selectmascara()';

		$edit->login = new inputField('Login', 'login');
		$edit->login->size = 15;
		$edit->login->maxlength = 20;

		$edit->ftp = new checkboxField('Activar acceso FTP', 'ftp', 'S','N');
		$edit->ftp->insertValue = 'N';
		$edit->ftp->rule = 'enum[S,N]';

		$edit->ftpclave = new inputField('Clave', 'ftpclave');
		$edit->ftpclave->size = 15;
		$edit->ftpclave->maxlength = 20;
		$edit->ftpclave->insertValue = $this->datasis->geneclave(8);

		$edit->web = new checkboxField('Activar acceso WEB', 'web', 'S','N');
		$edit->web->insertValue = 'N';
		$edit->web->rule = 'enum[S,N]';

		$edit->clave = new inputField('Clave', 'clave');
		$edit->clave->size = 15;
		$edit->clave->maxlength = 20;
		$edit->clave->size = 15;
		$edit->clave->insertValue = $this->datasis->geneclave(8);

		// Campos extra para el contrato
		$obliga = $this->datasis->traevalor('SCLIOBLIGAREPL','Colocar S para obligator un representante legal');

		$edit->registro  = new inputField('Registro', 'registro');
		$edit->registro->rule = 'trim';
		$edit->registro->maxlength =100;
		$edit->registro->size = 50;

		$edit->r_domicilio  = new inputField('Domicilio', 'r_domicilio');
		$edit->r_domicilio->rule = 'trim';
		$edit->r_domicilio->maxlength =100;
		$edit->r_domicilio->size = 50;

		$edit->r_fecha  = new inputField('Fecha', 'r_fecha');
		$edit->r_fecha->rule = 'chfecha';
		$edit->r_fecha->maxlength =15;
		$edit->r_fecha->size = 12;
		$edit->r_fecha->calendar=false;

		$edit->r_numero  = new inputField('Nro.', 'r_numero');
		$edit->r_numero->rule = 'chfecha';
		$edit->r_numero->maxlength =15;
		$edit->r_numero->size = 12;

		$edit->r_tomo  = new inputField('Tomo', 'r_tomo');
		$edit->r_tomo->rule = 'trim';
		$edit->r_tomo->maxlength =10;
		$edit->r_tomo->size = 7;

		$edit->ultima  = new inputField('Registro', 'ultima');
		$edit->ultima->rule = 'trim';
		$edit->ultima->maxlength =100;
		$edit->ultima->size = 50;

		$edit->u_domicilio  = new inputField('Domicilio', 'u_domicilio');
		$edit->u_domicilio->rule = 'trim';
		$edit->u_domicilio->maxlength =100;
		$edit->u_domicilio->size = 50;

		$edit->u_fecha  = new inputField('Fecha', 'u_fecha');
		$edit->u_fecha->rule = 'chfecha';
		$edit->u_fecha->maxlength =12;
		$edit->u_fecha->size = 12;
		$edit->r_fecha->calendar=false;

		$edit->u_numero  = new inputField('Nro.', 'u_numero');
		$edit->u_numero->rule = 'trim';
		$edit->u_numero->maxlength =12;
		$edit->u_numero->size = 12;

		$edit->u_tomo  = new inputField('Tomo', 'u_tomo');
		$edit->u_tomo->rule = 'trim';
		$edit->u_tomo->maxlength =10;
		$edit->u_tomo->size = 6;

		$edit->repre1  = new inputField('Nombre', 'repre1');
		$edit->repre1->rule = 'trim';
		$edit->repre1->maxlength =100;
		$edit->repre1->size = 43;
		if ($obliga=='S') $edit->repre1->rule = 'required';

		$edit->repre1_nlad  = new inputField('Nacionalidad', 'repre1_nlad');
		$edit->repre1_nlad->rule = 'trim';
		$edit->repre1_nlad->maxlength =20;
		$edit->repre1_nlad->size = 13;

		$edit->repre1_ci  = new inputField('Cedula', 'repre1_ci');
		$edit->repre1_ci->rule = 'trim';
		$edit->repre1_ci->maxlength =13;
		$edit->repre1_ci->size = 13;
		if ($obliga=='S') $edit->repre1_ci->rule = 'required';

		$edit->repre1_rif  = new inputField('R.I.F.', 'repre1_rif');
		$edit->repre1_rif->rule = 'trim';
		$edit->repre1_rif->maxlength =13;
		$edit->repre1_rif->size = 13;

		$edit->repre1_tel  = new inputField('Tlf.', 'repre1_tel');
		$edit->repre1_tel->rule = 'trim';
		$edit->repre1_tel->maxlength =60;
		$edit->repre1_tel->size = 20;
		if ($obliga=='S') $edit->repre1_tel->rule = 'required';

		$edit->repre1_mail  = new inputField('Email', 'repre1_mail');
		$edit->repre1_mail->rule = 'trim';
		$edit->repre1_mail->maxlength =100;
		$edit->repre1_mail->size = 44;
		if ($obliga=='S') $edit->repre1_mail->rule = 'required';

		$edit->repre2  = new inputField('Nombre', 'repre2');
		$edit->repre2->rule = 'trim';
		$edit->repre2->maxlength =100;
		$edit->repre2->size = 43;

		$edit->repre2_nlad  = new inputField('Nacionalidad.', 'repre2_nlad');
		$edit->repre2_nlad->rule = 'trim';
		$edit->repre2_nlad->maxlength =20;
		$edit->repre2_nlad->size = 13;

		$edit->repre2_ci  = new inputField('Cedula', 'repre2_ci');
		$edit->repre2_ci->rule = 'trim';
		$edit->repre2_ci->maxlength =13;
		$edit->repre2_ci->size = 13;

		$edit->repre2_rif  = new inputField('R.I.F.', 'repre2_rif');
		$edit->repre2_rif->rule = 'trim';
		$edit->repre2_rif->maxlength =13;
		$edit->repre2_rif->size = 13;

		$edit->repre2_tel  = new inputField('Tlf.', 'repre2_tel');
		$edit->repre2_tel->rule = 'trim';
		$edit->repre2_tel->maxlength =60;
		$edit->repre2_tel->size = 20;

		$edit->repre2_mail  = new inputField('Email', 'repre2_mail');
		$edit->repre2_mail->rule = 'trim';
		$edit->repre2_mail->maxlength =100;
		$edit->repre2_mail->size = 44;
			
		//**************************************************************
		// Fin Campos extra para el contrato

		$edit->socio = new inputField('Consorcio', 'socio');
		$edit->socio->rule = 'trim';
		$edit->socio->size = 6;
		$edit->socio->maxlength =5;
		$edit->socio->append($boton);

		$arr_tiva=$this->pi18n->arr_msj('tivaarr','N=No Contribuyente,C=Contribuyente,E=Especial,R=Regimen Exento,O=Otro');
		$edit->tiva = new dropdownField('Condici&oacute;n', 'tiva');
		$edit->tiva->options($arr_tiva);
		$edit->tiva->style = 'width:110px';
		$edit->tiva->insertValue = 'N';

		$lriffis='<a href="javascript:consulrif(\'riffis\');" title="Consultar RIF en el SENIAT" onclick=""> SENIAT</a>';
		$edit->riffis = new inputField('RIF F&iacute;scal', 'riffis');
		$edit->riffis->size = 13;
		$edit->riffis->maxlength =10;
		$edit->riffis->append($lriffis);

		$edit->zona = new dropdownField('Zona', 'zona');
		$edit->zona->rule = 'trim|required';
		$edit->zona->option('','Seleccionar');
		$edit->zona->options('SELECT TRIM(codigo) AS codigo, CONCAT(codigo," ", nombre) nombre FROM zona ORDER BY nombre');
		$edit->zona->style = 'width:166px';
		$edit->zona->insertValue = trim($this->datasis->traevalor('ZONAXDEFECTO'));

		$edit->segme = new dropdownField('Segmento', 'segme');
		$edit->segme->option('','Seleccionar');
		$edit->segme->options('SELECT TRIM(segmento) AS codigo, CONCAT(segmento," ", descrip) nombre FROM scliseg ORDER BY segmento');
		$edit->segme->style = 'width:166px';

		$edit->estado = new dropdownField('Estado','estado');
		$edit->estado->style='width:166px;';
		$edit->estado->option('','Seleccione un Estado');
		$edit->estado->options('SELECT codigo, entidad FROM estado ORDER BY entidad');
		$edit->estado->insertValue=$this->datasis->dameval("SELECT codigo FROM estado WHERE entidad=".$this->db->escape(trim($this->datasis->traevalor('ESTADO'))));

		$edit->municipio = new dropdownField('Municipio', 'municipio');
		$edit->municipio->style='width:166px;';

		$estado = $edit->getval('estado');
		if( $estado !== false ){
			$dbestado = $this->db->escape($estado);
			$edit->municipio->options("SELECT id, municipio FROM municipios WHERE entidad=${dbestado} ORDER BY municipio");
		}else{
			$edit->municipio->option('','Seleccione un Estado primero');
		}

		$edit->pais = new inputField('Pa&iacute;s','pais');
		$edit->pais->rule = 'trim';
		$edit->pais->size =20;
		$edit->pais->maxlength =30;

		$edit->visita = new inputField('Hora de visita','visita');
		$edit->visita->rule = 'trim';
		$edit->visita->size =15;
		$edit->visita->maxlength =200;

		$edit->email = new inputField('E-mail', 'email');
		$edit->email->rule = 'trim|valid_email';
		$edit->email->size =22;
		$edit->email->maxlength =100;

		$edit->emailnoti = new inputField('E-mail cobranza', 'emailnoti');
		$edit->emailnoti->rule = 'trim|valid_email';
		$edit->emailnoti->size =22;
		$edit->emailnoti->maxlength =200;

		$edit->cuenta = new inputField('Cta.Contable', 'cuenta');
		$edit->cuenta->rule='trim|existecpla';
		$edit->cuenta->append($bcpla);
		$edit->cuenta->size=15;
		//$edit->cuenta->insertValue = $this->datasis->dameval('SELECT cuenta FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');

		$edit->auxiliar = new dropdownField('Tipo de descuento', 'auxiliar');
		$edit->auxiliar->style='width:100px;';
		$edit->auxiliar->option('','Todos');
		$edit->auxiliar->option('P','Pronto Pago');
		$edit->auxiliar->option('V','Volumen');
		$edit->auxiliar->option('N','Ninguno');
		$edit->auxiliar->title = 'Tipo de descuento';
		
		$edit->canticipo = new inputField('Cta.Anticipo', 'canticipo');
		$edit->canticipo->rule='trim|existecpla';
		$edit->canticipo->append($banti);
		$edit->canticipo->size=15;

		$edit->telefono = new inputField('Tel&eacute;fono 1', 'telefono');
		$edit->telefono->rule = 'trim|callback_chtelefono';
		//$edit->telefono->rule = 'trim|required|callback_chtelefono';
		$edit->telefono->size=22;
		$edit->telefono->maxlength =30;

		$edit->telefon2 = new inputField('Tel&eacute;fono 2', 'telefon2');
		$edit->telefon2->rule = 'trim';
		$edit->telefon2->size=22;
		$edit->telefon2->maxlength =25;

		$edit->url = new inputField('Url', 'url');
		$edit->url->rule = 'trim';
		$edit->url->size=55;
		$edit->url->maxlength =120;

		$edit->pin = new inputField('Brick IMS', 'pin');
		$edit->pin->rule = 'trim';
		$edit->pin->size=8;
		$edit->pin->maxlength = 9;

		$edit->mercalib = new inputField('Mer.Libre', 'mercalib');
		$edit->mercalib->rule = 'trim';
		$edit->mercalib->size=20;
		$edit->mercalib->maxlength =50;

		$edit->fb = new inputField('facebook', 'fb');
		$edit->fb->rule = 'trim';
		$edit->fb->size=20;
		$edit->fb->maxlength =120;

		$edit->twitter = new inputField('Twitter', 'twitter');
		$edit->twitter->rule = 'trim';
		$edit->twitter->size=20;
		$edit->twitter->maxlength =120;

		$edit->instagram = new inputField('Instagram', 'instagram');
		$edit->instagram->rule = 'trim';
		$edit->instagram->size=20;
		$edit->instagram->maxlength =120;

		$edit->tiktok = new inputField('Tik Tok ', 'tiktok');
		$edit->tiktok->rule = 'trim';
		$edit->tiktok->size=20;
		$edit->tiktok->maxlength =120;

		$edit->telegram = new inputField('Telegram', 'telegram');
		$edit->telegram->rule = 'trim';
		$edit->telegram->size=20;
		$edit->telegram->maxlength =120;

		$edit->tipo = new dropdownField('Tipo ', 'tipo');
		$edit->tipo->options(array('1'=> 'Precio 1','2'=>'Precio 2', '3'=>'Precio 3','4'=>'Precio 4','5'=>'Mayor','0'=>'Inactivo'));
		$edit->tipo->style = 'width:90px';

		$edit->pcobroe = new dropdownField('% Encomienda', 'pcobroe');
		$edit->pcobroe->options('SELECT id, CONCAT(titulo," ",porcen) titulo FROM sclipenco ORDER BY porcen');
		$edit->pcobroe->style = 'width:90px';

		$edit->pcobror = new dropdownField('% Retiro', 'pcobror');
		$edit->pcobror->options('SELECT id, CONCAT(titulo," ",porcen) titulo FROM sclipreti ORDER BY porcen');
		$edit->pcobror->style = 'width:90px';

		$edit->formap = new inputField('D&iacute;as', 'formap');
		$edit->formap->css_class='inputnum';
		$edit->formap->rule='trim|integer';
		$edit->formap->maxlength =10;
		$edit->formap->size =6;
		$edit->formap->insertValue = '0';

		$edit->limite = new inputField('L&iacute;mite', 'limite');
		$edit->limite->css_class = 'inputnum';
		$edit->limite->rule      = 'trim|numeric';
		$edit->limite->maxlength = 12;
		$edit->limite->size      = 10;
		$edit->limite->insertValue = '0';

		$edit->vendedor = new dropdownField('Vendedor', 'vendedor');
		$edit->vendedor->option('','Ninguno');
		$edit->vendedor->options('SELECT TRIM(vendedor) AS vd, CONCAT(vendedor,"-",nombre) AS nom FROM vend WHERE tipo IN ("V","A") ORDER BY vendedor');
		$edit->vendedor->style = 'width:130px';

		$edit->formafac = new inputField('Formato de Factura', 'formafac');
		$edit->formafac->rule      = 'trim';
		$edit->formafac->size      = 10;
		$edit->formafac->maxlength = 10;

		$edit->porvend = new inputField('Comisi&oacute;n/Venta', 'porvend');
		$edit->porvend->css_class='inputnum';
		$edit->porvend->rule='trim|numeric';
		$edit->porvend->size=4;
		$edit->porvend->maxlength =5;

		$edit->sada = new inputField('C&oacute;digo SADA', 'sada');
		$edit->sada->rule = 'trim';
		$edit->sada->size=20;
		$edit->sada->maxlength =20;

		$edit->sicm = new inputField('C&oacute;digo SICM', 'sicm');
		$edit->sicm->rule = 'trim';
		$edit->sicm->size=20;
		$edit->sicm->maxlength =20;

		$edit->cobrador = new dropdownField('Cobrador', 'cobrador');
		$edit->cobrador->option('','Ninguno');
		$edit->cobrador->options('SELECT TRIM(vendedor) AS vd, CONCAT(vendedor,"-",nombre) nombre FROM vend WHERE tipo IN ("C","A") ORDER BY vendedor');
		$edit->cobrador->style = 'width:130px';

		$edit->asesor = new dropdownField('Asesor', 'asesor');
		$edit->asesor->option('','Ninguno');
		$edit->asesor->options('SELECT TRIM(vendedor) AS vd, CONCAT(vendedor,"-",nombre) nombre FROM vend WHERE tipo IN ("A") ORDER BY vendedor');
		$edit->asesor->style = 'width:130px';

		$edit->porcobr = new inputField('Comisi&oacute;n/Cobranza', 'porcobr');
		$edit->porcobr->css_class='inputnum';
		$edit->porcobr->rule='trim|numeric';
		$edit->porcobr->size=4;
		$edit->porcobr->maxlength =5;

		$edit->cclave = new dropdownField('C. Clave', 'cclave');
		$edit->cclave->option('','Ninguno');
		$edit->cclave->options('SELECT TRIM(vendedor) AS vd, CONCAT(vendedor,"-",nombre) AS nom FROM vend WHERE tipo IN ("V","A") ORDER BY vendedor');
		$edit->cclave->style = 'width:200px';

		$edit->observa = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->rule = 'trim';
		$edit->observa->cols = 70;
		$edit->observa->rows =3;

		$edit->mensaje = new inputField('Mensaje', 'mensaje');
		$edit->mensaje->rule = 'trim';
		$edit->mensaje->size = 50;
		$edit->mensaje->maxlength =40;

		$edit->mmargen = new inputField('Descuento Mayor','mmargen');
		$edit->mmargen->css_class='inputnum';
		$edit->mmargen->size=5;
		$edit->mmargen->maxlength=5;
		$edit->mmargen->readonly  = true;

		$edit->upago = new inputField('Ultimo Pago', 'upago');
		$edit->upago->rule = 'trim';
		$edit->upago->size = 6;
		$edit->upago->maxlength =6;

		$edit->tarifa = new inputField('Tarifa', 'tarifa');
		$edit->tarifa->rule = 'trim|callback_chtarifa';
		$edit->tarifa->size = 6;

		$edit->tarimonto = new inputField('Tarifa ajustada', 'tarimonto');
		$edit->tarimonto->rule = 'trim';
		$edit->tarimonto->size = 6;

		$edit->tactividad = new inputField('', 'tactividad');
		$edit->tactividad->db_name     = 'tactividad';
		$edit->tactividad->pointer     = true;
		$edit->tactividad->type='inputhidden';
		$edit->tactividad->in = 'tarifa';

		$edit->tminimo = new inputField('', 'tminimo');
		$edit->tminimo->db_name     = 'tminimo';
		$edit->tminimo->pointer     = true;
		$edit->tminimo->showformat  = 'decimal';
		$edit->tminimo->type='inputhidden';

		$canasucu = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM sucu');
		$canasucu = intval($canasucu);
		$edit->sucursal = new dropdownField('Sucursal', 'sucursal');
		$edit->sucursal->rule = 'condi_required|callback_chsucu';
		$edit->sucursal->style= 'width:100px;';
		if($canasucu>1){
			$edit->sucursal->insertValue=$this->secu->getsucursal();
			$edit->sucursal->option('','Seleccionar');
		}
		$edit->sucursal->options('SELECT TRIM(codigo) AS codigo,sucursal FROM sucu WHERE codigo IS NOT NULL ORDER BY sucursal');

		$edit->aniversario = new dateonlyfield('Aniversario', 'aniversario');
		$edit->aniversario->maxlength=10;
		$edit->aniversario->size=14;
		$edit->aniversario->rule='chfecha';
		$edit->aniversario->calendar=false;

		$edit->fpago = new inputField('Como Paga', 'fpago');
		$edit->fpago->rule = 'trim';
		$edit->fpago->size = 15;
		$edit->fpago->maxlength =20;

		$edit->aplicacion = new dropdownField('Aplicaci&oacute;n', 'aplicacion');
		$edit->aplicacion->style='width:90px;';
		$edit->aplicacion->options('SELECT aplica, aplica nombre FROM sinvapli ORDER BY aplica');

		$edit->area = new dropdownField('Area', 'area');
		$edit->area->style='width:90px;';
		$edit->area->options('SELECT area, area nombre FROM sinvarea ORDER BY area');

		$edit->cpfac = new dropdownField('Cond. Pedidos', 'cpfac');
		$edit->cpfac->option('P','Directo a pendiente');
		$edit->cpfac->option('T','Guarda como temporal');
		$edit->cpfac->insertValue='P';
		$edit->cpfac->style = 'width:150px';

		// Campos para del detalle cuenta
		$edit->banco = new dropdownField('Banco <#o#>', 'banco_<#i#>');
		$edit->banco->option('','Seleccionar');
		$edit->banco->options('SELECT cod_banc,nomb_banc FROM tban WHERE cod_banc<>\'CAJ\' AND activo=\'S\'');
		$edit->banco->db_name='banco';
		$edit->banco->rel_id ='sclicuent';
		$edit->banco->style  ='width:250px;';

		$edit->itcuenta = new inputField('Cuenta <#o#>', 'itcuenta_<#i#>');
		$edit->itcuenta->size     = 30;
		$edit->itcuenta->db_name  = 'cuenta';
		$edit->itcuenta->rel_id   = 'sclicuent';
		$edit->itcuenta->rule     = 'condi_required|callback_chitcuenta[<#i#>]';

		$edit->ittipo = new dropdownField('Tipo <#o#>', 'ittipo_<#i#>');
		$edit->ittipo->option('A','Cualquiera');
		$edit->ittipo->option('C','Cheque');
		$edit->ittipo->option('T','Transferencia');
		$edit->ittipo->insertValue='A';
		$edit->ittipo->db_name='tipo';
		$edit->ittipo->rel_id ='sclicuent';
		$edit->ittipo->style  ='width:120px;';
		// Fin campos para el detalle cuenta

		// Campos para del detalle contacto
		$edit->contactot = new inputField('Contacto <#o#>', 'contactot_<#i#>');
		$edit->contactot->size    = 30;
		$edit->contactot->db_name = 'contacto';
		$edit->contactot->rel_id  = 'sclicontacto';
		$edit->contactot->style   = 'width:250px;';
		$edit->contactot->rule    = 'trim';

		$edit->ittipot = new dropdownField('Tipo <#o#>', 'ittipot_<#i#>');
		$edit->ittipot->option('T','Todos');
		$edit->ittipot->option('A','Compras');
		$edit->ittipot->option('B','Cobranzas');
		$edit->ittipot->option('C','Whatsapp');
		$edit->ittipot->insertValue='T';
		$edit->ittipot->size     = 30;
		$edit->ittipot->db_name  = 'depto';
		$edit->ittipot->rel_id   ='sclicontacto';
		$edit->ittipot->rule     = 'condi_required|callback_chitcuenta[<#i#>]';

		$edit->itttlf =  new inputField('Telefono <#o#>', 'itttlf_<#i#>');
		$edit->itttlf->db_name = 'telefono';
		$edit->itttlf->rel_id  = 'sclicontacto';
		$edit->itttlf->style   = 'width:120px;';
		$edit->itttlf->rule    = 'trim|numeric|max_length[11]';
		// Fin campos para el detalle contacto


		// Campos para del detalle sucu
		$edit->itid = new hiddenField('', 'itid_<#i#>');
		$edit->itid->db_name   = 'id';
		$edit->itid->rel_id    = 'sclisucu';

		$edit->itnombre = new inputField('Nombre','itnombre_<#i#>');
		$edit->itnombre->db_name='nombre';
		$edit->itnombre->rel_id ='sclisucu';
		$edit->itnombre->rule='';
		$edit->itnombre->size =15;
		$edit->itnombre->maxlength =100;

		$edit->itdirec = new textareaField('Direcion','itdirec_<#i#>');
		$edit->itdirec->db_name='direc';
		$edit->itdirec->rel_id ='sclisucu';
		$edit->itdirec->rule='';
		$edit->itdirec->cols = 25;
		$edit->itdirec->rows = 1;

		$edit->ittelefono = new inputField('Telefono','ittelefono_<#i#>');
		$edit->ittelefono->db_name='telefono';
		$edit->ittelefono->rel_id ='sclisucu';
		$edit->ittelefono->rule='';
		$edit->ittelefono->size =10;
		$edit->ittelefono->maxlength =50;

		$edit->itciudad = new dropdownField('Ciudad','itciudad_<#i#>');
		$edit->itciudad->db_name='ciudad';
		$edit->itciudad->rel_id ='sclisucu';
		$edit->itciudad->rule = 'trim';
		$edit->itciudad->option('','Seleccionar');
		$edit->itciudad->options('SELECT TRIM(ciudad) codigo, TRIM(ciudad) AS ciudad FROM ciud ORDER BY ciudad');
		$edit->itciudad->style = 'width:100px';
		$edit->itciudad->insertValue = trim($this->datasis->traevalor('CIUDAD'));

		$edit->itestado = new dropdownField('Estado','itestado_<#i#>');
		$edit->itestado->db_name='estado';
		$edit->itestado->rel_id ='sclisucu';
		$edit->itestado->style='width:100px;';
		$edit->itestado->option('','Seleccione un Estado');
		$edit->itestado->options('SELECT codigo, entidad FROM estado ORDER BY entidad');
		$edit->itestado->insertValue=$this->datasis->dameval("SELECT codigo FROM estado WHERE entidad=".$this->db->escape(trim($this->datasis->traevalor('ESTADO'))));

		// Fin campos para el detalle cuenta

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$script ='
			<script type="text/javascript" >
			var rifrep=false;
			var rif_ci="";
			$(function() {
				$("#aniversario").datepicker({ dateFormat: "dd/mm/yy" });
				$("#r_fecha").datepicker({ dateFormat: "dd/mm/yy" });
				$("#u_fecha").datepicker({ dateFormat: "dd/mm/yy" });
				$("#tarifa").autocomplete({
					source: function( req, add){
						$.ajax({
							url:  "'.site_url('ajax/buscastarifa').'",
							type: "POST",
							dataType: "json",
							data: {"q":req.term},
							success:
								function(data){
									var sugiere = [];
									if(data.length==0){
										$("#tarifa").val("");
										$("#tactividad").val("");
										$("#tactividad_val").text("");
										$("#tminimo").val("");
										$("#tminimo_val").text("");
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
						$("#tarifa").attr("readonly", "readonly");

						$("#tarifa").val(ui.item.value);
						$("#tactividad").val(ui.item.actividad);
						$("#tactividad_val").text(ui.item.actividad);
						$("#tminimo").val(ui.item.minimo);
						$("#tminimo_val").text(ui.item.minimo);
						setTimeout(function() {  $("#tarifa").removeAttr("readonly"); }, 1500);
					}
				});

				$("#maintabcontainer").tabs();

				$("#rifci").focusout(function(){
					frifrep();
				});
			});

			function frifrep(){
				rif=$("#rifci").val().toUpperCase();
				$("#rifci").val(rif);
				if(!chrif(rif)){
					$("#rifci").css("background-color","#FFA9A1");
					$("#rifci").prop("title","Al parecer el RIF colocado no es correcto, por favor verifique antes de continuar.");
					return true;
				}else{
					$("#rifci").css("background-color","");
					$("#rifci").prop("title","");

					$.ajax({
						type: "POST",
						url: "'.site_url('ajax/traerif').'",
						dataType: "json",
						data: {rifci: rif},
						success: function(data){
							if(data.error==0){
								if($("#nombre").val()==""){
									$("#nombre").val(data.nombre);
								}
								if($("#nomfis").val()==""){
									$("#nomfis").val(data.nombre);
								}

								$("#tiva").val(data.tiva);
							}
						}
					});

					//Chequea si esta repetido
					if(rif_ci!=rif){
						$.ajax({
							type: "POST",
							url: "'.site_url('ajax/rifrep/C').'",
							dataType: "json",
							data: {rifci: rif, codigo: '.json_encode($do->get('cliente')).'},
							success: function(data){
								if(data.rt){
									$.prompt(data.msj,{
										buttons: { Continuar: true },
										focus: 1,
										submit:function(e,v,m,f){
											$("#rifci").unbind("focusout");
											$("#nombre").focus();
											//$("#rifci").bind("focusout",function(){ frifrep(); });
										}
									});
									$("#rifci").unbind("focusout");
									$("#nombre").focus();
									//$("#rifci").bind("focusout",function(){ frifrep(); });
								}
							}
						});
						rif_ci = rif;
					}
					//Fin del chequeo repetido
				}
				return true;
			}

			function formato(row) {
				return row[0] + "-" + row[1];
			}

			function anomfis(){
				vtiva=$("#tiva").val();
				if(vtiva=="C" || vtiva=="E" || vtiva=="R"){
					$("#tr_nomfis").show();
					$("#tr_riffis").show();
				}else{
					//$("#nomfis").val("");
					//$("#riffis").val("");
					$("#tr_nomfis").hide();
					$("#tr_riffis").hide();
				}
			}

			function chrif(rif){
				rif.toUpperCase();
				var patt=/[EJPGV][0-9]{9} */g;
				if(patt.test(rif)){
					var factor= new Array(4,3,2,7,6,5,4,3,2);
					var v=0;
					if(rif[0]=="V"){
						v=1;
					}else if(rif[0]=="E"){
						v=2;
					}else if(rif[0]=="J"){
						v=3;
					}else if(rif[0]=="P"){
						v=4;
					}else if(rif[0]=="G"){
						v=5;
					}
					acum=v*factor[0];
					for(i=1;i<9;i++){
						acum=acum+parseInt(rif[i])*factor[i];
					}
					acum=11-acum%11;
					if(acum>=10 || acum<=0){
						acum=0;
					}
					return (acum==parseInt(rif[9]));
				}else{
					return true;
				}
			}
			</script>
			';

			$conten['form']  =& $edit;
			$conten['script'] =  $script;
			$this->load->view('view_scli', $conten);
		}

	}

	//******************************************************************
	// Genera clave para el cliente
	function geneclave(){
		$clave = $this->datasis->geneclave(8);
		echo $clave;
		return $clave;
	}


	//******************************************************************
	//
	function dataeditexpress(){
		$this->rapyd->load('dataedit');

		$do = new DataObject('scli');

		$edit = new DataEdit(' ', $do);
		$edit->back_save   = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;
		$edit->back_url = site_url('ajax/reccierraventana/N');

		$edit->pre_process('delete','_pre_del');
		$edit->pre_process('insert','_pre_ins');
		$edit->pre_process('update','_pre_udp');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->rifci = new inputField('RIF/CI', 'rifci');
		$edit->rifci->rule = 'trim|strtoupper|required|chci';
		$edit->rifci->maxlength =13;
		$edit->rifci->size =13;

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->rule = 'trim|strtoupper|required';
		$edit->nombre->size = 55;
		$edit->nombre->maxlength = 45;
		$edit->nombre->style = 'width:95%;';

		$edit->tipo = new autoUpdateField('tipo','1', '1');
		$edit->buttons('save', 'undo');
		$edit->build();

		$script ='
		<script type="text/javascript" >
		$(function() {
			$("#rifci").focusout(function(){
				rif=$(this).val();
				if(!chrif(rif)){
					alert("Al parecer el RIF colocado no es correcto, por favor verifique con el SENIAT.");
					return true;
				}else{
					$.ajax({
						type: "POST",
						url: "'.site_url('ajax/traerif').'",
						dataType: "json",
						data: {rifci: rif},
						success: function(data){
							if(data.error==0){
								if($("#nombre").val()==""){
									$("#nombre").val(data.nombre);
								}
								$("#tiva").val(data.tiva);
							}
						}
					});

					//Chequea si esta repetido
					$.ajax({
						type: "POST",
						url: "'.site_url('ajax/rifrep/C').'",
						dataType: "json",
						data: {rifci: rif, codigo: '.json_encode($do->get('cliente')).'},
						success: function(data){
							if(data.rt){
								$.prompt(data.msj,{
									buttons: { Continuar: true },
									focus: 1,
									submit:function(e,v,m,f){
										$("#nombre").focus();
									}
								});
								$("#rifci").unbind("focusout");
							}
						}
					});
					//Fin del chequeo repetido
				}
			});
		});

		function chrif(rif){
			rif.toUpperCase();
			var patt=/[EJPGV][0-9]{9} * /g;
			if(patt.test(rif)){
				var factor= new Array(4,3,2,7,6,5,4,3,2);
				var v=0;
				if(rif[0]=="V"){
					v=1;
				}else if(rif[0]=="E"){
					v=2;
				}else if(rif[0]=="J"){
					v=3;
				}else if(rif[0]=="P"){
					v=4;
				}else if(rif[0]=="G"){
					v=5;
				}
				acum=v*factor[0];
				for(i=1;i<9;i++){
					acum=acum+parseInt(rif[i])*factor[i];
				}
				acum=11-acum%11;
				if(acum>=10 || acum<=0){
					acum=0;
				}
				return (acum==parseInt(rif[9]));
			}else{
				return true;
			}
		}
		</script>';

		$data['content'] = $edit->output;
		$data['head']    = $this->rapyd->get_head();
		$data['script']  = script('jquery.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');
		$data['script'] .= $script;
		$data['title']   = '';
		$this->load->view('view_ventanas_sola', $data);

	}

	//******************************************************************
	// Dialog de clientes
	//
	function dataeditdialog(){
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('', 'scli');
		$edit->on_save_redirect=false;
		$edit->cid = 'sclidialog';

		$edit->pre_process( 'delete','_pre_del');
		$edit->pre_process( 'insert','_pre_ins');
		$edit->pre_process( 'update','_pre_udp');
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->rifci = new inputField('RIF/CI', 'sclidialogrifci');
		$edit->rifci->db_name='rifci';
		$edit->rifci->rule = 'trim|strtoupper|required|chci';
		$edit->rifci->maxlength =13;
		$edit->rifci->size =13;

		$edit->nombre = new inputField('Nombre', 'sclidialognombre');
		$edit->nombre->db_name='nombre';
		$edit->nombre->rule = 'trim|strtoupper|required';
		$edit->nombre->size = 55;
		$edit->nombre->maxlength = 45;
		$edit->nombre->style = 'width:95%;';

		$edit->grupo = new dropdownField('Grupo', 'sclidialoggrupo');
		$edit->grupo->db_name='grupo';
		$edit->grupo->option('','Seleccione un grupo');
		$edit->grupo->options('SELECT TRIM(grupo) AS grupo, CONCAT(grupo," ",gr_desc) gr_desc FROM grcl ORDER BY gr_desc');
		$edit->grupo->rule = 'required';
		$edit->grupo->size = 6;
		$edit->grupo->maxlength = 4;
		$edit->grupo->style = 'width:220px';
		$edit->grupo->insertValue = $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');

		$edit->dire11 = new inputField('Direcci&oacute;n','sclidialogdire11');
		$edit->dire11->db_name='dire11';
		$edit->dire11->rule = 'trim';
		$edit->dire11->size      = 90;
		$edit->dire11->maxlength = 40;
		$edit->dire11->style = 'width:95%;';

		$edit->telefono = new inputField('Tel&eacute;fonos', 'sclidialogtelefono');
		$edit->telefono->db_name = 'telefono';
		$edit->telefono->rule = 'trim';
		$edit->telefono->size=22;
		$edit->telefono->maxlength =30;

		$edit->ciudad1 = new dropdownField('Ciudad','sclidialogciudad1');
		$edit->ciudad1->db_name='ciudad1';
		$edit->ciudad1->rule = 'trim';
		$edit->ciudad1->option('','Seleccionar');
		$edit->ciudad1->options('SELECT TRIM(ciudad) AS codigo, ciudad FROM ciud ORDER BY ciudad');
		$edit->ciudad1->style = 'width:200px';
		$edit->ciudad1->insertValue = $this->datasis->traevalor('CIUDAD');

		$edit->tiva = new dropdownField('Tipo Fiscal', 'sclidialogtiva');
		$edit->tiva->db_name='tiva';
		$edit->tiva->option('N','No Contribuyente');
		$edit->tiva->option('C','Contribuyente');
		$edit->tiva->option('E','Especial');
		$edit->tiva->option('R','Regimen Exento');
		$edit->tiva->option('O','Otro');
		$edit->tiva->style = 'width:110px';
		$edit->tiva->insertValue = 'N';
		$edit->tiva->rule='required|enum[N,C,E,R,O]';

		$edit->zona = new dropdownField('Zona', 'sclidialogzona');
		$edit->zona->db_name='zona';
		$edit->zona->rule = 'trim|required';
		$edit->zona->option('','Seleccionar');
		$edit->zona->options('SELECT TRIM(codigo) AS codigo, CONCAT(codigo," ", nombre) nombre FROM zona ORDER BY nombre');
		$edit->zona->style = 'width:166px';
		$edit->zona->insertValue = $this->datasis->traevalor('ZONAXDEFECTO');

		$edit->email = new inputField('E-mail', 'sclidialogemail');
		$edit->email->db_name='email';
		$edit->email->rule = 'trim|valid_email';
		$edit->email->size =40;
		$edit->email->maxlength =100;

		$edit->tipo    = new autoUpdateField('tipo'   ,'1', '1');
		$edit->credito = new autoUpdateField('credito','N', 'N');
		$edit->limite  = new autoUpdateField('limite' ,'0', '0');

		$script ='
		$(function(){
			$("[name^=\'sclidialog\']").keydown( function(e) {
				var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
				if(key == 13){
					e.preventDefault();
					var inputs = $(this).closest("form").find(":input:visible");
					var ind = inputs.index(this)+1;
					inputs.eq( ind ).focus();
					if(ind==inputs.length){
						if($("#scliexp").length>0){
							var buttons = $("#scliexp").dialog("option", "buttons");
							buttons.Guardar();
						}
					}
				}
			});

			$("#sclidialogrifci").focusout(function(){

				rif=$(this).val().toUpperCase();
				$(this).val(rif);
				$("#sclidialogrifci").val(rif);
				if(!chrif(rif)){
					alert("Al parecer el RIF colocado no es correcto, por favor verifique con el SENIAT.");
					return true;
				}else{
					$.ajax({
						type: "POST",
						url: "'.site_url('ajax/traerif').'",
						dataType: "json",
						data: {rifci: rif},
						success: function(data){
							if(data.error==0){
								if($("#sclidialognombre").val()==""){
									$("#sclidialognombre").val(data.nombre);
								}
								$("#sclidialogtiva").val(data.tiva);
							}
						}
					});

					//Chequea si esta repetido
					$.ajax({
						type: "POST",
						url: "'.site_url('ajax/rifrep/C').'",
						dataType: "json",
						data: {rifci: rif, codigo: '.json_encode($edit->get_from_dataobjetct('cliente')).'},
						success: function(data){
							if(data.rt){
								$.prompt(data.msj,{
									buttons: { Continuar: true },
									focus: 1,
									submit:function(e,v,m,f){
										$("#nombre").focus();
									}
								});
								$("#sclidialogrifci").unbind("focusout");
							}
						}
					});
					//Fin del chequeo repetido

				}
			});
		});

		function chrif(rif){
			rif.toUpperCase();
			var patt=/[EJPGV][0-9]{9} * /g;
			if(patt.test(rif)){
				var factor= new Array(4,3,2,7,6,5,4,3,2);
				var v=0;
				if(rif[0]=="V"){
					v=1;
				}else if(rif[0]=="E"){
					v=2;
				}else if(rif[0]=="J"){
					v=3;
				}else if(rif[0]=="P"){
					v=4;
				}else if(rif[0]=="G"){
					v=5;
				}
				acum=v*factor[0];
				for(i=1;i<9;i++){
					acum=acum+parseInt(rif[i])*factor[i];
				}
				acum=11-acum%11;
				if(acum>=10 || acum<=0){
					acum=0;
				}
				return (acum==parseInt(rif[9]));
			}else{
				return true;
			}
		}';
		$edit->script($script);
		$edit->build();

		if($edit->on_show()){
			echo $edit->output;
		}

		if($edit->on_success()){
			$data=array(
				'id'       => $edit->_dataobject->get('id'),
				'cliente'  => $edit->_dataobject->get('cliente'),
				'nombre'   => $edit->_dataobject->get('nombre'),
				'rifci'    => $edit->_dataobject->get('rifci'),
				'tipo'     => $edit->_dataobject->get('tipo'),
				'direc'    => $edit->_dataobject->get('dire11'),
				'tiva'     => $edit->_dataobject->get('tiva'),
				'descuento'=> 0
			);

			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'data'   => $data,
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}

		if($edit->on_error()){
			$rt=array(
				'status' => 'B',
				'mensaje'=>  $edit->error_string,
				'pk'     => $edit->_dataobject->pk
			);
			echo json_encode($rt);
		}

	}

	//******************************************************************
	// Dataedit express para servicio
	function dataeditexpresser(){
		$this->rapyd->load('dataedit');

		$script ='
<script type="text/javascript" >
$(function() {
	$("#rifci").focusout(function() {
		rif=$(this).val();
		if(!chrif(rif)){
			alert("Al parecer el Rif colocado no es correcto, por favor verifique con el SENIAT.");
		}
	});

	$("#tarifa").autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "'.site_url('ajax/buscastarifa').'",
				type: "POST",
				dataType: "json",
				data: "q="+req.term,
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$("#tarifa").val("");
							$("#tactividad").val("");
							$("#tactividad_val").text("");
							$("#tminimo").val("");
							$("#tminimo_val").text("");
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
			$("#tarifa").attr("readonly", "readonly");

			$("#tarifa").val(ui.item.value);
			$("#tactividad").val(ui.item.actividad);
			$("#tactividad_val").text(ui.item.actividad);
			$("#tminimo").val(ui.item.minimo);
			$("#tminimo_val").text(ui.item.minimo);
			setTimeout(function() {  $("#tarifa").removeAttr("readonly"); }, 1500);
		}
	});

});

function chrif(rif){
	rif.toUpperCase();
	var patt=/[EJPGV][0-9]{9} * /g;
	if(patt.test(rif)){
		var factor= new Array(4,3,2,7,6,5,4,3,2);
		var v=0;
		if(rif[0]=="V"){
			v=1;
		}else if(rif[0]=="E"){
			v=2;
		}else if(rif[0]=="J"){
			v=3;
		}else if(rif[0]=="P"){
			v=4;
		}else if(rif[0]=="G"){
			v=5;
		}
		acum=v*factor[0];
		for(i=1;i<9;i++){
			acum=acum+parseInt(rif[i])*factor[i];
		}
		acum=11-acum%11;
		if(acum>=10 || acum<=0){
			acum=0;
		}
		return (acum==parseInt(rif[9]));
	}else{
		return true;
	}
}
</script>';

		$do = new DataObject('scli');

		$edit = new DataEdit('Ficha clientes', $do);
		$edit->back_save   = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;
		$edit->back_url = site_url('ajax/reccierraventana/N');

		$edit->pre_process('delete','_pre_del');
		$edit->pre_process('insert','_pre_ins');
		$edit->pre_process('update','_pre_udp');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->tarifa = new inputField('Tarifa', 'tarifa');
		$edit->tarifa->rule = 'trim|callback_chtarifa|required';
		$edit->tarifa->size = 6;
		//$edit->tarifa->maxlength =15;

		$edit->tactividad = new inputField('', 'tactividad');
		$edit->tactividad->db_name     = 'tactividad';
		$edit->tactividad->pointer     = true;
		$edit->tactividad->type='inputhidden';
		$edit->tactividad->in = 'tarifa';

		$edit->upago = new dateonlyField('Fecha de &uacute;ltimo pago','fecha','Ym');
		$edit->upago->rule='chfecha|required';
		$edit->upago->dbformat='Ym';
		$edit->upago->insertValue = date('Y-m-d');
		$edit->upago->size =10;
		$edit->upago->maxlength =8;
		$edit->upago->calendar=true;

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->rule = 'trim|strtoupper|required';
		$edit->nombre->size = 55;
		$edit->nombre->maxlength = 45;
		$edit->nombre->style = 'width:95%;';

		$edit->rifci = new inputField('RIF/CI', 'rifci');
		$edit->rifci->rule = 'trim|strtoupper|required|chci';
		$edit->rifci->maxlength =13;
		$edit->rifci->size =13;

		$edit->grupo = new dropdownField('Grupo', 'grupo');
		$edit->grupo->option('','Seleccione un grupo');
		$edit->grupo->options('SELECT grupo, CONCAT(grupo," ",gr_desc) gr_desc FROM grcl ORDER BY gr_desc');
		$edit->grupo->rule = 'required';
		$edit->grupo->size = 6;
		$edit->grupo->maxlength = 4;
		$edit->grupo->style = 'width:200px';
		$edit->grupo->insertValue = $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');

		$edit->dire11 = new inputField('Direcci&oacute;n','dire11');
		$edit->dire11->rule = 'trim|required';
		$edit->dire11->size      = 45;
		$edit->dire11->maxlength = 40;
		$edit->dire11->style = 'width:95%;';


		$edit->ciudad1 = new dropdownField('Ciudad','ciudad1');
		$edit->ciudad1->rule = 'trim';
		$edit->ciudad1->option('','Seleccionar');
		$edit->ciudad1->options('SELECT ciudad codigo, ciudad FROM ciud ORDER BY ciudad');
		$edit->ciudad1->style = 'width:200px';
		$edit->ciudad1->insertValue = $this->datasis->traevalor('CIUDAD');

		$edit->tiva = new dropdownField('Tipo Fiscal', 'tiva');
		$edit->tiva->option('N','No Contribuyente');
		$edit->tiva->option('C','Contribuyente');
		$edit->tiva->option('E','Especial');
		$edit->tiva->option('R','Regimen Exento');
		$edit->tiva->option('O','Otro');
		$edit->tiva->style = 'width:110px';
		$edit->tiva->insertValue = 'N';
		$edit->tiva->rule='required|enum[N,C,E,R,O]';

		$edit->zona = new dropdownField('Zona', 'zona');
		$edit->zona->rule = 'trim|required';
		$edit->zona->option('','Seleccionar');
		$edit->zona->options('SELECT codigo, CONCAT(codigo," ", nombre) nombre FROM zona ORDER BY nombre');
		$edit->zona->style = 'width:166px';
		$edit->zona->insertValue = $this->datasis->traevalor('ZONAXDEFECTO');

		$edit->email = new inputField('E-mail', 'email');
		$edit->email->rule = 'trim|valid_email';
		$edit->email->size =22;
		$edit->email->maxlength =100;

		$edit->tipo = new autoUpdateField('tipo','1', '1');
		$edit->buttons('save', 'undo');
		$edit->build();

		$data['content'] = $edit->output;
		$data['head']    = $this->rapyd->get_head();
		$data['head']	.= style('jquery.alerts.css');
		$data['head']	.= style('redmond/jquery-ui.css');
		$data['head']   .= style('jquery.autocomplete.css');
		$data['script']  = script('jquery.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');

		$data['script'] .= script('jquery-ui.js');
		$data['script'] .= script('jquery.alerts.js');
		$data['script'] .= $script;
		$data['title']   = '';
		$this->load->view('view_ventanas_sola', $data);
	}

/*
	function filtergridcredi(){
		$this->rapyd->load('datafilter','datagrid');

		$filter = new DataFilter('Gesti&oacute;n de l&iacute;mites de cr&eacute;dito');
		$sel=array('a.formap','a.limite' ,'a.tolera','a.maxtole','a.cliente','a.nombre','a.credito','b.motivo','a.id');
		$filter->db->select($sel);
		$filter->db->from('scli AS a');
		$filter->db->join('sclibitalimit AS b','a.cliente=b.cliente','left');
		$filter->db->group_by('a.cliente');

		$filter->cliente = new inputField('C&oacute;digo', 'cliente');
		$filter->cliente->db_name=  'a.cliente';
		$filter->cliente->size=6;

		$filter->nombre = new inputField('Nombre','nombre');
		$filter->nombre->db_name=  'a.nombre';
		$filter->nombre->rule      ='max_length[45]';
		$filter->nombre->maxlength =45;

		$filter->limited = new inputField('L&iacute;mite','limited');
		$filter->limiteh = new inputField('L&iacute;mite','limiteh');
		$filter->limited->size    = $filter->limiteh->size =8;
		$filter->limited->clause  = $filter->limiteh->clause ='where';
		$filter->limited->db_name = $filter->limiteh->db_name='a.limite';
		$filter->limited->operator= '>=';
		$filter->limiteh->operator= '<=';
		$filter->limiteh->in      = 'limited';
		$filter->limited->css_class = 'inputonlynum';
		$filter->limiteh->css_class = 'inputonlynum';

		$filter->credito = new dropdownField('Cr&eacute;dito','credito');
		$filter->credito->db_name = 'a.credito';
		$filter->credito->option('' ,'Todos');
		$filter->credito->option('S','Activo');
		$filter->credito->option('N','Inactivo');
		$filter->credito->title = 'Si el cliente puede o no optar por cr&eacute;dito en la empresa';
		$filter->credito->style = 'width: 145px;';

		$filter->buttons('reset', 'search');
		$filter->build();

		$uri = anchor('ventas/scli/creditoedit/modify/<#id#>','<#cliente#>');

		$grid = new DataGrid('');
		$grid->order_by('cliente');
		$grid->per_page = 20;

		$grid->column_orderby('Cliente',$uri   ,'cliente','align="left"');
		$grid->column_orderby('Nombre','nombre','nombre','align="left"');
		$grid->column_orderby('Cr&eacute;dito' ,'<#credito#>' ,'credito','align="center"');
		$grid->column_orderby('D&iacute;as'    ,'<nformat><#formap#></nformat>'  ,'formap' ,'align="right"');
		$grid->column_orderby('L&iacute;mite'  ,'<nformat><#limite#></nformat>'  ,'limite' ,'align="right"');
		$grid->column_orderby('Tolera'         ,'<nformat><#tolera#></nformat>%' ,'tolera' ,'align="right"');
		$grid->column_orderby('T.M&aacute;xima','<nformat><#maxtole#></nformat>%','maxtole','align="right"');
		$grid->column('Motivo','motivo');

		//$action = "javascript:window.location='".site_url('/reportes/ver/SCLILIMIT/SCLI')."'";
		//$grid->button('btn_reporte', 'Reporte', $action,'TR');
		$grid->build();

		$script= '<script type="text/javascript" >
		$(function() {
			$(".inputnum").numeric(".");
			$(".inputonlynum").numeric();
		});
		</script>';

		//$data['script']  = $script;
		$data['filtro']  = $filter->output;
		$data['content'] = $grid->output;
		$data['head']    = $this->rapyd->get_head().script('jquery.js');
		$data['title']   = heading('Gesti&oacute;n de l&iacute;mites de cr&eacute;dito');
		$this->load->view('view_ventanas', $data);
	}
*/
	function vcard($id_scli){
		$dbid=$this->db->escape($id_scli);
		$scli=$this->datasis->damerow("SELECT contacto,nombre,telefono,telefon2,dire11 FROM scli WHERE id=$dbid");
		if(!empty($scli)){
			$this->load->library('Qr');
			$contacto=trim($scli['contacto']);
			$nombre  =trim($scli['nombre']);
			$telf1   =trim($scli['telefono']);
			$telf2   =trim($scli['telefon2']);
			$direc   =trim($scli['dire11']);
			if(!empty($contacto)){
				$empresa=$nombre;
				$nombre =$contacto;
			}else{
				$empresa='';
			}
			$text = "BEGIN:VCARD\n";
			$text.= "VERSION:2.1\n";
			$text.= "N:$nombre\n";
			$text.= "FN:$nombre\n";
			if(!empty($empresa)) $text.= "ORG:$empresa\n";
			//$text.= "TITLE:$cargo\n";
			if(!empty($telf1)) $text.= "TEL;WORK;VOICE:$telf1\n";
			if(!empty($telf2)) $text.= "TEL;WORK;VOICE:$telf2\n";
			$text.= "ADR;WORK:$direc\n";
			$text.= "END:VCARD";
			$this->qr->imgcode($text);
		}
	}

	//******************************************************************
	// Gestion de Credito
	function creditoedit(){
		$this->rapyd->load('dataedit');
		$cliente = $this->db->escape($this->datasis->dameval('SELECT cliente FROM scli WHERE id ='.$this->uri->segment(5)));
		$query   = $this->db->query('
			SELECT motivo, usuario, estampa  
			FROM sclibitalimit  
			WHERE MID(motivo,1,12) NOT IN ("HOMOLOGACION") AND cliente ='.$cliente.' 
			ORDER BY estampa DESC LIMIT 3'
		);

		$script= '
		$(function() {
			var limdol = $("#limdol").val();
			$(".inputnum").numeric(".");
			$(".inputonlynum").numeric();

			if (limdol == "S"){
				$("#tr_limited").show();
				$("#tr_limite").hide();
			} else {
				$("#tr_limite").show();
				$("#tr_limited").hide();
			}

			$("#credito").change(function (){
				var val = $("#credito").val();
				if(val=="S"){
					$("#tr_formap").show();
					$("#tr_diastole").show();
					$("#tr_tolera").show();
					$("#tr_maxtole").show();
					$("#tr_limite").show();
					$("#tr_credivar").hide();
				}else if(val=="N"){
					$("#tr_formap").hide();
					$("#tr_diastole").hide();
					$("#tr_tolera").hide();
					$("#tr_maxtole").hide();
					$("#tr_limite").hide();
					$("#tr_credivar").hide();
				}else if(val=="A"){
					$("#tr_formap").show();
					$("#tr_diastole").show();
					$("#tr_credivar").show();
					$("#tr_tolera").show();
					$("#tr_maxtole").show();
					$("#tr_tolera").hide();
					$("#tr_maxtole").hide();
					$("#tr_limite").hide();
				}
			});
			
			$("#limdol").change( function(){ 
				var val = $("#limdol").val();
				if(val=="S"){
					$("#tr_limited").show();
					$("#tr_limite").hide();
				}else{
					$("#tr_limite").show();
					$("#tr_limited").hide();
				}
			});

		});';

		$tasadol = $this->datasis->tasafechaeu('','referencia');
		$edit = new DataEdit('', 'scli');
		$edit->back_url = site_url('ajax/reccierraventana');
		$edit->back_save   = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;
		$edit->script($script, 'modify');

		$edit->post_process('insert','_pos_credi_insert');
		$edit->post_process('update','_pos_credi_update');
		$edit->post_process('delete','_pos_credi_delete');
		$edit->pre_process( 'insert','_pre_credi_insert');
		$edit->pre_process( 'update','_pre_credi_update');
		$edit->pre_process( 'delete','_pre_credi_delete');

		$edit->cliente = new hiddenField('Cliente','cliente');
		$edit->cliente->rule      = 'max_length[5]';
		$edit->cliente->size      = 7;
		$edit->cliente->maxlength = 5;
		$edit->cliente->mode      = 'autohide';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule = 'max_length[45]';
		$edit->nombre->in   = 'cliente';
		$edit->nombre->mode = 'autohide';
		$edit->nombre->size = 47;
		
		$edit->credito = new dropdownField('Cr&eacute;dito','credito');
		$edit->credito->rule = 'required|enum[S,N,A]';
		$edit->credito->option('S','Activo');
		$edit->credito->option('N','Inactivo');
		$edit->credito->title = 'Activar o Desactivar credito del Cliente';
		$edit->credito->style = 'width: 70px;';

		$edit->cod = new checkboxField('Requiere autorizacion?', 'cod', 'S','N');
		$edit->cod->insertValue = 'N';
		$edit->cod->rule = 'enum[S,N]';
		$edit->cod->append('Requiere Autorizacion');
		$edit->cod->in='credito';

		$edit->formap = new inputField('D&iacute;as de cr&eacute;dito','formap');
		$edit->formap->rule      = 'max_length[6]|numeric|positive|required';
		$edit->formap->title     = 'Dias de Credito';
		$edit->formap->autocomplete  = false;
		$edit->formap->css_class = 'inputonlynum';
		$edit->formap->size      = 9;
		$edit->formap->maxlength = 6;
		//$edit->formap->append('Al ser cero se anulara el cr&eacute;dito');

		$edit->diastole = new inputField('Tolerancia','diastole');
		$edit->diastole->rule      = 'max_length[6]|numeric|positive|required';
		$edit->diastole->title     = 'Dias de tolerancia Credito';
		$edit->diastole->autocomplete  = false;
		$edit->diastole->css_class = 'inputonlynum';
		$edit->diastole->size      = 5;
		$edit->diastole->maxlength = 6;

		$edit->limdol = new dropdownField('Moneda','limdol');
		$edit->limdol->rule  = 'required|enum[N,S]';
		$edit->limdol->option('N','Bolivares');
		$edit->limdol->option('S','Dolares');
		$edit->limdol->title = 'Limite de credito del Cliente';
		$edit->limdol->style = 'width: 70px;';
		//$edit->limdol->append(' Cambio '.nformat($tasadol));

		$edit->limite = new inputField('L&iacute;mite de cr&eacute;dito','limite');
		$edit->limite->rule          = 'positive';
		$edit->limite->css_class     = 'inputonlynum';
		$edit->limite->title         = 'Monto de Credito';
		$edit->limite->size          = 9;
		$edit->limite->autocomplete  = false;
		$edit->limite->maxlength     = 20;
		//$edit->limite->append('Al ser cero se anulara el cr&eacute;dito');

		$edit->limited = new inputField('L&iacute;mite en USD','limited');
		$edit->limited->rule         = 'positive';
		$edit->limited->css_class    = 'inputonlynum';
		$edit->limited->title        = 'Monto de Credito';
		$edit->limited->size         = 9;
		$edit->limited->autocomplete = false;
		$edit->limited->maxlength    = 20;
		//$edit->limited->append('Al ser cero se anulara el cr&eacute;dito');

		$edit->tolera = new inputField('Tolerancia %','tolera');
		$edit->tolera->rule         = 'max_length[9]|numeric|porcent|callback_chtolera|required|positive';
		$edit->tolera->css_class    = 'inputnum';
		$edit->tolera->title        = '% de tolerancia por encima del monto limite';
		$edit->tolera->autocomplete = false;
		$edit->tolera->size         = 5;
		$edit->tolera->maxlength    = 9;
/*
		$edit->maxtole = new inputField('Max. Tolerancia%','maxtole');
		$edit->maxtole->rule='max_length[9]|numeric|porcent|required|positive';
		$edit->maxtole->css_class='inputnum';
		$edit->maxtole->autocomplete  = false;
		$edit->maxtole->title = '% M&aacute;ximo de tolerancia';
		$edit->maxtole->size =5;
		$edit->maxtole->in='tolera';
		$edit->maxtole->maxlength =9;
*/
		$edit->mmargen = new inputField('Margen VIP','mmargen');
		$edit->mmargen->rule         = 'max_length[9]|numeric|porcent|positive';
		$edit->mmargen->css_class    = 'inputnum';
		$edit->mmargen->autocomplete = false;
		$edit->mmargen->title        = 'Descuento lineal VIP';
		$edit->mmargen->size         = 5;
		$edit->mmargen->maxlength    = 9;
		$edit->mmargen->insertValue  = '0.00';
		$edit->mmargen->updateValue  = '0.00';
		
		$edit->motivo = new textareaField('Motivo del cambio de condiciones.', 'motivo');
		$edit->motivo->title = 'Motivo del cambio en la pol&iacute;tica de cr&eacute;dito';
		$edit->motivo->cols = 60;
		$edit->motivo->rows = 2;
		$edit->motivo->rule = 'required';
		$edit->motivo->style = 'width:98%;';

		if ($query->num_rows() > 0){
			$salida = '<table style="width:100%;color:black;font-size:7pt;">
						<caption>Ultimos 3 motivos<br></caption>';
			foreach ($query->result() as $row){
				$salida .= '<tr><td>'.$row->motivo. '</td><td> Usuario: '. $row->usuario.' </td><td>'.$row->estampa.'</td></tr>';	
			}
			$salida .= '</table>';
			$edit->motivo->append($salida);	
		}

		$edit->diasppago1 = new inputField('Dias Pronto Pago', 'diasppago1');
		$edit->diasppago1->css_class = 'inputnum';
		$edit->diasppago1->rule      = 'trim|numeric';
		$edit->diasppago1->size      = 4;
		$edit->diasppago1->maxlength = 2;

		$edit->porppago1 = new inputField('% Pronto pago', 'porppago1');
		$edit->porppago1->css_class='inputnum';
		$edit->porppago1->rule='trim|numeric';
		$edit->porppago1->size=4;
		$edit->porppago1->maxlength =2;

		$edit->diasppago2 = new inputField('Dias Pronto Pago', 'diasppago2');
		$edit->diasppago2->css_class='inputnum';
		$edit->diasppago2->rule='trim|numeric';
		$edit->diasppago2->size=4;
		$edit->diasppago2->maxlength =2;

		$edit->porppago2 = new inputField('% Pronto pago', 'porppago2');
		$edit->porppago2->css_class = 'inputnum';
		$edit->porppago2->rule      = 'trim|numeric';
		$edit->porppago2->size      = 4;
		$edit->porppago2->maxlength = 2;

		$edit->diasppago3 = new inputField('Dias Pronto Pago', 'diasppago3');
		$edit->diasppago3->css_class = 'inputnum';
		$edit->diasppago3->rule      = 'trim|numeric';
		$edit->diasppago3->size      = 4;
		$edit->diasppago3->maxlength = 2;

		$edit->porppago3 = new inputField('% Pronto pago', 'porppago3');
		$edit->porppago3->css_class = 'inputnum';
		$edit->porppago3->rule      = 'trim|numeric';
		$edit->porppago3->size      = 4;
		$edit->porppago3->maxlength = 2;

		$edit->diasppago4 = new inputField('Dias Pronto Pago', 'diasppago4');
		$edit->diasppago4->css_class = 'inputnum';
		$edit->diasppago4->rule      = 'trim|numeric';
		$edit->diasppago4->size      = 4;
		$edit->diasppago4->maxlength = 2;

		$edit->porppago4 = new inputField('% Pronto pago', 'porppago4');
		$edit->porppago4->css_class = 'inputnum';
		$edit->porppago4->rule      = 'trim|numeric';
		$edit->porppago4->size      = 4;
		$edit->porppago4->maxlength = 2;

		$edit->mfactura = new inputField('Monto Factura', 'mfactura');
		$edit->mfactura->css_class = 'inputnum';
		$edit->mfactura->rule      = 'trim|numeric';
		$edit->mfactura->size      = 4;
		$edit->mfactura->maxlength = 2;

		$edit->ndpendi = new checkboxField('ND indexada pendiente', 'ndpendi', 'S','N');
		$edit->ndpendi->insertValue = 'N';
		$edit->ndpendi->rule        = 'enum[S,N]';
		$edit->ndpendi->in          = 'credito';
		$edit->ndpendi->append('ND indexada pendiente?');

		$smod = $this->datasis->sidapuede('SCLI','MODIFICA%');
		$plim = $this->datasis->sidapuede('SCLIOTR', 'SCLILIMITE()');   //
		$pext = $this->datasis->sidapuede('SCLIOTR', 'SCLITOLERA()');   //Extra credito
		$paxt = $this->datasis->sidapuede('SCLIOTR', 'SCLIMAXTOLE()');  //Asigna Extra credito

		if(!$smod){
			$edit->credito->mode = 'autohide';
		}

		if(!$plim){
			$edit->formap->mode  = 'autohide';
			$edit->limite->mode  = 'autohide';
			$edit->motivo->mode  = 'autohide';
		}
		if(!$pext) $edit->tolera->mode  = 'autohide';
		//if(!$paxt) $edit->maxtole->mode = 'autohide';

		//$edit->buttons( 'undo','back');
		$edit->build();
/*
		$data['content'] = $edit->output;
		$data['script']  = '';
		$this->load->view('jqgrid/ventanajq', $data);
*/		
			$conten['form']  =& $edit;
			$conten['script'] = $script;
			$this->load->view('view_sclicredito', $conten);

		
	}


	//******************************************************************
	// Gestion Express
	function expressedit(){
		$this->rapyd->load('dataedit');
		$cliente = $this->db->escape($this->datasis->dameval('SELECT cliente FROM scli WHERE id ='.$this->uri->segment(5)));

		$script= '';

		$edit = new DataEdit('', 'scli');
		$edit->back_url = site_url('ajax/reccierraventana');
		$edit->back_save   = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;
		$edit->script($script, 'modify');

		$edit->post_process('insert','_pos_credi_insert');
		$edit->post_process('update','_pos_credi_update');
		$edit->post_process('delete','_pos_credi_delete');
		$edit->pre_process( 'insert','_pre_credi_insert');
		$edit->pre_process( 'update','_pre_credi_update');
		$edit->pre_process( 'delete','_pre_credi_delete');

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='max_length[5]';
		$edit->cliente->size =7;
		$edit->cliente->maxlength =5;
		$edit->cliente->mode= 'autohide';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='max_length[45]';
		$edit->nombre->in = 'cliente';
		$edit->nombre->mode = 'autohide';
		$edit->nombre->size =47;

		$edit->prioridad = new dropdownField('Prioridad','prioridad');
		$edit->prioridad->rule = 'required|enum[0,1,2]';
		$edit->prioridad->option('0','Normal');
		$edit->prioridad->option('1','Intermedia');
		$edit->prioridad->option('2','Maxima');
		$edit->prioridad->title = 'Activar o Desactivar credito del Cliente';
		$edit->prioridad->style = 'width: 200px;';

		$edit->recepcion= new textareaField('Horario de Recepci&oacute;n', 'preferencia');
		$edit->recepcion->title = 'Horarios preferidos por el cliente para la recepci&oacute;n de mercancia';
		$edit->recepcion->cols = 50;
		$edit->recepcion->rows = 2;
		$edit->recepcion->rule = 'required';


		//$edit->buttons( 'undo','back');
		$edit->build();

		$data['content'] = $edit->output;
		$data['script']  = '';
		$this->load->view('jqgrid/ventanajq', $data);
	}

	//******************************************************************
	// Cambia la clave y el usuario del cliente
	function claveedit(){
		//$this->pi18n->cargar('scli','dataedit');
		$this->rapyd->load('dataedit');
		$this->rapyd->uri->keep_persistence();

		$edit = new DataEdit('Cambio/Asignacion de Clave de Acceso', 'scli');
		$id=$edit->_dataobject->pk['id'];

		$edit->cliente = new inputField('Cliente', 'cliente');
		$edit->cliente->mode = 'autohide';
		$edit->cliente->when=array('show','modify');

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->mode = 'autohide';
		$edit->nombre->when=array('show','modify');

		$edit->login = new inputField('Login', 'login');
		$edit->login->rule = '';
		$edit->login->size =22;
		$edit->login->maxlength =20;
		$edit->login->when = array('modify');

		$edit->clave = new inputField('Clave', 'clave');
		$edit->clave->type = 'password';
		$edit->clave->rule = 'matches[clave1]';
		$edit->clave->when = array('modify');

		$edit->clave1 = new inputField('Confirmaci&oacute;n', 'clave1');
		$edit->clave1->type    = 'password';
		$edit->clave1->db_name = 'clave';
		$edit->clave1->when    = array('modify');

		$edit->clave->size      = $edit->clave1->size = 10;
		$edit->clave->maxlength = $edit->clave1->maxlength = 12;

		$edit->build();

		$this->rapyd->jquery[]="$('#df1').submit(function(){
			if( $('#clave').val() != '' ) {
				pwEncrypt = $().crypt( {
					method: 'md5',
					source: $('#clave').val()
				});
				$('#clave').val(pwEncrypt);

				pwEncrypt = $().crypt( {
					method: 'md5',
					source: $('#clave1').val()
				});
				$('#clave1').val(pwEncrypt);
			}
			return true;
		});";
		$data['content'] = $edit->output;
		$this->load->view('jqgrid/ventanajq', $data);

	}

	//******************************************************************
	// Vincular
	function vincular(){
		$this->rapyd->load('dataform');  

		$edit = new DataForm('ventas/scli/vincular');  

		$mSQL = 'SELECT codigo, CONCAT(codigo," ",nombre) nombre FROM sclicm ORDER BY codigo';
		$edit->codigo = new dropdownField('Vinculo', 'codigo');
		$edit->codigo->option('','Seleccione');
		$edit->codigo->options($mSQL);
		$edit->codigo->style = 'width:300px';
		$edit->codigo->onchange = 'vtabla()';

  		$edit->cliente = new inputField("Cliente", "cliente");  
		$edit->cliente->rule = "trim|required|max_length[10]";  
		$edit->cliente->size = 10;

  		$edit->nombre = new inputField("Nombre", "nombre");  
		$edit->nombre->readonly = true;

  		$edit->rifci = new inputField("R.I.F.", "rifci");  
		$edit->rifci->readonly = true;
		$edit->rifci->size = 20;

  		$edit->estado = new inputField("Estado", "estado");  
		$edit->estado->readonly = true;

		$vinculados = '
		<div id="yavi" style="overflow:auto;border:1px solid #9AC8DA;background: #FAFAFA;height:185px;width:100%;"></div>';

		$edit->free = new freeField("Clientes ya Vinculados","free",$vinculados);

		//$edit->submit("btnsubmit","Guardar");  
		$edit->build_form();  
  
		if  ($edit->on_show()) {  
			//do something  
		}
  
		if ($edit->on_success()){  
			$codigo  = $_POST['codigo'];
			$cliente = $_POST['cliente'];
			$this->db->query('UPDATE scli SET cmatriz=? WHERE cliente=?',[$codigo,$cliente]);
		}  
    
		if ($edit->on_error()){  
		//do something else (display suggestions.. etc)  
		//note: validation messages are integrated, so you don't have to do anything (just make fields rules).  
		} 
		 
		$script  = '<script>';
		$script .= "
			$(function(){
				if($('#codigo').val().length > 0){
					vtabla();
					$('#nombre').val('');
					$('#cliente').val('');
					$('#rifci').val('');
					$('#estado').val('');
				}
				$('#cliente').autocomplete({
					delay: 600, autoFocus: true,
					source: function( req, add){
						$.ajax({
							url:  '".site_url('ventas/scli/buscavincu')."',
							type: 'POST',dataType: 'json',data: {'q':req.term,'codigo':$('#codigo').val()},
							success:
								function(data){
									var sugiere = [];
									if(data.length==0){
										$('#nombre').val('');
										$('#cliente').val('');
										$('#rifci').val('');
										$('#estado').val('');
									}else{
										$.each(data,function(i, val){sugiere.push( val );});
										add(sugiere);
									}
								},
						})
					},
					minLength: 2,
					select: function( event, ui ) {
						$('#cliente').attr('readonly', 'readonly');
						$('#nombre').val(ui.item.nombre);
						$('#cliente').val(ui.item.cod_cli);
						$('#rifci').val(ui.item.rifci);
						$('#estado').val(ui.item.estado);
						setTimeout(function() {  $('#cliente').removeAttr('readonly');}, 1500);
					}
				});
				$('#fecha').datepicker({ dateFormat: 'dd/mm/yy' });
			});
			
			function vtabla(){
				$.post('".site_url($this->url.'vincutabla/')."/'+$('#codigo').val(), function(data){
					$('#yavi').html(data);
				});
			}
			
			function vincudel(cliente){
				$.post('".site_url($this->url.'vincudel/')."/'+cliente, function(data){
					vtabla();
					alert(data);
				});
			}
			
			";
		$script .= '</script>';
		//$data['script'] = $script;
		$data['content'] = $edit->output.$script;
		$this->load->view('jqgrid/ventanajq', $data);
	}

	//******************************************************************
	// Busca vinculaciones
	function vincutabla(){
		$cmatriz = $this->uri->segment($this->uri->total_segments());
		$salida  = 'Vinculos sin clientes: '.$cmatriz;
		if(!empty($cmatriz)) {
			$dbcmatriz = $this->db->escape($cmatriz);
			$mSQL = '
			SELECT cliente, nombre, rifci 
			FROM scli 
			WHERE cmatriz='.$dbcmatriz;
			$scli = $this->datasis->dameareg($mSQL);
			$salida  = '<table style="width:100%;;border-collapse:collapse;padding:0px;" border="1">';
			$salida .= '
			<tr style="background:#FFC500;">
				<th>Cliente</th>
				<th>Nombre</th>
				<th>R.I.F.</th>
				<th>X</th>
			</tr>';

			foreach($scli AS $cli){
				$salida .= '<tr>';
				$salida .= '<td>'.$cli['cliente'].'</td>';
				$salida .= '<td>'.$cli['nombre']. '</td>';
				$salida .= '<td>'.$cli['rifci'].  '</td>';
				$salida .= '
				<td style="vertical-align:top;">
				<div class="botones">
				<a style="width:94px;text-align:left;vertical-align:top;" 
					href="#" onclick="vincudel(\''.$cli['cliente'].'\')">
				'.img(array('src'=>'images/delete.png','height'=>15,'alt'=>'Eliminar Vinculo','title'=>'Eliminar Vinculo', 'border'=>'0')).'
				</a>
				</div>
				</td>
				';

				$salida .= '</tr>';
			}
			$salida .= '</table>';
		}
		echo $salida;
	}

	//******************************************************************
	// Eliminar vinculado
	function vincudel(){
		$cliente = $this->uri->segment($this->uri->total_segments());
		$this->db->query('UPDATE scli SET cmatriz="" WHERE cliente=?',[$cliente]);
		echo 'Cliente '.$cliente.' desvinculado';
	}

	//******************************************************************
	// Permite crear un clientes desde otras interfaces
	function creascli(){
		$rifci=$this->input->post('rifci');
		if(preg_match('/[VEJG][0-9]{9}$/',$rifci)>0){
			$_POST['tiva']='C';
		}else{
			$_POST['tiva']='N';
		}
		$_POST['tipo']='1';
		$this->genesal=false;
		$rt = $this->dataedit();
		echo $rt;
	}

	//******************************************************************
	// Forma de Ciudades
	function ciuform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
			)
		);

		$grid->addField('ciudad');
		$grid->label('Ciudad');
		$grid->params(array(
			'width'     => 180,
			'editable'  => 'true',
			'edittype'  => "'text'",
			'editrules' => '{required:true}'
			)
		);

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('300');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('ventas/ciud/getdata/'));
		$grid->setUrlput(site_url('ventas/ciud/setdata/'));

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
	// Forma de Rutas
	function rutasform(){
		$grid  = new $this->jqdatagrid;

		$mSQL = "SELECT TRIM(vendedor) AS vendedor, CONCAT( vendedor, ' ',TRIM(nombre)) nombre FROM vend ORDER BY nombre";
		$avende  = $this->datasis->llenajqselect($mSQL, true );

		$atipo = '{"A": "Activo", "I": "Inactivo"}';

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
			)
		);

		$grid->addField('ruta');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('vende');
		$grid->label('Vendedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 60,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ value: '.$avende.',  style:"width:120px",onchange:"/*alert(\'Si cambia el vendedor se elminaran los clientes repetidos de otras rutas del mismo vendedor\');*/"}',
			'stype'         => "'text'"
		));



		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ value: '.$atipo.',  style:"width:70px"}',
			'stype'         => "'text'",
		));

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('590');
		$grid->setHeight('280');

		$grid->setUrlget(site_url($this->url.'getruta/'));
		$grid->setUrlput(site_url($this->url.'setruta/'));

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

		//$("#newapi'.$mgrid['gridname'].'").bind("jqGridInlineAfterSaveRow", function (e, rowid, orgClickEvent){
		//	setselectvals();
		//});

		function setselectvals(){
			$("#newapi'.$mgrid['gridname'].'_ilcancel").click();

			var rows = $("#newapi'.$mgrid['gridname'].'").getRowData();
			var val,ven;
			var $sel  = $("#rutactual");
			var actval= $sel.val();
			$sel.empty();
			$sel.append($("<option></option>").attr("value", "").text("Seleccione"));

			for(var row in rows){
				if(rows[row].vende!="" && rows[row].vende!=null){
					ven = rows[row].vende.split(" ");
					val = rows[row].ruta+" "+rows[row].descrip+" "+"("+ven[0]+")";
					$sel.append($("<option></option>").attr("value", rows[row].ruta).text(val));
				}
			}
			$sel.val(actval);
		}
		';

		$msalida .= '</script>';
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getruta(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sclirut');
		$response   = $grid->getData('sclirut', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setruta(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'ruta';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sclirut WHERE ruta=".$this->db->escape($data['ruta'])));
				if($check == 0){
					$this->db->insert('sclirut', $data);
					echo 'Registro Agregado';

					logusu('sclirut','Registro '.$data['ruta'].' INCLUIDO');
				}else{
					echo "Ya existe un registro con esa ${mcodp}";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}

			$nuevo  = $data[$mcodp];
			unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('sclirut', $data);
			$dbnuevo=$this->db->escape($nuevo);
			$mSQL="SELECT  d.id
			FROM sclitrut AS a
			JOIN sclirut  AS b ON a.ruta=b.ruta AND b.ruta=${dbnuevo}
			JOIN sclirut  AS c ON c.vende=b.vende
			JOIN sclitrut AS d ON c.ruta=d.ruta AND d.cliente=a.cliente  AND c.ruta!=${dbnuevo}";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach ($query->result() as $row){
					$sql='DELETE FROM sclitrut WHERE id='.$row->id;
					$this->db->simple_query($sql);
				}
			}

			logusu('sclirut','Ruta de Cliente  '.$nuevo.' MODIFICADO');
			echo "${mcodp} Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			$ruta  = $this->datasis->dameval("SELECT ${mcodp} FROM sclirut WHERE id=${id}");
			$dbruta= $this->db->escape($ruta);
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sclitrut a JOIN scli b ON a.cliente=b.cliente WHERE a.ruta=${dbruta}"));
			if($check > 0){
				echo 'El registro no puede ser eliminado; elimine primero los clientes asociados';
			}else{
				$this->db->query("DELETE FROM sclirut WHERE id=${id}");
				logusu('sclirut',"Ruta ${ruta} ELIMINADO");
				echo 'Registro Eliminado';
			}
		}
	}

	//******************************************************************
	//
	function citrut(){
		$cdia  = ($this->input->post('cdia')=='true')? true : false;
		$antes = intval($this->input->post('antes'));
		$despu = intval($this->input->post('despu'));
		$mismo = intval($this->input->post('mismo'));

		$rt = array('status'=>'B');
		$smod = $this->datasis->sidapuede('SCLI','MODIFICA%');
		if(!$smod){
			$rt['msj'] = 'No tiene permisos';
			echo json_encode($rt);
			return false;
		}
		if($mismo>0){
			$arr_data= array();
			$mcero   = function($par){ return ($par>0)? true : false; };
			$arr_ids = array($antes,$despu,$mismo);
			$arr_ids = array_filter($arr_ids, $mcero);

			$ruta  = '';
			$dia   = 0;
			$sql   = 'SELECT id,ruta,dia,pos FROM sclitrut WHERE id IN ('.implode(',',$arr_ids).')';
			$query = $this->db->query($sql);
			foreach($query->result() as $row){
				$arr_data[$row->id] = array('ruta'=>$row->ruta,'pos'=>intval($row->pos), 'dia'=>intval($row->dia));
				if(intval($row->id)==$mismo){
					$ruta=$row->ruta;
				}
			}

			if(!isset($arr_data[$mismo])){
				$rt['msj'] = 'Ruta movida inexistente ('.$mismo.')';
				echo json_encode($rt);
				return false;
			}

			//Cheque si esta en frontera
			$npos = 0;
			if($despu>0 && $antes>0 && isset($arr_data[$antes]) && isset($arr_data[$despu]) && $arr_data[$despu]['dia']!=$arr_data[$antes]['dia']){
				if($cdia){
					$despu=0;
				}else{
					$antes=0;
				}
			}

			if($antes>0 && isset($arr_data[$antes]) && $ruta==$arr_data[$antes]['ruta']){
				$dia  = $arr_data[$antes]['dia'];
				if($arr_data[$mismo]['dia']==$dia && $arr_data[$antes]['pos']>$arr_data[$mismo]['pos']){
					$npos = $arr_data[$antes]['pos'];
				}else{
					$npos = $arr_data[$antes]['pos']+1;
				}
			}elseif($despu>0 && isset($arr_data[$despu]) && $ruta==$arr_data[$despu]['ruta']){
				$dia  = $arr_data[$despu]['dia'];
				$npos = $arr_data[$despu]['pos'];
			}

			if($npos>0){
				$mSQL = "SELECT COUNT(*) AS cana
					FROM sclitrut AS a
					JOIN sclitrut AS b ON a.cliente=b.cliente AND a.ruta=b.ruta AND b.dia=${dia}
					WHERE a.id=${mismo} AND b.id<>${mismo}";
				$cana = $this->datasis->dameval($mSQL);
				$cana = intval($cana);

				if($cana==0){
					$mSQL = "UPDATE sclitrut SET pos=${npos}, dia=${dia} WHERE id=${mismo}";
					$ban  = $this->db->simple_query($mSQL);

					if(($arr_data[$mismo]['dia']==$dia && $arr_data[$mismo]['pos']>$npos) || $arr_data[$mismo]['dia']!=$dia){
						//sube
						$op_baj = '>=';
						$op_sub = '<';
					}else{
						//baja
						$op_baj = '>';
						$op_sub = '<=';
					}

					$rt['status'] = 'A';
					$rt['data']   = $this->datasis->damerow('SELECT a.cliente, a.rifci, a.nombre, b.pos, b.dia , a.id eli, a.id AS id_scli, b.id FROM scli a JOIN sclitrut b ON a.cliente=b.cliente WHERE b.id='.$mismo);

					//Arreglo hacia abajo
					$pos    = $npos;
					$dbruta = $this->db->escape($ruta);
					$mSQL   = "SELECT id,ruta,dia,pos FROM sclitrut WHERE ruta=${dbruta} AND dia=${dia} AND pos${op_baj}${npos} AND id<>${mismo} ORDER BY pos";
					$query  = $this->db->query($mSQL);
					foreach($query->result() as $row){
						$pos++;
						if(intval($row->pos)!=$pos){
							$sql = "UPDATE sclitrut SET pos=${pos} WHERE id=".$row->id;
							$this->db->simple_query($sql);
						}
					}

					//Arreglo hacia arriba
					$pos    = $npos;
					$dbruta = $this->db->escape($ruta);
					$mSQL   = "SELECT id,ruta,dia,pos FROM sclitrut WHERE ruta=${dbruta} AND dia=${dia} AND pos${op_sub}${npos} AND id<>${mismo} ORDER BY pos DESC";
					$query  = $this->db->query($mSQL);
					foreach($query->result() as $row){
						$pos--;
						if(intval($row->pos)!=$pos){
							$sql = "UPDATE sclitrut SET pos=${pos} WHERE id=".$row->id;
							$this->db->simple_query($sql);
						}
					}

					//Si cambio de dia arregla la secuencia del dia donde salio
					if($dia!=$arr_data[$mismo]['dia']){
						$pos   = $arr_data[$mismo]['pos'];
						$dia   = $arr_data[$mismo]['dia'];
						$mSQL  = "SELECT id,ruta,dia,pos FROM sclitrut WHERE ruta=${dbruta} AND dia=${dia} AND pos>=${pos} AND id<>${mismo} ORDER BY pos";
						$query = $this->db->query($mSQL);
						foreach($query->result() as $row){
							if(intval($row->pos)!=$pos){
								$sql = "UPDATE sclitrut SET pos=${pos} WHERE id=".$row->id;
								$this->db->simple_query($sql);
							}
							$pos++;
						}
					}
					if(isset($rt['data']['nombre'])){
						if(!mb_check_encoding($rt['data']['nombre'],'UTF-8')){
							$rt['data']['nombre']=utf8_encode($rt['data']['nombre']);
						}
					}
					echo json_encode($rt);
					return true;
				}else{
					$rt['msj']='Ya el cliente esta atendido el mismo dia';
				}
			}
		}
		echo json_encode($rt);
		return false;
	}

	//******************************************************************
	// Ver Rutas
	//
	function rutasver(){
		$ruta   = $this->uri->segment($this->uri->total_segments());
		$dbruta = $this->db->escape($ruta);

		$mSQL = 'SELECT COUNT(*) AS cana FROM scli a JOIN sclitrut b ON a.cliente=b.cliente WHERE b.ruta='.$dbruta;
		if(intval($this->datasis->dameval($mSQL)) == 0 ){
			echo '<h1>No hay Clientes asignados a esta ruta...</h1>';
			return;
		}else{
			$this->_securuta($ruta);
		}

		$nombre = 'verutatab';
		$mSQL = 'SELECT a.cliente, a.rifci, a.nombre, b.pos, b.dia , b.id eli, a.id AS id_scli, b.id AS iid, a.tipo
			FROM scli a
			JOIN sclitrut b ON a.cliente=b.cliente
			WHERE b.ruta='.$dbruta.' ORDER BY b.dia, b.pos';
		$columnas = $this->datasis->jqdata($mSQL,'verutatabdat');
		$colModel = "
		{name:'cliente', index:'cliente', label:'Cliente', width: 50, sortable:false},
		{name:'pos',     index:'pos',     label:'Pos.',    width: 23, sortable:false, align:'right',
			sorttype: function (cell, obj){
				return parseInt(obj.dia)*1000 + parseInt(obj.pos);
			}
		},
		{name:'dia',     index:'dia',     label:'Dia',     width: 20, sortable:false, formatter: diaSemana},
		{name:'rifci',   index:'rifci',   label:'RIF/CI',  width: 80, sortable:false},
		{name:'nombre',  index:'nombre',  label:'Nombre',  width:300, sortable:false},
		{name:'eli',     index:'eli',     label:' ',       width: 25, sortable:false, formatter: fsele},
		{name:'iid',     index:'iid',     label:'iid',     width: 20, sortable:false, hidden:true},
		{name:'id_scli', index:'id_scli', label:'scli',    width:  2, sortable:false, hidden:true},
		{name:'tipo',    index:'tipo',    label:'tipo',    width:  2, sortable:false, hidden:true},
		";

		$mapa = $this->datasis->puede_proteo('mapa');
		$url=site_url($this->url.'citrut');
		$Salida  = '<script>';
		$Salida .= '$("#'.$nombre.'").jqGrid({
			datatype: "local",
			height: 350,
			colModel:['.$colModel.'],
			multiselect: false,
			shrinkToFit: false,
			hiddengrid:  false,
			width: 550,
			rowNum:'.$columnas['i'].',
			loadonce: true,
			viewrecords: true,
			editurl: "",
			multiSort: false,
			afterInsertRow: function(rid, aData, rowe){
				if(Number(aData.tipo)==0){
					$(this).jqGrid( "setCell", rid, "cliente","", {color:"#FFFFFF", background:"#C90623" });
				}
			},';

			if($mapa){
				$Salida.= 'ondblClickRow: function(id,row,col,e){
					var ret = $("#'.$nombre.'").jqGrid(\'getRowData\',id);
					if(ret){
						window.open("'.site_url('ventas/scli/mapa').'/"+ret.id_scli+"/'.$ruta.'", "mapa", "directories=no, location=no, menubar=no, scrollbars=yes, statusbar=no, tittlebar=no, width=620, height=630, screenx="+((screen.availWidth/2 )-307)+", screeny="+((screen.availHeight/2)-302));
					}
				}';
			}
		$Salida .= '
		}).jqGrid("sortableRows",{
			update: function (ev, ui){

				var npos = 0;
				var envdata = {
					mismo: $("#'.$nombre.'").getRowData(ui.item[0].id).iid,
					antes: 0,
					despu: 0,
					cdia:  false
				};

				if(ui.item[0].previousSibling.id !== null){
					envdata["antes"] = $("#'.$nombre.'").getRowData(ui.item[0].previousSibling.id).iid;
				}

				if(ui.item[0].nextSibling !== null){
					envdata["despu"] = $("#'.$nombre.'").getRowData(ui.item[0].nextSibling.id).iid;
				}

				$.post("'.$url.'", envdata).done(function(rt){
					var json = JSON.parse(rt);
					if(json.status == "A"){
						$("#'.$nombre.'").jqGrid("setRowData",ui.item[0].id,json.data);

						var iid=Number(ui.item[0].iid);
						var ddi=Number(json.data.dia);
						totaliza(iid,ddi);
					}else{
						$("#'.$nombre.'").setColProp("pos", {sortable: true});
						$("#'.$nombre.'").setGridParam({sortname:"pos"}).trigger("reloadGrid",[{current:true}]);
						$("#'.$nombre.'").setColProp("pos", {sortable: false});
						//alert(json.msj);
					}
				});
			}
		});

		function diaSemana(cellvalue, options, rowObject){
			var dsemana = new Array("","Dom","Lun","Mar","Mie","Jue","Vie","Sab");
			var color   = new Array("","#DC143C","#0000FF","#006400","#FF8C00","#A0522D","#8A2BE2","#483D8B");
			var ind = Number(cellvalue);
			if(ind>0 && ind<8){
				return "<span style=\'color:"+color[ind]+"\' title=\'"+ind+"\'>"+dsemana[ind]+"</span>";
			}
			return "--";
		}

		function totaliza(iid,ddi){
			var sdias = new Array(0,0,0,0,0,0,0,0);
			var lista = $("#'.$nombre.'").getDataIDs();
			var pos = dia = pdia = i = 0;
			for(i=0;i<lista.length;i++){
				if(iid == lista[i]){
					pos = pos+1;
					sdias[ddi] = sdias[ddi]+1;
					continue;
				}else if(iid == (-1)*lista[i]){
					continue;
				}

				rowData = $("#'.$nombre.'").getRowData(lista[i]);
				dia     = Number($(rowData.dia).attr("title"));
				if(pdia!=dia){
					pdia=dia;
					pos=0;
				}

				pos      = pos+1;
				sdias[0] = sdias[0]+1;
				if(dia > 0 && dia < 8){
					sdias[dia]=sdias[dia]+1;
				}
				$("#'.$nombre.'").jqGrid("setCell", lista[i], "pos", pos);
			}

			$(\'td[id^="tdsum_"]\').text("0");
			for(i=0;i<8;i++){
				$("#tdsum_"+i).text(sdias[i]);
			}
			$("#td_sum").text(sdias[0]);
		}

		'.$columnas['data'].'
		for(var i=0;i<='.$nombre.'dat'.'.length;i++) $("#'.$nombre.'").jqGrid(\'addRowData\',i+1,'.$nombre.'dat[i]);
		';

		$Salida .= '
		function fsele( el, val, opts ){
			var meco=\'<div><a onclick="quitaruta(\'+el+\',\'+val.rowId+\')">'.img(array('src'=>'images/elimina4.png', 'height'=> 20, 'alt'=>'Elimina el cliente de la ruta', 'title'=>'Elimina el cliente de la ruta', 'border'=>'0')).'</a></div>\';
			return meco;
		}

		function quitaruta(id, rowid){
			$("#'.$nombre.'").jqGrid("delGridRow", rowid,{
				url : "'.site_url($this->url.'rutaresta').'/"+id+"/",
				mtype : "post",
				reloadAfterSubmit : false,
				afterSubmit : function(response, postdata){
					totaliza((-1)*rowid,-1);
					return [true,"act"];
				}
			});
		}

		function cambiadia(dia){
			var id = $("#'.$nombre.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#'.$nombre.'").jqGrid(\'getRowData\',id);

				var envdata = {
					id : ret.iid,
					dia: dia
				};

				$.post("'.site_url($this->url.'rutasdia').'", envdata).done(function(rt){
					var json = JSON.parse(rt);
					if(json.status == "A"){

						$("#'.$nombre.'").jqGrid("setCell", id, "pos", json.pos);
						$("#'.$nombre.'").jqGrid("setCell", id, "dia", json.dia);

						$("#'.$nombre.'").setColProp("pos", {sortable: true});
						$("#'.$nombre.'").setGridParam({sortname:"pos"}).trigger("reloadGrid");
						$("#'.$nombre.'").setColProp("pos", {sortable: false});

						var iid=Number(ret.iid);
						var ddi=Number(json.dia);
						totaliza(0,0);

						var lista = $("#'.$nombre.'").getDataIDs();
						var rowData;
						for(var i=0;i<lista.length;i++){
							rowData = $("#'.$nombre.'").getRowData(lista[i]);
							if(rowData.iid == ret.iid){
								$("#'.$nombre.'").jqGrid("setSelection", lista[i], false);
							}
						}
					}else{
						$.prompt(json.msj);
					}
				});

			}else{
				$.prompt("<h1>Seleccione un registro para cambiarlo de dia</h1>");
			}
		}
		';
		$Salida .= '</script><table id="verutatab"></table><div id="pnewapi_21293249"></div>';

		$detalle = '<table width="100%"><tr>
			<td style="text-align:center;background:#E1F0FE"><b><a href="#" title="Cambiar de dia el registro selecto" onclick="cambiadia(1)" style="text-decoration:none;color:#DC143C">Dom</a>ingo</b></td>
			<td style="text-align:center;background:#E1F0FE">   <a href="#" title="Cambiar de dia el registro selecto" onclick="cambiadia(2)" style="text-decoration:none;color:#0000FF">Lun</a>es</td>
			<td style="text-align:center;background:#E1F0FE">   <a href="#" title="Cambiar de dia el registro selecto" onclick="cambiadia(3)" style="text-decoration:none;color:#006400">Mar</a>tes</td>
			<td style="text-align:center;background:#E1F0FE">   <a href="#" title="Cambiar de dia el registro selecto" onclick="cambiadia(4)" style="text-decoration:none;color:#FF8C00">Mi&eacute;</a>rcoles</td>
			<td style="text-align:center;background:#E1F0FE">   <a href="#" title="Cambiar de dia el registro selecto" onclick="cambiadia(5)" style="text-decoration:none;color:#A0522D">Jue</a>ves</td>
			<td style="text-align:center;background:#E1F0FE">   <a href="#" title="Cambiar de dia el registro selecto" onclick="cambiadia(6)" style="text-decoration:none;color:#8A2BE2">Vie</a>rnes</td>
			<td style="text-align:center;background:#E1F0FE"><b><a href="#" title="Cambiar de dia el registro selecto" onclick="cambiadia(7)" style="text-decoration:none;color:#483D8B">S&aacute;b</a>ado</b></td>
			<td style="text-align:center;">Total</td>
		</tr><tr>';
		$total   = 0;
		$mSQL    = "SELECT dia, COUNT(*) AS total FROM sclitrut WHERE ruta=${dbruta} GROUP BY dia";
		$arrsclis= array();
		$query   = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$ind      = intval($row->dia);
				$total    = $total+$row->total;
				$arrsclis[$ind]=+$row->total;
			}
		}

		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => "'+((screen.availWidth/2 )-400)+'",
			'screeny'    => "'+((screen.availHeight/2)-300)+'"
        );

		for($i=1;$i<8;$i++){
			$detalle .= '<td style="text-align:center"><span id="tdsum_'.$i.'">';
			if(isset($arrsclis[$i])){
				$detalle .= $arrsclis[$i];
			}else{
				$detalle .= '0';
			}
			$detalle .= '</span>';
			if($mapa){
				$detalle .= anchor_popup($this->url.'rmapa/'.$ruta.'/'.$i, img(array('src'=>'images/globe.png','style'=>'width:10px')), $atts);
			}
			$detalle .= '</td>';
		}

		$detalle .= '<td style="text-align:center"><b id="td_sum">'.$total.'</b></td></tr></table>';
		$Salida  .= '<div id="resumenruta">'.$detalle.'</div>';
		echo $Salida;
	}


	//******************************************************************
	// Crea un cliente desde Pers AJAX
	function creafrompers($status=null, $id_pers=null){
		if($status=='insert' && !empty($id_pers)){
			$codigo    = $this->input->post('codigo');
			$dbid_pers = $this->db->escape($id_pers);

			$query = $this->db->query("SELECT nacional,cedula,codigo,nombre,apellido,TRIM(direc1) AS direc1,TRIM(direc2) AS direc2, telefono FROM pers WHERE id=".$dbid_pers);
			if($query->num_rows()>0){
				$row = $query->row();

				if(empty($codigo)){
					$codigo='E'.substr(trim($row->codigo),-4);
				}
				$cedula = trim($row->nacional).trim($row->cedula);
				$mSQL   = 'SELECT nombre FROM scli WHERE rifci='.$this->db->escape($cedula);
				$nomgua = $this->datasis->dameval($mSQL);
				if(!empty($nomgua)){
					echo 'Al parecer ya existen un cliente creado con el mismo documento de identidad';
					return ;
				}

				if(empty($row->direc1)){
					echo 'El trabajador debe tener una direccion registrada';
					return ;
				}

				$grupo = $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "%EMPLEADO%" OR gr_desc like "%TRABAJADOR%" OR gr_desc like "%PERSONAL%"');
				if(empty($grupo)){
					echo 'No existe un grupo de cliente para empleados, debe crearlo primero';
					return ;
				}

				if(empty($row->telefono)){
					echo 'El trabajador debe tener un telf. registrado.';
					return ;
				}

				if(empty($cedula)){
					echo 'El trabajador debe tener una cedula registrada.';
					return ;
				}

				$nombre = trim($row->nombre).' '.trim($row->apellido);
				$_POST = array (
					'cliente'    => $codigo,
					'rifci'      => $cedula,
					'nombre'     => $nombre,
					'nomfis'     => $nombre,
					'contacto'   => '',
					'tipo'       => '1',
					'mmargen'    => '',
					'tiva'       => 'N',
					'zona'       => $this->datasis->traevalor('ZONAXDEFECTO'),
					'grupo'      => $grupo,
					'socio'      => '',
					'dire11'     => $row->direc1,
					'dire12'     => $row->direc2,
					'ciudad1'    => $this->datasis->traevalor('CIUDAD'),
					'dire21'     => '',
					'dire22'     => '',
					'ciudad2'    => '',
					'telefono'   => $row->telefono,
					'url'        => '',
					'telefon2'   => '',
					'fb'         => '',
					'pin'        => '',
					'email'      => '',
					'twitter'    => '',
					'repre'      => '',
					'cirepre'    => '',
					'vendedor'   => '',
					'porvend'    => '',
					'cobrador'   => '',
					'porcobr'    => '',
					'cuenta'     => $this->datasis->dameval('SELECT cuenta FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"'),
					'mensaje'    => '',
					'observa'    => '',
					'tarifa'     => '',
					'tactividad' => '',
					'tminimo'    => '',
					'upago'      => '',
					'tarimonto'  => ''
				);

				$this->genesal=false;

				ob_start();
					$this->dataedit();
					$rt = ob_get_contents();
				@ob_end_clean();
				$id=0;
				$getdata=json_decode($rt,true);
				if(is_array($getdata)){
					if($getdata['status']=='A'){
						echo '';
					}else{
						echo $getdata['mensaje'];
					}
				}else{
					echo 'No se pudo incluir el trabajador';
				}
			}else{
				echo 'Registro no encontrado';
			}
		}
	}


	// Revisa si existe el codigo
	function scliexiste(){
		$cliente  = rawurldecode($this->input->post('codigo'));
		$dbcliente= $this->db->escape($cliente);
		$existe   = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scli WHERE cliente=${dbcliente}"));
		$devo     = 'N ';
		if($existe > 0){
			$devo  ='S';
			$devo .= $this->datasis->dameval("SELECT nombre FROM scli WHERE cliente=${dbcliente}");
		}
		echo $devo;
	}

	function chtarifa($id){
		$dbid = $this->db->escape($id);
		$cana = intval($this->datasis->dameval("SELECT COUNT(*) FROM tarifa WHERE id=${dbid}"));
		if($cana>0){
			return true;
		}else{
			$this->validation->set_message('chtarifa','El campo %s debe contener una tarifa v&aacute;lida.');
			return false;
		}
	}

	function chsucu($sucu){
		$obliga=trim($this->datasis->traevalor('SCLIOBLIGASUCU','Colocar S para que la sucursal sea obligatorio al registrar clientes'));
		if($obliga=='S' && empty($sucu)){
			$this->validation->set_message('chsucu', 'El campo %s es obligatorio');
			return false;
		}
		return true;
	}

	function chtolera($monto){
		$paxt = $this->datasis->sidapuede('SCLIOTR', 'SCLIMAXTOLE()');
		if($paxt){
			$maxtole=floatval($this->input->post('maxtole'));
		}else{
			$maxtole=floatval($this->datasis->dameval('SELECT maxtole FROM scli WHERE id='.$this->rapyd->uri->get_edited_id()));
		}

		if($monto>$maxtole){
			$this->validation->set_message('chtolera', 'La tolerancia no puede ser mayor que el margen m&aacute;ximo pautado '.$maxtole);
			return false;
		}
		return true;
	}


	function chdfiscal($tiva){
		$nomfis=$this->input->post('nomfis');
		$riffis=$this->input->post('riffis');
		if($tiva=='C' || $tiva=='E' || $tiva=='R')
			if(empty($nomfis)){
				$this->validation->set_message('chdfiscal', "Debe introducir el nombre fiscal cuando el cliente es contribuyente");
				return false;
			}
		return true;
	}

	function _pre_credi_update($do){
		$cliente   = $do->get('cliente');
		$limite    = $do->get('limite');
		$limited   = $do->get('limited');
		$dias      = $do->get('formap');
		$limdol    = $do->get('limdol');
		$this->credi_motivo=$this->input->post('motivo');
		$tasadol = $this->datasis->tasafecha('','oficial');

		if ( $limdol == 'S'){
			$limite = $limited*$tasadol;
		}

		if(empty($limite) || empty($dias)){
			$do->set('tolera' ,'0');
			$do->set('maxtole','0');
			$do->set('limite' ,'0');
			$do->set('formap' ,'0');
			//$do->set('credito','N');
			$do->error_message_ar['pre_upd']='Error limite ('.$limite.') o dias ('.$dias.') '.$limdol.' '.$limited;
			return false;
		}
		$do->rm_get('motivo');
		$dbcliente = $this->db->escape($cliente);

		// Cambia segun el $
		if ( $limdol == 'S' && $tasadol > 0 ){
			$do->set('limite',$limited*$tasadol);
		} else {
			$do->set('limited',round($limite/$tasadol,2));
		}

		$sel=array('limite','credito','tolera','maxtole','formap','diastole');
		$this->db->select($sel);
		$this->db->from('scli AS a');
		$this->db->where('cliente',$cliente);
		$query = $this->db->get();
		$row = $query->row();

		$this->limitsant   = $row->limite;
		$this->creditosant = $row->credito;
		$this->tolerasant  = $row->tolera;
		$this->maxtolesant = $row->maxtole;
		$this->formapsant  = $row->formap;
		$this->diastolesant= $row->diastole;
		return true;
	}

	function _pos_credi_update($do){
		$codigo  = $do->get('cliente');
		$limite  = $do->get('limite');
		$limited = $do->get('limited');
		$tolera  = $do->get('tolera');
		$formap  = $do->get('formap');
		$maxtol  = $do->get('maxtole');
		$diastole= $do->get('diastole');
		$limdol  = $do->get('limdol');
		$tasadol = $this->datasis->dameval('SELECT referencia FROM monecam WHERE moneda="USD" ORDER BY fecha DESC limit 1');

		// Cambia segun el $
		if ( $limdol == 'S' && $tasadol > 0 ){
			// Cambia en scli
			$this->db->where('cliente',$codigo);
			$this->db->update('scli',array('limite'=>$limite,'limited'=>$limited));
		}

		$data = array(
			'cliente'    => $codigo,
			'credito'    => $do->get('credito'),
			'creditoant' => $this->creditosant,
			'limite'     => $limite,
			'limiteant'  => $this->limitsant,
			'tolera'     => $do->get('tolera'),
			'toleraant'  => $this->tolerasant,
			'motivo'     => $this->credi_motivo,
			'formap'     => $do->get('formap'),
			'formapsant' => $this->formapsant,
			'maxtol'     => $do->get('maxtole'),
			'maxtolant'  => $this->maxtolesant,
			'diastole'   => $do->get('diastole'),
			'diastoleant'=> $this->maxtolesant,
			'tasadol'    => $tasadol,
			'estampa'    => date('Y-m-d H:i:s'),
			'usuario'    => $this->secu->usuario()
		);

		$this->db->insert('sclibitalimit', $data);
		logusu('scli',"Cliente ${codigo} MODIFICADO, Credito: ".$do->get('credito').", Limite: ".$this->limitsant.'-->'.$limite.", Tolerancia: ${tolera}%/${maxtol}%, Dias: ${formap}, Dias Tolerancia: ${diastole}");
		return true;
	}

	function _pre_credi_insert($do){ return false; }
	function _pre_credi_delete($do){ return false; }

	function _pre_del($do) {
		$codigo=$this->db->escape($do->get('cliente'));
		$check =  intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE cod_cli=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM smov WHERE cod_cli=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM snot WHERE cod_cli=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM snte WHERE cod_cli=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM otin WHERE cod_cli=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM pfac WHERE cod_cli=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM pers WHERE enlace=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM bmov WHERE clipro='C' AND codcp=${codigo}"));

		if($check > 0){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='Cliente con Movimiento no puede ser Borrado';
			return False;
		}
		return True;
	}

	function _pre_udp($do){
		$cliente   = $do->get('cliente');
		$dbcliente = $this->db->escape($cliente);
		$rowval    = $this->datasis->damerow("SELECT nomfis, rifci,limite, nombre FROM scli WHERE cliente=${dbcliente}");
		$arifci    = trim($rowval['rifci']);
		$anomfis   = trim($rowval['nomfis']);
		$estricto  = $this->datasis->traevalor('SCLIESTRICTO','No permite cambios mayores en los clientes (S/n)');

		if(empty($anomfis)){
			$anomfis   = trim($rowval['nombre']);
		}

		$rifci     = $do->get('rifci');
		$nomfis    = trim($do->get('nomfis'));
		$nomfis = $do->get('nomfis');
		if(empty($nomfis)){
			$nomfis = trim($do->get('nombre'));
			$do->set('nomfis',$nomfis);
		}

		$limite    = floatval($do->get('limite'));

		$percent1=$percent2=0;
		if(empty($rifci) || empty($arifci)){
			$char1 = similar_text($rifci , $arifci , $percent1);
		}else{
			$percent1=100;
		}
		if(empty($nomfis) || empty($anomfis)){
			$char2 = similar_text($nomfis, $anomfis, $percent2);
		} else {
			$percent2=100;
		}

		$cana=$do->count_rel('sclisucu');
		for($i=0;$i<$cana;$i++){
			$itnombre = $do->get_rel('sclisucu','nombre',$i);
			if(empty($itnombre)){
				$do->rel_rm('sclisucu',$i);
			}
		}

		if($cliente!='REIVA' && $cliente!='RETEN'){
			if($estricto!='N'){
				if($percent1+$percent2 <= 120){
					$do->error_message_ar['pre_upd']='Los cambios en el cliente son muy significativos para permitirlos.';
					logusu('scli',"Intento cambiar los datos de cliente ${rifci} => ${arifci} y ${nomfis} => ${anomfis}, Limite: ${limite}");
					return false;
				}
			}
		}

		$do->set('riffis',trim($do->get('rifci')));

		$this->limitsant = $rowval['limite'];

		$do->set('modifi',date('Y-m-d H:i:s'));

		if(!isset($_POST['aplicacion'])) $do->set('aplicacion', '');
		if(!isset($_POST['area'      ])) $do->set('area',       '');

	}

	//******************************************************************
	//
	function _pre_ins($do){
		$do->set('riffis',trim($do->get('rifci')));
		$nomfis = $do->get('nomfis');
		if(empty($nomfis)){
			$do->set('nomfis',trim($do->get('nombre')));
		}

		$cana = $do->count_rel('sclisucu');
		for($i=0;$i<$cana;$i++){
			$itnombre = $do->get_rel('sclisucu','nombre',$i);
			if(empty($itnombre)){
				$do->rel_rm('sclisucu',$i);
			}
		}

		$cliente = $do->get('cliente');
		// Asigna Codigo
		if(empty($cliente)){
			$i=0;
			$encon = false;
			do{
				$codcli   = $this->datasis->numatri();
				$dbcodcli = $this->db->escape($codcli );
				$mSQL     = "SELECT COUNT(*) AS cana FROM scli WHERE cliente=${dbcodcli}";
				$cana     = intval($this->datasis->dameval($mSQL));
				if($cana==0){
					$do->set('cliente',$codcli);
					$encon = true;
					break;
				}
				$i++;
			} while ($i<100);
			if(!$encon){
				$do->error_message_ar['pre_ins']='Debe colocar un c&oacute;digo de cliente';
				return false;
			}
		}
		$do->set('registrado',date('Y-m-d'));

		if(!isset($_POST['aplicacion'])) $do->set('aplicacion', '');
		if(!isset($_POST['area'      ])) $do->set('area',       '');

		return true;
	}

	//******************************************************************
	//
	function _post_insert($do){
		$codigo  =$do->get('cliente');
		$limite  =floatval($do->get('limite'));
		$nombre  =trim($do->get('nombre'));
		$nomfis  =trim($do->get('nomfis'));
		$rifci   =trim($do->get('rifci'));
		$fpago   =trim($do->get('fpago'));
		$tipo    =$do->get('tipo');
		$formap  =intval($do->get('formap'));
		$cirepre =trim($do->get('cirepre'));
		$cansucu =$do->count_rel('sclisucu');
		$vendedor=trim($do->get('vendedor'));
		$cobrador=trim($do->get('cobrador'));
		logusu('scli',"Cliente ${codigo} CREADO, Limite: ${limite}, Dias C.: ${formap}, Nombre: ${nombre}, Razon social: ${nomfis}, RIF/CI: ${rifci}, F.Pago: ${fpago}, Tipo: ${tipo}, R.Legal: ${cirepre}, Sucursales: ${cansucu}, Vend: ${vendedor}, Cobrador: ${cobrador}");

	}

	//******************************************************************
	function _post_update($do){
		$codigo  =$do->get('cliente');
		$limite  =$do->get('limite');
		$nombre  =trim($do->get('nombre'));
		$nomfis  =trim($do->get('nomfis'));
		$rifci   =trim($do->get('rifci'));
		$fpago   =trim($do->get('fpago'));
		$dire11  =trim($do->get('dire11'));
		$tipo    =$do->get('tipo');
		$formap  =intval($do->get('formap'));
		$cirepre =trim($do->get('cirepre'));
		$cansucu =$do->count_rel('sclisucu');
		$vendedor=trim($do->get('vendedor'));
		$cobrador=trim($do->get('cobrador'));

		logusu('scli',"Cliente ${codigo} MODIFICADO, Limite: ".$this->limitsant.'-->'.$limite.", Dias C.: ${formap}, Nombre: ${nombre}, Razon social: ${nomfis}, RIF/CI: ${rifci}, F.Pago: ${fpago}, Direc1: ${dire11}, Tipo: ${tipo}, R.Legal: ${cirepre}, Sucursales: ${cansucu}, Vend: ${vendedor}, Cobrador: ${cobrador}");
	}

	function _post_delete($do){
		$codigo  =$do->get('cliente');
		$limite  =$do->get('limite');
		$nombre  =trim($do->get('nombre'));
		$nomfis  =trim($do->get('nomfis'));
		$rifci   =trim($do->get('rifci'));
		$fpago   =trim($do->get('fpago'));
		$tipo    =$do->get('tipo');
		$formap  =intval($do->get('formap'));
		$cirepre =trim($do->get('cirepre'));
		$cansucu =$do->count_rel('sclisucu');
		$vendedor=trim($do->get('vendedor'));
		$cobrador=trim($do->get('cobrador'));

		logusu('scli',"Cliente ${codigo} ELIMINADO, Limite: ${limite}, Dias C.: ${formap}, Nombre: ${nombre}, Razon social: ${nomfis}, RIF/CI: ${rifci}, F.Pago: ${fpago}, Tipo: ${tipo}, R.Legal: ${cirepre}, Sucursales: ${cansucu}, Vend: ${vendedor}, Cobrador: ${cobrador}");
	}

	function chtelefono($telf){
		$telf = trim($telf);
		$telf = preg_replace('/[^0-9]/','', $telf);
		if(strlen($telf)<6){
			$this->validation->set_message('chtelefono',"El telf. ${telf} no parece valido");
			return false;
		}else {
			return true;
		}
	}

	function chitcuenta($val,$i){
		$itbanco = $this->input->post('banco_'.$i);
		if(empty($itbanco)){
			return true;
		}else{
			$this->validation->set_message('chitcuenta','Debe colocar una cuenta bancaria');
			if(empty($val)){
				return false;
			}
		}
		return true;
	}

	function chexiste($codigo){
		$codigo  =$this->input->post('cliente');
		$dbcodigo=$this->db->escape($codigo);
		$check=$this->datasis->dameval("SELECT COUNT(*) AS cana FROM scli WHERE cliente=${dbcodigo}");
		if($check > 0){
			$mSQL_1=$this->db->query("SELECT nombre, rifci FROM scli WHERE cliente=${dbcodigo}");
			$row = $mSQL_1->row();
			$nombre =$row->nombre;
			$rifci  =$row->rifci;
			$this->validation->set_message('chexiste',"El codigo ${codigo} ya existe para el cliente ${nombre} ${rifci}");
			return false;
		}else {
			return true;
		}
	}

	function autocomplete($campo,$cod=false){
		if($cod!==false){
			$cod=$this->db->escape_like_str($cod);
			$data['cliente']="SELECT cliente AS c1 ,nombre AS c2 FROM scli WHERE cliente LIKE '$cod%' ORDER BY cliente LIMIT 10";
			if(isset($data[$campo])){
				$query=$this->db->query($data[$campo]);
				if($query->num_rows() > 0){
					foreach($query->result() AS $row){
						echo $row->c1.'|'.$row->c2."\n";
					}
				}
			}
		}
	}

	//******************************************************************
	// Busca clientes vinculados
	function buscavincu(){
		$comodin = $this->datasis->traevalor('COMODIN');
		$codigo  = $this->input->post('codigo');
		$mid     = $this->input->post('q');
		$tasap = $this->datasis->tasafecha();

		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid = str_replace($comodin,'%',$mid);
		}

		$qmid    = $this->db->escape($mid);
		$qdb     = $this->db->escape('%'.$mid.'%');
		$wactivo = 'AND a.tipo<>0';

		$sale = '[]';
		if($mid !== false){
			$retArray = $retorno = array();
			$sel ='a.id, TRIM(a.nombre) AS nombre, TRIM(a.rifci) AS rifci, a.cliente, a.tipo, b.entidad estado';
		
			$mSQL="
			SELECT ${sel} 
			FROM scli a
			LEFT JOIN estado b ON a.estado=b.codigo
			WHERE (a.cliente LIKE ${qdb} OR a.rifci LIKE ${qdb} OR a.nombre LIKE ${qdb}) ${wactivo} 
			AND (a.cmatriz <> '${codigo}' OR cmatriz IS NULL )
			ORDER BY a.nombre LIMIT 20";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['cliente'];
					$retArray['label']   = $row['rifci'].' '.$this->datasis->en_utf8(trim($row['nombre'])).' Edo.'.$this->datasis->en_utf8($row['estado']);
					$retArray['rifci']   = $row['rifci'];
					$retArray['nombre']  = $this->datasis->en_utf8($row['nombre']);
					$retArray['cliente'] = $row['cliente'];
					$retArray['estado']  = $this->datasis->en_utf8($row['estado']);
					$retArray['id']      = $row['id'];
					array_push($retorno, $retArray);
				}
			}
			if(count($retorno)>0)
				$sale = json_encode($retorno);
		}
		echo $sale;
		return true;
	}

	//******************************************************************
	// Consulta
	function consulta(){
		$this->load->helper('openflash');
		$this->rapyd->load('datagrid');
		$fields = $this->db->field_data('scli');
		$url_pk = $this->uri->segment_array();
		$coun=0; $pk=array();
		foreach ($fields as $field){
			if($field->primary_key==1){
				$coun++;
				$pk[]=$field->name;
			}
		}
		$values=array_slice($url_pk,-$coun);
		$claves=array_combine (array_reverse($pk) ,$values );

		$mCodigo = $this->datasis->dameval("SELECT cliente FROM scli WHERE id=".$claves['id']."");

		$grid = new DataGrid('Ventas por Mes');
		$grid->db->_protect_identifiers=false;
		$grid->db->select( array('a.tipo_doc','a.fecha', 'a.numero', 'a.monto', 'a.abonos', 'a.monto-a.abonos saldo' ) );
		$grid->db->from('smov a');
		$grid->db->where('a.cod_cli', $mCodigo );
		$grid->db->where('a.monto <> a.abonos');
		$grid->db->where('a.tipo_doc IN ("FC","ND","GI") ' );
		$grid->db->orderby('a.fecha');

		$grid->column('Fecha',  'fecha' );
		$grid->column('Tipo',   "tipo_doc", 'align="CENTER"');
		$grid->column('Numero', "numero",   'align="LEFT"');
		$grid->column('Monto',  "<nformat><#monto#></nformat>",  'align="RIGHT"');
		$grid->column('Abonos', "<nformat><#abonos#></nformat>", 'align="RIGHT"');
		$grid->column('Saldo',  "<nformat><#saldo#></nformat>",  'align="RIGHT"');
		$grid->build();

		$nombre = $this->datasis->dameval("SELECT nombre FROM scli WHERE id=".$claves['id']." ");

		$data['content'] = $grid->output;
		$data["head"]     = script("plugins/jquery.numeric.pack.js").script("plugins/jquery.floatnumber.js").$this->rapyd->get_head();
		$data['title']    = '<h1>Consulta de Clientes</h1>';
		$data["subtitle"] = "
			<div align='center' style='border: 2px outset #EFEFEF;background: #EFEFEF;font-size:18px'>
				<a href='javascript:javascript:history.go(-1)'>(".$mCodigo.") ".$nombre."</a>
			</div>";
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Agregar un memo
	function sclimemo(){
		$mid     = intval($_REQUEST['mid']);
		$mensaje = urldecode($_REQUEST['mensaje']);
		if($mid>0){
			$this->db->query("UPDATE scli SET observa=? WHERE id=${mid}",array($mensaje));
			echo 'Observaciones Guardadas';
		}
	}


	//******************************************************************
	// Vista resumen de cliente
	function vistacliente($id){
		$id  = intval($id);
		setlocale(LC_TIME, 'es_ES.UTF-8'); // Para Linux
		if($id <= 0){ 
			echo '<h1>Cliente no encontrado, id='.$id.'</h1>';
			return false;
		}
		$tasap = $this->datasis->tasafecha();

		$mSQL = "
			SELECT a.*, COALESCE(b.descvol,0) descvol  
			FROM scli a
			LEFT JOIN scliseg b ON a.segme = b.segmento 
			WHERE a.id=${id}";

		$scli      = $this->datasis->damereg($mSQL);
		$cod_cli   = $scli['cliente'];
		$dbcod_cli = $this->db->escape($scli['cliente']);

		$limited   = $scli['limited'];
		$limite    = $scli['limite'];
		if($limited == 0) 
			$limited = round($scli['limite']/$tasap,2);
		else
			$limite = round($scli['limited']*$tasap,2);
		

		$tablacli = '
			<div class="client-card">
				<div class="client-card__info">
					<div class="client-card__header" style="background-color: #f9f9f9; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
						<table style="width:100%; border-collapse: collapse;" >
							<tr>
								<td colspan="2" style="text-align:center;color:#0855D0;font-size:16pt;"><b>'.$scli['nombre'].'</b></td>
							<tr></tr>
								<td style="font-size:10pt;margin-top=0;">'.$scli['dire11'].'</td>
								<td style="width:120pt;">
									<table width="100%">
										<tr>
											<td>RIF: <b>'.$scli['rifci'].'</b></td>
										<tr></tr>
											<td></b>Codigo: <b>'.$scli['cliente'].'</b></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
		';

		// Condiciones comerciales
		$tablacli .= '
						<table style="width:100%; border-collapse: collapse;" >
							<caption style="background:#0F2A40;color:white;"><b>Condiciones comerciales</b></caption>
							<tbody>
							<tr style="border:1pt solid;">
								<td>Condici&oacute;n:</td>
								<td style="border-right:1pt solid;"><b>'.(($scli['tipo']=='1') ? 'ACTIVO' : 'INACTIVO').'</b></td>
								<td>Cr&eacute;dito:</td>
								<td style="border-right:1pt solid;"><b>'.$scli['formap'].'</b> dias</td>
								<td>Segmento:</td>
								<td style="border-right:1pt solid;">'.$scli['descvol'].'%</td>
								<td style="border-right:1pt solid;background:#DEDE0C;">P.Pago dias:</td>
								<td style="border-right:1pt solid;background:#DEDE0C;text-align:right;">'.intval($scli['diasppago1']).'</td>
								<td style="border-right:1pt solid;background:#DEDE0C;text-align:right;">'.intval($scli['diasppago2']).'</td>
								<td style="border-right:1pt solid;background:#DEDE0C;text-align:right;">'.intval($scli['diasppago3']).'</td>
								<td style="border-right:1pt solid;background:#DEDE0C;text-align:right;">'.intval($scli['diasppago4']).'</td>
								<td>L&iacute;mite/Cred Bs.:</td>
								<td style="text-align: right;"><b>'.nformat($limite).'</b></td>
							</tr><tr style="border:1pt solid;">
								<td>Contribuyente </td>
								<td style="border-right:1pt solid;">'.(($scli['tiva'] == 'E') ? 'ESPECIAL' : (($scli['tiva'] == 'C') ? 'ORDINARIO' : 'NO CONTRIBUYENTE')).'</td>
								<td>Consorcio:</td>
								<td style="border-right:1pt solid;">'.$scli['cmatriz'].'</td>
								<td>Monto factura:</td>
								<td style="border-right:1pt solid;">'.intval($scli['mfactura']).' dias</td>
								<td style="border-right:1pt solid;background:#DEDE0C;">P.Pago:</td>
								<td style="border-right:1pt solid;background:#DEDE0C;text-align:right;">'.floatval($scli['porppago1']).'%</td>
								<td style="border-right:1pt solid;background:#DEDE0C;text-align:right;">'.floatval($scli['porppago2']).'%</td>
								<td style="border-right:1pt solid;background:#DEDE0C;text-align:right;">'.floatval($scli['porppago3']).'%</td>
								<td style="border-right:1pt solid;background:#DEDE0C;text-align:right;">'.floatval($scli['porppago4']).'%</td>
								<td>L&iacute;mite/Cred USD:</td>
								<td style="text-align: right;color:green;"><b>'.nformat($limited).'</b></td>
							</tr>
						</tbody>
					</table>
		';

		$mSQL = "
			SELECT AVG(dias-diasv) retraso
			FROM (
				SELECT c.tipo_doc, c.numero, c.fecha, 
					ROUND(c.impuesto*0.75,2) rete, c.monto-c.abonos saldo, #b.tipo_doc, b.numero, 
					MAX(b.fecha) ufecha, 
					DATEDIFF(max(b.fecha),c.fecha) dias, 
					DATEDIFF(c.vence,c.fecha) diasv  
				FROM itccli a
				JOIN   smov b ON a.tipoccli = b.tipo_doc AND a.numccli = b.numero  
				JOIN   smov c ON a.tipo_doc = c.tipo_doc AND a.numero  = c.numero
				WHERE a.cod_cli = ".$dbcod_cli." AND 
						c.fecha >= ADDDATE(CURDATE(), INTERVAL -180 DAY) AND 
						c.monto - c.abonos <= ROUND(c.impuesto*0.75,2)  
				GROUP BY c.tipo_doc, c.numero
				HAVING dias > 0  
			) aa
		";
		$retraso = $this->datasis->dameval($mSQL);

		$mSQL = "
			SELECT 
					'EFECTOS' tipo_doc, min(a.fecha) fecha, min(a.vence) vence, 
					ROUND(a.monto*(IF(a.tipo_doc IN ('FC','ND','GI'),1,-1))/dolarcambio,2) monto, 
					sum(ROUND((a.monto-a.abonos-round(a.impuesto*if(b.tiva='E',0.75,0),2))/dolarcambio,2)) saldo,
					SUM(ROUND((a.monto-a.abonos-round(a.impuesto*if(b.tiva='E',0.75,0),2))/dolarcambio,2)*(CURDATE()>a.vence)) vencido,
					sum(round(a.impuesto*if(b.tiva='E',0.75,0),2)) reten,
					COUNT(*) documen
			FROM smov a
			JOIN scli b ON a.cod_cli = b.cliente
			WHERE a.cod_cli=".$dbcod_cli."
			AND a.monto<>a.abonos AND a.tipo_doc IN ('FC','ND')
			UNION ALL
			SELECT 
					'CREDITOS' tipo_doc, min(a.fecha) mfecha, min(a.vence) vence, 
					COALESCE(a.monto*(IF(a.tipo_doc IN ('FC','ND','GI'),1,-1)),0) monto, 
					sum(ROUND((a.monto-a.abonos-round(a.impuesto*if(b.tiva='E',0.75,0),2))/dolarcambio,2)) saldo,
					0.00 vencido,
					0.00 reten,
					COUNT(*) documen
			FROM smov a
			JOIN scli b ON a.cod_cli = b.cliente
			WHERE a.cod_cli=".$dbcod_cli."
			      AND a.monto<>a.abonos AND a.tipo_doc IN ('AN','NC')
		";

		$deu = $this->datasis->dameareg($mSQL);
		$tsaldo  = 0;
		$tvence  = 0;
		$taldia  = 0;
		$reten   = 0;
		$docum   = 0;
		foreach($deu AS $ua){
			$tsaldo += $ua['saldo'];
			$tvence += $ua['vencido'];
			$taldia += $ua['saldo']-$ua['vencido'];
			$reten  += $ua['reten'];
		}
		$tablacli .= '
					<table style="width:100%; border-collapse: collapse;" border="1">
					<tr>
						<td>
					
						<table style="width:100%; border-collapse: collapse;" border="1">
							<caption style="background:#0F2A40;color:white;"><b>Situacion Actual</b></caption>
							<thead style="background:#E5E5E5;">
								<tr>
									<th>Tipo</th>
									<th>Doc</th>
									<th>Fecha</th>
									<th>Vence</th>
									<th>Monto Total</th>
									<th>Vencido</th>
									<th>% Vencido</th>
									<th>Retenciones</th>
								</tr>
							</thead>
							<tbody>
		';

		foreach($deu AS $ua){
			if($ua['documen']==0) continue;
			if ($ua['saldo'] != 0) {
				$porcentaje = nformat($ua['vencido'] * 100 / $ua['saldo'], 2);
			} else {
				$porcentaje = '0'; 
			}
			
			$tablacli .= '<tr style="text-align:right;">';
			$tablacli .= '<td style="text-align:center;">'.$ua['tipo_doc'].'</td>';
			$tablacli .= '<td style="text-align:center;">'.nformat($ua['documen'],0).'</td>';
			$tablacli .= '<td style="text-align:center;">'.$ua['fecha'].'</td>';
			$tablacli .= '<td style="text-align:center;">'.$ua['vence'].'</td>';
			$tablacli .= '<td>'.nformat($ua['saldo'],2).'</td>';
			$tablacli .= '<td>'.nformat($ua['vencido'],2).'</td>';
			$tablacli .= '<td>'.$porcentaje.'</td>';
			$tablacli .= '<td>'.nformat($ua['reten'],2).'</td>';
			$tablacli .= '</tr>';
		}

		$grafico  = $this->svggraf->genesvg('TORTADISP',['disponible'=>$limited-$tsaldo, 'comprometido'=>$tsaldo]);
		$tablacli .= '
						</tbody>
						<tfoot>
							<tr style="text-align:right;background:#E5E5E5;font-weight:bold;">
								<td colspan="4" style="text-align:left;">Dias de retraso promedio ultimos 6 meses: '.nformat($retraso,2).'</td>
								<td>'.nformat($tsaldo,2).'</td>
								<td>'.nformat($tvence,2).'</td>
								<td>&nbsp;</td>
								<td>'.nformat($reten,2).'</td>
							</tr>
						</tfoot>
					</table>
				</td><td align="center">
					'.$grafico.'				
				</td>
			</tr>
			</table>
		';

		// Promedio de ventas ultimos 3 meses
		$mSQL = "
				SELECT  MONTH(a.fecha) mes, 
				DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH),'%Y-%m-01') desde,
				DATEDIFF(CURDATE(),DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH),'%Y-%m-01')) dias,
				SUM(a.totalsd*if(a.tipo_doc='F',1,0))     totalf,
				SUM(a.totalsd*if(a.tipo_doc='F',0,-1))    totald,
				SUM(a.totalcana*if(a.tipo_doc='F',1,0))  tcanaf,
				SUM(a.totalcana*if(a.tipo_doc='F',0,-1)) tcanad,
				COUNT(*)   documen,
				MIN(fecha) minfecha,
				MAX(fecha) maxfecha,
				b.nombre nombremes
				FROM sfac a
				JOIN meses b ON MONTH(a.fecha)=b.mes
				WHERE a.fecha >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH),'%Y-%m-01') AND 
					a.cod_cli=".$dbcod_cli." AND 
					a.tipo_doc <> 'X'
				GROUP BY a.cod_cli, MONTH(fecha)
		";

		$ult = $this->datasis->dameareg($mSQL);
		$tcanaf = 0;
		$tcanad = 0;
		$totalf = 0;
		$totald = 0;
		$docum  = 0;
		$tdias  = 0;
		foreach($ult AS $ua){
			$tcanaf += $ua['tcanaf'];
			$tcanad += $ua['tcanad'];
			$totalf += $ua['totalf'];
			$totald += $ua['totald'];
			$tdias   = $ua['dias'];
			$docum  += $ua['documen'];
		}

		$tablacli .= '
						<table style="width:100%; border-collapse: collapse;" border="1">
							<caption style="background:#0F2A40;color:white;"><b>Movimientos en los &uacute;ltimos meses</b></caption>
							<thead style="background:#E5E5E5;">
								<tr>
									<th>Mes</th>
									<th>Doc</th>
									<th>Unid/Vend</th>
									<th>Unid/Dev</th>
									<th>Total U</th>
									<th>Venta USD</th>
									<th>Devo.</th>
									<th>Total V</th>
								</tr>
							</thead>
							<tbody>
		';
		foreach($ult AS $ua){
			$tablacli .= '<tr style="text-align:right;">';
			$tablacli .= '<td>'.$ua['nombremes'].'</td>';
			$tablacli .= '<td>'.nformat($ua['documen'],0).'</td>';
			$tablacli .= '<td>'.nformat($ua['tcanaf'],0).'</td>';
			$tablacli .= '<td>'.nformat($ua['tcanad'],0).'</td>';
			$tablacli .= '<td>'.nformat($ua['tcanaf']-$ua['tcanad'],0).'</td>';
			$tablacli .= '<td>'.nformat($ua['totalf'],2).'</td>';
			$tablacli .= '<td>'.nformat($ua['totald'],2).'</td>';
			$tablacli .= '<td>'.nformat($ua['totalf']+$ua['totald'],2).'</td>';
			$tablacli .= '</tr>';
		}

		$tablacli .= '
						</tbody>
						<tfoot>
							<tr style="text-align:right;background:#E5E5E5;font-weight:bold;">
								<td>&nbsp;</td>
								<td>'.nformat($docum,0).'</td>
								<td>'.nformat($tcanaf,0).'</td>
								<td>'.nformat($tcanad,0).'</td>
								<td>'.nformat($tcanaf+$tcanad,0).'</td>
								<td>'.nformat($totalf,2).'</td>
								<td>'.nformat($totald,2).'</td>
								<td>'.nformat($totalf+$totald,2).'</td>
							</tr>
						</tfoot>
		';

							
		$tablacli .= '
					</table>
		';

		$tablacli .= '
				</div>
					<div id="barChart"  style="width:100%;height:200pt;"><svg></svg></div>
					
			</div>
		</div>
		';

	
		$scliseg    = $this->datasis->dameval("SELECT descrip FROM scliseg a WHERE segmento='".$scli['segmento']."'");
		if($scliseg == '') $scliseg = 'Segmento unico';
		$mSQL = "
		SELECT SUM(a.monto-a.abonos) AS saldo 
		FROM smov AS a 
		LEFT JOIN sfac b ON a.transac=b.transac 
		WHERE a.tipo_doc NOT IN ('NC','AB','AN') AND 
		      DATE_ADD(a.vence, INTERVAL 2 DAY) <= CURDATE() AND 
		      a.monto>a.abonos AND 
		      IF(b.transac IS NULL, 1, if(coalesce(b.entregado,ADDDATE(a.fecha, INTERVAL -2 DAY)) >= b.fecha,1,0 )) AND 
		      a.cod_cli=${dbcod_cli}
		";

		if(empty($scli)) echo '<h1>Cliente sin informacion.</h1>';

		$salida  = '<link rel="stylesheet" href="'.site_url('assets/css/fontawesome-free-6.1.2-web/css/all.min.css').'">';

		$salida  .= $tablacli;

		$salida .= '
			<style>
			body {
				background-color: #F4F4F4;
				display: flex;
				justify-content: center;
				align-items: center;
				min-height: 100vh;
			}
			.client-card {
				background-color: #FFFFFF;
				width: 95%;
				padding: 10px;
				border-radius: 15px;
				box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
				display: flex;
				flex-direction: column;
				margin-bottom: 10px;
			}

			.client-card__info {
				width: 100%;
			}

			.client-card__header {
				border-bottom: 2px solid #E0E0E0;
				margin-bottom: 10px;
			}
			.header__grafic{
				width: 100%;
				display: flex;
				flex-direction: column;
				gap: 2rem;
			}
			.grafic__sup{
				width: 100%;
				display: flex;
				flex-direction: row;
			}
			</style>
		';

			$mSQL = "
			SELECT
				a.mes, 
				MID(a.nombre,1,3) AS nombre_mes,
				COALESCE(ROUND(SUM(b.tota)/(SELECT mc.oficial FROM monecam mc WHERE mc.moneda = 'USD' ORDER BY mc.fecha DESC LIMIT 1), 2), 0) AS totalvd,
				COALESCE(SUM(b.cana), 0) AS total_unidades
			FROM 
				meses a
			LEFT JOIN eventas b ON MONTH(b.fecha) = a.mes 
				AND YEAR(b.fecha) = YEAR(CURDATE()) 
				AND b.cod_cli = ${dbcod_cli}
				AND b.tipo = 'F'
			GROUP BY 
				a.mes, a.nombre
			ORDER BY 
				a.mes
			";

			$query     = $this->db->query($mSQL);
			$results   = $query->result_array();
			$data_json = json_encode($results);

			// Datos para el gráfico de torta
			$total      = $limited;
			$parcial    = $limited-$tsaldo;
			$diferencia = $total - $parcial;

			$data_json_pie = json_encode([
			['label' => 'Limite disponible', 'value' => $parcial],
			['label' => 'Limite compronetido', 'value' => $diferencia]
			]);

			$script = '<script>
			// Datos obtenidos desde la consulta
			var data = JSON.parse(\'' . $data_json . '\');

			// Formatear los datos para el gráfico de barras
			var formattedData = [
			{
				key: "Total Monto $",
				values: data.map(function(d) {
					return { x: d.nombre_mes, y: parseFloat(d.totalvd) };
				})
			},
			{
				key: "Total Unidades",
				values: data.map(function(d) {
					return { x: d.nombre_mes, y: parseFloat(d.total_unidades) };
				})
			}
			];

			// Datos del gráfico de torta
			var data_pie = JSON.parse(\'' . $data_json_pie . '\');

			nv.addGraph(function() {
			// Gráfico de barras
			var barChart = nv.models.multiBarChart()
				.x(function(d) { return d.x; })
				.y(function(d) { return d.y; })
				.margin({ left: 100 })
				.showLegend(true)
				.showYAxis(true)
				.showXAxis(true)
				.color(["#0047AB", "#FFA500"]);

			barChart.xAxis.axisLabel("Mes");
			barChart.yAxis.tickFormat(d3.format(",.2f"));

			d3.select("#barChart svg")
				.datum(formattedData)
				.transition().duration(500)
				.call(barChart);
/*
			// Gráfico de torta
			var pieChart = nv.models.pieChart()
				.x(function(d) { return d.label; })
				.y(function(d) { return d.value; })
				.showLabels(false)
				.color(["#1f77b4", "#ff7f0e"])
				.labelType("percent")
				.donutRatio(0.35)
				.showLegend(false);

			d3.select("#pieChart svg")
				.datum(data_pie)
				.transition().duration(500)
				.call(pieChart);

			nv.utils.windowResize(pieChart.update);
			return [barChart, pieChart];

*/
			nv.utils.windowResize(barChart.update);
			return [barChart];

			});
			</script>';

		$grafico  = $this->svggraf->genesvg('PIE');
		//$salida  .= $grafico;

		//echo $salida;
		$data = array();
		$data['head']    = "\n".script('d3js/d3.min.js')."\n";
		$data['head']   .= script('d3js/nv.d3.min.js')."\n";
		$data['head']   .= style('d3js/nv.d3.min.css')."\n";
		$data['script']  = $script."\n";

		$data['content'] = $salida;
		$this->load->view('view_ventanas_lite', $data);
		
	}


	//******************************************************************
	// Vista resumen de grupo
	function vistagrupo($grupo){
		$grupo  = trim($grupo);
		setlocale(LC_TIME, 'es_ES.UTF-8'); // Para Linux
		if(!isset($grupo)){ 
			echo '<h1>Grupo no encontrado, grupo='.$grupo.'</h1>';
			return false;
		}
		$tasap = $this->datasis->tasafecha();
		$salida=$script=$style='';
		$limitetot=$limitetotd=$total=0;
		$clientes = []; 
		$mSQL = "SELECT * FROM scli a WHERE a.cmatriz=".$this->db->escape($grupo);
		$datagrupo = $this->datasis->damereg("SELECT * FROM sclicm a WHERE a.codigo=".$this->db->escape($grupo));

		$objetogrupo = $this->db->query($mSQL);

		if($objetogrupo->num_rows()>0){
			$salida .= '
			<style>
				:root {
					--background-fondo: #F0F5F9;
					--principal-color: #183f60;
					--principal-color-hover: #113049;
					--menu-color: #2e5588;
					--menu-color-secondary: #2684ff;
					--text-color: white;
					--text-color2: #646d73;
					--fondo-footer: #B3B3B3;
					--resaltador: #f5d45c;
				}

				.grupos-clientes {
					width: 100%;
					max-width: 100%;
					background-color: var(--background-fondo);
					overflow: hidden;
					font-family: Arial, sans-serif;
				}

				.grupos-clientes__titulo {
					text-align: center;
					font-size: 24px;
					margin-bottom: 20px;
					padding: 10px;
					background: var(--principal-color);
					color: var(--text-color);
				}

				.grupos-clientes__table-container {
					overflow-x: auto;
					padding: 10px;
					background: #ffffff;
				}

				.grupos-clientes__table {
					width: 100%;
					border-collapse: collapse;
					text-align: left;
					background-color: white;
					border-radius: 8px;
				}

				.grupos-clientes__thead {
					background-color: var(--principal-color);
					color: var(--text-color);
				}

				.grupos-clientes__header, .grupos-clientes__cell {
					padding: 12px 15px;
					border: 1px solid #ddd;
					font-size: 14px;
				}

				.grupos-clientes__row:nth-child(even) {
					background-color: #f3f3f3;
				}

				.grupos-clientes__row:hover {
					background-color: var(--resaltador);
					color: #000;
					transition: background-color 0.3s ease;
				}

				.grupos-clientes__cell--interactive {
					cursor: pointer;
					color: var(--menu-color-secondary);
					font-weight: bold;
					transition: color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
					position: relative;
				}

				.grupos-clientes__cell--interactive:hover {
					color: var(--principal-color);
					transform: scale(1.05);
					box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
				}

				.grupos-clientes__cell--interactive:after {
					content: "Ver más detalles del cliente";
					position: absolute;
					bottom: 125%;
					left: 50%;
					transform: translateX(-50%);
					background-color: var(--principal-color);
					color: var(--text-color);
					padding: 5px 10px;
					font-size: 12px;
					border-radius: 5px;
					white-space: nowrap;
					box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
					opacity: 0;
					pointer-events: none;
					transition: opacity 0.3s ease, transform 0.2s ease;
				}

				.grupos-clientes__cell--interactive:hover:after {
					opacity: 1;
					transform: translateX(-50%) translateY(-5px);
				}

			</style>

			<style>
				.situacion-actual {
					width: 100%;
					box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
				}

				.situacion-actual__titulo {
					text-align: center;
					font-size: 22px;
					color: var(--principal-color);
					margin-bottom: 15px;
				}

				.situacion-actual__table-container {
					overflow-x: auto;
					margin-bottom: 20px;
				}

				.situacion-actual__table {
					width: 100%;
					border-collapse: collapse;
					background-color: white;
					border-radius: 8px;
					overflow: hidden;
				}

				.situacion-actual__table th,
				.situacion-actual__table td {
					padding: 10px;
					text-align: center;
					border: 1px solid #ddd;
				}

				.situacion-actual__table th {
					background-color: var(--principal-color);
					color: var(--text-color);
					font-weight: bold;
				}

				.situacion-actual__table tr:nth-child(even) {
					background-color: #f3f3f3;
				}

				.situacion-actual__table tr:hover {
					background-color: var(--resaltador);
					color: #000;
					transition: background-color 0.3s ease;
				}

				.situacion-actual__summary {
					font-size: 14px;
					background: var(--menu-color-seconday);
					color: var(--text-color);
					border-radius: 8px;
					text-align: left;
					line-height: 1.8;
				}

				.situacion-actual__footer {
					background-color: var(--principal-color-hover); /* Fondo distintivo */
					color: var(--text-color); /* Texto en blanco */
					font-weight: bold;
					text-align: right;
				}

				.situacion-actual__footer-text {
					text-align: left; /* Alineación para texto descriptivo */
					font-size: 14px;
				}

			</style>
			';

			$salida .= '
				<div class="grupos-clientes">
					<h2 class="grupos-clientes__titulo">GRUPO: ('.$datagrupo['codigo'].') '.$datagrupo['nombre'].'</h2>
					<div class="grupos-clientes__table-container">

						<table class="grupos-clientes__table">
							<thead class="grupos-clientes__thead">
								<tr class="grupos-clientes__row">
									<th colspan="3" class="grupos-clientes__header">Clientes asociados</th>
								</tr>
							</thead>
							<thead class="grupos-clientes__thead">
								<tr class="grupos-clientes__row">
									<th class="grupos-clientes__header">Cliente</th>
									<th class="grupos-clientes__header">Nombre</th>
									<th class="grupos-clientes__header">RIF/CI</th>
								</tr>
							</thead>
							<tbody class="grupos-clientes__tbody">';

							foreach ($objetogrupo->result() as $row) {
								$salida .= '
									<tr class="grupos-clientes__row">
										<td class="grupos-clientes__cell grupos-clientes__cell--interactive" onclick="abreindividual(' . $row->id . ')">' . $row->cliente . '</td>
										<td class="grupos-clientes__cell grupos-clientes__cell--interactive" onclick="abreindividual(' . $row->id . ')">' . htmlspecialchars($row->nombre) . '</td>
										<td class="grupos-clientes__cell">'.htmlspecialchars($row->rifci).'</td>
									</tr>
								';
								$clientes[] = $row->cliente;  

							}

							$clientes_string = implode(',', array_map(function($cliente) {
								return '"' . $cliente . '"';
							}, $clientes));

							$mSQL = "
								SELECT 
										'EFECTOS' tipo_doc, min(a.fecha) fecha, min(a.vence) vence, 
										ROUND(a.monto*(IF(a.tipo_doc IN ('FC','ND','GI'),1,-1))/dolarcambio,2) monto, 
										sum(ROUND((a.monto-a.abonos-round(a.impuesto*if(b.tiva='E',0.75,0),2))/dolarcambio,2)) saldo,
										SUM(ROUND((a.monto-a.abonos-round(a.impuesto*if(b.tiva='E',0.75,0),2))/dolarcambio,2)*(CURDATE()>a.vence)) vencido,
										sum(round(a.impuesto*if(b.tiva='E',0.75,0),2)) reten,
										COUNT(*) documen
								FROM smov a
								JOIN scli b ON a.cod_cli = b.cliente
								WHERE a.cod_cli IN (".$clientes_string.")
								AND a.monto<>a.abonos AND a.tipo_doc IN ('FC','ND')
								UNION ALL
								SELECT 
										'CREDITOS' tipo_doc, min(a.fecha) mfecha, min(a.vence) vence, 
										COALESCE(a.monto*(IF(a.tipo_doc IN ('FC','ND','GI'),1,-1)),0) monto, 
										sum(ROUND((a.monto-a.abonos-round(a.impuesto*if(b.tiva='E',0.75,0),2))/dolarcambio,2)) saldo,
										0.00 vencido,
										0.00 reten,
										COUNT(*) documen
								FROM smov a
								JOIN scli b ON a.cod_cli = b.cliente
								WHERE a.cod_cli IN (".$clientes_string.")
									AND a.monto<>a.abonos AND a.tipo_doc IN ('AN','NC')
							";
							
							$deu = $this->datasis->dameareg($mSQL);
							$tsaldo  = 0;
							$tvence  = 0;
							$taldia  = 0;
							$reten   = 0;
							$docum   = 0;
							foreach($deu AS $ua){
								$tsaldo += $ua['saldo'];
								$tvence += $ua['vencido'];
								$taldia += $ua['saldo']-$ua['vencido'];
								$reten  += $ua['reten'];
							}

							$mSQL = "
								SELECT AVG(dias-diasv) retraso
								FROM (
									SELECT c.tipo_doc, c.numero, c.fecha, 
										ROUND(c.impuesto*0.75,2) rete, c.monto-c.abonos saldo, #b.tipo_doc, b.numero, 
										MAX(b.fecha) ufecha, 
										DATEDIFF(max(b.fecha),c.fecha) dias, 
										DATEDIFF(c.vence,c.fecha) diasv  
									FROM itccli a
									JOIN   smov b ON a.tipoccli = b.tipo_doc AND a.numccli = b.numero  
									JOIN   smov c ON a.tipo_doc = c.tipo_doc AND a.numero  = c.numero
									WHERE a.cod_cli IN (".$clientes_string.") AND 
											c.fecha >= ADDDATE(CURDATE(), INTERVAL -180 DAY) AND 
											c.monto - c.abonos <= ROUND(c.impuesto*0.75,2)  
									GROUP BY c.tipo_doc, c.numero
									HAVING dias > 0  
								) aa
							";
							$retraso = $this->datasis->dameval($mSQL);

						$salida .= '
							</tbody>
						</table>

						<div class="situacion-actual">
							<h2 class="situacion-actual__titulo">Situación Actual</h2>
							<div class="situacion-actual__table-container">
								<table class="situacion-actual__table">
									<thead>
										<tr>
											<th>Tipo</th>
											<th>Doc</th>
											<th>Fecha</th>
											<th>Vence</th>
											<th>Monto Total</th>
											<th>Vencido</th>
											<th>% Vencido</th>
											<th>Retenciones</th>
										</tr>
									</thead>
									<tbody>';

										foreach($deu AS $ua){
											if($ua['documen']==0) continue;
											if ($ua['saldo'] != 0) {
												$porcentaje = nformat($ua['vencido'] * 100 / $ua['saldo'], 2);
											} else {
												$porcentaje = '0'; 
											}
											
											$salida .= '<tr style="text-align:right;">';
											$salida .= '<td style="text-align:center;">'.$ua['tipo_doc'].'</td>';
											$salida .= '<td style="text-align:center;">'.nformat($ua['documen'],0).'</td>';
											$salida .= '<td style="text-align:center;">'.$ua['fecha'].'</td>';
											$salida .= '<td style="text-align:center;">'.$ua['vence'].'</td>';
											$salida .= '<td>'.nformat($ua['saldo'],2).'</td>';
											$salida .= '<td>'.nformat($ua['vencido'],2).'</td>';
											$salida .= '<td>'.$porcentaje.'</td>';
											$salida .= '<td>'.nformat($ua['reten'],2).'</td>';
											$salida .= '</tr>';
										}

										$salida.='
									</tbody>
									<tfoot>
										<tr class="situacion-actual__row situacion-actual__footer">
											<td colspan="4" class="situacion-actual__cell situacion-actual__footer-text">Días de retraso promedio últimos 6 meses: ' . nformat($retraso, 2) . '</td>
											<td class="situacion-actual__cell">' . nformat($tsaldo, 2) . '</td>
											<td class="situacion-actual__cell">' . nformat($tvence, 2) . '</td>
											<td class="situacion-actual__cell">&nbsp;</td>
											<td class="situacion-actual__cell">' . nformat($reten, 2) . '</td>
										</tr>
									</tfoot>
								</table>
							</div>
							<div class="situacion-actual__summary">
								<p><strong>Días de retraso promedio últimos 6 meses:</strong> 13,59</p>
								<p><strong>Total:</strong> 31.161,39</p>
								<p><strong>Total Vencido:</strong> 30.587,60</p>
								<p><strong>Retenciones:</strong> 0,00</p>
							</div>
						</div>';

						$limitetot   = $this->datasis->dameval("SELECT SUM(a.limite) FROM scli a WHERE a.cliente IN (".$clientes_string.")");
						$limitetotd   = $this->datasis->dameval("SELECT SUM(a.limited) FROM scli a WHERE a.cliente IN (".$clientes_string.")");
						
						if($limitetotd == 0) 
							$limitetotd = round($limitetot/$tasap,2);
						else
							$limitetot = round($limitetotd*$tasap,2);

						// Datos para el gráfico de torta
						$total      = $limitetotd;
						$disponible    = $limitetotd-$tsaldo;
						$comprometido = $tsaldo;

					    /* print_r($total.' , ');
						print_r($disponible.'  , ');
						print_r($comprometido);die(); */

						$mSQL = '
							SELECT
								a.mes, 
								MID(a.nombre,1,3) AS nombre_mes,
								COALESCE(ROUND(SUM(b.tota)/(SELECT mc.oficial FROM monecam mc WHERE mc.moneda = "USD" ORDER BY mc.fecha DESC LIMIT 1), 2), 0) AS totalvd,
								COALESCE(SUM(b.cana), 0) AS total_unidades
							FROM 
								meses a
							LEFT JOIN eventas b ON MONTH(b.fecha) = a.mes 
								AND YEAR(b.fecha) = YEAR(CURDATE()) 
								AND cod_cli IN ('.$clientes_string.')
								AND b.tipo = "F"
							GROUP BY 
								a.mes, a.nombre
							ORDER BY 
								a.mes
							';

							$query     = $this->db->query($mSQL);
							$results   = $query->result_array();
							$data_json = json_encode($results);

						$data_json_pie = json_encode([
							['label' => 'Usado $', 'value' => $disponible],
							['label' => 'Comprometido $', 'value' => $comprometido]
						]);

						$script = '
						<script>
							var data = ' . $data_json . ';
							var data_pie = ' . $data_json_pie . ';
							
							// Formatear los datos para el gráfico de barras
							var formattedData = [
								{
									key: "Total Monto $",
									values: data.map(function(d) {
										return { x: d.nombre_mes, y: parseFloat(d.totalvd) };
									})
								},
								{
									key: "Total Unidades",
									values: data.map(function(d) {
										return { x: d.nombre_mes, y: parseFloat(d.total_unidades) };
									})
								}
							];
							
								// Colores dinámicos para el gráfico de torta
								var pieColors = data_pie.map(function(d, index) {
								var colorPalette = [
									"#1B3A57", 
									"#4A90E2",
									"#F2C94C",
									"#D9E4F5",
									"#FFC857", 
									"#2A7F62"
								];
								return colorPalette[index % colorPalette.length];
							});

							nv.addGraph(function() {
								// Gráfico de barras
								var barChart = nv.models.multiBarChart()
									.x(function(d) { return d.x; })
									.y(function(d) { return d.y; })
									.margin({ left: 100 })
									.showLegend(true)
									.showYAxis(true)
									.showXAxis(true)
									.color(["#0047AB", "#FFA500"]);
								
								barChart.xAxis.axisLabel("Mes");
								barChart.yAxis.tickFormat(d3.format(",.2f"));
								
								d3.select("#barChart svg")
									.datum(formattedData)
									.transition().duration(500)
									.call(barChart);
								
								nv.utils.windowResize(barChart.update);
							});

							nv.addGraph(function() {
								// Gráfico de torta
								var pieChart = nv.models.pieChart()
									.x(function(d) { return d.label; })
									.y(function(d) { return d.value; })
									.showLabels(true)
									.labelType("percent") // Muestra porcentajes en las etiquetas
									.donut(true)          // Cambiar a gráfico tipo donut
									.donutRatio(0.35)     // Tamaño del agujero central
									.color(pieColors)     // Usar colores dinámicos basados en los datos
									.showLegend(true);    // Mostrar leyenda
								
								d3.select("#pieChart svg")
									.datum(data_pie)
									.transition().duration(500)
									.call(pieChart);
								
								nv.utils.windowResize(pieChart.update);

								return pieChart;
							});

							function abreindividual(id){
								window.open(\''.site_url('ventas/scli/vistacliente/').'/\'+id, \'_blank\', \'width=1000, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
							}
						</script>';


						// Promedio de ventas ultimos 3 meses
						$mSQL = "
							SELECT  MONTH(a.fecha) mes, 
							DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH),'%Y-%m-01') desde,
							DATEDIFF(CURDATE(),DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH),'%Y-%m-01')) dias,
							SUM(a.totalsd*if(a.tipo_doc='F',1,0))     totalf,
							SUM(a.totalsd*if(a.tipo_doc='F',0,-1))    totald,
							SUM(a.totalcana*if(a.tipo_doc='F',1,0))  tcanaf,
							SUM(a.totalcana*if(a.tipo_doc='F',0,-1)) tcanad,
							COUNT(*)   documen,
							MIN(fecha) minfecha,
							MAX(fecha) maxfecha,
							b.nombre nombremes
							FROM sfac a
							JOIN meses b ON MONTH(a.fecha)=b.mes
							JOIN scli c ON a.cod_cli=c.cliente
							WHERE a.fecha >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH),'%Y-%m-01') AND 
								a.cod_cli IN (".$clientes_string.") AND 
								a.tipo_doc <> 'X'
							GROUP BY c.cmatriz, MONTH(fecha)
						";

						$ult = $this->datasis->dameareg($mSQL);
						$tcanaf = 0;
						$tcanad = 0;
						$totalf = 0;
						$totald = 0;
						$docum  = 0;
						$tdias  = 0;
						foreach($ult AS $ua){
							$tcanaf += $ua['tcanaf'];
							$tcanad += $ua['tcanad'];
							$totalf += $ua['totalf'];
							$totald += $ua['totald'];
							$tdias   = $ua['dias'];
							$docum  += $ua['documen'];
						}

						$tablacli = '
							<div id="pieChart" style="width: 50%; height: 400px; margin: auto;">
								<svg></svg>
							</div>

							<table class="situacion-actual__table">
								<h2 class="situacion-actual__titulo">Movimientos en los últimos meses</h2>
								<thead class="situacion-actual__thead">
									<tr class="situacion-actual__row">
										<th class="situacion-actual__header">Mes</th>
										<th class="situacion-actual__header">Doc</th>
										<th class="situacion-actual__header">Unid/Vend</th>
										<th class="situacion-actual__header">Unid/Dev</th>
										<th class="situacion-actual__header">Total U</th>
										<th class="situacion-actual__header">Venta USD</th>
										<th class="situacion-actual__header">Devo.</th>
										<th class="situacion-actual__header">Total V</th>
									</tr>
								</thead>
								<tbody class="situacion-actual__tbody">
								';
								
								foreach ($ult as $ua) {
									$tablacli .= '<tr class="situacion-actual__row">';
									$tablacli .= '<td class="situacion-actual__cell situacion-actual__cell--text">' . $ua['nombremes'] . '</td>';
									$tablacli .= '<td class="situacion-actual__cell">' . nformat($ua['documen'], 0) . '</td>';
									$tablacli .= '<td class="situacion-actual__cell">' . nformat($ua['tcanaf'], 0) . '</td>';
									$tablacli .= '<td class="situacion-actual__cell">' . nformat($ua['tcanad'], 0) . '</td>';
									$tablacli .= '<td class="situacion-actual__cell">' . nformat($ua['tcanaf'] - $ua['tcanad'], 0) . '</td>';
									$tablacli .= '<td class="situacion-actual__cell">' . nformat($ua['totalf'], 2) . '</td>';
									$tablacli .= '<td class="situacion-actual__cell">' . nformat($ua['totald'], 2) . '</td>';
									$tablacli .= '<td class="situacion-actual__cell">' . nformat($ua['totalf'] + $ua['totald'], 2) . '</td>';
									$tablacli .= '</tr>';
								}
								
								$tablacli .= '
								</tbody>
								<tfoot class="situacion-actual__tfoot">
									<tr class="situacion-actual__row situacion-actual__footer">
										<td class="situacion-actual__cell">Totales: </td>
										<td class="situacion-actual__cell">' . nformat($docum, 0) . '</td>
										<td class="situacion-actual__cell">' . nformat($tcanaf, 0) . '</td>
										<td class="situacion-actual__cell">' . nformat($tcanad, 0) . '</td>
										<td class="situacion-actual__cell">' . nformat($tcanaf - $tcanad, 0) . '</td>
										<td class="situacion-actual__cell">' . nformat($totalf, 2) . '</td>
										<td class="situacion-actual__cell">' . nformat($totald, 2) . '</td>
										<td class="situacion-actual__cell">' . nformat($totalf + $totald, 2) . '</td>
									</tr>
								</tfoot>
							</table>
						';

						$salida  .= $tablacli;

						$salida .= '
						<div id="barChart" style="width: 100%; height: 400px;">
							<svg></svg>
						</div>
					</div>
				</div>';

		}


		//echo $salida;
		$data = array();
		$data['head']    = "\n".script('d3js/d3.min.js')."\n";
		$data['head']   .= script('d3js/nv.d3.min.js')."\n";
		$data['head']   .= style('d3js/nv.d3.min.css')."\n";
		$data['script']  = $script."\n";

		$data['content'] = $salida;
		$this->load->view('view_ventanas_lite', $data);
		
	}


	//******************************************************************
/*
	// Vista resumen de cliente
	function vistacliente1($id){

		$id = intval($id);
		setlocale(LC_TIME, 'es_ES.UTF-8'); // Para Linux
		if($id <= 0){ 
			echo '<h1>Cleirnte no encontrado, id='.$id.'</h1>';
			return false;
		}
		$tasap = $this->datasis->tasafecha();

		$mSQL = "
		SELECT a.*, b.descvol 
		FROM scli a
		JOIN scliseg b ON a.segme = b.segmento 
		WHERE a.id=${id}";

		$scli      = $this->datasis->damereg($mSQL);
		$cod_cli   = $scli['cliente'];
		$dbcod_cli = $this->db->escape($scli['cliente']);

		$limited   = $scli['limited'];
		$limite    = $scli['limite'];
		if($limited == 0) 
			$limited = round($scli['limite']/$tasap,2);
		else
			$limite = round($scli['limited']*$tasap,2);
		

		$tablacli = '
			<div class="client-card">
				<div class="client-card__info">
					<div class="client-card__header" style="background-color: #f9f9f9; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
						<table style="width:100%; border-collapse: collapse;" >
							<tr>
								<td colspan="2" style="text-align:center;color:#0855D0;font-size:16pt;"><b>'.$scli['nombre'].'</b></td>
							<tr></tr>
								<td style="font-size:10pt;margin-top=0;">'.$scli['dire11'].'</td>
								<td style="width:120pt;">
									<table width="100%">
										<tr>
											<td>RIF: <b>'.$scli['rifci'].'</b></td>
										<tr></tr>
											<td></b>Codigo: <b>'.$scli['cliente'].'</b></td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
		';

		// Condiciones comerciales
		$tablacli .= '
						<table style="width:100%; border-collapse: collapse;" >
							<caption style="background:#0F2A40;color:white;"><b>Condiciones comerciales</b></caption>
							<tbody>
							<tr style="border:1pt solid;">
								<td>Condicion:</td>
								<td style="border-right:1pt solid;"><b>'.(($scli['tipo']=='1') ? 'ACTIVO' : 'INACTIVO').'</b></td>
								<td>Credito:</td>
								<td style="border-right:1pt solid;"><b>'.$scli['formap'].'</b> dias</td>
								<td>Segmento:</td>
								<td style="border-right:1pt solid;">'.$scli['descvol'].'%</td>
								<td>Dias P.Pago:</td>
								<td style="border-right:1pt solid;">'.intval($scli['diasppago1']).'</td>
								<td>Limite/Cred Bs.:</td>
								<td style="text-align: right;"><b>'.nformat($limite).'</b></td>
							</tr><tr style="border:1pt solid;">
								<td>Contribuyente </td>
								<td style="border-right:1pt solid;">'.(($scli['tiva'] == 'E') ? 'ESPECIAL' : (($scli['tiva'] == 'C') ? 'ORDINARIO' : 'NO CONTRIBUYENTE')).'</td>
								<td>Consorcio:</td>
								<td style="border-right:1pt solid;">'.$scli['cmatriz'].'</td>
								<td>Monto factura:</td>
								<td style="border-right:1pt solid;">'.intval($scli['mfactura']).' dias</td>
								<td>% P.Pago:</td>
								<td style="border-right:1pt solid;">'.floatval($scli['porppago1']).'%</td>
								<td>Limite/Cred USD:</td>
								<td style="text-align: right;color:green;"><b>'.nformat($limited).'</b></td>
							</tr>
						</tbody>
					</table>
		';

		$mSQL = "
			SELECT AVG(dias-diasv) retraso
			FROM (
				SELECT c.tipo_doc, c.numero, c.fecha, 
					ROUND(c.impuesto*0.75,2) rete, c.monto-c.abonos saldo, #b.tipo_doc, b.numero, 
					MAX(b.fecha) ufecha, 
					DATEDIFF(max(b.fecha),c.fecha) dias, 
					DATEDIFF(c.vence,c.fecha) diasv  
				FROM itccli a
				JOIN   smov b ON a.tipoccli = b.tipo_doc AND a.numccli = b.numero  
				JOIN   smov c ON a.tipo_doc = c.tipo_doc AND a.numero  = c.numero
				WHERE a.cod_cli = ".$dbcod_cli." AND 
						c.fecha >= ADDDATE(CURDATE(), INTERVAL -180 DAY) AND 
						c.monto - c.abonos <= ROUND(c.impuesto*0.75,2)  
				GROUP BY c.tipo_doc, c.numero
				HAVING dias > 0  
			) aa
		";
		$retraso = $this->datasis->dameval($mSQL);

		$mSQL = "
			SELECT 
					'EFECTOS' tipo_doc, min(a.fecha) fecha, min(a.vence) vence, 
					ROUND(a.monto*(IF(a.tipo_doc IN ('FC','ND','GI'),1,-1))/dolarcambio,2) monto, 
					sum(ROUND((a.monto-a.abonos-round(a.impuesto*if(b.tiva='E',0.75,0),2))/dolarcambio,2)) saldo,
					SUM(ROUND((a.monto-a.abonos-round(a.impuesto*if(b.tiva='E',0.75,0),2))/dolarcambio,2)*(CURDATE()>a.vence)) vencido,
					sum(round(a.impuesto*if(b.tiva='E',0.75,0),2)) reten,
					COUNT(*) documen
			FROM smov a
			JOIN scli b ON a.cod_cli = b.cliente
			WHERE a.cod_cli=".$dbcod_cli."
			AND a.monto<>a.abonos AND a.tipo_doc IN ('FC','ND')
			UNION ALL
			SELECT 
					'CREDITOS' tipo_doc, min(a.fecha) mfecha, min(a.vence) vence, 
					COALESCE(a.monto*(IF(a.tipo_doc IN ('FC','ND','GI'),1,-1)),0) monto, 
					sum(ROUND((a.monto-a.abonos-round(a.impuesto*if(b.tiva='E',0.75,0),2))/dolarcambio,2)) saldo,
					0.00 vencido,
					0.00 reten,
					COUNT(*) documen
			FROM smov a
			JOIN scli b ON a.cod_cli = b.cliente
			WHERE a.cod_cli=".$dbcod_cli."
			      AND a.monto<>a.abonos AND a.tipo_doc IN ('AN','NC')
		";

		$deu = $this->datasis->dameareg($mSQL);
		$tsaldo  = 0;
		$tvence  = 0;
		$taldia  = 0;
		$reten   = 0;
		$docum   = 0;
		foreach($deu AS $ua){
			$tsaldo += $ua['saldo'];
			$tvence += $ua['vencido'];
			$taldia += $ua['saldo']-$ua['vencido'];
			$reten  += $ua['reten'];
		}
		$tablacli .= '
					<table style="width:100%; border-collapse: collapse;" >
					<tr>
						<td>
					
						<table style="width:100%; border-collapse: collapse;" border="1">
							<caption style="background:#0F2A40;color:white;"><b>Situacion Actual</b></caption>
							<thead style="background:#E5E5E5;">
								<tr>
									<th>Tipo</th>
									<th>Doc</th>
									<th>Fecha</th>
									<th>Vence</th>
									<th>Monto Total</th>
									<th>Vencido</th>
									<th>% Vencido</th>
									<th>Retenciones</th>
								</tr>
							</thead>
							<tbody>
		';

		foreach($deu AS $ua){
			if($ua['documen']==0) continue;
			$tablacli .= '<tr style="text-align:right;">';
			$tablacli .= '<td style="text-align:center;">'.$ua['tipo_doc'].'</td>';
			$tablacli .= '<td style="text-align:center;">'.nformat($ua['documen'],0).'</td>';
			$tablacli .= '<td style="text-align:center;">'.$ua['fecha'].'</td>';
			$tablacli .= '<td style="text-align:center;">'.$ua['vence'].'</td>';
			$tablacli .= '<td>'.nformat($ua['saldo'],2).'</td>';
			$tablacli .= '<td>'.nformat($ua['vencido'],2).'</td>';
			$tablacli .= '<td>'.nformat($ua['vencido']*100/$ua['saldo'],2).'</td>';
			$tablacli .= '<td>'.nformat($ua['reten'],2).'</td>';
			$tablacli .= '</tr>';
		}

		$tablacli .= '
						</tbody>
						<tfoot>
							<tr style="text-align:right;background:#E5E5E5;font-weight:bold;">
								<td colspan="4" style="text-align:left;">Dias de retraso promedio ultimos 6 meses: '.nformat($retraso,2).'</td>
								<td>'.nformat($tsaldo,2).'</td>
								<td>'.nformat($tvence,2).'</td>
								<td>&nbsp;</td>
								<td>'.nformat($reten,2).'</td>
							</tr>
						</tfoot>
					</table>
				</td><td>
						<div id="pieChart" style="width:100pt;border:1pt solid;"><svg></svg></div>				
				</td>
			</tr>
			</table>


					
		';

		// Promedio de ventas ultimos 3 meses
		$mSQL = "
				SELECT  MONTH(a.fecha) mes, 
				DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH),'%Y-%m-01') desde,
				DATEDIFF(CURDATE(),DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH),'%Y-%m-01')) dias,
				SUM(a.totalsd*if(a.tipo_doc='F',1,0))     totalf,
				SUM(a.totalsd*if(a.tipo_doc='F',0,-1))    totald,
				SUM(a.totalcana*if(a.tipo_doc='F',1,0))  tcanaf,
				SUM(a.totalcana*if(a.tipo_doc='F',0,-1)) tcanad,
				COUNT(*)   documen,
				MIN(fecha) minfecha,
				MAX(fecha) maxfecha,
				b.nombre nombremes
				FROM sfac a
				JOIN meses b ON MONTH(a.fecha)=b.mes
				WHERE a.fecha >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH),'%Y-%m-01') AND 
					a.cod_cli=".$dbcod_cli." AND 
					a.tipo_doc <> 'X'
				GROUP BY a.cod_cli, MONTH(fecha)
		";

		$ult = $this->datasis->dameareg($mSQL);
		$tcanaf = 0;
		$tcanad = 0;
		$totalf = 0;
		$totald = 0;
		$docum  = 0;
		$tdias  = 0;
		foreach($ult AS $ua){
			$tcanaf += $ua['tcanaf'];
			$tcanad += $ua['tcanad'];
			$totalf += $ua['totalf'];
			$totald += $ua['totald'];
			$tdias   = $ua['dias'];
			$docum  += $ua['documen'];
		}

		$tablacli .= '

		
						<table style="width:100%; border-collapse: collapse;" border="1">
							<caption style="background:#0F2A40;color:white;"><b>Movimientos en los ultimos meses</b></caption>
							<thead style="background:#E5E5E5;">
								<tr>
									<th>Mes</th>
									<th>Doc</th>
									<th>Unid/Vend</th>
									<th>Unid/Dev</th>
									<th>Total U</th>
									<th>Venta USD</th>
									<th>Devo.</th>
									<th>Total V</th>
								</tr>
							</thead>
							<tbody>
		';
		foreach($ult AS $ua){
			$tablacli .= '<tr style="text-align:right;">';
			$tablacli .= '<td>'.$ua['nombremes'].'</td>';
			$tablacli .= '<td>'.nformat($ua['documen'],0).'</td>';
			$tablacli .= '<td>'.nformat($ua['tcanaf'],0).'</td>';
			$tablacli .= '<td>'.nformat($ua['tcanad'],0).'</td>';
			$tablacli .= '<td>'.nformat($ua['tcanaf']-$ua['tcanad'],0).'</td>';
			$tablacli .= '<td>'.nformat($ua['totalf'],2).'</td>';
			$tablacli .= '<td>'.nformat($ua['totald'],2).'</td>';
			$tablacli .= '<td>'.nformat($ua['totalf']+$ua['totald'],2).'</td>';
			$tablacli .= '</tr>';
		}

		$tablacli .= '
						</tbody>
						<tfoot>
							<tr style="text-align:right;background:#E5E5E5;font-weight:bold;">
								<td>&nbsp;</td>
								<td>'.nformat($docum,0).'</td>
								<td>'.nformat($tcanaf,0).'</td>
								<td>'.nformat($tcanad,0).'</td>
								<td>'.nformat($tcanaf+$tcanad,0).'</td>
								<td>'.nformat($totalf,2).'</td>
								<td>'.nformat($totald,2).'</td>
								<td>'.nformat($totalf+$totald,2).'</td>
							</tr>
						</tfoot>
		';

							
		$tablacli .= '
					</table>
		';

		$tablacli .= '
				</div>
					<div id="barChart"  style="width:100%;height:300pt"><svg></svg></div>
					
			</div>
		</div>
		';
		
		$scliseg    = $this->datasis->dameval("SELECT descrip FROM scliseg a WHERE segmento='".$scli['segmento']."'");
		$mSQL = "
		SELECT SUM(a.monto-a.abonos) AS saldo 
		FROM smov AS a 
		LEFT JOIN sfac b ON a.transac=b.transac 
		WHERE a.tipo_doc NOT IN ('NC','AB','AN') AND 
		      DATE_ADD(a.vence, INTERVAL 2 DAY) <= CURDATE() AND 
		      a.monto>a.abonos AND 
		      IF(b.transac IS NULL, 1, if(coalesce(b.entregado,ADDDATE(a.fecha, INTERVAL -2 DAY)) >= b.fecha,1,0 )) AND 
		      a.cod_cli=${dbcod_cli}
		";

		if(empty($scli)) echo '<h1>Cliente sin informacion.</h1>';

		$salida  = '<link rel="stylesheet" href="'.site_url('assets/css/fontawesome-free-6.1.2-web/css/all.min.css').'">';

		$salida  .= $tablacli;

		$salida .= '
			<style>
			body {
				background-color: #F4F4F4;
				display: flex;
				justify-content: center;
				align-items: center;
				min-height: 100vh;
			}
			.client-card {
				background-color: #FFFFFF;
				width: 95%;
				padding: 10px;
				border-radius: 15px;
				box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
				display: flex;
				flex-direction: column;
				margin-bottom: 10px;
			}

			.client-card__info {
				width: 100%;
			}

			.client-card__header {
				border-bottom: 2px solid #E0E0E0;
				margin-bottom: 10px;
			}
			.header__grafic{
				width: 100%;
				display: flex;
				flex-direction: column;
				gap: 2rem;
			}
			.grafic__sup{
				width: 100%;
				display: flex;
				flex-direction: row;
			}
			</style>
		';


		$mSQL = "
			SELECT 
					MONTH(a.fecha) AS mes,
					LEFT(b.nombre, 3) nombre_mes,
					ROUND(SUM(a.tota)/(SELECT m.oficial FROM monecam m WHERE m.moneda='USD' order BY m.fecha desc limit 1 ),2) AS totalvd,
					SUM(a.cana) AS total_unidades
			FROM eventas a
			JOIN meses b ON MONTH(a.fecha) = b.mes
			WHERE YEAR(a.fecha) = YEAR(CURDATE()) AND 
				  a.cod_cli = ${dbcod_cli} AND 
				  a.tipo = 'F'
			GROUP BY MONTH(a.fecha)
			ORDER BY MONTH(a.fecha)
		";

			$query     = $this->db->query($mSQL);
			$results   = $query->result_array();
			$data_json = json_encode($results);

			// Datos para el gráfico de torta
			$total      = $limited;
			$parcial    = $limited-$tsaldo;
			$diferencia = $total - $parcial;

			$data_json_pie = json_encode([
			['label' => 'Parcial', 'value' => $parcial],
			['label' => 'Restante', 'value' => $diferencia]
			]);

			$script = '<script>
			// Datos obtenidos desde la consulta
			const width = 135;
			const height = Math.min(width, 125);
			
			var data = JSON.parse(\'' . $data_json . '\');

			// Formatear los datos para el gráfico de barras
			var formattedData = [
			{
				key: "Total Monto $",
				values: data.map(function(d) {
					return { x: d.nombre_mes, y: parseFloat(d.totalvd) };
				})
			},
			{
				key: "Total Unidades",
				values: data.map(function(d) {
					return { x: d.nombre_mes, y: parseFloat(d.total_unidades) };
				})
			}
			];

			// Datos del gráfico de torta
			var data_pie = JSON.parse(\'' . $data_json_pie . '\');

			nv.addGraph(function() {
			// Gráfico de barras
			var barChart = nv.models.multiBarChart()
				.x(function(d) { return d.x; })
				.y(function(d) { return d.y; })
				.margin({ left: 100 })
				.showLegend(true)
				.showYAxis(true)
				.showXAxis(true)
				.color(["#0047AB", "#FFA500"]);

			barChart.xAxis.axisLabel("Mes");
			barChart.yAxis.tickFormat(d3.format(",.2f"));

			d3.select("#barChart svg")
				.datum(formattedData)
				.transition().duration(500)
				.call(barChart);

			// Gráfico de torta
			var pieChart = nv.models.pieChart()
				.x(function(d) { return d.label; })
				.y(function(d) { return d.value; })
				.showLabels(false)
				.color(["#1f77b4", "#ff7f0e"])
				.labelType("percent")
				.donutRatio(0.35);

			d3.select("#pieChart svg")
				.datum(data_pie)
				.transition().duration(500)
				.call(pieChart);

			nv.utils.windowResize(barChart.update);
			nv.utils.windowResize(pieChart.update);

			return [barChart, pieChart];
			});
			</script>';

		$grafico  = $this->svggraf->genesvg('PIE');
		$salida  .= $grafico;
die($salida);
		$data = array();
		$data['head']    = "\n".script('d3js/d3.min.js')."\n";
		$data['head']   .= script('d3js/nv.d3.min.js')."\n";
		$data['head']   .= style('d3js/nv.d3.min.css')."\n";
		$data['script']  = $script."\n";

		$data['content'] = $salida;
		//$this->load->view('view_ventanas_lite', $data);
		
	}
*/


	//******************************************************************
	// Fusionar clientes
	function sclifusion(){
		$mviejo    = trim(strtoupper($_REQUEST['mviejo']));
		$mnuevo    = trim(strtoupper($_REQUEST['mnuevo']));
		$dbmviejo  = $this->db->escape($mviejo);
        $dbmnuevo  = $this->db->escape($mnuevo);

		$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scli WHERE cliente=${dbmviejo}"));
		if($cana<=0){
			echo 'No existe el cliente '.$mnuevo;
			return false;
		}

		if(strlen($mnuevo)<=5){
			//ELIMINAR DE SCLI
			$mYaEsta = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scli WHERE cliente=${dbmnuevo}"));
			if($mYaEsta > 0){
				$this->db->query("DELETE FROM scli WHERE cliente=${dbmviejo}");
			}else{
				$this->db->query("UPDATE scli SET cliente=${dbmnuevo} WHERE cliente=${dbmviejo}");
			}

			$this->db->query("UPDATE scli SET socio=${dbmnuevo} WHERE socio=${dbmviejo}");

			// SPRV
			$this->db->query("UPDATE sprv SET cliente=${dbmnuevo} WHERE cliente=${dbmviejo}");

			// SMOV
			$this->db->query("UPDATE smov SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");

			// APAN
			$this->db->query("UPDATE apan SET clipro=${dbmnuevo} WHERE clipro=${dbmviejo} AND tipo='C' ");
			$this->db->query("UPDATE apan SET reinte=${dbmnuevo} WHERE reinte=${dbmviejo} AND tipo='P' ");

			// ITCCLI
			$this->db->query("UPDATE itccli SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");

			// BMOV CLIPRO='C'  CODCP
			$this->db->query("UPDATE bmov SET codcp=${dbmnuevo} WHERE codcp=${dbmviejo} AND clipro='C'");

			// SFPA
			$this->db->query("UPDATE sfpa SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");

			// OTIN
			$this->db->query("UPDATE otin SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");

			// CRUC
			$this->db->query("UPDATE cruc SET cliente=${dbmnuevo} WHERE cliente=${dbmviejo} AND MID(tipo,1,1)='C' ");
			$this->db->query("UPDATE cruc SET proveed=${dbmnuevo} WHERE proveed=${dbmviejo} AND MID(tipo,3,1)='C' ");

			// PRMO
			$this->db->query("UPDATE prmo SET clipro=${dbmnuevo} WHERE clipro=${dbmviejo} AND tipop IN ('1','3','6') ");

			// RIVC
			$this->db->query("UPDATE rivc SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");

			//PERS
			$this->db->query("UPDATE pers SET enlace=${dbmnuevo} WHERE enlace=${dbmviejo}");

			//SCLITRUT
			if($mYaEsta > 0){
				$arr = $arr_ruta = array();
				$mSQL="SELECT ruta, dia, MIN(pos) AS pos FROM sclitrut WHERE cliente IN (${dbmnuevo},${dbmviejo}) GROUP BY ruta,dia";
				$query = $this->db->query($mSQL);
				foreach($query->result_array() as $row){
					$arr[]=$row;
				}
				$this->db->query("DELETE FROM sclitrut WHERE cliente IN (${dbmnuevo},${dbmviejo})");
				foreach($arr as $row){
					$row['cliente']=$mnuevo;
					$arr_ruta[]=$row['ruta'];
					$mSQL = $this->db->insert_string('sclitrut', $row);
					$this->db->query($mSQL);
				}
				$arr_ruta = array_unique($arr_ruta);
				foreach($arr_ruta as $ruta){
					$this->_securuta($ruta);
				}
			}else{
				$this->db->query("UPDATE sclitrut SET cliente=${dbmnuevo} WHERE cliente=${dbmviejo}");
			}

			$tables = $this->db->list_tables();
			//SCLIBITALIMI
			if(in_array('sclibitalimit', $tables)){
				$this->db->query("UPDATE sclibitalimit SET cliente=${dbmnuevo} WHERE cliente=${dbmviejo}");
			}

			// RETC
			if(in_array('retc', $tables)){
				$this->db->query("UPDATE retc SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");
			}

			// FMAY
			if(in_array('fmay', $tables)){
				$this->db->query("UPDATE fmay SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");
			}

			// SFAC
			if(in_array('sfac', $tables)){
				$this->db->query("UPDATE sfac SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");
			}

			// PFAC
			if(in_array('pfac', $tables)){
				$this->db->query("UPDATE pfac SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");
			}

			// PRES
			if(in_array('pres', $tables)){
				$this->db->query("UPDATE pres SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");
			}

			// SPRE
			if(in_array('spre', $tables)){
				$this->db->query("UPDATE spre SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");
			}

			// ITPRES
			if(in_array('itpres', $tables)){
				$this->db->query("UPDATE itpres SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");
			}

			// SNTE
			if(in_array('snte', $tables)){
				$this->db->query("UPDATE snte SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");
			}

			// SNOT
			if(in_array('snot', $tables)){
				$this->db->query("UPDATE snot SET cod_cli=${dbmnuevo} WHERE cod_cli=${dbmviejo}");
			}

			// HRES
			if(in_array('hres', $tables)){
				$this->db->query("UPDATE hres SET cliente=${dbmnuevo} WHERE cliente=${dbmviejo}");
			}

			// Guarda la fusion
			$dbusr = $this->db->escape($this->session->userdata('usuario'));
			$mSQL  = "INSERT INTO sclifusion SET anterior=${dbmviejo}, nuevo=${dbmnuevo}, usuario=${dbusr}";
			$this->db->simple_query($mSQL);

			logusu('SCLI',"Cambio/Fusion de cliente ${mviejo} ==> ${mnuevo} ");
			echo 'Cambios concluidos';
		}

	}

	//******************************************************************
	// Limite de credito
	function sclilimite(){
		$mid     = isset($_REQUEST['mid'])     ? $_REQUEST['mid']     : -1;
		$credito = isset($_REQUEST['credito']) ? $_REQUEST['credito'] : '-';
		$formap  = isset($_REQUEST['formap'])  ? $_REQUEST['formap']  : -1;
		$limite  = isset($_REQUEST['limite'])  ? $_REQUEST['limite']  : -1;
		$tolera  = isset($_REQUEST['tolera'])  ? $_REQUEST['tolera']  : -1;
		$maxtole = isset($_REQUEST['maxtole']) ? $_REQUEST['maxtole'] : -1;
		$observa = isset($_REQUEST['observa']) ? $_REQUEST['observa'] : '';

		if($mid == -1){
			echo 'Error de id';
			return;
		}

		//actualiza scli
		if ($credito != '-') $data['credito'] = $credito;
		if ($formap  != -1 ) $data['formap']  = $formap;
		if ($limite  != -1 ) $data['limite']  = $limite;
		if ($maxtole != -1 ) $data['maxtole'] = $maxtole;
		if ($tolera  != -1 ) $data['tolera']  = $tolera;

		$cliente = $this->datasis->dameval("SELECT CONCAT(cliente, ' ', nombre) nombre FROM scli WHERE id=$mid ");
		$this->db->where('id', $mid);
		$this->db->update('scli', $data);

		logusu('scli', "Cambio de Limite: ${cliente} Observaciones: ${observa}");

		echo 'Cambio Efectuado';
	}

	//******************************************************************
	// Historia Crediticia
	function histocred($fecha, $cod_cli){
		$mSQL = "
			SELECT  mes, solmes, max(fecha) fecha, SUM(fact) fact,  SUM(compmes) compmes, SUM(limite) limite, SUM(positivo) positivo, SUM(negativo) negativo, SUM(pendiente) pendiente
			FROM (
				SELECT EXTRACT(YEAR_MONTH FROM a.fecha) mes, CONCAT(MONTH(a.fecha),'/', YEAR(a.fecha)) solmes, a.fecha, count(*) fact, max(totals) maxima, sum(totals) compmes, 0 limite, AVG(datediff(b.vence,a.pagada)) positivo, 0 negativo, 0 pendiente 
				FROM sfac a JOIN smov b ON a.transac = b.transac JOIN scli c ON a.cod_cli = c.cliente 
				WHERE a.pagada IS NOT NULL AND a.entregado>0 AND datediff(b.vence,a.pagada)>=0 AND a.tipo_doc = 'F' 
				AND a.fecha >= '${fecha}' AND a.cod_cli=".$this->db->escape($cod_cli)."  
				GROUP BY a.cod_cli, EXTRACT(YEAR_MONTH FROM a.fecha) 
			UNION ALL
				SELECT EXTRACT(YEAR_MONTH FROM a.fecha) mes, CONCAT(MONTH(a.fecha),'/', YEAR(a.fecha)) solmes, a.fecha, count(*) fact, max(totals) maxima, sum(totals) compmes, 0 limite, 0 positivo, AVG(datediff(b.vence,a.pagada)) negativo, 0 pendiente 
				FROM sfac a JOIN smov b ON a.transac = b.transac JOIN scli c ON a.cod_cli = c.cliente 
				WHERE a.pagada IS NOT NULL AND a.entregado>0 AND datediff(b.vence,a.pagada)<0 AND a.tipo_doc = 'F' 
				AND a.fecha >= '${fecha}' AND a.cod_cli=".$this->db->escape($cod_cli)."  
				GROUP BY a.cod_cli, EXTRACT(YEAR_MONTH FROM a.fecha) 
			UNION ALL
				SELECT EXTRACT(YEAR_MONTH FROM a.fecha) mes, CONCAT(MONTH(a.fecha),'/', YEAR(a.fecha)) solmes, a.fecha, count(*) fact, max(totals) maxima, sum(totals) compmes, 0 limite, 0 positivo, 0 negativo, AVG(datediff(b.vence,curdate())) pendiente 
				FROM sfac a JOIN smov b ON a.transac = b.transac JOIN scli c ON a.cod_cli = c.cliente 
				WHERE a.pagada IS NULL AND a.entregado>0 AND a.tipo_doc = 'F' 
				AND a.fecha >= '${fecha}' AND a.cod_cli=".$this->db->escape($cod_cli)." 
				GROUP BY a.cod_cli, EXTRACT(YEAR_MONTH FROM a.fecha) 
			UNION ALL
				SELECT EXTRACT(YEAR_MONTH FROM  a.estampa ) mes, CONCAT(MONTH(a.estampa),'/', YEAR(a.estampa)) solmes, NULL, 0, 0 maxima, 0 compmes, AVG(a.limite) limite, 0 positivo, 0 negativo, 0 pendiente 
				FROM sclibitalimit a 
				JOIN scli b ON a.cliente = b.cliente
				WHERE a.estampa >= '${fecha}'  AND a.cliente=".$this->db->escape($cod_cli)." 
				GROUP BY a.cliente, EXTRACT(YEAR_MONTH FROM a.estampa) 
			) jj
			GROUP BY cod_cli, mes ";
			$this->load->library('table');
			$query = $this->db->query($mSQL);
			return $this->table->generate($query); 
		
	}

	//******************************************************************
	// Busca
	function sclibusca() {
		$start    = isset($_REQUEST['start'])   ? $_REQUEST['start']  :  0;
		$limit    = isset($_REQUEST['limit'])   ? $_REQUEST['limit']  : 25;
		$cliente  = isset($_REQUEST['cliente']) ? $_REQUEST['cliente']: '';
		$semilla  = isset($_REQUEST['query'])   ? $_REQUEST['query']  : '';

		$semilla = trim($semilla);

		$mSQL = "SELECT cliente item, CONCAT(cliente, ' ', nombre) valor FROM scli WHERE tipo<>'0' ";
		if ( strlen($semilla)>0 ){
			$mSQL .= " AND ( cliente LIKE '$semilla%' OR nombre LIKE '%$semilla%' OR  rifci LIKE '%$semilla%') ";
		} else {
			if ( strlen($cliente)>0 ) $mSQL .= " AND cliente = '$cliente' ";
		}
		$mSQL .= "ORDER BY nombre ";
		$results = $this->db->count_all('scli');

		if ( empty($mSQL)) {
			echo '{success:true, message:"mSQL vacio, Loaded data", results: 0, data:'.json_encode(array()).'}';
		} else {
			$mSQL .= " limit $start, $limit ";
			$query = $this->db->query($mSQL);
			$arr = array();
			foreach ($query->result_array() as $row){
				$meco = array();
				foreach( $row as $idd=>$campo ) {
					$meco[$idd] = utf8_encode($campo);
				}
				$arr[] = $meco;
			}
			echo '{success:true, message:"'.$mSQL.'", results:'. $results.', data:'.json_encode($arr).'}';
		}
	}

	//******************************************************************
	//
	function scliventa($desp=0,$rifci=null){
		if(empty($rifci)){
			$rifci = $this->db->escape($rifci);
		}else{
			$rifci = $this->input->post('rifci');
		}

		$dbrifci  = $this->db->escape($rifci);
		$cod_cli  = $this->datasis->dameval("SELECT cliente FROM scli WHERE rifci=${dbrifci} LIMIT 1");
		$dbcod_cli= $this->db->escape($cod_cli);

		$arr_numas=array();
		$mSQL = "SELECT numero FROM sfac WHERE cod_cli=${dbcod_cli} ORDER BY numero DESC LIMIT ${desp},3";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$arr_numas[]=$row->numero;
			}
		}

		if(count($arr_numas)>0){
			$this->load->helper('date');
			$in  = '\''.implode('\',\'',$arr_numas).'\'';
			$mSQL= "SELECT numa,tipoa,codigoa,numa,desca,fecha,cana FROM sitems WHERE numa IN (${in}) ORDER BY numa DESC,desca";
			$query = $this->db->query($mSQL);

			if($query->num_rows() > 0){
				echo '<table><tr>';
				echo '<th>Fecha - D&iacute;as</th>';
				echo '<th>N&uacute;mero</th>';
				echo '<th>C&oacute;digo</th>';
				echo '<th>Descripci&oacute;n</th>';
				echo '</tr>';

				$datetime2 = new DateTime();
				foreach($query->result() as $row){
					$datetime1 = new DateTime($row->fecha);
					$interval  = $datetime1->diff($datetime2);

					if($row->tipoa=='D'){
						$cana=(-1)*$row->cana;
					}else{
						$cana=$row->cana;
					}
					$dias = $interval->format('%a');
					if($dias<=7){
						$color = '#FFA66F';
					}elseif($dias<=30){
						$color = '#FFFF4D';
					}else{
						$color = '#73F373';
					}

					echo '<tr style="background: '.$color.'; border-radius:25px;">';
					echo '<td>'.$datetime1->format('d/m/Y ').' - <b>'.$dias.'</b></td>';
					echo '<td>'.$row->numa.'</td>';
					echo '<td>'.$row->codigoa.'</td>';
					echo '<td>'.$row->desca.'</td>';
					echo '</tr>';
				}
				echo '</table>';
			}
		}
	}

	//******************************************************************
	// Coordenada
	function ajaxcoor($id){
		$id  = intval($id);
		$lat = floatval($this->input->post('lat'));
		$lon = floatval($this->input->post('lon'));

		if($id > 0){
			$data = array(
				'latitud' =>$lat,
				'longitud'=>$lon,
			);
			$this->db->where('id', $id);
			$this->db->update('scli', $data);

			echo 1;
		}else{
			echo 0;
		}
	}

	//******************************************************************
	//
	function rmapa($ruta,$dia){
		$dbruta = $this->db->escape($ruta);
		$dia    = intval($dia);
		$semna  = array('','Domingo','Lunes','Martes','Mi&eacute;rcoles','Jueves','Viernes','S&aacute;bado');

		$width = 740;
		$arr_lista=array();
		$sql = "SELECT b.nombre, CONCAT(b.dire11,b.dire12) AS direc,
			b.telefono,a.pos,b.latitud,b.longitud,a.pos
			FROM sclitrut AS a
			JOIN scli AS b ON a.cliente=b.cliente
			WHERE a.ruta=${dbruta} AND a.dia=${dia}
			ORDER BY a.pos";
		$markplace='';
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$lat   = floatval($row->latitud);
				$lon   = floatval($row->longitud);
				$pos   = $row->pos;
				$desc  = addcslashes($row->nombre,"'");
				if($pos<0 && $pos>100){
					$icon  = '';

				}else{
					$icon  = 'icon:\''.$this->config->slash_item('base_url').'/images/mapicon/number_'.$pos.'.png'.'\',';
				}

				if($lat*$lon!=0){
					$stl = '';
					$markplace.="
					marker = new google.maps.Marker({
						map: map,
						${icon}
						position: new google.maps.LatLng(${lat},${lon})
					});

					bounds.extend(marker.position);

					infowindow = new google.maps.InfoWindow({
						content: '${desc}'
					});
					//infowindow.open(map,marker);
					markers.push(marker);";
					$clat = $lat;
					$clon = $lon;
					$zoon = 15;
				}else{
					$stl = 'style="color:red"';
				}
				$arr_lista[] = "<b ${stl}>".$pos.'</b> '.'<span style="font-size:0.6em"><b>'.$row->nombre.'</b> '.$row->direc.'</span>';
			}

			$clat = 6.795535025719518;
			$clon = -66.1376953125;
			$zoon = 6;
			$gmapapikey=trim($this->datasis->traevalor('GMAPAPIKEY','Api Key google maps'));
			if(!empty($gmapapikey)){
				$gmapapikey="?key=${gmapapikey}";
			}else{
				$gmapapikey='';
			}

			$mapscript=<<<MAPGO
			<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js${gmapapikey}"></script>
			<div style="overflow:hidden;height:500px;width:${width}px;">
				<div id="gmap_canvas" style="height:500px;width:${width}px;"></div>
				<style>#gmap_canvas img{max-width:none!important;background:none!important}</style>
			</div>
			<script type="text/javascript">
			var markers = [];

			function init_map(){
				var bounds = new google.maps.LatLngBounds();
				var myOptions = {
					zoom:${zoon},
					center:new google.maps.LatLng(${clat},${clon}),
					mapTypeId: google.maps.MapTypeId.ROADMAP,
					mapTypeControl:false,
					scaleControl:true,
					streetViewControl:false,
				};

				map = new google.maps.Map(document.getElementById("gmap_canvas"), myOptions);
				map.set('styles', [
					{
						featureType: 'landscape',
						elementType: 'geometry',
						stylers: [
						{ hue: '#ffff00' },
						{ gamma: 1.4 },
						{ saturation: 82 },
						{ lightness: 96 }
						]
					}
				]);

				google.maps.event.addListener(map, 'click', function(event) {
					placeMarker(event.latLng);
				});

				${markplace}

				map.fitBounds(bounds);
			}

			google.maps.event.addDomListener(window, 'load', init_map);
			</script>
MAPGO;
		}else{
			$mapscript = '';
			$arr_lista = array('No hay cliente asignados a este dia.');
		}
		$data = array();
		$data['content'] = $mapscript.'<p style="font-size:0.8em;width:'.$width.'px">'.ul($arr_lista).'</p>';
		$data['title']   = "<table style='margin:0;padding:0;width:${width}px'><tr><td><span style='font-size:1.3em'>Mapa ruta: <b>${ruta}</b> D&iacute;a <b>".$semna[$dia].'</b></span></td>';
		if(!empty($mapscript))
			$data['title']  .= '<td align="right"><form><input type="button" value="Imprimir" onClick="window.print()" class="no-print"></form></td></tr></table>';
		$data['head']    = script('jquery.js');
		$data['head']   .= '<style type="text/css">
		@media print{
			.no-print, .no-print *{
				display: none !important;
			}
		}
		</style>';
		$this->load->view('view_ventanas_sola', $data);
	}

	//******************************************************************
	// Google Map
	function mapa($id,$ruta=null){
		$dbid= intval($id);
		$sql = "SELECT nombre,dire11,latitud,longitud FROM scli WHERE id=${dbid} LIMIT 1";
		$row = $this->datasis->damerow($sql);
		if(empty($row)){ return false; }
		if(empty($row['nombre'])){ return false; }

		$direc = addcslashes($row['nombre'].' '.$row['dire11'],'"');
		$lat   = floatval($row['latitud']);
		$lon   = floatval($row['longitud']);
		if($lat*$lon!=0){
			$markplace="
			marker = new google.maps.Marker({
				map: map,
				position: new google.maps.LatLng(${lat},${lon})
			});
			infowindow = new google.maps.InfoWindow({
				content:
				\"${direc}\"
			});
			infowindow.open(map,marker);
			markers.push(marker);";
			$clat = $lat;
			$clon = $lon;
			$zoon = 15;

		}else{
			$markplace='';
			$sql     = 'SELECT
				MAX(latitud)  AS mala,
				MIN(latitud)  AS mila,
				MAX(longitud) AS malo,
				MIN(longitud) AS milo
				FROM scli AS a ';
			if(!empty($ruta)){
				$sql .= 'JOIN sclitrut AS b ON a.cliente=b.cliente AND b.ruta='.$this->db->escape($ruta);
			}
			$sql .= 'WHERE latitud IS NOT NULL AND longitud IS NOT NULL';
			$arr_lat = $this->datasis->damerow($sql);
			if(!empty($arr_lat)){
				$mala = floatval($arr_lat['mala']);
				$mila = floatval($arr_lat['mila']);
				$malo = floatval($arr_lat['malo']);
				$milo = floatval($arr_lat['milo']);

				if($mala!=$mila){
					$clat = $mila+(($mala-$mila)/2);
				}else{
					$clat = $mila;
				}

				if($milo!=$malo){
					$clon = $milo+(($malo-$milo)/2);
				}else{
					$clon = $milo;
				}
				$zoon = 10;
			}

			if($clat+$clon==0){
				$clat = 6.795535025719518;
				$clon = -66.1376953125;
				$zoon = 6;
			}
		}
		$gmapapikey=trim($this->datasis->traevalor('GMAPAPIKEY','Api Key google maps'));
		if(!empty($gmapapikey)){
			$gmapapikey="?key=${gmapapikey}";
		}else{
			$gmapapikey='';
		}

		$url = site_url('ventas/scli/ajaxcoor/'.$id);
		$mapscript=<<<MAPGO
		<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js${gmapapikey}"></script>
		<div style="overflow:hidden;height:500px;width:600px;">
			<div id="gmap_canvas" style="height:500px;width:600px;"></div>
			<style>#gmap_canvas img{max-width:none!important;background:none!important}</style>

		</div>
		<script type="text/javascript">
		var markers = [];

		function init_map(){
			var myOptions = {
				zoom:${zoon},
				center:new google.maps.LatLng(${clat},${clon}),
				mapTypeId: google.maps.MapTypeId.ROADMAP,
				mapTypeControl:true,
				scaleControl:true,
				streetViewControl:false,
			};

			map = new google.maps.Map(document.getElementById("gmap_canvas"), myOptions);

			google.maps.event.addListener(map, 'click', function(event) {
				placeMarker(event.latLng);
			});

			${markplace}

		}

		google.maps.event.addDomListener(window, 'load', init_map);

		function placeMarker(location) {
			for (var i = 0; i < markers.length; i++) {
				markers[i].setMap(null);
			}

			var marker = new google.maps.Marker({
				position: location,
				map: map,
			});
			var infowindow = new google.maps.InfoWindow({
				content: 'Lat.: ' + location.lat() +
				'<br>Long.: ' + location.lng()
			});
			$.post( "${url}", { 'lat': location.lat(), 'lon':location.lng()},function(data){
				if(data=="0")
				alert("Hubo un problema actualizando la data");
			});
			infowindow.open(map,marker);
			markers.push(marker);
		}
		</script>
MAPGO;

		$data = array();
		$data['content'] = $mapscript.'<p style="text-align:center">'.$direc.'</p>';
		$data['title']   = '<h1>Mapa cliente</h1>';
		$data['head']    = script('jquery.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	//Arregla la secuencia de las rutas
	function _securuta($ruta){
		$dbruta= $this->db->escape($ruta);
		$dia   = 0;
		$pos   = 1;
		$mSQL  = "SELECT id,ruta,dia,pos FROM sclitrut WHERE ruta=${dbruta} ORDER BY dia,pos";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			if($dia!=intval($row->dia)){
				$pos  = 1;
				$dia  = $row->dia;
			}

			if($pos!=intval($row->pos)){
				$sql = "UPDATE sclitrut SET pos=${pos} WHERE id=".$row->id;
				$this->db->simple_query($sql);
			}
			$pos++;
		}
	}

	//******************************************************************
	// Forma de Rutas
	function asociaform(){
		$i      = 1;
		$editar = "true";

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

/*
		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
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
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));
*/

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
		$grid->setViewRecords(false);
		$grid->setWidth('590');
		$grid->setHeight('280');

		$grid->setUrlget(site_url($this->url.'getasocia/'));
		$grid->setUrlput(site_url($this->url.'setasocia/'));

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

		function setselectvals(){
			$("#newapi'.$mgrid['gridname'].'_ilcancel").click();

			var rows = $("#newapi'.$mgrid['gridname'].'").getRowData();
			var val,ven;
			var $sel  = $("#rutactual");
			var actval= $sel.val();
			$sel.empty();
			$sel.append($("<option></option>").attr("value", "").text("Seleccione"));

		}
		';

		$msalida .= '</script>';
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	function getasocia(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sclicm');
		$response   = $grid->getData('sclicm', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	function setasocia(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'codigo';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sclicm WHERE codigo=".$this->db->escape($data['codigo'])));
				if($check == 0){
					$data['usuario'] = $this->secu->usuario();
					$data['estampa'] = date('Ymd');
					$data['hora']    = date('H:i:s');
					$this->db->insert('sclicm', $data);
					echo 'Registro Agregado';

					logusu('sclicm','Registro '.$data['codigo'].' INCLUIDO');
				}else{
					echo "Ya existe un registro con ese ${mcodp}: ".$data['codigo'];
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}
			$nuevo  = $data[$mcodp];
			unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('sclicm', $data);
			$dbnuevo=$this->db->escape($nuevo);
			logusu('sclicm','Vinculacion de Cliente  '.$nuevo.' MODIFICADO');
			echo "${mcodp} Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			$cm    = $this->datasis->dameval("SELECT ${mcodp} FROM sclicm WHERE id=${id}");
			$dbcm  = $this->db->escape($ruta);
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scli a WHERE a.cmatriz=${dbcm}"));
			if($check > 0){
				echo 'El Vinculo no puede ser eliminado; desvincule primero los clientes vinculados';
			}else{
				$this->db->query("DELETE FROM sclicm WHERE id=${id}");
				logusu('sclicm',"Vinculo ${cm} ELIMINADO");
				echo 'Vinculo Eliminado';
			}
		}
	}


	//******************************************************************
	// Sincroniza clientes con la principal
	function sincrosuc(){
		$dbsucu = $this->load->database('sucursal',TRUE);

		$campopr = $this->db->list_fields('scli');
		$camposu = $dbsucu->list_fields('scli');

		$dife  = array_diff($campopr, $camposu);
		// Trae los campos coincidentes
		if (!empty($dife)){
			$crear = $this->datasis->damereg('SHOW CREATE TABLE scli');
			$dbsucu->query('DROP TABLE scli');
			$dbsucu->query($crear['Create Table']);
		}

		$query = $this->db->query('SELECT * FROM scli');
		foreach($query->result_array() AS $row){
			$row['id'] = 0;
			$dbsucu->insert_ignore('scli',$row);
		}
		return;
	}


	//******************************************************************
	// Instalar
	function instalar(){
		$this->datasis->creaentmenus( 'SCLIOTR', 'cambiovd', 'Cambio de vendedor', 'Cambio de vendedor');
		$seniat=$this->db->escape('http://contribuyente.seniat.gob.ve/BuscaRif/BuscaRif.jsp');
		$mSQL  ="REPLACE INTO valores (nombre,valor,descrip) VALUES ('CONSULRIF',$seniat,'Pagina de consulta de rif del seniat')";
		$this->db->simple_query($mSQL);

		$campos = array();
		$fields = $this->db->field_data('scli');

		foreach ($fields as $field){
			$campos[]=$field->name;
		}

		if (!in_array('id',$campos)){
			$mSQL='ALTER TABLE `scli` DROP PRIMARY KEY, ADD UNIQUE `cliente` (`cliente`)';
			$this->db->simple_query($mSQL);
			$mSQL='ALTER TABLE `scli` ADD `id` INT AUTO_INCREMENT PRIMARY KEY';
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('sclibitalimit')){
			$mSQL='
			CREATE TABLE `sclibitalimit` (
				id         INT(11) NOT   NULL AUTO_INCREMENT,
				cliente    CHAR(5)       NULL DEFAULT NULL,
				credito    CHAR(1)       NULL DEFAULT NULL,
				creditoant CHAR(1)       NULL DEFAULT NULL,
				limite     BIGINT(20)    NULL DEFAULT NULL,
				limiteant  BIGINT(20)    NULL DEFAULT NULL,
				tolera     DECIMAL(9,2)  NULL DEFAULT NULL,
				toleraant  DECIMAL(9,2)  NULL DEFAULT NULL,
				maxtol     DECIMAL(9,2)  NULL DEFAULT NULL,
				maxtolant  DECIMAL(9,2)  NULL DEFAULT NULL,
				motivo     TEXT          NULL,
				formap     DECIMAL(9,0)  NULL DEFAULT NULL,
				formapsant DECIMAL(9,0)  NULL DEFAULT NULL,
				limdol     CHAR(1)       NULL DEFAULT NULL,
				tasadol    DECIMAL(12,2) NULL DEFAULT NULL,
				estampa    TIMESTAMP     NULL DEFAULT CURRENT_TIMESTAMP,
				usuario    VARCHAR(12)   NULL DEFAULT NULL,
				PRIMARY KEY (id),
				INDEX cliente (cliente)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if(!$this->db->field_exists('creditoant', 'sclibitalimit')){
			$mSQL='
			ALTER TABLE sclibitalimit
			ADD COLUMN creditoant CHAR(1)      NULL DEFAULT NULL AFTER credito,
			ADD COLUMN toleraant  DECIMAL(9,2) NULL DEFAULT NULL AFTER tolera,
			ADD COLUMN maxtolant  DECIMAL(9,2) NULL DEFAULT NULL AFTER maxtol,
			ADD COLUMN formap     INT(6)  NULL DEFAULT NULL AFTER maxtol,
			ADD COLUMN formapsant INT(6)       NULL DEFAULT NULL AFTER formap';
			$this->db->query($mSQL);
		}

		if(!$this->db->field_exists('limdol', 'sclibitalimit'))
			$this->db->query("ALTER TABLE sclibitalimit ADD COLUMN limdol CHAR(1) NULL DEFAULT NULL");

		if(!$this->db->field_exists('tasadol', 'sclibitalimit'))
			$this->db->query("ALTER TABLE sclibitalimit ADD COLUMN tasadol DECIMAL(12,2) NULL DEFAULT '0'");

		if(!in_array('credito',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN credito    CHAR(1)  NOT NULL DEFAULT "N" AFTER `limite`');
		if(!in_array('sucursal',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN sucursal   CHAR(2)      NULL DEFAULT NULL');
		if(!in_array('mmargen',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN mmargen    DECIMAL(7,2) NULL DEFAULT 0 COMMENT "Margen al Mayor"');
		if(!in_array('tolera',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN tolera     DECIMAL(9,2) NULL DEFAULT "0"');
		if(!in_array('maxtole',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN maxtole    DECIMAL(9,2) NULL DEFAULT "0"');
		if(!in_array('url',        $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN url        VARCHAR(120) NULL');


		if(!in_array('mfactura',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN mfactura   INT(11)       NULL DEFAULT "0"');

		if(!in_array('porppago1',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN porppago1   DECIMAL(10,2) NULL DEFAULT "0"');
		if(!in_array('diasppago1',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN diasppago1  INT(11)       NULL DEFAULT "0"');
		if(!in_array('porppago2',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN porppago2   DECIMAL(10,2) NULL DEFAULT "0"');
		if(!in_array('diasppago2',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN diasppago2  INT(11)       NULL DEFAULT "0"');
		if(!in_array('porppago3',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN porppago3   DECIMAL(10,2) NULL DEFAULT "0"');
		if(!in_array('diasppago3',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN diasppago3  INT(11)       NULL DEFAULT "0"');
		if(!in_array('porppago4',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN porppago4   DECIMAL(10,2) NULL DEFAULT "0"');
		if(!in_array('diasppago4',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN diasppago4  INT(11)       NULL DEFAULT "0"');

			// Arregla la vaina
		if(in_array('porppago', $campos)){
			$this->db->query('UPDATE scli SET porppago1=porppago, diasppago1=diasppago WHERE diasppago > 0');
			$this->db->query('ALTER TABLE scli DROP COLUMN porppago, DROP COLUMN diasppago');
		}
		
		if(!in_array('pin',        $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pin        VARCHAR(10)  NULL');
		if(!in_array('fb',         $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN fb         VARCHAR(120) NULL');
		if(!in_array('twitter',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN twitter    VARCHAR(120) NULL');
		if(!in_array('tiktok',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN tiktok     VARCHAR(120) NULL');
		if(!in_array('telegram',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN telegram   VARCHAR(120) NULL');
		if(!in_array('instagram',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN instagram  VARCHAR(120) NULL');
		if(!in_array('mercalib',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN mercalib    VARCHAR(50)  NULL DEFAULT NULL AFTER twitter');
		if(!in_array('upago',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN upago       VARCHAR(6)   NULL');
		if(!in_array('tarifa',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN tarifa      VARCHAR(15)  NULL');
		if(!in_array('tarimonto',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN tarimonto   FLOAT UNSIGNED NULL DEFAULT NULL COMMENT "unidades tributarias a cobrar por servicio"');
		if(!in_array('canticipo',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN canticipo   VARCHAR(15)   NULL DEFAULT NULL COMMENT "Cuenta contable de Anticipo"');
		if(!in_array('estado',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN estado      INT(11)       NULL DEFAULT 0 COMMENT "Estados o Entidades"');
		if(!in_array('municipio',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN municipio   INT(11)       NULL DEFAULT 0 COMMENT "Municipios"');
		if(!in_array('aniversario',$campos)) $this->db->query('ALTER TABLE scli ADD COLUMN aniversario DATE          NULL DEFAULT NULL');
		if(!in_array('registrado', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN registrado  DATE          NULL DEFAULT NULL AFTER aniversario');
		if(!in_array('longitud',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN longitud    FLOAT         NULL DEFAULT NULL');
		if(!in_array('latitud',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN latitud     FLOAT         NULL DEFAULT NULL');
		if(!in_array('fpago',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN fpago       VARCHAR(20)   NULL DEFAULT NULL');
		if(!in_array('sada',       $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN sada        VARCHAR(20)   NULL');
		if(!in_array('visita',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN visita      VARCHAR(40)   NULL');
		if(!in_array('diastole',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN diastole    INT(6)        NULL DEFAULT "0" COMMENT "Dias de tolerancia en el credito" AFTER `visita`');
		if(!in_array('aplicacion', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN aplicacion  VARCHAR(100)  NULL COMMENT "Aplicacion del producto"');
		if(!in_array('area',       $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN area        VARCHAR(100)  NULL COMMENT "Area de aplicacion"');
		if(!in_array('auxiliar',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN auxiliar    VARCHAR(6)    NULL DEFAULT NULL');
		if(!in_array('tipdescu',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN tipdescu    VARCHAR(6)    NULL DEFAULT NULL COMMENT "Tipos de Descuento"');
		if(!in_array('sicm',       $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN sicm        VARCHAR(20)   NULL COMMENT "Sistema integrado de control de Medicamentos"');
		if(!in_array('fechag',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN fechag      DATE          NULL COMMENT "Fecha de gestion de cobranza"');
		if(!in_array('emailnoti',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN emailnoti   VARCHAR(200)  NULL DEFAULT NULL AFTER `email`');
		if(!in_array('credivar',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN credivar    DECIMAL(6,2)  NULL DEFAULT NULL  DEFAULT \'0\'');
		if(!in_array('cpfac',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN cpfac       CHAR(1)       NULL DEFAULT "P" COMMENT "Condicion al ingresar los pedidos Pendiente, Temporal"');
		if(!in_array('limdol',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN limdol      CHAR(1)       NULL DEFAULT "N" COMMENT "Limite en Dolares (S/N)"');
		if(!in_array('limited',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN limited     DECIMAL(12,2) NULL DEFAULT NULL  DEFAULT "0"  COMMENT "Monto del limite en Dolares"');
		if(!in_array('cclave',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN cclave      VARCHAR(5)    NULL COMMENT "Cuenta Clave"');

		if(!in_array('pcobroe',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pcobroe    INT(11)       NULL DEFAULT 0 COMMENT "Lista de cobro por encomienda"');
		if(!in_array('pcobror',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pcobror    INT(11)       NULL DEFAULT 0 COMMENT "Lista de cobro por retiro"');
		if(!in_array('asesor',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN asesor     VARCHAR(5)    NULL COMMENT "Asesor comercial"');

		if(!in_array('segme',       $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN segme      VARCHAR(10)   NULL DEFAULT NULL COMMENT "Segmento"');

		// Accesos Remotos
		if(!in_array('login',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN login       VARCHAR(20)   NULL COMMENT "Login para entrar al portal de clientes"');
		if(!in_array('clave',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN clave       VARCHAR(50)   NULL COMMENT "clave para entrar al portal de clientes"');
		if(!in_array('web',        $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN web         VARCHAR(1)    NULL DEFAULT "N" COMMENT "Habilitar acceso a WEB"');
		if(!in_array('ftp',        $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN ftp         VARCHAR(1)    NULL DEFAULT "N" COMMENT "Habilitar acceso a FTP"');
		if(!in_array('ftpclave',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN ftpclave    VARCHAR(20)   NULL COMMENT "Clave de ftp"');

		// Datos dr Registros
		$this->db->query('ALTER TABLE scli MODIFY repre VARCHAR(50)');
		if(!in_array('registro',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN registro     VARCHAR(100) COMMENT "Registro Mercantil"');
		if(!in_array('r_domicilio', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN r_domicilio  VARCHAR(50)  COMMENT "Domicilio del Registro Mercantil"');
		if(!in_array('r_fecha',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN r_fecha      DATE         COMMENT "Fecha del Registro Mercantil"');
		if(!in_array('r_numero',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN r_numero     VARCHAR(50)  COMMENT "Numero del Registro Mercantil"');
		if(!in_array('r_tomo',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN r_tomo       VARCHAR(20)  COMMENT "Tomo del Registro Mercantil"');

		if(!in_array('ultima',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN ultima       VARCHAR(100) COMMENT "Ultima del Registro Mercantil"');
		if(!in_array('u_domicilio', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN u_domicilio  VARCHAR(50)  COMMENT "Ultima del Domicilio del Registro Mercantil"');
		if(!in_array('u_fecha',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN u_fecha      DATE         COMMENT "Ultima Fecha del Registro Mercantil"');
		if(!in_array('u_numero',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN u_numero     VARCHAR(50)  COMMENT "Ultima Numero del Registro Mercantil"');
		if(!in_array('u_tomo',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN u_tomo       VARCHAR(20)  COMMENT "Ultima Tomo del Registro Mercantil"');

		if(!in_array('repre1',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre1       VARCHAR(50)  COMMENT "Representante legal1"');
		if(!in_array('repre1_nlad', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre1_nlad  VARCHAR(20)  COMMENT "Nacionalidad Representante legal1"');
		if(!in_array('repre1_ci',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre1_ci    VARCHAR(20)  COMMENT "Cedula Representante legal1"');
		if(!in_array('repre1_rif',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre1_rif   VARCHAR(20)  COMMENT "RIF Representante legal1"');
		if(!in_array('repre1_mail', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre1_mail  VARCHAR(100) COMMENT "Email Representante legal1"');
		if(!in_array('repre1_tel',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre1_tel   VARCHAR(60)  COMMENT "Telefonos Representante legal1"');

		if(!in_array('repre2',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre2       VARCHAR(50)  COMMENT "Representante legal2"');
		if(!in_array('repre2_nlad', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre2_nlad  VARCHAR(20)  COMMENT "Nacionalidad Representante legal2"');
		if(!in_array('repre2_ci',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre2_ci    VARCHAR(20)  COMMENT "Cedula Representante legal2"');
		if(!in_array('repre2_rif',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre2_rif   VARCHAR(20)  COMMENT "RIF Representante legal2"');
		if(!in_array('repre2_mail', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre2_mail  VARCHAR(100) COMMENT "Email Representante legal2"');
		if(!in_array('repre2_tel',  $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN repre2_tel   VARCHAR(60)  COMMENT "Telefonos Representante legal2"');
		if(!in_array('moneda',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN moneda       VARCHAR(3)   DEFAULT "VES" COMMENT "Moneda de negociacion"');

		// Datos Estadisticos
		if(!in_array('pcant3m', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pcant3m DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Cantidad promedio mensual compras ultimos 3 meses"');
		if(!in_array('pmont3m', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pmont3m DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Monto promedio mensual compras ultimos 3 meses"');
		if(!in_array('pmond3m', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pmond3m DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Monto divisa promedio mensual compras ultimos 3 meses"');
		if(!in_array('ppago3m', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN ppago3m DECIMAL(10,2) NULL DEFAULT "0" COMMENT "Dias de pago promedio mensual compras ultimos 3 meses"');

		if(!in_array('pcant1m', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pcant1m DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Cantidad promedio mensual compras ultimos mes"');
		if(!in_array('pmont1m', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pmont1m DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Monto promedio mensual compras ultimos mes"');
		if(!in_array('pmond1m', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pmond1m DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Monto divisa promedio mensual compras ultimos mes"');
		if(!in_array('ppago1m', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN ppago1m DECIMAL(10,2) NULL DEFAULT "0" COMMENT "Dias de pago promedio mensual compras ultimos mes"');

		if(!in_array('pcant3g', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pcant3g DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Cantidad promedio mensual compras ultimos 3 meses por grupo"');
		if(!in_array('pmont3g', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pmont3g DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Monto promedio mensual compras ultimos 3 meses  por grupo"');
		if(!in_array('pmond3g', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pmond3g DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Monto divisa promedio mensual compras ultimos 3 meses por grupo"');
		if(!in_array('ppago3g', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN ppago3g DECIMAL(10,2) NULL DEFAULT "0" COMMENT "Dias de pago promedio mensual compras ultimos 3 meses por grupo"');

		if(!in_array('pcant1g', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pcant1g DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Cantidad promedio mensual compras ultimos mes por grupo"');
		if(!in_array('pmont1g', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pmont1g DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Monto promedio mensual compras ultimos mes por grupo"');
		if(!in_array('pmond1g', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN pmond1g DECIMAL(20,2) NULL DEFAULT "0" COMMENT "Monto divisa promedio mensual compras ultimos mes por grupo"');
		if(!in_array('ppago1g', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN ppago1g DECIMAL(10,2) NULL DEFAULT "0" COMMENT "Dias de pago promedio mensual compras ultimos mes por grupo"');

		if(!in_array('promfec', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN promfec DATE          NULL COMMENT "Ultimo calculo estadistico"');

		if(!in_array('prioridad',   $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN prioridad   CHAR(1)     NULL DEFAULT "0"  COMMENT "Prioridad del cliente VIP"');
		if(!in_array('preferencia', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN preferencia TEXT        NULL DEFAULT NULL COMMENT "Horario Preferido para entregas al cliente"');
		if(!in_array('segmento',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN segmento    CHAR(3)     NULL DEFAULT NULL COMMENT "Segmento del Cliente"');
		if(!in_array('cod',         $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN cod         VARCHAR(1)  NULL DEFAULT "N"  COMMENT "Requiere Autorizacion"');
		if(!in_array('modifi',      $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN modifi      TIMESTAMP   NULL DEFAULT current_timestamp() COMMENT "Ultimo cambio"');
		if(!in_array('cmatriz',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN cmatriz     VARCHAR(10) NULL DEFAULT NULL COMMENT "Casa Matriz"');
		if(!in_array('formafac',    $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN formafac    VARCHAR(10) NULL DEFAULT "" COMMENT "Formato de factura"');
		if(!in_array('ndpendi',     $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN ndpendi     VARCHAR(1)  NULL DEFAULT "N"  COMMENT "ND por indexacion quedan a pendiente"');

		// Tarifa
		if(!$this->db->table_exists('tarifa')){
			$mSQL='
			CREATE TABLE tarifa (
				tipo      VARCHAR(1)    NULL DEFAULT NULL,
				actividad VARCHAR(150)  NULL DEFAULT NULL,
				minimo    DECIMAL(10,3) NULL DEFAULT NULL,
				maximo    DECIMAL(10,3) NULL DEFAULT NULL,
				id        INT(10)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('sclibitalimit')){
			$mSQL='
			CREATE TABLE sclibitalimit (
				id         INT(11) NOT NULL AUTO_INCREMENT,
				cliente    CHAR(5)      NULL DEFAULT NULL,
				credito    CHAR(1)      NULL DEFAULT NULL,
				creditoant CHAR(1)      NULL DEFAULT NULL,
				limite     BIGINT(20)   NULL DEFAULT NULL,
				limiteant  BIGINT(20)   NULL DEFAULT NULL,
				tolera     DECIMAL(9,2) NULL DEFAULT NULL,
				toleraant  DECIMAL(9,2) NULL DEFAULT NULL,
				maxtol     DECIMAL(9,2) NULL DEFAULT NULL,
				maxtolant  DECIMAL(9,2) NULL DEFAULT NULL,
				motivo     TEXT         NULL,
				formap     DECIMAL(9,0) NULL DEFAULT NULL,
				formapsant DECIMAL(9,0) NULL DEFAULT NULL,
				estampa    TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP,
				usuario    VARCHAR(12)  NULL DEFAULT NULL,
			PRIMARY KEY (id),
			INDEX cliente (cliente)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('sclibitalimit');
		if(!in_array('diastole',$campos)){
			$mSQL="ALTER TABLE sclibitalimit ADD COLUMN diastole INT(6) NULL DEFAULT NULL AFTER `formapsant`, ADD COLUMN `diastoleant` INT(6) NULL DEFAULT NULL AFTER `diastole`";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('ciud');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE ciud DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE ciud ADD UNIQUE INDEX `ciudad` (`ciudad`)');
			$this->db->simple_query('ALTER TABLE ciud ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		if(!in_array('estado', $campos)) $this->db->query("ALTER TABLE ciud ADD COLUMN estado INT NULL DEFAULT 0 AFTER ciudad");


		if (!$this->db->table_exists('estado')) {
			$mSQL='
			CREATE TABLE IF NOT EXISTS estado (
				id          INT(10)   NOT         NULL AUTO_INCREMENT,
				codigo      INT(10)   NOT         NULL DEFAULT "0",
				entidad     VARCHAR(80) DEFAULT   NULL,
				capital     VARCHAR(80) DEFAULT   NULL,
				superficie  DECIMAL(10,2) DEFAULT NULL,
				poblacion   INT(11) DEFAULT       NULL,
				municipios  INT(11) DEFAULT       NULL,
				parroquias  INT(11) DEFAULT       NULL,
				PRIMARY KEY (id),
				UNIQUE KEY codigo (codigo)
			) ENGINE=MyISAM';
			$this->db->query($mSQL);

			$mSQL="
			INSERT INTO estado (id, codigo, entidad, capital, superficie, poblacion, municipios, parroquias) VALUES
				( 1, 22, 'AMAZONAS ',        'Puerto Ayacucho', 180145.00, 144398, 7, 23),
				( 2,  2, 'ANZOÁTEGUI',       'Barcelona', 43000.00, 1464578, 21, 49),
				( 3,  3, 'APURE',            'San Fernando de Apure', 76500.00, 458369, 7, 26),
				( 4,  4, 'ARAGUA',           'Maracay', 7014.00, 1627141, 18, 44),
				( 5,  5, 'BARINAS',          'Barinas', 35200.00, 814288, 12, 52),
				( 6,  6, 'BOLÍVAR ',         'Bolívar ', 238000.00, 1405064, 11, 44),
				( 7,  7, 'CARABOBO',         'Valencia ', 4650.00, 2239222, 14, 38),
				( 8,  8, 'COJEDES',          'San Carlos', 14800.00, 322843, 9, 15),
				( 9, 23, 'DELTA AMACURO',    'Tucupita', 40200.00, 167522, 4, 21),
				(26, 99, 'EMBAJADAS',        '', 0.00, 0, 0, 0),
				(11,  1, 'DISTRITO CAPITAL', 'Caracas', 433.00, 1933186, 1, 22),
				(12,  9, 'FALCÓN ',          'Coro ', 24800.00, 900211, 25, 78),
				(13, 10, 'GUÁRICO',          'San Juan de los Morros ', 64986.00, 746174, 15, 38),
				(14, 11, 'LARA ',            'Barquisimeto', 19800.00, 1769763, 9, 58),
				(15, 12, 'MÉRIDA',           'Mérida', 11300.00, 826720, 23, 55),
				(16, 13, 'MIRANDA',          'Los Teques', 7950.00, 2665596, 21, 31),
				(17, 14, 'MONAGAS ',         'Maturín ', 28900.00, 901161, 13, 67),
				(18, 15, 'NUEVA ESPARTA ',   'La Asunción', 1150.00, 490494, 11, 11),
				(19, 16, 'PORTUGUESA',       'Guanare ', 15200.00, 875000, 14, 27),
				(20, 17, 'SUCRE ',           'Cumaná ', 11800.00, 892990, 15, 55),
				(21, 18, 'TÁCHIRA ',         'San Cristóbal', 11100.00, 1163593, 29, 93),
				(22, 19, 'TRUJILLO ',        'Trujillo ', 7400.00, 684555, 20, 38),
				(23, 24, 'VARGAS ',          'La Guaira ', 1496.00, 352087, 1, 11),
				(24, 20, 'YARACUY ',         'San Felipe ', 7100.00, 599345, 14, 7),
				(25, 21, 'ZULIA ',           'Maracaibo ', 63100.00, 3703640, 21, 106),
				(27, 98, 'FRONTERA',         '', 0.00, 0, 0, 0);";
			$this->db->query($mSQL);
		}


		if (!$this->db->table_exists('municipios')) {
			$mSQL='
			CREATE TABLE IF NOT EXISTS municipios (
				id          INT(10) NOT   NULL AUTO_INCREMENT,
				entidad     INT(10)       NULL DEFAULT NULL,
				codigo      INT(10)       NULL DEFAULT NULL,
				municipio   VARCHAR(80)   NULL DEFAULT NULL,
				capital     VARCHAR(80)   NULL DEFAULT NULL,
				region      VARCHAR(100)  NULL DEFAULT NULL,
				superficie  DECIMAL(10,2) NULL DEFAULT NULL,
				poblacion   INT(11)       NULL DEFAULT NULL,
				parroquias  INT(11)       NULL DEFAULT NULL,
				PRIMARY KEY (id),
				UNIQUE INDEX municipio (entidad, codigo)
			)
			ENGINE=MyISAM  ';
			$this->db->query($mSQL);

			$mSQL="
			INSERT INTO municipios (entidad, codigo, municipio) VALUES
				( 1, 1, 'LIBERTADOR'),( 2, 1, 'ANACO'),( 2, 2, 'ARAGUA'),( 2, 3, 'SIMON BOLIVAR'),( 2, 4, 'MANUEL EZEQUIEL BRUZUAL'),( 2, 5, 'FRANCISCO DEL CARMEN CAJIGAL'),( 2, 6, 'PEDRO MARIA FREITES'),( 2, 7, 'INDEPENDENCIA'),
				( 2, 8, 'LIBERTAD'),( 2, 9, 'FRANCISCO DE MIRANDA'),( 2, 10, 'JOSE GREGORIO MONAGAS'),( 2, 11, 'FERNANDO PEÃƒâ€˜ALVER'),( 2, 12, 'SIMON RODRIGUEZ'),( 2, 13, 'JUAN ANTONIO SOTILLO'),( 2, 14, 'SAN JOSE DE GUANIPA'),
				( 2, 15, 'GUANTA'),( 2, 16, 'PIRITU'),( 2, 17, 'DIEGO BAUTISTA U'),( 2, 18, 'FRANCISCO DEL CARMEN  CARVAJAL'),( 2, 19, 'SANTA ANA'),( 2, 20, 'MC GREGOR'),( 2, 21, 'SAN JUAN CAPISTRANO'),( 3, 1, 'ACHAGUAS'),( 3, 2, 'MU#OZ'),
				( 3, 3, 'PAEZ'),( 3, 4, 'PEDRO CAMEJO'),( 3, 5, 'ROMULO GALLEGOS'),( 3, 6, 'SAN FERNANDO'),( 3, 7, 'BIRUACA'),( 4, 1, 'GIRARDOT'),( 4, 2, 'SANTIAGO MARI#O'),( 4, 3, 'JOSE FELIX RIVAS'),( 4, 4, 'SAN CASIMIRO'),( 4, 5, 'SAN SEBASTIAN'),
				( 4, 6, 'SUCRE'),( 4, 7, 'URDANETA'),( 4, 8, 'ZAMORA'),( 4, 9, 'LIBERTADOR'),( 4, 10, 'JOSE ANGEL LAMAS'),( 4, 11, 'BOLIVAR'),( 4, 12, 'SANTOS MICHELENA'),( 4, 13, 'MARIO B IRAGORRY'),( 4, 14, 'TOVAR'),( 4, 15, 'CAMATAGUA'),
				( 4, 16, 'JOSE R REVENGA'),( 4, 17, 'FRANCISCO LINARES A.'),( 4, 18, 'OCUMARE D LA COSTA DE ORO'),( 5, 1, 'ARISMENDI'),( 5, 2, 'BARINAS'),( 5, 3, 'BOLIVAR'),( 5, 4, 'EZEQUIEL ZAMORA'),( 5, 5, 'OBISPOS'),( 5, 6, 'PEDRAZA'),( 5, 7, 'ROJAS'),
				( 5, 8, 'SOSA'),( 5, 9, 'ALBERTO ARVELO T'),( 5, 10, 'A JOSE DE SUCRE'),( 5, 11, 'CRUZ PAREDES'),( 5, 12, 'ANDRES E. BLANCO'),( 6, 1, 'CARONI'),( 6, 2, 'CEDE#O'),( 6, 3, 'HERES'),( 6, 4, 'PIAR'),( 6, 5, 'ROSCIO'),( 6, 6, 'SUCRE'),
				( 6, 7, 'SIFONTES'),( 6, 8, 'RAUL LEONI'),( 6, 9, 'GRAN SABANA'),( 6, 10, 'EL CALLAO'),( 6, 11, 'MP.PADRE PEDRO CHIEN'),( 7, 1, 'BEJUMA'),( 7, 2, 'CARLOS ARVELO'),( 7, 3, 'DIEGO IBARRA'),( 7, 4, 'GUACARA'),( 7, 5, 'MONTALBAN'),
				( 7, 6, 'JUAN JOSE MORA'),( 7, 7, 'PUERTO CABELLO'),( 7, 8, 'SAN JOAQUIN'),( 7, 9, 'VALENCIA'),( 7, 10, 'MIRANDA'),( 7, 11, 'LOS GUAYOS'),( 7, 12, 'NAGUANAGUA'),( 7, 13, 'SAN DIEGO'),( 7, 14, 'LIBERTADOR'),( 8, 1, 'ANZOATEGUI'),
				( 8, 2, 'FALCON'),( 8, 3, 'GIRARDOT'),( 8, 4, 'MP PAO SN J BAUTISTA'),( 8, 5, 'RICAURTE'),( 8, 6, 'SAN CARLOS'),( 8, 7, 'TINACO'),( 8, 8, 'LIMA BLANCO'),( 8, 9, 'ROMULO GALLEGOS'),( 9, 1, 'ACOSTA'),( 9, 2, 'BOLIVAR'),( 9, 3, 'BUCHIVACOA'),
				( 9, 4, 'CARIRUBANA'),( 9, 5, 'COLINA'),( 9, 6, 'DEMOCRACIA'),( 9, 7, 'FALCON'),( 9, 8, 'FEDERACION'),( 9, 9, 'MAUROA'),( 9, 10, 'MIRANDA'),( 9, 11, 'PETIT'),( 9, 12, 'SILVA'),( 9, 13, 'ZAMORA'),( 9, 14, 'DABAJURO'),( 9, 15, 'MONS. ITURRIZA'),
				( 9, 16, 'LOS TAQUES'),( 9, 17, 'PIRITU'),( 9, 18, 'UNION'),( 9, 19, 'SAN FRANCISCO'),( 9, 20, 'JACURA'),( 9, 21, 'CACIQUE MANAURE'),( 9, 22, 'PALMA SOLA'),( 9, 23, 'SUCRE'),( 9, 24, 'URUMACO'),( 9, 25, 'TOCOPERO'),(10, 1, 'INFANTE'),(10, 2, 'MELLADO'),
				(10, 3, 'MIRANDA'),(10, 4, 'MONAGAS'),(10, 5, 'RIBAS'),(10, 6, 'ROSCIO'),(10, 7, 'ZARAZA'),(10, 8, 'CAMAGUAN'),(10, 9, 'MP.S JOSE DE GUARIBE'),(10, 10, 'LAS MERCEDES'),(10, 11, 'EL SOCORRO'),(10, 12, 'ORTIZ'),(10, 13, 'S MARIA DE IPIRE'),(10, 14, 'CHAGUARAMAS'),
				(10, 15, 'MP.SAN GERONIMO DE G'),(11, 1, 'CRESPO'),(11, 2, 'IRIBARREN'),(11, 3, 'JIMENEZ'),(11, 4, 'MORAN'),(11, 5, 'PALAVECINO'),(11, 6, 'TORRES'),
				(11, 7, 'URDANETA'),(11, 8, 'ANDRES E BLANCO'),(11, 9, 'SIMON PLANAS'),(12, 1, 'ALBERTO ADRIANI'),(12, 2, 'ANDRES BELLO'),(12, 3, 'ARZOBISPO CHACON'),
				(12, 4, 'CAMPO ELIAS'),(12, 5, 'GUARAQUE'),(12, 6, 'JULIO CESAR SALAS'),(12, 7, 'JUSTO BRICE#O'),(12, 8, 'LIBERTADOR'),
				(12, 9, 'SANTOS MARQUINA'),(12, 10, 'MIRANDA'),(12, 11, 'ANTONIO PINTO S.'),(12, 12, 'MP.OB. RAMOS DE LORA'),(12, 13, 'CARACCIOLO PARRA'),
				(12, 14, 'MP.CARDENAL QUINTERO'),(12, 15, 'PUEBLO LLANO'),(12, 16, 'RANGEL'),(12, 17, 'RIVAS DAVILA'),(12, 18, 'SUCRE'),
				(12, 19, 'TOVAR'),(12, 20, 'TULIO F CORDERO'),(12, 21, 'PADRE NOGUERA'),(12, 22, 'ARICAGUA'),(12, 23, 'ZEA'),(13, 1, 'ACEVEDO'),
				(13, 2, 'BRION'),(13, 3, 'GUAICAIPURO'),(13, 4, 'INDEPENDENCIA'),(13, 5, 'LANDER'),(13, 6, 'PAEZ'),(13, 7, 'PAZ CASTILLO'),(13, 8, 'PLAZA'),(13, 9, 'SUCRE'),(13, 10, 'URDANETA'),(13, 11, 'ZAMORA'),(13, 12, 'CRISTOBAL ROJAS'),
				(13, 13, 'LOS SALIAS'),(13, 14, 'ANDRES BELLO'),(13, 15, 'SIMON BOLIVAR'),(13, 16, 'BARUTA'),(13, 17, 'CARRIZAL'),(13, 18, 'CHACAO'),
				(13, 19, 'EL HATILLO'),(13, 20, 'BUROZ'),(13, 21, 'PEDRO GUAL'),(14, 1, 'ACOSTA'),(14, 2, 'BOLIVAR'),(14, 3, 'CARIPE'),(14, 4, 'CEDE#O'),(14, 5, 'EZEQUIEL ZAMORA'),(14, 6, 'LIBERTADOR'),(14, 7, 'MATURIN'),(14, 8, 'PIAR'),
				(14, 9, 'PUNCERES'),(14, 10, 'SOTILLO'),(14, 11, 'AGUASAY'),(14, 12, 'SANTA BARBARA'),(14, 13, 'URACOA'),(15, 1, 'ARISMENDI'),
				(15, 2, 'DIAZ'),(15, 3, 'GOMEZ'),(15, 4, 'MANEIRO'),(15, 5, 'MARCANO'),(15, 6, 'MARI#O'),(15, 7, 'MP.PENIN. DE MACANAO'),
				(15, 8, 'MP.VILLALBA(I.COCHE)'),(15, 9, 'TUBORES'),(15, 10, 'MP.ANTOLIN DEL CAMPO'),(15, 11, 'GARCIA'),(16, 1, 'ARAURE'),
				(16, 2, 'ESTELLER'),(16, 3, 'GUANARE'),(16, 4, 'GUANARITO'),(16, 5, 'OSPINO'),(16, 6, 'PAEZ'),(16, 7, 'SUCRE'),(16, 8, 'TUREN'),(16, 9, 'M.JOSE V DE UNDA'),(16, 10, 'AGUA BLANCA'),(16, 11, 'PAPELON'),
				(16, 12, 'MP.GENARO BOCONOITO'),(16, 13, 'MP.S RAFAEL DE ONOTO'),(16, 14, 'SANTA ROSALIA'),(17, 1, 'ARISMENDI'),(17, 2, 'BENITEZ'),(17, 3, 'BERMUDEZ'),
				(17, 4, 'CAJIGAL'),(17, 5, 'MARI#O'),(17, 6, 'MEJIA'),(17, 7, 'MONTES'),(17, 8, 'RIBERO'),(17, 9, 'SUCRE'),
				(17, 10, 'VALDEZ'),(17, 11, 'ANDRES E BLANCO'),(17, 12, 'LIBERTADOR'),(17, 13, 'ANDRES MATA'),(17, 14, 'BOLIVAR'),(17, 15, 'CRUZ S ACOSTA'),
				(18, 1, 'AYACUCHO'),(18, 2, 'BOLIVAR'),(18, 3, 'INDEPENDENCIA'),(18, 4, 'CARDENAS'),(18, 5, 'JAUREGUI'),(18, 6, 'JUNIN'),
				(18, 7, 'LOBATERA'),(18, 8, 'SAN CRISTOBAL'),(18, 9, 'URIBANTE'),(18, 10, 'CORDOBA'),(18, 11, 'GARCIA DE HEVIA'),(18, 12, 'GUASIMOS'),
				(18, 13, 'MICHELENA'),(18, 14, 'LIBERTADOR'),(18, 15, 'PANAMERICANO'),(18, 16, 'MP.PEDRO MARIA URE#A'),(18, 17, 'SUCRE'),(18, 18, 'ANDRES BELLO'),
				(18, 19, 'FERNANDEZ FEO'),(18, 20, 'LIBERTAD'),(18, 21, 'SAMUEL MALDONADO'),(18, 22, 'SEBORUCO'),(18, 23, 'ANTONIO ROMULO C'),
				(18, 24, 'FCO DE MIRANDA'),(18, 25, 'JOSE MARIA VARGA'),(18, 26, 'RAFAEL URDANETA'),(18, 27, 'SIMON RODRIGUEZ'),(18, 28, 'TORBES'),
				(18, 29, 'SAN JUDAS TADEO'),(19, 1, 'RAFAEL RANGEL'),(19, 2, 'BOCONO'),(19, 3, 'CARACHE'),(19, 4, 'ESCUQUE'),
				(19, 5, 'TRUJILLO'),(19, 6, 'URDANETA'),(19, 7, 'VALERA'),(19, 8, 'CANDELARIA'),(19, 9, 'MIRANDA'),(19, 10, 'MONTE CARMELO'),(19, 11, 'MOTATAN'),(19, 12, 'PAMPAN'),(19, 13, 'MP.S RAFAEL CARVAJAL'),(19, 14, 'SUCRE'),(19, 15, 'ANDRES BELLO'),
				(19, 16, 'BOLIVAR'),(19, 17, 'JOSE F M CA#IZAL'),(19, 18, 'JUAN V CAMPO ELI'),(19, 19, 'LA CEIBA'),(19, 20, 'PAMPANITO'),(20, 1, 'BOLIVAR'),
				(20, 2, 'BRUZUAL'),(20, 3, 'NIRGUA'),(20, 4, 'SAN FELIPE'),(20, 5, 'SUCRE'),(20, 6, 'URACHICHE'),(20, 7, 'PE#A'),
				(20, 8, 'MP.JOSE ANTONIO PAEZ'),(20, 9, 'LA TRINIDAD'),(20, 10, 'COCOROTE'),(20, 11, 'INDEPENDENCIA'),(20, 12, 'ARISTIDES BASTID'),(20, 13, 'MANUEL MONGE'),
				(20, 14, 'VEROES'),(21, 1, 'BARALT'),(21, 2, 'SANTA RITA'),(21, 3, 'COLON'),(21, 4, 'MARA'),(21, 5, 'MARACAIBO'),
				(21, 6, 'MIRANDA'),(21, 7, 'PAEZ'),(21, 8, 'MACHIQUES DE P'),(21, 9, 'SUCRE'),(21, 10, 'LA CA#ADA DE U.'),(21, 11, 'LAGUNILLAS'),(21, 12, 'CATATUMBO'),(21, 13, 'M/ROSARIO DE PERIJA'),(21, 14, 'CABIMAS'),(21, 15, 'MP.VALMORE RODRIGUEZ'),(21, 16, 'JESUS E LOSSADA'),
				(21, 17, 'ALMIRANTE P'),(21, 18, 'SAN FRANCISCO'),(21, 19, 'JESUS M SEMPRUN'),(21, 20, 'FRANCISCO J PULG'),	(21, 21, 'SIMON BOLIVAR'),(22, 1, 'ATURES'),
				(22, 2, 'ATABAPO'),(22, 3, 'MAROA'),(22, 4, 'RIO NEGRO'),(22, 5, 'AUTANA'),(22, 6, 'MANAPIARE'),(22, 7, 'ALTO ORINOCO'),
				(23, 1, 'TUCUPITA'),(23, 2, 'PEDERNALES'),(23, 3, 'ANTONIO DIAZ'),(23, 4, 'CASACOIMA'),(24, 1, 'VARGAS'),(99, 1, 'ANTIGUA Y BARBUDA'),(99, 2, 'ARABIA SAUDITA'),(99, 3, 'ARGELIA'),(99, 4, 'ARGENTINA'),(99, 5, 'AUSTRALIA'),(99, 6, 'AUSTRIA'),(99, 7, 'BARBADOS'),(99, 8, 'BELGICA'),(99, 9, 'BELICE'),(99, 10, 'BOLIVIA'),(99, 11, 'BRASIL'),(99, 12, 'BULGARIA'),
				(99, 13, 'CANADA'),(99, 14, 'CHECOLOVAQUIA'),(99, 15, 'CHILE'),(99, 16, 'CHINA'),(99, 17, 'COLOMBIA'),(99, 18, 'COREA'),
				(99, 19, 'COSTA RICA'),(99, 20, 'CUBA'),(99, 21, 'DINAMARCA'),(99, 22, 'DOMINICA'),(99, 23, 'ECUADOR'),(99, 24, 'EGIPTO'),
				(99, 25, 'EL SALVADOR'),(99, 26, 'ESPA#A'),(99, 27, 'USA'),(99, 28, 'RUSIA'),(99, 29, 'FILIPINAS'),(99, 30, 'FINLANDIA'),
				(99, 31, 'FRANCIA'),(99, 32, 'GRAN BRETA#A'),(99, 33, 'GRECIA'),(99, 34, 'GUATEMALA'),(99, 35, 'GUAYANA'),(99, 36, 'HAITI'),
				(99, 37, 'HONDURAS'),(99, 38, 'HUNGRIA'),(99, 39, 'INDIA'),(99, 40, 'INDONESIA'),(99, 41, 'IRAK'),(99, 42, 'ISRAEL'),
				(99, 43, 'ITALIA'),(99, 44, 'JAMAICA'),(99, 45, 'JAPON'),(99, 46, 'KENIA'),(99, 47, 'KUWAIT'),(99, 48, 'LIBANO'),(99, 49, 'LIBIA'),(99, 50, 'MALASIA'),(99, 51, 'MARRUECOS'),(99, 52, 'MEXICO'),(99, 53, 'NAMIBIA'),(99, 54, 'NICARAGUA'),
				(99, 55, 'NIGERIA'),(99, 56, 'NORUEGA'),(99, 57, 'PAISES BAJOS'),(99, 58, 'PANAMA'),(99, 59, 'PARAGUAY'),(99, 60, 'PERU'),
				(99, 61, 'POLONIA'),(99, 62, 'PORTUGAL'),(99, 63, 'REPUBLICA DOMINICANA'),(99, 64, 'ALEMANIA'),(99, 65, 'IRAN'),(99, 66, 'RUMANIA'),
				(99, 67, 'SAN KITTS Y NEVIS'),(99, 68, 'SAN VICENTE Y LAS GR'),(99, 70, 'SIRIA'),(99, 71, 'SUDAFRICA'),(99, 72, 'SUECIA'),(99, 73, 'SUIZA'),
				(99, 74, 'SURINAME'),(99, 75, 'TRINIDAD Y TOBAGO'),(99, 76, 'TURQUIA'),(99, 77, 'URUGUAY'),(99, 78, 'GRENADA'),(99, 79, 'SANTA LUCIA'),
				(98, 3, 'FRONTERA'),(98, 6, 'FRONTERA'),(98, 7, 'FRONTERA'),(98, 9, 'FRONTERA'),(98, 15, 'FRONTERA'),(98, 18, 'FRONTERA'),(98, 21, 'FRONTERA'),(98, 22, 'FRONTERA'),(98, 23, 'FRONTERA'),(98, 24, 'FRONTERA'),(99, 69, 'FRONTERA'),(99, 80, 'FRONTERA'),(99, 81, 'FRONTERA'),(99, 82, 'FRONTERA'),(99, 83, 'FRONTERA'),(99, 84, 'FRONTERA'),(99, 85, 'FRONTERA'),(99, 86, 'FRONTERA'),(99, 87, 'FRONTERA'),(99, 88, 'FRONTERA'),(99, 89, 'FRONTERA'),(99, 90, 'FRONTERA'),(99, 91, 'FRONTERA'),(99, 92, 'FRONTERA'),(99, 93, 'FRONTERA'),(99, 94, 'FRONTERA'),(99, 95, 'FRONTERA'),(99, 96, 'FRONTERA'),(99, 97, 'FRONTERA'),(99, 98, 'FRONTERA');
			";
			$this->db->query($mSQL);
		}


		if (!$this->db->table_exists('sclirut')) {
			$mSQL='
			CREATE TABLE sclirut (
				id      INT(11)    NOT NULL AUTO_INCREMENT,
				ruta    VARCHAR(5) DEFAULT NULL,
				vende   VARCHAR(5) DEFAULT NULL,
				tipo    CHAR(1)    DEFAULT NULL,
				descrip CHAR(100)  DEFAULT NULL,
			PRIMARY KEY (id),
			UNIQUE INDEX ruta (ruta)
			) 
			ENGINE=MyISAM
			COMMENT="Detalle rutas de clientes"';
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('sclitrut')) {
			$mSQL='
			CREATE TABLE sclitrut (
				id      INT(11) NOT NULL AUTO_INCREMENT,
				cliente VARCHAR(5)  NULL DEFAULT NULL,
				ruta    VARCHAR(5)  NULL DEFAULT NULL,
				dia     CHAR(1)     NULL DEFAULT NULL,
				pos     INT(11)     NULL DEFAULT NULL,
			PRIMARY KEY (id),
			UNIQUE INDEX cliente_ruta_dia (cliente, ruta, dia),
			INDEX cliente_ruta (cliente, ruta)
			)
			COMMENT="Rutas de clientes"
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('sclifusion')){
			$mSQL  = '
			CREATE TABLE sclifusion (
				id       INT(10)     NOT NULL AUTO_INCREMENT,
				anterior VARCHAR(15) NOT NULL,
				nuevo    VARCHAR(15) NOT NULL,
				usuario  VARCHAR(15) NOT NULL,
				fecha    TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			)
			ENGINE=MyISAM';
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('sclitrut');
		if(!in_array('pos', $campos)){
			$mSQL="ALTER TABLE `sclitrut` ADD COLUMN `pos` INT NULL DEFAULT NULL AFTER `dia`";
			$this->db->query($mSQL);

			$pos   = 0;
			$ruta  = $dia = '';
			$mSQL  = 'SELECT id,ruta,dia,pos FROM sclitrut ORDER BY ruta,dia';
			$query = $this->db->query($mSQL);
			foreach($query->result() as $row){
				if($ruta!=$row->ruta || $dia!=$row->dia){
					$pos  = 1;
					$ruta = $row->ruta;
					$dia  = $row->dia;
				}
				$sql = "UPDATE sclitrut SET pos=${pos} WHERE id=".$row->id;
				$this->db->simple_query($sql);
				$pos++;
			}
		}

		if(!$this->db->table_exists('sclicuent')){
			$mSQL='
			CREATE TABLE sclicuent (
				id      INT(11) NOT NULL AUTO_INCREMENT,
				cliente CHAR(5)     NULL DEFAULT NULL,
				banco   CHAR(3)     NULL DEFAULT NULL,
				cuenta  VARCHAR(30) NULL DEFAULT NULL,
				tipo    CHAR(1)     NULL DEFAULT NULL COMMENT "Cheque, Transferencia o Ambos",
			PRIMARY KEY (id),
			INDEX cliente (cliente)
			)
			ENGINE=MyISAM';
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('sclisucu')){
			$mSQL='
			CREATE TABLE sclisucu (
				id       INT(11)  NOT NULL AUTO_INCREMENT,
				cliente  CHAR(5)      NULL DEFAULT NULL,
				nombre   VARCHAR(100) NULL DEFAULT NULL,
				direc    TEXT         NULL,
				telefono VARCHAR(50)  NULL DEFAULT NULL,
				ciudad   VARCHAR(40)  NULL DEFAULT NULL,
				estado   INT(11)      NULL DEFAULT NULL,
				vendedor VARCHAR(5)   NULL DEFAULT NULL,
			PRIMARY KEY (id),
			INDEX cliente (cliente)
			)
			COMMENT="Sucursal de clientes"';
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('scliseg')){
			$mSQL='
			CREATE TABLE scliseg (
				id        INT(11)   NOT NULL AUTO_INCREMENT,
				segmento  VARCHAR(10)   NULL DEFAULT NULL,
				descrip   CHAR(100)     NULL DEFAULT NULL,
				desde     INT(11)       NULL DEFAULT NULL,
				hasta     INT(11)       NULL DEFAULT NULL,
				descvol   DECIMAL(10,2) NULL DEFAULT NULL,
				PRIMARY KEY (id),
				UNIQUE INDEX ruta (segmento)
			)
			COMMENT="Segmento de clientes"
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('scliuser')) {
			$mSQL='
			CREATE TABLE scliuser (
				id        INT(11)     NOT NULL AUTO_INCREMENT,
				cliente   VARCHAR(5)  NOT NULL DEFAULT "",
				clave     VARCHAR(50)     NULL DEFAULT NULL COMMENT "clave para entrar al portal de clientes",
				web       VARCHAR(1)      NULL DEFAULT "N"  COMMENT "Habilitar acceso a WEB",
				us_codigo VARCHAR(12)     NULL DEFAULT NULL COMMENT "Codigo de usuario",
			PRIMARY KEY (id),
			UNIQUE INDEX cliente (cliente)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('scliuser');
		if(!in_array('us_codigo', $campos)) $this->db->query('ALTER TABLE scliuser ADD COLUMN us_codigo VARCHAR(12) NULL DEFAULT NULL AFTER web');


		if(!$this->db->table_exists('sclicontacto')){
			$mSQL='
			CREATE TABLE sclicontacto (
				id       INT(11) NOT NULL AUTO_INCREMENT,
				cliente  CHAR(5) NULL DEFAULT NULL,
				contacto VARCHAR(100) NULL DEFAULT NULL,
				depto    CHAR(1) NULL DEFAULT NULL COMMENT "Compra, Cobranza, WP o Todos",
				telefono VARCHAR(11) NULL DEFAULT NULL,
			PRIMARY KEY (id),
			INDEX cliente (cliente)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		//ALTER TABLE `sclitrut` DROP INDEX `unico`, ADD INDEX `unico` (`cliente`, `ruta`);
		//ALTER TABLE `sclitrut` ADD UNIQUE INDEX `cliente_ruta_dia` (`cliente`, `ruta`, `dia`);

		if(!$this->db->table_exists('sclipenco')){
			$mSQL='
			CREATE TABLE sclipenco (
				id      INT(11) NOT   NULL AUTO_INCREMENT,
				titulo  VARCHAR(50)   NULL DEFAULT NULL,
				porcen  DECIMAL(10,2) NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('sclipreti')){
			$mSQL='
			CREATE TABLE sclipreti (
				id     INT(11) NOT   NULL AUTO_INCREMENT,
				titulo VARCHAR(50)   NULL DEFAULT NULL ,
				porcen DECIMAL(10,2) NULL DEFAULT NULL ,
				PRIMARY KEY (id)
			)ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		$mSQL='
		ALTER TABLE scli
		CHANGE COLUMN rifci  rifci  VARCHAR(15) NULL DEFAULT NULL AFTER porcomi,
		CHANGE COLUMN riffis riffis VARCHAR(15) NULL DEFAULT NULL AFTER nomfis';
		$this->db->simple_query($mSQL);

		if (!$this->db->table_exists('sclicm')) {
			$mSQL='
			CREATE TABLE sclicm (
				 codigo   VARCHAR(10) NULL DEFAULT NULL,
				 nombre   VARCHAR(50) NULL DEFAULT NULL,
				 observa  TEXT        NULL DEFAULT NULL,
				 usuario  VARCHAR(12) NULL DEFAULT NULL,
				 estampa  DATE        NULL DEFAULT NULL,
				 hora     VARCHAR(8)  NULL DEFAULT NULL,
				 id       INT(11)     NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			UNIQUE INDEX `codigo` (codigo)
			)
			COMMENT="Grupos de clientes, consorcios, franquicias etc"
			ENGINE=MyISAM
			';
			$this->db->query($mSQL);
		}
	}
}
