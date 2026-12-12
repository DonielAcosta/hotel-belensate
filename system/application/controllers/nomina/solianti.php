<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Solianti extends Controller {
	var $mModulo = 'SOLIANTI';
	var $titp    = 'Solicitud de anticipo';
	var $tits    = 'Solicitud de anticipo';
	var $url     = 'nomina/solianti/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SOLIANTI', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'722','titulo'=>'Solicitud de anticipo','mensaje'=>'Solicitud de anticipo','panel'=>'SOLICITUDES','ejecutar'=>'nomina/solianti','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"imprimir",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Imp. Solicitud"));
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
		$param['listados']    = $this->datasis->listados('SOLIANTI', 'JQ');
		$param['otros']       = $this->datasis->otros('SOLIANTI', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('solianti', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'solianti', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'solianti', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('solianti', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		
		$bodyscript .= '});';
		// IMPRIME LA RETENCION DE IVA
		$bodyscript .= '
		$("#imprimir").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				window.open(\''.site_url('formatos/ver/SOLIANTI/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Por favor Seleccione una solicitud</h1>");
			}
		});';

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


		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));
/*
		$edit->medica    = new checkboxField("Salud",    "medica",   "S","N");
		$edit->construct = new checkboxField("Vivienda", "construc", "S","N");
		$edit->hipoteca  = new checkboxField("Hipoteca", "hipoteca", "S","N");
		$edit->estudio   = new checkboxField("Estudios", "estudio",  "S","N");
*/
		$grid->addField('medica');
		$grid->label('Salud');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('construct');
		$grid->label('Const.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('hipoteca');
		$grid->label('Hipoteca');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('estudio');
		$grid->label('Estudio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('solicitud');
		$grid->label('Solicitud');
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
		$grid->setAdd(    $this->datasis->sidapuede('SOLIANTI','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SOLIANTI','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SOLIANTI','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SOLIANTI','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: soliantiadd, editfunc: soliantiedit, delfunc: soliantidel, viewfunc: soliantishow");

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
		$mWHERE = $grid->geneTopWhere('solianti');

		$response   = $grid->getData('solianti', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM solianti WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('solianti', $data);
					echo "Registro Agregado";

					logusu('SOLIANTI',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM solianti WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM solianti WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE solianti SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("solianti", $data);
				logusu('SOLIANTI',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('solianti', $data);
				logusu('SOLIANTI',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM solianti WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM solianti WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM solianti WHERE id=$id ");
				logusu('SOLIANTI',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
		// Para cuando es el usuario y trabajador
		$usu = $this->input->post('usu');
		if (empty($usu)) $usu = 0;

		$script= '
		$(function() {
			$("#solicitud").datepicker({dateFormat:"dd/mm/yy"});
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		';

		$script .= '
			$("#codigo").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscapers').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#nombre").val("");
									$("#nombre_val").text("");
								}else{
									$.each(data,
										function(i, val){
											sugiere.push( val );
										}
									);
								}
								add(sugiere);
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#codigo").attr("readonly", "readonly");
					$("#nombre").val(ui.item.nombre);
					$("#nombre_val").text(ui.item.nombre);
					setTimeout(function() {  $("#codigo").removeAttr("readonly"); }, 1500);
				}
			});
		';

		$script .= '
		});';


		$edit = new DataEdit('', 'solianti');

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

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->readonly=true;
		$edit->numero->rule='';
		$edit->numero->size =12;
		$edit->numero->maxlength =50;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required';
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$pers = array();
		if ( $usu ){
			$dbusuario = $this->db->escape($this->session->userdata('usuario'));
			$cedula    = $this->datasis->dameval('SELECT cedula FROM usuario WHERE us_codigo='.$dbusuario);
			$pers      = $this->datasis->damereg('SELECT * FROM pers WHERE CONCAT(nacional,cedula)="'.$cedula.'"');
		}
		
		if (!empty($pers)){
			$edit->codigo = new inputField('Trabajador','codigo');
			$edit->codigo->size = 12;
			$edit->codigo->readonly=true;
			$edit->codigo->mode='autohide';
			$edit->codigo->maxlength=15;
			$edit->codigo->insertValue = $pers['codigo'];
			$edit->codigo->rule='required|callback_chexiste';
	
			$edit->nombre =  new inputField('Nombre', 'nombre');
			$edit->nombre->size =40;
			$edit->nombre->insertValue = $pers['nombre'].' '.$pers['apellido'];
			$edit->nombre->maxlength=30;
			$edit->nombre->type='inputhidden';
			$edit->nombre->readonly=true;
		} else {
			$edit->codigo = new inputField('Trabajador','codigo');
			$edit->codigo->size = 12;
			$edit->codigo->mode='autohide';
			$edit->codigo->maxlength=15;
			$edit->codigo->rule='required|callback_chexiste';
	
			$edit->nombre =  new inputField('Nombre', 'nombre');
			$edit->nombre->size =40;
			$edit->nombre->maxlength=30;
			$edit->nombre->type='inputhidden';
		}
		$edit->medica    = new checkboxField("Salud",    "medica",   "S", "N");
		$edit->construct = new checkboxField("Vivienda", "construc", "S", "N");
		$edit->hipoteca  = new checkboxField("Hipoteca", "hipoteca", "S", "N");
		$edit->estudio   = new checkboxField("Estudios", "estudio",  "S", "N");

		$edit->solicitud = new dateonlyField('Solicitud:','solicitud');
		$edit->solicitud->insertValue = date('Y-m-d');
		$edit->solicitud->rule = 'required|chfecha';
		$edit->solicitud->calendar=false;
		$edit->solicitud->size =10;
		$edit->solicitud->maxlength = 8;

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
			$data['content']  =  $this->load->view('view_solianti', $conten, false);
		}
	}

	function _pre_insert($do){
		$numero   = $this->datasis->fprox_numero('nsolianti');
		$do->set('numero',$numero);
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
		if (!$this->db->table_exists('solianti')) {
			$mSQL="CREATE TABLE solianti (
				id       INT(11)     NOT NULL AUTO_INCREMENT,
				numero    VARCHAR(8)     NULL DEFAULT NULL,
				fecha     DATE           NULL DEFAULT NULL,
				codigo    VARCHAR(15) NOT NULL DEFAULT 'N',
				medica    VARCHAR(1)  NOT NULL DEFAULT 'N',
				construct VARCHAR(1)  NOT NULL DEFAULT 'N',
				hipoteca  VARCHAR(1)  NOT NULL DEFAULT 'N',
				estudio   VARCHAR(1)  NOT NULL DEFAULT 'N',
				solicitud DATE            NULL DEFAULT NULL,
			  PRIMARY KEY (id)
			) ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('solianti');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
