<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/

class Retiros extends Controller {
	var $mModulo = 'RETIROS';
	var $titp    = 'Orden de Retiros';
	var $tits    = 'Modulo RETIROS';
	var $url     = 'ventas/retiros/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'RETIROS', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'193','titulo'=>'Ordenes de Retiro','mensaje'=>'Ordenes de Retiro','panel'=>'DESPACHO','ejecutar'=>'ventas/retiros','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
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

		//Botones Panel Izq
		$grid->wbotonadd(array("id" => 'bpend',	"img"=>"images/RedoRed.png", "alt" => 'Pendiente' , 'label'=>'Pendiente'));
		$grid->wbotonadd(array("id" => 'brecibido',	"img"=>"images/checklist.png", "alt" => 'Reportar Recibido' , 'label'=>'Reportar Retirado'));
		$grid->wbotonadd(array("id" => "bentreg",	"img"=>"images/engrana.png", "alt" => "Formato PDF", "label"=>"Reportar Entregado"));
		$grid->wbotonadd(array("id" => "bimprimir", "img"=>"assets/default/images/print.png", "alt" => "Formato PDF", "label" =>"Imp. Orden"));
		$grid->wbotonadd(array('id' => 'bauto',		'img'=>'assets/default/images/Checkbox Full.png', 'alt' => 'Formato PDF',  'label'=>'Autorizacion chofer'));


		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('RETIROS', 'JQ');
		$param['otros']       = $this->datasis->otros('RETIROS', 'JQ');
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



		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;


		$bodyscript .= $this->jqdatagrid->bsshow('retiros', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'retiros', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'retiros', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('retiros', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '678', '930' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';


		$bodyscript .= '
		function retirosdel(){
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


//DEVOLVER PENDIENTE
$bodyscript .= '
$("#bpend").click(function(){
	var ids = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
	if(ids.length>0){
		var relim = 0;
		var pross = 0;
		$.prompt("<h1>Retiros Pendientes</h1><b>Desea marca este retiro como pendiente?</b>",{
				buttons: { "Aceptar": true},
				submit: function(e,v,m,f){
					for (var i = 0; i<ids.length;i++) {
						var id = ids[i];
						var ret    = $("#newapi'.$grid0.'").getRowData(id);
						$.post("'.site_url($this->url.'pendiente').'",{mid: id}, 
						function(data){
							pross++;
							if(pross>=ids.length){
								$("#newapi'.$grid0.'").trigger("reloadGrid");
								apprise("Pendientes "+pross+" registros");
							}
							setTimeout(() => {
								location.reload();
							}, 1000);
						}
					);
				}
			}
		});
	}else{
		$.prompt("<h1>Por favor seleccione un registro</h1>");
	}
});
';

//REPORTAR RECIBIDO
		$bodyscript .= '
		$("#brecibido").click(function(){
			var ids = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(ids.length>0){
				var relim = 0;
				var pross = 0;
				$.prompt("<h1>Reportar Recibidos</h1><b>Fecha retirado:</b> <br> <input type=\'date\' id=\'start\' name=\'start\'></input>",{
					buttons: { "Aceptar": true},
					submit: function(e,v,m,f){
						for (var i=0; i<ids.length; i++) {
							var id = ids[i];
							var ret  = $("#newapi'.$grid0.'").getRowData(id);
							$.post("'.site_url($this->url.'recibir').'",{mid: id, csfecha: f.start }, 
								function(data){
									pross++;
									if(pross>=ids.length){
										$("#newapi'.$grid0.'").trigger("reloadGrid");
										apprise("Fueron recibidos "+pross+" registros");
									}
									setTimeout(() => {
										location.reload();
									}, 1000);
								}
							);
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor seleccione un registro</h1>");
			}
		});
		';

//REPORTAR ENTREGADO
		$bodyscript .= '
		$("#bentreg").click(function(){
			var ids = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			console.log(ids[0]);
			if(ids.length>0){
				var relim = 0;
				var pross = 0;
					$.prompt("<h1>Reportar Entregados </h1><b>Fecha entregado:</b> <br> <input type=\'date\' id=\'teda\' name=\'teda\' required></input>",{
					buttons: { "Aceptar": true},
					submit: function(e,v,m,f){
						for (var i=0; i<ids.length; i++) {
							var id = ids[i];
							var ret = $("#newapi'.$grid0.'").getRowData(id);
							$.post("'.site_url($this->url.'entreg').'",{mid: id, enfecha: f.teda }, 
								function(data){
									pross++;
									if(pross>=ids.length){
										$("#newapi'.$grid0.'").trigger("reloadGrid");
										apprise("Fueron entregados "+pross+" registros");
									}
									setTimeout(() => {
										location.reload();
									}, 1000);
								}
							);
						}
						//alert("Entrega reportada ("+pross+")");
					}
				});
			}else{
				$.prompt("<h1>Por favor seleccione un registro</h1>");
			}
		});
		';

//IMPRIMIR REGISTRO

$bodyscript .= '
$("#bimprimir").click( function(){
	var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
	if (id)	{
		window.open(\''.site_url('formatos/ver/RETIROS/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
	} else {
		$.prompt("<h1>Por favor seleccione un registro</h1>");
	}
});';

//AUTORIZACION CHOFER

$bodyscript .='
$("#bauto").click( function(){
	var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
	if (id) {
		window.open(\''.site_url('formatos/ver/CHOFAUTO/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
	} else {
		$.prompt("<h1>Por favor seleccione un registro</h1>");
	}
	});';

	
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('prioridad');
		$grid->label('Prioridad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('estatus');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 45,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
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
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

/*
		$grid->addField('cod_sol');
		$grid->label('Cod_sol');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));
*/

$grid->addField('nom_sol');
$grid->label('Solicitante');
$grid->params(array(
	'search'        => 'true',
	'editable'      => $editar,
	'width'         => 200,
	'edittype'      => "'text'",
	'editrules'     => '{ required:true}',
	'editoptions'   => '{ size:50, maxlength: 50 }',
));


		$grid->addField('origen');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 130,
			'align'         => "'left'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('ruta_org');
		$grid->label('Ruta.R');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('codcli_org');
		$grid->label('Cod.Envia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('nomcli_org');
		$grid->label('Retirar en');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 220,
			'align'         => "'left'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('direcret');
		$grid->label('Direccion de retiro');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'left'",
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('destino');
		$grid->label('Destino');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 130,
			'align'         => "'left'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('ruta_des');
		$grid->label('Ruta.E');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('codcli_des');
		$grid->label('Cod.Retiro');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('nomcli_des');
		$grid->label('Entregar en');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 220,
			'edittype'      => "'left'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

		$grid->addField('frecibido');
		$grid->label('Fecha de retiro');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		
		$grid->addField('fentregado');
		$grid->label('Fecha entregado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('chofer');
		$grid->label('Chofer');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }'
		));

		$grid->addField('ayudante');
		$grid->label('Ayudante');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('unidad');
		$grid->label('Unidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));
/*
		$grid->addField('chofer2');
		$grid->label('Chofer2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('ayudante2');
		$grid->label('Ayudante2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('unidad2');
		$grid->label('Unidad2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));
*/


		$grid->addField('direcent');
		$grid->label('Direccion de entrega');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'align'         => "'left'",
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('contenido');
		$grid->label('Contenido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

		$grid->addField('numbul');
		$grid->label('Numbul');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 20,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));



		$grid->addField('subtotal');
		$grid->label('Subtotal');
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
		$grid->label('Iva');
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


		$grid->addField('total');
		$grid->label('Total');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 10,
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
			'width'         => 100,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }'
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


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);


		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");


		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('RETIROS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('RETIROS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('RETIROS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('RETIROS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: retirosadd, editfunc: retirosedit, delfunc: retirosdel, viewfunc: retirosshow");

		#Cambiar el color depende de la prioridad
		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.prioridad == "A"){
					$(this).jqGrid( "setCell", rid, "prioridad","",{color:"#ffffff", background:"#FF0000" }); 
				}
				if(aData.estatus == "P"){
					$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#008B00"});	
				}else if(aData.estatus == "R"){
					$(this).jqGrid( "setCell", rid, "estatus","", {color:"#000000", background:"#f9e304"});
				}else if(aData.estatus == "E"){
					$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#2F3CAD"});
				}
			}
		'
	);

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
		$mWHERE = $grid->geneTopWhere('retiros');

		$response   = $grid->getData('retiros', array(array()), array(), false, $mWHERE,"fentregado,frecibido,prioridad" );
		$rs = $grid->jsonresult( $response);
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
		$mcodp  = "??????";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM retiros WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('retiros', $data);
					echo "Registro Agregado";

					logusu('RETIROS',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM retiros WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM retiros WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE retiros SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("retiros", $data);
				logusu('RETIROS',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('retiros', $data);
				logusu('RETIROS',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM retiros WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM retiros WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM retiros WHERE id=$id ");
				logusu('RETIROS',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#frecibido").datepicker({dateFormat:"dd/mm/yy"});
			$("#fentregado").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';


		$edit = new DataEdit('', 'retiros');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');


		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );


		$edit->fecha = new dateonlyField('Fecha:','fecha');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;


		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;


		$edit->prioridad = new dropdownField('Prioridad','prioridad');
		$edit->prioridad->option('N', 'Normal');
		$edit->prioridad->option('A', 'Alta');
		$edit->prioridad->rule='';
		$edit->prioridad->style = 'width:100px;';


		$edit->codcli_des = new inputField('Recibe:','codcli_des');
		$edit->codcli_des->rule='';
		$edit->codcli_des->size =10;
		$edit->codcli_des->maxlength =8;
		

		$edit->codcli_org = new inputField('Envia:','codcli_org');
		$edit->codcli_org->rule='';
		$edit->codcli_org->size =10;
		$edit->codcli_org->maxlength =8;


		$edit->nomcli_des = new inputField('Nombre:','nomcli_des');
		$edit->nomcli_des->rule='';
		$edit->nomcli_des->size =50;
		$edit->nomcli_des->maxlength =50;


		$edit->nomcli_org = new inputField('Nombre:','nomcli_org');
		$edit->nomcli_org->rule='';
		$edit->nomcli_org->size =50;
		$edit->nomcli_org->maxlength =50;


		$edit->origen = new dropdownField('Origen:','origen');
		$edit->origen->option('', 'Seleccione un origen');
		$edit->origen->options('SELECT ciudad,ciudad AS Ciudad FROM ciud');
		$edit->origen->style= 'width:180px;';

		$edit->cod_sol = new inputField('Solicitante:','cod_sol');
		$edit->cod_sol->rule='';
		$edit->cod_sol->size =10;
		$edit->cod_sol->maxlength =10;

		$edit->nom_sol = new inputField('Nombre:','nom_sol');
		$edit->nom_sol->rule='';
		$edit->nom_sol->size =60;
		$edit->nom_sol->maxlength =60;


		$edit->destino= new dropdownField('Destino', 'destino');
		$edit->destino->option('', 'Seleccione un destino');
		$edit->destino->options('SELECT ciudad,  ciudad AS Ciudad FROM ciud');
		$edit->destino->rule = '';
		$edit->destino->style = 'width:180px;';

	
		$edit->ruta_org = new dropdownField('Ruta de retiro','ruta_org');
		$edit->ruta_org->option('', 'Seleccione una ruta');
		$edit->ruta_org->options('SELECT ruta,concat(ruta," ", descrip) AS NomRuta FROM sclirut');
		$edit->ruta_org->rule='';
		$edit->ruta_org->style = 'width:120px;';

		$edit->ruta_des = new dropdownField('Ruta de entrega','ruta_des');
		$edit->ruta_des->option('', 'Seleccione un ruta');
		$edit->ruta_des->options('SELECT ruta,concat(ruta," ", descrip) AS NomRuta FROM sclirut');
		$edit->ruta_des->rule='';
		$edit->ruta_des->style = 'width:120px;';



		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->option('Bulto(s)', 'Bultos(s)');
		$edit->tipo->option('Sobre(s)', 'Sobre(s)');
		$edit->tipo->rule = '';
		$edit->tipo->style = 'width:180px;';


		$edit->frecibido = new dateonlyField('Retirado:','frecibido');
		$edit->frecibido->rule='chfecha';
		$edit->frecibido->calendar=false;
		$edit->frecibido->size =10;
		$edit->frecibido->maxlength =8;

		$edit->fentregado = new dateonlyField('Entregado:','fentregado');
		$edit->fentregado->rule='chfecha';
		$edit->fentregado->calendar=false;
		$edit->fentregado->size =10;
		$edit->fentregado->maxlength =8;

		$edit->estatus = new inputField('Estatus','estatus');
		$edit->estatus->rule='';
		$edit->estatus->size =5;
		$edit->estatus->maxlength =5;

		$edit->direcret = new textareaField('Direccion de retiro:','direcret');
		$edit->direcret->rule='';
		$edit->direcret->cols = 50;
		$edit->direcret->rows = 4;


		$edit->direcent = new textareaField('Direccion de entrega:','direcent');
		$edit->direcent->rule='';
		$edit->direcent->cols = 50;
		$edit->direcent->rows = 4;


		$edit->contenido = new inputField('Contenido:','contenido');
		$edit->contenido->rule='';
		$edit->contenido->size =120;
		$edit->contenido->maxlength =200;

		$edit->numbul = new inputField('N.Bultos','numbul');
		$edit->numbul->rule='';
		$edit->numbul->size =10;
		$edit->numbul->maxlength =10;


		$edit->chofer = new dropdownField('Chofer:','chofer');
		$edit->chofer->option('', 'Seleccione un chofer');
		$edit->chofer->options('SELECT nombre,nombre nomchofer FROM chofer');
		$edit->chofer->rule = '';
		$edit->chofer->style = 'width:180px;';

		$edit->ayudante = new dropdownField('Ayudante','ayudante');
		$edit->ayudante->option('', 'Seleccione un ayudante');
		$edit->ayudante->options('SELECT nombre, nombre nomchofer FROM chofer');
		$edit->ayudante->rule='';
		$edit->ayudante->style = 'width:180px;';


		$edit->unidad = new dropdownField('Unidad','unidad');
		$edit->unidad->option('', 'Seleccione la unidad');
		$edit->unidad->options('SELECT codigo, CONCAT(codigo," ",marca, ", ", modelo, ", ", placa) AS descrip FROM flota');
		$edit->unidad->rule='';
		$edit->unidad->style = 'width:180px;';


		$edit->chofer2 = new dropdownField('Chofer','chofer2');
		$edit->chofer2->option('', 'Seleccione un chofer');
		$edit->chofer2->options('SELECT nombre, nombre nomchofer FROM chofer');
		$edit->chofer2->rule='';
		$edit->chofer2->style = 'width:180px;';

		$edit->ayudante2 = new dropdownField('Ayudante','ayudante2');
		$edit->ayudante2->option('', 'Seleccione un ayudante');
		$edit->ayudante2->options('SELECT nombre, nombre nomchofer FROM chofer');
		$edit->ayudante2->rule='';
		$edit->ayudante2->style = 'width:180px;';

		$edit->unidad2 = new dropdownField('Unidad','unidad2');
		$edit->unidad2->option('', 'Seleccione la unidad');
		$edit->unidad2->options('SELECT codigo, CONCAT(codigo," ",marca, ", ", modelo, ", ", placa) AS descrip FROM flota');
		$edit->unidad2->rule='';
		$edit->unidad2->style = 'width:180px;';


		$edit->subtotal = new inputField('Subtotal:','subtotal');
		$edit->subtotal->rule='numeric';
		$edit->subtotal->css_class='inputnum';
		$edit->subtotal->size =14;
		$edit->subtotal->maxlength =12;
		$edit->subtotal->insertvalue = '0.00';


		$edit->iva = new inputField('Iva:','iva');
		$edit->iva->rule='numeric';
		$edit->iva->css_class='inputnum';
		$edit->iva->size =12;
		$edit->iva->maxlength =10;
		$edit->subtotal->insertvalue = '0.00';


		$edit->total = new inputField('Total:','total');
		//$edit->total->rule='numeric';
		//$edit->total->css_class='inputnum';
		$edit->total->size =20;
		$edit->total->maxlength =20;
		$edit->total->inservalue = '0.00';
		$edit->total->readonly = true;


		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));


		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));


		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			//echo $edit->output;
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_retiros', $conten, false);
		}
	}


	function recibir(){
		$id		 =$this->input->post('mid');
		$csfecha =$this->input->post('csfecha');
		$num     =$this->datasis->dameval('SELECT numero FROM retiros WHERE id='.$id);
		$this->db->query("UPDATE retiros SET estatus = 'R', frecibido = ". $this->db->escape($csfecha) . " WHERE numero =".$this->db->escape($num));
		echo 'retiro recibido';
	}

	function entreg(){
		$id		=$this->input->post('mid');
		$enfecha=$this->input->post('enfecha');
		$num	=$this->datasis->dameval('SELECT numero FROM retiros WHERE id='.$id);
		$this->db->query("UPDATE retiros SET estatus = 'E', fentregado = ". $this->db->escape($enfecha) . " WHERE numero =".$this->db->escape($num));
		echo 'retiro entregado';
	}

	function pendiente(){
		$id			=$this->input->post('mid');
		$num		=$this->datasis->dameval('SELECT numero FROM retiros WHERE id='.$id);
		$this->db->query("UPDATE retiros SET estatus = 'P', frecibido =  null, fentregado = null WHERE numero =".$this->db->escape($num));
	}

	function dataeditnsal() {
		$this->genesal = false;
		$this->dataedit();
	}

	

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		$numero = $this->datasis->fprox_numero('nretiros');
		$do->set('numero',$numero);
		$do->set('estatus', 'P');
		return true;
	}

	function _pre_update($do){
		$estatus = $do->get('estatus');
		if($estatus == "E"){
			$do->error_message_ar['pre_upd']='No puede modificar un retiro ya entregado';
			return false;
		}
		return true;
	}

	function _pre_delete($do){
		$estatus = $do->get("estatus");
		if($estatus == "E"){
			$do->error_message_ar['pre_del']='No se puede eliminar una orden ya entregada';
			return false;
		}else if($estatus == "R"){
			$do->error_message_ar['pre_del']='No se puede eliminar una orden ya retirada';
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		//$do->get->numero = $numero;
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	function dataeditsnal() {
		$this->genesal = false;
		$this->dataedit();
	}

	function instalar(){
		if (!$this->db->table_exists('retiros')) {
			$mSQL="CREATE TABLE `retiros` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`fecha` DATE NULL DEFAULT NULL,
				`numero` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`prioridad` VARCHAR(1) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`cod_sol` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`nom_sol` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`codcli_des` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`codcli_org` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`nomcli_des` VARCHAR(200) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`nomcli_org` VARCHAR(200) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`origen` VARCHAR(20) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`destino` VARCHAR(20) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`tipo` VARCHAR(1) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`frecibido` DATE NULL DEFAULT NULL,
				`fentregado` DATE NULL DEFAULT NULL,
				`estatus` VARCHAR(1) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`contenido` VARCHAR(200) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`ruta_org` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`ruta_des` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`direcret` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`direcent` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`subtotal` DECIMAL(20,2) NULL DEFAULT NULL,
				`iva` DECIMAL(20,2) NULL DEFAULT NULL,
				`chofer` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`ayudante` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`unidad` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`chofer2` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`ayudante2` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`unidad2` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`total` DECIMAL(20,2) NULL DEFAULT NULL,
				`estampa` DATE NULL DEFAULT NULL,
				`usuario` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				PRIMARY KEY (`id`) USING BTREE
			) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('retiros');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>