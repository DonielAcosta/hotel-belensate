<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Invfelote extends Controller {
	var $mModulo = 'INVFELOTE';
	var $titp    = 'Lotes de Toma de Inventario';
	var $tits    = 'Lotes de Toma de Inventario';
	var $url     = 'inventario/invfelote/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'INVFELOTE', $ventana=0, $this->titp  );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'339','titulo'=>'Lotes de Toma de Inventario','mensaje'=>'Lotes de Toma de Inventario','panel'=>'TOMA DE INVENTARIO','ejecutar'=>'inventario/invfelote','target'=>'popu','visible'=>'S','pertenece'=>'300','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 925, 600, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array("id"=>"felimina",   "img"=>"images/delete.png",  "alt" => "Eliminar", "label"=>"Eliminar"));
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
		$param['listados']    = $this->datasis->listados('INVFELOTE', 'JQ');
		$param['otros']       = $this->datasis->otros('INVFELOTE', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('invfelote', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'invfelote', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'invfelote', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('invfelote', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';


		$bodyscript .= '
		$("#felimina").click(
		function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
			$.prompt("<h1>Desea eliminar este registro?</h1>",
				{
					buttons: { Eliminar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.post("'.site_url($this->url.'/elimina')."/".'"+id,
							function(data){
								$("'.$ngrid.'").trigger("reloadGrid");
								alert(data);
							});
						}
					}
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		})';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	function elimina($id){
		$this->db->query('DELETE FROM invfelote WHERE id='.$id);
		echo 'Registro eliminado '.$id;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:80, maxlength: 100 }',
		));


		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 20 }',
		));


		$grid->addField('flote');
		$grid->label('Flote');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('parcial');
		$grid->label('Parcial');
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


		$grid->addField('id_invf');
		$grid->label('Id_invf');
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

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('INVFELOTE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('INVFELOTE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('INVFELOTE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('INVFELOTE','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: invfeloteadd, editfunc: invfeloteedit, delfunc: invfelotedel, viewfunc: invfeloteshow");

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
		$mWHERE = $grid->geneTopWhere('invfelote');

		$response   = $grid->getData('view_invfelote', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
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
				$check = $this->datasis->dameval("SELECT count(*) FROM invfelote WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('invfelote', $data);
					echo "Registro Agregado";

					logusu('INVFELOTE',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM invfelote WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM invfelote WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE invfelote SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("invfelote", $data);
				logusu('INVFELOTE',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('invfelote', $data);
				logusu('INVFELOTE',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM invfelote WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM invfelote WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM invfelote WHERE id=$id ");
				logusu('INVFELOTE',"Registro ????? ELIMINADO");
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
			$("#flote").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'invfelote');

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
		$edit->codigo->readonly='true';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->lote = new inputField('Lote','lote');
		$edit->lote->rule='';
		$edit->lote->size =10;
		$edit->lote->maxlength =20;

		$edit->flote = new dateonlyField('Flote','flote');
		$edit->flote->rule='chfecha';
		$edit->flote->calendar=false;
		$edit->flote->size =10;
		$edit->flote->maxlength =8;

		$edit->parcial = new inputField('Parcial','parcial');
		$edit->parcial->rule='numeric';
		$edit->parcial->readonly='true';
		$edit->parcial->css_class='inputnum';
		$edit->parcial->size =19;
		$edit->parcial->maxlength =17;

		$edit->id_invf = new inputField('Id_invf','id_invf');
		$edit->id_invf->rule='integer';
		$edit->id_invf->readonly='true';
		$edit->id_invf->css_class='inputonlynum';
		$edit->id_invf->size =13;
		$edit->id_invf->maxlength =11;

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
			//$data['content']  =  $this->load->view('view_invfelote', $conten, false);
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
		//$primary =implode(',',$do->pk);
		//$this->db->query('DELETE FROM invfelote WHERE id='.$primary);
		//die('DELETE FROM invfelote WHERE id='.$primary);
		$do->error_message_ar['pre_del']='Registro eliminado';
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
		if (!$this->db->table_exists('invfelote')) {
			$mSQL='
			CREATE TABLE invfelote (
			   codigo  varchar(15) NOT NULL DEFAULT "",
			   lote    varchar(20) NOT NULL DEFAULT "",
			   flote   date        NOT NULL DEFAULT "0000-00-00",
			   parcial decimal(17,2)       DEFAULT 0,
			   id_invf int(11)    NOT NULL DEFAULT 0,
			   id      int(11)    NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id)
			) 
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('view_invfelote')) {
			$mSQL = '
				CREATE ALGORITHM=UNDEFINED 
				DEFINER=`'.$this->db->username.'`@`'.$this->db->hostname.'` 
				SQL SECURITY INVOKER 
				VIEW view_invfelote AS 
				SELECT a.codigo,b.descrip,a.lote,a.flote,a.parcial, a.id 
				FROM (invfelote a JOIN sinv b on(a.codigo = b.codigo))';
			$this->db->simple_query($mSQL);
		}
	}
}

?>
