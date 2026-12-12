<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Solivaca extends Controller {
	var $mModulo = 'SOLIVACA';
	var $titp    = 'Solicitud de vacaciones';
	var $tits    = 'Modulo SOLIVACA';
	var $url     = 'nomina/solivaca/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SOLIVACA', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'721','titulo'=>'Solicitud de vacaciones','mensaje'=>'Solicitud de vacaciones','panel'=>'SOLICITUDES','ejecutar'=>'nomina/solivaca','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"imprimir",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Imp. Solicitud"));
		$grid->wbotonadd(array('id'=>'baprobar',  'img'=>'images/RedoGreen.png', 'alt' => 'Aprobar' ,  'label'=>'Aprobar'));
		$grid->wbotonadd(array('id'=>'brechazar', 'img'=>'images/RedoRed.png',   'alt' => 'Rechazar' , 'label'=>'Rechazar'));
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
		$param['listados']    = $this->datasis->listados('SOLIVACA', 'JQ');
		$param['otros']       = $this->datasis->otros('SOLIVACA', 'JQ');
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

		$this->datasis->creaentmenus( 'SOLIVACAOTR', 'baprobar',   'Aprobar solicitudes',   'Aprobar solicitudes de vacaciones' );
		$this->datasis->creaentmenus( 'SOLIVACAOTR', 'brechazar',  'Rechazar solicitudes',  'Rechazar solicitudes de vacaciones' );

		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('solivaca', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'solivaca', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'solivaca', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('solivaca', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '447', '680' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';
		// IMPRIME LA SOLICITUD DE VACACIONES
		$bodyscript .= '
		$("#imprimir").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				window.open(\''.site_url('formatos/ver/SOLIVACA/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Por favor Seleccione una solicitud</h1>");
			}
		});';

		$bodyscript .= '
		$("#baprobar").click(function(){
		var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Aprobar Solicitud de Vacaciones "+ret.nombre+"</h1><b>Comentario :</b><br><textarea id=\'comenta\' name=\'comenta\' cols=\'50\'></textarea>",{
					buttons: { "Aceptar": true},
					submit: function(e,v,m,f){
						$.post("'.site_url($this->url.'aprobar').'",{mid: id, razon: f.comenta }, 
						function(data){
							alert("Solicitud Aprobada");
							$("#newapi'.$grid0.'").trigger("reloadGrid");
						});
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una solicitud1</h1>");
			}
		});
	';

		$bodyscript .= '
		$("#brechazar").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Rechazar Solicitud de Vacaciones "+ret.nombre+"</h1><b>Comentario :</b><br><textarea id=\'comenta\' name=\'comenta\' cols=\'50\'></textarea>",{
					buttons: { "Aceptar": true},
					submit: function(e,v,m,f){
						$.post("'.site_url($this->url.'rechazar').'",{mid: id, razon: f.comenta }, 
						function(data){
							alert("Solicitud rechazada");

						});
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una solicitud1</h1>");
			}
		});
		';

		$bodyscript .= '
		$(function() {
			$("#baprobar").hide();
			$("#brechazar").hide();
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('estatus');
		$grid->label('Estatus');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'true'
		));

	
		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('fsolicita');
		$grid->label('Fsolicita');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('desde1');
		$grid->label('Desde1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hasta1');
		$grid->label('Hasta1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('diashbd');
		$grid->label('Diashbd');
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


		$grid->addField('desde2');
		$grid->label('Desde2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hasta2');
		$grid->label('Hasta2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('diastd');
		$grid->label('Diastd');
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


		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:500, maxlength: 500 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('SOLIVACA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SOLIVACA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SOLIVACA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SOLIVACA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setOnSelectRow('
		function(id){
			if(id){
				var ret = $(gridId1).jqGrid(\'getRowData\',id);
				if(ret.estatus=="" ){
					$("#baprobar").show();
					$("#brechazar").show();
				}else{
					$("#baprobar").hide();
					$("#brechazar").hide();
				}
			}
		}
	');

		$grid->setBarOptions("addfunc: solivacaadd, editfunc: solivacaedit, delfunc: solivacadel, viewfunc: solivacashow");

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
		$mWHERE = $grid->geneTopWhere('view_solivaca');

		$response   = $grid->getData('view_solivaca', array(array()), array(), false, $mWHERE, 'estatus','numero','desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM solivaca WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('solivaca', $data);
					echo "Registro Agregado";

					logusu('SOLIVACA',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM solivaca WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM solivaca WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE solivaca SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("solivaca", $data);
				logusu('SOLIVACA',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('solivaca', $data);
				logusu('SOLIVACA',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM solivaca WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM solivaca WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM solivaca WHERE id=$id ");
				logusu('SOLIVACA',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
		// Para cuando es el usuario y trabajador
		$usu = $this->input->post('usu');
		if (empty($usu)) $usu = 0;

		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#fsolicita").datepicker({dateFormat:"dd/mm/yy"});
			$("#desde1").datepicker({dateFormat:"dd/mm/yy"});
			$("#hasta1").datepicker({dateFormat:"dd/mm/yy"});
			$("#desde2").datepicker({dateFormat:"dd/mm/yy"});
			$("#hasta2").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		';
		$script .= '
			$("#codigo").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscapers').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#nombre").val("");
									$("#nombre_val").text("");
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
					$("#codigo").attr("readonly", "readonly");
					$("#nombre").val(ui.item.nombre);
					$("#nombre_val").text(ui.item.nombre);
					setTimeout(function() {  $("#codigo").removeAttr("readonly"); }, 1500);
				}
			});

		';

		$script .= '
			function getDateObject(str) {
				var arr = str.split("/");
				return new Date(arr[2], arr[1], arr[0]);
			}
			
			$("#desde1").change(function(){
				var desde = $("#desde1").val();
				var hasta = $("#hasta1").val();
				$("#diashbd").val(calcudia(desde,hasta));
			});

			$("#hasta1").change(function(){
				var desde = $("#desde1").val();
				var hasta = $("#hasta1").val();
				$("#diashbd").val(calcudia(desde,hasta));
			});

			$("#desde2").change(function(){
				var desde = $("#desde2").val();
				var hasta = $("#hasta2").val();
				$("#diastd").val(calcudia(desde,hasta));
			});

			$("#hasta2").change(function(){
				var desde = $("#desde2").val();
				var hasta = $("#hasta2").val();
				$("#diastd").val(calcudia(desde,hasta));
			});


			function calcudia(desde,hasta){
				var date1;
				var date2;
				var days = 0;
				if ( hasta && desde ){
					date1 = getDateObject(desde);
					date2 = getDateObject(hasta);
					days = (date2 - date1) / 86400000;
				}
				return(days);
			}
		';

		$script .= '
		});';

		$edit = new DataEdit('', 'solivaca');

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
		$edit->numero->readonly=true;
		$edit->numero->rule='';
		$edit->numero->size =12;
		$edit->numero->maxlength =8;
		
		$edit->fsolicita = new dateonlyField('Fecha','fsolicita');
		$edit->fsolicita->rule='chfecha';
		$edit->fsolicita->insertValue = date('Y-m-d');
		$edit->fsolicita->calendar=false;
		$edit->fsolicita->size =10;
		$edit->fsolicita->maxlength =8;

		if (!empty($pers)){
			$edit->codigo = new inputField('Trabajador','codigo');
			$edit->codigo->size = 12;
			$edit->codigo->readonly=true;
			$edit->codigo->mode='autohide';
			$edit->codigo->maxlength=15;
			//$edit->codigo->insertValue = $pers['codigo'];
			$edit->codigo->rule='callback_chexiste';
	
			$edit->nombre =  new inputField('Nombre', 'nombre');
			$edit->nombre->size =40;
			$edit->nombre->insertValue = $pers['nombre'].' '.$pers['apellido'];
			$edit->nombre->maxlength=30;
			$edit->nombre->type='inputhidden';
			$edit->nombre->readonly=true;
		} else {
			$edit->codigo = new inputField('Trabajador','codigo');
			$edit->codigo->size = 12;
			$edit->codigo->readonly=true;
			$edit->codigo->mode='autohide';
			$edit->codigo->maxlength=15;
			$edit->codigo->rule='callback_chexiste';
	
			$edit->nombre =  new inputField('Nombre', 'nombre');
			$edit->nombre->size =40;
			$edit->nombre->maxlength=30;
			$edit->nombre->type='inputhidden';
		}

		$edit->desde1 = new dateonlyField('Desde','desde1');
		$edit->desde1->rule='chfecha';
		$edit->desde1->calendar=false;
		$edit->desde1->size =10;
		$edit->desde1->maxlength =8;

		$edit->hasta1 = new dateonlyField('Hasta','hasta1');
		$edit->hasta1->rule='chfecha';
		$edit->hasta1->calendar=false;
		$edit->hasta1->size =10;
		$edit->hasta1->maxlength =8;

		$edit->diashbd = new inputField('Dias','diashbd');
		$edit->diashbd->readonly=true;
		$edit->diashbd->rule='integer';
		$edit->diashbd->css_class='inputonlynum';
		$edit->diashbd->size =8;
		$edit->diashbd->maxlength =11;

		$edit->desde2 = new dateonlyField('Desde','desde2');
		$edit->desde2->rule='chfecha';
		$edit->desde2->calendar=false;
		$edit->desde2->size =10;
		$edit->desde2->maxlength =8;

		$edit->hasta2 = new dateonlyField('Hasta','hasta2');
		$edit->hasta2->rule='chfecha';
		$edit->hasta2->calendar=false;
		$edit->hasta2->size =10;
		$edit->hasta2->maxlength =8;

		$edit->diastd = new inputField('Dias','diastd');
		$edit->diastd->rule='integer';
		$edit->diastd->css_class='inputonlynum';
		$edit->diastd->size =8;
		$edit->diastd->maxlength =11;

		$edit->observa = new textareaField('Observaciones','observa');
		$edit->observa->rule='required';
		$edit->observa->cols =90;
		$edit->observa->rows =3;


		$edit->usuario   = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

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
			$data['content']  =  $this->load->view('view_solivaca', $conten, false);
		}
	}

	function aprobar(){
		$id      = $this->input->post('mid');
		$razon   = $this->db->escape($this->input->post('razon'));
		$numero  = $this->datasis->dameval('SELECT numero FROM solivaca WHERE id='.$id);
		
		//$usuario = $this->db->escape($this->session->userdata('usuario'));

		$this->db->query('UPDATE solivaca SET estatus = "A", faprob = curdate(), anexo = '.$razon. ' WHERE numero ='.$numero);
		echo $numero, $razon;
	}

	function rechazar(){
		$id      = $this->input->post('mid');
		$razon   = $this->db->escape($this->input->post('razon'));
		$numero  = $this->datasis->dameval('SELECT numero FROM solivaca WHERE id='.$id);
		//$usuario = $this->db->escape($this->session->userdata('usuario'));

		$this->db->query('UPDATE solivaca SET estatus = "R", faprob = curdate(), anexo = '.$razon. ' WHERE numero ='.$numero);
	}

	function _pre_insert($do){
		
		$numero   = $this->datasis->fprox_numero('nsolivaca');
		
		$desde1 = $do->get('desde1');
		$hasta1 = $do->get('hasta1');
		$dia1 = new DateTime($desde1);
		$dia2 = new DateTime($hasta1);
		$diff = $dia1->diff($dia2);
		$user     = $this->db->escape($this->session->userdata('usuario'));
		$codigo   = $this->datasis->dameval('SELECT a.codigo FROM pers a JOIN usuario b on CONCAT(a.nacional,a.cedula) = b.cedula WHERE b.us_codigo ='.$user);

		$do->set('numero',$numero);
		$do->set('codigo',$codigo);
		$do->set('diashbd', $diff->days);
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return true;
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

	function instalar(){

		$campos = array();
		$fields = $this->db->field_data('solivaca');

		foreach ($fields as $field){
			$campos[]=$field->name;
		}

		if (!$this->db->table_exists('solivaca')) {
			$mSQL="
			CREATE TABLE solivaca (
				id        INT(11) NOT NULL AUTO_INCREMENT,
				numero    VARCHAR(8)  NULL DEFAULT NULL,
				estatus   VARCHAR(1)  NULL DEFAULT NULL,
				fsolicita DATE        NULL DEFAULT NULL,
				codigo    VARCHAR(15) NULL DEFAULT NULL,
				desde1    DATE        NULL DEFAULT NULL,
				hasta1    DATE        NULL DEFAULT NULL,
				diashbd   INT(11)     NULL DEFAULT NULL,
				desde2    DATE        NULL DEFAULT NULL,
				hasta2    DATE        NULL DEFAULT NULL,
				faprob    DATE        NULL DEFAULT NULL,
				anexo     TEXT        NULL DEFAULT NULL,
				diastd    INT(11)     NULL DEFAULT NULL,
				observa    TEXT       NULL DEFAULT NULL,
				usuario   VARCHAR(50)  NULL DEFAULT NULL,
			  PRIMARY KEY (id)
			) ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}

		if(!in_array('faprob',     $campos)) $this->db->query('ALTER TABLE solivaca ADD COLUMN faprob      DATE         NULL DEFAULT NULL');
		if(!in_array('anexo',      $campos)) $this->db->query('ALTER TABLE solivaca ADD COLUMN anexo       TEXT         NULL DEFAULT NULL');
		if(!in_array('usuario',    $campos)) $this->db->query('ALTER TABLE solivaca ADD COLUMN usuario     VARCHAR(50)  NULL DEFAULT NULL');
		if(!in_array('estatus',    $campos)) $this->db->query('ALTER TABLE solivaca ADD COLUMN estatus     VARCHAR(1)  NULL DEFAULT NULL');
		//$campos=$this->db->list_fields('solivaca');
		//if(!in_array('<#campo#>',$campos)){ }

		if(!$this->db->table_exists('view_solivaca')) {
			$mSQL = '
			CREATE ALGORITHM=UNDEFINED DEFINER=`'.$this->db->username.'`@`'.$this->db->hostname.'` 
			SQL SECURITY INVOKER VIEW `view_solivaca` AS 
			select `a`.`id` AS `id`,`a`.`estatus` AS `estatus`,`a`.`numero` AS `numero`,`a`.`fsolicita` AS `fsolicita`,`a`.`codigo` AS `codigo`,`a`.`desde1` AS `desde1`,`a`.`hasta1` AS `hasta1`,`a`.`diashbd` AS `diashbd`,`a`.`desde2` AS `desde2`,`a`.`hasta2` AS `hasta2`,`a`.`diastd` AS `diastd`,`a`.`observa` AS `observa`,concat(`b`.`nombre`," ",`b`.`apellido`) AS `nombre` from (`solivaca` `a` join `pers` `b` on(`a`.`codigo` = `b`.`codigo`))
			';


			$this->db->simple_query($mSQL);
		}

	}

	
}

?>
