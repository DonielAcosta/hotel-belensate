<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Straju extends Controller {
	var $mModulo = 'STRAJU';
	var $titp    = 'AJUSTES A INVENTARIO FISICO';
	var $tits    = 'AJUSTES A INVENTARIO FISICO';
	var $url     = 'inventario/straju/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'STRAJU', $ventana=0, $this->titp  );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'370','titulo'=>'Ajuste de Inv/Fisico','mensaje'=>'Ajustes de Toma Inventario Fisico','panel'=>'TRANSACCIONES','ejecutar'=>'/inventario/straju','target'=>'popu','visible'=>'S','pertenece'=>'300','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('STRAJU', 'JQ');
		$param['otros']       = $this->datasis->otros('STRAJU', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('straju', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'straju', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'straju', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('straju', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '350', '500' );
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
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('contado');
		$grid->label('Contado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('cantidad');
		$grid->label('Cantidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('anteri');
		$grid->label('Anterior');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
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
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('STRAJU','INCLUIR%' ));
		$grid->setEdit(  false );  // $this->datasis->sidapuede('STRAJU','MODIFICA%'));
		$grid->setDelete( false ); // $this->datasis->sidapuede('STRAJU','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('STRAJU','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: strajuadd, editfunc: strajuedit, delfunc: strajudel, viewfunc: strajushow");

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
		$mWHERE = $grid->geneTopWhere('straju');

		$response   = $grid->getData('straju', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM straju WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('straju', $data);
					echo "Registro Agregado";

					logusu('STRAJU',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM straju WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM straju WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE straju SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("straju", $data);
				logusu('STRAJU',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('straju', $data);
				logusu('STRAJU',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM straju WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM straju WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM straju WHERE id=$id ");
				logusu('STRAJU',"Registro ????? ELIMINADO");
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


		$script= '
		$("#codigo").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function( req, add){
				$.ajax({
					url: "'.site_url($this->url.'buscacod').'",
					type: "POST",
					dataType: "json",
					data: {"q":req.term.trim(), "numero": $("#numero").val().trim() },
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#codigo").val("");
								$("#descrip").val("");
								$("#cantidad").val("");
								$("#anteri").val("");
								$("#toma").val("");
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
				$("#cantidad").val(ui.item.cantidad);
				$("#anteri").val(ui.item.anteri);
				$("#toma").val(ui.item.toma);

				setTimeout(function() {  $("#codigo").removeAttr("readonly"); }, 1500);
			},
			open: function() { $("#codigo").autocomplete("widget").width(420) }
		})
		.data( "ui-autocomplete" )._renderItem = function( ul, item ) {
			return $( "<li>" )
			.append( "<a><table style=\'width:100%;border-collapse:collapse;padding:0px;\'><tr><td colspan=\'6\' style=\'font-size:14px;color:#0B0B61;\'><b>" + item.descrip + "</b></td></tr><tr><td>Codigo:</td><td>" + item.codigo + "</td></tr></table></a>" )
			.appendTo( ul );
		};';


		$edit = new DataEdit('', 'straju');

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

		$mSQL = '
			SELECT numero, CONCAT_WS(" ","Nro:",numero, "Fecha:", DATE_FORMAT(fecha,"%d/%m/%Y"),"Almacen:", recibe ) descrip
			FROM stra 
			WHERE numero IN 
			(
				SELECT max(numero) 
				FROM stra 
				WHERE envia = "INFI"
				AND fecha >= date_add(curdate(), interval -180 DAY)
				GROUP BY recibe
			)';

		$edit->numero = new dropdownField('Numero', 'numero');
		$edit->numero->option('','Seleccionar');
		$edit->numero->options($mSQL);
		$edit->numero->rule ='required|callback_chrecibe|callback_chalma';
		$edit->numero->style='width:300px;';

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->descrip = new inputField('Descripcion','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =42;
		$edit->descrip->maxlength =40;
		$edit->descrip->readonly = true;

		$edit->contado = new inputField('Correccion','contado');
		$edit->contado->rule='numeric';
		$edit->contado->css_class='inputnum';
		$edit->contado->size =14;
		$edit->contado->maxlength =12;

		$edit->anteri = new inputField('Inv Anterior','anteri');
		$edit->anteri->rule='numeric';
		$edit->anteri->css_class='inputnum';
		$edit->anteri->size =14;
		$edit->anteri->maxlength =12;
		$edit->anteri->readonly = true;

		$edit->toma = new inputField('Toma Fisica','toma');
		$edit->toma->rule='numeric';
		$edit->toma->css_class='inputnum';
		$edit->toma->size =14;
		$edit->toma->maxlength =12;
		$edit->toma->readonly = true;

		$edit->cantidad = new inputField('Diferencia','cantidad');
		$edit->cantidad->rule='numeric';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->size =8;
		$edit->cantidad->maxlength =6;
		$edit->cantidad->readonly = true;

		$edit->observa = new textareaField('Observacion','observa');
		$edit->observa->rule='';
		$edit->observa->rows =2;
		$edit->observa->cols =40;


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
			//$data['content']  =  $this->load->view('view_straju', $conten, false);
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
		// Modifica itstra
		$numero   = $do->get('numero');
		$codigo   = $do->get('codigo');
		$cantidad = $do->get('cantidad');
		$anteri   = $do->get('anteri');
		$contado  = $do->get('contado');
		$cana     = $contado-$anteri;

		$this->db->where('numero',$numero);
		$this->db->where('codigo',$codigo);
		$this->db->update('itstra',array('cantidad'=>$cana));
		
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
				SELECT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, b.cantidad, b.anteri, b.cantidad+b.anteri toma
				FROM itstra b
				JOIN sinv AS a ON a.codigo = b.codigo
				WHERE b.numero='${numero}' AND (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} )
				ORDER BY a.descrip LIMIT 20";
			$cana=1;

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = '('.$this->datasis->en_utf8($row['codigo']).') '.$this->datasis->en_utf8($row['descrip']);
					$retArray['value']    = $this->datasis->en_utf8($row['codigo']);
					$retArray['codigo']   = $this->datasis->en_utf8($row['codigo']);
					$retArray['descrip']  = $this->datasis->en_utf8($row['descrip']);
					$retArray['cantidad'] = $row['cantidad'];
					$retArray['anteri']   = $row['anteri'];
					$retArray['toma']     = $row['toma'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	function instalar(){
		if (!$this->db->table_exists('straju')) {
			$mSQL="
				CREATE TABLE `straju` (
						numero   VARCHAR(8)    NOT NULL DEFAULT '',
						codigo   VARCHAR(15)   NOT NULL DEFAULT '',
						descrip  VARCHAR(40)   NULL DEFAULT NULL,
						contado  DECIMAL(12,3) NULL DEFAULT NULL,
						cantidad DECIMAL(6,2)  NULL DEFAULT NULL,
						anteri   DECIMAL(12,3) NULL DEFAULT NULL,
						usuario  VARCHAR(12)   NULL DEFAULT NULL,
						estampa  DATE          NULL DEFAULT NULL,
						hora     VARCHAR(8)    NULL DEFAULT NULL,
						observa TEXT           NULL DEFAULT NULL NOT NULL COMMENT 'OBSERVACIONES',
						id       INT(11)       NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX numero (numero),
					INDEX codigo (codigo),
					INDEX numero_codigo (numero, codigo)
				)
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC
			";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('straju');
		if(!in_array('observa', $campos)) $this->db->query("ALTER TABLE straju ADD COLUMN observa TEXT NULL DEFAULT NULL NOT NULL COMMENT 'OBSERVACIONES'");

		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
