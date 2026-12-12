<?php 
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
require_once(BASEPATH.'application/controllers/inventario/sinv.php');

class Carta extends Sinv {
	var $titp  = 'Productos del Menu';
	var $tits  = 'Productos del Menu';
	var $url   = 'hospitalidad/carta/';
	var $linea = '';

	function __construct(){
		parent::__construct(); 
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SINV', 0, 'Inventario' );
		$this->linea = $this->datasis->dameval('SELECT linea FROM line WHERE descrip="MENU"');
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'806','titulo'=>'Menu','mensaje'=>'Menu','panel'=>'RESTAURANTE','ejecutar'=>'hospitalidad/carta','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );

		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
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
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='hinactivo'>".img(array('src' =>'images/basura.png',     'height' => 15, 'alt'=>'Mostrar/Ocultar Inactivos', 'title' => 'Mostrar/Ocultar Inactivos', 'border'=>'0'))."Inactivos</a></div></td>
				</tr>";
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

		$funciones = $this->funciones( $param['grids'][0]['gridname']);

		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'] );

		//$param['script']      = script('sinvmaes.js');
		$param['script']      = script('chosen.jquery.min.js');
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
	function funciones($grid0){
		$funciones = '
		function factivo(el, val, opts){
			var meco=\'<div><img src="'.base_url().'images/blank.png" width="20" height="18" border="0" /></div>\';
			if(el=="N"){
				meco=\'<div><img src="'.base_url().'images/basura.png" width="20" height="20" border="0" /></div>\';
			}
			return meco;
		}';
		return $funciones;

	}

	//******************************************************************
	// Funciones de los Botones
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
			var murl = "'.site_url($this->url.'/dataedit/create').'";
			var grid = $("'.$ngrid.'");
			mstatus = "I";
			if (id)  murl = murl+"/"+id ;
			$.post(murl,
			function(data){
				$("#fborra").html("");
				$("#fedita").html(data);
				$("#fedita").dialog({
					autoOpen: false, height: 400, width: 400, modal: true,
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
				$.post("'.site_url($this->url.'/dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog({
						autoOpen: false, height: 400, width: 450, modal: true,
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
			mSalida += "<tr class=\'tableheaderm\'><th colspan=\'4\'>Precios de Venta <button onclick=\'replicacon("+mid+")\' title=\'Replicar estos precios a todos los productos del conjunto\'>Replicar</button> </th></tr>";
			';
		else
			$bodyscript .= '
			mSalida += "<tr class=\'tableheaderm\'><th colspan=\'4\'>Precios de Venta </th></tr>";
			';

		$bodyscript .= '
			mSalida += "<tr class=\'tableheader\'><th>%</th><th>Base</th><th>Precio</th><th>USD$</th></tr>";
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
			mSalida += "<div id=\'uprove\'></div>";

			mSalida += "</td></tr>";
			mSalida += "</table>";

			return mSalida;
		}';

/*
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

*/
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
					$.post("'.site_url($this->url.'/barrasform')."/".'"+id,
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
			$.post("'.site_url($this->url.'/pactivosform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"PRINCIPIOS ACTIVOS", width: 350, height: 450, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';

		// Marcas
		$bodyscript .= '
		$("#gmarcas").click(function(){
			$.post("'.site_url($this->url.'/marcaform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"MARCAS", width: 320, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';


		// Boton de Lotes
		$bodyscript .= '
		$("#permiso").click(function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").getRowData(id);
				$.post("'.site_url($this->url.'/permiform')."/".'"+id,
				function(data){
					$("#fshow").html(data);
					$("#fshow").dialog({height: 450, width: 620, title: "Editar Permisos"});
					$("#fshow").dialog("open");
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Producto</h1>");
			}
		});';

/*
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

		// Kardex
		$bodyscript .= '
		$("#kardex").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				window.open(\''.site_url('inventario/kardex/kardexpres').'/\'+id, \'_blank\', \'width=420,height=450,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-225), screeny=((screen.availWidth/2)-250)\');
			} else {
				$.prompt("<h1>Por favor Seleccione un Producto</h1>");
			}
		});';

		// Sundec
		$bodyscript .= '$("#sundecop").click( function(){ sundecop();}); ';
*/
		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 450, width: 700, modal: true,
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
	//
	function dataedit($status='',$id=''){ 
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$tasa = $this->datasis->tasafecha('','referencia');

		$edit = new DataEdit('', 'sinv');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect = false;

		$edit->back_url = site_url($this->url.'filteredgrid');
/*
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );
		$edit->pre_process('insert','_pre_insert');
		$edit->pre_process('update','_pre_insert');	
*/

		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

					
		$edit->codigo = new inputField('C&oacute;digo', 'codigo');
		$edit->codigo->rule      = 'trim|required|callback_chexiste';
		$edit->codigo->mode      = 'autohide';
		$edit->codigo->size      = 11;
		$edit->codigo->maxlength = 8;
		
		$edit->descrip = new inputField('Descripci&oacute;n', 'descrip');	
		$edit->descrip->rule      = 'trim|required';
		$edit->descrip->size      = 50;
		$edit->descrip->maxlength = 40;
		
		$edit->descrip2 = new inputField('', 'descrip2');
		$edit->descrip2->rule      = 'trim';	
		$edit->descrip2->size      = 50;
		$edit->descrip2->maxlength = 40;

		$edit->grupo = new dropdownField('Grupo','grupo');
		$edit->grupo->option('','');
		$edit->grupo->options('SELECT grupo, CONCAT(grupo,"-",nom_grup) nom_grup FROM grup WHERE linea="'.$this->linea.'" ORDER BY nom_grup');
		$edit->grupo->style = 'width:250px';

		$edit->zonares = new dropdownField('Zona Restaurant', 'zonares');
		$edit->zonares->db_name='zonares';
		$edit->zonares->option('','Seleccionar');
		$edit->zonares->option('AMBAS','SEGUN LA UBICACION DE LA MESA');
		$edit->zonares->options('SELECT codigo, CONCAT( codigo, "-",nombre) descrip FROM zonarest WHERE activa="S" ORDER BY codigo');
		$edit->zonares->style='width:250px;';

		$edit->activo = new checkboxField('Activo', 'activo', 'S','N');
		$edit->activo->insertValue='S';
		$edit->activo->rule='enum[S,N]';

		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->style       = 'width:110px;';
		$edit->moneda->option('USD','D&oacute;lar');
		$edit->moneda->insertValue = 'USD';
		//$edit->moneda->onchange    = "mone('$tasa');";

		$edit->pondd = new inputField('Costo $', 'pondd');
		$edit->pondd->css_class  = 'inputnum';
		$edit->pondd->size       = 10;
		$edit->pondd->maxlength  = 15;
		$edit->pondd->onchange   = "calculos('C');";
		$edit->pondd->autocomplete = false;
		$edit->pondd->insertValue  = 0;

		$ivas      = $this->datasis->ivaplica();
		$edit->iva = new dropdownField('IVA %', 'iva');
		foreach($ivas as $tasa=>$ivamonto){
			$edit->iva->option($ivamonto,nformat($ivamonto));
		}
		$edit->iva->style='width:100px;';
		$edit->iva->insertValue=$ivas['tasa'];

		$maxiss=4;

		$edit->margen1 = new inputField('Margen', 'margen1');
		$edit->margen1->css_class    = 'inputnum';
		$edit->margen1->size         = 7;
		$edit->margen1->maxlength    = 6;
		$edit->margen1->onchange     = "calculos('M');";
		$edit->margen1->autocomplete = false;
		$edit->margen1->rule         = 'required';
		$edit->margen1->insertValue  = '30';

		$edit->base1 = new inputField('Base Bs', 'base1');
		$edit->base1->css_class    = 'inputnum';
		$edit->base1->size         = 13;
		$edit->base1->maxlength    = 13;
		$edit->base1->autocomplete = false;
		$edit->base1->rule         = 'required';
		$edit->base1->readonly     = true;

		$edit->precio1 = new inputField('Precio Bs', 'precio1');
		$edit->precio1->css_class    = 'inputnum';
		$edit->precio1->size         = 13;
		$edit->precio1->autocomplete = false;
		$edit->precio1->maxlength    = 13;
		$edit->precio1->rule         = 'required';
		$edit->precio1->readonly     = true;

		// Precio en dolares
		$edit->based1 = new inputField("Base $", 'based1');
		$edit->based1->css_class    = 'inputnum';
		$edit->based1->size         = 13;
		$edit->based1->maxlength    = 13;
		$edit->based1->autocomplete = false;
		$edit->based1->onchange     = "calculos('B');";

		$edit->preciod1 = new inputField('Precio USD', 'preciod1');
		$edit->preciod1->css_class    = 'inputnum';
		$edit->preciod1->size         = 13;
		$edit->preciod1->autocomplete = false;
		$edit->preciod1->maxlength    = 13;
		$edit->preciod1->onkeyup      = "calculos('P');";

/*
		$edit->editar = new dropdownField('Editar', 'editar');
		$edit->editar->option('N','No');  
		$edit->editar->option('S','Si');
		//$edit->editar->rule = 'required';


		$edit->hfelizi = new inputField('Inicio', 'hfelizi');	
		$edit->hfelizi->group = 'Hora feliz';
		$edit->hfelizi->size  = 8;
		$edit->hfelizi->append('hh:mm:ss');
		$edit->hfelizi->rule  = 'trim|callback_chhora';

		$edit->hfelizf = new inputField('Final', 'hfelizf');	
		$edit->hfelizf->group = 'Hora feliz';
		$edit->hfelizf->append('hh:mm:ss');
		$edit->hfelizf->size  = 8;
		$edit->hfelizi->rule  = 'trim|callback_chhora';

		$edit->activard = new inputField('Inicio', 'activard');	
		$edit->activard->group = 'Hora Activa';
		$edit->activard->append('hh:mm:ss');
		$edit->activard->size  = 8;
		$edit->activard->rule  = 'trim|callback_chhora';

		$edit->activarh = new inputField('Final', 'activarh');	
		$edit->activarh->group = 'Hora Activa';
		$edit->activarh->append('hh:mm:ss');
		$edit->activarh->size  = 8;
		$edit->activarh->rule  = 'trim|callback_chhora';

		$edit->ubica = new inputField('Impresora de Comanda', 'ubica');	
		$edit->ubica->size      = 11;
		$edit->ubica->maxlength = 8;
		$edit->ubica->rule      = 'trim';
*/
		$tasa = $this->datasis->tasafecha('','oficial');

		$edit->tasad = new inputField('Tasa$', 'tasad');
		$edit->tasad->css_class    = 'inputnum';
		$edit->tasad->size         = 10;
		$edit->tasad->maxlength    = 13;
		$edit->tasad->updateValue  = "$tasa";
		$edit->tasad->insertValue  = "$tasa";
		$edit->tasad->autocomplete = false;
		$edit->tasad->readonly     = true;

/*
		$dias = $edit->_dataobject->get('activardia');
		$s    = array();

		for($i=0;$i<8;$i++){
			if(strrchr($dias,strval($i))===FALSE){
				$s[]=0;
			}else{
				$s[]=1;
			}
		}

		$s0 = form_checkbox('s0', '0', $s[0]);
		$s1 = form_checkbox('s1', '1', $s[1]);
		$s2 = form_checkbox('s2', '2', $s[2]);
		$s3 = form_checkbox('s3', '3', $s[3]); 
		$s4 = form_checkbox('s4', '4', $s[4]);
		$s5 = form_checkbox('s5', '5', $s[6]);
		$s6 = form_checkbox('s6', '6', $s[7]);
			
		$s0 = 'Lunes '.    $s0;
		$s1 = 'Martes '.   $s1;
		$s2 = 'Miercoles '.$s2;
		$s3 = 'Jueves '.   $s3;
		$s4 = 'Viernes '.  $s4;
		$s5 = 'Sabado '.   $s5;
		$s6 = 'Domingo '.  $s6;
		
		$edit->html = new containerField("Dias",$s0.$s1.$s2.$s3.$s4.$s5.$s6);
		$edit->html->cols = 50;
		$edit->html->rows = 10;
		$edit->html->when = array('create','modify');  
*/
		$edit->buttons('modify', 'save', 'undo', 'back');
		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' => 'A',
				'mensaje'=> 'Registro guardado',
				'pk'     => $edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['form']  =& $edit;
			$this->load->view('view_carta', $conten );
		}
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';
		$grid   = new $this->jqdatagrid;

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
/*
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
*/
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
/*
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
*/

			$grid->addField('preciod1');
			$grid->label('Precio $');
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

			$grid->addField('precio1');
			$grid->label('Precio Bs');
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
*/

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


			$grid->addField('fechav');
			$grid->label('F. Venta');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 70,
				'edittype'      => "'text'",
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

			$grid->addField('modelo');
			$grid->label('Modelo');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 200,
				'edittype'      => "'text'",
				'editoptions'   => '{ size:20, maxlength: 20 }',
			));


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
		$linea = $this->datasis->dameval('SELECT linea FROM line WHERE descrip="MENU"');
		
		$mWHERE[] = array('=', 'linea', $linea, '' );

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

	
	function _pre_insert($do) {
		$this->_pre_update($do);
//var_dump($do);die();

		/*
		$acu='';
		for($i=0;$i<7;$i++){
			$sema=$this->input->post("s$i");
			if($sema!==FALSE)
				$acu.=$sema;
		}
		//$do->set('activardia', $acu);
		*/
		return True;
	}
	
	function _post_insert($do){
		$codigo=$do->get('codigo');
		$nombre=$do->get('descri1');
		logusu('menu',"CARTA $codigo DESCRIPCION  $nombre CREADO");
	}
/*	
	function _post_update($do){
		$codigo=$do->get('codigo'); 
		$nombre=$do->get('descri1');
		logusu('menu',"CARTA $codigo DESCRIPCION  $nombre  MODIFICADO");
	}
*/

	function _pre_update($do){
		$codigo   = $do->get('codigo');
		$nombre   = $do->get('descri1');
		$tasad    = $do->get('tasad');
		$margen1  = $do->get('margen1');
		$based1   = $do->get('based1');
		$preciod1 = $do->get('preciod1');
		$pondd    = $do->get('pondd');

		$do->set('ultimod',  $pondd);
		$do->set('standard', $pondd);
		$do->set('tipo',     'Servicio');
		$do->set('fracci',   '1');
		$do->set('marca',    'HOTEL');

		$do->set('margen2',  $margen1 );
		$do->set('based2',   $based1  );
		$do->set('preciod2', $preciod1);
		$do->set('margen3',  $margen1 );
		$do->set('based3',   $based1  );
		$do->set('preciod3', $preciod1);
		$do->set('margen4',  $margen1 );
		$do->set('based4',   $based1  );
		$do->set('preciod4', $preciod1);

		$do->set('pond',     round($pondd *  $tasad,2));
		$do->set('ultimo',   round($pondd *  $tasad,2));
		$do->set('standard', round($pondd *  $tasad,2));
		$do->set('base1',    round($based1*  $tasad,2));
		$do->set('precio1',  round($preciod1*$tasad,2));
		$do->set('base2',    round($based1 * $tasad,2));
		$do->set('precio2',  round($preciod1*$tasad,2));
		$do->set('base3',    round($based1 * $tasad,2));
		$do->set('precio3',  round($preciod1*$tasad,2));
		$do->set('base4',    round($based1 * $tasad,2));
		$do->set('precio4',  round($preciod1*$tasad,2));

		$linea = $this->datasis->damereg('SELECT linea, depto FROM line WHERE descrip="MENU"');
		$do->set('linea', $linea['linea']  );
		$do->set('depto', $linea['depto']);

		//logusu('menu',"CARTA $codigo DESCRIPCION  $nombre  MODIFICADO");
	}

	function _post_delete($do){
		$codigo=$do->get('codigo'); 
		$nombre=$do->get('descri1');
		logusu('menu',"CARTA $codigo DESCRIPCION $nombre  ELIMINADO ");
	}
	
	function chexiste($codigo){
		$codigo=$this->input->post('codigo');
		$chek=$this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo='$codigo'");
		if ($chek > 0){
			$nombre=$this->datasis->dameval("SELECT descri1 FROM sinv WHERE codigo='$codigo'");
			$this->validation->set_message('chexiste',"El codigo $codigo ya existe para la carta $nombre");
			return FALSE;
		}else {
  		return TRUE;
		}	
	}

	function instalar(){
		/*
		$mSQL="ALTER TABLE menu ADD activard CHAR(5) DEFAULT '00:00'";
		$this->db->simple_query($mSQL);
		$mSQL="ALTER TABLE menu ADD activarh CHAR(5) DEFAULT '99:99'";
		$this->db->simple_query($mSQL);
		$mSQL="ALTER TABLE menu ADD activardia CHAR(7) DEFAULT '0123456'";
		$this->db->simple_query($mSQL);
		*/
	} 
}   
?>
