<?php
class gecli extends Controller {

	var $url='finanzas/gecli/';
	var $titp='Gestion de cobranzas';
	var $tits='Gestion de cobranzas';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->load->helper('date');
		//$this->datasis->modulo_id('12C',1);
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'540','titulo'=>'Gestion de Cobranza','mensaje'=>'Gestion de Cobranza','panel'=>'CLIENTES','ejecutar'=>'finanzas/gecli','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>1100,'alto'=>750));
		redirect($this->url.'principal');
	}

	//******************************************************************
	//
	function principal(){
		$salida = '';

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();
		$grid1 = $param['grids'][0]['gridname'];

		$depgrids = '
		var grid1   = $("#newapi'.$grid1.'").jqGrid({
		ajaxGridOptions : {type:"POST"}
		,jsonReader : {root:"data", repeatitems: false}';

		if ($param['grids'][0]['onClick']) $depgrids .= "\n\t\t".$param['grids'][0]['onClick'];
		if ($param['grids'][0]['ondblClickRow']) $depgrids .= "\n\t\t".$param['grids'][0]['ondblClickRow'];

		$depgrids .= '
		'.$param['grids'][0]['table'].'
		})
		'.$param['grids'][0]['pager'].'
		';

		$mfecha = $this->datasis->dameval('SELECT CURDATE() ');

		$mSQL = "
		SELECT codbanc, CONCAT(banco, ' ',numcuent) nombre
		FROM banc WHERE activo='S' AND tbanco <> 'CAJ' ";
		$banco = $this->datasis->llenaopciones($mSQL, true, 'mbanco');
		$banco = str_replace('"',"'",$banco);

		$script = '<script type="text/javascript">
		$(function (){'.$depgrids;

		$script .= 'metecal("0","0");';
		
		$botonfac = '';
		if ($this->datasis->sidapuede('SFAC','INCLUIR%' )){
			$botonfac = '<td><button class="button bnegro" id=\'factura\'>CARGAR PEDIDO</button><button class="button" id=\'deposito\'>BUSCAR DEPOSITO</button></td>';
			$script .= '
			$("#factura").click( function(){
				window.open("'.site_url('ventas/pfac/cargar').'", "_blank", "width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)");
			});';

			$script .= '
			$("#deposito").click( function (){
				window.open(\''.site_url('reportes/ver/APROXDEP').'/\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
			});';

			$sfacforma=$this->datasis->traevalor('FORMATOSFAC');
			if(empty($sfacforma)) $sfacforma='descargar';

			$sfacforma =$this->datasis->traevalor('FORMATOSFAC','Especifica el metodo a ejecutar para descarga de formato de factura en Proteo Ej. descargartxt...');
			if(empty($sfacforma)) $sfacforma='descargar';
			$url = 'formatos/'.$sfacforma.'/FACTURA';
			$link_sfac='window.open(\''.site_url($url).'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');';

			//Agregar Factura
			$script .= '
				$("#fedita").dialog({
					autoOpen: false, height: 600, width: 870, modal: true, closeOnEscape: false,
					buttons: {
						"Guardar": function() {

							if($("#scliexp").dialog( "isOpen" )===true) {
								$("#scliexp").dialog("close");
							}
							if($("#df1").length > 0){
								$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
								var murl = $("#df1").attr("action");
								limpiavacio();
								$.ajax({
									type: "POST",
									dataType: "html",
									async: false,
									url: murl,
									data: $("#df1").serialize(),
									error: function (xhr, ajaxOptions, thrownError) {
										$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
									},
									success: function(r,s,x){
										try {
											var json = JSON.parse(r);
											if(json.status == "A"){
												if(json.manual == "N"){
													var id = json.pk.id;
													if(json.numero.substring(0,1) != "_" ){
														'.$link_sfac.'
													}
												}else{
													window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
												}
												var fnclose = $("#fedita").dialog("option", "beforeClose");
												$("#fedita").dialog("option", "beforeClose", null);
												$("#fedita").dialog("close");
												$("#fedita").dialog("option", "beforeClose", fnclose);
												return true;
											}else{
												apprise(json.mensaje);
												$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
											}
										}catch(e){
											$("#fedita").html(r);
											$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
										}
									}
								});
							}
						},
						"Cancelar": function() {
							$("#fedita").html("");
							var fnclose = $("#fedita").dialog("option", "beforeClose");
							$("#fedita").dialog("option", "beforeClose", null);
							$("#fedita").dialog("close");
							$("#fedita").dialog("option", "beforeClose", fnclose);
							if($("#scliexp").dialog( "isOpen" )===true) {
								$("#scliexp").dialog("close");
							}
						}
					},
					close: function() {
						$("#fedita").html("");
						if($("#scliexp").dialog( "isOpen" )===true) {
							$("#scliexp").dialog("close");
						}
						$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").show();
					},
					open: function() {
						$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
					},
					beforeClose: function(event, ui){
						return confirm("Seguro desea cerrar?");
					}
				});';
		} 
		else {
			$botonfac = '<td><button id=\'deposito\'>DEPOSITO?</button></td>';
			$script .= '
			$("#deposito").click( function (){
				window.open(\''.site_url('reportes/ver/APROXDEP').'/\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
			});';
		}


		$script .= '
		$("#fpccli").dialog({
			autoOpen: false, height: 500, width: 800, modal: true,
			buttons: {
				"Guardar": function(){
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
								if(json.status == "A"){
									var esapan = $("#clipro").length;
									$("#fpccli").dialog("close");
									$("#newapi'.$grid1.'").trigger("reloadGrid");
									if(!esapan){
										//window.open(\''.site_url($this->url.'smovprint').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
									}
									return true;
								}else{
									apprise(json.mensaje);
								}
							}catch(e){
								var prueba = r.indexOf("pre_EXITO",0);
								//alert(prueba);
								if( prueba !== -1){
									$("#newapi'.$grid1.'").trigger("reloadGrid");
									$("#fpccli").html("");
									$("#fpccli").dialog("close");
								} else {
									$("#fpccli").html(r);
								}
							}
						}
					})
				},
				"Cancelar": function() {
					$("#fpccli").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function(){
				$("#fpccli").html("");
			}
		});';


		$script .= '})';

		$script .= '
		function gecliadd(){
			var id     = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{

				$.post("'.site_url('finanzas/smov/pccli').'/"+id+"/create",
				function(data){
					$("#fpccli").html(data);
					$("#fpccli").dialog( "open" );
				})

			} else { 
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$script .= '
		function soloven(){
			alert("Hola");
		}';

		$script .= '
		function caledia(fecha){
			$.post("'.site_url('finanzas/gecli/ucale').'/"+fecha,
				function(data){
					$.prompt(data, {position: { width: 500 }});
				})
		}';

		//calcucale(date('Y'), date('m'))
		$script .= '
		function metecal(ano,mes){
			$.post("'.site_url('finanzas/gecli/calcucale').'/"+ano+"/"+mes,
				function(data){
					$("#prioridades").html(data);
				})
		}';
		//CLONATRIL 2 MG X 30 ROWE


		$script .= '
		function fedocta(id){
			window.open("'.site_url('finanzas/gecli/efectos').'/"+id, "_blank", "width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)");
		}';

		$script .= '</script>';

		$script .= '
		<style>
		.blinking{
			background:red;
			font-weight: bold;
			font-size:10pt;
			animation:blinkingText 1.2s infinite;
		}
		@keyframes blinkingText{
			0%{     color: #FFF;    }
			49%{    color: #FFF; }
			60%{    color: transparent; }
			99%{    color:transparent;  }
			100%{   color: #FFF;    }
		}

		.button {
			background-color: #4CAF50; /* Green */
			border: none;
			color: white;
			padding: 6px 16px;
			text-align: center;
			text-decoration: none;
			display: inline-block;
			font-size: 14px;
			margin: 2px 1px;
			cursor: pointer;
		}
		.bnegro {background-color: #3D607A;} 
		.bblanco {
			background-color: #EFEFEF;
			color:#3C5C74;
			font-size: 11px;
			padding: 3px 5px;
		} 
		.bverde {
			background-color: #4AAA4D;
			color:#FFFFFF;
			font-size: 11px;
			padding: 3px 5px;
		} 
		</style>';

		$salida .= "
		<table width='100%'>
			<tr>
				<td valign='top'>
					<table id='newapi".$grid1."' width='100%'></table>
					<div   id='pnewapi".$grid1."'></div>
				</td><td valign='top' width='450'>
					<table width='100%' align='center'>
						<tr>
							".$botonfac."
							<td style='text-align:center;'></td>
						</tr>
					</table>
					<div id='detalle' style='overflow:auto;border: 1px solid #ABA8A1;background: #FBFBFB;height:235px;width:100%;'>
						<p style='font-size:1.5em;text-align:center;'>Informaci&oacute;n del cliente</p>
					</div>
				</td>
			</tr>
			<tr>
				<td>
					<table style='width:100%;'>
						<tr>
							<td style='width:100%;background:#3D607A;color:#FFFFFF;font-size:10pt;text-align:center'><b>Comentario o acuerdo hablado</b></td>
						</tr><tr>
							<td><div id='conversa' style='overflow:auto;border: 1px solid #ABA8A1;background: #FBFBFB;height:220px;width:100%;'></div></td>
						</tr>
					</table>
				</td>
				<td>
					<table style='width:100%;'>
						<tr>
							<td style='width:100%;background:#3D607A;color:#FFFFFF;font-size:10pt;text-align:center'><b>Prioridades</b></td>
						</tr><tr>
							<td>
								<div id='prioridades' style='overflow:auto;border: 1px solid #ABA8A1;background: #FBFBFB;height:220px;width:100%;'>\n";

		$salida .= "
								</div>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		<div id='fedita' title='Facturar'></div>
		<div id='fpccli' title='Pre Cobro a Cliente'></div>
		";

		$data['content'] = $salida;
		$data['title']   = '<h1>Gestion de Cobranza</h1>';

		$data['head']    = style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= styledi('rapyd.css');
		$data['head']   .= style('calendar.css');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');

		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.floatnumber.js');
		$data['head']   .= script('plugins/jquery.maskedinput.min.js');
		$data['head']   .= script('jquery.plugin.js');
		$data['head']   .= script('jquery.timeentry.min.js');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= script('i18n/grid.locale-es.js');
		$data['head']   .= script('jquery.jqGrid.min.js');

		$data['script']  = $script;

		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Trae los pendiente
	function ucale($fecha){
		$fecavi = substr($fecha,6,2).'/'.substr($fecha,4,2).'/'.substr($fecha,0,4);
		$usuario = $this->db->escape($this->session->userdata('usuario'));
		$mSQL = 'SELECT a.*, b.nombre FROM ucale a JOIN scli b ON b.cliente=a.cod_cli WHERE a.usuario='.$usuario.' AND a.fecha="'.$fecha.'"';
		$query = $this->db->query($mSQL);
		$salida = '<h1>No hay compromisos para este dia'.$fecavi.'</h1>';
		if($query->num_rows()>0){
			$salida  = '<h1>Compromisos para el dia '.$fecavi.'</h1>';
			$salida .= '<table style="width:100%;border-collapse:collapse;padding:0px;" border="1">';
			$salida .= '<tr><th>Fecha</th><th>Cliente</th><th>Mensaje</th><th>H</th></tr>'."\n";
			foreach ($query->result() as $row){
				$salida .= '<tr><td>'.substr($row->estampa,0,10).'</td><td>'.$row->cod_cli.' '.$row->nombre.'</td><td>'.$row->mensaje.'</td><td>'.$row->hora.'</td></tr>'."\n";
			}
			$salida .= '</table>';
		}
		echo $salida;
	}

	//******************************************************************
	// Calcual el calendario para un fecha dada
	function calcucale( $ano=0, $mes=0 ){

		if ($ano == 0) $ano = date('Y');
		if ($mes == 0) $mes = date('m'); 

		$prefs['template'] = '
		{table_open}<table cellpadding="0" cellspacing="0" width="100%">{/table_open}
		{heading_row_start}<tr style="background:#CFCFCF;font-size:14px;">{/heading_row_start}
		{heading_previous_cell}<th><a href="{previous_url}">&lt;&lt;</a></th>{/heading_previous_cell}
		{heading_title_cell}<th colspan="{colspan}">{heading}</th>{/heading_title_cell}
		{heading_next_cell}<th><a href="{next_url}">&gt;&gt;</a></th>{/heading_next_cell}
		{heading_row_end}</tr>{/heading_row_end}
		{week_row_start}<tr>{/week_row_start}
		{week_day_cell}<td style="text-align:center;">{week_day}</td>{/week_day_cell}
		{week_row_end}</tr>{/week_row_end}
		{cal_row_start}<tr>{/cal_row_start}
		{cal_cell_start}<td class="calnor">{/cal_cell_start}
		{cal_cell_content}<div class="caldiv"><a href="#" {content}{day}</a></div>{/cal_cell_content}
		{cal_cell_content_today}<div ><a href="#" {content}{day}</a></div>{/cal_cell_content_today}
		{cal_cell_no_content}{day}{/cal_cell_no_content}
		{cal_cell_no_content_today}<div class="highlight">{day}</div>{/cal_cell_no_content_today}
		{cal_cell_blank}&nbsp;{/cal_cell_blank}
		{cal_cell_end}</td>{/cal_cell_end}
		{cal_row_end}</tr>{/cal_row_end}
		{table_close}</table>{/table_close}
		';

		$prefs['show_next_prev']  = TRUE;

		//class="caltodo" href="#" onclick="{content}"
		
		$nrodias = days_in_month($mes,$ano);
		$data = array();
		for( $i=1;$i<=$nrodias;$i++){
			$dia = $ano.$mes.str_pad($i,2,'0',STR_PAD_LEFT);
			if ( $i == date('d') )
				$data[$i] = 'class="calhoy" onclick="caledia(\''.$dia.'\')">';
			else {
				$usuario = $this->db->escape($this->session->userdata('usuario'));
				$mSQL = 'SELECT count(*) hay FROM ucale a JOIN scli b ON b.cliente=a.cod_cli WHERE a.usuario='.$usuario.' AND a.fecha="'.$dia.'"';
				$hay  = $this->datasis->dameval($mSQL);
				if ( $hay > 0)
					$data[$i] = 'class="calpen" onclick="caledia(\''.$dia.'\')">*';
				else
					$data[$i] = 'class="caltodo" onclick="caledia(\''.$dia.'\')">';


			}
		}
		$this->load->library('calendar',$prefs);
		echo $this->calendar->generate($ano, $mes, $data);
		
	}

	//******************************************************************
	//
	function gecliadd(){
		$data = array();
		$data['cliente']  = $this->input->post('cliente');
		$data['descrip']  = $this->input->post('descrip');
		$data['usuario']  = $this->session->userdata('usuario');
		$data['monto']    = $this->input->post('monto');
		$data['codbanc']  = $this->input->post('banco');
		$data['numero']   = $this->input->post('mnumero');
		$data['fbanco']   = human_to_dbdate($this->input->post('fecha'));
		$data['bancocli'] = $this->input->post('bancocli');

		$data['status']  = 'A';
		$mtipo = $this->input->post('tipo');
		if($mtipo == 'T')
			$data['tipo_op']  = 'NC';
		else
			$data['tipo_op']  = 'DE';

		$this->db->insert('gecli', $data);
		$this->db->query('UPDATE scli SET fechag=NOW() WHERE id='.$this->db->escape($data['cliente']));

		echo 'Registro Guardado';
	}


	//******************************************************************
	//
	//Definicion del Grid y la Forma
	function defgrid($deployed = false){
		$i = 1;

		$grid  = new $this->jqdatagrid;

		$grid->addField('fechag');
		$grid->label('Atendido');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 75,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'       => 'true',
			'editable'     => 'false',
			'width'        => 200,
			'edittype'     => "'text'",
		));

		$grid->addField('zona');
		$grid->label('Zona');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'     => 'false',
			'width'         => 100,
			'edittype'      => "'select'",
			'editoptions'   => '{ style:"width:210px" }',
			'stype'         => "'text'",
		));

		$grid->addField('todas');
		$grid->label('Fact.');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('vencida');
		$grid->label('Vencidas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('xvencer');
		$grid->label('Al d&iacute;a');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('saldo');
		$grid->label('Saldo');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => ($this->secu->essuper())? 'true' : 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('fecha');
		$grid->label('&Uacute;ltima');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('fecham');
		$grid->label('Primera');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('180');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(true);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(100);
		//$grid->setRowList('[]');
		$grid->setViewRecords(false);

		$grid->setShrinkToFit('false');
		$grid->setBarOptions('addfunc: gecliadd');

		$grid->setonSelectRow('
			function(id){
				var ret = $(grid1).jqGrid(\'getRowData\',id);
				$.ajax({
					url: "'.base_url().$this->url.'tabla/"+id,
					success: function(msg){ 
						$("#detalle").html(msg);
						if(msg.search("_mora")>=0){
							$.prompt("<h1>"+ret.nombre+"</h1><span style=\'align:center;font-size:18pt;\'><br>Este cliente presenta facturas Vencidas</span><br><br><span style=\'font-size:16pt;color:red;\'>Debe ponerse al dia para evitar una SUSPENSION </span>");
						}
					}
				});
				$.ajax({
					url: "'.base_url().$this->url.'sigue/"+id,
					success: function(msg){ $("#conversa").html(msg);}
				});
			},
			afterInsertRow:
			function(rid, aData, rowe){
				if(typeof aData.tipo_doc != "undefined"){
					if(aData.tipo_doc=="FC" || aData.tipo_doc=="ND" || aData.tipo_doc=="GI"){
						if(Number(aData.monto) >  Number(aData.abonos)){
							$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#FF0000" });
						}else{
							$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#0000CD" });
						}
					}
				}
			}
		');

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
		$grid     = $this->jqdatagrid;
		$sidx     = $this->input->post('sidx');
		$sord     = $this->input->post('sord');
		$page     = $this->input->post('page');
		$rows     = $this->input->post('rows');
		$buscar   = $this->input->post('_search');
		$cod_cli  = $this->input->post('cod_cli');
		$nombre   = $this->input->post('nombre');
		$vendedor = $this->input->post('vendedor');
		$zona     = $this->input->post('zona');
		$vencida  = $this->input->post('vencida');
		$ultima   = $this->input->post('fecha');

		$mSQL = "
		SELECT b.id, a.cod_cli, b.nombre,  MAX(IF(d.tipo_doc='F',d.fecha,0)) fecha, b.vendedor, b.cobrador, CONCAT(b.zona,' ',c.nombre) zona,
			MIN(IF(d.tipo_doc='F',d.fecha,0)) fecham, b.fechag,
			COUNT(IF( a.tipo_doc IN ('FC','ND') AND a.monto<>a.abonos, 1, NULL)) todas,
			COUNT(IF( a.tipo_doc IN ('FC','ND') AND a.monto<>a.abonos AND COALESCE(DATE_ADD(d.entregado, INTERVAL DATEDIFF(d.vence,d.fecha) DAY), a.vence) <= CURDATE(),1,NULL)) vencida,
			SUM(  IF( a.tipo_doc IN ('FC','ND') AND a.monto<>a.abonos AND COALESCE(DATE_ADD(d.entregado, INTERVAL DATEDIFF(d.vence,d.fecha) DAY), a.vence) > CURDATE(),1,0)) xvencer,
			SUM(monto*IF(a.tipo_doc IN ('AN', 'NC', 'AB'),-1,1)) AS saldo
		FROM smov AS a
		JOIN scli AS b ON a.cod_cli=b.cliente
		JOIN zona AS c ON b.zona = c.codigo
		LEFT JOIN sfac AS d ON d.transac = a.transac AND a.numero = a.numero
		JOIN grcl AS e ON b.grupo = e.grupo  
		WHERE e.privado='N' AND a.cod_cli NOT IN ('REIVA','IVA','RETEN') AND a.transac > 0
		AND a.tipo_doc NOT IN ( 'XX' ) 
		";

		if($buscar == 'true'){
			if($cod_cli){
				$campo = $this->db->escape(str_replace('*','%',$cod_cli.'%'));
				$mSQL .= " AND a.cod_cli LIKE ${campo} ";
			}
			if($nombre){
				$campo = $this->db->escape(str_replace('*','%',$nombre.'%'));
				$mSQL .= " AND b.nombre LIKE ${campo} ";
			}
			if($vendedor){
				$campo = $this->db->escape(str_replace('*','%',$vendedor.'%'));
				$mSQL .= " AND b.vendedor LIKE ${campo} ";
			}
			if($zona){
				$campo = $this->db->escape(str_replace('*','%',$zona.'%'));
				$mSQL .= " AND b.zona LIKE ${campo} ";
			}
		}

		$mSQL .= " GROUP BY a.cod_cli ";

		if($buscar == 'true'){
			if ($ultima) $mSQL .= " AND fecha='".$ultima."'";
		}

		if($buscar == 'true' && $vencida <> ''){
			if($vencida){
				if(substr($vencida,0,1) == '>' || substr($vencida,0,1) == '<' || substr($vencida,0,1) == '='){
					$oper = '';
				}else{
					$oper = '=';
				}
				$mSQL .= " AND vencida  ${oper} ${vencida} ";
			}
			if($vencida == '0'){
				$mSQL .= " AND vencida = ${vencida} ";
			}
		}

		if(!empty($sidx)) $mSQL .= " ORDER BY ${sidx} ${sord}";
		
		if($buscar == 'true'){
			$response = $grid->getDataSimple($mSQL);
			$rs = $grid->jsonresult( $response);
			echo $rs;
			}
	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$dbid   = $this->db->escape($id);
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo '';
			return '';
		}elseif($oper == 'edit'){
			$posibles=array('maqfiscal','nroex','nfiscal','vendedor');
			if($this->secu->essuper()){ $posibles[]='abonos'; }
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}
			if(isset($data['abonos'])){
				$monto =  $this->datasis->dameval("SELECT monto FROM smov WHERE id=${dbid}");
				$data['abonos'] = abs($data['abonos']);
				if($data['abonos'] > $monto ) $data['abonos'] = $monto;
			}
			$this->db->where('id', $id);
			$this->db->update('smov', $data);
			return 'Movimiento Modificado';
		}elseif($oper == 'del'){
			return 'Deshabilidado';
		}
	}

	//******************************************************************
	// Efectos por cobrar
	function efectos(){
		$id     = $this->uri->segment($this->uri->total_segments());
		$this->_efectos($id);
	}

	//******************************************************************
	// Efectos por cobrar desde Pedidos
	function efectosped(){
		$ped  = $this->uri->segment($this->uri->total_segments());
		$id   = $this->datasis->dameval('SELECT b.id FROM pfac a JOIN scli b ON a.cod_cli=b.cliente WHERE a.id='.$this->db->escape($ped));
		$this->_efectos($id);
	}
	
	//******************************************************************
	// Efectos por cobrar
	function _efectos($id){
		$dbid   = $this->db->escape($id);
		$saldoe = 0;
		$salida = ""; 
		$script = "
<script>
function enviaedo(cliente){
	$.post('".site_url('finanzas/smov/mailedo')."/'+cliente);
	alert('Estado de Cuenta Enviado al Cliente');
}
function limitecli(cliente){
	$.post('".site_url('ventas/scli/creditoedit/modify')."/'+cliente, function(data){
		$('#feditcr').html(data);
		$('#feditcr').dialog({height: 430, width: 500});
		$('#feditcr').dialog( 'open' );
	});
}
function fconsulta(transac){
	window.open('".site_url('ventas/sfac/dataedit/show')."/'+transac, '_blank', 'width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
}

$(function() {
	$('#feditcr').dialog({
		autoOpen: false, height: 500, width: 750, modal: true,
		buttons: {
			'Guardar': function(){
				var murl = $('#df1').attr('action');
				$.ajax({
					type: 'POST', dataType: 'html', async: false,
					url: murl,
					data: $('#df1').serialize(),
					success: function(r,s,x){
						if(r.length == 0){
							$.prompt('Cambio Guardado');
							$('#feditcr').dialog( 'close' );
							return true;
						}else{
							$('#feditcr').html(r);
						}
					}
			})},
			'Cancelar': function(){
				$('#feditcr').html('');
				$(this).dialog('close');
			}
		},
		close: function(){
			$('#feditcr').html('');
		}
	});
});

</script>
";
		
		$scli = $this->datasis->damerow("SELECT * FROM scli WHERE id=${dbid}");
		if(empty($scli)){
			echo 'Cliente no encontrado';
			return;
		}

		$td1 = "<table align='center' style='font-size:10pt;width:95%;border-collapse:collapse;padding:0px;'>\n";

		$mSQL = "
		SELECT a.cod_cli, a.tipo_doc, a.fecha, a.transac, a.monto, a.impuesto, a.numero, a.vence, IF(d.factura IS NULL, 'N',IF(e.operacion = 'C','C','S')) recla,
			   a.abonos, b.cliente, b.nombre, DATEDIFF(CURDATE(),a.vence) AS dv, b.rifci, a.id,
			   (monto)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS monto2, (a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldo, (a.montod-a.abonosd)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldod,
			   (a.vence < curdate())*(a.tipo_doc IN ('FC','ND')) vencida, DATEDIFF( curdate(),a.vence) dias, a.transac, c.entregado
		FROM      smov  a 
		JOIN      scli  b ON a.cod_cli=b.cliente 
		LEFT JOIN sfac  c ON a.transac = c.transac AND a.numero = c.numero
		LEFT JOIN itrecla d ON c.numero = d.factura
		LEFT JOIN recla   e ON d.numero = e.numero
		WHERE a.abonos<>a.monto AND a.tipo_doc IN ('AN','FC','ND','GI','NC') AND b.id=${dbid} 
		GROUP BY c.numero
		ORDER BY vence";

		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= '<caption style="background-color:#21538B;color:#FFFFFF;font-size:16pt;font-weight:bold">('.$scli['cliente'].') '.$scli['nombre'].'  '.$scli['ciudad1'].'</caption>';
			$salida .= "
			<tr bgcolor='#E7E3E7'>
				<td align='center'>N&uacute;mero</td>
				<td align='center'>Reclamo</td>
				<td align='center'>Fecha</td>
				<td align='center'>Entregado</td>
				<td align='center'>Vence</td>
				<td align='center'>Dias</td>
				<td align='center'>Monto</td>
				<td align='center'>Iva</td>
				<td align='center'>Aplicado</td>
				<td align='center'>Saldo</td>
				<td align='center'>Total a Pagar Bs</td>
				<td align='center'>Total a Pagar $</td>
			</tr>";

			$saldot  = 0;  // Saldo Total
			$saldotd  = 0;  // Saldo Total en Dolares
			$saldoi  = 0;  // Saldo Impuesto
			$saldos  = 0;  // Saldo sub total
			$saldoa  = 0;  // Saldo abonado
			$saldoad  = 0;  // Saldo abonado Dolar
			$saldov  = 0;  // Saldo Vencido
			$saldovd = 0;  // Saldo Vencido en $
			$facvea  = 0;  // Saldo de anticipos o NC por aplicar
			$sactua  = 0;  // Saldo Actualizado al cambio
			$vencida = 0;

			foreach ($query->result_array() as $row){
				$titu   = 'Factura no Vencida ';
				$color  = "#FFFFFF";
				$color1 = "#FFFFFF";
				$actual = $this->datasis->saldocli($row['id']);
				$emidolar = $this->datasis->tasafecha($row['fecha']);

				if($row['tipo_doc'] <> 'FC' ){  //Verde
					$color   = "#04F1C3";
					$color1  = "#10C29F";
					$saldoe += $row['saldo'];
					$titu    = 'Otros movimientos ';
				}

				$salida .= '<tr style="background-color:'.$color.'" title="'.$titu.'">'."\n";

				$sfacid = $this->datasis->dameval('SELECT id FROM sfac WHERE transac="'.$row['transac'].'"');
				$link = '';
				if ( $sfacid > 0 ){
					if ( $row['dias'] >= 0 )
						$link = "onclick='fconsulta(".$sfacid.")' style='cursor: pointer;background-color:#FF0000;color:#FFFFFF;text-align:center;'";
					else
						$link = "onclick='fconsulta(".$sfacid.")' style='cursor: pointer;text-align:center;'";
				}
				$salida .= '<td '.$link.'>'.$row['tipo_doc'].$row['numero'].'</td>'."\n";
				if($row['recla'] == 'S'){
					$salida .= '<td align=\'center\' style="background-color: yellow'.'"><b>'.$row['recla'].'</b></td>'."\n";
				}elseif($row['recla'] == 'N'){
					$salida .= '<td align=\'center\' style="background-color: white'.'"><b>'.$row['recla'].'</b></td>'."\n";
				}else{
					$salida .= '<td align=\'center\' style="background-color: #338bff'.'"><b>'.$row['recla'].'</b></td>'."\n";
				}
				$salida .= '<td align="center">'.dbdate_to_human($row['fecha']).  '</td>'."\n";
				$salida .= '<td align="center">'.dbdate_to_human($row['entregado']).  '</td>'."\n";
				$salida .= '<td align="center">'.dbdate_to_human($row['vence']).'</td>'."\n";
				$salida .= '<td align="center">'.$row['dias'].'</td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['monto']).'</b></td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['impuesto']).'</b></td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['abonos']).'</b></td>'."\n";
				if ( $row['dias'] >= 0 ){
					$salida .= '<td align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:#FF0000;color:#FFFFFF;"><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";
				} else {
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";


				}


				$salida .= '</tr>'."\n";
				$saldot  += $row['saldo'];
				$saldotd  += $row['saldo']/$emidolar;
				$saldoi  += $row['impuesto'];
				$sactua  += $actual;
				
				$vencida += $row['vencida'];
				if ( $row['vencida'] == 1) {
					$saldov += $row['saldo']; 
					$saldovd += $row['saldo']/$emidolar;
				}
				if ($row['tipo_doc']=='AN' || $row['tipo_doc'] == 'NC') {
					$saldoa += $row['saldo']; 
					$saldoad += $row['saldo']/$emidolar;
				}
				
			}
			if ( $saldot > 0 ){
				if( $scli['tiva'] == 'E' ){
					$salida .= '<tr style="background-color:#8F8F8F;">'."\n";
					$salida .= '
					<td  colspan="6" style="background-color:#21538B;color:#FFFFFF;font-size:10pt;text-align:center;font-weight:bold;">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Disponible: '.nformat($scli['limite']-$saldot).'</td>
					<td colspan="3"  style="background-color:#21538B;color:#FFFFFF;font-size:12pt;text-align:right; font-weight:bold;"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td              style="background-color:#21538B;color:#FFFFFF;font-size:12pt;text-align:right;font-weight:bold;"><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:12pt;text-align:right;font-weight:bold;"><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				} else {
					$salida .= '<tr style="background-color:#21538B;font-size:14px;">'."\n";
					$salida .= '
					<td colspan="6" style="background-color:#21538B;color:#FFFFFF;font-size:10pt;text-align:center;font-weight:bold;">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Cred. Disponible: <b>'.nformat($scli['limite']-$saldot).'</b></td>
					<td colspan="4" style="background-color:#21538B;color:#FFFFFF;font-size:12pt;text-align:right; font-weight:bold;"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td             style="background-color:#21538B;color:#FFFFFF;font-size:12pt;text-align:right; font-weight:bold;"><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:12pt;text-align:right; font-weight:bold;"><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				}
			}
			$salida .= '</table>'."\n";

			$salida .= "<table align='center' style='font-size:10pt;width:95%;border-collapse:collapse;padding:0px;'><tr><td width='70%'>\n";
			$salida .= '<table style="border-collapse:collapse;padding:0px;">'."\n";
			$salida .= '<tr><td>Direccion:</td><td style="font-size:10px;">'.$this->datasis->us_ascii2html($scli['dire11'].' '.$scli['dire12']).'</td>'."\n</tr>\n";

			if($this->datasis->puede_proteo('sclilimite','SCLIOTR')){
				$salida .= '
				<tr>
					<td>Email:</td>
					<td>
						'.$scli['email'].' <button onclick="enviaedo('.$scli['id'].')">Enviar por correo</button>
						<button onclick="limitecli('.$scli['id'].')">Cambiar Limite</button>
					</td>
				</tr>'."\n";
			}else{
				$salida .= '<tr><td>Email:</td><td>'.$scli['email'].' <button onclick="enviaedo('.$scli['id'].')">Enviar por correo</button></td></tr>'."\n";
			}

			$salida .= '<tr><td>Contribuyente:</td><td>'."\n";
			$salida .= ($scli['tiva']=='E') ? '<b style="color:red;">&nbsp;**ESPECIAL**&nbsp;</b>':'ORDINARIO';
			$salida .= '</td>'."\n</tr>\n";

			$salida .= '<tr><td>Vencidas:</td><td> '.$vencida.' Facturas por un  Monto de Bs. '.nformat($saldov).' / $. '.nformat($saldovd).'</td>'."\n</tr>\n";

			$salida .= "</table>\n</td><td>\n";


			$td1 = "<table align='center' style='font-size:10pt;width:100%;border-collapse:collapse;padding:0px;'>\n";
			$salida .= $td1;

			$salida .= "<tr style='background-color:#EAEAEA;'>\n";
			$salida .= '<td><b>Sub Total: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoi).'</b></td>'."\n";
			$salida .= '</tr>'."\n";

			$salida .= '<tr>'."\n";
			$salida .= '<td><b>I.V.A.: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldoi).'</b></td>'."\n";
			$salida .= '</tr>';

			$salida .= "<tr style='background-color:#EAEAEA;'>\n";
			$salida .= '<td><b>Saldo Total: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoa).'</b></td>'."\n";
			$salida .= '</tr>'."\n";

			if ( $scli['tiva'] == 'E'){
				$salida .= '<tr>'."\n";
				$salida .= '<td><b>Retenciones: </b></td>'."\n";
				$salida .= '<td style="text-align:right;"><b>'.nformat($saldoi*0.75).'</b></td>'."\n";
				$salida .= '</tr>'."\n";
				$salida .= "<tr style='background-color:#EAEAEA;'>\n";
				$salida .= '<td><b>Monto Neto: </b></td>'."\n";
				$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoi*0.75).'</b></td>'."\n";
				$salida .= '</tr>'."\n";
			}
			$salida .= '</table></td></tr>'."\n";

			if ( $vencida > 0 ) {
				$salida .= "<tr><td colspan='2'>\n";
				$salida .= "<table align='center' style='font-size:10pt;width:95%;border-collapse:collapse;padding:0px;'>\n";
				$salida .= '<caption style="background-color:#F60505;color:#FFFFFF;font-size:16pt;font-weight:bold">CLIENTE PRESENTA MOROSIDAD</caption>'."\n";
				$salida .= '
				<tr>
					<td style="background-color:#F60505;color:#FFFFFF;font-size:16pt;font-weight:bold;text-align:center;">';
				$salida .= 'Tiene '.$vencida.' efectos vencidos por un <br> Monto de Bs. '.nformat($saldov).' (Act. '.nformat($sactua).') / $'.nformat($saldovd)."\n";
				$salida .= "</table>\n";
			}
			$salida .= "\n</table>\n";
			$salida .= '<div id="feditcr" title="Cambia Limite de Credito"></div>';
		} else {
			$salida .= '<h1>No hay efectos que mostrar</h1>';
		}
		//Historico de Aumentos
		$dbcod_cli = $this->db->escape($scli['cliente']);
		$mSQL = '
		SELECT cod_cli, mes, solmes, nombre, numero, max(fecha) fecha, entregado, pagada, vence, DATEDIFF(vence,entregado) promo, SUM(fact) fact, SUM(compmes) compmes, SUM(limite) limite, SUM(positivo) positivo, SUM(negativo) negativo, SUM(pendiente) pendiente, motivo 
		FROM ( ';

		$mSQL .= '
			SELECT a.cod_cli, EXTRACT(YEAR_MONTH FROM a.fecha) mes, CONCAT(MONTH(a.fecha),"/", YEAR(a.fecha)) solmes, a.numero, c.nombre, a.fecha, a.entregado, a.pagada, b.vence, count(*) fact, max(totals) maxima, sum(totals) compmes, 0 limite, AVG(datediff(b.vence,a.pagada)) positivo, 0 negativo, 0 pendiente, "" motivo
			FROM sfac a 
			JOIN smov b ON a.transac = b.transac 
			JOIN scli c ON a.cod_cli = c.cliente 
			WHERE a.pagada IS NOT NULL AND a.entregado>0 AND datediff(b.vence,a.pagada)>=0 AND a.tipo_doc = "F" AND a.fecha >= ADDDATE(curdate(),-90) AND a.cod_cli='.$dbcod_cli.' 
			GROUP BY a.cod_cli, EXTRACT(YEAR_MONTH FROM a.fecha) ';

		$mSQL .= '
			UNION ALL 
			SELECT a.cod_cli, EXTRACT(YEAR_MONTH FROM a.fecha) mes, CONCAT(MONTH(a.fecha),"/", YEAR(a.fecha)) solmes, a.numero, c.nombre, a.fecha, a.entregado, a.pagada, b.vence, count(*) fact, max(totals) maxima, sum(totals) compmes, 0 limite, 0 positivo, AVG(datediff(b.vence,a.pagada)) negativo, 0 pendiente, "" motivo 
			FROM sfac a 
			JOIN smov b ON a.transac = b.transac 
			JOIN scli c ON a.cod_cli = c.cliente 
			WHERE a.pagada IS NOT NULL AND a.entregado>0 AND datediff(b.vence,a.pagada)<0 AND a.tipo_doc = "F" AND a.fecha >= ADDDATE(curdate(),-90) AND a.cod_cli='.$dbcod_cli.' 
			GROUP BY a.cod_cli, EXTRACT(YEAR_MONTH FROM a.fecha) ';

		$mSQL .= '
			UNION ALL 
			SELECT a.cod_cli, EXTRACT(YEAR_MONTH FROM a.fecha) mes, CONCAT(MONTH(a.fecha),"/", YEAR(a.fecha)) solmes, a.numero, c.nombre, a.fecha, a.entregado, a.pagada, b.vence, count(*) fact, max(totals) maxima, sum(totals) compmes, 0 limite, 0 positivo, 0 negativo, AVG(datediff(b.vence,curdate())) pendiente, "" motivo
			FROM sfac a 
			JOIN smov b ON a.transac = b.transac 
			JOIN scli c ON a.cod_cli = c.cliente 
			WHERE a.pagada IS NULL AND a.entregado>0 AND a.tipo_doc = "F" AND a.fecha >= ADDDATE(curdate(),-90) AND a.cod_cli='.$dbcod_cli.' 
			GROUP BY a.cod_cli, EXTRACT(YEAR_MONTH FROM a.fecha) ';

		$mSQL .= '
			UNION ALL 
			SELECT a.cliente, EXTRACT(YEAR_MONTH FROM a.estampa ) mes, CONCAT(MONTH(a.estampa),"/", YEAR(a.estampa)) solmes, CONCAT(MID(a.estampa,1,4),MID(a.estampa,6,2),MID(a.estampa,9,2)) numero, b.nombre, a.estampa, NULL, NULL, NULL, 0, 0 maxima, 0 compmes, AVG(a.limite) limite, 0 positivo, 0 negativo, 0 pendiente, a.motivo 
			FROM sclibitalimit a 
			JOIN scli b ON a.cliente = b.cliente 
			WHERE a.estampa >= ADDDATE(curdate(),-90) AND a.cliente='.$dbcod_cli.' 
			GROUP BY a.cliente, EXTRACT(YEAR_MONTH FROM a.estampa) ';

		$mSQL .= '
		) jj GROUP BY cod_cli, fecha 		
		';

		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= '<br>'.$td1;
			$salida .= '<caption style="background-color:#21538B;color:#FFFFFF;font-size:16pt;font-weight:bold">Movimiento en los ultimos 3 meses</caption>';
			$salida .= "
			<tr bgcolor='#E7E3E7'>
				<td style='text-align:center;width:60pt;'>Mes</td>
				<td style='text-align:center;width:40pt;'>Fact.</td>
				<td align='center'>Monto</td>
				<td align='center'>Limite</td>
				<td align='center'>P.Pago</td>
				<td align='center'>Mora</td>
				<td align='center'>Actual</td>
			</tr>";
			foreach ($query->result_array() as $row){
				if ($row['limite'] > 0)
					$salida .= '<tr style="background:#DDD227;">';
				else
					$salida .= '<tr>';
				
				$salida .= '<td style="text-align:center;">'.$row['solmes'].'</td>'."\n";
				if ($row['fact'] == 0)
					$salida .= '<td align="center">&nbsp;</td>'."\n";
				else
					$salida .= '<td align="center">'.trim($row['fact']).'</td>'."\n";

				if ($row['compmes'] == 0)
					$salida .= '<td align="right" >&nbsp;</td>'."\n";
				else
					$salida .= '<td align="right" >'.nformat($row['compmes']).  '</td>'."\n";
				if ($row['limite'] == 0)
					$salida .= '<td align="right" >&nbsp;</td>'."\n";
				else
					$salida .= '<td align="right" >'.nformat($row['limite']).   '</td>'."\n";
				
				if ($row['positivo'] == 0)
					$salida .= '<td align="right" >&nbsp</td>'."\n";
				else
					$salida .= '<td align="right" >'.nformat($row['positivo']). '</td>'."\n";

				if ($row['negativo'] == 0)
					$salida .= '<td align="right" >&nbsp;</td>'."\n";
				else
					$salida .= '<td align="right" >'.nformat($row['negativo']). '</td>'."\n";

				if ($row['pendiente'] == 0)
					$salida .= '<td align="right" >&nbsp;</td>'."\n";
				else
					$salida .= '<td align="right" >'.nformat($row['pendiente']).'</td>'."\n";

				$salida .= '</tr>'."\n";

				if ($row['limite'] > 0 && $row['motivo'] <> ''){
					$salida .= '<tr style="background:#F7ED56;">';
					$salida .= '<td></td><td colspan="6" align="center" >'.$row['motivo'].'</td>'."\n";
					$salida .= '</tr>'."\n";
				}

			}
			$salida .= "</table>\n";

		}

		$salida .= "\n";
		$titulo1  = $this->datasis->traevalor('TITULO1');
		$data['content'] = $salida;
		$data['title']   = heading($titulo1.'&nbsp;&nbsp;|&nbsp;&nbsp;Efectos Pendientes');
		$data['style']   = style('impromptu/default.css');
		//$data['style']  .= style('rapyd.css');
		$data['style']  .= styledi('ventanas.css');
		$data['style']  .= style('themes/proteo/proteo.css');
		$data['style']  .= style('themes/darkness/darkness.css');
		$data['style']  .= style('themes/anexos1/anexos1.css');

		$data['script']  = script('jquery-min.js');
		$data['script'] .= script('jquery-migrate-min.js');
		$data['script'] .= script('plugins/jquery.numeric.pack.js');
		$data['script'] .= script('plugins/jquery.floatnumber.js');
		$data['script'] .= script('plugins/jquery.blockUI.js');
		$data['script'] .= script('jquery-ui.custom.min.js');
		$data['script'] .= script('jquery-impromptu.js');
		$data['script'] .= $script;

		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);

	}

	//******************************************************************
	//
	function tabla(){
		$id  = $this->uri->segment($this->uri->total_segments());
		$dbid= $this->db->escape($id);

		$scli = $this->datasis->damerow("SELECT * FROM scli WHERE id=${dbid}");
		if(empty($scli)){
			echo 'Registro no encontrado';
			return '';
		}
		$estado = $this->datasis->dameval('SELECT entidad FROM estado WHERE codigo='.$scli['estado']);

		if( $scli['tiva'] == 'E' ){
			$salida = "
			<table style='width:100%;border: 1px solid #C9C9C9;border-collapse:collapse;padding:0px;color:#2E6E9E;'>
				<tr><td>C&oacute;digo:</td><td><b>".$scli['cliente']. "</b> <span class='blinking'  style='color:white;background:#000000;'>&nbsp;&nbsp;**ESPECIAL** </span> &nbsp;&nbsp;&nbsp;&nbsp;<button class='button bverde'  onclick='fedocta(".$scli['id'].")'>Efectos Pendientes</button></td></tr>
			";
		} else {
			$salida = "
			<table style='width:100%;border: 1px solid #C9C9C9;border-collapse:collapse;padding:0px;color:#2E6E9E;'>
				<tr><td>C&oacute;digo:</td><td><b>".$scli['cliente']. "</b><button class='button bblanco' onclick='fedocta(".$scli['id'].")'>Edo/Cuenta</button></td></tr>
			";
		}
		$salida .= "
			<tr><td>Contacto:</td> <td><b>".$scli['contacto']."</b> Telf: <b>".$scli['telefono'].' '.$scli['telefon2']."</b></td></tr>
			<tr><td>Ciudad/Edo.:</td>   <td><b>".$scli['ciudad1']. "/".$estado."</b></td></tr>
		</table>";

		$cod_cli   = $scli['cliente'];
		$dbcod_cli = $this->db->escape($cod_cli);

		$td1 = "<table style='font-size:10pt;width:100%;border-collapse:collapse;padding:0px;'>\n";

		// Movimientos en SMOV
		$mSQL = " SELECT * FROM
		(SELECT a.tipo_doc, a.numero, a.monto, a.fecha, COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence,b.fecha) DAY), a.vence) vence, (coalesce(b.entregado,0)+0=0) tentre, b.entregado, a.abonos, a.monto - a.abonos saldo, (COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence,b.fecha) DAY), a.vence) < curdate()) vencida, (a.monto*0.13 > a.monto-a.abonos ) tuche, a.impuesto,
			   DATEDIFF(CURDATE(),COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence,b.fecha) DAY), a.vence)) dias, IF(e.factura IS NULL, 'N',IF(f.operacion = 'C','C','S')) recla
			FROM smov a 
			JOIN sfac b ON a.transac=b.transac AND a.numero=b.numero
			JOIN scli c ON a.cod_cli = c.cliente
			JOIN zona d ON c.zona = d.codigo
			LEFT JOIN itrecla e ON b.numero = e.factura
			LEFT JOIN recla   f ON e.numero = f.numero
			WHERE d.cobrador<>'' AND a.monto<>a.abonos AND a.tipo_doc = 'FC' AND a.cod_cli = ${dbcod_cli} 
		UNION ALL
		SELECT a.tipo_doc, a.numero, a.monto, a.fecha, a.vence vence, a.fecha tentre, a.fecha entregado, a.abonos, a.monto - a.abonos saldo, (a.vence < curdate()) vencida, (a.monto*0.13 > a.monto-a.abonos ) tuche, a.impuesto, 0 dias, IF(e.factura IS NULL, 'N',IF(f.operacion = 'C','C','S')) recla
			FROM smov a 
			JOIN scli c ON a.cod_cli = c.cliente
			JOIN zona d ON c.zona = d.codigo
			LEFT JOIN itrecla e ON a.numero = e.factura
			LEFT JOIN recla   f ON e.numero = f.numero
			WHERE d.cobrador<>'' AND ABS(a.monto-a.abonos)>1 AND a.tipo_doc='ND' AND a.cod_cli = ${dbcod_cli} 
		UNION ALL
		SELECT a.tipo_doc, a.numero, -a.monto, a.fecha, a.vence vence, a.fecha tentre, a.fecha entregado, -a.abonos, -(a.monto - a.abonos) saldo, 0 vencida, -(a.monto*0.13 > a.monto-a.abonos ) tuche, -a.impuesto, 0 dias, IF(e.factura IS NULL, 'N',IF(f.operacion = 'C','C','S')) recla
			FROM smov a 
			JOIN scli c ON a.cod_cli = c.cliente
			JOIN zona d ON c.zona = d.codigo
			LEFT JOIN itrecla e ON a.numero = e.factura
			LEFT JOIN recla   f ON e.numero = f.numero
			WHERE d.cobrador<>'' AND ABS(a.monto-a.abonos)>1 AND a.tipo_doc IN ('NC','AN') AND a.cod_cli = ${dbcod_cli} )aa
		GROUP BY numero
		ORDER BY entregado, tipo_doc, numero ";
		$query = $this->db->query($mSQL);
		$saldo  = 0;

		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= '<caption style="border:1px solid #3B5C75;color:#3B5C75;font-size:10pt;font-weight:bold;">Facturas Pendientes</caption>';
			$salida .= "<tr style='background:#e7e3e7;font-size:8pt;'><td>N&uacute;mero</td><td>En reclamo</td><td align='center'>Fecha</td><td align='center'>Vence</td><td align='center'>Iva</td><td align='center'>Saldo</td></tr>";
			$saldov  = 0;
			$saldovd  = 0;
			$saldot  = 0;
			$saldoe  = 0;
			$facven  = 0;
			$saldiva = 0;
			foreach ($query->result_array() as $row){
				$titu  = 'Factura no Vencida ';
				$color = "#FFFFFF";

				if($row['vencida']){   // Rojo
					$color = "#FCC4C4";
					$saldov  += $row['saldo'];
					$saldovd  = 0;
					$titu = 'Factura Vencida ';
					$facven++;
				}
				if($row['tentre'] > 0 ){  //Amarillo
					$color = "#F9F7AE";
					$saldoe  += $row['saldo'];
					$titu = 'Factura No entregada ';
				}
				$color1  = $color;
				if($row['tuche'] > 0 ){  //Verde
					$color1 = "#B8F8B8";
					$saldoe  += $row['saldo'];
					if ($row['impuesto'] > 0){
						if ( ABS($row['impuesto']*0.75-$row['saldo']) < 1 )
							$titu .= ', Retencion no Aplicada: '.nformat($row['impuesto']*0.75);
						else
							$titu .= ', saldo diferente a la retencion: '.nformat($row['impuesto']*0.75);
					} else
						$titu .= ', saldo pendiente: '.nformat($row['saldo']);
				}

				if($row['tipo_doc'] <> 'FC' ){  //Verde
					$color   = "#04F1C3";
					$color1  = "#10C29F";
					$saldoe += $row['saldo'];
					$titu    = 'Otros movimientos ';
				}


				$salida .= '<tr style="background-color:'.$color.'" title="'.$titu.'">';
				$salida .= '<td align="center">'.$row['tipo_doc'].$row['numero'].'</td>';
				if($row['recla'] == 'S'){
					$salida .= '<td align="center" style="background-color:yellow">'.$row['recla'].'</td>';
				}elseif($row['recla'] == 'N'){
					$salida .= '<td align="center">'.$row['recla'].'</td>';
				}elseif($row['recla'] == 'C'){
					$salida .= '<td align="center" style="background-color:#338bff">'.$row['recla'].'</td>';
				}
				$salida .= '<td align="center">'.substr(dbdate_to_human($row['fecha']),0,6).substr(dbdate_to_human($row['fecha']),8,2).'</td>';
				if ($row['dias']<= 0 && $row['dias']+3 >= 0 && $row['tipo_doc'] == 'FC' )
					$salida .= '<td style="text-align:center;background:#008000;color:#FFFF00;"><b>'.substr(dbdate_to_human($row['vence']),0,6).substr(dbdate_to_human($row['vence']),8,2).'</b></td>';
				else
					$salida .= '<td align="center">'.substr(dbdate_to_human($row['vence']),0,6).substr(dbdate_to_human($row['vence']),8,2).'</td>';

				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['impuesto']).'</b></td>';
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['saldo']).'</b></td>';
				$salida .= '</tr>';
				$saldot  += $row['saldo'];
				$saldiva += $row['impuesto'];
			}
			if ( $saldot > 0 ){
				if( $scli['tiva'] == 'E' ){
					$salida .= '<tr style="background-color:#8F8F8F;">';
					$salida .= '<td colspan="6" style="background-color:#3B5C75;color:#FFFFFF;font-size:10pt;text-align:right;font-weight:bold;"><b>Total: '.nformat($saldot).'<b></td>';
					$salida .= '</tr>';
				} else {
					$salida .= '<tr style="background-color:#8F8F8F;">';
					$salida .= '<td colspan="6" style="background-color:#3B5C75;color:#FFFFFF;font-size:10pt;text-align:right;font-weight:bold;"><b>Total: '.nformat($saldot).'<b></td>';
					$salida .= '</tr>';
				}
			}
			$salida .= '</table>';
			if($saldov>0){
				$salida = '<div id="_mora" style="background:#FF0000;color:white;"><b>Cliente en Mora</b></div>'.$salida;
			} else $salida = '<div style="background:#00FF0A;">Cliente al dia</div>'.$salida;

		}
		echo $salida;
	}

	//******************************************************************
	//
	function sigue(){
		$id     = $this->uri->segment($this->uri->total_segments());
		$dbid   = $this->db->escape($id);
		$salida = '';
		$row = $this->datasis->damerow("SELECT * FROM scli WHERE id=${dbid}");
		if(empty($row)){
			echo 'Cliente no encontrado';
			return '';
		}
		$cod_cli   = $row['cliente'];
		$dbcod_cli = $this->db->escape($cod_cli);

		// Comentarios
		$mSQL  = 'SELECT a.*, b.numcuent, b.banco FROM gecli a LEFT JOIN banc b ON a.codbanc=b.codbanc WHERE a.cliente='.$dbid.' ORDER BY a.fecha DESC LIMIT 12';
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= '<table style="width:100%;font-size:10px;border-collapse:collapse;padding:0px;border:1px solid #ABABAB;">';
			$i = 0;
			foreach ($query->result_array() as $row){
				$estatus = '<b>Abierto</b>';
				if ( $row['status'] == 'C' ){
					$salida .= '<tr style="background:#BFBFBF">';
					$estatus = '<span style="color:#FFFFFF;background:#AF0F0F;"><b> Cerrado </b></span>';
				}
				else if ( $row['status'] == 'P' ){
					$salida .= '<tr style="background:#FFFF00">';
					$estatus = '<span style="color:#FFFFFF;background:#008000;"><b> Pendiente </b></span>';
				}
				else if ( $row['status'] == 'N' ){
					$salida .= '<tr style="background:#FFFF00">';
					$estatus = '<span style="color:#FFFFFF;background:#000000;"><b> ANULADA </b></span>';
				}
				else
					$salida .= '<tr>';

				if($row['mdolar'] <> 0 ){
					$cuantos = $this->datasis->dameval('SELECT CONCAT("Cant: ",COUNT(*)," Monto: ",format(SUM(denomi),2)) resu FROM moneser WHERE gestion='.$row['id']);
					$estatus .= ' <a class="ui-button ui-widget ui-corner-all" href="#" onClick="window.open(\''.site_url('finanzas/moneser/agrega/'.$row['id']).'\', \'_blank\',\'width=600,height=600\')" style="color:green;">$eriales</a> =>'.$cuantos;
				} else {
					$estatus .= '';
				}
				

				if ( $i == 0){
					$inpar = '';
					$i = 1;
				} else {
					$inpar = 'style="background-color:#ADD8E6;"';
					$i = 0;
				}
				$salida .= '<td '.$inpar.' width="180" align="center">';
				$salida .= '	<table width="100%">';
				$salida .= '		<tr><td>Estatus: </td><td style="border-right:1px solid grey;">'.$estatus.'</td></tr>';
				$salida .= '		<tr><td>Fecha:   </td><td style="border-right:1px solid grey;">'.dbdate_to_human($row['fecha']).'-'.substr($row['fecha'],11,5).'</td>';
				$salida .= '		<tr><td>Usuario: </td><td style="border-right:1px solid grey;">'.$row['usuario'].  '</td></tr>';
				$salida .= '	</table>';
				$salida .= '</td>';
				$salida .= '<td '.$inpar.' align="left">';
				if(!empty($row['respuesta']))  $salida .= '<b style="color:#FFFF00;background:black;"> Res: '.$row['respuesta'].'</b> Msj: ';
				$salida .= $row['descrip'].'<br>';
				if(!empty($row['tipo_op']))   $salida .= 'Nro: '.$row['tipo_op'].'-';
				if(!empty($row['numero']))    $salida .= $row['numero'];
				if(!empty($row['bancocli']))  $salida .= ' del Banco '.$row['bancocli'];

				$salida .= '<br>Monto: <b>'.nformat($row['monto']).'</b>';
				$salida .= ' de Fecha: <b>'.dbdate_to_human($row['fbanco']).'</b>';
				if(!empty($row['codbanc']))
					$salida .= '<br>Banco: '.$row['codbanc'].' '.$row['banco'].' C#: '.$row['numcuent'];

				$salida .= '</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table></td>';
		}
		echo $salida;
	}


	//******************************************************************
	// Leer de la web con multi sucursal
	// 
	function leewecli(){
		// Trae los nuevos
		$bdweb = trim($this->datasis->traevalor('DBPAGINA','Nombre de la bd de transferencia web'));
		if (empty($bdweb)){
			$bdweb = 'datasisweb';
		}

		$maxid = $this->datasis->dameval("SELECT MAX(idinter) FROM gecli WHERE usuario='INTER'");
		if (empty($maxid)) $maxid = 0;

		$mSQL = '
		INSERT INTO gecli (cliente, descrip, codbanc, tipo_op, monto, numero, fbanco, status, usuario,  fecha, bancocli, mdolar, idinter) 
		SELECT 
			b.id cliente,a.descrip,a.codbanc,
			if(a.tipo_op IS NULL,"NC",a.tipo_op) tipo_op,
			a.monto, a.numero, a.fbanco, a.status, "INTER" usuario,  a.fecha,
			a.bancocli,  a.mdolar, a.id idinter 
		FROM '.$bdweb.'.wecli a
		JOIN scli     b ON a.cliente=b.cliente
		WHERE a.id > '.$maxid;
		$this->db->query($mSQL);
	}


	//******************************************************************
	// Instalar
	function instalar(){
		$recibond = $this->datasis->traevalor('RECIBO/ND','GENERAR ND, RECIBO, ANTICIPO N/R/A');
		if(!$this->db->table_exists('gecli')){
			$mSQL="
			CREATE TABLE gecli (
				cliente    INT(11)       NULL DEFAULT NULL COMMENT 'Id Origen',
				tabla      VARCHAR(15)   NULL DEFAULT '',
				descrip    MEDIUMTEXT    NULL DEFAULT NULL,
				codbanc    VARCHAR(2)    NULL DEFAULT NULL,
				tipo_op    CHAR(2)       NULL DEFAULT NULL,
				monto      DECIMAL(19,2) NULL DEFAULT NULL,
				numero     VARCHAR(30)   NULL DEFAULT NULL,
				fbanco     DATE          NULL DEFAULT NULL,
				status     CHAR(1)       NULL DEFAULT 'A' COMMENT 'Abierto,  Cerrado, Nulo',
				usuario    VARCHAR(20)   NULL DEFAULT NULL,
				sigue      DATE          NULL DEFAULT NULL,
				fecha      TIMESTAMP     NULL DEFAULT current_timestamp(),
				bancocli   VARCHAR(30)   NULL DEFAULT NULL,
				respuesta  MEDIUMTEXT    NULL DEFAULT NULL,
				frespuesta DATETIME      NULL DEFAULT NULL,
				mdolar     DECIMAL(10,2) NULL DEFAULT '0.00',
				pedido     VARCHAR(8)    NULL DEFAULT NULL COMMENT 'Pedido a prepago',
				tipo_doc   VARCHAR(2)    NULL DEFAULT NULL COMMENT 'Tipo de Documento',
				concidolar VARCHAR(1)    NULL DEFAULT 'N'  COMMENT 'Si se recibio la divisa',
				idinter    INT(11)       NULL DEFAULT NULL,
				id         INT(11)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY   (id),
				INDEX status  (status),
				INDEX fecha   (fecha),
				INDEX codbanc (codbanc),
				INDEX cliente (cliente)
			)
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC
			";
			$this->db->query($mSQL);
		}
		
		$campos=$this->db->list_fields('gecli');
		if(!in_array('bancocli',   $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN bancocli   VARCHAR(30)   NULL DEFAULT NULL');
		if(!in_array('respuesta',  $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN respuesta  TEXT          NULL DEFAULT NULL');
		if(!in_array('frespuesta', $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN frespuesta DATETIME      NULL DEFAULT NULL');
		if(!in_array('mdolar',     $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN mdolar     DECIMAL(10,2) NULL DEFAULT "0"  COMMENT "Pago en dolares"');
		if(!in_array('pedido',     $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN pedido     VARCHAR(8)    NULL DEFAULT NULL COMMENT "Pedido a prepago"');
		if(!in_array('tipo_doc',   $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN tipo_doc   VARCHAR(2)    NULL DEFAULT NULL COMMENT "Tipo de Documento"');
		if(!in_array('concidolar', $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN concidolar VARCHAR(1)    NULL DEFAULT "N" COMMENT "Si se recibio la divisa"');
		if(!in_array('idinter',    $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN idinter    INT(11)       NULL DEFAULT NULL');
		if(!in_array('percepcion', $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN percepcion DECIMAL(14,2) NULL DEFAULT "0"  COMMENT "PorcentajeIGTF"');
		if(!in_array('igtf',       $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN igtf       DECIMAL(14,2) NULL DEFAULT "0"  COMMENT "Monto de percepcion de IGTF"');
		if(!in_array('fpago',      $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN fpago      VARCHAR(2)    NULL DEFAULT NULL COMMENT "Forma de pago"');
		if(!in_array('dcambio',    $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN dcambio    VARCHAR(2)    NULL DEFAULT NULL COMMENT "Diferecia en cambio"');

		if(!$this->db->table_exists('itgecli')){
			$mSQL="
				CREATE TABLE itgecli (
					idgecli   INT(11)       NULL DEFAULT NULL COMMENT 'Id Origen',
					tipo_doc  VARCHAR(2)    NULL DEFAULT NULL,
					numero    VARCHAR(30)   NULL DEFAULT NULL,
					preabono  DECIMAL(19,2) NULL DEFAULT NULL,
					id        INT(11)   NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX gecli (idgecli)
					)
				COMMENT='Detalle de pago'
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('itgecli');
		if(!in_array('dcambio',   $campos)) $this->db->query('ALTER TABLE itgecli ADD COLUMN dcambio  DECIMAL(18,2)  NULL DEFAULT "0" AFTER preabono');
		if(!in_array('ppago', $campos)) $this->db->query('ALTER TABLE itgecli ADD COLUMN ppago DECIMAL(18,2)  NULL DEFAULT "0.00" AFTER preabono');

		if(!$this->db->table_exists('ucale')){
			$mSQL="
			CREATE TABLE ucale (
				id       INT(11)   NOT NULL AUTO_INCREMENT,
				fecha    DATE          NULL DEFAULT NULL,
				hora     VARCHAR(10)   NULL DEFAULT NULL,
				mensaje  TEXT          NULL DEFAULT NULL,
				cod_cli  VARCHAR(5)    NULL DEFAULT NULL,
				origen   CHAR(1) NOT   NULL DEFAULT 'A' COMMENT 'Automativo, Manual',
				usuario  VARCHAR(12)   NULL DEFAULT NULL,
				envia    VARCHAR(12)   NULL DEFAULT NULL,
				estampa  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			)
			COMMENT='Calendario de Usuarios'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		
		$campos = $this->db->list_fields('scli');
		if(!in_array('fechag', $campos)) $this->db->query('ALTER TABLE scli ADD COLUMN fechag DATE NULL COMMENT "Fecha de gestion de cobranza"');

		$campos = $this->db->list_fields('smov');
		if(!in_array('preabono',   $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN preabono    DECIMAL(17,2) NULL DEFAULT "0.00"');

		if(!$this->db->table_exists('gecliprio')){
			$mSQL="
				CREATE TABLE gecliprio (
					idgecli   INT(11)     NULL DEFAULT NULL COMMENT 'Id gecli',
					tipo_doc  VARCHAR(2)  NULL DEFAULT NULL,
					numero    VARCHAR(8)  NULL DEFAULT NULL,
					id        INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX gecli (idgecli)
				)
				COMMENT='Prioritarias'
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}

	}
}
