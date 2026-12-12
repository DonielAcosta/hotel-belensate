<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Rifa extends Controller {
	var $mModulo = 'RIFA';
	var $titp    = 'RIFAS Y SORTEOS';
	var $tits    = 'RIFAS Y SORTEOS';
	var $url     = 'ventas/rifa/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'RIFA', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'175','titulo'=>'Rifas y sorteos','mensaje'=>'Rifas y Sorteos','panel'=>'MERCADEO','ejecutar'=>'ventas/rifa','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array('id'=>'bcalcula', 'img'=>'images/engrana.png', 'alt'=>'Genera Cupones',      'label'=>'Genera Cupones'));
		$grid->wbotonadd(array('id'=>'bcorreos', 'img'=>'images/e_mail.png',  'alt'=>'Envia Correos',       'label'=>'Enviar Correos'));
		$grid->wbotonadd(array('id'=>'bfallas',  'img'=>'images/e_mail.png',  'alt'=>'Envia Correos falla', 'label'=>'Correos por falla'));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita','title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,'title'=>'Mostrar Registro'),
			array('id'=>'fborra','title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('RIFA', 'JQ');
		$param['otros']       = $this->datasis->otros('RIFA', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('rifa', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'rifa', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'rifa', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('rifa', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '550', '750' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		// Calcula los cupones
		$bodyscript .= '
		$("#bcalcula").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mgenera ={
					state0: {
						html: "<h1>Desea generar cupones?</h1>",
						buttons: { Generar: 1, Incremental: 2, Cancelar: 0 },
						submit: function(e,v,m,f){
							if(v==1){
								$.prompt.goToState(\'state2\');
								$.post("'.site_url($this->url.'/calcupones').'/"+id+"/N", function(data){
									$.prompt.goToState(\'state1\');
									try{
										var json = JSON.parse(data);
										$(\'#in_prome2\').text(json.msj);
									}catch(e){
										$(\'#in_prome2\').text("No se pudo agregar el registro");
									}
								});
								return false;
							}else if( v==2){
								$.prompt.goToState(\'state2\');
								$.post("'.site_url($this->url.'/calcupones').'/"+id+"/S", function(data){
									$.prompt.goToState(\'state1\');
									try{
										var json = JSON.parse(data);
										$(\'#in_prome2\').text(json.mensaje);
									}catch(e){
										$(\'#in_prome2\').text("No se pudo agregar el registro");
									}
								});
								return false;
							}
						}
					},
					state1: {
						html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
						focus: 1, buttons: { Ok:true },
						submit: function(e,v,m,f){return true;}
					},
					state2: {
						html: "<h1>Generando cupones</h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
						buttons: {},
						submit: function(e,v,m,f){ return false; }
					}
				};
				$.prompt(mgenera);
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});
		';

		// Envia Correos
		$bodyscript .= '
		$("#bcorreos").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mcorreos ={
					state0: {
						html: "<h1>Enviar correos?</h1><p>Si selecciona <b>Enviar</b> se enviaran correos a todos los clientes que tengan cupones acreditados,<br/><center><b style=\'color:red\'>UTILICE ESTA OPCION CON CAUTELA!!</b></center></p>",
						buttons: { Enviar: true, Cancelar: false },
						submit: function(e,v,m,f){
							if(v){
								$.prompt.goToState(\'state2\');
								$.post("'.site_url($this->url.'/notirifa').'/"+id, function(data){
									$.prompt.goToState(\'state1\');
									try{
										var json = JSON.parse(data);
										$(\'#in_prome2\').text(json.msj);
									}catch(e){
										$(\'#in_prome2\').text("No se pudo enviar");
									}
								});
								return false;
							}
						}
					},
					state1: {
						html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
						focus: 1, buttons: { Ok:true },
						submit: function(e,v,m,f){return true;}
					},
					state2: {
						html: "<h1>Enviando Correos</h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
						buttons: {},
						submit: function(e,v,m,f){ return false; }
					}
				};
				$.prompt(mcorreos);
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});
		';


		// Envia Correos
		$bodyscript .= '
		$("#bfallas").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mcorreos ={
					state0: {
						html: "<h1>Enviar correos por falla?</h1><p>Si selecciona <b>Enviar</b> se enviaran correos a todos los clientes que tengan cupones acreditados,<br/><center><b style=\'color:red\'>UTILICE ESTA OPCION CON CAUTELA!!</b></center></p>",
						buttons: { Enviar: true, Cancelar: false },
						submit: function(e,v,m,f){
							if(v){
								$.prompt.goToState(\'state2\');
								$.post("'.site_url($this->url.'/notifalla').'/"+id, function(data){
									$.prompt.goToState(\'state1\');
									try{
										var json = JSON.parse(data);
										$(\'#in_prome2\').text(json.msj);
									}catch(e){
										$(\'#in_prome2\').text("No se pudo enviar");
									}
								});
								return false;
							}
						}
					},
					state1: {
						html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
						focus: 1, buttons: { Ok:true },
						submit: function(e,v,m,f){return true;}
					},
					state2: {
						html: "<h1>Generando cupones</h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
						buttons: {},
						submit: function(e,v,m,f){ return false; }
					}
				};
				$.prompt(mcorreos);
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});
		';


		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Calculo de cupones
	function calcupones($id,$inc='N'){
		$id  = intval($id);

		$rt   = array('status' => 'B', 'mensaje' => 'Error', 'pk'=>'');
		$rifa = $this->datasis->damereg('SELECT * FROM rifa WHERE id='.$id);

		$sql      = $rifa['consulta'];
		$desde    = $rifa['desde'];    //{DESDE}
		$hasta    = $rifa['hasta'];    //{HASTA}
		$unidades = $rifa['unidades']; //{UNIDADES}
		$proveed  = $rifa['proveed'];  //{PROVEED}

		$n = 1;
		// Si no es incremental 
		if ($inc == 'S'){
			$desde = $this->datasis->dameval('SELECT ADDDATE(MAX(fecha), INTERVAL 1 DAY) fecha FROM cupones WHERE rifa='.$id);
			$n     = $this->datasis->dameval('SELECT max(numero)+1 FROM cupones WHERE rifa='.$id);
		}else{
			$this->db->query('DELETE FROM cupones WHERE rifa='.$id);
		}

		if(empty($desde)) $desde    = $rifa['desde'];
		
		#die('Incremental '.$inc.' Desde '.$desde.' Hasta '.$hasta);

		if ($desde>$hasta){
			$rt['mensaje'] = 'Fechas incorrectas; Desde '.$desde.' Hasta '.$hasta;
			echo json_encode($rt);
			return;
		}

		$i = 1; // {IIII}
		$sigue = true;
		while ($sigue) {
			$mSQL     = $sql;
			$mSQL = str_replace('{DESDE}',$desde,$mSQL);
			$mSQL = str_replace('{HASTA}',$hasta,$mSQL);
			$mSQL = str_replace('{IIII}', $i,$mSQL);
			$mSQL = str_replace('{UNIDADES}',$unidades,$mSQL);
			$mSQL = str_replace('{PROVEED}',$proveed,$mSQL);

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$data = array(
						'rifa'    => $id,
						'numero'  => str_pad($n,8,'0',STR_PAD_LEFT),
						'cliente' => $row->cod_cli,
						'fecha'   => date('Y-m-d')
					);
					$this->db->insert('cupones',$data);
					$n++;
				}
			} else { 
				$sigue=false;
			}
			$query->free_result();
			$i++; 
		}
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Cupones generados '.$n,
			'pk'      => ''
		);
		echo json_encode($rt);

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
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

/*
		$grid->addField('descripcion');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));
*/

		$grid->addField('desde');
		$grid->label('Desde');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hasta');
		$grid->label('Hasta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

/*
		$grid->addField('condicion');
		$grid->label('Condicion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));
*/

		$grid->addField('unidades');
		$grid->label('Unidades');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('fsorteo');
		$grid->label('Fsorteo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('premio1');
		$grid->label('Premio1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('premio2');
		$grid->label('Premio2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('premio3');
		$grid->label('Premio3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('premio4');
		$grid->label('Premio4');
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
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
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


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('RIFA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('RIFA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('RIFA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('RIFA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: rifaadd, editfunc: rifaedit, delfunc: rifadel, viewfunc: rifashow");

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
		$mWHERE = $grid->geneTopWhere('rifa');

		$response   = $grid->getData('rifa', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM rifa WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('rifa', $data);
					echo "Registro Agregado";

					logusu('RIFA',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM rifa WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM rifa WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE rifa SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("rifa", $data);
				logusu('RIFA',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('rifa', $data);
				logusu('RIFA',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM rifa WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM rifa WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM rifa WHERE id=$id ");
				logusu('RIFA',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}


	//******************************************************************
	// Notificar por Correo 
	function notirifa($id){
		$rifa = intval($id);
		$rt=array(
			'status' => 'B',
			'msj'=> 'Error'
		);
		$mSQL = 'SELECT cliente, GROUP_CONCAT(MID(numero,4,5)) numeros FROM cupones WHERE rifa='.$rifa.' GROUP BY cliente';
		$rifa = $this->datasis->damereg('SELECT * FROM rifa WHERE id='.$rifa);
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0 ){
			foreach ($query->result() as $itrow){
				$scli = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$this->db->escape($itrow->cliente));
				if (empty($scli)) continue;

				$email = $scli['email'];
				$email = strtolower($scli['email']);
				//$email = 'datasql@gmail.com';
				if(empty($email)){ 
					$data = array('cliente'=>$itrow->cliente,'correo'=>$email,'log'=>'CLIENTE SIN CORREO');
					$this->db->insert('rifalog', $data  );
					continue;
				}
				$salida = $rifa['descripcion'];   //$this->datasis->formato('RIFANOTI',$pfac['id']);
				if ($salida == '' ) continue;
				$salida = str_replace('<#nombre#>',$scli['nombre'],$salida);
				$salida = str_replace('<#cupones#>',$itrow->numeros,$salida);
				
				$titulo = $this->datasis->traevalor('TITULO1');

				$ccorreo = $this->datasis->damereg('SELECT * FROM ccorreo WHERE id='.$rifa['correo']);
				$user = $ccorreo['correo'];                  //'info@drocerca.com';
				$from = $rifa['nombre'].' <'.$user.'>';      //'Rifa Drocerca  <'.$user.'>';
				$pass = $ccorreo['clave'];                   //'6Y1Y7]onzza&';

				$ret = $this->datasis->correoenv( $from, $user, $pass, $email, 'Cupones de participacion en los sorteos', $salida, 'html' );	

				$data = array('rifa'=>$rifa['id'],'cliente'=>$itrow->cliente,'correo'=>$email,'log'=>$salida);
				$this->db->insert('rifalog', $data  );
			}
			$rt=array('status'=>'A', 'msj'=> 'Correos enviados');
		} else 
			$rt=array('status'=>'B', 'msj'=> 'No se encontraron cupones');

		echo json_encode($rt);
	}

	//******************************************************************
	// Notificar por Correo
	function notifalla($id){
		$rifa = intval($id);
		$rt=array(
			'status' => 'B',
			'msj'=> 'Error'
		);

		$rifa = $this->datasis->damereg('SELECT * FROM rifa WHERE id='.$rifa);
		$query = $this->db->query($rifa['consulta']);
		if ($query->num_rows() > 0 ){
			foreach ($query->result() as $itrow){
				$scli = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$this->db->escape($itrow->cliente));
				if (empty($scli)) continue;

				$email = strtolower($scli['email']);
				//$email = 'datasql@gmail.com';
				if(empty($email)){ 
					$data = array('rifa'=>$rifa['id'], 'cliente'=>$itrow->cliente,'correo'=>$email,'log'=>'CLIENTE SIN CORREO');
					$this->db->insert('rifalog', $data  );
					continue;
				}

				$salida = $rifa['descripcion'];   //$this->datasis->formato('RIFANOTI',$pfac['id']);
				if ($salida == '' ) continue;
				$salida = str_replace('<#nombre#>',$scli['nombre'],$salida);
				$salida = str_replace('<#cupones#>',$itrow->numeros,$salida);
				
				$titulo = $this->datasis->traevalor('TITULO1');

				$ccorreo = $this->datasis->damereg('SELECT * FROM ccorreo WHERE id='.$rifa['correo']);
				$user = $ccorreo['correo'];              //'info@drocerca.com';
				$from = $rifa['nombre'].' <'.$user.'>';  //'Rifa Drocerca  <'.$user.'>';
				$pass = $ccorreo['clave'];               //'6Y1Y7]onzza&';

				//$ret = $this->datasis->correoenv( $from, $user, $pass, $email, 'Cupones de participacion en los sorteos', $salida, 'html' );	

				$data = array('rifa'=>$rifa['id'], 'cliente'=>$itrow->cliente,'correo'=>$email,'log'=>$salida);
				$this->db->insert('rifalog', $data  );
			}
			$rt=array('status'=>'A', 'msj'=> 'Correos enviados');
		} else 
			$rt=array('status'=>'B', 'msj'=> 'No se encontraron cupones');

		echo json_encode($rt);
	}


	//******************************************************************
	// Arregla desastre
	function arregla(){
		$mSQL = '
			SELECT cliente, SUM(cana) cana, SUM(canab) canab, SUM(cana)-SUM(canab) dif
			FROM (
				SELECT cliente, COUNT(*) cana, 0 canab
				FROM cupones a
				GROUP BY cliente
				UNION ALL
				SELECT cliente, 0 cana, COUNT(*) canab
				FROM cuponesb 
				GROUP BY cliente
				ORDER BY cliente
			) jeje
			GROUP BY cliente
			HAVING dif > 0
		';
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$cliente = $row->cliente;
				$dif     = $row->dif;
				if ( $dif > 0 ){  // Anular cupon
					$this->db->query('UPDATE cupones SET estatus="N", motivo="Error en el calculo" WHERE cliente="'.$cliente.'" LIMIT '.$dif);
				}
			}
		}
		$query->free_result();

		$maxnum = $this->datasis->dameval('SELECT MAX(numero)+0 FROM cupones');
		$sigue = true;
		$i = 0;
		while ($sigue) {
			$mSQL = '
				SELECT cliente, SUM(cana) cana, SUM(canab) canab, SUM(cana)+'.$i.'-SUM(canab) dif
				FROM (
					SELECT cliente, COUNT(*) cana, 0 canab
					FROM cupones a
					GROUP BY cliente
					UNION ALL
					SELECT cliente, 0 cana, COUNT(*) canab
					FROM cuponesb 
					GROUP BY cliente
					ORDER BY cliente
				) jeje
				GROUP BY cliente
				HAVING dif < 0
			';

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach ($query->result() as $row){
					$cliente = $row->cliente;
					$dif     = $row->dif;
					if ( $dif < 0 ){  // Agrega cupon
						$maxnum++;
						$this->db->query('INSERT INTO cupones SET cliente="'.$cliente.'", numero=LPAD('.$maxnum.',8,"0"), motivo="Cupon faltante" ');
					}
				}
			} else 
				$sigue = false;
			$i++;
		}
	}

	//******************************************************************
	// Edicion 
	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#desde").datepicker({dateFormat:"dd/mm/yy"});
			$("#hasta").datepicker({dateFormat:"dd/mm/yy"});
			$("#fsorteo").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'rifa');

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

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule      = '';
		$edit->nombre->size      = 42;
		$edit->nombre->maxlength = 50;

		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->rule = 'required';
		$edit->tipo->options(array('R'=>'Rifa o Sorteo','M'=>'Mensajes Masivos'));
		$edit->tipo->style='width:110px';

		$edit->descripcion = new textareaField('Descripcion','descripcion');
		$edit->descripcion->rule='';
		$edit->descripcion->cols = 108;
		$edit->descripcion->rows = 24;

		$edit->desde = new dateonlyField('Desde','desde');
		$edit->desde->rule='chfecha';
		$edit->desde->calendar=false;
		$edit->desde->size =10;
		$edit->desde->maxlength =8;

		$edit->hasta = new dateonlyField('Hasta','hasta');
		$edit->hasta->rule='chfecha';
		$edit->hasta->calendar=false;
		$edit->hasta->size =10;
		$edit->hasta->maxlength =8;

		$edit->unidades = new inputField('Unid. X Cup&oacute;n','unidades');
		$edit->unidades->rule = 'integer';
		$edit->unidades->css_class='inputonlynum';
		$edit->unidades->size = 10;
		$edit->unidades->maxlength =11;

		$edit->proveed = new dropdownField('Proveedor', 'proveed');
		$edit->proveed->style = 'width:400px;';
		$edit->proveed->style = 'width:210px;';
		$edit->proveed->option('','Seleccione un Proveedor');
		$edit->proveed->options("SELECT proveed,CONCAT_WS(' ',proveed,nombre) AS descrip FROM sprv ORDER BY proveed");

		$edit->consulta = new textareaField('Consulta','consulta');
		$edit->consulta->rule='';
		$edit->consulta->cols = 108;
		$edit->consulta->rows = 24;

		$edit->fsorteo = new dateonlyField('Fecha del sorteo','fsorteo');
		$edit->fsorteo->rule='chfecha';
		$edit->fsorteo->calendar=false;
		$edit->fsorteo->size =10;
		$edit->fsorteo->maxlength =8;

		$edit->correo = new dropdownField ('Correo Saliente', 'correo');
		$edit->correo->option('','Seleccione un Correo');
		$edit->correo->options('SELECT id, correo FROM ccorreo ORDER BY correo');
		$edit->correo->style = 'width:200px;';

		$edit->premio1 = new inputField('1er Ganador','premio1');
		$edit->premio1->rule='';
		$edit->premio1->size =13;
		$edit->premio1->maxlength =8;

		$edit->premio2 = new inputField('2do Ganador','premio2');
		$edit->premio2->rule = '';
		$edit->premio2->size = 13;
		$edit->premio2->maxlength =8;

		$edit->premio3 = new inputField('3er Ganador','premio3');
		$edit->premio3->rule = '';
		$edit->premio3->size = 13;
		$edit->premio3->maxlength =8;

		$edit->premio4 = new inputField('4to Ganador','premio4');
		$edit->premio4->rule = '';
		$edit->premio4->size = 13;
		$edit->premio4->maxlength =8;

		$edit->premio5 = new inputField('5to Ganador','premio5');
		$edit->premio5->rule = '';
		$edit->premio5->size = 13;
		$edit->premio5->maxlength = 8;

		$edit->premio6 = new inputField('6to Ganador','premio6');
		$edit->premio6->rule='';
		$edit->premio6->size =13;
		$edit->premio6->maxlength = 8;

		$edit->loteria = new inputField('Loteria','loteria');
		$edit->loteria->rule = '';
		$edit->loteria->size = 32;
		$edit->loteria->maxlength =200;

		$edit->loteurl = new inputField('Direccion URL','loteria');
		$edit->loteurl->rule = '';
		$edit->loteurl->size = 32;
		$edit->loteurl->maxlength =200;

		$edit->condiciones = new textareaField('Condiciones de la rifa','condiciones');
		$edit->condiciones->rule = '';
		$edit->condiciones->cols = 108;
		$edit->condiciones->rows =  5;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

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
			$data['content']  =  $this->load->view('view_rifa', $conten, false);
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
		if (!$this->db->table_exists('rifa')) {
			$mSQL="
			CREATE TABLE rifa (
				id          INT(11) NOT  NULL AUTO_INCREMENT,
				nombre      VARCHAR(20)  DEFAULT NULL,
				descrip     TEXT         DEFAULT NULL,
				desde       DATE         DEFAULT NULL COMMENT 'Inicio',
				hasta       DATE         DEFAULT NULL COMMENT 'Final',
				consulta    TEXT         DEFAULT NULL COMMENT 'SQL',
				unidades    INT(11)      DEFAULT NULL COMMENT 'Unidades por Cupon',
				fsorteo     DATE         DEFAULT NULL COMMENT 'Fecha del sorteo',
				premio1     VARCHAR(8)   DEFAULT NULL COMMENT 'Primer premio',
				premio2     VARCHAR(8)   DEFAULT NULL COMMENT 'Segundo premio',
				premio3     VARCHAR(8)   DEFAULT NULL COMMENT 'Tercer premio',
				premio4     VARCHAR(8)   DEFAULT NULL COMMENT 'Cuarto premio',
				loteria     VARCHAR(100) NULL DEFAULT NULL,
				loteurl     VARCHAR(100) NULL DEFAULT NULL,
				proveed     VARCHAR(5)   NULL DEFAULT NULL COMMENT 'Proveedor',
				condiciones TEXT         NULL DEFAULT NULL,
				tipo        VARCHAR(1)   DEFAULT 'P'  COMMENT 'Primarios y Adicionales',
				correo      INT(11)      DEFAULT NULL COMMENT 'Correo de ccorreo',
				usuario     VARCHAR(12)  DEFAULT NULL,
				hora        VARCHAR(8)   DEFAULT NULL,
				estampa     DATE         DEFAULT NULL,
			PRIMARY KEY (id)
			) ENGINE=MyISAM  
			ROW_FORMAT=DYNAMIC 
			COMMENT='Rifas y Sorteos'
			";
			$this->db->query($mSQL);
		}
		$campos2 = $this->db->list_fields('rifa');
		if(!in_array('condiciones', $campos2)) $this->db->query("ALTER TABLE rifa ADD COLUMN condiciones TEXT         NULL DEFAULT NULL");
		if(!in_array('loteria',     $campos2)) $this->db->query("ALTER TABLE rifa ADD COLUMN loteria     VARCHAR(100) NULL DEFAULT NULL");
		if(!in_array('loteurl',     $campos2)) $this->db->query("ALTER TABLE rifa ADD COLUMN loteurl     VARCHAR(100) NULL DEFAULT NULL");
		if(!in_array('proveed',     $campos2)) $this->db->query("ALTER TABLE rifa ADD COLUMN proveed     VARCHAR(5)   NULL DEFAULT NULL");
		if(!in_array('correo',      $campos2)) $this->db->query("ALTER TABLE rifa ADD COLUMN correo      INT(11)      NULL DEFAULT NULL");

		if (!$this->db->table_exists('cupones')) {
			$mSQL="
			CREATE TABLE cupones (
				numero   VARCHAR(8) NULL DEFAULT NULL COMMENT 'Numero de cupon',
				cliente  VARCHAR(5) NULL DEFAULT NULL COMMENT 'Cliente',
				fecha    DATE NULL DEFAULT NULL,
				rifa     INT(11) NULL DEFAULT NULL COMMENT 'Id de la rifa',
				id       INT(11) NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			INDEX `Rifa` (rifa)
			)
			COMMENT='Cupones para rifa'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('cupones');
		//if(!in_array('<#campo#>',$campos)){ }

		if (!$this->db->table_exists('rifalog')) {
			$mSQL="
			CREATE TABLE rifalog (
				rifa    INT(11)     NULL DEFAULT NULL,
				fecha   TIMESTAMP   NULL DEFAULT current_timestamp(),
				cliente VARCHAR(5)  NULL DEFAULT NULL,
				correo  VARCHAR(50) NULL DEFAULT NULL,
				log     TEXT        NULL DEFAULT NULL,
				id      INT(11)     NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			)
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC
			";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('rifalog');
		if(!in_array('rifa', $campos)) $this->db->query('ALTER TABLE rifalog ADD COLUMN rifa INT(11) NULL DEFAULT NULL COMMENT "Id de Rifa"');

	}
}

