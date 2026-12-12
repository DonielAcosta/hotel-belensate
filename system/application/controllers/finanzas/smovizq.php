<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Smovizq extends Controller {
	var $mModulo = 'SMOVIZQ';
	var $titp    = 'Modulo Movimientos';
	var $tits    = 'Modulo Movimientos';
	var $url     = 'finanzas/smovizq/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SMOVIZQ', $ventana=0, $this->titp  );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'59Z','titulo'=>'Modulo Movimientos','mensaje'=>'Modulo Movimientos','panel'=>'TRANSACCIONES','ejecutar'=>'finanzas/smovizq','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>1000,'alto'=>600));
		$this->datasis->modintramenu( 1000, 600, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array('id'=>'cobrom', 'img'=>'images/dinero.png', 'alt' => 'Cobro a Cliente', 'label'=>'Cobro a Cliente', 'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'cmasiv', 'img'=>'images/rendicion.jpg', 'alt' => 'Cobro Masivo', 'label'=>'Cobro Masivo', 'tema'=>'anexos'));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fsclisel','title'=>'Seleccionar cliente'),
			array('id'=>'fmasivo', 'title'=>'Cobro Masivo'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SMOVIZQ', 'JQ');
		$param['otros']       = $this->datasis->otros('SMOVIZQ', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('smovizq', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'smovizq', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'smovizq', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('smovizq', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		
		$bodyscript .= '
			$("#fmasivo").dialog({
				autoOpen: false, height: 530, width: 800, modal: true,
				buttons: {
					
					"Guardar": function() {
					
					},
					Cancel: function() {
						$("#fmasivo").html("");
						$("#fmasivo").dialog( "close" );
					}
				}
			})';
		
		$bodyscript .= '
			$("#fsclisel").dialog({
				autoOpen: false, height: 430, width: 480, modal: true,
				buttons: {
					"Seleccionar": function() {
						var id_scli=$("#id_scli").val();
						if(id_scli){
							var ddata;

							if($("#cajero").length>=1){
								if($("#cajero").val()==""){
									$("#cajero").css("border","2px solid #f00");
									return false;
								}
								ddata = { desde: $("#desde").val(), hasta: $("#hasta").val(), "cajero" : $("#cajero").val() };
							}else{
								ddata = { desde: $("#desde").val(), hasta: $("#hasta").val() };
							}

							$.post("'.site_url($this->url.'dataedit').'"+"/"+$("#id_scli").val()+"/create", ddata, function(data) {
								$("#fedita").html(data);
								$("#fedita").dialog("open");
								$("#fsclisel").html("");
								$("#fsclisel").dialog("close");
							});
						}else{
							apprise("<b>Debe seleccionar un cliente primero.</b>");
						}
					},
					Cancel: function() {
						$("#fcobroser").html("");
						$("#fsclisel").dialog( "close" );
					}
				},
				close: function() {
					$("#fsclisel").html("");
				}
			});';
		
		//Para cobro de N.E.
		$bodyscript .= '
		$("#cobrom").click( function(){
			$.post("'.site_url($this->url.'selscli/').'",
				function(data){
					$("#fsclisel").html(data);
					$("#fsclisel").dialog("open");
					var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret    = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
						var cod_cli= ret.cod_cli;
						$("#cod_cli").val(cod_cli);
						$("#cod_cli").focus();
						$("#cod_cli").autocomplete("search", cod_cli);
					}
				}
			);
		});';
		
		$bodyscript .= '
		$("#cmasiv").click( function(){
			$.post("'.site_url($this->url.'masivo/create').'",
			function(data){
				$("#fmasivo").html(data);
				$("#fmasivo").dialog("open");
			})
		});';

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}
	
	function masivo(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'smovizq');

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

		$edit->cod_cli = new inputField('Cod_cli','cod_cli');
		$edit->cod_cli->rule='';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =72;
		$edit->nombre->maxlength =70;
		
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
			$mSQL = 'SELECT vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend WHERE tipo!="I" ORDER BY vendedor';
			$conten['vends'] = $this->db->query($mSQL);
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_smovizq', $conten, false);
		}
	}
	
	function selscli(){
		$this->rapyd->load('dataform');

		$apanpuede=$this->datasis->sidapuede('APAN','INCLUIR%');
		$script="	
		$('#desde').datepicker({dateFormat:'dd/mm/yy'});
		$('#hasta').datepicker({dateFormat:'dd/mm/yy'});

		$('#df1').keypress(function(e){	if(e.which == 13) return false; });

		$('#cod_cli').autocomplete({
			source: function( req, add){
				$.ajax({
					url:  '".site_url('ajax/buscascli/N')."',
					type: 'POST',
					dataType: 'json',
					data: {'q':req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$('#id_scli').val('');
								$('#nombre').val('');
								$('#nombre_val').text('');
								$('#rifci').val('');
								$('#rifci_val').text('');
								$('#direc').val('');
								$('#direc_val').text('');
								$('#saldo_val').text('');
							}else{
								if(data[0].cod_cli==$('#cod_cli').val()){
									$('#cod_cli').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
									$('#cod_cli').autocomplete('close');
								}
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
			
			
			select: function( event, ui ){
				$('#cod_cli').attr('readonly', 'readonly');

				$('#id_scli').val(ui.item.id);

				$('#nombre').val(ui.item.nombre);
				$('#nombre_val').text(ui.item.nombre);

				$('#rifci').val(ui.item.rifci);
				$('#rifci_val').text(ui.item.rifci);

				$('#cod_cli').val(ui.item.cod_cli);

				$('#direc').val(ui.item.direc);
				$('#direc_val').text(ui.item.direc);
				setTimeout(function() {  $('#cod_cli').removeAttr('readonly'); }, 1500);

				var saldo= $.parseJSON($.ajax({ type: 'POST',dataType: 'json', url: '".site_url($this->url.'sntesaldo')."/'+ui.item.cod_cli, async: false, data: {cod_cli: ui.item.cod_cli } }).responseText);

				$('#saldo_val').text(nformat(saldo.debe,2));

				$('#haber_val').text(nformat(saldo.haber,2));";
				if($apanpuede){
					$script.="if(saldo.haber > 0){ $('#info').html('El cliente presenta AN/NC pendiente por <a href=\'#\' onclick=\'aplcli()\'>aplicar</a>'); }";
				}else{
					$script.="if(saldo.haber > 0){ $('#info').html('El cliente presenta AN/NC pendiente por aplicar'); }";
				}
			$script.="} });";

		$form = new DataForm($this->url.'sclise/process');

		$form->cliente = new inputField('Cliente', 'cod_cli');

		$form->id = new hiddenField('', 'id_scli');
		$form->id->in='cliente';

		$form->nombre = new freeField('Nombre','nombre','<b id=\'nombre_val\'></b>');
		$form->rif    = new freeField('RIF/CI','rif','<b id=\'rifci_val\'></b>');
		$form->direc  = new freeField('Direcci&oacute;n','direc','<b id=\'direc_val\'></b>');

		$cajero=$this->secu->getcajero();
		if(empty($cajero)){
			$cajcana = $this->datasis->dameval('SELECT COUNT(*) AS c FROM scaj');
			$cajcana = intval($cajcana);
			$form->cajero = new dropdownField('Cajero', 'cajero');
			if($cajcana>1){
				$form->cajero->option('','Seleccionar');
			}
			$form->cajero->options('SELECT TRIM(cajero) cajero, CONCAT_WS(\'-\',TRIM(cajero), nombre) AS descri FROM scaj ORDER BY nombre');
			$form->cajero->rule = 'existescaj|required';
			$form->cajero->style= 'width:180px';
		}

		$form->haber  = new freeField('Monto aplicable','aplsando','<b style="font-size:1em;color:#04B404;" id=\'haber_val\'></b>');
		$form->saldo  = new freeField('Monto de la deuda','saldo','<b style="font-size:2em;cursor: pointer;" id=\'saldo_val\'></b>');
		$form->container = new containerField('info','<div style="text-align:center" id="info"></div>');
		$form->divisas  = new containerField('divisas','<table id="dialog3"> </table>');

		if($apanpuede){
			$script .= '
			function aplcli(){
				$.post("'.site_url('finanzas/apan/decliente/create').'",
				function(data){
					$("#fedita").dialog( {height: 500, width: 750, title: "Aplicacion de Anticipo a Cliente"} );
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );

					var cod_cli = $("#cod_cli").val();
					$("#clipro").val(cod_cli);
					$("#clipro").val(cod_cli);
					$("#clipro").focus();
					$("#clipro").autocomplete("search", cod_cli);

					$("#fsclisel").dialog( "close" );
				});
			};';
		}

		$form->script($script);
		$form->build_form();

		echo $form->output;
	}
	
	function sntesaldo($cod_cli){
		//$cod_cli = $this->input->post('cod_cli');

		$rt=array('debe'=>0,'haber'=>0);
		if($cod_cli!==false){
			$this->db->select_sum('a.montod - a.abonosd','saldo');
			$this->db->from('smovizq AS a');
			$this->db->where('a.cod_cli',$cod_cli);
			$this->db->where('a.montod > a.abonosd');
			$this->db->where_in('a.tipo_doc',array('NE'));
			$q=$this->db->get();
			$row = $q->row_array();
			$rt['debe']= floatval($row['saldo']);

			$this->db->select_sum('a.montod - a.abonosd','haber');
			$this->db->from('smovizq AS a');
			$this->db->where('a.cod_cli',$cod_cli);
			$this->db->where('a.montod > a.abonosd');
			$this->db->where_in('a.tipo_doc',array('NE'));
			$q=$this->db->get();
			$row = $q->row_array();
			$rt['haber']= floatval($row['haber']);
		}
		header('Content-Type: application/json');
		echo json_encode($rt);
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;
		
		$grid->addField('tipo_doc');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'align'         => "'center'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));
		
		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'align'         => "'center'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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

		$grid->addField('cod_cli');
		$grid->label('Cod_cli');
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
			'editoptions'   => '{ size:70, maxlength: 70 }',
		));
		
		$grid->addField('montod');
		$grid->label('Montod');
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


		$grid->addField('impuestod');
		$grid->label('Impuestod');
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


		$grid->addField('abonosd');
		$grid->label('Abonosd');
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


		$grid->addField('monto');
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


		$grid->addField('impuesto');
		$grid->label('Impuesto');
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


		$grid->addField('abonos');
		$grid->label('Abonos');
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


		$grid->addField('tipo_ref');
		$grid->label('Tipo_ref');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('num_ref');
		$grid->label('Num_ref');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('observa1');
		$grid->label('Observa1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('observa2');
		$grid->label('Observa2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('servicio');
		$grid->label('Servicio');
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


		$grid->addField('banco');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('tipo_op');
		$grid->label('Tipo_op');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('fecha_op');
		$grid->label('Fecha_op');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('num_op');
		$grid->label('Num_op');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('ppago');
		$grid->label('Ppago');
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
		$grid->label('Reten');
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


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('control');
		$grid->label('Control');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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


		$grid->addField('transac');
		$grid->label('Transac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('origen');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('cambio');
		$grid->label('Cambio');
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


		$grid->addField('mora');
		$grid->label('Mora');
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
		$grid->label('Reteiva');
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


		$grid->addField('vendedor');
		$grid->label('Vendedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('nfiscal');
		$grid->label('Nfiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('montasa');
		$grid->label('Montasa');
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
		$grid->label('Monredu');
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
		$grid->label('Monadic');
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
		$grid->label('Tasa');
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
		$grid->label('Reducida');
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
		$grid->label('Sobretasa');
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


		$grid->addField('fecdoc');
		$grid->label('Fecdoc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('nroriva');
		$grid->label('Nroriva');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('sclisucu');
		$grid->label('Sclisucu');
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


		$grid->addField('emiriva');
		$grid->label('Emiriva');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('codcp');
		$grid->label('Codcp');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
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


		$grid->addField('maqfiscal');
		$grid->label('Maqfiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('ningreso');
		$grid->label('Ningreso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('ncredito');
		$grid->label('Ncredito');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('nroex');
		$grid->label('Nroex');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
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


		$grid->addField('reduiva');
		$grid->label('Reduiva');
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


		$grid->addField('rebamonto');
		$grid->label('Rebamonto');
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


		$grid->addField('nromanual');
		$grid->label('Nromanual');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('moneref');
		$grid->label('Moneref');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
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
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('dolarcambio');
		$grid->label('Dolarcambio');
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


		$grid->addField('cambiod');
		$grid->label('Cambiod');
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


		$grid->addField('reteivad');
		$grid->label('Reteivad');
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


		$grid->addField('montasad');
		$grid->label('Montasad');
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


		$grid->addField('monredud');
		$grid->label('Monredud');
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


		$grid->addField('monadicd');
		$grid->label('Monadicd');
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


		$grid->addField('tasad');
		$grid->label('Tasad');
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


		$grid->addField('reducidad');
		$grid->label('Reducidad');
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


		$grid->addField('sobretasad');
		$grid->label('Sobretasad');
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


		$grid->addField('exentod');
		$grid->label('Exentod');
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


		$grid->addField('rebamontod');
		$grid->label('Rebamontod');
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


		$grid->addField('preabonod');
		$grid->label('Preabonod');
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


		$grid->addField('reparto');
		$grid->label('Reparto');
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


		$grid->addField('mascara');
		$grid->label('Mascara');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('docorigen');
		$grid->label('Docorigen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('numorigen');
		$grid->label('Numorigen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('usuariopica');
		$grid->label('Usuariopica');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setAfterInsertRow('
				function( rid, aData, rowe){
					if(aData.numero !== undefined){
						if(aData.tipo_doc == "NE"){
							var diff = aData.montod-aData.abonosd;
							if(diff<0.5){
								$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#4C6A87" });
							}else{
								$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#BE4C4C" });					
							}
						}
					}
				}
			');
		
		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete( $this->datasis->sidapuede('SMOVIZQ','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SMOVIZQ','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: smovizqadd, editfunc: smovizqedit, delfunc: smovizqdel, viewfunc: smovizqshow");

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
		$mWHERE = $grid->geneTopWhere('smovizq');

		$response   = $grid->getData('smovizq', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM smovizq WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('smovizq', $data);
					echo "Registro Agregado";

					logusu('SMOVIZQ',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM smovizq WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM smovizq WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE smovizq SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("smovizq", $data);
				logusu('SMOVIZQ',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('smovizq', $data);
				logusu('SMOVIZQ',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM smovizq WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM smovizq WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM smovizq WHERE id=$id ");
				logusu('SMOVIZQ',"Registro ????? ELIMINADO");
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
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'smovizq');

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

		$edit->cod_cli = new inputField('Cod_cli','cod_cli');
		$edit->cod_cli->rule='';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =72;
		$edit->nombre->maxlength =70;

		$edit->dire1 = new inputField('Dire1','dire1');
		$edit->dire1->rule='';
		$edit->dire1->size =42;
		$edit->dire1->maxlength =40;

		$edit->dire2 = new inputField('Dire2','dire2');
		$edit->dire2->rule='';
		$edit->dire2->size =42;
		$edit->dire2->maxlength =40;

		$edit->tipo_doc = new inputField('Tipo_doc','tipo_doc');
		$edit->tipo_doc->rule='';
		$edit->tipo_doc->size =4;
		$edit->tipo_doc->maxlength =2;

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;

		$edit->impuesto = new inputField('Impuesto','impuesto');
		$edit->impuesto->rule='numeric';
		$edit->impuesto->css_class='inputnum';
		$edit->impuesto->size =19;
		$edit->impuesto->maxlength =17;

		$edit->abonos = new inputField('Abonos','abonos');
		$edit->abonos->rule='numeric';
		$edit->abonos->css_class='inputnum';
		$edit->abonos->size =19;
		$edit->abonos->maxlength =17;

		$edit->vence = new dateonlyField('Vence','vence');
		$edit->vence->rule='chfecha';
		$edit->vence->calendar=false;
		$edit->vence->size =10;
		$edit->vence->maxlength =8;

		$edit->tipo_ref = new inputField('Tipo_ref','tipo_ref');
		$edit->tipo_ref->rule='';
		$edit->tipo_ref->size =4;
		$edit->tipo_ref->maxlength =2;

		$edit->num_ref = new inputField('Num_ref','num_ref');
		$edit->num_ref->rule='';
		$edit->num_ref->size =10;
		$edit->num_ref->maxlength =8;

		$edit->observa1 = new inputField('Observa1','observa1');
		$edit->observa1->rule='';
		$edit->observa1->size =52;
		$edit->observa1->maxlength =50;

		$edit->observa2 = new inputField('Observa2','observa2');
		$edit->observa2->rule='';
		$edit->observa2->size =52;
		$edit->observa2->maxlength =50;

		$edit->servicio = new inputField('Servicio','servicio');
		$edit->servicio->rule='numeric';
		$edit->servicio->css_class='inputnum';
		$edit->servicio->size =19;
		$edit->servicio->maxlength =17;

		$edit->banco = new inputField('Banco','banco');
		$edit->banco->rule='';
		$edit->banco->size =4;
		$edit->banco->maxlength =2;

		$edit->tipo_op = new inputField('Tipo_op','tipo_op');
		$edit->tipo_op->rule='';
		$edit->tipo_op->size =4;
		$edit->tipo_op->maxlength =2;

		$edit->fecha_op = new dateonlyField('Fecha_op','fecha_op');
		$edit->fecha_op->rule='chfecha';
		$edit->fecha_op->calendar=false;
		$edit->fecha_op->size =10;
		$edit->fecha_op->maxlength =8;

		$edit->num_op = new inputField('Num_op','num_op');
		$edit->num_op->rule='';
		$edit->num_op->size =14;
		$edit->num_op->maxlength =12;

		$edit->ppago = new inputField('Ppago','ppago');
		$edit->ppago->rule='numeric';
		$edit->ppago->css_class='inputnum';
		$edit->ppago->size =19;
		$edit->ppago->maxlength =17;

		$edit->reten = new inputField('Reten','reten');
		$edit->reten->rule='numeric';
		$edit->reten->css_class='inputnum';
		$edit->reten->size =19;
		$edit->reten->maxlength =17;

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =8;
		$edit->codigo->maxlength =6;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =32;
		$edit->descrip->maxlength =30;

		$edit->control = new inputField('Control','control');
		$edit->control->rule='';
		$edit->control->size =10;
		$edit->control->maxlength =8;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->transac = new inputField('Transac','transac');
		$edit->transac->rule='';
		$edit->transac->size =10;
		$edit->transac->maxlength =8;

		$edit->origen = new inputField('Origen','origen');
		$edit->origen->rule='';
		$edit->origen->size =4;
		$edit->origen->maxlength =2;

		$edit->cambio = new inputField('Cambio','cambio');
		$edit->cambio->rule='numeric';
		$edit->cambio->css_class='inputnum';
		$edit->cambio->size =19;
		$edit->cambio->maxlength =17;

		$edit->mora = new inputField('Mora','mora');
		$edit->mora->rule='numeric';
		$edit->mora->css_class='inputnum';
		$edit->mora->size =19;
		$edit->mora->maxlength =17;

		$edit->reteiva = new inputField('Reteiva','reteiva');
		$edit->reteiva->rule='numeric';
		$edit->reteiva->css_class='inputnum';
		$edit->reteiva->size =20;
		$edit->reteiva->maxlength =18;

		$edit->vendedor = new inputField('Vendedor','vendedor');
		$edit->vendedor->rule='';
		$edit->vendedor->size =7;
		$edit->vendedor->maxlength =5;

		$edit->nfiscal = new inputField('Nfiscal','nfiscal');
		$edit->nfiscal->rule='';
		$edit->nfiscal->size =52;
		$edit->nfiscal->maxlength =50;

		$edit->montasa = new inputField('Montasa','montasa');
		$edit->montasa->rule='numeric';
		$edit->montasa->css_class='inputnum';
		$edit->montasa->size =19;
		$edit->montasa->maxlength =17;

		$edit->monredu = new inputField('Monredu','monredu');
		$edit->monredu->rule='numeric';
		$edit->monredu->css_class='inputnum';
		$edit->monredu->size =19;
		$edit->monredu->maxlength =17;

		$edit->monadic = new inputField('Monadic','monadic');
		$edit->monadic->rule='numeric';
		$edit->monadic->css_class='inputnum';
		$edit->monadic->size =19;
		$edit->monadic->maxlength =17;

		$edit->tasa = new inputField('Tasa','tasa');
		$edit->tasa->rule='numeric';
		$edit->tasa->css_class='inputnum';
		$edit->tasa->size =19;
		$edit->tasa->maxlength =17;

		$edit->reducida = new inputField('Reducida','reducida');
		$edit->reducida->rule='numeric';
		$edit->reducida->css_class='inputnum';
		$edit->reducida->size =19;
		$edit->reducida->maxlength =17;

		$edit->sobretasa = new inputField('Sobretasa','sobretasa');
		$edit->sobretasa->rule='numeric';
		$edit->sobretasa->css_class='inputnum';
		$edit->sobretasa->size =19;
		$edit->sobretasa->maxlength =17;

		$edit->exento = new inputField('Exento','exento');
		$edit->exento->rule='numeric';
		$edit->exento->css_class='inputnum';
		$edit->exento->size =19;
		$edit->exento->maxlength =17;

		$edit->fecdoc = new dateonlyField('Fecdoc','fecdoc');
		$edit->fecdoc->rule='chfecha';
		$edit->fecdoc->calendar=false;
		$edit->fecdoc->size =10;
		$edit->fecdoc->maxlength =8;

		$edit->nroriva = new inputField('Nroriva','nroriva');
		$edit->nroriva->rule='';
		$edit->nroriva->size =22;
		$edit->nroriva->maxlength =20;

		$edit->sclisucu = new inputField('Sclisucu','sclisucu');
		$edit->sclisucu->rule='integer';
		$edit->sclisucu->css_class='inputonlynum';
		$edit->sclisucu->size =13;
		$edit->sclisucu->maxlength =11;

		$edit->emiriva = new dateonlyField('Emiriva','emiriva');
		$edit->emiriva->rule='chfecha';
		$edit->emiriva->calendar=false;
		$edit->emiriva->size =10;
		$edit->emiriva->maxlength =8;

		$edit->codcp = new inputField('Codcp','codcp');
		$edit->codcp->rule='';
		$edit->codcp->size =7;
		$edit->codcp->maxlength =5;

		$edit->depto = new inputField('Depto','depto');
		$edit->depto->rule='';
		$edit->depto->size =5;
		$edit->depto->maxlength =3;

		$edit->sucursal = new inputField('Sucursal','sucursal');
		$edit->sucursal->rule='';
		$edit->sucursal->size =4;
		$edit->sucursal->maxlength =2;

		$edit->maqfiscal = new inputField('Maqfiscal','maqfiscal');
		$edit->maqfiscal->rule='';
		$edit->maqfiscal->size =22;
		$edit->maqfiscal->maxlength =20;

		$edit->ningreso = new inputField('Ningreso','ningreso');
		$edit->ningreso->rule='';
		$edit->ningreso->size =10;
		$edit->ningreso->maxlength =8;

		$edit->ncredito = new inputField('Ncredito','ncredito');
		$edit->ncredito->rule='';
		$edit->ncredito->size =10;
		$edit->ncredito->maxlength =8;

		$edit->nroex = new inputField('Nroex','nroex');
		$edit->nroex->rule='';
		$edit->nroex->size =17;
		$edit->nroex->maxlength =15;

		$edit->reduiva = new inputField('Reduiva','reduiva');
		$edit->reduiva->rule='numeric';
		$edit->reduiva->css_class='inputnum';
		$edit->reduiva->size =12;
		$edit->reduiva->maxlength =10;

		$edit->rebamonto = new inputField('Rebamonto','rebamonto');
		$edit->rebamonto->rule='numeric';
		$edit->rebamonto->css_class='inputnum';
		$edit->rebamonto->size =19;
		$edit->rebamonto->maxlength =17;

		$edit->nromanual = new inputField('Nromanual','nromanual');
		$edit->nromanual->rule='';
		$edit->nromanual->size =52;
		$edit->nromanual->maxlength =50;

		$edit->moneref = new inputField('Moneref','moneref');
		$edit->moneref->rule='';
		$edit->moneref->size =5;
		$edit->moneref->maxlength =3;

		$edit->dolar = new inputField('Dolar','dolar');
		$edit->dolar->rule='numeric';
		$edit->dolar->css_class='inputnum';
		$edit->dolar->size =20;
		$edit->dolar->maxlength =18;

		$edit->dolarcambio = new inputField('Dolarcambio','dolarcambio');
		$edit->dolarcambio->rule='numeric';
		$edit->dolarcambio->css_class='inputnum';
		$edit->dolarcambio->size =20;
		$edit->dolarcambio->maxlength =18;

		$edit->montod = new inputField('Montod','montod');
		$edit->montod->rule='numeric';
		$edit->montod->css_class='inputnum';
		$edit->montod->size =21;
		$edit->montod->maxlength =19;

		$edit->impuestod = new inputField('Impuestod','impuestod');
		$edit->impuestod->rule='numeric';
		$edit->impuestod->css_class='inputnum';
		$edit->impuestod->size =21;
		$edit->impuestod->maxlength =19;

		$edit->abonosd = new inputField('Abonosd','abonosd');
		$edit->abonosd->rule='numeric';
		$edit->abonosd->css_class='inputnum';
		$edit->abonosd->size =21;
		$edit->abonosd->maxlength =19;

		$edit->cambiod = new inputField('Cambiod','cambiod');
		$edit->cambiod->rule='numeric';
		$edit->cambiod->css_class='inputnum';
		$edit->cambiod->size =21;
		$edit->cambiod->maxlength =19;

		$edit->reteivad = new inputField('Reteivad','reteivad');
		$edit->reteivad->rule='numeric';
		$edit->reteivad->css_class='inputnum';
		$edit->reteivad->size =21;
		$edit->reteivad->maxlength =19;

		$edit->montasad = new inputField('Montasad','montasad');
		$edit->montasad->rule='numeric';
		$edit->montasad->css_class='inputnum';
		$edit->montasad->size =21;
		$edit->montasad->maxlength =19;

		$edit->monredud = new inputField('Monredud','monredud');
		$edit->monredud->rule='numeric';
		$edit->monredud->css_class='inputnum';
		$edit->monredud->size =21;
		$edit->monredud->maxlength =19;

		$edit->monadicd = new inputField('Monadicd','monadicd');
		$edit->monadicd->rule='numeric';
		$edit->monadicd->css_class='inputnum';
		$edit->monadicd->size =21;
		$edit->monadicd->maxlength =19;

		$edit->tasad = new inputField('Tasad','tasad');
		$edit->tasad->rule='numeric';
		$edit->tasad->css_class='inputnum';
		$edit->tasad->size =21;
		$edit->tasad->maxlength =19;

		$edit->reducidad = new inputField('Reducidad','reducidad');
		$edit->reducidad->rule='numeric';
		$edit->reducidad->css_class='inputnum';
		$edit->reducidad->size =21;
		$edit->reducidad->maxlength =19;

		$edit->sobretasad = new inputField('Sobretasad','sobretasad');
		$edit->sobretasad->rule='numeric';
		$edit->sobretasad->css_class='inputnum';
		$edit->sobretasad->size =21;
		$edit->sobretasad->maxlength =19;

		$edit->exentod = new inputField('Exentod','exentod');
		$edit->exentod->rule='numeric';
		$edit->exentod->css_class='inputnum';
		$edit->exentod->size =21;
		$edit->exentod->maxlength =19;

		$edit->rebamontod = new inputField('Rebamontod','rebamontod');
		$edit->rebamontod->rule='numeric';
		$edit->rebamontod->css_class='inputnum';
		$edit->rebamontod->size =21;
		$edit->rebamontod->maxlength =19;

		$edit->preabonod = new inputField('Preabonod','preabonod');
		$edit->preabonod->rule='numeric';
		$edit->preabonod->css_class='inputnum';
		$edit->preabonod->size =21;
		$edit->preabonod->maxlength =19;

		$edit->reparto = new inputField('Reparto','reparto');
		$edit->reparto->rule='integer';
		$edit->reparto->css_class='inputonlynum';
		$edit->reparto->size =13;
		$edit->reparto->maxlength =11;

		$edit->mascara = new inputField('Mascara','mascara');
		$edit->mascara->rule='';
		$edit->mascara->size =5;
		$edit->mascara->maxlength =3;

		$edit->docorigen = new inputField('Docorigen','docorigen');
		$edit->docorigen->rule='';
		$edit->docorigen->size =4;
		$edit->docorigen->maxlength =2;

		$edit->numorigen = new inputField('Numorigen','numorigen');
		$edit->numorigen->rule='';
		$edit->numorigen->size =14;
		$edit->numorigen->maxlength =12;

		$edit->usuariopica = new inputField('Usuariopica','usuariopica');
		$edit->usuariopica->rule='';
		$edit->usuariopica->size =14;
		$edit->usuariopica->maxlength =12;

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
			//$conten['form']  =&  $edit;
			//$data['content']  =  $this->load->view('view_smovizq', $conten, false);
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
	
	function buscadocu(){
		$data		= array();
		$fdesde 	= $this->input->post('fdesde');
		$fhasta 	= $this->input->post('fhasta');
		$vende 		= $this->input->post('vende');
		$cliente	= $this->input->post('cliente');
		$resultado 	= 0;
		$resultado2 = 0;
		$resultado3 = 0;
		
		/******************
		* Detalles smovizq
		*******************/
		$select=array('cod_cli','numero','fecha','montod','impuestod','DATEDIFF(CURDATE(), fecha) AS dias','abonosd');
		$this->db->select($select);
		$this->db->from('smovizq');
		if(!empty($fdesde) && !empty($fhasta)){
			$this->db->where('fecha >=', $fdesde);
			$this->db->where('fecha <=', $fhasta);
		}
		if($vende!='ninguno'){
			$this->db->where('vendedor', $vende);
		}
		if(!empty($cliente)){
			$this->db->where('cod_cli', $cliente);
		}
		$this->db->where('IF(montod-abonosd <= 0.5, 0, 1)');
		$this->db->where('tipo_doc', 'NE');
		$this->db->order_by('cod_cli,fecha','ASC');
		
		$consulta=$this->db->get();
		if($consulta->num_rows()>0){
			$resultado=$consulta->result();
		}
		
		$data['result'] = $resultado;
		
		/********************
		* Encabezado smovizq
		*********************/
		$select=array('cod_cli','nombre','SUM(montod) AS montod', 'SUM(impuestod) AS impuestod','SUM(ROUND(montod-abonosd,2)) AS saldo');
		$this->db->select($select);
		$this->db->from('smovizq');
		if(!empty($fdesde) && !empty($fhasta)){
			$this->db->where('fecha >=', $fdesde);
			$this->db->where('fecha <=', $fhasta);
		}
		if($vende!='ninguno'){
			$this->db->where('vendedor', $vende);
		}
		if(!empty($cliente)){
			$this->db->where('cod_cli', $cliente);
		}
		$this->db->where('IF(montod-abonosd <= 0.5, 0, 1)');
		$this->db->where('tipo_doc', 'NE');
		$this->db->group_by('cod_cli');
		$this->db->order_by('cod_cli,fecha','ASC');
		
		$consulta2=$this->db->get();
		if($consulta2->num_rows()>0){
			$resultado2=$consulta2->result();
		}
		
		$data['result2'] = $resultado2;
		
		/*******************
		* Bancos encabezado
		********************/
		$this->db->select('*');
		$this->db->from('bancizq');
		$this->db->order_by('para','ASC');
		$consulta3=$this->db->get();
		if($consulta3->num_rows()>0){
			$resultado3=$consulta3->result();
		}
		
		$data['bancos'] = $resultado3;
		
		echo json_encode($data);
	}

	function instalar(){
		if (!$this->db->table_exists('smovizq')) {
			$mSQL="CREATE TABLE `smovizq` (
			  `cod_cli` char(5) NOT NULL,
			  `nombre` varchar(70) DEFAULT NULL,
			  `dire1` varchar(40) DEFAULT NULL,
			  `dire2` varchar(40) DEFAULT NULL,
			  `tipo_doc` char(2) NOT NULL DEFAULT '',
			  `numero` varchar(8) NOT NULL DEFAULT '',
			  `fecha` date NOT NULL DEFAULT '0000-00-00',
			  `monto` decimal(17,2) DEFAULT NULL,
			  `impuesto` decimal(17,2) NOT NULL DEFAULT 0.00,
			  `abonos` decimal(17,2) NOT NULL DEFAULT 0.00,
			  `vence` date DEFAULT NULL,
			  `tipo_ref` char(2) DEFAULT NULL,
			  `num_ref` varchar(8) DEFAULT NULL,
			  `observa1` varchar(50) DEFAULT NULL,
			  `observa2` varchar(50) DEFAULT NULL,
			  `servicio` decimal(17,2) DEFAULT NULL,
			  `banco` char(2) DEFAULT NULL,
			  `tipo_op` char(2) DEFAULT NULL,
			  `fecha_op` date DEFAULT NULL,
			  `num_op` varchar(12) DEFAULT NULL,
			  `ppago` decimal(17,2) DEFAULT NULL,
			  `reten` decimal(17,2) DEFAULT NULL,
			  `codigo` varchar(6) DEFAULT NULL,
			  `descrip` varchar(30) DEFAULT NULL,
			  `control` varchar(8) DEFAULT NULL,
			  `usuario` varchar(12) DEFAULT NULL,
			  `estampa` date DEFAULT NULL,
			  `hora` varchar(8) DEFAULT NULL,
			  `transac` varchar(8) DEFAULT NULL,
			  `origen` char(2) DEFAULT NULL,
			  `cambio` decimal(17,2) DEFAULT NULL,
			  `mora` decimal(17,2) DEFAULT NULL,
			  `reteiva` decimal(18,2) NOT NULL DEFAULT 0.00,
			  `vendedor` varchar(5) DEFAULT NULL,
			  `nfiscal` varchar(50) DEFAULT NULL,
			  `montasa` decimal(17,2) DEFAULT NULL,
			  `monredu` decimal(17,2) DEFAULT NULL,
			  `monadic` decimal(17,2) DEFAULT NULL,
			  `tasa` decimal(17,2) DEFAULT NULL,
			  `reducida` decimal(17,2) DEFAULT NULL,
			  `sobretasa` decimal(17,2) DEFAULT NULL,
			  `exento` decimal(17,2) DEFAULT NULL,
			  `fecdoc` date DEFAULT NULL,
			  `nroriva` varchar(20) DEFAULT NULL,
			  `sclisucu` int(11) DEFAULT NULL,
			  `emiriva` date DEFAULT NULL,
			  `codcp` varchar(5) DEFAULT NULL,
			  `depto` char(3) DEFAULT NULL,
			  `sucursal` varchar(2) DEFAULT NULL,
			  `maqfiscal` char(20) DEFAULT NULL,
			  `ningreso` char(8) DEFAULT NULL,
			  `ncredito` char(8) DEFAULT NULL,
			  `nroex` char(15) DEFAULT NULL,
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `reduiva` decimal(10,2) DEFAULT 0.00,
			  `rebamonto` decimal(17,2) DEFAULT 0.00,
			  `nromanual` varchar(50) DEFAULT NULL,
			  `moneref` char(3) DEFAULT 'VES',
			  `dolar` decimal(18,4) DEFAULT 0.0000,
			  `dolarcambio` decimal(18,4) DEFAULT 0.0000,
			  `montod` decimal(19,4) NOT NULL COMMENT 'Monto dolar',
			  `impuestod` decimal(19,4) NOT NULL COMMENT 'IVA dolar',
			  `abonosd` decimal(19,4) NOT NULL COMMENT 'Abonos dolar',
			  `cambiod` decimal(19,4) NOT NULL COMMENT 'Cambio dolar',
			  `reteivad` decimal(19,4) NOT NULL COMMENT 'Retencion IVA dolar',
			  `montasad` decimal(19,4) NOT NULL COMMENT 'Montasa dolar',
			  `monredud` decimal(19,4) NOT NULL COMMENT 'Monredu dolar',
			  `monadicd` decimal(19,4) NOT NULL COMMENT 'Monadic dolar',
			  `tasad` decimal(19,4) NOT NULL COMMENT 'Tasa impuesto dolar',
			  `reducidad` decimal(19,4) NOT NULL COMMENT 'Reducida dolar',
			  `sobretasad` decimal(19,4) NOT NULL COMMENT 'Sobretasa dolar',
			  `exentod` decimal(19,4) NOT NULL COMMENT 'Exento dolar',
			  `rebamontod` decimal(19,4) NOT NULL COMMENT 'Rebamonto dolar',
			  `preabonod` decimal(19,4) NOT NULL COMMENT 'Preabono dolar',
			  `reparto` int(11) DEFAULT 0,
			  `mascara` varchar(3) DEFAULT 'VES' COMMENT 'Moneda de mascara',
			  `docorigen` char(2) DEFAULT NULL COMMENT 'Tipo de documento origen',
			  `numorigen` char(12) DEFAULT NULL COMMENT 'Numero del documento origen',
			  `usuariopica` char(12) DEFAULT NULL COMMENT 'Usuario que hizo la picada',
			  PRIMARY KEY (`id`) USING BTREE,
			  UNIQUE KEY `cod_cli_tipo_doc_numero_fecha` (`cod_cli`,`tipo_doc`,`numero`,`fecha`) USING BTREE,
			  KEY `transaccion` (`transac`) USING BTREE,
			  KEY `numero` (`tipo_doc`,`numero`) USING BTREE
			) ENGINE=MyISAM AUTO_INCREMENT=6380 DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('smovizq');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
