<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Invfel extends Controller {
	var $mModulo = 'INVFEL';
	var $titp    = 'INVENTARIO EN LINEA';
	var $tits    = 'INVENTARIO EN LINEA';
	var $url     = 'inventario/invfel/';

	function Invfel(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'INVFEL', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'336','titulo'=>'Inventario Fisico en linea','mensaje'=>'Inventario Fisico en Linea','panel'=>'TRANSACCIONES','ejecutar'=>'inventario/invfel','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array('id'=>'bnuevo',   'img'=>'images/engrana.png',  'alt' =>'Comenzar un Inventario', 'label'=>'Inventario Nuevo',  'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'bconteo',  'img'=>'images/engrana.png',  'alt' =>'Registrar Conteo',       'label'=>'Registrar Conteo',  'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'bcerrar',  'img'=>'images/engrana.png',  'alt' =>'Cerrar Inventario',      'label'=>'Cerrar Inventario', 'tema'=>'anexos'));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'),
			array('id'=>'fconteo', 'title'=>'Introducir Conteo')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('INVFEL', 'JQ');
		$param['otros']       = $this->datasis->otros('INVFEL', 'JQ');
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
	function bodyscript($grid0){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('invfel', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'invfel', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'invfel', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('invfel', $ngrid, $this->url );

		$bodyscript.='
		function ffpross(){
			if($("#df1").length){
				var murl = $("#df1").attr("action");
				$.ajax({
					type: "POST", dataType: "text", async: false,
					url: murl,
					data: $("#df1").serialize(),
					success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if(json.status == "A"){
									tablaprev();
									fclear();
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}else{
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fconteo").html(r);
							}

						}
				});
			}
		};

		$(document).keypress(function(e){
			if(e.which == 13){
				var focused = $(":focus");
				if(focused.prop("id")!="codigo"){
					ffpross();
				}
				e.preventDefault();
			}
		});';



		$bodyscript .= '
		$("#fconteo").dialog({
			autoOpen: false, height: 460, width: 600, modal: true, closeOnEscape: false,
			buttons: {
				"Guardar": function(){ ffpross(); },
				"Cerrar": function() {
					$("#fconteo").html("");
					$(this).dialog("close");
				}
			},
			close: function() {
				$("#fconteo").html("");
			}
		});';

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);
		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		$bodyscript .= '});';

		$bodyscript .= '
		$("#bconteo").click( function(){
			$.post("'.site_url('inventario/invfel/cargacod').'",
			function(data){
				$("#fconteo").html(data);
				$("#fconteo").dialog( "open" );
			});
		});';


		$mSQL = "SELECT ubica, ubides FROM caub WHERE gasto='N' ORDER BY ubica";
		$almas = $this->datasis->llenaopciones($mSQL, false, 'malma');
		$almas = str_replace('"',"'",$almas);
		$bodyscript .= '
		$("#bnuevo").click( function(){
			$.prompt( "<h1>INVENTARIO NUEVO</h1><br><center><table><tr><td>Fecha: </td><td><input type=\'text\' id=\'mfecha\' name=\'mfecha\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'><td/></tr><td>Almacen: </td><td>'.$almas.'</td></tr></table></center>", {
				buttons: { Aplicar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({
							url: "'.site_url('inventario/invfel/nuevoi').'",
							global: false,
							type: "POST",
							data: ({ fecha: f.mfecha, alma: f.malma} ),
							dataType: "text",
							async: false,
							success: function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}
						});
					}
				}
			});
			$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
		});
		';

		$bodyscript .= '
		$("#bcerrar").click( function(){
			$.prompt( "<h1>Cerrar Inventario?</h1><br><input type=\'checkbox\' id=\'desactivar\' name=\'desactivar\' value=\'si\'>Desactivar productos sin existencia?", {
				buttons: { Cerrar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({
							url: "'.site_url('inventario/invfel/cerrari').'",
							data: { desactivar: f.desactivar },
							global: false,
							type: "POST",
							dataType: "text",
							async: false,
							success: function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}
						});
					}
				}
			});
		});
		';

		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	// Inventario Fisico Nuevo
	//
	function nuevoi(){
		$this->load->library('validation');
		$fecha = $this->input->post('fecha');
		if(!$this->validation->chfecha($fecha)){
			echo 'Fecha de entregado invalida';
			return false;
		}

		$alma  = $this->input->post('alma');
		$usuario = $this->secu->usuario();
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM invfel');
		if($hay > 0){
			echo 'Ya existe un inventario ya creado';
			return false;
		}

		$usr   = $this->secu->usuario();
		$dbusr   = $this->db->escape($usr);
		$dbalma  = $this->db->escape($alma);
		$dbfecha = $this->db->escape(human_to_dbdate($fecha));

		$mSQL = "
		INSERT INTO invfel ( codigo, fecha, alma, precio, existen, anterior, parcial, tipo, usuario, ubica)
		SELECT a.codigo, ${dbfecha} fecha, ${dbalma} alma, COALESCE(b.base1,0) precio, 0 existen, a.existen anterior, 0 parcial,'I' tipo, ${dbusr} usuario,'****' ubica
		FROM itsinv a JOIN sinv b ON a.codigo=b.codigo
		WHERE MID(b.tipo,1,1) IN ('A') AND a.alma = ${dbalma}";
		$this->db->query($mSQL);

		logusu('invfel',"Inventario Fisico en linea CREADO, Almacen: ${alma} Fecha: ${fecha}");
		echo 'Nuevo inventario creado';
	}

	//******************************************************************
	// Cerrar Inventario Fisico
	//
	function cerrari(){
		$desactivar = $this->input->post('desactivar');

		$rowval = $this->datasis->damerow("SELECT GROUP_CONCAT( DISTINCT alma) AS alma, COUNT(DISTINCT codigo) AS cana, GROUP_CONCAT( DISTINCT fecha) AS fecha  FROM invfel WHERE tipo='P'");
		if(empty($rowval)){
			echo 'No hay ningun inventario creado';
			return false;
		}
		$alma   = $rowval['alma'];
		$dbalma = $this->db->escape($alma);
		$fecha  = $rowval['fecha'];
		$coun   = intval($rowval['cana']);
		$dbfecha= $this->db->escape($fecha);

		if($coun<=0){
			echo 'No hay conteo registrado';
			return false;
		}

		//Actualiza las cantidades
		$query = $this->db->query("SELECT codigo,SUM(COALESCE(anterior,0)) AS anterior, SUM(COALESCE(parcial,0)) AS contado, SUM(tipo IS NOT NULL AND tipo='P') AS ban FROM invfel GROUP BY codigo");
		foreach($query->result() as $row){
			$ban = intval($row->ban);
			if($ban==0){
				continue;
			}
			$chinnfis=0;

			//Chequea que no tenga otros inventarios fisicos posteriores
			$dbitcodigo=$this->db->escape($row->codigo);
			$mSQL="SELECT COUNT(*) AS cana
				FROM stra   AS a
				JOIN itstra AS b ON a.numero=b.numero
				WHERE a.envia='INFI' AND a.recibe=${dbalma} AND b.codigo=${dbitcodigo} AND a.fecha>${dbfecha}";
			$chinnfis+=intval($this->datasis->dameval($mSQL));

			$mSQL="SELECT COUNT(*) AS cana
				FROM invfel a
				WHERE codigo=${dbitcodigo} AND a.fecha>${dbfecha}";
			$chinnfis+=intval($this->datasis->dameval($mSQL));

			if($chinnfis==0){
				$itcana = floatval($row->contado-$row->anterior);
				$this->datasis->sinvcarga($row->codigo,$alma,$itcana);
			}
		}
		//Fin de la actualizacion de cantidades

		$mSQL = 'INSERT INTO invfelr (codigo, fecha, alma, precio, existen, anterior, parcial, tipo, usuario, ubica)
		SELECT codigo, fecha, alma, precio, existen, anterior, parcial, tipo, usuario, ubica FROM invfel';
		$this->db->query($mSQL);

		// Desactiva sin existencia
		if ($desactivar == 'si' ){
			$mSQL = 'UPDATE sinv a SET existen = (SELECT sum(b.parcial) FROM invfel b WHERE b.codigo=a.codigo )';
			$this->db->query($mSQL);
			$mSQL = 'UPDATE sinv a SET activo="N" WHERE existen = 0';
			$this->db->query($mSQL);
		}

		$this->db->query('TRUNCATE invfel');

		logusu('invfel',"Inventario Fisico en linea CERRADO, Almacen: ${alma} Fecha: ${fecha} Productos contados: ${coun}");
		echo 'Nuevo inventario cerrado';
	}

	//******************************************************************
	//
	function cargacod(){
		$this->rapyd->load('dataform');
		$form = new DataForm('inventario/invfel/cargacod/process');

		$form->almacen = new dropdownField('Almacen', 'almacen');
		$form->almacen->options('SELECT ubica, CONCAT(ubides," (",ubica,")") FROM caub WHERE invfis<>"S" AND gasto="N" ORDER BY ubides');
		$form->almacen->style='width:200px;';

		$form->tipo = new checkboxField('Tipo', 'tipo', 'F','P');

		$form->codigo = new inputField('C&oacute;digo', 'codigo');
		$form->codigo->rule = 'trim|existesinv|required|max_length[15]';
		$form->codigo->size=13;

		$dbusr = $this->db->escape($this->secu->usuario());
		$mSQL = "SELECT ubica FROM invfel WHERE usuario=${dbusr} AND tipo='P' ORDER BY fhora DESC LIMIT 1";
		$ubica = $this->datasis->dameval($mSQL);

		$form->ubica = new inputField('Ubicaci&oacute;n', 'ubica');
		$form->ubica->rule = 'trim|required|max_length[10]|callback_chubica';
		$form->ubica->size = 6;
		if(!empty($ubica)) $form->ubica->insertValue = $ubica;

		$form->conteo = new inputField('Conteo','conteo');
		$form->conteo->size=13;
		$form->conteo->rule = 'required|numeric';
		$form->conteo->css_class='inputonlynum';
		$form->conteo->style='background:#F5F6CE;';

		$form->build_form();

		if($form->on_success()){
			$rt = array();
			$mWHERE = ' WHERE codigo='.$this->db->escape($form->codigo->newValue);
			$inv = $this->datasis->damerow('SELECT * FROM sinv '.$mWHERE);
			if(!empty($inv)){
				//Busca si ya existe
				$mWHERE = ' WHERE codigo='.$this->db->escape($form->codigo->newValue).' AND ubica='.$this->db->escape($form->ubica->newValue);
				$reg  = $this->datasis->damerow('SELECT fecha, alma FROM invfel WHERE ubica="****" LIMIT 1');
				$esta = $this->datasis->dameval('SELECT count(*) FROM invfel '.$mWHERE );
				if ( $esta == 0) {
					if(!empty($reg)){
						$data = array(
							'codigo'   => $form->codigo->newValue,
							'fecha'    => $reg['fecha'],
							'parcial'  => $form->conteo->newValue,
							'alma'     => $reg['alma'],
							'tipo'     => 'P',
							'usuario'  => $this->secu->usuario(),
							'ubica'    => $form->ubica->newValue
						);
						$mSQL = $this->db->insert_string('invfel', $data);
						$ban  = $this->db->simple_query($mSQL);
						if($ban){
							$rt=array('status' =>'A','mensaje'=>'Conteo agregado','pk'=>null);
						} else {
							$rt=array('status' =>'B','mensaje'=>'Problema al colocar conteo','pk'=>null);
						}
					} else {
						$rt=array('status' =>'B','mensaje'=>'No existe testigo','pk'=>null);
					}
				} else {
					$mSQL = 'UPDATE invfel SET parcial=parcial+'.$form->conteo->newValue.$mWHERE;
					$ban = $this->db->simple_query($mSQL);
					if($ban){
						$rt=array('status' =>'A','mensaje'=>'Conteo agregado','pk'=>null);
					} else {
						$rt=array('status' =>'B','mensaje'=>'Problema al colocar modificacion de conteo'.$mSQL,'pk'=>null);
					}
				}

			} else {
				$rt=array('status' =>'B','mensaje'=>'Codigo no existe ','pk'=>null);
			}
			echo json_encode($rt);
			return true;
		}

		if($form->on_error()){
			$rt=array(
				'status' =>'B',
				'mensaje'=>preg_replace('/<[^>]*>/', '', $form->error_string),
				'pk'     =>null
			);
			echo json_encode($rt);
			return true;
        }

		if($form->on_show()){
			$data['form'] =&  $form;
			$this->load->view('view_cargacod', $data);
		}
	}

	function tablaprev(){
		$usr  = $this->secu->usuario();
		$salida = $ubica  = '';
		$mSQL = 'SELECT a.codigo, a.ubica, a.parcial, b.descrip FROM invfel a JOIN sinv b ON a.codigo=b.codigo WHERE a.ubica <> "****" AND a.usuario='.$this->db->escape($usr).' ORDER BY fhora DESC';
		$query  = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida = '<table width="100%">';
			$salida .= '<tr>';
			$salida .= '<th>C&oacute;digo</th>';
			$salida .= '<th>Descripci&oacute;n</th>';
			$salida .= '<th>Ubicaci&oacute;n</th>';
			$salida .= '<th>Conteo</th>';
			$salida .= '</tr>';

			foreach ($query->result() as $row){
				$salida .= '<tr>';
				$salida .= '<td>'.$row->codigo.'</td>';
				$salida .= '<td>'.$row->descrip.'</td>';
				$salida .= '<td>'.$row->ubica.'</td>';
				$salida .= '<td align="right">'.$row->parcial.'</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table>';
		}
		echo $salida;
	}

	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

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

		$grid->addField('alma');
		$grid->label('Almac&eacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 55,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));

		$grid->addField('ubica');
		$grid->label('Ubicaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 110,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('parcial');
		$grid->label('Conteo');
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

/*
		$grid->addField('existen');
		$grid->label('Existen');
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


		$grid->addField('anterior');
		$grid->label('Anterior');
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




/*
		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));
*/

		$grid->addField('fhora');
		$grid->label('F.Hora');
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

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('INVFEL','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('INVFEL','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('INVFEL','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('INVFEL','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: invfeladd, editfunc: invfeledit, delfunc: invfeldel, viewfunc: invfelshow');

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
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE   = $grid->geneTopWhere('invfel');
		$mWHERE[] = array('!=','codigo','**TESTIGO**','');
		$response = $grid->getData('invfel', array(array()), array(), false, $mWHERE);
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
				$check = $this->datasis->dameval("SELECT count(*) FROM invfel WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('invfel', $data);
					echo "Registro Agregado";

					logusu('INVFEL',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT ${mcodp} FROM invfel WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM invfel WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE invfel SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("invfel", $data);
				logusu('invfel',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where('id', $id);
				$this->db->update('invfel', $data);
				logusu('invfel',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM invfel WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM invfel WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM invfel WHERE id=${id}");
				logusu('invfel',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	function chubica($ubica){
		if($ubica!='****'){
			$this->validation->set_message('chubica', 'La ubicaci&oacute;n es inv&aacute;lida');
			return true;
		}

		return false;
	}

	//******************************************************************
	// Edicion

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$edit = new DataEdit('', 'invfel');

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
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->precio = new inputField('Precio','precio');
		$edit->precio->rule='numeric';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =19;
		$edit->precio->maxlength =17;

		$edit->existen = new inputField('Existen','existen');
		$edit->existen->rule='numeric';
		$edit->existen->css_class='inputnum';
		$edit->existen->size =19;
		$edit->existen->maxlength =17;

		$edit->anterior = new inputField('Anterior','anterior');
		$edit->anterior->rule='numeric';
		$edit->anterior->css_class='inputnum';
		$edit->anterior->size =19;
		$edit->anterior->maxlength =17;

		$edit->parcial = new inputField('Parcial','parcial');
		$edit->parcial->rule='numeric';
		$edit->parcial->css_class='inputnum';
		$edit->parcial->size =19;
		$edit->parcial->maxlength =17;

		$edit->alma = new inputField('Alma','alma');
		$edit->alma->rule='';
		$edit->alma->size =6;
		$edit->alma->maxlength =4;

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =3;
		$edit->tipo->maxlength =1;

		$edit->fhora = new inputField('Fhora','fhora');
		$edit->fhora->rule='';
		$edit->fhora->size =10;
		$edit->fhora->maxlength =8;

		$edit->usuario = new autoUpdateField('usuario',$this->secu->usuario(),$this->secu->usuario());

		$edit->ubica = new inputField('Ubica','ubica');
		$edit->ubica->rule='';
		$edit->ubica->size =12;
		$edit->ubica->maxlength =10;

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
			//$data['content']  =  $this->load->view('view_invfel', $conten, false);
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
		// Tabla de trabajo
		if (!$this->db->table_exists('invfel')) {
			$mSQL="
			CREATE TABLE invfel (
				codigo   CHAR(15) NOT NULL DEFAULT '',
				fecha    DATE NOT NULL DEFAULT '0000-00-00',
				precio   DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				existen  DECIMAL(17,2) NULL DEFAULT NULL,
				anterior DECIMAL(17,2) NULL DEFAULT NULL,
				parcial  DECIMAL(17,2) NULL DEFAULT NULL,
				alma     CHAR(4) NOT NULL DEFAULT '',
				tipo     CHAR(1) NOT NULL DEFAULT '',
				fhora    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				usuario  CHAR(12) NULL DEFAULT NULL,
				ubica    CHAR(10) NULL DEFAULT NULL,
				id       INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigoubica (codigo, ubica)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('invfel');
//		print_r($campos);
		if(!in_array('id',$campos)){
			$mSQL = '
			ALTER TABLE invfel
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER ubica,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX codigoubica (codigo, ubica),
				ADD PRIMARY KEY (id);
			';
			$this->db->query($mSQL);
		}

		// Tabla de respaldo
		if(!$this->db->table_exists('invfelr')) {
			$mSQL="
			CREATE TABLE `invfelr` (
				codigo   CHAR(15) NOT NULL DEFAULT '',
				fecha    DATE NOT NULL DEFAULT '0000-00-00',
				precio   DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				existen  DECIMAL(17,2) NULL DEFAULT NULL,
				anterior DECIMAL(17,2) NULL DEFAULT NULL,
				parcial  DECIMAL(17,2) NULL DEFAULT NULL,
				alma     CHAR(4) NOT NULL DEFAULT '',
				tipo     CHAR(1) NOT NULL DEFAULT '',
				fhora    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				usuario  CHAR(12) NULL DEFAULT NULL,
				ubica    CHAR(10) NULL DEFAULT NULL,
				id       INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX codigoubica (codigo, tipo, alma, fecha, precio)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('invfelr');
		if(!in_array('id',$campos)){
			$mSQL = '
			ALTER TABLE invfelr
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER ubica,
				DROP PRIMARY KEY,
				ADD INDEX codigoubica (codigo, tipo, alma, fecha, precio),
				ADD PRIMARY KEY (id);
			';
			$this->db->query($mSQL);
		}
	}
}
