<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Medhonp extends Controller {
	var $mModulo = 'MEDHONP';
	var $titp    = 'PAGO DE HONORARIOS';
	var $tits    = 'PAGO DE HONORARIOS';
	var $url     = 'medico/medhonp/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'MEDHONP', $ventana=0, $this->titp  );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'B08','titulo'=>'Pago de Honorarios','mensaje'=>'Pago de Honorarios','panel'=>'HONORARIOS','ejecutar'=>'medico/medhonp','target'=>'popu','visible'=>'S','pertenece'=>'B','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"ftrae",   "img"=>"images/engrana.png",  "alt" => "Traer Procedimientos", "label"=>"Traer Facturas"));
		$grid->wbotonadd(array("id"=>"fstatus", "img"=>"images/engrana.png",  "alt" => "Cambia el estatus", "label"=>"Cambia el estatus"));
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
		$param['listados']    = $this->datasis->listados('MEDHONP', 'JQ');
		$param['otros']       = $this->datasis->otros('MEDHONP', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('medhonp', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'medhonp', $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'medhonp', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('medhonp', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		
		$bodyscript .= '
		$("#ftrae").click( function(){
			$.post("'.site_url('medico/medhonp/traefac').'", function(data){
				alert(data);
			})
		});';

		$bodyscript .= '
		$("#fstatus").click( function(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				$.prompt( "<h1>Anular Registro</h1>", 
				{
					buttons: { Suspender: 1, Anular: 2, Cancelar: 0 },
					submit: function(e,v,m,f){
						if(v == 1){
							$.post("'.site_url('medico/medhonp/cstatus').'/S/"+id, function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
								});
						}else if( v == 2){
							$.post("'.site_url('medico/medhonp/cstatus').'/A/"+id, function(data){alert(data);});
						}
					}
				});
				
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';


		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	//  
	//
	function cstatus($status, $id ){
		if ( $status == 'A')
			$mSQL = 'UPDATE medhonp SET status="A" WHERE id='.$this->db->escape($id);
		elseif ( $status == 'P')
			$mSQL = 'UPDATE medhonp SET status="P" WHERE id='.$this->db->escape($id);
		else
			$mSQL = 'UPDATE medhonp SET status="S" WHERE id='.$this->db->escape($id);
		$this->db->query($mSQL);
		echo 'Estatus cambiado a "'.$status.'"';
	}

	//******************************************************************
	//  
	//
	function traefac(){
		$mSQL = '
			INSERT IGNORE INTO medhonp (presupuesto, recurso, factura, fecha, nombre, desca, montop, montof, sfacid, pagado, status)
			SELECT b.numero presupuesto, a.recurso, c.numero factura, c.fecha, d.nombre, a.desca, 
				a.totaorg monto_pre, e.tota monto_fac, c.id sfacid, "N" pagado, "P" status
			FROM itspre AS a 
			JOIN spre AS b ON a.numero=b.numero 
			JOIN sfac   AS c ON b.id=c.spre 
			JOIN medrec AS d ON d.codigo=a.recurso 
			JOIN sitems AS e ON a.codigo=e.codigoa AND c.numero=e.numa AND c.tipo_doc=e.tipoa 
			LEFT JOIN smov   AS f ON c.transac = f.transac
			WHERE c.tipo_doc <> "X" AND COALESCE(f.monto - f.abonos,0) = 0
		';
		$this->db->query($mSQL);
		echo 'Pagos Actualizados';
	}

	//******************************************************************
	// Cambia el estatus de Pagado   
	function paga($id = 0){
		$mSQL = 'UPDATE medhonp SET pagado = if(pagado = "S","N","S") WHERE id='.$id;
		$this->db->query($mSQL);
		$mPago = $this->datasis->dameval('SELECT pagado FROM medhonp WHERE id='.$id);
		$response['pagado']  = $mPago;

		$recurso = $this->datasis->dameval('SELECT recurso FROM medhonp WHERE id='.$id);
		$nombre = $this->datasis->dameval('SELECT nombre FROM medhonp WHERE id='.$id);

		$saldo = $this->db->query('SELECT CONCAT(YEAR(fecha),"-",MONTH(fecha)) mes, sum(montop*(pagado="S")) pagado, sum(montop*(pagado!="S")) pendiente  FROM medhonp WHERE recurso="'.$recurso.'" AND EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM (DATE_ADD(now(), INTERVAL -3 MONTH))) GROUP BY YEAR(fecha), MONTH(fecha)');

		$msalida = "<table width='95%' style='font-size: 12px;border:1px solid;'>";
		$msalida .= "<tr><td colspan='3' align='center' style='background:#DEDEDE'>".$nombre."</td></tr>";
		$msalida .= "<tr><td align='center'>Mes</td><td>Pagado</td><td>Pendiente</td></tr>";


		if ( $saldo->num_rows() > 0){
			foreach ( $saldo->result() as $row ) {
				$msalida .= "<tr><td align='center'>";
				$msalida .= $row->mes."</td><td align='right'>".$row->pagado."</td><td align='right'>".$row->pendiente;
				$msalida .= "</td></tr>";
			}
		}
		$msalida .= "</table>";
		$response['mensaje'] = $msalida;
		$rs = json_encode( $response);
		echo $rs;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('pagado');
		$grid->label('Pagado');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"P":"Pagar","S":"Suspender","A":"Anular" },  style:"width:120px" }',
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('recurso');
		$grid->label('Recurso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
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

		$grid->addField('desca');
		$grid->label('Procedimiento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));

		$grid->addField('montop');
		$grid->label('Montop');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('montof');
		$grid->label('Montof');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('sfacid');
		$grid->label('Sfacid');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('presupuesto');
		$grid->label('Presupuesto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			//'hidden'        => 'true',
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

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.pagado !== undefined){
					if(aData.pagado == "N"){
						$(this).jqGrid( "setCell", rid, "pagado","", {color:"#FFFFFF", background:"#C90623" });
					}else {
						$(this).jqGrid( "setCell", rid, "pagado","", {color:"#FFFFFF", background:"#0A9810" });
					}
				}
				if(aData.status !== undefined){
					if(aData.status == "P"){
						$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#60E951" });
					}else if(aData.status == "S") {
						$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#FFFF00" });
					}else {
						$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#FFFF00" });
					}
				}
				
			}
		');

		$grid->setOndblClickRow(',ondblClickRow:
			function(id, row, col, e){
				if ( id ){
					$.post("'.site_url('medico/medhonp/paga').'/"+id, 
						function(data){
							var json = JSON.parse(data);
							if ( json.pagado == "S" ) {
								$(gridId1).jqGrid( "setCell", id, "pagado",json.pagado, {color:"#000000", background:"#FFFF00" });
							} else {
								$(gridId1).jqGrid( "setCell", id, "pagado",json.pagado, {color:"#000000", background:"#00FFFF" });
							}
							//$(gridId1).trigger("reloadGrid").jqGrid("setSelection", id, true );
							//$(gridId1).jqGrid("setSelection", id, true );
							$("#ladicional").html(json.mensaje);
						}
					)
				}
			}
		');	

		#show/hide navigations buttons
		$grid->setAdd(    false ); //$this->datasis->sidapuede('MEDHONP','INCLUIR%' ));
		$grid->setEdit(   false ); //$this->datasis->sidapuede('MEDHONP','MODIFICA%'));
		$grid->setDelete( false ); //$this->datasis->sidapuede('MEDHONP','BORR_REG%'));
		$grid->setSearch( true ); //$this->datasis->sidapuede('MEDHONP','BUSQUEDA%'));

		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: medhonpadd, editfunc: medhonpedit, delfunc: medhonpdel, viewfunc: medhonpshow");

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
		$mWHERE = $grid->geneTopWhere('medhonp');

		$response   = $grid->getData('medhonp', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM medhonp WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('medhonp', $data);
					echo "Registro Agregado";

					logusu('MEDHONP',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM medhonp WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM medhonp WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE medhonp SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("medhonp", $data);
				logusu('MEDHONP',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('medhonp', $data);
				logusu('MEDHONP',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM medhonp WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM medhonp WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM medhonp WHERE id=$id ");
				logusu('MEDHONP',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'medhonp');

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

		$edit->presupuesto = new inputField('Presupuesto','presupuesto');
		$edit->presupuesto->rule='';
		$edit->presupuesto->size =10;
		$edit->presupuesto->maxlength =8;

		$edit->recurso = new inputField('Recurso','recurso');
		$edit->recurso->rule='';
		$edit->recurso->size =12;
		$edit->recurso->maxlength =10;

		$edit->factura = new inputField('Factura','factura');
		$edit->factura->rule='';
		$edit->factura->size =10;
		$edit->factura->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =102;
		$edit->nombre->maxlength =100;

		$edit->desca = new inputField('Desca','desca');
		$edit->desca->rule='';
		$edit->desca->size =42;
		$edit->desca->maxlength =40;

		$edit->montop = new inputField('Montop','montop');
		$edit->montop->rule='numeric';
		$edit->montop->css_class='inputnum';
		$edit->montop->size =19;
		$edit->montop->maxlength =17;

		$edit->montof = new inputField('Montof','montof');
		$edit->montof->rule='numeric';
		$edit->montof->css_class='inputnum';
		$edit->montof->size =20;
		$edit->montof->maxlength =18;

		$edit->sfacid = new inputField('Sfacid','sfacid');
		$edit->sfacid->rule='integer';
		$edit->sfacid->css_class='inputonlynum';
		$edit->sfacid->size =13;
		$edit->sfacid->maxlength =11;

		$edit->pagado = new inputField('Pagado','pagado');
		$edit->pagado->rule='';
		$edit->pagado->size =3;
		$edit->pagado->maxlength =1;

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
			//$data['content']  =  $this->load->view('view_medhonp', $conten, false);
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
		if (!$this->db->table_exists('medhonp')) {
			$mSQL="CREATE TABLE `medhonp` (
			  `presupuesto` varchar(8) CHARACTER SET latin1 NOT NULL DEFAULT '',
			  `recurso` varchar(10) CHARACTER SET latin1 DEFAULT NULL,
			  `factura` varchar(8) CHARACTER SET latin1 NOT NULL DEFAULT '',
			  `fecha` date NOT NULL DEFAULT '0000-00-00',
			  `nombre` char(100) CHARACTER SET latin1 DEFAULT NULL COMMENT 'Nombre del Recurso',
			  `desca` varchar(40) CHARACTER SET latin1 DEFAULT NULL,
			  `montop` decimal(17,2) NOT NULL DEFAULT '0.00',
			  `montof` decimal(18,2) DEFAULT NULL,
			  `sfacid` int(11) NOT NULL DEFAULT '0',
			  `pagado` varchar(1) CHARACTER SET latin1 NOT NULL DEFAULT '',
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `factura` (`recurso`,`factura`)
			) ENGINE=MyISAM AUTO_INCREMENT=164 DEFAULT CHARSET=utf8";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('medhonp');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
