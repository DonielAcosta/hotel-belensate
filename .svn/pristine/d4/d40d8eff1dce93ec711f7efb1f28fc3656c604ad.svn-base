<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Prec extends Controller {
	var $mModulo = 'PREC';
	var $titp    = 'TARIFAS DE HABITACIONES';
	var $tits    = 'TARIFAS DE HABITACIONES';
	var $url     = 'hospitalidad/prec/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PREC', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'810','titulo'=>'Precios','mensaje'=>'Lista de Precios','panel'=>'HOTEL','ejecutar'=>'hospitalidad/prec','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"bgene",  "img"=>"images/engrana.png",  "alt" => "Generar Inventario", "label"=>"Instalar"));
		$grid->wbotonadd(array("id"=>"bdupli", "img"=>"images/engrana.png", "alt" => "Crear nueva lista", "label"=>"Crear Lista"));
		$grid->wbotonadd(array("id"=>"belimi", "img"=>"images/engrana.png", "alt" => "Borrar lista", "label"=>"Borar Lista"));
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
		$param['listados']    = $this->datasis->listados('PREC', 'JQ');
		$param['otros']       = $this->datasis->otros('PREC', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('prec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'prec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'prec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('prec', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '350', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '500' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '500' );

		// Instala lineas de precios
		$bodyscript .= '
		$("#bgene").click( function(){
			$.prompt("<h1>¿Instalar?</h1>Instala los correspondientes registros en depto, lineas y grupos asi como las entradas en maestro de inventario ",{
			buttons: { Si: 1, No: 2 },
			submit: function(e,v,m,f){
				if(v == 1){
					$.post("'.site_url($this->url.'gene').'/", function(data){
						alert(data);
					});
				}
			}})
		});';

		$bodyscript .= '
		$("#bdupli").click( function(){
			$.prompt("<h1>¿Crear una lista nueva?</h1><table><tr><td>Nombre de la lista: </td><td> <input class=\'input\' type=\'text\' id=\'mlista\' name=\'mlista\' value=\'NUEVA\' maxlengh=\'20\' size=\'20\'></tr><tr><td>Procentaje de variacion:</td><td><input class=\'inputnum\' type=\'text\' id=\'mporcent\' name=\'mporcent\' value=\'0.00\' maxlengh=\'6\' size=\'6\'>%</td></tr></table> ",{
			buttons: { Aceptar: 1, Cancelar: 2 },
			submit: function(e,v,m,f){
				if(v == 1){
					$.post("'.site_url($this->url.'dupli').'/"+f.mlista+"/"+f.mporcent, function(data){
						alert(data);
					});
				}
			}})
		});';

		// Listas
		$mSQL  = 'SELECT lista, lista descrip FROM prec WHERE lista <> "GENERAL"  GROUP BY lista';
		$lista = $this->datasis->llenaopciones($mSQL, true, 'mlista');
		$lista = str_replace('"',"'",$lista);

		$bodyscript .= '
		$("#belimi").click( function(){
			$.prompt("<h1>¿Eliminar Lista?</h1>Nombre de la lista '.$lista.' ",{
			buttons: { Aceptar: 1, Cancelar: 2 },
			submit: function(e,v,m,f){
				if(v == 1){
					$.post("'.site_url($this->url.'elimina').'/"+f.mlista, function(data){
						alert(data);
					});
				}
			}})
		});';


		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Instala lo que falte
	function gene(){
		//Crea el Depto
		$this->db->query("INSERT IGNORE INTO dpto SET tipo ='I', depto='01',descrip='HOTEL'");
		//Crea el dpto
		$this->db->query("INSERT IGNORE INTO line SET linea='01',descrip='HABITACIONES',depto='01'");
		//Crea el Grupo
		$this->db->query("INSERT IGNORE INTO grup SET grupo='0101',nom_grup='HABITACIONES',tipo='I',linea='01',depto='01',status='A'");
		//Crea el Marca
		$this->db->query("INSERT IGNORE INTO marc (marca) VALUES ('HOTEL')");
		// Crea un registro en inventario segun cada precio
		$mSQL = '
		SELECT * FROM prec WHERE lista = "GENERAL"
		UNION ALL
		SELECT * FROM prec WHERE lista <> "GENERAL"';
		$query = $this->db->query($mSQL);
		
		if ( $query->num_rows() > 0 ){
			foreach( $query->result() AS $row ){
				$data = array();
				$tasa   = $this->datasis->tasafecha('','oficial');
				$moneda = $row->moneda;

				if($moneda = 'USD'){
					$based   = round($row->precio*(100-$row->iva)/100,2);
					$preciod = $row->precio;
					$costod  = round($based*0.3,2);
					
					$base    = round($based*$tasa,2);
					$precio  = round($preciod*$tasa,2);
					$costo   = round($costod*$tasa,2);
				} else {
					$base    = round($row->precio*(100-$row->iva)/100,2);
					$precio  = $row->precio;
					$costo   = round($base*0.3,2);
					
					$based   = round($base/$tasa,2);
					$preciod = round($precio/$tasa,2);
					$costod  = round($costo/$tasa,2);
				}

				$data['codigo']    = 'HAB_'.$row->codigo;
				$data['grupo']     = '0101';
				$data['descrip']   = $row->aplica;
				$data['tipo']      = 'Servicio';
				$data['pond']      = $costo;
				$data['ultimo']    = $costo;
				$data['iva']       = $row->iva;
				$data['margen1']   = 30;
				$data['margen2']   = 30;
				$data['margen3']   = 30;
				$data['margen4']   = 30;
				$data['base1']     = $base;
				$data['base2']     = $base;
				$data['base3']     = $base;
				$data['base4']     = $base;
				$data['precio1']   = $precio;
				$data['precio2']   = $precio;
				$data['precio3']   = $precio;
				$data['precio4']   = $precio;
				$data['activo']    = 'S';
				$data['dolar']     = $costod;
				$data['formcal']   = 'S';
				$data['marca']     = 'HOTEL';
				$data['linea']     = '01';
				$data['depto']     = '01';
				$data['standard']  = $costo;
				$data['lote']      = 'N';
				$data['preciod1']  = $preciod;
				$data['preciod2']  = $preciod;
				$data['preciod3']  = $preciod;
				$data['preciod4']  = $preciod;
				$data['ultimod']   = $costod;
				$data['pondd']     = $costod;
				$data['standardd'] = $costod;
				$data['moneda']    = $row->moneda;
				$data['based1']    = $based;
				$data['based2']    = $based;
				$data['based3']    = $based;
				$data['based4']    = $based;
				$this->db->insert_ignore('sinv', $data);

			}
			echo 'Registros creados, ';
		}
	}

	//******************************************************************
	// Duplica Lista
	function dupli($lista,$porcent){
		$salida = '';
		if (empty($lista)){
			echo 'Lista vacia';
			return;
		}
		$porcent = floatval($porcent);
		$esta = $this->datasis->dameval('SELECT COUNT(*) FROM prec WHERE lista="'.$lista.'"');
		if ($esta>0){
			// Crea lo que falta
			$salida = 'Lista ya existe se generaran los que falten, ';
			//return;
		}

		if ($porcent >= 0 ){
			$mSQL = '
				INSERT IGNORE INTO prec (codigo, lista, aplica, tipo, iva, moneda, precio, alta) 
				SELECT codigo,	"'.$lista.'", aplica, tipo, iva, moneda, round(precio*(100-'.$porcent.')/100,2), round(alta*(100-'.$porcent.')/100,2)
				FROM prec';
		} else {
			$mSQL = '
				INSERT IGNORE INTO prec (codigo, lista, aplica, tipo, iva, moneda, precio, alta) 
				SELECT codigo,	"'.$lista.'", aplica, tipo, iva, moneda, round(precio*(100-'.$porcent.')/100,2), round(alta*(100-'.$porcent.')/100,2)
				FROM prec';
		}
		$this->db->query($mSQL);
		$this->gene();
		echo $salida.' Lista generada '.$lista;
	}

	//******************************************************************
	// Elimina Lista
	function elimina($lista){
		if (empty($lista)){
			echo 'Lista vacia';
			return;
		}
		if ($lista=='GENERAL'){
			echo 'La lista principal no puede ser borrada';
			return;
		}
		$mSQL = 'DELETE FROM prec WHERE lista="'.$lista.'"';
		$this->db->query($mSQL);
		echo 'Lista borrada '.$lista;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('lista');
		$grid->label('Lista');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));

		$grid->addField('aplica');
		$grid->label('Aplica');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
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

		$grid->addField('cambia');
		$grid->label('Cambia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


/*
		$grid->addField('alta');
		$grid->label('Alta');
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

		$grid->addField('codgas1');
		$grid->label('Codgas1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));

		$grid->addField('desgas1');
		$grid->label('Desgas1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:29, maxlength: 29 }',
		));

		$grid->addField('mongas1');
		$grid->label('Mongas1');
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

		$grid->addField('codgas2');
		$grid->label('Codgas2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));

		$grid->addField('desgas2');
		$grid->label('Desgas2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:29, maxlength: 29 }',
		));

		$grid->addField('mongas2');
		$grid->label('Mongas2');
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

		$grid->addField('codgas3');
		$grid->label('Codgas3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));

		$grid->addField('desgas3');
		$grid->label('Desgas3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:29, maxlength: 29 }',
		));

		$grid->addField('mongas3');
		$grid->label('Mongas3');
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

		$grid->addField('codgas4');
		$grid->label('Codgas4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));

		$grid->addField('desgas4');
		$grid->label('Desgas4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:29, maxlength: 29 }',
		));

		$grid->addField('mongas4');
		$grid->label('Mongas4');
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
		$grid->setAdd(    $this->datasis->sidapuede('PREC','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PREC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PREC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PREC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: precadd, editfunc: precedit, delfunc: precdel, viewfunc: precshow");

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
		$mWHERE = $grid->geneTopWhere('prec');

		$response   = $grid->getData('prec', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM prec WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('prec', $data);
					echo "Registro Agregado";

					logusu('PREC',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM prec WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM prec WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE prec SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("prec", $data);
				logusu('PREC',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('prec', $data);
				logusu('PREC',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM prec WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM prec WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM prec WHERE id=$id ");
				logusu('PREC',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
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

		$edit = new DataEdit('', 'prec');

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

		$edit->lista = new inputField("Lista","lista");
		$edit->lista->rule = "required";
		$edit->lista->mode="autohide";
		$edit->lista->maxlength =20;
		$edit->lista->size =22;	

		$edit->codigo = new inputField("Codigo","codigo");
		//$edit->codigo->rule = "required|callback_chexiste";
		$edit->codigo->rule = "required";
		$edit->codigo->mode="autohide";
		$edit->codigo->maxlength =3;
		$edit->codigo->size =5;	

		$edit->aplica = new inputField('Aplicacion','aplica');
		$edit->aplica->rule='';
		$edit->aplica->size =32;
		$edit->aplica->maxlength =30;

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =7;
		$edit->tipo->maxlength =5;

		$edit->cambia = new dropdownField('Cambia','cambia');
		$edit->cambia->option('S','Si');
		$edit->cambia->option('N','No');
		$edit->cambia->rule='';
		$edit->cambia->append('Recalcula cuando cambie la lista GENERAL');
		$edit->cambia->style='width:80px';
		

		$ivas = $this->datasis->ivaplica();
		$edit->iva =  new dropdownField('IVA', 'iva');
		$edit->iva->option($ivas['tasa']     ,nformat($ivas['tasa'],2).'%');
		$edit->iva->option($ivas['redutasa'] ,nformat($ivas['redutasa'],2).'%');
		$edit->iva->option($ivas['sobretasa'],nformat($ivas['sobretasa'],2).'%');
		$edit->iva->option('0.00',nformat(0).'%');
		$edit->iva->style='width:80px';

		$edit->moneda = new dropDownField('Moneda','moneda');
		$edit->moneda->options('SELECT moneda, descrip FROM mone WHERE activo ="S"');
		$edit->moneda->rule='required';
		$edit->moneda->style='width:80px';

		$edit->precio = new inputField('Temporada Baja','precio');
		$edit->precio->rule='numeric';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =13;
		$edit->precio->maxlength =11;

		$edit->alta = new inputField('Temporada Alta','alta');
		$edit->alta->rule='numeric';
		$edit->alta->css_class='inputnum';
		$edit->alta->size =13;
		$edit->alta->maxlength =11;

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
			//$data['content']  =  $this->load->view('view_prec', $conten, false);
		}
	}

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		$lista  = $do->get('lista');
		$codigo = $do->get('codigo');
		$chek   = $this->datasis->dameval("SELECT COUNT(*) FROM prec WHERE lista='${lista}' AND codigo='${codigo}' ");
		if ($chek > 0){
			$do->error_message_ar['pre_ins']='Codigo Repetido';
			return true;
		} else {
			return true;
		}
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		// Coloca la relacion con GENERAL
		$mSQL = '
		UPDATE prec a 
		JOIN prec b ON a.codigo=b.codigo AND b.lista="GENERAL"
		SET a.factor = round(a.precio/b.precio,4)
		WHERE a.lista <> "GENERAL" AND b.precio>0
		';
		$this->db->query($mSQL);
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
		// Cambia todas las listas relacionadas
		if ($do->get('lista')=='GENERAL'){
			$mSQL = '
			UPDATE prec a 
			JOIN prec b ON a.codigo=b.codigo AND b.lista="GENERAL"
			SET a.precio = round(b.precio*a.factor,2), a.alta = round(b.alta*a.factor,2)
			WHERE a.lista <> "GENERAL" AND a.cambia="S"';
			$this->db->query($mSQL);
		}
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
		return true;
	}

	function chexiste($codigo){
		$codigo=$this->input->post('codigo');
		$chek=$this->datasis->dameval("SELECT COUNT(*) FROM prec WHERE codigo='$codigo'");
		if ($chek > 0){
			$nombre=$this->datasis->dameval("SELECT aplica FROM prec WHERE codigo='$codigo'");
			$this->validation->set_message('chexiste',"El codigo $codigo ya existe para el precio $nombre");
			return FALSE;
		}else {
			return TRUE;
		}	
	}
	
	//******************************************************************
	// Instalar
	function instalar(){
		if (!$this->db->table_exists('prec')) {
			$mSQL="
			CREATE TABLE prec (
				codigo  CHAR(6)       NULL DEFAULT NULL,
				lista   VARCHAR(20)   NULL DEFAULT 'GENERAL' COMMENT 'LISTA DE PRECIOS',
				aplica  CHAR(30)      NULL DEFAULT NULL,
				tipo    CHAR(5)       NULL DEFAULT NULL,
				iva     DECIMAL(6,2)  NULL DEFAULT NULL,
				moneda  CHAR(3)       NULL DEFAULT NULL,
				precio  DECIMAL(11,2) NULL DEFAULT NULL,
				alta    DECIMAL(11,2) NULL DEFAULT NULL,
				codgas1 CHAR(4)       NULL DEFAULT NULL,
				desgas1 CHAR(29)      NULL DEFAULT NULL,
				mongas1 DECIMAL(11,2) NULL DEFAULT NULL,
				codgas2 CHAR(4)       NULL DEFAULT NULL,
				desgas2 CHAR(29)      NULL DEFAULT NULL,
				mongas2 DECIMAL(11,2) NULL DEFAULT NULL,
				codgas3 CHAR(4)       NULL DEFAULT NULL,
				desgas3 CHAR(29)      NULL DEFAULT NULL,
				mongas3 DECIMAL(11,2) NULL DEFAULT NULL,
				codgas4 CHAR(4)       NULL DEFAULT NULL,
				desgas4 CHAR(29)      NULL DEFAULT NULL,
				mongas4 DECIMAL(11,2) NULL DEFAULT NULL,
				factor  DECIMAL(10,4) NULL DEFAULT '0.0000' COMMENT 'Relacion con la lista GENERAL',
				id      INT(11)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigoprec (lista, codigo)
			)
			ENGINE=MyISAM
			";

			$this->db->query($mSQL);
		}
		$campos = $this->db->list_fields('prec');
		if(!in_array('id', $campos)){ 
			$mSQL = '
			ALTER TABLE prec
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER mongas4,
				ADD PRIMARY KEY (id)
			;';
			$this->db->query($mSQL);
		};

		if(!in_array('factor', $campos)) $this->db->query('ALTER TABLE prec ADD COLUMN factor DECIMAL(10,4) NULL DEFAULT "0" COMMENT "Relacion con la lista GENERAL"   AFTER mongas4');
		if(!in_array('cambia', $campos)) $this->db->query('ALTER TABLE prec ADD COLUMN cambia CHAR(1)       NULL DEFAULT "S" COMMENT "Cambia cuando cambia la GENERAL" AFTER  factor');

		if(!in_array('lista', $campos)){ 
			$this->db->query('ALTER TABLE prec ADD COLUMN lista VARCHAR(20) NULL DEFAULT "GENERAL" COMMENT "LISTA DE PRECIOS"  AFTER codigo');
			$this->db->query('UPDATE prec SET lista ="GENERAL" WHERE lista IS NULL');
			$this->db->simple_query('DROP INDEX codigoprec ON prec');
			$this->db->query('ALTER TABLE prec ADD UNIQUE INDEX codigoprec (lista, codigo)');
		}
	}
}

?>
