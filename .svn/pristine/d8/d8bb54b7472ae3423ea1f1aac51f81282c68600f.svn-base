<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Hgas extends Controller {
	var $mModulo = 'HGAS';
	var $titp    = 'CONCEPTOS DE GASTOS Y EGRESOS';
	var $tits    = 'CONCEPTOS DE GASTOS Y EGRESOS';
	var $url     = 'hospitalidad/hgas/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'HGAS', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'813','titulo'=>'CONCEPTOS DE GASTOS Y EGRESOS','mensaje'=>'GASTOS Y SERVICIOS','panel'=>'REGISTROS','ejecutar'=>'hospitalidad/hgas','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"bgene", "img"=>"images/engrana.png",  "alt" => "Generar Inventario", "label"=>"Instalar"));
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
		$param['listados']    = $this->datasis->listados('HGAS', 'JQ');
		$param['otros']       = $this->datasis->otros('HGAS', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('hgas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'hgas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'hgas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('hgas', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '500', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		// Instala en inventario grupos lineas depto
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

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Instala lo que falte
	function gene(){
		$this->datasis->genehgas();
	}


	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('cod_gas');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('monto');
		$grid->label('Monto');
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


		$grid->addField('porcent');
		$grid->label('%');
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


		$grid->addField('aplica');
		$grid->label('Aplica');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('cuenta');
		$grid->label('Cuenta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('titulo');
		$grid->label('Titulo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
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


		$grid->addField('imptur');
		$grid->label('Imp/Tur');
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


		$grid->addField('cargo');
		$grid->label('Cargo');
		$grid->params(array(
			'search'      => 'true',
			'editable'    => $editar,
			'align'       => "'center'",
			'width'       => 40,
			'edittype'    => "'text'",
			'editrules'   => '{ required:true}',
			'editoptions' => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('fijo');
		$grid->label('Fijo');
		$grid->params(array(
			'search'      => 'true',
			'editable'    => $editar,
			'align'       => "'center'",
			'width'       => 40,
			'edittype'    => "'text'",
			'editrules'   => '{ required:true}',
			'editoptions' => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('horad');
		$grid->label('Hora I');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));

		$grid->addField('horah');
		$grid->label('Hora F');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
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
		$grid->setAdd(    $this->datasis->sidapuede('HGAS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('HGAS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('HGAS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('HGAS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: hgasadd, editfunc: hgasedit, delfunc: hgasdel, viewfunc: hgasshow");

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
		$mWHERE = $grid->geneTopWhere('hgas');

		$response   = $grid->getData('hgas', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM hgas WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('hgas', $data);
					echo "Registro Agregado";

					logusu('HGAS',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM hgas WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM hgas WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE hgas SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("hgas", $data);
				logusu('HGAS',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('hgas', $data);
				logusu('HGAS',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM hgas WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM hgas WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM hgas WHERE id=$id ");
				logusu('HGAS',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 
	function dataedit(){
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$script .= '
		$("#codigo").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function( req, add){
				$.ajax({
					url: "'.site_url($this->url.'buscacod').'",
					type: "POST",
					dataType: "json",
					data: {"q":req.term.trim() },
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#codigo").val("");
								$("#descrip").val("");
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

				setTimeout(function() {  $("#codigo").removeAttr("readonly"); }, 1500);
			}
		})';


		$this->rapyd->load('dataedit');

		$qformato=$this->datasis->formato_cpla();
		$mCPLA=array(
			'tabla'    => 'cpla',
			'columnas' => array(
			'codigo'   => 'C&oacute;digo',
			'descrip'  => 'Descripci&oacute;n'),
			'filtro'   => array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar' => array('codigo'=>'cuenta'),
			'titulo'   => 'Buscar Cuenta',
			'where'    => "codigo LIKE \"$qformato\"",
		);

		$bcpla =$this->datasis->modbus($mCPLA);


		$edit = new DataEdit('', 'hgas');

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

		$edit->cod_gas = new inputField('Codigo','cod_gas');
		$edit->cod_gas->mode='autohide';
		$edit->cod_gas->rule = 'trim|required||alpha_numeric|strtoupper|callback_chexiste';
		$edit->cod_gas->size =6;
		$edit->cod_gas->maxlength =4;

		$edit->descrip = new inputField('Descripcion','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =42;
		$edit->descrip->maxlength =40;

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;

		$edit->porcent = new inputField('Porcent','porcent');
		$edit->porcent->rule='numeric';
		$edit->porcent->css_class='inputnum';
		$edit->porcent->size =19;
		$edit->porcent->maxlength =17;

		$edit->grupo = new dropDownField('Grupo','grupo');
		$edit->grupo->rule='';
		$edit->grupo->option('','Cargo Simple');
		$edit->grupo->options('SELECT grupo, nom_grup FROM grup ORDER BY nom_grup');

		$edit->cuenta    = new inputField('Cta. Contable', 'cuenta');
		$edit->cuenta->size = 12;
		$edit->cuenta->maxlength = 15;
		$edit->cuenta->rule = 'trim|existecpla';
		$edit->cuenta->append($bcpla);

		$edit->titulo = new inputField('Titulo','titulo');
		$edit->titulo->rule='';
		$edit->titulo->size =32;
		$edit->titulo->maxlength =30;

		$ivas=$this->datasis->ivaplica();
		$edit->iva = new dropdownField('IVA %', 'iva');
		foreach($ivas as $tasa=>$ivamonto){
			$edit->iva->option($ivamonto,nformat($ivamonto));
		}
		$edit->iva->style='width:100px;';
		$edit->iva->insertValue=$ivas['tasa'];

		$edit->imptur = new inputField('Imptur','imptur');
		$edit->imptur->rule='numeric';
		$edit->imptur->css_class='inputnum';
		$edit->imptur->size =9;
		$edit->imptur->maxlength =7;

		$edit->cargo = new checkboxField('Cargo','cargo', 'S','N');
		$edit->cargo->insertValue='S';
		$edit->cargo->rule='enum[S,N]';

		$edit->fijo = new checkboxField('Es Fijo','fijo', 'S','N');
		$edit->fijo->insertValue='N';
		$edit->fijo->rule='enum[S,N]';

		$edit->notae = new checkboxField('Nota/C','notae', 'S','N');
		$edit->notae->insertValue='N';
		$edit->notae->rule='enum[S,N]';

		$edit->reser = new checkboxField('Reservacion','reser', 'S','N');
		$edit->reser->insertValue='N';
		$edit->reser->rule='enum[S,N]';

		$edit->orden = new inputField('Orden en E/C', 'orden');
		$edit->orden->size = 4;
		$edit->orden->maxlength = 2;
		$edit->orden->rule = '';

		$edit->codigo = new inputField('Codigo Inv', 'codigo');
		$edit->codigo->size = 12;
		$edit->codigo->maxlength = 15;
		$edit->codigo->rule = '';

		$edit->horad = new inputField('Hora Inicial','horad');
		$edit->horad->rule = 'trim|numeric';
		$edit->horad->size =4;
		$edit->horad->maxlength =2;

		$edit->horaf = new inputField('Hora Inicial','horaf');
		$edit->horaf->rule = 'trim|numeric';
		$edit->horaf->size =4;
		$edit->horaf->maxlength =2;

		//$edit->descrip = new freeField('Descripcion','descrip','Descripcion');   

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
			//$data['content']  =  $this->load->view('view_hgas', $conten, false);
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

	//******************************************************************
	//
	function chexiste(){
		$codigo  = $this->input->post('cod_gas');
		$dbcodigo= $this->db->escape($codigo);
		$check=$this->datasis->dameval("SELECT COUNT(*) FROM hgas WHERE cod_gas=${dbcodigo}");
		if ($check > 0){
			$nombre=$this->datasis->dameval("SELECT descrip FROM hgas WHERE cod_gas=${dbcodigo}");
			$this->validation->set_message('chexiste',"El codigo $codigo ya existe para el gasto ${nombre}");
			return false;
		}
	}

	//******************************************************************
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
				SELECT TRIM(descrip) AS descrip, TRIM(codigo) AS codigo 
				FROM sinv 
				WHERE codigo LIKE ${qdb} OR descrip LIKE ${qdb} 
				ORDER BY descrip LIMIT 20
			";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = '('.$this->datasis->en_utf8($row['codigo']).') '.$this->datasis->en_utf8($row['descrip']);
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


	//******************************************************************
	// Instalar
	function instalar(){
		if (!$this->db->table_exists('hgas')) {
			$mSQL='
			CREATE TABLE hgas (
					cod_gas  VARCHAR(4) NOT NULL DEFAULT "",
					descrip  VARCHAR(40)    NULL DEFAULT NULL,
					monto    DECIMAL(17,2)  NULL DEFAULT "0.00",
					porcent  DECIMAL(17,2)  NULL DEFAULT "0.00",
					aplica   CHAR(1)        NULL DEFAULT NULL,
					cuenta   VARCHAR(12)    NULL DEFAULT NULL,
					titulo   VARCHAR(30)    NULL DEFAULT NULL,
					iva      DECIMAL(7,2)   NULL DEFAULT "0.00",
					imptur   DECIMAL(7,2)   NULL DEFAULT "0.00",
					cargo    CHAR(1)        NULL DEFAULT NULL,
					id       INT(11)    NOT NULL AUTO_INCREMENT,
					codigo   VARCHAR(15)    NULL DEFAULT NULL,
					fijo     CHAR(1)        NULL DEFAULT "N",
					orden    CHAR(2)        NULL DEFAULT "ZZ",
					grupo    CHAR(4)        NULL DEFAULT NULL,
					notae    CHAR(1)        NULL DEFAULT "N",
					reser    CHAR(1)        NULL DEFAULT "N",
					horad    VARCHAR(2)     NULL DEFAULT "07",
					horah    VARCHAR(2)     NULL DEFAULT "12",
				PRIMARY KEY (id),
				UNIQUE INDEX cod_gas (cod_gas)
			)
			ENGINE=MyISAM;';
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('hgas');
		if ( !in_array('id', $campos) ) {
			$mSQL = '
			ALTER TABLE hgas
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER cargo,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX cod_gas (cod_gas),
				ADD PRIMARY KEY (id);';
			$this->db->query($mSQL);
		};
		if (!in_array('codigo', $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN codigo VARCHAR(15) NULL DEFAULT NULL');
		if (!in_array('fijo',   $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN fijo   CHAR(1)     NULL DEFAULT "N"');
		if (!in_array('orden',  $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN orden  VARCHAR(2)  NULL DEFAULT "ZZ"');
		if (!in_array('grupo',  $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN grupo  VARCHAR(4)  NULL DEFAULT NULL');
		if (!in_array('notae',  $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN notae  CHAR(1)     NULL DEFAULT "N"');
		if (!in_array('reser',  $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN reser  CHAR(1)     NULL DEFAULT "N"');
		if (!in_array('horad',  $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN horad  VARCHAR(2)  NULL DEFAULT "07"');
		if (!in_array('horah',  $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN horah  VARCHAR(2)  NULL DEFAULT "12"');
		
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
