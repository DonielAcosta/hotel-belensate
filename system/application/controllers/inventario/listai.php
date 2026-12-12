<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Listai extends Controller {
	var $mModulo = 'LISTAI';
	var $titp    = 'Listas de inventario';
	var $tits    = 'Listas de inventario';
	var $url     = 'inventario/listai/';

	function Listai(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'LISTAI', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'360','titulo'=>'Listas de Inventario','mensaje'=>'Listas de Inventario','panel'=>'UTILIDADES','ejecutar'=>'inventario/listai','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('185');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('190');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array("id"=>"imprime",  "img"=>"assets/default/images/print.png","alt" => 'Reimprimir', 'label'=>'Imprimir Lista'));
		$grid->wbotonadd(array("id"=>"etiqueta", "img"=>"images/etiquetas.jpg","alt" => 'Generar Etiqueta', 'label'=>'Generar Etiqueta','tema'=>'anexos'));
		$grid->wbotonadd(array("id"=>"ofertapd", "img"=>"images/etiquetas.jpg","alt" => 'Oferta por Dia', 'label'=>'Oferta/Dia','tema'=>'anexos'));

		$grid->wbotonadd(array('id'=>'bcargar',   'img'=>'images/engrana.png',                        'alt' => 'Cargar de Excel', 'label'=>'Cargar de Excel'));
		$grid->wbotonadd(array('id'=>'bactual',   'img'=>'assets/default/images/folder_database.png', 'alt' => 'Cargar de Excel', 'label'=>'Actualizar Lista'));
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = "radicional", $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('LISTAI', 'JQ');
		$param['otros']        = $this->datasis->otros('LISTAI', 'JQ');
		$param['centerpanel']  = $centerpanel;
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
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= '
		$("#bcargar").click( function(){
			window.open(\''.site_url('inventario/listai/cargar').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';


		$bodyscript .= '
		$("#bactual").click( function(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				window.open(\''.site_url('inventario/listai/actualista').'/'.'\'+id, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		$bodyscript .= '
		function listaiadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function listaiedit(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function listaishow(){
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
		function listaidel(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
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
							$("#fborra").dialog("open");
						}
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';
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
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 515, modal: true,
			buttons: {
				"Guardar": function() {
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
								if (json.status == "A"){
									apprise("Registro Guardado");
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									'.$this->datasis->jwinopen(site_url('formatos/ver/LISTAI').'/\'+json.pk.id+\'/id\'').';
									return true;
								} else {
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

		$mSQL = "SELECT nombre id, nombre FROM formatos WHERE nombre LIKE 'ETIQUET%' ORDER BY nombre";
		$etiq = $this->datasis->llenaopciones($mSQL, false, 'metiqueta');
		$etiq = str_replace('"',"'",$etiq);

		$bodyscript .= '
		$("#etiqueta").click(
			function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("'.$ngrid.'").getRowData(id);
					$.prompt( "<h1>Generar Etiqueta o Hablador:</h1><br/><center>'.$etiq.'</center><br/>", {
						buttons: { Emitir: true, Cancelar: false },
						submit: function(e,v,m,f){
							if (v) {
								window.open(\''.site_url('formatos/descargartxt').'/\'+f.metiqueta+"/L/"+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
							}
						}
					});
				} else {
					$.prompt("<h1>Por favor Seleccione una lista</h1>");
				}
		})';

		$mdias = "<table><tr><td>Dia de la Semana: </td><td><select id='mdias' name='mdias' ><option value='1'>Domingo</option><option value='2'>Lunes</option><option value='3'>Martes</option><option value='4'>Miercoles</option><option value='5'>Jueves</option><option value='6'>Viernes</option><option value='7'>Sabado</option></select></td></tr>";
		$mprec = "<tr><td>Usar Precio: </td><td><select id='mprec' name='mprec' ><option value='2'>Precio 2</option><option value='3'>Precio 3</option><option value='4'>Precio 4</option></select></td></tr></table>";

		$bodyscript .= '
		$("#ofertapd").click(
			function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("'.$ngrid.'").getRowData(id);
					$.prompt( "<h1>Oferta para la lista "+ret.numero+" : </h1><br/><center>'.$mdias.$mprec.'</center><br/>", {
						buttons: { "Guardar/Cambiar": true, "Cancelar": false },
						submit: function(e,v,m,f){
							if (v) {
								$.post("'.site_url('inventario/listai/lagrega').'",
								{ mid : id, precio : f.mprec, dia: f.mdias }).done(
									function(data){alert(data);}
								);
							}
						}
					})
				} else {
					$.prompt("<h1>Por favor Seleccione una lista</h1>");
				}
		})';

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	//
	//
	function lagrega(){
		$mid    = $this->input->post('mid'); 
		$precio = $this->input->post('precio'); 
		$dia    = $this->input->post('dia');
		
		$listai = $this->datasis->damereg('SELECT * FROM listai WHERE id='.$mid);
		$numero = $listai['numero'];
		
		$mSQL = 'INSERT IGNORE INTO sinvofer (lista, dia, precio) values ("'.$numero.'","'.$dia.'","'.$precio.'")';
		$this->db->query($mSQL);

		echo 'listo';
	}

	//******************************************************************
	// Cargar desde excel
	function cargar($origen='N'){
		$this->load->library('path');
		$this->load->helper('html');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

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

		$form->titulo = new inputField('Titulo', 'titulo');
		$form->titulo->size = 20;
		$form->titulo->rule = 'required';
		$form->titulo->autocomplete=false;

		$form->fdesde = new DateonlyField('Fecha desde', 'fdesde','d/m/Y');
		$form->fdesde->insertValue = date('Y-m-d');
		$form->fdesde->rule = 'required';
		$form->fdesde->size = 10;
		$form->fdesde->calendar=true;

		$form->fhasta = new DateonlyField('Fecha hasta', 'fhasta','d/m/Y');
		$form->fhasta->insertValue = date('Y-m-d');
		$form->fhasta->rule = 'required';
		$form->fhasta->size = 10;
		$form->fhasta->calendar=true;

		$form->observ = new textareaField('Observaciones', 'observ');
		$form->observ->cols = 90;
		$form->observ->rows = 2;
		$form->observ->rule = 'required';

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$arch       = '/tmp/'.$form->archivo->upload_data['file_name'];
			$titulo     = $form->titulo->newValue;
			$fdesde     = $form->fdesde->newValue;
			$fhasta     = $form->fhasta->newValue;
			$observ     = $form->observ->newValue;
			$rt  = $this->_xlsread($arch,$titulo,$fdesde,$fhasta,$observ);
			//$rt  = $this->_xlsread2($arch);
			$rti = $repe."<p>${rt}</p>";
		}
		//$script = "<script></script>";

		//$data['script']  = $script;
		$data['content'] = $rti.$form->output;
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
		$data['head']   .= style('rapyd.css');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
		
	}

	//******************************************************************
	// Lee el archivo
	function _xlsread($arch,$titulo,$fdesde,$fhasta,$observ){
		$pinfo   = pathinfo($arch);
		$html    = '';
		$cana    = $error=$err=$c=$f=0; 
		$numa    = $this->datasis->fprox_numero('nlistai');
		$usuario = $this->session->userdata('usuario');
		$data=array(
			'numero'  => $numa,
			'titulo'  => $titulo,
			'fecha'   => $fdesde,
			'observa' => $observ,
			'vence'   => $fhasta,
			'usuario' => $usuario
		);
		$this->db->insert("listai",$data);
		if($this->db->affected_rows()>0) {
			if(strtolower($pinfo['extension'])=='xlsx'){
				$hoja = $this->datasis->fprox_numero('nimsxls');
				$this->load->library('Excelreader');
				$this->excelreader->load($arch);
				$sheetNames = $this->excelreader->getSheetNames();
				if(count($sheetNames)>0){
					$sheet = $this->excelreader->getSheet($sheetNames[1]);
					$ddata = $sheet->getData();
					foreach ($ddata as $row) {
						// Ignorar las filas que contienen los textos específicos
						if ( ($row[0] === ('Código'||'Codigo') && $row[1] === 'Descripcion') ||
						$f == 0) {
							$f++;
							continue;
						}

						if(!empty($row[0])) {
							$data=array(
								'numero'  =>$numa,
								'codigo'  =>$row[0],
								'descrip' =>$row[1],
								'cantidad'=>$row[2],
								'porcent' =>$row[3]
							);
							$this->db->insert("itlistai",$data);
							$cana++;    
						} 
						else {
							$html.=$row[0].' '.$row[1].' '.$row[2].' '.$row[3];
							// $error++;
						}
						$f++;
					}	
				}
				
			} else {
				return 'Extensión no válida, debe ser "xlsx"';
			}
		}
		
		
		//
		if(file_exists($arch)) unlink($arch);
		if($error>0){
			return 'Hubo algunos errores se generaron centinelas.';   
		}else{
			//$numero = $this->gpfac( $cod_cli, $fecha, '' );
			ob_start();
			@ob_end_clean();
			if ($err>0) { $viewerr="<script>$.prompt(\"<h3 style='text-aling:center;'>Error Cargando los siguientes filas:</h3>".$html."\");</script>"; } else { $viewerr=""; }
			return "<p style='font-size:1.3em'>Fueron cargadas ${cana} registros.</p><br>".$viewerr;
		}
	}


	//******************************************************************
	// Actualizar lista desde una hoja de excel
	function actualista(){
		$id = intval($this->uri->segment($this->uri->total_segments()));
		if ($id <= 0){
			echo 'Selecciones un registro valido ('.$id.')';
			return;
		}
		$numero = $this->datasis->dameval('SELECT numero FROM listai WHERE id='.$id);
		$this->load->library('path');
		$this->load->helper('html');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'actualista/process/'.$numero);
		$form->title('Importar Archivos');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");
		$form->container = new containerField('adver','Solo archivos en formato EXCEL, asegurese de que la informaci&oacute;n que desea importar este en la hoja 1.');
		$form->container = new containerField('adver','<strong>Se actualizara la lista '.$numero.' Mejor Precio</strong>');
		$form->archivo   = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'xlsx';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		$form->archivo->append('Solo archivos en formato xls/xlsx');


		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$arch = '/tmp/'.$form->archivo->upload_data['file_name'];
			$rt   = $this->_xlsreadActu($arch,$numero);
			$rti  = $repe.$rt;
		}

		$listaul = '';
		$lista   = '';

		$script = "<script></script>";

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
		$data['head']   .= style('rapyd.css');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Lee actualizacion
	function _xlsreadActu($arch,$numero){
		$pinfo = pathinfo($arch);
		$html = '';
		$cana = $error = $err = 0;
		
		// Eliminar los registros con el número específico
		$this->db->where('numero', $numero);
		$this->db->delete('itlistai');
		
		// Obtener el número para la inserción
		$numa = $numero; // Ajusta aquí el número necesario para la inserción
		
		if($this->db->affected_rows() >= 0){
			if(strtolower($pinfo['extension']) == 'xlsx'){
				$hoja = $this->datasis->fprox_numero('nimsxls');
				$this->load->library('Excelreader');
				$this->excelreader->load($arch);
				$sheetNames = $this->excelreader->getSheetNames();
				
				if (count($sheetNames) == 1){
					$sheet = $this->excelreader->getSheet($sheetNames[1]);
					$ddata = $sheet->getData();
	
					foreach ($ddata as $row) {
						// var_dump($row);
	
						if($row[0]>0) {
							$data=array(
								'numero'  =>$numa,
								'codigo'  =>$row[0],
								'descrip' =>$row[1],
								'cantidad'=>$row[2],
								'porcent' =>$row[3]
							);
							$this->db->insert("itlistai",$data);
							$cana++;    
						} 
						else {
							$html.=$row[0].' '.$row[1].' '.$row[2].' '.$row[3];
							// $error++;
						}
					}
					
				}
			}else{
				throw new Exception('Extensión no válida, debe ser "xlsx"');
			}
	
			if(file_exists($arch)) unlink($arch);
	
			if($error > 0){
				throw new Exception('Hubo algunos errores, se generaron centinelas.');
			}else{
				ob_start();
				@ob_end_clean();
				if($err > 0){
					$viewerr = "<script>$.prompt(\"<h3 style='text-aling:center;'>Error Cargando los siguientes filas:</h3>" . $html . "\");</script>";
				}else{
					$viewerr = "";
				}
				return "<p style='font-size:1.3em'>Fueron cargadas ${cana} registros.</p><br>" . $viewerr;
			}
		}
	}
	
	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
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

		$grid->addField('titulo');
		$grid->label('Titulo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 300,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

/*
		$grid->addField('totals');
		$grid->label('Totals');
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
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('totalg');
		$grid->label('Total G.');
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
*/

		$grid->addField('observa');
		$grid->label('Observaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));

/*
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
*/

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


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					var ret = $(this).getRowData(id);
					$.ajax({
						url: "'.site_url('inventario/listai/tabla/').'/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('LISTAI','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('LISTAI','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('LISTAI','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('LISTAI','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: listaiadd, editfunc: listaiedit, delfunc: listaidel, viewfunc: listaishow");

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
	function tabla($id = 0){
		$listai   = $this->datasis->damereg('SELECT * FROM listai WHERE id='.$id);
		$sinvofer = $this->datasis->dameareg('SELECT * FROM sinvofer WHERE lista="'.$listai['numero'].'"');

		$mdias = array('1'=>'Domingo', '2'=>'Lunes', '3'=>'Martes', '4'=>'Miercoles', '5'=>'Jueves', '6'=>'Viernes', '7'=>'Sabado');

		if ( empty($sinvofer) ){
			echo 'No tiene Ofertas';
		} else {
			$salida = '<table>';
			foreach ( $sinvofer AS $mero ){
				$salida .= '<tr><td>'.$mdias[$mero['dia']].'</td><td>Precio: '.$mero['precio'].'</td>';
				$salida .= '<td><a href="'.site_url('inventario/listai/eliofer/'.$mero['id']).'">Eliminar</a></td></tr>';
			} 
			$salida .= '</table>';
			echo $salida;
		}
	}

	function eliofer($id=0){
		$this->db->query('DELETE FROM sinvofer WHERE id='.$id);
		redirect('inventario/listai');
	}


	/**
	* Busca la data en el Servidor por json
	*/
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('listai');

		$response   = $grid->getData('listai', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData()
	{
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
				$check = $this->datasis->dameval("SELECT count(*) FROM listai WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('listai', $data);
					echo "Registro Agregado";

					logusu('LISTAI',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM listai WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM listai WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE listai SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("listai", $data);
				logusu('LISTAI',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('listai', $data);
				logusu('LISTAI',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM listai WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM listai WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM listai WHERE id=$id ");
				logusu('LISTAI',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Definicion del Grid de Detalle
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));

		$grid->addField('cantidad');
		$grid->label('Cantidad');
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

		$grid->addField('porcent');
		$grid->label('Porcent');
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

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

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdatait( $id = 0 )
	{
		if ($id === 0 ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM listai");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM listai WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itlistai WHERE numero='$numero' ";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait()
	{

	}

	//******************************************************************
	// Edicion
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('listai');

		$do->rel_one_to_many('itlistai','itlistai','numero');
		$edit = new DataDetails($this->tits, $do );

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

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode = 'autohide';
		$edit->numero->maxlength = 8;
		$edit->numero->apply_rules = false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when = array('show', 'modify');

		$edit->titulo = new inputField('Titulo','titulo');
		$edit->titulo->rule='';
		$edit->titulo->size =69;
		$edit->titulo->maxlength =50;

		$edit->fecha = new DateonlyField('Fecha', 'fecha', 'd/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required';
		$edit->fecha->mode = 'autohide';
		$edit->fecha->size = 12;
		$edit->fecha->calendar=false;

		$edit->totals = new inputField('Totals','totals');
		$edit->totals->rule='numeric';
		$edit->totals->css_class='inputnum';
		$edit->totals->size =14;
		$edit->totals->maxlength =12;

		$edit->iva = new inputField('Iva','iva');
		$edit->iva->rule='numeric';
		$edit->iva->css_class='inputnum';
		$edit->iva->size =14;
		$edit->iva->maxlength =12;

		$edit->totalg = new inputField('Total','totalg');
		$edit->totalg->rule='numeric';
		$edit->totalg->css_class='inputnum';
		$edit->totalg->size =14;
		$edit->totalg->maxlength =12;

		$edit->observa = new textareaField('Observaciones','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 73;
		$edit->observa->rows = 2;

		$edit->peso = new inputField('Peso','peso');
		$edit->peso->rule='numeric';
		$edit->peso->css_class='inputnum';
		$edit->peso->size =14;
		$edit->peso->maxlength =12;

		$edit->vence = new DateonlyField('Vence', 'vence', 'd/m/Y');
		$edit->vence->insertValue = date('Y-m-d');
		$edit->vence->rule = 'required';
		$edit->vence->mode = 'autohide';
		$edit->vence->size = 12;
		$edit->vence->calendar=false;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		//**************************************************************
		// Detalle
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->db_name='codigo';
		$edit->codigo->rule = 'trim|required';
		$edit->codigo->rel_id='itlistai';
		$edit->codigo->maxlength=15;
		$edit->codigo->size     =15;

		$edit->descrip = new inputField('Descripci&oacute;n', 'descrip_<#i#>');
		$edit->descrip->db_name  = 'descrip';
		$edit->descrip->type     = 'inputhidden';
		$edit->descrip->rel_id   = 'itlistai';
		$edit->descrip->maxlength= 45;
		$edit->descrip->size     = 40;

		$edit->cantidad = new inputField('Cantidad', 'cantidad_<#i#>');
		$edit->cantidad->db_name  ='cantidad';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->rel_id   ='itlistai';
		$edit->cantidad->rule     ='numeric|required';
		$edit->cantidad->maxlength=10;
		$edit->cantidad->autocomplete=false;
		$edit->cantidad->size     =7;

		$edit->porcent = new inputField('Porcentaje', 'porcent_<#i#>');
		$edit->porcent->db_name   = 'porcent';
		$edit->porcent->css_class = 'inputnum';
		$edit->porcent->rel_id    = 'itlistai';
		$edit->porcent->rule      = 'numeric';
		$edit->porcent->maxlength = 10;
		$edit->porcent->autocomplete=false;
		$edit->porcent->size     =7;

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
			$conten['form']  =& $edit;
			$this->load->view('view_listai', $conten);
		}
	}


	function _pre_insert($do){
		$cana = $do->count_rel('itlistai');
		$numero  = $this->datasis->fprox_numero('nlistai');
		$do->set('numero' , $numero );
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		$primary = implode(',',$do->pk);
		$numero  = $this->datasis->dameval('SELECT numero FROM listai WHERE id='.$primary);
		$this->db->query('DELETE FROM itlistai WHERE numero="'.$numero.'"');
		return true;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"$this->tits $primary CREADA");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"$this->tits $primary MODIFICADA");
	}

	function _post_delete($do){
		$primary = implode(',',$do->pk);
		
		logusu($do->table,"$this->tits $primary ELIMINADA");
	}

	//******************************************************************
	//
	function instalar(){
		if (!$this->db->table_exists('listai')) {
			$mSQL="CREATE TABLE listai (
			  numero  VARCHAR(8)    NOT NULL DEFAULT '',
			  titulo  VARCHAR(50)   NOT NULL DEFAULT '',
			  fecha   DATE          DEFAULT NULL,
			  totals  DECIMAL(12,2) DEFAULT NULL,
			  iva     DECIMAL(12,2) DEFAULT NULL,
			  totalg  DECIMAL(12,2) DEFAULT NULL,
			  observa TEXT,
			  peso    DECIMAL(12,2) DEFAULT NULL,
			  vence   DATE          DEFAULT NULL,
			  usuario CHAR(12)      DEFAULT NULL,
			  id      INT(11)       NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `numero` (`numero`)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('listai');
		//if(!in_array('<#campo#>',$campos)){ }

		if (!$this->db->table_exists('itlistai')) {
			$mSQL="CREATE TABLE `itlistai` (
			  numero   VARCHAR(8)    DEFAULT NULL,
			  codigo   VARCHAR(15)   DEFAULT NULL,
			  descrip  VARCHAR(40)   DEFAULT NULL,
			  cantidad DECIMAL(10,3) DEFAULT '0',
			  porcent  DECIMAL(12,3) DEFAULT '0',
			  id       INT(11)       NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('itlistai');
		if(!in_array('porcent', $campos)) $this->db->query("ALTER TABLE itlistai ADD COLUMN porcent DECIMAL(12,3) NULL DEFAULT '0' NOT NULL COMMENT 'Porcentaje o valor adicional'");
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
