<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Sntecrte extends Controller {
	var $mModulo = 'SNTECRTE';
	var $titp    = 'Corte de Consignaciones a Clientes';
	var $tits    = 'Corte de Consignaciones a Clientes';
	var $url     = 'ventas/sntecrte/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SNTECRTE', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'159','titulo'=>'Corte Consignacion','mensaje'=>'Corte de Consignacion','panel'=>'TRANSACCIONES','ejecutar'=>'ventas/sntecrte','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 1000, 650, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array('id'=>'bcargar',  'img'=>'images/engrana.png',   'alt' => 'Cargar de Excel', 'label'=>'Cargar de Excel'));
		$grid->wbotonadd(array('id'=>'bffact',   'img'=>'images/RedoGreen.png', 'alt' => 'Facturar' , 'label'=>'Facturar'));
		$grid->wbotonadd(array('id'=>'belimina', 'img'=>'images/delete.png',    'alt' => 'Eliminar Corte',  'label'=>'Eliminar Corte'));

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'ffact' , 'title'=>'Convertir en factura'),
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SNTECRTE', 'JQ');
		$param['otros']       = $this->datasis->otros('SNTECRTE', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('sntecrte', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'sntecrte', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'sntecrte', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('sntecrte', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		// Cargar de Excel
		$bodyscript .= '
		$("#bcargar").click( function(){
			window.open(\''.site_url('ventas/sntecrte/cargar').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';


		$bodyscript .= '
		$("#belimina").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				var ret = $("'.$ngrid.'").getRowData(id);
				$.prompt("<h1>Seguro que desea ELIMINAR el corte. "+ret.numero+"</h1>",{
				buttons: { Si: 1, No: 2 },
				submit: function(e,v,m,f){
					if(v == 1){
						mId = id;
						$.post("'.site_url($this->url.'/elimina/').'/"+id, function(data){
							$.prompt("<h1>"+data+"</h1>");
						});
					}
				}})
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		});';


		$bodyscript .= '
		$("#bffact").click(function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				proced = "'.site_url('ventas/sfac/creafromcorte/').'/"+id+"/create";
				$.post(proced,
				function(data){
					$("#ffact").html(data);
					$("#ffact").dialog( "open" );
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un corte</h1>");
			}
		});';

		//Convierte Factura
		$bodyscript .= '
			$("#ffact").dialog({
				autoOpen: false, height: 600, width: 870, modal: true,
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
									if ( json.status == "A" ) {
										if ( json.manual == "N" ) {
											$( "#ffact" ).dialog( "close" );
											$("#newapi'.$grid0.'").trigger("reloadGrid");
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
											return true;
										}else{
											$.post("'.site_url($this->url.'dataedit/S/create').'",
											function(data){
												$("#ffact").html(data);
											})
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
											return true;
										}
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
						$( this ).dialog( "close" );
						$("#newapi'.$grid0.'").trigger("reloadGrid");
					}
				},
				close: function() {
					$("#ffact").html("");
				}
			});';


		$bodyscript .= '});';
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


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('desca');
		$grid->label('Desca');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
		));


		$grid->addField('cana');
		$grid->label('Cana');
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
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('cancorte');
		$grid->label('Cancorte');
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


		$grid->addField('precorte');
		$grid->label('Precorte');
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

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SNTECRTE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SNTECRTE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SNTECRTE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SNTECRTE','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: sntecrteadd, editfunc: sntecrteedit, delfunc: sntecrtedel, viewfunc: sntecrteshow");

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
		$mWHERE = $grid->geneTopWhere('sntecrte');

		$response   = $grid->getData('sntecrte', array(array()), array(), false, $mWHERE,'numero', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM sntecrte WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('sntecrte', $data);
					echo "Registro Agregado";

					logusu('SNTECRTE',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM sntecrte WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM sntecrte WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE sntecrte SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("sntecrte", $data);
				logusu('SNTECRTE',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('sntecrte', $data);
				logusu('SNTECRTE',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM sntecrte WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM sntecrte WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM sntecrte WHERE id=$id ");
				logusu('SNTECRTE',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	//
	function elimina($id=0){
		$id = intval($id);
		if( $id == 0){ 
			echo 'Error al Eliminar, fallo de comunicacion';
			return;
		}
		$numero = $this->datasis->dameval('SELECT numero FROM sntecrte WHERE id='.$id);
		// Revisa si fue facturado
		$hay = $this->datasis->dameval('SELECT COUNT(*) nn FROM sfac WHERE tipo_doc="F" AND corte="'.$numero.'"');
		if ($hay>0){
			$factura = $this->datasis->dameval('SELECT CONCAT(tipo_doc,numero," del ",DATE_FORMAT(fecha,"%d-%m-%Y")) nn FROM sfac WHERE corte="'.$numero.'"');
			echo 'Corte facturado con el numero: '.$factura.' No se debe eliminar';
			return false;
		}
		// Elimina de itprepa
		$this->db->query('DELETE FROM sntecrte WHERE numero="'.$numero.'"');
		echo 'Corte eliminado';
		return true;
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

		$edit = new DataEdit('', 'sntecrte');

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

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =7;
		$edit->cliente->maxlength =5;

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->desca = new inputField('Desca','desca');
		$edit->desca->rule='';
		$edit->desca->size =47;
		$edit->desca->maxlength =45;

		$edit->cana = new inputField('Cana','cana');
		$edit->cana->rule='numeric';
		$edit->cana->css_class='inputnum';
		$edit->cana->size =12;
		$edit->cana->maxlength =10;

		$edit->precio = new inputField('Precio','precio');
		$edit->precio->rule='numeric';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =21;
		$edit->precio->maxlength =19;

		$edit->cancorte = new inputField('Cancorte','cancorte');
		$edit->cancorte->rule='numeric';
		$edit->cancorte->css_class='inputnum';
		$edit->cancorte->size =12;
		$edit->cancorte->maxlength =10;

		$edit->precorte = new inputField('Precorte','precorte');
		$edit->precorte->rule='numeric';
		$edit->precorte->css_class='inputnum';
		$edit->precorte->size =21;
		$edit->precorte->maxlength =19;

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
			//$data['content']  =  $this->load->view('view_sntecrte', $conten, false);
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
		$do->error_message_ar['pre_del']='Elimine por el boton del panel izquierdo';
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
	
	
	//******************************************************************
	// Carga desde excell
	function cargar(){
		$this->load->library('path');
		$this->load->helper('html');
		$path = new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'cargar/process');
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

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$arch = '/tmp/'.$form->archivo->upload_data['file_name'];
			$cod_cli   = $form->cod_cli->newValue;

			$mSQL = 'SELECT COUNT(*) FROM scli WHERE cliente='.$this->db->escape($cod_cli);
			$hay  = $this->datasis->dameval($mSQL);
			if ($hay == 1){
				$rt   = $this->_xlsread($arch, $cod_cli);
				$rti  = $repe.$rt;
			}else{
				echo 'Cliente no encontrado o vacio';
			}
		}

		$listaul = '';
		$lista   = '';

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
					//$.ajax({data:{cli:ui.item.cod_cli},url:'valcli',type:'post',success: function(r){ if (r!=''){ $.prompt(r); } } }); 
					setTimeout(function() {  $('#cod_cli').removeAttr('readonly');}, 1500);
				}
			});
			$('#fecha').datepicker({ dateFormat: 'dd/mm/yy' });
})
</script>";

		$data['script']  = $script;
		$data['content'] = $rti.$form->output.$listaul;
		$data['title']   = heading('Carga de corte desde excell');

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
	// 
	function _xlsread($arch, $cod_cli){
		$pinfo   = pathinfo($arch);
		$estampa = date('Y-m-d H:i:s');
		$cana    = $error=$c=$f=0;
		$scli    = '';
		if(strtolower($pinfo['extension'])=='xlsx'){
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$numero = '';
				$sheet  = $this->excelreader->getSheet($sheetNames[1]);
				$ddata  = $sheet->getData();
				foreach($ddata as $row){
					if ($row[0] == NULL) continue;
					$mSQL = 'SELECT COUNT(*) FROM sinv WHERE codigo='.$this->db->escape($row[0]);
					if ($this->datasis->dameval($mSQL)==1){
						if( isset($row[4]) ){
							if ( $row[4]>0 ){
								if(empty($numero)) $numero = $this->datasis->fprox_numero('nsntecrte');
								$data = [
									'numero'   => $numero,
									'fecha'    => DATE('Y-m-d'),
									'cliente'  => $cod_cli,
									'codigo'   => $row[0],
									'desca'    => $row[1],
									'cana'     => $row[2],
									'precio'   => $row[3],
									'cancorte' => $row[4],
									'precorte' => $row[5]
								];
							$this->db->insert('sntecrte',$data);
							}
						}
					}
				}
			}
		}else{
			return '<p style="font-size:1.3em;color:red;">La extension del libreo de excel debe ser <b>.xlsx</b></p>';
		}
		if(file_exists($arch)) unlink($arch);

	}

	//******************************************************************
	// Instalar
	function instalar(){
		if (!$this->db->table_exists('sntecrte')) {
			$mSQL="
			CREATE TABLE sntecrte (
			   numero    VARCHAR(8)    DEFAULT NULL,
			   fecha     DATE          DEFAULT NULL,
			   cliente   VARCHAR(5)    DEFAULT NULL,
			   codigo    VARCHAR(15)   DEFAULT NULL,
			   desca     VARCHAR(45)   DEFAULT NULL,
			   cana      DECIMAL(10,3) DEFAULT NULL,
			   precio    DECIMAL(19,2) DEFAULT NULL,
			   cancorte  DECIMAL(10,3) DEFAULT NULL,
			   precorte  DECIMAL(19,2) DEFAULT NULL,
			   id        INT(11)       NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id)
			) ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('sntecrte');
		//if(!in_array('<#campo#>',$campos)){ }
		
		// Tabla de relacion muchos a muchos con sitems
		if(!$this->db->table_exists('sntesite')){
			$mSQL='
			CREATE TABLE sntesite (
				numero  VARCHAR(8)    NULL DEFAULT NULL COMMENT "Numero de pedido",
				factura VARCHAR(8)    NULL DEFAULT NULL COMMENT "Numero de factura",
				codigo  VARCHAR(15)   NULL DEFAULT NULL,
				cana    DECIMAL(10,3) NULL DEFAULT NULL,
				id      INT(11) NOT   NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX numero  (numero),
				INDEX factura (factura)
			)
			ENGINE=MyISAM
			';
			$this->db->query($mSQL);
		}
		
	}
}

?>
