<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Depomov extends Controller {
	var $mModulo = 'DEPOMOV';
	var $titp    = 'Movimientos de Depósitos';
	var $tits    = 'Movimientos de Depósitos';
	var $url     = 'inventario/depomov/';
	var $_lcodigo= array();

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		if(!$this->secu->es_shell()){
			$this->datasis->modulo_nombre('DEPOMOV', $ventana=0, $this->titp);
		}

		if(!$this->db->table_exists('deposida')){
			$mSQL="CREATE TABLE `deposida` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`ubica` VARCHAR(9) NULL DEFAULT NULL,
				`usuario` VARCHAR(20) NULL DEFAULT NULL,
				PRIMARY KEY (`id`)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		$ww = '';
		$arr_ubica= array();
		$dbusuario= $this->db->escape($this->secu->usuario());
		$sql      = "SELECT ubica FROM deposida WHERE usuario=${dbusuario}";
		$query    = $this->db->query($sql);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$arr_ubica[] = $this->db->escape(trim($row->ubica));
			}
		}
		if(count($arr_ubica)>0){
			$ww = 'WHERE a.ubica IN ('.implode(',',$arr_ubica).')';
		}

		$query  = $this->db->query('SELECT a.ubica AS ind, CONCAT(a.ubica,\'-\',a.descrip) val FROM sinvubica AS a  '.$ww.' ORDER BY ubica');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$val = trim($row->val);
				$ind = trim($row->ind);
				$this->arr_ubica[$ind]=$val;
			}
		}
	}

	function index(){
		$this->instalar();
		redirect($this->url.'jqdatag');
	}

	//***************************
	//Layout en la Ventana
	//
	//***************************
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
		$grid->wbotonadd(array('id'=>'imprime','img'=>'assets/default/images/print.png' ,'alt' => 'Reimprimir', 'label'=>'Imprimir Movimiento'));
		$grid->wbotonadd(array('id'=>'bconteo','img'=>'images/contador.png'  ,'alt' => 'Conteo f&iacute;sico', 'label'=>'Crear F&iacute;sico'));
		$grid->wbotonadd(array('id'=>'gconteo','img'=>'images/contador.png'  ,'alt' => 'Guardar Conteo', 'label'=>'Guardar Conteo'));
		$grid->wbotonadd(array('id'=>'gkardex','img'=>'images/inventario.png','alt' => 'Kardex', 'label'=>'Kardex de Dep&oacute;sito'));

		$ban=$this->datasis->sidapuede('DEPOMOVOTR','AUDITORIA%');
		if($ban){
			$grid->wbotonadd(array('id'=>'gaudit' ,'img'=>'images/checklist.png' ,'alt' => 'Auditoria', 'label'=>'Auditor&iacute;a'));
		}

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('DEPOMOV', 'JQ');
		$param['otros']        = $this->datasis->otros('DEPOMOV', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu(substr($this->url,0,-1));
		$this->load->view('jqgrid/crud2',$param);

	}

	//***************************
	//Funciones de los Botones
	//***************************
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '<script type="text/javascript">';


		$bodyscript .= '
		jQuery("#imprime").click( function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(ret.anulado=="N"){
					'.$this->datasis->jwinopen(site_url('formatos/ver/DEPOMOV').'/\'+id+"/id"').';
				}else{
					$.prompt("<h1>Documento Anulado, no se puede imprimir</h1>");
				}
			} else { $.prompt("<h1>Por favor Seleccione un movimiento</h1>");}
		});';

		$bodyscript .= '
		function depomovadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function depomovedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				if(ret.tipo=="I"){
					metodo="dataediti";
				}else{
					metodo="dataedit";
				}
				$.post("'.site_url($this->url).'/"+metodo+"/modify/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function depomovshow(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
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
		function depomovdel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if(json.status == "A"){
								apprise("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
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

		$ubicdd = addslashes(str_replace("\n",'',form_dropdown('xubica', $this->arr_ubica, '','id=\'xubica\'')));
		$bodyscript .= '
		$("#bconteo").click( function() {
			$.prompt("<h2>Seleccione la ubicaci&oacute;n a la que le desea realizar el conteo:</h2> '.$ubicdd.'",{
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.post("'.site_url($this->url.'creaconteo').'/",{ ubica : $("#xubica").val() },
						function (data){
							$("#newapi'.$grid0.'").trigger("reloadGrid");
						});
					}
				}
			});

		});';

		$bodyscript .= '
		$("#gconteo").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h2>Seguro que desea guardar el conteo?</h2>",{
					buttons: { Aceptar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.post("'.site_url($this->url.'guardaconteo').'/"+id,
							function (data){
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							});
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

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

			$("#gconteo").hide();
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Guardar": function() {
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
					var bValid = true;
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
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
									$("#fedita").dialog( "close" );
									grid.trigger("reloadGrid",[{current:true}]);
									'.$this->datasis->jwinopen(site_url('formatos/ver/DEPOMOV').'/\'+json.pk.id+\'/id\'').';
									return true;
								}else{
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					});
				},
				"Cancelar": function(){
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
					$("#fedita").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function() {
				$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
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
					$(this).dialog( "close" );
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

		$url = site_url($this->url.'kardex');
		$bodyscript .= '
		$("#gkardex").click( function(){
			var myWindow = window.open("'.$url.'", "Kardex de dep&oacute;sito", "width=800, height=600");
		});';

		$url = site_url($this->url.'auditoria');
		$bodyscript .= '
		$("#gaudit").click( function(){
			var myWindow = window.open("'.$url.'", "Auditor&iacute;a de dep&oacute;sito", "width=800, height=600");
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 50,
			'editable'      => 'false',
			'search'        => 'true'
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 35,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));

		$grid->addField('origen');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 35,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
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

		$grid->addField('numero');
		$grid->label('Nro.Documento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('clipro');
		$grid->label('Agente');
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
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('ubica');
		$grid->label('Ubicaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:9, maxlength: 9 }',
		));

		$grid->addField('anulado');
		$grid->label('Anulado');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'"
		));

		$grid->addField('autoaudit');
		$grid->label('A.Audit.');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'false',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'true'
		));


		$grid->addField('audicoment');
		$grid->label('A.Coment.');
		$grid->params(array(
			'frozen'        => 'false',
			'width'         => 150,
			'editable'      => 'false',
			'search'        => 'true'
		));

		$grid->addField('observa');
		$grid->label('Observaci&oacute;n');
		$grid->params(array(
			'frozen'        => 'false',
			'width'         => 150,
			'editable'      => 'false',
			'search'        => 'true'
		));

		$grid->addField('idd');
		$grid->label('Apuntador');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'false',
			'width'         => 50,
			'editable'      => ($this->secu->essuper())? 'true' : 'false',
			'search'        => 'true'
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
					var ret = $(gridId1).getRowData(id);
					if(ret.tipo=="I"){
						$("#gconteo").show();
						$("#bconteo").hide();
					}else{
						$("#gconteo").hide();
						$("#bconteo").show();

						$.ajax({
							url: "'.site_url($this->url).'/tabla/"+id,
							success: function(msg){
								$("#ladicional").html(msg);
							}
						});

					}
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}
		');

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				if(aData.anulado=="N"){
					if(aData.tipo == "E"){
						$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#5BDB5B"},{title:"Entrada de productos"});
					}else if(aData.tipo =="S"){
						$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#FF5454"},{title:"Salida de productos"});
					}else if(aData.tipo =="I"){
						$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#FFBB00"},{title:"Conteo de inventario previo"});
					}
				}else{
					$(this).jqGrid( "setCell", rid, "id","", {color:"#FFFFFF", background:"#FF5454"},{title:"Documento anulado"});
				}

				if(aData.origen=="C"){
					$(this).jqGrid( "setCell", rid, "origen","", "",{title:"Compra"});
				}else if(aData.origen=="A"){
					$(this).jqGrid( "setCell", rid, "origen","", "",{title:"Ajuste"});
				}else if(aData.origen=="R"){
					$(this).jqGrid( "setCell", rid, "origen","", "",{title:"Reparto"});
				}else if(aData.origen=="V"){
					$(this).jqGrid( "setCell", rid, "origen","", "",{title:"Venta"});
				}else if(aData.origen=="T"){
					$(this).jqGrid( "setCell", rid, "origen","", "",{title:"Cargo/Descargo"});
				}else if(aData.origen=="S"){
					$(this).jqGrid( "setCell", rid, "origen","", "",{title:"Transferencia"});
				}else if(aData.origen=="O"){
					$(this).jqGrid( "setCell", rid, "origen","", "",{title:"Consignación a Cliente"});
				}if(aData.origen=="N"){
					$(this).jqGrid( "setCell", rid, "origen","", "",{title:"Consignación a Proveedor"});
				}else if(aData.origen=="I"){
					$(this).jqGrid( "setCell", rid, "origen","", "",{title:"Inventario físico"});
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(   $this->datasis->sidapuede('DEPOMOV','INCLUIR%' ));
		$grid->setEdit(  $this->datasis->sidapuede('DEPOMOV','MODIFICA%'));
		$grid->setDelete($this->datasis->sidapuede('DEPOMOV','BORR_REG%'));
		$grid->setSearch($this->datasis->sidapuede('DEPOMOV','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: depomovadd, editfunc: depomovedit, delfunc: depomovdel, viewfunc: depomovshow');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('depomov');

		$response   = $grid->getData('depomov', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'Inhabilitado';
		}elseif($oper == 'edit'){
			if($this->secu->essuper()){
				$posibles=array('idd');
				foreach($data as $ind=>$val){
					if(!in_array($ind,$posibles)){
						echo 'Campo no permitido ('.$ind.')';
						return false;
					}
				}
				$data['autoaudit']  = 0;
				$data['audicoment'] = '';

				$this->db->where('id', $id);
				$this->db->update('depomov', $data);
				logusu('depomov',"Movimiento de deposito ${id} MODIFICADO");
				echo 'Movimiento Modificado';
			}
		}elseif($oper == 'del'){
			echo 'Inhabilitado';
		}
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgridit( $deployed = false ){
		$editar = 'false';
		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:80, maxlength: 80 }',
		));

		$grid->addField('cana');
		$grid->label('Cantidad');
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
		$grid->label('Vencimiento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->setShrinkToFit('false');
		#Set url
		$grid->setUrlput(site_url($this->url.'setdatait/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));
		$grid->setRowNum(1000);

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdatait($id = 0){
		if($id===0){
			$id = $this->datasis->dameval('SELECT MAX(id) AS val FROM depomov');
		}
		if(empty($id)) return ''; else $id = intval($id);
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM depomovit WHERE id_depomov=${id}";
		$response= $grid->getDataSimple($mSQL);
		$rs      = $grid->jsonresult($response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait(){
	}

	//***********************************
	// DataEdit
	//***********************************

	function _dataedit(){
		$this->rapyd->load('dataobject','datadetails');

		$do = new DataObject('depomov');
		$do->rel_one_to_many('depomovit','depomovit',array('id'=>'id_depomov'));
		$edit = new DataDetails($this->tits,$do);

		$edit->on_save_redirect=false;
		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

		$edit->id = new inputField('N&uacute;mero','id');
		$edit->id->rule = '';
		$edit->id->size = 10;
		$edit->id->apply_rules=false;
		$edit->id->maxlength =22;
		$edit->id->mode = 'autohide';
		$edit->id->when = array('show');

		$edit->clipro = new inputField('Agente','clipro');
		$edit->clipro->rule='condi_required|callback_chclipro';
		$edit->clipro->size =7;
		$edit->clipro->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->size =40;
		$edit->nombre->maxlength =100;
		$edit->nombre->type='inputhidden';

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='condi_required|callback_chnumero';
		$edit->numero->size =20;
		$edit->numero->maxlength =100;

		$edit->origen = new dropdownField('Or&iacute;gen', 'origen');
		$edit->origen->rule='required|enum[R,C,T,V,A,S,O]';
		$edit->origen->option('','Seleccionar');
		$edit->origen->option('A','Ajuste');
		$edit->origen->option('R','Reparto');
		$edit->origen->option('C','Compra');
		$edit->origen->option('V','Venta');
		$edit->origen->option('T','Cargo/Descargo');
		$edit->origen->option('S','Transferencia');
		$edit->origen->option('O','Consignación Cli.');
		//$edit->origen->option('N','Consignación Prv.'); //Implementado pero desactivado
		$edit->origen->mode = 'autohide';
		$edit->origen->style='width:130px;white-space:nowrap;';

		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->rule='required|enum[E,S]';
		$edit->tipo->option('','Seleccionar');
		$edit->tipo->option('E','Entrada');
		$edit->tipo->option('S','Salida');
		$edit->tipo->mode = 'autohide';
		$edit->tipo->style='width:130px;white-space:nowrap;';

		$edit->ubica = new dropdownField('Ubicaci&oacute;n', 'ubica');
		$edit->ubica->rule='required';
		if(count($this->arr_ubica)>1)
			$edit->ubica->option('','Seleccionar');
		$edit->ubica->options($this->arr_ubica);
		$edit->ubica->style='width:120px;white-space:nowrap;';
		$edit->ubica->mode = 'autohide';

		$edit->observa = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->rows = 2;
		$edit->observa->style='width:100%;';

		$edit->auxiliar = new textareaField('', 'auxiliar');
		$edit->auxiliar->rows = 2;
		$edit->auxiliar->style='display:none;';

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		//******************************************************************
		// Detalle
		$edit->codigo = new inputField('Codigo','codigo_<#i#>');
		$edit->codigo->rule='required|existesinv|callback_chrcodigo[<#i#>]';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;
		$edit->codigo->db_name = 'codigo';
		$edit->codigo->rel_id ='depomovit';

		$edit->descrip = new inputField('Descrip','descrip_<#i#>');
		$edit->descrip->rule='';
		$edit->descrip->size =40;
		$edit->descrip->maxlength =80;
		$edit->descrip->db_name = 'descrip';
		$edit->descrip->type='inputhidden';
		$edit->descrip->rel_id ='depomovit';

		$edit->vence = new dateonlyField('Vence','vence_<#i#>');
		$edit->vence->rule='chfecha';
		$edit->vence->size =10;
		$edit->vence->maxlength =8;
		$edit->vence->db_name = 'vence';
		$edit->vence->rel_id ='depomovit';
		$edit->vence->calendar=false;

		$edit->lote = new inputField('Lote','lote_<#i#>');
		$edit->lote->rule='strtoupper|trim';
		$edit->lote->size =20;
		$edit->lote->db_name = 'lote';
		$edit->lote->maxlength =50;
		$edit->lote->rel_id ='depomovit';

		$edit->cana = new inputField('Cana','cana_<#i#>');
		$edit->cana->rule='numeric';
		$edit->cana->css_class='inputnum';
		$edit->cana->size =12;
		$edit->cana->db_name = 'cana';
		$edit->cana->maxlength =10;
		$edit->cana->rel_id ='depomovit';
		//******************************************************************

		return $edit;
	}

	function dataediti(){
		$edit=$this->_dataedit();

		$edit->clipro->mode = 'autohide';
		$edit->numero->mode = 'autohide';
		$edit->origen->option('I','Inventario');
		$edit->tipo->option('I','Inventario');
		$edit->tipo->rule='required|enum[I]';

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
			$this->load->view('view_depomov', $conten);
		}
	}


	function dataedit(){
		$edit=$this->_dataedit();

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
			$this->load->view('view_depomov', $conten);
		}
	}

	function _pre_insert($do){
		$tipo   = trim($do->get('tipo'));
		$origen = trim($do->get('origen'));
		$ubica  = trim($do->get('ubica'));
		$do->rm_get('id');

		$vacio   = 0;
		$citrows = $do->count_rel('depomovit');
		for($i=0;$i<$citrows;$i++){
			$codigo = trim($do->get_rel('depomovit','codigo',$i));
			if(empty($codigo)){
				$do->rel_rm('depomovit',$i);
				$vacio++;
			}
		}

		if($vacio==$citrows){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Debe tener al menos un producto.';
			return false;
		}


		$checkcana = false;
		if($tipo=='S' || $origen=='V' || $origen=='A'){
			if($origen=='V' && $tipo=='E') unset($_POST['ubica']);
			ob_start();
				$this->_ajaxit();
				$json_canas=ob_get_contents();
			@ob_end_clean();
			$arr_canas = json_decode($json_canas, true);
			if(count($arr_canas)){
				$canas_arr = array();
				foreach($arr_canas as $vals){
					$ind = trim($vals['codigo']);
					if(isset($canas_arr[$ind])){
						$canas_arr[$ind] += floatval($vals['cana']);
					}else{
						$canas_arr[$ind] = floatval($vals['cana']);
					}
				}
				$checkcana = true;
			}
			$_POST['ubica'] = $ubica;
		}

		for($i=0;$i<$citrows;$i++){
			$codigo = trim($do->get_rel('depomovit','codigo',$i));
			if(empty($codigo)){ $do->rel_rm('depomovit',$i); }
			if($checkcana){
				$cana   = floatval($do->get_rel('depomovit','cana',$i));
				if(!isset($canas_arr[$codigo])) $canas_arr[$codigo] = 0;
				$canas_arr[$codigo] = $canas_arr[$codigo]-$cana;
				if($canas_arr[$codigo]<0){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Esta entregando de m&aacute;s el producto '.$codigo. ' por '.abs($canas_arr[$codigo]).' unidades';
					return false;
				}
			}
			$lote   = $do->get_rel('depomovit','lote'  ,$i);
			$vence  = $do->get_rel('depomovit','vence' ,$i);

			if(empty($lote))  $do->set_rel('depomovit','lote' ,''  ,$i);
			if(empty($vence)) $do->set_rel('depomovit','vence','0000-00-00',$i);
		}

		if($origen == 'T' || $origen == 'S'){
			$numero = $this->datasis->fprox_numero('ndepomovt');
			$do->set('numero',$numero);
			$do->set('clipro',$this->secu->usuario());
			$do->set('nombre',$this->secu->getnombre());
		}

		$fecha = date('Y-m-d');
		$do->set('fecha'  ,$fecha);
		$do->set('anulado','N');

		return true;
	}

	function _pre_update($do){
		$tipo     = $do->get('tipo');
		$origen   = $do->get('origen');
		$estampa  = $do->get('estampa');
		$dbestampa= $this->db->escape($estampa);

		$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM depomov WHERE origen='I' AND estampa>${dbestampa}");
		$cana = intval($cana);
		if($cana>0){
			$do->error_message_ar['pre_upd']='No se puede editar un registro cuando existe un inventario fisico posterior.';
			return false;
		}

		if($origen=='C' || $origen=='V' || $origen=='S' || ($tipo!='I' && $origen=='I')){
			$do->error_message_ar['pre_upd']='No se puede editar cuando el origen es Compra o Venta o Inventario.';
			return false;
		}

		$cana = $do->count_rel('depomovit');
		for($i=0;$i<$cana;$i++){
			$lote  = $do->get_rel('depomovit','lote'  ,$i);
			$vence = $do->get_rel('depomovit','vence' ,$i);

			if(empty($lote))  $do->set_rel('depomovit','lote' ,''  ,$i);
			if(empty($vence)) $do->set_rel('depomovit','vence','0000-00-00',$i);
		}
		return true;
	}

	function _pre_delete($do){
		$id       = intval($do->get('id'));
		$tipo     = $do->get('tipo');
		$anulado  = $do->get('anulado');
		$origen   = $do->get('origen');
		$transac  = $do->get('transac');
		$clipro   = $do->get('clipro');
		$ubica    = $do->get('ubica');
		$estampa  = $do->get('estampa');
		$idd      = intval($do->get('idd'));
		$dbtransac= $this->db->escape($transac);
		$dbclipro = $this->db->escape($clipro);
		$dbestampa= $this->db->escape($estampa);
		if($anulado=='A'){
			$do->error_message_ar['pre_del']='Registro ya esta anulado';
			return false;
		}

		$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM depomov WHERE origen='I' AND estampa>${dbestampa}");
		$cana = intval($cana);
		if($cana>0){
			$do->error_message_ar['pre_del']='No se puede enular un registro cuando existe un inventario fisico posterior.';
			return false;
		}

		if($tipo=='I') return true;

		if($origen=='C'){
			$actuali  = $this->datasis->dameval("SELECT actuali>fecha FROM scst WHERE transac = ${dbtransac} AND proveed=${dbclipro}");
			$actuali  = intval($actuali);

			if($actuali>0){
				$do->error_message_ar['pre_del']='Debe primero reversar la compra asociada este movimiento en administracion';
				return false;
			}
		}elseif($origen=='V'){
			$fnumero  = $do->get('numero');
			$dbfnumero= $this->db->escape($fnumero);
			if($tipo=='E'){
				$mSQL="SELECT numero,id FROM sfac WHERE tipo_doc='D' AND transac = ${dbtransac}  AND referen='P' AND MID(numero,1,1)='_' AND factura=${dbfnumero}";
				$con=$this->db->query($mSQL);
				if($con->num_rows() > 0){
					$numero   = $con->row('numero');
					$id_sfac  = intval($con->row('id'));
				}else{
					$do->error_message_ar['pre_del']='Ya la devolucion fue procesada en administracion, no se puede reversar.';
					return false;
				}
				$ffecha = $this->datasis->dameval("SELECT fecha FROM sfac WHERE numero=${dbfnumero} AND tipo_doc='F'");

				$dbnumero= $this->db->escape($numero);
				$ivas = $this->datasis->ivaplica($ffecha);
				$t =$ivas['tasa'];
				$rt=$ivas['redutasa'];
				$st=$ivas['sobretasa'];

				$sql="SELECT aa.codigo, bb.descrip, aa.cantidad AS cana, cc.preca, bb.peso,cc.lote,
				cc.tota,cc.iva, bb.precio4, bb.ultimo, cc.pvp, cc.combo, cc.recurso, cc.detalle,cc.mostrado
				FROM (
					SELECT aaa.codigo, SUM(aaa.cantidad) AS cantidad
						FROM (
							SELECT a.codigo,(-1)*SUM(a.cana) AS cantidad
							FROM depomovit AS a
							WHERE id_depomov=${id}
							GROUP BY a.codigo
							UNION ALL
							SELECT b.codigoa AS codigo, SUM(b.cana) AS cantidad
							FROM sitems AS b
							JOIN sfac   AS c ON b.numa=c.numero AND b.tipoa=c.tipo_doc
							WHERE c.transac=${dbtransac} AND c.referen='P' AND b.numa=${dbnumero} AND tipoa='D' AND c.factura=${dbfnumero}
							GROUP BY b.codigoa
						) AS aaa
						GROUP BY aaa.codigo
						HAVING cantidad>0
					) AS aa
				JOIN sinv   AS bb ON aa.codigo=bb.codigo
				JOIN sitems AS cc ON aa.codigo=cc.codigoa AND cc.numa=${dbfnumero} AND tipoa='F'
				GROUP BY aa.codigo";

				$data=$datadet=$itdata=array();
				$itdata['numa']   = $numero;
				$itdata['tipoa']  = 'D';
				$itdata['id_sfac']= $id_sfac;

				$qquery=$this->db->query($sql);
				if($qquery->num_rows()>0){
					$data['exento']    = 0;
					$data['iva']       = $data['totals']   = 0;
					$data['totalg']    = $data['peso']     = 0;
					$data['montasa']   = $data['monredu']  = 0;
					$data['monadic']   = $data['reducida'] = 0;
					$data['sobretasa'] = $data['tasa']     = 0;

					foreach ($qquery->result() as $itrow){
						$itdata['codigoa']  = $itrow->codigo;
						$itdata['lote']     = $itrow->lote;
						$itdata['desca']    = $itrow->descrip;
						$itdata['cana']     = $itrow->cana;
						$itdata['preca']    = $itrow->preca;
						$itdata['descu']    = 0.00;
						$itdata['detalle']  = $itrow->detalle;
						$itdata['tota']     = $itrow->tota;
						$itdata['precio4']  = $itrow->precio4;
						$itdata['combo']    = $itrow->combo;
						$itdata['recurso']  = $itrow->recurso;
						$itdata['iva']      = $itrow->iva;
						$itdata['mostrado'] = $itrow->mostrado;
						$itdata['costo']    = $itrow->ultimo;
						$itdata['pvp']      = $itrow->pvp;

						$datadet[] = $itdata;

						$itiva     = $itrow->iva;
						$itimporte = $itrow->preca*$itrow->cana;
						$iva       = $itimporte*($itiva/100);

						if($itiva-$t==0){
							$data['tasa']   += $iva;
							$data['montasa']+= $itimporte;
						}elseif($itiva-$rt==0){
							$data['reducida']+= $iva;
							$data['monredu'] += $itimporte;
						}elseif($itiva-$st==0){
							$data['sobretasa']+=$iva;
							$data['monadic']  +=$itimporte;
						}else{
							$data['exento'] += $itimporte;
						}

						$data['totals'] += $itimporte;
						$data['totalg'] += $itimporte+$iva;
						$data['peso']   += $itrow->cana*$itrow->peso;
					}

					$data['totalg'] = round($data['totalg'],2);
					$data['totals'] = round($data['totals'],2);

					$mSQL=$this->db->update_string('sfac', $data, 'id='.$id_sfac);
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }

					$mSQL="DELETE FROM sitems WHERE id_sfac=${id_sfac} AND transac=${dbtransac} AND numa=${dbnumero} AND tipoa='D'";
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }

					foreach($datadet as $itdata){
						$mSQL=$this->db->insert_string('sitems', $itdata);
						$ban=$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
					}

				}else{
					$mSQL="DELETE FROM sfac WHERE  transac = ${dbtransac} AND referen='P' AND MID(numero,1,1)='_' AND tipo_doc='D' AND id=${id_sfac}";
					$this->db->simple_query($mSQL);
					$mSQL="DELETE FROM sitems WHERE  transac = ${dbtransac} AND MID(numa,1,1)='_' AND tipoa='D' AND id_sfac=${id_sfac}";
					$this->db->simple_query($mSQL);
				}
			}
		}

		$mSQL="UPDATE depomov SET anulado='A' WHERE id = ${id}";
		$this->db->simple_query($mSQL);

		if($origen=='C'){
			$rowval = $this->datasis->damerow("SELECT control,numero,proveed,transac,depo,numero,fecha FROM scst WHERE transac = ${dbtransac} AND proveed=${dbclipro}");
			if(!empty($rowval)){
				$control = $rowval['control'];
				$proveed = $rowval['proveed'];
				$transac = $rowval['transac'];
				$depo    = $rowval['depo'];
				$numero  = $rowval['numero'];
				$fecha   = $rowval['fecha'];
				$hora    = date('H:i:s');
				$estampa = date('Y-m-d');

				$itdata = $datadet = array();
				$dbcontrol = $this->db->escape($control);

				$mSQL="SELECT aa.codigo,bb.descrip,aa.cantidad, 0 AS costo, 0 AS importe,bb.iva,
					bb.precio1,bb.precio2,bb.precio3,bb.precio4,bb.ultimo
				FROM (
					SELECT aaa.codigo,SUM(aaa.cantidad) AS cantidad
					FROM (
						SELECT a.codigo,(-1)*SUM(a.cana) AS cantidad
						FROM depomovit AS a
						JOIN depomov   AS b ON a.id_depomov=b.id
						WHERE b.id=${id}
						GROUP BY a.codigo
							UNION ALL
						SELECT a.codigo,SUM(a.cantidad) AS cantidad
						FROM itscst AS a
						JOIN scst   AS b ON a.control=b.control
						WHERE b.control=${dbcontrol} AND b.proveed=${dbclipro}
						GROUP BY a.codigo
					) AS aaa
					GROUP BY codigo
					HAVING cantidad > 0
				) AS aa
				JOIN sinv AS bb ON aa.codigo=bb.codigo";
				$qquery=$this->db->query($mSQL);
				if($qquery->num_rows()>0){
					foreach ($qquery->result() as $itrow){
						$itdata['control'] = $control;
						$itdata['transac'] = $transac;
						$itdata['proveed'] = $proveed;
						$itdata['depo']    = $depo;
						$itdata['codigo']  = $itrow->codigo;
						$itdata['descrip'] = $itrow->descrip;
						$itdata['cantidad']= $itrow->cantidad;
						$itdata['fecha']   = $fecha;
						$itdata['numero']  = $numero;
						$itdata['costo']   = $itrow->costo;
						$itdata['importe'] = $itrow->importe;
						$itdata['iva']     = $itrow->iva;
						$itdata['montoiva']= $itrow->importe*($itrow->iva/100);
						$itdata['estampa'] = $estampa;
						$itdata['hora']    = $hora;
						$itdata['usuario'] = $this->session->userdata('usuario');
						$itdata['ultimo']  = $itrow->ultimo;
						$itdata['precio1'] = $itrow->precio1;
						$itdata['precio2'] = $itrow->precio2;
						$itdata['precio3'] = $itrow->precio3;
						$itdata['precio4'] = $itrow->precio4;

						$mSQL=$this->db->insert_string('itscst', $itdata);
						$datadet[]=$mSQL;
					}
					$mSQL = "DELETE FROM itscst WHERE control=${dbcontrol}";
					$this->db->simple_query($mSQL);

					foreach($datadet as $sql){
						$this->db->simple_query($sql);
					}

				}else{
					$mSQL = "DELETE FROM scst WHERE control=${dbcontrol}";
					$this->db->simple_query($mSQL);
					$mSQL = "DELETE FROM itscst WHERE control = ${dbcontrol}";
					$this->db->simple_query($mSQL);
				}
			}
		}

		$cana  = $do->count_rel('depomovit');
		for($i=0;$i<$cana;$i++){
			$itcodigo = $do->get_rel('depomovit','codigo', $i);
			$itvence  = $do->get_rel('depomovit','vence' , $i);
			$itlote   = $do->get_rel('depomovit','lote'  , $i);
			$itcana   = floatval($do->get_rel('depomovit','cana'  , $i));
			if($tipo=='E') $itcana = (-1)*$itcana;

			$data = array('codigo' => $itcodigo, 'vence' => $itvence, 'lote' => $itlote, 'cana' => $itcana, 'ubica' => $ubica);
			$sql  = $this->db->insert_string('deposinv', $data);
			$sql .= " ON DUPLICATE KEY UPDATE cana=cana+(${itcana})";
			$this->db->simple_query($sql);
		}
		$sql="DELETE FROM deposinv WHERE cana=0";
		$this->db->simple_query($sql);

		$do->error_message_ar['pre_del']='Registro anulado';
		logusu($do->table,"Movimiento de deposito ${id} ANULADO, Renglones: ${cana}");
		return false;
	}

	function _post_insert($do){
		$dbid  = intval($do->get('id'));
		$tipo  = trim($do->get('tipo'));
		$origen= trim($do->get('origen'));
		$ubica = trim($do->get('ubica'));
		$auxili= trim($do->get('auxiliar'));
		$cana  = $do->count_rel('depomovit');
		$error = $totalcana = 0;
		$addlog= '';


		for($i=0;$i<$cana;$i++){
			$itcodigo = $do->get_rel('depomovit','codigo', $i);
			$itvence  = $do->get_rel('depomovit','vence' , $i);
			$itlote   = $do->get_rel('depomovit','lote'  , $i);
			$itcana   = floatval($do->get_rel('depomovit','cana'  , $i));
			$totalcana+= $itcana;
			if($tipo=='S') $itcana = (-1)*$itcana;

			$data = array('codigo' => $itcodigo, 'vence' => $itvence, 'lote' => $itlote, 'cana' => $itcana, 'ubica' => $ubica);
			$sql  = $this->db->insert_string('deposinv', $data);
			$sql .= " ON DUPLICATE KEY UPDATE cana=cana+(${itcana})";
			$this->db->simple_query($sql);
		}

		if($origen=='C'){
			$serie    = $do->get('numero');
			$proveed  = $do->get('clipro');
			$depo     = $this->datasis->traevalor('ALMACEN');
			$tipo_doc = ($tipo=='E')? 'FC':'NC';
			$dbproveed= $this->db->escape($proveed);
			$dbserie  = $this->db->escape($serie);
			$estampa  = date('Ymd');
			$hora     = date('H:i:s');

			$mSQL="SELECT control,transac,id,numero,fecha FROM scst WHERE tipo_doc='${tipo_doc}' AND proveed=${dbproveed} AND serie=${dbserie} AND actuali<fecha";
			$con=$this->db->query($mSQL);
			if($con->num_rows() > 0){
				$transac  = $con->row('transac');
				$control  = $con->row('control');
				$fecha    = $con->row('fecha');
				$numero   = $con->row('numero');
				$id_scst  = intval($con->row('id'));
			}else{
				$transac  = $this->datasis->fprox_numero('ntransa');
				$control  = $this->datasis->fprox_numero('nscst');
				$fecha    = date('Y-m-d');
				$numero   = substr($do->get('numero'),-8);
				$id_scst  = 0;
			}
			$addlog .= ", (Compra control: ${control}, id: ${id_scst}, Transac: ${transac}, Numero: ${numero}, Tipo Doc: ${tipo_doc})";


			if($id_scst==0){
				$data = array();
				$data['tipo_doc'] = $tipo_doc;
				$data['proveed']  = $proveed;
				$data['nombre']   = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$dbproveed);
				$data['fecha']    = $fecha;
				$data['serie']    = $serie;
				$data['depo']     = $depo;
				$data['numero']   = $numero;
				$data['control']  = $control;
				$data['transac']  = $transac;
				$data['nfiscal']  = $numero;
				$data['montonet'] = $data['montotot'] = 0;
				$data['exento']   = $data['sobretasa']= 0;
				$data['reducida'] = $data['tasa']     = 0;
				$data['observa1'] = '';
				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$data['usuario']  = $this->session->userdata('usuario');

				$mSQL=$this->db->insert_string('scst', $data);
				$ban=$this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
				$lastid = $this->db->insert_id();
			}else{
				//$mSQL=$this->db->update_string('scst', $data, 'id='.$id_scst);
				//$ban=$this->db->simple_query($mSQL);
				//if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
				$lastid=$id_scst;
			}

			$itdata=$datadet=array();
			$sql="SELECT aa.codigo,bb.descrip,aa.cantidad, 0 AS costo, 0 AS importe,bb.iva,
				bb.precio1,bb.precio2,bb.precio3,bb.precio4,bb.ultimo
			FROM (
				SELECT a.codigo,SUM(a.cana) AS cantidad
				FROM depomovit AS a
				JOIN depomov   AS b ON a.id_depomov=b.id
				WHERE (b.id=${dbid} OR b.idd=${lastid}) AND b.anulado='N'
				GROUP BY a.codigo
			) AS aa
			JOIN sinv AS bb ON aa.codigo=bb.codigo";
			$qquery=$this->db->query($sql);
			if($qquery->num_rows()>0){
				foreach ($qquery->result() as $itrow){
					$itdata['control'] = $control;
					$itdata['transac'] = $transac;
					$itdata['proveed'] = $proveed;
					$itdata['depo']    = $depo;
					$itdata['codigo']  = $itrow->codigo;
					$itdata['descrip'] = $itrow->descrip;
					$itdata['cantidad']= $itrow->cantidad;
					$itdata['fecha']   = $fecha;
					$itdata['numero']  = $numero;
					$itdata['costo']   = $itrow->costo;
					$itdata['importe'] = $itrow->importe;
					$itdata['iva']     = $itrow->iva;
					$itdata['montoiva']= $itrow->importe*($itrow->iva/100);
					$itdata['estampa'] = $estampa;
					$itdata['hora']    = $hora;
					$itdata['usuario'] = $this->session->userdata('usuario');
					$itdata['ultimo']  = $itrow->ultimo;
					$itdata['precio1'] = $itrow->precio1;
					$itdata['precio2'] = $itrow->precio2;
					$itdata['precio3'] = $itrow->precio3;
					$itdata['precio4'] = $itrow->precio4;

					$mSQL=$this->db->insert_string('itscst', $itdata);
					$datadet[]=$mSQL;
				}

				if($id_scst>0){
					$dbcontrol = $this->db->escape($control);
					$mSQL="DELETE FROM itscst WHERE control=${dbcontrol} AND proveed=${dbproveed}";
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }

					$mSQL="DELETE FROM scstordc WHERE compra=${dbcontrol}";
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
				}

				foreach($datadet as $mSQL){
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
				}
			}

			//Relaciona con las ordenes de compra
			$arr_ordc = explode(',',$auxili);
			foreach($arr_ordc as $ordc){
				if(strlen($ordc)>0){
					$dbordc = $this->db->escape($ordc);
					$cc = $this->datasis->dameval("SELECT COUNT(*) FROM ordc WHERE numero=${dbordc} AND proveed=${dbproveed}");
					$cc = intval($cc);
					if($cc>0){
						$itdata= array('compra' => $control, 'orden'  => $ordc);
						$mSQL=$this->db->insert_string('scstordc', $itdata);

						$ban=$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
					}
				}
			}
			//Fin de relacion con ordenes de compra

			if($error==0){
				$dbtransac = $this->db->escape($transac);
				$mSQL = "UPDATE depomov SET transac=${dbtransac},idd=${lastid} WHERE id=${dbid}";
				$ban  = $this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
			}
		}elseif($origen=='V'){
			if($tipo=='E'){

				$fnumero  = $do->get('numero');
				$dbfnumero= $this->db->escape($fnumero);
				$rowval   = $this->datasis->damerow("SELECT
					a.vd, a.cod_cli, a.rifci, a.nombre, a.direc, a.dire1,
					a.cajero, a.almacen, a.zona, a.ciudad,a.fecha
				FROM sfac AS a
				WHERE tipo_doc='F' AND numero=${dbfnumero}");

				$mSQL="SELECT numero,transac,id FROM sfac WHERE tipo_doc='D' AND factura=${dbfnumero} AND referen='P' AND MID(numero,1,1)='_'";
				$con=$this->db->query($mSQL);
				if($con->num_rows() > 0){
					$transac  = $con->row('transac');
					$numero   = $con->row('numero');
					$id_sfac  = intval($con->row('id'));
				}else{
					$transac  = $this->datasis->fprox_numero('ntransap');
					$numero   = $this->datasis->fprox_numero('nsfacp');
					$numero[0]= '_';
					$id_sfac  = 0;
				}

				$addlog .= ", (Venta Transac: ${transac}, Numero: ${numero}, Tipo Doc: D)";
				$dbtransac= $this->db->escape($transac);
				$dbnumero = $this->db->escape($numero);

				$fecha    = date('Y-m-d');
				$hora     = date('H:i:s');
				$usuario  = $this->secu->usuario();

				$ivas = $this->datasis->ivaplica($rowval['fecha']);

				$data=array();
				$data['tipo_doc']   = 'D';
				$data['referen']    = 'P';
				$data['maestra']    = $numero;
				$data['numero']     = $numero;
				$data['fecha']      = $fecha ;
				$data['vence']      = $fecha ;
				$data['factura']    = $fnumero;
				$data['vd']         = $rowval['vd']     ;
				$data['cod_cli']    = $rowval['cod_cli'];
				$data['rifci']      = $rowval['rifci']  ;
				$data['nombre']     = $rowval['nombre'] ;
				$data['direc']      = $rowval['direc']  ;
				$data['dire1']      = $rowval['dire1']  ;
				$data['cajero']     = $rowval['cajero'] ;
				$data['almacen']    = $rowval['almacen'];
				$data['zona']       = $rowval['zona']   ;
				$data['ciudad']     = $rowval['ciudad'] ;
				$data['usuario']    = $usuario;
				$data['estampa']    = $fecha;
				$data['hora']       = $hora;
				$data['transac']    = $transac;
				$data['inicial']    = 0;
				$data['nfiscal']    = '';
				$data['comision']   = '';
				$data['pagada']     = '';
				$data['sepago']     = 'N';
				$data['manual']     = 'N';
				$data['vexenta']    = 'N';
				$data['dias']       = 0;
				$data['fpago']      = '0000-00-00';
				$data['comical']    = 0.00;
				$data['status']     = $data['observa']    = '';
				$data['observ1']    = $data['devolu']     = '';
				$data['pedido']     = $data['orden']      = '';
				$data['creiva']     = $data['upago']      = '';
				$data['freiva']     = $data['ereiva']     = '0000-00-00';
				$data['entregado']  = $data['certificado']= '';
				$data['reparto']    = $data['rcobro']     = 0;
				$data['notcred']    = $data['fmanual']    = '';
				$data['fentrega']   = $data['fpagom']     = '';
				$data['fdespacha']  = $data['udespacha']  = '';
				$data['numarma']    = $data['maqfiscal']  = '';
				$data['dmaqfiscal'] = $data['nromanual']  = '';
				$data['sprv']       = $data['repcob']     = '';
				$data['reiva']      = $data['comiadi']    = 0.00;
				$data['descuento']  = $data['descu1']     = 0.00;
				$data['descu2']     = $data['descu3']     = 0.00;
				$data['pagacon']    = $data['basecomi']   = 0.00;
				$data['bultos']     = '';
				$data['entregable'] = 'S';

				$data['exento']    = 0;
				$data['iva']       = $data['totals']   = 0;
				$data['totalg']    = $data['peso']     = 0;
				$data['montasa']   = $data['monredu']  = 0;
				$data['monadic']   = $data['reducida'] = 0;
				$data['sobretasa'] = $data['tasa']     = 0;

				$itdata = $datadet = array();
				$itdata['tipoa']    = 'D';
				$itdata['numa']     = $numero;
				$itdata['transac']  = $transac;
				$itdata['fecha']    = $fecha;
				$itdata['vendedor'] = $rowval['vd'] ;
				$itdata['usuario']  = $usuario;
				$itdata['estampa']  = $fecha;
				$itdata['hora']     = $hora;
				$itdata['despacha'] = 'N';


				$t =$ivas['tasa'];
				$rt=$ivas['redutasa'];
				$st=$ivas['sobretasa'];

				$sql="SELECT aa.codigo, bb.descrip, aa.cantidad AS cana, cc.preca, bb.peso,
				cc.tota,cc.iva, bb.precio4, bb.ultimo, cc.pvp, cc.combo, cc.recurso, cc.detalle,cc.mostrado
				FROM (
					SELECT aaa.codigo, SUM(aaa.cantidad) AS cantidad
						FROM (
							SELECT a.codigo,SUM(a.cana) AS cantidad
							FROM depomovit AS a
							WHERE id_depomov=${dbid}
							GROUP BY a.codigo
							UNION ALL
							SELECT b.codigoa AS codigo, SUM(b.cana) AS cantidad
							FROM sitems AS b
							JOIN sfac   AS c ON b.numa=c.numero AND b.tipoa=c.tipo_doc
							WHERE c.transac=${dbtransac} AND c.referen='P' AND b.numa=${dbnumero} AND tipoa='D' AND c.factura=${dbfnumero}
							GROUP BY b.codigoa
						) AS aaa
						GROUP BY aaa.codigo
					) AS aa
				JOIN sinv   AS bb ON aa.codigo=bb.codigo
				JOIN sitems AS cc ON aa.codigo=cc.codigoa AND cc.numa=${dbfnumero} AND tipoa='F'
				GROUP BY aa.codigo";

				$qquery=$this->db->query($sql);
				if($qquery->num_rows()>0){
					foreach ($qquery->result() as $itrow){
						$itdata['codigoa']  = $itrow->codigo;
						$itdata['lote']     = '0';
						$itdata['desca']    = $itrow->descrip;
						$itdata['cana']     = $itrow->cana;
						$itdata['preca']    = $itrow->preca;
						$itdata['descu']    = 0.00;
						$itdata['detalle']  = $itrow->detalle;
						$itdata['tota']     = $itrow->tota;
						$itdata['precio4']  = $itrow->precio4;
						$itdata['combo']    = $itrow->combo;
						$itdata['recurso']  = $itrow->recurso;
						$itdata['iva']      = $itrow->iva;
						$itdata['mostrado'] = $itrow->mostrado;
						$itdata['costo']    = $itrow->ultimo;
						$itdata['pvp']      = $itrow->pvp;

						$datadet[] = $itdata;

						$itiva     = $itrow->iva;
						$itimporte = $itrow->preca*$itrow->cana;
						$iva       = $itimporte*($itiva/100);

						if($itiva-$t==0){
							$data['tasa']   += $iva;
							$data['montasa']+= $itimporte;
						}elseif($itiva-$rt==0){
							$data['reducida']+= $iva;
							$data['monredu'] += $itimporte;
						}elseif($itiva-$st==0){
							$data['sobretasa']+=$iva;
							$data['monadic']  +=$itimporte;
						}else{
							$data['exento'] += $itimporte;
						}

						$data['totals'] += $itimporte;
						$data['totalg'] += $itimporte+$iva;
						$data['peso']   += $itrow->cana*$itrow->peso;
					}
				}
				$data['totalg'] = round($data['totalg'],2);
				$data['totals'] = round($data['totals'],2);

				if($id_sfac==0){
					$mSQL=$this->db->insert_string('sfac', $data);
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
					$lastid = $this->db->insert_id();
				}else{
					$mSQL=$this->db->update_string('sfac', $data, 'id='.$id_sfac);
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
					$lastid = $id_sfac;

					$mSQL="DELETE FROM sitems WHERE id_sfac=${id_sfac} AND transac=${dbtransac} AND numa=${dbnumero} AND tipoa='D'";
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }

				}

				foreach($datadet as $itdata){
					$itdata['id_sfac'] = $lastid;
					$mSQL=$this->db->insert_string('sitems', $itdata);
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
				}

				if($error==0){
					$dbtransac = $this->db->escape($transac);
					$mSQL = "UPDATE depomov SET transac=${dbtransac},idd=${lastid} WHERE id=${dbid}";
					$ban  = $this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
				}
			}
		}

		$primary = implode(',',$do->pk);
		logusu($do->table,"Movimiento de deposito ${primary} CREADO, Renglones: ${cana}, Articulos: ${totalcana}, Ubica: ${ubica}, Origen: ${origen}, Tipo: ${tipo}${addlog}");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Movimiento de deposito ${primary} MODIFICADO");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Movimiento de deposito ${primary} ELIMINADO");
	}

	//Chequea si el codigo esta repetido y si es necesario lote y vencimiento
	function chrcodigo($codigo,$i){
		if(empty($codigo)) return true;
		$lote   = trim($this->input->post('lote_'.$i));
		$vence  = $this->input->post('vence_'.$i);
		$tipo   = $this->input->post('tipo');

		$dbcodigo = $this->db->escape($codigo);
		if(empty($lote)){
			$mSQL = "SELECT SUM(1) AS cana,SUM(lote='') AS vacio FROM depomovit WHERE codigo=${dbcodigo}";
			$row  = $this->datasis->damerow($mSQL);
			if(!empty($row)){
				$cana  = intval($row['cana']);
				$vacio = intval($row['vacio']);

				if($cana>0 && $vacio==0){
					$this->validation->set_message('chrcodigo', 'El lote es necesario para este producto ('. htmlspecialchars($codigo).')');
					return false;
				}
			}
		}

		if(empty($vence)){
			$mSQL = "SELECT SUM(1) AS cana,SUM(vence='0000-00-00') AS vacio FROM depomovit WHERE codigo=${dbcodigo}";
			$row  = $this->datasis->damerow($mSQL);
			if(!empty($row)){
				$cana  = intval($row['cana']);
				$vacio = intval($row['vacio']);

				if($cana>0 && $vacio==0){
					$this->validation->set_message('chrcodigo', 'El vencimiento es necesario para este producto ('. htmlspecialchars($codigo).')');
					return false;
				}
			}
		}

		if(isset($this->_lcodigo[$codigo])){
			foreach($this->_lcodigo[$codigo] as $arr){
				if($lote==$arr['lote'] && $vence==$arr['vence']){
					$this->validation->set_message('chrcodigo', 'Articulo repetido con la misma fecha y lote ('. htmlspecialchars($codigo).')');
					return false;
				}
			}
		}else{
			$this->_lcodigo[$codigo][]=array('lote'=>$lote,'vence'=>$vence);
		}
		return true;
	}

	function chclipro($val){
		$origen = trim($this->input->post('origen'));
		if($origen=='T' || $origen=='S'){
			return true;
		}

		if(empty($val)){
			$this->validation->set_message('chclipro', 'El campo %s es obligatorio');
			return false;
		}
		return true;
	}

	function chnumero($val){
		$origen = trim($this->input->post('origen'));
		$tipo   = trim($this->input->post('tipo'));
		if(!empty($origen)){
			$dbval=$this->db->escape($val);
			if($origen == 'V'){ //Factura
				if(substr($val,0,1)=='_' || empty($val)){
					$this->validation->set_message('chnumero', 'El campo %s no es una factura valida');
					return false;
				}
				$mSQL = "SELECT COUNT(*) AS cana FROM sfac WHERE numero=${dbval} AND tipo_doc='F' AND referen<>'P'";
				$cana = $this->datasis->dameval($mSQL);
				$cana = intval($cana);
				if($cana == 0){
					$this->validation->set_message('chnumero', 'El campo %s no es una factura valida');
					return false;
				}

				$reparto = $this->datasis->dameval("SELECT reparto FROM sfac WHERE numero=${dbval} AND tipo_doc='F' AND referen<>'P'");
				if($tipo=='E'){
					$mSQL = "SELECT COUNT(*) AS cana FROM depomov WHERE numero=${dbval} AND origen='V' AND tipo='S' AND anulado='N'";
					$vana = $this->datasis->dameval($mSQL);
					$cana = intval($vana);

					if($reparto>0){
						$dbreparto = $this->db->escape($reparto);
						$mSQL = "SELECT COUNT(*) AS cana FROM depomov WHERE numero=${dbreparto} AND origen='R' AND tipo='S' AND anulado='N'";
						$vana = $this->datasis->dameval($mSQL);
						$vana = intval($vana);

						//Revisa si es un transbordo
						if($vana<=0){
							$reparto = $this->datasis->dameval("SELECT orgidreparto FROM reparto WHERE id=${dbreparto}");
							if(!empty($reparto)){
								$dbreparto = $this->db->escape($reparto);
								$mSQL = "SELECT COUNT(*) AS cana FROM depomov WHERE numero=${dbreparto} AND origen='R' AND tipo='S' AND anulado='N'";
								$vana = $this->datasis->dameval($mSQL);
								$vana = intval($vana);
							}
						}
						$cana+= $vana;
					}

					if($cana==0){
						$this->validation->set_message('chnumero', 'No se encontro salida a la factura numero '.$val);
						return false;
					}
				}elseif($tipo=='S'){
					if(!empty($reparto)){
						$this->validation->set_message('chnumero', 'La factura numero '.$val.' pertenece al reparto <b>'.$reparto.'</b>, debe darle salida es al reparto.');
						return false;
					}
					$entregable = $this->datasis->dameval("SELECT entregable FROM sfac WHERE numero=${dbval} AND tipo_doc='F' AND referen<>'P'");
					if($entregable=='N'){
						$this->validation->set_message('chnumero', 'La factura numero '.$val.' esta marcada como no entregable.');
						return false;
					}
				}

			}elseif($origen == 'R'){ //Reparto
				$mSQL = "SELECT COUNT(*) AS cana FROM reparto WHERE id=${dbval} AND tipo<>'A' AND (idreparto IS NULL OR idreparto=0)";
				$cana = $this->datasis->dameval($mSQL);
				$cana = intval($cana);
				if($cana == 0  || empty($val)){
					$this->validation->set_message('chnumero', 'El campo %s no es una reparto valido');
					return false;
				}
			}elseif($origen == 'A'){ //Ajuste
				if($tipo!='S' && $tipo!='E'){
					$this->validation->set_message('chnumero', 'Debe especificar el tipo');
					return false;
				}
				$dbtipo = $this->db->escape($tipo);
				$mSQL = "SELECT COUNT(*) AS cana FROM ssal WHERE numero=${dbval} AND tipo=${dbtipo}";
				$cana = $this->datasis->dameval($mSQL);
				$cana = intval($cana);
				if($cana == 0  || empty($val)){
					$this->validation->set_message('chnumero', 'El campo %s no es una ajuste valido');
					return false;
				}
			}elseif($origen == 'S'){ //Transferencia
				$dbtipo = $this->db->escape($tipo);
				$mSQL = "SELECT COUNT(*) AS cana FROM stra WHERE numero=${dbval}";
				$cana = $this->datasis->dameval($mSQL);
				$cana = intval($cana);
				if($cana == 0 || empty($val)){
					$this->validation->set_message('chnumero', 'El campo %s no es una transferencia valido');
					return false;
				}
			}elseif($origen == 'C'){
				if(empty($val)){
					$this->validation->set_message('chnumero', 'El campo %s es obligatorio');
					return false;
				}
			}elseif($origen == 'T'){
				if(!empty($val)){
					$this->validation->set_message('chnumero', 'El campo %s debe estar vacio');
					return false;
				}
			}elseif($origen == 'O'){
				$stipo = ($tipo=='E')? 'R' : 'E';

				$mSQL = "SELECT COUNT(*) AS cana FROM scon WHERE numero=${dbval} AND tipod='${stipo}'";
				$cana = $this->datasis->dameval($mSQL);
				$cana = intval($cana);
				if($cana == 0 || empty($val)){
					$this->validation->set_message('chnumero', 'El campo %s no es una consignación válida');
					return false;
				}
			}else{
				$this->validation->set_message('chnumero', 'Origen desconocido');
				return false;
			}
		}
		return true;
	}

	function creaconteo(){
		$ubica   = $this->input->post('ubica');
		$dbubica = $this->db->escape($ubica);
		$canainv = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM depomov WHERE tipo='I' AND origen='I' AND ubica=${dbubica}");
		$canainv = intval($canainv);

		if($canainv==0){
			$mk = mktime();

			$data['numero']  = '';
			$data['clipro']  = $this->secu->usuario();
			$data['nombre']  = $this->secu->getnombre();
			$data['fecha']   = date('Y-m-d',$mk);
			$data['tipo']    = 'I';
			$data['origen']  = 'I';
			$data['ubica']   = $ubica;
			$data['observa'] = '';
			$data['anulado'] = 'N';
			$data['estampa'] = date('Y-m-d H:i:s',$mk);
			$data['usuario'] = $this->secu->usuario();

			$this->db->insert('depomov', $data);
			$id   = $this->db->insert_id();
			$nval = $this->datasis->dameval("SELECT MAX(numero) FROM depomov WHERE origen='I' AND id<>${id}");
			$nval = intval($nval);
			$mSQL = "UPDATE depomov SET numero=${nval}+1 WHERE id=${id}";
			$this->db->simple_query($mSQL);
		}
	}

	function guardaconteo($id){
		$id = intval($id);

		if($id==0){ return false; }
		$this->db->simple_query("UPDATE depomovit SET lote='' WHERE lote IS NULL");
		$this->db->simple_query("UPDATE depomovit SET vence='0000-00-00' WHERE vences IS NULL");

		$data_e=$data_s=array();
		$mSQL  = "SELECT a.codigo, a.vence, a.lote, a.cana, b.estampa, b.tipo, c.descrip
			FROM depomovit AS a
			JOIN depomov   AS b ON a.id_depomov=b.id
			JOIN sinv      AS c ON a.codigo=c.codigo
			WHERE a.id_depomov=${id}";
		$query = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			$encab=$this->datasis->damerow("SELECT clipro, nombre, ubica, fecha, estampa, usuario, numero FROM depomov WHERE id=${id}");

			foreach($query->result() as $row){
				$dbcodigo = $this->db->escape($row->codigo);
				$dblote   = $this->db->escape($row->lote);
				$dbvence  = $this->db->escape($row->vence);
				$dbestampa= $this->db->escape($row->estampa);

				$sql = "SELECT SUM(IF(b.tipo='S',-1,1)*cana) AS cana
				FROM depomovit AS a
				JOIN depomov   AS b ON a.id_depomov=b.id
				WHERE b.estampa < ${dbestampa}
					AND a.vence  = ${dbvence}
					AND a.codigo = ${dbcodigo}
					AND a.lote   = ${dblote}
					AND b.tipo IN ('S','E')
					AND b.anulado = 'N'";
				$canasan = $this->datasis->dameval($sql);
				$habian  = floatval($canasan);
				$hay     = floatval($row->cana);
				$diff    = $hay-$habian;
				$pivot    = array(
					'codigo' =>$row->codigo,
					'descrip'=>$row->descrip,
					'vence'  =>$row->vence,
					'lote'   =>$row->lote,
					'cana'   =>abs($diff),
					'contado'=>$hay
				);

				if($diff!=0){
					if($diff>0){
						$data_e[] = $pivot;
					}else{
						$data_s[] = $pivot;
					}
				}

				//Lleva a cero el resto de los productos
				$sql  = "SELECT SUM(IF(b.tipo='S',-1,1)*cana) AS cana,a.vence,a.lote
				FROM depomovit AS a
				JOIN depomov   AS b ON a.id_depomov=b.id
				WHERE b.estampa < ${dbestampa}
					AND a.codigo = ${dbcodigo}
					AND (a.vence  <> ${dbvence} OR a.lote <> ${dblote})
					AND b.tipo IN ('S','E')
					AND b.anulado = 'N'";

				$qquery = $this->db->query($sql);
				foreach($qquery->result() as $rrow){
					$pivot    = array(
						'codigo' =>$row->codigo,
						'descrip'=>$row->descrip,
						'vence'  =>$rrow->vence,
						'lote'   =>$rrow->lote,
						'cana'   =>abs($rrow->cana),
						'contado'=>0
					);

					if($rrow->cana!=0){
						if($rrow->cana<0){
							$data_e[] = $pivot;
						}else{
							$data_s[] = $pivot;
						}
					}
				}
				//Fin del cero

			}

			$ubica= $encab['ubica'];
			$data = array();
			$data['clipro']  = $encab['clipro'] ;
			$data['nombre']  = $encab['nombre'] ;
			$data['ubica']   = $encab['ubica']  ;
			$data['fecha']   = $encab['fecha']  ;
			$data['estampa'] = $encab['estampa'];
			$data['usuario'] = $encab['usuario'];
			$data['numero']  = $encab['numero'];

			$ban=false;
			if(count($data_e)>0){
				$ban=true;

				$data['tipo']    = 'E';
				$data['origen']  = 'I';
				$data['observa'] = '';
				$data['anulado'] = 'N';

				$this->db->insert('depomov', $data);
				$nid   = $this->db->insert_id();

				foreach($data_e as $ddata){
					$itdata=$ddata;
					$itdata['id_depomov'] = $nid;
					$sql = $this->db->insert_string('depomovit', $itdata);
					$this->db->query($sql);

					$itcana = $ddata['cana'];
					$cdata = array('codigo' => $ddata['codigo'], 'vence' => $ddata['vence'], 'lote' => $ddata['lote'], 'cana' => $itcana, 'ubica' => $ubica);
					$sql  = $this->db->insert_string('deposinv', $cdata);
					$sql .= " ON DUPLICATE KEY UPDATE cana=cana+(${itcana})";
					$this->db->simple_query($sql);
				}
			}

			if(count($data_s)>0){
				$ban=true;

				$data['tipo']    = 'S';
				$data['origen']  = 'I';
				$data['observa'] = '';
				$data['anulado'] = 'N';

				$this->db->insert('depomov', $data);
				$nid = $this->db->insert_id();

				foreach($data_s as $ddata){
					$itdata=$ddata;
					$itdata['id_depomov'] = $nid;
					$sql = $this->db->insert_string('depomovit', $itdata);
					$this->db->query($sql);

					$itcana = (-1)*$ddata['cana'];
					$cdata = array('codigo' => $ddata['codigo'], 'vence' => $ddata['vence'], 'lote' => $ddata['lote'], 'cana' => $itcana, 'ubica' => $ubica);
					$sql  = $this->db->insert_string('deposinv', $cdata);
					$sql .= " ON DUPLICATE KEY UPDATE cana=cana+(${itcana})";
					$this->db->simple_query($sql);

				}
			}

			if($ban){
				$sql = "DELETE FROM depomov WHERE id=${id}";
				$this->db->simple_query($sql);
				$sql = "DELETE FROM depomovit WHERE id_depomov=${id}";
				$this->db->simple_query($sql);
				//$this->recalcular();
			}
		}
	}

	function ajaxbus(){
		session_write_close();
		$data   = '[ ]';
		$q      = trim($this->input->post('q'));
		$mid    = ltrim($q,'0');
		$origen = $this->input->post('origen');
		$tipo   = $this->input->post('tipo');
		$limit  = 100;

		if($mid !== false && $origen !== false && $tipo !== false && strlen($mid)>0){
			$qdb      = $this->db->escape($mid.'%');
			$dborigen = $this->db->escape($origen);
			$dbtipo   = $this->db->escape($tipo);

			$retArray = $retorno = array();

			$mSQL='';
			if($origen=='A'){
				$qdb = $this->db->escape('%'.$mid);
				$mSQL= "SELECT a.numero, b.us_codigo AS clipro, b.us_nombre AS nombre,a.id
					FROM ssal AS a
					LEFT JOIN usuario AS b ON a.usuario=b.us_codigo
					WHERE a.numero LIKE ${qdb}
					ORDER BY a.numero DESC";
			}elseif($origen=='V'){
				$qdb = $this->db->escape('%'.$mid.'%');
				$ww  = ($tipo=='S')? 'AND (a.reparto=0 OR a.reparto IS NULL)':'';

				$mSQL= "SELECT a.numero, b.cliente AS clipro, b.nombre, a.id
					FROM sfac AS a
					JOIN scli AS b ON a.cod_cli=b.cliente
					WHERE a.numero LIKE ${qdb}  AND a.tipo_doc='F' AND a.referen<>'P' ${ww}
					ORDER BY a.fecha DESC";
			}elseif($origen=='O' || $origen=='N'){
				$ttipo = ($origen=='O')? 'C':'P';
				$stipo = ($tipo=='E')? 'R' : 'E';
				$qdb = $this->db->escape('%'.$q.'%');
				$mSQL= "SELECT a.numero, a.clipro, a.nombre, a.id
					FROM scon AS a
					WHERE a.numero LIKE ${qdb} AND tipod='${stipo}' AND tipo='${ttipo}'
					ORDER BY a.fecha DESC";
			}else{
				if($tipo=='S'){
					if($origen=='R'){
						$mSQL="SELECT a.id AS numero, a.chofer AS clipro, b.nombre,a.id
							FROM reparto AS a
							JOIN chofer AS b ON a.chofer=b.codigo
							WHERE a.id LIKE ${qdb} AND a.tipo<>'A' AND (a.idreparto=0 OR a.idreparto IS NULL)
							ORDER BY a.id DESC";
					}elseif($origen=='C'){
						$qdb = $this->db->escape($q.'%');
						$mSQL= "SELECT a.serie AS numero, a.proveed AS clipro, b.nombre,a.id
							FROM scst AS a
							JOIN sprv AS b ON a.proveed=b.proveed
							WHERE a.serie LIKE ${qdb} AND a.tipo_doc='NC' AND a.actuali<a.fecha
							ORDER BY a.actuali DESC";
					}elseif($origen=='S'){
						$qdb = $this->db->escape($q.'%');
						$mSQL= "SELECT a.numero, '' AS clipro, '' AS nombre,a.id
							FROM stra AS a
							WHERE a.numero LIKE ${qdb}
							ORDER BY a.fecha DESC";
					}
				}else{
					if($origen=='C'){
						$qdb = $this->db->escape($q.'%');
						$mSQL= "SELECT a.serie AS numero, a.proveed AS clipro, b.nombre,a.id
							FROM scst AS a
							JOIN sprv AS b ON a.proveed=b.proveed
							WHERE a.serie LIKE ${qdb} AND a.tipo_doc='FC' AND a.actuali<a.fecha
							ORDER BY a.actuali DESC";
					}
				}
			}

			if(!empty($mSQL)){
				$mSQL .= ' LIMIT '.$limit;
				$enutf8 = ($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1');
				$query  = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					foreach($query->result_array() as  $row){
						$retArray['value']   = $row['numero'];
						$retArray['label']   = '('.$row['numero'].') '.($enutf8? utf8_encode($row['nombre']) : $row['nombre']);
						$retArray['clipro']  = $row['clipro'];
						$retArray['nombre']  = $enutf8? utf8_encode($row['nombre']) : $row['nombre'];
						$retArray['tipo']    = $tipo;

						array_push($retorno, $retArray);
					}
				}
				if(count($data)>0){
					$data = json_encode($retorno);
				}
			}
		}
		echo $data;
		return true;
	}


	function tabla($id=0){
		$id = intval($id);
		if($id == 0) return false;
		$salida = '';

		$row = $this->datasis->damerow("SELECT origen,tipo,transac,ubica,idd FROM depomov WHERE id=${id} AND tipo IN ('E','S') AND anulado='N'");
		if(empty($row)) return false;

		$origen    = $row['origen'];
		$tipo      = $row['tipo'];
		$transac   = $row['transac'];
		$ubica     = $row['ubica'];
		$idd       = intval($row['idd']);
		$dborigen  = $this->db->escape($origen);
		$dbtipo    = $this->db->escape($tipo);

		if($idd>0){
			if($tipo=='E'){
				if($origen=='V'){
					$con=$this->db->query("SELECT numero,transac FROM sfac WHERE id=${idd}");
					if($con->num_rows() > 0){
						$numero   = $con->row('numero');
						$ntransac = $con->row('transac');
						if($numero[0]!='_'){
							$salida .= "Devoluci&oacute;n n&uacute;mero ${numero} <b style='color:#037F03'>procesada</b>";

							//Actualiza la transac de las facturas.
							if($ntransac != $transac){
								$dbntransac = $this->db->escape($ntransac);
								$mSQL = "UPDATE depomov SET transac=${dbntransac} WHERE id=${id}";
								$this->db->simple_query($mSQL);
							}
						}else{
							$salida .= "Devoluci&oacute;n esperando por ser procesada <b>${numero}</b>";
						}
					}else{
						$this->_creasfac($id);
						$salida .= 'Devoluci&oacute;n enviada a administraci&oacute;n.';
					}
				}
			}


			if($origen=='C'){
				$con=$this->db->query("SELECT actuali>fecha AS val FROM scst WHERE id=${idd}");
				if($con->num_rows() > 0){
					$val = intval($con->row('val'));
					if($val){
						$salida .= 'Documento de compra <b style="color:#037F03">procesado</b>.';
					}else{
						$salida .= 'Documento esperando por ser procesado';
					}
				}else{
					$this->_creascst($id);
					$salida .= 'Devoluci&oacute;n enviada a administraci&oacute;n.';
				}
			}

			$mSQL  = "SELECT id,ubica FROM depomov WHERE idd=${idd} AND tipo=${dbtipo} AND origen=${dborigen} AND id<>${id} AND anulado='N' ORDER BY id DESC";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				$salida .= '<p>Movimientos relacionados:<ul>';
				$salida .= '<li><b>'.$id.'</b> -- '.$ubica.'</li>';
				foreach ($query->result() as $row){
					$salida .= '<li><b>'.$row->id.'</b> -- '.$row->ubica.'</li>';
				}
				$salida .= '</ul></p>';
			}

		}
		echo $salida;
	}

	function creadadmin(){
		if($this->secu->es_shell() || $this->secu->essuper()){
			$i = 0;
			$mSQL ="SELECT origen,tipo,id,idd FROM depomov WHERE (origen='C' OR (origen='V' AND tipo='E')) AND idd>0 AND fecha>=DATE_SUB(CURDATE(), INTERVAL 20 DAY) ORDER BY id";
			$query=$this->db->query($mSQL);
			if($query->num_rows()>0){
				foreach($query->result() as $itrow){
					$tipo  = $itrow->tipo;
					$origen= $itrow->origen;
					$idd   = intval($itrow->idd);
					$id    = intval($itrow->id);
					if($origen=='V'){
						$con=$this->db->query("SELECT numero,transac FROM sfac WHERE id=${idd}");
						if($con->num_rows() == 0){
							$rt = $this->_creasfac($id);
							if($rt!==false) $i++;
						}
					}elseif($origen=='C'){
						$con=$this->db->query("SELECT actuali>fecha AS val FROM scst WHERE id=${idd}");
						if($con->num_rows() == 0){
							$rt = $this->_creascst($id);
							if($rt!==false) $i++;
						}
					}
				}
			}
			echo "Creados ${i} movimientos de depositos en administracion\n";
		}
	}

	function _creascst($id){
		$row = $this->datasis->damerow("SELECT origen,tipo,transac,idd,numero,clipro,auxiliar FROM depomov WHERE anulado='N' AND id=${id} AND tipo IN ('E','S')");
		if(empty($row)) return false;

		$origen  = $row['origen'];
		$tipo    = $row['tipo'];
		$atransac= $row['transac'];
		$numero  = $row['numero'];
		$idd     = intval($row['idd']);


		$control = $this->datasis->fprox_numero('nscst');
		$transac = $this->datasis->fprox_numero('ntransa');
		$numero  = substr($numero,-8);
		$serie   = $numero;
		$fecha   = date('Y-m-d');
		$proveed = $row['clipro'];
		$depo    = $this->datasis->traevalor('ALMACEN');
		$estampa  = date('Ymd');
		$hora     = date('H:i:s');
		$dbproveed= $this->db->escape($proveed);

		$data = array();
		//$data['recep']    = $do->get('estampa');
		$data['tipo_doc'] = ($tipo=='E')? 'FC':'NC';
		$data['proveed']  = $proveed;
		$data['nombre']   = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$dbproveed);
		$data['fecha']    = $fecha;
		$data['serie']    = $serie;
		$data['depo']     = $depo;
		$data['numero']   = $numero;
		$data['control']  = $control;
		$data['transac']  = $transac;
		$data['nfiscal']  = $numero;
		$data['montonet'] = 0;
		$data['montotot'] = 0;
		$data['exento']   = 0;
		$data['sobretasa']= 0;
		$data['reducida'] = 0;
		$data['tasa']     = 0;
		$data['observa1'] = '';
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;

		$mSQL=$this->db->insert_string('scst', $data);
		$ban=$this->db->simple_query($mSQL);
		if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
		$lastid = $this->db->insert_id();

		$itdata=array();
		$sql="SELECT aa.codigo,bb.descrip,aa.cantidad, 0 AS costo, 0 AS importe,bb.iva,
			bb.precio1,bb.precio2,bb.precio3,bb.precio4,bb.ultimo
		FROM (
			SELECT a.codigo,SUM(a.cana) AS cantidad
			FROM depomovit AS a
			JOIN depomov   AS b ON a.id_depomov=b.id
			WHERE id_depomov=${id} OR b.idd=${idd} AND b.anulado='N'
			GROUP BY a.codigo
		) AS aa
		JOIN sinv AS bb ON aa.codigo=bb.codigo";
		$qquery=$this->db->query($sql);
		if($qquery->num_rows()>0){
			foreach ($qquery->result() as $itrow){
				$itdata['control'] = $control;
				$itdata['transac'] = $transac;
				$itdata['proveed'] = $proveed;
				$itdata['depo']    = $depo;
				$itdata['codigo']  = $itrow->codigo;
				$itdata['descrip'] = $itrow->descrip;
				$itdata['cantidad']= $itrow->cantidad;
				$itdata['fecha']   = $fecha;
				$itdata['numero']  = $numero;
				$itdata['costo']   = $itrow->costo;
				$itdata['importe'] = $itrow->importe;
				$itdata['iva']     = $itrow->iva;
				$itdata['montoiva']= $itrow->importe*($itrow->iva/100);
				$itdata['estampa'] = $estampa;
				$itdata['hora']    = $hora;
				$itdata['usuario'] = $this->session->userdata('usuario');
				$itdata['ultimo']  = $itrow->ultimo;
				$itdata['precio1'] = $itrow->precio1;
				$itdata['precio2'] = $itrow->precio2;
				$itdata['precio3'] = $itrow->precio3;
				$itdata['precio4'] = $itrow->precio4;

				$mSQL=$this->db->insert_string('itscst', $itdata);
				$ban=$this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
			}
		}

		$auxili = $row['auxiliar'];
		//Relaciona con las ordenes de compra
		$arr_ordc = explode(',',$auxili);
		foreach($arr_ordc as $ordc){
			if(strlen($ordc)>0){
				$dbordc = $this->db->escape($ordc);
				$cc = $this->datasis->dameval("SELECT COUNT(*) FROM ordc WHERE numero=${dbordc} AND proveed=${dbproveed}");
				$cc = intval($cc);
				if($cc>0){
					$itdata= array('compra' => $control, 'orden'  => $ordc);
					$mSQL=$this->db->insert_string('scstordc', $itdata);

					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
				}
			}
		}
		//Fin de relacion con ordenes de compra

		$dbtransac = $this->db->escape($transac);
		$dbatransac= $this->db->escape($atransac);
		$mSQL = "UPDATE depomov SET transac=${dbtransac},idd=${lastid}, autoaudit=0, audicoment='' WHERE idd=${idd} AND origen='C' AND clipro=${dbproveed} AND transac=${dbatransac}";
		$ban=$this->db->simple_query($mSQL);
		if(!$ban){ memowrite($mSQL,'depomov'); $error++; }

		return $lastid;
	}

	function _creasfac($id){
		$rowval  = $this->datasis->damerow("SELECT numero,idd FROM depomov WHERE anulado='N' AND id=${id} AND tipo IN ('E','S')");
		if(empty($rowval)) return false;

		$fnumero = $rowval['numero'];
		$idd     = intval($rowval['idd']);
		if($idd<=0 || empty($fnumero)) return false;
		$error = 0;


		$dbfnumero= $this->db->escape($fnumero);
		$rowval   = $this->datasis->damerow("SELECT
			a.vd, a.cod_cli, a.rifci, a.nombre, a.direc, a.dire1,
			a.cajero, a.almacen, a.zona, a.ciudad,a.fecha, reduiva
		FROM sfac AS a
		WHERE tipo_doc='F' AND numero=${dbfnumero}");

		$cod_cli  = $rowval['cod_cli'];
		$transac  = $this->datasis->fprox_numero('ntransap');
		$numero   = $this->datasis->fprox_numero('nsfacp');
		$numero[0]= '_';

		$dbtransac= $this->db->escape($transac);
		$dbnumero = $this->db->escape($numero);
		$dbcod_cli= $this->db->escape($cod_cli);

		$fecha    = date('Y-m-d');
		$hora     = date('H:i:s');
		$usuario  = $this->secu->usuario();

		$ivas = $this->datasis->ivaplica($rowval['fecha']);

		$reduiva = floatval($rowval['reduiva']);
		$vd      = $rowval['vd'] ;

		$data=array();
		$data['tipo_doc']   = 'D';
		$data['referen']    = 'P';
		$data['maestra']    = $numero;
		$data['numero']     = $numero;
		$data['fecha']      = $fecha ;
		$data['vence']      = $fecha ;
		$data['factura']    = $fnumero;
		$data['vd']         = $vd     ;
		$data['cod_cli']    = $rowval['cod_cli'];
		$data['rifci']      = $rowval['rifci']  ;
		$data['nombre']     = $rowval['nombre'] ;
		$data['direc']      = $rowval['direc']  ;
		$data['dire1']      = $rowval['dire1']  ;
		$data['cajero']     = $rowval['cajero'] ;
		$data['almacen']    = $rowval['almacen'];
		$data['zona']       = $rowval['zona']   ;
		$data['ciudad']     = $rowval['ciudad'] ;
		$data['usuario']    = $usuario;
		$data['estampa']    = $fecha;
		$data['hora']       = $hora;
		$data['transac']    = $transac;
		$data['inicial']    = 0;
		$data['nfiscal']    = '';
		$data['comision']   = '';
		$data['pagada']     = '';
		$data['sepago']     = 'N';
		$data['manual']     = 'N';
		$data['vexenta']    = 'N';
		$data['dias']       = 0;
		$data['fpago']      = '0000-00-00';
		$data['comical']    = 0.00;
		$data['status']     = $data['observa']    = '';
		$data['observ1']    = $data['devolu']     = '';
		$data['pedido']     = $data['orden']      = '';
		$data['creiva']     = $data['upago']      = '';
		$data['freiva']     = $data['ereiva']     = '0000-00-00';
		$data['entregado']  = $data['certificado']= '';
		$data['reparto']    = $data['rcobro']     = 0;
		$data['notcred']    = $data['fmanual']    = '';
		$data['fentrega']   = $data['fpagom']     = '';
		$data['fdespacha']  = $data['udespacha']  = '';
		$data['numarma']    = $data['maqfiscal']  = '';
		$data['dmaqfiscal'] = $data['nromanual']  = '';
		$data['sprv']       = $data['repcob']     = '';
		$data['reiva']      = $data['comiadi']    = 0.00;
		$data['descuento']  = $data['descu1']     = 0.00;
		$data['descu2']     = $data['descu3']     = 0.00;
		$data['pagacon']    = $data['basecomi']   = 0.00;
		$data['bultos']     = '';
		$data['entregable'] = 'S';
		$data['reduiva']    = $reduiva;

		$data['exento']    = 0;
		$data['iva']       = $data['totals']   = 0;
		$data['totalg']    = $data['peso']     = 0;
		$data['montasa']   = $data['monredu']  = 0;
		$data['monadic']   = $data['reducida'] = 0;
		$data['sobretasa'] = $data['tasa']     = 0;

		$itdata = $datadet = array();
		$itdata['tipoa']    = 'D';
		$itdata['numa']     = $numero;
		$itdata['transac']  = $transac;
		$itdata['fecha']    = $fecha;
		$itdata['vendedor'] = $vd ;
		$itdata['usuario']  = $usuario;
		$itdata['estampa']  = $fecha;
		$itdata['hora']     = $hora;
		$itdata['despacha'] = 'N';


		$t =$ivas['tasa'];
		$rt=$ivas['redutasa'];
		$st=$ivas['sobretasa'];

		$sql="SELECT aa.codigo, bb.descrip, aa.cantidad AS cana, cc.preca, bb.peso,cc.lote,
		cc.tota,cc.iva, bb.precio4, bb.ultimo, cc.pvp, cc.combo, cc.recurso, cc.detalle,cc.mostrado
		FROM (
			SELECT aaa.codigo, SUM(aaa.cantidad) AS cantidad
				FROM (
					SELECT a.codigo,SUM(a.cana) AS cantidad
					FROM depomovit AS a
					JOIN depomov   AS b ON a.id_depomov=b.id
					WHERE b.idd=${idd} AND b.tipo='E' AND b.origen='V' AND b.clipro=${dbcod_cli} AND b.anulado='N'
					GROUP BY a.codigo
				) AS aaa
				GROUP BY aaa.codigo
			) AS aa
		JOIN sinv   AS bb ON aa.codigo=bb.codigo
		JOIN sitems AS cc ON aa.codigo=cc.codigoa AND cc.numa=${dbfnumero} AND tipoa='F'
		GROUP BY aa.codigo";

		$totalcana = 0;
		$qquery=$this->db->query($sql);
		if($qquery->num_rows()>0){
			foreach ($qquery->result() as $itrow){
				$totalcana += $itrow->cana;
				$itdata['codigoa']  = $itrow->codigo;
				$itdata['lote']     = $itrow->lote;
				$itdata['desca']    = $itrow->descrip;
				$itdata['cana']     = $itrow->cana;
				$itdata['preca']    = $itrow->preca;
				$itdata['descu']    = 0.00;
				$itdata['detalle']  = $itrow->detalle;
				$itdata['tota']     = $itrow->tota;
				$itdata['precio4']  = $itrow->precio4;
				$itdata['combo']    = $itrow->combo;
				$itdata['recurso']  = $itrow->recurso;
				$itdata['iva']      = $itrow->iva;
				$itdata['mostrado'] = $itrow->mostrado;
				$itdata['costo']    = $itrow->ultimo;
				$itdata['pvp']      = $itrow->pvp;

				$datadet[] = $itdata;

				$itiva     = $itrow->iva;
				$itimporte = $itrow->preca*$itrow->cana;
				$iva       = $itimporte*($itiva/100);

				if($itiva-$t==0){
					$data['tasa']   += $iva;
					$data['montasa']+= $itimporte;
				}elseif($itiva-$rt==0){
					$data['reducida']+= $iva;
					$data['monredu'] += $itimporte;
				}elseif($itiva-$st==0){
					$data['sobretasa']+=$iva;
					$data['monadic']  +=$itimporte;
				}else{
					$data['exento'] += $itimporte;
				}

				$data['totals'] += $itimporte;
				$data['totalg'] += $itimporte+$iva;
				$data['peso']   += $itrow->cana*$itrow->peso;
			}
		}
		$data['iva']       = $data['tasa']+$data['reducida']+$data['sobretasa'];
		$data['rebamonto'] = round($data['montasa']*$reduiva/100,2);
		$data['totalg']    = round($data['totalg'],2)-$data['rebamonto'];
		$data['totals']    = round($data['totals'],2);

		$mSQL=$this->db->insert_string('sfac', $data);
		$ban=$this->db->simple_query($mSQL);
		if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
		$lastid = $this->db->insert_id();

		foreach($datadet as $itdata){
			$itdata['id_sfac'] = $lastid;
			$mSQL=$this->db->insert_string('sitems', $itdata);
			$ban=$this->db->simple_query($mSQL);
			if(!$ban){ memowrite($mSQL,'depomov'); $error++; }
		}

		$totneto   = $data['totalg'];
		$renglones = count($datadet);

		logusu('depomov',"Pre-Devolucion D${numero} CREADA, Total: ${totneto}, Renglones: ${renglones}, Articulos: ${totalcana}, Cliente: ${cod_cli}, Vend: ${vd}");

		$mSQL="UPDATE depomov SET transac=${dbtransac},idd=${lastid}, autoaudit=0, audicoment='' WHERE idd=${idd} AND tipo='E' AND origen='V' AND clipro=${dbcod_cli}";
		$ban=$this->db->simple_query($mSQL);
		if(!$ban){ memowrite($mSQL,'depomov'); $error++; }

		return $lastid;
	}

	function ajaxit(){
		session_write_close();
		$this->_ajaxit();
	}

	function _ajaxit(){
		$data = '[ ]';
		$numero = trim($this->input->post('numero'));
		$origen = trim($this->input->post('origen'));
		$tipo   = trim($this->input->post('tipo'));
		$ubica  = trim($this->input->post('ubica'));

		if($numero !== false && $origen !== false && $tipo !== false && $ubica !== false){
			$dborigen = $this->db->escape($origen);
			$dbtipo   = $this->db->escape($tipo);
			$dbubica  = $this->db->escape($ubica);
			$dbnumero = $this->db->escape($numero);
			$dborigen = $this->db->escape($origen);
			$dbtipo   = $this->db->escape($tipo);
			$entregado= array();

			$qubica = (empty($ubica))? '': "AND (a.ubica=${dbubica} OR a.ubica IS NULL OR a.ubica='')";

			if($tipo=='S'){
				$itmSQL="SELECT b.codigo, SUM(cana) AS cana
					FROM depomov   AS a
					JOIN depomovit AS b ON a.id=b.id_depomov
					JOIN sinv      AS c ON b.codigo=c.codigo
					WHERE a.origen=${dborigen} AND a.numero=${dbnumero}
						AND a.tipo=${dbtipo} AND MID(c.tipo,1,1)='A'  AND anulado='N' ${qubica}
					GROUP BY b.codigo";
			}else{
				$itmSQL="SELECT b.codigo, SUM(cana) AS cana
					FROM depomov   AS a
					JOIN depomovit AS b ON a.id=b.id_depomov
					JOIN sinv      AS c ON b.codigo=c.codigo
					WHERE a.origen=${dborigen} AND a.numero=${dbnumero}
						AND a.tipo=${dbtipo} AND MID(c.tipo,1,1)='A'  AND anulado='N' AND COALESCE(a.idd,0) = 0 ${qubica}
					GROUP BY b.codigo";
			}
			$query  = $this->db->query($itmSQL);
			if($query->num_rows() > 0){
				foreach($query->result() as  $row){
					$entregado[$row->codigo]=floatval($row->cana);
				}
			}

			$itmSQL   = '';
			$retArray = $retorno = array();
			if($origen=='O' || $origen=='N'){
				$ttipo = ($origen=='O')? 'C':'P';
				$stipo = ($tipo=='E')? 'R' : 'E';
				$qubica = (empty($ubica))? '': "AND (c.ubica=${dbubica} OR c.ubica='' OR c.ubica IS NULL)" ;
				$itmSQL="SELECT c.codigo, c.descrip, SUM(b.cana) AS cana
					FROM scon   AS a
					JOIN itscon AS b ON a.id=b.id_scon
					JOIN sinv   AS c ON b.codigo=c.codigo
					WHERE a.numero=${dbnumero} AND a.tipo='${ttipo}' AND a.tipod='${stipo}' ${qubica}
					GROUP BY c.codigo
					ORDER BY c.descrip";

			}elseif($tipo=='S'){ //Salidas
				if($origen=='R'){
					$dbnumero = $this->db->escape(ltrim($numero,'0'));
					$qubica = (empty($ubica))? '': "AND (c.ubica=${dbubica} OR c.ubica='' OR c.ubica IS NULL)" ;

					$itmSQL="SELECT aa.codigo,aa.descrip,SUM(aa.cana) AS cana
					FROM (
						SELECT
						c.codigo,c.descrip, SUM(b.cana) AS cana,c.ubica
						FROM sfac   AS a
						JOIN sitems AS b ON a.tipo_doc=b.tipoa AND a.numero=b.numa
						JOIN sinv   AS c ON b.codigoa=c.codigo
						WHERE a.reparto=${dbnumero} AND MID(c.tipo,1,1)<>'S' ${qubica}
						GROUP BY c.codigo

						UNION ALL

						SELECT
						c.codigo,c.descrip, (-1)*SUM(b.cana) AS cana, c.ubica
						FROM sfac   AS a
						JOIN sfac   AS d ON d.factura=a.numero AND a.tipo_doc='F'
						JOIN sitems AS b ON d.tipo_doc=b.tipoa AND d.numero=b.numa
						JOIN sinv   AS c ON b.codigoa=c.codigo
						WHERE a.reparto=${dbnumero} AND MID(c.tipo,1,1)<>'S' AND d.tipo_doc<>'X'
						GROUP BY c.codigo
					) AS aa
					GROUP BY aa.codigo
					HAVING cana>0
					ORDER BY aa.descrip";
				}elseif($origen=='V'){
					$qubica = (empty($ubica))? '': "AND (c.ubica=${dbubica} OR c.ubica='' OR c.ubica IS NULL)" ;
					$itmSQL="SELECT c.codigo, c.descrip, SUM(b.cana) AS cana
						FROM sfac AS a
						JOIN sitems AS b ON a.numero=b.numa AND a.tipo_doc=b.tipoa
						JOIN sinv   AS c ON b.codigoa=c.codigo
						WHERE MID(c.tipo,1,1)='A' ${qubica} AND a.numero=${dbnumero} AND a.tipo_doc='F'
						GROUP BY c.codigo
						ORDER BY c.descrip";
				}elseif($origen=='A'){
					$qubica = (empty($ubica))? '': "AND (c.ubica=${dbubica} OR c.ubica='' OR c.ubica IS NULL)" ;
					$itmSQL="SELECT c.codigo, c.descrip, SUM(b.cantidad) AS cana
						FROM ssal AS a
						JOIN itssal AS b ON a.numero=b.numero
						JOIN sinv   AS c ON b.codigo=c.codigo
						WHERE a.tipo='S' ${qubica} AND a.numero=${dbnumero}
						GROUP BY c.codigo
						ORDER BY c.descrip";
				}elseif($origen=='S'){
					$qubica = (empty($ubica))? '': "AND (c.ubica=${dbubica} OR c.ubica='' OR c.ubica IS NULL)" ;
					$itmSQL="SELECT c.codigo, c.descrip, SUM(b.cantidad) AS cana
						FROM stra   AS a
						JOIN itstra AS b ON a.numero=b.numero
						JOIN sinv   AS c ON b.codigo=c.codigo
						WHERE a.numero=${dbnumero} ${qubica}
						GROUP BY c.codigo
						ORDER BY c.descrip";
				}
			}elseif($tipo=='E'){ //Entradas
				//if($origen=='C'){
				//	$qubica = (empty($ubica))? '': "AND (c.ubica=${dbubica} OR c.ubica='' OR c.ubica IS NULL)" ;
				//	$itmSQL="SELECT c.codigo, c.descrip, SUM(b.cantidad) AS cana
				//		FROM scst   AS a
				//		JOIN itscst AS b ON a.control=b.control
				//		JOIN sinv   AS c ON b.codigo=c.codigo
				//		WHERE MID(c.tipo,1,1)='A' ${qubica} AND a.serie=${dbnumero}
				//		GROUP BY c.codigo";
				//}else
				if($origen=='V'){
					$qubica = (empty($ubica))? '': "AND (e.ubica=${dbubica} OR e.ubica='' OR e.ubica IS NULL)" ;
					$itmSQL="
					SELECT aaa.codigo,aaa.descrip,aaa.cana-aaa.dev AS cana FROM (
						SELECT
							aa.codigo,aa.descrip,aa.cana,SUM(COALESCE(d.cana,0)) AS dev
						FROM (SELECT TRIM(a.codigo) AS codigo, SUM(b.cana) AS cana, TRIM(a.descrip) AS descrip, b.preca, b.numa
							FROM sinv AS a
							JOIN sitems AS b ON a.codigo=b.codigoa
							WHERE b.numa=${dbnumero}  AND b.tipoa='F'
							GROUP BY b.codigoa,b.preca) AS aa
						LEFT JOIN sfac   AS c  ON aa.numa=c.factura AND c.tipo_doc='D'
						LEFT JOIN sitems AS d ON c.numero=d.numa AND c.tipo_doc=d.tipoa AND aa.codigo=d.codigoa AND aa.preca=d.preca
						JOIN sinv AS e ON aa.codigo=e.codigo
						WHERE MID(e.tipo,1,1)='A' ${qubica}
						GROUP BY aa.codigo,aa.preca
						ORDER BY aa.descrip
					) AS aaa
					HAVING cana>0";

				}elseif($origen=='A'){
					$qubica = (empty($ubica))? '': "AND (c.ubica=${dbubica} OR c.ubica='' OR c.ubica IS NULL)" ;
					$itmSQL="SELECT c.codigo, c.descrip, SUM(b.cantidad) AS cana
						FROM ssal AS a
						JOIN itssal AS b ON a.numero=b.numero
						JOIN sinv   AS c ON b.codigo=c.codigo
						WHERE a.tipo='E' ${qubica} AND a.numero=${dbnumero}
						GROUP BY c.descrip";
				}
			}

			if(!empty($itmSQL)){
				$qqubica  = "AND ubica=${dbubica}";
				$enutf8   = ($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1');
				$query    = $this->db->query($itmSQL);
				if($query->num_rows() > 0){
					foreach($query->result_array() as  $row){
						$ind  = $row['codigo'];
						$entr = (isset($entregado[$ind]))? $entregado[$ind] : 0;
						$row['cana'] = floatval($row['cana']);
						if($row['cana']<=0) continue;
						$diff = $row['cana']-$entr;

						if($diff>0){
							$dbcodigo = $this->db->escape($ind);
							$ssql = "SELECT lote,cana,vence FROM deposinv WHERE cana>0 AND codigo=${dbcodigo} ${qqubica} ORDER BY vence ASC";
							$qq   = $this->db->query($ssql);
							if($qq->num_rows() > 0){
								foreach($qq->result_array() as $rr){
									$retArray['codigo'] = $row['codigo'];
									$retArray['descrip']= ($enutf8? utf8_encode($row['descrip']) : $row['descrip']);
									$retArray['lote']   = $rr['lote'];
									$retArray['vence']  = dbdate_to_human($rr['vence']);

									if($rr['cana']>=$diff){
										$retArray['cana']   = round($diff,2);
										$diff = 0;
									}else{
										$retArray['cana']   = round($rr['cana'],2);
										$diff = $diff-$rr['cana'];
									}

									array_push($retorno, $retArray);
									if($diff<=0) break;
								}
								if($diff>0){
									$retArray['codigo'] = $row['codigo'];
									$retArray['descrip']= ($enutf8? utf8_encode($row['descrip']) : $row['descrip']);
									$retArray['cana']   = round($diff,2);
									$retArray['lote']   = '';
									$retArray['vence']  = '';
									array_push($retorno, $retArray);
								}
							}else{
								$retArray['codigo'] = $row['codigo'];
								$retArray['descrip']= ($enutf8? utf8_encode($row['descrip']) : $row['descrip']);
								$retArray['cana']   = round($diff,2);
								$retArray['lote']   = '';
								$retArray['vence']  = '';

								array_push($retorno, $retArray);
							}
						}
					}
				}
				if(count($data)>0){
					$data = json_encode($retorno);
				}
			}
		}
		echo $data;
		return true;
	}

	function kardex(){
		$this->rapyd->load('datafilter','datagrid');

		$modbus=array(
			'tabla'   =>'sinv',
			'columnas'=>array(
				'codigo' =>'C&oacute;digo',
				'descrip'=>'Descripci&oacute;n',
				'precio1'=>'Precio 1',
				'precio2'=>'Precio 2',
				'precio3'=>'Precio 3',
				'precio4'=>'Precio 4'),
			'filtro'  =>array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array('codigo'=>'codigo'),
			'titulo'  =>'Buscar en inventario');

		$boton=$this->datasis->modbus($modbus);

		$filter = new DataFilter('Kardex de Inventario de Dep&oacute;sitos');

		$select=array('a.id','a.autoaudit','a.audicoment',
			'c.codigo','c.descrip','a.estampa','a.clipro','a.usuario',
			'a.tipo','a.numero','a.origen','a.observa','a.nombre',
			'IF(a.tipo=\'E\',1,-1)*b.cana AS cana','b.contado',
			'@nfila:=@nfila+IF(a.tipo=\'E\',1,-1)*b.cana AS acum'
		);

		$filter->db->select($select);
		$filter->db->from('depomov   AS a');
		$filter->db->join('depomovit AS b','a.id=b.id_depomov');
		$filter->db->join('sinv      AS c','b.codigo=c.codigo');
		$filter->db->where('a.anulado','N');
		$filter->db->where_in('a.tipo',array('E','S'));
		$filter->db->orderby('b.codigo,a.estampa,b.id');

		/*
		SELECT c.codigo, c.descrip,a.estampa,
			a.tipo,a.numero,a.origen,
			IF(a.tipo='E',1,-1)*b.cana AS cana,
			@nfila:=@nfila+IF(a.tipo='E',1,-1)*b.cana AS acum
		FROM depomov   AS a
		JOIN depomovit AS b ON a.id=b.id_depomov
		JOIN sinv      AS c ON b.codigo=c.codigo
		JOIN (SELECT @nfila:=0) AS tmp
		WHERE a.anulado='N' AND b.codigo='0101' AND a.tipo IN ('E','S')
		ORDER BY a.estampa,b.id
		*/

		$filter->codigo = new inputField('C&oacute;digo ', 'codigo');
		$filter->codigo->db_name ='b.codigo';
		$filter->codigo->rule = 'required|existesinv';
		$filter->codigo->operator='=';
		$filter->codigo->size    = 25;
		$filter->codigo->clause  ='where';
		$filter->codigo->append($boton);
		$filter->codigo->group = 'UNO';

		$filter->ubica = new dropdownField('Ubicaci&oacute;n', 'ubica');
		$filter->ubica->option('','Seleccionar');
		$filter->ubica->db_name='a.ubica';
		$filter->ubica->options($this->arr_ubica);
		$filter->ubica->style = 'width:200px';
		$filter->ubica->operator='=';
		$filter->ubica->clause  ='where';
		$filter->ubica->rule    ='required';
		$filter->ubica->group = 'UNO';

		$filter->fechad = new dateonlyField('F. Desde', 'fecha','d/m/Y');
		$filter->fechad->operator='>=';
		$filter->fechad->insertValue = date('Y-m-d',mktime(0, 0, 0, date('m'), date('d')-30,   date('Y')));

		$filter->fechah = new dateonlyField('F. Hasta', 'fechah','d/m/Y');
		$filter->fechah->db_name='a.fecha';
		$filter->fechah->operator='<=';
		$filter->fechah->insertValue = date('Y-m-d');
		$filter->fechah->clause=$filter->fechad->clause = 'where';
		$filter->fechah->size=$filter->fechad->size=12;
		$filter->fechah->rule=$filter->fechad->rule='required|chfecha';
		$filter->fechah->group=$filter->fechad->group='DOS';

		$filter->buttons('reset','search');
		$filter->build('dataformfiltro');
		//$filter->build();

		$ogrid='';
		if($filter->is_valid()){
			$dbfechad   = $this->db->escape($filter->fechad->newValue);
			$dbcodigo   = $this->db->escape($filter->codigo->newValue);
			$dbubica    = $this->db->escape($filter->ubica->newValue);
			$sqlinicial = "SELECT SUM(IF(aa.tipo='E',1,-1)*bb.cana) AS inicial FROM depomov AS aa JOIN depomovit AS bb ON aa.id=bb.id_depomov WHERE aa.anulado='N' AND aa.tipo IN ('E','S') AND bb.codigo=${dbcodigo} AND aa.fecha<${dbfechad} AND aa.ubica=${dbubica}";
			$filter->db->join("(SELECT @nfila:=COALESCE((${sqlinicial}),0)) AS tmp",'1');

			$dbcodigo = $this->db->escape($filter->codigo->newValue);
			$dbubica  = $this->db->escape($filter->ubica->newValue);
			$mSQL     = "SELECT CONCAT_WS(' ',TRIM(descrip),TRIM(descrip2)) descrip,existen,activo FROM sinv WHERE codigo=${dbcodigo}";
			$query    = $this->db->query($mSQL);

			if($query->num_rows() > 0){
				$row = $query->row();
				$descrip=$row->descrip;
				$activo =$row->activo;
				$existen=floatval($row->existen);

				$exdepo  = $this->datasis->dameval("SELECT SUM(IF(b.tipo='E',1,-1)*a.cana) AS cana FROM depomovit AS a JOIN depomov AS b ON a.id_depomov=b.id WHERE a.codigo=${dbcodigo} AND b.anulado='N' AND b.tipo IN ('E','S')");
				$actual  = $this->datasis->dameval("SELECT SUM(existen) AS cana FROM itsinv WHERE codigo=${dbcodigo}");
				$diff    = $exdepo - $actual;

				$sexdepo = htmlnformat($exdepo);
				$sactual = htmlnformat($actual);
				$sdiff   = htmlnformat($diff);

				if(floatval($actual) != $existen){
					$this->db->simple_query("UPDATE sinv SET existen=${actual} WHERE codigo=${dbcodigo}");
				}

				$sql   = "SELECT MAX(estampa) AS fultima FROM depomovit AS a JOIN depomov   AS b ON a.id_depomov=b.id WHERE b.origen='I' AND b.anulado='N' AND b.tipo IN ('E','S') AND a.codigo=${dbcodigo}";
				$ufis  = $this->datasis->dameval($sql);
				$ufis  = (empty($ufis))? 'No tiene' : '<span style="cursor: pointer;" ondblclick="$(\'#fecha\').val(\''.dbdate_to_human($ufis).'\')">'.dbdate_to_human($ufis).'</span>';

			}else{
				$activo ='N';
				$descrip=$ufis='No encontrado.';
				$existen=0;
			}

			function audita($id,$valor,$comenta){
				if($valor==1){
					$rt = '<img id="resid_'.$id.'" src="'.base_url().'images/circuloverde.png" ondblclick="auditajax('.$id.')" width="18" height="18" border="0" title="'.$comenta.'" />';
				}elseif($valor==-1){
					$rt = '<img id="resid_'.$id.'" src="'.base_url().'images/circulorojo.png"  ondblclick="auditajax('.$id.')" width="18" height="18" border="0" title="'.$comenta.'"/>';
				}else{
					$rt = '<b id="resid_'.$id.'" title="Correr auditoria" style="cursor: pointer;" onclick="auditajax('.$id.')">--</b>';
				}
				return $rt;
			}

			function convierte($par,$tipo){
				if($tipo=='E'){
					$color='#5BDB5B';
				}else{
					$color='#FF5454';
				}

				switch ($par) {
					case 'A': return '<span style="color:'.$color.';font-weight: bold;">Ajuste</span>'  ; break;
					case 'R': return '<span style="color:'.$color.';font-weight: bold;">Reparto</span>' ; break;
					case 'C': return '<span style="color:'.$color.';font-weight: bold;">Compra</span>'  ; break;
					case 'V': return '<span style="color:'.$color.';font-weight: bold;">Venta</span>'   ; break;
					case 'T': return '<span style="color:'.$color.';font-weight: bold;">Cargo/Descargo</span>'; break;
					case 'I': return '<span style="color:'.$color.';font-weight: bold;">Inventario</span>'; break;
					case 'O': return '<span style="color:'.$color.';font-weight: bold;">Consignaci&oacute;n</span>'; break;
					default:   return($par);
				};
			}

			function fisico($origen,$contado,$acum){
				if($origen=='I'){
					$contado= floatval($contado);
					$acum   = floatval($acum);
					if($contado-$acum==0){
						return '<span style="color:DarkGreen" title="Contado: '.nformat($contado).'">'.htmlnformat($acum).'</span>';
					}else{
						return '<span style="color:Orange" title="Contado: '.nformat($contado).'">'.htmlnformat($acum).'</span>';
					}
				}
				return htmlnformat($acum);
			}

			$atts = array(
				'width'     =>'800',
				'height'    =>'600',
				'scrollbars'=>'yes',
				'status'    =>'yes',
				'resizable' =>'yes',
				'screenx'   =>'5',
				'screeny'   =>'5',
				'style'     =>'text-decoration:none;font-weight: bold;font-size:0.85em;color:#2357B5'
			);

			$grid = new DataGrid('Mov. ('.$filter->codigo->newValue.') '.$descrip.' Ubicaci&oacute;n: '.$filter->ubica->newValue.' Inv.Fis: '.$ufis);
			$grid->use_function('str_pad','convierte','audita','fisico','htmlnformat');
			$grid->per_page = 120;
			$grid->table_id = 'kardextabla';

			$uri  = anchor_popup('formatos/ver/DEPOMOV/<#id#>','<str_pad><#numero#>|8|0|0</str_pad>',$atts);

			$grid->column('Tipo'              ,'<convierte><#origen#>|<#tipo#></convierte>');
			$grid->column('N&uacute;mero'     ,$uri);
			$grid->column('Fecha'             ,'<dbdate_to_human><#estampa#></dbdate_to_human>','align=\'center\'');
			$grid->column('Agente'            ,'<#nombre#>');
			$grid->column('Observaci&oacute;n','observa');
			$grid->column('Cantidad'          ,'<htmlnformat><#cana#></htmlnformat>','align=\'right\'');
			$grid->column('<b>Acumulado</b>'  ,'<b style="font-size:1.3em"><fisico><#origen#>|<#contado#>|<#acum#></fisico></b>','align=\'right\'');
			$grid->column('A.Audit.'          ,'<audita><#id#>|<#autoaudit#>|<#audicoment#></audita>','align=\'center\'');

			$grid->build();

			$ogrid=$grid->output;

			$ogrid.= '<div style="">';
			$ogrid.= ' <table>';
			$ogrid.= "  <tr><td>Existencia actual Admninistrativa:   </td><td style='text-align:right' ><b>${sactual}</b></td><td colspan='2'></td></tr>";
			$ogrid.= "  <tr><td>Existencia actual en Dep&oacute;sitos:</td><td style='text-align:right' ><b>${sexdepo}</b></td><td>Diferencia: </td><td><b>${sdiff}</b></td></tr>";
			$ogrid.= ' </table>';

			$query = $this->db->query("SELECT vence,lote,cana,ubica FROM deposinv WHERE codigo=${dbcodigo} AND cana <>0");
			if($query->num_rows() > 0){
				$ogrid.= '<p style="font-size: 0.8em;"><table><tr><th>Dep&oacute;sito</th><th>Vencimiento</th><th>Lote</th><th>Cantidad</th></tr>';
				foreach ($query->result() as $row){
					$ogrid.= '<tr><td align="center">';
					$ogrid.= ($row->ubica==$filter->ubica->newValue)? '<b>*'.$row->ubica.'</b>':$row->ubica;
					$ogrid.= '</td>';
					$ogrid.= '<td align="center">'.((!empty($row->vence) && $row->vence!='0000-00-00')? dbdate_to_human($row->vence):'--').'</td>';
					$ogrid.= '<td align="center">'.((!empty($row->lote))? $row->lote:'--').'</td>';
					$ogrid.= '<td align="right">'.htmlnformat($row->cana).'</td></tr>';
				}
				$ogrid.= '</table></p>';
			}
			$ogrid.= '</div>';
			//echo $grid->db->last_query();
		}

		$err='';
		if(strlen($filter->error_string)>0 && $this->rapyd->uri->is_set('search')) $err=$filter->error_string;
		$data['content'] = '<div class="alert">'.$err.'</div>'.$filter->output.$ogrid;
		$data['title']   = heading('Kardex de dep&oacute;sitos');
		$data['head']    = $this->rapyd->get_head().script('jquery.js').'<style type="text/css">#kardextabla tr:hover { background-color: #ffff99; }</style>';

		$data['script']  = '<script type="text/javascript">
			function auditajax(id){
				$.ajax({
					url:  "'.site_url($this->url.'jaudit').'",
					type: "POST",
					dataType: "json",
					data: {id:id},
					success:
						function(data){
							var nid = "resid_"+id;
							if(data.status=="A"){
								$("#"+nid).replaceWith($(\'<img/>\',{\'id\': nid , \'width\':18, \'height\':18, \'border\':0, \'title\':data.msj, \'ondblclick\': "auditajax("+id+")", \'src\':"'.base_url().'images/circuloverde.png"}));
							}else if(data.status=="B"){
								$("#"+nid).replaceWith($(\'<img/>\',{\'id\': nid , \'width\':18, \'height\':18, \'border\':0, \'title\':data.msj, \'ondblclick\': "auditajax("+id+")", \'src\':"'.base_url().'images/circulorojo.png"}));
							}
						},
				});
			}
		</script>';

		$this->load->view('view_ventanas', $data);
	}

	function auditoria(){
		$this->rapyd->load('datafilter','datagrid2');

		$modbus=array(
			'tabla'   =>'sinv',
			'columnas'=>array(
				'codigo' =>'C&oacute;digo',
				'descrip'=>'Descripci&oacute;n',
				'precio1'=>'Precio 1',
				'precio2'=>'Precio 2',
				'precio3'=>'Precio 3',
				'precio4'=>'Precio 4'),
			'filtro'  =>array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array('codigo'=>'codigo'),
			'titulo'  =>'Buscar en inventario');

		$boton=$this->datasis->modbus($modbus);

		$filter = new DataFilter('Auditoria de Inventario');

		$select=array('a.id','a.fecha','a.dia_nom','a.mes_nom','a.aniomes');

		$filter->db->select($select);
		$filter->db->from('dim_tiempo AS a');
		$filter->db->where_not_in('a.dsem',array('5','6'));
		$filter->db->orderby('a.id');

		$filter->codigo = new inputField('C&oacute;digo ', 'codigo');
		$filter->codigo->db_name ='';
		$filter->codigo->rule = 'required|existesinv';
		$filter->codigo->operator='';
		$filter->codigo->size    = 25;
		$filter->codigo->clause  ='';
		$filter->codigo->append($boton);

		$filter->fechad = new dateonlyField('Desde', 'fecha','d/m/Y');
		$filter->fechad->operator='>=';
		$filter->fechad->insertValue = date('Y-m-d',mktime(0, 0, 0, date('m'), date('d')-30,   date('Y')));

		$filter->fechah = new dateonlyField('Hasta', 'fechah','d/m/Y');
		$filter->fechah->db_name='a.fecha';
		$filter->fechah->operator='<=';
		$filter->fechah->insertValue = date('Y-m-d');
		$filter->fechah->clause=$filter->fechad->clause = 'where';
		$filter->fechah->size=$filter->fechad->size=12;
		$filter->fechah->rule=$filter->fechad->rule='required|chfecha';
		$filter->fechah->group=$filter->fechad->group='Fecha';

		$filter->buttons('reset','search');
		$filter->build();

		$ogrid='';
		if($filter->is_valid()){
			$codigo   = $filter->codigo->newValue;
			$dbcodigo = $this->db->escape($codigo);
			$descrip  = $this->datasis->dameval("SELECT CONCAT_WS(' ',TRIM(descrip),TRIM(descrip2)) descrip FROM sinv WHERE codigo=${dbcodigo}");

			function existendep($dbcodigo,$fecha){
				$CI =& get_instance();
				$dbfecha = $CI->db->escape($fecha);
				$mSQL = "SELECT SUM(IF(aa.tipo='E',1,-1)*bb.cana) AS inicial
				FROM depomov AS aa
				JOIN depomovit AS bb ON aa.id=bb.id_depomov
				WHERE aa.anulado='N' AND aa.tipo IN ('E','S')
					AND bb.codigo=${dbcodigo}
					AND aa.fecha<=${dbfecha}";
				$rt=$CI->datasis->dameval($mSQL);
				return floatval($rt);
			}

			function existenadm($dbcodigo,$fecha){
				$CI =& get_instance();
				$dbfecha = $CI->db->escape($fecha);
				$hfecha  = intval(date('Ymd'));
				$ifecha  = intval(substr(str_replace('-','',$fecha),0,10));

				if($ifecha >= $hfecha){
					$mSQL = "SELECT SUM(existen) AS salcant FROM itsinv WHERE codigo=${dbcodigo}";
				}else{
					$mSQL = "SELECT
						SUM(bb.salcant) AS salcant
					FROM (
						SELECT a.codigo, MAX(a.fecha) fecha, a.ubica,
							(SELECT MAX(costoint.origen) FROM costos AS costoint WHERE a.codigo=costoint.codigo AND MAX(a.fecha)=costoint.fecha AND a.ubica=costoint.ubica) AS origen
						FROM costos AS a
						WHERE a.fecha<=${dbfecha} AND a.codigo=${dbcodigo}
						GROUP BY a.ubica
					) AS aa
					JOIN costos AS bb ON aa.codigo = bb.codigo AND aa.fecha=bb.fecha AND aa.origen=bb.origen AND aa.ubica=bb.ubica AND bb.salcant>=0";
				}
				$rt=$CI->datasis->dameval($mSQL);
				return floatval($rt);
			}

			$atts = array(
				'width'     =>'800',
				'height'    =>'600',
				'scrollbars'=>'yes',
				'status'    =>'yes',
				'resizable' =>'yes',
				'screenx'   =>'5',
				'screeny'   =>'5',
				'style'     =>'text-decoration:none;font-weight: bold;font-size:0.85em;color:#2357B5'
			);

			$grid = new DataGrid2('Auditoria ('.$codigo.') '.$descrip);
			$grid->use_function('str_pad','existenadm','existendep');
			$grid->agrupar(' Mes: ', 'aniomes');
			$grid->per_page = 120;
			$grid->table_id = 'kardextabla';

			//$uri  = anchor_popup('formatos/ver/DEPOMOV/<#id#>','<str_pad><#numero#>|8|0|0</str_pad>',$atts);

			$grid->column('Fecha'             ,'<dbdate_to_human><#fecha#></dbdate_to_human>');
			$grid->column('D&iacute;a'        ,'dia_nom');
			$grid->column('Exis. Adm.'        ,"<b class='adm' style='font-size:1.2em'><existenadm>${dbcodigo}|<#fecha#></existenadm></b>",'align=\'center\'');
			$grid->column('Exis. Dep.'        ,"<b class='dep' style='font-size:1.2em'><existendep>${dbcodigo}|<#fecha#></existendep></b>",'align=\'center\'');
			$grid->build();

			$ogrid=$grid->output;
			//echo $grid->db->last_query();
		}

		$err='';
		if(strlen($filter->error_string)>0 && $this->rapyd->uri->is_set('search')) $err=$filter->error_string;
		$data['script']  = script('jquery.js');
		$data['script'] .= "<script language='javascript' type='text/javascript'>
		$(document).ready(function(){
			$('#kardextabla tr').each(function(index){
				var v1=Number($(this).find('.adm').text());
				var v2=Number($(this).find('.dep').text());
				if(v1 !== null && v2 !== null){
					if(v1!=0 && v2!=0 && v1==v2){
						$(this).css('background-color','LightGreen');
					}
					if(v1>v2){
						$(this).find('.dep').css('color','Red');
					}
				}
			});
		});
		</script>";
		$data['content'] = $err.$filter->output.$ogrid;
		$data['title']   = heading('Auditoria de inventario');
		$data['head']    = $this->rapyd->get_head().'<style type="text/css">#kardextabla tr:hover { background-color: #ffff99; }</style>';
		$this->load->view('view_ventanas', $data);
	}

	function recalcular(){
		$mSQL="TRUNCATE deposinv";
		$this->db->query($mSQL);

		$mSQL="INSERT INTO deposinv (ubica,codigo,vence,lote,cana)
		SELECT b.ubica,a.codigo,a.vence,a.lote, SUM(IF(b.tipo='E',1,-1)*a.cana) AS cana
		FROM depomovit AS a
		JOIN depomov   AS b ON a.id_depomov=b.id
		WHERE b.tipo IN ('E','S') AND b.anulado='N'
		GROUP BY b.ubica,a.codigo,a.vence,a.lote
		HAVING cana<>0";
		$this->db->simple_query($mSQL);
	}

	function maudit($limit=1000){
		$limit = intval($limit);
		if($limit>10000) $limit=10000;
		if($limit<=0 || empty($limit))    $limit=1000;
		if($this->secu->es_shell() || $this->secu->essuper()){
			$mSQL = "DELETE FROM depomovit WHERE codigo IS NULL";
			$this->db->simple_query($mSQL);

			$mSQL = "SELECT id FROM depomov WHERE origen IN ('A','V','S','C','R') AND autoaudit=0 AND LENGTH(TRIM(numero))>0 AND fecha<DATE_SUB(CURDATE(), INTERVAL 5 DAY) ORDER BY id DESC LIMIT ${limit}";
			$query=$this->db->query($mSQL);
			if($query->num_rows()>0){
				foreach($query->result() as $itrow){
					$this->_audit($itrow->id);
				}
			}
		}
	}

	function jaudit(){
		$id = $this->input->post('id');
		$id = intval($id);
		$r  = array('status'=>'B', 'msj'=>'');
		if($id>0){
			$rt=$this->_audit($id);
			if($rt==1){
				$r['status']='A';
			}elseif($rt==-1){
				$r['msj'] = (isset($this->resaudit))? $this->resaudit:'';
			}else{
				$r['status']='C';
				$r['msj'] = 'Movimiento no auditable';
			}
		}
		echo json_encode($r);
	}

	function audit($id){
		$rt = $this->_audit($id);
		if($rt==1){
			echo 'Movimiento consistente';
		}elseif($rt==-1){
			echo 'Movimiento inconsistente';
		}else{
			echo 'No se pudo auditar';
		}
	}

	function _audit($id){
		$rowval = $this->datasis->damerow("SELECT numero, clipro, tipo, origen, idd FROM depomov WHERE id=${id}");
		if(empty($rowval)){
			return 0;
		}
		if(empty($rowval['numero'])) return 0;

		$dbnumero = $this->db->escape($rowval['numero']);
		$dbclipro = $this->db->escape($rowval['clipro']);
		$dbtipo   = $this->db->escape($rowval['tipo']);
		$dborigen = $this->db->escape($rowval['origen']);
		$dbidd    = intval($rowval['idd']);

		$canaaudit=array();
		$mSQL = "SELECT a.codigo,SUM(a.cana) AS cana
			FROM depomovit AS a
			JOIN depomov   AS b ON a.id_depomov=b.id
			WHERE  b.anulado='N' AND b.numero=${dbnumero}
				AND b.tipo=${dbtipo} AND b.origen=${dborigen}
			GROUP BY a.codigo";
		$qquery=$this->db->query($mSQL);
		if($qquery->num_rows()>0){
			foreach ($qquery->result() as $itrow){
				$codigo = trim($itrow->codigo);
				$cana   = floatval($itrow->cana);
				if($codigo!='' && $cana!=0){
					$canaaudit[$codigo] = $cana;
				}
			}
		}

		if($rowval['origen']=='R' && $rowval['tipo']=='S'){
			//Para tomar en cuenta los transbordos
			$numeros=$this->datasis->dameval("SELECT GROUP_CONCAT(id) AS v FROM reparto WHERE id=${dbnumero} OR orgidreparto=${dbnumero}");
			$numeros==trim($numeros);
			if(strlen($numeros)>0){
				//Lo que se regreso posterior
				$mSQL="SELECT
					e.codigo, SUM(e.cana) AS cana
					FROM sfac      AS a
					JOIN sfac      AS d ON d.factura=a.numero AND a.tipo_doc='F'
					JOIN depomov   AS c ON c.tipo='E' AND c.origen='V' AND c.numero=a.numero AND c.idd=d.id
					JOIN depomovit AS e ON c.id=e.id_depomov
					WHERE a.reparto IN (${numeros}) AND d.tipo_doc<>'X' AND c.anulado='N'
					GROUP BY e.codigo";
				$qquery=$this->db->query($mSQL);
				if($qquery->num_rows()>0){
					foreach ($qquery->result() as $itrow){
						$codigo = trim($itrow->codigo);
						if(isset($canaaudit[$codigo])){
							$canaaudit[$codigo]-=floatval($itrow->cana);
						}else{
							$canaaudit[$codigo]=(-1)*floatval($itrow->cana);
						}
						if(empty($canaaudit[$codigo])) unset($canaaudit[$codigo]);
					}
				}

				$mSQL="SELECT aa.codigo,SUM(aa.cana) AS cana
				FROM (
					SELECT
					b.codigoa AS codigo, SUM(b.cana) AS cana
					FROM sfac   AS a
					JOIN sitems AS b ON a.tipo_doc=b.tipoa AND a.numero=b.numa
					WHERE a.reparto IN (${numeros}) AND a.tipo_doc<>'X'
					GROUP BY b.codigoa
				UNION ALL
					SELECT
					b.codigoa AS codigo, (-1)*SUM(b.cana) AS cana
					FROM sfac   AS a
					JOIN sfac   AS d ON d.factura=a.numero AND a.tipo_doc='F'
					JOIN sitems AS b ON d.tipo_doc=b.tipoa AND d.numero=b.numa
					WHERE a.reparto IN (${numeros}) AND d.tipo_doc<>'X'
					GROUP BY b.codigoa
				) AS aa
				GROUP BY aa.codigo";
				$qquery=$this->db->query($mSQL);
				if($qquery->num_rows()>0){
					foreach ($qquery->result() as $itrow){
						$codigo = trim($itrow->codigo);
						if(isset($canaaudit[$codigo])){
							$canaaudit[$codigo]-=floatval($itrow->cana);
						}else{
							$canaaudit[$codigo]=(-1)*floatval($itrow->cana);
						}
						if(empty($canaaudit[$codigo])) unset($canaaudit[$codigo]);
					}
				}
			}
		}elseif($rowval['origen']=='V'){
			if($rowval['tipo']=='E'){
				$mSQL="SELECT
				b.codigoa AS codigo, SUM(b.cana) AS cana
				FROM sfac    AS a
				JOIN sfac    AS d ON d.factura=a.numero AND a.tipo_doc='F'
				JOIN sitems  AS b ON d.tipo_doc=b.tipoa AND d.numero=b.numa
				WHERE a.numero=${dbnumero}  AND d.tipo_doc<>'X'
				GROUP BY b.codigoa";
			}else{
				$mSQL="SELECT
				b.codigoa AS codigo, SUM(b.cana) AS cana
				FROM sfac    AS a
				JOIN sitems  AS b ON d.tipo_doc=b.tipoa AND d.numero=b.numa
				WHERE a.numero=${dbnumero} AND a.tipo_doc='F'
				GROUP BY b.codigoa";
			}
			$qquery=$this->db->query($mSQL);
			if($qquery->num_rows()>0){
				foreach ($qquery->result() as $itrow){
					$codigo = trim($itrow->codigo);
					if(isset($canaaudit[$codigo])){
						$canaaudit[$codigo]-=floatval($itrow->cana);
					}else{
						$canaaudit[$codigo]=(-1)*floatval($itrow->cana);
					}
					if(empty($canaaudit[$codigo])) unset($canaaudit[$codigo]);
				}
			}
		}elseif($rowval['origen']=='A'){
			$mSQL="SELECT
				b.codigo, SUM(b.cantidad) AS cana
				FROM ssal    AS a
				JOIN itssal  AS b ON a.numero=b.numero
				WHERE a.numero=${dbnumero}
				GROUP BY b.codigo";

			$qquery=$this->db->query($mSQL);
			if($qquery->num_rows()>0){
				foreach ($qquery->result() as $itrow){
					$codigo = trim($itrow->codigo);
					if(isset($canaaudit[$codigo])){
						$canaaudit[$codigo]-=floatval($itrow->cana);
					}else{
						$canaaudit[$codigo]=(-1)*floatval($itrow->cana);
					}
					if(empty($canaaudit[$codigo])) unset($canaaudit[$codigo]);
				}
			}
		}elseif($rowval['origen']=='C'){
			$mSQL="SELECT
				b.codigo, SUM(b.cantidad-COALESCE(b.devcant,0)) AS cana
				FROM scst    AS a
				JOIN itscst  AS b ON a.control=b.control
				WHERE a.id=${dbidd}
				GROUP BY b.codigo";

			$qquery=$this->db->query($mSQL);
			if($qquery->num_rows()>0){
				foreach ($qquery->result() as $itrow){
					$codigo = trim($itrow->codigo);
					if(isset($canaaudit[$codigo])){
						$canaaudit[$codigo]-=floatval($itrow->cana);
					}else{
						$canaaudit[$codigo]=(-1)*floatval($itrow->cana);
					}
					if(empty($canaaudit[$codigo])) unset($canaaudit[$codigo]);
				}
			}
		}elseif($rowval['origen']=='S'){
			$mSQL="SELECT
				b.codigo, SUM(b.cantidad) AS cana
				FROM stra    AS a
				JOIN itstra  AS b ON a.numero=b.numero
				WHERE a.numero=${dbnumero}
				GROUP BY b.codigo";

			$qquery=$this->db->query($mSQL);
			if($qquery->num_rows()>0){
				foreach ($qquery->result() as $itrow){
					$codigo = trim($itrow->codigo);
					if(isset($canaaudit[$codigo])){
						$canaaudit[$codigo]-=floatval($itrow->cana);
					}else{
						$canaaudit[$codigo]=(-1)*floatval($itrow->cana);
					}
					if(empty($canaaudit[$codigo])) unset($canaaudit[$codigo]);
				}
			}
		}elseif($rowval['origen']=='O' || $rowval['origen']=='N'){
			$ttipo = ($rowval['origen']=='O')? 'C':'P';
			$stipo = ($rowval['tipo']=='E')? 'R' : 'E';
			$mSQL="SELECT
				b.codigo, SUM(b.cana) AS cana
				FROM scon   AS a
				JOIN itscon AS b ON a.id=b.id_scon
				WHERE a.numero=${dbnumero} AND a.tipod='${stipo}' AND tipo='${ttipo}'
				GROUP BY b.codigo";

			$qquery=$this->db->query($mSQL);
			if($qquery->num_rows()>0){
				foreach ($qquery->result() as $itrow){
					$codigo = trim($itrow->codigo);
					if(isset($canaaudit[$codigo])){
						$canaaudit[$codigo]-=floatval($itrow->cana);
					}else{
						$canaaudit[$codigo]=(-1)*floatval($itrow->cana);
					}
					if(empty($canaaudit[$codigo])) unset($canaaudit[$codigo]);
				}
			}

		}else{
			return 0;
		}

		if(count($canaaudit)>0){
			$str = '';
			foreach($canaaudit as $codigo=>$cana){
				$str .= $codigo.' ('.$cana.') ';
			}
			$dbstr = $this->db->escape($str);
			$mSQL = "UPDATE depomov
			SET autoaudit=-1, audicoment=${dbstr}
			WHERE anulado='N' AND numero=${dbnumero}
				AND tipo=${dbtipo} AND origen=${dborigen}";
			$this->db->simple_query($mSQL);
			$this->resaudit=$dbstr;

			return -1;
		}else{
			$mSQL = "UPDATE depomov
			SET autoaudit=1, audicoment=''
			WHERE anulado='N' AND numero=${dbnumero}
				AND tipo=${dbtipo} AND origen=${dborigen}";
			$this->db->simple_query($mSQL);
			return 1;
		}
	}

	function instalar(){
		$this->datasis->creaintramenu(array('modulo'=>'39A','titulo'=>'Movimiento de depositos','mensaje'=>'Movimiento de depositos','panel'=>'TRANSACCIONES','ejecutar'=>'inventario/depomov','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );

		if(!$this->db->table_exists('depomov')) {
			$mSQL="CREATE TABLE `depomov` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`numero` VARCHAR(20) NOT NULL,
				`clipro` VARCHAR(5) NULL DEFAULT NULL,
				`nombre` VARCHAR(100) NULL DEFAULT NULL,
				`fecha` DATE NULL DEFAULT NULL,
				`tipo` CHAR(1) NULL DEFAULT NULL,
				`origen` CHAR(2) NULL DEFAULT NULL,
				`ubica` VARCHAR(9) NULL DEFAULT NULL,
				`observa` TEXT NULL,
				`anulado` CHAR(1) NULL DEFAULT 'N',
				`estampa` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
				`usuario` VARCHAR(15) NULL DEFAULT NULL,
				`transac` VARCHAR(8) NULL DEFAULT NULL,
				`idd` INT(11) NULL DEFAULT NULL,
				`autoaudit` INT(1) NULL DEFAULT '0',
				`audicoment` TEXT NULL,
				PRIMARY KEY (`id`),
				INDEX `clipro` (`clipro`),
				INDEX `ubica` (`ubica`)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('depomov');
		if(!in_array('idd',$campos)){
			$mSQL="ALTER TABLE `depomov` ADD COLUMN `idd` INT(11) NULL DEFAULT NULL AFTER `transac`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('autoaudit',$campos)){
			$mSQL="ALTER TABLE `depomov`
			ADD COLUMN `autoaudit` INT(1) NULL DEFAULT '0' AFTER `idd`,
			ADD COLUMN `audicoment` LONGTEXT NULL DEFAULT NULL AFTER `autoaudit`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('auxiliar',$campos)){
			$mSQL="ALTER TABLE `depomov` ADD COLUMN `auxiliar` TEXT NULL AFTER `observa`";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('depomovit')){
			$mSQL="CREATE TABLE `depomovit` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_depomov` INT(11) NULL DEFAULT NULL,
				`codigo` VARCHAR(15) NULL DEFAULT NULL,
				`descrip` VARCHAR(80) NULL DEFAULT NULL,
				`vence` DATE NULL DEFAULT NULL,
				`lote` VARCHAR(50) NULL DEFAULT NULL,
				`cana` DECIMAL(10,2) NULL DEFAULT NULL,
				`contado` DECIMAL(10,2) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				INDEX `id_depomov` (`id_depomov`),
				INDEX `codigo` (`codigo`)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('deposinv')){
			$mSQL="CREATE TABLE `deposinv` (
				`id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
				`ubica` VARCHAR(8) NULL DEFAULT NULL,
				`codigo` VARCHAR(15) NULL DEFAULT NULL,
				`lote` VARCHAR(50) NULL DEFAULT NULL,
				`vence` DATE NULL DEFAULT NULL,
				`cana` DECIMAL(10,2) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `unico` (`ubica`, `codigo`, `lote`, `vence`),
				INDEX `codigo` (`codigo`)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		//$campos=$this->db->list_fields('sinvubica');
		//if(!in_array('usuario',$campos)){
		//	$mSQL="ALTER TABLE `sinvubica` ADD COLUMN `usuario` VARCHAR(20) NOT NULL DEFAULT '' AFTER `descrip`";
		//	$this->db->simple_query($mSQL);
		//}
	}
}
