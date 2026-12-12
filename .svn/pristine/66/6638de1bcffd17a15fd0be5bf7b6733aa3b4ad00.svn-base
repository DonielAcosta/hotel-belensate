<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Fedi extends Controller {
	var $mModulo = 'FEDI';
	var $titp    = 'EDIFICIOS TARIFA FIJA';
	var $tits    = 'EDIFICIOS TARIFA FIJA';
	var $url     = 'gas/fedi/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'FEDI', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'243','titulo'=>'Edificios','mensaje'=>'Edificio','panel'=>'GAS','ejecutar'=>'gas/fedi','target'=>'popu','visible'=>'S','pertenece'=>'2','ancho'=>900,'alto'=>600));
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
		//$grid->wbotonadd(array("id"=>"funcion",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
		$grid->wbotonadd(array("id"=>"fediftarif", "img"=>"images/engrana.png", "alt" => "Cambia Tarifas",      "label"=>"Cambio de Tarifas"));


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
		$param['listados']    = $this->datasis->listados('FEDI', 'JQ');
		$param['otros']       = $this->datasis->otros('FEDI', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('fedi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'fedi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'fedi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('fedi', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '
		$("#fediftarif").click( function(){ 
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Edificio "+ret.codigo+" "+ret.edificio+"</h1><table>"+
					"<tr><td>Tarifa Anterior</td><td><input id=\'mtarifa1\' name=\'mtarifa1\' size=\'10\' class=\'input\' value=\'\'> Coloque la tarifa actual</td></tr>"+
					"<tr><td>Tarifa Nueva   </td><td><input id=\'mtarifa2\' name=\'mtarifa2\' size=\'10\' class=\'input\' value=\'\'> Coloque la tarifa nueva</td></tr>"+
					"</table>";
				var mgene = {
				state0: {
					html: mcome1,
					buttons: {Cancelar: 0, Aceptar: 1 },
					focus: 1,
					submit:function(e,v,m,f){
						if(v == 1 ){
							e.preventDefault();
							$.post(\''.site_url('gas/fedi/ediftarif').'\',{ tarifa1: f.mtarifa1, fid: id, tarifa2: f.mtarifa2 })
							.done( function(data){ 
								alert(data);
								$.prompt.close();
							});
						return false;
					}}
				}};
				$.prompt(mgene);
			} else { 
				$.prompt("<h1>Por favor Seleccione un Cliente</h1>");
			}
		});';



		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	//
	function ediftarif() {
		$id      = intval($this->input->post('fid'));
		$tarifa1 = intval($this->input->post('tarifa1'));
		$tarifa2 = intval($this->input->post('tarifa2'));

		if ( $tarifa1 == $tarifa2 ){
			echo 'Las tarifas no pueden ser iguales';
			return true;
		}

		if ( $tarifa1 == 0 || $tarifa2 == 0 ){
			echo 'Las tarifas no pueden ser 0';
			return true;
		}

		if ( $tarifa1 > 8 || $tarifa2 > 8 ){
			echo 'Las tarifas no pueden ser mayores que 8';
			return true;
		}

		$codigo = $this->datasis->dameval('SELECT codigo FROM fedi WHERE id='.$this->db->escape($id));

		if ( $codigo == '' ){
			echo 'Error en el codigo del edificio';
			return true;
		}

		$mSQL = "UPDATE scli SET tarifa=${tarifa2} WHERE tarifa = ${tarifa1} AND codigo LIKE '${codigo}%'";
		$this->db->query($mSQL);

		echo 'Tarifas cambiadas ';
	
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


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('edificio');
		$grid->label('Edificio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('zona');
		$grid->label('Zona');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('urbaniz');
		$grid->label('Urbaniz');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('tanque');
		$grid->label('Tanque');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('apt_1hab');
		$grid->label('Apt_1hab');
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


		$grid->addField('apt_2hab');
		$grid->label('Apt_2hab');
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


		$grid->addField('apt_3hab');
		$grid->label('Apt_3hab');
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


		$grid->addField('apt_4hab');
		$grid->label('Apt_4hab');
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


		$grid->addField('apt_5hab');
		$grid->label('Apt_5hab');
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


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('function(id){
				if(id){
					var ret = $(gridId1).getRowData(id);
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			}
		');


		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('FEDI','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('FEDI','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('FEDI','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('FEDI','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: fediadd, editfunc: fediedit, delfunc: fedidel, viewfunc: fedishow");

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
	// Anexo 
	function tabla($id=0){
		$id = intval($id);
		if($id==0){
			$id = isset($_REQUEST['id'])  ? intval($_REQUEST['id']) : 0;
		}
		$salida = '';

		if($id>0){
			$fedi  = $this->datasis->damerow("SELECT * FROM fedi WHERE id=${id} LIMIT 1");
			if(empty($fedi)){
				return '';
			}
			$codigo = $fedi['codigo'];
			$mSQL  = "SELECT tarifa, count(*) cana FROM scli WHERE codigo like '${codigo}%' GROUP BY tarifa ";
			$query = $this->db->query($mSQL);
			$saldo = 0;
			if($query->num_rows() > 0){
				$salida .= '<table width=\'100%\' border=1>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan=\'3\'>Tarifas del edificio</td></tr>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Tarifa</td><td align=\'center\'>Cantidad</td></tr>';
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['tarifa'].'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['cana'],0).'</td>';
					$salida .= '</tr>';
				}
				//$salida .= '<tr bgcolor=\'#d7c3c7\'><td colspan=\'4\' align=\'center\'>Saldo : <b>'.nformat($saldo).'</b></td></tr>';
				$salida .= '</table>';
			}
			$query->free_result();
		}
		echo $salida;
	}


	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('fedi');

		$response   = $grid->getData('fedi', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM fedi WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('fedi', $data);
					echo "Registro Agregado";

					logusu('FEDI',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM fedi WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM fedi WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE fedi SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("fedi", $data);
				logusu('FEDI',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('fedi', $data);
				logusu('FEDI',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM fedi WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM fedi WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM fedi WHERE id=$id ");
				logusu('FEDI',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'fedi');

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
		$edit->codigo->size =7;
		$edit->codigo->maxlength =5;

		$edit->edificio = new inputField('Edificio','edificio');
		$edit->edificio->rule='';
		$edit->edificio->size =52;
		$edit->edificio->maxlength =50;

		$edit->zona = new dropdownField('Zona', 'zona');
		$edit->zona->rule = 'trim|required';
		$edit->zona->option('','Seleccionar');
		$edit->zona->options('SELECT TRIM(codigo) AS codigo, CONCAT(codigo," ", nombre) nombre FROM zona ORDER BY nombre');
		$edit->zona->style = 'width:166px';

		$edit->urbaniz = new inputField('Urbaniz','urbaniz');
		$edit->urbaniz->rule='';
		$edit->urbaniz->size =52;
		$edit->urbaniz->maxlength =50;

		$edit->tanque = new dropdownField('Tanque','tanque');
		$edit->tanque->rule = 'trim|required';
		$edit->tanque->option('','Seleccionar');
		$edit->tanque->options('SELECT tanque, CONCAT_WS(" ",tanque,capacidad, ubica1, nombre)  nombre FROM ftan ORDER BY tanque');
		$edit->tanque->style = 'width:250px';

		$edit->apt_1hab = new inputField('1 habitacion','apt_1hab');
		$edit->apt_1hab->rule='integer';
		$edit->apt_1hab->css_class='inputonlynum';
		$edit->apt_1hab->size =5;
		$edit->apt_1hab->maxlength =13;

		$edit->apt_2hab = new inputField('2 habitaciones','apt_2hab');
		$edit->apt_2hab->rule='integer';
		$edit->apt_2hab->css_class='inputonlynum';
		$edit->apt_2hab->size =5;
		$edit->apt_2hab->maxlength =11;

		$edit->apt_3hab = new inputField('3 habitaciones','apt_3hab');
		$edit->apt_3hab->rule='integer';
		$edit->apt_3hab->css_class='inputonlynum';
		$edit->apt_3hab->size =5;
		$edit->apt_3hab->maxlength =11;

		$edit->apt_4hab = new inputField('4 habitaciones','apt_4hab');
		$edit->apt_4hab->rule='integer';
		$edit->apt_4hab->css_class='inputonlynum';
		$edit->apt_4hab->size =5;
		$edit->apt_4hab->maxlength =11;

		$edit->apt_5hab = new inputField('5 habitaciones','apt_5hab');
		$edit->apt_5hab->rule='integer';
		$edit->apt_5hab->css_class='inputonlynum';
		$edit->apt_5hab->size =5;
		$edit->apt_5hab->maxlength =11;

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
			//$data['content']  =  $this->load->view('view_fedi', $conten, false);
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
		if (!$this->db->table_exists('fedi')) {
			$mSQL="CREATE TABLE `fedi` (
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `codigo` char(5) DEFAULT NULL,
			  `edificio` char(15) DEFAULT NULL,
			  `zona` char(15) DEFAULT NULL,
			  `urbaniz` char(15) DEFAULT NULL,
			  `tanque` char(3) DEFAULT NULL,
			  `apt_1hab` int(11) DEFAULT NULL,
			  `apt_2hab` int(11) DEFAULT NULL,
			  `apt_3hab` int(11) DEFAULT NULL,
			  `apt_4hab` int(11) DEFAULT NULL,
			  `apt_5hab` int(11) DEFAULT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB AUTO_INCREMENT=269 DEFAULT CHARSET=utf8";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('fedi');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

//(tipoa, numa, codigoa, desca, cana, preca, tota, iva, fecha, cod_cli, pond, transac, estampa, hora, usuario )

