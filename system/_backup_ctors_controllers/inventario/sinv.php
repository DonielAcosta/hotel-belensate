<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
include('common.php');
class Sinv extends Controller {
	var $mModulo = 'SINV';
	var $titp    = 'Inventario de Productos';
	var $tits    = 'Inventario de Productos';
	var $url     = 'inventario/sinv/';

	function Sinv(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SINV', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 950, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}


	//******************************************************************
	//  Layout en la Ventana
	//
	function jqdatag(){
		$grid = $this->defgrid();
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript  = $this->bodyscript($param['grids'][0]['gridname']);
		$readyLayout = $grid->readyLayout2( 216	, 135, $param['grids'][0]['gridname']);

		$WpAdic = "
		<tr><td><div class=\"anexos\">
			<table cellpadding='0' cellspacing='0'>
				<tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='gmarcas'>".img(array('src' =>'images/tux1.png',  'height' => 15, 'alt' => 'Crear Marcas',    'title' => 'Crear Marcas',   'border'=>'0'))."+Marcas</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='gunidad'>".img(array('src' =>'images/unidad.gif','height' => 15, 'alt' => 'Crear Unidades',  'title' => 'Crear Unidades', 'border'=>'0'))."+Unidad</a></div></td>
				</tr>
				<tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='hinactivo'>".img(array('src' =>'images/basura.png', 'height' => 15, 'alt'=>'Mostrar/Ocultar Inactivos', 'title' => 'Mostrar/Ocultar Inactivos', 'border'=>'0'))."Inactivos</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='bbarras'  >".img(array('src' =>'images/barcode.png','height' => 15, 'alt'=>'Barras Adicionales',        'title' => 'Barras Adicionales',        'border'=>'0'))."Barras</a></div></td>
				</tr>
				<tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='subica'>".img(array('src' =>'images/ojo.png', 'height' => 15, 'alt'=>'Ubicaciones', 'title' => 'Ubicaciones', 'border'=>'0'))."Ubica.</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='slotes'>".img(array('src' =>'images/ojo.png', 'height' => 15, 'alt'=>'Lotes', 'title' => 'Lotes', 'border'=>'0'))."Lotes</a></div></td>
				</tr>";

		$WpAdic .= "<tr><td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='skardex'>".img(array('src' =>'images/inventario.png', 'height' => 15, 'alt'=>'Kardex', 'title' => 'Kardex', 'border'=>'0')).'Kardex</a></div></td>';
		$WpAdic .= "<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='listai'>".img(array('src' =>'images/checklist.png', 'height' => 15, 'alt'=>'Lista', 'title' => 'Lista', 'border'=>'0')).'Listas</a></div></td></tr>';


		if($this->datasis->traevalor('SUNDECOP') == 'S'){
			$WpAdic .= "
				<tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='sundecop'>".img(array('src'=>'images/sundecop.jpeg', 'height'=>15, 'alt'=>'Composicion Farmaceutica', 'title'=>'Composicion Farmaceutica', 'border'=>'0'))."Comp.</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='bpactivo'>".img(array('src'=>'images/lab.png',       'height'=>15, 'alt'=>'Crear Unidades',           'title'=>'Crear Unidades',           'border'=>'0'))."P.Activo</a></div></td>
				</tr>";
		}

		$WpAdic .= "
			</table>
			</div>
		</td></tr>\n
		";

		$grid->setWpAdicional($WpAdic);

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar registro'),
			array('id'=>'fshow' , 'title'=>'Varios')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$link2  =site_url('inventario/sinv/recalcular');

		$funciones = $this->funciones( $param['grids'][0]['gridname']);

		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'] );

		$param['script']      = script('sinvmaes.js');
		$param['script']     .= script('chosen.jquery.min.js');
		$param['style']       = style('chosen.min.css');

		$param['modulo']      = 'SINV';
		$param['WestPanel']   = $WestPanel;
		$param['funciones']   = $funciones;
		$param['readyLayout'] = $readyLayout;
		$param['centerpanel'] = $centerpanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SINV', 'JQ');
		$param['otros']       = $this->datasis->otros('SINV', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;

		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	//   Funciones
	//
	function funciones($grid0){
		//Barras adicionales
		$funciones = '
		$("#bpos1").jqGrid({
			url:\''.site_url('inventario/sinv/bpos1').'\',
			ajaxGridOptions: { type: "POST"},
			jsonReader: { root: "data", repeatitems: false},
			datatype: "json",
			hiddengrid: true,
			postdata: { sinvid: "wapi"},
			width: 190,
			height: 100,
			colNames:[\'id\', \'codigo\', \'Adicional\'],
			colModel:[
				{name:\'id\',index:\'id\', width:10, hidden:true},
				{name:\'codigo\',index:\'codigo\', width:105, editable:false, hidden:true, },
				{name:\'suplemen\',index:\'suplemen\', width:105, editable:true},
			],
			rowNum:1000,
			pginput: false,
			pgbuttons: false,
			rowList:[],
			pager: \'#pbpos1\',
			sortname: \'id\',
			viewrecords: false,
			sortorder: "desc",
			editurl: \''.site_url('inventario/sinv/bpos1').'\',
			caption: "Barras Adicionales"
		});
		$("#bpos1").jqGrid(\'navGrid\',"#pbpos1",{edit:false, add:true, del:true, search: false, addfunc: bposadd });

		function bposadd(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt( "<h1>Agregar nuevo codigo de Barras</h1><center><input type=\'text\' id=\'mcodbar\' name=\'mcodbar\' value=\'\' maxlengh=\'15\' size=\'15\' ></center><br/>", {
					buttons: { Agregar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							if( f.mcodbar > 0 ) {
								$.ajax({
									type: "POST",
									url: "'.site_url('inventario/sinv/sinvbarras').'",
									data: { id: id, codigo: f.mcodbar },
									complete: function(){
										$("#bpos1").trigger("reloadGrid");
									}
								});
							} else {
								alert("Debe colocar un numero");
							}
						}
					}
				});
			}
		}';

		$funciones = '
		function factivo(el, val, opts){
			var meco=\'<div><img src="'.base_url().'images/blank.png" width="20" height="18" border="0" /></div>\';
			if(el=="N"){
				meco=\'<div><img src="'.base_url().'images/basura.png" width="20" height="20" border="0" /></div>\';
			}
			return meco;
		}';

		//Recalcular Precios
		$funciones .= '
		function recalcular(){
			var seguro = true;
			var mtipo="M";
			$.prompt( "<h1>Recalcular Precios de Inventario</h1><p><b>Margenes:</b> Recalcula los margenes dejando fijos los precios</p><p><b>Precios:</b> Recalcula los precios seg&uacute;n los margenes</p>", {
				buttons: { Margenes: 1, Precios: 2, Cancelar: 0 },
				submit: function(e,v,m,f){
					if(v == 1){
						$.ajax({ url: "'.site_url('inventario/sinv/recalcular/M').'",
							complete: function(){ alert(("Recalculo Finalizado")) }})
					}else if( v == 2){
						$.ajax({ url: "'.site_url('inventario/sinv/recalcular/P').'",
							complete: function(){ alert(("Recalculo Finalizado")) }})
					}
				}
			})
		}';

		//Permite asignar a varios producto el mismo precio
		$aprecios="<form id='setprecio'>
-		<fieldset>
			<legend>Cambio de precios:</legend>
			Precio1: <input name='_p1' id='_p1' style='text-align: right;width: 100px' type='text'>
			Precio3: <input name='_p3' id='_p3' style='text-align: right;width: 100px' type='text'><br>
			Precio2: <input name='_p2' id='_p2' style='text-align: right;width: 100px' type='text'>
			Precio4: <input name='_p4' id='_p4' style='text-align: right;width: 100px' type='text'><br>
			<p style='text-align:center'>Costo:   <input name='_cos' id='_cos' style='text-align: right;width: 100px' type='text'></p>
		</fieldset>
		</form>";
		$aprecios=str_replace(array("\n","\t"),array('',''),$aprecios);
		$funciones .= '
		function asignaprecios(){
			var s = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(s.length > 0){
				$.prompt("<h1>Precios de Productos</h1>'.$aprecios.'", {
					buttons: { Cambiar: 1, Cancelar: 2 },
					submit: function(e,v,m,f){
						if(v==1){
							$.ajax({
								type: "POST",
								data: {p1:$("#_p1").val(),p2:$("#_p2").val(),p3:$("#_p3").val(),p4:$("#_p4").val(),cos:$("#_cos").val(),ids:s },
								url: "'.site_url($this->url.'asignaprecio').'",
								complete:
									function(r,s,x){
										alert(r);
									}
							});
						}else if( v == 2){

						}
					}
				});
			}else{
				alert("Seleccione al menos un producto");
			}
		}';

		// Consulta de Movimiento
		$funciones .= '
		function consulta(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				window.open(\''.site_url('inventario/sinv/consulta/').'/\'+ret.id, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Por favor Seleccione un Producto</h1>");
			}
		};
		';

		// Redondear Precios
		$funciones .= '
		function redondear(){
			var fredo=$.prompt("<h1>Redondear solo cuando el precio sea mayor a:</h1><center><input class=\'inputnum\' type=\'text\' id=\'fredo_mayor\' name=\'mayor\' value=\'0.00\' maxlengh=\'10\' size=\'10\' > <br>Tenga en cuenta de que esta operacion es irreversible.</center><br/>", {
				buttons: { Redondear: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						if( f.mayor > 0 ) {
							$.ajax({ url: "'.site_url('inventario/sinv/redondear').'/"+f.mayor,
							complete: function(){ alert(("Redondeo Finalizado")) }
							});
						} else {
							alert("Debe colocar un numero mayor que 0");
						}
					}
				}
			});
			fredo.bind("promptloaded", function(e){ $("#fredo_mayor").numeric("."); });
		};';

		//Aumento de Precios
		$funciones .= '
		function auprec(){
			$.post("'.site_url($this->url.'tasaactual').'", function(data){
				var json = JSON.parse(data);
				if (json.tasa == 0){
					alert("No existe ninguna tasa registrada en moneda USD, Por favor registre una tasa en moneda USD en el modulo de monedas");
				}else{
					$.prompt("<h1>Porcentaje de Aumento o Disminuci&oacute;n (-):</h1><center><input class=\'inputnum\' type=\'text\' id=\'porcen\' name=\'porcen\' value=\'0.00\' maxlengh=\'10\' size=\'10\' autocomplete=\'off\'><br>Para aumentar los precios use el primer bot&oacute;n, para aumentar el costo estandard y recalcular los precios seg&uacute;n el margen establecido use el segundo bot&oacute;n.</center><br/>",{
						buttons: { "Aumentar Precios": 1, "Aumentar Costo":2, Cancelar: false },
						submit: function(e,v,m,f){
							if (v) {
								if( f.porcen != 0 ) {
									if (v == 1){
										$.ajax({ url: "'.site_url('inventario/sinv/auprec').'/"+f.porcen,
											success: function(data){
												alert(data);
												$("#newapi'.$grid0.'").trigger("reloadGrid");
											}
										});
									} else {
										$.ajax({ url: "'.site_url('inventario/sinv/austandar').'/"+f.porcen,
											success: function(data){
												alert(data);
												$("#newapi'.$grid0.'").trigger("reloadGrid");
											}
										});
									}
								} else {
									alert("Debe colocar un porcentaje diferente a 0");
								}
							}
						}
					});
				}
			});
		};';

		//Aumento de Precios Barinas
		$funciones .= '
		function auprecb(){
			$.post("'.site_url($this->url.'tasaactual').'", function(data){
				var json = JSON.parse(data);
				if (json.tasa == 0){
					alert("No existe ninguna tasa registrada en moneda USD, Por favor registre una tasa en moneda USD en el modulo de monedas");
				}else{
					$.prompt("<h1 style=\'color:#F72D2D; text-align: center;\'>OJO: ***** SOLO PARA BARINAS *****</h1><h2>Porcentaje de Aumento o Disminuci&oacute;n (-):</h2><center><input class=\'inputnum\' type=\'text\' id=\'porcen\' name=\'porcen\' value=\'0.00\' maxlengh=\'10\' size=\'10\' autocomplete=\'off\'><br>Para aumentar los precios use el primer bot&oacute;n, para aumentar el costo estandard y recalcular los precios seg&uacute;n el margen establecido use el segundo bot&oacute;n.</center><br/>",{
						buttons: { "Aumentar Precios": 1, "Aumentar Costo":2, Cancelar: false },
						submit: function(e,v,m,f){
							if (v) {
								if( f.porcen != 0 ) {
									if (v == 1){
										$.ajax({ url: "'.site_url('inventario/sinv/auprecb').'/"+f.porcen,
											success: function(data){
												alert(data);
												$("#newapi'.$grid0.'").trigger("reloadGrid");
											}
										});
									} else {
										$.ajax({ url: "'.site_url('inventario/sinv/austandar').'/"+f.porcen,
											success: function(data){
												alert(data);
												$("#newapi'.$grid0.'").trigger("reloadGrid");
											}
										});
									}
								} else {
									alert("Debe colocar un porcentaje diferente a 0");
								}
							}
						}
					});
				}
			});
		};';

		// Fija Margenes
		$funciones .= '
		function fijamarg(){
			$margen1 = 35;
			$margen2 = 30
			$margen3 = 25
			$margen4 = 20;
			$.prompt( "<h1>Fijar Porcentaje:</h1><br><center><table width=\'100%\'><tr><td>Margen 1</td><td><input class=\'inputnum\' type=\'text\' id=\'margen1\' name=\'margen1\' value=\'35.00\' maxlengh=\'10\' size=\'10\' ></tb></tr><tr><td>Margen 2</td><td><input class=\'inputnum\' type=\'text\' id=\'margen2\' name=\'margen2\' value=\'30.00\' maxlengh=\'10\' size=\'10\' ></tb></tr><tr><td>Margen 3</td><td><input class=\'inputnum\' type=\'text\' id=\'margen3\' name=\'margen3\' value=\'25.00\' maxlengh=\'10\' size=\'10\' ></tb></tr><tr><td>Margen 4</td><td><input class=\'inputnum\' type=\'text\' id=\'margen4\' name=\'margen4\' value=\'20.00\' maxlengh=\'10\' size=\'10\' ></tb></tr></table></center><br/>", {
				buttons: { Aplicar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						if( f.margen1>0  && f.margen2>0 && f.margen3>0 && f.margen4>0 ) {
							$.ajax({ url: "'.site_url('inventario/sinv/fijamarg').'/"+f.margen1+"/"+f.margen2+"/"+f.margen3+"/"+f.margen4,
							success: function(data){ alert(data); $("#newapi'.$grid0.'").trigger("reloadGrid"); }
							});
						} else {
							alert("Debe colocar porcentajes mayores a 0");
						}
					}
				}
			});
		}
		';

		//Aumento de Precios al Mayor
		$funciones .= '
		function auprecm(){
			$.prompt( "<h1>Porcentaje de Aumento o Disminucion (-) Precios al Mayor:</h1><center><input class=\'inputnum\' type=\'text\' id=\'porcen\' name=\'porcen\' value=\'0.00\' maxlengh=\'10\' size=\'10\' ></center><br/>", {
				buttons: { Aplicar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						if( f.porcen != 0 ) {
							$.ajax({ url: "'.site_url('inventario/sinv/auprecm').'/"+f.porcen,
								complete: function(){
									alert("Aumento Finalizado");
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}
							});
						}else{
							alert("Debe colocar un porcentaje mayor que 0");
						}
					}
				}
			});
		};
		';

		//Cambio de IVA
		$mfecha = $this->datasis->dameval('SELECT MAX(fecha) FROM civa');
		$mSQL = "
		SELECT 0 exento,  'EXCENTO 0' nombre
		UNION ALL
		SELECT tasa,      CONCAT('TASA ',tasa)      nombre FROM civa WHERE fecha='$mfecha'
		UNION ALL
		SELECT redutasa,  CONCAT('REDUCIDA ',redutasa)  nombre FROM civa WHERE fecha='$mfecha'
		UNION ALL
		SELECT sobretasa, CONCAT('SOBRETASA ',sobretasa) nombre FROM civa WHERE fecha='$mfecha'
		";
		$ivas = $this->datasis->llenaopciones($mSQL, true, 'mivas');
		$ivas = str_replace('"',"'",$ivas);
		$funciones .= '
		function cambiva(){
			$.prompt( "<h1>Cambio de I.V.A.:</h1><br/><center>'.$ivas.'</center><br/>", {
				buttons: { Aplicar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({ url: "'.site_url('inventario/sinv/cambiva').'/"+f.mivas,
							success: function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}
						});
					}
				}
			});
		};
		';

		// Cambiar Ubicaciones
		$funciones .= '
		function cambiaubica(){
			$.prompt( "<h1>Cambiar Ubicacion de los productos filtrados):</h1><br/><center><input  type=\'text\' id=\'mubica\' name=\'mubica\' value=\'\' maxlengh=\'9\' size=\'10\' ></center><br/>", {
				buttons: { Aplicar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({
							url: "'.site_url('inventario/sinv/cambiaubica').'/"+f.mubica,
							complete: function(){ alert("Cambio Finalizado") }
						});
					}
				}
			});
		};
		';

		//Cambia y fusiona codigo
		$funciones .= '
		function sinvcodigo(mviejo){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret  = $("#newapi'.$grid0.'").getRowData(id);
				var yurl = "";
				$.prompt("<h1>Cambiar el c&oacute;digo ("+ret.codigo+") por:</h1><center><input type=\'text\' id=\'mcodigo\' name=\'mcodigo\' value=\'"+$.trim(ret.codigo)+"\' maxlengh=\'10\' size=\'15\' autocomplete=\'off\'><br/>Mantener producto anterior <input type=\'checkbox\' id=\'mdeja\' name=\'mdeja\' value=\'1\' ><br/></center>", {
					buttons: { Cambiar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							if( f.mdeja != 1 ) { f.mdeja = 0;}
							if( f.mcodigo == null ){
								alert("Cancelado por el usuario");
							} else if( f.mcodigo == "" ) {
								alert("Cancelado,  Codigo vacio");
							} else if( $.trim(f.mcodigo) == $.trim(ret.codigo) ) {
								alert("No registro ningun cambio");
							} else {
								yurl = encodeURIComponent(mcodigo);
								$.ajax({
									url: \''.site_url('inventario/sinv/sinvcodigoexiste').'\',
									global: false,
									type: "POST",
									data: ({ codigo: f.mcodigo, vcodigo:ret.codigo }),
									dataType: "json",
									async: false,
									success: function(sino) {
										if(sino.exist=="S"){
											if(sino.puede=="S"){
												apprise(
													"Ya existe el c&oacute;digo <div style=\"color:green;font-size: 3em;font-weight: bold \">"+f.mcodigo+"</div><p>Si prosigue se eliminara el producto anterior <b style=\'color:blue\'>"+ret.codigo+"</b> y<br/> todo el movimiento de este, pasara al c&oacute;digo <b style=\'color:green\'>"+f.mcodigo+"</b>,<br> esta operaci&oacute;n es <b style=\"color:red;\">IRREVERSIBLE</b>.</p>"+
													"<b style=\'color:green\'>"+f.mcodigo+"</b>: "+sino.descrip+"<br>"+
													"<b style=\'color:blue\'>"+ret.codigo+"</b>: "+ret.descrip+"<br>"+
													"<p style=\"align: center;\">Desea <strong>Fusionarlos?</"+"strong></p>",
													{"verify":true,"textYes":"Confirmar Fusi&oacute;n","textNo":"Cancelar"},
													function(r){
														if(r){ sinvcodigocambia("S", $.trim(ret.codigo), f.mcodigo, f.mdeja ); }
													}
												);
											}else{
												apprise("Ya existe el c&oacute;digo <div style=\"font-size: 3em;font-weight: bold \">"+f.mcodigo+"</"+"div><b style=\'color:red\'>"+sino.error+"</b>");
											}
										}else{
											apprise(
												"<h1>Sustituir el c&oacute;digo actual Por:</h1> <center><h2 style=\"background: #ddeedd\">"+f.mcodigo+"</"+"h2></"+"center> <p>Al cambiar de c&oacute;digo el producto, todos los<br/> movimientos y estad&iacute;sticas se cambiaran<br/> correspondientemente. Esta operaci&oacute;n es <b style=\'color:red;\'>irreversible</b></p>",
												{"verify":true,"textYes":"Aceptar","textNo":"Cancelar"},
												function(r) {
													if (r) { sinvcodigocambia("N", $.trim(ret.codigo), f.mcodigo, f.mdeja); }
												}
											)
										}
									},
									error: function(h,t,e) { alert("Error..codigo="+yurl+" ",e) }
								});
							}
						}
					}
				})

			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		//Cambia y fusiona codigo
		$funciones .= '
		function sinvcodigocambia( mtipo, mviejo, mcodigo, mdeja ) {
			var id   = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret  = $("#newapi'.$grid0.'").getRowData(id);
			$.ajax({
				url: \''.site_url('inventario/sinv/sinvcodigo').'\',
				global: false,
				type: "POST",
				data: ({ tipo:  mtipo,
					viejo: encodeURIComponent(mviejo),
					codigo: encodeURIComponent(mcodigo),
					deja: mdeja }),
				dataType: "text",
				async: false,
				success: function(sino) {
					alert("Cambio finalizado "+sino);
					$("#newapi'.$grid0.'").trigger("reloadGrid");
				},
				error: function(h,t,e) {alert("Error.." )}
			});
		};
		';

		// Busca si esta la opcion en tmenus
		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE modulo='SINVOTR' AND proteo='cambiamarca'";
		if ( $this->datasis->dameval($mSQL) == 0 )
			$this->db->query("INSERT INTO tmenus SET modulo='SINVOTR', secu=14, titulo='Cambiar Marcas', mensaje='Cambia las Marcas de los productos seleccionados', proteo='cambiamarca', ejecutar='cambiamarca'");

		// Cambia las marcas de los productos seleccionados
		$mSQL = "SELECT marca, marca nombre FROM marc ORDER BY marca";
		$marca = $this->datasis->llenaopciones($mSQL, true, 'mmarca');
		$marca = str_replace('"',"'",$marca);
		$funciones .= '
		function cambiamarca(){
			var s = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if ( s.length == 0 ){
				$.prompt("<h1>Debe seleccionar al menos un Producto</h1>");
			} else {
				var estados = {
				state0: {
					html : "<h1>Cambiar Marca de los productos seleccionados:</h1><br/><center>'.$marca.'</center><br/>",
					buttons: { Aplicar: true, Cancelar: false },
					focus: 1,
					submit: function(e,v,m,f){
						if (v) {
							if( f.mmarca==null ){
								alert("Cancelado por el usuario"); // No se da
							} else if( f.mmarca=="-" ) {
								$.prompt.goToState("state0");
							} else {
								e.preventDefault();
								$.ajax({
									url: "'.site_url('inventario/sinv/sinvcammarca/').'",
									global: false,
									type: "POST",
									data: ({ marca : f.mmarca, productos : s }),
									dataType: "text",
									async: false,
									success: function(sino) {
										$("#newapi'.$grid0.'").trigger("reloadGrid");
										$.prompt.getState(\'state1\').find(\'#in_prome1\').text(sino);
										$.prompt.goToState(\'state1\');
									},
									error: function(h,t,e)  {
										$.prompt.getState(\'state1\').find(\'#in_prome1\').text("Error..marca="+f.marca+" "+e);
										$.prompt.goToState(\'state1\');
								}});
							}
						}
					}
				},
				state1: {
					html: "<h1><div id=\'in_prome1\'></div></h1>",
					buttons: { Volver: -1, Salir: 0  },
					submit: function(e,v,m,f){
						if ( v == 0) $.prompt.close()
						else $.prompt.goToState("state0");
						e.preventDefault();
					}
				}};
				$.prompt(estados);
			}
		};
		';

		// Busca si estan la opcion en tmenus
		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE modulo='SINVOTR' AND proteo='cambiagrupo'";
		if ( $this->datasis->dameval($mSQL) == 0 )
			$this->db->query("INSERT INTO tmenus SET modulo='SINVOTR', secu=15, titulo='Cambiar Grupos', mensaje='Cambia el Grupo de los productos seleccionados', proteo='cambiagrupo'");

		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE modulo='SINVOTR' AND proteo='activarsele'";
		if ( $this->datasis->dameval($mSQL) == 0 )
			$this->db->query("INSERT INTO tmenus SET modulo='SINVOTR', secu=16, titulo='Activar/Desactivar', mensaje='Activar/Desactivar productos seleccionados', ejecutar='activarsele', proteo='activarsele'");


		// Cambia los grupos de los productos seleccionados
		$mSQL   = "SELECT grupo, CONCAT(grupo,' ', nom_grup) nombre FROM grup WHERE tipo='I' ORDER BY grupo";
		$mgrupo = $this->datasis->llenaopciones($mSQL, true, 'mgrupo');
		$mgrupo = str_replace('"',"'",$mgrupo);

		$funciones .= '
		function cambiagrupo(){
			var s = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if ( s.length == 0 ){
				$.prompt("<h1>Debe seleccionar al menos un Producto</h1>");
			} else {
				$.prompt( "<h1>Cambiar Grupo de los productos seleccionados:</h1><br/><center>'.$mgrupo.'</center><br/>",
				{
					buttons: { Aplicar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							if( f.mgrupo==null ){
								apprise("Cancelado por el usuario");
							} else if( f.mgrupo == "" ) {
								apprise("<h1>Cancelado</h1>Grupos vacios");
							} else {
								$.ajax({
									url: "'.site_url('inventario/sinv/sinvcamgrup/').'",
									global: false,
									type: "POST",
									data: ({ grupo : f.mgrupo, productos : s }),
									dataType: "text",
									async: false,
									success: function(sino) {
										alert("Informacion: "+sino);
										$("#newapi'.$grid0.'").trigger("reloadGrid");
									},
									error: function(h,t,e)  { apprise("Error..grupo="+f.mgrupo+" ",e) }
								});
							}

						}
					}
				});
			}
		};';


		$funciones .= '
		function activarsele(){
			var s    = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			var murl = "/sinvactivar";
			if ( s.length == 0 ){
				$.prompt("<h1>Debe seleccionar al menos un Producto</h1>");
			} else {
				$.prompt( "<h1>Activar o desactivar productos :</h1><br/><br/>",
				{
					buttons: { Activar: 1, Desactivar: 2, Cancelar: 0 },
					submit: function(e,v,m,f){
						if (v == 1 ) {  // Activar
							murl = "/sinvactivar";
						} else if( v==2 ) { //Desactivar
							murl = "/sinvdesactivar";
						}

						if ( v > 0 ){
							$.ajax({
								url: "'.site_url('inventario/sinv/').'"+murl,
								global: false,
								type: "POST",
								data: ({ productos : s }),
								dataType: "text",
								async: false,
								success: function(sino) {
									alert(sino);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}
//								error: function(h,t,e)  { apprise("Error: ",e) }
							});
						}
					}
				});
			}
		};';

		//Prepara los productos para un conteo de auditoria
		$funciones .= '
		function sinvaudit(){
			var s = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(s.length == 0 ){
				$.prompt("<h1>Debe seleccionar al menos un Producto</h1>");
			}else{
				$.ajax({
					url: "'.site_url('inventario/sinv/sinvaudit/').'",
					global: false,
					type: "POST",
					data: ({ sinvs : s }),
					dataType: "text",
					async: false,
					success: function(data) {
						alert(data);
						//$("#newapi'.$grid0.'").trigger("reloadGrid");
					},
					error: function(h,t,e) { apprise("Error en la respuesta",e) }
				});
			}
		};';

		// Busca si estan la opcion en tmenus
		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE modulo='SINVOTR' AND proteo='recaldolar'";
		if($this->datasis->dameval($mSQL) == 0)
			$this->db->query("INSERT INTO tmenus SET modulo='SINVOTR', secu=16, titulo='Recalcular $', mensaje='Recalcular precios segun cambio de dolar a los productos seleccionados', proteo='recaldolar', ejecutar='recaldolar()'");

		$options = array(
			'0' => 'No cambiar',
			'1' => 'Colocar Precio 1',
			'2' => 'Colocar Precio 2',
			'3' => 'Colocar Precio 3',
			'4' => 'Colocar Precio 4'
		);
		$flote = form_dropdown('mlote', $options, '0', 'id="mlote"');
		$flote = addslashes($flote);
		$flote = str_replace("\n",'',$flote);

		// Cambia los precios segun el valor del dolar
		$funciones .= '
		function recaldolar(){
			$.prompt( "<h1>Modificar precios seg&uacute;n nueva tasa de Cambio:</h1><br/><div style=\'text-align: center\'><input class=\'inputnum\' type=\'text\' id=\'mcambio\' name=\'mcambio\' value=\'1\' maxlengh=\'10\' size=\'15\' autocomplete=\'off\'><br />Acci&oacute;n para los lotes:<br />'.$flote.'</div>",
			{
				buttons: { Aplicar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						if(f.mcambio==1){
							apprise("Para una tasa de 1 no es necesario hacer nada!!");
						}else if(f.mcambio == 0){
							apprise("<h1>Cancelado</h1>Tasa = 0 ");
						}else{
							$.ajax({
								url: "'.site_url('inventario/sinv/recaldolar/').'",
								global: false,
								type: "POST",
								data: ({ cambio : f.mcambio, lote : f.mlote }),
								dataType: "text",
								async: false,
								success: function(sino){
									alert("Información: "+sino);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								},
								error: function(h,t,e){ apprise("Error..grupo="+h+" ",e) }
							});
						}
					}
				}
			});
			$("#mcambio").focus();
		};
		';

		$funciones .= '
		function estrucost(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				'.$this->datasis->jwinopen(site_url('formatos/ver/SINVEC').'/\'+id').';
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		};';

		// Busca si estan la opcion en tmenus
		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE modulo='SINVOTR' AND proteo='aplicacion'";
		if ( $this->datasis->dameval($mSQL) == 0 )
			$this->db->query("INSERT INTO tmenus SET modulo='SINVOTR', secu=17, titulo='Aplicaciones', mensaje='Aplicaciones', proteo='aplicacion', ejecutar='aplicacion()'");

		// Busca si estan la opcion en tmenus
		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE modulo='SINVOTR' AND proteo='areas'";
		if ( $this->datasis->dameval($mSQL) == 0 )
			$this->db->query("INSERT INTO tmenus SET modulo='SINVOTR', secu=18, titulo='Areas', mensaje='Areas', proteo='areas', ejecutar='areas()'");

		$funciones .= '
		function aplicacion(){
			$.post("'.site_url('inventario/sinv/aplicaform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"APLICACIONES", width: 230, height: 320, modal: true } );
				$("#fshow").dialog( "open" );
			});
		};';

		$funciones .= '
		function areas(){
			$.post("'.site_url('inventario/sinv/areaform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"AREAS", width: 230, height: 320, modal: true } );
				$("#fshow").dialog( "open" );
			});
		};';


		// Busca si estan la opcion en tmenus
		$this->datasis->creaentmenus('SINVOTR', 'enviapos', 'Enviar a PDV', 'Enviar a PDV' );

		$funciones .= '
		function enviapos(){
			$.prompt("<h1>Enviar inventario a Puntos de Ventas</h1>",
			{
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.post("'.site_url('inventario/sinv/enviapos').'",
						function(data){ alert("Envio Realizado") });
					}
				}
			});

		};';

		//**************************************************************
		//Funcion llevar todos los productos a dolar
		//
		$mSQL    = "SELECT moneda, CONCAT(moneda,' ', descrip) nombre FROM mone WHERE moneda IN ('USD','VES') ORDER BY moneda";
		$mmoneda = $this->datasis->llenaopciones($mSQL, true, 'mmoneda');
		$mmoneda = str_replace('"',"'",$mmoneda);

		$mSQL   = "SELECT grupo, CONCAT(grupo,' ', nom_grup) nombre FROM grup WHERE tipo='I' ORDER BY grupo";
		$mgrupos = $this->datasis->llenaopciones($mSQL, true, 'mgrupos');
		$mgrupos = str_replace('"',"'",$mgrupos);
		$funciones .= '
		function cambiomoneda(){
			var envia = "";
			var mone  = "";
			$.prompt( "<h1>Esta opcion permite cambiar los productos de moneda usada como base de calculo, de no seleccionar un grupo se aplicara el cambio a todos los productos</h1><br/><center>Seleccione Grupo:<br/>'.$mgrupos.'</center><br/><br/><center>Seleccione Moneda a Cambiar:<br/>'.$mmoneda.'</center><br/>",
			{
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						if( f.mgrupos == "-" ) {
							envia = "T";
						}else{
							envia = f.mgrupos;
						}
						if( f.mmoneda == "-" ) {
							alert("Debe seleccionar una moneda");
							return false;
						}
						if( f.mmoneda == "USD" ) {
							mone = "D";
						}else{
							mone = "B";
						}
						$.post("'.site_url('inventario/sinv/cambiomoneda').'/"+envia+"/"+mone,
						function(data){
							alert(data);
							location.reload();
						});
					}
				}
			});

		};';

		return $funciones;

	}

	//******************************************************************
	//Devuelve tasa actual
	//
	function tasaactual(){
		$data=array();
		$tasa=$this->datasis->tasadolar();
		$data['tasa'] =$tasa;
		echo json_encode($data);
	}

	//**************************************************************
	//Funcion llevar todos los productos a dolar
	//
	function cambiomoneda($grupo,$moneda){
		$tasa=$this->datasis->tasadolar();
		if($tasa==0){
			echo 'No existe tasa registrada en moneda USD';
		}else{
			//Pasa de Bolivar a Dolar todos los productos
			if($grupo=='T' && $moneda=='D'){
				$cantidad=$this->datasis->dameval("SELECT COUNT(*) AS a FROM sinv WHERE tasad=0 OR moneda='B'");
				if($cantidad>0){
					$query="UPDATE sinv
							SET
							tasad=$tasa,
							moneda='D',

							based1=ROUND(IF(base1=0,0,base1/$tasa),4),
							based2=ROUND(IF(base2=0,0,base2/$tasa),4),
							based3=ROUND(IF(base3=0,0,base3/$tasa),4),
							based4=ROUND(IF(base4=0,0,base4/$tasa),4),

							preciod1=ROUND(IF(precio1=0,0,precio1/$tasa),4),
							preciod2=ROUND(IF(precio2=0,0,precio2/$tasa),4),
							preciod3=ROUND(IF(precio3=0,0,precio3/$tasa),4),
							preciod4=ROUND(IF(precio4=0,0,precio4/$tasa),4),

							ultimod=ROUND(IF(ultimo=0,0,ultimo/$tasa),4),
							pondd=ROUND(IF(pond=0,0,pond/$tasa),4),
							dolar=ROUND(IF(standard=0,0,standard/$tasa),4),
							cotizaciond=ROUND(IF(cotizacion=0,0,cotizacion/$tasa),4)

							WHERE tasad=0 OR moneda='B'";
					$this->db->query($query);
				}
				echo 'Proceso Finalizado, se dolarizaron '.$cantidad.' productos';
			}
			//Pasa de Bolivar a Dolar el grupo seleccionado
			if($grupo<>'T' && $moneda=='D'){
				$cantidad=$this->datasis->dameval("SELECT COUNT(*) AS a FROM sinv WHERE grupo='$grupo' AND moneda='B'");
				if($cantidad>0){
					$query="UPDATE sinv
							SET
							tasad=$tasa,
							moneda='D',

							based1=ROUND(IF(base1=0,0,base1/$tasa),4),
							based2=ROUND(IF(base2=0,0,base2/$tasa),4),
							based3=ROUND(IF(base3=0,0,base3/$tasa),4),
							based4=ROUND(IF(base4=0,0,base4/$tasa),4),

							preciod1=ROUND(IF(precio1=0,0,precio1/$tasa),4),
							preciod2=ROUND(IF(precio2=0,0,precio2/$tasa),4),
							preciod3=ROUND(IF(precio3=0,0,precio3/$tasa),4),
							preciod4=ROUND(IF(precio4=0,0,precio4/$tasa),4),

							ultimod=ROUND(IF(ultimo=0,0,ultimo/$tasa),4),
							pondd=ROUND(IF(pond=0,0,pond/$tasa),4),
							dolar=ROUND(IF(standard=0,0,standard/$tasa),4),
							cotizaciond=ROUND(IF(cotizacion=0,0,cotizacion/$tasa),4)

							WHERE grupo='$grupo' AND moneda='B'";
					$this->db->query($query);
				}
				echo 'Proceso Finalizado, se dolarizaron '.$cantidad.' productos';
			}
			//Pasa de Dolar a Bolivar todos los productos
			if($grupo=='T' && $moneda=='B'){
				$cantidad=$this->datasis->dameval("SELECT COUNT(*) AS a FROM sinv WHERE tasad=0 OR moneda='D'");
				if($cantidad>0){
					$query="UPDATE sinv
							SET
							tasad=$tasa,
							moneda='B',

							base1=ROUND(IF(based1=0,0,based1*$tasa),2),
							base2=ROUND(IF(based2=0,0,based2*$tasa),2),
							base3=ROUND(IF(based3=0,0,based3*$tasa),2),
							base4=ROUND(IF(based4=0,0,based4*$tasa),2),

							precio1=ROUND(IF(preciod1=0,0,preciod1*$tasa),2),
							precio2=ROUND(IF(preciod2=0,0,preciod2*$tasa),2),
							precio3=ROUND(IF(preciod3=0,0,preciod3*$tasa),2),
							precio4=ROUND(IF(preciod4=0,0,preciod4*$tasa),2),

							ultimo=ROUND(IF(ultimod=0,0,ultimod*$tasa),2),
							pond=ROUND(IF(pondd=0,0,pondd*$tasa),2),
							standard=ROUND(IF(dolar=0,0,dolar*$tasa),2),
							cotizacion=ROUND(IF(cotizaciond=0,0,cotizaciond*$tasa),2)

							WHERE tasad=0 OR moneda='D'";
					$this->db->query($query);
				}
				echo 'Proceso Finalizado, se pasaron a Bolivares '.$cantidad.' productos';
			}
			//Pasa de Dolar a Bolivar los productos de grupo seleccionado
			if($grupo<>'T' && $moneda=='B'){
				$cantidad=$this->datasis->dameval("SELECT COUNT(*) AS a FROM sinv WHERE grupo='$grupo' AND moneda='D'");
				if($cantidad>0){
					$query="UPDATE sinv
							SET
							tasad=$tasa,
							moneda='B',

							base1=ROUND(IF(based1=0,0,based1*$tasa),2),
							base2=ROUND(IF(based2=0,0,based2*$tasa),2),
							base3=ROUND(IF(based3=0,0,based3*$tasa),2),
							base4=ROUND(IF(based4=0,0,based4*$tasa),2),

							precio1=ROUND(IF(preciod1=0,0,preciod1*$tasa),2),
							precio2=ROUND(IF(preciod2=0,0,preciod2*$tasa),2),
							precio3=ROUND(IF(preciod3=0,0,preciod3*$tasa),2),
							precio4=ROUND(IF(preciod4=0,0,preciod4*$tasa),2),

							ultimo=ROUND(IF(ultimod=0,0,ultimod*$tasa),2),
							pond=ROUND(IF(pondd=0,0,pondd*$tasa),2),
							standard=ROUND(IF(dolar=0,0,dolar*$tasa),2),
							cotizacion=ROUND(IF(cotizaciond=0,0,cotizaciond*$tasa),2)

							WHERE grupo='$grupo' AND moneda='D'";
					$this->db->query($query);
				}
				echo 'Proceso Finalizado, se pasaron a Bolivares '.$cantidad.' productos';
			}
		}
	}

	function enviapos(){
		if ( !$this->datasis->istabla('enviapos') ) {
			$mSQL = "
			CREATE TABLE enviapos (
				codigo   CHAR(15) NOT NULL DEFAULT '',
				numero   CHAR(8) NOT NULL DEFAULT '',
				precio1  DECIMAL(15,2) NOT NULL DEFAULT '0.00',
				precio2  DECIMAL(15,2) NOT NULL DEFAULT '0.00',
				precio3  DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				precio4  DECIMAL(15,2) NOT NULL DEFAULT '0.00',
				precio5  DECIMAL(15,2) NOT NULL DEFAULT '0.00',
				vprecio1 DECIMAL(15,2) NOT NULL DEFAULT '0.00',
				vprecio2 DECIMAL(15,2) NOT NULL DEFAULT '0.00',
				vprecio3 DECIMAL(15,2) NOT NULL DEFAULT '0.00',
				vprecio4 DECIMAL(15,2) NOT NULL DEFAULT '0.00',
				vprecio5 DECIMAL(15,2) NOT NULL DEFAULT '0.00',
				fecha    DATE NOT NULL DEFAULT '2000-06-01',
				hora     CHAR(8) NULL DEFAULT NULL,
				usuario CHAR(12) NULL DEFAULT NULL,
				UNIQUE INDEX fechacod (fecha, codigo),
				INDEX fecha (fecha)
			)
			ENGINE=MyISAM
			;";
		}

		$usuario = $this->secu->usuario();
		$dbuser  = $this->db->escape($usuario);
		$mSQL = "REPLACE INTO enviapos (codigo, numero,     precio1, precio2, precio3, precio4, fecha, hora, usuario )
				 SELECT                 codigo, 'INVENTAR', precio1, precio2, precio3, precio4, curdate(), curtime(), ${dbuser} usuario
				 FROM sinv WHERE activo='S'";
		$this->db->query($mSQL);

		$this->datasis->traevalor('MANDARPOS','Enviar precios a PDV');
		$mSQL = "UPDATE valores SET valor='S' WHERE nombre='MANDARPOS' ";
		$this->db->query($mSQL);

		$this->db->query('CALL sp_sinvamaes()');
		echo "Envio Realizado";
	}

	function asignaprecio(){
		$pp1  = round(floatval($this->input->post('p1')),2);
		$pp2  = round(floatval($this->input->post('p2')),2);
		$pp3  = round(floatval($this->input->post('p3')),2);
		$pp4  = round(floatval($this->input->post('p4')),2);
		$costo= round(floatval($this->input->post('cos')),2);
		$ids  = $this->input->post('ids');

		if(is_array($ids)){
			if($pp1>=$pp2 && $pp2>=$pp3 && $pp3>=$pp4 && $pp1>$costo && $pp2>$costo && $pp3>$costo && $pp4>$costo && $pp1*$pp2*$pp3*$pp4>0){
				foreach($ids as $id){
					$id=intval($id);
					if($id>0){
						if($costo>0){
							$setcosto=",ultimo  = IF(ultimo=0,${costo},ultimo),
							pond    = IF(pond=0  ,${costo},pond) ";
						}
						$mSQL="UPDATE sinv SET
							precio1 = ${pp1}, base1=ROUND(${pp1}*100/(100+iva),2),
							precio2 = ${pp2}, base2=ROUND(${pp2}*100/(100+iva),2),
							precio3 = ${pp3}, base3=ROUND(${pp3}*100/(100+iva),2),
							precio4 = ${pp4}, base4=ROUND(${pp4}*100/(100+iva),2) ${setcosto}
							WHERE id=${id} AND formcal IN ('P','U','M')";
						$this->db->simple_query($mSQL);

						$mSQL="UPDATE sinv SET
							margen1=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,GREATEST(pond,ultimo)))*100)/base1),2),
							margen2=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,GREATEST(pond,ultimo)))*100)/base2),2),
							margen3=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,GREATEST(pond,ultimo)))*100)/base3),2),
							margen4=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,GREATEST(pond,ultimo)))*100)/base4),2)
							WHERE formcal IN ('P','U','M') AND id=${id}";
						$this->db->simple_query($mSQL);

						logusu('sinv','Cambio de precios producto id='.$id);
					}
				}
				echo 'Precios cambiados';
			}else{
				echo 'Precios no cumplen con la jerarquia';
			}
		}
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';

		$ngrid = '#newapi'.$grid0;
		$bodyscript .= '
		var verinactivos = 0;
		var mstatus = "";
		';

		// Agregar
		$bodyscript .= '
		function sinvadd() {
			var id   = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			var murl = "'.site_url('inventario/sinv/dataedit/create').'";
			var grid = $("'.$ngrid.'");
			mstatus = "I";
			if (id)  murl = murl+"/"+id ;
			$.post(murl,
			function(data){
				$("#fborra").html("");
				$("#fedita").html(data);
				$("#fedita").dialog({
					autoOpen: false, height: 560, width: 850, modal: true,
					buttons: {
						"Guardar y Cerrar": function(){
							var murl = $("#df1").attr("action");
							var mapli = "";
							var marea = "";
							var mdata = $("#df1").serializeArray();
							mdata.forEach(function ( cv, indice){
								if (cv.name == "aplicacion"){ mapli += cv.value+", ";}
							});
							mdata.forEach(function ( cv, indice){
								if (cv.name == "aplicacion"){ cv.value = mapli;}
							});
							mdata.forEach(function ( cv, indice){
								if (cv.name == "area"){	marea += cv.value+", ";	}
							});
							mdata.forEach(function ( cv, indice){
								if (cv.name == "area"){	cv.value = marea;}
							});
							$.ajax({
								type: "POST", dataType: "html", async: false,
								url: murl,
								data: mdata,
								success: function(r,s,x){
									try{
										var json = JSON.parse(r);
										if(json.status == "A"){
											var fnclose = $("#fedita").dialog("option", "beforeClose");
											$("#fedita").dialog("option", "beforeClose", null);
											$("#fedita").dialog("close");
											$("#fedita").dialog("option", "beforeClose", fnclose);

											grid.trigger("reloadGrid");
											setTimeout(function(){ $("'.$ngrid.'").jqGrid(\'setSelection\',json.pk.id);}, 500);

											idactual = json.pk.id;
											return true;
										}else{
											$.prompt("Error: "+json.mensaje);
										}
									}catch(e){
										$("#fedita").html(r);
									}
								}
							})
						},
						"Guardar y Seguir": function(){
							var bValid = true;
							var murl = $("#df1").attr("action");
							$.ajax({
								type: "POST", dataType: "html", async: false,
								url: murl,
								data: $("#df1").serialize(),
								success: function(r,s,x){
									try{
										var json = JSON.parse(r);
										if(json.status == "A"){
											var fnclose = $("#fedita").dialog("option", "beforeClose");
											$("#fedita").dialog("option", "beforeClose", null);
											$("#fedita").dialog("close");
											$("#fedita").dialog("option", "beforeClose", fnclose);

											grid.trigger("reloadGrid");
											setTimeout(function(){ $("'.$ngrid.'").jqGrid(\'setSelection\',json.pk.id);}, 500);

											idactual = json.pk.id;
											return true;
										}else{
											$.prompt("Error: "+json.mensaje);
										}
									}catch(e){
										$("#fedita").html(r);
									}
								}
							})
						},
						"Cancelar": function(){
							var fnclose = $("#fedita").dialog("option", "beforeClose");
							$("#fedita").dialog("option", "beforeClose", null);
							$("#fedita").dialog("close");
							$("#fedita").dialog("option", "beforeClose", fnclose);
						}
					},
					close: function(){
						$("#fedita").html("");
					},
					beforeClose: function(event, ui){
						return confirm("Seguro desea cerrar?");
					}
				});
				$("#fedita").dialog("open");
			})
		};';


		$bodyscript .= '
		function sinvedit() {
			var grid = $("'.$ngrid.'");
			var id     = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret     = $("'.$ngrid.'").getRowData(id);
				var mstatus = "E";
				$.post("'.site_url('inventario/sinv/dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog({
						autoOpen: false, height: 560, width: 850, modal: true,
						buttons: {
							"Guardar": function(){
								var murl  = $("#df1").attr("action");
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
									data: mdata,
									success: function(r,s,x){
										try{
											var json = JSON.parse(r);
											if (json.status == "A"){
												var fnclose = $("#fedita").dialog("option", "beforeClose");

												$("#fedita").dialog("option", "beforeClose", null);
												$("#fedita").dialog("close");
												$("#fedita").dialog("option", "beforeClose", fnclose);

												grid.trigger("reloadGrid");
												setTimeout(function(){ $("'.$ngrid.'").jqGrid(\'setSelection\',json.pk.id);}, 500);
												idactual = json.pk.id;
												return true;
											} else {
												$.prompt("Error: "+json.mensaje);
											}
										} catch(e){
											$("#fedita").html(r);
										}
									}
								})
							},
							"Cancelar": function(){
								$("#fedita").html("");

								var fnclose = $("#fedita").dialog("option", "beforeClose");
								$("#fedita").dialog("option", "beforeClose", null);
								$("#fedita").dialog("close");
								$("#fedita").dialog("option", "beforeClose", fnclose);

							}
						},
						close: function(){
							$("#fedita").html("");
						}
					});
					$("#fedita").dialog( "open" );
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function sinvdel(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm("Seguro desea eliminar el registro?")){
					var ret    = $("'.$ngrid.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						$("#fedita").html("");
						try{
							var json = JSON.parse(data);
							if(json.status == "A"){
								$.prompt("<h1>Registro eliminado</h1>");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								$.prompt("<h1>Registro no se puede eliminado</h1>");
							}
						}catch(e){
							$("#fborra").html(data);
							$("#fborra").dialog({
								autoOpen: false, height: 350, width: 450, modal: true,
								buttons: {"Aceptar": function() {
										$(this).dialog("close");
										$("'.$ngrid.'").trigger("reloadGrid");
									}
								}
							});
							$("#fborra").dialog( "open" );
						}
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function sinvshow(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( { title:"INVENTARIO", width: 800, height: 500, modal: true } );
					$("#fshow").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		// Fotos
		$bodyscript .= '
		function verfotos(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				window.open(\''.site_url('inventario/fotos/dataedit').'/\'+id+\'/create\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Por favor Seleccione un Producto</h1>");
			}
		};
		';

		// Fotos
		$bodyscript .= '
		function replicacon(id){
			$.prompt("<h1>Replicar este precio a todos los productos del mismo conjunto?</h1>",
			{
				buttons: { Replicar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.post("'.site_url('inventario/sinv/replicacon')."/".'"+id,
						function(data){
							alert(data);
						});
					}
				}
			});
		}';


		// Pagina Web
		$bodyscript .= '
		function irurl(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret  = $("'.$ngrid.'").getRowData(id);
				if(ret.url.length > 10)
					window.open(ret.url);
			}else{
				$.prompt("<h1>Por favor Seleccione un Producto</h1>");
			}
		};
		';

		// Codigo QR
		$bodyscript .= '
		function codqr(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret  = $("'.$ngrid.'").getRowData(id);
				window.open(\''.site_url('inventario/sinv/sinvqr').'/\'+ret.id, \'_blank\', \'width=420,height=450,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-225), screeny=((screen.availWidth/2)-250)\');
			}else{
				$.prompt("<h1>Por favor Seleccione un Producto</h1>");
			}
		};
		';

		//VALORES PARA EL SUNDECOP
		$bodyscript .= '
		function sundecop(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").getRowData(id);
				mId = id;
				$.post("'.site_url('inventario/sinv/desundecop/modify').'/"+id, function(data){
					$("#fborra").html("");
					$("#fedita").html(data);
					$("#fedita").dialog({
						autoOpen: false, height: 450, width: 550, modal: true,
						title:"Parametros del SUNDECOP",
						buttons: {
							"Guardar": function() {
							var murl = $("#df1").attr("action");
							$.ajax({
								type: "POST", dataType: "html", async: false,
								url: murl,
								data: $("#df1").serialize(),
								success: function(r,s,x){
									if ( r.length == 0 ) {
										apprise("Registro Guardado");
										$( "#fedita" ).dialog( "close" );
										return true;
									} else {
										$("#fedita").html(r);
									}
								}
							})},
						"Cancelar": function() { $( this ).dialog( "close" ); }
						}
					});
					$("#fedita").dialog( "open" );
				});
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		};';

		$bodyscript .= '
		function actdesc(){
			var ids = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selarrrow\');
			$.ajax({
				type: "POST", dataType: "html", async: false,
				url: "'.site_url($this->url.'actdesc').'",
				data: {ids:ids},
				success: function(r,s,x){

					if(r.trim().length>0){
						alert(r);
					}else{
						$("'.$ngrid.'").trigger("reloadGrid");
					}
				}
			});
		}';

		// Detalle del Registro
		$bodyscript .= '
		function detalle(mid){
			var ret = $("'.$ngrid.'").getRowData(mid);
			var mSalida = "<table width=\'100%\' style=\'background:#AAAAAA\'>"
			var mClaser = "<tr class=\'littletablerow\'>";
			var mClaseh = "<tr class=\'littletableheaderc\'>";
			var mBlanco = "<tr class=\'littletablerow\'><td>&nbsp;</td></tr>";
			var mTabla = "<table class=\'bordetabla\' cellpadding=\'1\' cellspacing=\'0\'";

			mSalida += "<tr><td width=\'255\' 	style=\'vertical-align: text-top;\'>";
			mSalida += mTabla+" width=\'250\'>";';

		if($this->datasis->traevalor('SINVREPLICA','Replica los precios por conjunto')=='S')
			$bodyscript .= '
			mSalida += "<tr class=\'tableheaderm\'><th colspan=\'3\'>Precios de Venta <button onclick=\'replicacon("+mid+")\' title=\'Replicar estos precios a todos los productos del conjunto\'>Replicar</button> </th></tr>";
			';
		else
			$bodyscript .= '
			mSalida += "<tr class=\'tableheaderm\'><th colspan=\'4\'>Precios de Venta </th></tr>";
			';

		$bodyscript .= '
			mSalida += "<tr class=\'tableheader\'><th>%</th><th>Base</th><th>Precio</th><th>Precio$</th></tr>";
			mSalida += mClaser+"<tr><td align=\'right\'>"+ret.margen1+"</td><td align=\'right\'>"+nformat(ret.base1,2)+"</td><td align=\'right\'>"+nformat(ret.precio1,2)+"</td><td align=\'right\'>"+nformat(ret.preciod1,2)+"</td></tr>";
			mSalida += mClaser+"<tr><td align=\'right\'>"+ret.margen2+"</td><td align=\'right\'>"+nformat(ret.base2,2)+"</td><td align=\'right\'>"+nformat(ret.precio2,2)+"</td><td align=\'right\'>"+nformat(ret.preciod2,2)+"</td></tr>";
			mSalida += mClaser+"<tr><td align=\'right\'>"+ret.margen3+"</td><td align=\'right\'>"+nformat(ret.base3,2)+"</td><td align=\'right\'>"+nformat(ret.precio3,2)+"</td><td align=\'right\'>"+nformat(ret.preciod3,2)+"</td></tr>";
			mSalida += mClaser+"<tr><td align=\'right\'>"+ret.margen4+"</td><td align=\'right\'>"+nformat(ret.base4,2)+"</td><td align=\'right\'>"+nformat(ret.precio4,2)+"</td><td align=\'right\'>"+nformat(ret.preciod4,2)+"</td></tr>";
			mSalida += mClaser+"<tr><td id=\'suvent\' colspan=\'4\' style=\'text-align:center\'></td></tr>";
			mSalida += "</table>";

			mSalida += "</td><td width=\'205\' style=\'vertical-align: text-top;\'>";

			mSalida += "<div id=\'itsinv\'>";
			mSalida += mTabla+" width=\'200\'>";
			mSalida += "<tr class=\'tableheader\'><th>Almacenes</th></tr>";
			mSalida += mClaser+"<td>Buscando existencias..</td></tr>";
			mSalida += mBlanco+mBlanco+mBlanco+mBlanco;
			mSalida += "</table>";
			mSalida += "</div>";

			mSalida += "</td><td width=\'205\' style=\'vertical-align: text-top;\'>";

			mSalida += mTabla+" width=\'200\'>";
			mSalida += "<tr class=\'tableheaderm\'><th colspan=\'2\'>C&oacute;digos Asociados</th></tr>";
			mSalida += mClaser+"<td title=\'C&oacute;digo de Barras\'>Barras         </td><td>"+ret.barras+ "</td></tr>";
			mSalida += mClaser+"<td>Alterno        </td><td>"+ret.alterno+"</td></tr>";
			mSalida += mClaser+"<td>Caja           </td><td>"+ret.enlace+ "</td></tr>";
			mSalida += mClaser+"<td>Nr. Sanitario </td><td>"+((typeof ret.mpps ==="undefined")?"":ret.mpps)+   "</td></tr>";
			mSalida += mClaser+"<td>C.P.E.</td><td>"+((typeof ret.cpe==="undefined")?"":ret.cpe)+"</td></tr>";
			mSalida += "</table>";

			mSalida += "</td><td width=\'105\' style=\'vertical-align: text-top;\'>";
			mSalida += mTabla+" width=\'100\'>";
			mSalida += "<tr class=\'tableheader\'><th colspan=\'2\'>Medidas</th></tr>";
			mSalida += mClaser+"<td>Peso  </td><td align=\'right\'>"+nformat(ret.peso,2)+ "</td></tr>";
			mSalida += mClaser+"<td>Alto  </td><td align=\'right\'>"+ret.alto+ "</td></tr>";
			mSalida += mClaser+"<td>Ancho </td><td align=\'right\'>"+ret.ancho+"</td></tr>";
			mSalida += mClaser+"<td>Largo </td><td align=\'right\'>"+ret.largo+"</td></tr>";
			mSalida += mClaser+"<td>Unidad</td><td>"+ret.unidad+"</td></tr>";
			mSalida += "</table>";

			mSalida += "</td><td style=\'vertical-align: text-top;\'>";

			mSalida += "<div id=\'uprove\'>";

			mSalida += "</div>";

			mSalida += "</td></tr>";
			mSalida += "</table>";

			return mSalida;
		}';

		$mSQL = 'SELECT nombre, nombre descrip FROM formatos WHERE nombre LIKE "ETIQUETA%" AND (proteo IS NOT NULL OR tcpdf IS NOT NULL) AND (proteo!="" OR tcpdf!="") ORDER BY nombre';
		$etiq = $this->datasis->llenaopciones($mSQL, false, 'mforma');
		$etiq = str_replace('"',"'",$etiq);

		// Etiquetas
		$bodyscript .= '
		function etiquetas(){
			var s = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selarrrow\');
			$.prompt(
			"<h1>Generar Etiquetas:</h1><br/><center>Cantidad: <input class=\'inputnum\' type=\'text\' id=\'mcantidad\' name=\'mcantidad\' value=\'1\' size=\'3\' />&nbsp;&nbsp; Forma: '.$etiq.' Tipo: <select id=\'mtipo\' name=\'mtipo\'><option value=\'A\'>A</option><option value=\'B\'>B</option></select><br /> Existencia: <input class=\'inputnum\' type=\'text\' id=\'mexisten\' name=\'mexisten\' value=\'0\' size=\'8\' /></center><br/>",
			{
				buttons: { Seleccionados: 1, Filtrados: 2 , Cancelar: false },
				submit: function(e,v,m,f){
					if(v == 1){
						if(s.length == 0){
							$.prompt("<h1>Debe seleccionar al menos un Producto</h1>");
						}else{
							ventana = window.open("'.site_url('formatos/ver').'/"+f.mforma+"/"+f.mcantidad+"/"+s.toString().replace(/,/g,"_")+"/"+f.mexisten,"Etiquetas","width=800,height=600");
						}
					}else if ( v==2 ){
						ventana = window.open("'.site_url('formatos/ver').'/"+f.mforma+"/"+f.mcantidad+"/0/"+f.mexisten,"Etiquetas","width=800,height=600");
					}
				}
			});
		};';


		//Wraper de javascript
		$bodyscript .= '
		$(function() {
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var grid = $("#newapi'.$grid0.'");
			var s;
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		// Barras Adicionales
		$bodyscript .= '
		$("#bbarras").click(
			function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("'.$ngrid.'").getRowData(id);
					$.post("'.site_url('inventario/sinv/barrasform')."/".'"+id,
					function(data){
						$("#fshow").html(data);
						$("#fshow").dialog( { title:"BARRAS ADICIONALES", width: 235, height: 320, modal: true } );
						$("#fshow").dialog( "open" );
					});
				} else {
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
		})';

		// Principios Activos
		$bodyscript .= '
		$("#bpactivo").click(function(){
			$.post("'.site_url('inventario/sinv/pactivosform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"PRINCIPIOS ACTIVOS", width: 350, height: 450, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';

		// Marcas
		$bodyscript .= '
		$("#gmarcas").click(function(){
			$.post("'.site_url('inventario/sinv/marcaform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"MARCAS", width: 320, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';

		// Unidades
		$bodyscript .= '
		$("#gunidad").click(function(){
			$.post("'.site_url('inventario/sinv/uniform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"UNIDADES DE PRESENTACION", width: 270, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';

		// Boton de Ubicaciones
		$bodyscript .= '
		$("#subica").click(function(){
			$.post("'.site_url('inventario/sinv/subicaform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 450, width: 510, title: "subica"});
				$("#fshow").dialog( "open" );
			});
		});';

		// Boton de Lotes
		$bodyscript .= '
		$("#slotes").click(function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").getRowData(id);
				if(ret.lote=="S"){
					$.post("'.site_url('inventario/sinv/lotesform')."/".'"+id,
					function(data){
						$("#fshow").html(data);
						$("#fshow").dialog({height: 450, width: 620, title: "Editar Lotes"});
						$("#fshow").dialog("open");
					});
				}else{
					$.prompt("<h1>El Producto no esta marcado para ser usado por lotes</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un Producto</h1>");
			}
		});';

		$kardesn = $this->datasis->traevalor('KARDEXN','(S/N)Usa kardex nuevo');
		if($kardesn!='S'){
			$bodyscript .= '
			$("#skardex").click(function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret = $("'.$ngrid.'").getRowData(id);
						var url = "'.site_url('inventario/kardex/filteredgrid/search/osp').'";

						var form = document.createElement("form");
						form.setAttribute("method", "post");
						form.setAttribute("action", url);
						form.setAttribute("target", "kardexwin");
						form.setAttribute("id", "data_kardex_win");

						var hidden1 = document.createElement("input");
						hidden1.setAttribute("type", "hidden");
						hidden1.setAttribute("name", "codigo");
						hidden1.setAttribute("value", ret.codigo);

						form.appendChild(hidden1);
						document.body.appendChild(form);
						window.open(\'\', \'kardexwin\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
						form.submit();

						document.body.removeChild(form);
					}else{
						$.prompt("<h1>Por favor Seleccione un Registro</h1>");
					}
			});';
		}else{
			$bodyscript .= '
			$("#skardex").click(function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret = $("'.$ngrid.'").getRowData(id);
						var url = "'.site_url('inventario/kardexn/filteredgrid/search/osp').'";

						var form = document.createElement("form");
						form.setAttribute("method", "post");
						form.setAttribute("action", url);
						form.setAttribute("target", "kardexwin");
						form.setAttribute("id", "data_kardex_win");

						var hidden1 = document.createElement("input");
						hidden1.setAttribute("type", "hidden");
						hidden1.setAttribute("name", "codigo");
						hidden1.setAttribute("value", ret.codigo);

						form.appendChild(hidden1);
						document.body.appendChild(form);
						window.open(\'\', \'kardexwin\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
						form.submit();

						document.body.removeChild(form);
					}else{
						$.prompt("<h1>Por favor Seleccione un Registro</h1>");
					}
			});';
		}

		// Inactivos
		$bodyscript .= '
		$("#hinactivo").click( function(){
			if (verinactivos==0){ verinactivos=1; } else { verinactivos=0;};
			$("'.$ngrid.'").jqGrid(\'setGridParam\', {postData: { verinactivos: verinactivos }})
			$("'.$ngrid.'").trigger("reloadGrid");
			//alert("inactivo="+verinactivos);
		});';

		// Kardex
		if($kardesn!='S'){
			$bodyscript .= '
			$("#kardex").click( function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					window.open(\''.site_url('inventario/kardex/kardexpres').'/\'+id, \'_blank\', \'width=420,height=450,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-225), screeny=((screen.availWidth/2)-250)\');
				} else {
					$.prompt("<h1>Por favor Seleccione un Producto</h1>");
				}
			});';
		}else{
			$bodyscript .= '
			$("#kardex").click( function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					window.open(\''.site_url('inventario/kardexn/kardexpres').'/\'+id, \'_blank\', \'width=420,height=450,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-225), screeny=((screen.availWidth/2)-250)\');
				} else {
					$.prompt("<h1>Por favor Seleccione un Producto</h1>");
				}
			});';
		}

		// Sundec
		$bodyscript .= '$("#sundecop").click( function(){ sundecop();}); ';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 450, width: 750, modal: true,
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

		$grid   = new $this->jqdatagrid;

		$mSQL   = "SELECT * FROM jqgrid WHERE tabla='sinv' AND ignora = 'N' ORDER BY orden";
		$obje   = $this->db->query($mSQL);
		$campos = $this->db->list_fields('jqgrid');
		$campos = array_diff($campos, array('tabla', 'campo', 'orden','ignora', 'label', 'id'));
		if($obje->num_rows() > 0){

			$eode   = array();
			$mSQL   = 'SELECT TRIM(codigo) AS c, TRIM(descrip) AS d FROM sinvclase ORDER BY descrip';
			$aclase = $this->datasis->llenajqselect($mSQL, true);
			$eode['clase'] = array('editoptions' => '{ value: '.$aclase.',  style:"width:200px"}', 'edittype' => "'select'",);

			$mSQL   = 'SELECT TRIM(marca) AS c, TRIM(marca) AS l FROM marc ORDER BY marca';
			$amarca = $this->datasis->llenajqselect($mSQL, true);
			$eode['marca'] = array( 'editoptions' => '{ value: '.$amarca.',  style:"width:200px"}', 'edittype' => "'select'",);


			foreach($obje->result() as $row){
				$arre = array();
				foreach($campos as $field){
					if(!empty($row->$field)){
						$arre[$field] = $row->$field;
					}elseif(isset($eode[$row->campo][$field])){
						$arre[$field] = $eode[$row->campo][$field];
					}
				}
				$grid->addField($row->campo);
				$grid->label($row->label);
				$grid->params($arre);
			}
		}else{

			$grid->addField('activo');
			$grid->label('*');
			$grid->params(array(
				'align'        => '"center"',
				'search'        => 'false',
				'editable'      => 'false',
				'width'         => 20,
				'edittype'      => "'select'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ value: { "N":"No","S":"Si"},  style:"width:100px"}',
				'formoptions'   => '{label:"Activo"}',
				'formatter'     => 'factivo'
			));

			$grid->addField('codigo');
			$grid->label('C&oacute;digo');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 110,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:15, maxlength: 15 }',
			));


			$grid->addField('alterno');
			$grid->label('Alterno');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 150,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:15, maxlength: 15 }',
			));

			$grid->addField('exhibicion');
			$grid->label('Exhibicion');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 150,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:15, maxlength: 15 }',
			));

			$grid->addField('barras');
			$grid->label('Codigo de Barras');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 120,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:15, maxlength: 15 }',
			));

			$grid->addField('descrip');
			$grid->label('Descripci&oacute;n');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 260,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:45, maxlength: 45 }',
			));

			$grid->addField('conjunto');
			$grid->label('Conjunto');
			$grid->params(array(
				'hidden'        => 'false',
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 50,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:5, maxlength: 5 }',
			));

			$grid->addField('tipo');
			$grid->label('Tipo');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:8, maxlength: 8 }',
			));

			$grid->addField('grupo');
			$grid->label('Grupo');
			$grid->params(array(
				'align'         => '"center"',
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:4, maxlength: 4 }',
			));

			$grid->addField('existen');
			$grid->label('Existencia');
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


			$grid->addField('precio1');
			$grid->label('Precio1');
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


			$grid->addField('precio2');
			$grid->label('Precio2');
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

			$grid->addField('preciod1');
			$grid->label('Precio$1');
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

			$grid->addField('preciod2');
			$grid->label('Precio$2');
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

			$grid->addField('preciod3');
			$grid->label('Precio$3');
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

			$grid->addField('preciod4');
			$grid->label('Precio$4');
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


			$mSQL   = 'SELECT TRIM(marca) AS c, TRIM(marca) AS l FROM marc ORDER BY marca';
			$amarca = $this->datasis->llenajqselect($mSQL, true);
			$grid->addField('marca');
			$grid->label('Marca');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 120,
				'edittype'      => "'select'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{ value: '.$amarca.',  style:"width:200px"}',
				'stype'         => "'text'",
			));

			$grid->addField('pmarcado');
			$grid->label('PMVP');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'false',
				'width'         => 40,
				'edittype'      => "'select'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{ value: { "N":"No","S":"Si"},  style:"width:200px"}',
				'stype'         => "'text'",
			));


			$grid->addField('etiqueta');
			$grid->label('Etiq');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 40,
				'edittype'      => "'select'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{ value: { "N":"No","S":"Si"},  style:"width:200px"}',
				'stype'         => "'text'",
			));

			$grid->addField('descrip2');
			$grid->label('Descripci&oacute;n 2');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 200,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:45, maxlength: 45 }',
			));

			$grid->addField('unidad');
			$grid->label('Unidad');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 60,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:8, maxlength: 8 }'
			));

			$grid->addField('ubica');
			$grid->label('Ubicaci&oacute;n');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 60,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:9, maxlength: 9 }',
			));

			$grid->addField('clave');
			$grid->label('Clave');
			$grid->params(array(
				'hidden'        => 'false',
				'editable'      => $editar,
				'width'         => 60,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:8, maxlength: 8 }',
			));

			$grid->addField('comision');
			$grid->label('Comision');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 70,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('enlace');
			$grid->label('Enlace');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 120,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:15, maxlength: 15 }',
			));

			$grid->addField('prov1');
			$grid->label('Prov.1');
			$grid->params(array(
				'hidden'        => 'false',
				'search'        => 'true',
				'searchoptions' => '{ searchhidden: true}',
				'editable'      => $editar,
				'width'         => 50,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:5, maxlength: 5 }',
			));

			$grid->addField('prepro1');
			$grid->label('Precio.Prov.1');
			$grid->params(array(
				'hidden'        => 'true',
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

			$grid->addField('prov2');
			$grid->label('Prov.2');
			$grid->params(array(
				'hidden'        => 'true',
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 50,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:5, maxlength: 5 }',
			));

			$grid->addField('prepro2');
			$grid->label('Precio.Prov.2');
			$grid->params(array(
				'hidden'        => 'true',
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

			$grid->addField('pfecha2');
			$grid->label('P.Fecha2');
			$grid->params(array(
				'hidden'        => 'true',
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 140,
				'edittype'      => "'text'",
			));

			$grid->addField('prov3');
			$grid->label('Prov.3');
			$grid->params(array(
				'hidden'        => 'true',
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 50,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:5, maxlength: 5 }',
			));

			$grid->addField('prepro3');
			$grid->label('Precio.Prov.3');
			$grid->params(array(
				'hidden'        => 'true',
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

			$grid->addField('pfecha3');
			$grid->label('Prov.Fecha.3');
			$grid->params(array(
				'hidden'        => 'true',
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 140,
				'edittype'      => "'text'",
			));

			$grid->addField('pond');
			$grid->label('Costo Pond.');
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

			$grid->addField('ultimo');
			$grid->label('Costo Ultimo');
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

			$grid->addField('exmin');
			$grid->label('E.M&iacute;nima');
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

			$grid->addField('exmax');
			$grid->label('E.M&aacute;xima');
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

			$grid->addField('exord');
			$grid->label('Ordenado');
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

			$grid->addField('exdes');
			$grid->label('Despacho');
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

			$grid->addField('fechav');
			$grid->label('F. Venta');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 70,
				'edittype'      => "'text'",
			));

			$grid->addField('pfecha1');
			$grid->label('F. Compra');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 70,
				'edittype'      => "'text'",
				'align'         => "'center'",
				'edittype'      => "'text'",
				'editrules'     => '{ required:true,date:true}',
				'formoptions'   => '{ label:"Fecha" }'
			));

			$grid->addField('iva');
			$grid->label('I.V.A.');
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

			$grid->addField('fracci');
			$grid->label('Fracci&oacute;n');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
			));

			$grid->addField('margen1');
			$grid->label('Margen1');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('margen2');
			$grid->label('Margen2');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('margen3');
			$grid->label('Margen3');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('margen4');
			$grid->label('Margen4');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('base1');
			$grid->label('Base1');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('base2');
			$grid->label('Base2');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('base3');
			$grid->label('Base3');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('base4');
			$grid->label('Base4');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('precio3');
			$grid->label('Precio3');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('precio4');
			$grid->label('Precio4');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
			));

			$grid->addField('serial');
			$grid->label('Serial');
			$grid->params(array(
				'hidden'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:1, maxlength: 1 }',
			));

			$grid->addField('tdecimal');
			$grid->label('Decimal');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:1, maxlength: 1 }',
			));

			$grid->addField('dolar');
			$grid->label('Dolar');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 4 }'
			));

			$grid->addField('redecen');
			$grid->label('Redondeo');
			$grid->params(array(
				'hidden'        => 'true',
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:1, maxlength: 1 }',
			));

			$grid->addField('formcal');
			$grid->label('Forma calculo');
			$grid->params(array(
				'hidden'        => 'true',
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:1, maxlength: 1 }',
			));


			$grid->addField('fordeci');
			$grid->label('Fordeci');
			$grid->params(array(
				'hidden'        => 'true',
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
			));


			$grid->addField('garantia');
			$grid->label('Garantia');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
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


			$grid->addField('modelo');
			$grid->label('Modelo');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 200,
				'edittype'      => "'text'",
				'editoptions'   => '{ size:20, maxlength: 20 }',
			));

			$mSQL   = 'SELECT TRIM(codigo) AS c, TRIM(descrip) AS d FROM sinvclase ORDER BY descrip';
			$aclase = $this->datasis->llenajqselect($mSQL, true);
			$grid->addField('clase');
			$grid->label('Clase');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 40,
				'edittype'      => "'select'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{ value: '.$aclase.',  style:"width:200px"}',
				'stype'         => "'text'",
			));

			$grid->addField('oferta');
			$grid->label('Oferta');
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

			$grid->addField('fdesde');
			$grid->label('F.Desde');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 140,
				'edittype'      => "'text'",
			));

			$grid->addField('fhasta');
			$grid->label('F.Hasta');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 140,
				'edittype'      => "'text'",
			));

			$grid->addField('derivado');
			$grid->label('Derivado');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 150,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:15, maxlength: 15 }',
			));

			$grid->addField('cantderi');
			$grid->label('Cantderi');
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

			$grid->addField('linea');
			$grid->label('Linea');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:2, maxlength: 2 }',
			));


			$grid->addField('depto');
			$grid->label('Depto');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:3, maxlength: 3 }',
			));

			$grid->addField('gasto');
			$grid->label('Gasto');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 60,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:6, maxlength: 6 }',
			));


			$grid->addField('bonifica');
			$grid->label('Bonifica');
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


			$grid->addField('bonicant');
			$grid->label('Bonifica Cant.');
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


			$grid->addField('standard');
			$grid->label('C.Estandar');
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


			$grid->addField('alto');
			$grid->label('Alto');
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


			$grid->addField('ancho');
			$grid->label('Ancho');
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


			$grid->addField('largo');
			$grid->label('Largo');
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
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:1, maxlength: 1 }',
			));


			$grid->addField('mmargen');
			$grid->label('Mmargen');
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


			$grid->addField('pm');
			$grid->label('Pm');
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


			$grid->addField('pmb');
			$grid->label('Pmb');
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


			$grid->addField('mmargenplus');
			$grid->label('Mmargenplus');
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


			$grid->addField('escala1');
			$grid->label('Escala1');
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


			$grid->addField('pescala1');
			$grid->label('Pescala1');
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


			$grid->addField('escala2');
			$grid->label('Escala2');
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

			$grid->addField('pescala2');
			$grid->label('Pescala2');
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

			$grid->addField('escala3');
			$grid->label('Escala3');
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

			$grid->addField('pescala3');
			$grid->label('Pescala3');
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


			if ( $this->datasis->traevalor('SUNDECOP') == 'S') {

				$grid->addField('mpps');
				$grid->label('MPPS');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'width'         => 100,
					'edittype'      => "'text'",
					'editrules'     => '{ required:true}',
					'editoptions'   => '{ size:20, maxlength: 20 }',
				));

				$grid->addField('cpe');
				$grid->label('CPE');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'width'         => 100,
					'edittype'      => "'text'",
					'editrules'     => '{ required:true}',
					'editoptions'   => '{ size:20, maxlength: 20 }',
				));

				$grid->addField('dcomercial');
				$grid->label('Dest.Com.');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => 50,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
				));

				$grid->addField('rubro');
				$grid->label('Rubro');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => 50,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
				));

				$grid->addField('subrubro');
				$grid->label('SubRubro');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => 50,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
				));

				$grid->addField('cunidad');
				$grid->label('Unidad');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => 50,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
				));

				$grid->addField('cmarca');
				$grid->label('Marca');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => 50,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
				));

				$grid->addField('Material');
				$grid->label('Cmaterial');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => 50,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
				));

				$grid->addField('cforma');
				$grid->label('Forma');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => 50,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
				));

				$grid->addField('cpactivo');
				$grid->label('CP.Activo');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => 50,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
				));
			}

			$grid->addField('lote');
			$grid->label('Lote');
			$grid->params(array(
				'align'        => '"center"',
				'search'        => 'true',
				'editable'      => 'false',
				'width'         => 30,
				'edittype'      => "'select'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ value: { "N":"No","S":"Si"},  style:"width:100px"}',
			));

			$grid->addField('codigofp');
			$grid->label('Cod Farma P');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 80,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:15, maxlength: 15 }',
			));


			$grid->addField('url');
			$grid->label('Sitio Web');
			$grid->params(array(
				'align'         => "'left'",
				'frozen'        => 'true',
				'width'         => 100,
				'editable'      => 'false',
				'search'        => 'false'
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
		}

		if($this->datasis->traevalor('TABLASINV','Para modificar las columnas') == 'S' ){
			$grid->setTabla('sinv');
			$grid->creajqdb('sinv');
		}
		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('200');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);
		//$grid->setOndblClickRow('');

		$grid->setOnSelectRow('function(id){
			if(id){
				var ret = $(gridId1).getRowData(id);
				var url= "'.site_url('inventario/fotos/thumbnail').'/"+id;
				var hhtml = "";
				var sitio = "";
				//var codqr = "<div class=\'botones\'><button class=\'anexos\' onclick=\'codqr();\'>Etiqueta</button></div>";
				if(ret.url.length > 12) sitio = "<button onclick=\'irurl();\'>Pagina Web</button>";
				hhtml = "<div style=\'text-align:center\'><img src=\'"+url+"\' width=\'160\' ondblclick=\'verfotos()\' ><br>"+sitio+"</div><div id=\'textofoto\' style=\'text-align:center;\'></div>";
				$("#ladicional").html(hhtml);
				$("#radicional").html(detalle(id));
				$.get(\''.site_url('inventario/sinv/sinvitems').'/\'+id,
					function(data){
						var json = JSON.parse(data);
						$("#itsinv").html(json.itsinv.replace(/\"/g, ""));
						$("#uprove").html(json.uprove.replace(/\"/g, ""));
						$("#suvent").html("&Uacute;ltima venta: "+json.uventa);
						$("#ladicional").append(json.grafico);
				});
			}
		}');

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.activo == "N"){
					$(this).jqGrid( "setCell", rid, "activo","", {color:"#FFFFFF", background:"#960F18" });
					$(this).jqGrid( "setCell", rid, "codigo","", {color:"#FFFFFF", background:"#960F18" });
				}
				if(aData.tipo == "Servicio"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#0488db" });
				}
				if(aData.existen < 0){
					$(this).jqGrid( "setCell", rid, "existen","", {color:"RED", background:"#FFFFFF", "font-weight":"bold" });
				}
			}
		');

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SINV','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SINV','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SINV','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SINV','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: sinvadd, editfunc: sinvedit, delfunc: sinvdel, viewfunc: sinvshow');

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
		$grid    = $this->jqdatagrid;
		$iactivo = $this->input->post('verinactivos');

		$barras = $this->input->post('barras');
		if ( $barras <> 0 ){
			$cod = $this->datasis->dameval('SELECT codigo FROM barraspos WHERE suplemen='.$this->db->escape($barras).' LIMIT 1');
			if ($cod){
				unset($_POST['barras']);
				$_POST['codigo'] = $cod ;
			}
		}

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sinv');

		if($iactivo == 0){
			$mWHERE[] = array('=', 'activo', 'S', '' );
		}

		$response   = $grid->getData('sinv', array(array()), array(), false, $mWHERE, 'codigo');
		$rs = $grid->jsonresult($response);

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

	//******************************************************************
	// Guarda la Informacion
	//
	function setdata(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = 'codigo';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);

		if($oper == 'add'){
			echo 'Deshabilitado';
		}elseif($oper == 'edit'){

			if(!$this->datasis->sidapuede('SINV','MODIFICA%')){
				echo 'No tiene acceso a modificar';
				return false;
			}

			$posibles=array('descrip','descrip2','modelo','marca','etiqueta','pfecha1','clase');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$row = $this->datasis->damerow("SELECT codigo FROM sinv WHERE id=${id}");
			if(empty($row)){
				echo 'Registro no encontrado';
				return false;
			}

			$this->db->where('id'   , $id);
			$this->db->update('sinv', $data);

			logusu('SINV','Registro '.$row['codigo'].' MODIFICADO');
			echo 'Registro Modificado';

		}elseif($oper == 'del'){
			echo 'Deshabilitado';
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function bpos1(){
		$oper   = $this->input->post('oper');
		if ($oper == 'del'){
			// Borra
			$id     = $this->input->post('id');
			$this->db->simple_query("DELETE FROM barraspos WHERE id=$id ");
			logusu('BARRASPOS',"Registro  ELIMINADO");
			echo "Registro Eliminado";

		} elseif ( $oper == false ) {
			$id = $this->uri->segment(4);
			if ( $id > 0 ) {
				$codigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$id");
				$this->db->select(array('id', 'codigo', 'suplemen'));
				$this->db->from('barraspos');
				$this->db->where('codigo',$codigo);

				$rs = $this->datasis->codificautf8($this->db->get()->result_array());
				$response['data'] = $rs;
				$rs = json_encode( $response);
				echo $rs;
			}
		}

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function pactivo(){
		$oper   = $this->input->post('oper');
		if ($oper == 'del'){
			// Borra
			$id     = $this->input->post('id');
			$this->db->query("DELETE FROM sinvpa WHERE id=$id ");
			logusu('SINV',"Principio Activo desligado del producto $id ELIMINADO");
			echo "Registro Eliminado";

		} elseif ( $oper == false ) {
			$id = $this->uri->segment(4);
			if ( $id > 0 ) {
				$codigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$id");

				$this->db->select(array('a.id', 'b.nombre'));
				$this->db->from('sinvpa as a');
				$this->db->join('pactivo as b','a.pactivo=b.id');
				$this->db->where('a.codigo',$codigo);

				$rs = $this->datasis->codificautf8($this->db->get()->result_array());
				$response['data'] = $rs;
				$rs = json_encode( $response);
				echo $rs;
			}
		}
	}


	//******************************************************************
	// Dataedit
	function dataedit($status='',$id=''){
		$this->rapyd->load('dataedit','datadetails');

		$modbus = array(
			'tabla' => 'sinv',
			'columnas'=>array(
				'codigo'  =>'C&oacute;digo',
				'descrip' =>'Descripci&oacute;n',
				'precio1' =>'Precio 1',
				'precio2' =>'Precio 2',
				'precio3' =>'Precio 3',
				'existen' =>'Existencia',
			),
			'filtro' => array('codigo' => 'C&oacute;digo'
			,'descrip' => 'Descripci&oacute;n')
			,'retornar'  => array(
				 array('codigo'  => 'itcodigo_<#i#>')
				,array('descrip' => 'itdescrip_<#i#>')
				,array('descrip' => 'itdescrip_<#i#>_val')
				,array('formcal' => 'itformcal_<#i#>')
				,array('ultimo'  => 'itultimo_<#i#>_val')
				,array('ultimo'  => 'itultimo_<#i#>')
				,array('pond'    => 'itpond_<#i#>')
				,array('pond'    => 'itpond_<#i#>_val')
				,array('base1'   => 'itprecio1_<#i#>')
			),
			'p_uri' => array(4 => '<#i#>'),
			'titulo' => 'Buscar Articulo',
			'where' => '`activo` = "S"',
			'script' => array('totalizarcombo()')
		);
		$bSINV_C = $this->datasis->p_modbus($modbus, '<#i#>');

		$modbus = array(
			'tabla' => 'sinv',
			'columnas'=>array(
				'codigo'  =>'C&oacute;digo',
				'descrip' =>'Descripci&oacute;n',
				'precio1' =>'Precio 1',
				'precio2' =>'Precio 2',
				'precio3' =>'Precio 3',
				'existen' =>'Existencia',
				),
			'filtro' => array('codigo' => 'C&oacute;digo'
			,'descrip' => 'Descripci&oacute;n')
			,'retornar'  => array(
				 array('codigo'  => 'it2codigo_<#i#>')
				,array('descrip' => 'it2descrip_<#i#>')
				,array('descrip' => 'it2descrip_<#i#>_val')
				,array('formcal' => 'it2formcal_<#i#>')
				,array('ultimo'  => 'it2ultimo_<#i#>')
				,array('pond'    => 'it2pond_<#i#>')
				,array('id'      => 'it2id_sinv_<#i#>')

			),
			'p_uri' => array(4 => '<#i#>'),
			'titulo' => 'Buscar Articulo',
			'where' => '`activo` = "S"',
			'script' => array('totalizarpitem()')
		);
		$bSINV_I = $this->datasis->p_modbus($modbus, '<#i#>',800,600,'sinv_i');

		$do = new DataObject('sinv');
		$do->pointer('grup' , 'grup.grupo=sinv.grupo' , 'grup.grupo AS grupgrupo' , 'left');
		$do->pointer('line' , 'line.linea=grup.linea' , 'line.linea AS linelinea' , 'left');
		$do->pointer('dpto' , 'dpto.depto=line.depto' , 'dpto.depto AS dptodepto' , 'left');
		$do->pointer('sinv AS csinv', 'csinv.codigo=sinv.enlace','csinv.formcal AS cformcal,csinv.pond AS cpond,csinv.ultimo AS cultimo,csinv.descrip AS cdescrip,csinv.base1 AS cbase1,csinv.base2 AS cbase2,csinv.base3 AS cbase3,csinv.base4 AS cbase4,csinv.based1 AS cbased1,csinv.based2 AS cbased2,csinv.based3 AS cbased3,csinv.based4 AS cbased4','left');
		$do->rel_one_to_many('sinvcombo' , 'sinvcombo' , array('codigo' => 'combo'));
		$do->rel_one_to_many('sinvpitem' , 'sinvpitem' , array('codigo' => 'producto'));
		$do->rel_one_to_many('sinvplabor', 'sinvplabor', array('codigo' => 'producto'));
		$do->rel_pointer('sinvcombo'     , 'sinv AS p' , 'p.codigo=sinvcombo.codigo', 'p.descrip AS sinvdescrip,p.pond AS sinvpond,p.ultimo sinvultimo,p.formcal sinvformcal,p.precio1 sinvprecio1');

		if($status=='create' && !empty($id)){
			$do->load($id);
			$do->set('codigo' , '');
			$do->set('alterno', '');
		}

		$edit = new DataDetails('', $do);
		$edit->on_save_redirect=false;

		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_del'    );
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$ultimo ='<a href="javascript:ultimo();"  title="Consultar ultimo c&oacute;digo ingresado">&Uacute;ltimo</a>';
		$sugerir='<a href="javascript:sugerir();" title="Sugerir un c&oacute;digo aleatorio">Sugerir</a>';

		$edit->codigo = new inputField('C&oacute;digo', 'codigo');
		$edit->codigo->size=15;
		$edit->codigo->maxlength=15;
		if($this->datasis->traevalor('SINVCARACTESPE','(S/N)Permite crear codigos con caracteres especiales') != 'S'){
			$edit->codigo->rule = 'alpha_dash_slash|trim|strtoupper|callback_chexiste';
		}else{
			$edit->codigo->rule = 'trim|strtoupper|callback_chexiste';
		}

		$edit->codigo->mode = 'autohide';
		//$edit->codigo->append($sugerir);
		//$edit->codigo->append($ultimo);

		$edit->alterno = new inputField('Alterno', 'alterno');
		$edit->alterno->size=15;
		$edit->alterno->maxlength=15;
		if ( $this->datasis->traevalor('SINVALTEREP','PERMITIR CODIGO ALTERNO REPETIDO') == 'S' )
			$edit->alterno->rule = 'trim|strtoupper';
		else
			$edit->alterno->rule = 'trim|strtoupper|callback_chalterno';

		$edit->enlace  = new inputField('Caja', 'enlace');
		$edit->enlace ->size=15;
		$edit->enlace->maxlength=15;
		$edit->enlace->rule = 'trim|condi_required|callback_chenlace';
		$edit->enlace->title='C&oacute;digo de la caja';

		$edit->cdescrip = new inputField('', 'cdescrip');
		$edit->cdescrip->pointer=true;
		$edit->cdescrip->db_name='cdescrip';
		$edit->cdescrip->type='inputhidden';

		$edit->aumento = new inputField('Aumento %', 'aumento');
		$edit->aumento->css_class='inputnum';
		$edit->aumento->size=5;
		$edit->aumento->maxlength=6;
		$edit->aumento->rule='condi_required|callback_chobligafraccion';
		$edit->aumento->autocomplete = false;
		//$edit->aumento->append('Solo si es fracci&oacute;n');

		$edit->maxven = new inputField('Venta m&aacute;xima', 'maxven');
		$edit->maxven->css_class   = 'inputnum';
		$edit->maxven->insertValue = '0';
		$edit->maxven->size        = 6;
		$edit->maxven->rule='numeric';
		$edit->maxven->autocomplete = false;

		$edit->minven = new inputField('Venta m&iacute;nima', 'minven');
		$edit->minven->css_class='inputnum';
		$edit->minven->insertValue='0';
		$edit->minven->size=6;
		$edit->minven->rule='numeric|callback_chminven';
		$edit->minven->autocomplete = false;

		$edit->barras = new inputField('C&oacute;digo Barras', 'barras');
		$edit->barras->size=15;
		$edit->barras->maxlength=15;
		$edit->barras->rule = 'trim|unique';

		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->style='width:100px;';
		$edit->tipo->option('Articulo' ,'Art&iacute;culo');
		$edit->tipo->option('Servicio' ,'Servicio');
		$edit->tipo->option('Descartar','Descartar');
		$edit->tipo->option('Fraccion' ,'Fracci&oacute;n');
		$edit->tipo->option('Lote'     ,'Lote');
		$edit->tipo->option('Combo'    ,'Compuesto');
		$edit->tipo->rule='callback_chtipo';

		$arr_unidad=array();
		$query = $this->db->query('SELECT unidades AS v FROM unidad ORDER BY unidades');
		foreach($query->result() as $row){
			$ind = (preg_match('//u', $row->v)? $row->v : utf8_encode($row->v));
			$arr_unidad[$ind] = $ind;
		}
		$AddUnidad='<a href="javascript:add_unidad();" title="Haz clic para Agregar una unidad nueva">'.image('list_plus.png','Agregar',array('border'=>'0')).'</a>';
		$edit->unidad = new dropdownField('Unidad','unidad');
		$edit->unidad->style='width:100px;';
		$edit->unidad->option('','Seleccionar');
		$edit->unidad->options($arr_unidad);
		$edit->unidad->append($AddUnidad);

		$edit->clave = new inputField('Clave', 'clave');
		$edit->clave->size=10;
		$edit->clave->maxlength=8;
		$edit->clave->rule = 'trim|strtoupper';

		$edit->ubica = new dropdownField('Ubicaci&oacute;n', 'ubica');
		$edit->ubica->size=9;
		$edit->ubica->option('','Seleccionar');
		$edit->ubica->options('SELECT ubica, CONCAT(ubica,\'-\',descrip) descrip FROM sinvubica ORDER BY ubica');
		//$edit->ubica->options('SELECT ubica, CONCAT(ubica,\'-\',rack,\'-\',nivel) descrip FROM sinvubica ORDER BY ubica');
		$edit->ubica->style='width:100px;white-space:nowrap;';

		$ver = $this->datasis->traevalor('SINVDLGEXPRES','editar Depto, linea y grupo expres');
		if ( $ver == 'S') {

			$edit->grupo = new inputField('Grupo','grupo');
			$edit->grupo->rule='required';
			$edit->grupo->size      =  6;
			$edit->grupo->maxlength = 16;

			$edit->linea = new hiddenField('Linea','linea');
			$edit->linea->rule='required';
			$edit->linea->size =4;
			$edit->linea->maxlength =3;

			$edit->depto = new hiddenField('Depto','depto');
			$edit->depto->rule='required';
			$edit->depto->size =5;
			$edit->depto->maxlength =3;
		} else {

			$AddDepto='<a href="javascript:add_depto();" title="Haz clic para Agregar un nuevo Departamento">'.image('list_plus.png','Agregar',array('border'=>'0')).'</a>';
			$edit->depto = new dropdownField('Departamento', 'depto');
			$edit->depto->rule ='required';
			$edit->depto->style='width:230px;white-space:nowrap;';
			$edit->depto->option('','Seleccione un Departamento');
			$edit->depto->options('SELECT depto, CONCAT(depto,\'-\',descrip) descrip FROM dpto WHERE tipo=\'I\' ORDER BY depto');
			$edit->depto->db_name='dptodepto';
			$edit->depto->pointer=true;

			$AddLinea='<a href="javascript:add_linea();" title="Haz clic para Agregar una nueva Linea;">'.image('list_plus.png','Agregar',array('border'=>'0')).'</a>';
			$edit->linea = new dropdownField('L&iacute;nea','linea');
			$edit->linea->rule    = 'required';
			$edit->linea->style   = 'width:230px;';
			$edit->linea->db_name = 'linelinea';
			$edit->linea->pointer = true;
			$depto=$edit->getval('depto');
			if($depto!==false){
				$dbdepto=$this->db->escape($depto);
				$edit->linea->options("SELECT linea, CONCAT(LINEA,'-',descrip) descrip FROM line WHERE depto=${dbdepto} ORDER BY descrip");
			}else{
				$edit->linea->option('','Seleccione un Departamento primero');
			}
			$AddGrupo='<a href="javascript:add_grupo();" title="Haz clic para Agregar un nuevo Grupo;">'.image('list_plus.png','Agregar',array('border'=>'0')).'</a>';
			$edit->grupo = new dropdownField('Grupo', 'grupo');
			$edit->grupo->rule ='required';
			$edit->grupo->style='width:230px;';

			$linea=$edit->getval('linea');
			if($linea!==false){
				$dblinea=$this->db->escape($linea);
				$edit->grupo->options("SELECT grupo, CONCAT(grupo,'-',nom_grup) nom_grup FROM grup WHERE linea=$dblinea ORDER BY nom_grup");
			}else{
				$edit->grupo->option('','Seleccione un Departamento primero');
			}
		}

		$edit->comision  = new inputField('Comisi&oacute;n %', 'comision');
		$edit->comision ->size=7;
		$edit->comision->maxlength=5;
		$edit->comision->css_class='inputnum';
		$edit->comision->rule='numeric|callback_positivo|trim';

		$edit->fracci  = new inputField('Cant. X Empaque', 'fracci');
		$edit->fracci ->size=10;
		$edit->fracci->maxlength=4;
		$edit->fracci->css_class='inputnum';
		$edit->fracci->rule='condi_required|trim|callback_chobligafraccion';
		$edit->fracci->insertValue='1';

		$edit->activo = new checkboxField('Activo', 'activo', 'S','N');
		$edit->activo->insertValue='S';
		$edit->activo->rule='enum[S,N]';

		$edit->serial2 = new freeField('','free','Serial');
		$edit->serial2->in='activo';

		$edit->serial = new dropdownField ('Usa Seriales', 'serial');
		$edit->serial->style='width:80px;';
		$edit->serial->option('N','No');
		$edit->serial->option('S','Si');
		$edit->serial->option('V','Vehicular');
		$edit->serial->in='activo';

		$edit->premin = new dropdownField('Precio M&iacute;nimo', 'premin');
		$edit->premin->style='width:100px;';
		$edit->premin->option('0','Cualquiera');
		$edit->premin->option('2','Precio 2');
		$edit->premin->option('3','Precio 3');
		$edit->premin->option('4','Precio 4');

		$edit->vnega = new checkboxField('Venta Negativa', 'vnega', 'S','N');
		$edit->vnega->insertValue='N';
		$edit->vnega->rule='enum[S,N]';

		$edit->tdecimal2 = new freeField('','free','Usa Decimales');
		$edit->tdecimal2->in='activo';

		$edit->tdecimal = new checkboxField('Usa Decimales', 'tdecimal', 'S','N');
		$edit->tdecimal->insertValue='N';
		$edit->tdecimal->rule='enum[S,N]';
		$edit->tdecimal->in='activo';

		$edit->descrip = new inputField('Descripci&oacute;n', 'descrip');
		$edit->descrip->size=45;
		$edit->descrip->maxlength=45;
		$edit->descrip->rule = 'trim|required';

		$edit->exhibicion = new inputField('Exhibicion', 'exhibicion');
		$edit->exhibicion->size = 15;
		$edit->exhibicion->maxlength = 15;
		$edit->exhibicion->readonly=true;

		$edit->modides = new checkboxField('Modificar al facturar', 'modides', 'S','N');
		$edit->modides->insertValue='S';
		$edit->modides->rule='enum[S,N]';
		$edit->modides->in='activo';

		$edit->descrip2 = new inputField('Descripci&oacute;n adicional', 'descrip2');
		$edit->descrip2->size=45;
		$edit->descrip2->maxlength=45;
		$edit->descrip2->rule = 'trim';

		$edit->url = new inputField('Sitio Web', 'url');
		$edit->url->size=50;
		$edit->url->maxlength=200;

		$edit->ficha = new textareaField('Ficha Tecnica', 'ficha');
		$edit->ficha->rule = 'trim';
		$edit->ficha->cols = 95;
		$edit->ficha->rows = 9;

		$edit->aplicacion = new dropdownField('Aplicacion', 'aplicacion');
		$edit->aplicacion->style='width:90px;';
		$edit->aplicacion->options('SELECT aplica, aplica nombre FROM sinvapli ORDER BY aplica');

		$edit->area = new dropdownField('Area', 'area');
		$edit->area->style='width:90px;';
		$edit->area->options('SELECT area, area nombre FROM sinvarea ORDER BY area');

		$edit->peso  = new inputField('Peso Bruto', 'peso');
		$edit->peso->size=10;
		$edit->peso->maxlength=12;
		$edit->peso->css_class='inputnum';
		$edit->peso->rule='numeric|callback_positivo';
		$edit->peso->insertValue = 0;

		$edit->pesoneto  = new inputField('Peso Neto', 'pesoneto');
		$edit->pesoneto->size=10;
		$edit->pesoneto->maxlength=12;
		$edit->pesoneto->css_class='inputnum';
		$edit->pesoneto->rule='condi_required|callback_chpesoneto|numeric|positive';
		$edit->pesoneto->insertValue ='0';

		$edit->alto = new inputField('Alto', 'alto');
		$edit->alto->size=10;
		$edit->alto->maxlength=12;
		$edit->alto->css_class='inputnum';
		$edit->alto->rule='numeric|callback_positivo';
		$edit->alto->insertValue = 0;

		$edit->ancho = new inputField('Ancho', 'ancho');
		$edit->ancho->size=10;
		$edit->ancho->maxlength=12;
		$edit->ancho->css_class='inputnum';
		$edit->ancho->rule='numeric|callback_positivo';
		$edit->ancho->insertValue = 0;

		$edit->largo = new inputField('Largo', 'largo');
		$edit->largo->size=10;
		$edit->largo->maxlength=12;
		$edit->largo->css_class='inputnum';
		$edit->largo->rule='numeric|callback_positivo';
		$edit->largo->insertValue = 0;

		$edit->conjunto = new inputField('Conjunto', 'conjunto');
		$edit->conjunto->size=10;
		$edit->conjunto->maxlength=8;
		$edit->conjunto->rule = 'trim|strtoupper';

		$edit->garantia = new inputField('Garantia', 'garantia');
		$edit->garantia->size=9;
		$edit->garantia->maxlength=3;
		$edit->garantia->css_class='inputonlynum';
		$edit->garantia->rule='numeric|callback_positivo';
		$edit->garantia->insertValue = 0;

		$AddMarca = '<a href="javascript:add_marca();" title="Haz clic para Agregar una marca nueva">'.image('list_plus.png','Agregar',array('border'=>'0')).'</a>';
		$edit->marca = new dropdownField('Marca', 'marca');
		$edit->marca->rule = 'required';
		$edit->marca->style='width:180px;';
		$edit->marca->option('','Seleccionar');
		$edit->marca->options('SELECT marca AS codigo, marca FROM marc ORDER BY marca');
		$edit->marca->append($AddMarca);

		$edit->modelo  = new inputField('Modelo', 'modelo');
		$edit->modelo->size=20;
		$edit->modelo->maxlength=20;
		$edit->modelo->rule = 'trim|strtoupper';

		$edit->clase= new dropdownField('Clase','clase');
		$edit->clase->style='width:100px;';
		$edit->clase->option('','Seleccionar');
		$edit->clase->options('SELECT codigo,CONCAT_WS("-",codigo,descrip) AS val FROM sinvclase ORDER BY codigo');

		$ivas=$this->datasis->ivaplica();
		$edit->iva = new dropdownField('IVA %', 'iva');
		foreach($ivas as $tasa=>$ivamonto){
			//if($tasa=='especial') continue;
			$edit->iva->option($ivamonto,nformat($ivamonto));
		}
		$edit->iva->style='width:100px;';
		$edit->iva->insertValue=$ivas['tasa'];
		$edit->iva->onchange='calculos(\'S\');';

		$edit->exento = new checkboxField('Vender Exento', 'exento', 'S','N');
		$edit->exento->insertValue='N';
		$edit->exento->rule='enum[S,N]';

		$edit->dolar = new inputField('Costo en $', 'dolar');
		$edit->dolar->css_class    = 'inputnum';
		$edit->dolar->size         = 10;
		$edit->dolar->maxlength    = 13;
		$edit->dolar->autocomplete = false;
		$edit->dolar->insertValue  = 0;
		$edit->dolar->onkeyup      = 'calculos(\'S\');';

		$edit->margenu = new inputField('Margen Unico', 'margenu');
		$edit->margenu->css_class    = 'inputnum';
		$edit->margenu->size         = 10;
		$edit->margenu->maxlength    = 13;
		$edit->margenu->autocomplete = false;
		$edit->margenu->insertValue = 0;

		$edit->ultimo = new inputField('&Uacute;ltimo', 'ultimo');
		$edit->ultimo->css_class    = 'inputnum';
		$edit->ultimo->size         = 10;
		$edit->ultimo->maxlength    = 13;
		$edit->ultimo->onkeyup      = 'calculos(\'S\');';
		//$edit->ultimo->rule         = 'required|mayorcero';
		$edit->ultimo->autocomplete = false;

		$edit->ultimod = new inputField('&Uacute;ltimo$', 'ultimod');
		$edit->ultimod->css_class    = 'inputnum';
		$edit->ultimod->size         = 10;
		$edit->ultimod->maxlength    = 13;
		$edit->ultimod->onkeyup      = 'calculos(\'S\');';
		$edit->ultimod->autocomplete = false;

		$edit->pond = new inputField('Promedio', 'pond');
		$edit->pond->css_class   = 'inputnum';
		$edit->pond->size        = 10;
		$edit->pond->maxlength   = 13;
		$edit->pond->onkeyup     = 'calculos(\'S\');';
		//$edit->pond->rule        ='required|mayorcero';
		$edit->pond->autocomplete = false;

		$edit->pondd = new inputField('Promedio$', 'pondd');
		$edit->pondd->css_class  = 'inputnum';
		$edit->pondd->size       = 10;
		$edit->pondd->maxlength  = 13;
		$edit->pondd->onkeyup    = 'calculos(\'S\');';
		$edit->pondd->autocomplete = false;

		//Para el caso de las fraccciones
		$edit->cultimo = new hiddenField('', 'cultimo');
		$edit->cultimo->pointer=true;
		$edit->cultimo->db_name='cultimo';

		$edit->cpond = new hiddenField('', 'cpond');
		$edit->cpond->pointer=true;
		$edit->cpond->db_name='cpond';

		//**************************************************************
		//Standard
		//
		$edit->standard = new inputField('Estandar', 'standard');
		$edit->standard->css_class    = 'inputnum';
		$edit->standard->size         = 10;
		$edit->standard->maxlength    = 13;
		$edit->standard->insertValue  = 0;
		$edit->standard->autocomplete = false;
		$edit->standard->onkeyup   	  = 'calculos(\'S\');';
		//
		//**************************************************************

		//**************************************************************
		//Moneda
		//
		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->style='width:110px;';
		$edit->moneda->option('B','Bol&iacute;var');
		$edit->moneda->option('D','D&oacute;lar');
		$edit->moneda->insertValue='B';
		$tasa=$this->datasis->tasadolar();
		$edit->moneda->onchange = "mone('$tasa');";
		//
		//**************************************************************

		//**************************************************************
		//Reposicion
		//
		$edit->cotizacion = new inputField('Cotizaci&oacute;n', 'cotizacion');
		$edit->cotizacion->css_class    = 'inputnum';
		$edit->cotizacion->size         = 10;
		$edit->cotizacion->maxlength    = 13;
		$edit->cotizacion->insertValue  = 0;
		$edit->cotizacion->autocomplete = false;
		$edit->cotizacion->onkeyup 		= 'calculos(\'S\');';

		$edit->cotizaciond = new inputField('Cotizaci&oacute;n$', 'cotizaciond');
		$edit->cotizaciond->css_class    = 'inputnum';
		$edit->cotizaciond->size         = 10;
		$edit->cotizaciond->maxlength    = 13;
		$edit->cotizaciond->insertValue  = 0;
		$edit->cotizaciond->autocomplete = false;
		$edit->cotizaciond->onkeyup 	 = 'calculos(\'S\');';
		//
		//**************************************************************

		//**************************************************************
		//Tasa del dia
		//
		$edit->tasad = new inputField('Tasa$', 'tasad');
		$edit->tasad->css_class    = 'inputnum';
		$edit->tasad->size         = 10;
		$edit->tasad->maxlength    = 13;
		$tasa=$this->datasis->tasadolar();
		$edit->tasad->insertValue  = "$tasa";
		$edit->tasad->autocomplete = false;
		$edit->tasad->onkeyup 	   = "cambiotasa('$tasa');";
		//
		//**************************************************************

		$edit->formcal = new dropdownField('Base C&aacute;lculo', 'formcal');
		$edit->formcal->style='width:110px;';
		$edit->formcal->rule='required|enum[U,P,M,S,C]';
		$edit->formcal->option('U','Ultimo');
		$edit->formcal->option('P','Promedio');
		$edit->formcal->option('M','Mayor');
		$edit->formcal->option('S','Estandar');
		$edit->formcal->option('C','Cotizacion');
		$edit->formcal->insertValue='U';
		$edit->formcal->onchange = 'colores();requeridos();calculos(\'S\');';

		$edit->cformcal = new hiddenField('', 'cformcal');
		$edit->cformcal->pointer=true;
		$edit->cformcal->db_name='cformcal';

		$edit->redecen = new dropdownField('Redondear', 'redecen');
		$edit->redecen->style='width:110px;';
		$edit->redecen->option('N','No Cambiar');
		$edit->redecen->option('M','Solo un Decimal');
		$edit->redecen->option('F','Sin Decimales');
		$edit->redecen->option('D','Decenas');
		$edit->redecen->option('C','Centenas');
		$edit->redecen->rule='enum[N,M,F,D,C]';
		$edit->redecen->insertValue='N';
		$edit->redecen->onchange='redon(\'S\');';

		$edit->lote = new checkboxField('Manejar por Lotes', 'lote', 'S','N');
		$edit->lote->insertValue='N';
		$edit->lote->rule='enum[S,N]';
		$edit->lote->title='Activar si maneja lotes independientes';

		$edit->pmarcado = new checkboxField('Tiene PVP Marcado', 'pmarcado', 'S','N');
		$edit->pmarcado->insertValue='N';
		$edit->pmarcado->rule='enum[S,N]';
		$edit->pmarcado->title='Activar si el producto tiene el precio marcado';

		$edit->codigofp  = new inputField('Cod. Farma P', 'codigofp');
		$edit->codigofp ->size=15;
		$edit->codigofp->maxlength=15;
		$edit->codigofp->rule = 'trim';
		$edit->codigofp->title='Codigo Farma Patria';

		$edit->servidor = new dropdownField('Registrar quien o que presta o fabrica este servicio', 'servidor');
		$edit->servidor->style='width:45px;';
		$edit->servidor->option('N' ,'No');
		$edit->servidor->option('S' ,'Si');
		$edit->servidor->insertValue='N';
		//$edit->servidor->rule='enum[N,S]';
		$edit->servidor->title='Activar si este item es instalado o realizado por alguien o utiliza algun recurso';

		//**************************************************************
		//Anclaje del dolar
		//
		$edit->anclaje = new dropdownField('Anclar precio de venta al dolar', 'anclaje');
		$edit->anclaje->style='width:45px;';
		$edit->anclaje->option('N' ,'No');
		$edit->anclaje->option('S' ,'Si');
		$edit->anclaje->insertValue='N';
		$edit->anclaje->onchange = 'ancla();';
		$edit->anclaje->title='Activar si desea que el precio de venta en dolar no cambie';
		//
		//**************************************************************

		//**************************************************************
		//Venta al mayor con recargo
		//
		$edit->vmayor = new dropdownField('Producto usado para la venta al por mayor', 'vmayor');
		$edit->vmayor->style='width:45px;';
		$edit->vmayor->option('N' ,'No');
		$edit->vmayor->option('S' ,'Si');
		$edit->vmayor->insertValue='N';
		$edit->vmayor->onchange = 'ancla();';
		$edit->vmayor->title='Activar si desea que el precio de venta 4 sea de libre uso';
		//
		//**************************************************************

		$edit->linfe = new dropdownField('Limitar ventas', 'linfe');
		$edit->linfe->style='width:45px;';
		$edit->linfe->option('N' ,'No');
		$edit->linfe->option('S' ,'Si');
		$edit->linfe->insertValue='N';
		$edit->linfe->rule='enum[N,S]|callback_chlinfe';
		$edit->linfe->title='Activar si desea evitar que este producto no sea vendido a la misma persona en un per&iacute;odo de d&iacute;as';

		$edit->lindia = new inputField('D&iacute;as limite', 'lindia');
		$edit->lindia->css_class='inputnum';
		$edit->lindia->size=3;
		$edit->lindia->maxlength=5;
		$edit->lindia->rule='numeric';
		$edit->lindia->insertValue='0';
		$edit->lindia->autocomplete = false;

		$edit->lincan = new inputField('Cantidad Limite', 'lincan');
		$edit->lincan->css_class='inputnum';
		$edit->lincan->size=3;
		$edit->lincan->maxlength=5;
		$edit->lincan->rule='numeric';
		$edit->lincan->insertValue='0';
		$edit->lincan->autocomplete = false;

		$edit->preciomar = new inputField('Precio marcado', 'preciomar');
		$edit->preciomar->css_class    = 'inputnum';
		$edit->preciomar->size         = 10;
		$edit->preciomar->maxlength    = 13;
		$edit->preciomar->rule         = 'positive';
		$edit->preciomar->autocomplete = false;

		$edit->origen = new checkboxField('Importado', 'origen', 'I', 'N');
		$edit->origen->insertValue='N';
		$edit->origen->rule='enum[I,N]';

		$maxiss=4;
		for($i=1;$i<=$maxiss;$i++){
			$objeto="margen$i";
			$edit->$objeto = new inputField("Margen $i", $objeto);
			$edit->$objeto->css_class='inputnum';
			$edit->$objeto->size=7;
			$edit->$objeto->maxlength=6;
			$edit->$objeto->onkeyup = 'calculos(\'I\');';
			$edit->$objeto->autocomplete=false;
			$edit->$objeto->rule='required';
			$edit->$objeto->tabindex=$i;

			$objeto="base$i";
			$edit->$objeto = new inputField("Base $i", $objeto);
			$edit->$objeto->css_class='inputnum';
			$edit->$objeto->size=13;
			$edit->$objeto->maxlength=13;
			$edit->$objeto->autocomplete=false;
			$edit->$objeto->in="margen$i";
			$edit->$objeto->onkeyup = 'cambiobase(\'I\');';
			$edit->$objeto->rule='required|mayorcero';
			$edit->$objeto->tabindex=$i+$maxiss;

			$objeto="precio$i";
			$edit->$objeto = new inputField("Precio $i", $objeto);
			$edit->$objeto->css_class='inputnum';
			$edit->$objeto->size=13;
			$edit->$objeto->autocomplete=false;
			$edit->$objeto->maxlength=13;
			$edit->$objeto->in="margen$i";
			$edit->$objeto->onkeyup = 'cambioprecio(\'I\');';
			$edit->$objeto->rule='required|mayorcero';
			$edit->$objeto->tabindex=$i+($maxiss*2);

			//**********************************************************
			// Precio en dolares
			//**********************************************************
			$objeto="based$i";
			$edit->$objeto = new inputField("Base$ $i", $objeto);
			$edit->$objeto->css_class='inputnum';
			$edit->$objeto->size=13;
			$edit->$objeto->maxlength=13;
			$edit->$objeto->autocomplete=false;
			$edit->$objeto->in="margen$i";
			$edit->$objeto->onkeyup = 'cambiobase(\'I\');';
			//$edit->$objeto->rule='required|mayorcero';
			$edit->$objeto->tabindex=$i+$maxiss;

			$objeto="preciod$i";
			$edit->$objeto = new inputField("Precio$ $i", $objeto);
			$edit->$objeto->css_class='inputnum';
			$edit->$objeto->size=10;
			$edit->$objeto->autocomplete=false;
			$edit->$objeto->maxlength=13;
			$edit->$objeto->in="margen$i";
			$edit->$objeto->onkeyup = 'cambioprecio(\'I\');';
			//$edit->$objeto->rule='required|mayorcero';
			$edit->$objeto->tabindex=$i+($maxiss*2);

			//**********************************************************


			//para el caso de las fraccciones
			$objeto="cbase$i";
			$edit->$objeto = new hiddenField('', $objeto);
			$edit->$objeto->pointer=true;
			$edit->$objeto->db_name=$objeto;
			//para el caso de las fraccciones moneda dolar
			$objeto="cbased$i";
			$edit->$objeto = new hiddenField('', $objeto);
			$edit->$objeto->pointer=true;
			$edit->$objeto->db_name=$objeto;
			//$edit->$objeto->type='inputhidden';
		}

		$edit->existen = new inputField('Cantidad Actual','existen');
		$edit->existen->size=10;
		$edit->existen->readonly = true;
		$edit->existen->css_class='inputonlynum';
		$edit->existen->style='background:#F5F6CE;';

		$edit->exmin = new inputField('M&iacute;nimo', 'exmin');
		$edit->exmin->size=10;
		$edit->exmin->maxlength=12;
		$edit->exmin->css_class='inputonlynum';
		$edit->exmin->rule='numeric|callback_positivo|trim';
		$edit->exmin->insertValue = '0';

		$edit->exmax = new inputField('M&aacute;ximo', 'exmax');
		$edit->exmax->size=10;
		$edit->exmax->maxlength=12;
		$edit->exmax->css_class='inputonlynum';
		$edit->exmax->rule='numeric|callback_positivo|trim';
		$edit->exmax->insertValue = '0';

		$edit->exord = new inputField('Orden Proveedor','exord');
		$edit->exord->readonly = true;
		$edit->exord->insertValue = '0';
		$edit->exord->size=10;
		$edit->exord->css_class='inputonlynum';
		$edit->exord->style='background:#F5F6CE;';

		$edit->exdes = new inputField('Pedidos Cliente','exdes');
		$edit->exdes->readonly = true;
		$edit->exdes->size=10;
		$edit->exdes->css_class='inputonlynum';
		$edit->exdes->style='background:#F5F6CE;';

		// Exhibidores
		$edit->exhimin = new inputField('M&iacute;nimo', 'exhimin');
		$edit->exhimin->size=10;
		$edit->exhimin->maxlength=12;
		$edit->exhimin->css_class='inputonlynum';
		$edit->exhimin->rule='numeric|callback_positivo|trim';
		$edit->exhimin->insertValue = '0';

		$edit->exhimax = new inputField('M&aacute;ximo', 'exhimax');
		$edit->exhimax->size=10;
		$edit->exhimax->maxlength=12;
		$edit->exhimax->css_class='inputonlynum';
		$edit->exhimax->rule='numeric|callback_positivo|trim';
		$edit->exhimax->insertValue = '0';

		$edit->exhalma = new  dropdownField ('Exhibidor', 'exhalma');
		$edit->exhalma->option('','Seleccione');
		$edit->exhalma->options('SELECT ubica, CONCAT(ubica,\' \',ubides) nombre FROM caub WHERE gasto="N" AND tipo="S" ORDER BY ubica');
		$edit->exhalma->style='width:145px;';

		$edit->fechav = new dateField('&Uacute;ltima Venta','fechav','d/m/Y');
		$edit->fechav->readonly = true;
		$edit->fechav->size=10;

		$edit->fdesde = new dateField('Desde','fdesde','d/m/Y');
		$edit->fdesde->calendar=false;
		$edit->fdesde->size=10;

		$edit->fhasta = new dateField('Desde','fhasta','d/m/Y');
		$edit->fhasta->calendar=false;
		$edit->fhasta->size=10;

		$edit->bonicant = new inputField('Cant. Bonifica', 'bonicant');
		$edit->bonicant->size=10;
		$edit->bonicant->maxlength=12;
		$edit->bonicant->css_class='inputonlynum';
		$edit->bonicant->rule='numeric|callback_positivo|trim';

		$edit->bonifica = new inputField('Bonifica', 'bonifica');
		$edit->bonifica->size=10;
		$edit->bonifica->maxlength=12;
		$edit->bonifica->css_class='inputonlynum';
		$edit->bonifica->rule='numeric|callback_positivo|trim';

		$edit->bonimax = new inputField('Maximo', 'bonimax');
		$edit->bonimax->size=10;
		$edit->bonimax->maxlength=12;
		$edit->bonimax->css_class='inputonlynum';
		$edit->bonimax->rule='numeric|callback_positivo|trim';

		$edit->sada = new dropdownField('Rubro SADA', 'sada');
		$edit->sada->style='width:110px;';
		$edit->sada->option('','Seleccionar');
		$edit->sada->options('SELECT id,descrip FROM sadacod ORDER BY descrip');
		$edit->sada->style='width:320px;';

		$edit->color = new dropdownField('Color', 'color');
		$edit->color->style='width:150px;';
		$edit->color->option('','Ninguno');
		$edit->color->option('N','Amarillo');
		$edit->color->option('FFD700','Dorado');
		$edit->color->option('0000FF','Azul');
		$edit->color->option('00008B','Azul Oscuro');
		$edit->color->option('FF0000','Rojo');
		$edit->color->option('B22222','Ladrillo');
		$edit->color->option('S','Verde');
		$edit->color->option('808000','Oliva');
		$edit->color->add_extra(array(
			'N' => 'style="background:#FFFF00"',
		    'FFD700' => 'style="background:#FFD700"',
		    '0000FF' => 'style="background:#0000FF"',
		    '00008B' => 'style="background:#00008B"',
		    'FF0000' => 'style="background:#FF0000"',
		    'B22222' => 'style="background:#B22222"',
		    'S' => 'style="background:#00FF00"',
		    '808000' => 'style="background:#808000"',
		));

		$edit->gasto = new inputField('Gasto', 'gasto');
		$edit->gasto->size=10;
		$edit->gasto->rule = 'trim|exitemgas';

		if($this->datasis->traevalor('SUNDECOP') == 'S'){
			$edit->mpps = new inputField('MPPS','mpps');
			$edit->mpps->rule='max_length[20]';
			$edit->mpps->size =22;
			$edit->mpps->maxlength =20;

			$edit->cpe = new inputField('CPE','cpe');
			$edit->cpe->rule='max_length[20]';
			$edit->cpe->size =22;
			$edit->cpe->maxlength =20;

			$edit->dcomercial = new dropdownField('Destino Comercial','dcomercial');
			$edit->dcomercial->style='width:200px;';
			$edit->dcomercial->option('','Seleccionar');
			$edit->dcomercial->options('SELECT codigo, descrip FROM sc_dcomercial ORDER BY descrip');

			$edit->rubro = new dropdownField('Rubro','rubro');
			$edit->rubro->style='width:200px;';
			$edit->rubro->option('','Seleccionar');
			$edit->rubro->options('SELECT codigo, concat(codigo, " ", descrip) descrip FROM sc_rubro ORDER BY codigo');

			$edit->subrubro = new dropdownField('Sub Rubro','subrubro');
			$edit->subrubro->style='width:200px;';
			$edit->subrubro->option('','Seleccionar');
			$edit->subrubro->options('SELECT codigo, concat(codigo, " ", descrip) descrip FROM sc_subrubro ORDER BY codigo');

			$edit->cunidad = new dropdownField('Unidad Med.','cunidad');
			$edit->cunidad->style='width:200px;';
			$edit->cunidad->option('','Seleccionar');
			$edit->cunidad->options('SELECT codigo, descrip descrip FROM sc_unidad ORDER BY codigo');

			$edit->cmarca = new inputField('Marca','cmarca');
			$edit->cmarca->rule='max_length[6]|integer';
			$edit->cmarca->css_class='inputonlynum';
			$edit->cmarca->size =8;
			$edit->cmarca->maxlength =6;

			$edit->cmaterial = new dropdownField('Material','cmaterial');
			$edit->cmaterial->style='width:200px;';
			$edit->cmaterial->option('','Seleccionar');
			$edit->cmaterial->options('SELECT codigo,  descrip FROM sc_material ORDER BY descrip');

			$edit->cforma = new dropdownField('Forma','cforma');
			$edit->cforma->style='width:200px;';
			$edit->cforma->option('','Seleccionar');
			$edit->cforma->options('SELECT codigo, descrip FROM sc_forma ORDER BY descrip');

			$edit->cpactivo = new dropdownField('Prin Act.','cpactivo');
			$edit->cpactivo->style='width:200px;';
			$edit->cpactivo->option('','Seleccionar');
			$edit->cpactivo->options('SELECT id, descrip FROM sc_pactivo ORDER BY descrip');

		}

		//Descuentos por escala
		for($i=1;$i<=3;$i++){
			$objeto="pescala$i";
			$edit->$objeto = new inputField('Descuento por escala '.$i,$objeto);
			$edit->$objeto->rule='numeric|callback_positivo|trim';
			$edit->$objeto->insertValue='0';
			$edit->$objeto->css_class='inputnum';
			$edit->$objeto->size=5;
			$edit->$objeto->autocomplete=false;

			$objeto="escala$i";
			$edit->$objeto = new inputField('Cantidad m&iacute;nima para la escala '.$i,$objeto);
			$edit->$objeto->rule='numeric|callback_positivo|trim';
			$edit->$objeto->insertValue='0';
			$edit->$objeto->css_class='inputnum';
			$edit->$objeto->size=10;
			$edit->$objeto->autocomplete=false;
		}

		for($i=1;$i<=3;$i++){
			$objeto="pfecha$i";
			$edit->$objeto = new dateField("Fecha $i",$objeto,'d/m/Y');
			$edit->$objeto->when =array('show');
			$edit->$objeto->size=10;

			$objeto="Eprepro$i";
			$edit->$objeto = new freeField('','','Precio');
			$edit->$objeto->in="pfecha$i";
			$edit->$objeto->when =array('show');

			$objeto="prepro$i";
			$edit->$objeto = new inputField('',$objeto);
			$edit->$objeto->when =array('show');
			$edit->$objeto->size=10;
			$edit->$objeto->in="pfecha$i";

			$objeto="prov$i";
			$edit->$objeto = new inputField('',$objeto);
			$edit->$objeto->when =array('show');
			$edit->$objeto->size=10;

			$objeto="Eprov$i";
			$edit->$objeto = new freeField('','','Proveedor');
			$edit->$objeto->in="pfecha$i";
			$edit->$objeto->when =array('show');

			if($edit->_status=='show'){
				$prov=$edit->_dataobject->get('prov'.$i);
				$dbprov=$this->db->escape($prov);
				$proveed=$this->datasis->dameval("SELECT nombre FROM sprv WHERE proveed=$dbprov LIMIT 1");
				$objeto="proveed$i";
				$edit->$objeto= new freeField('','',$proveed);
				$edit->$objeto->in="pfecha$i";
			}
		}

		$codigo=$edit->_dataobject->get('codigo');
		$edit->almacenes = new containerField('almacenes',$this->_detalle($codigo));
		$edit->almacenes->when = array('show','modify');

		$edit->mmargen = new inputField('Margen al Mayor','mmargen');
		$edit->mmargen->css_class='inputnum';
		$edit->mmargen->size=10;
		$edit->mmargen->insertValue='0';
		$edit->mmargen->maxlength=10;

		$edit->mmargenplus = new inputField('Descuento +','mmargenplus');
		$edit->mmargenplus->css_class='inputnum';
		$edit->mmargenplus->insertValue='0';
		$edit->mmargenplus->size=10;
		$edit->mmargenplus->maxlength=10;

		$edit->pm = new inputField('Descuento al Mayor A','pm');
		$edit->pm->css_class='inputnum';
		$edit->pm->rule='numeric';
		$edit->pm->size=10;
		$edit->pm->insertValue='0';
		$edit->pm->maxlength=10;

		$edit->pmb = new inputField('Descuento al Mayor B','pmb');
		$edit->pmb->css_class='inputnum';
		$edit->pmb->rule='numeric';
		$edit->pmb->insertValue='0';
		$edit->pmb->size=10;
		$edit->pmb->maxlength=10;

		/*INICIO SINV COMBO*/
		$edit->itcodigo = new inputField('C&oacute;digo <#o#>', 'itcodigo_<#i#>');
		$edit->itcodigo->size    = 12;
		$edit->itcodigo->db_name = 'codigo';
		$edit->itcodigo->rel_id  = 'sinvcombo';
		$edit->itcodigo->rule    = 'callback_chtiposinv';
		$edit->itcodigo->append($bSINV_C);

		$edit->itdescrip = new inputField('Descripci&oacute;n <#o#>', 'itdescrip_<#i#>');
		$edit->itdescrip->size       = 32;
		$edit->itdescrip->db_name    = 'descrip';
		$edit->itdescrip->maxlength  = 50;
		$edit->itdescrip->readonly   = true;
		$edit->itdescrip->rel_id     = 'sinvcombo';
		$edit->itdescrip->type       = 'inputhidden';

		$edit->itcantidad = new inputField('Cantidad <#o#>', 'itcantidad_<#i#>');
		$edit->itcantidad->db_name      = 'cantidad';
		$edit->itcantidad->css_class    = 'inputnum';
		$edit->itcantidad->rel_id       = 'sinvcombo';
		$edit->itcantidad->maxlength    = 10;
		$edit->itcantidad->size         = 5;
		$edit->itcantidad->rule         = 'condi_required|positive';
		$edit->itcantidad->autocomplete = false;
		$edit->itcantidad->onkeyup      = 'totalizarcombo();';
		$edit->itcantidad->insertValue  = '1';

		$edit->itprecio = new inputField('Precio <#o#>', 'itprecio_<#i#>');
		$edit->itprecio->size       = 15;
		$edit->itprecio->db_name    = 'precio';
		$edit->itprecio->maxlength  = 50;
		$edit->itprecio->rel_id     = 'sinvcombo';
		$edit->itprecio->onkeyup    = 'totalizarcombo();';
		$edit->itprecio->css_class  = 'inputnum';

		$edit->itultimo = new inputField('Ultimo <#o#>', 'itultimo_<#i#>');
		$edit->itultimo->size       = 32;
		$edit->itultimo->db_name    = 'ultimo';
		$edit->itultimo->maxlength  = 50;
		$edit->itultimo->readonly   = true;
		$edit->itultimo->rel_id     = 'sinvcombo';
		$edit->itultimo->type       = 'inputhidden';

		$edit->itpond = new inputField('Promedio <#o#>', 'itpond_<#i#>');
		$edit->itpond->size       = 32;
		$edit->itpond->db_name    = 'pond';
		$edit->itpond->maxlength  = 50;
		$edit->itpond->readonly   = true;
		$edit->itpond->rel_id     = 'sinvcombo';
		$edit->itpond->type       = 'inputhidden';

		$ocultos=array('precio1','formcal');
		foreach($ocultos as $obj){
			$obj2='it'.$obj;
			$edit->$obj2 = new hiddenField($obj.' <#o#>', $obj2 . '_<#i#>');
			$edit->$obj2->db_name = 'sinv'.$obj;
			$edit->$obj2->rel_id  = 'sinvcombo';
			$edit->$obj2->pointer = true;
		}
		/*FIN SINV COMBO*/

		/*INICIO SINV ITEM RECETAS*/
		$edit->it2codigo = new inputField('C&oacute;digo <#o#>', 'it2codigo_<#i#>');
		$edit->it2codigo->size    = 16;
		$edit->it2codigo->db_name = 'codigo';
		$edit->it2codigo->rel_id  = 'sinvpitem';
		$edit->it2codigo->append($bSINV_I);

		$edit->it2descrip = new inputField('Descripci&oacute;n <#o#>', 'it2descrip_<#i#>');
		$edit->it2descrip->size       = 34;
		$edit->it2descrip->db_name    = 'descrip';
		$edit->it2descrip->maxlength  = 50;
		$edit->it2descrip->readonly   = true;
		$edit->it2descrip->rel_id     = 'sinvpitem';
		$edit->it2descrip->type       = 'inputhidden';

		$edit->it2cantidad = new inputField('Cantidad <#o#>', 'it2cantidad_<#i#>');
		$edit->it2cantidad->db_name      = 'cantidad';
		$edit->it2cantidad->css_class    = 'inputnum';
		$edit->it2cantidad->rel_id       = 'sinvpitem';
		$edit->it2cantidad->maxlength    = 10;
		$edit->it2cantidad->size         = 5;
		$edit->it2cantidad->rule         = 'positive';
		$edit->it2cantidad->autocomplete = false;
		$edit->it2cantidad->onkeyup      = 'totalizarpitem(<#i#>)';
		$edit->it2cantidad->insertValue  = '1';

		$edit->itunidad = new dropdownField('Unidad <#o#>','itunidad_<#i#>');
		$edit->itunidad->style   = 'width:100px;';
		$edit->itunidad->option('','Seleccionar');
		$edit->itunidad->options($arr_unidad);
		$edit->itunidad->rel_id   = 'sinvpitem';
		$edit->itunidad->db_name  = 'unidad';

		$edit->itfactor = new inputField('Factor <#o#>', 'itfactor_<#i#>');
		$edit->itfactor->size       = 8;
		$edit->itfactor->db_name    = 'factor';
		$edit->itfactor->maxlength  = 15;
		$edit->itfactor->css_class  = 'inputnum';
		$edit->itfactor->rel_id     = 'sinvpitem';
		$edit->itfactor->insertValue= '0';
		$edit->itfactor->autocomplete= false;

		$edit->it2merma = new inputField('Ultimo <#o#>', 'it2merma_<#i#>');
		$edit->it2merma->size       = 5;
		$edit->it2merma->db_name    = 'merma';
		$edit->it2merma->maxlength  = 15;
		$edit->it2merma->css_class  = 'inputnum';
		$edit->it2merma->rel_id     = 'sinvpitem';
		$edit->it2merma->insertValue= '0';
		$edit->it2merma->autocomplete= false;

		$ocultos=array('ultimo','pond','formcal','id_sinv');
		foreach($ocultos as $obj){
			$obj2='it2'.$obj;
			$edit->$obj2 = new hiddenField($obj.' <#o#>', $obj2 . '_<#i#>');
			$edit->$obj2->db_name = $obj;
			$edit->$obj2->rel_id  = 'sinvpitem';
		}

		/*INICIO SINV LABOR  ESTACIONES*/
		$edit->it3estacion = new  dropdownField('Estacion <#o#>', 'it3estacion_<#i#>');
		$edit->it3estacion->option('','Seleccionar');
		$edit->it3estacion->options('SELECT estacion,CONCAT(estacion,\'-\',nombre) AS lab FROM esta ORDER BY estacion');
		$edit->it3estacion->style   = 'width:250px;';
		$edit->it3estacion->db_name = 'estacion';
		$edit->it3estacion->rel_id  = 'sinvplabor';

		$edit->it3actividad = new inputField('Actividad <#o#>', 'it3actividad_<#i#>');
		$edit->it3actividad->size       = 32;
		$edit->it3actividad->db_name    = 'actividad';
		$edit->it3actividad->maxlength  = 50;
		$edit->it3actividad->rel_id     = 'sinvplabor';

		$edit->it3tunidad = new dropdownField ('', 'it3tunidad_<#i#>');
		$edit->it3tunidad->option('H','Horas');
		$edit->it3tunidad->option('D','Dias');
		$edit->it3tunidad->option('S','Semanas');
		$edit->it3tunidad->style       = 'width:80px;';
		$edit->it3tunidad->db_name     = 'tunidad';
		$edit->it3tunidad->css_class   = 'inputnum';
		$edit->it3tunidad->rel_id      = 'sinvplabor';
		$edit->it3tunidad->rule        = 'enum[H,S,D]';
		$edit->it3tunidad->insertValue = 'H';

		$edit->it3tiempo = new inputField('', 'it3tiempo_<#i#>');
		$edit->it3tiempo->db_name      = 'tiempo';
		$edit->it3tiempo->css_class    = 'inputnum';
		$edit->it3tiempo->rel_id       = 'sinvplabor';
		$edit->it3tiempo->maxlength    = 10;
		$edit->it3tiempo->size         = 5;
		$edit->it3tiempo->rule         = 'positive';
		$edit->it3tiempo->autocomplete = false;
		$edit->it3tiempo->insertValue  = '1';

		$inven=array();
		$query=$this->db->query('SELECT TRIM(codigo) AS codigo ,TRIM(descrip) AS descrip,tipo,base1,base2,base3,base4,iva,peso,precio1,pond,ultimo FROM sinv WHERE activo=\'S\' AND tipo=\'Articulo\'');
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$ind='_'.$row->codigo;
				$inven[$ind]=array($row->descrip,$row->tipo,$row->base1,$row->base2,$row->base3,$row->base4,$row->iva,$row->peso,$row->precio1,$row->pond);
			}
		}

		$edit->button_status('btn_add_sinvcombo' ,'Agregar','javascript:add_sinvcombo()' ,'CO','modify','button_add_rel');
		$edit->button_status('btn_add_sinvcombo' ,'Agregar','javascript:add_sinvcombo()' ,'CO','create','button_add_rel');
		$edit->button_status('btn_add_sinvpitem' ,'Agregar','javascript:add_sinvpitem()' ,'IT','create','button_add_rel');
		$edit->button_status('btn_add_sinvpitem' ,'Agregar','javascript:add_sinvpitem()' ,'IT','modify','button_add_rel');
		$edit->button_status('btn_add_sinvplabor','Agregar','javascript:add_sinvplabor()','LA','create','button_add_rel');
		$edit->button_status('btn_add_sinvplabor','Agregar','javascript:add_sinvplabor()','LA','modify','button_add_rel');

/*
		$plim = $this->datasis->sidapuede('SINVOTR', 'FIJA_MARG()');
		if(!$plim){
			$edit->pond->mode    = 'autohide';
			$edit->ultimo->mode  = 'autohide';
			$edit->margenu->mode = 'autohide';
			//$edit->motivo->mode  = 'autohide';
		}
*/
		$edit->build();

		$mcodigo  = $edit->codigo->value;
		$dbmcodigo= $this->db->escape($mcodigo);
		$mfdesde  = $this->datasis->dameval("SELECT ADDDATE(MAX(fecha),-30) AS val FROM costos WHERE codigo=${dbmcodigo}");
		$mfhasta  = $this->datasis->dameval("SELECT MAX(fecha) AS val FROM costos WHERE codigo=${dbmcodigo}");

		if($edit->on_success()){
			$rt=array(
				'status' => 'A',
				'mensaje'=> 'Registro guardado',
				'pk'     => $edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['form']  =& $edit;
			$conten['mcodigo']  = $mcodigo;
			$this->load->view('view_sinv', $conten );
		}
	}

	function chpesoneto($val){
		$sada = $this->input->post('sada');
		$val  = floatval($val);
		if(!empty($sada)){
			if($val==0){
				$this->validation->set_message('chpesoneto',"El campo %s es obligatorio.");
				return false;
			}
		}
		return true;
	}

	function chminven($val){
		$min=intval($val);
		$max=intval($this->input->post('maxven'));
		if($max==0) return true;
		if($min>=$max){
			$this->validation->set_message('chminven',"El campo %s no puede ser mayor que el de venta m&aacute;xima.");
			return false;
		}
		return true;
	}

	function chtiposinv($codigo){
		$dbcodigo = $this->db->escape($codigo);
		$tipo     = $this->datasis->dameval("SELECT tipo FROM sinv WHERE codigo=${dbcodigo}");
		if(empty($tipo )){
			$this->validation->set_message('chtiposinv','El producto colocado en el campo %s no existe.');
			return false;
		}
		if($tipo[0]!='A'){
			$this->validation->set_message('chtiposinv','No puede colocar producto tipo '.$tipo.' en el campo %s.');
			return false;
		}
		return true;
	}

	function almubica(){
		$alma   = $this->input->post('alma');
		$mid    = $this->input->post('mid');
		$ubica  = $this->input->post('ubica');
		$codigo = $this->datasis->dameval('SELECT codigo FROM sinv WHERE id='.$mid);

		$mSQL = 'UPDATE sinvalub SET ubica='.$this->db->escape($ubica).' WHERE codigo='.$this->db->escape($codigo).' AND alma='.$this->db->escape($alma);
		if($this->db->query($mSQL)){
			echo 'Ubicacion del almacen '.$alma.' cambiada a '.$ubica.$mSQL;
		}else{
			echo 'Fallo al intentar hacer el cambio '.$mSQL;
		}
	}
	function codexhi(){
    $codigo = $this->input->post('codigoa');
    $cod_esc = $this->db->escape($codigo);

	$mSQL = "SELECT
    id,
    CONCAT(
        LEFT(descrip, 1),
        LPAD(
            (SELECT COALESCE(MAX(CAST(SUBSTRING(exhibicion, 2) AS UNSIGNED)), 0) + 1
             FROM sinv

             WHERE LEFT(exhibicion, 1) = LEFT(externa.descrip, 1)
            ),
            4, '0'
        )
    ) AS sugexhi
FROM sinv AS externa
WHERE codigo = $cod_esc";


    $row = $this->datasis->damerow($mSQL);

    // Verificación de seguridad por si no encuentra el código
    if ($row) {
        $data = [
            'id'      => $row['id'],
            'sugexhi' => $row['sugexhi']
        ];
    } else {
        $data = ['error' => 'Código no encontrado'];
    }

    echo json_encode($data);
}
	function _pre_update($do){
		//Chequea las politicas de sinvcontrol
		$codigo  = $do->get('codigo');
		$dbcodigo= $this->db->escape($codigo);
		$ccpre   = $this->datasis->traevalor('SCSTCAMBIAPRECIO');
		$this->antactivo  = $this->datasis->dameval('SELECT activo FROM sinv WHERE codigo='.$this->db->escape($codigo));

		if($ccpre=='N'){
			$sucursal    = $this->datasis->traevalor('SUCURSAL');
			$dbsucursal  = $this->db->escape($sucursal);
			$sinvcontrol = $this->datasis->dameval("SELECT precio FROM sinvcontrol WHERE sucursal=${dbsucursal} AND codigo=${dbcodigo}");
			if($sinvcontrol!='S'){
				$rowprec = $this->datasis->damerow('SELECT precio1,precio2,precio3,precio4 FROM sinv WHERE codigo='.$dbcodigo);
				if(!empty($rowprec)){
					$do->set('precio1',$rowprec['precio1']);
					$do->set('precio2',$rowprec['precio2']);
					$do->set('precio3',$rowprec['precio3']);
					$do->set('precio4',$rowprec['precio4']);
				}else{
					$do->error_message_ar['pre_upd']='Producto inexistente';
				}
			}
		}
		//Fin de las politicas de sinvcontrol

		//Asegura colocar departamento y linea
		$grupo  = $do->get('grupo');
		$grup = $this->datasis->damereg('SELECT linea, depto FROM grup WHERE grupo='.$this->db->escape($grupo));
		if($grup){
			$do->set('linea',$grup['linea']);
			$do->set('depto',$grup['depto']);
		}
		return $this->_pre_inserup($do);
	}

	function _pre_insert($do){
		$codigo = $do->get('codigo');
		$do->set('existen',0);
		$do->set('etiqueta','S');

		$meco = $do->get('peso');
		if(empty($meco))  $do->set('peso',0);
		$meco = $do->get('exord');
		if(empty($meco)) $do->set('exord',0);
		$meco = $do->get('exdes');
		if(empty($meco)) $do->set('exdes',0);
		$meco = $do->get('garantia');
		if(empty($meco)) $do->set('garantia',0);

		if(empty($codigo)){
			$size='6';
			$mSQL="SELECT LPAD(a.hexa,${size},0) AS val FROM serie AS a LEFT JOIN sinv AS b ON b.codigo=LPAD(a.hexa,${size},0) WHERE valor<16777215 AND b.codigo IS NULL LIMIT 1";
			$codigo=$this->datasis->dameval($mSQL);
			if(empty($codigo)){
				$do->error_message_ar['pre_ins']='C&oacute;digos agotados';
				return false;
			}
			$do->set('codigo',$codigo);
		}

		$grupo  = $do->get('grupo');
		$grup = $this->datasis->damereg('SELECT linea, depto FROM grup WHERE grupo='.$this->db->escape($grupo));
		if($grup){
			$do->set('linea',$grup['linea']);
			$do->set('depto',$grup['depto']);
		}
		return $this->_pre_inserup($do);
	}

	function _pre_inserup($do){
		$tipo    = $do->get('tipo');
		$estampa = date('Ymd');
		$hora    = date('H:i:s');
		$redecen = $do->get('redecen');
		$usuario = $this->secu->usuario();
		$base1   = floatval($do->get('base1'));
		$base2   = floatval($do->get('base2'));
		$base3   = floatval($do->get('base3'));
		$base4   = floatval($do->get('base4'));
		$ultimo  = floatval($do->get('ultimo'));
		$pond    = floatval($do->get('pond'));
		$codigo  = $do->get('codigo');
		$formcal = $do->get('formcal');
		$standar = floatval($do->get('standard'));
		$iva     = floatval($do->get('iva'));
		$vmayor  = $do->get('vmayor');


		$ivas = $this->datasis->ivaplica();
		if($iva==0){
			$do->set('talicuota','E');
		}elseif(round($iva-$ivas['tasa'],2)==0){
			$do->set('talicuota','G');
		}elseif(round($iva-$ivas['redutasa'],2)==0){
			$do->set('talicuota','R');
		}elseif(round($iva-$ivas['sobretasa'],2)==0){
			$do->set('talicuota','A');
		}else{
			$do->set('talicuota','G');
		}

		//SINVCOMBO
		if($tipo[0] != 'C'){
			$do->truncate_rel('sinvcombo');
		}else{
			//Limpia los vacios y totaliza las bases
			$combobase=$combopond=$comboultimo=0;
			foreach($do->data_rel['sinvcombo'] as $k=>$v){
				if(empty($v['codigo'])){
					$do->rel_rm('sinvcombo',$k);
				}else{
					$combocana  = floatval($do->get_rel('sinvcombo','cantidad',$k));
					$combobase  +=$combocana*floatval($do->get_rel('sinvcombo','precio'  ,$k));
					$combopond  +=$combocana*floatval($do->get_rel('sinvcombo','pond'    ,$k));
					$comboultimo+=$combocana*floatval($do->get_rel('sinvcombo','ultimo'  ,$k));
				}
			}
			$combobase=round($combobase,2);

			if(abs($combobase-$base1)>0.01 || abs($combobase-$base2)>0.01 || abs($combobase-$base3)>0.01 || abs($combobase-$base4)>0.01){
				//$do->error_message_ar['pre_upd']=$do->error_message_ar['pre_ins']='Cuando el articulo es un combo las 4 bases deben ser iguales a '.nformat($combobase);
				//return false;
			}

			$cana=$do->count_rel('sinvcombo');
			if($cana <= 0){
				$error='ERROR. El Combo debe tener almenos un art&iacute;culo';
				$do->error_message_ar['pre_upd']=$do->error_message_ar['pre_ins']=$error;
				return false;
			}

			for($i=0;$i<$cana;$i++){
				$do->set_rel('sinvcombo','estampa',$estampa,$i);
				$do->set_rel('sinvcombo','hora'   ,$hora   ,$i);
				$do->set_rel('sinvcombo','usuario',$usuario,$i);
			}
		}

		if($tipo[0]!='F'){
			$do->set('aumento',0);
		}

		if($tipo[0]!='S'){
			$do->set('modides','N');
		}

		$comision = $do->get('comision');
		if(empty($comision)) $do->set('comision',0);

		//SINVPITEM
		foreach($do->data_rel['sinvpitem'] as $k=>$v){
			if(empty($v['codigo'])) $do->rel_rm('sinvpitem',$k);
		}
		$cana=$do->count_rel('sinvpitem');
		for($i=0;$i<$cana;$i++){
			$do->set_rel('sinvpitem','estampa',$estampa,$i);
			$do->set_rel('sinvpitem','hora'   ,$hora   ,$i);
			$do->set_rel('sinvpitem','usuario',$usuario,$i);
		}

		//SINVPLABOR
		foreach($do->data_rel['sinvplabor'] as $k=>$v){
			if(empty($v['estacion'])) $do->rel_rm('sinvplabor',$k);
		}
		$cana=$do->count_rel('sinvplabor');
		for($i=0;$i<$cana;$i++){
			$do->set_rel('sinvplabor','estampa',$estampa,$i);
			$do->set_rel('sinvplabor','hora'   ,$hora   ,$i);
			$do->set_rel('sinvplabor','usuario',$usuario,$i);
		}

		//Llena los valores de los detalles
		$cana=$do->count_rel('sinvcombo');
		for($i=0;$i<$cana;$i++){
			$do->set_rel('sinvcombo','estampa',$estampa,$i);
			$do->set_rel('sinvcombo','hora'   ,$hora   ,$i);
			$do->set_rel('sinvcombo','usuario',$usuario,$i);
		}

		//Valida los precios
		for($i=1;$i<5;$i++){
			$prec='precio'.$i;
			$$prec=round($do->get($prec),2); //obtenemos el precio
		}

		if($vmayor!='S'){
			$modopre  = $this->datasis->traevalor('SINVMODOPRECIO');
			if($modopre == 'S'){
				$mp = ($precio1 >= $precio4 && $precio2 >= $precio4 && $precio3 >= $precio4);
			}else{
				$mp = ($precio1 >= $precio2 && $precio2 >= $precio3 && $precio3 >= $precio4);
			}
			if(!$mp){
				if($modopre == 'S')
					$do->error_message_ar['pre_upd'] =$do->error_message_ar['pre_ins'] = 'Los precios deben cumplir con:<br> El Precio 4 debe ser el menor';
				else
					$do->error_message_ar['pre_upd'] =$do->error_message_ar['pre_ins'] = 'Los precios deben cumplir con:<br> Precio 1 mayor o igual al Precio 2 mayor o igual al  Precio 3 mayor o igual al Precio 4';
				return false;
			}
		}else{
			$mp = ($precio1 >= $precio2 && $precio2 >= $precio3);
			if(!$mp){
				$do->error_message_ar['pre_upd'] =$do->error_message_ar['pre_ins'] = 'Los precios deben cumplir con:<br> Precio 1 mayor o igual al Precio 2 mayor o igual al  Precio 3';
				return false;
			}
		}

		if($formcal=='U'){
			$costo = $ultimo;
		}elseif($formcal=='P'){
			$costo = $pond;
		}elseif($formcal=='S'){
			$costo = $standar;
		}else{
			//Toma el mayor
			$costo = ($pond>$ultimo)? $pond : $ultimo;
		}

		for($i=1;$i<5;$i++){
			$prec = 'precio'.$i;
			$base = 'base'.$i;
			$marg = 'margen'.$i;
			$mbase = $$prec*100/(100+$iva);   //calcula la base
			$mmarg = 100-($costo*100/$mbase); //calcula el margen
			$do->set($prec,round($$prec,2));
			$do->set($base,round($mbase,2));
			$do->set($marg,round($mmarg,2));

		}

		//Chequea que no este debajo del costo (Si no se permite)
		$regalar=$this->datasis->traevalor('REGALAR');
		if($regalar!='S'){
			$base4 = floatval($do->get('base4'));
			if( $costo > $base4 ){
				$do->error_message_ar['pre_upd'] = $do->error_message_ar['pre_ins']  = 'No esta permitido colocar un producto por debajo del costo';
				return false;
			}
		}

		//valida las escalas
		for($i=1;$i<4;$i++){
			$esca='pescala'.$i;
			$$esca=$do->get($esca);
			$esca='escala'.$i;
			$$esca=$do->get($esca);
		}

		if(!($pescala3>=$pescala2 && $pescala2>=$pescala1 && $escala3>=$escala2 && $escala2>=$escala1)){
			$do->error_message_ar['pre_upd'] = 'Las escalas deben cumplir con:<br> Escala 3 mayor o igual a la Escala 2 mayor o igual a la Escala 3, en cantidades y descuentos';
			return false;
		}

		$existen=floatval($this->datasis->dameval('SELECT SUM(existen) AS exist FROM itsinv WHERE codigo='.$this->db->escape($codigo)));
		$do->set('existen',$existen);
		$do->set('etiqueta','S');

		// Aplicacion y area no borra automaticamente
		if(!isset($_POST['aplicacion'])) $do->set('aplicacion', '');
		if(!isset($_POST['area'      ])) $do->set('area',       '');

		return true;
	}

	//******************************************************************
	// REDONDEA LOS PRECIOS DE TODOS LOS PRODUCTOS
	function redondear($maximo=null){
		if(empty($maximo)) return null;
		$maximo    = floatval($this->uri->segment($this->uri->total_segments()));
		$manterior = floatval($this->datasis->traevalor('SINVREDONDEO'));
		if(!empty($manterior)){
			if($manterior>$maximo){
				$this->db->simple_query("UPDATE sinv SET redecen='F' WHERE precio1<=${manterior}");
			}
		}
		$this->datasis->ponevalor('SINVREDONDEO',$maximo);
		if(!empty($maximo)){
			$mSQL = $this->db->update_string('sinv', array('redecen'=>'N'), "precio1<=${maximo}");
			$this->db->simple_query($mSQL);
		}
		$this->datasis->sinvredondear();

		logusu('sinv',"Redondea Precios, Maximo: ${maximo}");
	}

	//******************************************************************
	// RECALCULA LOS PRECIOS DE TODOS LOS PRODUCTOS
	function recalcular(){
		$mtipo = $this->uri->segment($this->uri->total_segments());
		$this->datasis->sinvrecalcular($mtipo);
		$this->datasis->sinvredondear();
		logusu('sinv',"Recalcula Precios, Tipo: ${mtipo}");
	}


	//******************************************************************
	// Aumento de Precios
	//
	function auprec($porcent=0){
		$porcent = floatval($porcent);
		if($porcent==0) return false;

		$data = $this->datasis->damesesion();
		if(!isset($data['data1'])){
			echo 'No se pudo hacer el cambio, por favor recargue y pruebe nuevamente';
			return false;
		}
		$where = $data['data1'];

		//Valida para evitar desbordamiento o perdida del precio
		if($porcent > 0){
			$arr_val = array();
			$query   = $this->db->query('DESCRIBE sinv');
			foreach($query->result() as $itrow){
				if($itrow->Field=='precio1' || $itrow->Field=='precio2' || $itrow->Field=='precio3' || $itrow->Field=='precio4'){
					if(preg_match('/\((?P<size>[0-9]+),?[0-9]*\)/ism',$itrow->Type,$m)>0){
						$size = intval($m['size']);
						if($size>0){
							$arr_val[$itrow->Field] = $size;
						}
					}
				}
			}
			if(count($arr_val)>0){
				$rowval = $this->datasis->damerow("SELECT MAX(precio1) AS precio1, MAX(precio2) AS precio2, MAX(precio3) AS precio3, MAX(precio4) AS precio4 FROM sinv ${where}");
				if(!empty($rowval)){
					foreach($arr_val as $obj=>$size){
						$cifras= 0;
						$ncant = round($rowval[$obj]*(100+$porcent));
						if(is_infinite($ncant)){
							echo "El porcentaje seleccionado es muy alto (${porcent}%)";
							return false;
						}
						do{
							$ncant = floor($ncant/10);
							$cifras++;
						}while($ncant>0);
						if($cifras>$size){
							echo "El porcentaje seleccionado es muy alto (${porcent}%)";
							return false;
						}
					}
				}
			}
		}else{
			$arr_val = array('precio1', 'precio2', 'precio3', 'precio4');
			$rowval  = $this->datasis->damerow("SELECT MIN(precio1) AS precio1, MIN(precio2) AS precio2, MIN(precio3) AS precio3, MIN(precio4) AS precio4 FROM sinv ${where}");
			if(!empty($rowval)){
				foreach($arr_val as $obj){
					$ncant = round($rowval[$obj]*100/(100-($porcent)),2);
					$ncant = floatval($ncant);
					if($ncant==0){
						echo "El porcentaje seleccionado es muy bajo (${porcent}%)";
						return false;
					}
				}
			}
		}
		//Fin de la validacion del desbordamiento

		$obs = '';
		// Respalda los precios anteriores
		$mN = $this->datasis->prox_sql('nsinvplog');
		$ms_codigo = $this->session->userdata('usuario');
		$dbcodigo  = $this->db->escape($ms_codigo);
		if($porcent > 0){
			$obs = "Aumento de precio ${porcent}%";
		}else{
			$obs = "Disminucion de precios ${porcent}%";
		}
		$dbobs = $this->db->escape($obs);

		$mSQL  = 'INSERT INTO sinvplog (numero,usuario,fecha,hora,codigo,precio1,precio2,precio3,precio4,observa) ';
		$mSQL .= "SELECT '${mN}', ${dbcodigo}, CURDATE(), CURTIME(), a.codigo, a.precio1, a.precio2, a.precio3, a.precio4, ${dbobs} AS obs ";
		$mSQL .= 'FROM sinv a '.$where;
		$this->db->query($mSQL);
		//Fin del respaldo

		$tasa 	   = $this->datasis->tasadolar();
		$decimales = $this->datasis->decimalesdolar();
		$where 	  .= " AND anclaje<>'S'";
		if($porcent > 0){
			$mSQL = "SET
			precio1=ROUND(precio1*(100+${porcent})/100,2),
			precio2=ROUND(precio2*(100+${porcent})/100,2),
			precio3=ROUND(precio3*(100+${porcent})/100,2),
			precio4=ROUND(precio4*(100+${porcent})/100,2),
			preciod1=ROUND(IF(preciod1=0,0,precio1/$tasa),$decimales),
			preciod2=ROUND(IF(preciod2=0,0,precio2/$tasa),$decimales),
			preciod3=ROUND(IF(preciod3=0,0,precio3/$tasa),$decimales),
			preciod4=ROUND(IF(preciod4=0,0,precio4/$tasa),$decimales)";
		}else{
			$mSQL = "SET
			precio1=ROUND(precio1*100/(100-(${porcent})),2),
			precio2=ROUND(precio2*100/(100-(${porcent})),2),
			precio3=ROUND(precio3*100/(100-(${porcent})),2),
			precio4=ROUND(precio4*100/(100-(${porcent})),2),
			preciod1=ROUND(IF(preciod1=0,0,precio1/$tasa),$decimales),
			preciod2=ROUND(IF(preciod2=0,0,precio2/$tasa),$decimales),
			preciod3=ROUND(IF(preciod3=0,0,precio3/$tasa),$decimales),
			preciod4=ROUND(IF(preciod4=0,0,precio4/$tasa),$decimales)";
		}

		$this->db->query('UPDATE sinv '.$mSQL.' '.$where);
		$affec = $this->db->affected_rows();
		// Calcula las bases
		$mSQL = "SET
		base1=ROUND(precio1*100/(100+iva),2),
		base2=ROUND(precio2*100/(100+iva),2),
		base3=ROUND(precio3*100/(100+iva),2),
		base4=ROUND(precio4*100/(100+iva),2),
		based1=ROUND(IF(based1=0,0,base1/$tasa),$decimales),
		based2=ROUND(IF(based2=0,0,base2/$tasa),$decimales),
		based3=ROUND(IF(based3=0,0,base3/$tasa),$decimales),
		based4=ROUND(IF(based4=0,0,base4/$tasa),$decimales)
		";
		$this->db->query('UPDATE sinv '.$mSQL.' '.$where);

		//Recalcula precios y redondea
		$mSQL  = "SELECT codigo FROM sinv ${where}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $itrow){
			$codigo = trim($itrow->codigo);
			$this->datasis->sinvrecalcular('M',$codigo);
			$this->datasis->sinvredondear($codigo);
		}
		//Fin de recalcula precios y redondea

		logusu('sinv',"${obs}, P.Cambiados: ${affec}, Serial: ${mN}, Where: ${where}");

		//Verifica que los precios esten en orden
		$mSQL  = "SELECT codigo,precio1,precio2,precio3,precio4 FROM sinv ${where}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $itrow){
			$codigo  = trim($itrow->codigo);
			$dbcodigo= $this->db->escape($itrow->codigo);
			for($i=1;$i<5;$i++){
				$obj = "precio${i}";
				$precio = floatval($itrow->$obj);
				if($precio<=0){
					$aprecio  = $this->datasis->dameval("SELECT ${obj} FROM sinvplog WHERE numero='${mN}' AND codigo=${dbcodigo}");
					$aprecio  = floatval($aprecio);
					if($aprecio>0){
						$this->db->simple_query("UPDATE sinv SET ${obj}= ROUND(${aprecio},2), base${i} = ROUND(${aprecio}/(1+(iva/100)),2) WHERE codigo=${dbcodigo}");
						logusu('sinv',"Producto: ${codigo} reversado cambio de precio${i} por aumento lineal a causa de inconsistencia en calculo, Precio${i}: ${aprecio}, Cambio: ${cambio}, Serial: ${mN}, Aumento: ${porcent}%");
					}
				}
			}
		}
		//Fin de la verificacion

		echo "Cambio Concluido (${porcent}%), productos actualizados: ${affec}.";
	}

	//******************************************************************
	// Aumento de Precios Barinas
	//
	function auprecb($porcent=0){
		$porcent = floatval($porcent);
		if($porcent==0) return false;

		$data = $this->datasis->damesesion();
		if(!isset($data['data1'])){
			echo 'No se pudo hacer el cambio, por favor recargue y pruebe nuevamente';
			return false;
		}
		$where = $data['data1'];

		//Valida para evitar desbordamiento o perdida del precio
		if($porcent > 0){
			$arr_val = array();
			$query   = $this->db->query('DESCRIBE sinv');
			foreach($query->result() as $itrow){
				if($itrow->Field=='precio1' || $itrow->Field=='precio2' || $itrow->Field=='precio3' || $itrow->Field=='precio4'){
					if(preg_match('/\((?P<size>[0-9]+),?[0-9]*\)/ism',$itrow->Type,$m)>0){
						$size = intval($m['size']);
						if($size>0){
							$arr_val[$itrow->Field] = $size;
						}
					}
				}
			}
			if(count($arr_val)>0){
				$rowval = $this->datasis->damerow("SELECT MAX(precio1) AS precio1, MAX(precio2) AS precio2, MAX(precio3) AS precio3, MAX(precio4) AS precio4 FROM sinv ${where}");
				if(!empty($rowval)){
					foreach($arr_val as $obj=>$size){
						$cifras= 0;
						$ncant = round($rowval[$obj]*(100+$porcent));
						if(is_infinite($ncant)){
							echo "El porcentaje seleccionado es muy alto (${porcent}%)";
							return false;
						}
						do{
							$ncant = floor($ncant/10);
							$cifras++;
						}while($ncant>0);
						if($cifras>$size){
							echo "El porcentaje seleccionado es muy alto (${porcent}%)";
							return false;
						}
					}
				}
			}
		}else{
			$arr_val = array('precio1', 'precio2', 'precio3', 'precio4');
			$rowval  = $this->datasis->damerow("SELECT MIN(precio1) AS precio1, MIN(precio2) AS precio2, MIN(precio3) AS precio3, MIN(precio4) AS precio4 FROM sinv ${where}");
			if(!empty($rowval)){
				foreach($arr_val as $obj){
					$ncant = round($rowval[$obj]*100/(100-($porcent)),2);
					$ncant = floatval($ncant);
					if($ncant==0){
						echo "El porcentaje seleccionado es muy bajo (${porcent}%)";
						return false;
					}
				}
			}
		}
		//Fin de la validacion del desbordamiento

		$obs = '';
		// Respalda los precios anteriores
		$mN = $this->datasis->prox_sql('nsinvplog');
		$ms_codigo = $this->session->userdata('usuario');
		$dbcodigo  = $this->db->escape($ms_codigo);
		if($porcent > 0){
			$obs = "Aumento de precio ${porcent}%";
		}else{
			$obs = "Disminucion de precios ${porcent}%";
		}
		$dbobs = $this->db->escape($obs);

		$mSQL  = 'INSERT INTO sinvplog (numero,usuario,fecha,hora,codigo,precio1,precio2,precio3,precio4,observa) ';
		$mSQL .= "SELECT '${mN}', ${dbcodigo}, CURDATE(), CURTIME(), a.codigo, a.precio1, a.precio2, a.precio3, a.precio4, ${dbobs} AS obs ";
		$mSQL .= 'FROM sinv a '.$where;
		$this->db->query($mSQL);
		//Fin del respaldo

		$tasa 	   = $this->datasis->tasadolar();
		$decimales = $this->datasis->decimalesdolar();
		$where 	  .= " AND anclaje<>'S'";
		if($porcent > 0){
			$mSQL = "SET
			precio1=ROUND(precio1*(100+${porcent})/100,2),
			precio2=ROUND(precio2*(100+${porcent})/100,2),
			precio3=ROUND(precio3*(100+${porcent})/100,2),
			preciod1=ROUND(IF(preciod1=0,0,precio1/$tasa),$decimales),
			preciod2=ROUND(IF(preciod2=0,0,precio2/$tasa),$decimales),
			preciod3=ROUND(IF(preciod3=0,0,precio3/$tasa),$decimales)";
		}else{
			$mSQL = "SET
			precio1=ROUND(precio1*100/(100-(${porcent})),2),
			precio2=ROUND(precio2*100/(100-(${porcent})),2),
			precio3=ROUND(precio3*100/(100-(${porcent})),2),
			preciod1=ROUND(IF(preciod1=0,0,precio1/$tasa),$decimales),
			preciod2=ROUND(IF(preciod2=0,0,precio2/$tasa),$decimales),
			preciod3=ROUND(IF(preciod3=0,0,precio3/$tasa),$decimales)";
		}

		$this->db->query('UPDATE sinv '.$mSQL.' '.$where);
		$affec = $this->db->affected_rows();
		// Calcula las bases
		$mSQL = "SET
		base1=ROUND(precio1*100/(100+iva),2),
		base2=ROUND(precio2*100/(100+iva),2),
		base3=ROUND(precio3*100/(100+iva),2),
		based1=ROUND(IF(based1=0,0,base1/$tasa),$decimales),
		based2=ROUND(IF(based2=0,0,base2/$tasa),$decimales),
		based3=ROUND(IF(based3=0,0,base3/$tasa),$decimales)
		";
		$this->db->query('UPDATE sinv '.$mSQL.' '.$where);

		//Recalcula precios y redondea
		$mSQL  = "SELECT codigo FROM sinv ${where}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $itrow){
			$codigo = trim($itrow->codigo);
			$this->datasis->sinvrecalcular('M',$codigo);
			$this->datasis->sinvredondear($codigo);
		}
		//Fin de recalcula precios y redondea

		logusu('sinv',"${obs}, P.Cambiados: ${affec}, Serial: ${mN}, Where: ${where}");

		//Verifica que los precios esten en orden
		$mSQL  = "SELECT codigo,precio1,precio2,precio3,precio4 FROM sinv ${where}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $itrow){
			$codigo  = trim($itrow->codigo);
			$dbcodigo= $this->db->escape($itrow->codigo);
			for($i=1;$i<5;$i++){
				$obj = "precio${i}";
				$precio = floatval($itrow->$obj);
				if($precio<=0){
					$aprecio  = $this->datasis->dameval("SELECT ${obj} FROM sinvplog WHERE numero='${mN}' AND codigo=${dbcodigo}");
					$aprecio  = floatval($aprecio);
					if($aprecio>0){
						$this->db->simple_query("UPDATE sinv SET ${obj}= ROUND(${aprecio},2), base${i} = ROUND(${aprecio}/(1+(iva/100)),2) WHERE codigo=${dbcodigo}");
						logusu('sinv',"Producto: ${codigo} reversado cambio de precio${i} por aumento lineal a causa de inconsistencia en calculo, Precio${i}: ${aprecio}, Cambio: ${cambio}, Serial: ${mN}, Aumento: ${porcent}%");
					}
				}
			}
		}
		//Fin de la verificacion

		echo "Cambio Concluido (${porcent}%), productos actualizados: ${affec}.";
	}

	//******************************************************************
	// Aumento de Costos standard
	//
	function austandar($porcent= 0){
		$porcent=floatval($porcent);
		if($porcent==0) return false;

		$data  = $this->datasis->damesesion();
		if(!isset($data['data1'])){
			echo 'No se pudo hacer el cambio, por favor recargue y pruebe nuevamente';
			return false;
		}
		$where = $data['data1'];

		//Valida que no ocurra un desbordamiento o perdida del precio
		if($porcent > 0){
			$arr_val = array();
			$query   = $this->db->query('DESCRIBE sinv');
			foreach($query->result() as $itrow){
				if($itrow->Field=='standard'){
					if(preg_match('/\((?P<size>[0-9]+),?[0-9]*\)/ism',$itrow->Type,$m)>0){
						$size = intval($m['size']);
						if($size>0){
							$arr_val[$itrow->Field] = $size;
						}
					}
				}
			}
			if(count($arr_val)>0){
				$rowval = $this->datasis->damerow("SELECT MAX(COALESCE(standard,0)) AS standard FROM sinv ${where}");
				if(!empty($rowval)){
					foreach($arr_val as $obj=>$size){
						$cifras= 0;
						$ncant = round($rowval[$obj]*(100+$porcent)*10);
						if(is_infinite($ncant)){
							echo "El porcentaje seleccionado es muy alto (${porcent}%)";
							return false;
						}
						do{
							$ncant = floor($ncant/10);
							$cifras++;
						}while($ncant>0);
						if($cifras>$size){
							echo "El porcentaje seleccionado es muy alto (${porcent}%)";
							return false;
						}
					}
				}
			}
		}else{
			$arr_val = array('standard');
			$rowval = $this->datasis->damerow("SELECT MIN(COALESCE(standard,0)*100/(100-(${porcent}))) AS standard FROM sinv ${where}");
			if(!empty($rowval)){
				foreach($arr_val as $obj){
					$ncant = floatval(round($rowval[$obj]*(100+$porcent),0));
					if($ncant==0){
						echo "El porcentaje seleccionado es muy bajo (${porcent}%)";
						return false;
					}
				}
			}
		}
		//Fin de la validacion del desbordamiento

		$obs='';
		// Respalda los precios anteriores
		$mN = $this->datasis->prox_sql('nsinvplog');
		$ms_codigo = $this->session->userdata('usuario');
		$dbcodigo  = $this->db->escape($ms_codigo);
		if($porcent > 0){
			$obs = "Aumento de costo estandar ${porcent}%";
		}else{
			$obs = "Disminucion de costo estandar ${porcent}%";
		}
		$dbobs = $this->db->escape($obs);

		$mSQL  = 'INSERT INTO sinvplog (numero,usuario,fecha,hora,codigo,precio1,precio2,precio3,precio4,observa) ';
		$mSQL .= "SELECT '${mN}', ${dbcodigo}, CURDATE(), CURTIME(), a.codigo, a.precio1, a.precio2, a.precio3, a.precio4, ${dbobs} AS obs ";
		$mSQL .= 'FROM sinv a '.$where;
		$this->db->query($mSQL);
		// Fin del respaldo de precios anteriores

		if($porcent > 0){
			$mSQL = "
				SET a.standard=ROUND(COALESCE(a.standard,0)*(100+${porcent})/100,2),
				a.dolar=ROUND(COALESCE(a.dolar,0)*(100+${porcent})/100,2)
			";
		}else{
			$mSQL = "
				SET a.standard=ROUND(COALESCE(a.standard,0)*100/(100-(${porcent})),2),
				a.dolar=ROUND(COALESCE(a.dolar,0)*100/(100-(${porcent})),2)
			";
		}

		$this->db->query('UPDATE sinv AS a '.$mSQL.' '.$where);
		$affec = $this->db->affected_rows();

		//Recalcula precios y redondea
		$mSQL  = "SELECT codigo FROM sinv ${where}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $itrow){
			$codigo = trim($itrow->codigo);
			$this->datasis->sinvrecalcular('P',$codigo);
			$this->datasis->sinvredondear($codigo);
		}
		//Fin de recalcula precios y redondea

		//Recalcula capos dolarozadps
		$tasa 	   = $this->datasis->tasadolar();
		$decimales = $this->datasis->decimalesdolar();
		$where2    = $where;
		$where2   .= " AND anclaje<>'S'";
		$mSQL = "
		UPDATE sinv
		SET
		preciod1=ROUND(IF(preciod1=0,0,precio1/$tasa),$decimales),
		preciod2=ROUND(IF(preciod2=0,0,precio2/$tasa),$decimales),
		preciod3=ROUND(IF(preciod3=0,0,precio3/$tasa),$decimales),
		preciod4=ROUND(IF(preciod4=0,0,precio4/$tasa),$decimales),
		based1=ROUND(IF(based1=0,0,base1/$tasa),$decimales),
		based2=ROUND(IF(based2=0,0,base2/$tasa),$decimales),
		based3=ROUND(IF(based3=0,0,base3/$tasa),$decimales),
		based4=ROUND(IF(based4=0,0,base4/$tasa),$decimales),
		dolar=ROUND(IF(dolar=0,0,standard/$tasa),$decimales)
		${where2}";
		$this->db->simple_query($mSQL);

		//Ajusta margen de los anclados
		$where3  = $where;
		$where3 .=  " AND anclaje='S'";
		$mSQL = "
		UPDATE sinv
		SET
		margen1=IF(formcal='U',ROUND(100-(ultimod*100)/based1,2),
					IF(formcal='P',ROUND(100-(pondd*100)/based1,2),
					IF(formcal='M',ROUND(100-(pondd*100)/based1,2),
					IF(formcal='S',ROUND(100-(dolar*100)/based1,2),
					ROUND(100-(cotizaciond*100)/based1,2))))),
		margen2=IF(formcal='U',ROUND(100-(ultimod*100)/based2,2),
					IF(formcal='P',ROUND(100-(pondd*100)/based2,2),
					IF(formcal='M',ROUND(100-(pondd*100)/based2,2),
					IF(formcal='S',ROUND(100-(dolar*100)/based2,2),
					ROUND(100-(cotizaciond*100)/based2,2))))),
		margen3=IF(formcal='U',ROUND(100-(ultimod*100)/based3,2),
					IF(formcal='P',ROUND(100-(pondd*100)/based3,2),
					IF(formcal='M',ROUND(100-(pondd*100)/based3,2),
					IF(formcal='S',ROUND(100-(dolar*100)/based3,2),
					ROUND(100-(cotizaciond*100)/based3,2))))),
		margen4=IF(formcal='U',ROUND(100-(ultimod*100)/based4,2),
					IF(formcal='P',ROUND(100-(pondd*100)/based4,2),
					IF(formcal='M',ROUND(100-(pondd*100)/based4,2),
					IF(formcal='S',ROUND(100-(dolar*100)/based4,2),
					ROUND(100-(cotizaciond*100)/based4,2)))))
		${where3}";
		$this->db->query($mSQL);

		logusu('sinv',"${obs}, Serial: ${mN}, P.Afectados: ${affec}, Where: ${where2}");

		//Verifica que los precios esten en orden
		$mSQL  = "SELECT codigo,precio1,precio2,precio3,precio4 FROM sinv ${where2}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $itrow){
			$codigo  = trim($itrow->codigo);
			$dbcodigo= $this->db->escape($itrow->codigo);
			for($i=1;$i<5;$i++){
				$obj = "precio${i}";
				$precio = floatval($itrow->$obj);
				if($precio<=0){
					$aprecio  = $this->datasis->dameval("SELECT ${obj} FROM sinvplog WHERE numero='${mN}' AND codigo=${dbcodigo}");
					$aprecio  = floatval($aprecio);
					if($aprecio>0){
						$this->db->simple_query("UPDATE sinv SET ${obj}= ROUND(${aprecio},2), base${i} = ROUND(${aprecio}/(1+(iva/100)),2) WHERE codigo=${dbcodigo}");
						logusu('sinv',"Producto: ${codigo} reversado cambio de precio${i} por aumento lineal a causa de inconsistencia en calculo, Precio${i}: ${aprecio}, Cambio: ${cambio}, Serial: ${mN}, Aumento: ${porcent}%");
					}
				}
			}
		}
		//Fin de la verificacion

		echo "Cambio Concluido ($porcent), productos actualizados: ${affec}";
	}



	//******************************************************************
	// Fija Margenes
	//
	function fijamarg( $margen1=0, $margen2=0, $margen3=0, $margen4=0 ) {
		$data  = $this->datasis->damesesion();

		if(isset($data['data1'])){
			$where = $data['data1'];
		}else{
			echo 'Error en el filtro, intente de nuevo...  ';
			return false;
		}

		$margen1 = floatval($margen1);
		$margen2 = floatval($margen2);
		$margen3 = floatval($margen3);
		$margen4 = floatval($margen4);

		if($margen1*$margen2*$margen3*$margen4 > 0){

			if($margen1>=$margen2 && $margen2>=$margen3 && $margen3>=$margen4 ){
				// Respalda los precios anteriores
				$mN = $this->datasis->prox_sql('nsinvplog');
				$ms_codigo = $this->session->userdata('usuario');

				$obs  = "Margen fijado, Margen 1: ${margen1}, Margen 2: ${margen2}, Margen 3: ${margen3}, Margen 4: ${margen4}";
				$dbobs= $this->db->escape($obs);
				$dbcod= $this->db->escape($ms_codigo);
				$mSQL = "INSERT INTO sinvplog (numero,usuario,fecha,hora,codigo,precio1,precio2,precio3,precio4,observa) ";
				$mSQL .= "SELECT '${mN}' , ${dbcod} AS codigo, CURDATE(), CURTIME(), a.codigo, a.precio1, a.precio2, a.precio3, a.precio4, ${dbobs} AS obs ";
				$mSQL .= "FROM sinv a ".$where;
				$this->db->query($mSQL);

				$mSQL = " SET a.margen1=${margen1}, a.margen2=${margen2}, a.margen3=${margen3}, a.margen4=${margen4} ";

				$this->db->query("UPDATE sinv a ${mSQL} ${where}");
				$affec = $this->db->affected_rows();

				//Recalcula precios y redondea
				$mSQL  = "SELECT a.codigo FROM sinv AS a ${where}";
				$query = $this->db->query($mSQL);
				foreach($query->result() as $itrow){
					$codigo = trim($itrow->codigo);
					$this->datasis->sinvrecalcular('P',$codigo);
					$this->datasis->sinvredondear($codigo);
				}
				//Fin de recalcula precios y redondea

				logusu('sinv',"${obs}, P.Cambiados: ${affec}, Serial: ${mN}, Where: ${where}");
				echo "Cambio Concluido";
			}else{
				echo "Los margenes deben ir de Mayor (1) a Menor (4)";
			}
		} else {
			echo "Los Margenes deben ser mayores qie 0";
		}
	}


	// *****************************************************************
	//  Aumento de Precios al Mayor
	//
	function auprecm($porcent = 0) {
		$porcent = floatval($porcent);
		if($porcent==0) return '';
		$data    = $this->datasis->damesesion();
		$where   = $data['data1'];

		if($porcent > 0){
			$mSQL = "SET mmargen=round(round(ultimo*(100+mmargen)/100,2)*100/(100-${porcent}),2)*100/ultimo -100 ";
			$this->db->simple_query("UPDATE sinv a ".$mSQL." ".$where);
			echo " Aumento Concluido";
		}else{
			$mSQL = "SET mmargen=round( round(ultimo*(100+mmargen)/100,2)*(100+${porcent})/100,2)*100/ultimo -100 ";
			$this->db->simple_query("UPDATE sinv a ".$mSQL." ".$where);
			echo " Descuento  Concluido";
		}
		$this->datasis->sinvredondear();
		logusu('sinv','Aumento de precio '.$porcent.'% : '.$where);
	}


	// *****************************************************************
	// -- Cambio de IVA
	//
	function cambiva($iva){
		$dbiva = floatval($iva);

		if($dbiva>0 && $dbiva<100){
			$data  = $this->datasis->damesesion();
			$where = $data['data1'];
			$tasa = $this->datasis->damereg("SELECT tasa, redutasa, sobretasa FROM civa ORDER BY fecha DESC LIMIT 1");
			$mSQL = "SET
				a.precio1=ROUND(a.base1*(100+$iva)/100,2),
				a.precio2=ROUND(a.base2*(100+$iva)/100,2),
				a.precio3=ROUND(a.base3*(100+$iva)/100,2),
				a.precio4=ROUND(a.base4*(100+$iva)/100,2),
				a.iva=${dbiva}";

			$this->db->query("UPDATE sinv a ".$mSQL." ".$where);

			$this->datasis->sinvrecalcular('M');
			$this->datasis->sinvredondear();
			logusu('sinv',"Cambio de iva: ${iva}, ${where}");
			echo "Cambio Concluido (${iva})";
		}else{
			echo "Error en la tasa de iva (${iva})";
		}
	}

	// *****************************************************************
	// -- Cambio de Ubicaciones
	//
	function cambiaubica($mubica) {
		$data = $this->datasis->damesesion();
		$where = $data['data1'];
		if ( !empty($where)){
			$mSQL = "SET ubica=".$this->db->escape($mubica)." ";
			$this->db->query("UPDATE sinv a ".$mSQL." ".$where);
			echo 'Aumento Concluido';
		} else
			echo "No se filtraron los registros";
	}

	//******************************************************************
	//  Cambia el Grupo
	//
	function sinvcamgrup() {
		$productos = $this->input->post('productos');
		$mgrupo    = rawurldecode($this->input->post('grupo'));
		$dbmgrupo  = $this->db->escape($mgrupo);

		$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM grup WHERE grupo=${dbmgrupo}"));
		if($cana == 0){
			echo "Grupo no existe ${mgrupo}";
		}elseif(is_array($productos) && count($productos)>0){
			//Busca el Depto y Linea del grupo
			foreach($productos as $i => $val){
				$productos[$i] = $this->db->escape($val);
			}
			$productos = implode(',',$productos);
			$depto     = $this->datasis->dameval("SELECT depto FROM grup WHERE grupo=${dbmgrupo}");
			$linea     = $this->datasis->dameval("SELECT linea FROM grup WHERE grupo=${dbmgrupo}");
			$dbdepto   = $this->db->escape($depto);
			$dblinea   = $this->db->escape($linea);

			//echo "$mgrupo $productos";
			$mSQL = "UPDATE sinv SET grupo=${dbmgrupo}, linea=${dblinea}, depto=${dbdepto} WHERE id IN (${productos})";
			$this->db->simple_query($mSQL);
			logusu('sinv','Cambio grupo '.$mgrupo.'-->'.$productos);
			echo "Cambiado a Depto ${depto}, linea ${linea}, grupo ${mgrupo} Exitosamente";
		}
	}

	//******************************************************************
	//  Activar
	//
	function sinvactivar(){
		$productos = $this->input->post('productos');
		if(is_array($productos) && count($productos)>0){
			//Busca el Depto y Linea del grupo
			foreach($productos as $i => $val){
				$productos[$i] = $this->db->escape($val);
			}
			$productos = implode(',',$productos);
			$mSQL = "UPDATE sinv SET activo='S' WHERE id IN (${productos})";
			$this->db->simple_query($mSQL);
			logusu('sinv','Activados '.$productos);
			echo "Productos Activados Exitosamente";
		}
	}

	//******************************************************************
	//  Desactivar
	//
	function sinvdesactivar() {
		$productos = $this->input->post('productos');

		if( is_array($productos) && count($productos)>0){
			//Busca el Depto y Linea del grupo
			foreach($productos as $i => $val){
				$productos[$i] = $this->db->escape($val);
			}
			$productos = implode(',',$productos);
			$mSQL = "UPDATE sinv SET activo='N' WHERE id IN (${productos})";
			$this->db->simple_query($mSQL);
			logusu('sinv','Activados '.$productos);
			echo "Productos Desactivados Exitosamente ";
		}
	}

	//******************************************************************
	//  Recalcula segun dolares
	//
	function recaldolar($cambio = 0){
		$cambio = rawurldecode($this->input->post('cambio'));
		$lote   = $this->input->post('lote');
		$data   = $this->datasis->damesesion();

		if(isset($data['data1'])){
			$where = $data['data1'].' AND standard>0 AND standard IS NOT NULL';
		}else{
			$where = ' WHERE standard>0 AND standard IS NOT NULL';
		}
		$mSQL = "
		UPDATE sinv SET standard=ultimo
		WHERE dolar>0 AND formcal='S' AND (standard=0 OR standard IS NULL) AND ultimo>0 AND ultimo IS NOT NULL
		";
		$this->db->query($mSQL);

		$cambio = floatval($cambio);
		if($cambio>0){
			//Valida para evitar desbordamiento o perdida del precio
			$arr_val = array();
			$query   = $this->db->query('DESCRIBE sinv');
			foreach($query->result() as $itrow){
				if($itrow->Field=='standard' || $itrow->Field=='precio1' || $itrow->Field=='precio2' || $itrow->Field=='precio3' || $itrow->Field=='precio4'){
					if(preg_match('/\((?P<size>[0-9]+),?[0-9]*\)/ism',$itrow->Type,$m)>0){
						$size = intval($m['size']);
						if($size>0){
							$arr_val[$itrow->Field] = $size;
						}
					}
				}
			}
			if(count($arr_val)>0){
				$rowval = $this->datasis->damerow("SELECT MAX(precio1*dolar*${cambio}/standard) AS precio1, MAX(precio2*dolar*${cambio}/standard) AS precio2, MAX(precio3*dolar*${cambio}/standard) AS precio3, MAX(precio4*dolar*${cambio}/standard) AS precio4, MAX(dolar*${cambio}) AS standard FROM sinv ${where} AND dolar>0 AND formcal='S'");
				if(!empty($rowval)){
					foreach($arr_val as $obj=>$size){
						$cifras= 0;
						$ncant = round($rowval[$obj]*100);
						if(is_infinite($ncant)){
							echo "La tasa es muy alta y puede producir un desbordamiento (${cambio})";
							return false;
						}
						do{
							$ncant = floor($ncant/10);
							$cifras++;
						}while($ncant>0);
						if($cifras>$size){
							echo "La tasa es muy alta y puede producir un desbordamiento (${cambio})";
							return false;
						}
					}
				}else{
					echo "No se puede aplicar esa tasa (${cambio})";
					return false;
				}
			}
			//Fin de la validacion del desbordamiento

			$where .= " AND dolar>0 AND formcal='S'";

			// Respalda los precios anteriores
			$obs= "Cambio por tasa dolar: ${cambio}";
			$mN = $this->datasis->prox_sql('nsinvplog');
			$ms_codigo = $this->session->userdata('usuario');
			$dbcodigo  = $this->db->escape($ms_codigo);
			$dbobs = $this->db->escape($obs);

			$mSQL  = 'INSERT INTO sinvplog (numero,usuario,fecha,hora,codigo,precio1,precio2,precio3,precio4,observa) ';
			$mSQL .= "SELECT '${mN}', ${dbcodigo}, CURDATE(), CURTIME(), codigo, precio1, precio2, precio3, precio4, ${dbobs} AS obs ";
			$mSQL .= 'FROM sinv '.$where;
			$this->db->query($mSQL);
			// Fin del respaldo de precios anteriores

			$mSQL = "SET standard=ROUND(dolar*${cambio},2) ";
			$this->db->query("UPDATE sinv ${mSQL} ${where}");
			$affec= $this->db->affected_rows();
			//memowrite("UPDATE sinv ${mSQL} ${where}");

			//Recalcula precios y redondea
			$mSQL  = "SELECT codigo FROM sinv ${where}";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $itrow){
				$codigo  = trim($itrow->codigo);
				$this->datasis->sinvrecalcular('P',$codigo);
				$this->datasis->sinvredondear($codigo);
			}
			//Fin de recalcula precios y redondea

			logusu('sinv',"Recalculo en base al valor del dolar, Cambio: ${cambio}, P.Cambiados: ${affec}, Serial: ${mN}, ${where}");

			//Verifica que los precios esten en orden
			$mSQL  = "SELECT codigo,precio1,precio2,precio3,precio4 FROM sinv ${where}";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $itrow){
				$codigo  = trim($itrow->codigo);
				$dbcodigo= $this->db->escape($itrow->codigo);
				for($i=1;$i<5;$i++){
					$obj = "precio${i}";
					$precio = floatval($itrow->$obj);
					if($precio<=0){
						$aprecio  = $this->datasis->dameval("SELECT ${obj} FROM sinvplog WHERE numero='${mN}' AND codigo=${dbcodigo}");
						$aprecio  = floatval($aprecio);
						if($aprecio>0){
							$this->db->simple_query("UPDATE sinv SET ${obj}= ROUND(${aprecio},2), base${i} = ROUND(${aprecio}/(1+(iva/100)),2) WHERE codigo=${dbcodigo}");
							logusu('sinv',"Producto: ${codigo} reversado cambio de precio${i} por tasa de dolar a causa de inconsistencia en calculo, Precio${i}: ${aprecio}, Cambio: ${cambio}, Serial: ${mN}");
						}
					}
				}
			}
			//Fin de la verificacion

			//Actualiza los lotes
			$lote = intval($lote);
			if($lote>0 && $lote<5){
				$pprecio = 'precio'.$lote;
				$mSQL = "UPDATE lotesinv AS a JOIN (SELECT codigo, precio${lote} AS precio FROM sinv ${where} AND lote='S') AS b ON a.codigo=b.codigo SET a.precio=b.precio WHERE a.existen>0";
				$this->db->query($mSQL);
			}
			//Fin de la actualizacion de lote

			echo ' Cambio Concluido, productos actualizados: '.$affec;
		}else{
			echo ' Cambio debe ser mayor a cero ';
		}
		// Para colocar el costo en $ segun un cambio inicial
		//UPDATE sinv SET dolar = round(base1*(100-margen1)/100,2)/5700 WHERE formcal = 'S' AND base1 > 0

	}


	//*****************************
	//
	//  Cambia la Marca
	//
	function sinvcammarca() {
		$productos  = $this->input->post('productos');
		$mmarca     = rawurldecode($this->input->post('marca'));
		$dbmmarca   = $this->db->escape($mmarca);

		$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM marc WHERE TRIM(marca)=${dbmmarca}"));
		if($cana == 0 ){
			echo "Marca no existe $mmarca";
		}elseif(is_array($productos) && count($productos)>0){
			foreach($productos as $i => $val){
				$productos[$i] = $this->db->escape($val);
			}
			$productos = implode(',',$productos);
			$mSQL = "UPDATE sinv SET marca=${dbmmarca} WHERE id IN (${productos}) ";
			$this->db->simple_query($mSQL);
			logusu('sinv','Cambio marca '.$mmarca.'-->'.$productos);
			echo "Cambiadas las  marcas $mmarca Exitosamente";
		}
	}

	//*****************************
	//
	//  Existe el Codigo
	//
	function sinvcodigoexiste(){
		header('Content-Type: application/json');
		$rt=array('exist'=>'N','descrip'=>'','puede'=>'S','error'=>'');

		$codigo   = rawurldecode($this->input->post('codigo'));
		$dbcodigo = $this->db->escape($codigo);

		$vcodigo   = rawurldecode($this->input->post('vcodigo'));
		$dbvcodigo = $this->db->escape($vcodigo);

		$existe = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinv WHERE codigo=${dbcodigo}"));
		if($existe > 0){
			$rt['exist']='S';

			$rowval = $this->datasis->damerow("SELECT descrip, tipo FROM sinv WHERE codigo=${dbcodigo}");
			$rt['descrip']= utf8_encode($rowval['descrip']);
			$tipo  = trim($rowval['tipo']);
			$vtipo = trim($this->datasis->dameval("SELECT tipo FROM sinv WHERE codigo=${dbvcodigo}"));
			if($tipo!=$vtipo){
				$rt['puede']='N';
				$rt['error']="No puede fusiona estos productos por que tienen diferentes tipos (${tipo} y ${vtipo})";
			}else{
				$rt['puede']='S';
				$rt['error']='';
			}
		}else{
			$rt['exist']  = 'N';
			$rt['puede']  = 'S';
			$rt['error']  = '';
			$rt['descrip']= '';
		}

		echo json_encode($rt);
	}

	//*****************************
	//
	// Cambia el codigo
	function sinvcodigo(){
		$mmcodigo = trim(rawurldecode($this->input->post('codigo')));
		$mmviejo  = trim(rawurldecode($this->input->post('viejo')));
		$mdeja    = rawurldecode($this->input->post('deja'));

		$mviejo   = $this->db->escape($mmviejo);
		$mcodigo  = $this->db->escape($mmcodigo);

		$rowval   = $this->datasis->damerow('SELECT id, pond, ultimo, COALESCE(SUM(existen),0) AS existen,descrip,tipo FROM sinv WHERE codigo='.$mviejo);
		if(empty($rowval)){ return false; }
		$mviejoid = intval($rowval['id']);
		$vpond    = floatval($rowval['pond']);
		$vultimo  = floatval($rowval['ultimo']);
		$vexisten = floatval($rowval['existen']);
		$descrip  = trim($rowval['descrip']);
		$vtipo    = trim($rowval['tipo']);

		$rowval   = $this->datasis->damerow("SELECT descrip, id, tipo FROM sinv WHERE codigo=${mcodigo}");
		if(empty($rowval)){
			$mexiste  = 'N';
			$mcodigoid= $mviejoid;
		}else{
			$mexiste  = 'S';
			$mcodigoid= intval($rowval['id']);
			$descrip  = trim($rowval['descrip']);
			$ntipo    = trim($rowval['tipo']);

			//No permite fusionar diferentes tipos
			if($vtipo!=$ntipo){ return false; }
		}
		$dbdescrip= $this->db->escape($descrip);

		if($mexiste == 'S'){
			// Elimina anterior
			$mSQL = "UPDATE sinv SET existen=0 WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
			if($mdeja == 0){
				$mSQL = "DELETE FROM sinv WHERE codigo=${mviejo}";
				$this->db->query($mSQL);
			}
		}else{
			$mSQL = "UPDATE sinv SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if($mexiste=='S'){
			$mSQL  = "SELECT * FROM itsinv WHERE codigo=${mviejo}";
			$query = $this->db->query($mSQL);
			$mexisten = 0;
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$dbalma = $this->db->escape($row->alma);
					$existen= floatval($row->existen);
					$mSQL = "INSERT IGNORE INTO itsinv SET codigo=${mcodigo}, alma=${dbalma}, existen=0";
					$this->db->query($mSQL);
					$mSQL = "UPDATE itsinv SET existen=existen+${existen} WHERE codigo=${mcodigo} AND alma=${dbalma}";
					$this->db->query($mSQL);
					$mexisten += $existen;
				}
			}

			//Actualiza sinv
			$mSQL = "UPDATE sinv SET
				pond   = (pond*existen   +${mexisten}*${vpond}  )/(existen +${mexisten}),
				ultimo = (ultimo*existen +${mexisten}*${vultimo})/(existen +${mexisten})
			WHERE codigo=${mcodigo}";
			$this->db->query($mSQL);

			$mSQL = "UPDATE sinv SET existen=existen+${mexisten} WHERE codigo=${mcodigo}";
			$this->db->query($mSQL);

			// Borra los items
			$mSQL = "DELETE FROM itsinv WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}else{
			$mSQL = "UPDATE itsinv SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		$tables = $this->db->list_tables();
		if(in_array('itstra',$tables)){
			if($mexiste=='S'){
				$sqls = array();
				$mSQL = "SELECT
					a.numero,
					SUM(a.cantidad) AS cantidad,
					MAX(a.precio1)  AS precio1,
					MAX(a.precio2)  AS precio2,
					MAX(a.precio3)  AS precio3,
					MAX(a.precio4)  AS precio4,
					MAX(a.iva)      AS iva,
					SUM(COALESCE(a.anteri,0)) AS anteri,
					SUM(COALESCE(a.costo,0))  AS costo
				FROM itstra AS a
				WHERE a.codigo IN (${mcodigo},${mviejo})
				GROUP BY a.numero";
				$query = $this->db->query($mSQL);
				if($query->num_rows()>0){
					$data=array();
					foreach($query->result() as $row){
						$data['cantidad'] = $row->cantidad;
						$data['precio1']  = $row->precio1;
						$data['precio2']  = $row->precio2;
						$data['precio3']  = $row->precio3;
						$data['precio4']  = $row->precio4;
						$data['iva']      = $row->iva;
						$data['anteri']   = $row->anteri;
						$data['costo']    = $row->costo;
						$data['codigo']   = $mmcodigo;
						$data['descrip']  = $descrip;
						$data['numero']   = $row->numero;

						$sqls[] = $this->db->insert_string('itstra', $data);
					}

					$mSQL = "DELETE FROM itstra WHERE codigo IN (${mcodigo},${mviejo})";
					$this->db->query($mSQL);

					foreach($sqls as $mSQL){
						$this->db->query($mSQL);
					}
				}
			}else{
				$mSQL = "UPDATE itstra SET codigo=${mcodigo} WHERE codigo=${mviejo}";
				$this->db->query($mSQL);
			}
		}

		if(in_array('sclicont',$tables)){
			$mSQL = "UPDATE sclicont SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('itscst',$tables)){
			$mSQL = "UPDATE itscst SET codigo=${mcodigo} WHERE codigo=".$mviejo;
			$this->db->query($mSQL);
		}

		if(in_array('sitems',$tables)){
			$mSQL = "UPDATE sitems SET codigoa=${mcodigo}, desca=${dbdescrip}  WHERE codigoa=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('itsnot',$tables)){
			$mSQL = "UPDATE itsnot SET codigo=${mcodigo}, descrip=${dbdescrip} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('itsnte',$tables)){
			$mSQL = "UPDATE itsnte SET codigo=${mcodigo}, desca=${dbdescrip}  WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('itspre',$tables)){
			$mSQL = "UPDATE itspre SET codigo=${mcodigo}, desca=${dbdescrip}  WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('itssal',$tables)){
			$mSQL = "UPDATE itssal SET codigo=${mcodigo}, descrip=${dbdescrip}  WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('itconv',$tables)){
			if($mexiste=='S'){
				$sqls = array();
				$mSQL = "SELECT
					numero,
					SUM(entrada-salida) AS cana,
					SUM(IF(entrada>0,1,-1)*costo) AS costo, transac,
					estampa, hora, usuario
				FROM itconv
				WHERE codigo IN (${mcodigo},${mviejo})
				GROUP BY numero";
				$query = $this->db->query($mSQL);
				if($query->num_rows()>0){
					$data=array();
					foreach($query->result() as $row){
						$cana = floatval($row->cana);

						$data['numero']   = $row->numero;
						if($cana>0){
							$data['entrada']= $cana;
							$data['salida'] = 0;
						}else{
							$data['entrada']= 0;
							$data['salida'] = abs($cana);
						}
						$data['transac']  = $row->transac;
						$data['usuario']  = $row->usuario;
						$data['estampa']  = $row->estampa;
						$data['hora']     = $row->hora;
						$data['costo']    = $row->costo;
						$data['codigo']   = $mmcodigo;
						$data['descrip']  = $descrip;

						$sqls[] = $this->db->insert_string('itconv', $data);
					}

					$mSQL = "DELETE FROM itconv WHERE codigo IN (${mcodigo},${mviejo})";
					$this->db->query($mSQL);

					foreach($sqls as $mSQL){
						$this->db->query($mSQL);
					}
				}
			}else{
				$mSQL = "UPDATE itconv SET codigo=${mcodigo} WHERE codigo=${mviejo}";
				$this->db->query($mSQL);
			}
		}

		if(in_array('seri',$tables)){
			$mSQL = "UPDATE seri SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('itpfac',$tables)){
			$mSQL = "UPDATE itpfac SET codigoa=${mcodigo}, desca=${dbdescrip}  WHERE codigoa=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('itordc',$tables)){
			$mSQL = "UPDATE itordc SET codigo=${mcodigo}, descrip=${dbdescrip} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('invresu',$tables)){
			$mSQL = "UPDATE IGNORE invresu SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('barraspos',$tables)){
			$mSQL = "UPDATE IGNORE barraspos SET codigo=".$mcodigo." WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('sinvpa',$tables)){
			$mSQL = "UPDATE IGNORE sinvpa SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);

			$mSQL = "DELETE FROM sinvpa WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('sinvfot',$tables)){
			$mSQL = "UPDATE IGNORE sinvfot SET codigo=${mcodigo}, sinv_id=${mcodigoid} WHERE codigo={$mviejo}";
			$this->db->query($mSQL);

			$mSQL = "DELETE FROM sinvfot WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('sinvpromo',$tables)){
			$mSQL = "UPDATE IGNORE sinvpromo SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('sinvprov',$tables)){
			$mSQL = "UPDATE IGNORE sinvprov SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);

			$mSQL = "DELETE FROM sinvprov WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('costos',$tables)){
			$mSQL = "UPDATE IGNORE costos SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('sinvpitem',$tables)){
			$mSQL = "UPDATE IGNORE sinvpitem SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);

			$mSQL = "UPDATE IGNORE sinvpitem SET producto=${mcodigo} WHERE producto=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('lotesinv',$tables)){
			$mSQL = "UPDATE IGNORE lotesinv SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}
		if(in_array('lotesmov',$tables)){
			$mSQL = "UPDATE IGNORE lotesmov SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('sinvplabor',$tables)){
			$mSQL = "UPDATE IGNORE sinvplabor SET producto=${mcodigo} WHERE producto=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('sinvcombo',$tables)){
			$mSQL = "UPDATE IGNORE sinvcombo SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);

			$mSQL = "UPDATE IGNORE sinvcombo SET combo=${mcodigo} WHERE combo=${mviejo}";
			$this->db->query($mSQL);
		}

		if(in_array('depomovit',$tables)){
			$mSQL = "UPDATE IGNORE depomovit SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);

			$mSQL = "SELECT ubica,lote,vence,cana,id FROM deposinv WHERE codigo=${mviejo}";
			$query = $this->db->query($mSQL);
			if($query->num_rows()>0){
				$data=array();
				foreach($query->result() as $row){
					$cana = floatval($row->cana);
					$itid = intval($row->id);
					$data = array('codigo' => $mmcodigo, 'vence' => $row->vence, 'lote' => $row->lote, 'cana' => $cana, 'ubica' => $row->ubica);
					$sql  = $this->db->insert_string('deposinv', $data);
					$sql .= " ON DUPLICATE KEY UPDATE cana=cana+(${cana})";
					$this->db->query($sql);
					$this->db->query("DELETE FROM deposinv WHERE id=${itid}");
				}
			}
		}

		$mSQL = "UPDATE sinv SET enlace=${mcodigo} WHERE enlace=${mviejo}";
		$this->db->query($mSQL);

		// Inventario invfel
		if(in_array('invfelr',$tables)){
			$mubica = 99;
			$mSQL = "UPDATE IGNORE invfelr SET codigo=${mcodigo} WHERE codigo=${mviejo}";
			$this->db->query($mSQL);
			$m = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM invfelr WHERE codigo=${mviejo}");
			$m = intval($m);
			while($m>0){
				$mSQL = "UPDATE IGNORE invfelr SET codigo=${mcodigo}, ubica=${mubica} WHERE codigo=${mviejo}";
				$this->db->query($mSQL);
				$m    = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM invfelr WHERE codigo=${mviejo}"));
				$mubica = $mubica -1;
			}
		}

		if(in_array('itscon',$tables)){
			$mSQL = "UPDATE itscon SET codigo=${mcodigo} WHERE codigo=".$mviejo;
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('sinvfusion')){
				$mSQL  = "CREATE TABLE `sinvfusion` (
						`id` INT(10) NOT NULL AUTO_INCREMENT,
						`anterior` VARCHAR(15) NOT NULL,
						`nuevo` VARCHAR(15) NOT NULL,
						`usuario` VARCHAR(15) NOT NULL,
						`fecha` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
						`fusion` CHAR(1) NOT NULL DEFAULT 'I',
						`ccosto` CHAR(1) NOT NULL DEFAULT 'S',
						PRIMARY KEY (`id`)
				)
				COLLATE='latin1_swedish_ci'
				ENGINE=MyISAM;";
				$this->db->simple_query($mSQL);
		}

		$campos = $this->db->list_fields('sinvfusion');
		if(!in_array('fusion',$campos)){
				$mSQL = "ALTER TABLE `sinvfusion` ADD COLUMN `fusion` CHAR(1) NOT NULL DEFAULT 'I' AFTER `fecha`";
				$this->db->simple_query($mSQL);
		}
		if(!in_array('ccosto',$campos)){
				$mSQL = "ALTER TABLE `sinvfusion` ADD COLUMN `ccosto` CHAR(1) NOT NULL DEFAULT 'S' AFTER `fusion`";
				$this->db->simple_query($mSQL);
		}

		$this->datasis->sinvrecalcular('P',$mcodigo);
		$dbusr = $this->db->escape($this->session->userdata('usuario'));

		$mSQL = "INSERT INTO sinvfusion SET anterior=${mviejo}, nuevo=${mcodigo}, usuario=${dbusr}";
		$this->db->simple_query($mSQL);

		logusu('sinv',"Cambio codigo ${mmviejo}-->${mmcodigo}");
	}

	//******************************************************************
	// Busca Principio Activo
	function autopactivo() {
		$q   = $this->input->post('tecla');
		$data = '[{ }]';
		if($q!==false){
			$mid = $this->db->escape('%'.$q.'%');
			$mSQL = "SELECT * FROM pactivo
			WHERE nombre LIKE ${mid} ORDER BY nombre LIMIT 30";

			$query = $this->db->query($mSQL);
			$retArray = array();
			$retorno = array();
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['nombre'];
					$retArray['label']   = utf8_encode(trim($row['nombre']));
					$retArray['pactivo'] = utf8_encode(trim($row['nombre']));
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;

	}

	//******************************************************************
	// Codigos de barra suplementarios
	function sinvbarras() {
		$mid      = $this->input->post('id');
		$mbarras  = trim(rawurldecode($this->input->post('codigo')));
		$mcodigo  = trim($this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$mid"));
		$htmlcod  = addslashes($mcodigo);

		//Busca si ya esta
		$check = $this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo='$mbarras' OR barras='$mbarras' OR alterno='$mbarras' ");

		if ($check > 0 && !empty($barras) ) {
			echo "Codigo ya existen en Inventario";
		} else {
			$check = $this->datasis->dameval("SELECT COUNT(*) FROM barraspos WHERE suplemen='$mbarras' ");
			if ($check > 0 ) {
				echo "Codigo ya existen en codigos suplementarios";
			} else {
				$mSQL = "INSERT INTO barraspos SET codigo='$htmlcod', suplemen='$mbarras'";
				$this->db->simple_query($mSQL);
				logusu("SINV","Codigo de Barras Agregado".$mcodigo."-->".$mbarras);
				echo "Registro de Codigo Exitoso";
			}
		}
	}

	//******************************************************************
	// Codigos de barra
	function barrarepe() {
		$mcodigo = $this->input->post('codigo');
		$mbarras = $this->input->post('barra');

		if ( empty($mbarras) ) {
			echo '';
		} else {
			//Busca si ya esta
			$check = $this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE (codigo='${mbarras}' OR barras='${mbarras}' OR alterno='${mbarras}') AND codigo <> '${mcodigo}' ");
			if ($check > 0 ) {
				echo "Codigo de barras ya existen";
			} else echo '';
		}
	}

	// Borra Codigo de barras suplementarios
	function sinvborrasuple() {
		$codigo   = $this->input->post('codigo');
		$dbcodigo = $this->db->escape($codigo);
		$mSQL = "DELETE FROM barraspos WHERE suplemen=${dbcodigo}";
		$this->db->simple_query($mSQL);
		logusu('sinv',"Eliminado Codigo Suplementario ".$codigo);
		echo 'Codigo Eliminado';
	}

	// Borra Codigo de proveedores
	function sinvborraprv() {
		$codigo   = $this->input->post('codigo');
		$proveed  = $this->input->post('proveed');
		$dbcodigo = $this->db->escape($codigo );
        $dbproveed= $this->db->escape($proveed);

		$mSQL = "DELETE FROM sinvprov WHERE codigop=${dbcodigo} AND proveed=${dbproveed}";
		$this->db->simple_query($mSQL);
		logusu("sinv","Eliminado Codigo de proveedor ${codigo} => ${proveed}");
		echo 'Codigo Eliminado';
	}

	// Busca Proveedor por autocomplete
	function sinvproveed(){
		$mid   = $this->input->post('tecla');
		if (empty($mid)) $mid='AN';
		$mSQL  = "SELECT CONCAT(TRIM(nombre),' (',RPAD(proveed,5,' '),')') nombre, proveed codigo FROM sprv WHERE nombre LIKE '%".$mid."%' ORDER BY nombre LIMIT 10";
		$data = "[]";
		$query = $this->db->query($mSQL);
		$retArray = array();
		$retorno = array();
		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['label'] = $row['nombre'];
				$retArray['codigo'] = $row['codigo'];
				array_push($retorno, $retArray);
			}
			$data = json_encode($retorno);
		} else {
			$ret = '{data : []}';
		}
		echo $data;
	}

	// Busca Cliente por autocomplete
	function sinvcliente(){
		$mid   = $this->input->post('tecla');
		if (empty($mid)) $mid='AN';
		$mSQL  = "SELECT CONCAT(TRIM(nombre),' (',RPAD(cliente,5,' '),')') nombre, cliente codigo FROM scli WHERE nombre LIKE '%".$mid."%' ORDER BY nombre LIMIT 10";
		$data = "[]";
		$query = $this->db->query($mSQL);
		$retArray = array();
		$retorno = array();
		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['label'] = $row['nombre'];
				$retArray['codigo'] = $row['codigo'];
				array_push($retorno, $retArray);
			}
			$data = json_encode($retorno);
		} else {
			$ret = '{data : []}';
		}
		echo $data;
	}

	// Agrega el codigo del producto segun el Proveedor
	function sinvsprv(){
		$codigo  = $this->uri->segment($this->uri->total_segments());
		$cod_prv = $this->uri->segment($this->uri->total_segments()-1);
		$id      = $this->uri->segment($this->uri->total_segments()-2);

		$dbcodigo  = $this->db->escape($codigo );
		$dbcod_prv = $this->db->escape($cod_prv);
		$dbid      = $this->db->escape($id     );

		$mSQL = "REPLACE INTO sinvprov SELECT ${dbcod_prv} AS proveed, ${dbcodigo} AS codigop, codigo FROM sinv WHERE id=${dbid}";
		$this->db->simple_query($mSQL);
		echo " codigo=${codigo} guardado al prv ${cod_prv} " ;
	}

	//******************************************************************
	// Promociones
	//
	function sinvpromo() {
		$mid     = intval($this->input->post('id'));
		$margen  = $this->input->post('margen');
		$mcodigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=${mid}");
		$htmlcod = addslashes($mcodigo);

		//Busca si ya esta
		$check = $this->datasis->dameval("SELECT count(*) FROM sinvpromo WHERE codigo='".$htmlcod."'");

		if ($check == 0 ) {
			$this->db->simple_query("INSERT INTO sinvpromo SET codigo='"+$htmlcod+"'");
		}

		if ( $margen == 0 ) {
			$mSQL = "DELETE FROM sinvpromo WHERE WHERE codigo='$htmlcod' ";
		} else {
			$mSQL = "UPDATE sinvpromo SET margen=$margen WHERE codigo='$htmlcod' ";
		}
		$this->db->simple_query($mSQL);
		logusu('sinv',"Promocion ".$htmlcod."-->".$margen);
		echo "Cambio Exitoso";
	}

	//******************************************************************
	// Promociones a clientes
	function sinvdescu() {
		$tipo     = $this->uri->segment($this->uri->total_segments());
		$porcent  = $this->uri->segment($this->uri->total_segments()-1);
		$cod_cli  = $this->uri->segment($this->uri->total_segments()-2);
		$id       = $this->uri->segment($this->uri->total_segments()-3);

		$codigo   = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$id");
		$htmlcod = addslashes($codigo);

		//Busca si ya esta
		$check = $this->datasis->dameval("SELECT count(*) FROM sinvpromo a JOIN sinv b ON a.codigo=b.codigo WHERE b.id=$id AND cliente='".$cod_cli."'");

		if ($check == 0 ) {
			$this->db->simple_query("INSERT INTO sinvpromo SET codigo='".$htmlcod."', cliente='$cod_cli'");
		}

		if ( $porcent == 0 ) {
			$mSQL = "DELETE FROM sinvpromo WHERE codigo='$htmlcod' AND cliente='$cod_cli'";
		} else {
			$mSQL = "UPDATE sinvpromo SET margen=$porcent, tipo='$tipo' WHERE codigo='$htmlcod' AND cliente='$cod_cli'";
		}
		$this->db->simple_query($mSQL);
		logusu("sinv","Promocion cliente $cod_cli codigo ".$htmlcod."-->".$porcent);

		echo "Descuento Guardado ";
	}

	//******************************************************************
	// Codigos de barra suplementarios
	function replicacon( $id = 0 ) {
		$mid = intval($id);

		//Busca si ya esta
		$conjunto = $this->datasis->dameval("SELECT TRIM(conjunto) con FROM sinv WHERE id='$id' ");
		if ( !empty($conjunto) ) {
			$mSQL = "UPDATE sinv a
				JOIN sinv b ON a.conjunto = b.conjunto AND a.id = ${mid}
				SET
					b.pond     = a.pond,
					b.ultimo   = a.ultimo,
					b.standard = a.standard,
					b.dolar    = a.dolar,
					b.precio1  = a.precio1,
					b.precio2  = a.precio2,
					b.precio3  = a.precio3,
					b.precio4  = a.precio4,
					b.base1    = a.base1,
					b.base2    = a.base2,
					b.base3    = a.base3,
					b.base4    = a.base4,
					b.margen1  = a.margen1,
					b.margen2  = a.margen2,
					b.margen3  = a.margen3,
					b.margen4  = a.margen4
				WHERE b.id <> ${mid} ";
			$this->db->query($mSQL);
			logusu("SINV","Cambiados los precios al conjunto ".$conjunto." ");
			echo "Precios cambiados";
		}
	}


	function cprecios(){
		$this->rapyd->uri->keep_persistence();

		$cpre=$this->input->post('pros');
		if($cpre!==false){
			$msj=$this->_cprecios();
		}else{
			$msj='';
		}

		$this->rapyd->load('datafilter2','datagrid');
		$mSPRV=array(
				'tabla'   =>'sprv',
				'columnas'=>array(
				'proveed' =>'C&oacute;digo',
				'nombre'=>'Nombre',
				'contacto'=>'Contacto'),
				'filtro'  =>array('proveed'=>'C&oacute;digo','nombre'=>'Nombre'),
				'retornar'=>array('proveed'=>'proveed'),
				'titulo'  =>'Buscar Proveedor');

		$bSPRV=$this->datasis->modbus($mSPRV);

		$link2=site_url('inventario/common/get_linea');
		$link3=site_url('inventario/common/get_grupo');

		$script='
		$(document).ready(function(){
			$(".inputnum").numeric(".");
			$("#depto").change(function(){
				depto();
				$.post("'.$link2.'",{ depto:$(this).val() },function(data){$("#linea").html(data);})
				$.post("'.$link3.'",{ linea:"" },function(data){$("#grupo").html(data);})
			});
			$("#linea").change(function(){
				linea();
				$.post("'.$link3.'",{ linea:$(this).val() },function(data){$("#grupo").html(data);})
			});
			$("#grupo").change(function(){
				grupo();
			});
			$("#sinvprecioc").submit(function() {
				return confirm("Se van a actualizar todos los precios en pantalla \nEstas seguro de que quieres seguir??");
			});
			depto();
			linea();
			grupo();
		});

		function depto(){
			if($("#depto").val()!=""){
				$("#nom_depto").attr("disabled","disabled");
			}
			else{
				$("#nom_depto").attr("disabled","");
			}
		}

		function linea(){
			if($("#linea").val()!=""){
				$("#nom_linea").attr("disabled","disabled");
			}
			else{
				$("#nom_linea").attr("disabled","");
			}
		}

		function grupo(){
			if($("#grupo").val()!=""){
				$("#nom_grupo").attr("disabled","disabled");
			}
			else{
				$("#nom_grupo").attr("disabled","");
			}
		}';

		$filter = new DataFilter2('Filtro por Producto');

		$select=array(
			'IF(formcal=\'U\',ultimo,IF(formcal=\'P\',pond,IF(formcal=\'S\',standard,GREATEST(ultimo,pond)))) AS costo',
			'a.existen','a.marca','a.tipo','a.id',
			'TRIM(codigo) AS codigo',
			'a.descrip','precio1','precio2','precio3','precio4','b.nom_grup','b.grupo',
			'c.descrip AS nom_linea','c.linea','d.descrip AS nom_depto','d.depto AS depto',
			'a.base1','a.base2','a.base3','a.base4'
		);

		$filter->db->select($select);
		$filter->db->from('sinv AS a');
		$filter->db->join('grup AS b','a.grupo=b.grupo');
		$filter->db->join('line AS c','b.linea=c.linea');
		$filter->db->join('dpto AS d','c.depto=d.depto');
		$filter->db->where('a.activo','S');
		$filter->script($script);

		$filter->codigo = new inputField("C&oacute;digo", "codigo");
		$filter->codigo-> size=15;
		$filter->codigo->group = "Uno";

		$filter->descrip = new inputField("Descripci&oacute;n", "descrip");
		$filter->descrip->db_name='CONCAT_WS(" ",a.descrip,a.descrip2)';
		$filter->descrip-> size=30;
		$filter->descrip->group = "Uno";

		$filter->tipo = new dropdownField("Tipo", "tipo");
		$filter->tipo->db_name=("a.tipo");
		$filter->tipo->option('',"Todos");
		$filter->tipo->option("Articulo","Art&iacute;culo");
		$filter->tipo->option("Servicio","Servicio");
		$filter->tipo->option("Descartar","Descartar");
		$filter->tipo->option("Consumo","Consumo");
		$filter->tipo->option("Fraccion","Fracci&oacute;n");
		$filter->tipo->style='width:120px;';
		$filter->tipo->group = "Uno";

		$filter->clave = new inputField("Clave", "clave");
		$filter->clave -> size=15;
		$filter->clave->group = "Uno";

		$filter->proveed = new inputField("Proveedor", "proveed");
		$filter->proveed->append($bSPRV);
		$filter->proveed->db_name='CONCAT_WS("-",`a`.`prov1`, `a`.`prov2`, `a`.`prov3`)';
		$filter->proveed -> size=10;
		$filter->proveed->group = "Dos";

		$filter->depto2 = new inputField("Departamento", "nom_depto");
		$filter->depto2->db_name="d.descrip";
		$filter->depto2 -> size=5;
		$filter->depto2->group = "Dos";

		$filter->depto = new dropdownField("Departamento","depto");
		$filter->depto->db_name="d.depto";
		$filter->depto->option("","Seleccione un Departamento");
		$filter->depto->options("SELECT depto, CONCAT(depto,'-',descrip) descrip FROM dpto WHERE tipo='I' ORDER BY depto");
		$filter->depto->in="depto2";
		$filter->depto->group = "Dos";
		$filter->depto->style='width:190px;';

		$filter->linea = new inputField('Linea', 'nom_linea');
		$filter->linea->db_name='c.descrip';
		$filter->linea -> size=5;
		$filter->linea->group = 'Dos';

		$filter->linea2 = new dropdownField('L&iacute;nea','linea');
		$filter->linea2->db_name='c.linea';
		$filter->linea2->option('',"Seleccione un Departamento primero");
		$filter->linea2->in='linea';
		$filter->linea2->group = 'Dos';
		$filter->linea2->style='width:190px;';

		$depto=$filter->getval('depto');
		if($depto!==false){
			$filter->linea2->options("SELECT linea, CONCAT(linea,'-',descrip) descrip FROM line WHERE depto='$depto' ORDER BY descrip");
		}else{
			$filter->linea2->option("","Seleccione un Departamento primero");
		}

		$filter->grupo2 = new inputField('Grupo', 'nom_grupo');
		$filter->grupo2->db_name='b.nom_grup';
		$filter->grupo2 -> size=5;
		$filter->grupo2->group = 'Dos';

		$filter->grupo = new dropdownField('Grupo', 'grupo');
		$filter->grupo->db_name='b.grupo';
		$filter->grupo->option('','Seleccione una L&iacute;nea primero');
		$filter->grupo->in='grupo2';
		$filter->grupo->group = 'Dos';
		$filter->grupo->style='width:190px;';

		$linea=$filter->getval('linea2');
		if($linea!==false){
			$filter->grupo->options("SELECT grupo, CONCAT(grupo,'-',nom_grup) nom_grup FROM grup WHERE linea='$linea' ORDER BY nom_grup");
		}else{
			$filter->grupo->option("","Seleccione un Departamento primero");
		}

		$filter->marca = new dropdownField("Marca", "marca");
		$filter->marca->option('','Todas');
		$filter->marca->options("SELECT TRIM(marca) AS clave, TRIM(marca) AS valor FROM marc ORDER BY marca");
		$filter->marca->style='width:220px;';
		$filter->marca->group = "Dos";

		$filter->buttons('reset','search');
		$filter->build('dataformfiltro');

		$ggrid='';
		if($filter->is_valid()){
			$attr=array('id'=>'sinvprecioc');
			$ggrid =form_open(uri_string(),$attr);
			foreach ($filter->_fields as $field_name => $field_copy){
				$ggrid.= form_hidden($field_copy->id, $field_copy->value);
			}

			$grid = new DataGrid('Art&iacute;culos de Inventario');
			$grid->order_by('codigo','asc');
			$grid->per_page = 15;
			$link  = anchor('inventario/sinv/dataedit/show/<#id#>','<#codigo#>');
			$uri_2 = anchor('inventario/sinv/dataedit/create/<#id#>','Duplicar');

			$grid->column_orderby('C&oacute;digo','codigo','codigo');
			$grid->column_orderby('Descripci&oacute;n','descrip','descrip');
			$grid->column_orderby('Marca','marca','marca');
			for($i=1;$i<5;$i++){
				$obj='precio'.$i;
				$$obj = new inputField($obj, $obj);
				$$obj->grid_name=$obj.'[<#id#>]';
				$$obj->status   ='modify';
				$$obj->size     =8;
				$$obj->css_class='inputnum';
				$$obj->autocomplete=false;

				$grid->column("Precio $i",$$obj,'align=right');
			};
			$grid->column('Costo'     ,'<nformat><#costo#></nformat>'  ,'align=right');
			$grid->column('Existencia','<nformat><#existen#></nformat>','align=right');

			$grid->submit('pros', 'Cambiar','BR');
			$grid->build();
			$ggrid.=$grid->output;
			$ggrid.=form_close();
		}

		$data['content'] = '<div class="alert">'.$msj.'</div>';
		$data['content'].= $ggrid;
		$data['filtro']  = $filter->output;
		$data['title']   = heading('Cambio de precios');
		$data['head']    = $this->rapyd->get_head().script('jquery.pack.js');
		$data['head']   .= script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js');
		$this->load->view('view_ventanas', $data);
	}

	//Segun coicoi cambia los precios
	function _cprecios(){
		$precio1=$this->input->post('precio1');
		$precio2=$this->input->post('precio2');
		$precio3=$this->input->post('precio3');
		$precio4=$this->input->post('precio4');

		$msj=''; $error=0;
		foreach($precio1 as $id => $p1){
			$dbid=$this->db->escape($id);
			$p2=floatval($precio2[$id]);
			$p3=floatval($precio3[$id]);
			$p4=floatval($precio4[$id]);
			$dbcosto=$this->datasis->dameval("SELECT IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(ultimo,pond)))) AS costo FROM sinv WHERE id=${dbid}");

			if($p1>=$p2 && $p2>=$p3 && $p4>=$p4 && $p1*$p2*$p3*$p4>0 && $p1>=$dbcosto && $p2>=$dbcosto && $p3>=$dbcosto && $p4>=$dbcosto){
				$sql=array();
				for($i=1;$i<5;$i++){
					$pprecio='p'.$i;
					$precio=round($$pprecio,2);
					$base  = "${precio}*100/(100+iva)";
					$costo = "IF(formcal='U',ultimo,IF(formcal='P',pond,IF(formcal='S',standard,GREATEST(ultimo,pond))))";

					$sql[]="precio${i}=${precio}";
					$sql[]="base${i}  =ROUND(${base},2)";
					$sql[]="margen${i}=ROUND(100-((${costo})*100/(${base})),2)";

				}
				$campos=implode(',',$sql);

				$mSQL="UPDATE `sinv` SET ${campos} WHERE id=${dbid}";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sinv'); $error++; }

				$cod=$this->datasis->dameval('SELECT codigo FROM sinv WHERE id='.$dbid);
				logusu('sinv',"Cambio de precios a $cod $p1; $p2; $p3; $p4");
			}else{
				$codigo=$this->datasis->dameval("SELECT codigo FROM sinv WHERE id=${dbid}");
				$msj.='En el art&iacute;culo '.TRIM($codigo).' no se actualizo porque los precios deben tener valores mayores que el costo y en forma decrecientes (Precio 1 >= Precio 2 >= Precio 3 >= Precio 4).'.br();
			}

		}
		if($error>0) $msj.='Hubo alg&uacute;n error, se gener&oacute; un centinela';
		return $msj;
	}

	// Sugiere proximo codigo de inventario
	function sug($tabla=''){
		if($tabla=='dpto'){
			$valor=$this->datasis->dameval("SELECT LPAD(hexa,2,0) FROM serie LEFT JOIN dpto ON LPAD(depto,2,0)=LPAD(hexa,2,0) WHERE valor<255 AND depto IS NULL LIMIT 1");
		}elseif($tabla=='line'){
				$valor=$this->datasis->dameval("SELECT LPAD(hexa,2,0) FROM serie LEFT JOIN line ON LPAD(linea,2,0)=LPAD(hexa,2,0) WHERE valor<255 AND linea IS NULL LIMIT 1");
		}elseif($tabla=='grup'){
				$valor=$this->datasis->dameval("SELECT LPAD(hexa,4,0) FROM serie LEFT JOIN grup ON LPAD(grupo,4,0)=LPAD(hexa,4,0) WHERE valor<65535 AND grupo IS NULL LIMIT 1");
		}
		return $valor;
	}

	// Busca el Ultimo codigo
	function ultimo(){
		$ultimo=$this->datasis->dameval("SELECT codigo FROM sinv ORDER BY codigo DESC LIMIT 1");
		echo $ultimo;
	}

	function sugerir(){
		$long = 6;
		$ultimo=$this->datasis->dameval("SELECT LPAD(hexa,${long},0) FROM serie LEFT JOIN sinv ON LPAD(codigo,${long},0)=LPAD(hexa,${long},0) WHERE valor<65535 AND codigo IS NULL LIMIT 1");
		echo $ultimo;
	}

	function chexiste($codigo){
		$dbcodigo=$this->db->escape($codigo);
		$check=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinv WHERE codigo=${dbcodigo}"));
		if($check > 0){
			$descrip=$this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo=${dbcodigo}");
			$this->validation->set_message('chexiste',"El codigo ${codigo} ya existe para el producto ${descrip}");
			return false;
		}else{
		 return true;
		}
	}

	function chlinfe($val){
		$lindia=intval($this->input->post('lindia'));

		if($val=='S' && $lindia<=0){
			$this->validation->set_message('chlinfe',"Si activa la limitaci&oacute;n de ventas seguidas debe colocar la cantidad de d&iacute;as");
			return false;
		}
		return true;
	}

	function chobligafraccion($enlace){
		$tipo=$this->input->post('tipo');

		if($tipo[0]=='F' && empty($enlace)){
			$this->validation->set_message('chobligafraccion',"Cuando en producto es fraccion es obligatorio el campo %s");
			return false;
		}

		if($tipo[0]=='F' && !is_numeric($enlace)){
			$this->validation->set_message('chobligafraccion','El campo %s debe ser num&eacute;rico');
			return false;
		}

		return true;
	}

	function chenlace($enlace){

		$tipo=$this->input->post('tipo');
		if($tipo[0]=='F'){
			if(empty($enlace)){
				$this->validation->set_message('chenlace','El campo %s es requerido cuando el producto es Fraccion');
				return false;
			}else{
				$dbcodigo=$this->db->escape($enlace);
				$tipo = $this->datasis->dameval('SELECT tipo FROM sinv WHERE codigo='.$dbcodigo);

				if(empty($tipo)){
					$this->validation->set_message('chenlace','El producto en el campo %s no existe');
					return false;
				}

				if($tipo[0]!='A'){
					$this->validation->set_message('chenlace','El producto en el campo %s debe ser tipo Articulo');
					return false;
				}
			}
		}
		return true;
	}

	// Si existe el codigo Alterno
	function chalterno($alterno){
		$alterno = trim($alterno);
		if (empty($alterno)){
			return true;
		}else{
			if(!$this->validation->_dataobject->is_unique($this->validation->_current_field,$alterno)){
				$codigo   =$this->validation->_dataobject->get('codigo');
				if(!empty($codigo)) $ww=' AND codigo<>'.$this->db->escape($codigo); else $ww='';
				$dbalterno=$this->db->escape($alterno);
				$descrip  =$this->datasis->dameval("SELECT descrip FROM sinv WHERE alterno=${dbalterno} ${ww} LIMIT 1");
				$this->validation->set_message('chalterno',"El c&oacute;digo alterno $alterno ya existe para el producto ${descrip}.");
				return false;
			}else{
				return true;
			}
		}
	}

	//
	function _detalle($codigo){
		$salida='';
		$estilo='';
		if(!empty($codigo)){
			$this->rapyd->load('dataedit','datagrid');
			$grid = new DataGrid('Existencias por Almac&eacute;n');
			$grid->db->select(array('b.ubides','a.codigo','a.alma','a.existen',"IF(b.ubides IS NULL,'SIN ALMACEN',b.ubides) AS nombre"));
			$grid->db->from('itsinv AS a');
			$grid->db->join('caub as b','a.alma=b.ubica','LEFT');
			$grid->db->where('codigo',$codigo);

			//$link=anchor('/inventario/caub/dataedit/show/<#alma#>','<#alma#>');
			$link  = "<a href=\"javascript:void(0);\" onclick=\"window.open('".base_url();
			$link .= "inventario/caub', '_blank', 'width=800,height=600,scrollbars=Yes,status=Yes,resizable=Yes,screenx='+((screen.availWidth/2)-400)+',screeny='+((screen.availHeight/2)-300)+'');\" heigth=\"600\"><#alma#></a>";

			$grid->column('Almacen' ,$link, "style='font-size:12px;font-weight:bold;'");
			$grid->column('Nombre'  ,'nombre',"style='font-size: 10px'");
			$grid->column('Cantidad','existen','align="right" '."style='font-size: 10px'");

			$grid->build('datagridsimple');

			if($grid->recordCount>0) $salida=$grid->output;
			$salida = html_entity_decode($salida);
			$estilo="
			<style type='text/css'>
			.simplerow  { color: #153D51;border-bottom: 1px solid #ECECEC; font-family: Lucida Grande, Verdana, Geneva, Sans-serif;	font-size: 12px; font-weight: bold;}
			.simplehead { background: #382408; border-bottom: 1px solid #ECECEC;color: #EEFFEE;font-family: Lucida Grande, Verdana, Geneva, Sans-serif; font-size: 12px;padding-left:5px;}
			.simpletabla { width:100%;colspacing:0px; colpadding:0px}
			</style>";
		}
		return $estilo.$salida;
	}

	//******************************************************************
	// Manda una tabla para la consulta
	//
	function sinvitems($id = 0){
		$dbid   = intval($id);

		$codigo=$tipo= null;
		$existen=$itexist=0;
		$row    = $this->datasis->damerow("
		SELECT codigo,existen,tipo,
		prov1, prepro1,preprod1, pfecha1,
		prov2, prepro2,preprod2, pfecha2,
		prov3, prepro3,preprod3, pfecha3,fechav
		FROM sinv
		WHERE id=${dbid}");
		if(!empty($row)){
			$codigo = $row['codigo'];
			$existen= floatval($row['existen']);
			$tipo   = substr($row['tipo'],0,1);
		}
		$salida=$mSalida=$igraf='';

		if(!empty($codigo) && $tipo!='S'){
			$dbcodigo = $this->db->escape($codigo);
			$mSQL  = "SELECT a.codigo, a.alma, a.existen, IF(b.ubides IS NULL,'SIN ALMACEN',b.ubides) AS nombre ";
			$mSQL .= "FROM itsinv AS a LEFT JOIN caub as b ON a.alma=b.ubica ";
			$mSQL .= "WHERE a.existen<>0 AND codigo=".$dbcodigo;

			$query = $this->db->query($mSQL);

			$mSQL2= "SELECT exdes AS pedido
					FROM sinv AS a
					WHERE a.exdes<>0 AND codigo=".$dbcodigo;
			$query2 = $this->db->query($mSQL2);

			if($query->num_rows()>0 OR $query2->num_rows()>0){
				$i = 0;
				foreach($query->result() as $row1){
						$salida .= "<tr class='littletablerow'><td>";
						$salida .= $row1->alma;
						$salida .= '</td><td style=\'font-size:0.8em;\'>';
						$salida .= (preg_match('//u', $row1->nombre))? $row1->nombre:utf8_encode($row1->nombre);
						$salida .= '</td><td style=\'text-align: right;\'>';
						$salida .= nformat($row1->existen);
						$salida .= "</td></tr>\n";
						$itexist+= $row1->existen;
						$i++;
				}
				while($i<4){
						$salida .= "<tr class='littletablerow'><td>";
						$salida .= "&nbsp;</td><td>";
						$salida .= "&nbsp;</td><td>";
						$salida .= "&nbsp;</td></tr>\n";
						$i++;
				}

				$sql="SELECT exdes as pedido
					FROM sinv A
					WHERE codigo=${dbcodigo}";
				$arr_ult=$this->datasis->damerow($sql);
				if(!empty($arr_ult)){
					$salida .= "<tr class='littletablerow'><td colspan='3' style='text-align: center;'>";
					$salida .= 'Pedido Cliente <b>'.$arr_ult['pedido'].'</b>';
					$salida .= "</td></tr>\n";
				}
				$sql="SELECT a.fecha, b.anteri+b.cantidad AS cana, recibe
					FROM stra AS a
					JOIN itstra AS b ON a.numero=b.numero
					WHERE b.codigo=${dbcodigo} AND a.envia='INFI'
					ORDER BY a.fecha DESC LIMIT 1";
				$arr_ult=$this->datasis->damerow($sql);
				if(!empty($arr_ult)){
					$salida .= "<tr class='littletablerow'><td colspan='3' style='text-align: center;'>";
					$salida .= 'Conteo '.$arr_ult['recibe'].' '.dbdate_to_human($arr_ult['fecha']).' <b>'.nformat($arr_ult['cana']).'</b>';
					$salida .= "</td></tr>\n";
				}

				$salida .= '</table>';
				$salida  = "<table class='bordetabla' cellpadding=1 cellspacing=0 width='200'><tr class='tableheader'><th colspan='3'>Existencia: ".nformat($itexist)."</th></tr>".$salida;
			}


			$mSalida  .= "
			<table class='bordetabla' cellpadding='1' cellspacing='0' width='250' >
			    <tr class='tableheaderm'>
				<th colspan='5'>&Uacute;ltimas Compras</th>
				</tr>
				<tr class='tableheader'>
					<th style='width:40px;'>Prov.</th>
					<th style='width:60px;'>Fecha</th>
					<th>Costo</th>
						<th>Costo $</th>
					<th>Cant</th>
				</tr>";

			$blanco = "<tr class='littletablerow'><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>";

			if(!empty($row['prov1'])){
				$dbprv   = $this->db->escape($row['prov1']);
				$fecha1 = $this->db->escape($row['pfecha1']);//cambio aqui cuadro compras
				$nomprv  = $this->datasis->dameval("SELECT nombre FROM sprv WHERE proveed=${dbprv}");
				$nomprv  = (preg_match('//u', $nomprv))? $nomprv:utf8_encode($nomprv);
				$mSQL = "SELECT a.cantidad FROM itscst a JOIN scst b ON a.control = b.control
						WHERE b.recep >= b.fecha AND b.tipo_doc='FC' AND b.proveed=${dbprv} AND codigo=${dbcodigo} and b.fecha=${fecha1}
						ORDER BY a.fecha DESC ";
				$cana    = $this->datasis->dameval($mSQL);
				$mSalida .= "
				<tr class='littletablerow'>
					<td><span title='${nomprv}'>".$row['prov1']."</span></td>
					<td align='center'>".dbdate_to_human($row['pfecha1'])."</td>
					<td align='right'>".nformat($row['prepro1'],2)."</td>
					<td align='right'>".nformat($row['preprod1'],2)."</td>
					<td align='right'>".nformat($cana)."</td></tr>
				</tr>";
			} else $mSalida .= $blanco;

			if(!empty($row['prov2'])){
				$dbprv   = $this->db->escape($row['prov2']);
				$fecha2 = $this->db->escape($row['pfecha2']); //cambio aqui tabla compras
				$nomprv  = $this->datasis->dameval("SELECT nombre FROM sprv WHERE proveed=${dbprv}");
				$nomprv  = (preg_match('//u', $nomprv))? $nomprv:utf8_encode($nomprv);
				$mSQL = "SELECT a.cantidad FROM itscst a JOIN scst b ON a.control = b.control
						WHERE b.recep >= b.fecha AND b.tipo_doc='FC' AND b.proveed=${dbprv} AND codigo=${dbcodigo} and b.fecha=${fecha2}
						ORDER BY a.fecha DESC LIMIT 1";
				$cana    = $this->datasis->dameval($mSQL);
				$mSalida .= "
				<tr class='littletablerow'>
					<td><span title='${nomprv}'>".$row['prov2']."</span></td>
					<td align='center'>".dbdate_to_human($row['pfecha2'])."</td>
					<td align='right'>".nformat($row['prepro2'],2)."</td>
					<td align='right'>".nformat($row['preprod2'],2)."</td>
					<td align='right'>".nformat($cana)."</td></tr>
				</tr>";
			}else $mSalida .= $blanco;

			if(!empty($row['prov3'])){
				$dbprv   = $this->db->escape($row['prov3']);
				$fecha3 = $this->db->escape($row['pfecha3']); //cambio aqui tabla compras
				$nomprv  = $this->datasis->dameval("SELECT nombre FROM sprv WHERE proveed=${dbprv}");
				$nomprv  = (preg_match('//u', $nomprv))? $nomprv:utf8_encode($nomprv);
				$mSQL = "SELECT a.cantidad FROM itscst a JOIN scst b ON a.control = b.control
						WHERE b.recep >= b.fecha AND b.tipo_doc='FC' AND b.proveed=${dbprv} AND codigo=${dbcodigo} and b.fecha=${fecha3}
						ORDER BY a.fecha DESC LIMIT 1";
				$cana    = $this->datasis->dameval($mSQL);
				$mSalida .= "
				<tr class='littletablerow'>
					<td><span title='${nomprv}'>".$row['prov3']."</span></td>
					<td align='center'>".dbdate_to_human($row['pfecha3'])."</td>
					<td align='right'>".nformat($row['prepro3'],2)."</td>
					<td align='right'>".nformat($row['preprod3'],2)."</td>
					<td align='right'>".nformat($cana)."</td></tr>
				</tr>";
			} else $mSalida .= $blanco;

			$mSalida .= $blanco.'</table>';

			//Grafico
			$meses=6;
			$this->load->library('Graphsvg');
			$this->load->helper('date');
			$settings = array(
				'back_colour'           => '#FFF',
				'stroke_colour'         => '#FFF',
				'back_stroke_width'     => 0,
				'back_stroke_colour'    => '#eee',
				'show_grid'             => false,
				'show_axis_h'           => false,
				'bar_space'             => 0,
				'show_axis_text_h'      => false,
				'show_axis_text_v'      => false,
				'axis_colour'           => '#000',
				'axis_overlap'          => 0,
				'axis_font'             => 'Georgia',
				'axis_font_size'        => 9,
				'axis_text_angle_h'     => -90,
				'axis_text_angle_v'     => -45,
				'grid_colour'           => '#E4E4E4',
				'label_colour'          => '#000',
				'link_base'             => '/',
				'fill_under'            => array(false, false,false),
				'show_data_labels'      => true,
				'data_label_back_colour'=> array('#FFFFFF'),
				'marker_size'           => 3,
				'guideline_colour'      => '#000',
				'grid_subdivision_dash' => '1',
				'grid_dash_h'           => '8,5',
				'grid_dash_v'           => '0',
				'graph_title'           => "Ventas ${meses} meses",
				//'pad_right'             => 0,
				//'pad_left'              => 0,
				//'pad_top'               => 0,
			);

			$selectv  = $values = array();
			for($i=0;$i<$meses;$i++){
				$mk     = mktime(0, 0, 0, date('n')-$i,1);
				$udia   = days_in_month(date('m',$mk),date('Y',$mk));
				$sqdesde= date('Y-m-d',$mk);
				$sqhasta= date('Y-m-' ,$mk).$udia;
				$etiq   = date('m'    ,$mk);
				//cambio aqui
				$selectv[]="COALESCE(SUM((a.cana)*(a.fecha BETWEEN '${sqdesde}' AND '${sqhasta}')),0) AS '${etiq}'";
			}
			$mSQL = "SELECT ";
			$mSQL.= implode(',',$selectv);
			//cambio aqui
			$mSQL.= " FROM sfacnte AS a WHERE a.codigo=${dbcodigo} AND a.fecha BETWEEN '${sqhasta}' AND CURDATE()";
			$query = $this->db->query($mSQL);
			$rrow  = $query->row_array();
			$tot   = array_sum(array_values($rrow));
			if($tot>0){
				$values[]=$rrow;
				$graph = $this->graphsvg->instance(200,130,$settings);
				$graph->colours = array(array('green','#002800'));
				$graph->Values($values);
				$igraf=$graph->Fetch('HorizontalBarGraph', false).$graph->FetchJavascript();
			}
			//Fin de Grafico
		}

		if($itexist != $existen){
			$sql="UPDATE sinv SET existen=${itexist} WHERE id=${dbid}";
			$this->db->simple_query($sql);
		}

		$uadic = $this->datasis->dameval("SELECT suplemen FROM barraspos ORDER BY id DESC LIMIT 1");
		$pasa = array();
		$pasa['itsinv'] = $salida;
		$pasa['uventa'] = dbdate_to_human($row['fechav']);
		$pasa['uprove'] = $mSalida;
		$pasa['grafico']= $igraf.'<p>Ultimo cod adicional '.$uadic.'</p>';

		echo json_encode($pasa);
	}

	function grafico($id){
		$dbid   = intval($id);

		$codigo=$tipo= null;
		$existen=$itexist=0;
		$row    = $this->datasis->damerow("SELECT codigo,existen,tipo FROM sinv WHERE id=${dbid}");
		if(!empty($row)){
			$codigo = $row['codigo'];
			$existen= floatval($row['existen']);
			$tipo   = substr($row['tipo'],0,1);
		}
		$salida='';

		if(!empty($codigo) && $tipo!='S'){
			$dbcodigo=$this->db->escape($codigo);
			//Inicio del gafico
			$this->load->library('Graphsvg');
			$this->load->helper('date');

			$settings = array(
				'back_colour'           => '#FFF',    'stroke_colour'      => '#FFF',
				'back_stroke_width'     => 0,         'back_stroke_colour' => '#eee',
				'axis_colour'           => '#000', 'axis_overlap'       => 2,
				'axis_font'             => 'Georgia', 'axis_font_size'     => 9,
				'grid_colour'           => '#E4E4E4', 'label_colour'       => '#000',
				'pad_right'             => 5,        'pad_left'           => 0,
				'pad_top'               => 20,
				'fill_under'            => array(false, false,false),
				'marker_size'           => 1,
				'legend_entries'        => array('Venta','Compra'),
				'legend_position'       => "top left 7 -22",
				'legend_round'          => 0,
				'legend_stroke_width'   => 0,
				'legend_shadow_opacity' => 0,
				'legend_title'          => '',
				'legend_stroke_width'   => 0,
				'legend_shadow_opacity' => 0,
				'legend_columns'        => 4,
				'line_dataset'          => 2,
				'guideline_colour'      => '#000',
				'grid_subdivision_dash' => '0',
				'grid_dash_h'           => '8,5',
				'grid_dash_v'           => '0',
				'grid_straight' => true,

			);

			$selectv = $selectc = $values = array();
			for($i=0;$i<12;$i++){
				$mk     = mktime(0, 0, 0, date('n')-$i,1);
				$udia   = days_in_month(date('m',$mk),date('Y',$mk));
				$sqdesde= date('Y-m-d',$mk);
				$sqhasta= date('Y-m-' ,$mk).$udia;
				$etiq   = date('m/y'  ,$mk);
				$selectv[]="COALESCE(SUM(a.cana*(a.fecha BETWEEN '${sqdesde}' AND '${sqhasta}'))    ,0) AS '${etiq}'";
				$selectc[]="COALESCE(SUM(a.cantidad*(b.recep BETWEEN '${sqdesde}' AND '${sqhasta}')),0) AS '${etiq}'";
			}

			$mSQL = "SELECT ";
			$mSQL.= implode(',',$selectv);
			$mSQL.= " FROM sitems AS a WHERE a.codigoa=${dbcodigo} AND a.fecha BETWEEN '${sqhasta}' AND CURDATE()";
			$query = $this->db->query($mSQL);
			$row   = $query->row_array();
			$values[]=$row;

			$mSQL = "SELECT ";
			$mSQL.= implode(',',$selectc);
			$mSQL.= " FROM itscst AS a JOIN scst AS b ON a.control=b.control ";
			$mSQL.= "WHERE a.codigo=${dbcodigo} AND b.recep BETWEEN '${sqhasta}' AND CURDATE()";
			$query = $this->db->query($mSQL);
			$row   = $query->row_array();
			$values[]=$row;

			$graph = $this->graphsvg->instance(190,230,$settings);
			$graph->colours = array(array('#6bc575'), array('#6a8ef0'));

			$graph->Values($values);
			$salida .= $graph->Fetch('MultiRadarGraph',false);
			//Fin del grafico
		}
		echo "<p>${salida}</p>";
	}

	function _pre_del($do){
		$codigo=$this->db->escape($do->get('codigo'));
		$check =  intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sitems WHERE codigoa=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itscst WHERE codigo=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itstra WHERE codigo=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itspre WHERE codigo=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itsnot WHERE codigo=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itsnte WHERE codigo=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itsinv WHERE codigo=${codigo} AND existen>0"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinvpitem WHERE codigo=${codigo}"));
		$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinvcombo WHERE codigo=${codigo}"));

		if($this->db->table_exists('ordpitem')){
			$check += $this->datasis->dameval("SELECT COUNT(*) AS cana FROM ordpitem WHERE codigo=${codigo}");
		}

		if($check > 0){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='Producto con Movimiento no puede ser Borrado, solo se puede inactivar';
			return false;
		}

		$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinv WHERE enlace=${codigo}"));
		if($check>0){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='El producto esta enlazado a otros producto';
			return false;
		}

		return true;
	}

	// Trae la descripcion de una Barra
	function barratonombre(){
		if($this->input->post('barra')){
			$barra=$this->db->escape($this->input->post('barra'));
			echo $this->datasis->dameval("SELECT descrip FROM sinv WHERE barras=$barra");
		}
	}

	function consulta($id){
		$rowval = $this->datasis->damerow("SELECT codigo,descrip,activo,tipo,ultimo,precio1,precio2,precio3,precio4,clase FROM sinv WHERE id=${id}");

		if(empty($rowval)){ return false;}
		$codigo   = trim($rowval['codigo']);
		$tipo     = trim($rowval['tipo']);
		$descrip  = trim($rowval['descrip']);
		$activo   = trim($rowval['activo']);
		$dbcodigo = $this->db->escape($codigo);

		if($tipo[0]!='S'){
			$existen  = $this->datasis->dameval('SELECT SUM(a.existen) AS cana FROM itsinv AS a WHERE a.existen<>0 AND a.codigo='.$dbcodigo);
			$existen  = floatval($existen);
		}else{
			$existen  = 0;
		}

		$this->load->library('Graphsvg');
		$this->load->helper('date');

		$settings = array(
			'back_colour'            => '#FFF',    'stroke_colour'      => '#FFF',
			'back_stroke_width'      => 0,         'back_stroke_colour' => '#eee',
			'axis_colour'            => '#784016', 'axis_overlap'       => 2,
			'axis_font'              => 'Georgia', 'axis_font_size'     => 11,
			'grid_colour'            => '#F5E1AA', 'label_colour'       => '#000',
			'pad_right'              => 5,         'pad_left'           => 0,
			'pad_top'                => 20,
			'fill_under'             => array(false, false,false,false),
			'legend_entries'         => array('FC+NE+REMI','Compra','Inv.','Tran.'),
			'legend_position'        => 'top left -25 -42',
			'legend_round'           => 0,
			'legend_stroke_width'    => 0,
			'legend_shadow_opacity'  => 0,
			'legend_title'           => '',
			'legend_stroke_width'    => 0,
			'legend_shadow_opacity'  => 0,
			'legend_columns'         => 4,
			'line_dataset'           => 2,
			'axis_text_angle_h'      => -45,
			'axis_text_angle_v'      => 0,
			'guideline_colour'       => '#784016',
			'grid_subdivision_dash'  => '0',
			'grid_dash_h'            => '8,5',
			'grid_dash_v'            => '0',
			'grid_straight'          => true,
			'axis_text_colour'       => '#000',
			'axis_text_space'        => 10,
			'division_size'          => 5,
			'show_grid_v'            => false,
			'graph_title'            => ' ',
			'graph_title_font_weight'=> 'bold',
			'graph_title_colour'     => '#143457',
			'graph_title_font_size'  => 18,
			'marker_size'            => 6,
			'marker_type'            => array('square','circle','triangle','x'),
			'line_dash'              => array('18,6', '12,6','6,6','1,90000')
			//'show_grid' => false
		);

		$caubs=array();
		$sql="SELECT ubica FROM  caub WHERE invfis='S' OR gasto='S'";
		$query = $this->db->query($sql);
		if($query->num_rows()>0){
			foreach($query->result() as $row){
				$caubs[] = $this->db->escape($row->ubica);
			}
			$caubs = implode(',',$caubs);
		}else{
			$caubs = "''";
		}

		$hoy     = date('m/y');
		$selectv = $selectc = $values = $invs = array();
		for($i=0;$i<12;$i++){
			$mk     = mktime(0, 0, 0, date('n')-$i,1);
			$udia   = days_in_month(date('m',$mk),date('Y',$mk));
			$sqdesde= date('Y-m-d',$mk);
			$sqhasta= date('Y-m-' ,$mk).$udia;
			$etiq   = date('m/y'  ,$mk);
			$selectv[]="COALESCE(SUM(a.cana*(a.fecha BETWEEN '${sqdesde}' AND '${sqhasta}'))    ,0) AS '${etiq}'";

			if($tipo[0]!='S'){
				if($hoy==$etiq){
					$invs[$etiq] = ($existen>0)? $existen : 0;
				}else{
					$mSQL  = "
						SELECT SUM(bb.salcant) AS monto FROM (
							SELECT a.codigo, b.descrip,
								MAX(a.fecha) fecha, a.ubica,
								(SELECT MAX(costoint.origen) FROM costos AS costoint WHERE a.codigo=costoint.codigo AND MAX(a.fecha)=costoint.fecha AND a.ubica=costoint.ubica ) origen
							FROM costos AS a
							LEFT JOIN sinv AS b ON a.codigo=b.codigo
							WHERE a.fecha<='${sqhasta}' AND a.codigo=${dbcodigo}
							GROUP BY a.codigo,a.ubica ) AS aa
						JOIN costos AS bb ON
							aa.codigo = bb.codigo AND
							aa.fecha=bb.fecha     AND
							aa.origen=bb.origen   AND
							aa.ubica=bb.ubica     AND
							bb.salcant!=0
						GROUP BY bb.codigo";

					$canainv     = $this->datasis->dameval($mSQL);
					$canainv     = floatval($canainv);
					$invs[$etiq] = ($canainv>0)? $canainv : 0;
				}

				$selectc[]="COALESCE(SUM(a.cantidad*IF(b.tipo_doc='NC',-1,1)*(b.recep BETWEEN '${sqdesde}' AND '${sqhasta}')),0) AS '${etiq}'";
				$selectt[]="COALESCE(SUM(a.cantidad*IF(b.envia IN (${caubs}),1,-1)*(b.fecha BETWEEN '${sqdesde}' AND '${sqhasta}')),0) AS '${etiq}'";
			}
		}

		$mSQL = "SELECT ";
		$mSQL.= implode(',',$selectv);
		$mSQL.= " FROM sfacnte AS a WHERE a.codigo=${dbcodigo} AND a.fecha BETWEEN '${sqhasta}' AND CURDATE()";
		$query = $this->db->query($mSQL);
		$row   = $query->row_array();
		$values[]=array_reverse($row);

		if($tipo[0]!='S'){
			$mSQL = "SELECT ";
			$mSQL.= implode(',',$selectc);
			$mSQL.= " FROM itscst AS a JOIN scst AS b ON a.control=b.control ";
			$mSQL.= "WHERE a.codigo=${dbcodigo} AND b.recep BETWEEN '${sqhasta}' AND CURDATE()";
			$query = $this->db->query($mSQL);
			$row   = $query->row_array();
			$values[]=array_reverse($row);

			$values[]=array_reverse($invs);

			$nullrows=0;
			$mSQL = "SELECT ";
			$mSQL.= implode(',',$selectt);
			$mSQL.= " FROM itstra AS a JOIN stra AS b ON a.numero=b.numero ";
			$mSQL.= "WHERE a.codigo=${dbcodigo} AND b.fecha BETWEEN '${sqhasta}' AND CURDATE() AND (b.envia IN (${caubs}) OR b.recibe IN (${caubs}))";
			$query = $this->db->query($mSQL);
			$row   = $query->row_array();
			foreach($row as $id=>$val){
				$val=floatval($val);
				if($val<=0){
					$row[$id]=null;
					$nullrows++;
				}
			}
			if($nullrows<12){
				$values[]=array_reverse($row);
			}

		}

		$vtota = $cana = 0;
		foreach($values[0] as $etiq=>$venta){
			if(isset($values[2])){
				if($venta>0 || ($venta==0 && $values[2][$etiq]>0)){
					$vtota += $venta;
					$cana++;
				}
			}else{
				$vtota += $venta;
				$cana++;
			}
		}
		if($cana>0){
			$prom = $vtota/$cana;
			$settings['guideline'] = array($prom,'promedio');
		}else{
			$prom = 0;
		}

		$colours = array(array('#6bc575:0.5','#6bc575:0.5'),array('#9466A3:0.5','#9466A3:0.5'),array('#6a8ef0:0.5','#6a8ef0:0.5'),array('#000000:0.5','#000000:0.5'));
		$graph = $this->graphsvg->instance(550,300,$settings);
		$graph->colours = $colours;

		$graph->Values($values);

		$mGrid2=$script='';

		$likecod1= $this->db->escape('% '.$codigo.'%');
		$likecod2= $this->db->escape('%:'.$codigo.'%');
		$likecod3= $this->db->escape('%'.$codigo.' %');
		$likecod4= $this->db->escape('%'.$codigo.',%');
		$likecod5= $this->db->escape('%'.$codigo.'.%');
		$likecod6= $this->db->escape('%'.$codigo);
		$mSQL  = "SELECT a.usuario, a.fecha, a.hora, a.comenta, a.modulo, b.us_nombre
			FROM logusu  AS a
			JOIN usuario AS b ON a.usuario=b.us_codigo
			WHERE (a.comenta LIKE ${likecod1} OR  a.comenta LIKE ${likecod2}) AND modulo IN ('sinv','scst','sinvactu') AND
				(a.comenta LIKE ${likecod3} OR a.comenta LIKE ${likecod4} OR a.comenta LIKE ${likecod5} OR a.comenta LIKE ${likecod6})
			UNION
			SELECT a.usuario, a.fecha, a.hora, observa AS comenta, 'sinv' AS modulo, b.us_nombre
			FROM sinvplog AS a
			JOIN usuario AS b ON a.usuario=b.us_codigo
			WHERE a.codigo=${dbcodigo}
		ORDER BY fecha DESC, hora DESC LIMIT 30";

		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$mGrid2 .= '<div><b>&Uacute;ltimas acciones:</b>
			<table style="width:100%">
			<thead><tr style="background-color:#E4E4E4;">
				<th>Fecha</th>
				<th>Usuario</th>
				<th>M&oacute;dulo</th>
				<th>Acci&oacute;n</th>
			</tr></thead><tbody>';

			$m = 1;
			foreach ($query->result() as $row){
				if($m == 1) { $mGrid2.='<tr id="firstTr">'; } else { $mGrid2.='<tr>'; };
				$coment = $row->comenta;
				$coment = str_ireplace('ARTICULO DE INVENTARIO', '', $coment);
				$mGrid2.='<tr>
					<td style="text-align:center;font-size:0.9em">'.dbdate_to_human($row->fecha).' <span style="font-size:0.8em">'.$row->hora.'</span></td>
					<td style="text-align:center;font-size:0.8em">(<b>'.strtoupper($row->usuario).'</b>) '.$row->us_nombre.'</td>
					<td style="text-align:center;">'.strtolower($row->modulo).'</td>
					<td>'.$coment.'</td>
				</tr>';
				$m++;
			}
			$mGrid2 .= '</tbody></table></div>';
		}

		$diasinv = 0;
		if($prom > 0 && $existen > 0){
			$diasinv = ceil($existen*30/$prom);
		}

		$data = array();
		$data['content']  = '<table><tr><td>';
		$data['content'] .= $graph->Fetch('MultiLineGraph', false).$graph->FetchJavascript();
		$data['content'] .= '</td><td><table>';
		$data['content'] .= '<tr style="font-size:1.2em;text-align:center"><td colspan="2">'.(($activo=='S')?'<b style="color:green">**ACTIVO**</b>':'<b style="color:red">**INACTIVO**</b>').'</td></tr>';
		$data['content'] .= '<tr style="color:#84512B"><td>Promedio Venta:</td><td style="text-align:right"><b>'.nformat($prom).'</b></td></tr>';
		$data['content'] .= '<tr style="color:black"><td>D&iacute;as de Inv.:</td><td style="text-align:right"><b>'.$diasinv.'</b></td></tr>';
		$data['content'] .= '<tr><td>&Uacute;ltimo Costo:</td><td style="text-align:right"><b>'.nformat($rowval['ultimo']).'</b></td></tr>';
		$data['content'] .= '<tr style="color:navy"><td> Precio 1:</td><td style="text-align:right"><b>'.nformat($rowval['precio1']).'</b></td></tr>';
		$data['content'] .= '<tr style="color:navy"><td> Precio 2:</td><td style="text-align:right"><b>'.nformat($rowval['precio2']).'</b></td></tr>';
		$data['content'] .= '<tr style="color:navy"><td> Precio 3:</td><td style="text-align:right"><b>'.nformat($rowval['precio3']).'</b></td></tr>';
		$data['content'] .= '<tr style="color:navy"><td> Precio 4:</td><td style="text-align:right"><b>'.nformat($rowval['precio4']).'</b></td></tr>';
		$data['content'] .= '<tr style="color:navy"><td> Clase:   </td><td style="text-align:right"><b>'.$rowval['clase'].'</b></td></tr>';
		$data['content'] .= '<tr style="color:black"><td>Existencia:</td><td style="text-align:right"><b>'.nformat($existen).'</b></td></tr>';
		$data['content'] .= '</table></td><tr>';
		$data['content'] .= '</table>';
		$data['content'] .= $mGrid2;

		$data['title']    = '<h1>Consulta de Art&iacute;culo de Inventario</h1>';
		$data['script']   = script('gt_msg_en.js');
		$data['script']  .= script('gt_grid_all.js');
		$data['script']  .= $script;
		$data['style']    = style('gt_grid.css');
		$data['head']     = $this->rapyd->get_head();
		$data['subtitle'] = '<div align="center"><h2>ROTACI&Oacute;N ('.addslashes(strtoupper($codigo)).') '.strtoupper($descrip).'</h2></div>';

		$this->load->view('view_ventanas', $data);
	}

	//Consulta rapida
	/*function consulta(){
		$this->load->helper('openflash');
		$this->rapyd->load('datagrid');
		$fields = $this->db->field_data('sinv');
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
		$id = $claves['id'];

		$mCodigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=".$claves['id']."");

		$mSQL  = 'SELECT a.tipoa, MID(a.fecha,1,7) mes, sum(a.cana*(a.tipoa="F")) cventa, sum(a.cana*(a.tipoa="D")) cdevol, sum(a.cana*if(a.tipoa="D",-1,1)) cana, sum(a.tota*(a.tipoa="F")) mventa, sum(a.tota*(a.tipoa="D")) mdevol, sum(a.tota*if(a.tipoa="D",-1,1)) tota ';
		$mSQL .= "FROM sitems a WHERE a.codigoa='".addslashes($mCodigo)."' ";
		$mSQL .= "AND a.fecha >= CONCAT(MID(SUBDATE(curdate(),365),1,8),'01') ";
		$mSQL .= "GROUP BY MID( a.fecha ,1,7)  WITH ROLLUP LIMIT 24";
		$mGrid1 = '';

		$mSQL  = 'SELECT a.usuario, a.fecha, MID(a.hora,1,5) hora, MID(REPLACE(a.comenta,"ARTICULO DE INVENTARIO",""),1,30) comenta, a.modulo ';
		$mSQL .= 'FROM logusu a WHERE a.comenta LIKE "%'.addslashes($mCodigo).'%" ';
		$mSQL .= "ORDER BY a.fecha DESC LIMIT 30";

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			$mGrid2 = '
			<div id="tableDiv_Logusu" class="tableDiv">
			<table id="Open_text_Logusu" class="FixedTables" >
			<thead>
			<tr>
				<th>Fecha</th>
				<th>Usuario</th>
				<th>Hora</th>
				<th>Modulo</th>
				<th>Accion</th>
			</tr>
			</thead>
			<tbody>';

			$m = 1;
			foreach ($query->result() as $row){
				if($m == 1) { $mGrid2.='<tr id="firstTr">'; } else { $mGrid2.='<tr>'; };
				$mGrid2.="
				<tr>
					<td>".$row->fecha."</td>
					<td>".$row->usuario."</td>
					<td>".$row->hora."</td>
					<td>".$row->modulo."</td>
					<td>".$row->comenta."</td>
				</tr>";
				$m++;
			}
			$mGrid2 .= "
			</tbody>
			</table>
			</div>";
		} else {
			$mGrid2 = "NO SE ENCONTRO MOVIMIENTO";
		}

		$descrip = $this->datasis->dameval("SELECT descrip FROM sinv WHERE id=".$claves['id']." ");

		//mes, cventa, mventa, mpvp, ccompra, mcompra,util, margen, promedio
		$script = "
		<script type=\"text/javascript\" >

		<!-- All the scripts will go here  -->
		var dsOption= {
			fields :[
				{name : 'mes'},
				{name : 'cventa',   type: 'float' },
				{name : 'mventa',   type: 'float' },
				{name : 'mpvp' ,    type: 'float' },
				{name : 'ccompra',  type: 'float' },
				{name : 'mcompra',  type: 'float' },
				{name : 'util',     type: 'float' },
				{name : 'margen',   type: 'float' },
				{name : 'promedio', type: 'float' }
			],
			recordType : 'object'
		}

		var colsOption = [
			{id: 'mes',      header: 'Mes',          width :60, frozen: true   },
			{id: 'cventa' ,  header: 'Cant. Venta',  width :80, align: 'right' },
			{id: 'mventa' ,  header: 'Costo Venta',  width :80, align: 'right' },
			{id: 'mpvp' ,    header: 'Precio Venta', width :80, align: 'right' },
			{id: 'ccompra' , header: 'Cant Compra',  width :80, align: 'right' },
			{id: 'mcompra' , header: 'Monto Compra', width :80, align: 'right' },
			{id: 'util' ,    header: 'Utilidad',     width :80, align: 'right' },
			{id: 'margen' ,  header: 'Margen %',     width :80, align: 'right' },
			{id: 'promedio', header: 'Costo Prom.',  width :80, align: 'right' }
		];

		var gridOption={
			id : 'grid1',
			loadURL : '/proteoerp/inventario/sinv/consulta_ventas/".$id."',
			container : 'grid1_container',
			dataset : dsOption ,
			columns : colsOption,
			allowCustomSkin: true,
			skin: 'vista',
			toolbarContent: 'pdf'
		};

		var dsOption1= {
			fields :[
				{name : 'fecha'   },
				{name : 'usuario' },
				{name : 'hora'    },
				{name : 'modulo'  },
				{name : 'comenta' }
			],
			recordType : 'object'
		}

		var colsOption1 = [
			{id: 'fecha',   header: 'Fecha',      width :70, frozen: true },
			{id: 'usuario', header: 'Usuario',    width :60 },
			{id: 'hora' ,   header: 'Hora',       width :60 },
			{id: 'modulo' , header: 'Modulo',     width :60 },
			{id: 'comenta', header: 'Comentario', width :200 }
		];

		var gridOption1={
			id : 'grid2',
			loadURL : '/proteoerp/inventario/sinv/consulta_logusu/".$id."',
			container : 'grid2_container',
			dataset : dsOption1 ,
			columns : colsOption1,
			toolbarContent: 'pdf',
			allowCustomSkin: true,
			skin: 'vista'
		};

		var mygrid=new Sigma.Grid(gridOption);
		Sigma.Util.onLoad( Sigma.Grid.render(mygrid) );

		var mygrid1=new Sigma.Grid(gridOption1);
		Sigma.Util.onLoad( Sigma.Grid.render(mygrid1) );
		</script>";

		$style = '';

		$data['content'] = "
		<table align='center' border='0' cellspacing='2' cellpadding='2' width='98%'>
			<tr>
				<td valign='top'>
					<div style='border: 3px outset #EFEFEF;background: #EFEFFF '>
					<div id='grid1_container' style='width:500px;height:250px'></div>
					</div>
				</td>
				<td>".
				open_flash_chart_object( 250,180, site_url("inventario/sinv/ventas/$id"))."
				</td>
			</tr>
			<tr>
				<td>
					<div style='border: 3px outset #EFEFEF;background: #EFEFFF '>
					<div id='grid2_container' style='width:500px;height:250px'></div>
					</div>

				</td>
				<td>".
				open_flash_chart_object( 250,180, site_url("inventario/sinv/compras/$id"))."
				</td>
			</tr>
		</table>";

		$data['title']    = '<h1>Consulta de Articulo de Inventario</h1>';

		$data['script']   = script("plugins/jquery.numeric.pack.js");
		$data['script']  .= script("plugins/jquery.floatnumber.js");
		$data['script']  .= script("gt_msg_en.js");
		$data['script']  .= script("gt_grid_all.js");
		$data['script']  .= $script;

		$data['style']    = style('gt_grid.css');
		$data['subtitle'] = "
			<div align='center' style='border: 2px outset #EFEFEF;background: #EFEFEF;font-size:18px'>
				<a href='javascript:javascript:history.go(-1)'>(".addslashes($mCodigo).") ".$descrip."</a>
			</div>";

		$data['head']  = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}
	*/

	//******************************************************************
	// Emitir Etiquetas
	//
	function etiquetas(){
		$mSQL  = 'SELECT * FROM sinv a WHERE etiqueta="S" AND activo="S" ORDER BY codigo ';
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$m = 1;
			foreach ($query->result() as $row){
				if($m == 1) { $mGrid2.='<tr id="firstTr">'; } else { $mGrid2.='<tr>'; };
				$mGrid2.="
				<tr>
					<td>".$row->fecha."</td>
					<td>".$row->usuario."</td>
					<td>".$row->hora."</td>
					<td>".$row->modulo."</td>
					<td>".$row->comenta."</td>
				</tr>";
				$m++;
			}
			$mGrid2 .= "
			</tbody>
			</table>
			</div>";
		} else {
			$mGrid2 = "NO SE ENCONTRO MOVIMIENTO";
		}

		$descrip = $this->datasis->dameval("SELECT descrip FROM sinv WHERE id=".$claves['id']." ");

		/*mes, cventa, mventa, mpvp, ccompra, mcompra,util, margen, promedio*/
		$script = "
		<script type=\"text/javascript\" >

		<!-- All the scripts will go here  -->
		var dsOption= {
			fields :[
				{name : 'mes'},
				{name : 'cventa',   type: 'float' },
				{name : 'mventa',   type: 'float' },
				{name : 'mpvp' ,    type: 'float' },
				{name : 'ccompra',  type: 'float' },
				{name : 'mcompra',  type: 'float' },
				{name : 'util',     type: 'float' },
				{name : 'margen',   type: 'float' },
				{name : 'promedio', type: 'float' }
			],
			recordType : 'object'
		}

		var colsOption = [
			{id: 'mes',      header: 'Mes',          width :60, frozen: true   },
			{id: 'cventa' ,  header: 'Cant. Venta',  width :80, align: 'right' },
			{id: 'mventa' ,  header: 'Costo Venta',  width :80, align: 'right' },
			{id: 'mpvp' ,    header: 'Precio Venta', width :80, align: 'right' },
			{id: 'ccompra' , header: 'Cant Compra',  width :80, align: 'right' },
			{id: 'mcompra' , header: 'Monto Compra', width :80, align: 'right' },
			{id: 'util' ,    header: 'Utilidad',     width :80, align: 'right' },
			{id: 'margen' ,  header: 'Margen %',     width :80, align: 'right' },
			{id: 'promedio', header: 'Costo Prom.',  width :80, align: 'right' }
		];

		var gridOption={
			id : 'grid1',
			loadURL : '/proteoerp/inventario/sinv/consulta_ventas/".$id."',
			container : 'grid1_container',
			dataset : dsOption ,
			columns : colsOption,
			allowCustomSkin: true,
			skin: 'vista',
			toolbarContent: 'pdf'
		};

		var dsOption1= {
			fields :[
				{name : 'fecha'   },
				{name : 'usuario' },
				{name : 'hora'    },
				{name : 'modulo'  },
				{name : 'comenta' }
			],
			recordType : 'object'
		}

		var colsOption1 = [
			{id: 'fecha',   header: 'Fecha',      width :70, frozen: true },
			{id: 'usuario', header: 'Usuario',    width :60 },
			{id: 'hora' ,   header: 'Hora',       width :60 },
			{id: 'modulo' , header: 'Modulo',     width :60 },
			{id: 'comenta', header: 'Comentario', width :200 }
		];

		var gridOption1={
			id : 'grid2',
			loadURL : '/proteoerp/inventario/sinv/consulta_logusu/".$id."',
			container : 'grid2_container',
			dataset : dsOption1 ,
			columns : colsOption1,
			toolbarContent: 'pdf',
			allowCustomSkin: true,
			skin: 'vista'
		};

		var mygrid=new Sigma.Grid(gridOption);
		Sigma.Util.onLoad( Sigma.Grid.render(mygrid) );

		var mygrid1=new Sigma.Grid(gridOption1);
		Sigma.Util.onLoad( Sigma.Grid.render(mygrid1) );
		</script>";

		$style = '';

		$data['content'] = "
		<table align='center' border='0' cellspacing='2' cellpadding='2' width='98%'>
			<tr>
				<td valign='top'>
					<div style='border: 3px outset #EFEFEF;background: #EFEFFF '>
					<div id='grid1_container' style='width:500px;height:250px'></div>
					</div>
				</td>
				<td>".
				open_flash_chart_object( 250,180, site_url("inventario/sinv/ventas/$id"))."
				</td>
			</tr>
			<tr>
				<td>
					<div style='border: 3px outset #EFEFEF;background: #EFEFFF '>
					<div id='grid2_container' style='width:500px;height:250px'></div>
					</div>

				</td>
				<td>".
				open_flash_chart_object( 250,180, site_url("inventario/sinv/compras/$id"))."
				</td>
			</tr>
		</table>";

		$data['title']    = '<h1>Consulta de Articulo de Inventario</h1>';

		$data['script']   = script("plugins/jquery.numeric.pack.js");
		$data['script']  .= script("plugins/jquery.floatnumber.js");
		$data['script']  .= script("gt_msg_en.js");
		$data['script']  .= script("gt_grid_all.js");
		$data['script']  .= $script;

		$data['style']    = style('gt_grid.css');
		$data["subtitle"] = "
			<div align='center' style='border: 2px outset #EFEFEF;background: #EFEFEF;font-size:18px'>
				<a href='javascript:javascript:history.go(-1)'>(".addslashes($mCodigo).") ".$descrip."</a>
			</div>";

		$data['head']  = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}


	function consulta_ventas() {
		$id = $this->uri->segment($this->uri->total_segments());
		$mCodigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=".$id."");

		$mSQL  = 'SELECT MID(a.fecha,1,7) mes, sum(a.cana*(a.tipoa="F")) cventa, sum(a.cana*(a.tipoa="D")) cdevol, sum(a.cana*if(a.tipoa="D",-1,1)) cana, sum(a.tota*(a.tipoa="F")) mventa, sum(a.tota*(a.tipoa="D")) mdevol, sum(a.tota*if(a.tipoa="D",-1,1)) tota ';
		$mSQL .= "FROM sitems a WHERE a.codigoa='".addslashes($mCodigo)."' ";
		$mSQL .= "AND a.fecha >= CONCAT(MID(SUBDATE(curdate(),365),1,8),'01') ";
		$mSQL .= "GROUP BY MID( a.fecha ,1,7)  WITH ROLLUP LIMIT 60";

		$mSQL  = "
		SELECT
			MID(a.fecha,1,7) mes,
			SUM(a.cantidad*(a.origen='3I')) cventa,
			ROUND(sum(a.promedio*a.cantidad*(a.origen='3I')),2) mventa,
			ROUND(sum(a.venta*(a.origen='3I')),2) mpvp,
			sum(a.cantidad*(a.origen='2C')) ccompra,
			sum(a.monto*(a.origen='2C')) mcompra,
			ROUND(sum((a.venta-a.cantidad*a.promedio)*(a.origen='3I')),2) util,
			100- ROUND( sum(a.cantidad*a.promedio*(a.origen='3I'))*100/SUM(a.venta), 2) margen,
			round(avg(promedio),2) promedio
		FROM costos a WHERE a.codigo='".addslashes($mCodigo)."' AND a.origen IN ('3I','2C')
			AND a.fecha >= CONCAT(MID(SUBDATE(curdate(),365),1,8),'01')
		GROUP BY MID( a.fecha ,1,7)  WITH ROLLUP LIMIT 24";

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			$retArray = array();
			foreach( $query->result_array() as  $row ) {
				$retArray[] = $row;
			}
			$data = json_encode($retArray);
			$ret = "{data:" . $data .",\n";
			$ret .= "recordType : 'array'}";
		} else {
			$ret = '{data : []}';
		}
		echo $ret;
	}

	function _post_insert($do){
		$codigo =$do->get('codigo');
		$precio1=$do->get('precio1');
		$precio2=$do->get('precio2');
		$precio3=$do->get('precio3');
		$precio4=$do->get('precio4');
		$redecen=$do->get('redecen');
		$descrip=$do->get('descrip');
		$iva    =$do->get('iva');
		$tipo	=$do->get('tipo');
		$id 	=$do->get('id');
		$fracci	=$do->get('fracci');

		$query = $this->db->query('SELECT ubica FROM caub WHERE gasto=\'N\' AND invfis=\'N\'');
		foreach ($query->result() as $row){
			$sql = $this->db->insert_string('itsinv', array('codigo' => $codigo,'alma'=>$row->ubica, 'existen'=>0));
			$this->db->simple_query($sql);
		}

		$ccpre   = $this->datasis->traevalor('SCSTCAMBIAPRECIO');
		if($ccpre=='N'){
			$sucu= $this->datasis->traevalor('SUCURSAL');
			if(!empty($sucu)){
				$data = array('sucursal' => $sucu, 'codigo' => $codigo, 'precio' => 'S');
				$sql  = $this->db->insert_string('sinvcontrol', $data);
				$this->db->simple_query($sql);
			}
		}
		// Redondear
		if($redecen!='N'){
			$this->datasis->sinvredondear($codigo);
		}
		$exhibicion = $this->input->post('exhibicion');

		if (trim($exhibicion) === '') {

        $this->db->query("UPDATE sinv SET exhibicion = NULL WHERE id = ?", array($id));
		}
		$oferta = $this->goferta($do);
		$this->delete_sinvcombo($codigo,$tipo);

		logusu('sinv',"Maestro inv  ${codigo} CREADO descrip: ${descrip}, precios: ${precio1}, ${precio2}, ${precio3}, ${precio4}, iva: ${iva} ${oferta}");
	}

	function _post_update($do){
		$codigo =trim($do->get('codigo'));
		$precio1 =$do->get('precio1');
		$precio2 =$do->get('precio2');
		$precio3 =$do->get('precio3');
		$precio4 =$do->get('precio4');
		$redecen =$do->get('redecen');
		$activo  =$do->get('activo');
		$ultimo  =$do->get('ultimo');
		$pond    =$do->get('pond');
		$dolar   =$do->get('dolar');
		$standard=$do->get('standard');
		$descrip =$do->get('descrip');
		$fracci  =$do->get('fracci');
		$iva     =$do->get('iva');
		$tipo    =$do->get('tipo');

		// Redondear
		if($redecen!='N'){
			$this->datasis->sinvredondear($codigo);
		}

		if(isset($this->antactivo)){
			if($this->antactivo != $activo){
				$data= array(
					'codigo'  => $codigo,
					'usuario' => $this->secu->usuario(),
					'fecha'   => date('Y-m-d H:i:s'),
					'activo'  => $activo
				);

				$sql = $this->db->insert_string('sinvactiva', $data);
				$this->db->simple_query($sql);
			}
		}
		if(substr($tipo,0,1)!='F'){
			$base1   = $do->get('base1');
			$base2   = $do->get('base2');
			$base3   = $do->get('base3');
			$base4   = $do->get('base4');
			$margen1 = $do->get('margen1');
			$margen2 = $do->get('margen2');
			$margen3 = $do->get('margen3');
			$margen4 = $do->get('margen4');
			$tasad   = $do->get('tasad');

			$dbcodigo = $this->db->escape($codigo);
			// $mSQL="SELECT id,codigo, aumento, iva, base1, base2, base3, base4 ,redecen FROM sinv WHERE enlace=${dbcodigo} AND MID(tipo,1,1)='F' AND codigo<>${dbcodigo}";
			// $query = $this->db->query($mSQL);
			// foreach($query->result() as $row){
			// 	$data = array();
			// 	$data['base1']   = round($base1*(1+($row->aumento/100))/$fracci,2);
			// 	$data['base2']   = round($base2*(1+($row->aumento/100))/$fracci,2);
			// 	$data['base3']   = round($base3*(1+($row->aumento/100))/$fracci,2);
			// 	$data['base4']   = round($base4*(1+($row->aumento/100))/$fracci,2);
			// 	$data['based1']   = round(($base1*(1+($row->aumento/100))/$fracci)/$tasad,2);
			// 	$data['based2']   = round(($base2*(1+($row->aumento/100))/$fracci)/$tasad,2);
			// 	$data['based3']   = round(($base3*(1+($row->aumento/100))/$fracci)/$tasad,2);
			// 	$data['based4']   = round(($base4*(1+($row->aumento/100))/$fracci)/$tasad,2);
			// 	$data['ultimo']  = round($ultimo/$fracci,2);
			// 	$data['pond']    = round($pond/$fracci,2);
			// 	$data['standard']= round($standard/$fracci,2);
			// 	$data['dolar']   = round(($dolar/$fracci),2);
			$mSQL="SELECT id,codigo, aumento, iva, base1, base2, base3, base4 ,redecen,fracci FROM sinv WHERE enlace=${dbcodigo} AND MID(tipo,1,1)='F' AND codigo<>${dbcodigo}";//por aqui
			$query = $this->db->query($mSQL);
			foreach($query->result() as $row){
				$data = array();
				$data['base1']   = round($base1*(1+($row->aumento/100))/$row->fracci,2);
				$data['base2']   = round($base2*(1+($row->aumento/100))/$row->fracci,2);
				$data['base3']   = round($base3*(1+($row->aumento/100))/$row->fracci,2);
				$data['base4']   = round($base4*(1+($row->aumento/100))/$row->fracci,2);
				$data['based1']   = round(($base1*(1+($row->aumento/100))/$row->fracci)/$tasad,2);
				$data['based2']   = round(($base2*(1+($row->aumento/100))/$row->fracci)/$tasad,2);
				$data['based3']   = round(($base3*(1+($row->aumento/100))/$row->fracci)/$tasad,2);
				$data['based4']   = round(($base4*(1+($row->aumento/100))/$row->fracci)/$tasad,2);
				$data['ultimo']  = round($ultimo/$row->fracci,2);
				$data['pond']    = round($pond/$row->fracci,2);
				$data['standard']= round($standard/$row->fracci,2);
				$data['dolar']   = round(($dolar/$row->fracci),2);
				$data['precio1'] = round($data['base1']*(1+($row->iva/100)),2);
				$data['precio2'] = round($data['base2']*(1+($row->iva/100)),2);
				$data['precio3'] = round($data['base3']*(1+($row->iva/100)),2);
				$data['precio4'] = round($data['base4']*(1+($row->iva/100)),2);
				$data['margen1'] = $margen1;
				$data['margen2'] = $margen2;
				$data['margen3'] = $margen3;
				$data['margen4'] = $margen4;
				$data['preciod1'] = round(($data['base1']*(1+($row->iva/100))/$tasad),2);
				$data['preciod2'] = round(($data['base2']*(1+($row->iva/100))/$tasad),2);
				$data['preciod3'] = round(($data['base3']*(1+($row->iva/100))/$tasad),2);
				$data['preciod4'] = round(($data['base4']*(1+($row->iva/100))/$tasad),2);

				$this->db->where('id',$row->id);
				$this->db->update('sinv',$data);

				if($row->redecen != 'N'){
					$this->datasis->sinvredondear($row->codigo);
				}
			}
		}

		$oferta = $this->goferta($do);
		$this->delete_sinvcombo($codigo,$tipo);

		$exhibicion = $this->input->post('exhibicion');

		if (trim($exhibicion) === '') {
			$do->set('exhibicion', null);
		}


		#CAP-En caso de tener hijos
		$sel = array('a.codigo padre', 'a.fracci padrecaja', 'b.codigo hijo', 'b.fracci cajahijo');
		$this->db->select($sel);
		$this->db->from('sinv a');
		$this->db->join('sinv b','a.codigo = b.enlace');
		$this->db->where('a.codigo', $codigo);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$padre= trim($row->padre);
				$hijo = trim($row->hijo);

				$this->db->set('fracci',$fracci);
				$this->db->where('codigo',$hijo);
				$this->db->where('enlace',$padre);
				$this->db->update('sinv');
			}
		}
		#Fin CAP-En caso de tener hijos

		logusu('sinv', "EXHIBICION:${exhibicion} Maestro de inv ${codigo} MODIFICADO descrip: ${descrip}, precios: ${precio1},${precio2},${precio3},${precio4} iva: ${iva} activo: ${activo} ${oferta}");
	}

	//Elimina codigo de tabla sinvcombo
	function delete_sinvcombo($codigo,$tipo){
		$dbcodigo = $this->db->escape($codigo);

		//En caso de no ser tipo combo
		if($tipo!='Combo'){
			//Revisa si existe en tabla sinvcombo
			$mSQL = "SELECT COUNT(*) FROM sinvcombo WHERE combo=${dbcodigo}";
			$count= floatval($this->datasis->dameval($mSQL));

			if($count>0){
				//Elimina codigo de tabla sinvcombo
				$mSQL = "DELETE FROM sinvcombo WHERE combo=${dbcodigo}";
				$this->db->query($mSQL);
			}
		}
	}

	// Guarda la Oferta
	function goferta($do){
		// Si tiene ofertas activas lo guarda
		$codigo =trim($do->get('codigo'));
		$data = array(
			'codigo'   => $codigo,
			'fdesde'   => $do->get('fdesde'),
			'fhasta'   => $do->get('fhasta'),
			'escala1'  => $do->get('escala1'),
			'escala2'  => $do->get('escala2'),
			'escala3'  => $do->get('escala3'),
			'pescala1' => $do->get('pescala1'),
			'pescala2' => $do->get('pescala2'),
			'pescala3' => $do->get('pescala3'),
			'bonifica' => $do->get('bonifica'),
			'bonicant' => $do->get('bonicant'),
			'bonimax'  => $do->get('bonimax')
		);
		$oferta = '';
		if ( !empty($do->get('fdesde'))  ){
			$this->db->insert_ignore('sinvoferta',$data);
			$oferta = ' Oferta Creada ';
		}
		return $oferta;
	}


	function _post_delete($do){
		$codigo   = $do->get('codigo');
		$dbcodigo = $this->db->escape($codigo);
		$mSQL="DELETE FROM itsinv WHERE codigo=${dbcodigo}";
		$this->db->simple_query($mSQL);

		if($this->db->table_exists('sinvcontrol')){
			$mSQL="DELETE FROM sinvcontrol WHERE codigo=${dbcodigo}";
			$this->db->simple_query($mSQL);
		}
		logusu('sinv',"Elimino ${codigo}");
	}

	function consulta_logusu() {
		$id = intval($this->uri->segment($this->uri->total_segments()));
		$mCodigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=${id}");

		$mSQL  = 'SELECT a.fecha, a.usuario,  MID(a.hora,1,5) hora, a.modulo, MID(REPLACE(a.comenta,"ARTICULO DE INVENTARIO",""),1,30) comenta ';
		$mSQL .= 'FROM logusu a WHERE a.comenta LIKE "%'.addslashes($mCodigo).'%" ';
		$mSQL .= "ORDER BY a.fecha DESC LIMIT 60";
		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			$retArray = array();
			foreach( $query->result_array() as  $row ) {
				$retArray[] = $row;
			}
			$data = json_encode($retArray);
			$ret = "{data:" . $data .",\n";
			$ret .= "recordType : 'array'}";
			//$ret .= $mSQL;
		} else {
			$ret = '{data : []}';
		}
		echo $ret;
	}

	function ventas($id=''){
		if (empty($id)) return;
		$this->load->library('Graph');

		$codigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$id");
		$mSQL = "SELECT	a.tipoa,MID(a.fecha,1,7) mes,
			SUM(a.cana*(a.tipoa='F')) cventa,
			SUM(a.cana*(a.tipoa='D')) cdevol,
			SUM(a.cana*if(a.tipoa='D',-1,1)) cana,
			SUM(a.tota*(a.tipoa='F')) mventa,
			SUM(a.tota*(a.tipoa='D')) mdevol,
			SUM(a.tota*if(a.tipoa='D',-1,1)) tota
		FROM sitems a
		WHERE a.codigoa='$codigo' AND a.tipoa IN ('F','D') AND a.fecha >= CONCAT(MID(SUBDATE(curdate(),365),1,8),'01')
		GROUP BY MID( a.fecha, 1,7 )  LIMIT 7";

		$maxval = 0;
		$query = $this->db->query($mSQL);
		$data_1=$data_2=$meses=array();
		foreach($query->result() as $row){
			if ($row->cana>$maxval) $maxval=$row->cana;
			$meses[]   = $row->mes;
			$data_1[]  = $row->cana;
		}
		$om=1;while($maxval/$om>100) $om=$om*10;

		$bar_1 = new bar(75, '#0053A4');

		$bar_1->key('Venta',10);

		for($i=0;$i<count($data_1);$i++ ){
			$bar_1->add_data_tip($data_1[$i]/$om, graph::esc( number_format($data_1[$i],2,',','.')));
			$bar_1->links[]= site_url("/ventas/clientes/mensuales/$codigo/".$meses[$i]);
		}
		$g = new graph();
		$g->set_is_decimal_separator_comma(1);
		if($maxval > 0 ) {
			$g->title( 'Ventas por Mes ','{font-size: 16px; color:#0F3054}' );
			$g->data_sets[] = $bar_1;

			$g->set_x_labels($meses);
			$g->set_x_label_style( 10, '#000000', 2, 1 );
			$g->set_x_axis_steps( 10 );
			$g->set_x_legend( 'Meses ', 14,'#004381' );

			$g->bg_colour = '#FFFFFF';
			$g->set_tool_tip( '#key#<br>Mes: #x_label# <br>Cantidad: #tip#' );
			$g->set_y_max(ceil($maxval/$om));
			$g->y_label_steps(5);
			$g->set_y_legend('Ventas x '.number_format($om,0,'','.'), 16, '#004381' );
		} else
			$g->title( 'No existen ventas en el a&ntilde;o seleccionado','{font-size:18px; color: #d01f3c}');
		$g->bg_colour='#FFFFFF';
		echo utf8_encode($g->render());
	}

	function compras($id=''){
		if (empty($id)) return;
		$this->load->library('Graph');

		$codigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$id");
		$mSQL = "SELECT	MID(a.fecha,1,7) mes,
			SUM(a.cantidad*(b.tipo_doc='FC')) cventa,
			SUM(a.cantidad*(b.tipo_doc='NC')) cdevol,
			SUM(a.cantidad*if(b.tipo_doc='NC',-1,1)) cana,
			SUM(a.importe*(b.tipo_doc='FC')) mventa,
			SUM(a.importe*(b.tipo_doc='NC')) mdevol,
			SUM(a.importe*if(b.tipo_doc='NC',-1,1)) tota
		FROM itscst a JOIN scst b ON a.control=b.control
		WHERE a.codigo='$codigo' AND b.tipo_doc IN ('FC','NC') AND b.fecha >= CONCAT(MID(SUBDATE(curdate(),365),1,8),'01')
				AND  a.fecha <= b.actuali
		GROUP BY MID( b.fecha, 1,7 ) LIMIT 7  ";

		$maxval = 0;
		$query = $this->db->query($mSQL);
		$data_1=$data_2=$meses=array();
		foreach($query->result() as $row ){
			if ($row->cana>$maxval) $maxval=$row->cana;
			$meses[]   = $row->mes;
			$data_1[]  = $row->cana;
		}
		$om=1;while($maxval/$om>100) $om=$om*10;

		$bar_1 = new bar(75, '#9053A4');

		$bar_1->key('Compra',10);

		for($i=0;$i<count($data_1);$i++ ){
			$bar_1->add_data_tip($data_1[$i]/$om, graph::esc( number_format($data_1[$i],2,',','.')));
			$bar_1->links[]= site_url("/ventas/clientes/mensuales/$codigo/".$meses[$i]);
		}
		$g = new graph();
		$g->set_is_decimal_separator_comma(1);
		if($maxval > 0 ) {
			$g->title( 'Compras por Mes ','{font-size: 16px; color:#0F3054}' );
			$g->data_sets[] = $bar_1;

			$g->set_x_labels($meses);
			$g->set_x_label_style( 10, '#000000', 2, 1 );
			$g->set_x_axis_steps( 10 );
			$g->set_x_legend( 'Meses ', 14,'#004381' );

			$g->bg_colour = '#FFFFFF';
			$g->set_tool_tip( '#key#<br>Mes: #x_label# <br>Cantidad: #tip#' );
			$g->set_y_max(ceil($maxval/$om));
			$g->y_label_steps(5);
			$g->set_y_legend('Compras x '.number_format($om,0,'','.'), 16, '#004381' );
		} else
			$g->title( 'No existen ventas en el a&ntilde;o seleccionado','{font-size:18px; color: #d01f3c}');
		$g->bg_colour='#FFFFFF';
		echo utf8_encode($g->render());
	}

	// Qr del Inventario
	function sinvqr($id = 0 ){
		$id = intval($id);
		if($id<=0) return '';
		$this->load->library('qr');
		$reg = $this->datasis->damereg("SELECT codigo, descrip, barras, ficha FROM sinv WHERE id=${id}");
		header('Content-type: image/pnp');
		echo $this->qr->imgcode("Codigo: ".trim($reg['codigo'])."\n".trim($reg['descrip'])."\nBarras: ".trim($reg['barras']).trim($reg['ficha']) );
	}

	function verfoto(){
		$codigo = $this->input->post('codigo');
		$foto = '';

		if(!empty($codigo)){
			$dbcodigo = $this->db->escape($codigo);
			// Consultar la foto principal del producto
			$mSQL = "SELECT nombre FROM sinvfot WHERE codigo=${dbcodigo} ORDER BY principal DESC LIMIT 1";
			$query = $this->db->query($mSQL);

			if($query->num_rows() > 0){
				$row = $query->row();
				$nombre = $row->nombre;

				// Construir la URL completa de la imagen usando base_url
				// La ruta estándar es: base_url/uploads/inventario/Image/nombre
				$foto = base_url() . 'uploads/inventario/Image/' . $nombre;
			}
		}

		// Devolver en formato JSON
		header('Content-Type: application/json');
		echo json_encode(array('foto' => $foto));
	}

	function ibarras($id = 0, $alto=20){
		//error_reporting(0);
		$id = intval($id);
		if($id<=0) return '';
		require_once 'Image/Barcode2.php';
		$codigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$id");
		Image_Barcode2::draw($codigo, 'code128', 'png', true, $alto);
	}

	//******************************************************************
	//
	//
	//******************************************************************
	function desundecop(){
		$this->rapyd->load('dataedit');

		$script='';
		$arr= array( 'cdpactivo'=>'pactivo', 'cmarca'=>'marca', 'cunidad'=>'unidad' );

		foreach($arr as $campo=>$autocom){
			$script.= "
			$('#${campo}').autocomplete({
				appendTo: '#fedita',
				source: function( req, add){
					$.ajax({
						url:  '".site_url('ajax/buscasundecob/'.$autocom)."',
						type: 'POST', dataType: 'json', data: 'q='+req.term,
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$('#${campo}').val('');
									$('#${campo}descrip_val').text('');
								}else{
									$.each( data, function(i, val){ sugiere.push( val );} );
								}
								add(sugiere);
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$('#${campo}').val(ui.item.codigo);
					$('#${campo}descrip_val').text(ui.item.descrip);
				}
			});";
		}


		$do = new DataObject('sinv');
		$do->pointer('sc_unidad' ,'sc_unidad.codigo =sinv.cunidad' ,'sc_unidad.descrip  AS cunidaddescrip'  ,'left');
		$do->pointer('sc_pactivo','sc_pactivo.id=sinv.cpactivo','sc_pactivo.descrip AS cpactivodescrip' ,'left');
		$do->pointer('sc_marca'  ,'sc_marca.codigo  =sinv.cmarca'  ,'sc_marca.descrip   AS cmarcadescrip'   ,'left');

		$edit = new DataEdit('', $do);
		$edit->script($script,'modify');
		//$edit->on_save_redirect=false;

		//$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert', '_scpost_insert');
		$edit->post_process('update', '_scpost_update');
		$edit->post_process('delete', '_scpost_delete');
		$edit->pre_process('insert',  '_scpre_insert');
		$edit->pre_process('update',  '_scpre_update');
		$edit->pre_process('delete',  '_scpre_delete');

		$edit->mpps = new inputField('MPPS','mpps');
		$edit->mpps->rule      = 'max_length[20]';
		$edit->mpps->size      = 22;
		$edit->mpps->maxlength = 20;

		$edit->cpe = new inputField('CPE','cpe');
		$edit->cpe->rule      = 'max_length[20]';
		$edit->cpe->size      = 22;
		$edit->cpe->maxlength = 20;

		$edit->cdpactivo = new inputField('Prin. Act.','cdpactivo');
		$edit->cdpactivo->db_name = 'cpactivo';
		$edit->cdpactivo->rule = 'max_length[6]|integer';
		$edit->cdpactivo->size = 8;


		$edit->cpactivodescrip = new inputField('', 'cdpactivodescrip');
		$edit->cpactivodescrip->db_name = 'cpactivodescrip';
		$edit->cpactivodescrip->pointer = true;
		$edit->cpactivodescrip->type    = 'inputhidden';
		$edit->cpactivodescrip->in      = 'cdpactivo';

		$edit->dcomercial = new dropdownField('Destino Comercial','dcomercial');
		$edit->dcomercial->style='width:230px;';
		$edit->dcomercial->option('','Seleccionar');
		$edit->dcomercial->options('SELECT codigo, descrip FROM sc_dcomercial ORDER BY codigo');

		$edit->rubro = new dropdownField('Rubro','rubro');
		$edit->rubro->style='width:230px;';
		$edit->rubro->option('','Seleccionar');
		$edit->rubro->options('SELECT codigo, descrip FROM sc_rubro ORDER BY descrip');

		$edit->subrubro = new dropdownField('Sub Rubro','subrubro');
		$edit->subrubro->style='width:230px;';
		$edit->subrubro->option('','Seleccionar');
		$edit->subrubro->options('SELECT codigo, concat(codigo, " ", descrip) descrip FROM sc_subrubro ORDER BY codigo');

		$edit->cunidad = new inputField('Unidad Med.','cunidad');
		$edit->cunidad->rule='max_length[6]|integer';
		$edit->cunidad->size =8;

		$edit->cunidaddescrip = new inputField('', 'cunidaddescrip');
		$edit->cunidaddescrip->db_name     = 'cunidaddescrip';
		$edit->cunidaddescrip->pointer     = true;
		$edit->cunidaddescrip->type='inputhidden';
		$edit->cunidaddescrip->in = 'cunidad';

		$edit->cmarca = new inputField('Marca','cmarca');
		$edit->cmarca->rule='max_length[6]|integer';
		$edit->cmarca->size =8;

		$edit->cmarcadescrip = new inputField('', 'cmarcadescrip');
		$edit->cmarcadescrip->db_name     = 'cmarcadescrip';
		$edit->cmarcadescrip->pointer     = true;
		$edit->cmarcadescrip->type='inputhidden';
		$edit->cmarcadescrip->in = 'cmarca';

		$edit->cmaterial = new dropdownField('Material','cmaterial');
		$edit->cmaterial->style='width:230px;';
		$edit->cmaterial->option('','Seleccionar');
		$edit->cmaterial->options('SELECT codigo,  descrip FROM sc_material ORDER BY descrip');

		$edit->cforma = new dropdownField('Forma','cforma');
		$edit->cforma->style = 'width:230px;';
		$edit->cforma->option('','Seleccionar');
		$edit->cforma->options('SELECT codigo, descrip FROM sc_forma ORDER BY descrip');

		$edit->fracci = new inputField('Cantidad','fracci');
		$edit->fracci->rule='max_length[6]|numeric';
		$edit->fracci->css_class='inputnum';
		$edit->fracci->size =8;

		$edit->build();

		$script= '';

		$data['content'] = $edit->output;
		$this->load->view('jqgrid/ventanajq', $data);

	}

	function _scpre_insert($do){
		return true;
	}

	function _scpre_update($do){
		return true;
	}

	function _scpre_delete($do){
		return true;
	}

function _scpost_insert($do)
	{
		$exhibicion = $this->input->post('exhibicion');

		if (trim($exhibicion) === '') {
			$do->set('exhibicion', null);
		}
		$primary = implode(',', $do->pk);
		logusu($do->table, "Creo $this->tits $primary ");
	}


		function _scpost_update($do)
	{


		$exhibicion = $this->input->post('exhibicion');


		if (trim($exhibicion) === '') {
			$do->set('exhibicion', null);
		}

		$primary = implode(',', $do->pk);
		logusu($do->table, "Modifico $this->tits $primary ");
	}

	function _scpost_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	//******************************************************************
	// Forma de Marcas
	//
	function marcaform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('ID');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
			)
		);

		$grid->addField('marca');
		$grid->label('Marca');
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
		$grid->setHeight('240');

		$grid->setUrlget(site_url('inventario/marc/getdata/'));
		$grid->setUrlput(site_url('inventario/marc/setdata/'));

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
	// Forma para Unidades
	//
	function uniform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('unidades');
		$grid->label('Nombre');
		$grid->params(array(
			'width'       => 180,
			'editable'    => 'true',
			'edittype'    => "'text'",
			'editrules'   => '{required:true}'
		));

		$grid->showpager(true);
		$grid->setViewRecords(true);
		$grid->setWidth('250');
		$grid->setHeight('240');

		$grid->setUrlget(site_url('inventario/unidad/getdata/'));
		$grid->setUrlput(site_url('inventario/unidad/setdata/'));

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
	// Barras Adicionles
	//
	function barrasform( $id = 0 ){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('ID');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('suplemen');
		$grid->label('Barra Adicional');
		$grid->params(array(
			'width'       => 150,
			'editable'    => 'true',
			'edittype'    => "'text'",
			'editrules'   => '{required:true}'
		));

		$grid->addField('cantidad');
		$grid->label('Cant');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		#show paginator
		$grid->showpager(true);
		$grid->setViewRecords(true);
		$grid->setWidth('200');
		$grid->setHeight('180');

		$grid->setUrlget(site_url('inventario/sinv/getbarras')."/$id");
		$grid->setUrlput(site_url('inventario/sinv/setbarras')."/$id");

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
		';


		//$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

/*
	OJO
	BUSCAR COMO COLOCAR UN ALERT CON EL RESULTADO DE GUARDAR
*/

	}


	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getbarras( $id = 0 ){
		$grid       = $this->jqdatagrid;
		if( $id == 0 ){ echo ''; return; }
		$codigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$id");
		$mWHERE = $grid->geneTopWhere('barraspos');
		$mWHERE[] = array('', 'codigo', $codigo, '' );
		$response   = $grid->getData('barraspos', array(array()), array(), false, $mWHERE, 'suplemen' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Guarda la Informacion
	//
	function setbarras( $mid = 0 ){
		$mid = $this->uri->segment($this->uri->total_segments());
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;
		$codigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$mid");

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check  = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM barraspos WHERE suplemen=".$this->db->escape($data['suplemen'])));
				$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinv      WHERE barras=".$this->db->escape($data['suplemen'])));
				$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinv      WHERE alterno=".$this->db->escape($data['suplemen'])));
				if ( $check == 0 ){
					$data['codigo'] = $codigo;
					$this->db->insert('barraspos', $data);
					logusu('BARRASPOS',"Barra '".$codigo.' => '.$data['suplemen']."' INCLUIDA");
					echo 'Barra adicional agregada';
				} else
					echo 'Ya existe un registro con esa barra';
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'edit') {
			$check = $this->datasis->dameval("SELECT count(*) FROM barraspos WHERE id <> $id AND suplemen=".$this->db->escape($data['suplemen']));
			$check += $this->datasis->dameval("SELECT count(*) FROM sinv     WHERE barras=".$this->db->escape($data['suplemen']));
			$check += intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinv      WHERE alterno=".$this->db->escape($data['suplemen'])));
			if ( $check == 0 ){
				$this->db->where("id", $id);
				$this->db->update('barraspos', $data);
				logusu('BARRASPOS',"Barra Adicional  ".$codigo.'=>'.$data['suplemen']." MODIFICADO");
				echo "Codigo $codigo => ".$data['suplemen']." Modificado";
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'del') {
			$this->db->query("DELETE FROM barraspos WHERE id=$id ");
			logusu('BARRASPOS',"Barra adicional $id ELIMINADA");
			echo "Codigo Adicional Eliminado Eliminado";
		};
	}


	//******************************************************************
	// Aplicaciones
	//
	function aplicaform( $id = 0 ){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('ID');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('aplica');
		$grid->label('Aplicacion');
		$grid->params(array(
			'width'       => 150,
			'editable'    => 'true',
			'edittype'    => "'text'",
			'editrules'   => '{required:true}'
		));

		#show paginator
		$grid->showpager(true);
		$grid->setViewRecords(true);
		$grid->setWidth('200');
		$grid->setHeight('180');

		$grid->setUrlget(site_url('inventario/sinv/getaplica')."/$id");
		$grid->setUrlput(site_url('inventario/sinv/setaplica')."/$id");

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
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}


	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getaplica(){
		$grid       = $this->jqdatagrid;
		$mWHERE = $grid->geneTopWhere('sinvapli');
		$response   = $grid->getData('sinvapli', array(array()), array(), false, $mWHERE, 'aplica' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Guarda la Informacion
	//
	function setaplica(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check  = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinvapli WHERE aplica=".$this->db->escape($data['aplica'])));
				if ( $check == 0 ){
					$this->db->insert('sinvapli', $data);
					logusu('SINVAPLI',"Aplicacion ".$data['aplica']."' INCLUIDA");
					echo 'Area agregada';
				} else
					echo 'Ya existe un registro con esa aplicacion';
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'edit') {
			$check = $this->datasis->dameval("SELECT count(*) FROM sinvapli WHERE id <> $id AND aplica=".$this->db->escape($data['aplica']));
			if ( $check == 0 ){
				$this->db->where("id", $id);
				$this->db->update('sinvapli', $data);
				logusu('SINVAPLI',"Aplicacion ".$data['aplica']." MODIFICADO");
				echo $data['aplica']." Modificado";
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'del') {
			$this->db->query("DELETE FROM sinvapli WHERE id=$id ");
			logusu('SINVAPLI',"Aplicacion $id ELIMINADA");
			echo "Aplicacion Eliminada";
		};
	}

	//******************************************************************
	// AREAS
	//
	function areaform( $id = 0 ){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('ID');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('area');
		$grid->label('Area');
		$grid->params(array(
			'width'       => 150,
			'editable'    => 'true',
			'edittype'    => "'text'",
			'editrules'   => '{required:true}'
		));

		#show paginator
		$grid->showpager(true);
		$grid->setViewRecords(true);
		$grid->setWidth('200');
		$grid->setHeight('180');

		$grid->setUrlget(site_url('inventario/sinv/getarea')."/$id");
		$grid->setUrlput(site_url('inventario/sinv/setarea')."/$id");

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
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}


	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getarea(){
		$grid       = $this->jqdatagrid;
		$mWHERE = $grid->geneTopWhere('sinvarea');
		$response   = $grid->getData('sinvarea', array(array()), array(), false, $mWHERE, 'area' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Guarda la Informacion
	//
	function setarea(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check  = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinvarea WHERE area=".$this->db->escape($data['area'])));
				if ( $check == 0 ){
					$this->db->insert('sinvarea', $data);
					logusu('SINVAREA',"Area  ".$data['area']."' INCLUIDA");
					echo 'Area agregada';
				} else
					echo 'Ya existe un registro con esa area';
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'edit') {
			$check = $this->datasis->dameval("SELECT count(*) FROM sinvarea WHERE id <> $id AND area=".$this->db->escape($data['area']));
			if ( $check == 0 ){
				$this->db->where("id", $id);
				$this->db->update('sinvarea', $data);
				logusu('SINVAREA',"Aplicacion ".$data['area']." MODIFICADO");
				echo $data['area']." Modificado";
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'del') {
			$this->db->query("DELETE FROM sinvarea WHERE id=$id ");
			logusu('SINVAREA',"Area $id ELIMINADA");
			echo "Area Eliminada";
		};
	}

	//******************************************************************
	// Forma para Principios activos
	//
	function pactivosform( $id = 0){
		$grid  = new $this->jqdatagrid;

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

		$grid->addField('codigo');
		$grid->label('Cod');
		$grid->params(array(
			//'hidden'      => 'true',
			'editable'    => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('descrip');
		$grid->label('Nombre');
		$grid->params(array(
			'width'       => 180,
			'editable'    => 'true',
			'edittype'    => "'text'",
			'editrules'   => '{required:true}'
		));

		#show paginator
		$grid->showpager(true);
		$grid->setViewRecords(true);
		$grid->setWidth('330');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('inventario/sinv/pagetdata'));
		$grid->setUrlput(site_url('inventario/sinv/pasetdata'));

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
	function pagetdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sc_pactivo');

		$response   = $grid->getData('sc_pactivo', array(array()), array(), false, $mWHERE, 'descrip' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Guarda la Informacion
	//
	function pasetdata(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$codigo = $this->input->post('codigo');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = 'nombre';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		//unset($data['codigo']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM sc_pactivo WHERE descrip=".$this->db->escape($data['nombre']));
				if ( $check == 0 ){
					$this->db->insert('sc_pactivo', $data);
					echo "Principio Agregado";
					logusu('PACTIVO',"Registro '".$data['descrip']."' INCLUIDO");
				} else
					echo "Ya existe un registro con ese ${mcodp}";
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'edit') {
			$nombre  = $data['descrip'];
			$this->db->where("id", $id);
			$this->db->update('sc_pactivo', $data);
			logusu('PACTIVO',"Principio Activo  ".$nombre." MODIFICADO");
			echo "${nombre} Modificado";

		} elseif($oper == 'del') {
			$check =  $this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE cpactivo='${id}'");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene inventario asociado";
			} else {
				$this->db->simple_query("DELETE FROM sc_pactivo WHERE id=${id}");
				logusu('PACTIVO',"Registro ${codigo} ELIMINADO");
				echo 'Principio Activo Eliminado';
			}
		};
	}

	function actdesc(){
		$error=0;
		$ids=$this->input->post('ids');
		if(is_array($ids)){
			foreach($ids as $id){
				$id=intval($id);
				if($id>0){
					$mSQL="UPDATE sinv SET activo=IF(activo='S','N','S') WHERE id=${id}";
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){
						memowrite($mSQL,'sinv'); $error++;
					}else{
						$row=$this->datasis->damerow("SELECT codigo, activo FROM sinv WHERE id=${id}");
						if(!empty($row)){
							$data= array(
								'codigo'  => $row['codigo'],
								'usuario' => $this->secu->usuario(),
								'fecha'   => date('Y-m-d H:i:s'),
								'activo'  => $row['activo']
							);
							$sql = $this->db->insert_string('sinvactiva', $data);
							$this->db->simple_query($sql);

							logusu('sinv','Registro '.$row['codigo'].' Activo:'.$row['activo'].' MODIFICADO');
						}
					}
				}
			}
		}
		if($error>0){
			echo 'Hubo problemas en la operacion';
		}
	}


	//******************************************************************
	// Para realizar auditorias de inventario
	function sinvaudit(){
		$error     = 0;
		$arr_sinvs = $this->input->post('sinvs');
		if(is_array($arr_sinvs)){
			$corte = date('Y-m-d H:i:s');
			foreach($arr_sinvs as $id_sinv){
				$sql="SELECT a.codigo, a.descrip ,SUM(b.existen) AS existen FROM sinv AS a JOIN itsinv AS b ON a.codigo=b.codigo WHERE a.id=${id_sinv}";
				$rowval = $this->datasis->damerow($sql);
				if(empty($rowval)){
					continue;
				}

				$data = array();
				$data['id_sinv'] = $id_sinv;
				$data['status']  = 'P';
				$data['codigo']  = $rowval['codigo'];
				$data['descrip'] = $rowval['descrip'];
				$data['corte']   = $corte;
				$data['existen'] = $rowval['existen'];
				$data['usuario'] = $this->session->userdata('usuario');
				$dbcodigo = $this->db->escape($rowval['codigo']);

				$mSQL = $this->db->insert_string('sinvaudit', $data);
				$ban=$this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'sinv'); $error++;}
				$id_sinvaudit = $this->db->insert_id();
				$treparto = 0;
				$texisten = 0;

				$sql="SELECT
				c.ubica AS alma,COALESCE(b.existen,0) AS existen
				FROM sinv AS a
				JOIN itsinv AS b ON a.codigo=b.codigo AND a.id=${id_sinv}
				RIGHT JOIN caub AS c ON b.alma=c.ubica
				WHERE c.invfis='N' AND c.gasto='N'";
				$query = $this->db->query($sql);
				if ($query->num_rows() > 0){
					foreach ($query->result() as $row){
						$mSQL="SELECT SUM(IF(a.tipo_doc='F',1,-1)*b.cana) AS cana
						FROM sfac AS a
						JOIN sitems AS b ON a.numero=b.numa AND a.tipo_doc=b.tipoa
						LEFT JOIN sfac AS c ON a.tipo_doc='D' AND c.tipo_doc='F' AND a.factura=c.numero
						WHERE b.codigoa=${dbcodigo}
						AND a.reparto+COALESCE(c.reparto,0)=0 AND a.referen<>'P'";
						$reparto = floatval($this->datasis->dameval($mSQL));

						$data=array();
						$data['id_sinvaudit']= $id_sinvaudit ;
						$data['almacen']     = $row->alma;
						$data['existen']     = $row->existen;
						$data['pendiente']   = $reparto;
						$data['contado']     = null;

						$treparto += $reparto;
						$texisten += $row->existen;

						$mSQL = $this->db->insert_string('itsinvaudit', $data);
						$ban=$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'sinv'); $error++;}
					}
				}
			}

			$this->db->where('id', $id_sinvaudit );
			$this->db->update('sinvaudit', array('pendiente'=>$treparto,'existen'=>$texisten));

			echo 'Auditoria creada';
		}
	}

	//******************************************************************
	// Generar listas
	function sinvlistai(){
		$error     = 0;
		$arr_sinvs = $this->input->post('sinvs');
		if(is_array($arr_sinvs)){
			$corte = date('Y-m-d H:i:s');
			foreach($arr_sinvs as $id_sinv){
				$sql="SELECT a.codigo, a.descrip ,SUM(b.existen) AS existen FROM sinv AS a JOIN itsinv AS b ON a.codigo=b.codigo WHERE a.id=${id_sinv}";
				$rowval = $this->datasis->damerow($sql);
				if(empty($rowval)){
					continue;
				}
				$data = array();
				$data['id_sinv'] = $id_sinv;
				$data['status']  = 'P';
				$data['codigo']  = $rowval['codigo'];
				$data['descrip'] = $rowval['descrip'];
				$data['corte']   = $corte;
				$data['existen'] = $rowval['existen'];
				$data['usuario'] = $this->session->userdata('usuario');
				$dbcodigo = $this->db->escape($rowval['codigo']);

				$mSQL = $this->db->insert_string('sinvaudit', $data);
				$ban=$this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'sinv'); $error++;}
				$id_sinvaudit = $this->db->insert_id();
				$treparto = 0;
				$texisten = 0;

				$sql="SELECT
				c.ubica AS alma,COALESCE(b.existen,0) AS existen
				FROM sinv AS a
				JOIN itsinv AS b ON a.codigo=b.codigo AND a.id=${id_sinv}
				RIGHT JOIN caub AS c ON b.alma=c.ubica
				WHERE c.invfis='N' AND c.gasto='N'";
				$query = $this->db->query($sql);
				if ($query->num_rows() > 0){
					foreach ($query->result() as $row){
						$mSQL="SELECT SUM(IF(a.tipo_doc='F',1,-1)*b.cana) AS cana
						FROM sfac AS a
						JOIN sitems AS b ON a.numero=b.numa AND a.tipo_doc=b.tipoa
						LEFT JOIN sfac AS c ON a.tipo_doc='D' AND c.tipo_doc='F' AND a.factura=c.numero
						WHERE b.codigoa=${dbcodigo}
						AND a.reparto+COALESCE(c.reparto,0)=0 AND a.referen<>'P'";
						$reparto = floatval($this->datasis->dameval($mSQL));

						$data=array();
						$data['id_sinvaudit']= $id_sinvaudit ;
						$data['almacen']     = $row->alma;
						$data['existen']     = $row->existen;
						$data['pendiente']   = $reparto;
						$data['contado']     = null;

						$treparto += $reparto;
						$texisten += $row->existen;

						$mSQL = $this->db->insert_string('itsinvaudit', $data);
						$ban=$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'sinv'); $error++;}
					}
				}
			}

			$this->db->where('id', $id_sinvaudit );
			$this->db->update('sinvaudit', array('pendiente'=>$treparto,'existen'=>$texisten));

			echo 'Auditoria creada';
		}
	}


	//******************************************************************
	// Forma de Grupos
	//
	function subicaform(){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';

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

		$grid->addField('ubica');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:9, maxlength: 9 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('490');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('inventario/sinv/subicaget'));
		$grid->setUrlput(site_url('inventario/sinv/subicaset'));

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

		$msalida .= '</script>';
		$msalida .= '<div class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function subicaget(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sinvubica');
		$response   = $grid->getData('sinvubica', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Guarda los cambios
	//
	function subicaset(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'ubica';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinvubica WHERE ubica=".$this->db->escape($data['ubica'])));
				if($check == 0){
					$this->db->insert('sinvubica', $data);
					echo 'Registro Agregado';

					logusu('SINVUBICA','Registro '.$data['descrip'].' INCLUIDO');
				}else{
					echo "Ya existe una ubicacion con ese codigo";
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
			$this->db->update('sinvubica', $data);

			logusu('sinvubica','Ubicacion '.$nuevo.' MODIFICADO');
			echo $nuevo." Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			$this->db->delete('sinvubica', $id);

			logusu('sinvubica',"Registro ELIMINADO");
			echo 'Registro Eliminado';
		}
	}


	//******************************************************************
	// Forma de Grupos
	//
	function lotesform($id = 0){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';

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

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			//'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$mSQL   = 'SELECT TRIM(ubica) AS c, TRIM(ubides) AS l FROM caub WHERE gasto=\'N\' AND invfis=\'N\' ORDER BY ubica';
		$amarca = $this->datasis->llenajqselect($mSQL, true);
		$grid->addField('alma');
		$grid->label('Almac&eacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 210,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: '.$amarca.',  style:"width:190px"}',
			'stype'         => "'text'",
		));


		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('vence');
		$grid->label('Vencimiento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('existen');
		$grid->label('Existencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); } }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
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
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('600');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('inventario/sinv/lotesget')."/$id");
		$grid->setUrlput(site_url('inventario/sinv/lotesset')."/$id");

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '

		var editOptions = {
			keys: true,
			successfunc: function () {
				var $self = $(this);
				setTimeout(function () { $self.trigger("reloadGrid"); }, 50);
			}
		};

		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,reloadAfterSubmit:true
			,pgtext: null, pgbuttons: false, rowList:[]
		});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= '</script>';
		$msalida .= '<div class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function lotesget($id = 0){
		$grid = $this->jqdatagrid;
		if( $id == 0 ){ echo ''; return; }
		$codigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=$id");
		$mWHERE = $grid->geneTopWhere('lotesinv');
		$mWHERE[] = array('', 'codigo', $codigo, '' );

		$response   = $grid->getData('lotesinv', array(array()), array(), false, $mWHERE, 'vence', 'DESC' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Guarda los cambios
	//
	function lotesset($sinvid=0){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'lote';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			$sinvid = intval($sinvid);
			$codigo = $this->datasis->dameval("SELECT codigo FROM sinv WHERE id=${sinvid}");
			if(empty($codigo)) return false;
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM lotesmov WHERE lote=".$this->db->escape($data['lote'])));
				if($check == 0){
					$data['codigo']=$codigo;
					$this->db->insert('lotesinv', $data);
					echo 'Registro Agregado';
					logusu('lotesinv','Lote'.$data['lote'].' INCLUIDO, Codigo: '.$codigo);
				}else{
					echo "Ya existe una ubicacion con ese codigo";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id <= 0){
				return false;
			}
			$nuevo  = $data[$mcodp];
			unset($data['codigo']);
			unset($data['alma']);
			//unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('lotesinv', $data);

			logusu('lotesinv','Lote '.$nuevo.' MODIFICADO');
			echo $nuevo." Modificada";
		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
				//cambios lote aqui
			$nuevo  = $data[$mcodp];
			unset($data['id']);
			$this->db->where('id', $id);
			$this->db->delete('lotesinv', $data);

			logusu('lotesinv',"Registro ELIMINADO");
			echo 'Registro Eliminado';
		}
	}

	//**************************************************************
	//Crea monecam y mone en caso de no existir
	//
	function creamone(){
		if(!$this->db->table_exists('mone')){
			$mSQL="CREATE TABLE `mone` (
				`moneda` CHAR(3) NOT NULL DEFAULT '',
				`descrip` VARCHAR(20) NULL DEFAULT NULL,
				`base` CHAR(1) NULL DEFAULT NULL,
				`cambio` DECIMAL(12,6) NULL DEFAULT NULL,
				`cambiobs` DECIMAL(13,6) NULL DEFAULT NULL,
				`fechacot` DATE NULL DEFAULT NULL,
				`activo` CHAR(1) NULL DEFAULT 'S',
				`simbolo` VARCHAR(5) NULL DEFAULT NULL,
				`omision` CHAR(1) NULL DEFAULT 'N',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `moneda` (`moneda`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('monecam')){
			$mSQL="CREATE TABLE `monecam` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`fecha` DATETIME NULL DEFAULT NULL,
				`moneorg` CHAR(3) NULL DEFAULT NULL,
				`moneda` CHAR(3) NULL DEFAULT NULL,
				`cambio` DECIMAL(18,2) NULL DEFAULT NULL,
				`oficial` DECIMAL(18,2) NULL DEFAULT NULL,
				`referencia` DECIMAL(18,2) NULL DEFAULT NULL,
				`usuario` CHAR(12) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `fecha_moneorg_moneda` (`fecha`, `moneorg`, `moneda`)
			)
			COLLATE='utf8_general_ci'";
			$this->db->query($mSQL);
		}


		$campos=$this->db->list_fields('monecam');
		if(!in_array('oficial',   $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN oficial DECIMAL(18,2)    NULL DEFAULT NULL AFTER cambio");
		if(!in_array('referencia',$campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN referencia DECIMAL(18,2) NULL DEFAULT NULL AFTER oficial");
		if(!in_array('estampa',   $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN estampa DATETIME         NULL DEFAULT CURRENT_TIMESTAMP AFTER usuario");
		if(!in_array('mercado1',  $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN mercado1 DECIMAL(18,2) NULL DEFAULT NULL AFTER referencia");
		if(!in_array('mercado2',  $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN mercado2 DECIMAL(18,2) NULL DEFAULT NULL AFTER mercado1");
		if(!in_array('mercado3',  $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN mercado3 DECIMAL(18,2) NULL DEFAULT NULL AFTER mercado2");
		if(!in_array('mercado4',  $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN mercado4 DECIMAL(18,2) NULL DEFAULT NULL AFTER mercado3");

		$campos=$this->db->list_fields('mone');
		if(!in_array('activo',$campos))  $this->db->query("ALTER TABLE `mone` ADD COLUMN `activo` CHAR(1) NULL DEFAULT 'S' AFTER `fechacot`");
		if(!in_array('simbolo',$campos)) $this->db->query("ALTER TABLE `mone` ADD COLUMN `simbolo` VARCHAR(5) NULL DEFAULT NULL AFTER `activo`");
		if(!in_array('omision',$campos)) $this->db->query("ALTER TABLE `mone` ADD COLUMN `omision` CHAR(1) NULL DEFAULT 'N'");


		if(!in_array('id',$campos)){
			foreach(array('banc','bmov','bres','bsal','gseragr','gserchi') as $table){
				$this->db->query("ALTER TABLE `${table}` CHANGE COLUMN `moneda` `moneda` CHAR(3) NULL DEFAULT NULL");
				$this->db->query("UPDATE `${table}` SET moneda='USD' WHERE moneda='U$'");
				$this->db->query("UPDATE `${table}` SET moneda='VES' WHERE moneda='Bs'");
				$this->db->query("UPDATE `${table}` SET moneda='ESP' WHERE moneda='PE'");
			}

			$this->db->query("ALTER TABLE `mone` CHANGE COLUMN `moneda` `moneda` CHAR(3) NOT NULL DEFAULT '' FIRST");
			$this->db->simple_query('ALTER TABLE `mone` DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE `mone` ADD UNIQUE INDEX moneda (moneda)');
			$this->db->query('ALTER TABLE `mone` ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');

			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('VES', 'Bolivares'      , 'S','Bs','S','S')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('USD', 'US Dollar'      , 'S','$' ,'S','N')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('COP', 'Peso Colombiano', 'S','$' ,'S','N')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('EUR', 'Euro'           , 'S','€' ,'N','N')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('BRL', 'Real brasilero' , 'S','R$','N','N')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('ESP', 'Peseta'         , 'S','Pt','N','N')");
			$this->db->query("DELETE FROM `mone` WHERE  `moneda` IN ('PE','U$','Bs')");
		}



		$campos=$this->db->list_fields('sfpa');
		if(!in_array('moneda',$campos)){
			$this->db->query("ALTER TABLE `sfpa` ADD COLUMN `moneda` CHAR(3) NULL DEFAULT 'VES' AFTER `cuentach`, ADD COLUMN `montodiv` DECIMAL(18,2) NULL AFTER `moneda`");
		}

	}


	//******************************************************************
	//
	function instalar(){
		$this->db->query("ALTER TABLE sinv MODIFY grupo CHAR(6)");
		$this->db->query("ALTER TABLE sinv MODIFY linea CHAR(4)");

		//Aumento de precios MLAB
		$mSQL 	= "SELECT COUNT(*) FROM tmenus WHERE modulo LIKE '%sinv%' AND proteo='auprecb'";
		$sql	= floatval($this->datasis->dameval($mSQL));
		if($sql==0){
			$mSQL = "INSERT INTO `tmenus` (`modulo`, `secu`, `titulo`, `mensaje`, `ejecutar`, `wejecutar`, `proteo`)
			VALUES ('SINVOTR', 10, 'Aumento Barinas', 'Aumento Barinas', '', '', 'auprecb')";
			$this->db->query($mSQL);
		}

		//Muestra kardex nuevo
		$this->datasis->traevalor('KARDEXN','(S/N)Usa kardex nuevo');

		if(!$this->db->table_exists('sfacnte')){
			$mSQL = "
				CREATE TABLE `sfacnte` (
					`origen` VARCHAR(10) NOT NULL COMMENT 'origen' COLLATE 'utf8mb3_general_ci',
					`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
					`fecha` DATE NULL DEFAULT NULL,
					`hora` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`fdespacha` DATE NULL DEFAULT NULL,
					`cod_cli` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`codigo` VARCHAR(15) NOT NULL DEFAULT '' COMMENT 'codigo del articulo' COLLATE 'utf8mb3_general_ci',
					`almacen` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`desca` VARCHAR(50) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
					`vendedor` CHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`tipo` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`grupo` VARCHAR(4) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`linea` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`depto` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`marca` VARCHAR(22) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`grupocli` VARCHAR(4) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`zona` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`ciudad` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`socio` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`referen` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`prov1` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`clase` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`exord` DECIMAL(12,0) NULL DEFAULT NULL,
					`existen` DECIMAL(12,0) NULL DEFAULT NULL,
					`cana` DECIMAL(22,4) NULL DEFAULT '0.0000' COMMENT 'cantidad productos',
					`preciod` DECIMAL(22,4) NULL DEFAULT '0.0000' COMMENT 'preico unidad $',
					`imported` DECIMAL(22,4) NULL DEFAULT '0.0000' COMMENT 'preico unidad $',
					`mostradod` DECIMAL(22,4) NULL DEFAULT '0.0000' COMMENT 'preico unidad $',
					`peso` DECIMAL(22,4) NULL DEFAULT '0.0000' COMMENT 'peso unitario',
					`pesototal` DECIMAL(22,4) NULL DEFAULT '0.0000' COMMENT 'peso total venta',
					`costo` DECIMAL(30,6) NULL DEFAULT NULL,
					`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
					`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					PRIMARY KEY (`id`) USING BTREE)
					COLLATE='latin1_swedish_ci'
					ENGINE=MyISAM
			";

			$this->db->query($mSQL);
		}

		//Agrega lote al grid
		$mSQL = 'SELECT COUNT(*) FROM jqgrid WHERE tabla="sinv" AND campo="lote"';
		$lote = $this->datasis->dameval($mSQL);
		if($lote==0){
			$mSQL = "INSERT INTO `jqgrid` (`tabla`, `campo`, `orden`, `label`, `search`, `editable`, `align`, `edittype`, `width`, `editrules`, `editoptions`)
					VALUES
					('sinv', 'lote', 4, 'Lote', 'true', 'false', '\'center\'', '\'text\'', '40', '{ required:true}', '{ size:4, maxlength: 4 }');";
			$this->db->query($mSQL);
		}

			//Agrega campo exhibicion
		$mSQL = 'SELECT COUNT(*) FROM jqgrid WHERE tabla="sinv" AND campo="exhibicion"';
		$lote = $this->datasis->dameval($mSQL);
		if ($lote == 0) {
			$mSQL = "INSERT INTO `jqgrid` (`tabla`, `campo`, `orden`, `label`, `search`, `editable`, `align`, `edittype`, `width`, `editrules`, `editoptions`)
					VALUES
					('sinv', 'exhibicion', 3, 'Exhibicion', 'true', 'false', '\'center\'', '\'text\'', '50', '{ required:true}', '{ size:15, maxlength: 5 }');";
			$this->db->query($mSQL);
		}


		//Permite codigo con caracteres especiales
		$this->datasis->traevalor('SINVCARACTESPE','(S/N)Permite crear codigos con caracteres especiales');

		$campos=$this->db->list_fields('sinvfot');
		if(!in_array('principal',$campos)){
			$this->db->simple_query("ALTER TABLE sinvfot ADD COLUMN `principal` CHAR(3) NOT NULL DEFAULT 'S'");
		}

		//**************************************************************
		//Crea monecam y mone en caso de no existir y la agrega al menu
		//
		if(!$this->db->table_exists('mone') || !$this->db->table_exists('monecam')){
			$this->creamone();
		}
		$mSQL=$this->datasis->dameval("SELECT ejecutar FROM intramenu WHERE ejecutar='finanzas/mone'");
		if(empty($mSQL)){
			$data=array('modulo'    => '599',
						'titulo'    => 'Monedas',
						'mensaje'   => 'Monedas',
						'panel'     => 'TESORERIA',
						'ejecutar'  => 'finanzas/mone',
						'target'    => 'popu',
						'visible'   => 'S',
						'pertenece' => '5',
						'ancho'     => '650',
						'alto'      => '600');
			$this->db->insert('intramenu',$data);
		}
		//
		//**************************************************************

		//**************************************************************
		//Funcion llevar los productos que estan en Bs a dolares
		//
		$mSQL=$this->datasis->dameval("SELECT proteo FROM tmenus WHERE modulo='SINVOTR' AND proteo='cambiomoneda'");
		if(empty($mSQL)){
			$data=array('modulo'  => 'SINVOTR',
						'secu'    => 0,
						'titulo'  => 'Cambio de Moneda',
						'mensaje' => 'Cambia la moneda de los productos',
						'proteo'  => 'cambiomoneda');
			$this->db->insert('tmenus',$data);
		}
		//
		//**************************************************************


		$fields = $this->db->field_data('sinv');
		foreach ($fields as $field){
			// Dolar con 4 decimales para
			if($field->name=='dolar' && $field->max_length<6)  $this->db->simple_query('ALTER TABLE sinv CHANGE COLUMN dolar dolar DECIMAL(13,4) NULL DEFAULT NULL AFTER activo');
			$campos[]=$field->name;
		}

		if (!in_array('id',$campos)){
			$mSQL='ALTER TABLE `sinv` DROP PRIMARY KEY';
			$this->db->simple_query($mSQL);
			$mSQL='ALTER TABLE `sinv` ADD UNIQUE `codigo` (`codigo`)';
			$this->db->simple_query($mSQL);
			$mSQL='ALTER TABLE sinv ADD id INT AUTO_INCREMENT PRIMARY KEY';
			$this->db->simple_query($mSQL);
		}

		if(!$this->datasis->iscampo('formatos','tcpdf')){
			$this->db->simple_query('ALTER TABLE formatos ADD COLUMN tcpdf TEXT NULL COMMENT "Formas TCPDF"');
		}

		if(!in_array('url',     $campos)) $this->db->query('ALTER TABLE sinv ADD COLUMN url      VARCHAR(200) NULL COMMENT "Pagina Web"');
		if(!in_array('ficha',   $campos)) $this->db->query('ALTER TABLE sinv ADD COLUMN ficha    TEXT         NULL COMMENT "Ficha Tecnica"');
		if(!in_array('maxven',  $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN maxven   INT(10)      NULL DEFAULT '0' COMMENT 'Maximo de venta', ADD COLUMN `minven` INT(10) NULL DEFAULT '0' COMMENT 'Minimo de venta' AFTER `maxven`");
		if(!in_array('premin',  $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN premin   CHAR(1)      NULL DEFAULT '0' COMMENT 'Precio Minimo de Venta' ");
		if(!in_array('vnega',   $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN vnega    CHAR(1)      NULL DEFAULT 'S' COMMENT 'Permitir Venta Negativa' ");
		if(!in_array('etiqueta',$campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN etiqueta CHAR(1)      NULL DEFAULT 'N' COMMENT 'Emitir Etiqueta' ");
		if(!in_array('conjunto',$campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN conjunto VARCHAR(5)   NULL COMMENT 'Conjunto de productos' ");

		//**************************************************************
		//Anclaje
		//
		if(!in_array('anclaje', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN anclaje VARCHAR(1)   NULL DEFAULT 'N' COMMENT 'Conjunto de productos' ");
		//
		//**************************************************************

		//**************************************************************
		//Campos para dolarizacion
		//
		if(!in_array('preciod1', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN preciod1 DECIMAL(19,4) NOT NULL COMMENT 'Precio1 dolar'");
		if(!in_array('preciod2', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN preciod2 DECIMAL(19,4) NOT NULL COMMENT 'Precio2 dolar'");
		if(!in_array('preciod3', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN preciod3 DECIMAL(19,4) NOT NULL COMMENT 'Precio3 dolar'");
		if(!in_array('preciod4', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN preciod4 DECIMAL(19,4) NOT NULL COMMENT 'Precio4 dolar'");

		if(!in_array('based1', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN based1 DECIMAL(19,4) NOT NULL COMMENT 'base1 dolar'");
		if(!in_array('based2', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN based2 DECIMAL(19,4) NOT NULL COMMENT 'base2 dolar'");
		if(!in_array('based3', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN based3 DECIMAL(19,4) NOT NULL COMMENT 'base3 dolar'");
		if(!in_array('based4', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN based4 DECIMAL(19,4) NOT NULL COMMENT 'base4 dolar'");

		if(!in_array('ultimod',    $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN ultimod   DECIMAL(19,4) NOT NULL COMMENT 'ultimo dolar'");
		if(!in_array('pondd',      $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN pondd     DECIMAL(19,4) NOT NULL COMMENT 'ponderado dolar'");
		if(!in_array('dolar',      $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN dolar DECIMAL(19,4) NOT NULL COMMENT 'standard dolar'");
		if(!in_array('standard',   $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN standard DECIMAL(19,2) NOT NULL COMMENT 'standard bs'");
		if(!in_array('cotizacion', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN cotizacion  DECIMAL(19,2) NOT NULL COMMENT 'Precio cotizacion Bs'");
		if(!in_array('cotizaciond',$campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN cotizaciond DECIMAL(19,4) NOT NULL COMMENT 'Precio cotizacion dolares'");


		if(!in_array('preprod1', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN preprod1 DECIMAL(19,4) NOT NULL COMMENT ''");
		if(!in_array('preprod2', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN preprod2 DECIMAL(19,4) NOT NULL COMMENT ''");
		if(!in_array('preprod3', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN preprod3 DECIMAL(19,4) NOT NULL COMMENT ''");
		if(!in_array('tasad', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN tasad  DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar'");

		if(!in_array('moneda',$campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN moneda VARCHAR(1) NOT NULL DEFAULT 'B' COMMENT '(B)Bolivar, (D)Dolar' ");
		//
		//**************************************************************

		if(!in_array('origen',    $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN origen    VARCHAR(1)    NOT NULL DEFAULT 'N' COMMENT 'Origen Nacional o Importado' AFTER `dolar`");
		if(!in_array('bonimax',   $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN bonimax   DECIMAL(15,3)     NULL DEFAULT '0' AFTER bonicant");
		if(!in_array('vmayor',    $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN vmayor    VARCHAR(1)    NOT NULL DEFAULT 'N' COMMENT '(S/N)Usado para venta al mayor con recargo'");

		if($this->datasis->traevalor('SUNDECOP') == 'S'){
			if (!in_array('mpps',       $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `mpps`        VARCHAR(20) NULL  COMMENT 'Numero de Ministerior de Salud'");
			if (!in_array('cpe',        $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `cpe`         VARCHAR(20) NULL  COMMENT 'Registro de CPE'");
			if (!in_array('dcomercial', $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `dcomercial`  INT(6)      NULL  COMMENT 'Destino Comercial'");
			if (!in_array('rubro',      $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `rubro`       INT(6)      NULL  COMMENT 'Rubro'");
			if (!in_array('subrubro',   $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `subrubro`    INT(6)      NULL  COMMENT 'Sub Rubro'");
			if (!in_array('cunidad',    $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `cunidad`     INT(6)      NULL  COMMENT 'Unidad de Medida'");
			if (!in_array('cmarca',     $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `cmarca`      INT(6)      NULL  COMMENT 'Marca'");
			if (!in_array('cmaterial',  $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `cmaterial`   INT(6)      NULL  COMMENT 'Material'");
			if (!in_array('cforma',     $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `cforma`      INT(6)      NULL  COMMENT 'Forma o Presentacion'");
			if (!in_array('cpactivo',   $campos)) $this->db->query("ALTER TABLE sinv ADD COLUMN `cpactivo`    INT(6)      NULL  COMMENT 'Principio Activo'");
		}

		// Arregla Otros Menus
		$this->db->query("UPDATE tmenus SET proteo='consulta'    WHERE modulo='SINVOTR' AND ejecutar LIKE 'SINVANAL%' ");
		$this->db->query("UPDATE tmenus SET proteo='recalcular'  WHERE modulo='SINVOTR' AND ejecutar LIKE 'RECALCU%' ");
		$this->db->query("UPDATE tmenus SET proteo='redondear'   WHERE modulo='SINVOTR' AND ejecutar LIKE 'REDOPRES%' ");
		$this->db->query("UPDATE tmenus SET proteo='sinvcodigo'  WHERE modulo='SINVOTR' AND ejecutar LIKE 'SINVCODIGO%' ");
		$this->db->query("UPDATE tmenus SET proteo='cambiaubica' WHERE modulo='SINVOTR' AND ejecutar LIKE 'CAMBIAUBICA%' ");
		$this->db->query("UPDATE tmenus SET proteo='auprec'      WHERE modulo='SINVOTR' AND ejecutar LIKE 'AUPREC%' ");
		$this->db->query("UPDATE tmenus SET proteo='verfotos'    WHERE modulo='SINVOTR' AND ejecutar LIKE 'SINVFOTO%' ");
		$this->db->query("UPDATE tmenus SET proteo='etiquetas'   WHERE modulo='SINVOTR' AND ejecutar LIKE 'SINVETIQ%' ");


		if ( $this->datasis->dameval('SELECT COUNT(*) FROM tmenus WHERE modulo="SINVOTR" AND proteo="cambiva" ') == 0 ){
			//crea elmodulo en tmenus
			$mSQL  = "INSERT INTO tmenus SET modulo='SINVOTR',  secu=17, titulo='Cambiar IVA', mensaje='Cambiar el IVA', ejecutar='', proteo='cambiva' ";
			$this->db->query($mSQL);
		}


		if ( !$this->datasis->istabla('sinvalub') ) {
			$mSQL = "CREATE TABLE sinvalub (
					codigo VARCHAR(15) NOT NULL DEFAULT '',
					alma   VARCHAR(4)  NOT NULL DEFAULT '',
					ubica  VARCHAR(12) NULL DEFAULT NULL,
					PRIMARY KEY (codigo, alma)
					)
					COLLATE='utf8_general_ci' ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if ( !$this->datasis->istabla('sinvpa') ) {
			$mSQL = "CREATE TABLE sinvpa (
					codigo CHAR(15) NOT NULL DEFAULT '',
					pactivo INT(11) NOT NULL,
					id INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (`id`),
					UNIQUE INDEX `codigo` (`codigo`, `pactivo`)
					)
					COLLATE='utf8_general_ci'
					ENGINE=MyISAM";
			$this->db->query($mSQL);
		}


		if ( !$this->datasis->istabla('pactivo') ) {
			$mSQL = "CREATE TABLE pactivo (
					id INT(11) NOT NULL AUTO_INCREMENT,
					nombre VARCHAR(250) NULL DEFAULT NULL,
					PRIMARY KEY (`id`),
					UNIQUE INDEX `nombre` (`nombre`)
					)
					COMMENT='Principios Activos'
					COLLATE='utf8_general_ci'
					ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		$this->db->query("INSERT IGNORE INTO sinvalub SELECT a.codigo, b.ubica, a.ubica FROM sinv a JOIN caub b WHERE MID(a.tipo,1,1) <> 'S' AND b.gasto='N' ");

		if (!in_array('alto'       ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN alto          DECIMAL(10,2)");
		if (!in_array('ancho'      ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN ancho         DECIMAL(10,2)");
		if (!in_array('largo'      ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN largo         DECIMAL(10,2)");
		if (!in_array('forma'      ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN forma         VARCHAR(50)");
		if (!in_array('exento'     ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN exento        CHAR(1) DEFAULT 'N'");
		if (!in_array('mmargen'    ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN mmargen       DECIMAL(7,2)       DEFAULT 0 COMMENT 'Margen al Mayor'");
		if (!in_array('pm'         ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `pm`          DECIMAL(19,2) NULL DEFAULT '0.00' COMMENT 'porcentaje mayor'");
		if (!in_array('pmb'        ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `pmb`         DECIMAL(19,2) NULL DEFAULT '0.00' COMMENT 'porcentaje mayor'");
		if (!in_array('mmargenplus',$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `mmargenplus` DECIMAL(7,2)  NULL DEFAULT '0.00' COMMENT 'Margen al Mayor'");
		if (!in_array('escala1'    ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `escala1`     DECIMAL(12,2) NULL DEFAULT '0.00'");
		if (!in_array('pescala1'   ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `pescala1`    DECIMAL(5,2)  NULL DEFAULT '0.00' COMMENT 'porcentaje descuento escala1'");
		if (!in_array('escala2'    ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `escala2`     DECIMAL(12,2) NULL DEFAULT '0.00'");
		if (!in_array('pescala2'   ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `pescala2`    DECIMAL(5,2)  NULL DEFAULT '0.00' COMMENT 'porcentaje descuento escala2'");
		if (!in_array('escala3'    ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `escala3`     DECIMAL(12,2) NULL DEFAULT '0.00'");
		if (!in_array('pescala3'   ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `pescala3`    DECIMAL(5,2)  NULL DEFAULT '0.00' COMMENT 'porcentaje descuento escala3'");
		if (!in_array('mpps'       ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `mpps`        VARCHAR(20)   NULL  COMMENT 'Numero de Ministerior de Salud'");
		if (!in_array('cpe'        ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `cpe`         VARCHAR(20)   NULL  COMMENT 'Registro de CPE'");
		if (!in_array('tasa'       ,$campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `cpe`         VARCHAR(20)   NULL  COMMENT 'Tasa asociada'");

		if (!in_array('servidor',   $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN servidor      CHAR(1)       NULL DEFAULT 'N' AFTER mmargen");
		if (!in_array('linfe',      $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `linfe`       CHAR(1)       NULL DEFAULT 'N' ");
		if (!in_array('lindia',     $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `lindia`      INT(5)        NULL DEFAULT '0'");
		if (!in_array('lincan',     $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `lincan`      INT(5)        NULL DEFAULT '0' AFTER lindia");
		if (!in_array('margenu',    $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `margenu`     DECIMAL(10,2) NULL DEFAULT '0'");
		if (!in_array('sada',       $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `sada`        INT(11)       NULL DEFAULT NULL");
		if (!in_array('color',      $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `color`       VARCHAR(10)   NULL DEFAULT ''");
		if (!in_array('linea',      $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `linea`       CHAR(2)       NULL DEFAULT NULL");
		if (!in_array('depto',      $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `depto`       CHAR(3)       NULL DEFAULT NULL");



		// Exhibidor
		if (!in_array('exhimax',    $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `exhimax`      INT(5)       NULL DEFAULT '0'");
		if (!in_array('exhimin',    $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `exhimin`      INT(5)       NULL DEFAULT '0'");
		if (!in_array('exhalma',    $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN `exhalma`      VARCHAR(4)   NULL DEFAULT '' ");
		if (!in_array('exhibicion',    $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN exhibicion     VARCHAR(5)       NULL COMMENT 'Codigo Exhibicion'");
		if (!in_array('aplicacion', $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN aplicacion  VARCHAR(100)  NULL COMMENT 'Aplicacion del producto'");
		if (!in_array('area',       $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN area        VARCHAR(100)  NULL COMMENT 'Area de aplicacion'");
		if (!in_array('modides',    $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN modides     CHAR(1)       NULL COMMENT 'Evita modificar descripcion en servicios'");
		if (!in_array('lote',       $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN lote        CHAR(1)       NULL DEFAULT 'N' COMMENT 'Inventario por lotes'");
		if (!in_array('pmarcado',   $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN pmarcado    CHAR(1)       NULL COMMENT 'Precio marcado'");

		if (!in_array('codigofp',   $campos)) $this->db->simple_query("ALTER TABLE sinv ADD COLUMN codigofp    VARCHAR(20)   NULL COMMENT 'Codigo Farma Patria'");


		if (!in_array('pesoneto'    ,$campos)){
			$this->db->simple_query("ALTER TABLE sinv ADD COLUMN pesoneto  DECIMAL(12,3) DEFAULT NULL COMMENT 'Peso neto del producto' AFTER `peso`");
			$mSQL='UPDATE sinv SET pesoneto=peso';
			$this->db->simple_query($mSQL);
		}

		if (!in_array('preciomar',$campos)){
			$this->db->simple_query("ALTER TABLE `sinv` ADD COLUMN `preciomar` DECIMAL(12,2) NULL DEFAULT NULL COMMENT 'Precio marcado' AFTER `modides`");
		}

		if(!in_array('talicuota',$campos)){
			$mSQL="ALTER TABLE `sinv` ADD COLUMN `talicuota` CHAR(1) NULL DEFAULT NULL COMMENT 'Tipo de alicuota G, R, A, E'";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('sinvcombo')){
			$mSQL="CREATE TABLE sinvcombo (
				`id`       INT(11)   NOT NULL AUTO_INCREMENT,
				`combo`    CHAR(15)  NOT NULL,
				`codigo`   CHAR(15)  NOT NULL DEFAULT '',
				`descrip`  CHAR(30)      NULL DEFAULT NULL,
				`cantidad` DECIMAL(10,3) NULL DEFAULT NULL,
				`precio`   DECIMAL(15,2) NULL DEFAULT NULL,
				`transac`  CHAR(8)       NULL DEFAULT NULL,
				`estampa`  DATE          NULL DEFAULT NULL,
				`hora`     CHAR(8)       NULL DEFAULT NULL,
				`usuario`  CHAR(12)      NULL DEFAULT NULL,
				`costo`    DECIMAL(17,2) NULL DEFAULT '0.00',
				`ultimo`   DECIMAL(19,2) NULL DEFAULT '0.00',
				`pond`     DECIMAL(19,2) NULL DEFAULT '0.00',
				PRIMARY KEY (id)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}


		$camposcomb = $this->db->list_fields('sinvcombo');
		if(!in_array('ultimo',$camposcomb)){
			$mSQL="ALTER TABLE `sinvcombo` ADD COLUMN `ultimo` DECIMAL(19,2) NULL DEFAULT '0.00' AFTER `costo`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('pond',$camposcomb)){
			$mSQL="ALTER TABLE `sinvcombo` ADD COLUMN `pond` DECIMAL(19,2) NULL DEFAULT '0.00' AFTER `ultimo`";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('sinvpitem')){
			$mSQL="
			CREATE TABLE `sinvpitem` (
				`producto`   VARCHAR(15)   NULL DEFAULT NULL COMMENT 'codigo del prod terminado (sinv)',
				`codigo`     VARCHAR(15)   NULL DEFAULT NULL COMMENT 'codigo del Insumo (sinv)',
				`descrip`    VARCHAR(40)   NULL DEFAULT NULL,
				`cantidad`   DECIMAL(14,3) NULL DEFAULT '0.000',
				`merma`      DECIMAL(10,2) NULL DEFAULT '0.00' COMMENT 'Porcentaje de merma',
				`estampa`    DATE          NULL DEFAULT NULL,
				`usuario`    VARCHAR(12)   NULL DEFAULT '',
				`hora`       VARCHAR(8)    NULL DEFAULT '',
				`modificado` TIMESTAMP     NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				`id_sinv`    INT(11)       NULL DEFAULT NULL,
				`id`         INT(11)       NOT NULL AUTO_INCREMENT,
				`ultimo`     DECIMAL(19,2) NOT NULL DEFAULT '0.00',
				`pond`       DECIMAL(19,2) NOT NULL DEFAULT '0.00',
				`formcal`    CHAR(1)       NOT NULL,
				PRIMARY KEY (`id`),
				INDEX `modificado` (`modificado`)
			)
			COMMENT='Insumos de un producto terminado'
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC
			AUTO_INCREMENT=1";
			$this->db->simple_query($mSQL);
		}

		$camposcomb = $this->db->list_fields('sinvpitem');
		if(!in_array('unidad',$camposcomb)){
			$mSQL="ALTER TABLE sinvpitem ADD COLUMN unidad VARCHAR(12) NULL AFTER cantidad";
			$this->db->query($mSQL);
		}

		if(!in_array('factor',$camposcomb)){
			$mSQL="ALTER TABLE sinvpitem ADD COLUMN factor DECIMAL(12,4) NULL DEFAULT 1 AFTER unidad";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('sinvplabor')){
			$mSQL="
			CREATE TABLE `sinvplabor` (
				`producto` VARCHAR(15) NULL DEFAULT '' COMMENT 'Producto Terminado',
				`estacion` VARCHAR(5) NULL DEFAULT NULL,
				`nombre` VARCHAR(40) NULL DEFAULT NULL,
				`actividad` VARCHAR(100) NOT NULL,
				`minutos` INT(6) NULL DEFAULT '0',
				`segundos` INT(6) NULL DEFAULT '0',
				`estampa` DATE NULL DEFAULT NULL,
				`usuario` VARCHAR(12) NULL DEFAULT '',
				`hora` VARCHAR(8) NULL DEFAULT '',
				`modificado` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				INDEX `modificado` (`modificado`)
			)
			COMMENT='Acciones de la Orden de Produccion'
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('sinvaudit')){
			$mSQL="CREATE TABLE `sinvaudit` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_sinv` INT(11) NULL DEFAULT '0',
				`status` CHAR(1) NULL DEFAULT 'P',
				`codigo` VARCHAR(15) NULL DEFAULT NULL,
				`descrip` VARCHAR(40) NULL DEFAULT NULL,
				`corte` DATETIME NULL DEFAULT NULL,
				`existen` DECIMAL(10,2) NULL DEFAULT '0.00',
				`contado` DECIMAL(10,2) NULL DEFAULT '0.00',
				`pendiente` DECIMAL(10,2) NULL DEFAULT '0.00',
				`estampa` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				`usuario` VARCHAR(50) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				INDEX `id_sinv` (`id_sinv`)
			)
			COMMENT='Auditoria inventario'
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);

			$mSQL="CREATE TABLE `itsinvaudit` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_sinvaudit` INT(11) NULL DEFAULT NULL,
				`almacen` VARCHAR(50) NULL DEFAULT NULL,
				`existen`   DECIMAL(10,2) NULL DEFAULT NULL,
				`despacho`  DECIMAL(10,2) NULL DEFAULT NULL,
				`reparto`   DECIMAL(10,2) NULL DEFAULT NULL,
				`pendiente` DECIMAL(10,2) NULL DEFAULT NULL,
				`contado`   DECIMAL(10,2) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				INDEX `id_sinvaudit` (`id_sinvaudit`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);

		}

		if($this->db->field_exists('minutos', 'sinvplabor')){
			$mSQL="ALTER TABLE `sinvplabor`
			ADD COLUMN `tiempo` DECIMAL(10,2) NULL DEFAULT '0' AFTER `actividad`,
			ADD COLUMN `tunidad` CHAR(1) NULL DEFAULT 'H' COMMENT 'Unidad de tiempo Horas Dias Semanas' AFTER `tiempo`,
			DROP COLUMN `minutos`,
			DROP COLUMN `segundos`";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('esta')){
			$mSQL="CREATE TABLE `esta` (
				`estacion` VARCHAR(5) NOT NULL DEFAULT '',
				`nombre` VARCHAR(30) NULL DEFAULT NULL,
				`descrip` TEXT NULL,
				`ubica` TEXT NULL,
				`jefe` VARCHAR(5) NULL DEFAULT NULL COMMENT 'tecnico',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `vendedor` (`estacion`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('sinvprov')){
			$mSQL="
			CREATE TABLE sinvprov (proveed CHAR(5) NOT NULL DEFAULT '',
				codigop CHAR(15) NOT NULL DEFAULT '', codigo CHAR(15) NOT NULL DEFAULT '',
				PRIMARY KEY (`proveed`, `codigop`, `codigo`))
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
		}

		if(!$this->db->table_exists('barraspos')){
			$query="
			CREATE TABLE barraspos (
				codigo CHAR(15) NOT NULL DEFAULT '',
				suplemen CHAR(15) NOT NULL DEFAULT '',
				id INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigo (codigo, suplemen)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM;
			";
			$this->db->query($query);
		}

		if(!$this->datasis->iscampo('barraspos','id') ){
			$this->db->query('ALTER TABLE barraspos DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE barraspos ADD UNIQUE INDEX codigo (codigo, suplemen)');
			$this->db->query('ALTER TABLE barraspos ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!$this->datasis->iscampo('barraspos','cantidad') ){
			$this->db->query('ALTER TABLE barraspos ADD COLUMN cantidad INT(11) NOT NULL DEFAULT 0 AFTER suplemen');
		}

		if(!$this->db->table_exists('invfelr')){
			$query="CREATE TABLE `invfelr` (
				`codigo`   CHAR(15) NOT NULL DEFAULT '',
				`fecha`    DATE NOT NULL DEFAULT '0000-00-00',
				`precio`   DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				`existen`  DECIMAL(17,2) NULL DEFAULT NULL,
				`anterior` DECIMAL(17,2) NULL DEFAULT NULL,
				`parcial`  DECIMAL(17,2) NULL DEFAULT NULL,
				`alma`     CHAR(4) NOT NULL DEFAULT '',
				`tipo`     CHAR(1) NULL DEFAULT NULL,
				`fhora`    TIMESTAMP NOT NULL DEFAULT '0000-00-00 00:00:00',
				`usuario`  CHAR(12) NULL DEFAULT NULL,
				`ubica`    CHAR(10) NOT NULL DEFAULT ''
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			ROW_FORMAT=DEFAULT";
			$this->db->simple_query($query);
		}

		// Tablas de Lotes
		if(!$this->db->table_exists('lotesmov')){
			$mSQL="
				CREATE TABLE `lotesmov` (
					codigo   VARCHAR(15) NOT NULL DEFAULT '',
					lote     CHAR(12) NOT NULL DEFAULT '',
					alma     CHAR(4) NOT NULL DEFAULT '',
					origen   VARCHAR(10) NOT NULL,
					vence    DATE NOT NULL,
					transac  VARCHAR(8) NOT NULL,
					id_linea INT(11) NOT NULL DEFAULT '0',
					cantidad DECIMAL(13,3) NULL DEFAULT '0.000',
					precio   DECIMAL(17,2) NULL DEFAULT '0.00',
					id       INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX codigolote (codigo, lote, transac)
				)
				COLLATE='utf8_general_ci'
				ENGINE=MyISAM;";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('lotesinv')){
			$mSQL="
				CREATE TABLE lotesinv (
					codigo  VARCHAR(15)   NOT NULL DEFAULT '',
					alma    VARCHAR(4)    NOT NULL DEFAULT '',
					lote    VARCHAR(12)   NOT NULL DEFAULT '',
					vence   DATE          NULL DEFAULT '0000-00-00',
					existen DECIMAL(13,3) NULL DEFAULT '0.00',
					precio  DECIMAL(17,2) NULL DEFAULT '0.00',
					id      INT(11)   NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					UNIQUE INDEX codigoalma (codigo, alma, lote)
				)
				ENGINE=MyISAM;";
			$this->db->query($mSQL);
		}
		// Fin de Lotes

		if(!$this->datasis->istabla('sinvubica')){
			$mSQL = "
			CREATE TABLE sinvubica (
					ubica   VARCHAR(9)  NOT NULL DEFAULT '',
					descrip VARCHAR(30) NOT NULL DEFAULT '',
					id      INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					UNIQUE INDEX (ubica)
					)
			COLLATE='latin1_swedish_ci' ENGINE=MyISAM";
			$this->db->query($mSQL);

			$mSQL = "
			INSERT INTO sinvubica (ubica, descrip)
			SELECT ubica, ubica descrip FROM sinv
			WHERE ubica IS NOT NULL AND ubica <> ''
			GROUP BY ubica";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('sinvapli')){
			$query="
			CREATE TABLE sinvapli (
				aplica VARCHAR(50) NOT NULL DEFAULT '',
				id     INT(11) NOT NULL AUTO_INCREMENT,
				margen DOUBLE(5,2) UNSIGNED NOT NULL DEFAULT '0.00',
				PRIMARY KEY (id),
				UNIQUE INDEX iaplica (aplica)
			)
			ENGINE=MyISAM
			ROW_FORMAT=FIXED
			;";
			$this->db->query($query);
		}

		if(!$this->db->table_exists('sinvarea')){
			$query="CREATE TABLE sinvarea (
				area   VARCHAR(50) NOT NULL DEFAULT '',
				id     INT(11) NOT NULL AUTO_INCREMENT,
				margen DOUBLE(5,2) UNSIGNED NOT NULL DEFAULT '0.00',
				PRIMARY KEY (id),
				UNIQUE INDEX iarea (area)
			)
			ENGINE=MyISAM
			ROW_FORMAT=FIXED";
			$this->db->query($query);
		}

		if(!$this->db->table_exists('sinvactiva')){
			$mSQL = "
				CREATE TABLE sinvactiva (
					id       INT(11)     NOT NULL AUTO_INCREMENT,
					codigo   VARCHAR(15) NULL DEFAULT NULL,
					fecha    DATETIME    NULL DEFAULT NULL,
					usuario  VARCHAR(50) NULL DEFAULT NULL,
					activo   CHAR(1)     NULL DEFAULT NULL,
					PRIMARY KEY (id),
					INDEX codigo (codigo),
					INDEX fecha (fecha)
				)
				COMMENT='Activaciones/Desactivaciones de productos'
				ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}


		if(!$this->db->table_exists('sinvprec')){
			$mSQL = "
				CREATE TABLE sinvprec (
					codigo  VARCHAR(15) NOT NULL DEFAULT '',
					fecha   DATETIME NOT NULL,
					ultimo  DECIMAL(17,2) NOT NULL DEFAULT 0.00,
					base1   DECIMAL(17,2) NOT NULL DEFAULT 0.00,
					base2   DECIMAL(17,2) NOT NULL DEFAULT 0.00,
					base3   DECIMAL(17,2) NOT NULL DEFAULT 0.00,
					base4   DECIMAL(17,2) NOT NULL DEFAULT 0.00,
					usuario VARCHAR(50)   NOT NULL DEFAULT '0.00',
					id      INT(11)       NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					UNIQUE INDEX codigo (codigo)
				)
				COMMENT='Precios en espera'
				COLLATE='latin1_swedish_ci'
				ENGINE=MyISAM
				ROW_FORMAT=FIXED";
			$this->db->simple_query($mSQL);
		}

		$campos = $this->db->list_fields('sinvplog');
		if(!in_array('observa', $campos)) $this->db->simple_query("ALTER TABLE `sinvplog` ADD COLUMN `observa` TEXT NULL");

		if(!$this->db->table_exists('sinvoferta')){
			$mSQL="
			CREATE TABLE sinvoferta (
				codigo    VARCHAR(15) NOT NULL DEFAULT '',
				fdesde    DATE           NULL DEFAULT NULL,
				fhasta    DATE           NULL DEFAULT NULL,
				bonifica  DECIMAL(15,3)  NULL DEFAULT '0',
				bonicant  DECIMAL(15,3)  NULL DEFAULT '0',
				bonimax   DECIMAL(15,3)  NULL DEFAULT '0',
				escala1   DECIMAL(12,2)  NULL DEFAULT '0',
				pescala1  DECIMAL(5,2)   NULL DEFAULT '0',
				escala2   DECIMAL(12,2)  NULL DEFAULT '0',
				pescala2  DECIMAL(5,2)   NULL DEFAULT '0',
				escala3   DECIMAL(12,2)  NULL DEFAULT '0',
				pescala3  DECIMAL(5,2)   NULL DEFAULT '0',
				id        INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigofecha (codigo, fdesde)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}


		if(!$this->db->table_exists('sadacod')){
			$mSQL="CREATE TABLE `sadacod` (
				id      INT(11)      NOT NULL AUTO_INCREMENT,
				codigo  VARCHAR(50)  NOT NULL DEFAULT '0',
				descrip VARCHAR(100) NOT NULL DEFAULT '0',
				PRIMARY KEY (id),
				UNIQUE INDEX codigo (codigo)
			)
			COMMENT='Codigos Sada'
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM
			AUTO_INCREMENT=1;";
			$this->db->simple_query($mSQL);

			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('98' , 'Tomate Industrial')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('95' , 'Otros Productos del Mar')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('94' , 'Vinagre')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('89' , 'Maiz de Cotufa (TM)')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('84' , 'Carne de Porcino despostada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('82' , 'Carne de Porcino en Canal')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('75' , 'Melaza')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('73' , 'Azucar Crudo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('72' , 'Semola de Trigo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('70' , 'Semilla de Arroz Humedo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('65' , 'ABA Materia Prima (Alimentos Balanceados para Animales)')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('64' , 'Harinas Derivadas de otros Productos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('62' , 'Cascarilla de Arroz')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('60' , 'Soya Acondicionada (Frijol de Soya)(TM)')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('59' , 'Ajonjoli ')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('56' , 'Cebada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('553', 'Sal Cruda')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('547', 'Almidones Modificados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('537', 'Agua')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('529', 'Harina Integral de Trigo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('525', 'Platano')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('52' , 'Formula Preinfantil')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('51' , 'Avena')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('50' , 'Sorgo Acondicionado (TM)')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('490', 'Aceites  Otros- Soya-Canola-Oliva')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('49' , 'Caraota Roja')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('488', 'Aceite 18Lts Industrial')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('48' , 'Caraota Rosada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('478', 'Leche en Polvo Descremada - Uso Industrial MP')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('476', 'Leche en Polvo Completa - Uso Industrial MP')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('472', 'Manteca de Cerdo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('47' , 'Caraotas Blanca')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('46' , 'Caraota Negra')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('459', 'Vegetales Deshidratados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('458', 'Quinchoncho')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('457', 'Jarabe de Glucosa')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('455', 'Alfalfa')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('453', 'Lomo de Atun')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('451', 'Ácidos Grasos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('450', 'Huevos de Codorniz')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('45' , 'Frijol Ley Constitucional de Precios Acordados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('445', 'Subproducto de Aves')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('444', 'Harinas proteicas para animales')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('443', 'Frutos secos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('441', 'Pollo Despresado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('437', 'Avena en Granos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('436', 'Maiz Amarillo - Consumo Humano')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('434', 'Oleina Vegetal')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('43' , 'Jurel (Enlatado)')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('423', 'Harina derivado de maiz para ABA')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('421', 'Harina Amarilla de Arroz')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('42' , 'Maiz Blanco  - Acondicionado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('416', 'Harina de Coco y Coco Rayado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('414', 'Bebidas Lacteas [Miles de Litros]')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('413', 'Turron')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('412', 'Maiz Pilado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('41' , 'Trigo Durum')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('409', 'Alimentos Preparados listos para Servir')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('408', 'Quesos fundidos y Pastas para Untar')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('407', 'Filetde Mero')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('406', 'Mero Entero')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('405', 'Tocino y piel de cerdo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('404', 'Filetes de Dorado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('403', 'Filetes de Merluza')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('402', 'Filetes de Salmon')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('401', 'Dorado Entero')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('400', 'Merluza Entera')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('40' , 'Maiz Amarillo - Acondicionado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('399', 'Bacalao Seco')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('398', 'Salmon Ahumado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('397', 'Salmon Entero')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('395', 'Gallina Beneficiada entera')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('394', 'Sub Productos de Bovino')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('389', 'Pellets de Cereales')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('388', 'Ajo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('384', 'ABA Alimentos para peces')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('382', 'Premezcla Minerales')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('381', 'Premezcla de Vitaminas y Aminoacidos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('380', 'Preparado de Mayonesa')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('38' , 'Lentejas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('379', 'Pepitonas Enlatadas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('378', 'Pepitonas Frescas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('375', 'Tomate en Conserva')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('374', 'Avena Liquida [Litros]')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('373', 'Preparaciones a Base de Cereales')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('372', 'Tomate Pelado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('37' , 'Enlatados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('366', 'Suero en polvo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('365', 'Oleina de Palma')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('363', 'Encurtidos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('362', 'Pastas Uso Industrial')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('361', 'Casabe')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('360', 'Leche Liquida Pasteurizada No Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('359', 'Leche Liquida Pasteurizada Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('358', 'Cafe Molido Presentacion No Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('357', 'Cafe Molido Presentacion Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('356', 'Preparaciones Alimenticias Diversas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('354', 'Jurel Fresco')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('352', 'Harina de Arroz')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('351', 'Miel')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('350', 'Azucares y Derivados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('35' , 'Levadura')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('348', 'Quinchoncho')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('347', 'Afrechillo Consumo Humano')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('346', 'Afrecho y Afrechillo Consumo Animal ')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('345', 'Hortalizas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('342', 'Pescado Varios')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('341', 'Pescado Salado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('34' , 'Jugos  Nectares y Cocteles [Litros]')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('334', 'Sardina Fresca')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('326', 'Azucar Industrial')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('325', 'Azucar Domestica')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('324', 'Lecitina de Soya')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('322', 'Otras Especies de Agua Dulce')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('321', 'Quesos Presentacion No Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('320', 'Quesos Presentacion Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('32' , 'Manteca Vegetal')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('318', 'Atun Entero')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('317', 'Sardina Enlatada Presentacion No Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('316', 'Sardina Enlatada Presentacion Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('315', 'Atun Enlatado Presentacion No Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('314', 'Atun Enlatado Presentacion Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('313', 'Pastas Alimenticias  No Reguladas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('312', 'Pastas Alimenticias Reguladas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('311', 'Mayonesa')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('310', 'Mayonesa Presentacion Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('309', 'Margarina -Consumo Industrial-')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('308', 'Margarina -Consumo Domestico-')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('307', 'Salsa de Tomate -Ketchup-')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('306', 'Salsa de Tomate Presentacion Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('305', 'Pasta de Tomate-Prod Terminado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('304', 'Crema de Leche - Prod Terminado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('303', 'Avena Despuntada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('302', 'Subproductos de Cerdo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('30' , 'Sal Refinada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('299', 'Cafe Tostado en Grano')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('298', 'Concentrados de Frutas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('297', 'Girasol -  Acondicionado (TM)')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('296', 'Ciruelas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('295', 'Cerezas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('291', 'Extractos - escencias y concentrados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('290', 'Harina de Trigo Galletera')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('29' , 'Pollo Beneficiado Entero')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('286', 'Semilla de Girasol - Acondicionado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('284', 'Residuos de las Industrias Alimentarias')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('282', 'Grasa Uso Industrial')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('281', 'Aceite Uso Industrial')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('277', 'Suero de Leche')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('276', 'Semilla de Pasto')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('275', 'Mani')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('273', 'Helados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('272', 'Articulos de Galleteria')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('271', 'Articulos de Chocolateria')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('270', 'Semilla de Soya Humeda')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('269', 'Centeno')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('268', 'Kiwi')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('266', 'Pescado congelado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('264', 'Arroz de Tercera')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('263', 'Manteca de Cacao')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('262', 'Licor de Cacao')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('261', 'Cacao en polvo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('260', 'Cacao en granos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('259', 'Formulas Lácteas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('257', 'Aceite  No Regulado ')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('256', 'Aceite Regulado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('255', 'Pulpa de Frutas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('253', 'Uvas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('252', 'Peras')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('251', 'Manzanas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('250', 'Duraznos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('25' , 'Mantequilla')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('249', 'Pasta de Tomate - Materia Prima')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('244', 'Aceite Crudo de Soya')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('240', 'Grasa Amarilla')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('24' , 'Leche Condensada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('239', 'Cafe Liofilizado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('238', 'Leche Liquida UHT [Litros]')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('236', 'Aji')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('235', 'Atun Congelado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('233', 'Leche en Polvo Descremada - Uso Domestico')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('232', 'Leche en Polvo Completa - Uso Domestico')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('231', 'Carne de Aves -pavo pato codorniz avestruz entre otras-')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('23', 'Leche Evaporada [Litros]')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('229', 'Semilla de Tomate')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('228', 'Semilla de Zanahoria')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('227', 'Semilla de Cebolla')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('226', 'Semilla de Girasol  Humedo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('225', 'Semilla de Sorgo Humedo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('224', 'Semilla de Maiz Blanco Acondicionado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('223', 'Semilla de Maiz Amarillo Acondicionado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('222', 'Semilla de Papa')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('221', 'Harina de Trigo Familiar')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('220', 'Carne de Bovino Despostado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('22' , 'Huevos de Consumo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('218', 'Carne de Bovino en Canal')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('217', 'Harina de Soya -Torta de Soya-')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('215', 'Cebolla en Salmuera')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('213', 'Panetton')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('212', 'Mermeladas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('211', 'Alcaparras')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('210', 'Aceitunas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('209', 'Avellanas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('207', 'Nueces')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('206', 'Uvas Pasas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('205', 'Onoto')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('204', 'Harina de Maiz Precocida ley Orgánica de precio justo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('203', 'Harina de Maiz Precocida Ley Const de Precios Acordados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('202', 'Harina de Trigo para Pastificio')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('201', 'Arroz blanco Uso Domestico Ley Constitucional de Precios Acordados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('200', 'Arroz Blanco Presentacion No Regulada')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('20' , 'Harina de Trigo para Panaderia y Pasteleria')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('198', 'Maiz G X M  Blanco ABA Acondicionado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('197', 'Tomate Fresco')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('196', 'Pernil - Cerdo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('195', 'Cebolla')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('194', 'Pimenton')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('193', 'Papa')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('19' , 'Cafe Molido')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('188', 'ABA Animales Domesticos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('187', 'ABA Cerdos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('186', 'ABA Bovinos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('185', 'ABA Aves')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('184', 'Trigo  Multiples Usos - Panaderia y Pastaleria')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('179', 'Raices y Tuberculos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('178', 'Leche Cruda [Litros]')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('174', 'Trigo para Galletas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('173', 'Productos de Panaderia y Pasteleria')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('172', 'Articulos de Confiteria')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('170', 'Semillas Otras')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('169', 'Cereales')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('168', 'Congelados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('167', 'Salsas Varias')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('166', 'Condimentos y Especies')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('162', 'Derivados Lacteos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('161', 'Carne de Ovino ')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('158', 'Carne de Caprino (Chivo, Cabra Etc)')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('157', 'Frutas ')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('153', 'Papelon')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('561', 'Papelon Granulado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('152', 'Leguminosas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('148', 'Alpiste')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('146', 'Garbanzos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('138', 'Preparaciones a base de carne -congelada y refrigerada-')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('133', 'Arequipe')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('129', 'Frutas en Almibar o Confitadas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('128', 'Vegetales Enlatados')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('126', 'Maiz Dulce ')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('124', 'Fororo')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('123', 'Arvejas')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('120', 'Arroz de Segunda')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('118', 'Pasta de Especialidades')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('116', 'Complementos Alimenticios y Dieteticos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('109', 'Embutidos')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('108', 'Afrecho y afrechillo para consumo humano')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('1128', 'Jamon Endiablado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('1010', 'Arroz Blanco Saborizado Presentacion No Regulado')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('1218', 'Leche en Polvo Semidescremada - Uso Domestico')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('758' , 'Vinagre Consumo Domestico')");
			$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('1684', 'Pasta alimenticia 500g')");
			//$this->db->simple_query("INSERT INTO `sadacod` (`codigo`, `descrip`) VALUES ('200' , 'Arroz Blanco uso domestico temp BsS 42 x Kg')");
		}
	}
}
