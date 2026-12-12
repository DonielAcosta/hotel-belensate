<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Pfac extends Controller {
	var $mModulo = 'PFAC';
	var $titp    = 'Pedidos de Clientes';
	var $tits    = 'Pedidos de Clientes';
	var $url     = 'ventas/pfac/';
	var $_url    = '';
	var $genesal = true;

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		// Si no esta logeado posiblemente venga de cerix o el usuario este vacio
		if(!$this->secu->es_logeado() || empty($this->secu->usuario) ){
			$uuid = $this->uri->segment(4);
			if(!empty($uuid)) $this->secu->login_uuid($uuid);
		}
		$this->datasis->modulo_nombre( 'PFAC', 0, 'Pedidos de clientes' );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 900, 650, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	function jqdatag(){
		$grid = $this->defgrid();
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('190');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname']);

		//Botones Panel Izq
		$WpAdic = "
		<tr><td>
		<div class=\"anexos\">
			<table cellpadding='0' cellspacing='0'>
				<tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:70pt;text-align:left; vertical-align:top;' href='#' id='imprime'>".img(array('src' =>'assets/default/images/print.png',  'height' => 15, 'alt' => 'Imprimir',      'title' => 'Imprimir Pedido',   'border'=>'0'))."Imprime</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:70pt;text-align:left; vertical-align:top;' href='#' id='bcorreo' title='Enviar la factura por eMail'>".img(array('src' =>'assets/default/images/mail_btn.png','height' => 15, 'alt' => 'Enviar Correo', 'title' => 'Enviar la factura por eMail', 'border'=>'0'))."eMail</a></div></td>
				</tr>
			</table>";

		$sucursal = $this->datasis->traevalor('SPRESUCU','(S/N) Enviar a sucursal');
		if($sucursal=='S'){
			$WpAdic .= "
			<table style='border-collapse: collapse;padding:0px;background:#0FB60F;'>
				<tr>
					<td style='vertical-align:center;border:1px solid #AFAFAF;background:#8DFA8D;'><div class='botones'>".img(array('src' =>"images/MonUSD.png", 'height'=>22, 'alt'=>'Facturar','title'=>'Facturar', 'border'=>'0'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;background:#8DFA8D;' href='#' id='bffactpp'>Facturar</a></div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;background:#8DFA8D;' href='#' id='bfdevpp'>Devolver</a></div></td>
				</tr>
			</table>
			";
		}

			$WpAdic .= "
			</div>
		</td></tr>\n
		";

		$sidaincluir = $this->datasis->sidapuede('SFAC','INCLUIR%');
		if($sidaincluir)
			$grid->wbotonadd(array('id'=>'bffact', 'img'=>'assets/default/images/monedas.png','alt' => 'Facturar','label'=>'Facturar'));

		$sidaincluir = $this->datasis->sidapuede('PFAC','PFACINCLU%');
		if($sidaincluir){
			$grid->wbotonadd(array('id'=>'bauto' ,  'img'=>'images/RedoGreen.png', 'alt' => 'Autorizar',   'label'=>'Autorizar Pedido'));
			$grid->wbotonadd(array('id'=>'bpfact' , 'img'=>'images/editar.png',    'alt' => 'Nota de Entrega',   'label'=>'Nota Entrega'));
			$grid->wbotonadd(array('id'=>'bcargar', 'img'=>'assets/default/images/folder_database.png', 'alt' => 'Cargar de Excel',   'label'=>'Cargar de Excel'));
		}

		$sidaincluir = $this->datasis->sidapuede('STRA','INCLUIR%');
		if($sidaincluir)
			$grid->wbotonadd(array('id'=>'bstra' , 'img'=>'images/despachoexp2.png'           ,'alt' => 'Transferir',   'label'=>'A Transferencia'));

		$grid->wbotonadd(array('id'=>'bajuste', 'img'=>'images/recalcular.png',  'alt' => 'Ajustar',                   'label'=>'Ajustar Cantidad'));
		$grid->wbotonadd(array('id'=>'bfusion', 'img'=>'images/fusionar.png',    'alt' => 'Fusionar',                  'label'=>'Fusionar Pedidos'));
		$grid->wbotonadd(array('id'=>'baupre',  'img'=>'images/kardex.jpg',      'alt' => 'Precios de Inventario',     'label'=>'Precios Inv.'));
		$grid->wbotonadd(array('id'=>'bedocta', 'img'=>'assets/default/images/print.png' ,'alt' => 'Estado de Cuenta', 'label'=>'Estado Cta.'));
		$grid->wbotonadd(array('id'=>'leewfac', 'img'=>'images/repara.png' ,     'alt' => 'Lee Web',                   'label'=>'Lee Web'));

		if($this->datasis->puede_proteo('enviasede')){
			$grid->wbotonadd(array('id'=>'envsede' , 'img'=>'images/container.png' ,'alt' => 'Enviar a otra sede',   'label'=>'Envia otra sede'));
		}

		if($this->datasis->puede_proteo('limpiaexcel')){
			$grid->wbotonadd(array('id'=>'limpiaexcel' , 'img'=>'assets/default/images/clean-database.jpeg' ,'alt' => 'Limpiar Excel',   'label'=>'Limpiar Excel'));
		}

		$grid->setWpAdicional($WpAdic);

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'ffact' , 'title'=>'Convertir en factura'),
			array('id'=>'fedita', 'title'=>'Agregar/Editar Pedido'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro'),
			array('id'=>'sstra' , 'title'=>'Transf de Inventario'),
			array('id'=>'fpfac' , 'title'=>'Convertir a Nota de Entrega'),
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']    = $WestPanel;
		//$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		//$param['EastPanel']  = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('PFAC', 'JQ');
		$param['otros']        = $this->datasis->otros('PFAC', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript($grid0,$grid1){
		$bodyscript = '<script type="text/javascript">';

		$ngrid      = '#newapi'.$grid0;

		$reservar = $this->datasis->traevalor('PFACRESERVA','Reserva la mercancia en un almacen temporal (S/N)');
		if ( $reservar <> 'S') $reservar = 'N';

		$bodyscript .= '$(document).ready(function (){ $.ajax({url:\'leewfac\',type:\'post\',success:function(r){ console.log(r); }}); });';

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Transacci&oacute;n invalida</h1>");
			}
		};';

		$bodyscript .= '
		function pfacpiq(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h1>Eliminar Recolector?</h1> ",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
							$.post("'.site_url($this->url.'recole').'/"+id,
								function(data){
								alert(data);
							});
					}}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		};';

		$limite = $this->datasis->traevalor('DIASCRED');
		if (empty($limite)) $limite='40';
		//Cambia dias de credito al pedido
		$bodyscript .='
		function pfacvenc(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret      = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.factura!=""){
					$.prompt("<h1>Pedido ya facturados.</h1>");
					return;
				}
				if(ret.status=="C"){
					$.prompt("<h1>Pedido cerrado</h1>");
					return;
				}
				var venc     = new Date(ret.vence);
				var fecha    = new Date(ret.fecha);
				var num      = ret.numero;
				var intsegu  = venc.getTime() - fecha.getTime();
				var interval = Math.round(intsegu/(1000 * 60 * 60 * 24))
				$.prompt("<h1>Cambio de d&iacuteas de cr&eacutedito</h1> Pedido "+ret.numero+" "+ret.nombre+"<br>Dias de credito actuales: "+interval+"<br> "+"<b>Cambiar a </b>&nbsp;&nbsp;<input type=\'text\' id=\'cdias\' name=\'cdias\'size=\'2\' value=\'"+interval+"\'></input> D&iacuteas<br>Limite maxino '.$limite.'",{
				buttons: { Aceptar: 1, Salir: 0},
				submit: function(e,v,m,f){
					var dias = f.cdias;
					var limite = '.$limite.';
					if ( v == 1 ){
						if(isNaN(dias)){
							$.prompt("<h1>Solo numericos</h1>");
						}else if(dias > limite){
							$.prompt("<h1>El l&iacutemite de d&iacuteas es "+limite+"</h1>");
						}else{
							$.post("'.site_url($this->url.'pfacvenc').'/"+id+"/"+dias,
								function(data){
									$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
									$.prompt("<h1>"+data+"</h1>");
								});
						}
					}
				}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		};';

		// Cambia cliente del pedido
		$bodyscript .= '
		function pfaccamcli(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(id.length>0){
				var i;
				var ret;
				var cod_cli=null;
				for(i=0; i < id.length; ++i){
					ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id[i]);
					if(cod_cli==null) cod_cli=ret.cod_cli;
					if(ret.factura != null && ret.factura != false && ret.tipo != "P"){
						$.prompt("<h1>La nota de entrega "+ret.numero+" ya esta facturada</h1>");
						return false;
					}
					if(cod_cli!=ret.cod_cli){
						$.prompt("<h1>Los pedidos seleccionadas no son de un mismo cliente</h1>");
						return false;
					}
				}

				$.prompt( "<h1>Cambio de cliente:</h1><br/><div id=\'tono\'>Cliente Nuevo: <input type=\'text\' name=\'mcliente\' value=\'\' id=\'mcliente\' class=\'input\' size=\'20\' autocomplete=\'off\' /></div><div id=\'mnombrec\'></div><br/><input id=\'mid\' name=\'mid\'  type=\'hidden\'>", {
					buttons:  {Aplicar: true, Cancelar: false},
					position: {width: 450, arrow: \'lm\'},
					submit: function(e,v,m,f){
						if(v){
							$.ajax({
								url:  "'.site_url($this->url.'camcli').'",
								type: "POST",dataType: "json",
								data: {"idscli":f.mid ,"ids":id},
								success: function(data){
									if(data.status=="A"){
										var scrollPosition = $("#newapi'.$grid0.'").closest(".ui-jqgrid-bdiv").scrollTop();
										$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										$("#newapi'.$grid0.'").closest(".ui-jqgrid-bdiv").scrollTop(scrollPosition);
									}else{

									}
								}
							});
						}
					},
					loaded: function(e){
						$("#mcliente").autocomplete({
							appendTo: "#tono",	delay: 600, autoFocus: true,
							source: function(req, add){
								$.ajax({
									url:  "'.site_url('ajax/buscascli').'",
									type: "POST",dataType: "json",
									data: {"q":req.term, "solo":"C"},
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
										},
								});
							},
							minLength: 2,
							select: function(event, ui){
								var tdirec;
								$("#cod_cli").attr("readonly", "readonly");
								$("#mnombrec").text(ui.item.nombre);
								$("#mid").val(ui.item.id);
								setTimeout(function(){  $("#cod_cli").removeAttr("readonly"); }, 1500);
							}
						});
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Pedido</h1>");
			}
		};';

		$bodyscript .= '
		function pfacdescu(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h1>Aplicar Descuento</h1>Porcentaje %: <input class=\'inputnum\' type=\'text\' id=\'mdescu\' name=\'mdescu\' value=\'1\' maxlengh=\'8\' size=\'10\' autocomplete=\'off\'>",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
							$.post("'.site_url($this->url.'descu').'/"+id,{ "descu":f.mdescu}).done(
								function(data){ alert(data); });
						}
					}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		};';

		$bodyscript .= '
		function pfacimpm(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h1>Desmarcar Pedido Impreso</h1>",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
							$.post("'.site_url($this->url.'impm').'/"+id).done(
								function(data){ alert(data); });
						}
					}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		};';

		$bodyscript .= '
		$("#bcargar").click( function(){
			window.open(\''.site_url('ventas/pfac/cargar').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';

		$bodyscript .= '
		function calselec(){
			var ids = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			var ret; var id; var strout=""; var cscli=false; var scli="";
			var speso =0; var smonto=0; var mpivot=0;
			if(ids.length>0){
				for(var i=0;i<ids.length;i++){
					id  = ids[i];
					ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					if(scli=="") scli=ret.cod_cli;
					if(scli!=ret.cod_cli) cscli=true;

					mpivot=Number(ret.peso);
					if(!isNaN(mpivot)){
						speso = speso+mpivot;
					}

					mpivot=Number(ret.totalg);
					if(!isNaN(mpivot)){
						smonto = smonto+mpivot;
					}
				}
				strout="<div class=\'calcusel\'><p style=\'text-align:center;margin-bottom:0;font-size:1.1em;font-weight:bold;\'>Selecci&oacute;n:</p>Monto: <b>"+nformat(smonto,2)+"</b><br> Peso: <b>"+nformat(speso,2)+"</b></div>";
				if($(".calcusel").length>0){
					$(".calcusel").html(strout);
				}else{
					$("#ladicional").after(strout);
				}
			}else{
				$(".calcusel").html(\'\');
			}
			actbotones(cscli);
		}';

		$bodyscript .= '
		function pfacadd(){
			$.post("'.site_url('ventas/pfac/dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			});
		}';

		$bodyscript .= '
		function pfacedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.autoriza == "N"){
					if(ret.status == "P" || ret.status == "A"){
						if( ret.prepara != "P"){
							mId = id;
							$.post("'.site_url('ventas/pfac/dataedit/modify').'/"+id, function(data){
								$("#fedita").html(data);
								$("#fedita").dialog( "open" );
							});
						} else {
							$.prompt("<h1>Pedido en proceso de armado, intente al finalizar</h1>");
						}
					}else{
						$.prompt("<h1>Por favor Seleccione un Registro con estatus P o A</h1>");
					}
				}else{
					$.prompt("<h1>Pedido Autorizado no se puede modificar</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		}';

		$bodyscript .= '
		function pfacdel(){
			var ids = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(ids.length>0){
				var relim=0;
				var pross=0;
				if(confirm(" Seguro desea eliminar todos los registro selectos ("+ids.length+")?")){
					for(var i=0;i<ids.length;i++){
						var id  = ids[i];
						var ret = $("#newapi'.$grid0.'").getRowData(id);
						$.post("'.site_url($this->url.'dataeditnsal/do_delete').'/"+id, function(data){
							pross++;
							try{
								var json = JSON.parse(data);
								if(json.status == "A"){
									relim++;
								}
								if(pross>=ids.length){
									$("#newapi'.$grid0.'").trigger("reloadGrid");
									apprise("Fueron eliminados "+relim+" registros");
								}
							}catch(e){
								$("#fborra").html(data);
								$("#fborra").dialog("open");
							}
						});
					}
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		}';

		$bodyscript .= '
		function pfacshow(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		}';

		$bodyscript .= '
		function _imprimir(id,act){
			var mboton = { "Pedido PDF": 1, "Pedido TXT": 2, Cancelar: false  };

			if(act && id.search("-")<0){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(ret.factura != null && ret.factura != false){
					mboton = { "Pedido PDF": 1, "Pedido TXT": 2, "Factura": 3, "Cancelar": false };
				}
			}

			var mgene = {
			state0: {
				html:"<h1>Imprimir Documento?</h1>Reimprimir sin precios ?<input type=\"checkbox\" name=\"sinprecio\" value=\"S\">",
				buttons: mboton,
				focus: 0,
				submit:function(e,v,m,f){
					psp = "";
					if(f.sinprecio == "S"){ psp = "/S"};
					if(v == 1){
						e.preventDefault();
						window.open(\''.site_url('formatos/ver/PFAC/').'/\'+id+psp, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
						$.prompt.goToState("state1");
					}else if(v == 2){
						e.preventDefault();
						window.open(\''.site_url('formatos/descargartxt/PFAC/').'/\'+id+psp, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
						$.prompt.goToState("state1");
					}else if(v == 3){
						e.preventDefault();
						if(act){
							window.open(\''.site_url($this->url.'sfacprint').'/\'+ret.factura, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
						}
						$.prompt.goToState("state1");
					}else{
						$.prompt.close();
					}
				}
			},
			state1: {
				html:"<h2>Documento enviado a Impresi&oacute;n</h2> ",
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
		}';

		$bodyscript .= '
		function actbotones(cscli){
			var s = $("#newapi'.$grid0.'").getGridParam("selarrrow");
			var cana = s.length;
			if(cana==0){
				$("#imprime").hide();
				$("#bcorreo").hide();
				$("#bffact" ).hide();
				$("#bstra"  ).hide();
				$("#bpfact" ).hide();
				$("#bajuste").hide();
				$("#bfusion").hide();
			}else if(cana == 1){
				$("#imprime").show();
				$("#bcorreo").show();

				var id = $("#newapi'.$grid0.'").jqGrid("getGridParam","selrow");
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid("getRowData",id);
					if(ret.status=="P" || ret.status=="A" || ret.status=="B"){';
		if ( $reservar == 'N'  ){
			$bodyscript .= '
				$("#bffact").show();
				$("#bpfact").show();
				$("#bstra" ).show();';
			}else {
				$bodyscript .= '
					if ( ret.autoriza=="S" && ret.prepara=="S" /*&& ret.embala=="S" */){
						$("#bffact").show();
						$("#bpfact").show();
						$("#bstra" ).show();
					}else{
						$("#bffact").hide();
						$("#bpfact").hide();
						$("#bstra" ).hide();
					}';
		}	
						
		$bodyscript .= '
					}else{
						$("#bffact").hide();
						$("#bpfact").hide();
						$("#bstra" ).hide();
					}
				}else{
					$("#bffact").hide();
					$("#bpfact").hide();
					$("#bstra" ).hide();
				}

				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid("getRowData",id);
					if(ret.status=="P" || ret.status=="A"){
						$("#bajuste").show();
					}else{
						$("#bajuste").hide();
					}
				}else{
					$("#bajuste").hide();
				}
				$("#bfusion").hide();
			}else{
				$("#imprime").show();
				$("#bcorreo").hide();
				$("#bffact" ).hide();
				$("#bstra"  ).hide();
				$("#bpfact" ).hide();
				$("#bajuste").hide();
				if(cscli)
					$("#bfusion").hide();
				else
					$("#bfusion").show();
			}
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
			actbotones(false);
			';

		$bodyscript .= '
		$(".cbox").change(function(){
			calselec();
		});';

		$bodyscript .= '
		$("#imprime").click( function(){
			var ss = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(ss.length > 0){
				id = ss.join("-");
				_imprimir(id,true);
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});';

		$bodyscript .= '
		$("#bajuste").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h1>Ajustar cantidades a lo disponible?</h1> ",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
						$.post("'.site_url($this->url.'ajusta').'/"+id,
							function(data){

							});
					}}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});';


		$bodyscript .= '
		$("#leewfac").click( function(){
			$.post("'.site_url($this->url.'leewfac').'",
			function(data){
				alert(data);
			});
		});';


		//Autoriza el pedido
		$bodyscript .= '
		$("#bauto").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var content = {
					state0: {
						html:"<h1>Desea autorizar el pedido "+ret.numero+"?</h1>"+
						"<select name=\'tautoriza\' id=\'tautoriza\'>"+
						  "<option value=\'S\'>Autorizar</option>"+
						  "<option value=\'N\'>No autorizar</option>"+
						  "<option value=\'C\'>Condicionar</option>"+
						"</select>"+
						"<style>  select {font-size: 14px; padding: 6px 10px; border: 1px solid #ccc; border-radius: 4px; background-color: #fff; color: #333; box-shadow: inset 0 1px 1px rgba(0,0,0,.075); }"+
						"</style>",
						buttons: { Aceptar: 1, Salir: 0},
						submit: function(e,v,m,f){
							if (v==1){
									$.prompt.goToState(\'state2\');
									$.post("'.site_url($this->url.'preautoriza').'/", { mid: id,autoriza: f.tautoriza},
									function(data){
										$(\'#in_prome2\').html(data);
										$.prompt.goToState(\'state1\'); 
										$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
									});
									return false;
						   }
					    }
					},
					state1: {
						html: "<span id=\'in_prome2\'></span>",
						focus: 1, buttons: { Ok:true },
						submit: function(e,v,m,f){return true;}
					},
					state2: {
						html: "<h1>Autorizando . . .</h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
						buttons: {},
						submit: function(e,v,m,f){ return false; }
					}
				};
				$.prompt(content);
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});
		';


		$sede  = $this->datasis->traevalor('SUCURSAL','Sucursal de la tienda');
		$mSQL  = "SELECT sucursal, sucursal sede FROM sucu WHERE codigo<>'${sede}' ";
		$sedes = $this->datasis->llenaopciones($mSQL, true, 'msede');
		$sedes = str_replace('"',"'",$sedes);

		$bodyscript .= '
		$("#envsede").click( function(){ 
			var id = $("#newapi'.$grid0.'").jqGrid("getGridParam","selrow"); 
			if(id){ 
				$.prompt("<h1>Enviar pedido a otra Sucursal:</h1>'.$sedes.'", {
					buttons: { Enviar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.post("'.site_url($this->url.'envsede').'/",{ mid:id,sucu:f.msede})
							.done(function(data){
								$("'.$grid0.'").trigger("reloadGrid",[{current:true}]);
								alert( "Resultado: " + data );
							});
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});
		';

		$bodyscript .= '
		$("#envsede2").click(function() {
			var id = $("#newapi'.$grid0.'").jqGrid("getGridParam", "selrow");
			if (id) {
				$.ajax({
					data: {id: id},
					url: "envsede",
					type: "post",
					beforeSend: function() {
						swal({
							title: "",
							text: "Cargando",
							icon: "/proteoerp/images/web/loading2.gif",
							buttons: false,
							closeOnClickOutside: false,
						});
					},
					success: function(r) {
						if (r != "") {
							$.ajax({
								data: {ped: r},
								url: "http://ceroriente.proteoerp.org:9085/proteoerp/ventas/pfac/recsede",
								type: "post",
								success: function(r) {
									console.log(r);
									if (r > 0) {
										swal(":)", "Su pedido fue enviado satisfactoriamente.", "success");
										elimpedsede(id);
									} else {
										swal(";(", "Error de red intente nuevamente", "error")
									}
								}
							});
						} else {
							swal(";(", "El cliente no es de Caracas", "error");
						}
					}
				});
		
				function elimpedsede(a) {
					$.ajax({
						data: {
							id: a
						},
						url: "elimpedsede",
						type: "post",
						success: function() {}
					});
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});
		';

		$bodyscript .= '
		$("#limpiaexcel").click( function(){
				var html=\'<table><tr><td>Cod. Cliente:</td><td><input type="text" placeholder="ingrese cliente" id="mcliente" name="mcliente"></td></tr></table>\';
				$.prompt("<h1>Limpiar Excel</h1><center>"+html+"</center>",{
					buttons: { Salir: false, Aceptar: true },
					submit:  function(e,v,m,f){
						if(v){
							if(f.mcliente){
								$.post("limpiaexcel",{cliente : f.mcliente})
								.done(function(data){alert(data);});
							} else {
								alert("Por favor ingrese el codigo del cliente."+f.mcliente);
								return false;
							}
						}}
					});
			});
		';

		$bodyscript .= '
		$("#baupre").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Ajustar precios de Inventario?</h1> ",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
						$.post("'.site_url($this->url.'actupre').'/"+ret.numero,
							function(data){

							});
					}}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});';


		$bodyscript .= '
		$("#bcorreo").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mgene = {
				state0: {
					html:"<h1>Enviar notificacion por email?</h1>",
					buttons: { Cancelar: false, Aceptar: true },
					focus: 1,
					submit:function(e,v,m,f){
						if(v){
							e.preventDefault();
							$.post(\''.site_url('formatos/archivo/PFAC').'/\'+id,
								function( adjunto ){
									$.post("'.site_url('ventas/pfac/notifica').'",
									{ reg : id, forma : "PEDIDO", "adjunto": adjunto }).done(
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
			} else { $.prompt("<h1>Por favor Seleccione un Pedido</h1>");}
		});';

		$impfac = $this->datasis->traevalor('PFACIMPFAC','Imprimir al reservar (S/N)');

		$bodyscript .= '
		function isJSON(str) {
			try { JSON.parse(str);} catch (e) { return false;}
			return true;
		}';
		
		$bodyscript .= '
		$("#bffact").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				var colores = JSON.parse($.ajax({ type: "POST", url: "'.site_url($this->url.'getcolor').'/"+id ,dataType: "json",async: false }).responseText);
				if( ret.prepara != "P" ){
					var uurl = "'.site_url('ventas/sfac/creafrompfac/N').'/"+ret.numero+"/create";
					if( ret.prepara == "S" ){
						uurl = "'.site_url('ventas/sfac/creafrompfac/N').'/"+ret.numero+"/insert";
					}
					if(colores.length<=0){
						$.prompt("<h1>Usar los precios del pedido o del inventario?</h1>", {
						buttons: { Pedido: 1, Inventario: 2, Salir: 0},
						submit: function(e,v,m,f){
							if ( v == 1 ){
								$.post(uurl, { cprecio: "N" }).done(
								function(data){
									if( isJSON(data) ){
										var json = JSON.parse(data);
										if(json.status == "A"){
											$("'.$grid0.'").trigger("reloadGrid",[{current:true}]);
		';
		if ($impfac!='N'){
			$bodyscript .= '
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
		';											
		}
											
		$bodyscript .= '
											$.post(\''.site_url('ventas/sfac/mailnoti').'/\'+json.pk.id);
											return true;
										}else{
											apprise(json.mensaje);
										}
									} else {
										$("#ffact").html(data);
										$("#ffact").dialog( "open" );
									}
								});
							} else if( v == 2 ){
								$.post(uurl, { cprecio: "S" }).done(
								function(data){
									if( isJSON(data) ){
										var json = JSON.parse(data);
										if(json.status == "A"){
											$("'.$grid0.'").trigger("reloadGrid",[{current:true}]);
		';
		
		if ($impfac!='N'){
			$bodyscript .= '
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
		';
		}
		$bodyscript .= '
											$.post(\''.site_url('ventas/sfac/mailnoti').'/\'+json.pk.id);
											return true;
										}else{
											apprise(json.mensaje);
										}
									} else {
										$("#ffact").html(data);
										$("#ffact").dialog( "open" );
									}
								});
							}
						}
						});
					}else{
						var btns = {};
						for(var i=0;i<colores.length;i++){
							//btns["<div style=\'width:1.7em;height:1.7em;background-color:#"+colores[i]+"\'> o</div>"]= colores[i];
							btns[colores[i]]= colores[i];
						}
						btns["Todos"]   ="T";
						btns["Cancelar"]="C";
	
						$.prompt("<h2>Separa por color?</h2> Si lo desea puede facturar cada color por separado",{
							buttons: btns,
							loaded:function(event){
								for(var i=0;i<colores.length;i++){
									col=colores[i];
									$("button[name=jqi_state0_button"+col+"]").css("color","#"+col);
									$("button[name=jqi_state0_button"+col+"]").css("backgrund-color","#"+col);
								}
							},
							submit: function(e,v,m,f){
								var uurl="'.site_url('ventas/sfac/creafrompfac/N').'/"+ret.numero+"/create";
								if(v=="T"){
									$.post(uurl,
									function(data){
										$("#ffact").html(data);
										$("#ffact").dialog( "open" );
									});
								}else if(v!="C"){
									$.ajax({
										type: "POST",
										url: uurl,
										data: {color:v},
										success: function(data){
											$("#ffact").html(data);
											$("#ffact").dialog( "open" );
										}
									});
								}
							}
						});
					}
				} else { $.prompt("<h1>Pedido en Proceso de preparacion</h1>");}
			} else { $.prompt("<h1>Por favor Seleccione un pedido</h1>");}
		});';

		$mSQL = 'SELECT a.ubica, CONCAT(a.ubica," ",a.ubides) FROM caub a WHERE a.consigna="S"';

		$invconsig = $this->datasis->llenaopciones($mSQL, false, 'almacen');
		$invconsig = str_replace('"',"'",$invconsig);

		$bodyscript .= '
		function isJSON(str) {
			try { JSON.parse(str);} catch (e) { return false;}
			return true;
		}

		//********************************************************
		//Transferir de Inventario 
		$("#bstra").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					var num = ret.numero;
					var cli = ret.cod_cli;
					$.prompt("<h1>Desea convertir este pedido "+ret.numero+" a Transferencia?</h1>"+
					"<td><b>Almacen que recibe: </b></td>"+"<td>'.$invconsig.'</td>",{
						buttons: { Aceptar: 1, Salir: 0},
						submit: function(e,v,m,f){
							if ( v == 1 ){
								if(ret.status!="C"){						
									$.post("'.site_url('inventario/stra/recibepfac/N').'"+"/insert",{mid: id, pnum: num, alma: f.almacen, ccli: cli},
									function(data){
										//$("#sstra").html(data);
										//$("#sstra").dialog( "open" );
										if( isJSON(data) ){
											var json = JSON.parse(data);
											if(json.status == "A"){
												$("'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												$.prompt(json.mensaje);
												window.open(\''.site_url('formatos/ver/STRA').'/\'+json.pk.id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
												return true;
											}else{
												$.prompt(json.mensaje);
											}
										}
								});
								}else {
									$.prompt("<h1>No se puede transferir un pedido cerrado</h1>");
								}

							}}

					})
				}else{
					$.prompt("<h1>Por favor Seleccione un pedido</h1>");
				}
			});';

			//Transferir de Inventario(Abre ventana) 
			$post= ' $("#newapi'.$grid0.'").jqGrid("setSelection",idactual,true);';
			$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, $height = '580', $width = '880', 'sstra', $post );


		$bodyscript .= '
		$("#bpfact").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				var uurl = "'.site_url('ventas/snte/creafrompfac/').'/"+ret.numero+"/create";
				$.prompt("<h1>Convertir pedido a Nota?</h1>", {
				buttons: { Convertir: 1, Salir: 0},
				submit: function(e,v,m,f){
					if ( v == 1 ){
						$.post(uurl, { cprecio: "N" }).done(
						function(data){
							if( isJSON(data) ){
								var json = JSON.parse(data);
								if(json.status == "A"){
									$("'.$grid0.'").trigger("reloadGrid",[{current:true}]);
									return true;
								}else{
									apprise(json.mensaje);
								}
							} else {
								$("#fpfac").html(data);
								$("#fpfac").dialog( "open" );
							}
						});
					}
				}
				});
				
			} else { $.prompt("<h1>Por favor Seleccione un pedido</h1>");}
		});';

		$bodyscript .= '
		$("#bfusion").click( function(){
			var ss = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if( ss.length > 1 ){
				$.prompt("<h1>Fusionar los Pedidos Seleccionados?</h1>", {
					buttons: { Fusionar: 1, Cancelar: 2 },
					submit: function(e,v,m,f){
						if(v==1){
							$.ajax({
								type: "POST",
								data: { ids : ss },
								url: "'.site_url($this->url.'fusionar').'/insert",
								success: function(r,s,x){
									try{
										var json = JSON.parse(r);
										if (json.status == "A"){
											$.ajax({ type: "POST", data: { ids : ss },
												url: "'.site_url($this->url.'fusiofin').'",
												success: function(r,s,x){grid.trigger("reloadGrid");}});
											alert("Pedido Guardado");
											return true;
										} else {
											alert(json.mensaje);
										}
									}catch(e){
										alert(r);
									}
								}
							});
						}else if( v == 2){
							return;
						}
					}
				});
			}else{
				alert("Seleccione al menos dos pedidos");
			}
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 550, width: 850, modal: true,
			buttons: {
				"Guardar": function() {
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if(json.status == "A"){
									grid.setSelection(json.pk.id, true);
									grid.jqGrid("setSelection", json.pk.id);
									grid.trigger("reloadGrid",[{current:true}]);
									//apprise("Registro Guardado");
									$( "#fedita" ).dialog("close");
									_imprimir(json.pk.id,false);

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
			close: function() {
				$("#fedita").html("");
				allFields.val( "" ).removeClass( "ui-state-error" );
			}
		});';

		$sfacimpven = $this->datasis->traevalor('SFACIMPVEN');
		$sfacimpven = trim($sfacimpven);
		if($sfacimpven == 'N'){
			$url=$this->_urllinkfact();
			$link_sfac='window.location = "'.$url.'/"+id;';
		}else{
			$link_sfac='window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');';
		}

		//Convierte Factura
		$bodyscript .= '
			$("#ffact").dialog({
				autoOpen: false, height: 570, width: 870, modal: true,
				buttons: {
					"Guardar": function() {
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
										if(json.manual == "N"){
											var id = json.pk.id;
											if(json.numero.substring(0,1) != "_" ){
												'.$link_sfac.'
											}
											grid.trigger("reloadGrid",[{current:true}]);
										}else{
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										}
										$("#ffact").dialog("close");
										return true;
									}else{
										apprise(json.mensaje);
									}
								}catch(e){
									$("#ffact").html(r);
								}
							}
						});
					},
					"Cancelar": function() {
						$("#ffact").html("");
						$(this).dialog("close");
					}
				},
				close: function() {
					$("#ffact").html("");
				}
			});';

		//Convierte Factura
		$bodyscript .= '
			$("#fpfac").dialog({
				autoOpen: false, height: 570, width: 870, modal: true,
				buttons: {
					"Guardar": function() {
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
										var id = json.pk.id;
										grid.trigger("reloadGrid",[{current:true}]);
										window.open(\''.site_url('formatos/ver/SNTE/').'/\'+id+\'/id\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
										$("#ffact").dialog("close");
										return true;
									}else{
										apprise(json.mensaje);
									}
								}catch(e){
									$("#fpfac").html(r);
								}
							}
						});
					},
					"Cancelar": function() {
						$("#fpfac").html("");
						$(this).dialog("close");
					}
				},
				close: function() {
					$("#fpfac").html("");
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
		$("#bedocta").click(function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					window.open("'.site_url('finanzas/gecli/efectosped').'/"+id, "_blank", "width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)");
				}
		})';

		// Factura a sucursal
		$bodyscript .= '
		$("#bffactpp").click(function(){
			x_tipo = "SFACPP";
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var tieneserv = $("#tienerec").html();
			if(id){
				$("#ffact").dialog({\'title\':"Convertir a Factura de sucursal?"});
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if (ret.factura==""){
					$.prompt("<h1>Facturar Pedido Nro: <b>"+ret.numero+"</b> </h1>Cliente: <b>"+ret.nombre+"</b><br> ",{
					buttons: { Facturar: 1, Salir: 0},
					submit: function(e,v,m,f){
							if(v == 1){  // Contado
								$.post("'.site_url('ventas/sfac/insertfromspfac').'/"+ret.numero,
								function(data){
									window.open(\''.site_url('formatos/ver/PFAC/').'/\'+id+\'D\'+\'/2\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
								});
							}
						}
					});
				} else {
					$.prompt("<h1>Pedido ya facturado ("+ret.factura+")</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Pedido</h1>");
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
								$.post("'.site_url('ventas/sfac/devfromspfap').'/"+ret.numero,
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

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Notificar por Correo
	function notifica(){
		$id       = $this->input->post('reg');
		$forma    = $this->input->post('forma');
		$adjunto  = $this->input->post('adjunto');

		$id     = intval($id);
		$mSQL = '
		SELECT a.id, a.numero, b.email correo, a.fecha, a.totalg
		FROM pfac a
		JOIN scli b ON a.cod_cli = b.cliente
		WHERE a.id='.$id;

		if ( $id > 0 ) $this->datasis->mandaemail( $id, $forma, $mSQL, array() ,$adjunto );

	}


	//******************************************************************
	// Cambio del Cliente
	function camcli(){
		$ids    = $this->input->post('ids');
		$idscli = $this->input->post('idscli');
		$rt     = array('status'=>'B', 'msj'=>'');

		if($ids!==false && $idscli!==false){
			if(!empty($idscli) && count($ids)>0){
				$i=0;
				$mSQL = 'SELECT cliente cod_cli, rifci, nombre, dire11 direc, dire12 dire1 FROM scli WHERE id='.$this->db->escape($idscli);
				$sclirow = $this->datasis->damerow($mSQL);
				if(!empty($sclirow)){
					foreach($ids as $id){
						$i++;
						$this->db->where('id',$id);
						$this->db->update('pfac',$sclirow);
					}
					$rt['status'] = 'A';
					$rt['msj']    = 'Pedidos cambiados: '.$i;
				}else{
					$rt['msj'] = 'Cliente no encontrado';
				}
			}else{
				$rt['msj'] = 'Faltan parametros';
			}
		}
		echo json_encode($rt);
	}


	//******************************************************************
	// Fusionar Pedidos
	//
	function fusionar(){
		$ids  = $this->input->post('ids');
		if(is_array($ids)){
			// Revisa si tienen el mismo cliente y son todos tipo P y no estan autorizados
			$sele = '';
			foreach($ids as $id) {
				$id = intval($id);
				if($id <= 0) {
					$rt=array(
						'status' => 'E',
						'mensaje'=> 'Seleccion con errores',
						'pk'     => 0
					);
					echo json_encode($rt);
					return;
				}
				$id1 = $id;
			}
			$aa = '('.implode(',',$ids).')';

			// Los pedidos deben tener estatus de A o P
			$mSQL  = 'SELECT COUNT(*) AS cana FROM pfac WHERE id IN '.$aa.' AND status NOT IN ("P","A")';
			$check = $this->datasis->dameval($mSQL);
			$check = intval($check);
			if ( $check > 0 ) {
					$rt=array(
						'status' => 'E',
						'mensaje'=> 'Los pedidos deben tener estatus de A o P',
						'pk'     => 0
					);
					echo json_encode($rt);
				return;
			}

			// Los pedidos no deben estar autorizados
			$mSQL  = 'SELECT COUNT(*) AS cana FROM pfac WHERE id IN '.$aa.' AND autoriza = "S"';
			$check = $this->datasis->dameval($mSQL);
			$check = intval($check);
			if ( $check > 0 ) {
					$rt=array(
						'status' => 'E',
						'mensaje'=> 'Los pedidos no deben estar autorizados',
						'pk'     => 0
					);
					echo json_encode($rt);
				return;
			}

			// Los pedidos no deben estar impresos
			$mSQL  = 'SELECT COUNT(*) AS cana FROM pfac WHERE id IN '.$aa.' AND imprepa = "S"';
			$check = $this->datasis->dameval($mSQL);
			$check = intval($check);
			if ( $check > 0 ) {
					$rt=array(
						'status' => 'E',
						'mensaje'=> 'Los pedidos no deben estar impresos',
						'pk'     => 0
					);
					echo json_encode($rt);
				return;
			}

			// Los pedidos no deben estar autorizados
			$mSQL  = 'SELECT COUNT(*) AS cana FROM pfac WHERE id IN '.$aa.' AND prepara = "S"';
			$check = $this->datasis->dameval($mSQL);
			$check = intval($check);
			if ( $check > 0 ) {
					$rt=array(
						'status' => 'E',
						'mensaje'=> 'Los pedidos no deben estar autorizados',
						'pk'     => 0
					);
					echo json_encode($rt);
				return;
			}

			// Los pedidos deben tener todos el mismo cliente
			$mSQL  = 'SELECT COUNT(*) AS cana FROM pfac WHERE id IN '.$aa.' GROUP BY cod_cli';
			$check = $this->datasis->dameval($mSQL) - count($ids) ;
			if ( $check != 0 ) {
				$rt=array(
					'status' => 'E',
					'mensaje'=> 'Los pedidos deben tener todos el mismo cliente',
					'pk'     => 0
				);
				echo json_encode($rt);
				return;
			}

			// Los pedidos deben tener todos el mismo vendedor
			$mSQL  = 'SELECT COUNT(*) AS cana FROM pfac WHERE id IN '.$aa.' GROUP BY vd';
			$check = $this->datasis->dameval($mSQL) - count($ids) ;
			if ( $check != 0 ) {
				$rt=array(
					'status' => 'E',
					'mensaje'=> 'Los pedidos deben tener todos el mismo vendedor',
					'pk'     => 0
				);
				echo json_encode($rt);
				return;
			}

			// totaliza y lleva todo a 1 solo pedido
			$this->_url = $this->url.'dataedit/insert';

			$this->db->select('*');
			$this->db->from('pfac AS a');
			$this->db->join('scli AS b','a.cod_cli = b.cliente');
			$this->db->where('a.id',$id1);
			$query = $this->db->get();

			if ($query->num_rows() > 0 ){
				$row = $query->row();
				if(empty($row->factura) || $row->status=='B'){
					$tipocli = intval($row->tipo);
					if ( $tipocli >4 ) $tipocli = 4;
					if ( $tipocli <1 ) $tipocli = 1;
					$_POST=array(
						'btn_submit' => 'Guardar',
						'cod_cli'    => $row->cod_cli,
						'nombre'     => rtrim($row->nombre),
						'direc'      => rtrim($row->direc),
						'bultos'     => 0,
						'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
						'mmargen'    => '',
						'observ1'    => 'Fusionado '.implode(',',$ids),
						'observ2'    => '',
						'rifci'      => $row->rifci,
						'totals'     => $row->totals,
						'iva'        => $row->iva,
						'totalg'     => $row->totalg,
						'peso'       => 0,
						'producir'   => 'N',
						'sclitipo'   => $tipocli,
						'vd'         => $row->vd
					);

					$itsel=array('a.codigoa', 'a.desca', 'SUM(a.cana) cana', 'c.peso', 'c.tipo', 'c.pond',
					'ROUND(SUM(a.tota)/sum(a.cana),2) preca', 'SUM(a.tota) tota', 'c.precio1', 'c.precio2',
					'a.iva', 'a.costo', 'a.pvp', 'c.precio3', 'c.precio4', 'c.ultimo');

					$this->db->select($itsel);
					$this->db->from('itpfac AS a');
					$this->db->join('pfac   AS b','a.numa   = b.numero');
					$this->db->join('sinv   AS c','c.codigo = a.codigoa');
					$this->db->where('a.cana >',0);
					$this->db->where_in('b.id', $ids);
					$this->db->groupby('a.codigoa');

					$qquery = $this->db->get();
					$i      = 0;
					$iva    = 0;
					$totals = 0;

					foreach ($qquery->result() as $itrow){
						$_POST["codigoa_${i}"]  = rtrim($itrow->codigoa);
						$_POST["desca_${i}"]    = rtrim($itrow->desca);
						$_POST["cana_${i}"]     = $itrow->cana;
						$_POST["preca_${i}"]    = $itrow->preca;
						$_POST["tota_${i}"]     = $itrow->tota;

						$_POST["itcosto_${i}"]  = $itrow->costo;
						$_POST["itiva_${i}"]    = $itrow->iva;
						$_POST["itpvp_${i}"]    = $itrow->pvp;
						$_POST["pond_${i}"]     = $itrow->pond;

						$_POST["precio1_${i}"]  = $itrow->precio1;
						$_POST["precio2_${i}"]  = $itrow->precio2;
						$_POST["precio3_${i}"]  = $itrow->precio3;
						$_POST["precio4_${i}"]  = $itrow->precio4;
						$_POST["precat_${i}"]   = '';
						$_POST["formcal_${i}"]  = '';
						$_POST["mmargen_${i}"]  = 0;

						$_POST["sinvpeso_${i}"] = $itrow->peso;
						$_POST["sinvtipo_${i}"] = $itrow->tipo;
						$_POST["ultimo_${i}"]   = $itrow->ultimo;
						$_POST["pm_${i}"]       = '';

						$iva    += round($itrow->tota * ($itrow->iva/100),2);
						$totals += $itrow->tota;

						$i++;
					}

					$this->dataedit();
				}else{
					echo 'Pedido ya facturado';
				}
			}else{
				echo 'No se econtro ningun Pedido ';
			}
		}

	}

	//******************************************************************
	// Elimina Pedidos
	//
	function fusiofin(){
		$ids  = $this->input->post('ids');
		if(is_array($ids)){
			// Revisa si tienen el mismo cliete y son todos tipo P
			$sele = '';
			foreach($ids as $id) {
				$id = intval($id);
				if($id <= 0) {
					$rt=array('status' => 'E','mensaje'=> 'Seleccon con errores', 'pk'=> 0);
					echo json_encode($rt);
					return;
				}
				$id1 = $id;
			}
			$aa = '('.implode(',',$ids).')';

			$mSQL  = 'SELECT COUNT(*) FROM pfac WHERE id IN '.$aa.' AND status NOT IN ("P","A")';
			$check = $this->datasis->dameval($mSQL);
			if ( $check > 0 ) {
				$rt=array('status' => 'E','mensaje'=> 'Los pedidos deben tener estatus de A o P','pk'=> 0);
				echo json_encode($rt);
				return;
			}

			$mSQL  = 'SELECT COUNT(*) FROM pfac WHERE id IN '.$aa.' GROUP BY cod_cli';
			$check = $this->datasis->dameval($mSQL) - count($ids) ;
			if ( $check != 0 ) {
				$rt=array('status' => 'E','mensaje'=> 'Los pedidos deben tener todos el mismo cliente','pk' => 0);
				echo json_encode($rt);
				return;
			}

			// Elimina los pedidos
			$mSQL = 'DELETE FROM itpfac WHERE numa IN (SELECT numero FROM pfac WHERE id IN '.$aa.')';
			$this->db->query($mSQL);

			$mSQL = 'DELETE FROM pfac WHERE id IN '.$aa;
			$this->db->query($mSQL);

		}
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('zona');
		$grid->label('Zona');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'align'         => "'center'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('prioridad');
		$grid->label('Priori.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'align'         => "'center'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.status !== undefined){
					if(aData.status=="F"){
						tips = "Facturado";
					}else if(aData.status=="B"){
						tips = "BackOrder";
					}else if(aData.status=="C"){
						tips = "Cerrado";
					}else if(aData.status=="T"){
						tips = "Temporal";
					}else if(aData.status=="P"){
						tips = "Pendiente";
					}else if(aData.status=="A"){
						tips = "Internet";
					}else if(aData.status=="X"){
						tips = "Anulado";
					}else{
						tips = "Interno";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('autoriza');
		$grid->label('*');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: {"S":"Autorizar","N":"No Autorizar","C":"Condicional"},  style:"width:120px"}',
			'editrules'     => '{ required:true}',
			'stype'         => "'text'",
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.autoriza !== undefined){
					if(aData.autoriza=="S"){
						tips = "Autorizado";
					}else{
						tips = "No autorizado";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('prepara');
		$grid->label('Prep');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: {"S":"Preparado","N":"No Preparado"},  style:"width:120px"}',
			'editrules'     => '{ required:true}',
			'stype'         => "'text'",
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.prepara !== undefined){
					if(aData.prepara=="S"){
						tips = "Preparado";
					}else{
						tips = "No Preparado";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('prepago');
		$grid->label('Pago');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.prepago !== undefined){
					if(aData.prepago=="S"){
						tips = "Requiere Prepago";
					}else{
						tips = "No Requiere Prepago";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('factura');
		$grid->label('Factura');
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
			'width'         => 60,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Vence" }'
		));

		$grid->addField('vd');
		$grid->label('Vende');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.promotor !== undefined){
					if(aData.promotor=="IN"){
						tips = "Por internet";
					}else if(aData.promotor=="FP") {
						tips = "FTP";
					}else{
						tips = "Local";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));


		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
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

		$grid->addField('referen');
		$grid->label('Referencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('totalg');
		$grid->label('Total');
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
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('bultos');
		$grid->label('Bultos');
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

		$grid->addField('unidades');
		$grid->label('Unidades');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('observa');
		$grid->label('Observaci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->addField('observ1');
		$grid->label('Observaci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('transac');
		$grid->label('Transaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
			'formatter'     => 'ltransac'
		));



		$grid->addField('ciudad');
		$grid->label('Ciudad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));

		$grid->addField('piquero');
		$grid->label('Recolec');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('piqini');
		$grid->label('Inicio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Inicio" }'
		));

		$grid->addField('piqfin');
		$grid->label('Fin');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fin" }'
		));


/*
		$grid->addField('presup');
		$grid->label('Presupuesto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('anticipo');
		$grid->label('Anticipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('entregar');
		$grid->label('Entregar');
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

		$grid->addField('descuento');
		$grid->label('Desc%');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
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


		$grid->addField('impresa');
		$grid->label('Impresa');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('imprepa');
		$grid->label('ImPrepa');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$aprob = 'true';
		if($this->datasis->puede_proteo('sfacautoriza')){
			$aprob = 'false';
		}

		$grid->addField('aprobado');
		$grid->label('Aprob');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'hidden'        => $aprob,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: {"S":"Aprobar","N":"No Aprobado"},  style:"width:120px"}',
			'editrules'     => '{ required:true}',
			'stype'         => "'text'",
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.prepara !== undefined){
					if(aData.prepara=="S"){
						tips = "Aprobado";
					}else{
						tips = "No Aprobado";
					}
				}
				return \'title="\'+tips+\'"\';
			}'


			/*
			'align'         => "'center'",
			'hidden'        => $aprob,
			'width'         => 40,
			'editable'      => 'true',
			'search'        => 'true'*/
		));

		$grid->addField('promotor');
		$grid->label('Prtor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 4 }',
		));

		$grid->addField('hautoriza');
		$grid->label('Hora Autoriza');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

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

		$grid->addField('ruta');
		$grid->label('Ruta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));
	

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);

		$grid->setOnSelectRow('
			function(id){
				if(typeof id === "string"){
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					var ret  = $(this).getRowData(id);
					var mlog = ""; 
					var mhora = "<br>"+ret.hautoriza+" ";
					$.post("'.site_url('ventas/pfac/buscalog/').'/"+id, 
						function( data ) { mlog = data; });
					$.ajax({
						url: "'.site_url('ventas/scli/respfac/').'/"+id,
						success: function(msg){
							$("#ladicional").html(ret.observa+ret.observ1+" H:"+ret.hora+msg+mlog+mhora);
						}
					});
				}
				calselec();
			}
		');

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.status == "P"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#008B00" });
				}else if(aData.status =="F"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#2F3CAD" });
				}else if(aData.status =="B"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#FFDD00" });
				}else if(aData.status =="C"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#000000", background:"#F0FFFF" });
				}else if(aData.status =="X"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#C90623" });
				}else if(aData.status =="T"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#D5D1CF" });
				}else if(aData.status =="A"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#1EA961" });
				}else{
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#660088" });
				}

				if(aData.imprepa == "S"){
					$(this).jqGrid( "setCell", rid, "numero","", {"border-right":"5px solid", "border-color":"#B97809" });
				}else{
					$(this).jqGrid( "setCell", rid, "numero","", {"border-right":"",          "border-color":"" });
				}

				if(aData.prepago == "S"){
					$(this).jqGrid( "setCell", rid, "prepago","", { background:"#ADD8E6"});
				}else{
					$(this).jqGrid( "setCell", rid, "prepago","", { background:"#FFFFFF"});
				}

				if(aData.autoriza == "S"){
					$(this).jqGrid( "setCell", rid, "autoriza","", {color:"#FFFFFF", background:"#7FF705"});
				}else{
					$(this).jqGrid( "setCell", rid, "autoriza","", {color:"#000000", background:"#FFFFFF"});
				}

				if(aData.prepara == "S" && (aData.factura == "" || aData.factura == null )){
					$(this).jqGrid( "setCell", rid, "prepara","", {color:"#000000", background:"#FFFF00"});
				}else{
					$(this).jqGrid( "setCell", rid, "prepara","", {color:"#000000", background:"#FFFFFF"});
				}

				if(aData.promotor == "IN"){
					$(this).jqGrid( "setCell", rid, "vd","", {color:"#FFFFFF", background:"#1F317E"});
				}else if(aData.promotor =="FT"){
					$(this).jqGrid( "setCell", rid, "vd","", {color:"#FFFFFF", background:"#4D4D4D"});
				}else{
					$(this).jqGrid( "setCell", rid, "vd","", {color:"#000000", background:"#FFFFFF"});
				}
			}'
		);


		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('PFAC','INCLUIR%') || $this->datasis->sidapuede('PFAC','PFACINCLU%'));
		$grid->setEdit(   $this->datasis->sidapuede('PFAC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PFAC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PFAC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		//$grid->setOndblClickRow('');

		$grid->setBarOptions('addfunc: pfacadd, editfunc: pfacedit, delfunc: pfacdel, viewfunc: pfacshow');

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
	// Busca ultimos comentarios en logusu
	function buscalog($id){
		$numero = $this->datasis->dameval('SELECT numero FROM pfac WHERE id='.$id);

		//Eliminar repetidos
		$this->limpiar_repetidos($numero);
		$mSQL     = 'SELECT SUM(cana) cana FROM itpfac WHERE numa="'.$numero.'"';
		$unidades = intval($this->datasis->dameval($mSQL));
		
		$this->db->query('UPDATE pfac SET unidades='.$unidades.' WHERE id='.$id);
		$sale = 'Unidades:'.$unidades;
		$lusu = '';
		//$lusu = $this->datasis->damereg('SELECT comenta, fecha, hora FROM logusu WHERE modulo="PFAC" AND comenta LIKE "%'.$id.'%" ORDER BY id DESC LIMIT 1');
		if ( empty($lusu) )
			echo $sale;
		else
			echo $sale.' '.$lusu['comenta'].' '.dbdate_to_human($lusu['fecha']).' '.$lusu['hora'];

		$pfac = $this->datasis->damereg('SELECT * FROM pfac WHERE id='.$id);
		// Arregla si hay error de Back Order
		if ($pfac['status'] == 'B'){
			$mSQL = "SELECT count(*) FROM sfac WHERE maestra IN (SELECT factura FROM pfac WHERE id=".$id.") AND tipo_doc = 'F'";
			// Si no tiene facturas no puede estar en BO
			if ( $this->datasis->dameval($mSQL) == 0){
				$this->db->query('UPDATE pfac   SET status="P", factura=NULL WHERE id='.$id);
				$this->db->query('UPDATE itpfac SET entregado=0 WHERE numa="'.$pfac['numero'].'"');
			}
		}
	}

	//******************************************************************
	//
	function limpiar_repetidos($a) {
		$i=0;
		$status=$this->db->query("SELECT autoriza FROM pfac WHERE numero='$a'")->row();
		if($status->autoriza!='S' && $status->autoriza!='C') { 
			$bd = $this->db->query("SELECT codigoa, cana FROM itpfac WHERE numa='$a'"); 
			foreach($bd->result() as $dt ) { 
				$bd2 = $this->db->query("SELECT id FROM itpfac WHERE numa='$a' && codigoa='$dt->codigoa' && cana='$dt->cana' && lote is null");
				if($bd2->num_rows()>1) {  $i=0;
					foreach($bd2->result() as $dt2) { $i++;
						if($i>1) {
							$this->db->query("DELETE FROM itpfac WHERE id='$dt2->id'");
						}
					}
				}
			}
		}
		if($i>0) { echo "<script>console.log('Se procesaron ".$i." repetidos');</script>"; }
	}

	//******************************************************************
	// Arregla los lotes
	function loteneg(){
		//error_reporting(0);
		$bd = $this->db->query("SELECT codigo,lote FROM lotesinv WHERE existen<0 && consig='S'"); 
		$i  = 0;

		if($bd->num_rows()>0) {
			foreach($bd->result() as $dt) {
				$bd2 = $this->db->query("SELECT SUM(IF(a.tipoa!='F',a.cana*-1,a.cana)) cana FROM sitems AS a  WHERE a.lote='$dt->lote' && a.codigoa='$dt->codigo' && a.fecha>='20220715';")->row();
				$bd3 = $this->db->query("SELECT SUM(b.cantidad) cana FROM ordclote AS b JOIN ordc AS c ON b.numero=c.numero JOIN itordc d ON d.numero=c.numero  WHERE b.lote='$dt->lote' && d.codigo='$dt->codigo' && d.modifica>='20220715' && (c.`status`='CE' || c.`status`='BA');"); $dt3=$bd3->row();
				if($bd3->num_rows()>0) {
					$existen=$dt3->cana-$bd2->cana;
					if($existen>0) { $i++;
						$this->db->query("UPDATE lotesinv SET existen='$existen' WHERE lote='$dt->lote' && codigo='$dt->codigo' && consig='S'");
					} else {
						$bd4=$this->db->query("SELECT NULL FROM lotesinv WHERE codigo='$dt->codigo' && consig='S'")->num_rows(); 
						if($bd4==1) { $i++;
							$bd5=$this->db->query("SELECT existen FROM itsinv WHERE codigo='$dt->codigo' && alma='0001'")->row();
							$this->db->query("UPDATE lotesinv SET existen='$bd5->existen' WHERE lote='$dt->lote' && codigo='$dt->codigo' && consig='S'");
						 } else { $i++;
							$this->db->query("UPDATE lotesinv SET existen='0' WHERE lote='$dt->lote' && codigo='$dt->codigo' && consig='S'");
						  }
					}
				} else { $i++;
					$this->db->query("UPDATE lotesinv SET existen='0' WHERE lote='$dt->lote' && codigo='$dt->codigo' && consig='S'");
				}
			}
		}
		$this->lotes0();	
	}

	function lotes0() {
		error_reporting(0);
		$bd=$this->db->query("SELECT codigo,lote FROM lotesinv WHERE existen=0 && consig='S'"); $i=0;
		if($bd->num_rows()>0) {
			foreach($bd->result() as $dt) {
					$bd2=$this->db->query("SELECT NULL FROM lotesinv WHERE codigo='$dt->codigo' && consig='S'")->num_rows();
					if($bd2==1){
						$bd3=$this->db->query("SELECT existen FROM itsinv WHERE codigo='$dt->codigo' && alma='0001'")->row();
						$this->db->query("UPDATE lotesinv SET existen='$bd3->existen' WHERE lote='$dt->lote' && codigo='$dt->codigo' && consig='S'");
						if($this->db->affected_rows()>0) { $i++; }
					} else {
						$bd4=$this->db->query("SELECT lote FROM lotesinv WHERE codigo='$dt->codigo' && existen>0 && consig='S'"); $dt4=$bd4->row();
						if($bd4->num_rows()==1) {
							$bd5=$this->db->query("SELECT existen FROM itsinv WHERE codigo='$dt->codigo' && alma='0001'")->row();
							$this->db->query("UPDATE lotesinv SET existen='$bd5->existen' WHERE lote='$dt4->lote' && codigo='$dt->codigo' && consig='S'");
							if($this->db->affected_rows()>0) { $i++; }
						} else if($bd4->num_rows()==0) {
							$bd6=$this->db->query("SELECT lote FROM lotesinv WHERE codigo='$dt->codigo' && consig='S' ORDER BY id DESC;"); $dt6=$bd6->row();
							$bd5=$this->db->query("SELECT existen FROM itsinv WHERE codigo='$dt->codigo' && alma='0001'")->row();
							$this->db->query("UPDATE lotesinv SET existen='$bd5->existen' WHERE lote='$dt6->lote' && codigo='$dt->codigo' && consig='S'");
							if($this->db->affected_rows()>0) { $i++; }
						}
					}
				
			}
		} 
		$this->loteajuste();
	}

	//******************************************************************
	// 
	function loteajuste() {
		$mSQL = '
		SELECT a.codigo, a.lote, b.existen 
		FROM lotesinv AS a 
		JOIN itsinv   AS b ON a.codigo=b.codigo 
		WHERE a.existen!=b.existen AND b.alma="0001" AND a.consig="S" 
		GROUP BY a.codigo,a.lote'; 
		$bd = $this->db->query($mSQL); 
		$i  = 0;
		if($bd->num_rows()>0) {
			foreach($bd->result() as $dt) {
				$bd2 = $this->datasis->dameval('SELECT count(*) FROM lotesinv WHERE codigo="'.$dt->codigo.'" AND consig="S"');
				if( $bd2 == 1) {
					$this->db->query("UPDATE lotesinv SET existen=? WHERE codigo=? AND lote=? AND consig='S'",[$dt->existen,$dt->codigo,$dt->lote]);
					if($this->db->affected_rows()>0) $i++;
				}
			}
		}
		$this->db->query('DELETE FROM lotesinv WHERE consig="N" AND existen<=0');
	}


	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid = $this->jqdatagrid;

		$is_sta=false;
		$mWHERE = $grid->geneTopWhere('view_pfac');
		foreach($mWHERE as $ww){
			if($ww[1]=='status'){
				$is_sta=true;
				break;
			}
		}
		if(!$is_sta){ $mWHERE[] = array('<>', 'status', 'T', '' ); }

		$response   = $grid->getData('view_pfac', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$this->loteneg();
		$oper     = $this->input->post('oper');
		$id       = $this->input->post('id');

		$autoriza = strtoupper($this->input->post('autoriza'));
		$bultos   = $this->input->post('bultos');

		$data   = $_POST;
		$mcodp  = 'numero';
		$check    = 0;
		$autoc    = $data['autoriza'];
		$observa  = $data['observa'];
		$observ1  = $data['observ1'];

		if ( $observa != '' && substr($observa,0,7)!='#SACS: ' ) $observa = '#SACS: '.$observa; 

		unset($data['oper']);
		unset($data['id']);
		unset($data['observa']);
		unset($data['observ1']);

		if ($oper == 'edit') {

			$dbid = $this->db->escape($id);
			// Lidia con la observacion
			$this->db->where("id", $id);
			$this->db->update('pfac', array('observa'=>$observa, 'observ1'=>$observ1 ));

			$eante = $this->datasis->damereg('SELECT * FROM pfac WHERE id='.$dbid);

			if ( trim($eante['referen']) == 'P' ){
				// Pide autorizacion
				if(!$this->datasis->puede_proteo('pfacausico')){
					echo 'No tiene permisos para autorizar sicotropicos';
					return;
				}				
			}

			$this->preautoriza($id);
/*
			// Revisa si tiene detalle
			$hay = $this->datasis->dameval('SELECT sum(cana) FROM itpfac WHERE numa ="'.$eante['numero'].'"');
			if ( $hay == 0) {
				$data = array();
				$data['autoriza'] = 'N';
				$this->db->where("id", $id);
				$this->db->update('pfac', $data);
				echo 'No se encontraron articulos en Nro:'.$eante['numero'];
				return;
			}

			// Revisa si ya se imprimio
			if ( $eante['imprepa'] == 'S' && $eante['autoriza'] == 'S' ){
				echo 'No se puede desautorizar pedidos ya impresos';
				return;
			}

			// Revisa si ya se preparo
			if ( $eante['prepara'] != 'N' && $eante['autoriza'] == 'S' ){
				echo 'No se puede desautorizar pedidos preparados o en proceso';
				return;
			}

			// Si es prepago 
			$prepago = true;
			if ( $eante['prepago'] == 'S' ){
				if ( empty($eante['nanticipo']) ){
					$prepago = false;
				}
			}

			if ( $autoriza == 'S' && $eante['autoriza']=='C' && $prepago ){
				$this->db->where("id", $id);
				$data['hautoriza'] = date('Y-m-d h:i:s');
				$this->db->update('pfac', $data);
				logusu('PFAC',"Se autorizo el pedido Condicional ".$id." MODIFICADO");
				echo "Autorizado pedido condicionado";

			}elseif ( $autoriza == 'C' && $eante['autoriza']=='S'  ){
				$this->db->where("id", $id);
				$data['hautoriza'] = date('Y-m-d h:i:s');
				$this->db->update('pfac', $data);
				logusu('PFAC',"Se desautorizo el pedido a Condicional ".$id." MODIFICADO");
				echo "Pedido Autorizado";

			}elseif ( $autoriza == 'N' && $eante['autoriza']=='S' ){
				$this->db->where("id", $id);
				$data['hautoriza'] = date('Y-m-d h:i:s');
				$this->db->update('pfac', $data);
				// Debe liberar la Mercancia
				$this->reserva( $autoriza, $id);
				logusu('PFAC',"Se desautorizo el pedido".$id." MODIFICADO");
				echo "Pedido Autorizado";

			}elseif ( $autoriza == 'N' && $eante['autoriza']=='C' && $prepago){
				$this->db->where("id", $id);
				$data['hautoriza'] = date('Y-m-d h:i:s');
				$this->db->update('pfac', $data);
				// Debe liberar la Mercancia
				$this->reserva( $autoriza, $id);
				logusu('PFAC',"Se desautorizo el pedido Condicionado ".$id." MODIFICADO");
				echo "Pedido Autorizado";

			}elseif ( $autoriza != $eante['autoriza'] && $prepago ){
				// Si esta activado reserva 
				$reservar = $this->datasis->traevalor('PFACRESERVA','Reserva la mercancia en un almacen temporal (S/N)');;
				if ( $reservar == 'S' ){
					$this->reserva( $autoriza, $id);
				}
				$this->db->where("id", $id);
				$data['hautoriza'] = date('Y-m-d h:i:s');
				$this->db->update('pfac', $data);
				if ($autoriza == 'C')
					logusu('PFAC',"Pedido Condicionado  ".$id." MODIFICADO");
				else
					logusu('PFAC',"Pedido Autorizado  ".$id." MODIFICADO");
				echo "Pedido Autorizado";

			} else {
				echo "Sin Cambio";
			}
*/
		}
	}


	//******************************************************************
	// Reserva la mercancia del pedido
	function reserva($autoriza,$id){
		$pfac    = $this->datasis->damereg('SELECT * FROM pfac WHERE id='.$id);
		$numero  = $pfac['numero'];
		$almacen = $this->datasis->dameval('SELECT almacen FROM usuario WHERE us_codigo='.$this->db->escape($this->session->userdata('usuario')));
		if ($almacen == '') $almacen = '0001' ;
		$dbalma  = $this->db->escape($almacen);

		$this->ajusta($id);

		$query  = $this->db->query("SELECT codigoa, cana+COALESCE(bonifica,0) cana FROM itpfac WHERE numa='${numero}'");
		// Utiliza el almacen del usuario
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$dbcodigo = $this->db->escape($row->codigoa);
				if ( $autoriza == 'S' ){
					// Descuenta del almacen principal
					$mSQL = "UPDATE itsinv SET existen=existen-'$row->cana' WHERE alma=${dbalma} AND codigo=${dbcodigo}";
					$this->db->query($mSQL);
					$mSQL = "UPDATE sinv SET existen=existen-'$row->cana' WHERE codigo=${dbcodigo}";
					$this->db->query($mSQL);
					$mSQL = "UPDATE pfac SET reserva='S' WHERE id='$id'";
					$this->db->query($mSQL);
					$ped=$this->db->query("SELECT * FROM itpfac WHERE numa='$numero' && codigoa='$row->codigoa'")->row();
					$logped=array('pedido'=>$numero,'codigoa'=>$ped->codigoa,'cana'=>$ped->cana,'monto'=>$ped->tota,'fecha'=>date('Y-m-d H:i:s')); $this->db->insert_ignore("logped",$logped);
					$this->ponelotes($numero,$row->codigoa);

				}elseif ( $autoriza == 'C' ){
					// Descuenta del almacen principal para reservar
					$mSQL = "UPDATE itsinv SET existen=existen-'$row->cana' WHERE alma=${dbalma} AND codigo=${dbcodigo}";
					$this->db->query($mSQL);
					$mSQL = "UPDATE sinv SET existen=existen-'$row->cana' WHERE codigo=${dbcodigo}";
					$this->db->query($mSQL);
					$mSQL = "UPDATE pfac SET reserva='S' WHERE id='$id'";
					$this->db->query($mSQL);
					$ped=$this->db->query("SELECT * FROM itpfac WHERE numa='$numero' && codigoa='$row->codigoa'")->row();
					$logped=array('pedido'=>$numero,'codigoa'=>$ped->codigoa,'cana'=>$ped->cana,'monto'=>$ped->tota,'fecha'=>date('Y-m-d H:i:s')); $this->db->insert_ignore("logped",$logped);
					$this->ponelotes($numero,$row->codigoa);
				}else{
					// Devuelve del almacen por desautorizacion
					$mSQL = "UPDATE itsinv SET existen=existen+'$row->cana' WHERE alma=${dbalma} AND codigo=${dbcodigo}";
					$this->db->query($mSQL);
					$mSQL = "UPDATE sinv SET existen=existen+'$row->cana' WHERE codigo=${dbcodigo}";
					$this->db->query($mSQL);
					$mSQL = "UPDATE pfac SET reserva='N' WHERE id='$id'";
					$this->db->query($mSQL);
					$this->quitalotes($numero);
				}
			}
		}
	}

	//******************************************************************
	// Pone lotes al pedido
	/*function ponelotes($numero){
		$dbnumero = $this->db->escape($numero);
		$query = $this->db->query('SELECT a.id, a.codigoa, a.cana, a.lote FROM itpfac a JOIN sinv b ON a.codigoa=b.codigo WHERE b.lote="S" AND a.numa='.$dbnumero);
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				if(!empty($row->lote)) continue;
				$dbcodigo = $this->db->escape($row->codigoa);
				$mSQL = "SELECT count(*) cana FROM lotesinv WHERE existen>0 AND codigo= ${dbcodigo} ORDER BY vence LIMIT 1";
				$hay  = $this->datasis->dameval($mSQL);
				if ($hay>0)
					$mSQL = "SELECT * FROM lotesinv WHERE existen>0 AND codigo= ${dbcodigo} ORDER BY vence LIMIT 1";
				else
					$mSQL = "SELECT * FROM lotesinv WHERE codigo= ${dbcodigo} ORDER BY vence LIMIT 1";

				$lote = $this->datasis->damereg($mSQL);
				if(!empty($lote)){
					$this->db->query('UPDATE itpfac SET lote="'.$lote['lote'].'" WHERE id='.$row->id);
					// Descuenta del lote 
					$this->db->query('UPDATE lotesinv SET existen=existen-"'.$row->cana.'" WHERE id='.$lote['id']);
				}
			}
		}
	}*/

	
	function ponelotes($num,$cod) {
		$bd2=$this->db->query("SELECT id, lote, existen, vence, consig FROM lotesinv WHERE codigo='$cod' && existen>0 ORDER BY consig, vence ASC");
		if($bd2->num_rows()>0) {
			$i=0;
			foreach ($bd2->result() as $dt2) { $i++;
				$val=$this->db->query("SELECT * FROM itpfac WHERE numa='$num' && codigoa='$cod'")->row();
				$bdorg=$this->db->query("SELECT sum(existen) cana FROM (SELECT existen FROM lotesinv WHERE codigo='$cod' && existen>0 ORDER BY consig,vence ASC LIMIT $i) AS cana;")->row();
				if($val->cana<=$dt2->existen && ($val->lote==null || $val->lote=='') /*&& $i==1*/) {
					$this->db->query("UPDATE itpfac SET lote='$dt2->lote', consig='$dt2->consig' WHERE id='$val->id'");
					$cant=$dt2->existen-$val->cana;
					$this->db->query("UPDATE lotesinv SET existen='$cant' WHERE id='$dt2->id'"); 
					break;
				} /*elseif($val->cana<=$dt2->existen && ($val->lote==null || $val->lote=='') && $i==2) {
					$bd3=$this->db->query("SELECT id, lote, existen, vence,consig FROM lotesinv WHERE codigo='$cod' && existen>12 ORDER BY consig,vence ASC LIMIT 1")->row();
					$tota=$bd3->existen*$val->preca;
					$this->db->query("UPDATE itpfac SET cana='$bd3->existen', lote='$bd3->lote', tota='$tota', mostrado='$tota', consig='$bd3->consig' WHERE id='$val->id'");
					$this->db->query("UPDATE lotesinv SET existen='0.00' WHERE id='$bd3->id'");
					$cantnew=$val->cana-$bd3->existen; $bd4=$this->db->query("SELECT max(id) id FROM itpfac")->row(); $idnew=$bd4->id+1; $totanew=$cantnew*$val->preca;
					$datos=array('id'=>$idnew,'numa'=>$val->numa,'codigoa'=>$val->codigoa,'desca'=>$val->desca,'cana'=>$cantnew,'preca'=>$val->preca,'tota'=>$totanew,'iva'=>$val->iva,'fecha'=>$val->fecha,'costo'=>$val->costo,'pvp'=>$val->pvp,'mostrado'=>$totanew,'usuario'=>$val->usuario,'estampa'=>$val->estampa,'hora'=>$val->hora,'transac'=>$val->transac,'producido'=>$val->producido,'bonifica'=>$val->bonifica);
					$bd5=$this->db->insert('itpfac',$datos);
					if($bd5) { 
						$this->db->query("UPDATE itpfac SET lote='$dt2->lote', consig='$dt2->consig' WHERE id='$idnew'"); 
						$cant=$dt2->existen-$cantnew;
						$this->db->query("UPDATE lotesinv SET existen='$cant' WHERE id='$dt2->id'"); 
						break;
					}
				} elseif($val->cana<=$dt2->existen && ($val->lote==null || $val->lote=='') && $i==3) {
					$bd3=$this->db->query("SELECT id, lote, existen, vence, consig FROM lotesinv WHERE codigo='$cod' && existen>12 ORDER BY consig,vence ASC LIMIT 1")->row();
					$bd6=$this->db->query("SELECT id, lote, existen, vence, consig FROM lotesinv WHERE codigo='$cod' && existen>12 ORDER BY consig,vence ASC LIMIT 1,1")->row();
					$tota1=$bd3->existen*$val->preca;
					$tota2=$bd6->existen*$val->preca;
					$this->db->query("UPDATE itpfac SET cana='$bd3->existen', lote='$bd3->lote',consig='$bd3->consig', tota='$tota1', mostrado='$tota1' WHERE id='$val->id'");
					$this->db->query("UPDATE lotesinv SET existen='0.00' WHERE id='$bd3->id'");
					$bd7=$this->db->query("SELECT max(id) id FROM itpfac")->row(); $idnew2=$bd7->id+1;
					$datos2=array('id'=>$idnew2,'numa'=>$val->numa,'codigoa'=>$val->codigoa,'desca'=>$val->desca,'cana'=>$bd6->existen,'preca'=>$val->preca,'tota'=>$tota2,'iva'=>$val->iva,'fecha'=>$val->fecha,'costo'=>$val->costo,'pvp'=>$val->pvp,'mostrado'=>$tota2,'usuario'=>$val->usuario,'estampa'=>$val->estampa,'hora'=>$val->hora,'transac'=>$val->transac,'producido'=>$val->producido,'bonifica'=>$val->bonifica);
					$bd8=$this->db->insert('itpfac',$datos2);
					if ($bd8>0) {$this->db->query("UPDATE itpfac SET lote='$bd6->lote', consig='$bd6->consig' WHERE id='$idnew2'"); $this->db->query("UPDATE lotesinv SET existen='0.00' WHERE id='$bd6->id'"); }
					$cantnew=$val->cana-$bd3->existen-$bd6->existen;
					$bd4=$this->db->query("SELECT max(id) id FROM itpfac")->row(); $idnew3=$bd4->id+1; $totanew=$cantnew*$val->preca; $datos3=array('id'=>$idnew3,'numa'=>$val->numa,'codigoa'=>$val->codigoa,'desca'=>$val->desca,'cana'=>$cantnew,'preca'=>$val->preca,'tota'=>$totanew,'iva'=>$val->iva,'fecha'=>$val->fecha,'costo'=>$val->costo,'pvp'=>$val->pvp,'mostrado'=>$totanew,'usuario'=>$val->usuario,'estampa'=>$val->estampa,'hora'=>$val->hora,'transac'=>$val->transac,'producido'=>$val->producido,'bonifica'=>$val->bonifica);
					$bd5=$this->db->insert('itpfac',$datos3);
					if($bd5) { 
						$this->db->query("UPDATE itpfac SET lote='$dt2->lote',consig='$dt2->consig' WHERE id='$idnew3'"); 
						$cant=$dt2->existen-$cantnew;
						$this->db->query("UPDATE lotesinv SET existen='$cant' WHERE id='$dt2->id'"); 
						break;
					}
				} else if($val->cana<=$bdorg->cana && ($val->lote==null || $val->lote=='') && $i==3) {
					$bd3=$this->db->query("SELECT id, lote, existen, vence,consig FROM lotesinv WHERE codigo='$cod' && existen>12 ORDER BY consig,vence ASC LIMIT 1")->row();
					$bd6=$this->db->query("SELECT id, lote, existen, vence,consig FROM lotesinv WHERE codigo='$cod' && existen>12 ORDER BY consig,vence ASC LIMIT 1,1")->row();
					$tota1=$bd3->existen*$val->preca;
					$tota2=$bd6->existen*$val->preca;
					$this->db->query("UPDATE itpfac SET cana='$bd3->existen', lote='$bd3->lote',consig='$bd3->consig', tota='$tota1', mostrado='$tota1' WHERE id='$val->id'");
					$this->db->query("UPDATE lotesinv SET existen='0.00' WHERE id='$bd3->id'");
					$bd7=$this->db->query("SELECT max(id) id FROM itpfac")->row(); $idnew2=$bd7->id+1;
					$datos2=array('id'=>$idnew2,'numa'=>$val->numa,'codigoa'=>$val->codigoa,'desca'=>$val->desca,'cana'=>$bd6->existen,'preca'=>$val->preca,'tota'=>$tota2,'iva'=>$val->iva,'fecha'=>$val->fecha,'costo'=>$val->costo,'pvp'=>$val->pvp,'mostrado'=>$tota2,'usuario'=>$val->usuario,'estampa'=>$val->estampa,'hora'=>$val->hora,'transac'=>$val->transac,'producido'=>$val->producido,'bonifica'=>$val->bonifica);
					$bd8=$this->db->insert('itpfac',$datos2);
					if ($bd8>0) {$this->db->query("UPDATE itpfac SET lote='$bd6->lote',consig='$bd6->consig' WHERE id='$idnew2'"); $this->db->query("UPDATE lotesinv SET existen='0.00' WHERE id='$bd6->id'"); }
					$cantnew=$val->cana-$bd3->existen-$bd6->existen; 
                    $bd4=$this->db->query("SELECT max(id) id FROM itpfac")->row(); $idnew3=$bd4->id+1; $totanew=$cantnew*$val->preca;
					$datos3=array('id'=>$idnew3,'numa'=>$val->numa,'codigoa'=>$val->codigoa,'desca'=>$val->desca,'','cana'=>$cantnew,'preca'=>$val->preca,'tota'=>$totanew,'iva'=>$val->iva,'fecha'=>$val->fecha,'costo'=>$val->costo,'pvp'=>$val->pvp,'mostrado'=>$totanew,'usuario'=>$val->usuario,'estampa'=>$val->estampa,'hora'=>$val->hora,'transac'=>$val->transac,'producido'=>$val->producido,'bonifica'=>$val->bonifica);
					$bd5=$this->db->insert('itpfac',$datos3);
					if($bd5) { 
						$this->db->query("UPDATE itpfac SET lote='$dt2->lote',consig='$dt2->consig' WHERE id='$idnew3'"); 
						$cant=$dt2->existen-$cantnew;
						$this->db->query("UPDATE lotesinv SET existen='$cant' WHERE id='$dt2->id'"); 
						break;
					}
				} */ else if($i==3 || $i==4) {
					$this->db->query("UPDATE itpfac SET lote='REPORTA' WHERE id='$val->id'");
					break;
				}
			}
		} else {
			$val=$this->db->query("SELECT cana,lote FROM itpfac WHERE numa='$num' && codigoa='$cod'")->row();
            $this->db->query("UPDATE itpfac SET lote='REPORTA' WHERE id='$val->id'");
        }
	}


	//******************************************************************
	// Quita lotes al pedido
	function quitalotes($numero){
		$dbnumero = $this->db->escape($numero);
		$query = $this->db->query('SELECT a.id, a.codigoa, a.cana, a.lote FROM itpfac a JOIN sinv b ON a.codigoa=b.codigo WHERE b.lote="S" AND a.numa='.$dbnumero);
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$dbcodigo = $this->db->escape($row->codigoa);
				$lote = $row->lote;
				if(!empty($lote)){
					$this->db->query('UPDATE itpfac SET lote="" WHERE id='.$row->id);
					// Devuelve al lote 
					$this->db->query('UPDATE lotesinv SET existen=existen+"'.$row->cana.'" WHERE codigo='.$dbcodigo.' AND lote='.$this->db->escape($lote));
				}
			}
		}
	}


	//******************************************************************
	//  Definicion del Grid y la Forma
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('numa');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('codigoa');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('desca');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('cana');
		$grid->label('Cant.');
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

		$grid->addField('existen');
		$grid->label('Actual');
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

		$grid->addField('disponible');
		$grid->label('Disp.');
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

		$grid->addField('bonifica');
		$grid->label('Bon.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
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
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('tota');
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

		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));


		$grid->addField('iva');
		$grid->label('Tasa');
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
/*
		$grid->addField('vendedor');
		$grid->label('Vendedor');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
*/
		$grid->addField('entregado');
		$grid->label('Entregado');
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

		$grid->addField('pvp');
		$grid->label('PVP');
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

		$grid->addField('ultimo');
		$grid->label('C.Ultimo');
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

		$grid->addField('utilidad');
		$grid->label('Utilidad');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('porcen');
		$grid->label('Margen%');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 77,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		/*
		$grid->addField('diasinv');
		$grid->label('D.Inv');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		*/

		$grid->addField('activo');
		$grid->label('Activo');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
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

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('base1');
		$grid->label('Base 1');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('base2');
		$grid->label('Base 2');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('base3');
		$grid->label('Base 3');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('base4');
		$grid->label('Base 4');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.activo !== undefined){
					if(aData.status !== "C"){
						if(aData.activo == "N"){
							$(this).jqGrid( "setCell", rid, "codigoa","", { "text-decoration":"line-through", background:"#AFEFCF" });
						}else{
							$(this).jqGrid( "setCell", rid, "codigoa","", { "text-decoration":"", background:"" });
						}

						ddd = aData.disponible;
						ccc = aData.cana;
						ddd = ddd.replace(",","");
						ccc = ccc.replace(",","");
						dispon = parseFloat(ddd);
						cantid = parseFloat(ccc);

						if(dispon < cantid){
							$(this).jqGrid( "setCell", rid, "cana","", {color:"#FFFFFF", background:"#C90623" });
						}else if( dispon == cantid ) {
							$(this).jqGrid( "setCell", rid, "cana","", {color:"#000000", background:"#FFA500" });
						}else {
							$(this).jqGrid( "setCell", rid, "cana","", {color:"", background:"" });
						}
						if(aData.preca-aData.base1!=0 && aData.preca-aData.base2!=0 && aData.preca-aData.base3!=0 && aData.preca-aData.base4!=0){
							$(this).jqGrid( "setCell", rid, "preca","", {color:"#000000", background:"#FFDD00" });
						}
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
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(2000);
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
	function getdatait($id=0){
		if($id === 0 ){
			$id = $this->datasis->dameval('SELECT MAX(id) AS val FROM pfac');
		}
		if(empty($id)) return '';
		$id  = intval($id);
		$row = $this->datasis->damerow("SELECT numero,status FROM pfac WHERE id=${id}");
		if(empty($row)) return '';

		$reservar = $this->datasis->traevalor('PFACRESERVA','Reserva la mercancia en un almacen temporal (S/N)');
		if ( $reservar <> 'S') $reservar = 'N';
		$numero   = $row['numero'];
		$status   = $row['status'];
		$dbnumero = $this->db->escape($numero);

		$orderby=' ORDER BY a.codigoa ';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itpfac');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		if( $reservar == 'S' ){
			$mSQL = "
				SELECT a.id, a.numa, a.codigoa, a.desca, a.cana+COALESCE(a.bonifica,0) cana, SUM(COALESCE(b.existen,0)) existen, a.preca, a.tota, a.iva, a.entregado, a.pvp, d.activo, e.status, a.lote,
				SUM(COALESCE(b.existen,0)) AS disponible, e.status, d.base1, d.base2, d.base3, d.base4, d.ultimo, (a.preca-d.ultimo)*cana AS utilidad,((a.preca*100/d.ultimo)-100) AS porcen, a.bonifica
				FROM itpfac a
				     JOIN itsinv b ON a.codigoa = b.codigo
				     JOIN caub   c ON b.alma    = c.ubica AND c.tipo='S'
				JOIN sinv  d ON a.codigoa = d.codigo
				JOIN pfac  e ON e.numero  = a.numa
				WHERE a.numa=${dbnumero} AND (a.cana+a.bonifica)>0
				GROUP BY a.codigoa,a.cana,a.lote ${orderby}";

		} else {
			if( $status != 'C' ){
				$mSQL = "
					SELECT a.id, a.numa, a.codigoa, a.desca, sum(a.cana+COALESCE(a.bonifica,0)) cana, SUM(COALESCE(b.existen,0)) existen, a.preca, a.tota, a.iva, a.entregado, a.pvp, d.activo, e.status, a.lote, a.bonifica,
					SUM(COALESCE(b.existen,0)) - (COALESCE((
						SELECT SUM(IF(bb.cana-bb.entregado>0,bb.cana-bb.entregado,0)) saldo
						FROM pfac AS aa JOIN itpfac AS bb ON aa.numero=bb.numa
						WHERE aa.status<>'C' AND bb.codigoa=a.codigoa AND aa.numero<>${dbnumero}),0)
					) AS disponible, e.status, d.base1, d.base2, d.base3, d.base4, d.ultimo, (a.preca-d.ultimo)*cana AS utilidad,((a.preca*100/d.ultimo)-100) AS porcen
					FROM itpfac a
					     JOIN itsinv b ON a.codigoa = b.codigo
					     JOIN caub   c ON b.alma    = c.ubica AND c.tipo='S'
					JOIN sinv  d ON a.codigoa = d.codigo
					JOIN pfac  e ON e.numero  = a.numa
					WHERE a.numa=${dbnumero} AND (a.cana+a.bonifica)>0
					GROUP BY a.codigoa,a.cana, a.lote ${orderby}";
			} else {
				$mSQL    = "
					SELECT a.id, a.numa, a.codigoa, a.desca, sum(a.cana+COALESCE(a.bonifica,0)) cana, SUM(COALESCE(b.existen,0)) existen, a.preca, a.tota, a.iva, a.entregado, a.pvp, d.activo, 0 disponible, e.status, a.lote,
						d.base1, d.base2, d.base3, d.base4, d.ultimo, (a.preca-d.ultimo)*a.cana AS utilidad,((a.preca*100/d.ultimo)-100) AS porcen, a.bonifica
					FROM itpfac a
					LEFT JOIN itsinv b ON a.codigoa = b.codigo
					LEFT JOIN caub   c ON b.alma    = c.ubica AND c.tipo='S'
					JOIN sinv  d ON a.codigoa = d.codigo
					JOIN pfac  e ON e.numero  = a.numa
					WHERE a.numa=${dbnumero} AND (a.cana+a.bonifica)>0
					GROUP BY a.codigoa, a.cana ,a.lote ${orderby}";
			}
		}

		$grid    = $this->jqdatagrid;
		$response= $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Quita Recolector
	//
	function recole($id){
		$dbid = $this->db->escape($id);
		$this->db->query('UPDATE pfac SET piquero=NULL, piqini=NULL, piqfin=NULL WHERE id='.$dbid);
		echo 'Pedido liberado para recoleccion';
	}

	//******************************************************************
	// Descuento Autorizado
	//
	function descu($id){
		$dbid   = $this->db->escape($id);
		$descu  = floatval($this->input->post('descu'));
		$mSQL  = 'UPDATE pfac SET descuento='.$descu.' WHERE (factura="" OR factura IS NULL) AND id='.$dbid;
		$this->db->query($mSQL);
		echo 'Descuento aplicado de '.$descu.'% '; //.$mSQL;
	}

	//******************************************************************
	// Desmarcar Pedido
	//
	function impm($id){
		$dbid   = $this->db->escape($id);
		$mSQL  = 'UPDATE pfac SET imprepa="N" WHERE (factura="" OR factura IS NULL) AND id='.$dbid;
		$this->db->query($mSQL);
		echo 'Pedido Desmarcado ';
	}

	//******************************************************************
	// Ajusta el pedido
	//
	function ajusta($id){
		$dbid     = $this->db->escape($id);
		$rowval   = $this->datasis->damerow('SELECT * FROM pfac WHERE id='.$dbid);
		$reservar = $this->datasis->traevalor('PFACRESERVA','Reserva la mercancia en un almacen temporal (S/N)');
		if ( $reservar <> 'S') $reservar = 'N';

		if(!empty($rowval)){
			$status   = trim($rowval['status']);
			$cod_cli  = trim($rowval['cod_cli']);
			$numero   = trim($rowval['numero']);
			$dbnumero = $this->db->escape($numero);

			if( $reservar == 'S' ){
				if( $rowval['autoriza'] == 'S' ){
					echo 'Solo se pueden ajustar pedidos no autorizados';
					return false;
				}
				if( $rowval['autoriza'] == 'C' ){
					echo 'Solo se pueden ajustar pedidos no autorizados';
					return false;
				}
			}

			if(!in_array($status,array('P','A','T'))){
				echo 'Solo se pueden ajustar pedidos pendientes';
				return false;
			}

			if(in_array($status,array('P','B','A'))){
				$mSQL='UPDATE sinv JOIN itpfac ON sinv.codigo=itpfac.codigoa SET sinv.exdes=IF(sinv.exdes>(itpfac.cana-COALESCE(itpfac.entregado,0)),sinv.exdes-(itpfac.cana-COALESCE(itpfac.entregado,0)),0) WHERE itpfac.numa='.$dbnumero;
				$ban=$this->db->simple_query($mSQL);
			}

			if( $reservar == 'N' ){
				$mSQL     = "
					SELECT a.id, a.numa, a.codigoa, a.desca, a.cana, SUM(b.existen) existen, a.preca, a.tota, a.iva, a.entregado, a.pvp, d.activo, e.status,
					SUM(b.existen) - 
					(
						COALESCE((
							SELECT SUM(IF(bb.cana-bb.entregado>0,bb.cana-bb.entregado,0)) saldo
							FROM pfac AS aa JOIN itpfac AS bb ON aa.numero=bb.numa
							WHERE aa.status NOT IN ('C','T') AND bb.codigoa=a.codigoa AND aa.numero<>${dbnumero}),0)
					) disponible
					FROM itpfac a
					JOIN itsinv b ON a.codigoa = b.codigo
					JOIN caub   c ON b.alma    = c.ubica
					JOIN sinv   d ON a.codigoa = d.codigo
					JOIN pfac   e ON e.numero  = a.numa
					WHERE c.tipo='S' AND a.numa=${dbnumero} AND a.cana>0 GROUP BY a.codigoa";
			} else {
				$mSQL     = "
					SELECT a.id, a.numa, a.codigoa, a.desca, a.cana, SUM(b.existen) existen, a.preca, a.tota, a.iva, a.entregado, a.pvp, d.activo, e.status,
					SUM(b.existen) disponible
					FROM itpfac a
					JOIN itsinv b ON a.codigoa = b.codigo
					JOIN caub   c ON b.alma    = c.ubica
					JOIN sinv   d ON a.codigoa = d.codigo
					JOIN pfac   e ON e.numero  = a.numa
					WHERE c.tipo='S' AND a.numa=${dbnumero} AND a.cana>0 GROUP BY a.codigoa";
			}


			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$disponible= floatval($row->disponible);
					$entregado = floatval($row->entregado);
					$cana      = floatval($row->cana);
					$itcodigo  = trim($row->codigoa);
					$dbitcodigo= $this->db->escape($itcodigo);

					if( $cana > $disponible && trim($rowval['referen']) <> 'P' ){
						if($disponible > 0){
							// Cambia la cantidad
							$this->db->query('UPDATE itpfac SET cana='.$disponible.', tota=ROUND(preca*'.$disponible.',2) WHERE id='.$row->id);
							if($disponible>$entregado && in_array($status,array('P','B','A'))){
								$ccana= $disponible-$entregado;
								$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${ccana},exdes+${ccana}) WHERE codigo=${dbitcodigo}";
								$ban  = $this->db->escape($mSQL);
							}
						}else{
							// Elimina no hay disponibilidad
							$this->db->query('DELETE FROM itpfac WHERE id='.$row->id);
						}
					}else{
						if(in_array($status,array('P','B','A'))){
							$ccana = $cana-$entregado;
							if($ccana>0){
								$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${ccana},exdes+${ccana}) WHERE codigo=${dbitcodigo}";
								$ban  = $this->db->escape($mSQL);
							}
						}
					}
				}
				// Actualiza PFAC
				$totalg = $canasum = $renglones = 0;
				/*
				$mSQL = "SELECT COUNT(*) AS renglones, SUM(cana) AS canasum, SUM(tota) totals, SUM(tota+ROUND(tota*iva/100,2))-SUM(tota) iva, SUM(tota+ROUND(tota*iva/100,2)) totalg FROM itpfac WHERE numa=${dbnumero}";
				$mREG = $this->datasis->damerow($mSQL);
				if(!empty($mREG)){
					$totals    = floatval($mREG['totals']);
					$iva       = floatval($mREG['iva']);
					$totalg    = floatval($mREG['totalg']);
					$canasum   = floatval($mREG['canasum']);
					$renglones = intval($mREG['renglones']);

					$mSQL = "UPDATE pfac SET totals=${totals}, iva=${iva}, totalg=${totalg} WHERE numero=${dbnumero}";
					$ban  = $this->db->simple_query($mSQL);
				}*/
				$this->actutot($dbnumero);
				
				logusu('pfac', "Pedido ${numero} AJUSTADO CANTIDADES, Renglones: ${renglones}, Cliente: ${cod_cli}, TotalG: ${totalg}, Status: ${status}, Totalcana: ${canasum}");
			}
		}else{
			echo 'Pedido no encontrado';
		}
	}

	//*****************************************************************
	// Actualiza totales de precios
	function actutot($dbnumero){
		// Actualiza PFAC
		$totalg = $canasum = $renglones = 0;
		$mSQL = "SELECT COUNT(*) AS renglones, SUM(cana) AS canasum, SUM(tota) totals, SUM(tota+ROUND(tota*iva/100,2))-SUM(tota) iva, SUM(tota+ROUND(tota*iva/100,2)) totalg FROM itpfac WHERE numa=${dbnumero}";
		$mREG = $this->datasis->damerow($mSQL);
		if(!empty($mREG)){
			$totals    = floatval($mREG['totals']);
			$iva       = floatval($mREG['iva']);
			$totalg    = floatval($mREG['totalg']);
			$canasum   = floatval($mREG['canasum']);
			$renglones = intval($mREG['renglones']);

			$mSQL = "UPDATE pfac SET totals=${totals}, iva=${iva}, totalg=${totalg} WHERE numero=${dbnumero}";
			$ban  = $this->db->simple_query($mSQL);
		}
	}

	//******************************************************************
	// Actualiza totales de pedido
	function actupre($numero){
		$dbnumero = $this->db->escape($numero);

		$proye  = $this->datasis->traevalor('PFACPROY','Usar tasa proyectada','PFAC');
		$tasap  = 1;
		if ($proye == 'S')
			$tasap = $this->datasis->tasafecha('','proyecta');

		// Actualiza PFAC
		$totalg = $canasum = $renglones = 0;
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM itpfac WHERE numa='.$dbnumero);
		if ( $hay > 0){
			if ($proye == 'S') {
				$mSQL = "
				UPDATE sinv a
				JOIN itpfac b ON a.codigo=b.codigoa 
				SET b.preca = round(a.preciod1*${tasap},2), 
					b.tota  = round(a.preciod1*${tasap},2) * b.cana
				WHERE b.numa=${dbnumero}";
			} else {
				$mSQL = "
				UPDATE sinv a
				JOIN itpfac b ON a.codigo=b.codigoa 
				SET b.preca = a.precio1, b.tota = a.precio1 * b.cana
				WHERE b.numa=${dbnumero}";
			}
			$this->db->query($mSQL);
			$this->actutot($dbnumero);

			echo 'Precios actualizados';
		} else 
			echo 'Pedido no encontrado o vacio';

	}
	

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setdatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "??????";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo "No se pueden agregar!!";

		} elseif($oper == 'edit') {
			$lote  = $data['lote'];
			if ( !empty($lote)){
				// Busca en sinv
				$itpfac = $this->datasis->damereg('SELECT * FROM itpfac WHERE id='.$id);
				$mSQL = "SELECT COUNT(*) FROM lotesinv WHERE codigo='".$itpfac['codigoa']."' AND lote='".$lote."'";
				if ( $this->datasis->dameval($mSQL) > 0 ){
					$this->db->where("id", $id);
					$this->db->update('itpfac', array('lote'=>$lote));
					logusu('PFAC',"Pedidos de Cliente  ".$itpfac['numa']." MODIFICADO");
					echo "Modificado";
				}
			}
		} elseif($oper == 'del') {
			echo "No se puede Eliminar";
		};
	}


	/*******************************************************************
	*  Dataedit
	*/
	function dataedit(){
		$this->rapyd->load('dataobject', 'datadetails');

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
			'filtro' => array('codigo' => 'C&oacute;digo', 'descrip' => 'Descripci&oacute;n'),
			'retornar'  => array(
				'codigo'  => 'codigoa_<#i#>',
				'descrip' => 'desca_<#i#>',
				'base1'   => 'precio1_<#i#>',
				'base2'   => 'precio2_<#i#>',
				'base3'   => 'precio3_<#i#>',
				'base4'   => 'precio4_<#i#>',
				'iva'     => 'itiva_<#i#>',
				'tipo'    => 'sinvtipo_<#i#>',
				'peso'    => 'sinvpeso_<#i#>',
				'base1'   => 'itpvp_<#i#>',
				'pond'    => 'itcosto_<#i#>',
				'pond'    => 'pond_<#i#>',
				'mmargen' => 'mmargen_<#i#>',
				'formcal' => 'formcal_<#i#>',
				'ultimo'  => 'ultimo_<#i#>',
				'pm'      => 'pm_<#i#>',
			),
			'p_uri' => array(4 => '<#i#>'),
			'titulo' => 'Buscar Articulo',
			'where' => '`activo` = "S"',
			'script' => array('post_modbus_sinv(<#i#>)')
		);
		$btn = $this->datasis->p_modbus($modbus, '<#i#>');

		$mSCLId = array(
			'tabla'    => 'scli',
			'columnas' => array(
				'cliente' => 'C&oacute;digo Cliente',
				'nombre'  => 'Nombre',
				'cirepre' => 'Rif/Cedula',
				'dire11'  => 'Direcci&oacute;n',
				'tipo' => 'Tipo'),
			'filtro'   => array('cliente' => 'C&oacute;digo Cliente', 'nombre' => 'Nombre'),
			'retornar' => array('cliente' => 'cod_cli', 'nombre' => 'nombre', 'rifci' => 'rifci',
				'dire11' => 'direc', 'tipo' => 'sclitipo','mmargen'=>'mmargen'),
			'titulo' => 'Buscar Cliente',
			'script' => array('post_modbus_scli()'));
		$boton = $this->datasis->modbus($mSCLId);

		$do = new DataObject('pfac');
		$do->rel_one_to_many('itpfac', 'itpfac', array('numero' => 'numa'));
		$do->pointer('scli' , 'scli.cliente=pfac.cod_cli', 'scli.tipo AS sclitipo', 'left');
		$do->rel_pointer('itpfac', 'sinv', 'itpfac.codigoa=sinv.codigo', 'sinv.descrip AS sinvdescrip, sinv.base1 AS sinvprecio1, sinv.base2 AS sinvprecio2, sinv.base3 AS sinvprecio3, sinv.base4 AS sinvprecio4, sinv.iva AS sinviva, sinv.peso AS sinvpeso,sinv.tipo AS sinvtipo,sinv.pond AS sinvpond,sinv.mmargen as sinvmmargen,sinv.ultimo sinvultimo,sinv.formcal sinvformcal,sinv.pm sinvpm,itpfac.preca precat');

		$edit = new DataDetails('Pedidos', $do);
		$edit->on_save_redirect=false;
		$edit->back_url = site_url('ventas/pfac/filteredgrid');
		$edit->set_rel_title('itpfac', 'Producto <#o#>');

		$edit->pre_process( 'insert', '_pre_insert');
		$edit->pre_process( 'update', '_pre_update');
		$edit->pre_process( 'delete', '_pre_delete');
		$edit->post_process('insert', '_post_insert');
		$edit->post_process('update', '_post_update');
		$edit->post_process('delete', '_post_delete');

		$fenvia  = strtotime($edit->get_from_dataobjetct('fenvia'));
		$faplica = strtotime($edit->get_from_dataobjetct('faplica'));
		$hoy     = strtotime(date('Y-m-d'));

		$edit->fecha = new DateonlyField('Fecha', 'fecha', 'd/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required';
		$edit->fecha->mode = 'autohide';
		$edit->fecha->size = 12;
		$edit->fecha->calendar=false;

		$edit->status= new dropdownField ('Estatus', 'status');
		$edit->status->options(array(
			'P'=>'Pendiente',
			'C'=>'Cerrado',
			'A'=>'Internet',
			'B'=>'BackOrder',
			'X'=>'Anulado',
			'T'=>'Temporal',
			'V'=>'V.Externo',//Estatus locales de vendores ambulantes (Enviado)
			'U'=>'V.Externo',//Estatus locales de vendores ambulantes (Por enviar)
		));
		$edit->status->style = 'width:200px;';
		$edit->status->when = array('show');
		$edit->status->rule='enum[P,C,A,B,X,T,V,U]';

		$edit->vd = new dropdownField ('Vendedor', 'vd');
		$edit->vd->options('SELECT vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend ORDER BY vendedor');
		$edit->vd->style = 'width:200px;';

		$edit->mmargen = new inputField('mmargen', 'mmargen');

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode = 'autohide';
		$edit->numero->maxlength = 8;
		$edit->numero->apply_rules = false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when = array('show', 'modify');

		$edit->peso = new inputField('Peso', 'peso');
		$edit->peso->css_class = 'inputnum';
		$edit->peso->readonly = true;
		$edit->peso->size = 10;
		$edit->peso->type ='inputhidden';

		$edit->bultos = new inputField('Bultos', 'bultos');
		$edit->bultos->css_class = 'inputnum';
		$edit->bultos->size      = 10;

		$edit->cliente = new inputField('Cliente', 'cod_cli');
		$edit->cliente->size = 6;
		$edit->cliente->rule = 'required';
		if(!($faplica < $fenvia)) $edit->cliente->append($boton);
		$edit->cliente->autocomplete=false;

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->size = 30;
		$edit->nombre->maxlength = 40;
		$edit->nombre->rule = 'required';
		$edit->nombre->type ='inputhidden';

		$edit->rifci = new inputField('RIF/CI', 'rifci');
		$edit->rifci->autocomplete = false;
		$edit->rifci->size = 15;
		$edit->rifci->type ='inputhidden';

		$edit->direc = new hiddenField('Direcci&oacute;n', 'direc');
		$edit->direc->size = 40;
		//$edit->direc->type ='inputhidden';

		$edit->observa       = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->cols = 90;
		$edit->observa->rows = 2;

		//$edit->observ1 = new inputField('Observaciones', 'observ1');
		//$edit->observ1->size = 40;

		// Para saber que precio se le va a dar al cliente
		$edit->sclitipo = new hiddenField('', 'sclitipo');
		$edit->sclitipo->db_name = 'sclitipo';
		$edit->sclitipo->pointer = true;
		$edit->sclitipo->insertValue = 1;

		// Campos para el detalle
		$edit->codigoa = new inputField('Cod. <#o#>', 'codigoa_<#i#>');
		$edit->codigoa->size = 12;
		$edit->codigoa->db_name = 'codigoa';
		$edit->codigoa->rel_id = 'itpfac';
		$edit->codigoa->rule = 'required|callback_chcodigoa';
		//$edit->codigoa->onkeyup = 'OnEnter(event,<#i#>)';
		if(!($faplica < $fenvia))
		//$edit->codigoa->append($btn);

		$edit->desca = new inputField('Descripci&oacute;n <#o#>', 'desca_<#i#>');
		$edit->desca->size = 32;
		$edit->desca->db_name = 'desca';
		$edit->desca->maxlength = 50;
		$edit->desca->readonly = true;
		$edit->desca->rel_id = 'itpfac';
		$edit->desca->type='inputhidden';

		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->db_name = 'cana';
		$edit->cana->css_class = 'inputnum';
		$edit->cana->rel_id = 'itpfac';
		$edit->cana->maxlength = 10;
		$edit->cana->size = 5;
		$edit->cana->rule = 'required|positive';
		$edit->cana->autocomplete = false;
		$edit->cana->onkeyup = 'importe(<#i#>)';

		$edit->preca = new inputField('Precio <#o#>', 'preca_<#i#>');
		$edit->preca->db_name = 'preca';
		$edit->preca->css_class = 'inputnum';
		$edit->preca->rel_id = 'itpfac';
		$edit->preca->size = 10;
		$edit->preca->rule = 'required|positive|callback_chpreca[<#i#>]';
		$edit->preca->readonly = true;

		$edit->tota = new inputField('importe <#o#>', 'tota_<#i#>');
		$edit->tota->db_name = 'tota';
		$edit->tota->size = 8;
		$edit->tota->css_class = 'inputnum';
		$edit->tota->rel_id = 'itpfac';
		$edit->tota->type='inputhidden';

		$edit->producir = new checkboxField('Producir','producir', 'S','N');
		$edit->producir->insertValue='S';
		$edit->producir->rule='enum[S,N]';
		$edit->producir->title = 'Producir este pedido';


		for($i = 1;$i <= 4;$i++){
			$obj = 'precio' . $i;
			$edit->$obj = new hiddenField('Precio <#o#>', $obj . '_<#i#>');
			$edit->$obj->db_name = 'sinv' . $obj;
			$edit->$obj->rel_id = 'itpfac';
			$edit->$obj->pointer = true;
		}

		$edit->itiva = new hiddenField('', 'itiva_<#i#>');
		$edit->itiva->db_name = 'iva';
		$edit->itiva->rel_id = 'itpfac';

		$edit->itpvp = new hiddenField('', 'itpvp_<#i#>');
		$edit->itpvp->db_name = 'pvp';
		$edit->itpvp->rel_id = 'itpfac';

		$edit->itcosto = new hiddenField('', 'itcosto_<#i#>');
		$edit->itcosto->db_name = 'costo';
		$edit->itcosto->rel_id = 'itpfac';

		$edit->sinvpeso = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpeso->db_name = 'sinvpeso';
		$edit->sinvpeso->rel_id = 'itpfac';
		$edit->sinvpeso->pointer = true;

		$edit->sinvtipo = new hiddenField('', 'sinvtipo_<#i#>');
		$edit->sinvtipo->db_name = 'sinvtipo';
		$edit->sinvtipo->rel_id = 'itpfac';
		$edit->sinvtipo->pointer = true;

		$edit->itmmargen = new hiddenField('', 'mmargen_<#i#>');
		$edit->itmmargen->db_name = 'sinvmmargen';
		$edit->itmmargen->rel_id = 'itpfac';
		$edit->itmmargen->pointer = true;

		$edit->itpond = new hiddenField('', 'pond_<#i#>');
		$edit->itpond->db_name = 'sinvpond';
		$edit->itpond->rel_id  = 'itpfac';
		$edit->itpond->pointer = true;

		$edit->itultimo = new hiddenField('', 'ultimo_<#i#>');
		$edit->itultimo->db_name = 'sinvultimo';
		$edit->itultimo->rel_id  = 'itpfac';
		$edit->itultimo->pointer = true;

		$edit->itformcal = new hiddenField('', 'formcal_<#i#>');
		$edit->itformcal->db_name = 'sinvformcal';
		$edit->itformcal->rel_id  = 'itpfac';
		$edit->itformcal->pointer = true;

		$edit->itpm = new hiddenField('', 'pm_<#i#>');
		$edit->itpm->db_name = 'sinvpm';
		$edit->itpm->rel_id  = 'itpfac';
		$edit->itpm->pointer = true;

		$edit->precat = new hiddenField('', 'precat_<#i#>');
		$edit->precat->db_name = 'precat';
		$edit->precat->rel_id  = 'itpfac';
		$edit->precat->pointer = true;
		// fin de campos para detalle

		$edit->ivat = new hiddenField('Impuesto', 'iva');
		$edit->ivat->css_class = 'inputnum';
		$edit->ivat->readonly = true;
		$edit->ivat->size = 10;

		$edit->totals = new hiddenField('Sub-Total', 'totals');
		$edit->totals->css_class = 'inputnum';
		$edit->totals->readonly = true;
		$edit->totals->size = 10;

		$edit->totalg = new hiddenField('Monto Total', 'totalg');
		$edit->totalg->css_class = 'inputnum';
		$edit->totalg->readonly = true;
		$edit->totalg->size = 10;

		$edit->usuario = new autoUpdateField('usuario', $this->secu->usuario(), $this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa', date('Ymd')  , date('Ymd')  );
		$edit->hora    = new autoUpdateField('hora'   , date('H:i:s'), date('H:i:s'));

		if(!empty($this->_url)) $edit->_process_uri=$this->_url; //Necesario cuando se crea desde presupuesto

		$control=$this->rapyd->uri->get_edited_id();
		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' => 'A',
				'mensaje'=> 'Registro guardado',
				'pk'     => $edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			if($this->genesal){
				$conten['form']    =& $edit;
				$conten['hoy']     = $hoy;
				$conten['fenvia']  = $fenvia;
				$conten['faplica'] = $faplica;
				$data['content']   = $this->load->view('view_pfac', $conten);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=> utf8_encode(html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string))),
					'pk'     =>''
				);
				echo json_encode($rt);
			}
		}
	}

	function creapfac(){
		foreach($_POST as $ind=>$val){
			$matches = array();
			$_POST['fecha'] = date('d/m/Y');

			if(preg_match('/codigoa_(?P<id>\d+)/', $ind, $matches) > 0){
				$id     = $matches['id'];
				$precio = $_POST['precio_'.$id];
				$iva    = $_POST['itiva_'.$id];
				$_POST['preca_'.$id] = round($precio*100/(100+$iva),2);
			}
		}
		//print_r($_POST);
		$this->genesal=false;
		$rt=$this->dataedit();
		echo $rt;
	}

	//******************************************************************
	// Crea un pedido desde un presupuesto
	function creafromspre($numero, $status=null){
		$this->_url= $this->url.'dataedit/insert';

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg', 'a.observa','a.vd');
		$this->db->select($sel);
		$this->db->from('spre AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();

		if($query->num_rows() > 0){  //&& $status=='insert'){
			$row = $query->row();
			$_POST=array(
				'btn_submit' => 'Guardar',
				'cod_cli'    => $row->cod_cli,
				'rifci'      => $row->rifci,
				'nombre'     => rtrim($row->nombre),
				'sclitipo'   => $row->tipo,
				'direc'      => rtrim($row->direc),
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'totals'     => $row->totals,
				'iva'        => $row->iva,
				'totalg'     => $row->totalg,
				'observa'    => $row->observa." Presupuesto: ${numero}",
				'peso'       => 0,
				'vd'         => (empty($row->vd))? $this->secu->getvendedor(): $row->vd,
				'producir'   => 'N',
				'bultos'     => 0,
				'mmargen'    => 0,
			);

			$itsel=array('a.codigo','b.descrip AS desca','a.cana','a.preca','a.importe AS tota','b.iva',
			'b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso','b.pond','b.ultimo','b.formcal');
			$this->db->select($itsel);
			$this->db->from('itspre AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigo');
			$this->db->where('a.numero',$numero);
			$this->db->where('a.cana >','0');
			$qquery = $this->db->get();
			$i=0;

			foreach ($qquery->result() as $itrow){
				$_POST["codigoa_${i}"]   = rtrim($itrow->codigo);
				$_POST["desca_${i}"]    = rtrim($itrow->desca);
				$_POST["cana_${i}"]     = $itrow->cana;
				$_POST["preca_${i}"]    = $itrow->preca;
				$_POST["tota_${i}"]     = $itrow->tota;
				$_POST["precio1_${i}"]  = $itrow->precio1;
				$_POST["precio2_${i}"]  = $itrow->precio2;
				$_POST["precio3_${i}"]  = $itrow->precio3;
				$_POST["precio4_${i}"]  = $itrow->precio4;
				$_POST["itiva_${i}"]    = $itrow->iva;
				$_POST["sinvpeso_${i}"] = $itrow->peso;
				$_POST["sinvtipo_${i}"] = $itrow->tipo;
				$_POST["pond_${i}"]     = $itrow->pond;
				$_POST["ultimo_${i}"]   = $itrow->ultimo;
				$_POST["formcal_${i}"]  = $itrow->formcal;
				$_POST["itcosto_${i}"]  = $itrow->pond;
				$_POST["itpvp_${i}"]    = $itrow->precio1;
				$_POST["mmargen_${i}"]  = '';
				$_POST["pm_${i}"]       = '';
				$_POST["precat_${i}"]   = '';

				$i++;
			}

			ob_start();
				$this->dataedit();
				$rt = ob_get_contents();
			@ob_end_clean();
			$id=0;
			$getdata=json_decode($rt,true);

			echo $rt;

		}else{
			echo 'Pedido no existe';
		}
	}

	//******************************************************************
	//
	function _pre_insert($do){
		$status  = $do->get('status');
		if(empty($status)){
			$do->set('status' , 'P');
		}
		$modoiva = $this->datasis->traevalor('MODOIVA');
		$estampa = $do->get('estampa');
		$usuario = $do->get('usuario');
		$hora    = $do->get('hora');

		$fecha = $do->get('fecha');
		$vd    = $do->get('vd');

		$cod_cli  = $do->get('cod_cli');
		$dbcod_cli= $this->db->escape($cod_cli);
		$scli     = $this->datasis->damerow("SELECT rifci,nombre,CONCAT(TRIM(dire11),' ',TRIM(dire12)) direc,CONCAT(TRIM(dire21),' ',TRIM(dire22)) dire1,zona,ciudad1 AS ciudad FROM scli WHERE cliente=${dbcod_cli}");
		if(empty($scli)){
			$do->error_message_ar['pre_ins']='Cliente inexistente.';
			return false;
		}
		$do->set('rifci',  $scli['rifci'] );
		$do->set('nombre', $scli['nombre']);
		$do->set('direc',  $scli['direc'] );
		$do->set('dire1',  $scli['dire1'] );
		$do->set('zona',   trim($scli['zona']));
		$do->set('ciudad', trim($scli['ciudad']));

		$iva  = $totals = $tpeso = 0;
		$cana = $do->count_rel('itpfac');
		$meco   = array();
		$combos = array();
		for($i = 0;$i < $cana;$i++){
			$itcodigo = $do->get_rel('itpfac', 'codigoa' ,$i);
			$repite   = in_array($itcodigo, $meco);
			if ( $repite == false ){
				$meco[] = $itcodigo;
			} else {
				$do->error_message_ar['pre_ins']='Producto repetido.'.$itcodigo;
				return false;
			}
			
			$itcana  = floatval($do->get_rel('itpfac', 'cana' ,$i));
			$itpreca = floatval($do->get_rel('itpfac', 'preca',$i));
			$itiva   = floatval($do->get_rel('itpfac', 'iva'  ,$i));

			$rowval = $this->datasis->damerow('SELECT * FROM sinv WHERE codigo='.$this->db->escape($itcodigo));
			if(!empty($rowval)){
				$do->set_rel('itpfac','desca',$rowval['descrip'] ,$i);
				$tpeso +=  $rowval['peso'] * $itcana;
				if ( $rowval['formcal'] == 'S')
					$do->set_rel('itpfac','costo', $rowval['standard'] ,$i);
				else
					$do->set_rel('itpfac','costo', $rowval['ultimo'] ,$i);
			}

			$ittota  = $itpreca * $itcana;
			$do->set_rel('itpfac','tota',     $ittota,  $i);
			$do->set_rel('itpfac','fecha',    $fecha,   $i);
			$do->set_rel('itpfac','vendedor', $vd,      $i);
			$do->set_rel('itpfac','usuario',  $usuario, $i);
			$do->set_rel('itpfac','estampa',  $estampa, $i);
			$do->set_rel('itpfac','hora',     $hora,    $i);
			
			if( $rowval['fdesde'] != '0000-00-00' && $rowval['fhasta'] != '0000-00-00'){
				$fechapro = str_replace('-','',substr($fecha,0,10));
				if ( str_replace('-','',$rowval['fdesde']) <= $fechapro && str_replace('-','',$rowval['fhasta']) >= $fechapro ){
					if ( $rowval['bonifica'] > 0 && $itcana >= $rowval['bonicant']   ) {
						$canacal = $itcana;
						$maximo  = intval($rowval['bonimax']);
						if ( $maximo == 0 ) $maximo = $itcana*10; 
						if ( $itcana > $maximo ) $canacal = $maximo;
						$boni = intdiv($canacal, $rowval['bonicant'])*$rowval['bonifica'];
						$do->set_rel('itpfac','bonifica',$boni,    $i);
					}
				}
			}

			$iva    += $ittota * ($itiva / 100);
			$totals += $ittota;

			if($modoiva=='N'){
				$mostrado= $itpreca;
			}else{
				$mostrado= round($itpreca*(100+$itiva)/100,2);
			}

			$do->set_rel('itpfac', 'mostrado', $mostrado, $i);
			if(substr($rowval['tipo'],0,1)=='C'){
				$combos[] = array('codigoa'=>$itcodigo,'i'=>$i, 'cana'=>$itcana);
			}			
		}
		$totalg = $totals + $iva;

		// Descompone los combos
		$mSQL = '';
		$ccom = count($combos);
		if( $ccom > 0 ){
			for($c = 0;$c < $ccom;$c++){
				$mSQL = 'SELECT b.cantidad, b.precio, a.* FROM sinv a JOIN sinvcombo b ON a.codigo=b.codigo WHERE b.combo='.$this->db->escape($combos[$c]['codigoa']);
				$qcombo = $this->db->query($mSQL);
				if($qcombo->num_rows()>0){
					$mSQL = '';
					foreach ($qcombo->result() as $qrow){
						$mSQL .= $qrow->codigo.' ';
						$itcana = $combos[$c]['cana'];
						$ittota = $qrow->cantidad*$qrow->precio*$itcana;
						$do->set_rel('itpfac', 'codigoa',  $qrow->codigo,   $i);
						$do->set_rel('itpfac', 'desca',    $qrow->descrip,  $i);
						$do->set_rel('itpfac', 'cana',     $qrow->cantidad*$itcana, $i);
						$do->set_rel('itpfac', 'preca',    $qrow->precio,   $i);
						$do->set_rel('itpfac', 'iva',      $qrow->iva,      $i);
						$do->set_rel('itpfac', 'tota',     $ittota,         $i);
						$do->set_rel('itpfac', 'fecha',    $fecha,          $i);
						$do->set_rel('itpfac', 'vendedor', $vd,             $i);
						$do->set_rel('itpfac', 'usuario',  $usuario,        $i);
						$do->set_rel('itpfac', 'estampa',  $estampa,        $i);
						$do->set_rel('itpfac', 'hora',     $hora,           $i);
						$do->set_rel('itpfac', 'combo',    $combos[$c]['codigoa'], $i);
						$i++;
					}
				}
				// Elimina el combo
				$do->set_rel('itpfac', 'codigoa',  '',  $combos[$c]['i'] );
				$do->set_rel('itpfac', 'cana',    '0',  $combos[$c]['i'] );
				$do->set_rel('itpfac', 'preca',   '0',  $combos[$c]['i'] );
				$do->set_rel('itpfac', 'tota',    '0',  $combos[$c]['i'] );
			}
		}
		
		$do->error_message_ar['pre_ins']=$mSQL;

		$numero  = $this->datasis->fprox_numero('npfac');
		$do->set('numero', $numero);

		$transac = $this->datasis->fprox_numero('ntransa');
		$do->set('transac', $transac);

		$do->set('peso',   $tpeso);
		$do->set('totals', round($totals , 2));
		$do->set('totalg', round($totalg , 2));
		$do->set('iva',    round($iva    , 2));

		return true;
	}

	function _pre_update($do){
		$error='';
		$status  = $do->get('status');
		if($status!='P' && $status!='A'){
			$do->error_message_ar['pre_upd']='El pedido debe estar tener estatus P o A para ser modificado ('.$status.')';
			return false;
		}

		if($status == 'A'){
			$do->set('status' , 'P');
		}

		$modoiva = $this->datasis->traevalor('MODOIVA');
		$codigo = $do->get('numero');
		$fecha  = $do->get('fecha');
		$vd     = $do->get('vd');
		$fenvia = $do->get('fenvia');
		$faplica= $do->get('faplica');
		$estampa= $do->get('estampa');
		$usuario= $do->get('usuario');
		$hora   = $do->get('hora');

		$dbnuma=$this->db->escape($codigo);
		$pfac  = $this->datasis->damereg("SELECT * FROM pfac WHERE numero = ${dbnuma}");
		if ( $pfac['autoriza'] == 'S' ){
			$do->error_message_ar['pre_upd']='Los pedidos autorizados no pueden ser modificados';
			return false;
		}

		$iva = $totals = 0;
		$cana = $do->count_rel('itpfac');
		$meco = array();
		for($i = 0;$i < $cana;$i++){
			$codigoa = trim($do->get_rel('itpfac', 'codigoa', $i));
			if(empty($codigoa)){
				$do->rel_rm('itpfac',$i);
				continue;
			}

			$repite = in_array($codigoa, $meco);
			if ( $repite == false ){
				$meco[] = $codigoa;
			} else {
				$do->error_message_ar['pre_upd']='Producto repetido.'.$codigoa;
				return false;
			}

			$rowval = $this->datasis->damerow('SELECT * FROM sinv WHERE codigo='.$this->db->escape($codigoa));
			if(!empty($rowval)){
				$do->set_rel('itpfac','desca',$rowval['descrip'] ,$i);
			}else{
				$do->rel_rm('itpfac',$i);
				continue;
			}

			if ( $rowval['formcal'] == 'S')
				$do->set_rel('itpfac','costo', $rowval['standard'] ,$i);
			else
				$do->set_rel('itpfac','costo', $rowval['ultimo'] ,$i);

			$itcana  = $do->get_rel('itpfac', 'cana'   , $i);
			$itpreca = $do->get_rel('itpfac', 'preca'  , $i);
			$itiva   = $do->get_rel('itpfac', 'iva'    , $i);

			if(($faplica < $fenvia)){
				$itdxapli = $do->get_rel('itpfac', 'dxapli', $i);
				$itprecat = $this->input->post("precat_$i");
				if(!$itdxapli) $itdxapli=' ';

				$itpreca  = $this->cal_dxapli($itprecat,$itdxapli);
				if(1*$itpreca>0){
					$do->set_rel('itpfac', 'preca'  , $itpreca, $i);
					$do->set('faplica',date('Y-m-d'));
				}else{
					$error.="Error. El descuento por aplicar es incorrecto para el codigo ${codigoa}</br>";
				}
			}

			$ittota  = $itpreca * $itcana;
			$do->set_rel('itpfac', 'tota'    ,$ittota ,$i);
			$do->set_rel('itpfac', 'fecha'   ,$fecha  ,$i);
			$do->set_rel('itpfac', 'vendedor',$vd     ,$i);
			$do->set_rel('itpfac','usuario'  ,$usuario,$i);
			$do->set_rel('itpfac','estampa'  ,$estampa,$i);
			$do->set_rel('itpfac','hora'     ,$hora   ,$i);

			$iva    += $ittota*$itiva/100;
			$totals += $ittota;

			if($modoiva=='N'){
				$mostrado= $itpreca*$itcana;
			}else{
				$mostrado= round($itpreca*(100+$itiva)/100,2)*$itcana;
			}
			// Revisa si tiene opcion a descuanto PRE_UPDATE
			if( $rowval['fdesde'] != '0000-00-00' && $rowval['fhasta'] != '0000-00-00'){
				$fechapro = substr($fecha,0,10);
				if ( $rowval['fdesde'] <= $fechapro && $rowval['fhasta'] >= $fechapro ){
					if ( $rowval['bonifica'] > 0 && $itcana >= $rowval['bonicant']   ) {
						$canacal = $itcana;
						$maximo  = intval($rowval['bonimax']);
						if ( $maximo == 0 ) $maximo = $itcana*10; 
						if ( $itcana > $maximo ) $canacal = $maximo;
						$boni = intdiv($canacal, $rowval['bonicant'])*$rowval['bonifica'];
						$do->set_rel('itpfac','bonifica',$boni,    $i);
					}
				}
			}
			$do->set_rel('itpfac', 'mostrado', $mostrado*$itcana, $i);

			//$do->set_rel('itpfac', 'mostrado', $iva + $ittota, $i);
		}
		$totalg = $totals + $iva;

		$do->set('totals' , round($totals , 2));
		$do->set('totalg' , round($totalg , 2));
		$do->set('iva'    , round($iva    , 2));

		$dbnuma=$this->db->escape($codigo);
		$mSQL  ="UPDATE itpfac AS c JOIN sinv   AS d ON d.codigo=c.codigoa
			SET d.exdes=IF(d.exdes IS NULL OR c.cana>=d.exdes OR d.exdes<0, 0, d.exdes-c.cana)
			WHERE c.numa = ${dbnuma}";

		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'pfac'); }

		if(!empty($error)){
			$do->error_message_ar['pre_ins']=$error;
			$do->error_message_ar['pre_upd']=$error;
			return false;
		}
		return true;
	}

	function chcodigoa($codigo){
		$puede = $this->datasis->puede_proteo('pfacinactivo');

		$ww = ($puede)? '':' AND activo=\'S\'';
		$cana=intval($this->datasis->dameval('SELECT COUNT(*) AS val FROM sinv WHERE codigo='.$this->db->escape($codigo).$ww));
		if(empty($cana) || $cana==0){
			$err = 'El campo %s ('.$codigo.') contiene un producto inutilizable';
			if(!$puede){
				$err .= ' o inactivo';
			}
			$this->validation->set_message('chcodigoa', $err);
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$cod_cli = $do->get('cod_cli');
		$vd      = $do->get('vd');
		$totalg  = $do->get('totalg');

		$totalcana = 0;
		$cana = $do->count_rel('itpfac');
		for($i = 0;$i < $cana;$i++){
			$itcodigo= $do->get_rel('itpfac', 'codigoa',$i);
			$itcana  = floatval($do->get_rel('itpfac','cana',$i));
			$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${itcana},exdes+${itcana}) WHERE codigo=".$this->db->escape($itcodigo);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pfac'); }
			$totalcana += $itcana;
		}
		
		$numero = $do->get('numero');
		$this->insert_numero=$numero;
		$this->db->query('UPDATE pfac SET unidades='.$totalcana.' WHERE numero='.$this->db->escape($numero));
		
		logusu('pfac', "Pedido ${numero} CREADO, Cliente: ${cod_cli}, Vend: ${vd}, TotalG: ${totalg}, Renglones: ${cana}, Articulos: ${totalcana}");
	}

	function codesta(){
		$codigo  = trim($this->input->post('mCOD'));
		$orden   = $this->input->post('orden');
		$dbcodigo= $this->db->escape($codigo);

		$rowval  = $this->datasis->damerow("SELECT activo, id, fracci FROM sinv WHERE codigo=${dbcodigo}");
		if(empty($rowval)) return false;
		$id     = $rowval['id'];
		$activo = $rowval['activo'];
		$fracci = floatval($rowval['fracci']);

		if($this->db->table_exists('scststatis')){
			$meses   = 6;
			$mktimh  = mktime(0, 0, 0, date('n')-1);
			$mktimd  = mktime(0, 0, 0, date('n')-($meses));
			$mddesde = date('Ym',$mktimd);
			$mdhasta = date('Ym',$mktimh);

			$mSQL="SELECT
				AVG(vendido) AS prom
			FROM scststatis
			WHERE id_sinv=${id} AND (comprado>0 OR existen>0) AND mes BETWEEN ${mddesde} AND ${mdhasta}";
			$prom = floatval($this->datasis->dameval($mSQL));
		}else{
			$prom = 0;
		}

		//$existen = floatval($this->datasis->dameval("SELECT SUM(existen) AS cana FROM itsinv WHERE codigo=${dbcodigo}"));
		if(!empty($orden)){
			$actual = floatval($this->datasis->dameval("SELECT SUM(IF(b.cana-b.entregado>0,b.cana-b.entregado,0)) saldo FROM pfac AS a JOIN itpfac AS b ON a.numero=b.numa WHERE a.status<>'C' AND b.codigoa=${dbcodigo} AND a.numero=".$this->db->escape($orden)));
		}else{
			$actual = 0;
		}
		$pedido = floatval($this->datasis->dameval("SELECT SUM(IF(b.cana-b.entregado>0,b.cana-b.entregado,0)) saldo FROM pfac AS a JOIN itpfac AS b ON a.numero=b.numa WHERE a.status<>'C' AND b.codigoa=${dbcodigo}"));
		$prefac = floatval($this->datasis->dameval("SELECT SUM(IF(tipoa='F',1,-1)*cana) AS cana FROM sitems WHERE fecha=CURDATE() AND codigoa=${dbcodigo} AND MID(numa,1,1)='_'"));
		$sprefac= snformat($prefac);
		//Toma lo que esta en prefactura
		$pedido = $pedido+$prefac;

		$salida = '';

		$total = 0;
		$mSQL  = "SELECT a.alma, a.existen FROM itsinv a JOIN caub b ON a.alma=b.ubica WHERE b.tipo='S' AND a.existen <> 0 AND codigo=${dbcodigo}";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= "
			<table id='texiste' style='border-collapse:collapse;padding:0px;width:100%;' >
				<thead style='background:#CFCFCF;border-bottom: 1px solid black;'>
				<tr>
					<th>Almac&eacute;n</th>
					<th>Existencia</th>
				</tr>
				</thead>
				<tbody>";
			foreach($query->result() as $row){
				$cana = floatval($row->existen);

				$total += $cana;
				$salida .= "\t<tr style='background:#EFEFEF;'>\n";
				$salida .= "<td align='center'>".$row->alma."</td>\n";
				$salida .= "<td align='right' >".snformat($row->existen)."</td>\n";
				$salida .= "\t</tr>\n";
			}
			$stotal = snformat($total);
			$salida .= "</tbody>\n";
			$salida .= "<tfoot style='background:#AAAAAA;'><tr><td>Total</td><td  align='right'><b>${stotal}</b></td></tr></tfoot>\n";
			$salida .= "</table>\n";
		}

		$disp     = ($total > $pedido)? '<b style="color:blue;font-size:1.2em">'.snformat($total-$pedido).'</b>' : '<b style="color:red;font-size:1.2em">'.snformat($total-$pedido).'</b>';
		$tsalida  = "<div id='diasinv' style='font-size:1.5em;font-weight: bold;'></div><table style='width:100%;'>";
		if($activo=='N') $tsalida .= "<tr><td colspan='4' style='color:red'>**INACTIVO**</td></tr>";

		if($prom>0){
			$existen = ($total > ($pedido-$actual))? $total-($pedido-$actual):0;
			$desp = 30*$existen/$prom;
			$pend = 30/$prom;
			$prop = "data-desp='${desp}' data-pend='${pend}'";
		}else{
			$prop = '';
		}

		$tsalida .= "<tr>
			<td width='50'>C&oacute;digo</td>
			<td align='left' colspan='3'><b id='_codesta' data-id='${id}' data-existen='${total}' data-pedido='${pedido}' ${prop}>${codigo}</b></td>
		</tr><tr>
			<td width='50'>Empaque</td>
			<td align='left'><b>${fracci}</b></td>
			<td align='right'>Pre-Fac.</td>
			<td align='right'><b>${sprefac}</b></td>
		</tr><tr>
			<td>P.Cliente</td>
			<td align='right'><b id='_pedido'>${pedido}</b></td>
			<td align='right'>Disp.</td>
			<td align='right' id='_disponible'>${disp}</td>
		</tr>
		</table>";

		echo $tsalida.$salida;

	}

	function chpreca($preca,$ind){
		$codigo  = $this->input->post('codigoa_' . $ind);
		$precio4 = $this->datasis->dameval('SELECT base4 FROM sinv WHERE codigo='.$this->db->escape($codigo));
		$precio4 = floatval($precio4);
		$preca   = floatval($preca);
		if($precio4 < 0) $precio4 = 0;

		if($preca < $precio4){
			if($this->datasis->puede_proteo('sfacautoriza')){
				return true;
			}
			if ( $this->datasis->traevalor('PFACBAJAPRECIO','Permite bajar precio de pedido') != 'S') {
				$this->validation->set_message('chpreca', 'El producto '.$codigo.' debe contener un precio de al menos '.nformat($precio4));
				return false;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	function enviar($id,$dir='pfac'){
		$ide=$this->db->escape($id);
		$this->db->query("UPDATE pfac SET fenvia=CURDATE() WHERE id=${ide}");
		redirect("ventas/${dir}/dataedit/show/${id}");
	}

	function aplicar($numero){

	}

	function _urllinkfact($ban=true){
		$sfacforma =$this->datasis->traevalor('FORMATOSFAC');
		if(empty($sfacforma)) $sfacforma='descargar';
		$_url = 'formatos/'.$sfacforma.'/FACTURA';
		if($ban)
			return site_url($_url);
		else
			return $_url;
	}

	function _post_update($do){
		$cod_cli = $do->get('cod_cli');
		$vd      = $do->get('vd');
		$totalg  = $do->get('totalg');
		$status  = $do->get('status');

		$totalcana = 0;
		$cana = $do->count_rel('itpfac');
		for($i=0;$i<$cana;$i++){
			$itcodigo= $do->get_rel('itpfac','codigoa',$i);
			$itcana  = floatval($do->get_rel('itpfac','cana',$i));
			$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${itcana},exdes+${itcana}) WHERE codigo=".$this->db->escape($itcodigo);

			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pfac'); }
		}
		$codigo = $do->get('numero');
		logusu('pfac', "Pedido ${codigo} MODIFICADO, Cliente: ${cod_cli}, Vend: ${vd}, TotalG: ${totalg}, Renglones: ${cana}, Articulos: ${totalcana}, Status: ${status}");
	}

	function cal_dxapli($preca=null,$dxapli=null){
		$p=null;
		if(!($preca && $dxapli)){
			$preca =$this->input->post('preca');
			$dxapli=$this->input->post('dxapli');
			$p=true;
		}

		$desc  =explode('+',$dxapli);
		$error='';

		$precio=$preca;
		foreach($desc as $value){
			if(strlen(trim($value))>0){

				if( $value>0)
				$precio=$precio-($precio*$value/100);
				else
				$error='_||_';
			}
		}

		if($p){
			if(empty($error) && 1*$precio>0)
				echo round($precio);
			else
				echo '_||_';
		}else{
			if(empty($error) && 1*$precio>0)
			return $precio;
		}
	}

	function getcolor($id=0){
		$dbid=intval($id);
		if($dbid>0){
			$colores=array();
			$numa   = $this->datasis->dameval("SELECT numero FROM pfac WHERE id=${dbid}");
			$dbnuma = $this->db->escape($numa);
			$mSQL="SELECT b.color
			FROM itpfac AS a
			JOIN sinv   AS b ON a.codigoa=b.codigo
			WHERE numa=${dbnuma}
			GROUP BY b.color";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result() as $row){
					if(!empty($row->color))
						$colores[]=$row->color;
				}
			}
			echo json_encode($colores);
		}
	}

	function _pre_delete($do){
		$codigo = $do->get('numero');
		$status = $do->get('status');

		// Si no tiene productos se elimina
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM itpfac WHERE numa='.$this->db->escape($codigo));
		if ( $hay == 0) return true;

		if($status!='C'){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede elimnar este pedido';
			$mSQL='UPDATE sinv JOIN itpfac ON sinv.codigo=itpfac.codigoa SET sinv.exdes=IF(sinv.exdes>(itpfac.cana-itpfac.entregado),sinv.exdes-(itpfac.cana-itpfac.entregado),0) WHERE itpfac.numa='.$this->db->escape($codigo);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pfac'); }
		
			// Si esta autorizado no lo elimina
			$pfac = $this->datasis->damereg('SELECT autoriza, reserva FROM pfac WHERE numero='.$this->db->escape($codigo));
			if( $pfac['autoriza'] =='S' && $pfac['reserva'] == 'S' ){
				$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede elimnar este porque esta AUTORIZADO!!!';
				$mSQL='UPDATE sinv JOIN itpfac ON sinv.codigo=itpfac.codigoa SET sinv.exdes=IF(sinv.exdes>(itpfac.cana-itpfac.entregado),sinv.exdes-(itpfac.cana-itpfac.entregado),0) WHERE itpfac.numa='.$this->db->escape($codigo);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'pfac'); }
				return false;
			}
		}
		return true;
	}

	function _post_delete($do){
		$cod_cli = $do->get('cod_cli');
		$vd      = $do->get('vd');
		$totalg  = $do->get('totalg');
		$codigo  = $do->get('numero');
		$status  = $do->get('status');
		$cana    = $do->count_rel('itpfac');
		$totalcana = 0;
		for($i = 0;$i < $cana;$i++){
			$itcana  = floatval($do->get_rel('itpfac','cana',$i));
			$totalcana += $itcana;
		}
		// Elimina de archivo de excel
		if($this->db->table_exists('impedido')){
			$this->db->query('DELETE FROM impedido WHERE pedido='.$this->db->escape($codigo));
		}

		logusu('pfac', "Pedido ${codigo} ELIMINADO, Cliente: ${cod_cli}, Vend: ${vd}, TotalG: ${totalg}, Renglones: ${cana}, Articulos: ${totalcana}, Status: ${status}");
	}

	function sfacprint($factura){
		$dbnumero=$this->db->escape($factura);
		$mSQL='SELECT a.id FROM sfac AS a WHERE a.tipo_doc="F" AND a.numero='.$dbnumero;
		$sfac_id=$this->datasis->dameval($mSQL);
		if(!empty($sfac_id)){
			redirect('ventas/sfac/dataprint/modify/'.$sfac_id);
		}else{
			echo 'Factura no encontrada';
		}
	}

	function dataeditnsal(){
		$this->genesal = false;
		$this->dataedit();
	}

	function sclibu(){
		$numero  = $this->uri->segment(4);
		$dbnumero= $this->db->escape($numero);
		$id = $this->datasis->dameval("SELECT b.id FROM pfac a JOIN scli b ON a.cod_cli=b.cliente WHERE numero=${dbnumero}");
		redirect('ventas/scli/dataedit/show/'.$id);
	}

	//******************************************************************
	// Leer pedido desde excell
	function cargar($origen='N'){
		$this->load->library('path');
		$this->load->helper('html');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$condep = $this->datasis->traevalor('PFACDEPO','Deposito en otra locacion');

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

		$form->cod_cli = new inputField('Cliente', 'cod_cli');
		$form->cod_cli->size = 6;
		$form->cod_cli->rule = 'required';
		$form->cod_cli->autocomplete=false;

		$form->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$form->fecha->insertValue = date('Y-m-d');
		$form->fecha->rule = 'required';
		$form->fecha->size = 10;
		$form->fecha->calendar=false;

		$form->promotor = new  dropdownField ('Promotor', 'vd');
		$form->promotor->option('', 'Selecciones un promotor');
		$form->promotor->options('SELECT TRIM(vendedor) AS vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend WHERE tipo=\'P\' ORDER BY vendedor');
		$form->promotor->style='width:180px;font-size:0.9em';
		$form->promotor->rule = 'required';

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
			$arch      = '/tmp/'.$form->archivo->upload_data['file_name'];
			$cod_cli   = $form->cod_cli->newValue;
			$dbcliente = $this->db->escape($cod_cli);
			$fecha     = $form->fecha->newValue;
			$promotor  = $form->promotor->newValue;
			
			$mSQL = 'SELECT COUNT(*) FROM impedido WHERE cliente='.$this->db->escape($cod_cli).' AND fecha="'.$fecha.'"';
			$hay = $this->datasis->dameval($mSQL);
			// Revisa si no debe
			if ($this->datasis->traevalor('PFACNVENCIDO') == 'S'){
				$diastole = $this->datasis->dameval("SELECT diastole FROM scli WHERE cliente=${dbcliente}");
				$diastole = intval($diastole);
				// Solo facturas entregadas
				$mSQL = "
					SELECT SUM(a.monto-a.abonos) AS saldo 
					FROM smov AS a 
					LEFT JOIN sfac b ON a.transac=b.transac 
					WHERE 
					a.tipo_doc NOT IN ('NC','AB','AN') AND 
					DATE_ADD(a.vence,	INTERVAL 2 DAY)<=CURDATE() AND 
					a.monto>a.abonos AND 
					IF(b.transac IS NULL, 1, if(coalesce(b.entregado,ADDDATE(a.fecha, INTERVAL -2 DAY)) >= b.fecha,1,0 )) 
					AND a.cod_cli=${dbcliente}
				";

				$vencido = $this->datasis->dameval($mSQL);
				$vencido = floatval($vencido);
				if($this->datasis->puede_proteo('sfacautoriza')){
					if ( $condep == 'S') 
						$rt=$this->_xlsreadmulti($arch,'impedido',$cod_cli,$fecha, $promotor);
					else 
						$rt=$this->_xlsread($arch,'impedido',$cod_cli,$fecha, $promotor);

					$rti=$repe."<p>${rt}</p>";
				}else{
					$cliente = $this->datasis->damerow("SELECT nombre,cod FROM scli WHERE cliente=${dbcliente}");
					if($vencido > 0){
				
						$rti=$repe."<h1>".$cliente['nombre']." tiene un <p style='color:RED';> SALDO VENCIDO DE ".nformat($vencido)."</p></h1>";;
					}else{
						if($cliente['cod']=='S'){
							$rti=$repe."<h1>".$cliente['nombre']." es <p style='color:RED';> C.O.D </p>comuniquese con Depto. de Cobranzas</h1>";;
						}else{
							if ( $condep == 'S') 
								$rt=$this->_xlsreadmulti($arch,'impedido',$cod_cli,$fecha, $promotor);
							else 
								$rt=$this->_xlsread($arch,'impedido',$cod_cli,$fecha, $promotor);
							$rti=$repe."<p>${rt}</p>";
						}
					}
				}
			}else{
				if ( $condep == 'S') 
					$rt=$this->_xlsreadmulti( $arch, 'impedido', $cod_cli, $fecha );
				else 
					$rt=$this->_xlsread( $arch, 'impedido', $cod_cli, $fecha );
				$rti=$repe."<p>${rt}</p>";
			}
		}

		$listaul = '';
		$lista   = '';

		$mSQL='
			SELECT a.pedido, a.fecha, a.cliente, b.nombre, b.ciudad1, COUNT(*) AS cana, sum(cantidad) cantidad, c.nombre nzona, a.numero
			FROM impedido a 
			JOIN scli     b ON a.cliente = b.cliente
			JOIN zona     c ON b.zona    = c.codigo
			JOIN pfac     d ON a.pedido = d.numero
			WHERE d.usuario='.$this->db->escape($this->secu->usuario()).' AND a.fecha = curdate()
			GROUP BY pedido 
			ORDER BY pedido DESC LIMIT 10;
		';
		$query = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			$lista = '
			<table width="95%">
				<tr style="background:#ADD8E6;"><th>Numero</th><th>Pedido</th><th>Fecha</th><th>Cliente</th><th>Nombre</th><th>Zona</th><th>Items</th><th>Cant.</th></tr>
			';
			foreach ($query->result() as $row){
				$lista .= '<tr><td>'.$row->numero.'</td><td>'.$row->pedido.'</td><td>'.dbdate_to_human($row->fecha).'</td><td>'.$row->cliente.'</td><td>'.$row->nombre.'</td><td style="text-align:center;">'.$row->nzona.'</td><td style="text-align:center;">'.$row->cana.'</td><td style="text-align:center;">'.nformat($row->cantidad,0).'</td></tr>';
			}
			$lista .= '</table>';
			$listaul= '<h2>Lista de pedidos ya importados</h2>'.ul($lista);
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
					setTimeout(function() {  $('#cod_cli').removeAttr('readonly');}, 1500);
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

	//******************************************************************
	// 
	function valcli() {
		$cliente   = $this->input->post['cli'];
		$dbcliente = $this->db->escape($cliente); 
		$zona      = $this->datasis->dameval('SELECT zona     FROM scli WHERE cliente='.$dbcliente);
		$deposito  = $this->datasis->dameval('SELECT deposito FROM zona WHERE codigo="'.$zona.'"');
		$sede      = $this->datasis->traevalor('SUCURSAL','Sucursal de la tienda');
		if($sede=='01') { 
			$dep='MERIDA'; 
		} else if($sede='02') { 
			$dep='CARACAS'; 
		} else if($sede='03') { 
			$dep='ORIENTE'; 
		}
		if($dep != $deposito) {
			$html='<h3>Este cliente tiene deposito en: '.$deposito.'. Sin importar el deposito del cliente todos los pedidos cargados por esta sede, quedaran en esta sede y ya no se serán divididos.</h3>';
			echo $html;
		}
	}

	//******************************************************************
	// Leer de excel
	function _xlsread($arch='',$destino='', $cod_cli, $fecha, $promotor=''){
		$pinfo = pathinfo($arch);
		$estampa = date('Y-m-d H:i:s');
		$cana=$error=$err=$c=$f=0; $html='';
		$zona     = $this->datasis->dameval('SELECT zona FROM scli WHERE cliente="'.$cod_cli.'"');
		if(strtolower($pinfo['extension'])=='xlsx'){
			$hoja = $this->datasis->fprox_numero('npfacxls');
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$sheet = $this->excelreader->getSheet($sheetNames[1]);
				$ddata = $sheet->getData();
				foreach($ddata as $row){
					if( $row[5] > 0  ){
						$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$this->db->escape($row[0]));
						if ( $esta > 0 ){
							$clave = $this->datasis->dameval('SELECT clave FROM sinv WHERE codigo='.$this->db->escape($row[0]));
							if ( substr($clave,0,2) == 'VX'){
								$minimo = intval(substr($clave,2,2));
								if ( $minimo == 0 ){
									$row[5] = 0;
									continue;
								}else{
									if (round($row[5]/$minimo,4)<>round($row[5]/$minimo,0)){
										$row[5] = round($row[5]/$minimo,0)*$minimo;
									}
								}
							}
							$data = array(
								'numero'   => $hoja,
								'fecha'    => $fecha,
								'cliente'  => $cod_cli,
								'codigo'   => $row[0],
								'cantidad' => $row[5], 
								'promotor' => $promotor,
								'estampa'  => date('Y-m-d H:i:s')
							);
							$cod  = $this->db->escape($row[0]); 
							$cant = $this->db->escape($row[5]); 
							$bd   = $this->datasis->dameval("SELECT count(*) FROM impedido WHERE cliente='$cod_cli' && codigo=${cod} && cantidad like '%${cant}%' && fecha='$fecha'");
							if($bd==0) {
								$mSQL = $this->db->insert_string('impedido', $data);
								$ban  = $this->db->simple_query($mSQL);
								if(!$ban){ 
									memowrite($mSQL,'impedido'); 
									$error++; 
								}
								$cana++;
							 } else {
								$bd2 = $this->datasis->dameval("SELECT count(*) cana FROM itpfac as a JOIN pfac as b ON a.numa=b.numero WHERE b.cod_cli='$cod_cli' && a.codigoa=${cod} && a.cana like '%${cant}%' && b.fecha='$fecha' && b.autoriza='S'");
								if($bd2>0) {
									$bd3 = $this->datasis->dameval("SELECT count(*) FROM itpfac as a JOIN pfac as b ON a.numa=b.numero WHERE b.cod_cli='$cod_cli' && a.codigoa=${cod} && a.cana like '%${cant}%' && b.fecha='$fecha' && b.autoriza='N'");
									if($bd3==0) {
										$mSQL = $this->db->insert_string('impedido', $data);
										$ban = $this->db->simple_query($mSQL);
										if(!$ban){ 
											memowrite($mSQL,'impedido'); 
											$error++; 
										}
										$cana++;
									} else { $err++;
										$html.='<label style=\"font-size:10px;\">El producto '.$row[0].' con la cantidad: '.$row[5].' esta repetido.</label> ';
									}
								} else { $err++;
									$html.='<label style=\"font-size:10px;\">El producto '.$row[0].' con la cantidad: '.$row[5].' esta repetido.</label> ';
								}
							 }
						}
						$f++;
					}
				}
			}
		} else {
			return 'Extencion no valida, debe ser "xlsx"';
		}
		//
		if(file_exists($arch)) unlink($arch);
		if($error>0){
			return 'Hubo algunos errores se generaron centinelas.';
		}else{
			$numero = $this->gpfac( $cod_cli, $fecha, '' );
			ob_start();
				if ( !empty($numero) ) $this->mailnoti($numero);
			@ob_end_clean();
			if ($err>0) { $viewerr="<script>$.prompt(\"<h3 style='text-aling:center;'>Error Cargando los siguientes productos:</h3>".$html."\");</script>"; } else { $viewerr=""; }
			return "<p style='font-size:1.3em'>Fueron cargadas ${cana} registros.</p><br>".$viewerr;
		}
	}

	//******************************************************************
	// Leer de excel cuando esta con la sucursal
	//
	function _xlsreadmulti($arch='',$destino='', $cod_cli, $fecha, $promotor=''){
		$this->caracas = $this->load->database('caracas',TRUE);
		$pinfo = pathinfo($arch);
		$estampa = date('Y-m-d H:i:s');
		$cana=$error=$c=$err=$f=0; $html='';
		$zona     = $this->datasis->dameval('SELECT zona FROM scli WHERE cliente="'.$cod_cli.'"');
		$deposito = $this->datasis->dameval('SELECT deposito FROM zona WHERE codigo="'.$zona.'"');
		$depuso = $deposito;

		// Revisa si el cliente esta en ccs
		$qq = $this->caracas->query('SELECT count(*) FROM scli WHERE cliente='.$this->db->escape($cod_cli));
		$rr = $qq->row_array();
		$aa = each($rr);
		if ( $aa[1] == 0){
			$data = $this->datasis->damereg('SELECT cliente,nombre,grupo,gr_desc,nit,formap,contacto,tipo,limite,credito,tolera,maxtole,dialimi,socio,dire11,dire12,ciudad1,dire21,dire22,ciudad2,telefono,telefon2,zona,estado,pais,email,emailnoti,vendedor,porvend,cobrador,porcobr,repre,cirepre,ciudad,separa,copias,regimen,comisio,porcomi,rifci,observa,fecha1,fecha2,tiva,cuenta,canticipo,nomfis,riffis,mensaje,modifi,alterno,sucursal,mmargen,url,pin,fb,twitter,mercalib,upago,tarifa,tarimonto,aniversario,registrado,longitud,latitud,fpago,sada,visita,diastole,aplicacion,area,municipio,auxiliar,sicm,fechag,login,clave,credivar,cpfac,registro,r_domicilio,r_fecha,r_numero,r_tomo,ultima,u_domicilio,u_fecha,u_numero,u_tomo,repre1,repre1_nlad,repre1_ci,repre1_rif,repre2,repre2_nlad,repre2_ci,repre2_rif,repre1_mail,repre1_tel,repre2_mail,repre2_tel,limdol,limited FROM scli WHERE cliente='.$this->db->escape($cod_cli));
			$this->caracas->insert('scli',$data);
		}

		if(strtolower($pinfo['extension'])=='xlsx'){
			$hoja = $this->datasis->fprox_numero('npfacxls');
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$sheet = $this->excelreader->getSheet($sheetNames[1]);
				$ddata = $sheet->getData();
				foreach($ddata as $row){
					if( $row[5] > 0  ){
						$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$this->db->escape($row[0]));
						if ( $esta > 0 ){
							$clave = $this->datasis->dameval('SELECT clave FROM sinv WHERE codigo='.$this->db->escape($row[0]));
							if ( substr($clave,0,2) == 'VX'){
								$minimo = intval(substr($clave,2,2));
								if ( $minimo == 0 ){
									$row[5] = 0;
									continue;
								}else{
									if (round($row[5]/$minimo,4)<>round($row[5]/$minimo,0)){
										$row[5] = round($row[5]/$minimo,0)*$minimo;
									}
								}
							}

							// Decide por cantidad
							/*$depuso = $deposito;
							if ( $deposito == 'CARACAS' ){
								//REVISA EXISTENCIA
								$qq = $this->caracas->query('SELECT existen FROM itsinv WHERE alma="0001" AND codigo='.$this->db->escape($row[0]));
								$rr = $qq->row_array();
								$aa = each($rr);
								if ($aa[1] < $row[5]){
									$depuso = 'MERIDA';
								} else {
								}
							} else {
								//REVISA EXISTENCIA
								$qq = $this->db->query('SELECT existen FROM itsinv WHERE alma="0001" AND codigo='.$this->db->escape($row[0]));
								$rr = $qq->row_array();
								$aa = each($rr);
								if ($aa[1] < $row[5]){
									$depuso = 'CARACAS';
								}
							}*/

							$sede = $this->datasis->traevalor('SUCURSAL','Sucursal de la tienda');
							if($sede=='01') {
								$depuso = 'MERIDA';
							} else if($sede=='02') {
								$depuso = 'CARACAS';
							} else if($sede=='03') {
								$depuso = 'ORIENTE';
							}

							$data = array(
								'numero'   => $hoja,
								'fecha'    => $fecha,
								'cliente'  => $cod_cli,
								'deposito' => $depuso,
								'codigo'   => $row[0],
								'cantidad' => $row[5], 
								'promotor' => $promotor,
								'estampa'  => date('Y-m-d H:i:s')
							); 
							$cod=$this->db->escape($row[0]); $cant=$this->db->escape($row[5]); 
							$bd=$this->db->query("SELECT NULL FROM impedido WHERE cliente='$cod_cli' && codigo=${cod} && cantidad like '%${cant}%' && fecha='$fecha'")->num_rows();
							if($bd==0) {
							$mSQL = $this->db->insert_string('impedido', $data);
							$ban = $this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'impedido'); $error++; }
							$cana++;
							 } else {
								$bd2=$this->db->query("SELECT NULL FROM itpfac as a JOIN pfac as b ON a.numa=b.numero WHERE b.cod_cli='$cod_cli' && a.codigoa=${cod} && a.cana like '%${cant}%' && b.fecha='$fecha' && b.autoriza='S'")->num_rows();
								if($bd2>0) {
									$bd3=$this->db->query("SELECT NULL FROM itpfac as a JOIN pfac as b ON a.numa=b.numero WHERE b.cod_cli='$cod_cli' && a.codigoa=${cod} && a.cana like '%${cant}%' && b.fecha='$fecha' && b.autoriza='N'")->num_rows();
									if($bd3==0) {
									$mSQL = $this->db->insert_string('impedido', $data);
									$ban = $this->db->simple_query($mSQL);
									if(!$ban){ memowrite($mSQL,'impedido'); $error++; }
									$cana++;
									} else { $err++;
										$html.='<label style=\"font-size:10px;\">El producto '.$row[0].' con la cantidad: '.$row[5].' esta repetido.</label> ';
									}
								} else { $err++;
									$html.='<label style=\"font-size:10px;\">El producto '.$row[0].' con la cantidad: '.$row[5].' esta repetido.</label> ';
								}
							 }
						}
						$f++;
					}
				}
			}
		} else {
			return 'Extencion no valida, debe ser "xlsx"';
		}
		if(file_exists($arch)) unlink($arch);
		if($error>0){
				return 'Hubo algunos errores se generaron centinelas.';
		}else{
			$numero = $this->gpfac( $cod_cli, $fecha, $deposito );
			ob_start();
				if ( !empty($numero) ) $this->mailnoti($numero);
			@ob_end_clean();
			if ($err>0) { $viewerr="<script>$.prompt(\"<h3 style='text-aling:center;'>Error Cargando los siguientes productos:</h3>".$html."\");</script>"; } else { $viewerr=""; }
			return "<p style='font-size:1.3em'>Fueron cargadas ${cana} registros.</p><br>".$viewerr;
		}
	}


	//******************************************************************
	// Guarda el pedido de Excel segun nuevo procedimiento
	function gpfac($cliente,$fecha, $deposito){
		$condep = $this->datasis->traevalor('PFACDEPO','Deposito en otra locacion','PFAC');
		$proye  = $this->datasis->traevalor('PFACPROY','Usar tasa proyectada',     'PFAC');

		$psico  = $this->datasis->dameval('SELECT linea FROM line WHERE descrip="PSICOTROPICOS"');
		$estup  = $this->datasis->dameval('SELECT linea FROM line WHERE descrip="ESTUPEFACIENTES"');
		$tasap  = 1;
		
		if ($proye == 'S')
			$tasap = $this->datasis->tasafecha('','proyecta');
		
		if ( $condep == 'S') {
			$this->gpfacmulti($cliente,$fecha, $deposito);
			return;
		}

		$dbcod_cli = $this->db->escape($cliente);
		$scli      = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$dbcod_cli);

		// Elimina los que no va
		$query  = $this->db->query('SELECT * FROM pfacondi WHERE desde<=curdate() AND hasta >= curdate() AND tipo="Q" ORDER BY id');
		foreach ($query->result() as $row){
			$cc = $row->condicion;

			// Es un script que se debe evaluar
			if(stripos($cc, '$') > 0){
				$rt = '$rt="'.$cc.'";';
				eval($rt);
				$cc = $rt;
			}

			$mSQL = '
			UPDATE impedido a 
			JOIN sinv b ON a.codigo  = b.codigo
			JOIN grup c ON b.grupo   = c.grupo
			JOIN line d ON c.linea   = d.linea
			JOIN scli e ON a.cliente = e.cliente
			SET a.condicion = "BORRAR"
			WHERE a.fecha='.$fecha.'
				AND a.cliente='.$dbcod_cli.' 
				AND (a.pedido IS NULL OR a.pedido="")
				AND 
			';
			$mSQL .= $cc;
			$this->db->query($mSQL);
		}
		$this->db->query('DELETE FROM impedido WHERE condicion="BORRAR" AND fecha='.$fecha.' AND cliente='.$dbcod_cli);

		// Coloca la condicion de cada factura
		$query = $this->db->query('SELECT * FROM pfacondi WHERE desde<=curdate() AND hasta >= curdate() AND tipo IN ("P")');
		foreach ($query->result() as $row){
			$cc = $row->condicion;
			$mSQL = '
			UPDATE impedido a 
			JOIN sinv b ON a.codigo = b.codigo
			JOIN grup c ON b.grupo  = c.grupo
			JOIN line d ON c.linea  = d.linea
			SET condicion = '.$row->id.'
			WHERE a.fecha='.$fecha.'
				 AND cliente='.$dbcod_cli.' 
				 AND (a.pedido IS NULL OR a.pedido="")
				 AND 
			';
			$mSQL .= $cc;
			$this->db->query($mSQL);
		}
		// Arregla los nulos con 0
		$mSQL = 'UPDATE impedido a 
				JOIN sinv b ON a.codigo = b.codigo
				JOIN grup c ON b.grupo  = c.grupo
				JOIN line d ON c.linea  = d.linea
				SET condicion = 0
				WHERE a.fecha='.$fecha.'
					AND cliente='.$dbcod_cli.' 
					AND (a.pedido IS NULL OR a.pedido="")
					AND condicion IS NULL
			';
		$this->db->query($mSQL);

		// Agrega las ofertas de productos POR OTROS
		$query = $this->db->query('SELECT * FROM pfacondi WHERE desde<=curdate() AND hasta >= curdate() AND tipo IN ("U")');
		foreach ($query->result() as $row){
			$cc = $row->condicion;
			$mSQL = 'UPDATE impedido a 
					 JOIN sinv b ON a.codigo = b.codigo
					 JOIN grup c ON b.grupo  = c.grupo
					 JOIN line d ON c.linea  = d.linea
					 SET unoxotro = '.$row->id.'
					 WHERE a.fecha='.$fecha.'
						AND cliente='.$dbcod_cli.' 
						AND (a.pedido IS NULL OR a.pedido="")
						AND 
			';
			$mSQL .= $cc;
			$this->db->query($mSQL);
		}
		//Insertae uno x otro ya que agregamos los valores a ese campo
		$mSQL = '
			INSERT INTO impedido (fecha, cliente, codigo, cantidad, estampa, condicion, unoxotro)
			SELECT '.$fecha.' fecha, '.$dbcod_cli.' cliente, e.codigo,   
				e.escala*truncate(a.cantidad/e.descuento,0) cantidad, now() estampa,
				a.condicion, a.unoxotro
			FROM impedido a 
			JOIN sinv b ON a.codigo = b.codigo
			JOIN grup c ON b.grupo  = c.grupo
			JOIN line d ON c.linea  = d.linea
			JOIN pfacondi e ON a.unoxotro = e.id
			WHERE a.fecha='.$fecha.'
				AND cliente='.$dbcod_cli.' 
				AND (a.pedido IS NULL OR a.pedido="")
				AND e.tipo = "U"
			';
		$this->db->query($mSQL);


		// Genera todas los encabezados
		$mSQL = '
			SELECT if(c.vendedor="" OR c.vendedor IS NULL, b.vendedor, c.vendedor ) vendedor
			FROM scli b 
			JOIN zona c ON b.zona = c.codigo
			WHERE b.cliente='.$dbcod_cli;
		$vd = $this->datasis->dameval($mSQL);


		if ($proye == 'S'){
			$mSQL = '
			SELECT a.cliente, a.condicion, COALESCE(d.diascredito,-1) diascredito, 
			ROUND(SUM(cantidad*b.based1)*'.$tasap.',2)   totals, 
			ROUND(SUM(cantidad*b.preciod1)*'.$tasap.',2) totalg, 
			ROUND((SUM(cantidad*b.preciod1) - SUM(cantidad*b.based1))*'.$tasap.',2) iva, 
			c.linea, e.rifci, e.nombre,e.dire11,e.dire12,e.dire12, e.zona, 
			e.ciudad1, a.promotor, a.numero
			FROM impedido a 
			     JOIN sinv     b ON a.codigo    = b.codigo
			     JOIN grup     c ON b.grupo     = c.grupo
			LEFT JOIN pfacondi d ON a.condicion = d.id 
			     JOIN scli     e ON a.cliente   = e.cliente
			WHERE a.fecha='.$fecha.' 
			AND a.cliente='.$dbcod_cli.' 
			AND (a.pedido IS NULL OR a.pedido="")
			GROUP BY a.condicion';
		} else {
			$mSQL = '
			SELECT a.cliente, a.condicion, COALESCE(d.diascredito,-1) diascredito, 
			SUM(cantidad*b.base1)   totals, 
			SUM(cantidad*b.precio1) totalg, 
			SUM(cantidad*b.precio1) - SUM(cantidad*b.base1) iva, 
			c.linea, e.rifci, e.nombre,e.dire11,e.dire12,e.dire12, e.zona, 
			e.ciudad1, a.promotor, a.numero
			FROM impedido a 
			     JOIN sinv     b ON a.codigo    = b.codigo
			     JOIN grup     c ON b.grupo     = c.grupo
			LEFT JOIN pfacondi d ON a.condicion = d.id 
			     JOIN scli     e ON a.cliente   = e.cliente
			WHERE a.fecha='.$fecha.' 
			AND a.cliente='.$dbcod_cli.' 
			AND (a.pedido IS NULL OR a.pedido="")
			GROUP BY a.condicion';
		}
		
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$numero    = $this->datasis->fprox_numero('npfac');
			$transac   = $this->datasis->fprox_numero('ntransa');
			$referen = '';
			if ($row->linea=='0E') $referen = 'P'; // Psicotropicos
			if ($row->linea=='0D') $referen = 'P'; // Estufecientes

			$data = array(
				'numero'  => $numero, 
				'fecha'   => date('Y-m-d'),
				'vd'      => $vd,
				'referen' => $referen,
				'cod_cli' => $cliente,
				'rifci'   => $row->rifci,
				'nombre'  => $row->nombre,
				'direc'   => $row->dire11,
				'dire1'   => $row->dire12,
				'totals'  => $row->totals,
				'iva'     => $row->iva, 
				'totalg'  => $row->totalg, 
				'observ1' => 'Desde excel', 
				'usuario' => $this->secu->usuario(),
				'estampa' => date('Y-m-d'), 
				'hora'    => date('H:i'),
				'transac' => $transac,
				'status'  => 'P',
				'zona'    => $row->zona,
				'ciudad'  => $row->ciudad1,
				'impresa' => 'N',
				'promotor' => $row->promotor,
				'impedido' => $row->numero
			);
			if ( $row->diascredito > 0 ) {
				$data['vence'] = date('Y-m-d', strtotime(date('Y-m-d').' + '.$row->diascredito.' days'));
			}elseif( $row->diascredito == 0 ){ //$data['prepago'] = 'S';
				$data['vence'] = date('Y-m-d', strtotime(date('Y-m-d')));
				}

			$this->db->insert('pfac',$data);

			// Ahora los articulos itpfac
			if ($proye == 'S'){
				$mSQL = '
				INSERT INTO itpfac ( tipoa, numa, codigoa, desca, cana, preca, tota, iva, fecha, vendedor, costo, entregado, pvp, comision, cajero, mostrado, usuario, estampa, hora, transac, bonifica )
				SELECT "" tipoa, "'.$numero.'" numa, a.codigo codigoa,b.descrip desca,
					if(MID(b.clave,3,2)*1>1, round(a.cantidad/MID(b.clave,3,2),0)*MID(b.clave,3,2), a.cantidad) cana,
					if(d.id IS NOT NULL,0,round(b.based1*'.$tasap.'*((100-COALESCE(e.descuento,0))/100),2)) preca, 
					if(d.id IS NOT NULL,0,a.cantidad*round(b.based1*'.$tasap.'*((100-COALESCE(e.descuento,0))/100),2)) tota,
					b.iva iva,fecha,
					"'.$this->secu->vendedor.'" vendedor,
					if(b.formcal="S",b.standard,b.ultimo) costo,0 entregado,b.preciod1*'.$tasap.' pvp,0 comision,"" cajero,a.cantidad*b.based1*'.$tasap.' mostrado,
					'.$this->db->escape($this->secu->usuario()).' usuario, 
					CURDATE() estampa, CURTIME() hora,
					"'.$transac.'" transac,
						if ( b.fhasta>=curdate(),
						if(b.bonicant=0,0,
							if(a.cantidad>=b.bonicant, 
								if(b.bonimax>0, 
									if(a.cantidad>b.bonimax,
										(b.bonimax DIV b.bonicant)*b.bonifica,
										(a.cantidad DIV b.bonicant)*b.bonifica 
									),
									(a.cantidad DIV b.bonicant)*b.bonifica
								), 0
							)
						),0) 
					bonifica 
				FROM impedido a 
				JOIN sinv b ON a.codigo = b.codigo
				JOIN grup c ON b.grupo  = c.grupo
				LEFT JOIN pfacondi d ON a.unoxotro = d.id AND a.codigo=d.codigo
				LEFT JOIN pfacondi e ON a.condicion = e.id 
				WHERE a.cliente ='.$dbcod_cli.' 
				AND (a.pedido IS NULL OR a.pedido="") 	
				AND a.fecha="'.$fecha.'" AND a.condicion='.$row->condicion;
			} else {
				$mSQL = '
				INSERT INTO itpfac ( tipoa, numa, codigoa, desca, cana, preca, tota, iva, fecha, vendedor, costo, entregado, pvp, comision, cajero, mostrado, usuario, estampa, hora, transac, bonifica )
				SELECT "" tipoa, "'.$numero.'" numa, a.codigo codigoa,b.descrip desca,
					if(MID(b.clave,3,2)*1>1, round(a.cantidad/MID(b.clave,3,2),0)*MID(b.clave,3,2), a.cantidad) cana,
					if(d.id IS NOT NULL,0,round(b.base1*((100-COALESCE(e.descuento,0))/100),2)) preca, 
					if(d.id IS NOT NULL,0,a.cantidad*round(b.base1*((100-COALESCE(e.descuento,0))/100),2)) tota,
					b.iva iva,fecha,
					"'.$this->secu->vendedor.'" vendedor,
					if(b.formcal="S",b.standard,b.ultimo) costo,0 entregado,b.precio1 pvp,0 comision,"" cajero,a.cantidad*b.base1 mostrado,
					'.$this->db->escape($this->secu->usuario()).' usuario, 
					CURDATE() estampa, CURTIME() hora,
					"'.$transac.'" transac,
						if ( b.fhasta>=curdate(),
						if(b.bonicant=0,0,
							if(a.cantidad>=b.bonicant, 
								if(b.bonimax>0, 
									if(a.cantidad>b.bonimax,
										(b.bonimax DIV b.bonicant)*b.bonifica,
										(a.cantidad DIV b.bonicant)*b.bonifica 
									),
									(a.cantidad DIV b.bonicant)*b.bonifica
								), 0
							)
						),0) 
					bonifica 
				FROM impedido a 
				JOIN sinv b ON a.codigo = b.codigo
				JOIN grup c ON b.grupo  = c.grupo
				LEFT JOIN pfacondi d ON a.unoxotro = d.id AND a.codigo=d.codigo
				LEFT JOIN pfacondi e ON a.condicion = e.id 
				WHERE a.cliente ='.$dbcod_cli.' 
				AND (a.pedido IS NULL OR a.pedido="") 	
				AND a.fecha="'.$fecha.'" AND a.condicion='.$row->condicion;
			}
			$this->db->query($mSQL);



			// Aplica uno por otro


			// Aplica los descuentos adicionales
			$dbnumero = $this->db->escape($numero);
			$totcan   = $this->datasis->dameval('SELECT SUM(cana) FROM itpfac WHERE numa='.$dbnumero);
			$adic     = $this->db->query('SELECT * FROM pfacondi WHERE desde<=curdate() AND hasta >= curdate() AND tipo="A"');
			if (empty($totcan)) $totcan = 0;
			$i = 0;
			foreach ($adic->result() as $radi){
				$cc = $radi->condicion;
				$mSQL = '
					UPDATE itpfac a
					JOIN sinv   b ON a.codigoa = b.codigo 
					JOIN grup   c ON b.grupo   = c.grupo
					JOIN line   d ON c.linea   = d.linea
					JOIN pfac   e ON a.numa    = e.numero
					SET 
					a.preca  = a.preca - round(b.base1*'.$radi->descuento.'/100,2),
					a.tota = (a.preca - round(b.base1*'.$radi->descuento.'/100,2))*a.cana ';
				if ( $radi->diascredito > 0 ) {
					$vence = date('Y-m-d', strtotime(date('Y-m-d').' + '.$radi->diascredito.' days'));
					$mSQL .= ', e.vence = "'.$vence.'" ';
				}
				$mSQL .= '
					WHERE a.numa = "'.$numero.'" AND ';

				if ( $radi->escala > 0 ) {
					$mSQL .= ' a.cana >= "'.$radi->escala.'" AND ';
				}

				$i++;
				$mSQL .= str_replace('#numero#', $numero,str_replace('#totcan#',$totcan, $cc));
				$this->db->query($mSQL);
				if ( $totcan > 50 && $radi->diascredito > 0 )
					memowrite($mSQL,'N'.$i.'_'.$numero);
				
			}
			$this->actutot($dbnumero);
			// Marca el impedido
			$mSQL = "
			UPDATE impedido a 
			JOIN sinv b ON a.codigo = b.codigo
			JOIN grup c ON b.grupo  = c.grupo
			SET a.pedido='${numero}'
			WHERE (a.pedido IS NULL OR a.pedido='') AND
				  a.cliente =${dbcod_cli} AND 
				  a.fecha='${fecha}' AND 
				  a.condicion=".$row->condicion;
			$this->db->query($mSQL);
		}
	}


	function totprv($prov){
		return 0;
	}

	//******************************************************************
	// Guarda el pedido de Excel segun nuevo procedimiento multisucursal
	function gpfacmulti( $cliente, $fecha, $deposito){
		$this->caracas = $this->load->database('caracas',TRUE);
		$dbcod_cli = $this->db->escape($cliente);
		$scli      = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$dbcod_cli);

		$psico = $this->datasis->dameval('SELECT linea FROM line WHERE descrip = "PSICOTROPICOS"');
		$estup = $this->datasis->dameval('SELECT linea FROM line WHERE descrip = "ESTUPEFACIENTES"');

		// Elimina los que no va
		$mSQL = '
			SELECT * 
			FROM pfacondi 
			WHERE desde<=curdate() AND hasta >= curdate() 
			AND tipo="Q" 
			ORDER BY id';
		$query  = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$cc = $row->condicion;

			// Es un script que se debe evaluar
			if(stripos($cc, '$') > 0){
				$rt = '$rt="'.$cc.'";';
				eval($rt);
				$cc = $rt;
			}

			$mSQL = '
			UPDATE impedido a 
			JOIN sinv b ON a.codigo  = b.codigo
			JOIN grup c ON b.grupo   = c.grupo
			JOIN line d ON c.linea   = d.linea
			JOIN scli e ON a.cliente = e.cliente
			SET a.condicion = "BORRAR"
			WHERE a.fecha='.$fecha.'
				AND a.cliente='.$dbcod_cli.' 
				AND (a.pedido IS NULL OR a.pedido="")
				AND 
			';
			$mSQL .= $cc;
			$this->db->query($mSQL);
		}
		$this->db->query('DELETE FROM impedido WHERE condicion="BORRAR" AND fecha='.$fecha.' AND cliente='.$dbcod_cli);

		$mSQL   = '
		SELECT b.prov1, SUM(cantidad) cana 
		FROM impedido a 
		JOIN sinv b ON a.codigo = b.codigo 
		WHERE a.fecha='.$fecha.' AND cliente='.$dbcod_cli.' AND (a.pedido IS NULL OR a.pedido="")
		GROUP BY b.prov1
		UNION ALL
		SELECT a.prov1, 0
		FROM sinv a
		LEFT JOIN impedido b ON a.codigo = b.codigo AND b.fecha='.$fecha.' AND b.cliente='.$dbcod_cli.' AND (b.pedido IS NULL OR b.pedido="")
		WHERE b.codigo IS NULL AND a.prov1 IS NOT NULL 
		GROUP BY a.prov1 
		';
		$tp = $this->datasis->dameareg($mSQL);
		$totprv = array();
		// Calcula cantidad total por proveedor
		foreach( $tp as $rw ){
			if (!isset($totprv[$rw['prov1']]))
				$totprv[$rw['prov1']] = $rw['cana']; 
		}

		// Coloca la condicion de cada factura
		$mSQL = '
			SELECT * 
			FROM pfacondi 
			WHERE desde<=curdate() AND hasta >= curdate() AND tipo="P" 
			ORDER BY id';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$cc = $row->condicion;

			// Es un script que se debe evaluar
			if(stripos($cc, '$') > 0){
				$rt = '$rt="'.$cc.'";';
				eval($rt);
				$cc = $rt;
			}

			$mSQL = '
			UPDATE impedido a 
			JOIN sinv b ON a.codigo = b.codigo
			JOIN grup c ON b.grupo  = c.grupo
			JOIN line d ON c.linea  = d.linea
			SET condicion = '.$row->id.'
			WHERE a.fecha='.$fecha.'
				AND cliente='.$dbcod_cli.' 
				AND (a.pedido IS NULL OR a.pedido="")
				AND 
			';
			$mSQL .= $cc;
			// Guarda en un log
			$this->db->insert('pfaclog',['numero'=>'C_'.$cliente,'consulta'=>$mSQL,'idcondi'=>$row->id, 'tipo'=>'P']);

			$this->db->query($mSQL);
		}

		// Arregla los nulos con 0
		$mSQL = 'UPDATE impedido a 
					JOIN sinv b ON a.codigo = b.codigo
					JOIN grup c ON b.grupo  = c.grupo
					JOIN line d ON c.linea  = d.linea
					SET condicion = 0
					WHERE a.fecha='.$fecha.'
						AND cliente='.$dbcod_cli.' 
						AND (a.pedido IS NULL OR a.pedido="")
						AND condicion IS NULL
			';
		$this->db->query($mSQL);

		// Agrega las ofertas para las que bonifica unos productos con otros
		$query = $this->db->query('SELECT * FROM pfacondi WHERE desde<=curdate() AND hasta >= curdate() AND tipo IN ("U")');
		foreach ($query->result() as $row){
			$cc = $row->condicion;
			$mSQL = 'UPDATE impedido a 
					 JOIN sinv b ON a.codigo = b.codigo
					 JOIN grup c ON b.grupo  = c.grupo
					 JOIN line d ON c.linea  = d.linea
					 SET unoxotro = '.$row->id.'
					 WHERE a.fecha='.$fecha.'
						AND cliente='.$dbcod_cli.' 
						AND (a.pedido IS NULL OR a.pedido="")
						AND 
			';
			$mSQL .= $cc;
			$this->db->query($mSQL);
		}

		$mSQL = '
			INSERT INTO impedido (fecha, cliente, codigo, cantidad, estampa, condicion, deposito, unoxotro)
			SELECT '.$fecha.' fecha, '.$dbcod_cli.' cliente, e.codigo,   
				e.escala*truncate(a.cantidad/e.descuento,0) cantidad, now() estampa,
				a.condicion, a.deposito, a.unoxotro
			FROM impedido a 
			JOIN sinv b ON a.codigo = b.codigo
			JOIN grup c ON b.grupo  = c.grupo
			JOIN line d ON c.linea  = d.linea
			JOIN pfacondi e ON a.unoxotro = e.id
			WHERE a.fecha='.$fecha.'
				AND cliente='.$dbcod_cli.' 
				AND (a.pedido IS NULL OR a.pedido="")
				AND e.tipo = "U"
			';
		$this->db->query($mSQL);

		// Genera ofertas posterior 
		$mSQL = '
			SELECT * 
			FROM pfacondi 
			WHERE desde<=curdate() AND hasta >= curdate() AND tipo="O" 
			ORDER BY id';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$cc     = $row->condicion;
			$id     = $row->id;
			$escala = $row->escala;
			$mSQL   = '
				UPDATE impedido a 
				JOIN sinv b ON a.codigo = b.codigo
				JOIN grup c ON b.grupo  = c.grupo
				JOIN line d ON c.linea  = d.linea
				JOIN (
					SELECT f.prov1, e.codigo, SUM(e.cantidad) cana
					FROM impedido e 
					JOIN sinv     f ON e.codigo = f.codigo
					WHERE e.fecha = '.$fecha.'
					AND	e.cliente = '.$dbcod_cli.'
					AND '.$cc.'
					GROUP BY prov1
				) aa ON b.prov1 = aa.prov1
				SET a.condicion = '.$id.'
				WHERE a.fecha='.$fecha.'
				AND cliente='.$dbcod_cli.' 
				AND (a.pedido IS NULL OR a.pedido="")
				AND aa.cana >= '.$escala.'
			';
			$this->db->query($mSQL);
			// Guarda en un log
			$this->db->insert('pfaclog',['numero'=>'C_'.$cliente,'consulta'=>$mSQL,'idcondi'=>$id, 'tipo'=>'O']);
		}

		// Genera todos los encabezados
		$mSQL = '
			SELECT if(c.vendedor="" OR c.vendedor IS NULL, b.vendedor, c.vendedor ) vendedor
			FROM scli b 
			JOIN zona c ON b.zona = c.codigo
			WHERE b.cliente='.$dbcod_cli;
		$vd = $this->datasis->dameval($mSQL);

		$sede = $this->datasis->traevalor('SUCURSAL','Sucursal de la tienda');

		if($sede=='01') {
			$depuso = 'MERIDA';
		} else if($sede=='02') {
			$depuso = 'CARACAS';
		} else if($sede=='03') {
			$depuso = 'ORIENTE';
		}

		// SEDE MIXTO
		$mSQL = '
			SELECT a.cliente, a.condicion, COALESCE(d.diascredito,-1) diascredito, 
			SUM(cantidad*b.base1)   totals, 
			SUM(cantidad*b.precio1) totalg, 
			SUM(cantidad*b.precio1) - SUM(cantidad*b.base1) iva, 
			c.linea, e.rifci, e.nombre,e.dire11,e.dire12,e.dire12, e.zona, e.ciudad1, 
			a.promotor, a.numero, a.usuario,a.origen
			FROM impedido a 
				JOIN sinv     b ON a.codigo    = b.codigo
				JOIN grup     c ON b.grupo     = c.grupo
			LEFT JOIN pfacondi d ON a.condicion = d.id 
				JOIN scli     e ON a.cliente   = e.cliente
			WHERE a.fecha='.$fecha.' 
			AND a.cliente='.$dbcod_cli.' 
			AND (a.pedido IS NULL OR a.pedido="")
			AND a.deposito = "'.$depuso.'"
			GROUP BY a.condicion';
		
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$numero    = $this->datasis->fprox_numero('npfac');
			$transac   = $this->datasis->fprox_numero('ntransa');
			$referen = '';
			if ($row->linea==$psico) $referen = 'P'; // Psicotropicos
			if ($row->linea==$estup) $referen = 'P'; // Estufecientes
			if($row->origen=='WEB' || $row->origen=='TWEB' || $row->origen=='PVTA') { $observ=''; $user=$row->usuario; } else { $observ='Desde excel'; $user=$this->secu->usuario(); }
		
			$data = array(
				'numero'  => $numero, 
				'fecha'   => date('Y-m-d'),
				'vd'      => $vd,
				'referen' => $referen,
				'cod_cli' => $cliente,
				'rifci'   => $row->rifci,
				'nombre'  => $row->nombre,
				'direc'   => $row->dire11,
				'dire1'   => $row->dire12,
				'totals'  => $row->totals,
				'iva'     => $row->iva, 
				'totalg'  => $row->totalg, 
				'observ1' => $observ, 
				'usuario' => $user,
				'estampa' => date('Y-m-d'), 
				'hora'    => date('H:i'),
				'transac' => $transac,
				'status'  => 'P',
				'zona'    => $row->zona,
				'ciudad'  => $row->ciudad1,
				'impresa' => 'N',
				'promotor' => $row->promotor,
				'origen' => $row->origen,
				'impedido' => $row->numero
			);
			if ( $row->diascredito > 0 ) {
					$data['vence'] = date('Y-m-d', strtotime(date('Y-m-d').' + '.$row->diascredito.' days'));
				}elseif( $row->diascredito == 0 ){ //$data['prepago'] = 'S';
					$data['vence'] = date('Y-m-d', strtotime(date('Y-m-d')));
				}
		
			$this->db->insert('pfac',$data);
		
			// Ahora los articulos itpfac
			$mSQL = '
			INSERT INTO itpfac (tipoa,numa,codigoa,desca,cana,preca,tota,iva,fecha,vendedor,costo,entregado,pvp,comision,cajero,mostrado,usuario,estampa,hora,transac,bonifica)
			SELECT "" tipoa, "'.$numero.'" numa, a.codigo codigoa,b.descrip desca,
				if(MID(b.clave,3,2)*1>1, round(a.cantidad/MID(b.clave,3,2),0)*MID(b.clave,3,2), a.cantidad) cana,
				if(d.id IS NOT NULL,0,round(b.base1*((100-COALESCE(e.descuento,0))/100),2)) preca, 
				if(d.id IS NOT NULL,0,a.cantidad*round(b.base1*((100-COALESCE(e.descuento,0))/100),2)) tota,
				b.iva iva,fecha,
				"'.$this->secu->vendedor.'" vendedor,
				if(b.formcal="S",b.standard,b.ultimo) costo,0 entregado,b.precio1 pvp,0 comision,"" cajero,a.cantidad*b.base1 mostrado,
				'.$this->db->escape($this->secu->usuario()).' usuario, 
				CURDATE() estampa, CURTIME() hora,
				"'.$transac.'" transac,
					if ( b.fhasta>=curdate() AND b.fdesde<=curdate(),
					if(b.bonicant=0,0,
						if(a.cantidad>=b.bonicant, 
							if(b.bonimax>0, 
								if(a.cantidad>b.bonimax,
									(b.bonimax DIV b.bonicant)*b.bonifica,
									(a.cantidad DIV b.bonicant)*b.bonifica 
								),
								(a.cantidad DIV b.bonicant)*b.bonifica
							), 0
						)
					),0) 
				bonifica 
			FROM impedido a 
			JOIN sinv b ON a.codigo = b.codigo
			JOIN grup c ON b.grupo  = c.grupo
			LEFT JOIN pfacondi d ON a.unoxotro = d.id AND a.codigo=d.codigo
			LEFT JOIN pfacondi e ON a.condicion = e.id 
			WHERE a.cliente ='.$dbcod_cli.' 
			AND (a.pedido IS NULL OR a.pedido="") 	
			AND a.deposito = "'.$depuso.'"
			AND a.fecha="'.$fecha.'" AND a.condicion='.$row->condicion;
			$this->db->query($mSQL);

		
			// Aplica los descuentos adicionales
			$dbnumero = $this->db->escape($numero);
			$totcan   = $this->datasis->dameval('SELECT SUM(cana) FROM itpfac WHERE numa='.$dbnumero);
			$totdb    = $this->datasis->dameareg('SELECT b.prov1, SUM(a.cana) cana FROM itpfac a JOIN sinv b ON a.codigoa=b.codigo WHERE a.numa='.$dbnumero.' GROUP BY b.prov1');
			$totprv = [];
			foreach( $totdb AS $meco){
				$totprv[$meco['prov1']] = $meco['cana'];
			}

			$mSQL = '
				SELECT * 
				FROM pfacondi 
				WHERE desde<=curdate() AND hasta >= curdate() 
				AND tipo="A"';

			$adic = $this->db->query($mSQL);
			if (empty($totcan)) $totcan = 0;
			$i = 0;
			foreach ($adic->result() as $radi){
				$provtx = trim($radi->codigo);
				$provee = explode(',',$provtx);
				
				$cc     = $radi->condicion;
				$mSQL = '
					UPDATE itpfac a
					JOIN sinv   b ON a.codigoa 	= b.codigo 
					JOIN grup   c ON b.grupo   	= c.grupo
					JOIN line   d ON c.linea   	= d.linea
					JOIN pfac   e ON a.numa    	= e.numero
					JOIN scli	f ON e.cod_cli	=f.cliente
					SET 
					a.preca  = a.preca - round(b.base1*'.$radi->descuento.'/100,2),
					a.tota = (a.preca - round(b.base1*'.$radi->descuento.'/100,2))*a.cana ';
				if ( $radi->diascredito > 0 ) {
					$vence = date('Y-m-d', strtotime(date('Y-m-d').' + '.$radi->diascredito.' days'));
					$mSQL .= ', e.vence = "'.$vence.'" ';
				}
				$mSQL .= '
					WHERE a.numa = "'.$numero.'" AND ';
					
				if ( $radi->escala > 0 ) {
					$mSQL .= ' a.cana >= "'.$radi->escala.'" AND ';
				}
				
				$i++;
				$mSQL .= str_replace('#numero#', $numero,str_replace('#totcan#',$totcan, $cc));
				$mSQL  = str_replace('#totprv#', 'totprv', $mSQL);

				// Totaliza los proveedores
				$canatotprv = 0;
				foreach($provee AS $pp){
					if (isset($totprv[$pp]))
						$canatotprv += $totprv[$pp];
				}

				//$mSQL  = str_replace('totprv',$totprv[$provee],$mSQL);
				
				$mSQL  = str_replace('totprv',$canatotprv,$mSQL);

				// Guarda en un log
				$this->db->insert('pfaclog',['numero'=>$numero,'consulta'=>$mSQL,'idcondi'=>$radi->id, 'tipo'=>'A']);
	
				$this->db->query($mSQL);
				if ( $totcan > 50 && $radi->diascredito > 0 )
					memowrite($mSQL,'N'.$i.'_'.$numero);
			}

			// Aplica los preempaques
			$premp = $this->db->query('SELECT * FROM pfacondi WHERE desde<=curdate() AND hasta>=curdate() AND tipo="E"');
			$i = 0;
			foreach ($premp->result() as $radi){
				$lista = trim($radi->condicion);
				$descu = $radi->descuento;
				$diasc = $radi->diascredito;

				// Determina si los productos de la lista estan
				$mSQL = "
				SELECT COUNT(*) FROM itlistai a 
				LEFT JOIN itpfac b ON a.codigo=b.codigoa AND b.numa = '${numero}'
				WHERE a.numero='${lista}' AND b.codigoa IS NULL";
				$aplica = $this->datasis->dameval($mSQL);
				if ( $aplica == 0 ){
					// Determina si las cantidades corresponden
					$mSQL = "
					SELECT b.cana/a.cantidad canti
					FROM itlistai a 
					LEFT JOIN itpfac b ON a.codigo=b.codigoa AND b.numa = '${numero}'
					WHERE a.numero='${lista}' 
					GROUP BY b.cana/a.cantidad";
					
					$cuadra  = $this->db->query($mSQL); 
					if($cuadra->num_rows() == 1){  // SOLO DEBE HABER 1
						$cuadra->free_result();
						$canti = $this->datasis->dameval($mSQL);
						if (floor( $canti ) == $canti){   // Si es entero la division
							// Aplica el descuento
							$mSQL = '
								UPDATE itpfac a
								JOIN sinv     b ON a.codigoa = b.codigo 
								JOIN grup     c ON b.grupo   = c.grupo
								JOIN line     d ON c.linea   = d.linea
								JOIN pfac     e ON a.numa    = e.numero
								JOIN itlistai f ON a.codigoa = f.codigo
								SET 
								a.preca =  a.preca - round(b.base1*f.porcent/100,2),
								a.tota  = (a.preca - round(b.base1*f.porcent/100,2))*a.cana 
								WHERE f.numero="'.$lista.'" AND a.numa = "'.$numero.'" ';
							$this->db->query($mSQL);
						}
					}
				}				
			}

			
			$this->actutot($dbnumero);
			// Marca el impedido
			$mSQL = "
				UPDATE impedido a 
				JOIN sinv b ON a.codigo = b.codigo
				JOIN grup c ON b.grupo  = c.grupo
				SET a.pedido='${numero}'
				WHERE  (a.pedido IS NULL OR a.pedido='') AND
				a.deposito = '$depuso' AND
				a.cliente =".$dbcod_cli." AND a.fecha='".$fecha."' AND a.condicion=".$row->condicion;
			$this->db->query($mSQL);
		}

	}

	//******************************************************************
	// Autorizar pedidos
	function preautoriza($id=0){
		if($id == 0)
			$id    = $this->input->post('mid');
			
		if(empty($id)){
			echo 'Error de id, vuelva a intentarlo';
			return;
		}
		$autoriza = $this->input->post('autoriza');
		$dbid     = $this->db->escape($id);
		$data     = [];
		//$this->loteneg();

		$eante = $this->datasis->damereg('SELECT * FROM pfac WHERE id='.$dbid);
		$scli  = $this->datasis->damereg('SELECT cliente, nombre,limite, cod FROM scli WHERE cliente='.$this->db->escape($eante['cod_cli']));

		if ( trim($eante['referen']) == 'P' ){
			// Pide autorizacion
			if(!$this->datasis->puede_proteo('pfacausico')){
				echo 'No tiene permisos para autorizar sicotropicos';
				return;
			}				
		}

		// Revisa si tiene detalle
		$hay = $this->datasis->dameval('SELECT sum(cana) FROM itpfac WHERE numa ="'.$eante['numero'].'"');
		if ( $hay == 0) {
			$data = [];
			$data['autoriza'] = 'N';
			$this->db->where("id", $id);
			$this->db->update('pfac', $data);
			echo 'No se encontraron articulos en Nro:'.$eante['numero'];
			return;
		}

		// Revisa si ya se imprimio
		if ( $eante['imprepa'] == 'S' && $eante['autoriza'] == 'S' ){
			echo 'No se puede desautorizar pedidos ya impresos';
			return;
		}

		// Revisa si ya se preparo
		if ( $eante['prepara'] != 'N' && $eante['autoriza'] == 'S' ){
			echo 'No se puede desautorizar pedidos preparados o en proceso';
			return;
		}

		// Si es prepago 
		$prepago = true;
		if ( $eante['prepago'] == 'S' ){
			if ( empty($eante['nanticipo']) ){
				$prepago = false;
			}
		}
		
		$data['autoriza'] = $autoriza;
		
		if ( $autoriza == 'S' && $eante['autoriza']=='C' && $prepago ){
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			logusu('PFAC',"Se autorizo el pedido Condicional ".$id." MODIFICADO");
			echo "Autorizado pedido condicionado";
		
		} elseif ( $autoriza == 'C' && $eante['autoriza']=='S'  ){
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			logusu('PFAC',"Se desautorizo el pedido a Condicional ".$id." MODIFICADO");
			echo "Pedido Autorizado";
		
		} elseif ( $autoriza == 'N' && $eante['autoriza']=='S' ){
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			// Debe liberar la Mercancia
			$this->reserva( $autoriza, $id);
			logusu('PFAC',"Se desautorizo el pedido".$id." MODIFICADO");
			echo "Pedido Autorizado";
		
		} elseif ( $autoriza == 'N' && $eante['autoriza']=='C' && $prepago){
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			// Debe liberar la Mercancia
			$this->reserva( $autoriza, $id);
			logusu('PFAC',"Se desautorizo el pedido Condicionado ".$id." MODIFICADO");
			echo "Pedido Autorizado";
		
		} elseif ( $autoriza != $eante['autoriza'] && $prepago ){
			// Si esta activado reserva 
			$reservar = $this->datasis->traevalor('PFACRESERVA','Reserva la mercancia en un almacen temporal (S/N)');;
			if ( $reservar == 'S' ){
				$this->reserva( $autoriza, $id);
			}
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			if ($autoriza == 'C')
				logusu('PFAC',"Pedido Condicionado  ".$id." MODIFICADO");
			else
				logusu('PFAC',"Pedido Autorizado  ".$id." MODIFICADO");
			echo "Pedido Autorizado";
		
		} else {
			echo "Sin Cambio";
		}

	}
	
	//******************************************************************
	// Autorizar pedidos
	function preautoriza1(){
		$this->load->library('jqdatagrid');
		$this->loteneg();
		$id    = $this->input->post('id');
		$dbid  = $this->db->escape($id);
		$eante = $this->datasis->damereg('SELECT * FROM pfac WHERE id='.$dbid);
		$cli   = $this->datasis->damereg('SELECT cliente, nombre,limite, cod FROM scli WHERE cliente='.$this->db->escape($eante['cod_cli']));

		$dbcod_cli = $this->db->escape($cli['cliente']);
		$autoriza = strtoupper($this->input->post('autoriza'));

		$data   = $_POST;
		$mcodp  = 'numero';
		$check  = 0;

		//Revisa si los productos del pedido estan en la lista
		$iteante = $this->db->query('SELECT * FROM itpfac WHERE numa='.$this->db->escape($eante['numero']));

		if($iteante->num_rows()>0){
			foreach($iteante->result() as $row){
				$enlista = $this->db->query('SELECT * FROM itlistai WHERE numero ="00000196" AND codigo='.$this->db->escape($row->codigoa)); 
					if($enlista->num_rows()>0){
						foreach($enlista->result() as $row2){
							if($row->cana>$row2->cantidad){
								echo '<h2>El producto: '.$row->codigoa.', tiene un limite de venta de: '.intval($row2->cantidad).' unidades</h2>';
								return;
							}
						}
					}
				}
			}


			//Revisa si el cliente tiene limite de credito
			$limite = $cli['limite'];
			$saldo    = floatval($this->datasis->dameval("SELECT SUM(monto*IF(tipo_doc IN ('FC','ND','GI'),1,-1)) saldo FROM smov WHERE cod_cli=${dbcod_cli}"));
			$credito = $limite-$saldo;
			$pedido   = floatval($this->datasis->dameval("SELECT SUM(totalg) saldo FROM pfac WHERE status NOT IN('C','B') AND cod_cli=${dbcod_cli}"));
			if($limite<$saldo+$pedido && $this->datasis->puede_proteo('pfacautoriza')!==true && $autoriza=='S'){
				echo '<h1>El cliente no posee crédito suficiente para autorizar este pedido. Comuníquese con el Depto. De Cobranzas</h1>';
				return;
			}else if($eante['autoriza']<>$autoriza && $eante['status']!='C'){
				//Valida si el cliente esta vencido
				if($this->datasis->traevalor('PFACNVENCIDO') == 'S'){
					$cliente = $this->db->escape($cli['cliente']);
					$mSQL = "
					SELECT SUM(a.monto-a.abonos) AS saldo 
					FROM smov AS a 
					LEFT JOIN sfac b ON a.transac=b.transac 
					WHERE 
						a.tipo_doc NOT IN ('NC','AB','AN') AND 
						DATE_ADD(a.vence,	INTERVAL 2 DAY)<=CURDATE() AND 
						a.monto>a.abonos AND 
						IF(b.transac IS NULL,1,if(coalesce(b.entregado,ADDDATE(a.fecha, INTERVAL -2 DAY))>=b.fecha,1,0)) AND 
						a.cod_cli=${cliente}
				";

				$vencido = $this->datasis->dameval($mSQL);
				if($vencido>0 && $autoriza=='S' && $this->datasis->puede_proteo('pfacautoriza')!==true){
					echo "<h1>Este pedido no se puede autorizar por presentar un:<p style='color:#ef3b2b';> SALDO VENCIDO DE ".nformat($vencido)."</p></h1>";
					//echo var_dump();
					return;
				}
			}
		}
			
		//Revisa si el pedido esta cerrado
		if($eante['status']=='C'){
			echo "<h1>No se pueden autorizar pedidos cerrados</h1>";
			return;
		}else if($eante['autoriza']==$autoriza){
			echo "<h1>No se puede repetir la autorizacion del pedido</h1>";
			return;
		}else if($eante['prepara']=='S' && $autoriza=='N'){
			//Revisa si el pedido esta preparado
			echo "<h1>No puedes desautorizar pedidos preparados o en proceso</h1>";
			return;
		}else if($cli['cod']!='N' && $autoriza=='S' && $this->datasis->puede_proteo('pfacautoriza')!==true){
			//Valida si tiene cod
			echo "<h1>El cliente ".$cli['nombre']." requiere autorizacion.<p>Comuniquese con el Depto. de Cobranzas</p></h1>";
			echo $this->datasis->puede_proteo('pfacautoriza');
			return;
		}else if ( $eante['imprepa'] == 'S' && $eante['autoriza'] == 'S' ){
			echo 'No se puede desautorizar pedidos ya impresos';
			return;
		}

		if ( trim($eante['referen']) == 'P' ){
			// Pide autorizacion
			if(!$this->datasis->puede_proteo('pfacausico')){
				echo '<h1>No tiene permisos para autorizar psicotropicos</h1>';
				return;
			}				
		}

		// Revisa si tiene detalle
		$hay = $this->datasis->dameval('SELECT sum(cana) FROM itpfac WHERE numa ="'.$eante['numero'].'"');
		if ( $hay == 0) {
			$data = array();
			$data['autoriza'] = 'N';
			$this->db->where("id", $id);
			$this->db->update('pfac', $data);
			echo '<h2>No se encontraron articulos en Nro:'.$eante['numero'].'</h2>';
			return;
		}

		// Revisa si ya se imprimio
		if ( $eante['imprepa'] == 'S' && $eante['autoriza'] == 'S' ){
			echo '<h1>No se puede desautorizar pedidos ya impresos</h1>';
			return;
		}

		// Revisa si ya se preparo
		if ( $eante['prepara'] != 'N' && $eante['autoriza'] == 'S' ){
			echo '<h1>No se puede desautorizar pedidos preparados o en proceso</h1>';
			return;
		}

		// Si es prepago 
		$prepago = true;
		if ( $eante['prepago'] == 'S' ){
			if ( empty($eante['nanticipo']) ){
				$prepago = false;
			}
		}

		if ( $autoriza == 'S' && $eante['autoriza']=='C' && $prepago){
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			logusu('PFAC',"Se autorizo el pedido Condicional ".$id." MODIFICADO");
			echo "<h1>Autorizado pedido condicionado</h1>";

		}elseif ( $autoriza == 'C' && $eante['autoriza']=='S'  ) {
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			logusu('PFAC',"Se desautorizo el pedido a Condicional ".$id." MODIFICADO");
			echo "<h1>Condicionado pedido autorizado</h1>";

		}elseif ( $autoriza == 'N' && $eante['autoriza']=='S' ){
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			// Debe liberar la Mercancia
			$this->reserva( $autoriza, $id);
			logusu('PFAC',"Se desautorizo el pedido".$id." MODIFICADO");
			echo "<h1>Pedido Desautorizado</h1>";

		}elseif ( $autoriza == 'N' && $eante['autoriza']=='C' && $prepago){
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			// Debe liberar la Mercancia
			$this->reserva( $autoriza, $id);
			logusu('PFAC',"Se desautorizo el pedido Condicionado ".$id." MODIFICADO");
			echo "<h1>Pedido Desautorizado</h1>";

		}elseif ( $autoriza != $eante['autoriza'] && $prepago ){
			// Si esta activado reserva 
			$reservar = $this->datasis->traevalor('PFACRESERVA','Reserva la mercancia en un almacen temporal (S/N)');;
			if ( $reservar == 'S' ){
				$this->reserva( $autoriza, $id);
			}
			$this->db->where("id", $id);
			$data['hautoriza'] = date('Y-m-d h:i:s');
			$this->db->update('pfac', $data);
			if ($autoriza == 'C'){
				logusu('PFAC',"Pedido Condicionado  ".$id." MODIFICADO");
				echo "<h1>Pedido Condicionado</h1>";
			}else{
				logusu('PFAC',"Pedido Autorizado  ".$id." MODIFICADO");
			echo "<h1>Pedido Autorizado</h1>";
			}
		} else {
			echo "Sin Cambio";
		}
	}

	//******************************************************************
	// Devuelve el siguiente numero del contador
	function fprox_numero($mcontador){
		$this->caracas=$this->load->database('caracas',TRUE);
		$usr   = $this->session->userdata('usuario');
		$dbusr = $this->db->escape($usr);
		$this->caracas->query("INSERT INTO ${mcontador} VALUES(null, ${dbusr}, NOW())");
		$aa = $this->caracas->insert_id();
		return str_pad($aa, 8, '0', STR_PAD_LEFT);
	}

	//**************************************************************
	//Cambia los dias de credito al pedido
	function pfacvenc($id,$dias){
		$id   = intval($id);
		$dias = intval($dias);
		if($id==0){
			echo 'Error en el numero de pedido, intente de nuevo.';
			return;
		}
		if($dias==0){
			echo 'Debe colocar un numero de dias diferente de 0 y menor al limite';
			return;
		}
		$numero = $this->datasis->dameval('SELECT numero FROM pfac WHERE id='.$id);

		$this->db->query('UPDATE pfac SET vence=ADDDATE(fecha, INTERVAL '.$dias.' DAY) WHERE id='.$id);
		logusu('PFAC',"Dias de credito cambiado a ${dias} al pedido ".$numero);
		echo "Dias de credito cambiado a ${dias} dias";

	}
        
	//******************************************************************
	// Trae el primer campo del primer registro de la consulta
	function dameval($mpara,$data=array()){
		$this->caracas=$this->load->database('caracas',TRUE);
		$qq = $this->caracas->query($mpara,$data);
		$rr = $qq->row_array();
		$aa = each($rr);
		return $aa[1];
	}

	//******************************************************************
	// Leer de la web con multi sucursal
	function leewfac(){
		// Trae los nuevos
		$this->instalar();
		$hay = $this->datasis->dameval('SELECT COUNT(*) hay FROM wfac WHERE status="E"');
		if ( $hay <= 0 ){ 
			echo 'No hay pedidos nuevos!!!';
			return false;
		}

		$query = $this->db->query('SELECT * FROM wfac WHERE status IN ("C","E") AND (cod_cli <> "" OR cod_cli IS NOT NULL) ');
		foreach( $query->result() as  $row ) {
			$estampa   = date('Y-m-d H:i:s');
			$cod_cli   = $row->cod_cli;
			$dbcod_cli = $this->db->escape($cod_cli);
			$numa      = $row->numero;
			$dbnuma    = $this->db->escape($numa);
			if (empty($cod_cli)) continue;

			$cana     = $error = $c = $f = 0;
			$zona     = $this->datasis->dameval("SELECT zona FROM scli WHERE cliente=${dbcod_cli}");
			$deposito = $this->datasis->dameval('SELECT deposito FROM zona WHERE codigo="'.$zona.'"');
			$depuso   = $deposito;

			$ddata = $this->db->query("SELECT * FROM itwfac WHERE numa=${dbnuma}");
			if ( $ddata->num_rows() > 0) {
				foreach($ddata->result() as $itrow){
					$codigo   = $itrow->codigoa;
					$dbcodigo = $this->db->escape($codigo);
					$canati   = $itrow->cana;
					$esta = $this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo=${dbcodigo}");
					if ( $esta > 0 ){
						$clave = $this->datasis->dameval("SELECT clave FROM sinv WHERE codigo=${dbcodigo}");
						if ( substr($clave,0,2) == 'VX'){
							$minimo = intval(substr($clave,2,2));
							if ( $minimo == 0 ){
								//$row = 0;
								continue;
							}else{
								if (round($canati/$minimo,4)<>round($canati/$minimo,0)){
									$canati   = round($canati/$minimo,0)*$minimo;
								}
							}
						}
			
						$sede = $this->datasis->traevalor('SUCURSAL','Sucursal de la tienda');
						if($sede=='01') {
							$depuso = 'MERIDA';
						} else if($sede=='02') {
							$depuso = 'CARACAS';
						} else if($sede=='03') {
							$depuso = 'ORIENTE';
						}
			
							$data = array(
							'fecha'    => date('Ymd'),
							'cliente'  => $cod_cli,
							'deposito' => $depuso,
							'codigo'   => $codigo,
							'cantidad' => $canati, 
							'promotor' => $row->promotor,
							'usuario' => $row->usuario,
							'origen' => $row->origen,							
							'estampa'  => date('Y-m-d H:i:s')
						);
						$mSQL = $this->db->insert_string('impedido', $data);
						$ban  = $this->db->query($mSQL);
						if(!$ban){ memowrite($mSQL,'impedido'); $error++; }
						$cana++;
					}
					$f++;
				}
			}

			if($error>0){
				echo 'Hubo algunos errores se generaron centinelas.';
			}else{
				$numero = $this->gpfac( $cod_cli, date('Ymd'), $deposito );
				echo "Fueron cargadas ${cana} registro, ";
			}
			$this->db->query('UPDATE wfac SET status="P" WHERE numero='.$dbnuma);
		}
	}

	//******************************************************************
	// Leer del FTP
	function leeffac(){
		// Trae los nuevos
		$bdweb = trim($this->datasis->traevalor('DBPAGINA','Nombre de la bd de transferencia web'));
		if (empty($bdweb)){
			$bdweb = 'datasisweb';
		}

		if (!$this->db->table_exists('itffac')) {
			$mSQL="
				CREATE TABLE itffac (
					fecha   DATE NULL DEFAULT NULL,
					hora    VARCHAR(8)  NULL DEFAULT NULL,
					cliente VARCHAR(5)  NULL DEFAULT NULL,
					archivo VARCHAR(50) NULL DEFAULT NULL,
					status  VARCHAR(1)  NULL DEFAULT NULL,
					campo1  VARCHAR(50) NULL DEFAULT NULL,
					campo2  VARCHAR(50) NULL DEFAULT NULL,
					campo3  VARCHAR(50) NULL DEFAULT NULL,
					campo4  VARCHAR(50) NULL DEFAULT NULL,
					campo5  VARCHAR(50) NULL DEFAULT NULL,
					campo6  VARCHAR(50) NULL DEFAULT NULL,
					campo7  VARCHAR(50) NULL DEFAULT NULL,
					id      INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX archivo (archivo, cliente)
				)
				COMMENT='Detalle pedidos por ftp'
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC
				";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('ffac')) {
			$mSQL="
				CREATE TABLE ffac (
						numero     VARCHAR(50)   NOT NULL DEFAULT '',
						fecha      DATE              NULL DEFAULT '0000-00-00',
						vd         CHAR(5)           NULL DEFAULT NULL,
						cod_cli    CHAR(5)           NULL DEFAULT NULL,
						nombre     CHAR(40)          NULL DEFAULT NULL,
						totals     DECIMAL(18,2)     NULL DEFAULT NULL,
						iva        DECIMAL(18,2)     NULL DEFAULT NULL,
						totalg     DECIMAL(18,2)     NULL DEFAULT NULL,
						hora       VARCHAR(8)        NULL DEFAULT NULL,
						status     CHAR(1)       NOT NULL DEFAULT 'T',
						id         INT(11)       NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					UNIQUE INDEX numero (numero),
					INDEX cliente (cod_cli)
				)
				COMMENT='Pedidos por ftp'
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC
			";
			$this->db->query($mSQL);
		}

		$ultimo = $this->datasis->dameval('SELECT coalesce(max(id),0) ultimo FROM itffac');

		$mSQL = '
		INSERT IGNORE INTO itffac (fecha,hora,cliente,archivo, status, campo1,campo2,campo3,campo4,campo5,campo6,campo7,id)
		SELECT fecha,hora,cliente,archivo,status,campo1,campo2,campo3,campo4,campo5,campo6,campo7,id
		FROM '.$bdweb.'.itffac
		WHERE id > '.$ultimo;
		$this->db->query($mSQL);

		$mSQL = '
		INSERT IGNORE INTO ffac (numero,  fecha, cod_cli, totals, iva, totalg, status )
		SELECT archivo, fecha, cliente, 0 totals, 0 iva, 0 totalg, status FROM '.$bdweb.'.itffac
		GROUP BY cliente, archivo';
		$this->db->query($mSQL);

		$hay = $this->datasis->dameval('SELECT COUNT(*) hay FROM ffac WHERE status="E"');
		if ( $hay <= 0 ){ 
			echo 'No hay pedidos nuevos!!!';
			return true;
		}

		$query = $this->db->query('SELECT * FROM ffac WHERE status="E" AND (cod_cli <> "" OR cod_cli IS NOT NULL)');

		$this->caracas = $this->load->database('caracas',TRUE);
		foreach( $query->result() as  $row ) {
			$estampa   = date('Y-m-d H:i:s');
			$cod_cli   = $row->cod_cli;
			$dbcod_cli = $this->db->escape($cod_cli);
			$numa      = $row->numero;
			$dbnuma    = $this->db->escape($numa);
			if (empty($cod_cli)) continue;

			$cana = $error = $c=$f=0;

			$zona     = $this->datasis->dameval('SELECT zona FROM scli WHERE cliente='.$dbcod_cli);
			$deposito = $this->datasis->dameval('SELECT deposito FROM zona WHERE codigo="'.$zona.'"');
			$depuso   = $deposito;

			// Revisa si el cliente esta en ccs
			$qq = $this->caracas->query('SELECT count(*) FROM scli WHERE cliente='.$dbcod_cli);
			$rr = $qq->row_array();
			$aa = each($rr);
			if ( $aa[1] == 0){
				$data = $this->datasis->damereg('SELECT cliente,nombre,grupo,gr_desc,nit,formap,contacto,tipo,limite,credito,tolera,maxtole,dialimi,socio,dire11,dire12,ciudad1,dire21,dire22,ciudad2,telefono,telefon2,zona,estado,pais,email,emailnoti,vendedor,porvend,cobrador,porcobr,repre,cirepre,ciudad,separa,copias,regimen,comisio,porcomi,rifci,observa,fecha1,fecha2,tiva,cuenta,canticipo,nomfis,riffis,mensaje,modifi,alterno,sucursal,mmargen,url,pin,fb,twitter,mercalib,upago,tarifa,tarimonto,aniversario,registrado,longitud,latitud,fpago,sada,visita,diastole,aplicacion,area,municipio,auxiliar,sicm,fechag,login,clave,credivar,cpfac,registro,r_domicilio,r_fecha,r_numero,r_tomo,ultima,u_domicilio,u_fecha,u_numero,u_tomo,repre1,repre1_nlad,repre1_ci,repre1_rif,repre2,repre2_nlad,repre2_ci,repre2_rif,repre1_mail,repre1_tel,repre2_mail,repre2_tel,limdol,limited FROM scli WHERE cliente='.$dbcod_cli);
				$this->caracas->insert('scli',$data);
			}

			if (empty($deposito)) $deposito='MERIDA';
			$mSQL  = 'SELECT * FROM itffac WHERE cliente='.$dbcod_cli.' AND archivo='.$dbnuma;
			$ddata = $this->db->query($mSQL);

			$depuso   = 'MERIDA';

			if ( $ddata->num_rows() > 0) {
				foreach($ddata->result() as $itrow){
					$codigo   = $itrow->campo1;
					$dbcodigo = $this->db->escape($codigo);
					$canati   = $itrow->campo3;
					$esta     = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo);
					if ( $esta > 0 ){
						$clave = $this->datasis->dameval('SELECT clave FROM sinv WHERE codigo='.$dbcodigo);
						if ( substr($clave,0,2) == 'VX'){
							$minimo = intval(substr($clave,2,2));
							if ( $minimo == 0 ){
								continue;
							}else{
								if (round($canati/$minimo,4)<>round($canati/$minimo,0)){
									$canati   = round($canati/$minimo,0)*$minimo;
								}
							}
						}
						/*// Decide por cantidad
						$depuso = $deposito;
						if ( $deposito == 'CARACAS' ){
							//REVISA EXISTENCIA
							$qq = $this->caracas->query('SELECT existen FROM itsinv WHERE alma="0001" AND codigo='.$dbcodigo);
							$rr = $qq->row_array();
							$aa = each($rr);
							if ($aa[1] < $canati){
								$depuso = 'MERIDA';
							} else {
							}
						} else {
							//REVISA EXISTENCIA
							$qq = $this->db->query('SELECT existen FROM itsinv WHERE alma="0001" AND codigo='.$dbcodigo);
							$rr = $qq->row_array();
							$aa = each($rr);
							if ($aa[1] < $canati ){
								$depuso = 'CARACAS';
							}
						}*/

						$sede = $this->datasis->traevalor('SUCURSAL','Sucursal de la tienda');
							if($sede=='01') {
								$depuso = 'MERIDA';
							} else if($sede=='02') {
								$depuso = 'CARACAS';
							} else if($sede=='03') {
								$depuso = 'ORIENTE';
							}

						$data = array(
							'fecha'    => date('Ymd'),
							'cliente'  => $cod_cli,
							'deposito' => $depuso,
							'codigo'   => $codigo,
							'cantidad' => $canati, 
							'promotor' => 'FT',
							'estampa'  => date('Y-m-d H:i:s')
						);
						$mSQL = $this->db->insert_string('impedido', $data);
						$ban  = $this->db->query($mSQL);
						if(!$ban){ 
							memowrite($mSQL,'impedido'); $error++; 
						}
						$cana++;
					}
					$f++;
				}
			}

			if($error>0){
				echo 'Hubo algunos errores se generaron centinelas.';
			}else{
				$numero = $this->gpfac( $cod_cli, date('Ymd'), $deposito );
				echo "Fueron cargadas ${cana} registro, ";
			}
			$this->db->query('UPDATE ffac   SET status="P" WHERE cod_cli='.$dbcod_cli.' AND numero='.$dbnuma);
			$this->db->query('UPDATE itffac SET status="P" WHERE cliente='.$dbcod_cli.' AND archivo='.$dbnuma);
		}
	}



	//******************************************************************
	// Notificar por Correo
	function mailnoti($numero){
		$puede = $this->datasis->traevalor('PFACMAIL','Activa el envio de correos al cargar desde excel');
		if ( $puede != 'S' ) return;
		$dbnumero = $this->db->escape($numero);
		$pfac   = $this->datasis->damereg('SELECT a.*, b.email, b.zona FROM pfac a JOIN scli b ON a.cod_cli=b.cliente WHERE a.numero='.$dbnumero);
		$email  = $pfac['email'];
		if(empty($email)) return;

		$salida = $this->datasis->formato('PFACMAIL',$pfac['id']);
		if ($salida == '' ) return;
		$titulo = $this->datasis->traevalor('TITULO1');

		$zona = $this->datasis->damereg('SELECT * FROM zona WHERE codigo='.$this->db->escape($pfac['zona']));
		if (empty($zona)){
			$ret = $this->datasis->correo( $email, $titulo.' recepcion de pedido', $salida, $tipo='html' );	
		} else {
			$user  = trim($zona['correo']);
			$from  = 'Zona '.$zona['nombre'].' <'.$user.'>';
			$pass  = trim($zona['clave']);
			$ret   = $this->datasis->correoenv( $from, $user, $pass, $email, $titulo.' recepcion de pedido', $salida, $tipo='html' );	
		}
	}

	//******************************************************************
	// Instalar
	function instalar(){
		// Opciones que necesitan autorizacion
		$this->datasis->creaentmenus( 'PFACOTR', 'pfacausico', 'Autorizar sico.',        'Autorizar sicotropicos' );
		$this->datasis->creaentmenus( 'PFACOTR', 'pfacpiq',    'Quita Recolector',       'Elimina Recolector' );
		$this->datasis->creaentmenus( 'PFACOTR', 'pfacdescu',  'Asigna descuento lineal','Asigna descuento lineal' );
		$this->datasis->creaentmenus( 'PFACOTR', 'pfaccamcli', 'Cambio Cliente.',        'Cambio de cliente' );
		$this->datasis->creaentmenus( 'PFACOTR', 'pfacimpm',   'Desmarcar impresion.',   'Desmarcar impresion' );
		$this->datasis->creaentmenus( 'PFACOTR', 'enviasede',  'Envia a otra Sede',      'Envia a sede');
		$this->datasis->creaentmenus( 'PFACOTR', 'limpiaexcel','Limpia tabla Excel',     'Limpiaexcel' );
		$this->datasis->creaentmenus( 'PFACOTR', 'pfacvenc',   'Cambia dias de credito', 'Cambia los dias de credito' );


		$campos=$this->db->list_fields('pfac');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE pfac DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE pfac ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id) ');
			$this->db->simple_query('ALTER TABLE pfac ADD UNIQUE INDEX numero (numero)');
		}

		if(!in_array('fenvia',   $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN fenvia   DATE NULL DEFAULT '0000-00-00' COMMENT 'fecha en que el vendedor termino el pedido'");
		if(!in_array('faplica',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN faplica  DATE NULL DEFAULT '0000-00-00' COMMENT 'fecha en que se aplicaron los descuentos'");
		if(!in_array('reserva',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN reserva  CHAR(1) NOT NULL DEFAULT 'N'");
		if(!in_array('bultos',   $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN bultos   INT(10) NULL DEFAULT '0' ");
		if(!in_array('autoriza', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN autoriza CHAR(1) NOT NULL DEFAULT 'N'    COMMENT 'Autoriza facturar'");
		if(!in_array('producir', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN producir CHAR(1) NOT NULL DEFAULT 'N'    COMMENT 'Enviar a Produccion'");
		if(!in_array('ordprod',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN ordprod  VARCHAR(8) NOT NULL DEFAULT ''  COMMENT 'Nro de orden de Produccion'");
		if(!in_array('impresa',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN impresa  VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Si fue impresa'");
		if(!in_array('lat'    ,  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN lat      FLOAT NULL DEFAULT NULL AFTER impresa, ADD COLUMN lon FLOAT NULL DEFAULT NULL AFTER lat, ADD COLUMN acc FLOAT NULL DEFAULT NULL AFTER lon");
		if(!in_array('cprecio',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN cprecio  CHAR(1) NULL DEFAULT 'N'");

		if(!in_array('prepara',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN prepara  VARCHAR(1) NULL DEFAULT 'N' ");
		if(!in_array('imprepa',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN imprepa  VARCHAR(1) NULL DEFAULT 'N' ");
		if(!in_array('fprepa',   $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN fprepa   DATETIME   NULL COMMENT 'Hora de Preparacion' ");
		if(!in_array('fimpre',   $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN fimpre   DATETIME   NULL COMMENT 'Hora de impresion de hoja de picking' ");
		if(!in_array('impfis',   $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN impfis   VARCHAR(1) NULL DEFAULT 'N' COMMENT 'Si esta en fisico' AFTER fimpre");
		if(!in_array('unidades', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN unidades DECIMAL(10,2)  NULL DEFAULT '0' ");

		if(!in_array('piquero',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN piquero   VARCHAR(20)   NULL DEFAULT NULL COMMENT 'Usuario piquero' ");
		if(!in_array('piqini',   $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN piqini    DATETIME      NULL DEFAULT NULL COMMENT 'inicio de pique' ");		
		if(!in_array('piqfin',   $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN piqfin    DATETIME      NULL DEFAULT NULL COMMENT 'fin de pique' ");
		if(!in_array('descuento',$campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN descuento DECIMAL(10,2) NULL DEFAULT '0' ");
		if(!in_array('aprobado', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN aprobado  VARCHAR(1)    NULL DEFAULT 'N'  COMMENT 'Aprobado por supervisor'");
		if(!in_array('hautoriza',$campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN hautoriza DATETIME      NULL DEFAULT NULL COMMENT 'Hora de autorizacion' ");
		if(!in_array('promotor', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN promotor  VARCHAR(5)    NULL DEFAULT NULL COMMENT 'Promotor'");
		if(!in_array('snte',     $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN snte      VARCHAR(8)    NULL DEFAULT NULL COMMENT 'Nota de Entrega'");

		if(!in_array('prepago',  $campos)) {
			$this->db->query("ALTER TABLE pfac ADD COLUMN prepago   CHAR(1)       NULL DEFAULT 'N'  COMMENT 'Solo prepago'");
			$this->db->query('UPDATE pfac SET prepago="N" WHERE prepago<>"S"');
		}
		
		if(!in_array('nanticipo',  $campos)) $this->db->query('ALTER TABLE pfac ADD COLUMN nanticipo  VARCHAR(8) NULL DEFAULT NULL COMMENT "Nro de Anticipo"');
		if(!in_array('impedido',   $campos)) $this->db->query('ALTER TABLE pfac ADD COLUMN impedido   VARCHAR(8) NULL DEFAULT NULL COMMENT "Nro de pedido original"');
		if(!in_array('preparador', $campos)) $this->db->query('ALTER TABLE pfac ADD COLUMN preparador INT(11)    NULL DEFAULT NULL COMMENT "Preparador de Pedidos"');
		if(!in_array('errores',    $campos)) $this->db->query('ALTER TABLE pfac ADD COLUMN errores    INT(11)    NULL DEFAULT NULL COMMENT "Preparador de Pedidos"');
		if(!in_array('tomado',     $campos)) $this->db->query('ALTER TABLE pfac   ADD COLUMN tomado    VARCHAR(1) NULL DEFAULT "N" COLLATE "utf8_general_ci"');

		$itcampos=$this->db->list_fields('itpfac');
		if(!in_array('dxapli',   $itcampos)) $this->db->query('ALTER TABLE itpfac ADD COLUMN dxapli    VARCHAR(20)   NULL DEFAULT "0"  COMMENT "descuento por aplicar"');
		if(!in_array('producido',$itcampos)) $this->db->query('ALTER TABLE itpfac ADD COLUMN producido DECIMAL(12,3) NULL DEFAULT "0"  COMMENT "Cantidad producida"');
		if(!in_array('lote',     $itcampos)) $this->db->query('ALTER TABLE itpfac ADD COLUMN lote      VARCHAR(12)   NULL DEFAULT NULL COMMENT "Lote"');
		if(!in_array('bonifica', $itcampos)) $this->db->query('ALTER TABLE itpfac ADD COLUMN bonifica  DECIMAL(12,3) NULL DEFAULT "0"  COMMENT "Bonificacion por unidades"');
		if(!in_array('combo',    $itcampos)) $this->db->query('ALTER TABLE itpfac ADD COLUMN combo     VARCHAR(15)   NULL DEFAULT NULL COMMENT "Codigo del Combo"');
		if(!in_array('creal',    $itcampos)) $this->db->query('ALTER TABLE itpfac ADD COLUMN creal     DECIMAL(12,3) NULL DEFAULT NULL');

		$campos = $this->db->list_fields('sitems');
		if(!in_array('ultimo',  $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN ultimo DECIMAL(18,2) NULL DEFAULT NULL AFTER `costo`');
		if(!in_array('barra',   $campos)) $this->db->query('ALTER TABLE `sitems` ADD COLUMN barra VARCHAR(15) NULL DEFAULT NULL COMMENT \'Cod de barras por el que paso el producto en el POS\'');

		$campos = $this->db->list_fields('sfac');
		if(!in_array('sclisucu' ,$campos)){
			$this->db->query('ALTER TABLE sfac ADD COLUMN sclisucu INT(11) NULL DEFAULT NULL AFTER cod_cli');
			$this->db->query('ALTER TABLE smov ADD COLUMN sclisucu INT(11) NULL DEFAULT NULL AFTER nroriva');
		}

		if (!$this->db->table_exists('sclisucu')) {
			$mSQL='
			CREATE TABLE IF NOT EXISTS sclisucu (
				id        INT(11) NOT NULL AUTO_INCREMENT,
				cliente   CHAR(5) NULL DEFAULT NULL,
				nombre    VARCHAR(100) NULL DEFAULT NULL,
				direc     TEXT         NULL,
				telefono  VARCHAR(50)  NULL DEFAULT NULL,
				ciudad    VARCHAR(40)  NULL DEFAULT NULL,
				estado    INT(11)      NULL DEFAULT NULL,
				vendedor  VARCHAR(5)   NULL DEFAULT NULL,
				PRIMARY KEY (id),
				INDEX cliente (cliente)
			)
			COMMENT="Sucursal de clientes"';
			$this->db->simple_query($mSQL);
		}

		if (!$this->db->table_exists('view_pfac')) {
			$mSQL='
				CREATE ALGORITHM = UNDEFINED 
				SQL SECURITY INVOKER 
				VIEW view_pfac AS 
					SELECT sclirut.descrip AS ruta,scli.prioridad, pfac.numero, pfac.fecha,pfac.vence,pfac.vd,pfac.cod_cli,pfac.rifci,pfac.nombre,pfac.direc,pfac.dire1,pfac.referen,pfac.totals,pfac.iva,pfac.totalg,pfac.status,pfac.observa,pfac.observ1,pfac.cajero,pfac.peso,pfac.factura,pfac.snte,pfac.usuario,pfac.estampa,pfac.hora,pfac.transac,pfac.zona,pfac.ciudad,pfac.presup,pfac.anticipo,pfac.entregar,pfac.numant,pfac.ftoma,pfac.fenvia,pfac.faplica,pfac.reserva,pfac.id,pfac.bultos,pfac.autoriza,pfac.producir,pfac.ordprod,pfac.impresa,pfac.lat,pfac.lon,pfac.acc,pfac.cprecio,pfac.prepara,pfac.imprepa,pfac.fprepa,pfac.fimpre,pfac.impfis,pfac.preparador,pfac.errores,pfac.piquero,pfac.piqini,pfac.piqfin,pfac.descuento AS descuento,pfac.aprobado,pfac.tomado,pfac.hautoriza,pfac.promotor,pfac.unidades,pfac.prepago,pfac.nanticipo,pfac.impedido 
					FROM (((pfac 
					JOIN scli on(pfac.cod_cli = scli.cliente)) 
					LEFT JOIN sclitrut on(scli.cliente = sclitrut.cliente)) 
					LEFT JOIN sclirut on(sclitrut.ruta = sclirut.ruta))';
			$this->db->query($mSQL); //die($mSQL);
		}

		if(!in_array('renglones',$campos)){
			$this->db->query('ALTER TABLE sfac ADD COLUMN renglones INT NULL DEFAULT "0" AFTER totalcana');
			$sql = 'UPDATE  sfac AS a
				JOIN (
					SELECT numa, tipoa,COUNT(*) AS cana 
					FROM sitems 
					GROUP BY numa, tipoa) AS b ON a.numero=b.numa AND a.tipo_doc=b.tipoa
				SET a.renglones=b.cana WHERE a.renglones<=0';
			$this->db->query($sql);
		}

		// Para leer pedido por excell
		if(!$this->db->table_exists('impedido')){
			$mSQL='
				CREATE TABLE impedido (
					id        INT(11)   NOT NULL AUTO_INCREMENT,
					fecha     DATE          NULL DEFAULT NULL,
					cliente   VARCHAR(5)    NULL DEFAULT NULL,
					codigo    VARCHAR(15)   NULL DEFAULT NULL,
					cantidad  DECIMAL(13,2) NULL DEFAULT NULL,
					estampa   DATETIME      NULL DEFAULT NULL,
					pedido    VARCHAR(8)    NULL DEFAULT NULL,
					condicion VARCHAR(20)   NULL DEFAULT NULL,
					promotor  VARCHAR(5)    NULL DEFAULT NULL,
					numero    VARCHAR(8)    NULL DEFAULT NULL,
					PRIMARY KEY (id),
					INDEX fechacli (fecha, cliente, codigo)
				)
				COMMENT="Importacion de pedidos desde excel"
				ENGINE=MyISAM
			';
			$this->db->query($mSQL);
		}

		//log asignacion de lotes
		if(!$this->db->table_exists('logped')){
			$mSQL='
			CREATE TABLE logped (
					id      INT(11)       NOT NULL AUTO_INCREMENT,
					pedido  CHAR(8)       NOT NULL,
					codigoa CHAR(15)      NOT NULL,
					cana    DECIMAL(12,3) NOT NULL DEFAULT "0",
					monto   DECIMAL(19,2) NOT NULL DEFAULT "0",
					fecha   DATETIME      NOT NULL DEFAULT "0000-00-00 00:00:00",
				PRIMARY KEY (id),
				UNIQUE INDEX pedido (pedido, codigoa, cana)
			)
			ENGINE=MyISAM
			';
			$this->db->query($mSQL);
		}

		//log de ofertas pfacondi
		if(!$this->db->table_exists('pfaclog')){
			$mSQL = '
				CREATE TABLE pfaclog (
					 numero   VARCHAR(8)  NULL DEFAULT NULL,
					 idcondi  INT(11)     NULL DEFAULT NULL,
					 tipo     CHAR(1)     NULL DEFAULT NULL,
					 consulta TEXT        NULL DEFAULT NULL,
					 fecha    DATE        NULL DEFAULT curdate(),
					 id       INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX fecha (fecha) 
				)
				COMMENT="Log de descuentos pfacondi"
				ENGINE=MyISAM
			';
			$this->db->query($mSQL);
		}
		$this->db->query('DELETE FROM pfaclog WHERE fecha<curdate()');
		
		$itcampos=$this->db->list_fields('impedido');
		if(!in_array('condicion', $itcampos)) $this->db->query('ALTER TABLE impedido ADD COLUMN condicion VARCHAR(20) NULL DEFAULT NULL  COMMENT "Condicion de descuento"');
		if(!in_array('promotor',  $itcampos)) $this->db->query('ALTER TABLE impedido ADD COLUMN promotor  VARCHAR(5)  NULL DEFAULT NULL  COMMENT "Promotor"');
		if(!in_array('deposito',  $itcampos)) $this->db->query('ALTER TABLE impedido ADD COLUMN deposito  VARCHAR(20) NULL DEFAULT NULL  COMMENT "Deposito prefereido"');
		if(!in_array('unoxotro',  $itcampos)) $this->db->query('ALTER TABLE impedido ADD COLUMN unoxotro  VARCHAR(20) NULL DEFAULT NULL  COMMENT "Condicion de Uno por Otro"');
		if(!in_array('numero',    $itcampos)) $this->db->query('ALTER TABLE impedido ADD COLUMN numero    VARCHAR(8)  NULL DEFAULT NULL  COMMENT "Numero de pedido original"');

		if(!$this->db->table_exists('pfacondi')){
			$mSQL='
			CREATE TABLE pfacondi (
				nombre      VARCHAR(20)   DEFAULT NULL,
				desde       DATE          DEFAULT NULL,
				hasta       DATE          DEFAULT NULL,
				condicion   TEXT          DEFAULT NULL,
				descuento   DECIMAL(10,2) DEFAULT NULL,
				diascredito INT(11)       DEFAULT NULL,
				escala      INT(11)     NULL DEFAULT NULL COMMENT "Escala a partir de ...",
				tipo        VARCHAR(1)  NULL DEFAULT "P"  COMMENT "Primarios y Adicionales",
				id          INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			)
			COMMENT="Condiciones de Ventas en Pedido bajados"
			ENGINE=MyISAM
			';
			$this->db->query($mSQL);
			$campos=$this->db->list_fields('pfacondi');
			if(!in_array('escala', $campos)) $this->db->query("ALTER TABLE pfacondi ADD COLUMN escala INT(11)     NULL DEFAULT NULL COMMENT 'Escala a partir de'      AFTER diascredito");
			if(!in_array('tipo',   $campos)) $this->db->query("ALTER TABLE pfacondi ADD COLUMN tipo   VARCHAR(1)  NULL DEFAULT 'P'  COMMENT 'Primarios y Adicionales' AFTER escala");
			if(!in_array('codigo', $campos)) $this->db->query("ALTER TABLE pfacondi ADD COLUMN codigo VARCHAR(15) NULL DEFAULT NULL COMMENT 'Codigo de regalo' ");
		}

		// Internet
		if(!$this->db->table_exists('wfac')){
			$mSQL="
			CREATE TABLE wfac (
				numero      VARCHAR(8) NOT NULL DEFAULT '',
				fecha       DATE           NULL DEFAULT '0000-00-00',
				vence       DATE           NULL DEFAULT NULL,
				vd          VARCHAR(5)     NULL DEFAULT NULL,
				cod_cli     VARCHAR(5)     NULL DEFAULT NULL,
				rifci       VARCHAR(13)    NULL DEFAULT NULL,
				nombre      VARCHAR(40)    NULL DEFAULT NULL,
				direc       VARCHAR(40)    NULL DEFAULT NULL,
				dire1       VARCHAR(40)    NULL DEFAULT NULL,
				referen     VARCHAR(12)    NULL DEFAULT NULL,
				totals      DECIMAL(18,2)  NULL DEFAULT NULL,
				iva         DECIMAL(18,2)  NULL DEFAULT NULL,
				totalg      DECIMAL(18,2)  NULL DEFAULT NULL,
				status      VARCHAR(1) NOT NULL DEFAULT 'T',
				observa     VARCHAR(50)    NULL DEFAULT NULL,
				observ1     VARCHAR(50)    NULL DEFAULT NULL,
				cajero      VARCHAR(5)     NULL DEFAULT NULL,
				peso        DECIMAL(17,2)  NULL DEFAULT NULL,
				factura     VARCHAR(8)     NULL DEFAULT NULL,
				snte        VARCHAR(8)     NULL DEFAULT NULL,
				usuario     CHAR(12)       NULL DEFAULT NULL,
				estampa     DATE           NULL DEFAULT NULL,
				hora        VARCHAR(5)     NULL DEFAULT NULL,
				transac     VARCHAR(8)     NULL DEFAULT NULL,
				zona        VARCHAR(8)     NULL DEFAULT NULL,
				ciudad      VARCHAR(40)    NULL DEFAULT NULL,
				presup      VARCHAR(8)     NULL DEFAULT NULL,
				anticipo    DOUBLE(17,2)   NULL DEFAULT '0.00',
				entregar    DATE           NULL DEFAULT '0000-00-00',
				numant      VARCHAR(8)     NULL DEFAULT NULL,
				ftoma       DATE           NULL DEFAULT '0000-00-00',
				fenvia      DATE           NULL DEFAULT '0000-00-00' COMMENT 'fecha en que el vendedor termino el pedido',
				faplica     DATE           NULL DEFAULT '0000-00-00' COMMENT 'fecha en que se aplicaron los descuentos',
				reserva     CHAR(1)    NOT NULL DEFAULT 'N',
				id          INT(11)    NOT NULL AUTO_INCREMENT,
				bultos      INT(10)        NULL DEFAULT '1',
				autoriza    CHAR(1)    NOT NULL DEFAULT 'N',
				producir    CHAR(1)    NOT NULL DEFAULT 'N' COMMENT 'Enviar a Produccion',
				ordprod     VARCHAR(8) NOT NULL DEFAULT ''  COMMENT 'Nro de orden de Produccion',
				impresa     VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Si fue impresa',
				lat         FLOAT          NULL DEFAULT NULL,
				lon         FLOAT          NULL DEFAULT NULL,
				acc         FLOAT          NULL DEFAULT NULL,
				cprecio     CHAR(1)        NULL DEFAULT 'N',
				prepara     VARCHAR(1)     NULL DEFAULT 'N',
				imprepa     VARCHAR(1)     NULL DEFAULT 'N',
				fprepa      DATETIME       NULL DEFAULT NULL COMMENT 'Hora de Preparacion',
				fimpre      DATETIME       NULL DEFAULT NULL COMMENT 'Hora de impresion de hoja de picking',
				impfis      VARCHAR(1)     NULL DEFAULT 'N'  COMMENT 'Si esta en fisico',
				preparador  INT(11)        NULL DEFAULT NULL COMMENT 'Preparador de Pedidos',
				errores     INT(11)        NULL DEFAULT NULL COMMENT 'Preparador de Pedidos',
				piquero     VARCHAR(20)    NULL DEFAULT NULL COMMENT 'Usuario piquero',
				piqini      DATETIME       NULL DEFAULT NULL COMMENT 'inicio de pique',
				piqfin      DATETIME       NULL DEFAULT NULL COMMENT 'fin de pique',
				descuento   DECIMAL(10,2)  NULL DEFAULT '0.00',
				aprobado    VARCHAR(1)     NULL DEFAULT 'N' COMMENT 'Aprobado por supervisor',
				hautoriza   DATETIME       NULL DEFAULT NULL COMMENT 'Hora de autorizacion',
				promotor    VARCHAR(5)     NULL DEFAULT NULL COMMENT 'Promotor',
				unidades    DECIMAL(10,2)  NULL DEFAULT '0.00',
				origen      VARCHAR(5)     NULL DEFAULT NULL COMMENT 'Origen',
				PRIMARY KEY (id),
				UNIQUE INDEX numero (numero),
				INDEX factura (factura),
				INDEX cliente (cod_cli)
			)
			COMMENT='Pedidos por internet'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}

		// Internet
		if(!$this->db->table_exists('itwfac')){
			$mSQL = "
			CREATE TABLE itwfac (
				 tipoa      CHAR(1)              NULL DEFAULT NULL,
				 numa       VARCHAR(8)           NULL DEFAULT NULL,
				 codigoa    VARCHAR(15)          NULL DEFAULT NULL,
				 desca      VARCHAR(45)          NULL DEFAULT NULL,
				 cana       DECIMAL(12,3)        NULL DEFAULT NULL,
				 preca      DECIMAL(19,2)        NULL DEFAULT NULL,
				 tota       DECIMAL(19,2)        NULL DEFAULT NULL,
				 iva        DECIMAL(6,2)         NULL DEFAULT NULL,
				 fecha      DATE                 NULL DEFAULT NULL,
				 vendedor   VARCHAR(5)           NULL DEFAULT NULL,
				 costo      DECIMAL(19,2)        NULL DEFAULT NULL,
				 entregado  DECIMAL(13,2)    NOT NULL DEFAULT '0.00',
				 pos        INT(3)               NULL DEFAULT NULL,
				 pvp        DECIMAL(19,2)        NULL DEFAULT NULL,
				 comision   DECIMAL(5,2)         NULL DEFAULT NULL,
				 cajero     VARCHAR(5)           NULL DEFAULT NULL,
				 mostrado   DECIMAL(19,2)        NULL DEFAULT NULL,
				 usuario    VARCHAR(12)          NULL DEFAULT NULL,
				 estampa    DATE                 NULL DEFAULT NULL,
				 hora       VARCHAR(4)           NULL DEFAULT NULL,
				 transac    VARCHAR(8)           NULL DEFAULT NULL,
				 dxapli     VARCHAR(20)          NULL DEFAULT NULL    COMMENT 'descuento por aplicar',
				 producido  DECIMAL(12,3)    NOT NULL DEFAULT '0.00'  COMMENT 'Cantidad producida',
				 lote       VARCHAR(12)          NULL DEFAULT NULL    COMMENT 'Lote',
				 bonifica   DECIMAL(12,3)        NULL DEFAULT '0.000' COMMENT 'Bonificacion por unidades',
				 combo      VARCHAR(15)          NULL DEFAULT NULL    COMMENT 'Codigo del Combo',
				 id         INT(11) UNSIGNED NOT NULL DEFAULT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX numa (numa, codigoa),
				INDEX codigo (codigoa)
			)
			COMMENT='Detalle pedidos por internet'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}

		$consig = $this->db->list_fields('itpfac');
		if(!in_array('consig',$consig)){
			$mSQL = "ALTER TABLE `itpfac`  ADD COLUMN `consig` char(1) NULL";
			$this->db->query($mSQL);
		}

		$loteconsig = $this->db->list_fields('lotesinv');
		if(!in_array('consig',$loteconsig)){
			$mSQL = "ALTER TABLE `lotesinv`  ADD COLUMN `consig` char(1) DEFAULT 'S'";
			$this->db->query($mSQL);
		}

		$loteubica = $this->db->list_fields('lotesinv');
		if(!in_array('ubica',$loteubica)){
			$mSQL = "ALTER TABLE `lotesinv`  ADD COLUMN `ubica` INT(11) DEFAULT '0'";
			$this->db->query($mSQL);
		}
	}

	//******************************************************************
	// Envia pedido a otra sede
	function envsede(){
		$id   = $this->input->post('mid');
		$sucu = $this->input->post('sucu');
		$sucu = strtolower($sucu);

		$mSQL = "SELECT * FROM pfac 
		WHERE id=${id} AND autoriza='N' AND (factura IS NULL OR factura='')";
		$pfac = $this->datasis->damereg($mSQL);
		if (empty($pfac)){
			echo "Este pedido no puede ser enviado por estar facturado o autorizado";
			return true;
		}
		$numant   = $pfac['numero'];
		$mSQL     = "SELECT * FROM itpfac WHERE numa='".$numant."'";
		$itpfac   = $this->datasis->dameareg($mSQL);

		$mSQL = '
		SELECT b.deposito 
		FROM scli a 
		JOIN zona b ON a.zona=b.codigo
		WHERE a.cliente="'.$pfac['cod_cli'].'"'; 
		$deposito = $this->datasis->dameval($mSQL);

		// Crea los registros en la sucursal
		$conexion = $this->load->database($sucu,TRUE);

		// Concilia las estructuras
		$camposl = $this->db->list_fields('pfac');
		$camposr = $conexion->list_fields('pfac');
		foreach($camposl AS $itcampo){
			if(array_search($itcampo, $camposr)===FALSE)
				unset($pfac[$itcampo]);
		} 
		unset($pfac['id']);

		$camposl = $this->db->list_fields('itpfac');
		$camposr = $conexion->list_fields('itpfac');
		foreach($camposl AS $campos1){
			if(array_search($itcampo, $camposr)===FALSE){
				$i = 0;
				foreach($itpfac AS $itpf){
					unset($itpfac[$i][$itcampo]);
					unset($itpfac[$i]['id']);
					$i++;
				}
			}
		} 

		$numero  = $this->datasis->fprox_numero('npfac',  0,$sucu); 
		$transac = $this->datasis->fprox_numero('ntransa',0,$sucu);
		$pfac['numero']  = $numero;
		$pfac['transac'] = $transac;
		$conexion->insert('pfac',$pfac);

		foreach ($itpfac AS $it){
			$it['numa']    = $numero;
			$it['transac'] = $transac;
			$conexion->insert('itpfac',$it);
			//print_r($it);
		}
		// Elimina el local
		$this->db->query('DELETE FROM pfac   WHERE numero= "'.$numant.'"');
		$this->db->query('DELETE FROM itpfac WHERE numa  = "'.$numant.'"');
			
		//if($deposito=='CARACAS' || $deposito=='ORIENTE') {
		$sale = 'Pedido '.$numero.' Transferido a '.$sucu.', Cliente: '.$pfac['cod_cli'].', Vendedor: '.$pfac['vd'].', Monto: '.$pfac['totalg'].', Unidades: '.$pfac['unidades'];
		logusu('PFAC',$sale);
		echo $sale; //json_encode($data);
		
	}

	//******************************************************************
	function recsede() {
		Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		$resp    = json_decode($_POST['ped']); 
		$pfac    = $resp->pfac; 
		$itpfac  = $resp->itpfac; 
		$numero  = $this->datasis->fprox_numero('nwfac'); 
		$transac = $this->datasis->fprox_numero('ntransa');
		$data = array(
			'numero'  => $numero,
			'fecha'   => $pfac->fecha,
			'vence'   => $pfac->vence,
			'vd'      => $pfac->vd,
			'cod_cli' => $pfac->cod_cli,
			'rifci'   => $pfac->rifci,
			'nombre'  => $pfac->nombre,
			'direc'   => $pfac->direc,
			'dire1'   => $pfac->dire1,
			'referen' => $pfac->referen,
			'totals'  => $pfac->totals,
			'iva'     => $pfac->iva,
			'totalg'  => $pfac->totalg,
			'status'  => 'E',
			'observ1' => $pfac->obsev1,
			'usuario' => $pfac->usuario,
			'estampa' => $pfac->estampa,
			'hora'    => $pfac->hora,
			'transac' => $transac,
			'zona'    => $pfac->zona,
			'ciudad'  => $pfac->ciudad,
			'reserva' => $pfac->reserva,
			'autoriza'=> $pfac->autoriza,
			'producir'=> $pfac->producir,
			'impresa' => $pfac->impresa,
			'cprecio' => $pfac->cprecio,
			'prepara' => $pfac->prepara,
			'imprepa' => $pfac->imprepa,
			'aprobado'=> $pfac->aprobado,
			'promotor'=> $pfac->promotor,
			'unidades'=> $pfac->unidades
		);
		$this->db->insert("wfac",$data);
		if($this->db->affected_rows()>0){
			foreach ($itpfac as $item) {
				$data2 = array(
					'tipoa'    => $item->tipoa,
					'numa'     => $numero,
					'codigoa'  => $item->codigoa,
					'desca'    => $item->desca,
					'cana'     => $item->cana,
					'preca'    => $item->preca,
					'tota'     => $item->tota,
					'iva'      => $item->iva,
					'fecha'    => $item->fecha,
					'costo'    => $item->costo,
					'pvp'      => $item->pvp,
					'mostrado' => $item->mostrado,
					'usuario'  => $item->usuario,
					'estampa'  => $item->estampa,
					'hora'     => $item->hora,
					'transac'  => $item->transac,
					'dxapli'   => $item->dxapli,
					'producido'=> $item->producido,
					'lote'     => $item->lote,
					'bonifica' => $item->bonifica
				);
				$this->db->insert('itwfac',$data2);
			}
		}
		echo $this->db->affected_rows();
	}

	function prueba(){
		$resp=json_decode($_POST['ped']); $pfac=$resp->pfac;
		var_dump($pfac->fecha);
	}

	function elimpedsede() {
		$numero = $this->datasis->dameval("SELECT numero FROM pfac WHERE id='".$_POST['id']."'");
		$this->db->query("DELETE FROM pfac WHERE id='".$_POST['id']."'");
		$this->db->query("DELETE FROM itpfac WHERE numa='${numero}'");
	}

	//******************************************************************
	// Elimina pedidos subidos por excel
	function limpiaexcel(){
		$cliente   = $this->input->post('cliente');
		$dbcliente = $this->db->escape($cliente);
		if (empty($cliente)){
			echo 'El cliente no puede estar vacio';
			return;
		}

		$esta = $this->datasis->dameval('SELECT COUNT(*) FROM scli WHERE cliente='.$dbcliente);
		if ($esta == 0){
			echo 'No se econtro ningun cliente con ese codigo ('.$cliente.')';
			return;
		}

		$mSQL = '
		DELETE FROM impedido 
		WHERE id IN 
			(	SELECT a.id 
				FROM impedido a 
				LEFT JOIN itpfac   b ON a.codigo=b.codigoa AND a.pedido=b.numa
				WHERE a.fecha=CURDATE() AND b.numa IS NULL
			)
			AND fecha=CURDATE() AND cliente='.$dbcliente;

		$this->db->query($mSQL);
		if($this->db->affected_rows()>0)
			echo 'Pedido eliminado de Excel';
		else
			echo 'No se encontro ningun pedido de hoy para el cliente '.$cliente.' ';

	}

}

/*
Modulo de Requisiciones a obras del material
Los materiales deben ir a solicitud de presupuesto
donde se coloca los precios del proveedor y se hace la orden de pedido
********************************************
PARA ARREGLAR PEDIDOS CON PRECIOS MALOS
UPDATE itpfac  a 
JOIN sinv b ON a.codigoa = b.codigo
JOIN test.precios c ON a.codigoa = c.codigo
SET a.preca = c.precio1
WHERE a.numa >= 7086 AND a.numa <= 7135;

DROP TABLE IF EXISTS PRECIOSAR;
CREATE TABLE PRECIOSAR
SELECT numa, COUNT(*) AS renglones, SUM(cana) AS canasum, SUM(tota) totals, SUM(tota+ROUND(tota*iva/100,2))-SUM(tota) iva, SUM(tota+ROUND(tota*iva/100,2)) totalg FROM itpfac 
WHERE numa >= 7086 AND numa <= 7135
GROUP BY numa;

UPDATE pfac a 
JOIN PRECIOSAR b ON a.numero = b.numa  
SET a.totals=b.totals, a.iva=b.iva, a.totalg=b.totalg;

*/
