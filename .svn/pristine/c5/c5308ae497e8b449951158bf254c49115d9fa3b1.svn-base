<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Evalf extends Controller {
	var $mModulo = 'EVALF';
	var $titp    = 'Funciones/Aspectos';
	var $tits    = 'Funciones/Aspectos';
	var $url     = 'nomina/evalf/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'EVALF', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'734','titulo'=>'Funciones/Aspectos','mensaje'=>'Funciones/Aspectos','panel'=>'EVALUACION','ejecutar'=>'nomina/evalf','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('EVALF', 'JQ');
		$param['otros']       = $this->datasis->otros('EVALF', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('evalf', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'evalf', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'evalf', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('evalf', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '480' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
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
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('grupo');
		$grid->label('Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('cargo');
		$grid->label('Cargo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:100, maxlength: 100 }'
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('base');
		$grid->label('Base');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('porcent');
		$grid->label('Porcentaje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 3 }'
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
					var ret = $(gridId1).jqGrid(\'getRowData\',id);
					$("#ladicional").html("<p><b><i>Ponderaciones del Cargo:</i></b> "+ret.cargo+"</p>");
					$.ajax({
						url: "'.site_url($this->url.'tabla').'/"+id,
						success: function(data){
							$("#ladicional").append(data);
						}
					});
				}
			}'
		);







		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('EVALF','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('EVALF','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('EVALF','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('EVALF','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: evalfadd, editfunc: evalfedit, delfunc: evalfdel, viewfunc: evalfshow");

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
	// Tabla
	function tabla($id){
		$mSQL = "
		SELECT grupo,cargo,descrip, propia, comun, (propia+comun) total FROM(
			SELECT a.grupo,a.cargo, b.descrip, SUM(a.porcent) propia FROM evalf a 
			join carg b on a.cargo=b.cargo
			WHERE a.cargo 
			IN( 
				SELECT cargo from evalf 
				WHERE id = ${id} ) 
			
			GROUP BY a.cargo)aa
			JOIN (SELECT SUM(porcent) comun FROM evalf WHERE cargo='') bb";
		$salida = '';
		$evalp = $this->datasis->damereg($mSQL); 
		if (!empty($evalp)){
			$salida .= '<table style="font-size:8pt;width:100%;border:1px solid;">';
			$salida .= '<tr><td style="background:#E5E5E5;"><b>Nombre del Cargo</b></td></tr>';
			$salida .= '<tr><td>'.$evalp['descrip'].'</td></tr>';
			$salida .= '<tr><td style="background:#E5E5E5;"><b>Pond Propia del Cargo</b></td></tr><tr><td>'.$evalp['propia'].'</td></tr>';
			$salida .= '<tr><td style="background:#E5E5E5;"><b>Pond Común</b></td></tr><tr><td>'.$evalp['comun'].'</td></tr>';
			if($evalp['total']<>100){
			$salida .= '<tr><td style="background:#E5E5E5;"><b>Pond TOTAL</b></td></tr><tr><td><font color="red">'.$evalp['total'].'</td></tr>';
			}else{
				$salida .= '<tr><td style="background:#E5E5E5;"><b>Pond TOTAL</b></td></tr><tr><td><font color="blue">'.$evalp['total'].'</td></tr>';	
			}
			$salida .= '</table>';
		}
		echo $salida;
	}










	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('evalf');

		$response   = $grid->getData('evalf', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM evalf WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('evalf', $data);
					echo "Registro Agregado";

					logusu('EVALF',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM evalf WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM evalf WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE evalf SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("evalf", $data);
				logusu('EVALF',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('evalf', $data);
				logusu('EVALF',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM evalf WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM evalf WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM evalf WHERE id=$id ");
				logusu('EVALF',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'evalf');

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

		$edit->grupo = new dropdownField('Grupo', 'grupo');
		$edit->grupo->rule = 'required';
		$edit->grupo->option("",'--Seleccione un grupo--');
		$edit->grupo->options('SELECT id, grupo FROM evalg ORDER BY grupo');
		$edit->grupo->style = 'width:250px';

		$edit->cargo = new dropdownField('Cargo', 'cargo');
		$edit->cargo->style = 'width:200px;';
		$edit->cargo->option('', 'Si aplica seleccione');
		$edit->cargo->options('SELECT cargo, CONCAT(descrip, " ", cargo) descrip FROM carg ORDER BY descrip');

		$edit->nombre = new textareaField('Nombre','nombre');
		$edit->nombre->rule='required';
		$edit->nombre->cols =50;
		$edit->nombre->rows =3;
		
		$edit->descrip = new textareaField('Descripcion','descrip');
		$edit->descrip->rule='';
		$edit->descrip->cols =50;
		$edit->descrip->rows =3;

		$edit->base = new inputField('Base','base');
		$edit->base->rule='integer';
		$edit->base->rule='required';
		$edit->base->css_class='inputonlynum';
		$edit->base->size =12;
		$edit->base->maxlength =10;

		$edit->activo = new checkboxField('Activo', 'activo', 'S','N');
		$edit->activo->insertValue='S';
		$edit->activo->rule='enum[S,N]';

		$edit->porcent = new inputField('Porcentaje','porcent');
		$edit->porcent->rule        = 'integer';
		$edit->porcent->rule        = 'required';
		$edit->porcent->css_class   = 'inputonlynum';
		$edit->porcent->insertValue = 0.00;
		$edit->porcent->size        = 12;
		$edit->porcent->maxlength   = 10;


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
			//$data['content']  =  $this->load->view('view_evalf', $conten, false);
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
		return true;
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
		if (!$this->db->table_exists('evalf')) {
			$mSQL="
			CREATE TABLE evalf (
				id      INT(11)        NOT NULL AUTO_INCREMENT,
				grupo   INT(11)        NOT NULL,
				cargo   VARCHAR(8)         NULL,
				nombre  VARCHAR(300)       NULL,
				descrip TEXT               NULL,
				base    INT(11)        NOT NULL DEFAULT '10',
				activo  VARCHAR(1)         NULL DEFAULT 'S',
				porcent DECIMAL(10,2)  NOT NULL DEFAULT '0',
			  PRIMARY KEY (id)
			) ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('evalf');
		if(!in_array('porcent', $campos)) $this->db->query('ALTER TABLE evalf ADD COLUMN porcent DECIMAL(10,2) NULL DEFAULT 0 ');
	}
}

?>
