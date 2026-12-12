<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Chofer extends Controller {
	var $mModulo = 'CHOFER';
	var $titp    = 'Choferes y ayudantes';
	var $tits    = 'Choferes y ayudantes';
	var $url     = 'ventas/chofer/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CHOFER', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'155','titulo'=>'Choferes','mensaje'=>'Choferes','panel'=>'DESPACHO','ejecutar'=>'ventas/chofer','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		//$grid->wbotonadd(array('id'=>'bautoriza',   "img"=>"images/pdf_logo.gif",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
		$grid->wbotonadd(array('id'=>'bautoriza', 'img'=>'assets/default/images/print.png', 'alt' => 'Autorizaci&oacute;n', 'label' => 'Autorizaci&oacute;n'));
		$grid->wbotonadd(array('id'=>'reseteouuid', 'img'=>'images/delete.png', 'alt' => 'Reseteo IMEI', 'label' => 'Reseteo IMEI'));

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
		$param['listados']    = $this->datasis->listados('CHOFER', 'JQ');
		$param['otros']       = $this->datasis->otros('CHOFER', 'JQ');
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

		$bodyscript .= '
		function choferadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		$("#reseteouuid").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
					$.ajax({
					url: \'reseteoimei/\'+id,
					type: \'post\',
					success: function (data) {
						console.log(data);
						if (data==1) { 
							$.prompt("<h1>Se reseteo el telefono exitosamente</h1>");
						} else { 
							$.prompt("<h1>Error intente nuevamente</h1>");
						}
					}
					});
			}else{	
				$.prompt("<h1>Por favor Seleccione un chofer</h1>");
			}
		});';


		$bodyscript .= '
		function choferedit(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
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
		function chofershow(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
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
		function choferdel() {
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminado");
								jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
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
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';
		//Wraper de javascript
		$bodyscript .= '
		$(function(){
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = jQuery("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$opt = array();
		$query = $this->db->query("SELECT codigo, CONCAT_WS(' ',codigo,descrip,capacidad,placa) AS v FROM flota WHERE activo='S' ORDER BY descrip");
		foreach($query->result() as $row){
			$opt[$row->codigo] = $row->v;
		}

		$fflota = str_replace("\n",'',addslashes(form_dropdown('flota', $opt,array(),'id="flota"')));
		$bodyscript .= '
		$("#bautoriza").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.tipo=="C" || ret.tipo=="B"){
					var url = \''.site_url('formatos/ver/CHOFERAUT').'/\';
					$.prompt("<b>Elija el Veh&iacute;culo:</b><br>'.$fflota.'",{
						buttons: { "Aceptar": true},
						submit: function(e,v,m,f){
							var w = window.open("'.site_url('ajax/dummy').'","ctrabajo", \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
							var fform  = document.createElement("form");
							fform.setAttribute("target", "ctrabajo");
							fform.setAttribute("method", "post");
							fform.setAttribute("action", url);

							var iinput = document.createElement("input");
							iinput.setAttribute("type", "hidden");
							iinput.setAttribute("name", "chofer");
							iinput.setAttribute("value",ret.codigo);
							fform.appendChild(iinput);

							var iinput2 = document.createElement("input");
							iinput2.setAttribute("type", "hidden");
							iinput2.setAttribute("name", "flota");
							iinput2.setAttribute("value",$("#flota").val());
							fform.appendChild(iinput2);

							var cuerpo = document.getElementsByTagName("body")[0];
							cuerpo.appendChild(fform);
							fform.submit();
							w.focus();
							cuerpo.removeChild(fform);
						}
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un chofer activo</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un chofer activo</h1>");
			}
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 350, width: 500, modal: true,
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/CHOFER').'/\'+res.id+\'/id\'').';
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
			autoOpen: false, height: 300, width: 500, modal: true,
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
					jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 30,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('cedula');
		$grid->label('C&eacute;dula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('comision');
		$grid->label('Com.%');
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


		$grid->addField('telefono');
		$grid->label('Tel&eacute;fono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 130,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:13, maxlength: 13 }',
		));


		$grid->addField('direc1');
		$grid->label('Direcci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:35, maxlength: 35 }',
		));


		$grid->addField('direc2');
		$grid->label('Direci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:35, maxlength: 35 }',
		));

		$grid->addField('uuid');
		$grid->label('Movil UUID');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 200,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}'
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
		$grid->setOndblClickRow('');

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				if(aData.tipo == "C"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#5BDB5B"},{title:"Chofer"});
				}else if(aData.tipo == "A"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#FFBB00"},{title:"Ayudante"});
				}else if(aData.tipo == "B"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#39B939"},{title:"Ambos (Ayudante y Chofer)"});
				}else if(aData.tipo == "I"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#C90623"},{title:"Inactivo"});
				}else if(aData.tipo == "S"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#1E90FF"},{title:"Supervisor"});
				}
			}'
		);

		$grid->setOnSelectRow('
			function(id){
				if(id){
					$.ajax({url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			}'
		);

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('$("#RightPane").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('CHOFER','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CHOFER','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('CHOFER','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('CHOFER','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: choferadd, editfunc: choferedit, delfunc: choferdel, viewfunc: chofershow');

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

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('chofer');

		$response   = $grid->getData('chofer', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData(){ }

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
		});';

		$edit = new DataEdit('', 'chofer');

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

		$edit->codigo = new inputField('C&oacute;digo','codigo');
		$edit->codigo->rule='required|alpha_numeric';
		$edit->codigo->size =7;
		$edit->codigo->maxlength =5;

		$edit->tipo = new dropdownField ('Tipo', 'tipo');
		$edit->tipo->style ='width:110px;';
		$edit->tipo->option('','Seleccionar');
		$edit->tipo->option('C','Chofer');
		$edit->tipo->option('A','Ayudante');
		$edit->tipo->option('B','Ambos');
		$edit->tipo->option('S','Supervisor');
		$edit->tipo->option('I','Inactivo');
		$edit->tipo->rule='required|enum[C,B,A,I,S]';

		$edit->cedula = new inputField('C&eacute;dula','cedula');
		$edit->cedula->rule='chci';
		$edit->cedula->size =17;
		$edit->cedula->maxlength =15;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =32;
		$edit->nombre->maxlength =30;

		$edit->comision = new inputField('Comisi&oacute;n %','comision');
		$edit->comision->rule='max_length[15]|numeric|porcent';
		$edit->comision->css_class='inputnum';
		$edit->comision->size =9;
		$edit->comision->maxlength =10;

		$edit->direc1 = new inputField('Direcci&oacute;n 1','direc1');
		$edit->direc1->rule='';
		$edit->direc1->size =37;
		$edit->direc1->maxlength =35;

		$edit->direc2 = new inputField('Direcci&oacute;n 2','direc2');
		$edit->direc2->rule='';
		$edit->direc2->size =37;
		$edit->direc2->maxlength =35;

		$edit->telefono = new inputField('Tel&eacute;fono','telefono');
		$edit->telefono->rule='';
		$edit->telefono->size =15;
		$edit->telefono->maxlength =13;

		$edit->uuid = new inputField('Movil UUID','uuid');
		$edit->uuid->rule ='unique';
		$edit->uuid->size =32;
		$edit->uuid->maxlength =100;
		$edit->uuid->append('Dispositivo movil');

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

	function reseteoimei($a){
		$bd=$this->db->query("SELECT MID(cedula,2,12) cedula FROM chofer WHERE id='$a'")->row();

		$bd2=$this->db->query("UPDATE pers SET UUID=NULL WHERE cedula='$bd->cedula';");

		if($bd2>0) { echo '1'; }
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
		$codigo  = $do->get('codigo');
		$dbcodigo= $this->db->escape($codigo);

		$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM reparto WHERE chofer=${dbcodigo}"));
		if($check){
			$do->error_message_ar['pre_del']='No se puede eliminar un chofer con repartos asociados';
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$tipo    = $do->get('tipo');
		$codigo  = $do->get('codigo');
		$comision= $do->get('comision');
		$nombre  = $do->get('nombre');
		$cedula  = $do->get('cedula');
		$primary = implode(',',$do->pk);
		logusu($do->table,"Chofer ${codigo} CREADO, Nombre: ${nombre}, Cedula: ${cedula}, Tipo: ${tipo}, Comision: ${comision}, id: ${primary}");
	}

	function _post_update($do){
		$tipo    = $do->get('tipo');
		$codigo  = $do->get('codigo');
		$comision= $do->get('comision');
		$nombre  = $do->get('nombre');
		$cedula  = $do->get('cedula');
		$primary =implode(',',$do->pk);
		logusu($do->table,"Chofer ${codigo} MODIFICADO, Nombre: ${nombre}, Cedula: ${cedula}, Tipo: ${tipo}, Comision: ${comision}, id: ${primary}");
	}

	function _post_delete($do){
		$tipo    = $do->get('tipo');
		$codigo  = $do->get('codigo');
		$comision= $do->get('comision');
		$nombre  = $do->get('nombre');
		$cedula  = $do->get('cedula');
		$primary =implode(',',$do->pk);
		logusu($do->table,"Chofer ${codigo} ELIMINADO, Nombre: ${nombre}, Cedula: ${cedula}, Tipo: ${tipo}, Comision: ${comision}, id: ${primary}");
	}

	function tabla($id=0){
		$id = intval($id);
		if($id>0){
			$salida = '';
			$dprom  = $this->datasis->dameval('SELECT CEIL(AVG(DATEDIFF(a.entregado,a.fecha))) AS v FROM reparto AS a WHERE a.tipo="E" AND a.entregado IS NOT NULL AND a.fecha >= CURDATE() - INTERVAL 60 DAY');
			$dprom  = intval($dprom);
			if($dprom==0) $dprom=5;
			$fdesde = date('Ymd',mktime(0, 0, 0, date('n'), date('j')-$dprom));
			$hoy    = date('Ymd');
			$chcod  = $this->datasis->dameval("SELECT codigo FROM chofer WHERE id=${id}");
			if(empty($chcod)){ return false; }
			$dbchcod = $this->db->escape($chcod);

			$mSQL = "SELECT a.id,a.tipo, a.fecha, b.descrip
				FROM reparto AS a
				JOIN flota   AS b ON a.vehiculo=b.codigo
				WHERE ${dbchcod} IN (a.chofer, COALESCE(a.ayudante1, a.ayudante2,'')) AND
					fecha BETWEEN ${fdesde} AND ${hoy} AND a.tipo IN ('P','C')
				ORDER BY a.fecha, a.id DESC LIMIT 1";
			$query = $this->db->query($mSQL);
			foreach($query->result() as $row){
				$dbreparto = $this->db->escape($row->id);
				$sql = "SELECT nombre,COUNT(*) AS cana
					FROM sfac WHERE reparto=${dbreparto} AND tipo_doc<>'X'
					GROUP BY cod_cli ORDER BY nombre";
				$qq  = $this->db->query($sql);
				if($qq->num_rows() > 0){
					$descrip = ucwords(mb_strtolower($row->descrip));
					$descrip = (preg_match('//u', $row->descrip)? $descrip : utf8_encode($descrip));

					$fecha=dbdate_to_human($row->fecha);
					$color=$coment='';
					if($row->tipo=='C'){
						$coment= ' cargado';
						$color = '#FFDD00';
					}else{
						$coment= ' pendiente';
						$color = '#5BDB5B';
					}
					$salida .= '<table width=\'100%\' border=\'1\'>';
					$salida .= '<tr bgcolor=\''.$color.'\'><th colspan=\'2\' title=\'Fecha: '.$fecha.', Veh&iacute;culo: '.htmlentities($descrip).'\'>Reparto '.$coment.': <b>'.$row->id.'</b></th></tr>';
					foreach($qq->result() as $rrow){
						$nombre = ucwords(mb_strtolower($rrow->nombre));
						$nombre = (preg_match('//u', $rrow->nombre)? $nombre : utf8_encode($nombre));
						$salida.= '<tr><td style="text-align:left;">'.htmlentities($nombre).'</td></tr>';
					}
					$salida .= '</table>';
				}
			}
			echo $salida;
		}
	}

	function instalar(){
		if (!$this->db->table_exists('chofer')) {
			$mSQL="CREATE TABLE `chofer` (
				`codigo` VARCHAR(5) NOT NULL DEFAULT '',
				`tipo` CHAR(1) NOT NULL DEFAULT '',
				`cedula` VARCHAR(15) NULL DEFAULT NULL,
				`nombre` VARCHAR(30) NULL DEFAULT NULL,
				`comision` DECIMAL(10,2) NULL DEFAULT NULL,
				`direc1` VARCHAR(35) NULL DEFAULT NULL,
				`direc2` VARCHAR(35) NULL DEFAULT NULL,
				`telefono` VARCHAR(13) NULL DEFAULT NULL,
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `chofer` (`codigo`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC
			AUTO_INCREMENT=1";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('chofer');

		if(!in_array('comision',$campos)){
			$mSQL="ALTER TABLE chofer ADD COLUMN comision DECIMAL(10,2) AFTER nombre";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('tipo',$campos)){
			$mSQL="ALTER TABLE `chofer` ADD COLUMN `tipo` CHAR(1) NOT NULL DEFAULT '' AFTER `codigo`;";
			$this->db->simple_query($mSQL);

			$mSQL="UPDATE chofer SET tipo='C'";
			$this->db->simple_query($mSQL);
		}
		if(!in_array('uuid',    $campos)) $this->db->query("ALTER TABLE chofer ADD COLUMN uuid VARCHAR(100) NULL DEFAULT NULL COMMENT 'Dispositivo movil' ");

	}
}
