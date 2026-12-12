<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Hpaq extends Controller {
	var $mModulo = 'HPAQ';
	var $titp    = 'Paquete Adicional';
	var $tits    = 'Paquete Adicional';
	var $url     = 'hospitalidad/hpaq/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'HPAQ', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'828','titulo'=>'Paquetes','mensaje'=>'Paquetes','panel'=>'HOTELERIA','ejecutar'=>'hospitalidad/hpaq','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>800,'alto'=>600));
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
		//$grid->wbotonadd(array("id"=>"etiqueta", "img"=>"images/etiquetas.jpg","alt" => 'Generar Etiqueta', 'label'=>'Generar Etiqueta','tema'=>'anexos'));
		//$grid->wbotonadd(array("id"=>"ofertapd", "img"=>"images/etiquetas.jpg","alt" => 'Oferta por Dia', 'label'=>'Oferta/Dia','tema'=>'anexos'));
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
		$param['listados']     = $this->datasis->listados('HPAQ', 'JQ');
		$param['otros']        = $this->datasis->otros('HPAQ', 'JQ');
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
		function hpaqadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function hpaqedit(){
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
		function hpaqshow(){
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
		function hpaqdel(){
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


//'.$this->datasis->jwinopen(site_url('formatos/ver/HPAQ').'/\'+json.pk.id+\'/id\'').';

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
								$.post("'.site_url('hospitalidad/hpaq/lagrega').'",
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
		
		$hpaq   = $this->datasis->damereg('SELECT * FROM hpaq WHERE id='.$mid);
		$numero = $hpaq['numero'];
		
		$mSQL = 'INSERT IGNORE INTO sinvofer (lista, dia, precio) values ("'.$numero.'","'.$dia.'","'.$precio.'")';
		$this->db->query($mSQL);

		echo 'listo';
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
			'hidden'        => 'true',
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
						url: "'.site_url('hospitalidad/hpaq/tabla/').'/"+id,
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
		$grid->setAdd(    $this->datasis->sidapuede('HPAQ','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('HPAQ','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('HPAQ','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('HPAQ','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: hpaqadd, editfunc: hpaqedit, delfunc: hpaqdel, viewfunc: hpaqshow");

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
		$hpaq   = $this->datasis->damereg('SELECT * FROM hpaq WHERE id='.$id);
		$sinvofer = $this->datasis->dameareg('SELECT * FROM sinvofer WHERE lista="'.$hpaq['numero'].'"');

		$mdias = array('1'=>'Domingo', '2'=>'Lunes', '3'=>'Martes', '4'=>'Miercoles', '5'=>'Jueves', '6'=>'Viernes', '7'=>'Sabado');

		if ( empty($sinvofer) ){
			echo 'No tiene Ofertas';
		} else {
			$salida = '<table>';
			foreach ( $sinvofer AS $mero ){
				$salida .= '<tr><td>'.$mdias[$mero['dia']].'</td><td>Precio: '.$mero['precio'].'</td>';
				$salida .= '<td><a href="'.site_url('hospitalidad/hpaq/eliofer/'.$mero['id']).'">Eliminar</a></td></tr>';
			} 
			$salida .= '</table>';
			echo $salida;
		}
	}

	function eliofer($id=0){
		redirect('hospitalidad/hpaq');
	}


	/**
	* Busca la data en el Servidor por json
	*/
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('hpaq');

		$response   = $grid->getData('hpaq', array(array()), array(), false, $mWHERE, 'id','desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM hpaq WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('hpaq', $data);
					echo "Registro Agregado";

					logusu('HPAQ',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM hpaq WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM hpaq WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE hpaq SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("hpaq", $data);
				logusu('HPAQ',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('hpaq', $data);
				logusu('HPAQ',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM hpaq WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM hpaq WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM hpaq WHERE id=$id ");
				logusu('HPAQ',"Registro ????? ELIMINADO");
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

/*
		$grid->addField('modo');
		$grid->label('Modo');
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
*/

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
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
			$id = $this->datasis->dameval("SELECT MAX(id) FROM hpaq");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM hpaq WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM ithpaq WHERE numero='$numero' ";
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
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('hpaq');

		$do->rel_one_to_many('ithpaq','ithpaq','numero');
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
		//$edit->fecha->mode = 'autohide';
		$edit->fecha->size = 12;
		$edit->fecha->calendar=false;

		$edit->vence = new DateonlyField('Vence', 'vence', 'd/m/Y');
		$edit->vence->insertValue = date('Y-m-d');
		$edit->vence->rule = 'required';
		//$edit->vence->mode = 'autohide';
		$edit->vence->size = 12;
		$edit->vence->calendar=false;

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


		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		//**************************************************************
		// Detalle
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->db_name='codigo';
		$edit->codigo->rule = 'trim|required';
		$edit->codigo->rel_id='ithpaq';
		$edit->codigo->maxlength=15;
		$edit->codigo->size     =15;

		$edit->descrip = new inputField('Descripci&oacute;n', 'descrip_<#i#>');
		$edit->descrip->db_name  = 'descrip';
		$edit->descrip->type     = 'inputhidden';
		$edit->descrip->rel_id   = 'ithpaq';
		$edit->descrip->maxlength= 45;
		$edit->descrip->size     = 40;

		$edit->cantidad = new inputField('Cantidad', 'cantidad_<#i#>');
		$edit->cantidad->db_name  ='cantidad';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->rel_id   ='ithpaq';
		$edit->cantidad->rule     ='numeric|required';
		$edit->cantidad->maxlength=10;
		$edit->cantidad->autocomplete=false;
		$edit->cantidad->size     =7;

		$edit->porcent = new inputField('Porcentaje', 'porcent_<#i#>');
		$edit->porcent->db_name   = 'porcent';
		$edit->porcent->css_class = 'inputnum';
		$edit->porcent->rel_id    = 'ithpaq';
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
			$this->load->view('view_hpaq', $conten);
		}
	}


	function _pre_insert($do){
		$cana = $do->count_rel('ithpaq');
		$numero  = $this->datasis->fprox_numero('nhpaq');
		$do->set('numero' , $numero );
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
		logusu($do->table,"$this->tits $primary CREADA");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"$this->tits $primary MODIFICADA");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"$this->tits $primary ELIMINADA");
	}

	//******************************************************************
	//
	function instalar(){
		if (!$this->db->table_exists('hpaq')) {
			$mSQL="
			CREATE TABLE hpaq (
				numero  VARCHAR(8)  NOT NULL DEFAULT '',
				titulo  VARCHAR(50) NOT NULL DEFAULT '',
				fecha   DATE            NULL DEFAULT NULL,
				totals  DECIMAL(12,2)   NULL DEFAULT NULL,
				iva     DECIMAL(12,2)   NULL DEFAULT NULL,
				totalg  DECIMAL(12,2)   NULL DEFAULT NULL,
				observa TEXT            NULL DEFAULT NULL,
				peso    DECIMAL(12,2)   NULL DEFAULT NULL,
				vence   DATE            NULL DEFAULT NULL,
				usuario CHAR(12)        NULL DEFAULT NULL,
				id      INT(11)     NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX numero (numero)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('hpaq');
		//if(!in_array('<#campo#>',$campos)){ }

		if (!$this->db->table_exists('ithpaq')) {
			$mSQL="
			CREATE TABLE ithpaq (
				numero    VARCHAR(8)        NULL DEFAULT NULL,
				codigo    VARCHAR(15)       NULL DEFAULT NULL,
				descrip   VARCHAR(40)       NULL DEFAULT NULL,
				cantidad  DECIMAL(10,3)     NULL DEFAULT NULL,
				porcent   DECIMAL(12,3) NOT NULL DEFAULT '0.000' COMMENT 'Porcentaje o valor adicional',
				id        INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX numero (numero, codigo)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('ithpaq');
		if(!in_array('porcent', $campos)) $this->db->query("ALTER TABLE ithpaq ADD COLUMN porcent DECIMAL(12,3) NULL DEFAULT '0' NOT NULL COMMENT 'Porcentaje o valor adicional'");
		//if(!in_array('<#campo#>',$campos)){ }
	}
}


