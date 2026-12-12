<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Fcli extends Controller {
	var $mModulo = 'FCLI';
	var $titp    = 'Clientes de Gas';
	var $tits    = 'Clientes de Gas';
	var $url     = 'gas/fcli/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'FCLI', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'249','titulo'=>'Clientes de Gas','mensaje'=>'Clientes de Gas','panel'=>'GAS','ejecutar'=>'gas/fcli','target'=>'popu','visible'=>'S','pertenece'=>'2','ancho'=>900,'alto'=>600));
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

		//Botones Panel Izq Solo si puede incluir
		if ($this->datasis->sidapuede('FCLI','INCLUIR%')){
			$grid->wbotonadd(array("id"=>"fcortar",    "img"=>"images/engrana.png", "alt" => "Cortar/Reinstalar",   "label"=>"Cortar/Reinstalar"));
			$grid->wbotonadd(array("id"=>"fexonera",   "img"=>"images/engrana.png", "alt" => "Cortar/Reinstalar",   "label"=>"Activar/Exonerar"));
			$grid->wbotonadd(array("id"=>"fsaldo",     "img"=>"images/engrana.png", "alt" => "Cortar/Reinstalar",   "label"=>"Calcular Saldo"));
			$grid->wbotonadd(array("id"=>"fquitames",  "img"=>"images/engrana.png", "alt" => "N.C. a Cliente",      "label"=>"N.C. a Cliente"));
			$grid->wbotonadd(array("id"=>"fquitaedif", "img"=>"images/engrana.png", "alt" => "N.C. a Edificio",     "label"=>"N.C. a Edificio"));
			$grid->wbotonadd(array("id"=>"feditdesc",  "img"=>"images/engrana.png", "alt" => "Eliminar Descuentos", "label"=>"Eliminar Descuentos"));
		}
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fdes'  ,  'title'=>'Descuentos'      ),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('FCLI', 'JQ');
		$param['otros']       = $this->datasis->otros('FCLI', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('fcli', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'fcli', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'fcli', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('fcli', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '350', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow(          '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '
		function cortar( id ){
			var mcome1 = "<h1>Cortar Reinstalar</h1>"+
				"Fecha: <input id=\'mdesde\' name=\'mdesde\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'>";
			var mgene = {
			state0: {
				html: mcome1,
				buttons: {Cancelar: 0, Aceptar: 1 },
				focus: 1,
				submit:function(e,v,m,f){
					if(v == 1 ){
						e.preventDefault();
						$.post(\''.site_url('gas/fcli/cortar').'\',{ fecha: f.mdesde, fid: id })
						.done( function(data){ 
							$("#newapi'.$ngrid.'").trigger("reloadGrid");
							alert(data);
							$.prompt.close();
						});
						return false;
				}}
			}};
			$.prompt(mgene);
			$("#mdesde").datepicker({dateFormat:"dd/mm/yy"});
		};';


		$bodyscript .= '
		$("#fcortar").click(
			function(){ 
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				cortar(id); 
			} else { 
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
			}
		});';

		$bodyscript .= '
		$("#fexonera").click( 
		function(){ 
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
				$.prompt("<h1>Imprimir Documento</h1>Cliente: <b>"+ret.nombre+"<br>Codigo: </b>"+ret.codigo+"</b><br><br>",{
				buttons: { Exonerar: 1, Salir: 0},
				submit: function(e,v,m,f){
					if ( v == 1 ){
						$.post(\''.site_url('gas/fcli/exonera').'\',{ fid: id })
						.done( function(data){ 
							$("#newapi'.$ngrid.'").trigger("reloadGrid");
							$.prompt.close();
						});
					}
				}
				});
			} else { 
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
			}
		});';


		$bodyscript .= '
		$("#fsaldo").click( function(){ 
			$.post(\''.site_url('ventas/mensualidad/calsaldo').'\');
				
		});';

		$bodyscript .= '
		$("#fquitames").click(
			function(){ 
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mcome1 = "<h1>NC a cliente</h1><table>"+
					"<tr><td>Fecha    </td><td><input id=\'mfecha\' name=\'mfecha\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'>Coloque el mes que aplica el descuento</td></tr>"+
					"<tr><td>Concepto </td><td><input id=\'mdescr\' name=\'mdescr\' size=\'40\' class=\'input\' value=\'\'></td></tr>"+
					"<tr><td>Monto    </td><td><input id=\'mmonto\' name=\'mmonto\' size=\'10\' class=\'input\' value=\'\'>Monto a descontar</td></tr></table>";
				var mgene = {
				state0: {
					html: mcome1,
					buttons: {Cancelar: 0, Aceptar: 1 },
					focus: 1,
					submit:function(e,v,m,f){
						if(v == 1 ){
							e.preventDefault();
							$.post(\''.site_url('gas/fcli/quitames').'\',{ fecha: f.mfecha, fid: id, descrip: f.mdescr, monto : f.mmonto })
							.done( function(data){ 
								alert(data);
								$.prompt.close();
							});
						return false;
					}}
				}};
				$.prompt(mgene);
				$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
			} else { 
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
			}
		});';

		$bodyscript .= '
		$("#fquitaedif").click( function(){ 
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>NC a Edificio</h1><table>"+
					"<tr><td>Fecha    </td><td><input id=\'mfecha\' name=\'mfecha\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'>Coloque el mes que aplica el descuento</td></tr>"+
					"<tr><td>Concepto </td><td><input id=\'mdescr\' name=\'mdescr\' size=\'40\' class=\'input\' value=\'\'></td></tr>"+
					"<tr><td>Monto    </td><td><input id=\'mmonto\' name=\'mmonto\' size=\'10\' class=\'input\' value=\'\'>Monto a descontar</td></tr></table>";
				var mgene = {
				state0: {
					html: mcome1,
					buttons: {Cancelar: 0, Aceptar: 1 },
					focus: 1,
					submit:function(e,v,m,f){
						if(v == 1 ){
							e.preventDefault();
							$.post(\''.site_url('gas/fcli/quitaedif').'\',{ fecha: f.mfecha, fid: id, descrip: f.mdescr, monto : f.mmonto })
							.done( function(data){ 
								alert(data);
								$.prompt.close();
							});
						return false;
					}}
				}};
				$.prompt(mgene);
				$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
			} else { 
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
			}
		});';



		$bodyscript .= '
		$("#feditdesc").click(function(){ 
			$.post("'.site_url($this->url.'fdesform').'",
			function(data){
				$("#fdes").html(data);
				$("#fdes").dialog({height: 400, width: 520, title: "Descuentos a facturas de gas"});
				$("#fdes").dialog( "open" );
			});
		});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Forma de Descuentos
	//
	function fdesform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
			)
		);

		$grid->addField('apto');
		$grid->label('Apto/Edif');
		$grid->params(array(
			'width'     => 70,
			'editable'  => 'false',
			'edittype'  => "'text'",
			'editrules' => '{required:true}'
			)
		);

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'width'     => 210,
			'editable'  => 'true',
			'edittype'  => "'text'",
			'editrules' => '{required:true}'
			)
		);

		$grid->addField('monto');
		$grid->label('Monto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('500');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('gas/fcli/getfdes/'));
		$grid->setUrlput(site_url('gas/fcli/setfdes/'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getfdes(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('fdes');
		$response   = $grid->getData('fdes', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setfdes(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'fecha';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'Agregue por los botones del modulo!!';
			
		} elseif($oper == 'edit') {
			if($id<=0) return false;

			$nuevo  = $data[$mcodp];
			unset($data['apto']);
			unset($data['fecha']);
			
			$this->db->where('id', $id);
			$this->db->update('fdes', $data);

			$dbnuevo=$this->db->escape($nuevo);
			logusu('fdes','Desctuentos  '.$id.' MODIFICADO');
			echo "${mcodp} Modificada";

		} elseif($oper == 'del') {
			if($id<=0) return false;
			$this->db->query("DELETE FROM fdes WHERE id=${id}");
			logusu('fdes',"Descuento ${id} ELIMINADO");
			echo 'Registro Eliminado';
		}
	}




	//******************************************************************
	//
	function quitames() {
		$id      = intval($this->input->post('fid')    );
		$fecha   = $this->input->post('fecha');
		$descrip = $this->input->post('descrip');
		$monto   = floatval( $this->input->post('monto')  );

		$apto    = $this->datasis->dameval('SELECT codigo FROM scli WHERE id='.$this->db->escape($id));

		$data['apto']    = $apto;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['codigo']  = 'DESC01';
		$data['descrip'] = $descrip;
		$data['monto']   = $monto;
		$this->db->insert('fdes', $data);
		echo 'Descuento registrado por: '.$monto;
		
	}

	//******************************************************************
	//
	function quitaedif() {
		$id      = intval($this->input->post('fid')    );
		$fecha   = $this->input->post('fecha');
		$descrip = $this->input->post('descrip');
		$monto   = floatval( $this->input->post('monto')  );
		$apto    = $this->datasis->dameval('SELECT MID(codigo,1,5) codigo FROM scli WHERE id='.$this->db->escape($id));
		$data['apto']    = $apto;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['codigo']  = 'DESC02';
		$data['descrip'] = $descrip;
		$data['monto']   = $monto;
		$this->db->insert('fdes', $data);
		echo 'Descuento registrado por: '.$monto;
	
	}

	//******************************************************************
	// Busca cortar
	//
	function cortar(){
		$fecha   = human_to_dbdate($this->input->post('fecha'));
		$id      = $this->input->post('fid');
		$dbid    = $this->db->escape($id);
		$dbfecha = $this->db->escape($fecha);
		$mSQL    = '';
		$estatus = $this->datasis->dameval('SELECT status FROM scli WHERE id='.$dbid);
		$accion = '';
		
		if ( $estatus == 'C' ){
			$mSQL = $this->db->query('UPDATE scli SET status="A", fecha_rei='.$dbfecha.' WHERE id='.$dbid);
			$accion = 'Activado';
			
		} elseif ( $estatus == 'A' ) {
			$mSQL = $this->db->query('UPDATE scli SET status="C", fecha_cor='.$dbfecha.' WHERE id='.$dbid);
			$accion = 'Cortado';
		}
		logusu('FCLI',"Cliente ".$accion.' '.$fecha.' '.$id.' '.$estatus);
		echo 'Cliente '.$accion ;
	}

	//******************************************************************
	// Busca Exonerar
	//
	function exonera(){
		$id      = $this->input->post('fid');
		$dbid    = $this->db->escape($id);
		$mSQL    = '';

		$estatus = $this->datasis->dameval('SELECT status FROM scli WHERE id='.$dbid);
		$accion = '';
		
		if ( $estatus == 'E' ){
			$mSQL = $this->db->query('UPDATE scli SET status="A", fecha_rei=CURDATE() WHERE id='.$dbid);
			$accion = 'Activar';
			
		} else {
			$mSQL = $this->db->query('UPDATE scli SET status="E", fecha_cor=CURDATE() WHERE id='.$dbid);
			$accion = 'Exonerar';
		}
		logusu('FCLI',"Cliente ".$accion.' '.$fecha.' '.$id.' '.$estatus);
		echo 'Cliente '.$accion ;
	}


	//******************************************************************
	// Busca estado de cta
	//
	function edocta(){
		$id     = $this->uri->segment($this->uri->total_segments());
		$dbid   = $this->db->escape($id);
		$salida = '';
		$cliente    = $this->datasis->dameval("SELECT cliente FROM scli WHERE id=${dbid}");
		if(empty($cliente)) return false;

		$dbcliente  = $this->db->escape($cliente);
		$saldo    = 0;

		$mSQL     = "SELECT id, fecha, tipo_doc, numero, monto, abonos  FROM smov WHERE cod_cli=${dbcliente} ORDER BY fecha";
		$query    = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= '<br><table width=\'100%\' border=\'1\'>';
			$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Tp</td><td align=\'center\'>Fecha</td><td align=\'center\'>Monto</td></tr>';

			foreach ($query->result_array() as $row){
				if($row['tipo_doc']=='FC'){
					$saldo += $row['monto']-$row['abonos'];
				}
				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo_doc'].'</td>';
				$salida .= '<td>'.dbdate_to_human($row['fecha']).'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '<tr bgcolor=\'#d7c3c7\'><td colspan=\'4\' align=\'center\'>Saldo : '.nformat($saldo).'</td></tr>';
			$salida .= '</table>';
		}
		echo $salida;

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

		$grid->addField('codigo');
		$grid->label('Apartamento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('cliente');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('urbaniz');
		$grid->label('Urbanizacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('edificio');
		$grid->label('Edificio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));
/*
		$grid->addField('aparto');
		$grid->label('Aparto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
*/
		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('tarifa');
		$grid->label('Tarifa');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('num_hab');
		$grid->label('Hab');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

/*
		$grid->addField('fecha_ini');
		$grid->label('Fecha_ini');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));
*/

		$grid->addField('rifci');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('email');
		$grid->label('Email');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 50 }',
		));

		$grid->addField('telefono');
		$grid->label('Telefono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('upago');
		$grid->label('U. Pago');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('fecha_cor');
		$grid->label('Corte');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Cortado" }'
		));

		$grid->addField('fecha_rei');
		$grid->label('Reinstala');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Reinstado" }'
		));



		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.status=="E"){
					$(this).jqGrid( "setCell", rid, "codigo","", {color:"#FFFFFF", background:"red" });
				}
			}
		');


		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		//$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('FCLI','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('FCLI','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('FCLI','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('FCLI','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: fcliadd, editfunc: fcliedit, delfunc: fclidel, viewfunc: fclishow");


		$grid->setOnSelectRow('
			function(id){
				if (id){
					var ret = $(gridId1).getRowData(id);
					$.get(\''.site_url('gas/fcli/edocta').'/\'+id,
						function(data){
							$("#ladicional").html(data);
					});

					$.post("'.site_url('ventas/mensualidad/tarigas').'",{cliente: ret.cliente, cana: 100 },
						function(data) {
							var json = JSON.parse(data);
							$("#ladicional").html(json.deta+"<h1>Monto Total: "+json.monto+".00</h1>"+json.upago);
					});
				}
			}');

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
		$mWHERE = $grid->geneTopWhere('view_fcli');
		$mWHERE[] = array('!=', 'codigo', '', '' );
	
		//$mWHERE = $grid->geneSqlWhere('view_scli' );
		//$mWHERE[] = array('!=', 'codigo', '', '' );

		$response   = $grid->getData('view_fcli', array(array()), array(), false, $mWHERE );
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
		$mcodp  = "cliente";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo "No se puede ingresar por aqui";

		} elseif($oper == 'edit') {

			$posibles=array('rifci','telefono','email','upago','fecha_cor','fecha_rei');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$row = $this->datasis->damerow("SELECT cliente FROM scli WHERE id=${id}");
			if(empty($row)){
				echo 'Registro no encontrado';
				return false;
			}

			$this->db->where("id", $id);
			$this->db->update('scli', $data);
			logusu('FCLI',"Grupo de Cliente  ".$nuevo." MODIFICADO");
			echo "Cliente Modificado";

		} elseif($oper == 'del') {
			echo "No se puede Eliminar";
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

		$edit = new DataEdit('', 'scli');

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

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =10;
		$edit->codigo->maxlength =8;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =32;
		$edit->nombre->maxlength =30;

		$edit->aparto = new inputField('Aparto','aparto');
		$edit->aparto->rule='';
		$edit->aparto->size =7;
		$edit->aparto->maxlength =5;

		$edit->tarifa = new inputField('Tarifa','tarifa');
		$edit->tarifa->rule='';
		$edit->tarifa->size =3;
		$edit->tarifa->maxlength =1;

		$edit->num_hab = new inputField('Num_hab','num_hab');
		$edit->num_hab->rule='';
		$edit->num_hab->size =3;
		$edit->num_hab->maxlength =1;

		$edit->fecha_ini = new dateonlyField('Fecha_ini','fecha_ini');
		$edit->fecha_ini->rule='chfecha';
		$edit->fecha_ini->calendar=false;
		$edit->fecha_ini->size =10;
		$edit->fecha_ini->maxlength =8;

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =3;
		$edit->tipo->maxlength =1;

		$edit->rifci = new inputField('Rifci','rifci');
		$edit->rifci->rule='';
		$edit->rifci->size =14;
		$edit->rifci->maxlength =12;

		$edit->fecha_cor = new dateonlyField('Fecha_cor','fecha_cor');
		$edit->fecha_cor->rule='chfecha';
		$edit->fecha_cor->calendar=false;
		$edit->fecha_cor->size =10;
		$edit->fecha_cor->maxlength =8;

		$edit->fecha_rei = new dateonlyField('Fecha_rei','fecha_rei');
		$edit->fecha_rei->rule='chfecha';
		$edit->fecha_rei->calendar=false;
		$edit->fecha_rei->size =10;
		$edit->fecha_rei->maxlength =8;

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
			//$data['content']  =  $this->load->view('view_fcli', $conten, false);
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


	function instalar(){
		if (!$this->db->table_exists('fcli')) {
			$mSQL="
			CREATE TABLE fcli (
				id        int(11)  NOT NULL AUTO_INCREMENT,
				codigo    char(8)  DEFAULT NULL,
				nombre    char(30) DEFAULT NULL,
				aparto    char(5)  DEFAULT NULL,
				tarifa    char(1)  DEFAULT NULL,
				num_hab   char(1)  DEFAULT NULL,
				fecha_ini date     DEFAULT NULL,
				tipo      char(1)  DEFAULT NULL,
				rifci     char(12) DEFAULT NULL,
				fecha_cor date     DEFAULT NULL,
				fecha_rei date     DEFAULT NULL,
				PRIMARY KEY (`id`)
			) ENGINE=MyISAM  DEFAULT CHARSET=utf8";
			$this->db->query($mSQL);
		}


		if (!$this->db->table_exists('fdes')) {
			$mSQL="
			CREATE TABLE fdes (
				id        INT(11)   NOT NULL AUTO_INCREMENT,
				apto      VARCHAR(8)    NULL DEFAULT NULL,
				fecha     DATE          NULL DEFAULT NULL,
				codigo    VARCHAR(15)   NULL DEFAULT NULL,
				descrip   VARCHAR(45)   NULL DEFAULT NULL,
				monto     DECIMAL(17,2) NULL DEFAULT NULL,
				aplicado  CHAR(1)       NULL DEFAULT 'N',
				PRIMARY KEY (id),
				INDEX `Apartamento` (apto)
			)
			COMMENT='Descuento de Facturas'
			ENGINE=MyISAM
			CHARSET=utf8
			ROW_FORMAT=DYNAMIC";

			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('scli');
		if(!in_array('codigo',    $campos)) $this->db->query("ALTER TABLE scli ADD COLUMN codigo  VARCHAR(8) NULL DEFAULT NULL");
		if(!in_array('status',    $campos)) $this->db->query("ALTER TABLE scli ADD COLUMN status     CHAR(1) NULL DEFAULT NULL");
		if(!in_array('aparto',    $campos)) $this->db->query("ALTER TABLE scli ADD COLUMN aparto  VARCHAR(6) NULL DEFAULT NULL");
		if(!in_array('num_hab',   $campos)) $this->db->query("ALTER TABLE scli ADD COLUMN num_hab    CHAR(1) NULL DEFAULT NULL");
		if(!in_array('fecha_ini', $campos)) $this->db->query("ALTER TABLE scli ADD COLUMN fecha_ini   	DATE NULL DEFAULT NULL");
		if(!in_array('fecha_cor', $campos)) $this->db->query("ALTER TABLE scli ADD COLUMN fecha_cor   	DATE NULL DEFAULT NULL");
		if(!in_array('fecha_rei', $campos)) $this->db->query("ALTER TABLE scli ADD COLUMN fecha_rei   	DATE NULL DEFAULT NULL");
		if(!in_array('saldo',     $campos)) $this->db->query("ALTER TABLE scli ADD COLUMN saldo DECIMAL(10,2) NULL DEFAULT NULL");


	}
}

?>
