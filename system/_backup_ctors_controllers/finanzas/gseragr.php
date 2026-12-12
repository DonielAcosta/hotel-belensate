<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
include('common.php');
class Gseragr extends Controller {
	var $mModulo = 'GSERAGR';
	var $titp    = 'Gastos Agrupados';
	var $tits    = 'Gastos Agrupados';
	var $url     = 'finanzas/gseragr/';

	function Gseragr(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'GSERAGR', $ventana=0 );
		$this->mcred = '_CR';
		$this->idgser= 0;
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		$this->datasis->creaintramenu( $data = array('modulo'=>'52F','titulo'=>'Gastos Agrupados','mensaje'=>'Gastos Agrupados','panel'=>'GASTOS','ejecutar'=>'finanzas/gseragr','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>900,'alto'=>600));
		redirect($this->url.'jqdatag');
	}


	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprime','img'=>'assets/default/images/print.png','alt' => 'Reimprimir caja chica', 'label'=>'Imprimir caja chica'));
		//$grid->wbotonadd(array('id'=>'baprov' ,'img'=>'images/arrow_up.png', 'alt' => 'Aprobar o rechazar gasto para el pago' ,'label'=>'Aprobar/Rechazar' ));
		$grid->wbotonadd(array('id'=>'brepon' ,'img'=>'images/star.png'    , 'alt' => 'Generar Gasto' ,'label'=>'Generar Gasto' ));
		$WestPanel = $grid->deploywestp();

		$adic = array(
		array('id'=>'fedita',  'title'=>'Agregar/Editar factura de caja chica'),
		array('id'=>'frepon',  'title'=>'Reposici&oacute;n de caja chica'),
		array('id'=>'fborra',  'title'=>'Borar factura de caja chica')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('GSERAGR', 'JQ');
		$param['otros']       = $this->datasis->otros('GSERAGR', 'JQ');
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
	function bodyscript( $grid0 ){
		$ngrid = '#newapi'.$grid0;

		$bodyscript = '		<script type="text/javascript">';

		$bodyscript  .= "\n\t\t".'var xurl = "'.site_url($this->url.'dataedit').'";'."\n";
		$bodyscript  .= "\t\tvar xestatus = '';\n";


		$bodyscript .= '
		function gseragradd() {
			xestatus = "add";
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function gseragrdel() {
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var act  = $("'.$ngrid.'").jqGrid (\'getCell\', id, \'aceptado\');
				if(act!="S"){
					if(confirm(" Seguro desea eliminar el registro?")){
						var ret    = $("'.$ngrid.'").getRowData(id);
						mId = id;
						$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(r){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									$.prompt("Registro Eliminado");
									$("'.$ngrid.'").trigger("reloadGrid");
									return true;
								} else {
									$.prompt(json.mensaje);
								}
							}catch(e){
								$("#fborra").html(r);
								$("#fborra").dialog("open");
							}
						});
					}
				}else{
					$.prompt("<h1>No se puede modificar un registro que fue aceptado</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function gseragredit() {
			xestatus = "edit";
			var id     = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var act  = $("'.$ngrid.'").jqGrid (\'getCell\', id, \'aceptado\');
				var ret  = $("'.$ngrid.'").getRowData(id);
				if(act!="S"){
					mId = id;
					$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
					});
				}else{
					$.prompt("<h1>No se puede modificar un registro que fue aceptado</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function sumamonto(){
			var grid = $("'.$ngrid.'");
			var s;
			var total = 0;
			var rowcells = new Array();
			s = grid.getGridParam(\'selarrrow\');
			$("#ladicional").html("");
			if(s.length){
				for(var i=0;i<s.length;i++){
					var entirerow = grid.jqGrid(\'getRowData\',s[i]);
					total += Number(entirerow["importe"]);
				}
				total = Math.round(total*100)/100;
				$("#ladicional").html("<span style=\"font-size:20px;text-align:center;\" >Bs. "+nformat(total,2)+"</span>");
				$("#montoform").html("Monto: "+nformat(total,2));
				montotal = total;
			}
		};';


		//Wraper de javascript
		$bodyscript .= '
		$(function() {
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = $("'.$ngrid.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$bodyscript .= '
		$("#brepon").click( function(){
			var id     = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				$.post("'.site_url($this->url.'gseragrpros').'/'.'", function(data){
					$("#frepon").html(data);
				});
				$( "#frepon").dialog( "open" );
			} else {
				$.prompt("<h1>Por favor Seleccione al menos un Registro</h1>");
			}
		});';

		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
				'.$this->datasis->jwinopen(site_url('formatos/ver/GSERAGR').'/\'+id+\'/id\'').';
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';


		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 380, width: 680, modal: true,
			buttons: {
				"Guardar": function() {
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
									idactual = json.pk.id;
									return true;
								} else {$.prompt(json.mensaje); }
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
									idactual = json.pk.id;
									if ( xestatus == "add" ) {
										$.post(xurl+"/create/"+idactual,
										function(data){
											$("#fedita").html(data);
										});
									} else {
										$("#fedita").dialog( "close" );
									}
									return true;
								} else { $.prompt(json.mensaje); }
							} catch(e) { $("#fedita").html(r); }
						}
					})
				},
				"Cancelar": function() {
					$(this).dialog("close");
					$("#fedita").html("");
				}
			},
			close: function() {
				grid.trigger("reloadGrid");
				allFields.val( "" ).removeClass( "ui-state-error" );
				$("#fedita").html("");
			}
		});';

		$bodyscript .= '
		$("#frepon").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Guardar": function(){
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
								if(json.status == "A"){
									$.prompt("Pago procesado");
									$( "#frepon" ).dialog( "close" );
									grid.trigger("reloadGrid");
									'.$this->datasis->jwinopen(site_url('formatos/ver/GSER').'/\'+json.pk.id+\'/id\'').';
									return true;
								}else{
									$.prompt(json.mensaje);
								}
							}catch(e){
								$("#frepon").html(r);
							}
						}
					})
				},
				"Cancelar": function() {
					$(this).dialog("close");
					$("#frepon").html("");
				}
			},
			close: function() {
				allFields.val( "" ).removeClass( "ui-state-error" );
				$("#frepon").html("");
			}
		});';

		$bodyscript .= '
		$("#fborra").dialog({
			autoOpen: false, height: 300, width: 300, modal: true,
			buttons: {
				"Aceptar": function() {
					$( this ).dialog( "close" );
					grid.trigger("reloadGrid");
				}
			},
			close: function() { allFields.val( "" ).removeClass( "ui-state-error" );}
		});';

		$bodyscript .= '});'."\n";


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

/*
		$grid->addField('aceptado');
		$grid->label('Aprobado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 55,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.aceptado == "S"){
					tips = "Gasto Aceptado";
				}else if(aData.aceptado == "N"){
					tips = "Gasto Rechazado";
				}else{
					tips = "Gasto nuevo";
				}
				return \'title="\'+tips+\'"\';
			}'
		));


		$grid->addField('codbanc');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
*/

		$grid->addField('fechafac');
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


		$grid->addField('numfac');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('nfiscal');
		$grid->label('N.F&iacute;scal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('rif');
		$grid->label('Rif');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:13, maxlength: 13 }',
		));


		$grid->addField('proveedor');
		$grid->label('Proveedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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

		$grid->addField('tasa');
		$grid->label('Impuesto G.');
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

		$grid->addField('reducida');
		$grid->label('Impuesto R.');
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

		$grid->addField('sobretasa');
		$grid->label('Impuesto A.');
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

		$grid->addField('sucursal');
		$grid->label('Sucursal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));

		$grid->addField('departa');
		$grid->label('Departamento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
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
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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

		//$grid->setGrouping('ngasto');

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		//$grid->setGrouping('codbanc');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('GSERAGR','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('GSERAGR','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('GSERAGR','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('GSERAGR','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		$grid->setMultiSelect(true);
		//$grid->setonSelectRow('sumamonto');
		$grid->setOnSelectRow('
			sumamonto,
			afterInsertRow:
			function( rid, aData, rowe){
				if(aData.aceptado=="S"){
					$(this).jqGrid( "setCell", rid, "aceptado","", {color:"#FFFFFF", background:"#166D05" });
				}else if(aData.aceptado=="N"){
					$(this).jqGrid( "setCell", rid, "aceptado","", {color:"#FFFFFF", background:"#FF2C14" });
				}else{
					$(this).jqGrid( "setCell", rid, "aceptado","", {color:"#FFFFFF", background:"#FFE205" });
				}
			}
		');

		$grid->setBarOptions('addfunc: gseragradd, editfunc: gseragredit,delfunc: gseragrdel');
		$grid->setOndblClickRow('');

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
	//
	//
	function cierregseragr(){
		$this->rapyd->load('datafilter','datagrid');
		$this->rapyd->uri->keep_persistence();

		$uri  = anchor('finanzas/gser/gseragrpros/<#codbanc#>','<#codbanc#>');

		$grid = new DataGrid('');
		$select=array('MAX(fechafac) AS fdesde',
					  'MIN(fechafac) AS fhasta',
					  'SUM(tasa+sobretasa+reducida) AS totiva',
					  'SUM(montasa+monadic+monredu+tasa+sobretasa+reducida+exento) AS total',
					  'TRIM(codbanc) AS codbanc',
					  'COUNT(*) AS cana');
		$grid->db->select($select);
		$grid->db->from('gseragr');
		$grid->db->where('ngasto IS NULL');
		$grid->db->where('aceptado','S');
		//$grid->db->where('usuario',$this->session->userdata('usuario'));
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

		echo $grid->output;
	}

	//******************************************************************
	// Genera el gastos
	//
	function gseragrpros(){
		$mSQL='SELECT COUNT(*) AS cana, SUM(exento+montasa+monadic+monredu+tasa+sobretasa+reducida) AS monto FROM gseragr WHERE ngasto IS NULL  ';
		$r   =$this->datasis->damerow($mSQL);
		if($r['cana']==0){
			echo heading("Caja  no tiene gastos aprobados, debe primero aprobar algun gasto y luego si puede reponerla");
			return false;
		}

		$nombre = $codprv = '';

		$sql='SELECT TRIM(a.codbanc) AS codbanc,tbanco FROM banc AS a';
		$query = $this->db->query($sql);
		$comis=array();
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$ind='_'.$row->codbanc;
				$comis[$ind]['tbanco']=$row->tbanco;
			}
		}

		$json_comis=json_encode($comis);

		$this->rapyd->load('dataform','datagrid2');
/*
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
*/
		$script='var comis = '.$json_comis.';
		$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });

		$(document).ready(function() {
			desactivacampo("");
			$("#codprv").autocomplete({
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasprv').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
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
					$.post("'.site_url('ajax/ajaxsanncprov').'",{ clipro: ui.item.proveed},
						function(data){
							$("#anticipo").val(data);
							$("#anticipo_val").text(data);
					});
				}
			});

			desactivacampo($("#cargo").val());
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

		$pcchi=$this->datasis->damerow("SELECT proveed, nombre FROM sprv WHERE nombre LIKE '%CAJA%CHICA%' LIMIT 1");

		$form = new DataForm($this->url.'gseragrpros/process');
		$form->script($script);

		$form->codprv = new inputField('Proveedor', 'codprv');
		$form->codprv->rule='required';
		$form->codprv->size=8;

		$form->fecha = new dateOnlyField('Fecha','fecha');
		$form->fecha->size =12;
		$form->fecha->insertValue=date('Y-m-d');
		$form->fecha->maxlength =10;
		$form->fecha->rule = 'chfecha|required';
		$form->fecha->calendar = false;


		$form->nombre = new inputField('Nombre', 'nombre');
		$form->nombre->in = 'codprv';
		$form->nombre->type='inputhidden';

		$form->cargo = new dropdownField('Pagar con','cargo');
		$form->cargo->option($this->mcred,'CREDITO');
		$form->cargo->options("SELECT codbanc, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE activo='S' ORDER BY codbanc");
		$form->cargo->onchange='desactivacampo(this.value)';
		$form->cargo->rule='max_length[5]|required';

		$form->cheque = new inputField('Cheque Numero', 'cheque');
		$form->cheque->rule='condi_required|callback_chobligaban';
		$form->cheque->group='Aplica si repone desde un Banco';
		$form->cheque->size=12;

		$form->benefi = new inputField('Beneficiario', 'benefi');
		$form->benefi->insertValue=$nombre;
		$form->benefi->rule='condi_required|callback_chobligaban|strtoupper';
		$form->benefi->group=$form->cheque->group;

		$form->anticipo = new inputField('Anticipo', 'anticipo');
		$form->anticipo->rule        = 'numeric|positive';
		$form->anticipo->css_class   = 'inputnum';
		$form->anticipo->insertValue = '0.00';
		$form->anticipo->size        = 12;
		$form->anticipo->group       = $form->cheque->group;
		$form->anticipo->maxlength   = 13;

		$form->build_form();

		$grid = new DataGrid2("Lista de facturas aceptadas para pagar de la caja ",'gseragr');
		$select=array('exento + montasa + monadic + monredu + tasa + sobretasa + reducida AS totneto','descrip',
					  'tasa + sobretasa + reducida AS totiva','proveedor','fechafac','numfac','codbanc' );
		$grid->totalizar('totneto','totiva');

		$grid->db->select($select);
		$grid->db->where('ngasto IS NULL');
		$grid->db->where('usuario', $this->session->userdata('usuario'));

		$grid->order_by('fechafac','desc');
		$grid->per_page = 15;
		$grid->column('N&uacute;mero','numfac');
		$grid->column('Fecha' ,'<dbdate_to_human><#fechafac#></dbdate_to_human>','align=\'center\'');
		$grid->column('Proveedor','proveedor');
		$grid->column('Descripci&oacute;n','descrip');
		$grid->column('IVA'   ,'<nformat><#totiva#></nformat>'  ,'align=\'right\'');
		$grid->column('Monto' ,'<b><nformat><#totneto#></nformat></b>' ,'align=\'right\'');
		$grid->build();

		if( $form->on_success() ){
			$codprv   = $form->codprv->newValue;
			$cargo    = $form->cargo->newValue;
			$nombre   = $form->nombre->newValue;
			$benefi   = $form->benefi->newValue;
			$cheque   = $form->cheque->newValue;
			$anticipo = $form->anticipo->newValue;
			$fecha    = $form->fecha->newValue;

			$rt = $this->_gseragrpros($cargo,$codprv,$benefi,$cheque, $anticipo, $fecha);

			if($rt){
				$rt=array(
					'status' => 'A',
					'mensaje'=> 'Registro guardado',
					'pk'     => array('id'=>$this->idgser)
				);
				echo json_encode($rt);
			}else{
				$rt=array(
					'status' => 'B',
					'mensaje'=> 'No se pudo guardar',
					'pk'     => ''
				);
				echo json_encode($rt);
			}
		}else{
			echo $form->output.$grid->output;
		}

	}

	//******************************************************************
	// Guarda Gasto
	//
	function _gseragrpros( $cargo, $codprv, $benefi, $numeroch=null, $anticipo=0, $fecha=0 ){
		$dbcodprv = $this->db->escape($codprv);
		$nombre   = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$dbcodprv);
		if($fecha == 0 ) $fecha = date('Ymd');
		$numeroch = str_pad($numeroch, 12, '0', STR_PAD_LEFT);
		$sp_fecha = str_replace('-','',$fecha);
		$error    = 0;
		$cr       = $this->mcred; //Marca para el credito
		$estampa  = date('Y-m-d');
		$hora     = date('H:i:s');
		$anticipo = floatval($anticipo);
		if($cargo != $cr){
			$datacar  = common::_traebandata($cargo);
			if(!empty($datacar)){
				$tipo  = $datacar['tbanco'];
				$moneda= $datacar['moneda'];
			}else{
				return false;
			}
		}else{
			$tipo = $moneda = '';
		}

		$mSQL='
		SELECT codbanc,fechafac,numfac,nfiscal,rif,proveedor,codigo,descrip,
			   moneda,montasa,tasa,monredu,reducida,monadic,sobretasa,exento,importe,sucursal,departa,usuario,estampa,hora
		FROM gseragr WHERE ngasto IS NULL AND usuario = '.$this->db->escape($this->session->userdata('usuario'));

		$query = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			$transac = $this->datasis->fprox_numero('ntransa');
			$numero  = $this->datasis->fprox_numero('ngser');

			$montasa=$monredu=$monadic=$tasa=$reducida=$sobretasa=$exento=$totpre=$totiva=0;
			foreach($query->result() as $row){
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
				$data['estampa']    = $estampa;
				$data['hora']       = $hora;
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

				$sql = $this->db->insert_string('gitser', $data);
				$ban = $this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'gseragr'); $error++;}

				$montasa   += $row->montasa  ;
				$monredu   += $row->monredu  ;
				$monadic   += $row->monadic  ;
				$tasa      += $row->tasa     ;
				$reducida  += $row->reducida ;
				$sobretasa += $row->sobretasa;
				$exento    += $row->exento   ;
			}
			$totpre = $montasa+$monredu+$monadic+$exento;
			$totiva = $tasa+$reducida+$sobretasa;
			$totneto= $totpre+$totiva;

			$ccred = false;
			if($cargo==$cr){ //si el cargo va a credito
				$nombre  = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($codprv));
				$tipo1   = '';
				$credito = $totneto;
				$causado = $this->datasis->fprox_numero('ncausado');
				$control = $this->datasis->fprox_numero('nsprm');
				$ccred   = true;

				$data=array();
				$data['cod_prv']    = $codprv;
				$data['nombre']     = $nombre;
				$data['tipo_doc']   = 'FC';
				$data['numero']     = $numero;
				$data['fecha']      = $fecha;
				$data['monto']      = $totneto;
				$data['impuesto']   = $totiva ;
				$data['abonos']     = 0;
				$data['vence']      = $fecha;
				$data['observa1']   = 'GASTOS AGRUPADOS ';
				$data['reten']      = 0;
				$data['transac']    = $transac;
				$data['estampa']    = $estampa;
				$data['hora']       = $hora;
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
				$data['control']    = $control;

				$sql=$this->db->insert_string('sprm', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'gseragr'); $error++;}
				$idgas = $this->db->insert_id();
				$cargo   = '';
				$cheque  = '';
				$negreso = '';
				// Si tiene Anticipos lo aplica
				if ( $anticipo > 0) {
					$mSQL = '
						SELECT sum(monto-abonos) saldo
						FROM sprm
						WHERE cod_prv='.$dbcodprv.' AND monto > abonos
						AND tipo_doc IN ("AN","NC")';
					$antactual = $this->datasis->dameval($mSQL);
					if ( $anticipo > $antactual ) $anticipo = $antactual;
					if ( $anticipo > $totneto   ) $anticipo = $totneto;

					$mSQL = 'SELECT id, tipo_doc, numero, monto, abonos, monto-abonos saldo FROM sprm WHERE tipo_doc IN ("AN","NC") AND cod_prv='.$dbcodprv.' AND monto > abonos ORDER BY fecha';
					$query = $this->db->query($mSQL);
					$saldo = $anticipo;
					if($query->num_rows() > 0){
						foreach($query->result() as $row) {
							if ( $saldo <= 0 ) break;
							$itppro=array();
							if ( $row->saldo >= $saldo ){ //abona el saldo
								$this->db->query('UPDATE sprm SET abonos=abonos+'.$saldo.' WHERE id='.$row->id);
								$this->db->query('UPDATE sprm SET abonos=abonos+'.$saldo.' WHERE id='.$idgas);
								$itppro['abono'] = $saldo;
								$saldo = 0;
							} else {
								$this->db->query('UPDATE sprm SET abonos=monto WHERE id='.$row->id);
								$this->db->query('UPDATE sprm SET abonos=abonos+'.$row->saldo.' WHERE id='.$idgas);
								$itppro['abono'] = $row->saldo;
								$saldo           = $saldo - $row->saldo;
							}

							//Aplica en itppro
							$itppro['numppro']    = $row->numero;
							$itppro['tipoppro']   = $row->tipo_doc;
							$itppro['cod_prv']    = $codprv;
							$itppro['tipo_doc']   = 'FC';
							$itppro['numero']     = $numero;
							$itppro['fecha']      = $fecha;
							$itppro['monto']      = $totneto;

							$itppro['ppago']      = 0;
							$itppro['reten']      = 0;
							$itppro['cambio']     = 0;
							$itppro['mora']       = 0;
							$itppro['transac']    = $transac;
							$itppro['estampa']    = $estampa;
							$itppro['hora']       = $hora;
							$itppro['usuario']    = $this->session->userdata('usuario');
							$itppro['preten']     = 0;
							$itppro['creten']     = 0;
							$itppro['breten']     = 0;
							$itppro['reteiva']    = 0;
							$mSQL = $this->db->insert_string('itppro', $itppro);
							$ban=$this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'gseragr'); $error++;}
						}
					}
				}

			}else{
				$tipo1  = ($tipo=='CAJ')? 'D': 'C';
				$cheque = ($tipo=='CAJ')? $this->datasis->banprox($cargo): $numeroch ;
				$negreso= $this->datasis->fprox_numero('negreso');
				$credito= 0;
				$causado= '';
				$ccred  = false;

				//*************************************
				// envia el cheque/credito a caja chica
				$data=array();
				$data['codbanc']    = $cargo;
				$data['moneda']     = $moneda;
				$data['numcuent']   = $datacar['numcuent'];
				$data['banco']      = $datacar['banco'];
				$data['saldo']      = $datacar['saldo'];
				$data['tipo_op']    = ($tipo=='CAJ') ? 'ND': 'CH';
				$data['numero']     = $cheque;
				$data['fecha']      = $fecha;
				$data['clipro']     = 'P';
				$data['codcp']      = $codprv;
				$data['nombre']     = $nombre;
				$data['monto']      = $totneto;
				$data['concepto']   = 'GASTO AGRUPADO ';
				$data['benefi']     = $benefi;
				$data['posdata']    = '';
				$data['abanco']     = '';
				$data['liable']     = ($tipo=='CAJ') ? 'S': 'N';
				$data['transac']    = $transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = $estampa;
				$data['hora']       = $hora;
				$data['anulado']    = 'N';
				$data['susti']      = '';
				$data['negreso']    = $negreso;

				$sql=$this->db->insert_string('bmov', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'gseragr'); $error++;}
				$this->datasis->actusal($cargo, $sp_fecha, (-1)*$totneto);

			}

			$data = array();
			$data['fecha']      = $fecha;
			$data['numero']     = $numero;
			$data['serie']      = $numero;
			$data['proveed']    = $codprv;
			$data['nombre']     = $nombre;
			$data['vence']      = $fecha;
			$data['totpre']     = $totpre;
			$data['totiva']     = $totiva;
			$data['totbruto']   = $totneto;
			$data['reten']      = 0;
			$data['totneto']    = $totneto;//totneto=totbruto-reten
			$data['codb1']      = $cargo;
			$data['tipo1']      = 'D';
			$data['cheque1']    = $cheque;
			$data['tipo_doc']   = 'FC';
			$data['orden']      = '';
			$data['anticipo']   = 0;
			$data['benefi']     = $benefi;
			$data['mdolar']     = '';
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = $estampa;
			$data['hora']       = $hora;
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
			$data['reteica']    = 0;
			$data['retesimple'] = 0;
			$data['negreso']    = $negreso;
			$data['ncausado']   = $causado;
			$data['tipo_or']    = '';
			$data['monto1']     = ($ccred)? 0 : $totneto;
			$data['credito']    = ($ccred)? $totneto : 0;

			$sql=$this->db->insert_string('gser', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'gseragr'); $error++;}
			$idgser=$this->db->insert_id();

			$data = array('idgser' => $idgser);
			$dbfecha  = $this->db->escape($fecha);
			$dbnumero = $this->db->escape($numero);
			$dbcodprv = $this->db->escape($codprv);
			$where = "fecha=${dbfecha} AND proveed=${dbcodprv} AND  numero=${dbnumero}";
			$mSQL = $this->db->update_string('gitser', $data, $where);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'gseragr'); $error++; }

			$data = array('ngasto' => $numero);
			$where = 'ngasto IS NULL AND usuario = '.$this->db->escape($this->session->userdata('usuario'));
			$mSQL = $this->db->update_string('gseragr', $data, $where);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'gseragr'); $error++; }
			$this->idgser=$idgser;
		}
		logusu('gseragr',"Genero gasto agrupado ${numero}, transac: ${transac}");
		return ($error==0)? true : false;
	}


	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE   = $grid->geneTopWhere('gseragr');
		$mWHERE[] = array('','ngasto IS NULL','');
		$mWHERE[] = array('=','usuario',$this->session->userdata('usuario'),'');

		$response   = $grid->getData('gseragr', array(array()), array(), false, $mWHERE, 'codbanc' );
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
		$mcodp  = '??????';
		$check  = 0;
	}

	function gseragrajax(){
		$id   = $this->input->post('id');
		$dbid = $this->db->escape($id);
		$rt='0';
		if($id!==false){
			$mSQL="UPDATE gseragr SET aceptado=IF(aceptado='S','N','S') WHERE id=$dbid AND ngasto IS NULL";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){
				$rt='0';
			}else{
				$sta    = $this->datasis->dameval("SELECT aceptado FROM gseragr WHERE id=$dbid");
				$estado = ($sta=='S')?'ACEPTADO':'RECHAZADO';
				logusu('GSERAGR',"Factura cchi $id $estado");
				$rt='1';
			}
		}
		echo $rt;
	}

	function dataedit(){
		$this->rapyd->load('dataedit');
		$mgas=array(
			'tabla'   => 'mgas',
			'columnas'=> array('codigo' =>'Codigo','descrip'=>'Descripcion','tipo'=>'Tipo'),
			'filtro'  => array('descrip'=>'Descripcion'),
			'retornar'=> array('codigo' =>'codigo','descrip'=>'descrip'),
			'titulo'  => 'Buscar enlace administrativo');
		$bcodigo=$this->datasis->modbus($mgas);

		$consulrif=$this->datasis->traevalor('CONSULRIF');
		$url=site_url('ajax/ajaxsprv');

		$edit = new DataEdit('', 'gseragr');
		$edit->back_url = site_url('finanzas/gser/gseragr');
		$edit->on_save_redirect=false;

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert' ,'_pre_insert');
		$edit->pre_process('update' ,'_pre_update');
		$edit->pre_process('delete' ,'_pre_delete');

		$edit->codbanc = new hiddenField('','codbanc');

		$edit->fechafac = new dateField('Fecha','fechafac');
		$edit->fechafac->rule='max_length[10]|required';
		$edit->fechafac->size =12;
		$edit->fechafac->insertValue=date('Y-m-d');
		$edit->fechafac->maxlength =10;
		$edit->fechafac->calendar=false;

		$edit->numfac = new inputField('Factura','numfac');
		$edit->numfac->rule='max_length[20]|required';
		$edit->numfac->size =20;
		$edit->numfac->maxlength =20;
		$edit->numfac->autocomplete =false;

		$edit->nfiscal = new inputField('Control fiscal','nfiscal');
		$edit->nfiscal->rule='max_length[20]|required';
		$edit->nfiscal->size =18;
		$edit->nfiscal->maxlength =20;
		$edit->nfiscal->autocomplete =false;

		$edit->rif = new inputField('RIF del Proveedor','rif');
		$edit->rif->rule='max_length[13]|required';
		$edit->rif->size =13;
		$edit->rif->maxlength =13;
		$edit->rif->group='Datos del proveedor';

		$edit->proveedor = new inputField('Nombre','proveedor');
		$edit->proveedor->rule='max_length[200]|strtoupper';
		$edit->proveedor->size =52;
		$edit->proveedor->group='Datos del proveedor';
		$edit->proveedor->maxlength =200;

		$edit->codigo = new inputField('Concepto de Gasto','codigo');
		$edit->codigo->rule ='max_length[6]|required';
		$edit->codigo->size =6;
		$edit->codigo->maxlength =8;
		$edit->codigo->append($bcodigo);

		$edit->descrip = new inputField('Descripci&oacute;n','descrip');
		$edit->descrip->rule='max_length[50]|strtoupper';
		$edit->descrip->size =50;
		$edit->descrip->maxlength =50;

		$ffecha= $edit->get_from_dataobjetct('fechafac');
		$ivas  = $this->datasis->ivaplica(($ffecha==false)? null : $ffecha);
		$tasa      = $ivas['tasa'];
		$redutasa  = $ivas['redutasa'];
		$sobretasa = $ivas['sobretasa'];

		$arr=array(
			'exento'   =>'Monto <b>Exento</b>|Monto exento',
			'montasa'  =>'Base Tasa G. <span id="s_tasag">'.nformat($tasa).'</span>%|Base imponible',
			'tasa'     =>'IVA G. <span id="t_tasag">'.nformat($tasa).'</span>%|Monto del IVA',
			'monredu'  =>'Base Tasa R. <span id="s_tasar">'.nformat($redutasa).'</span>%|Base imponible',
			'reducida' =>'IVA R. <span id="t_tasar">'.nformat($redutasa).'</span>%|Monto del IVA',
			'monadic'  =>'Base Tasa A. <span id="s_tasaa">'.nformat($sobretasa).'</span>%|Base imponible',
			'sobretasa'=>'IVA A. <span id="t_tasaa">'.nformat($sobretasa).'</span>%|Monto del IVA',
			'importe'  =>'Importe total',
			'apagar'   =>'Total a Pagar'
		);

		foreach($arr as $obj=>$label){
			$pos = strrpos($label, '|');
			if($pos!==false){
				$piv=explode('|',$label);
				$label=$piv[0];
				$grupo=$piv[0];
			}else{
				$grupo='';
			}
			$edit->$obj = new inputField($label,$obj);
			$edit->$obj->rule='max_length[17]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->insertValue =0;
			$edit->$obj->size =12;
			$edit->$obj->maxlength =12;
			$edit->$obj->autocomplete=false;
		}
		$edit->$obj->readonly=true;

		$edit->tasa->rule      = 'condi_required|max_length[17]|callback_chtasa';
		$edit->reducida->rule  = 'condi_required|max_length[17]|callback_chreducida';
		$edit->sobretasa->rule = 'condi_required|max_length[17]|callback_chsobretasa';

		$edit->importe->rule       = 'max_length[17]|numeric|positive';
		$edit->importe->type       = 'inputhidden';
		$edit->importe->label      = '<b style="font-size:1.5em">Total Factura</b>';
		$edit->importe->showformat = 'decimal';

		$edit->sucursal = new dropdownField('Sucursal','sucursal');
		$edit->sucursal->options('SELECT codigo,sucursal FROM sucu ORDER BY sucursal');
		$edit->sucursal->rule ='max_length[2]|required';
		$edit->sucursal->style= "width:100px";

		$edit->departa = new dropdownField('Departamento','departa');
		$edit->departa->options("SELECT TRIM(depto) AS codigo, CONCAT_WS('-',depto,TRIM(descrip)) AS label FROM dpto WHERE tipo='G' ORDER BY depto");
		$edit->departa->rule ='max_length[2]';
		$edit->departa->style= "width:180px";

		//$vreduiva = $this->datasis->traevalor('REDUIVA');
		//if($vreduiva=='S'){
		//	$edit->pelectro = new checkboxField('Rebaja IVA', 'pelectro', 'S','N');
		//	$edit->pelectro->insertValue='N';
		//	$edit->pelectro->rule='enum[S,N]';
		//	$edit->pelectro->onchange='aplivatar(true);';
		//
		//	$edit->reduiva = new inputField('', 'reduiva');
		//	$edit->reduiva->type='inputhidden';
		//	$edit->reduiva->insertValue = '0';
		//	$edit->reduiva->showformat = 'integer';
		//
		//	$edit->rebamonto = new inputField('','rebamonto');
		//	$edit->rebamonto->type='inputhidden';
		//	$edit->rebamonto->insertValue = '0';
		//	$edit->rebamonto->showformat = 'decimal';
		//}
/*
		$edit->codigorete = new dropdownField('Retencion','codigorete');
		$edit->codigorete->option('','Seleccionar');
		$edit->codigorete->options('SELECT TRIM(codigo) AS codigo,TRIM(CONCAT_WS("-",tipo,codigo,activida)) AS activida FROM rete ORDER BY tipo,codigo');
		$edit->codigorete->rule   ='max_length[4]';
		$edit->codigorete->style  ='width: 250px';
		$edit->codigorete->onchange='post_codigoreteselec(this.value)';

		$edit->base = new inputField('Base','base');
		$edit->base->rule='max_length[10]|numeric|positive';
		$edit->base->css_class='inputnum';
		$edit->base->size =12;
		$edit->base->autocomplete=false;
		$edit->base->maxlength =10;
		$edit->base->onkeyup   ='importerete()';
		$edit->base->showformat ='decimal';

		$edit->porcen = new inputField('%','porcen');
		$edit->porcen->rule='max_length[5]|numeric|positive';
		$edit->porcen->css_class='inputnum';
		$edit->porcen->size =7;
		$edit->porcen->readonly  = true;
		$edit->porcen->maxlength =5;
		$edit->porcen->showformat ='decimal';
		$edit->porcen->type='inputhidden';

		$edit->reten = new inputField('Monto','reten');
		$edit->reten->rule='max_length[10]|numeric|positive';
		$edit->reten->css_class='inputnum';
		$edit->reten->size =12;
		$edit->reten->maxlength =8;
		$edit->reten->readonly  = true;
		$edit->reten->showformat ='decimal';

		$edit->apagar->rule       = 'max_length[17]|numeric|positive';
		$edit->apagar->type       = 'inputhidden';
		$edit->apagar->label      = '<b style="font-size:1.5em">Total a Pagar</b>';
		$edit->apagar->showformat = 'decimal';
*/

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa = new autoUpdateField('estampa' ,date('YmD'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:m:s'), date('H:m:s'));

		//$edit->buttons('modify', 'save', 'undo', 'delete', 'back');

		$script="
		var tasa_general= ${tasa};
		var tasa_reducid= ${redutasa};
		var tasa_adicion= ${sobretasa};

		function consulrif(){
			vrif=$('#rif').val();
			if(vrif.length==0){
				alert('Debe introducir primero un RIF');
			}else{
				vrif=vrif.toUpperCase();
				$('#rif').val(vrif);
				window.open('${consulrif}'+'?p_rif='+vrif,'CONSULRIF','height=350,width=410');
			}
		}

		function poneiva(tipo){
			if(tipo==1){
				ptasa = tasa_reducid/100;
				campo = 'reducida';
				monto = 'monredu';
			} else if (tipo==3){
				ptasa = tasa_adicion/100;
				campo = 'sobretasa';
				monto = 'monadic'
			} else {
				ptasa = tasa_general/100;
				campo = 'tasa';
				monto = 'montasa';
			}
			if($('#'+monto).val().length>0)  base=parseFloat($('#'+monto).val());   else  base  =0;
			$('#'+campo).val(roundNumber(base*ptasa,2));
			totaliza();
		}

		function totaliza(){
			if($('#montasa').val().length>0)   montasa  = parseFloat($('#montasa').val());   else  montasa  = 0;
			if($('#tasa').val().length>0)      tasa     = parseFloat($('#tasa').val());      else  tasa     = 0;
			if($('#monredu').val().length>0)   monredu  = parseFloat($('#monredu').val());   else  monredu  = 0;
			if($('#reducida').val().length>0)  reducida = parseFloat($('#reducida').val());  else  reducida = 0;
			if($('#monadic').val().length>0)   monadic  = parseFloat($('#monadic').val());   else  monadic  = 0;
			if($('#sobretasa').val().length>0) sobretasa= parseFloat($('#sobretasa').val()); else  sobretasa= 0;
			if($('#exento').val().length>0)    exento   = parseFloat($('#exento').val());    else  exento   = 0;
			//if($('#reten').val().length>0)     reten    = parseFloat($('#reten').val());     else  reten    = 0;

			total=roundNumber(montasa+tasa+monredu+reducida+monadic+sobretasa+exento,2);
			$('#importe').val(total);
			$('#importe_val').text(nformat(total,2));

			//tapagar = roundNumber(total - reten,2);
			//$('#apagar').val(tapagar);
			//$('#apagar_val').text(nformat(tapagar,2));

		}

		$(function(){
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

			$('#fechafac').datepicker({ dateFormat: 'dd/mm/yy' });
			$('#importe_val').css('font-size','1.5em');
			$('#importe_val').css('font-weight','bold');

			$('#apagar_val').css('font-size','1.5em');
			$('#apagar_val').css('font-weight','bold');

			$('.inputnum').numeric('.');
			$('#exento'   ).bind('keyup',function() { totaliza(); });
			$('#montasa'  ).bind('keyup',function() { poneiva(2); });
			$('#tasa'     ).bind('keyup',function() { totaliza(); });
			$('#monredu'  ).bind('keyup',function() { poneiva(1); });
			$('#reducida' ).bind('keyup',function() { totaliza(); });
			$('#monadic'  ).bind('keyup',function() { poneiva(3); });
			$('#sobretasa').bind('keyup',function() { totaliza(); });

			$('#rif').focusout(function(){
				rif=$('#rif').val().toUpperCase();
				$('#rif').val(rif);
				if(rif.length > 0){
					$.post('${url}', { rif: rif },function(data){
						$('#proveedor').val(data);
					});
				}else{
					alert('Debe introducir un rif');
				}
			});

			$('#fechafac').change(function (){
				var femi = $('#fechafac').val();
				$.ajax({
					url: '".site_url('ajax/getivas')."',
					dataType: 'json',
					type: 'POST',
					data: {'femision': femi},
					success: function(data){
						var atasa_general = tasa_general;
						var atasa_reducid = tasa_reducid;
						var atasa_adicion = tasa_adicion;

						tasa_general = data.tasa;
						tasa_reducid = data.redutasa;
						tasa_adicion = data.sobretasa;

						if(atasa_general!=tasa_general || atasa_reducid!=tasa_reducid || atasa_adicion!=tasa_adicion){
							$('#s_tasag').text(nformat(tasa_general,2));
							$('#s_tasar').text(nformat(tasa_reducid,2));
							$('#s_tasaa').text(nformat(tasa_adicion,2));
							$('#t_tasag').text(nformat(tasa_general,2));
							$('#t_tasar').text(nformat(tasa_reducid,2));
							$('#t_tasaa').text(nformat(tasa_adicion,2));

							poneiva(1);
							poneiva(2);
							poneiva(3);
							totaliza();
						}
					},
				});
			});

			totaliza();
		});";


		$edit->script($script,'create');
		$edit->script($script,'modify');
		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);

			echo json_encode($rt);
		} else {
			$conten['form']  =&  $edit;
			$data['content'] = $this->load->view('view_gserchi', $conten);
		}
	}

	function _pre_insert($do){
		$rif    = $do->get('rif');
		$dbrif  = $this->db->escape($rif);
		$nombre = $do->get('proveedor');
		$fecha  = date('Y-m-d');
		$csprv  = intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM sprv WHERE rif='.$dbrif));
		$csprv += intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM provoca WHERE rif='.$dbrif));
		if($csprv==0){
			$mSQL ='INSERT IGNORE INTO provoca (rif,nombre,fecha) VALUES ('.$dbrif.','.$this->db->escape($nombre).','.$this->db->escape($fecha).')';
			$this->db->simple_query($mSQL);
		}
		$total  = 0;
		$total += (float)$do->get('exento')   ;
		$total += (float)$do->get('montasa')  ;
		$total += (float)$do->get('tasa')     ;
		$total += (float)$do->get('monredu')  ;
		$total += (float)$do->get('reducida') ;
		$total += (float)$do->get('monadic')  ;
		$total += (float)$do->get('sobretasa');

		if($total>0){
			$do->set('importe',$total);
			return true;
		}else{
			$do->error_message_ar['pre_ins'] = $do->error_message_ar['pre_upd'] = 'No se puede guardar un gasto con monto cero';
			return false;
		}
	}

	function chobligaban($val){
		$ban=$this->input->post('cargo');
		if($ban==$this->mcred) return true;
		$tipo=common::_traetipo($ban);
		if($tipo!='CAJ'){
			if(empty($val)){
				$this->validation->set_message('chobligaban', 'El campo %s es obligatorio cuando el cargo es a un banco');
				return false;
			}

			$tipo_op  = 'CH';
			$dbcodban = $this->db->escape($ban);
			$dbtipo   = $this->db->escape($tipo_op);
			$pnumche  = str_replace('\'','',$val);
			$pnumche  = str_replace('"','',$pnumche);
			$pnumche  = str_replace('`','',$pnumche);
			$pnumche  = preg_quote($pnumche);
			$dbnumche = preg_replace('/^0+/', '',trim($pnumche));

			$mSQL = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op=${dbtipo} AND numero REGEXP '^0*${dbnumche} *$' AND codbanc=${dbcodban}";
			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);

			if($cana>0){
				$this->validation->set_message('chobligaban', 'Ya existe un pago registrado con el mismo cheque');
				return false;
			}

		}
		return true;
	}

	function _pre_update($do){
		$aceptado = $do->get('aceptado');
		if($aceptado!='S'){
			$rt=$this->_pre_insert($do);
			return $rt;
		}else{
			$do->error_message_ar['pre_upd'] = 'No se puede modificar un gasto aceptado';
			return false;
		}
	}

	function _pre_delete($do){
		$aceptado = $do->get('aceptado');
		if($aceptado=='S'){
			$do->error_message_ar['pre_del'] = 'No se puede eliminar un gasto aprobado';
			return false;
		}else{
			return true;
		}
	}

	function _post_insert($do){
		$primary  = implode(',',$do->pk);
		$numero   = $do->get('numero');

		$estampa  = $do->get('estampa');
		$usuario  = $do->get('usuario');
		$reten    = $do->get('reten');
		$fecha    = date('Y-m-d');
		$fechafac = $do->get('fechafac');

/*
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
			$data['vence']      = $fecha;
			$data['tipo_ref']   = $tipo;
			$data['num_ref']    = $numero;
			$data['observa1']   = 'RET/I.S.L.R. CAUSADA EN';
			$data['observa2']   = 'FACTURA # '.$numero.' DE FECHA '.$fechafac;
			$data['transac']    = '';  //$transac;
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
*/

		logusu($do->table,"Creo factura gasto agrupado numero ${numero} id $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		$numero  = $do->get('numero');
		logusu($do->table,"Modifico factura gasto agrupado numero ${numero} $primary ");
	}

	function _post_delete($do){
		$primary = implode(',',$do->pk);
		$numero  = $do->get('numfac');
		logusu($do->table,"Elimino factura gasto agrupado numero ${numero} $primary ");
	}

	function vista(){

	}

	function instalar(){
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
		$campos=$this->db->list_fields('gseragr');
		if(!in_array('codigorete', $campos)) $this->db->query("ALTER TABLE gseragr ADD COLUMN codigorete CHAR(4)       NULL DEFAULT NULL");
		if(!in_array('base',       $campos)) $this->db->query("ALTER TABLE gseragr ADD COLUMN base       DECIMAL(12,2) NULL DEFAULT NULL");
		if(!in_array('porcen',     $campos)) $this->db->query("ALTER TABLE gseragr ADD COLUMN porcen     DECIMAL(12,2) NULL DEFAULT NULL");
		if(!in_array('reten',      $campos)) $this->db->query("ALTER TABLE gseragr ADD COLUMN reten      DECIMAL(12,2) NULL DEFAULT NULL");
		if(!in_array('apagar',     $campos)) $this->db->query("ALTER TABLE gseragr ADD COLUMN apagar     DECIMAL(12,2) NULL DEFAULT NULL");
		if(!in_array('pelectro',   $campos)){
			$mSQL="ALTER TABLE `gseragr`
			ADD COLUMN `pelectro` CHAR(1) NULL DEFAULT 'N',
			ADD COLUMN `reduiva` DECIMAL(10,2) NULL DEFAULT '0' AFTER `pelectro`,
			ADD COLUMN `rebamonto` DECIMAL(17,2) NULL DEFAULT '0' AFTER `reduiva`";
			$this->db->query($mSQL);
		}
	}

}
