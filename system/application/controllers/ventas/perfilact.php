<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Perfilact extends Controller {
	var $mModulo = 'PERFILACT';
	var $titp    = 'Perfiles de activación de clientes';
	var $tits    = 'Perfiles de activación de clientes';
	var $url     = 'ventas/perfilact/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre('PERFILACT', $ventana=0, $this->titp);
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'14C','titulo'=>'Perfil de activaciones','mensaje'=>'Perfil de activaciones','panel'=>'REGISTROS','ejecutar'=>'/ventas/perfilact','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu(800, 600, substr($this->url,0,-1));
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){
		$grid  = $this->defgrid();
		$grid1 = $this->defgridit();
		$grid2 = $this->defgridcon();

		$param['grids'][] = $grid->deploy();
		$param['grids'][] = $grid1->deploy();
		$param['grids'][] = $grid2->deploy();

		//$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		$readyLayout = '
		$(window).trigger("resize");
		$(\'body\').layout({
			minSize: 30,
			north__size: 60,
			resizerClass: \'ui-state-default\',
			west__size: 212,
			west__onresize: function (pane, $Pane){jQuery("#west-grid").jqGrid(\'setGridWidth\',$Pane.innerWidth()-2);},
		});

		$(\'div.ui-layout-center\').layout({
			minSize: 30,
			resizerClass: "ui-state-default",
			center__paneSelector: ".centro-centro",
			south__paneSelector:  ".centro-sur",
			south__size: 260,
			center__onresize: function (pane, $Pane){
				var northsize = 0;
				var southsize = 0;
				var winHeight = window.innerHeight;

				if($(\'div.ui-layout-north\').length > 0){
					northsize = $(\'div.ui-layout-north\').innerHeight();
				}
				if($(\'div.ui-layout-south\').length > 0){
					southsize = $(\'div.ui-layout-south\').innerHeight();
				}

				jQuery("#newapi'.$param['grids'][0]['gridname'].'").jqGrid(\'setGridWidth\',$Pane.innerWidth()-10);
				jQuery("#newapi'.$param['grids'][0]['gridname'].'").jqGrid(\'setGridHeight\',$Pane.innerHeight()-100);

				var hhei = winHeight-$Pane.innerHeight()-southsize-northsize-125;
				jQuery("#newapi'.$param['grids'][1]['gridname'].'").jqGrid(\'setGridWidth\', ($Pane.innerWidth()/2)-10);
				jQuery("#newapi'.$param['grids'][1]['gridname'].'").jqGrid(\'setGridHeight\', hhei);

				jQuery("#newapi'.$param['grids'][2]['gridname'].'").jqGrid(\'setGridWidth\', ($Pane.innerWidth()/2)-6);
				jQuery("#newapi'.$param['grids'][2]['gridname'].'").jqGrid(\'setGridHeight\', hhei);
			}
		});';


		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript($param['grids'][0]['gridname'],$param['grids'][1]['gridname'],$param['grids'][2]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'bgrcliente', 'img'=>'images/agrega4.png',  'alt' => 'Asociar grupo Cliente', 'label'=>'Gr.Cliente'));
		$grid->wbotonadd(array('id'=>'bvdcliente', 'img'=>'images/agrega4.png',  'alt' => 'Asociar por Vendedor',  'label'=>'Vendedor'));
		$WestPanel  = $grid->deploywestp();

		//$CenterPanel = $grid->centerpanel( $id='radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$CenterPanel = '
			<div id="RightPane" class="ui-layout-center">
				<div class="centro-centro">
					<table id="newapi'.$param['grids'][0]['gridname'].'"></table>
					<div id="pnewapi'.$param['grids'][0]['gridname'].'"></div>
				</div>
				<div class="centro-sur" id="radicional" style="overflow:auto;">
					<table width="100%">
						<tr>
							<td>
								<table id="newapi'.$param['grids'][1]['gridname'].'"></table>
								<div id="pnewapi'.$param['grids'][1]['gridname'].'"></div>
							</td><td>
								<table id="newapi'.$param['grids'][2]['gridname'].'"></table>
								<div id="pnewapi'.$param['grids'][2]['gridname'].'"></div>
							</td>
						</tr>
					</table>
				</div>
			</div><!-- #RightPane -->';

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']  = $SouthPanel;
		$param['centerpanel'] = $CenterPanel;
		$param['listados']    = $this->datasis->listados('PERFILACT', 'JQ');
		$param['otros']       = $this->datasis->otros('PERFILACT', 'JQ');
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
	function bodyscript($grid0,$grid1,$grid2){
		$bodyscript = '<script type="text/javascript">';
		$ngrid0 = '#newapi'.$grid0;
		$ngrid1 = '#newapi'.$grid1;
		$ngrid2 = '#newapi'.$grid2;

		$bodyscript .= '
			var xestatus = "";
			var xurl     = "";
			var idpgrid  = 0;
			function perfilactsinvadd(){
				xestatus = "add"
				var id = $("'.$ngrid0.'").jqGrid("getGridParam","selrow");
				if(id){
					xurl = "'.site_url($this->url.'dataeditsinv/create').'/"+id;
					$.post(xurl, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
						$("#id_perfilact").val(id);
						idpgrid = id;
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un perfil</h1>");
				}
			};';

		$bodyscript .= $this->jqdatagrid->bsshow('perfilact', $ngrid0, $this->url);
		$bodyscript .= $this->jqdatagrid->bsdel( 'perfilact', $ngrid0, $this->url);
		$bodyscript .= $this->jqdatagrid->bsedit('perfilact', $ngrid0, $this->url);

		$bodyscript .= '
		function perfilactadd(){
			var id   = $("'.$ngrid0.'").jqGrid("getGridParam","selrow");
			var murl = "'.site_url($this->url.'dataedit/create').'";
			if (id)  murl = murl+"/"+id ;
			xestatus = "add";
			$.post( murl,
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
			function perfilactsinvdel(){
				xestatus = "del";
				var id = $("'.$ngrid2.'").jqGrid("getGridParam","selrow");
				if(id){
					if(confirm(" Seguro desea eliminar el registro?")){
						var ret = $("'.$ngrid2.'").getRowData(id);
						$.post("'.site_url($this->url.'dataeditsinv/do_delete').'/"+id, function(data){
							try{
								var json = JSON.parse(data);
								if (json.status == "A"){
									//apprise("Registro eliminado");
									$("'.$ngrid2.'").trigger("reloadGrid",[{current:true}]);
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
					$.prompt("<h1>Por favor Seleccione un registro</h1>");
				}
			};';

		$bodyscript .= '
			function perfilactsinvedit(){
				xestatus = "edit";
				var id = $("'.$ngrid2.'").jqGrid("getGridParam","selrow");
				if(id){
					xurl = "'.site_url($this->url.'dataeditsinv/modify').'/"+id;
					$.post(xurl, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un registro</h1>");
				}
			};';

		$bodyscript .= '
			function perfilactscliadd(){
				xestatus = "add";
				var id = $("'.$ngrid0.'").jqGrid("getGridParam","selrow");
				if(id){
					xurl = "'.site_url($this->url.'dataeditscli/create').'/"+id;
					$.post(xurl, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
						$("#id_perfilact").val(id);
						idpgrid = id;
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un perfil</h1>");
				}
			};';

		$bodyscript .= '
			function perfilactsclidel() {
				xestatus = "del";
				var id = $("'.$ngrid1.'").jqGrid("getGridParam","selrow");
				if(id){
					if(confirm(" Seguro desea eliminar el registro?")){
						var ret = $("'.$ngrid1.'").getRowData(id);
						$.post("'.site_url($this->url.'dataeditscli/do_delete').'/"+id, function(data){
							try{
								var json = JSON.parse(data);
								if(json.status == "A"){
									$("'.$ngrid1.'").trigger("reloadGrid",[{current:true}]);
								}else{
									apprise("Registro no se puede eliminado");
								}
							}catch(e){
								$("#fborra").html(data);
								$("#fborra").dialog("open");
							}
						});
					}
				}else{
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
			};';

		$bodyscript .= '
			function perfilactscliedit(){
				xestatus = "edit";
				var id = $("'.$ngrid1.'").jqGrid("getGridParam","selrow");
				if(id){
					xurl = "'.site_url($this->url.'dataeditscli/modify').'/"+id;
					$.post(xurl, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un cliente</h1>");
				}
			};';

		$bodyscript .= '
			$(function(){
				$("#dialog:ui-dialog").dialog("destroy");
				var mId = 0;
				var grid = $("'.$ngrid0.'");
				var s = grid.getGridParam(\'selarrrow\');
		';
		//$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$mSQL="SELECT a.grupo, CONCAT(a.gr_desc,' - ',COUNT(*)) AS descrip FROM grcl AS a JOIN scli AS b ON a.grupo=b.grupo GROUP BY a.grupo ORDER BY a.gr_desc";
		$ngrcl = $this->datasis->llenaopciones($mSQL, false, 'mgrcl');
		$ngrcl = str_replace('"',"'",$ngrcl);
		$bodyscript .= '
		$("#bgrcliente").click(function(){
			var id = $("'.$ngrid0.'").jqGrid("getGridParam","selrow");
			if(id){
				var mcome1 = "<h1>Agregar grupo de cliente al perfil</h1>"+
					"<div style=\'text-align:center\'><p style=\'margin-bottom: 0;font-weight: bold;\'>Seleccione el Grupo de cliente:</p>"+"'.$ngrcl.'</div><br>";
				var mprepanom ={
					state0: {
						html: mcome1,
						buttons: { Agregar: true, Cancelar: false },
						submit: function(e,v,m,f){
							mnuevo = f.mcodigo;
							if(v){
								$.prompt.goToState(\'state2\');
								$.post("'.site_url($this->url.'addgrcl').'/"+id, { grcl: f.mgrcl }, function(data){
									$.prompt.goToState(\'state1\');
									$("#newapi'.$grid1.'").trigger("reloadGrid",[{current:true}]);
								});
								return false;
							}
						}
					},
					state1: {
						html: "<h1>Resultado</h1><span id=\'in_prome2\'>Clientes Agregados</span>",
						focus: 1,
						buttons: { Aceptar:true },
						submit: function(e,v,m,f){

						}
					}
				};
				$.prompt(mprepanom);
			}else{
				$.prompt("<h1>Por favor Seleccione un Perfil</h1>");
			}
		});';

		$mSQL = 'SELECT a.vendedor, a.nombre FROM vend AS a ORDER BY a.nombre';
		$nvend = $this->datasis->llenaopciones($mSQL, false, 'mvend');
		$nvend = str_replace('"',"'",$nvend);
		$bodyscript .= '
		$("#bvdcliente").click(function(){
			var id = $("'.$ngrid0.'").jqGrid("getGridParam","selrow");
			if(id){
				var mcome1 = "<h1>Agregar clientes de un vendedor al perfil</h1>"+
					"<div style=\'text-align:center\'><p style=\'margin-bottom: 0;font-weight: bold;\'>Seleccione el Vendedor:</p>"+"'.$nvend.'</div><br>";
				var mprepanom ={
					state0: {
						html: mcome1,
						buttons: { Agregar: true, Cancelar: false },
						submit: function(e,v,m,f){
							mnuevo = f.mcodigo;
							if(v){
								$.prompt.goToState(\'state2\');
								$.post("'.site_url($this->url.'addvend').'/"+id, { vend: f.mvend },
									function(data){
										$.prompt.goToState(\'state1\');
										//$(\'#in_prome2\').text(data);
										$("#newapi'.$grid1.'").trigger("reloadGrid",[{current:true}]);
								});
								return false;
							}
						}
					},
					state1: {
						html: "<h1>Resultado</h1><span id=\'in_prome2\'>Clientes Agregados</span>",
						focus: 1,
						buttons: { Aceptar:true },
						submit: function(e,v,m,f){

						}
					}
				};
				$.prompt(mprepanom);
			}else{
				$.prompt("<h1>Por favor Seleccione un Perfil</h1>");
			}
		});';

		$bodyscript .='
		$("#fedita").dialog({
			autoOpen: false, height: 350, width: 600, modal: true,
			buttons: {
				"Guardar": function() {
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
					var murl = $("#df1").attr("action");
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						error: function (xhr, ajaxOptions, thrownError) {
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
						},
						success: function(r,s,x){
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									$("#fedita").dialog("option", "beforeClose", null);
									$("#fedita").dialog("close");
									$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
									$("#newapi'.$grid1.'").trigger("reloadGrid",[{current:true}]);
									$("#newapi'.$grid2.'").trigger("reloadGrid",[{current:true}]);
									idactual = json.pk.id;
									return true;
								}else{
									$.prompt(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					})
				},
				"Guardar y Seguir": function(){
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
					var murl = $("#df1").attr("action");
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						error: function (xhr, ajaxOptions, thrownError) {
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
						},
						success: function(r,s,x){
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									$.prompt("<h1>Registro Guardado con exito</h1>",{
										submit: function(e,v,m,f){
											setTimeout(function(){ $("#newapi'.$grid0.'").jqGrid(\'setSelection\',json.pk.id);}, 500);
										}}
									);
									$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
									$("#newapi'.$grid1.'").trigger("reloadGrid",[{current:true}]);
									$("#newapi'.$grid2.'").trigger("reloadGrid",[{current:true}]);
									idactual = json.pk.id;

									if(xestatus == "add"){
										$.post(xurl,function(ddata){
											$("#fedita").html(ddata);
											$("#id_perfilact").val(idpgrid);
										});
									}else{
										var _fnclose = $("#fedita").dialog("option", "beforeClose");
										$("#fedita").dialog("option", "beforeClose", null);
										$("#fedita").dialog("close");
										$("#fedita").dialog("option", "beforeClose", _fnclose);
									};
									return true;
								}else{
									$.prompt(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					});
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
			},
			beforeClose: function(event, ui){
				return confirm("Seguro desea cerrar?");
			},
			open: function(event,ui){
				$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
			}
		});';

		//$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid0, '350', '600' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid0, '300', '400' );

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid($deployed = false){
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('#');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
		));


		$grid->addField('nombre');
		$grid->label('Grupo Vend.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'left'",
			'edittype'      => "'text'",
			'width'         => 120
		));


		$grid->addField('aplica');
		$grid->label('Aplicaci&oacute;n');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('nota');
		$grid->label('Nota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('activo');
		$grid->label('Activo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 140,
			'edittype'      => "'text'",
			'align'         => "'center'",
		));

		$grid->setAfterInsertRow('function(rid, aData, rowe){
			if(typeof aData.activo !== "undefined" && aData.activo !== null ){
				if(aData.activo=="S"){
					$(this).jqGrid( "setCell", rid, "activo","", {color:"#FFFFFF", background:"#166D05"});
				}else{
					$(this).jqGrid( "setCell", rid, "activo","", {color:"#FFFFFF", background:"#FF0000"});
				}
			}
		}');

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a];");

		$grid->setOndblClickRow('');
		$grid->setAdd(   $this->datasis->sidapuede('PERFILACT','INCLUIR%' ));
		$grid->setEdit(  $this->datasis->sidapuede('PERFILACT','MODIFICA%'));
		$grid->setDelete($this->datasis->sidapuede('PERFILACT','BORR_REG%'));
		$grid->setSearch(true);
		$grid->setExcel(true);
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: perfilactadd, editfunc: perfilactedit, delfunc: perfilactdel, viewfunc: perfilactshow');

		$grid->setUrlput(site_url($this->url.'setdata/'));
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	function defgridit($deployed = false){
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('#');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 20,
			'hidden'        => 'true',
			'editable'      => 'false',
			'search'        => 'false'
		));


		$grid->addField('id_perfilact');
		$grid->label('Perfil');
		$grid->params(array(
			'search'        => 'true',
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


		$grid->addField('cliente');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('rifci');
		$grid->label('RIF/C.I.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'"
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'right'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'"
		));

		$grid->showpager(true);
		$grid->setWidth('310');
		$grid->setTitle('Clientes asociados');
		$grid->setToolbar('false', '"top"');

		$grid->setAfterInsertRow('function(rid, aData, rowe){
			if(typeof aData.tipo !== "undefined" && aData.tipo !== null ){
				if(aData.tipo=="0"){
					$(this).jqGrid( "setCell", rid, "cliente","", {color:"#FFFFFF", background:"#C90623" });
				}
			}
		}');

		$grid->setOndblClickRow('');
		$grid->setAdd(   $this->datasis->sidapuede('PERFILACT','INCLUIR%' ));
		$grid->setEdit(  $this->datasis->sidapuede('PERFILACT','MODIFICA%'));
		$grid->setDelete($this->datasis->sidapuede('PERFILACT','BORR_REG%'));
		$grid->setView(false);
		$grid->setSearch(false);
		$grid->setRowNum(20);
		$grid->setBarOptions('addfunc: perfilactscliadd, editfunc: perfilactscliedit, delfunc: perfilactsclidel, viewfunc: function (){}');

		//$grid->setShrinkToFit('false');
		$grid->setfilterToolbar(true);
		$grid->setUrlput(site_url($this->url.'setdatait/'));
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	function defgridcon($deployed = false){
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('#');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'hidden'        => 'true',
			'width'         => 20,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('id_perfilact');
		$grid->label('Perfil');
		$grid->params(array(
			'search'        => 'true',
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

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'"
		));


		$grid->addField('activaciones');
		$grid->label('Act.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('cantidad');
		$grid->label('Cant.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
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
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->showpager(true);
		$grid->setWidth('310');
		//$grid->setHeight('290');
		$grid->setTitle('Productos aociados');
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		//$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		//$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		//$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setAfterInsertRow('function(rid, aData, rowe){
			if(typeof aData.tipo !== "undefined" && aData.tipo !== null ){
				if(aData.tipo=="S"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#5A7600","font-weight":"bold"});
				}else if(aData.tipo=="D"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000096","font-weight":"bold"});
				}else if(aData.tipo=="L"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#B00000","font-weight":"bold"});
				}else if(aData.tipo=="G"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#505050","font-weight":"bold"});
				}else if(aData.tipo=="T"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#E4E4E4","font-weight":"bold"});
				}
			}
		}');

		$grid->setOndblClickRow('');
		$grid->setAdd(    $this->datasis->sidapuede('PERFILACT','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PERFILACT','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PERFILACT','BORR_REG%'));
		$grid->setView(false);
		$grid->setSearch( false);
		$grid->setRowNum(20);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: perfilactsinvadd, editfunc: perfilactsinvedit, delfunc: perfilactsinvdel, viewfunc: function (){}');

		$grid->setUrlput(site_url($this->url.'setdatacon/'));
		$grid->setUrlget(site_url($this->url.'getdatacon/'));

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
		$grid = $this->jqdatagrid;

		$field= array('grvd.nombre','perfilact.aplica','perfilact.nota','perfilact.activo','perfilact.usuario','perfilact.estampa','perfilact.id','perfilact.id_grvd');
		$join = array(array('table'=>'grvd','join'=>'grvd.id=perfilact.id_grvd','fields'=>array('nombre')));

		$mWHERE   = $grid->geneSqlWhere('perfilact', $join);

		$response = $grid->getData('perfilact', $join, $field, true, $mWHERE);
		$rs = $grid->jsonresult($response);
		echo $rs;
	}

	function getdatacon($id=0){
		if($id===0) $id = $this->datasis->dameval('SELECT MAX(id) AS id FROM perfilact');
		if(empty($id)) return '';
		$grid = $this->jqdatagrid;

		$mWHERE   = $grid->geneTopWhere('perfilactsinv');
		$mWHERE[] = array('=', 'id_perfilact', $id, '');

		$response = $grid->getData('perfilactsinv', array(array()), array(), false, $mWHERE);
		$rs = $grid->jsonresult($response);
		echo $rs;
	}

	function getdatait($id=0){
		if($id===0) $id = $this->datasis->dameval('SELECT MAX(id) AS id FROM perfilact');
		if(empty($id)) return '';
		$grid = $this->jqdatagrid;

		$field= array('perfilactscli.cliente','scli.nombre','scli.rifci','scli.tipo');
		$join = array(array('table'=>'scli','join'=>'scli.cliente=perfilactscli.cliente','fields'=>array('nombre')));

		$mWHERE   = $grid->geneSqlWhere('perfilactscli', $join);
		$mWHERE[] = array('=', 'perfilactscli.id_perfilact', $id, '');

		$response = $grid->getData('perfilactscli', $join, $field, true, $mWHERE);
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
		$mcodp  = 'id_perfilact';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){

		}elseif($oper == 'edit'){
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM perfilact WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM perfilact WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE perfilact SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("perfilact", $data);
				logusu('PERFILACT',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('perfilact', $data);
				logusu('PERFILACT',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}
		}elseif($oper == 'del'){

		}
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

		$edit = new DataEdit('', 'perfilact');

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

		$edit->activo = new checkboxField('Activo', 'activo', 'S','N');
		$edit->activo->insertValue='S';
		$edit->activo->rule='enum[S,N]';

		$edit->id_grvd = new dropdownField('Grupo de vendedores', 'id_grvd');
		$edit->id_grvd->option('','Seleccionar');
		$edit->id_grvd->options('SELECT id, nombre FROM grvd ORDER BY nombre');
		$edit->id_grvd->style='width:180px';
		$edit->id_grvd->rule ='required';

		$edit->aplica = new dropdownField('Aplicaci&oacute;n', 'aplica');
		$edit->aplica->style='width:110px';
		$edit->aplica->option('','Seleccionar');
		$edit->aplica->option('S','Semanal');
		$edit->aplica->option('Q','Quincenal');
		//$edit->aplica->option('B','Bisemanal');
		$edit->aplica->option('M','Mensual');
		//$edit->aplica->option('O','Otro');
		$edit->aplica->rule='required|enum[S,Q,M,O,B]';

		$edit->nota = new textareaField('Nota','nota');
		$edit->nota->rule = '';
		$edit->nota->cols = 70;
		$edit->nota->rows = 4;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa = new autoUpdateField('estampa' ,date('Y-m-d H:m:s'), date('Ymd H:m:s'));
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

	function dataeditsinv(){
		$this->rapyd->load('dataedit');
		$script= '$(function(){
			$(".inputonlynum").numeric();
			$("#tipo").change(function (){
				$("#codigo").val("");
				$("#descrip_val").text("");
				$("#descrip").val("");
				$("#codigo").focus();
			});

			$("#codigo").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url($this->url.'ajaxsinv').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term, "tipo":$("#tipo").val()},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#codigo").val("");

									$("#descrip_val").text("");
									$("#descrip").val("");
								}else{
									if(data.length==1){
										$("#codigo").data("ui-autocomplete")._trigger("select", "autocompleteselect", {item : data[0]});
										$("#codigo").autocomplete("close");
									}else{
										$.each(data, function(i, val){
											sugiere.push(val);
										});
									}
								}
								add(sugiere);
							},
					});
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#codigo").attr("readonly", "readonly");
					$("#codigo").val(ui.item.value);

					$("#descrip_val").text(ui.item.descrip);
					$("#descrip").val(ui.item.descrip);

					$("#activaciones").focus();
					setTimeout(function(){ $("#codigo").removeAttr("readonly"); }, 1500);
				}
			});

			$("#atipo").change(function (){
				var val = $("#atipo").val();
				$("#tr_activaciones").hide();
				$("#tr_cantidad").hide();
				$("#tr_peso").hide();
				if(val=="A"){
					$("#tr_activaciones").show();
				}else if(val=="C"){
					$("#tr_cantidad").show();
				}else if(val=="P"){
					$("#tr_peso").show();
				}
			});

			$("#atipo").change();
		});';

		$edit = new DataEdit('', 'perfilactsinv');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		//$edit->post_process('insert','_post_insertsinv');
		//$edit->post_process('update','_post_updatesinv');
		//$edit->post_process('delete','_post_deletesinv');
		$edit->pre_process( 'insert', '_pre_inserupsinv');
		$edit->pre_process( 'update', '_pre_inserupsinv');
		//$edit->pre_process( 'delete', '_pre_deletesinv');

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->style='width:110px';
		$edit->tipo->option('','Seleccionar');
		$edit->tipo->option('D','Departamento');
		$edit->tipo->option('L','Linea');
		$edit->tipo->option('G','Grupo');
		$edit->tipo->option('S','Sku');
		$edit->tipo->rule='required|enum[D,L,G,S]';

		$edit->id_perfilact = new hiddenField('ID','id_perfilact');
		$edit->id_perfilact->in = 'tipo';
		$edit->id_perfilact->mode = 'autohide';

		$edit->codigo = new inputField('C&oacute;digo','codigo');
		$edit->codigo->rule='required|trim';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->descrip = new inputField('Descripci&oacute;n','descrip');
		$edit->descrip->maxlength =200;
		$edit->descrip->type='inputhidden';

		$edit->atipo = new dropdownField('Tipo de medida','atipo');
		$edit->atipo->style='width:110px';
		$edit->atipo->option('','Seleccionar');
		$edit->atipo->option('A','N. Activaciones');
		$edit->atipo->option('C','Cantidad');
		$edit->atipo->option('P','Peso');
		//$edit->atipo->option('T','Todos');
		$edit->atipo->rule='required|enum[A,C,P,T]';

		$edit->activaciones = new inputField('N&uacute;mero de Activaciones','activaciones');
		$edit->activaciones->rule='integer|mayorcero';
		$edit->activaciones->css_class='inputonlynum';
		$edit->activaciones->size =13;
		$edit->activaciones->maxlength =11;
		$edit->activaciones->append('N&uacute;mero de ventas en d&iacute;as diferentes');

		$edit->cantidad = new inputField('Cantidad de Ventas','cantidad');
		$edit->cantidad->rule='integer|mayorcero';
		$edit->cantidad->css_class='inputonlynum';
		$edit->cantidad->size =13;
		$edit->cantidad->maxlength =11;
		$edit->cantidad->append('Cantidad total de productos que se debe vender');

		$edit->peso = new inputField('Peso de Ventas','peso');
		$edit->peso->rule='integer|mayorcero';
		$edit->peso->css_class='inputonlynum';
		$edit->peso->size =13;
		$edit->peso->maxlength =11;
		$edit->peso->append('Peso total de productos que se debe vender');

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

	function _pre_inserupsinv($do){
		$tipo  = $do->get('tipo');
		$atipo = $do->get('atipo');
		$dbtipo= $this->db->escape($tipo);

		$descrip  = '';
		$codigo   = $do->get('codigo');
		$dbcodigo = $this->db->escape($codigo);
		if($tipo=='S'){
			$descrip = $this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo=${dbcodigo}");
		}elseif($tipo=='D'){
			$descrip = $this->datasis->dameval("SELECT descrip FROM dpto WHERE depto=${dbcodigo}");
		}elseif($tipo=='L'){
			$descrip = $this->datasis->dameval("SELECT descrip FROM line WHERE linea=${dbcodigo}");
		}elseif($tipo=='G'){
			$descrip = $this->datasis->dameval("SELECT nom_grup FROM grup WHERE grupo=${dbcodigo}");
		}
		$descrip = trim($descrip);
		if(!empty($descrip)){
			$do->set('descrip',$descrip);
		}else{
			$do->error_message_ar['pre_ins'] = $do->error_message_ar['pre_upd']="El codigo ${codigo} no parece tener relacion";
			return false;
		}

		if($atipo=='A'){
			$act = floatval($do->get('activaciones'));
			if($act<=0){
				$do->error_message_ar['pre_ins'] = $do->error_message_ar['pre_upd']="Debe colocar valor segun el tipo de activación a realizar (Activaciones)";
				return false;
			}
			$do->set('peso','0');
			$do->set('cantidad','0');
		}elseif($atipo=='C'){
			$act = floatval($do->get('cantidad'));
			if($act<=0){
				$do->error_message_ar['pre_ins'] = $do->error_message_ar['pre_upd']="Debe colocar valor segun el tipo de activación a realizar (Cantidad)";
				return false;
			}
			$do->set('activaciones','0');
			$do->set('peso','0');
		}elseif($atipo=='P'){
			$act = floatval($do->get('peso'));
			if($act<=0){
				$do->error_message_ar['pre_ins'] = $do->error_message_ar['pre_upd']="Debe colocar valor segun el tipo de activación a realizar (Peso)";
				return false;
			}
			$do->set('activaciones','0');
			$do->set('cantidad','0');
		}

		return true;
	}

	function dataeditscli(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function(){
			$("#cliente").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscascli').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#cliente").val("");
									$("#sclinombre_val").text("");
									$("#sclinombre").val("");
									$("#sclirifci_val").text("");
									$("#sclirifci").val("");
								}else{
									if(data.length==1){
										$("#cliente").data("ui-autocomplete")._trigger("select", "autocompleteselect", {item : data[0]});
										$("#cliente").autocomplete("close");
									}else{
										$.each(data, function(i, val){
											sugiere.push(val);
										});
									}
								}
								add(sugiere);
							},
					});
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#cliente").attr("readonly", "readonly");
					$("#cliente").val(ui.item.cod_cli);

					$("#sclinombre_val").text(ui.item.nombre);
					$("#sclinombre").val(ui.item.nombre);

					$("#sclirifci_val").text(ui.item.rifci);
					$("#sclirifci").val(ui.item.rifci);

					setTimeout(function(){ $("#cliente").removeAttr("readonly"); }, 1500);
				}
			});
		});';

		$do = new DataObject('perfilactscli');
		$do->pointer('scli' ,'scli.cliente=perfilactscli.cliente','scli.nombre AS sclinombre, scli.rifci AS sclirifci','left');

		$edit = new DataEdit('', $do);

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		//$edit->post_process('insert','_post_insertscli');
		//$edit->post_process('update','_post_updatescli');
		//$edit->post_process('delete','_post_deletescli');
		//$edit->pre_process( 'insert', '_pre_insertscli');
		//$edit->pre_process( 'update', '_pre_updatescli');
		//$edit->pre_process( 'delete', '_pre_deletescli');

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =7;
		$edit->cliente->maxlength =5;

		$edit->sclirifci = new inputField('Rif/CI', 'sclirifci');
		$edit->sclirifci->type='inputhidden';
		$edit->sclirifci->pointer=true;
		$edit->sclirifci->in='cliente';

		$edit->sclinombre = new inputField('Nombre', 'sclinombre');
		$edit->sclinombre->type='inputhidden';
		$edit->sclinombre->pointer=true;

		$edit->id_perfilact = new hiddenField('ID','id_perfilact');
		$edit->id_perfilact->in   = 'cliente';
		$edit->id_perfilact->mode = 'autohide';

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
		logusu($do->table,"Perfil de activacion de cliente ${primary} CREADO");
	}

	function _post_update($do){
		$activo  = $do->get('activo');
		$primary = implode(',',$do->pk);
		logusu($do->table,"Perfil de activacion de cliente ${primary} MODIFICADO, Activo: ${activo}");
	}

	function _post_delete($do){
		$activo  = $do->get('activo');
		$primary = implode(',',$do->pk);
		logusu($do->table,"Perfil de activacion de cliente ${primary} ELIMINADO, Activo: ${activo}");
	}

	function addgrcl($perfil=0){
		$perfil = intval($perfil);
		$grcl   = $this->input->post('grcl');
		if($perfil>0 && $grcl!==false){
			$dbgrcl = $this->db->escape($grcl);
			$mSQL = "INSERT IGNORE INTO perfilactscli (id_perfilact,cliente) SELECT ${perfil} AS p, cliente FROM scli WHERE grupo=${dbgrcl}";
			$ban  = $this->db->simple_query($mSQL);
		}
	}

	function addvend($perfil=0){
		$perfil = intval($perfil);
		$vend   = $this->input->post('vend');
		if($perfil>0 && $vend!==false){
			$dbvend= $this->db->escape($vend);
			$mSQL = "INSERT IGNORE INTO perfilactscli (id_perfilact,cliente)
			SELECT DISTINCT ${perfil} AS p, a.cliente
			FROM scli AS a
			LEFT JOIN sclitrut AS c ON a.cliente=c.cliente
			LEFT JOIN sclirut  AS d ON c.ruta=d.ruta
			WHERE ${dbvend} IN (a.vendedor, a.cobrador, COALESCE(d.vende,''))";
			$ban  = $this->db->simple_query($mSQL);
		}
	}

	function ajaxsinv(){
		$mid  = $this->input->post('q');
		$tipo = $this->input->post('tipo');

		$qmid = $this->db->escape($mid);
		$qdb  = $this->db->escape('%'.$mid.'%');

		$data = '[ ]';
		if($mid !== false){
			$retArray = $retorno = array();

			if($tipo=='D'){
				$mSQL = "SELECT depto AS cod, descrip FROM dpto WHERE tipo='I' AND descrip LIKE ${qdb} OR depto LIKE ${qdb}";
			}elseif($tipo=='L'){
				$mSQL = "SELECT linea AS cod, descrip FROM line WHERE descrip LIKE ${qdb} OR linea LIKE ${qdb}";
			}elseif($tipo=='G'){
				$mSQL = "SELECT grupo AS cod, nom_grup AS descrip FROM grup WHERE nom_grup LIKE ${qdb} OR grupo LIKE ${qdb}";
			}elseif($tipo=='S'){
				$mSQL = "SELECT codigo AS cod, descrip FROM sinv WHERE descrip LIKE ${qdb} OR codigo LIKE ${qdb}";
			}else{
				echo $data;
				return false;
			}

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = (preg_match('//u', $row['cod']))? $row['cod'] : utf8_encode($row['cod']);
					$retArray['descrip']  = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$retArray['label']    = '('.$retArray['value'].') '.$retArray['descrip'];
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	function instalar(){
		if(!$this->db->table_exists('perfilact')){
			$mSQL="CREATE TABLE `perfilact` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_grvd` INT(11) NOT NULL DEFAULT '0',
				`aplica` CHAR(1) NOT NULL DEFAULT '0' COMMENT 'SMQ',
				`nota` TEXT NOT NULL,
				`activo` CHAR(1) NOT NULL,
				`usuario` VARCHAR(15) NOT NULL,
				`estampa` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`)
			)
			COMMENT='Perfiles de activacion'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);

			$mSQL="CREATE TABLE IF NOT EXISTS `perfilactscli` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_perfilact` INT(11) NULL DEFAULT NULL,
				`cliente` VARCHAR(5) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `id_perfilact_cliente` (`id_perfilact`, `cliente`),
				INDEX `id_perfilact` (`id_perfilact`),
				INDEX `cliente` (`cliente`)
			)
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);

			$mSQL="CREATE TABLE IF NOT EXISTS `perfilactsinv` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_perfilact` INT(11) NOT NULL DEFAULT '0',
				`codigo` VARCHAR(15) NULL DEFAULT NULL,
				`descrip` VARCHAR(200) NULL DEFAULT NULL,
				`tipo` CHAR(1) NULL DEFAULT NULL COMMENT 'Departamento, Linea, Grupo, Sku',
				`atipo` CHAR(1) NULL DEFAULT NULL COMMENT 'Si se mide por Activaciones, Cantidad, Peso, Todos',
				`activaciones` INT(11) NULL DEFAULT '0' COMMENT 'Numero de activaciones (Ventas dias diferentes)',
				`cantidad` DECIMAL(10,3) NULL DEFAULT '0.000' COMMENT 'Cantidadde unidades que debe vender',
				`peso` DECIMAL(10,3) NULL DEFAULT '0.000' COMMENT 'Peso que debe vender',
				PRIMARY KEY (`id`),
				UNIQUE INDEX `id_perfilact_codigo_tipo` (`id_perfilact`, `codigo`, `tipo`),
				INDEX `codigo` (`codigo`),
				INDEX `id_perfilact` (`id_perfilact`)
			)
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('perfilactsinv');
		if(!in_array('estampa',$campos)){
			$mSQL = "ALTER TABLE `perfilactscli` ADD COLUMN `estampa` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP AFTER `cliente`";
			$this->db->simple_query($mSQL);
			$mSQL = "ALTER TABLE `perfilactsinv` ADD COLUMN `estampa` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP AFTER `peso`";
			$this->db->simple_query($mSQL);
		}
	}
}
