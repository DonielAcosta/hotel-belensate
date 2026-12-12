<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Lotesinv extends Controller {
	var $mModulo = 'LOTESINV';
	var $titp    = 'Gestion de Lotes';
	var $tits    = 'Gestion de Lotes';
	var $url     = 'inventario/lotesinv/';

	function Lotesinv(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'LOTESINV', $ventana=0, $this->titp  );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'330','titulo'=>'Gestion de Lotes de Inventario','mensaje'=>'Gestion de lotes de inventario','panel'=>'REGISTROS','ejecutar'=>'inventario/lotesinv','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"ajusta",   "img"=>"images/engrana.png",  "alt" => "Ajusta Lotes", "label"=>"Ajusta Lotes"));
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
		$param['listados']    = $this->datasis->listados('LOTESINV', 'JQ');
		$param['otros']       = $this->datasis->otros('LOTESINV', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('lotesinv', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'lotesinv', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'lotesinv', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('lotesinv', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '
		$("#ajusta").click( function(){
				$.prompt( "<h1>Recalcular las existencias</h1><br>",
				{
					buttons: { Ajustar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							$.post("'.site_url('inventario/lotesinv/ajusta').'",
							function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							})
						}
					}
				});
		});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Ajusta las cantidades en lote a las del inventario 
	//
	function ajusta(){
		// Borra los que estan menores a 0
		$mSQL = 'UPDATE lotesinv SET existen=0 WHERE existen < 0';
		$this->db->query($mSQL);
		// Coloca en 0 los que no tengan existencia
		$mSQL = 'UPDATE lotesinv a JOIN sinv b ON a.codigo=b.codigo SET a.existen=0 WHERE b.existen=0';
		$this->db->query($mSQL);
		// Genera una tabla temporal
		$mSQL = '
		SELECT a.codigo, sum(a.existen) lotex, b.existen
		FROM lotesinv a JOIN sinv b ON a.codigo = b.codigo
		WHERE a.existen <> 0
		GROUP BY a.codigo HAVING lotex <> existen ORDER BY codigo
		';

		$sinv = $this->db->query($mSQL);
		if ( $sinv->num_rows() > 0 ){
			foreach ($sinv->result() as $row){
				$dbcodigo = $this->db->escape($row->codigo);
				$sinvexis = floatval($row->existen);
				// Por si no tiene lotes
				$hay = $this->datasis->dameval('SELECT count(*) FROM lotesinv WHERE codigo='.$dbcodigo);
				if ( $hay > 0 ) {

				if ( $sinvexis <= 0 ){
					$this->db->query('UPDATE lotesinv SET existen=0 WHERE codigo='.$dbcodigo);
				} else {
					$mSQL = 'SELECT SUM(existen) FROM lotesinv WHERE codigo='.$dbcodigo;
					$lotex = $this->datasis->dameval($mSQL);
					if( $lotex <> $sinvexis ){
						$conex = $this->datasis->dameval('SELECT COUNT(*) FROM lotesinv WHERE existen>0 AND codigo='.$dbcodigo);
						if ( $conex == 1 ){
							$this->db->query('UPDATE lotesinv SET existen='.$row->existen.' WHERE existen > 0 AND codigo='.$dbcodigo);
						}else{
							// Deja los mas nuevos
							if ($lotex>0 ){
								$m = 0;
							while ( $lotex <> $sinvexis ){
								if ( $m  > 10   ) die("lotex= ${lotex} INV=${sinvexis} ".$dbcodigo.' UPDATE lotesinv SET existen=0 WHERE id='.$id);
								$dife = $sinvexis - $lotex;
								if ( $sinvexis >= $lotex ){
									//Suma al mas nuevo
									$id = $this->datasis->dameval('SELECT id FROM lotesinv WHERE existen > 0 AND codigo='.$dbcodigo.' ORDER BY vence DESC LIMIT 1');
									if ( $id == '') echo 'SELECT id FROM lotesinv WHERE existen > 0 AND codigo='.$dbcodigo.' ORDER BY vence DESC LIMIT 1';
									$this->db->query('UPDATE lotesinv SET existen=existen+'.$dife.' WHERE id='.$id);
								}else{
									//Resta al mas viejo
									$id  = $this->datasis->dameval('SELECT id FROM lotesinv      WHERE existen > 0 AND codigo='.$dbcodigo.' ORDER BY vence ASC LIMIT 1');
									$hay = $this->datasis->dameval('SELECT existen FROM lotesinv WHERE id= '.$id);   //existen > 0 AND codigo='.$dbcodigo.' ORDER BY vence ASC LIMIT 1');
									if ( $hay > ABS($dife)){
										$this->db->query('UPDATE lotesinv SET existen=existen-'.abs($dife).' WHERE id='.$id);
									}else{
										$this->db->query('UPDATE lotesinv SET existen=0 WHERE id='.$id);
									}
								}
								$lotex = $this->datasis->dameval('SELECT SUM(existen) FROM lotesinv WHERE codigo='.$dbcodigo);
								if ( ! is_numeric($lotex) ) 
								$m++;
							}}
						}
					}
				}}
			}
		}
		echo 'Ajuste';
		
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('barras');
		$grid->label('Barras');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
		));


		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('existen');
		$grid->label('Cantidad');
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


		$grid->addField('precio');
		$grid->label('Precio');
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

		$grid->addField('exisinv');
		$grid->label('Inventario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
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

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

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


		//$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('LOTESINV','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('LOTESINV','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('LOTESINV','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('LOTESINV','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: lotesinvadd, editfunc: lotesinvedit, delfunc: lotesinvdel, viewfunc: lotesinvshow");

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
		$mWHERE = $grid->geneTopWhere('view_lotesinv');

		$response   = $grid->getData('view_lotesinv', array(array()), array(), false, $mWHERE, 'codigo' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Tabla Adjunta
	function tabla($id){
		$id  = intval($id);
		$sal = '';
		if($id>0){
			$codigo   = $this->datasis->dameval("SELECT codigo FROM lotesinv WHERE id=${id}");
			$dbcodigo = $this->db->escape($codigo);
			$sinv     = $this->datasis->damereg("SELECT * FROM sinv WHERE codigo=${dbcodigo}");

/*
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
*/

			$sql="SELECT * FROM itsinv WHERE existen<>0 AND codigo=${dbcodigo}";
			$query = $this->db->query($sql);
			if($query->num_rows() > 0){
				$sal .= '<table>';
				$sal .= '<tr><th>Almacen</th>';
				$sal .= '<th>Existencia</th></tr>';
				foreach($query->result() as $row){
					$sal .= '<tr><td>'.$row->alma.'</td>';
					$sal .= '<td>'.$row->existen.'</td></tr>';
				}
				$sal .= '</table>';
			}
		}
		echo $sal;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "codigo";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
/*
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM lotesinv WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('lotesinv', $data);
					echo "Registro Agregado";

					logusu('LOTESINV',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";
*/
				echo "Para agregar es por maestro de inventario!!!";


		} elseif($oper == 'edit') {
			$nuevo    = $data['lote'];
			$lotea    = $this->datasis->dameval("SELECT lote FROM lotesinv WHERE id=$id");
			$lote     = $data['lote'];
			$vence    = $data['vence'];
			$existen  = $data['existen'];
			$precio   = $data['precio'];

			$data = array();
			$data['lote']    = $lote;
            $data['vence']   = $vence;   
            $data['existen'] = $existen;
            $data['precio']  = $precio;
			
			$this->db->where("id", $id);
			$this->db->update('lotesinv', $data);
			logusu('LOTESINV',"Lote id=".$id.' '.$lotea.' => '.$lote." MODIFICADO");
			echo "Registro Modificado";

		} elseif($oper == 'del') {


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

		$edit = new DataEdit('', 'lotesinv');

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

		$edit->alma = new inputField('Alma','alma');
		$edit->alma->rule='';
		$edit->alma->size =6;
		$edit->alma->maxlength =4;

		$edit->lote = new inputField('Lote','lote');
		$edit->lote->rule='';
		$edit->lote->size =14;
		$edit->lote->maxlength =12;

		$edit->vence = new dateonlyField('Vence','vence');
		$edit->vence->rule='chfecha';
		$edit->vence->calendar=false;
		$edit->vence->size =10;
		$edit->vence->maxlength =8;

		$edit->existen = new inputField('Existen','existen');
		$edit->existen->rule='numeric';
		$edit->existen->css_class='inputnum';
		$edit->existen->size =15;
		$edit->existen->maxlength =13;

		$edit->precio = new inputField('Precio','precio');
		$edit->precio->rule='numeric';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =19;
		$edit->precio->maxlength =17;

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
			//$data['content']  =  $this->load->view('view_lotesinv', $conten, false);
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
		if (!$this->db->table_exists('lotesinv')) {
			$mSQL="CREATE TABLE `lotesinv` (
			  `codigo` varchar(15) NOT NULL DEFAULT '',
			  `alma` varchar(4) NOT NULL DEFAULT '',
			  `lote` varchar(12) NOT NULL DEFAULT '',
			  `vence` date DEFAULT '0000-00-00',
			  `existen` decimal(13,2) DEFAULT 0.00,
			  `precio` decimal(17,2) DEFAULT 0.00,
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `codigo` (`codigo`,`alma`,`lote`)
			) ENGINE=MyISAM AUTO_INCREMENT=4877 DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}


		if (!$this->db->table_exists('wiew_lotesinv')) {
			$mSQL="
			CREATE ALGORITHM=UNDEFINED 
			DEFINER=`datasis`@`::1` SQL 
			SECURITY INVOKER 
			VIEW `view_lotesinv` AS select `a`.`codigo` AS `codigo`,`a`.`alma` AS `alma`,`a`.`lote` AS `lote`,`a`.`vence` AS `vence`,`a`.`existen` AS `existen`,`a`.`precio` AS `precio`,`a`.`id` AS `id`,`b`.`descrip` AS `descrip`,`b`.`barras` AS `barras`,`b`.`existen` AS `exisinv` from (`lotesinv` `a` join `sinv` `b` on(`a`.`codigo` = `b`.`codigo`)) 
			where `b`.`lote` = 'S'";
			$this->db->query($mSQL);
		}

		//$campos=$this->db->list_fields('lotesinv');
		//if(!in_array('<#campo#>',$campos)){ }


	}
}

?>
