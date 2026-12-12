<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Snteaju extends Controller {
	var $mModulo = 'SNTEAJU';
	var $titp    = 'Ajustes de NE';
	var $tits    = 'Ajustes de NE';
	var $url     = 'ventas/snteaju/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->instalar();
		$this->datasis->modulo_nombre( 'SNTEAJU', $ventana=0, $this->titp  );
	}

	function index(){
		/*if ( !$this->datasis->iscampo('snteaju','id') ) {
			$this->db->query('ALTER TABLE snteaju DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE snteaju ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE snteaju ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};*/
		$this->datasis->creaintramenu(array('modulo'=>'375','titulo'=>'Ajuste de NE','mensaje'=>'Ajustes de Notas de Entrega','panel'=>'TOMA DE INVENTARIO','ejecutar'=>'ventas/snteaju','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('SNTEAJU', 'JQ');
		$param['otros']       = $this->datasis->otros('SNTEAJU', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('snteaju', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'snteaju', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'snteaju', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('snteaju', $ngrid, $this->url );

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


		$grid->addField('ajuste');
		$grid->label('Ajuste');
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

		$grid->addField('precio');
		$grid->label('Precio');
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


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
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

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SNTEAJU','INCLUIR%' ));
		$grid->setEdit(   false); //$this->datasis->sidapuede('SNTEAJU','MODIFICA%'));
		$grid->setDelete( false); //$this->datasis->sidapuede('SNTEAJU','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SNTEAJU','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: snteajuadd, editfunc: snteajuedit, delfunc: snteajudel, viewfunc: snteajushow");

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
		$mWHERE = $grid->geneTopWhere('snteaju');

		$response   = $grid->getData('snteaju', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM snteaju WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('snteaju', $data);
					echo "Registro Agregado";

					logusu('SNTEAJU',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM snteaju WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM snteaju WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE snteaju SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("snteaju", $data);
				logusu('SNTEAJU',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('snteaju', $data);
				logusu('SNTEAJU',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM snteaju WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM snteaju WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM snteaju WHERE id=$id ");
				logusu('SNTEAJU',"Registro ????? ELIMINADO");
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
								$("#ajuste").val("");
								$("#anteri").val("");
								$("#precio").val("");
								$("#iva").val("");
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
				$("#precio").val(ui.item.precio);
				$("#iva").val(ui.item.iva);

				setTimeout(function() {  $("#codigo").removeAttr("readonly"); }, 1500);
			}
		})';

/*		$script= '
		$("#numero").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function( req, add){
				$.ajax({
					url: "'.site_url($this->url.'buscanum').'",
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
				$("#numero").val(ui.item.numero);
				setTimeout(function() {  $("#numero").removeAttr("readonly"); }, 1500);
			}
		})';*/


		$edit = new DataEdit('', 'snteaju');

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

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =42;
		$edit->descrip->maxlength =40;
		$edit->descrip->readonly = true;

		$edit->anteri = new inputField('Anterior','anteri');
		$edit->anteri->rule='numeric';
		$edit->anteri->css_class='inputnum';
		$edit->anteri->size =14;
		$edit->anteri->maxlength =12;
		$edit->anteri->readonly = true;

		$edit->precio = new inputField('Precio','precio');
		$edit->precio->rule='numeric';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =20;
		$edit->precio->maxlength =18;
		$edit->precio->readonly = true;

		$edit->iva = new inputField('Iva','iva');
		$edit->iva->rule='numeric';
		$edit->iva->css_class='inputnum';
		$edit->iva->size =8;
		$edit->iva->maxlength =6;
		$edit->iva->readonly = true;

		$edit->ajuste = new inputField('Ajuste','ajuste');
		$edit->ajuste->rule='numeric';
		$edit->ajuste->css_class='inputnum';
		$edit->ajuste->size =14;
		$edit->ajuste->maxlength =12;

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
			//$data['content']  =  $this->load->view('view_snteaju', $conten, false);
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
				SELECT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, b.cana, b.precio, b.iva 
				FROM itsnte b
				JOIN sinv AS a ON a.codigo = b.codigo
				WHERE b.numero = ${numero} AND (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} )
				ORDER BY a.descrip LIMIT 20";
			$cana=1;

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = '('.$this->datasis->en_utf8($row['codigo']).') '.$this->datasis->en_utf8($row['descrip']);
					$retArray['value']    = $row['codigo'];
					$retArray['codigo']   = $this->datasis->en_utf8($row['codigo']);
					$retArray['descrip']  = $this->datasis->en_utf8($row['descrip']);
					$retArray['cana']     = $row['cana'];
					$retArray['precio']   = $row['precio'];
					$retArray['iva']      = $row['iva'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	// Busca Numero
	function buscanum(){
		//$numero = $this->input->post('numero');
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
				SELECT a.numero, a.fecha, a.nombre, a.gtotal
				FROM snte a
				WHERE  a.numero LIKE ${qdb} OR a.nombre like ${qdb}
				ORDER BY a.numero LIMIT 20";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']   = '('.$row['numero'].') '.$this->datasis->en_utf8($row['nombre']).' '. $row['fecha'];
					$retArray['value']   = $row['numero'];
					$retArray['fecha']   = $row['fecha'];
					$retArray['gtotal']  = $row['gtotal'];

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
		$numero   = $do->get('numero');
		$codigo   = $do->get('codigo');
		$precio   = $do->get('precio');
		$ajuste   = $do->get('ajuste');
		$anteri   = $do->get('anteri');
		$iva      = $do->get('iva');
		

		$tota     = $ajuste * $precio;
		

		// Ingresa los datos a itsnte
		$this->db->where('numero',$numero);
		$this->db->where('codigo',$codigo);
		$this->db->update('itsnte',array('cana'=>$ajuste, 'importe'=>$tota));

		$totalne  = $this->datasis->dameval('SELECT SUM(importe) FROM itsnte WHERE numero ='.$numero);

		// Ingresa en snte
		$this->db->where('numero',$numero);
		$this->db->update('snte',array('stotal'=>$totalne));

		//Chequea si la ne tiene iva
		$tieneiva = $this->datasis->dameval('SELECT impuesto FROM snte WHERE numero ='.$numero);

		// Chequea si algun producto tiene iva 
		if($iva == 16 ){
			$ivad = $this->datasis->dameval('SELECT ROUND(importe * iva / 100 ,2) totaiva FROM itsnte WHERE iva = 16 AND numero ='.$numero.' AND codigo ='. $codigo);
			$totaiva = $tota + $ivad;

			$this->db->where('numero',$numero);
			$this->db->where('codigo',$codigo);
			$this->db->update('itsnte',array('mostrado'=>$totaiva));

			$ivanet      = $this->datasis->dameval('SELECT ROUND(stotal * 16 / 100, 2) totaiva FROM snte WHERE numero ='.$numero);
			$totalneiva = $ivanet + $totalne;

			$this->db->where('numero',$numero);
			$this->db->update('snte',array('gtotal'=>$totalneiva, 'impuesto'=>$ivanet));
				
		}elseif($tieneiva > 0 && $iva == 0){

			$ivanet      = $this->datasis->dameval('SELECT ROUND(importe * iva / 100, 2) totaiva FROM itsnte WHERE numero ='.$numero. ' AND iva = 16');
			$totalneiva = $ivanet + $totalne;

			$this->db->where('numero',$numero);
			$this->db->where('codigo',$codigo);
			$this->db->update('itsnte',array('mostrado'=>$tota));

			$this->db->where('numero',$numero);
			$this->db->update('snte',array('gtotal'=>$totalneiva, 'impuesto'=>$ivanet));
		}else{
			
			$this->db->where('numero',$numero);
			$this->db->where('codigo',$codigo);
			$this->db->update('itsnte',array('mostrado'=>$tota));
		}

		//Revisa existencia del producto

		$existen = $this->datasis->dameval('SELECT existen FROM sinv WHERE codigo ='.$codigo);
		//$itexis  = $this->datasis->dameval('SELECT existen FROM itsinv WHERE codigo ='.$codigo);

		if($anteri > $ajuste){

			$reintegro = $anteri - $ajuste + $existen;


			//$this->db->where('codigo',$codigo);
			//$this->db->update('sinv',array('existen'=>$reintegro));

			$this->db->where('codigo',$codigo);
			$this->db->where('alma'  ,'0001');
			$this->db->update('itsinv',array('existen'=>$reintegro));

		}elseif($ajuste > $anteri){

			$resta = $ajuste - $anteri;
			$resta2 = -$resta + $existen;
			
			//$this->db->where('codigo',$codigo);
			//$this->db->update('sinv',array('existen'=>$resta2));

			$this->db->where('codigo',$codigo);
			$this->db->where('alma','0001');
			$this->db->update('itsinv',array('existen'=>$resta2));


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
		if (!$this->db->table_exists('snteaju')) {
			$mSQL="CREATE TABLE `snteaju` (
			  `numero` varchar(8) NOT NULL DEFAULT '',
			  `codigo` varchar(15) NOT NULL DEFAULT '',
			  `descrip` varchar(40) DEFAULT NULL,
			  `anteri` decimal(12,3) DEFAULT NULL,
			  `ajuste` decimal(12,3) DEFAULT NULL,
			  `usuario` varchar(12) DEFAULT NULL,
			  `estampa` date DEFAULT NULL,
			  `hora` varchar(8) DEFAULT NULL,
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`) USING BTREE,
			  KEY `numero` (`numero`) USING BTREE,
			  KEY `codigo` (`codigo`) USING BTREE,
			  KEY `numero_codigo` (`numero`,`codigo`) USING BTREE
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('snteaju');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>