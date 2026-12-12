<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Encom extends Controller {
	var $mModulo = 'ENCOM';
	var $titp    = 'Encomiendas';
	var $tits    = 'Encomiendas';
	var $url     = 'encomiendas/encom/';

	function Encom(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'ENCOM', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'157','titulo'=>'Encomiendas','mensaje'=>'Encomiendas','panel'=>'DESPACHO','ejecutar'=>'encomiendas/encom','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array('id'=>'imprime', 'img'=>'assets/default/images/print.png','alt' => 'Reimprimir', 'label'=>'Reimprimir'));
		$grid->wbotonadd(array('id'=>'imprepa', 'img'=>'assets/default/images/print.png','alt' => 'Imp. Guia',  'label'=>'Imp. Guia'));
		$grid->wbotonadd(array('id'=>'cargard', 'img'=>'images/camion.png',      'alt'=>'Cargar Vehiculo',      'label'=>'Cargar Vehiculo',      'tema'=>'anexos'));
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
		$param['listados']    = $this->datasis->listados('ENCOM', 'JQ');
		$param['otros']       = $this->datasis->otros('ENCOM', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('encom', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'encom', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'encom', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('encom', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '450', '750' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );


		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(ret.anulado=="S"){
					$.prompt("<h1>Registro anulado, no se puede imprimir</h1>");
				}else{
					'.$this->datasis->jwinopen(site_url('formatos/ver/ENCOM').'/\'+id+\'/id\'').';
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';

		$bodyscript .= '
		$("#imprepa").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				'.$this->datasis->jwinopen(site_url('formatos/ver/ENCOREPA').'/\'+ret.reparto+\'/id\'').';
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';


		$mSQL = "SELECT  id, CONCAT('No.',id, ' Fecha:', fecha, ' Carro:',vehiculo) descrip
				FROM reparto 
				WHERE tipo IN ('P','C') ORDER BY fecha DESC";

		$mrepa = $this->datasis->llenaopciones($mSQL, true, 'mrepa');
		$mrepa = str_replace('"',"'",$mrepa);
		$mrepa = str_replace('Seleccione',"Ninguno",$mrepa);

		$bodyscript .= '
			$("#cargard").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
				if( id.length > 0){
					$.prompt("<center>Asignar a Reparto: </b>'.$mrepa.' </center>",{
						buttons: { Aceptar: 1, Salir: 0},
						submit: function(e,v,m,f){
							if ( v == 1 ){
								if ( !f.ali ) { f.ali="N" };
									$.post("'.site_url('encomiendas/encom/reparto').'",{ reparto: f.mrepa, mid: id },
									function(data){
										var json = JSON.parse(data);
										if (json.status == "A") {
											alert(json.mensaje);
										} else if (json.status == "B") {
											alert(json.mensaje);
										} else {
											alert("Error Guardando");
										}
									})
								}
							}
						});
					} else {
						$.prompt("<h1>Por favor Seleccione un registro</h1>");
					}
			});';



		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Asigna reparto
	function reparto(){
		$reparto = intval($this->input->post('reparto'));
		$mid     = $this->input->post('mid');
		$fecha   = dbdate_to_human(date('Y-m-d'));
		$rt      = array('status'=>'B','mensaje'=>'');
		if(is_array($mid)){
			foreach ( $mid AS $id ){
				$this->db->where('id',$id);
				$this->db->update('encom',array('reparto'=>$reparto));
			}
			$rt=array('status'=>'A','mensaje'=>'Encomiendas marcadas ');
		}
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
		$grid->label('Nro');
		$grid->params(array(
			'align'         => "'center'",
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'true'
		));

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('reparto');
		$grid->label('Reparto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('codcli_org');
		$grid->label('Codcli_org');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('nomcli_org');
		$grid->label('Nomcli_org');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

		$grid->addField('codcli_des');
		$grid->label('Codcli_des');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('nomcli_des');
		$grid->label('Nomcli_des');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

		$grid->addField('origen');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

		$grid->addField('destino');
		$grid->label('Destino');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

		$grid->addField('dirdes');
		$grid->label('Dirdes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:300, maxlength: 300 }',
		));
/*
		$grid->addField('exon');
		$grid->label('Exon');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));
*/
		$grid->addField('anula');
		$grid->label('Anula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('nrofact');
		$grid->label('Nrofact');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));
/*
		$grid->addField('contenido');
		$grid->label('Contenido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));
*/
		$grid->addField('cant');
		$grid->label('Cant');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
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
		$grid->addField('envio');
		$grid->label('Envio');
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

		$grid->addField('ref');
		$grid->label('Ref');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('fom_pag');
		$grid->label('Fom_pag');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('nro_post');
		$grid->label('Nro_post');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('codstat');
		$grid->label('Codstat');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));
*/
		$grid->addField('fecent');
		$grid->label('Fecent');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('fecrec');
		$grid->label('Fecrec');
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
		$grid->addField('facturaaseg');
		$grid->label('Facturaaseg');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->addField('rifaseg');
		$grid->label('Rifaseg');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('nombreaseg');
		$grid->label('Nombreaseg');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

		$grid->addField('montoaseg');
		$grid->label('Montoaseg');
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
		$grid->addField('subtotal');
		$grid->label('Subtotal');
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

		$grid->addField('total');
		$grid->label('Total');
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

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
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

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('ENCOM','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('ENCOM','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('ENCOM','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('ENCOM','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: encomadd, editfunc: encomedit, delfunc: encomdel, viewfunc: encomshow");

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
		$mWHERE = $grid->geneTopWhere('encom');

		$response   = $grid->getData('encom', array(array()), array(), false, $mWHERE, 'id', 'DESC' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM encom WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('encom', $data);
					echo "Registro Agregado";

					logusu('ENCOM',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM encom WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM encom WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE encom SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("encom", $data);
				logusu('ENCOM',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('encom', $data);
				logusu('ENCOM',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM encom WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM encom WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM encom WHERE id=$id ");
				logusu('ENCOM',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'encom');

		$ciud  = $this->datasis->traevalor('CIUDAD');
		$ciuid = $this->datasis->dameval('SELECT id FROM ciud WHERE ciudad lIKE '.$this->db->escape($ciud));

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert', '_pre_insert' );
		$edit->pre_process( 'update', '_pre_update' );
		$edit->pre_process( 'delete', '_pre_delete' );

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue=date('Y-m-d');

		$edit->origen = new dropdownField('Origen','origen');
		$edit->origen->options('SELECT id, ciudad FROM ciud ORDER BY ciudad');
		$edit->origen->rule = 'required';
		$edit->origen->style= 'width:180px;';
		$edit->origen->insertValue = intval($ciuid);
		
		$edit->destino = new dropdownField('Destino','destino');
		$edit->destino->option('','Seleccione un destino');
		$edit->destino->options('SELECT id, ciudad FROM ciud ORDER BY ciudad');
		$edit->destino->rule = 'required';
		$edit->destino->style= 'width:180px;';

		$edit->codcli_org = new inputField('Envia','codcli_org');
		$edit->codcli_org->rule='';
		$edit->codcli_org->size =7;
		$edit->codcli_org->maxlength =20;

		$edit->nomcli_org = new inputField('Nombre','nomcli_org');
		$edit->nomcli_org->rule='';
		$edit->nomcli_org->size =42;
		$edit->nomcli_org->maxlength =200;

		$edit->codcli_des = new inputField('Recibe','codcli_des');
		$edit->codcli_des->rule='';
		$edit->codcli_des->size =7;
		$edit->codcli_des->maxlength =20;

		$edit->nomcli_des = new inputField('Nombre','nomcli_des');
		$edit->nomcli_des->rule='';
		$edit->nomcli_des->size =42;
		$edit->nomcli_des->maxlength =200;

		$edit->dirdes = new textareaField('Direcci&oacute;n de destino','dirdes');
		$edit->dirdes->rule='required';
		$edit->dirdes->rows =1;
		$edit->dirdes->cols =115;

		$edit->exon = new inputField('Exon','exon');
		$edit->exon->rule='';
		$edit->exon->size =3;
		$edit->exon->maxlength =1;

		$edit->anula = new inputField('Anula','anula');
		$edit->anula->rule='';
		$edit->anula->size =3;
		$edit->anula->maxlength =1;

		$edit->nrofact = new inputField('Factura','nrofact');
		$edit->nrofact->rule='';
		$edit->nrofact->size =12;
		$edit->nrofact->maxlength =20;

		$edit->nroped = new inputField('Pedido','nroped');
		$edit->nroped->rule='';
		$edit->nroped->size =12;
		$edit->nroped->maxlength =20;

		$edit->fledes = new inputField('Fledes','fledes');
		$edit->fledes->rule='';
		$edit->fledes->size =3;
		$edit->fledes->maxlength =1;

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option('Caja(s)'   ,'Caja(s)'   );
		$edit->tipo->option('Bulto(s)'  ,'Bulto(s)'  );
		$edit->tipo->option('Bolsa(s)'  ,'Bolsa(s)'  );
		$edit->tipo->option('Giro(s)'   ,'Giro(s)'   );
		$edit->tipo->option('Otro(s)'   ,'Otro(s)'   );
		$edit->tipo->option('Paquete(s)','Paquete(s)');
		$edit->tipo->option('Sobre Post','Sobre Post');
		$edit->tipo->option('Sobre(s)'  ,'Sobre(s)'  );
		$edit->tipo->rule = 'required';
		$edit->tipo->style= 'width:100px;';

		$edit->contenido = new inputField('Contenido','contenido');
		$edit->contenido->rule='';
		$edit->contenido->size =62;
		$edit->contenido->maxlength =200;

		$edit->cant = new inputField('Cantidad','cant');
		$edit->cant->rule='integer';
		$edit->cant->css_class='inputonlynum';
		$edit->cant->insertValue='1';
		$edit->cant->size =6;
		$edit->cant->maxlength =11;

		$edit->peso = new inputField('Peso','peso');
		$edit->peso->rule='numeric';
		$edit->peso->css_class='inputnum';
		$edit->peso->size =10;
		$edit->peso->maxlength =10;

		$edit->envio = new inputField('Envio','envio');
		$edit->envio->rule='numeric';
		$edit->envio->css_class='inputnum';
		$edit->envio->size =12;
		$edit->envio->maxlength =10;

		$edit->volumen = new inputField('Volumen','volumen');
		$edit->volumen->rule='numeric';
		$edit->volumen->css_class='inputnum';
		$edit->volumen->size =10;
		$edit->volumen->maxlength =10;

		$edit->v1 = new inputField('V1','v1');
		$edit->v1->rule='numeric';
		$edit->v1->css_class='inputnum';
		$edit->v1->size =4;
		$edit->v1->maxlength =10;

		$edit->v2 = new inputField('V2','v2');
		$edit->v2->rule='numeric';
		$edit->v2->css_class='inputnum';
		$edit->v2->size =4;
		$edit->v2->maxlength =10;

		$edit->v3 = new inputField('V3','v3');
		$edit->v3->rule='numeric';
		$edit->v3->css_class='inputnum';
		$edit->v3->size =4;
		$edit->v3->maxlength =10;
/*
		$edit->seguro = new inputField('Seguro','seguro');
		$edit->seguro->rule='numeric';
		$edit->seguro->css_class='inputnum';
		$edit->seguro->size =12;
		$edit->seguro->maxlength =10;

		$edit->ipostel = new inputField('Ipostel','ipostel');
		$edit->ipostel->rule='numeric';
		$edit->ipostel->css_class='inputnum';
		$edit->ipostel->size =12;
		$edit->ipostel->maxlength =10;
*/
		$edit->ref = new inputField('Ref','ref');
		$edit->ref->rule='';
		$edit->ref->size =22;
		$edit->ref->maxlength =20;

		$edit->fom_pag = new inputField('Fom_pag','fom_pag');
		$edit->fom_pag->rule='';
		$edit->fom_pag->size =22;
		$edit->fom_pag->maxlength =20;

		$edit->nro_post = new inputField('Nro_post','nro_post');
		$edit->nro_post->rule='';
		$edit->nro_post->size =22;
		$edit->nro_post->maxlength =20;

		$edit->orden = new inputField('Orden','orden');
		$edit->orden->rule='';
		$edit->orden->size =22;
		$edit->orden->maxlength =20;

		$edit->codstat = new inputField('Codstat','codstat');
		$edit->codstat->rule='';
		$edit->codstat->size =4;
		$edit->codstat->maxlength =2;

		$edit->fecent = new dateonlyField('Fecent','fecent');
		$edit->fecent->rule='chfecha';
		$edit->fecent->calendar=false;
		$edit->fecent->size =10;
		$edit->fecent->maxlength =8;

		$edit->fecrec = new dateonlyField('Fecrec','fecrec');
		$edit->fecrec->rule='chfecha';
		$edit->fecrec->calendar=false;
		$edit->fecrec->size =10;
		$edit->fecrec->maxlength =8;

		$edit->facturaaseg = new inputField('Facturaaseg','facturaaseg');
		$edit->facturaaseg->rule='';
		$edit->facturaaseg->size =52;
		$edit->facturaaseg->maxlength =50;

		$edit->rifaseg = new inputField('Rifaseg','rifaseg');
		$edit->rifaseg->rule='';
		$edit->rifaseg->size =17;
		$edit->rifaseg->maxlength =15;

		$edit->nombreaseg = new inputField('Nombreaseg','nombreaseg');
		$edit->nombreaseg->rule='';
		$edit->nombreaseg->size =202;
		$edit->nombreaseg->maxlength =200;

		$edit->montoaseg = new inputField('Montoaseg','montoaseg');
		$edit->montoaseg->rule='numeric';
		$edit->montoaseg->css_class='inputnum';
		$edit->montoaseg->size =14;
		$edit->montoaseg->maxlength =12;

		$edit->subtotal = new inputField('Subtotal','subtotal');
		$edit->subtotal->rule='numeric';
		$edit->subtotal->css_class='inputnum';
		$edit->subtotal->size =14;
		$edit->subtotal->maxlength =12;
		$edit->subtotal->insertvalue ='0.00';

		$edit->iva = new inputField('Iva','iva');
		$edit->iva->rule='numeric';
		$edit->iva->css_class='inputnum';
		$edit->iva->size =12;
		$edit->iva->maxlength =10;
		$edit->iva->insertvalue ='0.00';

		$edit->total = new inputField('Total','total');
		//$edit->total->rule='numeric';
		//$edit->total->css_class='inputnum';
		$edit->total->size =14;
		$edit->total->maxlength =12;
		$edit->total->insertvalue ='0.00';
		$edit->total->readonly    = true;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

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
			$data['content']  =  $this->load->view('view_encom', $conten, false);
		}
	}

	function _pre_insert($do){
		$subt = $do->get('subtotal');
		$iva  = $do->get('iva');
		$do->set('total',$subt+$iva);
		
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$subt = $do->get('subtotal');
		$iva  = $do->get('iva');
		$do->set('total',$subt+$iva);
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
		if (!$this->db->table_exists('encom')) {
			$mSQL="
			CREATE TABLE encom (
				id         INT(10)   NOT NULL AUTO_INCREMENT,
				fecha      DATE          NULL DEFAULT NULL,
				origen     VARCHAR(10)   NULL DEFAULT NULL,
				destino    VARCHAR(10)   NULL DEFAULT NULL,
				codcli_org VARCHAR(5)    NULL DEFAULT NULL COMMENT 'Cliente que envia',
				nomcli_org VARCHAR(200)  NULL DEFAULT NULL,
				telf_org   VARCHAR(30)   NULL DEFAULT NULL,
				codcli_des VARCHAR(5)    NULL DEFAULT NULL COMMENT 'Cliente que recibe',
				nomcli_des VARCHAR(200)  NULL DEFAULT NULL,
				telf_des   VARCHAR(30)   NULL DEFAULT NULL,
				dirdes     VARCHAR(300)  NULL DEFAULT NULL COMMENT 'Direccion de Destino',
				exon       VARCHAR(1)    NULL DEFAULT NULL,
				anula      VARCHAR(1)    NULL DEFAULT NULL,
				puertap    DECIMAL(10,2) NULL DEFAULT NULL,
				nrofact    VARCHAR(20)   NULL DEFAULT NULL,
				nroped     VARCHAR(20)   NULL DEFAULT NULL,
				fledes     VARCHAR(1)    NULL DEFAULT NULL,
				tipo       VARCHAR(20)   NULL DEFAULT NULL,
				contenido  VARCHAR(200)  NULL DEFAULT NULL,
				cant       INT(11)       NULL DEFAULT NULL,
				peso       DECIMAL(10,2) NULL DEFAULT NULL,
				envio      DECIMAL(10,2) NULL DEFAULT NULL,
				volumen    DECIMAL(10,2) NULL DEFAULT NULL,
				v1         DECIMAL(10,2) NULL DEFAULT NULL,
				v2         DECIMAL(10,2) NULL DEFAULT NULL,
				v3         DECIMAL(10,2) NULL DEFAULT NULL,
				seguro     DECIMAL(10,2) NULL DEFAULT NULL,
				ipostel    DECIMAL(10,2) NULL DEFAULT NULL,
				ref        VARCHAR(20)   NULL DEFAULT NULL,
				reparto    INT(11)       NULL DEFAULT NULL,
				codstat    VARCHAR(2)    NULL DEFAULT NULL,
				fecent     DATE          NULL DEFAULT NULL,
				fecrec     DATE          NULL DEFAULT NULL,
				subtotal   DECIMAL(17,2) NULL DEFAULT NULL,
				iva        DECIMAL(17,2) NULL DEFAULT NULL,
				total      DECIMAL(17,2) NULL DEFAULT NULL,
				usuario    VARCHAR(20)   NULL DEFAULT NULL,
				estampa    DATE          NULL DEFAULT NULL,
				hora       VARCHAR(8)    NULL DEFAULT NULL,
				PRIMARY KEY (id),
				INDEX origen  (origen),
				INDEX nrofact (nrofact),
				INDEX fecenv  (fecha),
				INDEX reparto (reparto)
			)
			COMMENT='Servicio de transporte a terceros'
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('encom');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
