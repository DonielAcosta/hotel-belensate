<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Prod extends Controller {
	var $mModulo = 'PROD';
	var $titp    = 'Proceso de Produccion';
	var $tits    = 'Proceso de Produccion';
	var $url     = 'inventario/prod/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PROD', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'39D','titulo'=>'Proceso de Produccion','mensaje'=>'Proceso de Produccion','panel'=>'PRODUCCION','ejecutar'=>'inventario/prod','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>600,'alto'=>800));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('185');
		//$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('160');
		$param['grids'][] = $grid1->deploy();
		
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array("id"=>"flote",   "img"=>"images/addcode.png",  "alt" => "Asignar Lote", "label"=>"Asignar Lote"));
		$grid->wbotonadd(array("id"=>"fclote",  "img"=>"images/editar.png",  "alt" => "Modificar Lote", "label"=>"Modificar Lote"));
		$grid->wbotonadd(array('id'=>'cstatus', 'img'=>'assets/default/images/cerrar.png', 'alt' => 'Cerrar Orden', 'label'=>'Cerrar Produccion'));

		$WestPanel = $grid->deploywestp();
		
		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);


		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('PROD', 'JQ');
		$param['otros']       = $this->datasis->otros('PROD', 'JQ');
		$param['centerpanel'] = $centerpanel;
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		//$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;
		
		$bodyscript .= $this->jqdatagrid->bsshow('prod', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'prod', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'prod', $ngrid, $this->url );
		// $bodyscript .= $this->jqdatagrid->bsedit('prod', $ngrid, $this->url ); //por defecto

		$bodyscript .= '
		function prodedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.status == "P"){
					mId = id;
					$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
					});
				}else{
					$.prompt("<h1>No puede modificar una orden Cerrada</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';


		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '535', '690' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		
		$bodyscript .= '
		$("#flote").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);

			if (id)	{
				if (ret.estacion!="06"){
					apprise("Para asignar lotes, el documento debe estar en la estacion 06");
				}else if(ret.lote!=""){
					apprise("Ya existe lote asignado");
				}else{
					$.prompt(
						"<h1 style=\'text-align: center\'>Asignar Lote</h1><br/><div style=\'text-align: center\'>Debe Introducir el Nro de Lote<br><br>Lote Nro:<input type=\'text\' value=\'\' id=\'mlote\' name=\'mlote\' value=\'\' maxlengh=\'12\' size=\'15\' autocomplete=\'off\'></div>",
						{
							buttons: { "Asignar":true, "Cancelar": false }, focus: 1,
							submit: function(e,v,m,f){
								if(v){
									$.ajax({
										type: "POST",
										dataType: "json",
										url: "'.base_url().$this->url.'agregarlote/"+id+"/"+ret.numero+"/"+f.mlote,
										success: function(data){
											if(data.msj=="A"){
												apprise("Lote asignado con exito");
												$("#newapi'.$grid0.'").trigger("reloadGrid");
											}else{
												apprise(data.msj);
											}
										}
									});
								}
							}
						}
					);
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';


		$bodyscript .= '
		$("#fclote").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);

			if (id)	{
				if (ret.estacion!="06"){
					apprise("Para asignar lotes, el documento debe estar en la estacion 06");
				}else if(ret.lote==""){
					apprise("No tiene lote asignado");
				}else{
					$.prompt(
						"<h1 style=\'text-align: center\'>Modificar Lote</h1><br/><div style=\'text-align: center\'>Debe Introducir el Nro de Lote<br><br>Lote Nro:<input type=\'text\' value=\'\' id=\'mlote\' name=\'mlote\' value=\'\' maxlengh=\'12\' size=\'15\' autocomplete=\'off\'></div>",
						{
							buttons: { "Asignar":true, "Cancelar": false }, focus: 1,
							submit: function(e,v,m,f){
								if(v){
									$.ajax({
										type: "POST",
										dataType: "json",
										url: "'.base_url().$this->url.'editlote/"+id+"/"+ret.numero+"/"+f.mlote+"/"+ret.lote,
										success: function(data){
											if(data.msj=="A"){
												apprise("Lote cambiado con exito");
												$("#newapi'.$grid0.'").trigger("reloadGrid");
											}else{
												apprise(data.msj);
											}
										}
									});
								}
							}
						}
					);
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
		
		$bodyscript .= '});';

		$bodyscript .= '
		$("#cstatus").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				if(ret.status!="C"){
					$.post("'.site_url($this->url.'cstatus').'/"+id, function(data){
						$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
						$("#cstatus").show();
					});
				}else{
					$.prompt("<h1>Orden ya cerrada</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione una orden</h1>");
			}
		});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Agregar lote
	//
	function editlote($id,$numero,$lote,$mlote){
		$data		= array();
		$data['msj']= 'A';
		$dbid		= $this->db->escape($id);
		$dbnumero	= $this->db->escape($numero);
		$dbmlote	= $this->db->escape($mlote);

		//Validacion
		$mSQL = "SELECT COUNT(*) FROM lotesinv WHERE lote=${dbmlote}";
		$exist= floatval($this->datasis->dameval($mSQL));
		if($exist==0){
			$data['msj']= 'Ocurrio un error interno, no coinciden los lotes, solicite soporte';
		}else{
			//Actualiza el campo lote en tabla prod
			$this->db->set('lote',"$lote");
			$this->db->where('id',$id);
			$this->db->update('prod');

			//Actualiza el campo lote en tabla lotesinv
			$this->db->set('lote',"$lote");
			$this->db->where('lote',"$mlote");
			$this->db->update('lotesinv');
		}

		echo json_encode($data);
	}

	//******************************************************************
	// Agregar lote
	//
	function agregarlote($id,$numero,$lote){
		$data		= array();
		$data['msj']= 'A';
		$dbid		= $this->db->escape($id);
		$dbnumero	= $this->db->escape($numero);
		//Validacion
		if(empty($lote)){
			$data['msj']= 'Debe introducir un numero de lote';
		}else{
			//Ubica el registro
			$mSQL = "SELECT codigo,cana FROM itprod WHERE numero = ${dbnumero} AND tipo = 'E'";
			$query= $this->db->query($mSQL);

			//Recorre registro
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$codigo = trim($row->codigo);
					$cana	= floatval($row->cana);
					$dbcodig= $this->db->escape($codigo);

					//Se asegura que articulo puede vender lote
					$this->db->set('lote','S');
					$this->db->where('codigo',"$codigo");
					$this->db->update('sinv');

					//Llena tabla lotes
					$item = array();
					$item['codigo'] = $codigo;
					$item['alma']	= trim($this->datasis->dameval('SELECT ubica FROM caub WHERE produccion="S"'));
					$item['lote']	= trim($lote);
					$item['vence']	= date('Y-m-d');
					$item['existen']= $cana;
					$item['precio']	= floatval($this->datasis->dameval("SELECT base1 FROM sinv WHERE codigo = ${dbcodig}"));
					$item['consig']	= 'S';
					$this->db->insert('lotesinv',$item);

					//Actualiza el campo lote en tabla prod
					$this->db->set('lote',"$lote");
					$this->db->where('id',$id);
					$this->db->update('prod');
				}
			}
		}

		echo json_encode($data);
	}	

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit($deployed = false){
		$i      = 1;
		$editar = 'false';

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
		
		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'left'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		$grid->addField('tp');
		$grid->label('TP');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		$grid->addField('alma');
		$grid->label('Almacen');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'align'         => "'left'",
			'frozen'        => 'true',
			'width'         => 80,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'align'         => "'left'",
			'frozen'        => 'true',
			'width'         => 220,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		
		$grid->addField('und');
		$grid->label('Unidad');
		$grid->params(array(
			'align'         => "'left'",
			'frozen'        => 'true',
			'width'         => 50,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		$grid->addField('cana');
		$grid->label('Cantidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));
		
		$grid->addField('kgs');
		$grid->label('Kgs');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('pp');
		$grid->label('PP %');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('costobs');
		$grid->label('Costo BS ');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('importebs');
		$grid->label('Importe BS ');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('costod');
		$grid->label('Costo $ ');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('imported');
		$grid->label('Importe $ ');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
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
		$grid->setHeight('160');
		//$grid->setTitle($this->titp);
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(1000);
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
	
	/*
	* Guarda la Informacion
	*/
	function setDatait(){
	}
	
	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdatait(){
		$id = $this->uri->segment(4);
		if ($id == false ){
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM prod');
		}
		if(empty($id)) return '';
		$dbid = intval($id);

		$numero   = $this->datasis->dameval("SELECT numero FROM prod WHERE id=${dbid}");

		$dbnumero = $this->db->escape($numero);

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itpros');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT * FROM itprode WHERE numero =${dbnumero} UNION SELECT * FROM itprods WHERE numero =${dbnumero} ORDER BY tipo DESC";
		$response = $grid->getDataSimple($mSQL);

		$rs = $grid->jsonresult( $response);
		echo $rs;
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

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.status !== undefined){
					if(aData.status=="P"){
						tips = "Pendiente";
					}else if(aData.status=="C"){
						tips = "Cerrado";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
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


		$grid->addField('estacion');
		$grid->label('Estacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'right'",
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
		$grid->addField('aprod');
		$grid->label('Produccion');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'right'",
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('producido');
		$grid->label('Producido');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'right'",
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('merma');
		$grid->label('Merma Kgs');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'right'",
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
		$grid->addField('costopr');
		$grid->label('Costo Primo');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'right'",
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
		$grid->addField('tpcf');
		$grid->label('Carga Fabril');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'right'",
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
		$grid->addField('observa');
		$grid->label('Observaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 200,
			'edittype'      => "'textarea'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ cols:27, rows:2, maxlength: 500 }',
			'formoptions'   => '{ label:"Observacion 1" }'
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'align'         => "'right'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('transac');
		$grid->label('Transacci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
			// 'formatter'     => 'ltransac'
		));

		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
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
					var ret = $(gridId1).getRowData(id);
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					
				}
			}
		');

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.status == "P"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#008B00" });
				}else if(aData.status =="C"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#000000", background:"#F0FFFF" });
				}

			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setAdd(    $this->datasis->sidapuede('PROD','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PROD','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PROD','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PROD','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		$grid->setOndblClickRow('');		#show/hide navigations buttons

		$grid->setBarOptions("addfunc: prodadd, editfunc: prodedit, delfunc: proddel, viewfunc: prodshow");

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
		$mWHERE = $grid->geneTopWhere('prod');

		$response   = $grid->getData('prod', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM prod WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('prod', $data);
					echo "Registro Agregado";

					logusu('PROD',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM prod WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM prod WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE prod SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("prod", $data);
				logusu('PROD',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('prod', $data);
				logusu('PROD',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM prod WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM prod WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM prod WHERE id=$id ");
				logusu('PROD',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	function cstatus($id){
		$id = intval($id);
		if($id>0){
			$drow  = $this->datasis->damerow('SELECT status,numero FROM prod WHERE id='.$id);
			if(!empty($drow)){
				if($drow['status']!='C'){
					$ban = $this->db->simple_query("UPDATE prod SET status='C' WHERE id=${id}");
					if($ban==false){ memowrite($mSQL,'prod'); }
					logusu('prod','O.produccion '.$drow['numero'].' CERRADA');
				}
			}
		}
	}


	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit','datadetails');
		
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';
		
		$do = new DataObject('prod');
		// $do->rel_one_to_many('itprods', 'itprod', array('id'=>'id_prod'));
		// $do->rel_one_to_many('itprode', 'itprod', array('id'=>'id_prod'));
		$do->rel_one_to_many('itprods', 'itprods', 'numero');
		$do->rel_one_to_many('itprode', 'itprode', 'numero');

		$edit = new DataDetails('Produccion', $do);
		$edit->set_rel_title('itprods','Salida <#o#>');
		$edit->set_rel_title('itprode','Entrada <#o#>');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;
		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		// $edit->pre_process('delete', '_pre_delete' );

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required';
		$edit->fecha->mode = 'autohide';
		$edit->fecha->style= 'font-size:7pt;';
		$edit->fecha->calendar = false;
		$edit->fecha->size = 8;
		
		$edit->estacion = new dropdownField('Estacion', 'estacion');
		$edit->estacion->rule ='required';
		$edit->estacion->style='width:150px;white-space:nowrap;font-size:7pt;';
		$edit->estacion->option('','Seleccionar');
		$edit->estacion->options('SELECT estacion, CONCAT(estacion,\'-\',nombre) descrip FROM esta ORDER BY id ASC');
		$edit->estacion->onchange = 'estacambia();';
		
		$edit->observa       = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->cols = 90;
		$edit->observa->rows = 2;
		
		//**************************************************************
		//Detalle de produccion
		//
		$edit->tipo = new inputField('Tipo <#o#>', 'tipo_<#i#>');
		$edit->tipo->css_class 	='';
		$edit->tipo->readonly  	=true;
		$edit->tipo->size      	= 2;
		$edit->tipo->db_name	='tipo';
		$edit->tipo->rel_id 	='itprods';
		$edit->tipo->readonly	= true;
		$edit->tipo->insertValue= 'S';

		$edit->tipo2 = new inputField('Tipo <#o#>', 'tipo2_<#i#>');
		$edit->tipo2->css_class ='';
		$edit->tipo2->readonly  =true;
		$edit->tipo2->size      = 2;
		$edit->tipo2->db_name	='tipo';
		$edit->tipo2->rel_id 	='itprode';
		$edit->tipo2->readonly	= true;
		$edit->tipo2->insertValue= 'E';
		
		$edit->tp = new dropdownField('Tp <#o#>', 'tp_<#i#>');
		$edit->tp->rule 		='required';
		$edit->tp->db_name		='tp';
		$edit->tp->rel_id 		='itprods';
		$edit->tp->style		='width:98%;white-space:nowrap;font-size:7pt;';
		$edit->tp->option('','Seleccionar');
		$esta=$edit->getval('estacion');
		if($esta!==false){
			$dbesta = $this->db->escape($esta);
			$edit->tp->options('SELECT codcomp, CONCAT(codcomp,\'-\',descrip) descrip FROM itesta WHERE codesta='."$esta".' ORDER BY id ASC');
		}

		$edit->tp->onchange 	='cambiatp(<#i#>);';

		$edit->tp2 = new dropdownField('Tp <#o#>', 'tp2_<#i#>');
		$edit->tp2->rule 		='required';
		$edit->tp2->db_name		='tp';
		$edit->tp2->rel_id 		='itprode';
		$edit->tp2->style='width:98%;white-space:nowrap;font-size:7pt;';
		$edit->tp2->option('','Seleccionar');
		$edit->tp2->option('SEMI','SEMIELABORADOS');
		$edit->tp2->option('TERM','TERMINADOS');
		$edit->tp2->option('EMBA','EMBALADOS');
		$edit->tp2->onchange 	='cambiatp2(<#i#>);';
		
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->size     = 8;
		$edit->codigo->db_name  = 'codigo';
		$edit->codigo->rel_id   = 'itprods';
		$edit->codigo->rule     = 'required';
		$edit->codigo->style    = 'width:90%;font-size:7pt;';
		$edit->codigo->onkeyup  ='autcomp(<#i#>);';
		
		$edit->codigo2 = new inputField('C&oacute;digo <#o#>', 'codigo2_<#i#>');
		$edit->codigo2->size     = 8;
		$edit->codigo2->db_name  = 'codigo';
		$edit->codigo2->rel_id   = 'itprode';
		$edit->codigo2->rule     = 'required';
		$edit->codigo2->style    = 'width:90%;font-size:7pt;';
		$edit->codigo2->onkeyup  ='autcomp2(<#i#>);';
		
		$edit->descrip = new inputField('Descrip <#o#>','descrip_<#i#>');
		$edit->descrip->rule		='required';
		$edit->descrip->db_name		='descrip';
		$edit->descrip->rel_id 		='itprods';
		$edit->descrip->size 		=35;
		$edit->descrip->maxlength 	=35;
		$edit->descrip->style 		= 'width:97%;font-size:7pt;';
		
		$edit->descrip2 = new inputField('Descrip <#o#>','descrip2_<#i#>');
		$edit->descrip2->rule		='required';
		$edit->descrip2->db_name	='descrip';
		$edit->descrip2->rel_id 	='itprode';
		$edit->descrip2->size 		=35;
		$edit->descrip2->maxlength	=35;
		$edit->descrip2->style 		= 'width:97%;font-size:7pt;';

		$edit->und = new inputField('UND <#o#>', 'und_<#i#>');
		$edit->und->css_class 	='inputnum';
		$edit->und->readonly  	=true;
		$edit->und->size      	= 3;
		$edit->und->db_name		='und';
		$edit->und->rel_id 		='itprods';
		$edit->und->readonly	= true;

		$edit->und2 = new inputField('UND <#o#>', 'und2_<#i#>');
		$edit->und2->css_class 	='inputnum';
		$edit->und2->readonly  	=true;
		$edit->und2->size      	= 3;
		$edit->und2->db_name	='und';
		$edit->und2->rel_id 	='itprode';
		$edit->und2->readonly	= true;
		
		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->rule     	= 'required|positive|callback_chcananeg[<#i#>]';
		$edit->cana->db_name	= 'cana';
		$edit->cana->rel_id		='itprods';
		$edit->cana->css_class	= 'inputnum';
		$edit->cana->maxlength	= 13;
		$edit->cana->autocomplete=false;
		$edit->cana->style		= 'width:40px;font-size:7pt;';
		$edit->cana->onkeyup	='canaescribe(<#i#>);';
		
		$edit->cana2 = new inputField('Cantidad <#o#>', 'cana2_<#i#>');
		$edit->cana2->rule		  = 'required|positive|callback_chcananeg[<#i#>]';
		$edit->cana2->db_name	  = 'cana';
		$edit->cana2->rel_id 	  ='itprode';
		$edit->cana2->css_class   = 'inputnum';
		$edit->cana2->maxlength   = 13;
		$edit->cana2->autocomplete=false;
		$edit->cana2->style       = 'width:40px;font-size:7pt;';
		$edit->cana2->onkeyup     ='canaescribe2(<#i#>);';
		
		$edit->kgs = new inputField('Kgs <#o#>', 'kgs_<#i#>');
		$edit->kgs->rule		= 'positive|callback_chcananeg[<#i#>]';
		$edit->kgs->db_name		='kgs';
		$edit->kgs->rel_id		='itprods';
		$edit->kgs->css_class	= 'inputnum';
		$edit->kgs->maxlength	= 10;
		$edit->kgs->autocomplete=false;
		$edit->kgs->style		= 'width:30px;font-size:7pt;';
		$edit->kgs->insertValue = 0;
		
		$edit->kgs2 = new inputField('Kgs <#o#>', 'kgs2_<#i#>');
		$edit->kgs2->rule		 = 'positive|callback_chcananeg[<#i#>]';
		$edit->kgs2->db_name	 ='kgs';
		$edit->kgs2->rel_id 	 ='itprode';
		$edit->kgs2->css_class	 = 'inputnum';
		$edit->kgs2->maxlength	 = 10;
		$edit->kgs2->autocomplete=false;
		$edit->kgs2->style		 = 'width:30px;font-size:7pt;';
		$edit->kgs2->insertValue     = 0;
		
		/**
		 * campos para calculos
		 */
		$edit->costobs = new inputField('Costo bs <#o#>', 'costobs_<#i#>');
		$edit->costobs->css_class 	='inputnum';
		$edit->costobs->readonly  	=true;
		$edit->costobs->size      	= 10;
		$edit->costobs->db_name	    ='costobs';
		$edit->costobs->rel_id 	    ='itprods';
		$edit->costobs->readonly	= true;
		$edit->costobs->insertValue     = 0;

		$edit->costod = new inputField('Costo Dolar <#o#>', 'costod_<#i#>');
		$edit->costod->css_class 	='inputnum';
		$edit->costod->readonly  	=true;
		$edit->costod->size      	= 10;
		$edit->costod->db_name	    ='costod';
		$edit->costod->rel_id 	    ='itprods';
		$edit->costod->readonly	    = true;
		$edit->costod->insertValue  = 0;

		$edit->importebs = new inputField('importe bs <#o#>', 'importebs_<#i#>');
		$edit->importebs->css_class 	='inputnum';
		$edit->importebs->readonly  	=true;
		$edit->importebs->size      	= 10;
		$edit->importebs->db_name	    ='importebs';
		$edit->importebs->rel_id 	    ='itprods';
		$edit->importebs->readonly	    = true;
		$edit->importebs->insertValue   = 0;

		$edit->imported = new inputField('importe bs <#o#>', 'imported_<#i#>');
		$edit->imported->css_class 	='inputnum';
		$edit->imported->readonly  	=true;
		$edit->imported->size      	= 10;
		$edit->imported->db_name	='imported';
		$edit->imported->rel_id 	='itprods';
		$edit->imported->readonly	= true;
		$edit->imported->insertValue= 0;


		$edit->costobs2 = new inputField('Costo bs <#o#>', 'costobs2_<#i#>');
		$edit->costobs2->css_class 	='inputnum';
		$edit->costobs2->readonly  	=true;
		$edit->costobs2->size      	= 10;
		$edit->costobs2->db_name	='costobs';
		$edit->costobs2->rel_id 	='itprode';
		$edit->costobs2->readonly	= true;
		$edit->costobs2->insertValue= 0;

		$edit->costod2 = new inputField('Costo Dolar <#o#>', 'costod2_<#i#>');
		$edit->costod2->css_class 	='inputnum';
		$edit->costod2->readonly  	=true;
		$edit->costod2->size      	= 10;
		$edit->costod2->db_name	    ='costod';
		$edit->costod2->rel_id 	    ='itprode';
		$edit->costod2->readonly	= true;
		$edit->costod2->insertValue = 0;

		$edit->importebs2 = new inputField('importe bs <#o#>', 'importebs2_<#i#>');
		$edit->importebs2->css_class 	='inputnum';
		$edit->importebs2->readonly  	=true;
		$edit->importebs2->size      	= 10;
		$edit->importebs2->db_name	    ='importebs';
		$edit->importebs2->rel_id 	    ='itprode';
		$edit->importebs2->readonly	    = true;
		$edit->importebs2->insertValue  = 0;

		$edit->imported2 = new inputField('importe bs <#o#>', 'imported2_<#i#>');
		$edit->imported2->css_class 	='inputnum';
		$edit->imported2->readonly  	=true;
		$edit->imported2->size      	= 10;
		$edit->imported2->db_name	    ='imported';
		$edit->imported2->rel_id 	    ='itprode';
		$edit->imported2->readonly	    = true;
		$edit->imported2->insertValue   = 0;

		$edit->pp = new inputField('pp <#o#>', 'pp_<#i#>');
		$edit->pp->css_class 	='inputnum';
		$edit->pp->readonly  	=true;
		$edit->pp->size      	= 10;
		$edit->pp->db_name	    ='pp';
		$edit->pp->rel_id 	    ='itprode';
		$edit->pp->readonly	    = true;
		$edit->pp->insertValue  = 0;

		//total produccion
		$edit->totalap = new hiddenField('Total ', 'totalap');
		$edit->totalap->css_class   ='inputnum';
		$edit->totalap->readonly    =true;
		$edit->totalap->size        = 20;
		$edit->totalap->insertValue = '0';
		$edit->totalap->style 	    = 'text-align:left;';

		//total producido
		$edit->totalac = new hiddenField('Total Producido', 'totalac');
		$edit->totalac->css_class   ='inputnum';
		$edit->totalac->readonly    =true;
		$edit->totalac->size        = 20;
		$edit->totalac->insertValue = '0';
		$edit->totalac->style 	    = 'text-align:left;';

		//total merma
		$edit->totalm = new hiddenField('Total Merma', 'totalm');
		$edit->totalm->css_class   ='inputnum';
		$edit->totalm->readonly    =true;
		$edit->totalm->size        = 20;
		$edit->totalm->insertValue = '0';
		$edit->totalm->style 	   = 'text-align:left;';

		// Fin campos para el detalle

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		
		//$edit->buttons('add_rel');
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
			$data['content']  =  $this->load->view('view_prod', $conten, false);
		}
	}

	function _pre_insert($do){
		$numero	= $this->datasis->fprox_numero('nprod');
		$numero	= str_pad($numero, 8, '0', STR_PAD_LEFT);
		$do->set('numero', $numero);
		$transac = $this->datasis->fprox_numero('ntransa');

		$scanas	= 0;
		$cana 	= $do->count_rel('itprods');
		for($i=0;$i<$cana;$i++){
			$itcana = floatval($do->get_rel('itprods','kgs',$i));
			$scanas	= floatval($itcana+$scanas);
		}

		$scanae	= 0;
		$cana	= $do->count_rel('itprode');
		for($i=0;$i<$cana;$i++){
			$itcana = floatval($do->get_rel('itprode','kgs',$i));
			$scanae	= floatval($itcana+$scanae);
		}

		if($scanas==0){
			$do->error_message_ar['pre_ins']='No existen cantidades de salida expresadas en Kilogramos';
			return false;
		}

		if($scanae>$scanas){
			$do->error_message_ar['pre_ins']='La cantidad en Kilogramos de salida no puede ser mayor a la cantidad de entrada';
			return false;
		}

		$mSQL = "SELECT COUNT(*) FROM caub WHERE produccion='S'";
		$prod = floatval($this->datasis->dameval($mSQL));
		if($prod==0){
			$do->error_message_ar['pre_ins']='No existe ning&uacute;n almac&eacute;n definido para producci&oacute;';
			return false;
		}
		$importe    = 0; $importe1 = 0; $importe2 = 0; $importe3 =0; $importe4 = 0; $importe5 = 0; $importe6 = 0; $importe7 = 0;
		$totaing    =0;$totaing1=0; $totaing2 =0;$totaing3 =0;$totaing4 =0;$totaing5=0;$totaing6=0; $totaing7=0;
		$estacion   = trim($do->get('estacion')); //ubicacion de la estacion
		$canaini 	= $do->count_rel('itprods');
		for($i=0;$i<$canaini;$i++){
			$tp       = trim($do->get_rel('itprods','tp',$i));
			$codigo   = trim($do->get_rel('itprods','codigo',$i));
			$do->set_rel('itprods','transac' ,$transac,$i);
			$do->set_rel('itprods','numero' ,$numero,$i);

			if($estacion=='01'){//ZARANDA
				if($tp =="MP"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
					$totaing1  = floatval($do->get_rel('itprods','cana'));
				}else if ($tp =="MAQ"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}else if ($tp =="MO"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}
				$totaing =$totaing1;
			}else if($estacion=='02'){ //SELECCION
				if($tp == "PP"){
					if ($codigo == "PASILLAZ"){
						$importe1 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZB1"){ 
						$importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
					}else if($codigo == "CAFEVEZA3"){
						$importe3 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZA2"){
						$importe4 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZA1"){
						$importe5 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if ($tp =="MO"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}
			}else if($estacion=='03'){//TOSTADO
				if($tp =="PP"){
					if ($codigo == "PASILLAS"){
						$importe1 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVESB1"){ 
						$importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
					}else if($codigo == "CAFEVESA3"){
						$importe3 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVESA2"){
						$importe4 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVESA1"){
						$importe5 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if ($tp =="MAQ"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}else if ($tp =="MO"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}
			}else if($estacion=='04'){//ZARANDA2
				if($tp =="MP"){
					if ($codigo == "PASILLAT") {
						$importe1 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVETB1"){ 
						$importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
					}else if($codigo == "CAFEVETA3"){
						$importe3 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVETA2"){
						$importe4 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVETA1"){
						$importe5 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if ($tp =="MAQ"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}else if ($tp =="MO"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}
			}else if($estacion=='05'){ //SELECCION
				if($tp == "PP"){
					if ($codigo == "PASILLAZ2") {
						$importe1 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZ2B1"){ 
						$importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
					}else if($codigo == "CAFEVEZ2A3"){
						$importe3 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZ2A2"){
						$importe4 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZ2A1"){
						$importe5 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if ($tp =="MO"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}
			}else if($estacion=='06'){//MOLIDO
				if($tp =="PP"){
					if ($codigo == "PASILLAZ2S") {
						$importe1 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZ2SB1"){ 
						$importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
					}else if($codigo == "CAFEVEZ2SA3"){
						$importe3 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZ2SA2"){
						$importe4 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZS2A1"){
						$importe5 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if ($tp =="MAQ"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}else if ($tp =="MO"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}
			}else if($estacion=='07'){//EMPAQUETADO
				if($tp =="PP"){
					if ($codigo == "PASILLAZ2S") {
						$importe1 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZ2SB1"){ 
						$importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
					}else if($codigo == "CAFEVEZ2SA3"){
						$importe3 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZ2SA2"){
						$importe4 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CAFEVEZS2A1"){
						$importe5 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "MOLIDOTIPO2"){
						$importe6 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing6 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "MOLIDOTIPO1"){
						$importe7 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing7 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5 + $importe6 + $importe7;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5 + $totaing6 + $totaing7;
				}else if ($tp =="MAQ"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}else if ($tp =="MO"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}else if ($tp =="EMP"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}
			}else if($estacion=='08'){//EMBALAJE
				if($tp =="PT"){
					if ($codigo == "CG1K") {
						$importe1 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CM1K"){ 
						$importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
					}else if($codigo == "CM250"){
						$importe3 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CM250DEGU"){
						$importe4 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}else if($codigo == "CM500"){
						$importe5 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 
					}
					// $importe = $importe1 + $importe2 + $importe3 + $importe4 +$importe5;
					// $totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5; 
				}else if ($tp =="MAQ"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}else if ($tp =="MO"){
					$importe += floatval($do->get_rel('itprods','importebs',$i));
				}
			}
		}
		$cargaF  = ($this->datasis->dameval("SELECT valor FROM valores WHERE nombre ='CARGAF'")/100);
		$totalcf = round($cargaF * $importe, 2);
		$sumato  =$totalcf+$importe;
		$do->set('costopr', $importe); //costo primo
		$do->set('tpcf', $totalcf); //total producion cf

		$base =0;
		$cana1 	= $do->count_rel('itprode');
	
		for($i=0;$i<$cana1;$i++){
			$codigo   = trim($do->get_rel('itprode','codigo',$i));
			$do->set_rel('itprode','transac' ,$transac,$i);
			$do->set_rel('itprode','numero' ,$numero,$i);

			if($estacion=='01'){ //ZARANDA
				if($codigo =="PASILLAZ"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if($codigo =="CAFEVEZA1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if($codigo =="CAFEVEZA2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if($codigo =="CAFEVEZA3"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if($codigo =="CAFEVEZB1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}
			}else if($estacion =='02'){//SELECCION
				if($codigo =="PASILLAS"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVESB1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVESA3"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVESA2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVESA1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}
			}else if($estacion =='03'){//TOSTADO
				if($codigo =="PASILLAT"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVETB1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVETA3"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVETA2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVETA1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}
			}else if($estacion =='04'){//ZARANDA 2
				if($codigo =="PASILLAZ2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVEZ2B1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVEZ2A3"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVEZ2A2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVEZ2A1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}
			}else if($estacion =='05'){//SELECCION2
				if($codigo =="PASILLAZ2S"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVEZ2SB1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVEZ2SA3"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVEZ2SA2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CAFEVEZS2A1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}
			}else if($estacion =='06'){//MOLIDO
				if($codigo =="MOLIDOTIPO1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="MOLIDOTIPO2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}
			}else if($estacion =='07'){//EMPAQUE
				if($codigo =="CG1K"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CM1K"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CM250"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CM250DEGU"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="CM500"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}
			}else if($estacion =='08'){//EMBALAJE
				if($codigo =="BULT500G"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="BULT5K"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="BULT250G"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}else if ($codigo =="BULT1KG"){
					$base += floatval($do->get_rel('itprode','cana',$i));
				}
			}
		}
		$tasadolar = $this->datasis->tasadolar();
		$cana	= $do->count_rel('itprode');
		$totalcantidad =0;
		for($i=0;$i<$cana;$i++){
			$cantidad = floatval($do->get_rel('itprode','cana',$i));
			$codigo   = trim($do->get_rel('itprode','codigo',$i));
			$do->set_rel('itprode','numero' ,$numero,$i);

			if($estacion=='01'){//ZARANDA
				switch ($codigo){
					case "PASILLAZ":
					case "CAFEVEZA1":
					case "CAFEVEZA2":
					case "CAFEVEZA3":
					case "CAFEVEZB1":
	
						$totalcantidad +=$cantidad;
						$valor = $cantidad / $base; //participacion es %
						$importetotabs = round( $valor*$sumato, 2);//importe bs
						$costobs = $importetotabs/$cantidad; //costo bs
	
						$costod = round($costobs / $tasadolar, 2);
						$importetotald = round($importetotabs / $tasadolar, 2);
	
						$do->set_rel('itprode', 'pp', $valor, $i);
						$do->set_rel('itprode', 'costobs', $costobs, $i);
						$do->set_rel('itprode', 'importebs', $importetotabs, $i);
						$do->set_rel('itprode', 'costod', $costod, $i);
						$do->set_rel('itprode', 'imported', $importetotald, $i);
						break;
			
				}
			}else if($estacion=='02'){ //SELECCION 
				switch ($codigo) {
					case "PASILLAS":
					case "CAFEVESB1":
					case "CAFEVESA3":
					case "CAFEVESA2":
					case "CAFEVESA1":
					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='03'){ //TOSTADO 
				switch ($codigo) {
					case "PASILLAT":
					case "CAFEVETB1":
					case "CAFEVETA3":
					case "CAFEVETA2":
					case "CAFEVETA1":
					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='04'){ //ZARANDA 2 
				switch ($codigo) {
					case "PASILLAZ2":
					case "CAFEVEZ2B1":
					case "CAFEVEZ2A3":
					case "CAFEVEZ2A2":
					case "CAFEVEZ2A1":
					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='05'){ //SELECCION
				switch ($codigo) {
					case "PASILLAZ2S":
					case "CAFEVEZ2SB1":
					case "CAFEVEZ2SA3":
					case "CAFEVEZ2SA2":
					case "CAFEVEZS2A1":
					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='06'){ //MOLIDO 
				switch ($codigo) {
					case "MOLIDOTIPO1":
					case "MOLIDOTIPO2":
					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='07'){ //EMPAQUETADOS 
				switch ($codigo) {
					case "CG1K":
					case "CM1K":
					case "CM250":
					case "CM250DEGU":
					case "CM500":

					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='08'){ //EMBALAJE
				switch ($codigo) {
					case "BULT500G":
					case "BULT5K":
					case "BULT250G":
					case "BULT1KG":
					// $totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
				}
			}
		}
		//para verificar que sea numerico estaba dando error com esto lo resuelvo
		$merma = floatval($totaing)-floatval($totalcantidad);
		$do->set('transac',$transac);
		$do->set('aprod', $totaing); //cantidad ingresas a produccion
		$do->set('producido', $totalcantidad);//cantidad procesada en produccion
		$do->set('merma', $merma);
		
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){

		/*

		$numero = $do->get('numero');
		// var_dump($numero);die();
		$transac = $this->datasis->dameval("SELECT transac FROM prod WHERE numero=$numero");
		
		// Obtener valores necesarios
		$costobs   = $this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='CAFEVE'");
		$costod    = $this->datasis->dameval("SELECT pondd FROM sinv WHERE codigo='CAFEVE'");
		$tasadolar = $this->datasis->tasadolar();
		$manoo     = $this->datasis->dameval("SELECT valor FROM valores WHERE nombre ='MANOOB'");
		//costo bs zaranda 1
		$costobs01   = $this->datasis->dameval("SELECT a.costobs FROM itprod a JOIN prod b ON b.numero=a.numero WHERE  a.tipo='E' AND b.estacion ='01' GROUP  BY a.numero ORDER BY a.estampa DESC LIMIT 1");
		$costobs02   = $this->datasis->dameval("SELECT a.costobs FROM itprod a JOIN prod b ON b.numero=a.numero WHERE  a.tipo='E' AND b.estacion ='02' GROUP  BY a.numero ORDER BY a.estampa DESC LIMIT 1");
		$costobs03   = $this->datasis->dameval("SELECT a.costobs FROM itprod a JOIN prod b ON b.numero=a.numero WHERE  a.tipo='E' AND b.estacion ='03' GROUP  BY a.numero ORDER BY a.estampa DESC LIMIT 1");
		$costobs04   = $this->datasis->dameval("SELECT a.costobs FROM itprod a JOIN prod b ON b.numero=a.numero WHERE  a.tipo='E' AND b.estacion ='04' GROUP  BY a.numero ORDER BY a.estampa DESC LIMIT 1");
		$costobs05   = $this->datasis->dameval("SELECT a.costobs FROM itprod a JOIN prod b ON b.numero=a.numero WHERE  a.tipo='E' AND b.estacion ='05' GROUP  BY a.numero ORDER BY a.estampa DESC LIMIT 1");
		$costobs06   = $this->datasis->dameval("SELECT a.costobs FROM itprod a JOIN prod b ON b.numero=a.numero WHERE  a.tipo='E' AND b.estacion ='06' GROUP  BY a.numero ORDER BY a.estampa DESC LIMIT 1");
		$costobs07   = $this->datasis->dameval("SELECT a.costobs FROM itprod a JOIN prod b ON b.numero=a.numero WHERE  a.tipo='E' AND b.estacion ='07' GROUP  BY a.numero ORDER BY a.estampa DESC LIMIT 1");

		// EMPAQUES
		$emp1kgbs   = $this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='EMP1KG'");
		$emp1kgd    = $this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='EMP1KG'");
		$emp500gbs  = $this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='EMP500G'");
		$emp500gd   = $this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='EMP500G'");
		$emp250gbs  = $this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='EMP250G'");
		$emp250gd   = $this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='EMP250G'");
		$emp250negbs= $this->datasis->dameval("SELECT pond FROM sinv WHERE codigo='EMP250NE'");
		$emp250negd = $this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='EMP250NE'");

		//BULTOS
		$bult1kgbs  = $this->datasis->dameval("SELECT preciod1 FROM sinv WHERE codigo='BULT1KG'");
		$bult1kgd   = $this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='BULT1KG'");
		$bult250kgbs= $this->datasis->dameval("SELECT preciod1 FROM sinv WHERE codigo='BULT250G'");
		$bult250kgd = $this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='BULT250G'");
		$bult500bs  = $this->datasis->dameval("SELECT preciod1 FROM sinv WHERE codigo='BULT500G'");
		$bult500d   = $this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='BULT500G'");
		$bult5kbs   = $this->datasis->dameval("SELECT preciod1 FROM sinv WHERE codigo='BULT5K'");
		$bult5kd    = $this->datasis->dameval("SELECT tasad FROM sinv WHERE codigo='BULT5K'");

		$importetotabs = 0;$importetotabsmo = 0; $costonew =0;

		$importe    = 0; $importe1 = 0; $importe2 = 0; $importe3 =0; $importe4 = 0; $importe5 = 0; $importe6 = 0; $importe7 = 0;
		$totaing    =0;$totaing1=0; $totaing2 =0;$totaing3 =0;$totaing4 =0;$totaing5=0;$totaing6=0; $totaing7=0;
		$codigo     = $do->get('codigo');
		$estacion   = trim($do->get('estacion')); //ubicacion de la estacion
		$canaini 	= $do->count_rel('itprods');
		$almacen= $this->datasis->dameval("SELECT ubica FROM caub WHERE produccion='S'");
		for($i=0;$i<$canaini;$i++){
			$tp       = trim($do->get_rel('itprods','tp',$i));
			$codigo   = trim($do->get_rel('itprods','codigo',$i));
			$do->set_rel('itprods','transac' ,$transac,$i);
			$do->set_rel('itprods','numero' ,$numero,$i);
			$do->set_rel('itprods','tipo' ,'S',$i);

			if($estacion=='01'){//ZARANDA
				if($tp =="MP"){
					// modificado
					$totaing1  = floatval($do->get_rel('itprods','cana'));
					//actual
					$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo' AND numero='$numero'");

					if($totaing1 > $pp){

						$dif = ($totaing1 - $pp); //aumenta en el inv la diferencia por ser mayor
						$this->datasis->sinvcarga($codigo, $almacen, $dif);

						$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
						$do->set_rel('itprods','costod' ,round($costod,2),$i);
						$importetotabs = round($totaing1*$costobs,2);
						$importe += $importetotabs;
						$do->set_rel('itprods','importebs' ,$importetotabs,$i);
						$importetotald = round($importetotabs / $tasadolar,2);
						$do->set_rel('itprods','imported' ,$importetotald,$i);
						
					}else{
						$dif = ($pp - $totaing1); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);

						$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
						$do->set_rel('itprods','costod' ,round($costod,2),$i);
						$importetotabs = round($totaing1*$costobs,2);
						$importe += $importetotabs;
						$do->set_rel('itprods','importebs' ,$importetotabs,$i);
						$importetotald = round($importetotabs / $tasadolar,2);
						$do->set_rel('itprods','imported' ,$importetotald,$i);
					}

				}else if ($tp =="MO"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));
		
					$do->set_rel('itprods','costobs' ,round($manoo,2),$i);
					$importetotabsmo = round($cana * $manoo,2);
					$do->set_rel('itprods','importebs' ,$importetotabsmo,$i);
					$costod = round($manoo/$tasadolar,2);
					$do->set_rel('itprods','costod' ,round($costod,2),$i);
					$importetotaldmo = $importetotabsmo / $tasadolar;
					$do->set_rel('itprods','imported' ,$importetotaldmo,$i);
					$importe += $importetotabsmo;
					
				}else if ($tp =="MAQ"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));
					
					$importe += floatval($do->get_rel('itprods','importebs',$i));

					if ($cana > 0 && $importetotabsmo === 0) {
						echo ("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						$importetotabsmo =  round($cana * $manoo,2);
					}
				}
				$totaing =$totaing1;
			}else if($estacion=='02'){ //SELECCION
				if($tp == "PP"){
					if ($codigo == "PASILLAZ"){
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing1 > $pp){
							$dif = ($totaing1 - $pp);
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs01,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $totaing1); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs01,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVEZB1"){ 
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing2 > $pp){
							$dif =  ($totaing2 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs01,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
			
						}else{
							$dif = ($pp - $totaing2); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs01,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVEZA3"){
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing3 > $pp){
							$dif =  ($totaing3 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs01,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
					
						}else{
							$dif = ($pp - $totaing3); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs01,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVEZA2"){
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing4 > $pp){
							$dif =  ($totaing4 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs01,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						
						}else{
							$dif = ($pp - $totaing4); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs01,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVEZA1"){
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing5 > $pp){
							echo 'entro aca CAFEVEZA1';
							$dif =  ($totaing5 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs01,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
					
						}else{
							$dif = ($pp - $totaing5); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs01,2),$i);
							$costod = round($costobs01/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs01,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if ($tp =="MO"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));

					$do->set_rel('itprods','costobs' ,round($manoo,2),$i);
					$importetotabsmo = round($cana * $manoo,2);
					$do->set_rel('itprods','importebs' ,$importetotabsmo,$i);
					$costod = round($manoo/$tasadolar,2);
					$do->set_rel('itprods','costod' ,round($costod,2),$i);
					$importetotaldmo = $importetotabsmo / $tasadolar;
					$do->set_rel('itprods','imported' ,$importetotaldmo,$i);
					$importe += $importetotabsmo;
				}
			}else if($estacion=='03'){//TOSTADO
				if($tp =="PP"){
					if ($codigo == "PASILLAS"){
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing1 > $pp){
							$dif =  ($totaing1 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs02,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing1); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs02,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVESB1"){ 
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing2 > $pp){
							$dif =  ($totaing2 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs02,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $totaing2); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs02,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVESA3"){
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing3 > $pp){
							$dif =  ($totaing3 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs02,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing3); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs02,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVESA2"){
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing4 > $pp){
							$dif =  ($totaing4 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs02,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $totaing4); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs02,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVESA1"){
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing5 > $pp){
							$dif =  ($totaing5 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs02,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing5); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs02,2),$i);
							$costod = round($costobs02/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs02,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if($tp =="MAQ"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));

					$importe += floatval($do->get_rel('itprods','importebs',$i));

					if ($cana > 0 && $importetotabsmo === 0) {
						echo ("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						$importetotabsmo =  round($cana * $manoo,2);
					}
				}else if($tp =="MO"){
					// $importe += floatval($do->get_rel('itprods','importebs',$i));
					$do->set_rel('itprods','costobs' ,round($manoo,2),$i);
					$cana  = floatval($do->get_rel('itprods','cana', $i));
					$importetotabsmo = round($cana * $manoo,2);
					$do->set_rel('itprods','importebs' ,$importetotabsmo,$i);
					$costod = round($manoo/$tasadolar,2);
					$do->set_rel('itprods','costod' ,round($costod,2),$i);
					$importetotaldmo = $importetotabsmo / $tasadolar;
					$do->set_rel('itprods','imported' ,$importetotaldmo,$i);
					$importe += $importetotabsmo;
				}
			}else if($estacion=='04'){//ZARANDA2
				if($tp =="MP"){
					if ($codigo == "PASILLAT") {
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing1 > $pp){
							$dif =  ($totaing1 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs03,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing1); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs03,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	

					}else if($codigo == "CAFEVETB1"){ 
						// $importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing2 > $pp){
							$dif =  ($totaing2 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs03,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing2); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs03,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	

					}else if($codigo == "CAFEVETA3"){
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing3 > $pp){
							$dif =  ($totaing3 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs03,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing3); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs03,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVETA2"){
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing4 > $pp){
							$dif =  ($totaing4 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs03,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing4); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs03,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	

					}else if($codigo == "CAFEVETA1"){
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing5 > $pp){
							$dif =  ($totaing5 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs03,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing5); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs03,2),$i);
							$costod = round($costobs03/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs03,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if ($tp =="MAQ"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));
					
					$importe += floatval($do->get_rel('itprods','importebs',$i));

					if ($cana > 0 && $importetotabsmo === 0) {
						echo ("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						$importetotabsmo =  round($cana * $manoo,2);
					}
				}else if ($tp =="MO"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));
					$do->set_rel('itprods','costobs' ,round($manoo,2),$i);
					$importetotabsmo = round($cana * $manoo,2);
					$do->set_rel('itprods','importebs' ,$importetotabsmo,$i);
					$costod = round($manoo/$tasadolar,2);
					$do->set_rel('itprods','costod' ,round($costod,2),$i);
					$importetotaldmo = $importetotabsmo / $tasadolar;
					$do->set_rel('itprods','imported' ,$importetotaldmo,$i);
					$importe += $importetotabsmo;
				}
			}else if($estacion=='05'){ //SELECCION2
				if($tp == "PP"){
					if ($codigo == "PASILLAT"){
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing1 > $pp){
							$dif = ($totaing1 - $pp);
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs04,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $totaing1); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs04,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVETB1"){ 
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing2 > $pp){
							$dif =  ($totaing2 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs04,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
			
						}else{
							$dif = ($pp - $totaing2); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs04,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVETA3"){
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing3 > $pp){
							$dif =  ($totaing3 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs04,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
					
						}else{
							$dif = ($pp - $totaing3); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs04,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVETA2"){
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing4 > $pp){
							$dif =  ($totaing4 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs04,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						
						}else{
							$dif = ($pp - $totaing4); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs04,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVETA1"){
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing5 > $pp){
							echo 'entro aca CAFEVEZA1';
							$dif =  ($totaing5 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs04,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
					
						}else{
							$dif = ($pp - $totaing5); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs04,2),$i);
							$costod = round($costobs04/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs04,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if ($tp =="MO"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));

					$do->set_rel('itprods','costobs' ,round($manoo,2),$i);
					$importetotabsmo = round($cana * $manoo,2);
					$do->set_rel('itprods','importebs' ,$importetotabsmo,$i);
					$costod = round($manoo/$tasadolar,2);
					$do->set_rel('itprods','costod' ,round($costod,2),$i);
					$importetotaldmo = $importetotabsmo / $tasadolar;
					$do->set_rel('itprods','imported' ,$importetotaldmo,$i);
					$importe += $importetotabsmo;
				}
			}else if($estacion=='06'){//MOLIDO
				if($tp =="PP"){
					if ($codigo == "PASILLAZ2S") {
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing1 > $pp){
							$dif =  ($totaing1 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs05,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing1); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs05,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	
					}else if($codigo == "CAFEVEZ2SB1"){ 
						// $importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");
						if($totaing2 > $pp){
							$dif =  ($totaing2 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs05,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing2); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs05,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}	

					}else if($codigo == "CAFEVEZ2SA3"){
						// $importe3 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing3 > $pp){
							$dif =  ($totaing3 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs05,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
	
				
						}else{
							$dif = ($pp - $totaing3); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs05,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "CAFEVEZ2SA2"){
						// $importe4 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing4 > $pp){
							$dif =  ($totaing4 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs05,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing4); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs05,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "CAFEVEZS2A1"){
						// $importe5 = floatval($do->get_rel('itprods', 'importebs', $i));
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing5 > $pp){
							$dif =  ($totaing5 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs05,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing5); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs05,2),$i);
							$costod = round($costobs05/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs05,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5;
				}else if ($tp =="MAQ"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));
					$importe += floatval($do->get_rel('itprods','importebs',$i));

					if ($cana > 0 && $importetotabsmo === 0) {
						echo ("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						$importetotabsmo =  round($cana * $manoo,2);
					}
				}else if ($tp =="MO"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));
					$do->set_rel('itprods','costobs' ,round($manoo,2),$i);
				
					$importetotabsmo = round($cana * $manoo,2);
					$do->set_rel('itprods','importebs' ,$importetotabsmo,$i);
					$costod = round($manoo/$tasadolar,2);
					$do->set_rel('itprods','costod' ,round($costod,2),$i);
					$importetotaldmo = $importetotabsmo / $tasadolar;
					$do->set_rel('itprods','imported' ,$importetotaldmo,$i);
					$importe += $importetotabsmo;
				}
			}else if($estacion=='07'){//EMPAQUETADO
				$costonew = ($codigo==='MOLIDOTIPO2' || $codigo==='MOLIDOTIPO1') ? $costobs06 :$costobs05;
				if($tp =="PP"){
					if ($codigo == "PASILLAZ2S") {
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing1 > $pp){
							$dif =  ($totaing1 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costonew,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
	
						}else{
							$dif = ($pp - $totaing1); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costonew,2);
							$importe1 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "CAFEVEZ2SB1"){ 
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing2 > $pp){
							$dif =  ($totaing2 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costonew,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing2); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costonew,2);
							$importe2 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "CAFEVEZ2SA3"){
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing3 > $pp){
							$dif =  ($totaing3 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costonew,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
	
						
						}else{
							$dif = ($pp - $totaing3); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costonew,2);
							$importe3 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "CAFEVEZ2SA2"){
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing4 > $pp){
							$dif =  ($totaing4 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costonew,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing4); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costonew,2);
							$importe4 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "CAFEVEZS2A1"){
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing5 > $pp){
							$dif =  ($totaing5 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costonew,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing5); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costonew,2);
							$importe5 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "MOLIDOTIPO2"){
						$totaing6 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing6 > $pp){
							$dif =  ($totaing6 - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing6*$costonew,2);
							$importe6 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}else{
							$dif = ($pp - $totaing6); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing6*$costonew,2);
							$importe6 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "MOLIDOTIPO1"){
						$totaing7 = floatval($do->get_rel('itprods', 'cana', $i)); 

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing7 > $pp){
							$dif =  ($totaing7 - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing7*$costonew,2);
							$importe7 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						
						}else{
							$dif = ($pp - $totaing7); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costonew,2),$i);
							$costod = round($costonew/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing7*$costonew,2);
							$importe7 = $importetotabs;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}
					$importe = $importe1 + $importe2 + $importe3 + $importe4 + $importe5 + $importe6 + $importe7;
					$totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5 + $totaing6 + $totaing7;
				}else if ($tp =="MAQ"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));

					$importe += floatval($do->get_rel('itprods','importebs',$i));

					if ($cana > 0 && $importetotabsmo === 0) {
						echo ("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						$importetotabsmo =  round($cana * $manoo,2);
					}
				}else if ($tp =="MO"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));

					$do->set_rel('itprods','costobs' ,round($manoo,2),$i);
					$importetotabsmo = round($cana * $manoo,2);
					$do->set_rel('itprods','importebs' ,$importetotabsmo,$i);
					$costod = round($manoo/$tasadolar,2);
					$do->set_rel('itprods','costod' ,round($costod,2),$i);
					$importetotaldmo = $importetotabsmo / $tasadolar;
					$do->set_rel('itprods','imported' ,$importetotaldmo,$i);
					$importe += $importetotabsmo;

				}else if ($tp =="EMP"){
					if($codigo =="EMP1KG"){
						$cana = floatval($do->get_rel('itprods','cana',$i));

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($cana > $pp){
							$dif =  ($cana - $pp);

							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($emp1kgbs,2),$i);
							$costod = round($emp1kgbs/$emp1kgd,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($cana*$emp1kgbs,2);
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
							
						}else{
							$do->set_rel('itprods','costobs' ,round($emp1kgbs,2),$i);
							$costod = round($emp1kgbs/$emp1kgd,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($cana*$emp1kgbs,2);
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if ($codigo =="EMP500G"){
						$cana = floatval($do->get_rel('itprods','cana',$i));
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($cana > $pp){
							$dif =  ($cana - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($emp500gbs,2),$i);
							$costod = round($emp500gbs/$emp500gd,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($cana*$emp500gbs,2);
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
	
						}else{
							$do->set_rel('itprods','costobs' ,round($emp500gbs,2),$i);
							$costod = round($emp500gbs/$emp500gd,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($cana*$emp500gbs,2);
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}

					}else if ($codigo =="EMP250G"){
						$cana = floatval($do->get_rel('itprods','cana',$i));
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($cana > $pp){
							$dif =  ($cana - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
							$do->set_rel('itprods','costobs' ,round($emp250gbs,2),$i);
							$costod = round($emp250gbs/$emp250gd,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($cana*$emp250gbs,2);
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
							
						}else{
							$do->set_rel('itprods','costobs' ,round($emp250gbs,2),$i);
							$costod = round($emp250gbs/$emp250gd,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($cana*$emp250gbs,2);
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}

					}else if ($codigo =="EMP250NE"){
						$cana = floatval($do->get_rel('itprods','cana',$i));

						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($cana > $pp){
							$dif =  ($cana - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($emp250negbs,2),$i);
							$costod = round($emp250negbs/$emp250negd,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($cana*$emp250negbs,2);
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
			
						}else{
							$do->set_rel('itprods','costobs' ,round($emp250negbs,2),$i);
							$costod = round($emp250negbs/$emp250negd,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($cana*$emp250negbs,2);
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}

					}
				}
			}else if($estacion=='07'){//EMBALAJE
				if($tp =="PT"){
					if ($codigo == "CG1K") {
						$totaing1 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing1 > $pp){
							$dif = $totaing1 - $pp;
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs07,2);
	
							$importe1 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $totaing1); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing1*$costobs07,2);
	
							$importe1 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}

					}else if($codigo == "CM1K"){ 
						$totaing2 = floatval($do->get_rel('itprods', 'cana', $i));
						// $importe2 = floatval($do->get_rel('itprods', 'importebs', $i));
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing2 > $pp){
							$dif = $totaing2 - $pp;
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs07,2);

							$importe2 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $totaing2); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing2*$costobs07,2);
	
							$importe2 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "CM250"){
						$totaing3 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing3 > $pp){
							$dif = $totaing3 - $pp;
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs07,2);
	
							$importe3 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $totaing3); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing3*$costobs07,2);
	
							$importe3 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "CM250DEGU"){
						$totaing4 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing4 > $pp){
							$$dif = $totaing4 - $pp;
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs07,2);
	
							$importe4 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $totaing4); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing4*$costobs07,2);
	
							$importe4 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}

					}else if($codigo == "CM500"){
						$totaing5 = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($totaing5 > $pp){
							$$dif = $totaing5 - $pp;
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs07,2);
	
							$importe5 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $totaing5); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$do->set_rel('itprods','costobs' ,round($costobs07,2),$i);
							$costod = round($costobs07/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($costod,2),$i);
							$importetotabs = round($totaing5*$costobs07,2);
	
							$importe5 = $importetotabs ;
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}
					// $importe = $importe1 + $importe2 + $importe3 + $importe4 +$importe5;
					// $totaing = $totaing1 + $totaing2 + $totaing3 + $totaing4 + $totaing5; 
				}else if ($tp =="MAQ"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));

					$importe += floatval($do->get_rel('itprods','importebs',$i));

					if ($cana > 0 && $importetotabsmo === 0) {
						echo ("Recalculando Mano de Obra (importetotabsmo) para MAQ");
						$importetotabsmo =  round($cana * $manoo,2);
					}
				}else if ($tp =="MO"){
					$cana  = floatval($do->get_rel('itprods','cana', $i));

					$do->set_rel('itprods','costobs' ,round($manoo,2),$i);
					$importetotabsmo = round($cana * $manoo,2);
					$do->set_rel('itprods','importebs' ,$importetotabsmo,$i);
					$costod = round($manoo/$tasadolar,2);
					$do->set_rel('itprods','costod' ,round($costod,2),$i);
					$importetotaldmo = $importetotabsmo / $tasadolar;
					$do->set_rel('itprods','imported' ,$importetotaldmo,$i);
					$importe += $importetotabsmo;
				}else if($tp =="BULTO"){
					if ($codigo == "BULT1KG") {
						$cana = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($cana > $pp){
							$dif =  ($cana - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
	
							$costobs =$bult1kgbs*$bult1kgd;
							$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
							// $costod = round($costobs/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($bult1kgd,2),$i);
							$importetotabs = round($cana*$costobs,2);
							
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
				
						}else{
							$dif = ($pp - $cana); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$costobs =$bult1kgbs*$bult1kgd;
							$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
							// $costod = round($costobs/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($bult1kgd,2),$i);
							$importetotabs = round($cana*$costobs,2);
							
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}

					}else if($codigo == "BULT250G"){ 
						$cana = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($cana > $pp){
							$dif =  ($cana - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
							$costobs =$bult250kgbs*$bult250kgd;
							$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
							// $costod = round($costobs/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($bult250kgd,2),$i);
							$importetotabs = round($cana*$costobs,2);
							
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						
						}else{
							$dif = ($pp - $cana); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$costobs =$bult250kgbs*$bult250kgd;
							$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
							// $costod = round($costobs/$tasadolar,2);
							$do->set_rel('itprods','costod' ,round($bult250kgd,2),$i);
							$importetotabs = round($cana*$costobs,2);
							
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					
					}else if($codigo == "BULT500G"){
						$cana = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($cana > $pp){
							$dif =  ($cana - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
							$costobs =$bult500bs*$bult500d;
							$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
							$do->set_rel('itprods','costod' ,round($bult500d,2),$i);
							$importetotabs = round($cana*$costobs,2);
							
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $cana); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$costobs =$bult500bs*$bult500d;
							$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
							$do->set_rel('itprods','costod' ,round($bult500d,2),$i);
							$importetotabs = round($cana*$costobs,2);
							
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}else if($codigo == "BULT5K"){
						$cana = floatval($do->get_rel('itprods', 'cana', $i)); 
						$pp = $this->datasis->dameval("SELECT cana FROM itprods WHERE codigo='$codigo'AND numero='$numero'");

						if($cana > $pp){
							$dif =  ($cana - $pp);
							//si cambia 
							$this->datasis->sinvcarga($codigo, $almacen, $dif);
							$costobs =$bult5kbs*$bult5kd;
							$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
							$do->set_rel('itprods','costod' ,round($bult5kd,2),$i);
							$importetotabs = round($cana*$costobs,2);
							
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);

						}else{
							$dif = ($pp - $cana); //disminuye en el inv la diferencia
							$this->datasis->sinvcarga($codigo, $almacen, $dif);

							$costobs =$bult5kbs*$bult5kd;
							$do->set_rel('itprods','costobs' ,round($costobs,2),$i);
							$do->set_rel('itprods','costod' ,round($bult5kd,2),$i);
							$importetotabs = round($cana*$costobs,2);
							
							$do->set_rel('itprods','importebs' ,$importetotabs,$i);
							$importetotald = round($importetotabs / $tasadolar,2);
							$do->set_rel('itprods','imported' ,$importetotald,$i);
						}
					}
				}
			}
		}

		$cargaF  = ($this->datasis->dameval("SELECT valor FROM valores WHERE nombre ='CARGAF'")/100);
		$totalcf = round($cargaF * $importe, 2);
		$sumato =$totalcf+$importe;
		$do->set('costopr', $importe); //costo primo
		$do->set('tpcf', $totalcf); //total producion cf

		//para tener el valor de base que se usa en los demas calculos 
		$base =0;
		$cana1 	= $do->count_rel('itprode');

		for($i=0;$i<$cana1;$i++){
			$codigo   = trim($do->get_rel('itprode','codigo',$i));
			$do->set_rel('itprode','numero' ,$numero,$i);
			$do->set_rel('itprode','transac' ,$transac,$i);

			if($estacion=='01'){ //ZARANDA
				if($codigo =="PASILLAZ"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if($codigo =="CAFEVEZA1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if($codigo =="CAFEVEZA2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if($codigo =="CAFEVEZA3"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if($codigo =="CAFEVEZB1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}
			}else if($estacion =='02'){//SELECCION
				if($codigo =="PASILLAS"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVESB1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVESA3"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));
					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");


					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVESA2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVESA1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}
			}else if($estacion =='03'){//TOSTADO
				if($codigo =="PASILLAT"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVETB1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVETA3"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVETA2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVETA1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}
			}else if($estacion =='04'){//ZARANDA 2
				if($codigo =="PASILLAZ2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVEZ2B1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVEZ2A3"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVEZ2A2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));
					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CAFEVEZ2A1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}
			}else if($estacion =='05'){//MOLIDO
				if($codigo =="MOLIDOTIPO1"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="MOLIDOTIPO2"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}
			}else if($estacion =='06'){//EMPAQUE
				if($codigo =="CG1K"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CM1K"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CM250"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));
					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CM250DEGU"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));
					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="CM500"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));
					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}
			}else if($estacion =='07'){//EMBALAJE
				if($codigo =="BULT500G"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="BULT5K"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="BULT250G"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}else if ($codigo =="BULT1KG"){
					$base += floatval($do->get_rel('itprode','cana',$i));
					$cana  = floatval($do->get_rel('itprode','cana',$i));

					$pp = $this->datasis->dameval("SELECT cana FROM itprode WHERE codigo='$codigo'AND numero='$numero'");

					if($cana > $pp){
						$dif =  ($cana - $pp);
						//si cambia 
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}else{
						$dif = ($pp - $cana); //disminuye en el inv la diferencia
						$this->datasis->sinvcarga($codigo, $almacen, $dif);
					}
				}
			}
		}

		$cana	= $do->count_rel('itprode');
		$totalcantidad =0;
		for($i=0;$i<$cana;$i++){
			$cantidad = floatval($do->get_rel('itprode','cana',$i));
			$codigo   = trim($do->get_rel('itprode','codigo',$i));
			$do->set_rel('itprode','numero' ,$numero,$i);

			if($estacion=='01'){//ZARANDA
				switch ($codigo){
					case "PASILLAZ":
					case "CAFEVEZA1":
					case "CAFEVEZA2":
					case "CAFEVEZA3":
					case "CAFEVEZB1":
	
						$totalcantidad +=$cantidad;
						$valor = $cantidad / $base; //participacion es %
						$importetotabs = round( $valor*$sumato, 2);//importe bs
						$costobs = $importetotabs/$cantidad; //costo bs
	
						$costod = round($costobs / $tasadolar, 2);
						$importetotald = round($importetotabs / $tasadolar, 2);
	
						$do->set_rel('itprode', 'pp', $valor, $i);
						$do->set_rel('itprode', 'costobs', $costobs, $i);
						$do->set_rel('itprode', 'importebs', $importetotabs, $i);
						$do->set_rel('itprode', 'costod', $costod, $i);
						$do->set_rel('itprode', 'imported', $importetotald, $i);
						break;
			
				}
			}else if($estacion=='02'){ //SELECCION 
				switch ($codigo) {
					case "PASILLAS":
					case "CAFEVESB1":
					case "CAFEVESA3":
					case "CAFEVESA2":
					case "CAFEVESA1":
					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='03'){ //TOSTADO 
				switch ($codigo) {
					case "PASILLAT":
					case "CAFEVETB1":
					case "CAFEVETA3":
					case "CAFEVETA2":
					case "CAFEVETA1":
					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='04'){ //ZARANDA 2 
				switch ($codigo) {
					case "PASILLAZ2":
					case "CAFEVEZ2B1":
					case "CAFEVEZ2A3":
					case "CAFEVEZ2A2":
					case "CAFEVEZ2A1":
					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='05'){ //MOLIDO 
				switch ($codigo) {
					case "MOLIDOTIPO1":
					case "MOLIDOTIPO2":
					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='06'){ //EMPAQUETADOS 
				switch ($codigo) {
					case "CG1K":
					case "CM1K":
					case "CM250":
					case "CM250DEGU":
					case "CM500":

					$totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
			
				}
			}else if($estacion=='07'){ //EMBALAJE
				switch ($codigo) {
					case "BULT500G":
					case "BULT5K":
					case "BULT250G":
					case "BULT1KG":
					// $totalcantidad +=$cantidad;
					//echo $totalcantidad,"prueba";
					$valor = $cantidad / $base; //participacion es %
					$importetotabs = round( $valor*$sumato, 2);//importe bs
					$costobs = $importetotabs/$cantidad; //costo bs

					$costod = round($costobs / $tasadolar, 2);
					$importetotald = round($importetotabs / $tasadolar, 2);

					$do->set_rel('itprode', 'pp', $valor, $i);
					$do->set_rel('itprode', 'costobs', $costobs, $i);
					$do->set_rel('itprode', 'importebs', $importetotabs, $i);
					$do->set_rel('itprode', 'costod', $costod, $i);
					$do->set_rel('itprode', 'imported', $importetotald, $i);
					break;
				}
			}
		}
		$merma = floatval($totaing)-floatval($totalcantidad);
		$do->set('producido', $totalcantidad);//cantidad procesada en produccion
		$do->set('merma', $merma);
		$do->set('aprod', $totaing); //cantidad modificada a produccion
		*/
		$do->error_message_ar['pre_upd']='';
		return false;
	}

	function _pre_delete($do) {
		// $numero = $do->get('numero');
		// $estacion = $do->get('estacion');
		// var_dump($estacion);die();
		// // Verificar valor de $numero
		// if (empty($numero)) {
		// 	$do->error_message_ar['pre_del'] = $do->error_message_ar['delete'] = 'Número no válido';
		// 	return false;
		// }
	
		// $status = $this->datasis->dameval("SELECT status FROM prod WHERE numero='$numero'");
		// $almacen = $this->datasis->dameval("SELECT ubica FROM caub WHERE produccion='S'");
	
		// if ($status == 'C') {
		// 	$mSQL = "SELECT codigo, cana FROM itprode WHERE numero='$numero'";
		// 	$query = $this->db->query($mSQL);
	
		// 	foreach ($query->result() as $row) {
		// 		$itcodigo = trim($row->codigo);
		// 		$itcana = floatval($row->cana);
	
		// 		$this->datasis->sinvcarga($itcodigo, $almacen, -1 * $itcana);
		// 	}
		// 	return true;
		// } else {
		// 	$do->error_message_ar['pre_del'] = 'No se puede eliminar porque el proceso no está Cerrado';
		// 	return false; // Detener eliminación
		// }
		$do->error_message_ar['pre_del']='';
		return true;
	}
	

	function _post_insert($do){
		$id 	= $do->get('id');
		$dbid	= $this->db->escape($id);
		$almacen= $this->datasis->dameval("SELECT ubica FROM caub WHERE produccion='S'");
		
		//Asigna numero
		// $numero	= $this->datasis->fprox_numero('nprod');
		// $numero	= str_pad($numero, 8, '0', STR_PAD_LEFT);
		
		// $this->db->set('numero', $numero);
		// $this->db->where('id', $id);
		// $this->db->update('prod');
		
		// $this->db->set('numero', $numero);
		// $this->db->where('id_prod', $id);
		// $this->db->update('itprod');
		
		// $this->db->set('numero', $numero);
		// $this->db->where('id_prod', $id);
		// $this->db->update('itprod');

		//Cantidades en el inventario
		// $mSQL = "SELECT codigo,kgs FROM itprod WHERE id_prod=${dbid} AND tipo='S' AND kgs>0";
		$mSQL = "SELECT codigo,kgs FROM itprods WHERE id=${dbid} AND tipo='S' AND kgs>0";

		$query= $this->db->query($mSQL);
		foreach($query->result() as $row){
			$itcodigo	= trim($row->codigo);
			$itcana		= floatval($row->kgs);
			/*
			$data=array();
			$data['codigo'] = $itcodigo;
			$data['alma']	= $almacen;
			$data['cana']	= $itcana;
			$this->db->insert('prueba',$data);*/
			$this->datasis->sinvcarga($itcodigo, $almacen, -1*$itcana);
		}
		
		// $mSQL = "SELECT codigo,kgs FROM itprod WHERE id_prod=${dbid} AND tipo='E' AND kgs>0";
		$mSQL = "SELECT codigo,kgs FROM itprode WHERE id=${dbid} AND tipo='E' AND kgs>0";

		$query= $this->db->query($mSQL);
		foreach($query->result() as $row){
			$itcodigo	= trim($row->codigo);
			$itcana		= floatval($row->kgs);
			/*
			$data=array();
			$data['codigo'] = $itcodigo;
			$data['alma']	= $almacen;
			$data['cana']	= $itcana;
			$this->db->insert('prueba',$data);*/
			$this->datasis->sinvcarga($itcodigo, $almacen, $itcana);
		}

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
	// Devuelve componentes de produccion
	//
	function bcomponentes(){
		$data 		= array();
		$estacion 	= $this->input->post('estacion');
		
		$this->db->select('codcomp,descrip');
		$this->db->from('itesta');
		$this->db->where('codesta',$estacion);
		$sql=$this->db->get();
		$data['componentes'] = $sql->result();
		
		echo json_encode($data);
	}
	
	//******************************************************************
	// Devuelve datos del producto
	//
	function getsinv(){
		$data 	= array();
		$mid 	= $this->input->post('keyword');
		$qdb 	= $this->db->escape('%'.$mid.'%');
		$alma 	= $this->input->post('alma');
		$dbalm	= $this->db->escape($alma);
		$tp 	= $this->input->post('tp');
		$dbtp	= $this->db->escape($tp);
		
		$mSQL = "SELECT origen FROM prodc WHERE codigo = ${dbtp}";
		$orig = $this->datasis->dameval($mSQL);
		
		if($orig=='INV'){
			$mSQL = "SELECT a.codigo, a.descrip, b.existen, b.alma
			FROM sinv AS a
			JOIN itsinv as b ON b.codigo=a.codigo
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb}) AND a.activo='S'
			GROUP BY a.codigo
			LIMIT 10";
		}
		
		if($orig=='ACT'){
			$mSQL = "SELECT codigo, descrip, 0 existen, '' alma FROM prodm";
		}
		
		$sql  = $this->db->query($mSQL);
		$data['inv'] = $sql->result();
		
		echo json_encode($data);
	}
	
	//******************************************************************
	// Devuelve unidades
	//
	function getunidad(){
		$data 	= array();
		$tp 	= $this->input->post('tp');
		$dbtp	= $this->db->escape($tp);
		$mSQL	= "SELECT unidad FROM prodc WHERE codigo = ${dbtp}";
		$data['unidad'] = $this->datasis->dameval($mSQL);
		echo json_encode($data);
	}

	function instalar(){
		if (!$this->db->table_exists('prod')) {
			$mSQL="CREATE TABLE `prod` (
			  `numero` varchar(8) NOT NULL DEFAULT '',
			  `status` CHAR(1) NOT NULL DEFAULT 'P' COLLATE 'latin1_swedish_ci',
			  `fecha` date NOT NULL DEFAULT '0000-00-00',
			  `estacion` varchar(5) DEFAULT NULL,
			  `lote` varchar(12) DEFAULT NULL,
			  `observa` TEXT NULL DEFAULT NULL,
			  `usuario` varchar(12) DEFAULT NULL,
			  `transac` VARCHAR(8) NULL DEFAULT NULL,
			  `hora` time NOT NULL DEFAULT '00:00:00',
			  `merma`   DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			  `aprod` DECIMAL(12,2) NULL DEFAULT NULL COMMENT 'a produccion',
			  `producido`   DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			  `costopr` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			  `tpcf`    DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			  `estampa` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `numero` (`numero`)
			) ENGINE=Aria DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci PAGE_CHECKSUM=1 COMMENT='Produccion'";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('itprod')) {
			$mSQL="CREATE TABLE `itprod` (
				`numero` VARCHAR(8) NOT NULL DEFAULT '',
				`tipo` VARCHAR(1) NOT NULL DEFAULT 'S' COMMENT '(S)Salida, (E)Entrada',
				`tp` VARCHAR(5) NULL DEFAULT NULL,
				`alma` VARCHAR(4) NOT NULL DEFAULT '0001',
				`codigo` VARCHAR(15) NULL DEFAULT NULL,
				`descrip` VARCHAR(30) NULL DEFAULT NULL,
				`und` VARCHAR(3) NOT NULL DEFAULT '',
				`cana` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				`kgs` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				`transac` VARCHAR(8) NULL DEFAULT NULL,
				`costobs` DECIMAL(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Costo bs',
				`costod` DECIMAL(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Costo dolar',
				`imported` DECIMAL(12,2) NOT NULL DEFAULT '0.00' COMMENT 'importe Dolar',
				`importebs` DECIMAL(12,2) NOT NULL DEFAULT '0.00' COMMENT 'importe bs',
				`id_prod` INT(11) NOT NULL DEFAULT '0' COMMENT 'Id tabla encabezado',
				`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE,
				INDEX `codigo` (`codigo`) USING BTREE,
				INDEX `id_prod` (`id_prod`) USING BTREE
			)
			COMMENT='Detalle de produccion'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('itprods')) {
			$mSQL="CREATE TABLE `itprods` (
				`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`tipo` VARCHAR(1) NOT NULL DEFAULT 'S' COMMENT '(S)Salida, (E)Entrada' COLLATE 'latin1_swedish_ci',
				`tp` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`alma` VARCHAR(4) NOT NULL DEFAULT '0001' COLLATE 'latin1_swedish_ci',
				`codigo` VARCHAR(15) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`descrip` VARCHAR(30) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`und` VARCHAR(3) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`cana` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				`kgs` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				`costobs` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				`costod` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				`importebs` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				`imported` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				`pp` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
				`id_prod` INT(11) NOT NULL DEFAULT '0' COMMENT 'Id tabla encabezado',
				`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE,
				INDEX `codigo` (`codigo`) USING BTREE,
				INDEX `id_prod` (`id_prod`) USING BTREE
			)
			COMMENT='Detalle de produccion salida'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('itprode')) {
			$mSQL="CREATE TABLE `itprode` (
			`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
			`tipo` VARCHAR(1) NOT NULL DEFAULT 'S' COMMENT '(S)Salida, (E)Entrada' COLLATE 'latin1_swedish_ci',
			`tp` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`alma` VARCHAR(4) NOT NULL DEFAULT '0001' COLLATE 'latin1_swedish_ci',
			`codigo` VARCHAR(15) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`descrip` VARCHAR(30) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`und` VARCHAR(3) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`cana` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			`kgs` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			`costobs` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			`costod` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			`importebs` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			`imported` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			`pp` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
			`id_prod` INT(11) NOT NULL DEFAULT '0' COMMENT 'Id tabla encabezado',
			`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (`id`) USING BTREE,
			INDEX `numero` (`numero`) USING BTREE,
			INDEX `codigo` (`codigo`) USING BTREE,
			INDEX `id_prod` (`id_prod`) USING BTREE
			)
			COMMENT='Detalle de produccion entrada'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		//Crea contador NC izquierda
		if(!$this->db->table_exists('nprod')){
			$mSQL = "
			CREATE TABLE `nprod` (
			`numero` INT(11) NOT NULL AUTO_INCREMENT,
			`usuario` CHAR(10) NULL DEFAULT NULL,
			`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			PRIMARY KEY (`numero`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);
		}
		
		//$campos=$this->db->list_fields('prod');
		//if(!in_array('<#campo#>',$campos)){ }

		//Tipo de produccion
		$this->datasis->traevalor('TIPOPRODUCCION','Tipo de produccion (ejemplo: cafe');

		//Para cafe
		$tipop = $this->datasis->traevalor('TIPOPRODUCCION','Tipo de produccion (ejemplo: cafe');
		if($tipop=='cafe'){
			//Crea tipos de cafe para la produccion zaranda
			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZA1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZA1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE ZARANDA A1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZA2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZA2';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE ZARANDA A2 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZA3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZA3';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE ZARANDA A3 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZB1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZB1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE ZARANDA B1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'PASILLAZ'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'PASILLAZ';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE PASILLA ZARANDA KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			//Crea tipos de cafe para la produccion seleccion
			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVESA1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVESA1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE SELECCION A1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVESA2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVESA2';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE SELECCION A2 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVESA3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVESA3';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE SELECCION A3 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVESB1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVESB1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE SELECCION B1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'PASILLAS'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'PASILLAS';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE PASILLA SELECCION KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			//Crea tipos de cafe para la produccion tostado
			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVETA1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVETA1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE TOSTADO A1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVETA2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVETA2';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE TOSTADO A2 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVETA3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVETA3';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE TOSTADO A3 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVETB1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVETB1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE VERDE TOSTADO B1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'PASILLAT'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'PASILLAT';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE PASILLA TOSTADO KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

		    /*************************** */
			//Crea tipos de cafe para la produccion seleccion2
			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZS2A1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZS2A1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO SELECCION A1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZ2SA2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZ2SA2';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO SELECCION A2 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZ2SA3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZ2SA3';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO SELECCION A3 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZ2SB1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZ2SB1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO SELECCION B1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'PASILLAZ2S'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'PASILLAZ2S';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO SELECCION KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}
			/*************************** */

			//Crea tipos de cafe para la produccion ZARANDA 2
			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZ2A1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZ2A1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO ZARANDA2 A1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZ2A2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZ2A2';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO ZARANDA2 A2 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZ2A3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZ2A3';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO ZARANDA2 A3 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'CAFEVEZ2B1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'CAFEVEZ2B1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO ZARANDA2 B1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'PASILLAZ2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'PASILLAZ2';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE TOSTADO ZARANDA2 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'MOLIDOTIPO1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'MOLIDOTIPO1';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE MOLIDO TIPO1 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM sinv WHERE codigo = 'MOLIDOTIPO2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'MOLIDOTIPO2';
				$data['grupo']	= '0001';
				$data['descrip']= 'CAFE MOLIDO TIPO2 KG';
				$data['unidad']	= 'KG.';
				$data['tipo']	= 'Articulo';
				$data['activo']	= 'N';
				$data['marca']	= 'FRUTO SANTO';
				$data['linea']	= '00';
				$data['depto']	= '00';
				$this->db->insert('sinv',$data);
			}

			//Crea los productos en prodp zaranda
			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZA1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZA1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZA1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZA2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZA2';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZA2'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZA3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZA3';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZA3'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZB1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZB1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZB1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVE'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVE';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVE'"));
				$data['tipo']	= 'S';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'PASILLAZ'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'PASILLAZ';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='PASILLAZ'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			//Crea los productos en prodp seleccion
			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVESA1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVESA1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVESA1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVESA2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVESA2';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVESA2'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVESA3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVESA3';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVESA3'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVESB1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVESB1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVESB1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'PASILLAS'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'PASILLAS';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='PASILLAS'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			//Crea los productos en prodp tostado
			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVETA1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVETA1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVETA1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVETA2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVETA2';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVETA2'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVETA3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVETA3';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVETA3'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVETB1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVETB1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVETB1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'PASILLAT'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'PASILLAT';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='PASILLAT'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			//Crea los productos en prodp zaranda2
			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZ2A1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZ2A1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZ2A1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZ2A2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZ2A2';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZ2A2'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZ2A3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZ2A3';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZ2A3'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZ2B1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZ2B1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZ2B1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'PASILLAZ2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'PASILLAZ2';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='PASILLAZ2'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}
			/******************** */

			//Crea los productos en prodp seleccion2
			
			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZS2A1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZS2A1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZS2A1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZ2SA2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZ2SA2';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZ2SA2'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZ2SA3'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZ2SA3';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZ2SA3'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CAFEVEZ2SB1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CAFEVEZ2SB1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CAFEVEZ2SB1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'PASILLAZ2S'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'PASILLAZ2S';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='PASILLAZ2S'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			/*********************************** */

			//Crea los productos en prodp molido
			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'MOLIDOTIPO1'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'MOLIDOTIPO1';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='MOLIDOTIPO1'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'MOLIDOTIPO2'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'MOLIDOTIPO2';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='MOLIDOTIPO2'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			//Productos para empaques
			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'EMP500G'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'EMP500G';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='EMP500G'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'EMP1KG'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'EMP1KG';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='EMP1KG'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'EMP250G'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'EMP250G';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='EMP250G'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'EMP250NE'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'EMP250NE';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='EMP250NE'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			//bultos
			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CM500/5K'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CM500/5K';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CM500/5K'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CG1/5K'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CG1/5K';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CG1/5K'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'BULT5K'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'BULT5K';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='BULT5K'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'CM250/5'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'CM250/5';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='CM250/5'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'BULT250G'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'BULT250G';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='BULT250G'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'BULT500G'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'BULT500G';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='BULT500G'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			$mSQL 	= "SELECT COUNT(*) FROM prodp WHERE codigo = 'BULT1KG'";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= 'BULT1KG';
				$data['descrip']= trim($this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo='BULT1KG'"));
				$data['tipo']	= 'A';
				$this->db->insert('prodp',$data);
			}

			//Fill table itprodp
			$mSQL 	= "SELECT COUNT(*) FROM itprodp";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$array1 = array('CAFEVEZA1','CAFEVEZA2','CAFEVEZA3','CAFEVEZB1','PASILLAZ');
				$array2 = array('CAFEVESA1','CAFEVESA2','CAFEVESA3','CAFEVESB1','PASILLAS');
				$array3 = array('CAFEVETA1','CAFEVETA2','CAFEVETA3','CAFEVETB1','PASILLAT');
				$array4 = array('CAFEVEZ2A1','CAFEVEZ2A2','CAFEVEZ2A3','CAFEVEZ2B1','PASILLAZ2');
				$array5 = array('CAFEVEZS2A1','CAFEVEZ2SA2','CAFEVEZ2SA3','CAFEVEZ2SB1','PASILLAZ2S');
				$array6 = array('MOLIDOTIPO1','MOLIDOTIPO2');
				$array7 = array('EMP500G','EMP1KG','EMP250G','EMP250NE','CG1K','CM1K','CM250','CM500','CM250DEGU');
				$array8 = array('CM500/5K','CG1/5K','BULT5K','CM250/5','BULT250G','BULT500G','BULT1KG');

				foreach($array1 as $i => $value){
					$data = array();
					$data['producto'] 	= $array1[$i];
					$data['estacion'] 	= '01';
					$data['nombre']		= trim($this->datasis->dameval("SELECT nombre FROM esta WHERE estacion='01'"));
					$this->db->insert('itprodp',$data);
				}

				foreach($array2 as $i => $value){
					$data = array();
					$data['producto'] 	= $array2[$i];
					$data['estacion'] 	= '02';
					$data['nombre']		= trim($this->datasis->dameval("SELECT nombre FROM esta WHERE estacion='02'"));
					$this->db->insert('itprodp',$data);
				}

				foreach($array3 as $i => $value){
					$data = array();
					$data['producto'] 	= $array3[$i];
					$data['estacion'] 	= '03';
					$data['nombre']		= trim($this->datasis->dameval("SELECT nombre FROM esta WHERE estacion='03'"));
					$this->db->insert('itprodp',$data);
				}

				foreach($array4 as $i => $value){
					$data = array();
					$data['producto'] 	= $array4[$i];
					$data['estacion'] 	= '04';
					$data['nombre']		= trim($this->datasis->dameval("SELECT nombre FROM esta WHERE estacion='04'"));
					$this->db->insert('itprodp',$data);
				}

				foreach($array5 as $i => $value){
					$data = array();
					$data['producto'] 	= $array5[$i];
					$data['estacion'] 	= '05';
					$data['nombre']		= trim($this->datasis->dameval("SELECT nombre FROM esta WHERE estacion='05'"));
					$this->db->insert('itprodp',$data);
				}

				foreach($array6 as $i => $value){
					$data = array();
					$data['producto'] 	= $array6[$i];
					$data['estacion'] 	= '06';
					$data['nombre']		= trim($this->datasis->dameval("SELECT nombre FROM esta WHERE estacion='06'"));
					$this->db->insert('itprodp',$data);
				}

				foreach($array7 as $i => $value){
					$data = array();
					$data['producto'] 	= $array7[$i];
					$data['estacion'] 	= '07';
					$data['nombre']		= trim($this->datasis->dameval("SELECT nombre FROM esta WHERE estacion='07'"));
					$this->db->insert('itprodp',$data);
				}

				foreach($array8 as $i => $value){
					$data = array();
					$data['producto'] 	= $array8[$i];
					$data['estacion'] 	= '08';
					$data['nombre']		= trim($this->datasis->dameval("SELECT nombre FROM esta WHERE estacion='08'"));
					$this->db->insert('itprodp',$data);
				}

				/*** */
				// ALMACEN
				foreach($array1 as $i => $value){
					$data = array();
					$data['codigo'] 	= $array1[$i];
					$data['alma'] 	    = 'PROD';
					$data['existen']    = 0;
					$this->db->insert('itsinv',$data);
				}

				foreach($array2 as $i => $value){
					$data = array();
					$data['codigo'] 	= $array2[$i];
					$data['alma'] 	    = 'PROD';
					$data['existen']    = 0;
					$this->db->insert('itsinv',$data);
				}

				foreach($array3 as $i => $value){
					$data = array();
					$data['codigo'] 	= $array3[$i];
					$data['alma'] 	    = 'PROD';
					$data['existen']    = 0;
					$this->db->insert('itsinv',$data);
				}

				foreach($array4 as $i => $value){
					$data = array();
					$data['codigo'] 	= $array4[$i];
					$data['alma'] 	    = 'PROD';
					$data['existen']    = 0;
					$this->db->insert('itsinv',$data);
				}

				foreach($array5 as $i => $value){
					$data = array();
					$data['codigo'] 	= $array5[$i];
					$data['alma'] 	    = 'PROD';
					$data['existen']    = 0;
					$this->db->insert('itsinv',$data);
				}

				foreach($array6 as $i => $value){
					$data = array();
					$data['codigo'] 	= $array6[$i];
					$data['alma'] 	    = 'PROD';
					$data['existen']    = 0;
					$this->db->insert('itsinv',$data);
				}

				foreach($array7 as $i => $value){
					$data = array();
					$data['codigo'] 	= $array7[$i];
					$data['alma'] 	    = 'PROD';
					$data['existen']    = 0;
					$this->db->insert('itsinv',$data);
				}
				foreach($array8 as $i => $value){
					$data = array();
					$data['codigo'] 	= $array8[$i];
					$data['alma'] 	    = 'PROD';
					$data['existen']    = 0;
					$this->db->insert('itsinv',$data);
				}
			}
		}
	}
}

?>
