<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Fcorreo extends Controller {
	var $mModulo = 'FCORREO';
	var $titp    = 'CORREOS MODELO';
	var $tits    = 'CORREOS MODELO';
	var $url     = 'supervisor/fcorreo/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'FCORREO', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'930','titulo'=>'Modelos de Correos','mensaje'=>'Modelos de Correos','panel'=>'COMUNICACION','ejecutar'=>'supervisor/fcorreo','target'=>'popu','visible'=>'S','pertenece'=>'9','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('FCORREO', 'JQ');
		$param['otros']       = $this->datasis->otros('FCORREO', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('fcorreo', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'fcorreo', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'fcorreo', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('fcorreo', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '500', '700' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '400', '600' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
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
			'hidden'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:80, maxlength: 80 }',
		));


		$grid->addField('asunto');
		$grid->label('Asunto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:80, maxlength: 80 }',
		));

/*
		$grid->addField('mensaje');
		$grid->label('Mensaje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));

*/
		$grid->addField('remite');
		$grid->label('Remite');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:80, maxlength: 80 }',
		));


		$grid->addField('adjuntos');
		$grid->label('Adjuntos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:250, maxlength: 250 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('FCORREO','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('FCORREO','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('FCORREO','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('FCORREO','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: fcorreoadd, editfunc: fcorreoedit, delfunc: fcorreodel, viewfunc: fcorreoshow");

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
		$mWHERE = $grid->geneTopWhere('fcorreo');

		$response   = $grid->getData('fcorreo', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM fcorreo WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('fcorreo', $data);
					echo "Registro Agregado";

					logusu('FCORREO',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM fcorreo WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM fcorreo WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE fcorreo SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("fcorreo", $data);
				logusu('FCORREO',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('fcorreo', $data);
				logusu('FCORREO',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM fcorreo WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM fcorreo WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM fcorreo WHERE id=$id ");
				logusu('FCORREO',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'fcorreo');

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

/*
		$edit->Id = new inputField('Id','Id');
		$edit->Id->rule='integer';
		$edit->Id->css_class='inputonlynum';
		$edit->Id->size =8;
		$edit->Id->maxlength =6;
*/
		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =62;
		$edit->nombre->maxlength =80;

		$edit->asunto = new inputField('Asunto','asunto');
		$edit->asunto->rule='';
		$edit->asunto->size =62;
		$edit->asunto->maxlength =80;

		$edit->remite = new inputField('Remite','remite');
		$edit->remite->rule='';
		$edit->remite->size =62;
		$edit->remite->maxlength =80;

		$edit->adjuntos = new inputField('Adjuntos','adjuntos');
		$edit->adjuntos->rule='';
		$edit->adjuntos->size = 62;
		$edit->adjuntos->maxlength =250;

		$edit->mensaje = new editorField('Mensaje','mensaje');
		$edit->mensaje->rule='';
		$edit->mensaje->cols = 100;
		$edit->mensaje->rows = 15;

		$edit->consulta1 = new textareaField('Consulta','consulta1');
		$edit->consulta1->rule='';
		$edit->consulta1->cols = 100;
		$edit->consulta1->rows = 15;

		$edit->consulta2 = new textareaField('Consulta','consulta2');
		$edit->consulta2->rule='';
		$edit->consulta2->cols = 100;
		$edit->consulta2->rows = 15;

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
			$data['content']  =  $this->load->view('view_fcorreo', $conten, false);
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
		if (!$this->db->table_exists('fcorreo')) {
			$mSQL="
			CREATE TABLE fcorreo (
				id int(6) unsigned NOT NULL AUTO_INCREMENT,
				nombre    varchar(80) NOT NULL DEFAULT '',
				asunto    varchar(80) NOT NULL DEFAULT '',
				mensaje   text,
				remite    varchar(80) DEFAULT NULL,
				adjuntos  varchar(250) DEFAULT NULL,
				consulta1 TEXT         DEFAULT NULL COMMENT 'SQL GRUPO',
				consulta2 TEXT         DEFAULT NULL COMMENT 'SQL INDIVIDUAL',
			PRIMARY KEY (id),
			KEY nombre (nombre)
			) 
			ENGINE=MyISAM  
			COMMENT='Formatos de Correos '
			";

			$this->db->query($mSQL);
		}

		// SI ESTA VACIO COLOCA UNOS POR DEFECTO
		$mSQL = "
		INSERT IGNORE INTO `fcorreo` (`id`, `nombre`, `asunto`, `mensaje`, `remite`, `adjuntos`) VALUES
        (1, 'FACTURA', '<#documento#> <#numero#>', '<p>Buen d&iacute;a,</p>\n\n<#empresa#> le informa que su <#documento#> ha sido procesada, adjunto encontrar&aacute; una copia de la misma. \n\n<table>\n<tr><td>Numero:</td><td><#numero#></td></tr>\n<tr><td>Fecha </td><td><#fecha#></td></tr>\n<tr><td>Monto : </td><td><#totalg#></td></tr>\n</table>\n\n<p>Gracias por su preferencia</p>\n\nAtentamente,<br />\n<#empresa#><br />\nConsulta nuestro Cat&aacute;logo Online a trav&eacute;s del link  http://issuu.com/zulaymotors<br />\nAvenida 2 entre Calles B y C, Zona Industrial de Paramillo <br />\nSan Crist&oacute;bal - Estado T&aacute;chira - Venezuela<br />\nRif: J-00000000-0   <br />\n<br />\n\n<table>\n<tr><td>Teléfonos</td><td>0058-276-3562924</td></tr> \n<tr><td>&nbsp;</td><td>0058-299-1111111</td></tr> \n<tr><td>&nbsp;</td><td>0414-7059889</td></tr>\n</table>\n<br />E-mail:  correo@dominio.com<br />\n\n', '', ''),
        (2, 'PRESUPUESTO', 'PRESUPUESTO <#numero#>', '<p>Buen d&iacute;a,</p>\n\n<p><#empresa#> le informa que su solicitud de presupuesto ha sido procesada bajo el n&uacute;mero <#numero#>, adjunto encontrar&aacute; la informaci&oacute;n correspondiente a los art&iacute;culos solicitados. Precios sujetos a cambio sin previo aviso. </p>\n\n<BR>\nAtentamente,<br />\nZulay Motors<br />\nConsulta nuestro Cat&aacute;logo Online a trav&eacute;s del link  http://issuu.com/zulaymotors<br />\nAvenida 2 entre Calles B y C, Zona Industrial de Paramillo <br />\nSan Crist&oacute;bal - Estado T&aacute;chira - Venezuela<br />\nRif: J-00000000-0   <br />\n<br />\n\n<table>\n<tr><td>Teléfonos</td><td>0058-299-1111111</td></tr> \n<tr><td>&nbsp;</td><td>0058-299-1111111</td></tr> \n<tr><td>&nbsp;</td><td>0414-1111111</td></tr>\n</table>\n<br />E-mail:  correo@dominio.com<br />\n', '', ''),
        (3, 'PEDIDO', 'PEDIDO <#numero#>', '<p>Buen d&iacute;a,</p>\n\n<#empresa#> le informa que su factura ha sido procesada,, adjunto encontrar&aacute; una copia de la misma. \n\n<table>\n<tr><td>Numero:</td><td><#numero#></td></tr>\n<tr><td>Fecha </td><td><#fecha#></td></tr>\n<tr><td>Monto : </td><td><#totalg#></td></tr>\n</table>\n\n<p>Gracias por su compra</p>\n\nAtentamente,<br />\nZulay Motors<br />\nConsulta nuestro Cat&aacute;logo Online a trav&eacute;s del link  http://issuu.com/zulaymotors<br />\nAvenida 2 entre Calles B y C, Zona Industrial de Paramillo <br />\nSan Crist&oacute;bal - Estado T&aacute;chira - Venezuela<br />\nRif: J-00000000-0   <br />\n<br />\n\n<table>\n<tr><td>Teléfonos</td><td>0058-276-3562924</td></tr> \n<tr><td>&nbsp;</td><td>0058-299-1111111</td></tr> \n<tr><td>&nbsp;</td><td>0414-7059889</td></tr>\n</table>\n<br />E-mail:  correo@dominio.com<br />\n', '', ''),
        (4, 'OTINND', 'NOTA DE DEBITO <#numero#>', '<p>Buen d&iacute;a,</p>\n\n<#empresa#> Motors le informa que se ha generado una Nota de Debito, adjunto encontrar&aacute una copia de la misma. \n\n<table>\n<tr><td>Numero:</td><td><#numero#></td></tr>\n<tr><td>Fecha </td><td><#fecha#></td></tr>\n<tr><td>Monto : </td><td><#totalg#></td></tr>\n</table>\n\n<p>Gracias</p>\n\nAtentamente,<br />\nZulay Motors<br />\nConsulta nuestro Cat&aacute;logo Online a trav&eacute;s del link  http://issuu.com/zulaymotors<br />\nAvenida 2 entre Calles B y C, Zona Industrial de Paramillo <br />\nSan Crist&oacute;bal - Estado T&aacute;chira - Venezuela<br />\nRif: J-00000000-0   <br />\n<br />\n\n<table>\n<tr><td>Teléfonos</td><td>0058-276-3562924</td></tr> \n<tr><td>&nbsp;</td><td>0058-299-1111111</td></tr> \n<tr><td>&nbsp;</td><td>0414-7059889</td></tr>\n</table>\n<br />E-mail:  correo@dominio.com<br />\n\n', '', '');
		";
		$this->db->query($mSQL);

		$campos=$this->db->list_fields('fcorreo');
        if(!in_array('consulta1', $campos)) $this->db->query("ALTER TABLE fcorreo ADD COLUMN consulta1 TEXT NULL DEFAULT NULL COMMENT 'SQL GRUPO'");
        if(!in_array('consulta2', $campos)) $this->db->query("ALTER TABLE fcorreo ADD COLUMN consulta2 TEXT NULL DEFAULT NULL COMMENT 'SQL INDIVIDUAL'");
	}
}

?>
