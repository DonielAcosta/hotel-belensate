<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Spre extends Controller {
	var $mModulo = 'SPRE';
	var $titp    = 'Presupuestos';
	var $tits    = 'Presupuestos';
	var $url     = 'ventas/spre/';
	var $_url    = '';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SPRE', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 900, 650, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$WpAdic = "
		<tr><td>
			<div class=\"anexos\">
			<table cellpadding='0' cellspacing='0' style='width:90%;align:center;'>
				<tr>";

		if($this->datasis->sidapuede('SPRE','BORR_REG%' )){
			$WpAdic .= "
					<td colspan='2'>
						<table style='width:100%;border-collapse:collapse;padding:0px;'><tr>
							<td>
								<div class='botones'>
								<a style='text-align:left;vertical-align:top;width:85px;' href='#' id='boton1'>
								".img(array('src' =>"assets/default/images/print.png", 'height'=>15, 'alt'=>'Imprimir','title'=>'Imprimir', 'border'=>'0'))."
								Impr.</a>
							</td><td>
								<div class='botones'>
								<a style='text-align:left;vertical-align:top;width:97px;' href='#' id='baprobar'>
								".img(array('src' =>"assets/default/images/check.png", 'height'=>15, 'alt'=>'Aprobar','title'=>'Aprobar', 'border'=>'0'))."Aprobar
								</a></div>
							</td>
						</tr></table>
					</td>
			";
		} else {
			$WpAdic .= "
					<td style='vertical-align:center;border:1px solid #AFAFAF;'><div class='botones'>".img(array('src' =>'assets/default/images/print.png', 'height'=>28, 'alt'=>'Imprimir','title'=>'Imprimir', 'border'=>'0'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:158px;text-align:left;vertical-align:top;' href='#' id='boton1'>Imprimir</a></div></td>";
		}

		$WpAdic .= "
				</tr><tr>
					<td style='vertical-align:center;border:1px solid #AFAFAF;'><div class='botones'>".img(array('src' =>'images/recalcular.png', 'height'=>18, 'alt'=>'Exportar XLS','title'=>'Exportar XLS', 'border'=>'0'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:158px;text-align:left;vertical-align:top;' href='#' id='xlsimp'>Exportar XLS</a></div></td>
				</tr>";

		if($this->datasis->sidapuede('SFAC','INCLUIR%')){
			$WpAdic .= "
				<tr>
					<td style='vertical-align:center;border:1px solid #AFAFAF;'><div class='botones'>".img(array('src' =>"images/RedoGreen.png", 'height'=>22, 'alt'=>'Facturar','title'=>'Facturar', 'border'=>'0'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:158px;text-align:left;vertical-align:top;' href='#' id='bffact'>Facturar</a></div></td>
				</tr>";
		}

		if($this->datasis->sidapuede('SNTE','INCLUIR%')){
			$WpAdic .= "
				<tr>
					<td style='vertical-align:center;border:1px solid #AFAFAF;'><div class='botones'>".img(array('src' =>"images/RedoBlue.png", 'height'=>22, 'alt'=>'Imprimir','title'=>'Nota de Entrega', 'border'=>'0'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:158px;text-align:left;vertical-align:top;' href='#' id='bsnte'>Nota de Entrega</a></div></td>
				</tr>";
		}

		if($this->datasis->sidapuede('PFAC','INCLUIR%') || $this->datasis->sidapuede('PFAC','PFACINCLU%')){
			$WpAdic .= "
				<tr>
					<td style='vertical-align:center;border:1px solid #AFAFAF;'><div class='botones'>".img(array('src' =>"images/RedoRed.png", 'height'=>22, 'alt'=>'Imprimir','title'=>'Pedido cliente', 'border'=>'0'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:158px;text-align:left;vertical-align:top;' href='#' id='bpfac'>Pedido cliente</a></div></td>
				</tr>";
		}

		$WpAdic .= "
				<tr>
					<td style='vertical-align:center;border:1px solid #AFAFAF;'><div class='botones'>".img(array('src' =>"assets/default/images/mail_btn.png", 'height'=>24, 'alt'=>'Notificacion por email','title'=>'Notificacion por email', 'border'=>'0'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:158px;text-align:left;vertical-align:top;' href='#' id='bcorreo'>Notificacion email</a></div></td>
				</tr>\n";


		$sucursal = $this->datasis->traevalor('SPRESUCU','(S/N) Enviar a sucursal','SPRE');
		if($sucursal=='S'){
			$WpAdic .= "
				<tr>
					<td colspan='2'>
						<table style='border-collapse: collapse;padding:0px;background:#0FB60F;'>
						<tr>
							<td style='vertical-align:center;border:1px solid #AFAFAF;background:#8DFA8D;'><div class='botones'>".img(array('src' =>"images/MonUSD.png", 'height'=>22, 'alt'=>'Facturar','title'=>'Facturar', 'border'=>'0'))."</div></td>
							<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;background:#8DFA8D;' href='#' id='bffactpp'>Facturar</a></div></td>
							<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;background:#8DFA8D;' href='#' id='bfdevpp'>Devolver</a></div></td>
						</tr>
						</table>
					</td>
				</tr>
			";
		}

		$WpAdic .= "
			</table>\n
		";

		if($this->datasis->sidapuede('SPRE','BORR_REG%' )){
		$WpAdic .= "
			<table cellpadding='0' cellspacing='0' style='width:90%;align:center;'>
				<tr>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:85px;text-align:left;vertical-align:top;' href='#' id='bfavori'>Favorito</a></div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:100px;text-align:left;vertical-align:top;' href='#' id='bgrfavo'>Crea grupo</a></div></td>
				</tr>
			</table>
		";
		}

		$WpAdic .= "
			</div>
			<div id='agrupos' style='width:95%;' >\n";

		$tiene = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM spregr');
		$tiene = intval($tiene);
		if($tiene > 0 ){
			$favo = $this->db->query("SELECT a.id, CONCAT(b.grupo, ' (', a.grupo,')') grupo, c.descrip nombre FROM spre a JOIN spregr b ON a.grupo=b.id JOIN sinv c ON a.titulo=c.codigo WHERE a.favorito='S' ORDER BY a.grupo, a.nombre");
			$grupo  = 'X';
			if ($favo->num_rows() > 0){
				$color = 0;
				foreach ($favo->result_array() as $row){
					if ( $grupo != $row['grupo'] ){
						if( $grupo  != 'X' ) $WpAdic .= "</table></div>";
						$WpAdic .= "<h3>".$row['grupo']."<h3>";
						$grupo   = $row['grupo'];
						$WpAdic .= "<div><table style='width:100%;border-collapse:collapse;padding:0px;'>";
					}
					if ( $color ) {
						$WpAdic .= "<tr>";
						$color = 0;
					} else {
						$WpAdic .= "<tr style='background:#EFEFCF;'>";
						$color = 1;
					}
					$WpAdic .= "<td style='border:1px solid #BFBFAF;'><div style='text-align:center;width:100%;color:#412E00;' onclick='gagrega(".$row['id'].")'>";
					$WpAdic .= "".$row['nombre']."</div></td></tr>\n";
				}
				$WpAdic .= "</table>\n";
			}
		}
		$WpAdic .= "
			</div>
		</td></tr>\n
		";

		$grid->setWpAdicional($WpAdic);
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$spredolar=$this->datasis->traevalor('SPREDOLARIZADO','(S/N)Muestra modulo de presupuestos con campos dolarizados','SPRE');
		if($spredolar<>'S'){
			$adic = array(	
				array('id'=>'fedita' , 'title'=>'Agregar/Editar Registro'),
				array('id'=>'ffact'  , 'title'=>'Convertir en factura'),
				array('id'=>'scliexp', 'title'=>'Ficha de Cliente' ),
				array('id'=>'fshow'  , 'title'=>'Mostrar Registro' ),
				array('id'=>'fborra' , 'title'=>'Eliminar Registro')
			);
		}else{
			$tasa = $this->datasis->tasadolar('oficial');
			$adic = array(	
				array('id'=>'fedita' , 'title'=>'Agregar/Editar Registro/ Tasa $ '.nformat($tasa).''),
				array('id'=>'ffact'  , 'title'=>'Convertir en factura'),
				array('id'=>'scliexp', 'title'=>'Ficha de Cliente' ),
				array('id'=>'fshow'  , 'title'=>'Mostrar Registro' ),
				array('id'=>'fborra' , 'title'=>'Eliminar Registro')
			);
		}
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = '';
		$param['modulo']       = 'SPRE';
		//$param['EastPanel']  = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('SPRE', 'JQ');
		$param['otros']        = $this->datasis->otros('SPRE', 'JQ');
		$param['centerpanel']  = $centerpanel;
		//$param['funciones']    = $funciones;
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
		$this->datasis->creaentmenus( 'SPREOTR', 'fusionar',     'Fusionar',           'Fusionar presupuestos' );
		$this->datasis->creaentmenus( 'SPREOTR', 'cambiaserv',   'Cambiar a Servicio', 'Cambiar a Servicio' );
		$this->datasis->creaentmenus( 'SPREOTR', 'ajustarprecio','Ajustar Precio',     'Ajustar Precio' );

		$btguardar ='
			"Guardar": function() {
				if($("#scliexp").dialog( "isOpen" )===true) {
					$("#scliexp").dialog("close");
				}
				var murl = $("#df1").attr("action");
				$.ajax({
					type: "POST", dataType: "html", async: false,
					url: murl,
					data: $("#df1").serialize(),
					success: function(r,s,x){
						try{
							var json = JSON.parse(r);
							if (json.status == "A"){
								$( "#fedita" ).dialog( "close" );
								grid.trigger("reloadGrid");
								'.$this->datasis->jwinopen(site_url('formatos/ver/PRESUP').'/\'+json.pk.id+\'/id\'').';
								return true;
							} else {
								alert(json.mensaje);
							}
						} catch(e) { $("#fedita").html(r);}
					}
				})
			},
		';

		$btduplicar = '
			"Duplicar": function() {
				if($("#scliexp").dialog( "isOpen" )===true) {
					$("#scliexp").dialog("close");
				}
				var bValid = true;
				var murl = $("#df1").attr("action");
				var m = 0;
				murl = murl.replace("update","insert");
				m = murl.indexOf("insert")+6;
				if ( m > 6){murl = murl.substring(0,m);}
				$.ajax({
					type: "POST", dataType: "html", async: false,
					url: murl,
					data: $("#df1").serialize(),
					success: function(r,s,x){
						try{
							var json = JSON.parse(r);
							if (json.status == "A"){
								$( "#fedita" ).dialog( "close" );
								grid.trigger("reloadGrid");
								'.$this->datasis->jwinopen(site_url('formatos/ver/PRESUP').'/\'+json.pk.id+\'/id\'').';
								return true;
							} else {
								alert(json.mensaje);
							}
						}catch(e){
							$("#fedita").html(r);
						}
					}
				})
			},
		';

		$btcancelar = '
		"Cancelar": function() {
				$("#fedita").html("");
				$( this ).dialog( "close" );
			}
		';

		$btcerrar = '
			close: function() {
				if($("#scliexp").dialog( "isOpen" )===true) {
					$("#scliexp").dialog("close");
				}
				$("#fedita").html("");
			}
		';

		$bodyscript = '<script type="text/javascript">
		var grid0   = "#newapi'.$grid0.'";
		var grid1   = "#newapi'.$grid1.'";
		var baseurl = "'.site_url('ventas/spre/').'";
		var x_tipo   = "";
		';

		//Fusionar Presupuestos
		$bodyscript .= '
		function fusionar(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt( "<h1>Fusionar el "+ret.numero+" con el presupuesto </h1> Nro. <input type=\'text\' id=\'mnumero\' name=\'mnumero\' value=\'\' maxlengh=\'8\' size=\'10\' >", {
				buttons: { Fusionar: 1, Cancelar: 0 },
				submit: function(e,v,m,f){
					if(v == 1){
						$.ajax({
							url: "'.site_url('ventas/spre/fusionar').'/"+ret.numero+"/"+f.mnumero,
							complete: function(){
								alert(("Fusion Finalizada"))
							}
						})
					}
				}
			})
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		}';

		// Ajustar Precios del Presupuestos
		$bodyscript .= '
		function ajustarprecio(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt( "<h1>Ajustar precio base de Bs."+ret.totals+" a: </h1> Nro. <input type=\'text\' id=\'mbase\' name=\'mbase\' value=\'"+ret.totals+"\' maxlengh=\'12\' size=\'14\' >", {
				buttons: { Ajustar: 1, Cancelar: 0 },
				submit: function(e,v,m,f){
					if(v == 1){
						$.ajax({
							url: "'.site_url('ventas/spre/ajustarp').'/"+ret.numero+"/"+f.mbase,
							complete: function(){
								alert(("Ajuste Finalizado"))
							}
						})
					}
				}
			})
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		}';



		// Ajustar Precios por tasa del $
/*		$bodyscript .= '
		function ajustadolar(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt( "<h1>Ajustar a cambio actual</h1>", {
				buttons: { Ajustar: 1, Cancelar: 0 },
				submit: function(e,v,m,f){
					if(v == 1){
						$.ajax({
							url: "'.site_url('ventas/spre/actudolar').'/"+id,
							complete: function(mensa){
								alert(mensa)
							}
						})
					}
				}
			})
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		}';
*/



		$mSQL = 'SELECT codigo, descrip FROM sinv WHERE mid(tipo,1,1)="S" AND activo="S" ORDER BY codigo limit 10';
		$servi = $this->datasis->llenaopciones($mSQL, false, 'mcodigo');
		$servi = str_replace('"',"'",$servi);

		//Transforma Presupuestos a Servicios
		$bodyscript .= '
		function cambiaserv(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt( "<h1>Transformar presupuesto a Servicio "+ret.numero+"</h1> Codigo de Servicio. '.$servi.'", {
				buttons: { Transformar: 1, Cancelar: 0 },
				submit: function(e,v,m,f){
					if(v == 1){
						$.ajax({
							url: "'.site_url('ventas/spre/cambiaserv').'/"+ret.numero+"/"+f.mcodigo,
							complete: function(){
								alert(("Transformacion Finalizada"))
							}
						})
					}
				}
			})
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		}';

		$bodyscript .= '
		function spreadd() {
			$.post("'.site_url($this->url.'tasaactual').'", function(data){
				var json = JSON.parse(data);
				if (json.tasa == 0 && json.dolar == "S"){
					alert("No existe ninguna tasa registrada en moneda USD, Por favor registre una tasa en moneda USD en el modulo de monedas");
				}else{
					var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					var favo = "N";
					var ruta = "'.site_url('ventas/spre/dataedit/create').'";
					var grid = $("#newapi'.$grid0.'");
					if( id ){
						var ret = $("#newapi'.$grid0.'").getRowData(id);
						favo = "S";
						ruta = "'.site_url('ventas/spre/dataedit/modify/').'/"+id;
						// Actualiza precios
						if ( ret.favorito = "S" ){
							$.post("'.site_url('ventas/spre/actuprec').'/"+id);
						}
					}
					$.post(ruta,
					function(data){
						if (favo == "N"){  // Guardar y Cancelar
							$("#fedita").dialog({
								buttons: {
									'.$btguardar.'
									'.$btcancelar.'
								},
								'.$btcerrar.'
							});
						} else { // Solo Duplicar
							$("#fedita").dialog({
								buttons: {
									'.$btduplicar.'
									'.$btcancelar.'
								},
								'.$btcerrar.'
							});
						};
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
					})
				}
			});
		};
		';

		$bodyscript .= '
		function gagrega(id) {
			var favo = "S";
			ruta = "'.site_url('ventas/spre/dataedit/modify/').'/"+id;
			$.post(ruta,
			function(data){
				$("#fedita").dialog({
					buttons: {
						'.$btduplicar.'
						'.$btcancelar.'
					},
					'.$btcerrar.'
				});
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function spreedit(){
			$.post("'.site_url($this->url.'tasaactual').'", function(data){
				var json = JSON.parse(data);
				if (json.tasa == 0 && json.dolar == "S"){
					alert("No existe ninguna tasa registrada en moneda USD, Por favor registre una tasa en moneda USD en el modulo de monedas");
				}else{
					var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret   = $("#newapi'.$grid0.'").getRowData(id);
						var favo  = ret.favorito;
						var tipo  = ret.tipo_doc;
						var nsucu = ret.nsucu;
						mId = id;
						if ( tipo == "X" ){
							$.prompt("<h1>Presupuesto Anulado</h1>");
						}else if( nsucu != ""){
							$.prompt("<h1>Presupuesto protegido</h1>");
						}else{
							$.post("'.site_url($this->url.'dataedit/modify').'/"+id,
							function(data){
								if (favo != "S"){  // Guardar y Cancelar
									$("#fedita").dialog({
										buttons: {
											'.$btguardar.'
											'.$btcancelar.'
										},
										'.$btcerrar.'
									});
								} else { // Solo Duplicar
									$("#fedita").dialog({
										buttons: {
											'.$btduplicar.'
											'.$btcancelar.'
										},
										'.$btcerrar.'
									});
								};
								$("#fedita").html(data);
								$("#fedita").dialog( "open" );
							})
						}
					} else {
						$.prompt("<h1>Por favor Seleccione un Registro</h1>");
					}
				}
			});
		};';

		$bodyscript .= '
		function spreshow(){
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
		function spredel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el presupuesto seleccionado ?")){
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
		$(function(){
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

		$bodyscript .= '$("#agrupos").accordion({heightStyle: "content", collapsible: true, active: false});';

		$bodyscript .= '
			$("#xlsimp").click(function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					'.$this->datasis->jwinopen(site_url('ventas/xlspresupuesto/ver').'/\'+ret.numero+\'/id\'').';
				}else{ $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
			});';

		//**************************************************************
		//Impresion en Dolares o Bs
		//
		$spredolar=$this->datasis->traevalor('SPREDOLARIZADO','(S/N)Muestra modulo de presupuestos con campos dolarizados','SPRE');
		$cana=$this->datasis->decimalesdolar();
		if($spredolar=='S'){
			$actprint='
			$.prompt("<h2>Qu&eacute; formato desea imprimir?</h2>",{
				buttons: { \'PDF $\': \'D\',\'PDF Bs\': \'B\',\'Texto\':\'T\'} ,
				submit: function(e,v,m,f){
					if(v=="T"){
						window.open(\''.site_url('formatos/descargartxt/PRESUP/').'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
					}
					if(v=="B"){
						'.$actprint= $this->datasis->jwinopen(site_url('formatos/ver/PRESUP').'/\'+id+"/B"').';
					}
					if(v=="D"){
						var cana = '.$cana.';
						'.$actprint= $this->datasis->jwinopen(site_url('formatos/ver/PRESUP').'/\'+id+"/D"+"/"+cana').';
						
					}
				}
			});
			';
		}
		if($spredolar<>'S'){
			$actprint='
			$.prompt("<h2>Qu&eacute; formato desea imprimir?</h2>",{
				buttons: { \'PDF\': \'B\',\'Texto\':\'T\'} ,
				submit: function(e,v,m,f){
					if(v=="T"){
						window.open(\''.site_url('formatos/descargartxt/PRESUP/').'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
					}
					if(v=="B"){
						'.$actprint= $this->datasis->jwinopen(site_url('formatos/ver/PRESUP').'/\'+id+"/B"').';
					}
				}
			});
			';
		}
		//
		//**************************************************************

		$bodyscript .= '
		$("#boton1").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				'.$actprint.'
			}else{
				$.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");
			}
		});';
		


		$bodyscript .= '
		$("#baprobar").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				$.post("'.site_url('ventas/spre/aprobar').'/"+id,
				function(data){
					$.prompt(data);
					if ( data == "<h1>Desaprobado</h1>"){
						$("#newapi'.$grid0.'").jqGrid( "setCell", id, "numero","", {color:"#000000", background:"" });
					}else if ( data == "<h1>Aprobado</h1>"){
						$("#newapi'.$grid0.'").jqGrid( "setCell", id, "numero","", {color:"#FFFFFF", background:"#008000" });
					}else{
						$("#newapi'.$grid0.'").jqGrid( "setCell", id, "numero","", {color:"#FFFFFF", background:"#C81107" });
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");
			}
		});';

		$bodyscript .= '
		$("#bgrfavo").click(function(){
			$.post("'.site_url('ventas/spre/grform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"GRUPOS", width: 370, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';

		$bodyscript .= '
		$("#bffact").click(function(){
			x_tipo = "SFAC";
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var tieneserv = $("#tienerec").html();
			if(tieneserv == ""){
				if(id){
					$("#ffact").dialog({\'title\':"Convertir a Factura"});
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					if(ret.favorito != "S" ){
						$.prompt("<h1>Facturar Presupuesto Nro: <b>"+ret.numero+"</b> </h1>Cliente: <b>"+ret.nombre+"</b><br> ",{
						buttons: { Facturar: 1, "Modificar y Facturar": 2 , Salir: 0},
						submit: function(e,v,m,f){
								if(v == 1){  // Contado
									$.post("'.site_url('ventas/sfac/insertfromspre/N').'/"+ret.numero+"/create",
									function(data){ // Credito
										$("#ffact").html(data);
										$("#ffact").dialog( "open" );
									});
								}else if(v == 2){
									$.post("'.site_url('ventas/sfac/creafromspre/N').'/"+ret.numero+"/create",
									function(data){
										$("#ffact").html(data);
										$("#ffact").dialog( "open" );
									});
								}
							}
						});
					}else{
						$.prompt("<h1>Los favoritos no se pueden facturar</h1>");
					}
				}else{
					$.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");
				}
			}else{
				$.prompt("<h1>Debe indicar el servidor o recurso de los servicios</h1>");
			}
		});';

		$bodyscript .= '
		$("#bffactpp").click(function(){
			x_tipo = "SFACPP";
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var tieneserv = $("#tienerec").html();
			if(tieneserv==""){
				if(id){
					$("#ffact").dialog({\'title\':"Convertir a Factura de sucursal"});
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					if (ret.nsucu==""){
						if(ret.favorito != "S" ){
							$.prompt("<h1>Facturar Presupuesto Nro: <b>"+ret.numero+"</b> </h1>Cliente: <b>"+ret.nombre+"</b><br> ",{
							buttons: { Facturar: 1, Salir: 0},
							submit: function(e,v,m,f){
									if(v == 1){  // Contado
										$.post("'.site_url('ventas/sfac/insertfromsprep').'/"+ret.numero,
										function(data){
											window.open(\''.site_url('formatos/ver/PRESUP/').'/\'+id+\'D\'+\'/2\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');										
										});
									}
								}
							});
						}else{
							$.prompt("<h1>Los favoritos no se pueden facturar</h1>");
						}
					} else {
						$.prompt("<h1>Presupuesto ya facturado ("+ret.nsucu+")</h1>");
					}
				}else{
					$.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");
				}
			}else{
				$.prompt("<h1>Debe indicar el servidor o recurso de los servicios</h1>");
			}
		});';

		$bodyscript .= '
		$("#bfdevpp").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					$("#ffact").dialog({\'title\':"Anular Factura de sucursal"});
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					if (ret.nsucu==""){
						$.prompt("<h1>Presupuesto no facturado ("+ret.nsucu+")</h1>");
					} else {
						$.prompt("<h1>Anular Factura Nro: <b>"+ret.nsucu+"</b> </h1>Cliente: <b>"+ret.nombre+"</b><br> ",{
						buttons: { Anular: 1, Salir: 0},
						submit: function(e,v,m,f){
							if(v == 1){  // Contado
								$.post("'.site_url('ventas/sfac/devfromsprep').'/"+ret.numero,
								function(data){
									alert(data);										
								});
							}
						}
						});
					}
				}else{
					$.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");
				}
		});';


		$bodyscript .= '
		$("#bsnte").click(function(){
			x_tipo = "SNTE";
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.post("'.site_url('ventas/snte/creafromspre').'/"+ret.numero+"/create",
				function(data){
					$("#ffact").html(data);
					$("#ffact").dialog({\'title\':"Convertir a Nota de Entrega"});
					$("#ffact").dialog("open");
				});
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		});';

		$bodyscript .= '
		$("#bpfac").click(function(){
			x_tipo = "PFAC";
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.post("'.site_url('ventas/pfac/creafromspre').'/"+ret.numero+"/create",
				function(data){
					$("#ffact").html(data);
					$("#ffact").dialog({\'title\':"Convertir a Pedido de cliente"});
					$("#ffact").dialog("open");
				});
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		});';

		$bodyscript .= '
		$("#bfavori").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.post("'.site_url('ventas/spre/favorito').'/"+id,
				function(data){
					$.prompt(data);
				});
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		});';

		$bodyscript .= '
		$("#bcorreo").click(function(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mgene = {
				state0: {
					html:"<h1>Enviar notificacion por email?</h1>",
					buttons: { Cancelar: false, Aceptar: true },
					focus: 1,
					submit:function(e,v,m,f){
						if(v){
							e.preventDefault();
							$.post(\''.site_url('formatos/archivo/PRESUP').'/\'+id,
								function( adjunto ){
									$.post("'.site_url('ventas/spre/notifica').'",
									{ reg : id, forma : "PRESUPUESTO", "adjunto": adjunto }).done(
										function(data){
											$.prompt.goToState("state1");
									});
								});
							return false;
						}
					}
				},
				state1: {
					html:"<h2>Envio efectuado!</h2> ",
					buttons: { Salir: 0 },
					focus: 1,
					submit:function(e,v,m,f){
						$.prompt.close();
					}
				}};
				$.prompt(mgene);
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		});';


		$bodyscript .= '
		$("#fedita").dialog({ autoOpen: false, height: 550, width: 800, modal: true, closeOnEscape: false });';

		$bodyscript .= '
		function cierra(dlg){
				if($("#scliexp").dialog( "isOpen" )===true) {
					$("#scliexp").dialog("close");
				}
				$("#"+dlg).html("");
				//allFields.val("").removeClass( "ui-state-error" );
		};';


		//Convertir Factura
		$bodyscript .= '
			$("#ffact").dialog({
				autoOpen: false, height: 550, width: 870, modal: true,  closeOnEscape: false,
				buttons: {
					"Guardar": function() {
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
									if(json.status == "A" ){
										$("#ffact").dialog( "close" );
										$("#newapi'.$grid0.'").trigger("reloadGrid");

										if(x_tipo=="SFAC"){
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										}else if(x_tipo=="SNTE"){
											window.open(\''.site_url('formatos/ver/SNTE').'/\'+json.pk.id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}

										return true;
									} else {
										apprise(json.mensaje);
									}
								}catch(e){
									$("#ffact").html(r);
								}
							}
						})
					},
					"Cancelar": function() {
						$("#ffact").html("");
						$( this ).dialog( "close" );
						$("#newapi'.$grid0.'").trigger("reloadGrid");
					}
				},
				close: function() {
					$("#ffact").html("");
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

		$bodyscript .= '
		$("#scliexp").dialog({
			autoOpen:false, modal:true, width:500, height:350,
			buttons: {
				"Guardar": function(){
					var murl = $("#sclidialog").attr("action");
					$.ajax({
						type: "POST", dataType: "json", async: false,
						url: murl,
						data: $("#sclidialog").serialize(),
						success: function(r,s,x){
							if(r.status=="B"){
								$("#sclidialog").find(".alert").html(r.mensaje);
							}else{
								$("#scliexp").dialog( "close" );
								$("#cod_cli").val(r.data.cliente);
								$("#nombre").val(r.data.nombre);
								$("#rifci").val(r.data.rifci);
								$("#sclitipo").val(r.data.tipo);
								$("#direc").val(r.data.direc);
								return true;
							}
						}
					});
				},
				"Cancelar": function(){
					$("#scliexp").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#scliexp").html("");
			}
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}
	
	//******************************************************************
	//Devuelve cantidad de decimales
	//
	function decimales(){
		$data=array();
		$cana=$this->datasis->decimalesdolar();
		$data['decimales']=$cana;
		echo json_encode($data);
	}
	
	//******************************************************************
	//Devuelve tasa actual
	//
	function tasaactual(){
		$data=array();
		$spredolar=$this->datasis->traevalor('SPREDOLARIZADO','(S/N)Muestra modulo de presupuestos con campos dolarizados','SPRE');
		if($spredolar=='S'){
			$tasa=$this->datasis->tasadolar('referencia');
			$data['tasa'] =$tasa;
			$data['dolar']='S';
		}else{
			$data['tasa'] =0;
			$data['dolar']='N';
		}
		echo json_encode($data);
	}

	function ejeval(){
		$nombre    = $this->uri->segment($this->uri->total_segments()-1);
		$parametro = $this->uri->segment($this->uri->total_segments());
		$code      = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre='.$this->db->escape($nombre));
		$code = '$parametro="'.$parametro.'";'."\n".$code;
		$this->datasis->meval($code);
	}

	//******************************************************************
	// Fusionar Presupuesto
	function fusionar( $numero1, $numero2 ){
		$dbnumero1 =  $this->db->escape($numero1);
		$dbnumero2 =  $this->db->escape($numero2);
		$mhay = $this->datasis->dameval('SELECT COUNT(*) FROM spre WHERE numero='.$dbnumero2);
		$msalida = '';
		if ($mhay > 0 ){
			$mSQL = "UPDATE itspre SET numero=".$dbnumero1." WHERE numero=".$dbnumero2;
			$this->db->query($mSQL);

			// Recalcular spre
			$mSQL= "SELECT sum(importe) as base, round(sum(importe*(100+iva)/100),2) as total, round(sum(importe*(100+iva)/100) - sum(importe),2) as iva
					FROM itspre WHERE numero = ".$dbnumero1;
			$totales = $this->datasis->damereg($mSQL);
			$mSQL = 'UPDATE spre SET totals='.$totales['base'].', totalg='.$totales['total'].', iva='.($totales['total']-$totales['base']).' WHERE numero='.$dbnumero1;
			$this->db->query($mSQL);
			$mSQL = 'UPDATE spre SET totals=0, totalg=0, iva=0 WHERE numero='.$dbnumero2;
			$this->db->query($mSQL);
			$msalida = 'Cambiado';
		} else $msalida = 'No se encontro el presupuesto';

		echo $msalida;
	}

	//******************************************************************
	// Ajustar Presupuesto
	function ajustarp( $numero, $base ){
		$dbnumero = $this->db->escape($numero);
		$base     =  floatval($base);
		$mhay     = $this->datasis->dameval('SELECT COUNT(*) FROM spre WHERE numero='.$dbnumero);
		$msalida  = '';
		if ($mhay > 0 ){
			$mSQL   = "SELECT SUM(importe) importe FROM itspre WHERE numero=".$dbnumero;
			$monto  = $this->datasis->dameval($mSQL);
			if ( $monto < $base ) {

				$factor = $base/$monto;
				$mSQL = "UPDATE itspre SET importe=round(importe*".$factor.",2) WHERE numero=".$dbnumero;
				$this->db->query($mSQL);

				$mSQL = "UPDATE itspre SET preca=round(importe/cana,2) WHERE numero=".$dbnumero;
				$this->db->query($mSQL);

				$mSQL = "UPDATE itspre SET importe=round(preca*cana,2) WHERE numero=".$dbnumero;
				$this->db->query($mSQL);

				$mSQL      = "SELECT SUM(importe) importe FROM itspre WHERE numero=".$dbnumero;
				$nuevo     = $this->datasis->dameval($mSQL);
				$decimales = $base-$nuevo;

				$mSQL     = "SELECT id FROM itspre WHERE numero=".$dbnumero." ORDER BY importe DESC LIMIT 1 ";
				$idmayor  = $this->datasis->dameval($mSQL);

				$mSQL = "UPDATE itspre SET importe=importe+".$decimales." WHERE id=".$idmayor;
				$this->db->query($mSQL);

				$mSQL = "UPDATE itspre SET preca=round(importe/cana,2) WHERE numero=".$dbnumero;
				$this->db->query($mSQL);

				// Recalcular spre
				$mSQL= "SELECT sum(importe) as base, round(sum(importe*(100+iva)/100),2) as total, round(sum(importe*(100+iva)/100) - sum(importe),2) as iva
						FROM itspre WHERE numero = ".$dbnumero;
				$totales = $this->datasis->damereg($mSQL);
				$mSQL = 'UPDATE spre SET totals='.$totales['base'].', totalg='.$totales['total'].', iva='.($totales['total']-$totales['base']).' WHERE numero='.$dbnumero;
				$this->db->query($mSQL);
				//echo $mSQL.' ';

				$msalida = 'Presupuesto ajustado';
			}
		} else $msalida = 'No se encontro el presupuesto';

		echo $msalida;
	}

	//******************************************************************
	// Transformar Presupuesto a Servicio
	function cambiaserv( $numero, $codigo ){
		$dbnumero =  $this->db->escape($numero);
		$dbcodigo =  $this->db->escape($codigo);
		$mhay = $this->datasis->dameval('SELECT COUNT(*) FROM spre WHERE numero='.$dbnumero);
		$msalida = '';
		if ($mhay > 0 ){
			//Busca el codigo
			$mhay = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE MID(tipo,1,1)="S" AND codigo='.$dbcodigo);
			if ($mhay == 1 ){
				$mSQL = "
				UPDATE itspre a
				JOIN sinv b ON a.codigo = b.codigo AND mid(b.tipo,1,1) != 'S'
				SET a.codigo=".$dbcodigo.", a.detalle = CONCAT( b.codigo,' ', b.descrip)
				WHERE a.numero=".$dbnumero;
				$this->db->query($mSQL);

				$msalida = 'Presupuesto Transformado a Servicio';
			} else $msalida = 'No se encontro el servicio';
		} else $msalida = 'No se encontro el presupuesto';

		echo $msalida;
	}

	//******************************************************************
	// Actualiza los precios de un presupuesto
	function actuprec( $id=0 ){
		$iddb = $this->db->escape($id);
		$spre = $this->datasis->damereg('SELECT numero, fecha, favorito FROM spre WHERE id='.$iddb);
		if(empty($spre)) return false;
		$numero = $spre['numero'];

		if($spre['favorito'] != 'S' ){
			echo $numero;
			return;
		}

		$dbnumero = $this->db->escape($numero);
		$mSQL= "UPDATE itspre a JOIN sinv b ON a.codigo = b.codigo
				SET a.preca = b.base1, a.importe = a.cana*b.base1, a.iva = b.iva,
					a.precad = b.based1, a.imported = a.cana*b.based1
				WHERE a.numero=${dbnumero}";
		$this->db->query($mSQL);

		// Recalcular spre
		$mSQL= "
		SELECT SUM(importe) AS base, 
			   ROUND(SUM(importe*(100+iva)/100),2) AS total, 
			   ROUND(SUM(importe*(100+iva)/100) - SUM(importe),2) AS iva,
			   ROUND(SUM(imported*(100+iva)/100),2) AS totald, 
			   ROUND(SUM(imported*(100+ivad)/100) - SUM(imported),2) AS ivad
		FROM itspre 
		WHERE numero = ${dbnumero}";
		$totales = $this->datasis->damereg($mSQL);
		$mSQL = '
			UPDATE spre 
			SET totals  ='.$totales['base'].', 
				totalg  ='.$totales['total'].', 
				iva     ='.($totales['total']-$totales['base']).', 
				totalsd ='.$totales['based'].', 
				totalgd ='.$totales['totald'].', 
				ivad    ='.($totales['totald']-$totales['based']).' 
			WHERE id    ='.$iddb;
		$this->db->query($mSQL);
		//echo  $numero;
	}

	//******************************************************************
	// Actualiza los precios de un presupuesto
	function actudolar( $id=0, $tasa=0 ){
		$iddb = $this->db->escape($id);
		$tasa = floatval($tasa); 
		$spre = $this->datasis->damereg('SELECT numero, fecha, favorito FROM spre WHERE id='.$iddb);
		if(empty($spre)) return false;
		$numero = $spre['numero'];

		if ($tasa == 0) $tasa = $this->datasis->tasafechaeu($spre['fecha'],'oficial'); 

		$dbnumero = $this->db->escape($numero);

		$mSQL = "
			UPDATE itspre a JOIN sinv b ON a.codigo = b.codigo
			SET 
				a.preca   = round(a.precad*${tasa},2), 
				a.importe = a.cana*round((a.precad-a.descud)*${tasa},2),
				a.descu   = round(a.descud*${tasa},2)
			WHERE a.numero=${dbnumero}";
		$this->db->query($mSQL);

		// Recalcular spre
		$mSQL= "
		SELECT 
			SUM(importe) AS base, 
			ROUND(SUM(importe*(100+iva)/100),2) AS total, 
			ROUND(SUM(importe*(100+iva)/100) - SUM(importe),2) AS iva
		FROM itspre 
		WHERE numero = ${dbnumero}";
		$totales = $this->datasis->damereg($mSQL);
		$mSQL = 'UPDATE spre SET totals='.$totales['base'].', totalg='.$totales['total'].', iva='.($totales['total']-$totales['base']).', cdolar='.$tasa.' WHERE id='.$iddb;
		$this->db->query($mSQL);
		return  'Presupuesto ('.$numero.') actualizado a la tasa actual de'.$tasa;
	}

	//******************************************************************
	// Grupos de favorito
	function grform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false',
			'hidden'        => 'true'
		));

		$grid->addField('grupo');
		$grid->label('Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'left'",
			'edittype'      => "'text'",
			'width'         => 80,
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('350');
		$grid->setHeight('220');

		$grid->setUrlget(site_url('ventas/spre/grgd/'));
		$grid->setUrlput(site_url('ventas/spre/grsd/'));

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
	function grgd(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('spregr');
		$response   = $grid->getData('spregr', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	function grsd(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = 0; //$this->datasis->dameval("SELECT count(*) FROM medesp WHERE especialidad=".$this->db->escape($data['especialidad']));
				if ( $check == 0 ){
					$this->db->insert('spregr', $data);
					echo "Registro Agregado";
					logusu('SPREGR',"Registro  INCLUIDO");
				} else
					echo "Ya existe un registro con ese nombre";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$this->db->where("id", $id);
			$this->db->update('spregr', $data);
			logusu('SPREGR',"Grupos de presupuesto  ".$data['grupo']." MODIFICADO");
			echo "$mcodp Modificado";

		} elseif($oper == 'del') {
			$check = $this->datasis->dameval("SELECT count(*) FROM spre WHERE grupo=$id");
			if ($check > 0){
				echo ' El registro no puede ser eliminado; tiene presupuestos asignados ';
			}else{
				$this->db->query("DELETE FROM spregr WHERE id=$id ");
				logusu('SPREGR',"Registro $id ELIMINADO");
				echo 'Registro Eliminado';
			}
		};
	}


	//******************************************************************
	// Marcar Favorito
	function favorito( $id = 0 ){
		if ( $id == 0 )
			$id = $this->uri->segment($this->uri->total_segments());
		$id = intval($id);
		$mSQL = "UPDATE spre SET favorito=IF(favorito='S','N','S') WHERE id=${id}";
		$this->db->query($mSQL);
		echo '<h1>Favorito cambiado</h1>';
	}

	//******************************************************************
	// Aprobar Presupuesto
	function aprobar( $id = 0 ){
		if ( $id == 0 )
			$id = $this->uri->segment($this->uri->total_segments());
		$id = intval($id);
		$mSQL = "UPDATE spre SET aprobado=IF(aprobado='S','R',if(aprobado='R','N','S')) WHERE id=${id}";
		$this->db->query($mSQL);

		$mSQL = "SELECT aprobado FROM spre WHERE id=${id}";
		$ap = $this->datasis->dameval($mSQL);
		if ( $ap == 'S')
			echo '<h1>Aprobado</h1>';
		elseif ( $ap == 'N')
			echo '<h1>Desaprobado</h1>';
		else
			echo '<h1>Rechazado</h1>';
	}

/*
	//******************************************************************
	// Notificar por Correo
	function notifica( $id = 0 ){
		if ( $id == 0 )
			$id = $this->uri->segment($this->uri->total_segments());

		$id     = $this->input->post('reg');
		$id = intval($id);
		$query = $this->db->query("SELECT * FROM spre WHERE id=".$id);
		$msj = 'No hay correo para enviar';
		if ( $query->num_rows() > 0 ){
			$msj = 'Correo enviado';
			$row = $query->row();
			$notifica = "Hola";

		$this->datasis->correo( $row->email, 'Instrucciones: Orden No. '.$row->numero, utf8_decode($notifica) );

		$this->db->where('id',$id);
		$this->db->update('spre',array('notifica'=>'S'));
		}

		echo $msj;
	}
*/

	//******************************************************************
	// Notificar por Correo
	function notifica(){
		$id     = $this->input->post('reg');
		$forma  = $this->input->post('forma');
		$adjunto  = $this->input->post('adjunto');

		$id     = intval($id);
		$mSQL = '
		SELECT a.id, a.numero, b.email correo, a.fecha, a.totalg
		FROM spre a
		JOIN scli b ON a.cod_cli = b.cliente
		WHERE a.id='.$id;

		if ( $id > 0 ) $this->datasis->mandaemail( $id, $forma, $mSQL, array() ,$adjunto );
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('favorito');
		$grid->label('*');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 30,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('tipo_doc');
		$grid->label('E');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 30,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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

		$cuantos = $this->datasis->dameval('SELECT COUNT(*) FROM spregr');

		if ( $cuantos > 0 ) {
			$grid->addField('grupo');
			$grid->label('Grupo');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'align'         => "'center'",
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:8, maxlength: 8 }',
			));
		}

		$grid->addField('aprobado');
		$grid->label('Apdo');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'center'",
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
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('notifica');
		$grid->label('Notif.');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));
		
		$grid->addField('totalgd');
		$grid->label('Total$');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 4 }'
		));

		$grid->addField('totalg');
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

		$grid->addField('totals');
		$grid->label('Base');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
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
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$hay = $this->datasis->dameval( "SELECT count(*) FROM spregr ORDER BY grupo ");

		if ( $hay > 0 ){
			$mSQL = "SELECT id, grupo FROM spregr ORDER BY grupo ";
			$agrupo  = $this->datasis->llenajqselect($mSQL, false );

			$grid->addField('grupo');
			$grid->label('Grupo');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'align'         => "'center'",
				'edittype'      => "'text'",
				'width'         => 50,
				'edittype'      => "'select'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{value: '.$agrupo.', style:"width:150px" }',
			));
		}

		$grid->addField('cdolar');
		$grid->label('Cambio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('vd');
		$grid->label('Vendedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('rifci');
		$grid->label('RIF/CI');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:13, maxlength: 13 }',
		));


		$grid->addField('nsucu');
		$grid->label('N.Sucursal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:13, maxlength: 13 }',
		));

/*
		$grid->addField('condi1');
		$grid->label('Condiciones 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:25, maxlength: 25 }',
		));

		$grid->addField('condi2');
		$grid->label('Condiciones 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:25, maxlength: 25 }',
		));
*/


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Vence" }'
		));


		$grid->addField('peso');
		$grid->label('Peso');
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

/*
		$grid->addField('modificado');
		$grid->label('Modificado');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));
*/

		$grid->addField('id');
		$grid->label('ID');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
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

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					$.ajax({
						url: "'.site_url('ventas/spre/faltarec/').'/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
							$.ajax({
								url: "'.site_url('ventas/scli/respres/').'/"+id,
								success: function(msg){
									$("#ladicional").append(msg);
								}
							});
						}
					});
				}
			}'
		);

		$iruta = site_url('images/star.png');
		$irusd = site_url('images/MonUSD.png');
		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.favorito !== undefined){
					if(aData.favorito == "S"){
						$(this).jqGrid( "setCell", rid, "favorito","", {"color":"#000CFF", "background-image":"url(\''.$iruta.'\')" });
					}else {
						$(this).jqGrid( "setCell", rid, "favorito","", {color:"#FFFFFF", background:"none" });
					}
				}
				if(aData.aprobado !== undefined){
					if(aData.aprobado == "N"){
						$(this).jqGrid( "setCell", rid, "numero","", {color:"#000000", background:"" });
					}else if(aData.aprobado == "R"){
						$(this).jqGrid( "setCell", rid, "numero","", {color:"#FFFFFF", background:"#C81107" });
					}else {
						$(this).jqGrid( "setCell", rid, "numero","", {color:"#FFFFFF", background:"#008000" });
					}
				}
				if(aData.moneda !== undefined){
					if(aData.moneda == "USD"){
						$(this).jqGrid( "setCell", rid, "moneda","", {"font-weight":"bold",color:"#008000", background:"#CDF9CD"});
					}else {
						$(this).jqGrid( "setCell", rid, "moneda","", {"font-weight":"bold",color:"#060080", background:"none" });
					}
				}
				if(aData.tipo_doc !== undefined){
					if(aData.tipo_doc == "X"){
						$(this).jqGrid( "setCell", rid, "favorito", "", {color:"#FFFFFF", background:"#BF0808" });
						$(this).jqGrid( "setCell", rid, "numero",   "", {color:"#FFFFFF", background:"#BF0808" });
						$(this).jqGrid( "setCell", rid, "fecha",    "", {color:"#FFFFFF", background:"#BF0808" });
						$(this).jqGrid( "setCell", rid, "cod_cli",  "", {color:"#FFFFFF", background:"#BF0808" });
						$(this).jqGrid( "setCell", rid, "nombre",   "", {color:"#FFFFFF", background:"#BF0808" });
					}
				}
				
			}
		');


		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SPRE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SPRE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SPRE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SPRE','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: spreadd, editfunc: spreedit, delfunc: spredel, viewfunc: spreshow');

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
	//  Resumen rapido desde Presupuesto spre
	function faltarec(){
		$id       = $this->uri->segment($this->uri->total_segments());
		$dbid     = $this->db->escape($id);
		$numero   = $this->datasis->dameval("SELECT numero FROM spre a WHERE a.id=${dbid}");
		$dbnumero = $this->db->escape($numero);
		$cliente  = $this->datasis->dameval("SELECT cod_cli FROM spre a WHERE a.id=${dbid}");
		$dbcliente= $this->db->escape($cliente);

		//trae el correo
		$mSQL = 'SELECT email FROM scli WHERE cliente='.$dbcliente;
		$mcorreo = $this->datasis->dameval($mSQL);
		if($this->db->table_exists('medrec')){
			$mSQL     = "SELECT COUNT(*) AS cuantos
				FROM itspre a
				JOIN sinv b ON a.codigo=b.codigo
				LEFT JOIN medrec c ON a.recurso = c.codigo
				WHERE c.codigo IS NULL AND a.numero=${dbnumero} AND b.tipo LIKE 'S%' AND b.servidor = 'S'";
			$faltaser = $this->datasis->dameval($mSQL);
			$faltaser = intval($faltaser);
		}else{
			$faltaser = 0;
		}

		if($faltaser > 0){
			$salida = "<div id='tienerec' style='width:100%;background:red;color:white;font-size:1.2em;font-weight:bold;text-align:center;'>FALTAN RECURSOS POR ASIGNAR</div>";
		}else{
			$salida = "<div id='tienerec'></div>";
		}
		if ( strlen(utf8_decode($mcorreo)) > 0 ) $salida = $mcorreo.$salida;
		echo $salida;
	}

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('spre');

		$response   = $grid->getData('spre', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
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

		} elseif($oper == 'edit') {
			unset($data[$mcodp]);
			$this->db->where("id", $id);
			$this->db->update('spre', $data);
			// Recalcula precios segun cambio nuevo
			$this->actudolar( $id, $data['cdolar']);
			logusu('SPRE',"Grupo de Cliente  ".$id." MODIFICADO");
			echo "Presupuesto Modificado ".$data['cdolar'];

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM spre WHERE id=$id");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->simple_query("DELETE FROM spre WHERE id=$id ");
				logusu('SPRE',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('desca');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));

		$grid->addField('activo');
		$grid->label('Actv');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 30,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 30,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('cana');
		$grid->label('Cant.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('saldo');
		$grid->label('Saldo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('preca');
		$grid->label('Precio');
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

		$grid->addField('importe');
		$grid->label('Importe');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true', //$editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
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
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		if($this->db->table_exists('medrec')){
			$mSQL = "SELECT codigo, CONCAT(codigo, ' ', nombre) nombre FROM medrec ORDER BY codigo";
			$recu = $this->datasis->llenajqselect($mSQL, true );

			$grid->addField('recurso');
			$grid->label('Recurso');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 80,
				'align'         => "'center'",
				'edittype'      => "'select'",
				'editoptions'   => '{ value: '.$recu.',  style:"width:210px"}',
				'stype'         => "'text'",
			));
		}

		$grid->addField('combo');
		$grid->label('Combo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('descu');
		$grid->label('Descuento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		)); 

		$grid->addField('detalle');
		$grid->label('Detalle');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.activo !== undefined){
					if(aData.activo == "N"){
						$(this).jqGrid( "setCell", rid, "activo","", {color:"#FFFFFF", background:"#C90623" });
					}else {
						$(this).jqGrid( "setCell", rid, "activo","", {color:"#FFFFFF", background:"#0A9810" });
					}
					if(aData.tipo == "S"){
						$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#06ADC9" });
					}
					if(aData.saldo < 0 ){
						$(this).jqGrid( "setCell", rid, "saldo","", {color:"#FFFFFF", background:"#C90623" });
					}else if(aData.saldo == 0 ) {
						$(this).jqGrid( "setCell", rid, "saldo","", {color:"#000000", background:"#FFA500" });
					}else {
						$(this).jqGrid( "setCell", rid, "saldo","", {color:"#FFFFFF", background:"#0A9810" });
					}
				}
			}
		');

		$grid->setOnSelectRow('
			function(id){
				if ( id ){
					if(aData.tipo == "S"){
						$(this).jqgrid( "SetcolProp", "recurso", {editable:true} );
					} else {
						$(this).jqgrid( "SetcolProp", "recurso", {editable:false} );
					}
				}
			}
		');

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('190');
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		#show/hide navigations buttons
		$grid->setAdd(   false);
		$grid->setEdit(  false);
		$grid->setDelete(false);
		$grid->setSearch(false);
		$grid->setRowNum(1000);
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
	function getdatait( $id = 0 ){
		if($id == 0){
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM spre');
		}
		$dbid = intval($id);
		if(empty($id)) return '';
		$numero   = $this->datasis->dameval("SELECT numero FROM spre WHERE id=${dbid}");
		$dbnumero = $this->db->escape($numero);

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itspre');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		} else {
			$orderby="ORDER BY b.tipo DESC, codigo";
		}

		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT a.*, b.existen, b.activo, if(MID(b.tipo,1,1)='S',1,b.existen-a.cana) saldo, MID(b.tipo,1,1) tipo ";
		$mSQL   .= "FROM itspre a JOIN sinv b ON a.codigo=b.codigo WHERE numero=${dbnumero} ${orderby}";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response );
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setdatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;

		if(empty($id)) return false;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'Deshabilitado';
		}elseif($oper == 'edit'){
			$posibles=array('recurso','importe','cana');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}
			$numero = $this->datasis->dameval("SELECT numero FROM itspre WHERE id=${id} ");
			$dbnumero = $this->db->escape($numero);
			$tipo = $this->datasis->dameval("SELECT MID(b.tipo,1,1) tipo FROM itspre a JOIN sinv b ON a.codigo=b.codigo WHERE a.id=${id} ");
			if($tipo == 'S'){
				unset($data['cana']);
				$this->db->where('id',      $id);
				$this->db->update('itspre', $data);

				// Cuadra el monto
				$mSQL = "UPDATE itspre SET preca=round(importe/cana,2) WHERE numero=".$dbnumero;
				$this->db->query($mSQL);
				$mSQL= "SELECT sum(importe) as base, round(sum(importe*(100+iva)/100),2) as total, round(sum(importe*(100+iva)/100) - sum(importe),2) as iva
						FROM itspre WHERE numero = ".$dbnumero;
				$totales = $this->datasis->damereg($mSQL);
				$mSQL = 'UPDATE spre SET totals='.$totales['base'].', totalg='.$totales['total'].', iva='.($totales['total']-$totales['base']).' WHERE numero='.$dbnumero;
				$this->db->query($mSQL);
				echo 'Guardado ';
				return true;
			}else{
				unset($data['importe']);
				$this->db->where('id',      $id);
				$this->db->update('itspre', $data);
				// Cuadra el monto
				$mSQL = "UPDATE itspre SET importe=round(preca*cana,2) WHERE numero=".$dbnumero;
				$this->db->query($mSQL);
				$mSQL= "SELECT sum(importe) as base, round(sum(importe*(100+iva)/100),2) as total, round(sum(importe*(100+iva)/100) - sum(importe),2) as iva
						FROM itspre WHERE numero = ".$dbnumero;
				$totales = $this->datasis->damereg($mSQL);
				$mSQL = 'UPDATE spre SET totals='.$totales['base'].', totalg='.$totales['total'].', iva='.($totales['total']-$totales['base']).' WHERE numero='.$dbnumero;
				$this->db->query($mSQL);
				echo 'Guardado ';


				return true;
			}
		}elseif($oper == 'del'){
		}elseif($oper == 'del'){
			echo 'Deshabilitado';
		};
	}

	//******************************************************************
	// Dataedit
	function dataedit( $status='',$id='' ){
		$this->rapyd->load('dataobject','datadetails');
		$monemas = 'US Dolar';
		$eurodolar  = $this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
		if ($eurodolar=='S') {
			$monemas = 'EUROS';
		}

		$modbus=array(
			'tabla'   =>'sinv',
			'columnas'=>array(
				'codigo'  =>'C&oacute;digo',
				'descrip' =>'Descripci&oacute;n',
				'precio1' =>'Precio 1',
				'precio2' =>'Precio 2',
				'precio3' =>'Precio 3',
				'existen' =>'Existencia',
				),
			'filtro'  =>array('codigo' =>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array(
				'codigo' =>'codigo_<#i#>',
				'descrip'=>'desca_<#i#>',
				'base1'  =>'precio1_<#i#>',
				'base2'  =>'precio2_<#i#>',
				'base3'  =>'precio3_<#i#>',
				'base4'  =>'precio4_<#i#>',
				'iva'    =>'itiva_<#i#>',
				'tipo'   =>'sinvtipo_<#i#>',
				'peso'   =>'sinvpeso_<#i#>',
				'pond'   =>'pond_<#i#>',
				'ultimo' =>'ultimo_<#i#>'
				),
			'p_uri'   => array(4=>'<#i#>'),
			'titulo'  => 'Buscar Art&iacute;culo',
			'where'   => '`activo` = "S"',
			'script'  => array('post_modbus_sinv(<#i#>)')
		);
		$btn=$this->datasis->p_modbus($modbus,'<#i#>');

		$mSCLId=array(
		'tabla'   =>'scli',
		'columnas'=>array(
			'cliente' => 'C&oacute;digo Cliente',
			'nombre'  => 'Nombre',
			'cirepre' => 'Rif/Cedula',
			'dire11'  => 'Direcci&oacute;n',
			'tipo'    => 'Tipo'
		),
		'filtro'   => array('cliente'=>'C&oacute;digo Cliente','nombre'=>'Nombre'),
		'retornar' => array('cliente'=>'cod_cli','nombre'=>'nombre','rifci'=>'rifci',
						       'dire11'=>'direc','tipo'=>'sclitipo'),
		'titulo'   =>'Buscar Cliente',
		'script'   => array('post_modbus_scli()'));
		$boton = $this->datasis->modbus($mSCLId);

		$do = new DataObject('spre');
		$do->rel_one_to_many('itspre', 'itspre', 'numero');
		$do->pointer('scli' ,'scli.cliente=spre.cod_cli','scli.tipo AS sclitipo','left');
		$do->rel_pointer('itspre','sinv','itspre.codigo=sinv.codigo','sinv.descrip AS sinvdescrip, sinv.base1 AS sinvprecio1, sinv.base2 AS sinvprecio2, sinv.base3 AS sinvprecio3, sinv.base4 AS sinvprecio4, sinv.iva AS sinviva, sinv.peso AS sinvpeso,sinv.tipo AS sinvtipo, sinv.clave AS sinvclave');

		$modocal  = $this->datasis->traevalor('SINVMODOCAL','Calculo de precio en USD a tasa oficial ');
		if ($modocal <> 'S') $modocal = 'N';

		if($status=='create' && !empty($id)){
			$do->load($id);
		}

		$tasa = $this->datasis->tasadolar('referencia');
		if ($modocal == 'S') $tasa = $this->datasis->tasadolar('oficial');

		$edit = new DataDetails('Presupuestos', $do);
		$edit->set_rel_title('itspre','Producto <#o#>');
		$edit->on_save_redirect=false;

		$edit->pre_process('insert' ,'_pre_insert');
		$edit->pre_process('update' ,'_pre_update');
		$edit->pre_process('delete','_pre_delete');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required';
		$edit->fecha->size = 10;
		$edit->fecha->calendar=false;

		$edit->vence = new dateonlyField('Vence','vence');
		$edit->vence->rule='chfecha';
		$edit->vence->calendar=false;
		$edit->vence->size =10;
		$edit->vence->maxlength =8;

		$vend=$this->secu->getvendedor();
		$edit->vd = new  dropdownField ('Vendedor', 'vd');
		$edit->vd->options('SELECT vendedor, CONCAT(vendedor," ",nombre) nombre FROM vend WHERE tipo IN ("A","V") ORDER BY vendedor');
		$edit->vd->style='width:170px;';
		$edit->vd->insertValue=$vend;
		$edit->vd->size = 5;

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size        = 10;
		$edit->numero->mode        = 'autohide';
		$edit->numero->maxlength   = 8;
		$edit->numero->apply_rules = false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when        = array('show','modify');

		$edit->peso = new inputField('Peso', 'peso');
		$edit->peso->css_class = 'inputnum';
		$edit->peso->readonly  = true;
		$edit->peso->size      = 10;
		$edit->peso->type      = 'inputhidden';

		$edit->cliente = new inputField('Cliente','cod_cli');
		$edit->cliente->size = 6;

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->size = 40;
		$edit->nombre->maxlength=45;
		$edit->nombre->autocomplete=false;
		$edit->nombre->rule= 'required';

		$edit->rifci   = new inputField('RIF/CI','rifci');
		$edit->rifci->autocomplete=false;
		$edit->rifci->size = 12;

		$edit->direc = new inputField('Direcci&oacute;n','direc');
		$edit->direc->size = 40;

		$edit->dire1 = new inputField('','dire1');
		$edit->dire1->size = 40;

		$edit->cdolar  = new inputField('Cambio', 'cdolar');
		$edit->cdolar->size = 12;
		$edit->cdolar->css_class   = 'inputnum';
		$edit->cdolar->insertValue = "$tasa";
		$edit->cdolar->onchange    = "cadolar()";
		
		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->option('VES','Bolivar');
		$edit->moneda->option('USD',$monemas);
		$edit->moneda->rule     = 'required';
		$edit->moneda->style    = 'width:90px;';
		$edit->moneda->onchange = "cmoneda()";
		
		//Para saber que precio se le va a dar al cliente
		$edit->sclitipo = new hiddenField('', 'sclitipo');
		$edit->sclitipo->db_name     = 'sclitipo';
		$edit->sclitipo->pointer     = true;
		$edit->sclitipo->insertValue = 1;

		$edit->email = new inputField('Email','email');
		$edit->email->rule='';
		$edit->email->size =26;
		$edit->email->maxlength =100;

		$edit->telefono = new inputField('Tel&eacute;fono','telefono');
		$edit->telefono->rule='';
		$edit->telefono->size =26;
		$edit->telefono->maxlength =30;

		$edit->ciudad = new inputField('Ciudad','ciudad');
		$edit->ciudad->rule='';
		$edit->ciudad->size =42;
		$edit->ciudad->maxlength =40;

		$edit->estado = new inputField('Estado','estado');
		$edit->estado->rule='integer';
		$edit->estado->css_class='inputonlynum';
		$edit->estado->size =13;
		$edit->estado->maxlength =11;

		// COLOCAR LA HISTORIA
		$edit->historia = new inputField('Historia','historia');
		$edit->historia->rule='';
		$edit->historia->size =26;
		$edit->historia->maxlength =50;

		$edit->mercalib = new inputField('Merc.Libre','mercalib');
		$edit->mercalib->rule='';
		$edit->mercalib->size =26;
		$edit->mercalib->maxlength =50;

		$edit->codbanc = new inputField('Codbanc','codbanc');
		$edit->codbanc->rule='';
		$edit->codbanc->size =4;
		$edit->codbanc->maxlength =2;

		$edit->tipo_op = new inputField('Tipo_op','tipo_op');
		$edit->tipo_op->rule='';
		$edit->tipo_op->size =4;
		$edit->tipo_op->maxlength =2;

		$edit->num_ref = new inputField('Num_ref','num_ref');
		$edit->num_ref->rule='';
		$edit->num_ref->size      = 22;
		$edit->num_ref->maxlength = 20;

		$edit->titulo = new inputField('Titulo', 'titulo');
		$edit->titulo->size     = 15;
		$edit->titulo->maxlength = 15;
		$edit->titulo->autocomplete=false;

		//**************************
		//  Campos para el detalle
		//**************************
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->size         = 12;
		$edit->codigo->db_name      = 'codigo';
		$edit->codigo->rel_id       = 'itspre';
		$edit->codigo->rule         = 'required';
		$edit->codigo->autocomplete = false;
		$edit->codigo->style        = 'width:95%';

		$edit->desca = new inputField('Descripci&oacute;n <#o#>', 'desca_<#i#>');
		$edit->desca->size      = 40;
		$edit->desca->db_name   = 'desca';
		$edit->desca->maxlength = 40;
		$edit->desca->readonly  = true;
		$edit->desca->rel_id    = 'itspre';
		$edit->desca->style     = 'width:95%';

		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->db_name      = 'cana';
		$edit->cana->css_class    = 'inputnum';
		$edit->cana->rel_id       = 'itspre';
		$edit->cana->maxlength    = 10;
		$edit->cana->size         = 6;
		$edit->cana->rule         = 'required|positive';
		$edit->cana->autocomplete = false;
		$edit->cana->onkeyup      ='canachan(<#i#>)';
		$edit->cana->style        = 'width:95%';

		$edit->descu = new inputField('Descuento <#o#>', 'descu_<#i#>');
		$edit->descu->db_name      = 'descu';
		$edit->descu->css_class    = 'inputnum';
		$edit->descu->rel_id       = 'itspre';
		$edit->descu->maxlength    = 10;
		$edit->descu->size         = 4;
		$edit->descu->rule         = 'positive';
		$edit->descu->autocomplete = false;
		$edit->descu->onkeyup      ='descuentochan(<#i#>)';
		$edit->descu->style        = 'width:95%';
		$edit->descu->insertValue  = 0;

		$edit->preca = new inputField('Precio <#o#>', 'preca_<#i#>');
		$edit->preca->db_name   = 'preca';
		$edit->preca->css_class = 'inputnum';
		$edit->preca->rel_id    = 'itspre';
		$edit->preca->size      = 10;
		$edit->preca->rule      = 'required|positive|callback_chpreca[<#i#>]';
		$edit->preca->readonly  = true;

		$edit->importe = new inputField('Importe <#o#>', 'importe_<#i#>');
		$edit->importe->db_name   = 'importe';
		$edit->importe->size      = 10;
		$edit->importe->css_class = 'inputnum';
		$edit->importe->rel_id    = 'itspre';
		$edit->importe->style     = 'width:98%';
		$edit->importe->type      = 'inputhidden';
		
		//**************************************************************
		// Importe en dolares
		$spredolar=$this->datasis->traevalor('SPREDOLARIZADO','(S/N)Muestra modulo de presupuestos con campos dolarizados','SPRE');
		if($spredolar=='S'){
			$edit->imported = new inputField('Importe <#o#>', 'imported_<#i#>');
			$edit->imported->db_name    = 'imported';
			$edit->imported->type       = 'inputhidden';
			$edit->imported->size       = 10;
			$edit->imported->css_class  = 'inputnum';
			$edit->imported->rel_id     = 'itspre';
			$edit->imported->showformat = 'decimal';
		}

		$moneda = $edit->getval('moneda');
		if(empty($modena)) $moneda='VES';

		if ($moneda == 'VES'){
			for($i=1;$i<4;$i++){
				$obj='precio'.$i;
				$edit->$obj = new hiddenField('Precio <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   = 'sinv'.$obj;
				$edit->$obj->rel_id    = 'itspre';
				$edit->$obj->pointer   = true;
			}

			$edit->precio4 = new hiddenField('', 'precio4_<#i#>');
			$edit->precio4->db_name   = 'precio4';
			$edit->precio4->rel_id    = 'itspre';

			$edit->ultimo = new hiddenField('', 'ultimo_<#i#>');
			$edit->ultimo->db_name   = 'ultimo';
			$edit->ultimo->rel_id    = 'itspre';

			$edit->pond = new hiddenField('', "pond_<#i#>");
			$edit->pond->db_name='pond';
			$edit->pond->rel_id ='itspre';
		} else {
			// USD
			for($i=1;$i<4;$i++){
				$obj   = 'precio'.$i;
				$campo = 'preciod'.$i;
				$edit->$obj = new hiddenField('Precio <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   = 'sinv'.$campo;
				$edit->$obj->rel_id    = 'itspre';
				$edit->$obj->pointer   = true;
			}

			$edit->precio4 = new hiddenField('', 'precio4_<#i#>');
			$edit->precio4->db_name   = 'preciod4';
			$edit->precio4->rel_id    = 'itspre';

			$edit->ultimo = new hiddenField('', 'ultimo_<#i#>');
			$edit->ultimo->db_name   = 'ultimod';
			$edit->ultimo->rel_id    = 'itspre';

			$edit->pond = new hiddenField('', "pond_<#i#>");
			$edit->pond->db_name='pondd';
			$edit->pond->rel_id ='itspre';
		}

		$edit->detalle = new hiddenField('', 'detalle_<#i#>');
		$edit->detalle->db_name  = 'detalle';
		$edit->detalle->rel_id   = 'itspre';

		$edit->itiva = new hiddenField('', 'itiva_<#i#>');
		$edit->itiva->db_name  = 'iva';
		$edit->itiva->rel_id   = 'itspre';

		$edit->sinvpeso = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpeso->db_name   = 'sinvpeso';
		$edit->sinvpeso->rel_id    = 'itspre';
		$edit->sinvpeso->pointer   = true;

		$edit->sinvtipo = new hiddenField('', 'sinvtipo_<#i#>');
		$edit->sinvtipo->db_name   = 'sinvtipo';
		$edit->sinvtipo->rel_id    = 'itspre';
		$edit->sinvtipo->pointer   = true;

		$edit->sinvclave = new hiddenField('', 'sinvclave_<#i#>');
		$edit->sinvclave->db_name   = 'sinvclave';
		$edit->sinvclave->rel_id    = 'itspre';
		$edit->sinvclave->pointer   = true;


		//**************************************************************
		// Fin de campos para detalle

		$edit->ivat = new hiddenField('Impuesto', 'iva');
		$edit->ivat->css_class ='inputnum';
		$edit->ivat->readonly  =true;
		$edit->ivat->size      = 10;

		$edit->totals = new hiddenField('Sub-Total', 'totals');
		$edit->totals->css_class ='inputnum';
		$edit->totals->readonly  =true;
		$edit->totals->size      = 10;

		$edit->totalg = new hiddenField('Total', 'totalg');
		$edit->totalg->css_class ='inputnum';
		$edit->totalg->readonly  =true;
		$edit->totalg->size      = 10;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->condi1 = new inputField('Condiciones', 'condi1');
		$edit->condi1->size = 40;
		$edit->condi1->maxlength=25;
		$edit->condi1->autocomplete=false;

		$edit->condi2 = new inputField('Condiciones', 'condi2');
		$edit->condi2->size = 40;
		$edit->condi2->maxlength=25;
		$edit->condi2->autocomplete=false;

		$edit->observa = new textareaField('Observacion', 'observa');
		$edit->observa->rule = 'trim';
		$edit->observa->cols = 50;
		$edit->observa->rows =  2;
		$edit->observa->maxlength =200;

		$edit->codbanc = new dropdownField('Banco','codbanc');
		$edit->codbanc->option('','Seleccionar');
		$edit->codbanc->options('SELECT codbanc, CONCAT(banco,\' \',numcuent) banco FROM banc WHERE activo="S" AND tipocta="C" ORDER BY banco');
		$edit->codbanc->style='width:140px;';
		$edit->codbanc->size = 2;

		$edit->tipo_op = new dropdownField('Tipo','tipo_op');
		$edit->tipo_op->option('','Seleccionar');
		$edit->tipo_op->options(array('NC'=> 'Transferencia','DE'=>'Deposito'));
		$edit->tipo_op->style='width:90px';

		$edit->fechadep = new DateonlyField('Fecha', 'fechadep','d/m/Y');
		$edit->fechadep->insertValue = date('Y-m-d');
		$edit->fechadep->updateValue = date('Y-m-d');
		$edit->fechadep->size        = 10;
		$edit->fechadep->calendar    = false;

		$edit->fechaeve = new DateonlyField('Fecha', 'fechaeve','d/m/Y');
		$edit->fechaeve->insertValue = date('Y-m-d');
		$edit->fechaeve->size        = 10;
		$edit->fechaeve->calendar    = false;

		$edit->pax = new inputField('Personas','pax');
		$edit->pax->rule='integer';
		$edit->pax->css_class='inputonlynum';
		$edit->pax->size =4;
		$edit->pax->maxlength =11;

		if(!empty($this->_url)) $edit->_process_uri=$this->_url; //Necesario cuando se crea desde pre-factura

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
			$conten['form']  =&  $edit;
			$data['content'] = $this->load->view('view_spre', $conten);
		}
	}

	function _pre_insert($do){
		$numero = $this->datasis->fprox_numero('nspre');
		$do->set('numero',$numero);
		return $this->_prepre($do);
	}

	//******************************************************************
	// Pre guarda
	function _prepre($do){
		$fecha    = $do->get('fecha');
		$vd       = $do->get('vd');
		$moneda   = $do->get('moneda');
		$cdolar   = $do->get('cdolar');
		$toficial = $this->datasis->tasafechaeu($fecha,'oficial'); 
		$modocal  = $this->datasis->traevalor('SINVMODOCAL','Calculo de precio en USD a tasa oficial ');
		
		if ($cdolar==0){
			$cdolar = 1;
			$moneda = 'VES';
		}
		// Revisa si los precios estan bien
		$cana=$do->count_rel('itspre');

		$iva  = $ivad = $totals = $totalsd = 0;
		$cana = $do->count_rel('itspre');
		for($i=0;$i<$cana;$i++){
			$itcana  = $do->get_rel('itspre','cana' ,$i);
			$itiva   = $do->get_rel('itspre','iva'  ,$i);
			$precio4 = $do->get_rel('itspre','precio4'  ,$i);

			// Revisa si tiene decimales
			$itcodigo    = $do->get_rel('itspre','codigo', $i);
			$sinv = $this->datasis->damereg('SELECT * FROM sinv WHERE codigo='.$this->db->escape($itcodigo));
			if ($sinv['tdecimal'] == 'N'){
				if( fmod($itcana, 1) > 0 ){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Error: El producto '.$itcodigo.' no acepta decimales';
					return false;
				}
			}

			$do->set_rel('itspre','fecha',    $fecha, $i);
			$do->set_rel('itspre','vendedor', $vd,    $i);
			$do->set_rel('itspre','mostrado',  0,     $i);

			if ($moneda == 'VES'){  // En Bs calcula los montos en $
				$itpreca    = $do->get_rel('itspre','preca',$i);
				$itdescu    = floatval($do->get_rel('itspre','descu',$i));
				$itpreca    = $itpreca-$itdescu;
				$itimporte  = $itpreca*$itcana;
				$totaorg    = $itimporte*(1+($itiva/100));
				
				$itimported = round($itpreca*$itcana/$cdolar,4);

				$totaorgd   = round($itimporte*(1+($itiva/100))/$cdolar,2);
				$do->set_rel('itspre','precad',   round($itpreca/$cdolar,2) ,$i);
				$do->set_rel('itspre','imported', round($itimporte/$cdolar,2),$i);
				$do->set_rel('itspre','totaorgd', round($totaorg/$cdolar,2),$i);
				$do->set_rel('itspre','descud',   round($itdescu/$cdolar,2),$i);

				$do->set_rel('itspre','preciod4', round($precio4/$cdolar,2),   $i);
				
			}else{  // Calcula los montos en Bs
				$itpreca    = round($do->get_rel('itspre','preca', $i)*$cdolar,2);
				$itdescu    = round($do->get_rel('itspre','descu',$i)*$cdolar,2);
				$itimporte  = ($itpreca-$itdescu)*$itcana;
				$totaorg    = $itimporte*(1+($itiva/100));

				$itprecad   = $do->get_rel('itspre','preca',$i);
				$itdescud   = floatval($do->get_rel('itspre','descu',$i));
				
				$itimported = ($itprecad-$itdescud)*$itcana;
				$totaorgd   = round($itimported*(1+($itiva/100)),2);
				
				$do->set_rel('itspre','precad',   $itprecad,   $i);
				$do->set_rel('itspre','imported', $itimported, $i);
				$do->set_rel('itspre','totaorgd', $totaorgd,   $i);
				$do->set_rel('itspre','descud',   $itdescud,   $i);

				$do->set_rel('itspre','preca',    $itpreca,   $i);
				$do->set_rel('itspre','importe',  $itimporte, $i);
				$do->set_rel('itspre','totaorg',  $totaorg,   $i);
				$do->set_rel('itspre','descu',    $itdescu,   $i);

				$do->set_rel('itspre','preciod4', $precio4,   $i);
				$do->set_rel('itspre','precio4',  round($precio4*$cdolar,2),   $i);

			}

			$do->set_rel('itspre','importe' ,$itimporte ,$i);
			$do->set_rel('itspre','totaorg' ,$totaorg   ,$i);

			$iva     += $itimporte*($itiva/100);
			$totals  += $itimporte;
			$ivad    += $itimported*($itiva/100);
			$totalsd += $itimported;
		}
		$totalg  = $totals+$iva;
		$totalgd = $totalsd+$ivad;

		// Bolivares
		$do->set('inicial', 0 );
		$do->set('totals',  round($totals, 2));
		$do->set('totalg',  round($totalg, 2));
		$do->set('iva',     round($iva,    2));
		
		// Divisa
		$do->set('totalsd', round($totalsd,2));
		$do->set('totalgd', round($totalgd,2));
		$do->set('ivad',    round($ivad,   2));
		return true;
	}

	function _pre_update($do){
		return $this->_prepre($do);
	}

	function _post_insert($do){
		$codigo=$do->get('numero');
		logusu('spre',"Presupuesto ${codigo} creado");
	}

	function chpreca($preca,$ind){
		$codigo  = $this->input->post('codigo_'.$ind);
		$moneda  = $this->input->post('moneda');
		if ($moneda == 'VES')
			$precio4 = $this->datasis->dameval('SELECT base4 FROM sinv WHERE codigo='.$this->db->escape($codigo));
		else
			$precio4 = $this->datasis->dameval('SELECT based4 FROM sinv WHERE codigo='.$this->db->escape($codigo));
		
		$preca   = round($preca,2);
		if($precio4<0) $precio4=0;

		if ( $this->datasis->traevalor('SPREBAJAPRECIO','Permite bajar precio de presupuesto','SPRE') != 'S') {
			if($preca<$precio4){
				$this->validation->set_message('chpreca', 'El art&iacute;culo '.$codigo.' debe contener un precio de al menos '.nformat($precio4));
				return false;
			}else{
				return true;
			}
		} else {
			return true;
		}
	}

	function _post_update($do){
		$codigo=$do->get('numero');
		logusu('spre',"Presupuesto ${codigo} modificado");
	}

	function _pre_delete($do){
		$tipo_doc = $do->get('tipo_doc');
		$numero   = $do->get('numero');
		$dbnumero = $this->db->escape($numero);
		$anular   = $this->datasis->traevalor('SPREANULA','Anular en lugar de Borrar','SPRE');
		if ( $anular == 'S' ){
			if($tipo_doc=='X'){
				$do->error_message_ar['pre_del']='El documento ya esta anulada.';
				return false;
			}

			$mSQL="UPDATE spre SET tipo_doc='X' WHERE numero=${dbnumero}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'spre'); }
			$id = $do->get('id');
			logusu('sfac'," ${numero} ANULADO");
			$do->error_message_ar['pre_del']='Factura '.$numero.' anulada';
			return false;
		}else{
			return true;
		}
	}



	function _post_delete($do){
		$codigo=$do->get('numero');
		logusu('spre',"PRESUPUESTO ${codigo} ELIMINADO");
	}

	function tabla() {
		$id       = isset($_REQUEST['id'])  ? $_REQUEST['id']   :  0;
		$dbid     = $this->db->escape($id);
		$cliente  = $this->datasis->dameval("SELECT cod_cli FROM spre WHERE id=${dbid}");
		$dbcliente= $this->db->escape($cliente);
		$mSQL     = "SELECT cod_cli, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos FROM smov WHERE cod_cli=${dbcliente} AND abonos<>monto AND tipo_doc<>'AB' ORDER BY fecha";
		$query    = $this->db->query($mSQL);
		$salida   = '';
		$saldo    = 0;
		if($query->num_rows() > 0){
			$salida  = '<br><table width=\'100%\' border=\'1\'>';
			$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan=\'3\'>Movimiento en Cuentas X Cobrar</td></tr>';
			$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Tp</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';
			foreach ($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo_doc'].'</td>';
				$salida .= '<td>'.$row['numero'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']-$row['abonos']).'</td>';
				$salida .= '</tr>';
				if($row['tipo_doc'] == 'FC' || $row['tipo_doc'] == 'ND' || $row['tipo_doc'] == 'GI')
					$saldo += $row['monto']-$row['abonos'];
				else
					$saldo -= $row['monto']-$row['abonos'];
			}
			$salida .= '<tr bgcolor=\'#d7c3c7\'><td colspan=\'4\' align=\'center\'>Saldo : '.nformat($saldo).'</td></tr>';
			$salida .= '</table>';
		}
		$query->free_result();
		echo $salida;
	}


	//******************************************************************
	// Edicion
	function dataeditc(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechadep").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechaeve").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'spre');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insertc');
		$edit->post_process('update','_post_updatec');
		$edit->post_process('delete','_post_deletec');
		$edit->pre_process('insert', '_pre_insertc' );
		$edit->pre_process('update', '_pre_updatec' );
		$edit->pre_process('delete', '_pre_deletec' );

		$edit->numero            = new inputField('Numero','numero');
		$edit->numero->rule      = '';
		$edit->numero->size      = 10;
		$edit->numero->maxlength = 8;

		$edit->fecha            = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule      = 'chfecha';
		$edit->fecha->calendar  = false;
		$edit->fecha->size      = 10;
		$edit->fecha->maxlength = 8;

		$edit->rifci            = new inputField('Cedula','rifci');
		$edit->rifci->rule      = '';
		$edit->rifci->size      = 15;
		$edit->rifci->maxlength = 13;

		$edit->nombre            = new inputField('Nombre','nombre');
		$edit->nombre->rule      = '';
		$edit->nombre->size      = 42;
		$edit->nombre->maxlength = 40;

		$edit->direc            = new inputField('Direccion','direc');
		$edit->direc->rule      = '';
		$edit->direc->size      = 42;
		$edit->direc->maxlength = 40;

		$edit->dire1            = new inputField('Dire1','dire1');
		$edit->dire1->rule      = '';
		$edit->dire1->size      = 42;
		$edit->dire1->maxlength = 40;

		$edit->email            = new inputField('Email','email');
		$edit->email->rule      = '';
		$edit->email->size      = 102;
		$edit->email->maxlength = 100;

		$edit->telefono            = new inputField('Telefono','telefono');
		$edit->telefono->rule      = '';
		$edit->telefono->size      = 32;
		$edit->telefono->maxlength = 30;

		$edit->ciudad            = new inputField('Ciudad','ciudad');
		$edit->ciudad->rule      = '';
		$edit->ciudad->size      = 42;
		$edit->ciudad->maxlength = 40;

		$edit->estado            = new inputField('Estado','estado');
		$edit->estado->rule      = 'integer';
		$edit->estado->css_class = 'inputonlynum';
		$edit->estado->size      = 13;
		$edit->estado->maxlength = 11;

		$edit->mercalib            = new inputField('Mercalib','mercalib');
		$edit->mercalib->rule      = '';
		$edit->mercalib->size      = 52;
		$edit->mercalib->maxlength = 50;

		$edit->codbanc            = new inputField('Codbanc','codbanc');
		$edit->codbanc->rule      = '';
		$edit->codbanc->size      = 4;
		$edit->codbanc->maxlength = 2;

		$edit->tipo_op            = new inputField('Tipo','tipo_op');
		$edit->tipo_op->rule      = '';
		$edit->tipo_op->size      = 4;
		$edit->tipo_op->maxlength = 2;

		$edit->num_ref            = new inputField('Num_ref','num_ref');
		$edit->num_ref->rule      = '';
		$edit->num_ref->size      = 22;
		$edit->num_ref->maxlength = 20;

		$edit->iva            = new inputField('Iva','iva');
		$edit->iva->rule      = 'numeric';
		$edit->iva->css_class = 'inputnum';
		$edit->iva->size      = 14;
		$edit->iva->maxlength = 12;

		$edit->totals            = new inputField('Totals','totals');
		$edit->totals->rule      = 'numeric';
		$edit->totals->css_class = 'inputnum';
		$edit->totals->size      = 14;
		$edit->totals->maxlength = 12;

		$edit->totalg            = new inputField('Totalg','totalg');
		$edit->totalg->rule      = 'numeric';
		$edit->totalg->css_class = 'inputnum';
		$edit->totalg->size      = 14;
		$edit->totalg->maxlength = 12;

		$edit->observa       = new textareaField('Observa','observa');
		$edit->observa->rule = '';
		$edit->observa->cols = 60;
		$edit->observa->rows = 4;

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

	//******************************************************************
	// Revisa si se puede facturar
	function puedefac($manual,$numero,$status=null){
		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg');
		$this->db->select($sel);
		$this->db->from('spre AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();

		if ($query->num_rows() > 0 && $status=='create'){
			$row = $query->row();

			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'cajero'     => $this->secu->getcajero(),
				'vd'         => $this->secu->getvendedor(),
				'almacen'    => $this->secu->getalmacen(),
				'tipo_doc'   => 'F',
				'factura'    => '',
				'cod_cli'    => $row->cod_cli,
				'sclitipo'   => $row->tipo,
				'nombre'     => rtrim($row->nombre),
				'rifci'      => $row->rifci,
				'direc'      => rtrim($row->direc),
				'totals'     => $row->totals,
				'iva'        => $row->iva,
				'totalg'     => $row->totalg,
				'pfac'       => $numero,
				'bultos'     => 0,
			);

			$itsel=array('a.codigo', 'b.descrip desca', 'a.cana', 'b.existen', 'b.existen-a.cana saldo', 'b.activo');
			$this->db->select($itsel);
			$this->db->from('itspre AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigo');
			$this->db->where('a.numero',$numero);
			$qquery = $this->db->get();
			$i=0;
			$tabla1  = '<table>';
			$tabla1 .= '<tr>';
			$tabla  .= '<td>Activo</td>';
			$tabla  .= '<td>Codigo</td>';
			$tabla  .= '<td>Descripcion</td>';
			$tabla  .= '<td>Presupuestado</td>';
			$tabla  .= '<td>Existencia</td>';
			$tabla  .= '<td>Saldo</td>';
			$tabla1 .= '</tr>';

			foreach ($qquery->result() as $itrow){
				$tabla1 .= '<tr>';
				$tabla  .= '<td>'.$itrow->activo.'</td>';
				$tabla  .= '<td>'.rtrim($itrow->codigo).'</td>';
				$tabla  .= '<td>'.rtrim($itrow->desca).'</td>';
				$tabla  .= '<td>'.$itrow->cana.'</td>';
				$tabla  .= '<td>'.$itrow->existen.'</td>';
				$tabla  .= '<td>'.$itrow->saldo.'</td>';
				$tabla1 .= '</tr>';
				$i++;
			}
			$tabla1 = '</table>';

		}else{
			echo 'Presupuesto no existe';
		}
	}

	function _pre_insertc($do){
		$do->error_message_ar['pre_ins']='';
		return false;
	}

	function _pre_updatec($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_deletec($do){
		$do->error_message_ar['pre_del']='';
		return false;
	}

	function _post_insertc($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_updatec($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_deletec($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	//******************************************************************
	// Duplica un Presupuesto
	function duplica( $id = 0 ){
		$data = '[ ]';
		if($id !== false){
			$dbid = $this->db->escape($id);
			$retArray = $retorno = array();

			$mSQL="
			SELECT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad,
			a.precio1,a.precio2,a.precio3,a.precio4, a.iva, a.existen, a.tipo, 
			a.peso, a.ultimo,
			a.pond, a.barras, 0 AS descufijo, 0 AS dgrupo,0 AS promo, a.existen,
			a.marca, a.ubica,a.id, c.cana
			FROM itspre AS c
			JOIN spre   AS b ON c.numero = b.numero
			JOIN sinv   AS a ON a.codigo=c.codigo
			WHERE b.id = ${dbid}
			ORDER BY a.descrip ";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as $id=>$row ){
					$retArray['codigo']  = $this->en_utf8($row['codigo']);
					$retArray['cana']    = $row['cana'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = $row['peso'];
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['base1']   = round($row['precio1']*100/(100+$row['iva']),2);
					$retArray['base2']   = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']   = round($row['precio3']*100/(100+$row['iva']),2);
					$retArray['base4']   = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['barras']  = $row['barras'];
					$retArray['iva']     = $row['iva'];
					$retArray['existen'] = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['marca']   = $row['marca'];
					$retArray['ubica']   = $row['ubica'];
					$retArray['unidad']  = $row['unidad'];
					$retArray['id']      = intval($row['id']);
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}
	
	//******************************************************************
	//Llena campos en dolares
	function dolarizacampos($numero){
		return;
		$tasa	   = $this->datasis->tasadolar('referencia');
		$decimales = $this->datasis->decimalesdolar();

		//Llena spre
		$mSQL="
			UPDATE spre
			SET
			ivad        = ROUND(IF(iva=0,0,iva/$tasa),$decimales),
			iniciald    = ROUND(IF(inicial=0,0,inicial/$tasa),$decimales),
			totalsd     = ROUND(IF(totals=0,0,totals/$tasa),$decimales),
			totalgd     = ROUND(IF(totalg=0,0,totalg/$tasa),$decimales),
			cambiod     = ROUND(IF(cambio=0,0,cambio/$tasa),$decimales),
			
			dolarcambio = $tasa
			
			WHERE numero='$numero'";
			
			$this->db->query($mSQL);
		
		//Llena itspre
		$mSQL="
			UPDATE itspre
			SET
			precad      = ROUND(IF(preca=0,0,preca/$tasa),$decimales),
			imported    = ROUND(IF(importe=0,0,importe/$tasa),$decimales),
			pondd       = ROUND(IF(pond=0,0,pond/$tasa),$decimales),
			preciod4    = ROUND(IF(precio4=0,0,precio4/$tasa),$decimales),
			ultimod     = ROUND(IF(ultimo=0,0,ultimo/$tasa),$decimales),
			totaorgd    = ROUND(IF(totaorg=0,0,totaorg/$tasa),$decimales),
			dolarcambio = $tasa
			WHERE numero='$numero'";
			
			$this->db->query($mSQL);
	}

	//******************************************************************
	// Instalar
	function instalar(){
		//**************************************************************
		//Dolarizacion de factura
		//
		$this->datasis->traevalor('SPREDOLARIZADO','(S/N)Muestra modulo de presupuestos con campos dolarizados','SPRE');
		$this->datasis->traevalor('DOLARDECIMAL','CANTIDAD DE DECIMALES EN CAMPOS DOLARIZADOS, MAXIMO 4','SPRE');
		if ( $this->datasis->traevalor('SPREDOLARIZADO') == '' ){
				$this->db->query('UPDATE valores SET valor = "S" WHERE nombre="SPREDOLARIZADO"');
		}
		
		//**************************************************************
		//Creacion de campos dolarizados en spre
		$campos = $this->db->list_fields('spre');
		if(!in_array('ivad', 	    $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN ivad 	    DECIMAL(19,4) NOT NULL COMMENT "IVA dolar"');
		if(!in_array('iniciald',    $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN iniciald    DECIMAL(19,4) NOT NULL COMMENT "Monto de inicial dolar"');
		if(!in_array('totalsd',	    $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN totalsd	    DECIMAL(19,4) NOT NULL COMMENT "Monto sub-total dolar"');
		if(!in_array('totalgd',	    $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN totalgd	    DECIMAL(19,4) NOT NULL COMMENT "Monto total dolar"');
		if(!in_array('cambiod',	    $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN cambiod 	DECIMAL(19,4) NOT NULL COMMENT "Cambio dolar"');
		if(!in_array('dolarcambio', $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN dolarcambio DECIMAL(19,4) NOT NULL COMMENT "Tasa dolar"');
		//
		//**************************************************************
		
		//**************************************************************
		//Creacion de campos dolarizados en itspre
		$campos = $this->db->list_fields('itspre');
		if(!in_array('precad', 	 $campos)) $this->db->query('ALTER TABLE itspre ADD COLUMN precad      DECIMAL(19,4) NOT NULL COMMENT "Precio unitario dolar"');
		if(!in_array('imported', $campos)) $this->db->query('ALTER TABLE itspre ADD COLUMN imported    DECIMAL(19,4) NOT NULL COMMENT "Precio importe dolar"');
		if(!in_array('pondd',    $campos)) $this->db->query('ALTER TABLE itspre ADD COLUMN pondd	      DECIMAL(19,4) NOT NULL COMMENT "Precio promedio dolar"');
		if(!in_array('ultimod',  $campos)) $this->db->query('ALTER TABLE itspre ADD COLUMN ultimod     DECIMAL(19,4) NOT NULL COMMENT "Ultimo precio de compra dolar"');
		if(!in_array('totaorgd', $campos)) $this->db->query('ALTER TABLE itspre ADD COLUMN totaorgd    DECIMAL(19,4) NOT NULL COMMENT "Totalorg dolar"');
		if(!in_array('recurso' , $campos)) $this->db->query('ALTER TABLE itspre ADD COLUMN recurso   VARCHAR(10)   NULL DEFAULT NULL');
		if(!in_array('mostrado', $campos)) $this->db->query('ALTER TABLE itspre ADD COLUMN mostrado  DECIMAL(12,2) NULL DEFAULT NULL AFTER recurso');
		if(!in_array('descu',    $campos)) $this->db->query('ALTER TABLE itspre ADD COLUMN descu   DECIMAL(17,2) NULL DEFAULT "0"');
		if(!in_array('descud',   $campos)) $this->db->query('ALTER TABLE itspre ADD COLUMN descud  DECIMAL(13,2) NULL DEFAULT "0"');

		if(!in_array('preciod4', $campos)){ 
			$this->db->query('ALTER TABLE itspre ADD COLUMN preciod4 DECIMAL(19,4) NOT NULL COMMENT "Precio4 dolar"');
			$mSQL = '
			UPDATE itspre a 
			JOIN spre b ON a.numero=b.numero 
			SET preciod4=precio4
			WHERE b.moneda="USD" AND b.cdolar>0';
			$this->db->query($mSQL);
			$mSQL = '
			UPDATE itspre a 
			JOIN spre b ON a.numero = b.numero 
			SET precio4 = round(precio4*b.cdolar,2)
			WHERE b.moneda = "USD" AND b.cdolar>0';
			$this->db->query($mSQL);
			$mSQL = '
			UPDATE itspre a 
			JOIN spre b ON a.numero = b.numero 
			SET preciod4 = round(precio4/cdolar,2)
			WHERE b.moneda="VES" AND b.cdolar>0';
			$this->db->query($mSQL);
		}
		//
		//**************************************************************
		
		$campos=$this->db->list_fields('spre');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE spre DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE spre ADD UNIQUE INDEX numero (numero)');
			$this->db->simple_query('ALTER TABLE spre ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		if(!in_array('email',    $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN email    VARCHAR(100) NULL DEFAULT NULL AFTER dire1'   );
		if(!in_array('telefono', $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN telefono VARCHAR(30)  NULL DEFAULT NULL AFTER email'   );
		if(!in_array('ciudad',   $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN ciudad   VARCHAR(40)  NULL DEFAULT NULL AFTER telefono');
		if(!in_array('estado',   $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN estado   INT          NULL DEFAULT NULL AFTER ciudad'  );
		if(!in_array('mercalib', $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN mercalib VARCHAR(50)  NULL DEFAULT NULL AFTER estado'  );
		if(!in_array('codbanc',  $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN codbanc  CHAR(2)      NULL DEFAULT NULL AFTER mercalib');
		if(!in_array('tipo_op',  $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN tipo_op  CHAR(2)      NULL DEFAULT NULL AFTER codbanc' );
		if(!in_array('num_ref',  $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN num_ref  VARCHAR(20)  NULL DEFAULT NULL AFTER tipo_op' );
		if(!in_array('observa',  $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN observa  TEXT         NULL DEFAULT NULL AFTER condi2'  );
		if(!in_array('fechadep', $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN fechadep DATE         NULL DEFAULT NULL AFTER tipo_op' );
		if(!in_array('notifica', $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN notifica CHAR(1)      NULL DEFAULT NULL AFTER fechadep');
		if(!in_array('favorito', $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN favorito CHAR(1)      NULL DEFAULT NULL AFTER notifica');
		if(!in_array('grupo',    $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN grupo    INT          NULL DEFAULT "0"  AFTER favorito');
		if(!in_array('historia', $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN historia VARCHAR(20)  NULL DEFAULT NULL AFTER grupo'   );
		if(!in_array('titulo',   $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN titulo   VARCHAR(15)  NULL DEFAULT NULL AFTER historia');
		if(!in_array('aprobado', $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN aprobado CHAR(1)      NULL DEFAULT "N"  AFTER titulo'  );
		if(!in_array('vence',    $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN vence    DATE         NULL DEFAULT NULL AFTER peso' );
		if(!in_array('nsucu',    $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN nsucu    VARCHAR(8)   NULL DEFAULT NULL' );
		if(!in_array('cdolar',   $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN cdolar   DECIMAL(13,2) NULL DEFAULT "0"' );
		if(!in_array('moneda',   $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN moneda   VARCHAR(3)    NULL DEFAULT "VES" ' );
		if(!in_array('fechaeve', $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN fechaeve DATE         NULL DEFAULT NULL AFTER moneda' );
		if(!in_array('pax',      $campos)) $this->db->query('ALTER TABLE spre ADD COLUMN pax      INT          NULL DEFAULT NULL AFTER fechaeve'  );


		$campos=$this->db->list_fields('sitems');
		if(!in_array('recurso', $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN recurso VARCHAR(10) NULL DEFAULT NULL');

		if(!$this->db->table_exists('spregr')){
			$mSQL='
			CREATE TABLE spregr (
				grupo VARCHAR(60) NOT NULL DEFAULT "",
				id INT(11) NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			UNIQUE INDEX grupo (grupo)
			)
			COMMENT="Grupos de presupuestos"
			ENGINE=MyISAM
			';
			$this->db->query($mSQL);
		}
	}

	//******************************************************************
	//
	function en_utf8($str){
		if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
			return utf8_encode($str);
		}else{
			return $str;
		}
	}
}
