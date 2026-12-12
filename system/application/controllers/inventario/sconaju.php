<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Sconaju extends Controller {
	var $mModulo = 'SCONAJU';
	var $titp    = 'Ajuste de consignacion';
	var $tits    = 'Ajuste de consignacion';
	var $url     = 'inventario/sconaju/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->instalar();
		$this->datasis->modulo_nombre( 'SCONAJU', $ventana=0, $this->titp  );
	}

	function index(){
		/*if ( !$this->datasis->iscampo('sconaju','id') ) {
			$this->db->query('ALTER TABLE sconaju DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE sconaju ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE sconaju ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};*/
		$this->datasis->creaintramenu(array('modulo'=>'380','titulo'=>'Ajuste de consignacion','mensaje'=>'Ajuste de consignacion','panel'=>'CONSIGNACIONES','ejecutar'=>'inventario/sconaju','target'=>'popu','visible'=>'S','pertenece'=>'300','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1) );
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
		$param['listados']    = $this->datasis->listados('SCONAJU', 'JQ');
		$param['otros']       = $this->datasis->otros('SCONAJU', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('sconaju', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'sconaju', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'sconaju', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('sconaju', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '500' );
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

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:80, maxlength: 80 }',
		));


		$grid->addField('codnuevo');
		$grid->label('Codnuevo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('descnuevo');
		$grid->label('Descnuevo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:80, maxlength: 80 }',
		));


		$grid->addField('anteri');
		$grid->label('Anteri');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('ajuste');
		$grid->label('Ajuste');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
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
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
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
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('idcod');
		$grid->label('Id Codigo');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));


	/*	$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));*/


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
		$grid->setAdd(    $this->datasis->sidapuede('SCONAJU','INCLUIR%' ));
		$grid->setEdit(   false); //$this->datasis->sidapuede('SCONAJU','MODIFICA%'));
		$grid->setDelete( false); //$this->datasis->sidapuede('SCONAJU','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SCONAJU','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: sconajuadd, editfunc: sconajuedit, delfunc: sconajudel, viewfunc: sconajushow");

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
		$mWHERE = $grid->geneTopWhere('sconaju');

		$response   = $grid->getData('sconaju', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM sconaju WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('sconaju', $data);
					echo "Registro Agregado";

					logusu('SCONAJU',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM sconaju WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM sconaju WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE sconaju SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("sconaju", $data);
				logusu('SCONAJU',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('sconaju', $data);
				logusu('SCONAJU',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM sconaju WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM sconaju WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM sconaju WHERE id=$id ");
				logusu('SCONAJU',"Registro ????? ELIMINADO");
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
		
		});';

		$script= '
		$("#codnuevo").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "'.site_url('inventario/sconaju/buscacodnuevo').'",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#codnuevo").val("");
								$("#descnuevo").val("");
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
				$("#codnuevo").attr("readonly", "readonly");
				$("#codnuevo").val(ui.item.codigo);
				$("#descnuevo").val(ui.item.descrip);
				setTimeout(function() {  $("#codnuevo").removeAttr("readonly"); }, 1500);
			}
		});
';

		$script.= '

		$("#codigo").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function( req, add){
				$.ajax({
					url: "'.site_url('inventario/sconaju/buscacod').'",
					type: "POST",
					dataType: "json",
					data: {"q":req.term.trim(), "numero": $("#numero").val().trim() },
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#codigo").val("");
								$("#ajuste").val("");
								$("#anteri").val("");
								$("#idcod").val("");
							}else{
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							}
						},
				})
			},
			minLength: 2,
			select: function( event, ui ) {
				$("#codigo").attr("readonly", "readonly");
				$("#codigo").val(ui.item.codigo);
				$("#descrip").val(ui.item.descrip);
				$("#anteri").val(ui.item.cana);
				$("#idcod").val(ui.item.idcod);
				$("#codnuevo").focus();
				setTimeout(function() {  $("#codigo").removeAttr("readonly"); }, 1500);
			}
		});
		';

		$script.= '

		$("#numero").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function( req, add){
				$.ajax({
					url: "'.site_url('inventario/sconaju/buscanum').'",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#numero").val("");
							}else{
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							}
						},
				})
			},
			minLength: 2,
			select: function( event, ui ) {
				$("#numero").attr("readonly", "readonly");
				$("#numero").val(ui.item.numero);
				$("#codigo").focus();
				
				setTimeout(function() {  $("#numero").removeAttr("readonly"); }, 1500);
			}
		});
		';

		

		$edit = new DataEdit('', 'sconaju');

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
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;
		//$edit->numero->insertValue ='0000';

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =42;
		$edit->descrip->maxlength =80;

		$edit->codnuevo = new inputField('Codnuevo','codnuevo');
		$edit->codnuevo->rule='';
		$edit->codnuevo->size =17;
		$edit->codnuevo->maxlength =15;

		$edit->descnuevo = new inputField('Descnuevo','descnuevo');
		$edit->descnuevo->rule='';
		$edit->descnuevo->size =42;
		$edit->descnuevo->maxlength =80;

		$edit->anteri = new inputField('Anteri','anteri');
		$edit->anteri->rule='numeric';
		$edit->anteri->css_class='inputnum';
		$edit->anteri->size =14;
		$edit->anteri->maxlength =12;

		$edit->ajuste = new inputField('Ajuste','ajuste');
		$edit->ajuste->rule='numeric';
		$edit->ajuste->css_class='inputnum';
		$edit->ajuste->size =14;
		$edit->ajuste->maxlength =12;

		$edit->idcod = new inputField('Idcodigo','idcod');
		$edit->idcod->readonly=true;
		$edit->idcod->rule='numeric';
		$edit->idcod->css_class='inputnum';
		$edit->idcod->size =14;
		$edit->idcod->maxlength =15;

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
			echo $edit->output;
			//$conten['form']  =&  $edit;
			//$data['content']  =  $this->load->view('view_sconaju', $conten, false);
		}
	}

	// Busca Codigo
	function buscacod(){

		$numero = $this->input->post('numero');
		$mid    = $this->input->post('q');
	
		$comodin= $this->datasis->traevalor('COMODIN');
		//if($mid == false) $mid  = $this->input->post('term');
	
		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
	
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);
	
		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="
				SELECT TRIM(b.desca) AS descrip, TRIM(b.codigo) AS codigo, b.cana, a.existen, b.id idcod
				FROM itscon b
				JOIN sinv   a ON b.codigo = a.codigo
				WHERE b.numero = ${numero} AND (b.codigo LIKE ${qdb} OR b.desca LIKE ${qdb} )
				ORDER BY b.desca LIMIT 20";
			$cana=1;
	
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = '('.$this->datasis->en_utf8($row['codigo']).') '.$this->datasis->en_utf8($row['descrip']). ' '. $row['existen'];
					$retArray['value']    = $row['codigo'];
					$retArray['codigo']   = $this->datasis->en_utf8($row['codigo']);
					$retArray['descrip']  = $this->datasis->en_utf8($row['descrip']);
					$retArray['cana']     = $row['cana'];
					$retArray['idcod']    = $row['idcod'];
	
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	// Busca Codigo
	function buscacodnuevo(){

		$mid    = $this->input->post('q');
	
		$comodin= $this->datasis->traevalor('COMODIN');
		//if($mid == false) $mid  = $this->input->post('term');
	
		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
	
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);
	
		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="
				SELECT TRIM(b.descrip) AS descrip, TRIM(b.codigo) AS codigo, b.existen
				FROM sinv b
				WHERE b.codigo LIKE ${qdb} OR b.descrip LIKE ${qdb}
				ORDER BY b.descrip LIMIT 20";
			$cana=1;
	
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = '('.$this->datasis->en_utf8($row['codigo']).') '.$this->datasis->en_utf8($row['descrip']).' '. $row['existen'];
					$retArray['value']    = $row['codigo'];
					$retArray['codigo']   = $this->datasis->en_utf8($row['codigo']);
					$retArray['descrip']  = $this->datasis->en_utf8($row['descrip']);
	
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	// Busca Codigo
	function buscanum(){

		$mid    = $this->input->post('q');
	
		$comodin= $this->datasis->traevalor('COMODIN');
		//if($mid == false) $mid  = $this->input->post('term');
	
		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
	
		$qdb  = $this->db->escape('%'.$mid);
		$qba  = $this->db->escape($mid);
	
		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="
				SELECT TRIM(b.numero) AS numero, TRIM(b.nombre) AS nombre, b.fecha, b.tipod
				FROM scon b
				WHERE b.numero LIKE ${qdb} OR b.nombre LIKE ${qdb}
				ORDER BY b.numero LIMIT 20";
			$cana=1;
	
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = '('.$this->datasis->en_utf8($row['numero']).') '.$this->datasis->en_utf8($row['nombre']).' Tipo ('.$row['tipod'].')';
					$retArray['value']    = $row['numero'];
					$retArray['nombre']   = $this->datasis->en_utf8($row['nombre']);
					$retArray['fecha']    = $this->datasis->en_utf8($row['fecha']);
	
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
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

		// Obtiene los valores de los campos
		$numero    = $do->get('numero');
		$codigo    = $do->get('codigo');
		$codnuevo  = $do->get('codnuevo');
		$descnuevo = $do->get('descnuevo');
		$anteri    = $do->get('anteri');
		$ajuste    = $do->get('ajuste');
		$idcod     = $do->get('idcod');
		
		$tipod = $this->datasis->dameval('SELECT tipod FROM scon WHERE numero ='.$numero);
		//$existen   = $this->datasis->dameval('SELECT id FROM itscon WHERE codigo ='.$codigo);

		// Ingresa los datos a itscon

		if($ajuste > 0){

			$this->db->where('numero',$numero);
			$this->db->where('codigo',$codigo);
			$this->db->where('id',    $idcod);
			$this->db->update('itscon',array('cana'=>$ajuste));
		}

		if ($codnuevo !== '') {

			$this->db->where('numero',$numero);
			$this->db->where('codigo',$codigo);
			$this->db->where('id',    $idcod);
			$this->db->update('itscon',array('codigo'=>$codnuevo, 'desca'=>$descnuevo));	
		}

		$existen   = $this->datasis->dameval('SELECT existen FROM itsinv WHERE alma = "0001" AND codigo ='.$codigo);

	
		if ($tipod == 'R' && $anteri > $ajuste && $codnuevo == '' && $ajuste !== '') {
			
			$reintegro = $ajuste - $anteri  + $existen;

			$this->db->where('codigo',$codigo);
			$this->db->update('sinv',array('existen'=>$reintegro));

			$this->db->where('codigo',$codigo);
			$this->db->where('alma'  ,'0001');
			$this->db->update('itsinv',array('existen'=>$reintegro));

		}elseif($tipod == 'R' && $ajuste > $anteri && $codnuevo == ''){

			$reintegro = $ajuste - $anteri + $existen;

			/*$this->db->where('codigo',$codigo);
			$this->db->update('sinv',array('existen'=>$reintegro));*/

			$this->db->where('codigo',$codigo,'alma','0001');
			$this->db->where('alma'  ,'0001');
			$this->db->update('itsinv',array('existen'=>$reintegro));


		}elseif($tipod == 'R' && $codnuevo <> ''){

			$exisnuevo = $this->datasis->dameval('SELECT existen FROM itsinv WHERE alma = "0001" AND codigo ='.$codnuevo);

			$anterior  = $existen   - $anteri;
			$reintegro = $exisnuevo + $anteri;

			if($ajuste > 0){

				$reintegro = $exisnuevo + $ajuste;

				echo $reintegro;

				/*$this->db->where('codigo',$codnuevo);
				$this->db->update('sinv',array('existen'=>$reintegro));*/

				$this->db->where('codigo',$codnuevo);
				$this->db->where('alma'  ,'0001');
				$this->db->update('itsinv',array('existen'=>$reintegro));

			}elseif($ajuste <= 0){

				$this->db->where('codigo',$codnuevo);
				$this->db->update('sinv',array('existen'=>$reintegro));

				$this->db->where('codigo',$codnuevo);
				$this->db->where('alma'  ,'0001');
				$this->db->update('itsinv',array('existen'=>$reintegro));

			}

			/*$this->db->where('codigo',$codigo);
			$this->db->update('sinv',array('existen'=>$anterior));*/

			$this->db->where('codigo',$codigo);
			$this->db->where('alma'  ,'0001');
			$this->db->update('itsinv',array('existen'=>$anterior));

		}

		if ($tipod == 'E' && $ajuste > $anteri && $codnuevo == '') {
			
			$reintegro = $anteri - $ajuste + $existen;

			echo $reintegro;


			/*$this->db->where('codigo',$codigo);
			$this->db->update('sinv',array('existen'=>$reintegro));*/

			$this->db->where('codigo',$codigo);
			$this->db->where('alma'  ,'0001');
			$this->db->update('itsinv',array('existen'=>$reintegro));

			
		}elseif($tipod == 'E' && $ajuste < $anteri && $codnuevo == ''){

			$reintegro = $anteri - $ajuste + $existen;


			echo $reintegro;

			/*$this->db->where('codigo',$codigo);
			$this->db->update('sinv',array('existen'=>$reintegro));*/

			$this->db->where('codigo',$codigo);
			$this->db->where('alma'  ,'0001');
			$this->db->update('itsinv',array('existen'=>$reintegro));

		}elseif($tipod == 'E' && $codnuevo !==''){

			$exisnuevo = $this->datasis->dameval('SELECT existen FROM sinv WHERE codigo ='.$codnuevo);

			$anterior  = $existen   + $anteri;
			$reintegro = $exisnuevo - $anteri;

			if($ajuste > 0){

				$reintegro = $exisnuevo - $ajuste;
				echo $reintegro;

				/*$this->db->where('codigo',$codnuevo);
				$this->db->update('sinv',array('existen'=>$reintegro));*/

				$this->db->where('codigo',$codnuevo);
				$this->db->where('alma'  ,'0001');
				$this->db->update('itsinv',array('existen'=>$reintegro));

			}elseif($ajuste <= 0){

				/*$this->db->where('codigo',$codnuevo);
				$this->db->update('sinv',array('existen'=>$reintegro));
*/
				$this->db->where('codigo',$codnuevo);
				$this->db->where('alma'  ,'0001');
				$this->db->update('itsinv',array('existen'=>$reintegro));

			}

		/*	$this->db->where('codigo',$codigo);
			$this->db->update('sinv',array('existen'=>$anterior));*/

			$this->db->where('codigo',$codigo);
			$this->db->where('alma'  ,'0001');
			$this->db->update('itsinv',array('existen'=>$anterior));

		}
		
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
		if (!$this->db->table_exists('sconaju')) {
			$mSQL="CREATE TABLE `sconaju` (
			  `numero` varchar(8) NOT NULL DEFAULT '',
			  `codigo` varchar(15) NOT NULL DEFAULT '',
			  `descrip` VARCHAR(80) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
			  `codnuevo` varchar(15) NOT NULL DEFAULT '',
			  `descnuevo` varchar(80) NOT NULL DEFAULT '',
			  `anteri` decimal(12,3) DEFAULT NULL,
			  `ajuste` decimal(12,3) DEFAULT 0.000,
			  `usuario` varchar(12) DEFAULT NULL,
			  `estampa` date DEFAULT NULL,
			  `hora` varchar(8) DEFAULT NULL,
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`) USING BTREE,
			  KEY `numero` (`numero`) USING BTREE,
			  KEY `codigo` (`codigo`) USING BTREE,
			  KEY `numero_codigo` (`numero`,`codigo`) USING BTREE
			) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}

		$campos = array();
			$fields = $this->db->field_data('sconaju');
	
			foreach ($fields as $field){
				$campos[]=$field->name;
			}
			
			if(!in_array('idcod',     $campos)) $this->db->query('ALTER TABLE sconaju ADD COLUMN idcod INT(11)  NULL DEFAULT NULL');
		//$campos=$this->db->list_fields('sconaju');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>