<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH.'application/controllers/validaciones.php');
class Caub extends Controller {
	var $mModulo = 'CAUB';
	var $titp    = 'Almacenes de inventario';
	var $tits    = 'Almacenes de inventario';
	var $url     = 'inventario/caub/';

	function Caub(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_id(307,1);
		$this->datasis->modulo_nombre( 'CAUB', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		//$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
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
		if($this->datasis->sidapuede('CAUB','MODIFICA%')){
			$grid->wbotonadd(array('id'=>'bccod' ,   'img'=>'images/arrow_up.png' ,   'alt' => 'Cambiar Cod.', 'tema'=>'anexos', 'label'=>'Cambiar Cod.'));
		}
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'),
			array('id'=>'fsmall',  'title'=>'Operaciones con almacenes')
		);

		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('CAUB', 'JQ');
		$param['otros']       = $this->datasis->otros('CAUB', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('caub', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'caub', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'caub', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('caub', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '450', '420' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '
		$("#bccod").click(function(){
			var id     = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret    = $("'.$ngrid.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'cambiacod').'/"+ret.ubica, function(data){
					$("#fsmall").html(data);
					$("#fsmall").dialog( "open" );
				});
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		});';


		$bodyscript .= '
		$("#fsmall").dialog({
			autoOpen: false, height: 250, width: 360, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");

					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if(json.status == "A"){
									apprise("Operaci&oacute;n realizada");
									$("#fsmall").html("");
									$("'.$ngrid.'").trigger("reloadGrid",[{current:true}]);
									$("#fsmall").dialog("close");
								}else{
									apprise("No realizar la operaci&oacute;n");
								}
							}catch(e){
								$("#fsmall").html(r);
								$("#fsmall").dialog( "open" );
							}
						}
				})},
				"Cancelar": function(){
					$("#fsmall").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#fsmall").html("");
			}
		});';


		$bodyscript .= '});';

		$bodyscript .= '
		function tranporcen(){
			var s    = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			var murl = "/traporcen";
			$.prompt( "<h1>Transferir segun porcentajes establecidos:</h1><br/><br/>",
			{
				buttons: { Transferir: 1, Cancelar: 0 },
				submit: function(e,v,m,f){
					if ( v > 0 ){
						$.ajax({
							url: "'.site_url('inventario/caub/ptransfer').'",
							global: false,
							type: "POST",
							dataType: "text",
							async: false,
							success: function(sino) {
								alert(sino);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}
						});
					}
				}
			})
		};';


		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	//
	function ptransfer(){
		$query = $this->db->query('SELECT ubica, ptransfer FROM caub WHERE ptransfer > 0');
		$caub = array();
		if ($query->num_rows() > 1){
			foreach($query->result() as $row){
				$caub[$row->ubica] = $row->ptransfer;
			}
		}

		$mSQL = '
		SELECT a.codigo, sum(a.existen) existen
		FROM itsinv a 
		WHERE a.alma IN (SELECT ubica FROM caub WHERE ptransfer > 0 OR ubica = "0001")
		GROUP BY codigo
		HAVING existen > 0
		';
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach($query->result() as  $row){


			}
		}
		//print_r($caub);
		echo 'Hola Don Pepito';	
		
	}


	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;
		$link  = site_url('ajax/buscacpla');

		$grid->addField('ubica');
		$grid->label('C&oacute;digo');
		$grid->params(array(
				'search'        => 'true',
				'width'       => 60,
				'editable'    => 'true',
				'edittype'    => "'text'",
				'editoptions' => '{ size:5, maxlength: 4 }'
			)
		);

		$grid->addField('ubides');
		$grid->label('Nombre');
		$grid->params(array(
				'search'        => 'true',
				'width'       => 180,
				'editable'    => 'true',
				'edittype'    => "'text'",
				'editoptions' => '{ size:30, maxlength: 50 }'
			)
		);

		$grid->addField('gasto');
		$grid->label('Gasto');
		$grid->params(array(
				'search'      => 'true',
				'align'       => "'center'",
				'width'       => 40,
				'editable'    => 'true',
				'edittype'    => "'select'",
				'editoptions' => '{value: {"N":"No","S":"Si"} }'
			)
		);

		$grid->addField('invfis');
		$grid->label('Inv.F');
		$grid->params(array(
				'search'      => 'true',
				'align'       => "'center'",
				'width'       => 40,
				'editable'    => 'true',
				'edittype'    => "'select'",
				'editoptions' => '{value: {"N":"No", "S":"Si"} }'
			)
		);

		$grid->addField('tipo');
		$grid->label('Disp. Ventas');
		$grid->params(array(
				'search'      => 'true',
				'align'       => "'center'",
				'width'       => 40,
				'editable'    => 'true',
				'edittype'    => "'select'",
				'editoptions' => '{value: {"S":"Disponible", "N":"No Disponible"} }'
			)
		);


		$grid->addField('produccion');
		$grid->label('Prod');
		$grid->params(array(
				'search'      => 'true',
				'align'       => "'center'",
				'width'       => 40,
				'editable'    => 'true',
				'edittype'    => "'select'",
				'editoptions' => '{value: {"N":"No","S":"Si"} }'
			)
		);


			$grid->addField('ptransfer');
			$grid->label('Traslado');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 60,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
			));


		$grid->addField('warehouse');
		$grid->label('Warehouse');
		$grid->params(array(
				'search'      => 'true',
				'width'       => 100,
				'editable'    => 'true',
				'edittype'    => "'text'",
				'editoptions' => '{ size:30, maxlength: 50 }'
			)
		);

		$grid->addField('sucursal');
		$grid->label('Sucursal');
		$grid->params(array(
				'search'        => 'true',
				'width'         => 100,
				'editable'      => 'true',
				'edittype'      => "'select'",
				'editoptions'   => '{ dataUrl: "'.base_url().'ajax/ddsucu"}',
				'stype'         => "'select'",
				'searchoptions' => '{ dataUrl: "'.base_url().'ajax/ddsucu", sopt: ["eq", "ne"]}'
			)
		);

		$grid->addField('cu_cost');
		$grid->label('Cta.Costo');
		$grid->params(array(
				'search'      => 'true',
				'width'       => 150,
				'frozen'      => 'true',
				'editable'    => 'true',
				'edittype'    => "'text'",
				'editoptions' => '{'.$grid->autocomplete($link, 'cu_cost','cucucu','<div id=\"cucucu\"><b>"+ui.item.descrip+"</b></div>').'}',
			)
		);

		$grid->addField('cu_caja');
		$grid->label('Cta.Caja');
		$grid->params(array(
				'search'      => 'true',
				'width'       => 150,
				'frozen'      => 'true',
				'editable'    => 'true',
				'edittype'    => "'text'",
				'editoptions' => '{'.$grid->autocomplete($link, 'cu_caja','cacaca','<div id=\"cacaca\"><b>"+ui.item.descrip+"</b></div>').'}',
			)
		);

		$grid->addField('url');
		$grid->label('URL');
		$grid->params(array(
				'search'      => 'true',
				'width'       => 200,
				'editable'    => 'true',
				'edittype'    => "'text'",
				'editoptions' => '{ size:30, maxlength: 50 }'
			)
		);

		$grid->addField('odbc');
		$grid->label('ODBC');
		$grid->params(array(
				'search'      => 'true',
				'width'       => 200,
				'editable'    => 'true',
				'edittype'    => "'text'",
				'editoptions' => '{ size:30, maxlength: 50 }'
			)
		);

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
				'hidden'   => 'true',
				'align'    => "'center'",
				'frozen'   => 'true',
				'width'    => 50,
				'editable' => 'false'
			)
		);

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
		$grid->setAdd(    $this->datasis->sidapuede('CAUB','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CAUB','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('CAUB','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('CAUB','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: caubadd, editfunc: caubedit, delfunc: caubdel, viewfunc: caubshow');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		$grid->setOnSelectRow('
			function(id){
				if (id){
					var ret = $(gridId1).getRowData(id);
					$.ajax({
						url: "'.site_url($this->url).'/tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			},
			afterInsertRow:
			function( rid, aData, rowe){
				if(aData.gasto == "S"){
					$(this).jqGrid( "setCell", rid, "ubica","", {color:"#000000", background:"#FF5454" });
				}else if(aData.invfis == "S"){
					$(this).jqGrid( "setCell", rid, "ubica","", {color:"#000000", background:"#FFBB00" });
				}else if(aData.tipo == "S"){
					$(this).jqGrid( "setCell", rid, "ubica","", {color:"#000000", background:"#5BDB5B"  });
				}
			}
		');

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
		$grid  = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('caub');

		$response   = $grid->getData('caub', array(array()), array(), false, $mWHERE, 'ubica', 'asc' );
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
		$codigo = $this->input->post('ubica');

		$dbcodigo=$this->db->escape($codigo);

		$data = $_POST;
		unset($data['oper']);
		unset($data['id']);

		if($oper == 'add'){
			if(false == empty($data)){
				$this->db->insert('caub', $data);
				logusu('caub',"Almacen ${codigo} CREADO");
			}
			echo '';
			return;
		}elseif($oper == 'edit'){
			unset($data['ubica']);
			$this->db->where('id', $id);
			$this->db->update('caub', $data);
			logusu('caub',"Almacen ${codigo} MODIFICADO");
			return;
		}elseif($oper == 'del'){
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itsinv WHERE alma=${dbcodigo} AND existen>0"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scst WHERE depo=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM stra WHERE ${dbcodigo} IN (envia,recibe)"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ssal WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scon WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM usuario WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM vend WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM snte WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM conv WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM trafrac WHERE alma=${dbcodigo}"));

			if($check > 0){
				echo " El almacen no fuede ser eliminado; tiene movimiento ";
			}else{
				$this->db->simple_query("DELETE FROM caub WHERE id=${id}");
				logusu('caub',"Almacen $id ELIMINADO");
				echo "Almacen Eliminado";
			}
		}
	}

	//******************************************************************
	// Edicion

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
			$("#tr_url").hide();
			$("#tr_odbc").hide();
		});

		function showavz(){
			$("#tr_url").toggle();
			$("#tr_odbc").toggle();
			return false;
		}
		';

		$qformato=$this->qformato=$this->datasis->formato_cpla();
		$modbus=array(
			'tabla'   =>'cpla',
			'columnas'=>array(
				'codigo' =>'C&oacute;digo',
				'descrip'=>'Descripci&oacute;n'),
			'filtro'  =>array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array('codigo'=>'<#i#>'),
			'titulo'  =>'Buscar Cuenta',
			'where'=>"codigo LIKE \"$qformato\"",
			'p_uri'=>array(4=>'<#i#>')
		);

		$bcu_cost  = $this->datasis->p_modbus($modbus,'cu_cost' );
		$bcu_caja  = $this->datasis->p_modbus($modbus,'cu_caja' );

		$edit = new DataEdit('', 'caub');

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

		$edit->ubica = new inputField('C&oacute;digo','ubica');
		$edit->ubica->rule='required|strtoupper|unique|alpha_numeric|trim|max_length[4]|callback_chubica';
		$edit->ubica->size =6;
		$edit->ubica->mode = 'autohide';
		$edit->ubica->maxlength = 4;

		$edit->ubides = new inputField('Nombre','ubides');
		$edit->ubides->rule='trim';
		$edit->ubides->size =32;
		$edit->ubides->maxlength =30;

		$edit->sucursal = new dropdownField('Sucursal', 'sucursal');
		$edit->sucursal->rule = '';
		$edit->sucursal->style= 'width:150px;';
		$edit->sucursal->insertValue=$this->secu->getsucursal();
		$edit->sucursal->option('','Ninguna');
		$edit->sucursal->options('SELECT TRIM(codigo) AS codigo,sucursal FROM sucu WHERE codigo IS NOT NULL ORDER BY sucursal');

		$edit->warehouse = new inputField('C&oacute;digo Warehouse','warehouse');
		$edit->warehouse->rule='';
		$edit->warehouse->size =32;
		$edit->warehouse->maxlength =100;

		$edit->ptransfer = new inputField('% de traslado', 'ptransfer');
		$edit->ptransfer->css_class='inputnum';
		$edit->ptransfer->size=8;
		$edit->ptransfer->maxlength=8;
		$edit->ptransfer->rule='numeric';
		$edit->ptransfer->insertValue='0';
		$edit->ptransfer->autocomplete = false;

		$edit->tipo = new checkboxField('Disp. Ventas','tipo','S','N');
		$edit->tipo->rule='enum[S,N]';
		$edit->tipo->insertValue = 'S';
		$edit->tipo->group='Caracter&iacute;sticas';
		$edit->tipo->append('Tildar si esta disponible para ventas');

		$edit->produccion = new checkboxField('Disp. Prod.','produccion','S','N');
		$edit->produccion->rule='enum[S,N]';
		$edit->produccion->insertValue = 'N';
		$edit->produccion->group='Caracter&iacute;sticas';
		$edit->produccion->append('Tildar si esta disponible para producci&oacute;n');

		$edit->gasto = new checkboxField('Tipo Gasto','gasto','S','N');
		$edit->gasto->rule='enum[S,N]';
		$edit->gasto->insertValue = 'N';
		$edit->gasto->group='Caracter&iacute;sticas';
		if(!$this->secu->essuper()){
			$edit->gasto->when = array('show');
		}

		$edit->invfis = new checkboxField('Tipo Inv.F&iacute;sico','invfis','S','N');
		$edit->invfis->rule='enum[S,N]';
		$edit->invfis->insertValue = 'N';
		$edit->invfis->group='Caracter&iacute;sticas';
		if(!$this->secu->essuper()){
			$edit->invfis->when = array('show');
		}

		$edit->cu_cost = new inputField('Cta. Costo','cu_cost');
		$edit->cu_cost->rule='trim|existecpla';
		$edit->cu_cost->size =32;
		$edit->cu_cost->append($bcu_cost);
		$edit->cu_cost->group='Contabilidad';

		$edit->cu_caja = new inputField('Cta. Caja','cu_caja');
		$edit->cu_caja->rule='trim|existecpla';
		$edit->cu_caja->size =32;
		$edit->cu_caja->append($bcu_caja);
		$edit->cu_caja->group='Contabilidad';

		$grdesc = '<a onclick=\'showavz()\' href=\'#\'>Avanzado</a>';
		$edit->url = new inputField('Url','url');
		$edit->url->rule='';
		$edit->url->size =32;
		$edit->url->maxlength =100;
		$edit->url->group=$grdesc;

		$edit->odbc = new inputField('ODBC','odbc');
		$edit->odbc->rule='';
		$edit->odbc->size =32;
		$edit->odbc->maxlength =100;
		$edit->odbc->group=$grdesc;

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
		$produc	= $do->get('produccion');
		if($produc=='S'){
			$mSQL = "SELECT COUNT(*) FROM caub WHERE produccion='S'";
			$prod = floatval($this->datasis->dameval($mSQL));

			if($prod>0){
				$do->error_message_ar['pre_ins']='Ya existe un almacen para producci&oacute;n';
				return false;
			}
		}

		if(!$this->secu->essuper()){
			$do->set('invfis','N');
			$do->set('gasto' ,'N');
		}
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$produc	= $do->get('produccion');
		if($produc=='S'){
			$mSQL = "SELECT COUNT(*) FROM caub WHERE produccion='S'";
			$prod = floatval($this->datasis->dameval($mSQL));

			if($prod>0){
				$do->error_message_ar['pre_upd']='Ya existe un almacen para producci&oacute;n';
				return false;
			}
		}
		
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
			$codigo  = $do->get('ubica');
			$dbcodigo= $this->db->escape($codigo);

			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itsinv WHERE alma=${dbcodigo} AND existen>0"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scst WHERE depo=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM stra WHERE ${dbcodigo} IN (envia,recibe)"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ssal WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scon WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM usuario WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM vend WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM snte WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM conv WHERE almacen=${dbcodigo}"));
			$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM trafrac WHERE alma=${dbcodigo}"));

			if(!$this->db->table_exists('invfelr')){
				$check+= intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM invfelr WHERE alma=${dbcodigo}"));
			}

			if($check > 0){
				$do->error_message_ar['pre_del']='El almacen no puede ser eliminado, tiene movimiento o esta asignado a un usuario o vendedor';
				return false;
			}else{
				return true;
			}
	}

	function _post_insert($do){
		$codigo  	= $do->get('ubica');
		logusu('caub',"Almacen ${codigo} CREADO");
	}

	function _post_update($do){
		$codigo  = $do->get('ubica');
		logusu('caub',"Almacen ${codigo} MODIFICADO");
	}

	function _post_delete($do){
		$codigo  = $do->get('ubica');
		$dbcodigo= $this->db->escape($codigo);

		$this->db->simple_query("DELETE FROM itsinv WHERE alma=${dbcodigo}");
		logusu('caub',"Almacen ${codigo} ELIMINADO");
	}

	function cambiacod($caub){
		if(!$this->datasis->sidapuede('CAUB','MODIFICA%')) show_error('404');
		$this->rapyd->load('dataform');
		$caub   = trim($caub);
		$dbcaub = $this->db->escape($caub);

		$form = new DataForm($this->url."cambiacod/${caub}/process");

		$row = $this->datasis->damerow("SELECT COUNT(*) AS cana FROM caub WHERE ubica=${dbcaub}");
		if(!empty($row)){
			$form->almacen = new dropdownField('Almac&eacute;n', 'almacen');
			$form->almacen->option('','Ninguno');
			$form->almacen->options("SELECT TRIM(ubica) AS ubica, CONCAT_WS('-',ubica,ubides) AS descrip FROM caub ORDER BY ubica");
			$form->almacen->insertValue=$caub;
			$form->almacen->rule = 'required|existecaub|trim';
			$form->almacen->style='width:180px';

			$form->codigo = new inputField('Nuevo c&oacute;digo', 'codigo');
			$form->codigo->rule = 'strtoupper|required|trim|alpha_numeric|callback_chnoexistecaub|max_length[4]';
			$form->codigo->size = 6;
			$form->codigo->maxlength = 4;

			//$form->container = new containerField('alert','<p style="color:red;margin:0;text-align:center;font-size:1.3em;">***!!!Esta operaci&oacute;n es irreversible, procesa con cuidado!!***</p>');
			//$form->container->when = array('create','show','modify');

			$form->build_form();

			if($form->on_success()){
				$nuevo   = $form->codigo->newValue;
				$viejo   = $form->almacen->newValue;
				$dbnuevo = $this->db->escape($nuevo);
				$dbviejo = $this->db->escape($viejo);

				$mSQLs = array();
				$mSQLs[]="UPDATE sfac    SET almacen=${dbnuevo} WHERE almacen=${dbviejo}";
				$mSQLs[]="UPDATE ssal    SET almacen=${dbnuevo} WHERE almacen=${dbviejo}";
				$mSQLs[]="UPDATE scon    SET almacen=${dbnuevo} WHERE almacen=${dbviejo}";
				$mSQLs[]="UPDATE usuario SET almacen=${dbnuevo} WHERE almacen=${dbviejo}";
				$mSQLs[]="UPDATE vend    SET almacen=${dbnuevo} WHERE almacen=${dbviejo}";
				$mSQLs[]="UPDATE snte    SET almacen=${dbnuevo} WHERE almacen=${dbviejo}";
				$mSQLs[]="UPDATE conv    SET almacen=${dbnuevo} WHERE almacen=${dbviejo}";
				$mSQLs[]="UPDATE stra    SET   envia=${dbnuevo} WHERE   envia=${dbviejo}";
				$mSQLs[]="UPDATE stra    SET  recibe=${dbnuevo} WHERE  recibe=${dbviejo}";
				$mSQLs[]="UPDATE scst    SET    depo=${dbnuevo} WHERE    depo=${dbviejo}";
				$mSQLs[]="UPDATE caub    SET   ubica=${dbnuevo} WHERE   ubica=${dbviejo}";
				$mSQLs[]="UPDATE trafrac SET    alma=${dbnuevo} WHERE    alma=${dbviejo}";

				$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM caub WHERE ubica=${dbnuevo}");
				$cana = intval($cana);
				if($cana==0){ //si NO es una fusion
					$mSQLs[]="UPDATE itsinv  SET  alma=${dbnuevo} WHERE  alma=${dbviejo}";
					$mSQLs[]="UPDATE costos  SET ubica=${dbnuevo} WHERE ubica=${dbviejo}";

					if(!$this->db->table_exists('invfelr')){
						$mSQLs[]="UPDATE invfelr SET  alma=${dbnuevo} WHERE  alma=${dbviejo}";
					}
				}else{ //SI es una fusion
					/*
					Por completar: tomar en cuenta los inventarios en
					los que se coloca en cero lo no contado

					$mSQLs[]="REPLACE INTO costos (fecha,ubica,codigo,origen,cantidad,monto,saldo,salcant,promedio,anteri,venta,salventa)
						SELECT
							fecha,${dbnuevo} AS ubica,codigo,origen,SUM(cantidad), SUM(monto),SUM(saldo),SUM(salcant),AVG(promedio),SUM(anteri),SUM(venta),SUM(salventa)
						FROM costo
						WHERE ubica IN (${dbnuevo}, ${dbviejo})
						GROUP BY fecha,codigo,origen";
					$mSQLs[]="DELETE FROM costos WHERE ubica=${dbviejo}";
					$mSQLs[]="REPLACE INTO itsinv (codigo,alma,existen,anterior)
						SELECT codigo,${dbnuevo},SUM(existen),SUM(anterior)
						FROM itsinv
						WHHERE alma IN (${dbnuevo}, ${dbviejo})
						GROUP BY codigo";
					$mSQLs[]="DELETE FROM itsinv WHERE alma=${dbviejo}";
					*/
				}

				$valmacen = $this->datasis->traevalor('ALMACEN');
				if($valmacen==$viejo){
					$mSQLs[]="UPDATE valores SET valor=${dbnuevo} WHERE nombre='ALMACEN'";
				}

				$ban=0;
				foreach($mSQLs as $sql){
					$ban += $this->db->simple_query($sql);
				}

				if($ban==count($mSQLs)){
					logusu('caub',"Cambio de codigo ${viejo} -> ${nuevo}");
					$rt=array(
							'status' =>'A',
							'mensaje'=>'Almacen cambiado',
							'pk'     =>null
						);
				}else{
					$rt=array(
							'status' =>'B',
							'mensaje'=>'No se pudo cambiar el codigo',
							'pk'     =>null
						);
				}
				echo json_encode($rt);
			}else{
				echo $form->output;
			}
		}else{
			echo 'Registro inexistente';
		}
	}

	function chnoexistecaub($caub){
		$rt = $this->chubica($caub);
		if(!$rt){
			$this->validation->set_message('chnoexistecaub', 'El codigo ('.$caub.') es una palabra reservada');
			return false;
		}

		$caub   = strtoupper(trim($caub));
		$dbcaub = $this->db->escape($caub);
		$cana   = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM caub WHERE ubica=${dbcaub}");
		$cana   = intval($cana);

		if($cana>0){
			$this->validation->set_message('chnoexistecaub', 'Debe seleccionar un codigo nuevo que no exista');
			return false;
		}

		$almacen=strtoupper(trim($this->input->post('almacen')));
		if($almacen == $caub){
			$this->validation->set_message('chnoexistecaub', 'Debe colocar un codigo diferente');
			return false;
		}
		return true;
	}

	function chubica($val){
		$val=trim(strtoupper($val));
		$minter = ($val=='PROD')+($val=='AJUS')+($val=='INFI');
		if($minter==0){
			return true;
		}else{
			$this->validation->set_message('chubica', 'No puede crear un almacen con el codigo '.$val.' por ser un codigo reservado');
			return false;
		}
	}

	function tabla($id){
		$id = intval($id);
		$sal= '';
		if($id>0){
			$ubica   = $this->datasis->dameval("SELECT ubica FROM caub WHERE id=${id}");
			$dbcodigo= $this->db->escape($ubica);

			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itsinv WHERE alma=${dbcodigo} AND existen>0"));
			if($check > 0) $sal .= "Variedad SKU: <b>${check}</b>".br();
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scst WHERE depo=${dbcodigo}"));
			if($check > 0) $sal .= "Compras: <b>${check}</b>".br();
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM stra WHERE ${dbcodigo} IN (envia,recibe)"));
			if($check > 0) $sal .= "Transferencias: <b>${check}</b>".br();
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ssal WHERE almacen=${dbcodigo}"));
			if($check > 0) $sal .= "Ajustes: <b>${check}</b>".br();
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scon WHERE almacen=${dbcodigo}"));
			if($check > 0) $sal .= "Consignaciones: <b>${check}</b>".br();

			$sql="SELECT vendedor FROM vend WHERE almacen=${dbcodigo}";
			$query = $this->db->query($sql);
			if($query->num_rows() > 0){
				$sal .= 'Asignado a los vendedores:<ul>';
				foreach($query->result() as $row){
					$sal .= '<li>'.$row->vendedor.'</li>';
				}
				$sal .= '</ul>';
			}

			$sql="SELECT us_codigo FROM usuario WHERE almacen=${dbcodigo}";
			$query = $this->db->query($sql);
			if($query->num_rows() > 0){
				$sal .= 'Asignado a los usuarios:<ul>';
				foreach($query->result() as $row){
					$sal .= '<li>'.$row->us_codigo.'</li>';
				}
				$sal .= '</ul>';
			}

		}
		echo $sal;
	}

	function instalar(){
		$campos=$this->db->list_fields('caub');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE caub DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE caub ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id) ');
			$this->db->simple_query('ALTER TABLE caub ADD UNIQUE INDEX ubica (ubica)');
		}

		if(!in_array('url',$campos)) $this->db->simple_query('ALTER TABLE caub ADD COLUMN url VARCHAR(100)');
		if(!in_array('odbc',$campos)) $this->db->simple_query('ALTER TABLE caub ADD COLUMN odbc VARCHAR(100)');
		if(!in_array('tipo',$campos)) $this->db->simple_query('ALTER TABLE caub ADD COLUMN tipo CHAR(1)');

		$this->db->simple_query('UPDATE caub SET tipo="S" WHERE tipo="" OR tipo IS NULL ');
		$this->db->simple_query('UPDATE caub SET tipo="N" WHERE gasto="S" OR invfis = "S" ');

		if(!in_array('warehouse',$campos)) $this->db->simple_query('ALTER TABLE caub ADD COLUMN warehouse VARCHAR(100) NULL DEFAULT NULL COMMENT "Codigo de warehouse"');
		if(!in_array('ptransfer',$campos)) $this->db->simple_query('ALTER TABLE caub ADD COLUMN ptransfer DECIMAL(10,2) NULL DEFAULT 0 COMMENT "Porcentaje de transferencia"');
		if(!in_array('produccion',$campos)) $this->db->simple_query('ALTER TABLE caub ADD COLUMN produccion VARCHAR(1) NOT NULL DEFAULT "N"');

		$c=$this->datasis->dameval('SELECT COUNT(*) FROM caub WHERE ubica="AJUS"');
		if(!($c>0)) $this->db->simple_query('INSERT IGNORE INTO caub (ubica,ubides,gasto,invfis) VALUES ("AJUS","AJUSTES","S","N")');
		$this->db->simple_query('UPDATE caub SET ubides="AJUSTES", gasto="S",invfis="N" WHERE  ubica="AJUS" ');

		$c = $this->datasis->dameval("SELECT COUNT(*) FROM caub WHERE ubica='INFI'");
		$c = intval($c);
		if($c==0) $this->db->simple_query("INSERT IGNORE INTO caub (ubica,ubides,gasto,invfis) VALUES ('INFI','INVENTARIO FISICO','S','S')");
		$this->db->simple_query("UPDATE caub SET ubides='INVENTARIO FISICO', gasto='S',invfis='S' WHERE ubica='INFI'");

		// Busca si esta la opcion en tmenus
		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE modulo='CAUBOTR' AND proteo='tranporcen'";
		if ( $this->datasis->dameval($mSQL) == 0 )
			$this->db->query("INSERT INTO tmenus SET modulo='CAUBOTR', secu=1, titulo='Transferir %', mensaje='Transfiere segun el porcentaje fijado', proteo='tranporcen', ejecutar='tranporcen'");

	}
}
