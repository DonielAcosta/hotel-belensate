<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH.'application/controllers/validaciones.php');
class Grcl extends Controller {
	var $mModulo='GRCL';
	var $titp='Grupo de Clientes';
	var $tits='Grupo de Clientes';
	var $url ='ventas/grcl/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'GRCL', $ventana=0 );
	}

	function index(){
		$this->instalar();
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 680, 500, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		//$grid->wbotonadd(array("id"=>"edocta",   "img"=>"images/pdf_logo.gif",  "alt" => "Formato PDF", "label"=>"Ejemplo"));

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
		$param['listados']    = $this->datasis->listados('GRCL', 'JQ');
		$param['otros']       = $this->datasis->otros('GRCL', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript($grid0){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= '
		function reasignar(id){
			if(id){
				var ret   = $("'.$ngrid.'").getRowData(id);
				var pcont = "Reasignar al grupo: <select id=\'mgrcl\' name=\'mgrcl\'></select> <p style=\'font-size:1.1em;font-weight: bold;text-align:center\'>Tenga en cuenta de que esta operaci&oacute;n pudiera ser <b style=\'color:red\'>irreversible</b></p>";
				$.prompt(pcont,{
					title: "<span style=\'font-weight: bold;font-size:1.3em\'>Reasignar clientes del grupo "+ret.grupo+"</span>",
					buttons: { "Aceptar": true, "Cancelar": false },
					loaded:  function(e){ $.post("'.site_url($this->url.'get_grcl').'",{"grupo": ret.grupo}, function(data){ $("#mgrcl").html(data); }); },
					submit: function(e,v,m,f){
						if(v){
							$.post("'.site_url($this->url.'reagr').'/",{"vgrupo": ret.grupo, "ngrupo": $("#mgrcl").val()}, function(data){
								try{
									var json = JSON.parse(data);
									if(json.status == "B"){
										alert(data.msj);
									}else{
										 $("'.$ngrid.'").setSelection(id, true);
									}
								}catch(e){
									alert("No se pudo reasignar los clientes");
								}
							});
						}
					}
				});
			}
		}';

		$bodyscript .= $this->jqdatagrid->bsshow('grcl', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'grcl', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'grcl', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('grcl', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '280', '370' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '250', '360' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '250', '300' );

		$bodyscript .= '});';

		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	//Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'true';
		$link   = site_url('ajax/buscacpla');

		$grid  = new $this->jqdatagrid;

		$grid->addField('grupo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 4 }',
		));

		$grid->addField('gr_desc');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 25 }',
		));

		$grid->addField('clase');
		$grid->label('Clase');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"C":"Clientes","O":"Otros","I":"Internos" }, style:"width:100px" }'
		));

		$grid->addField('cuenta');
		$grid->label('Cuenta');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{'.$grid->autocomplete($link, 'cuenta','cucucu','<div id=\"cucucu\"><b>"+ui.item.descrip+"</b></div>').'}',
		));

		$grid->addField('canticipo');
		$grid->label('C.Anticipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{'.$grid->autocomplete($link, 'canticipo','cucucu','<div id=\"cucucu\"><b>"+ui.item.descrip+"</b></div>').'}',
		));

		$grid->addField('visible');
		$grid->label('Visible');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"S":"Si","N":"No"}, style:"width:100px" }'
		));

		$grid->addField('privado');
		$grid->label('Privado');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"S":"Si","N":"No"}, style:"width:100px" }'
		));

		$grid->addField('publico');
		$grid->label('Publico');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{value: {"S":"Si","N":"No"}, style:"width:100px" }'
		));


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('235');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true,mtype: "POST",width: 420,height:200,closeOnEscape: true,top: 50,left:20,recreateForm:true,afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});}');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 420, height:200, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('GRCL','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('GRCL','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('GRCL','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('GRCL','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: grcladd, editfunc: grcledit, delfunc: grcldel, viewfunc: grclshow');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($this->datasis->sidapuede('SCLI','MODIFICA%')){
			$barea='<br><b style=\'color:navy;cursor: pointer;\' onclick=\'reasignar("+id+")\' title=\'Reasigna los clientes a otro grupo\'>Reasignar</b>';
		}else{
			$barea='';
		}
		$grid->setOnSelectRow('
			function(id){
				$.post("'.site_url($this->url.'canascli').'/"+encodeURIComponent(id),
				function(data){
					var area="'.$barea.'";
					var cana=Number(data);
					var msj ="";
					if(cana>1){
						msj = "<b>"+data+"</b> clientes asociados"+area;
					}else if(cana==1){
						msj = "<b>"+data+"</b> cliente asociado"+area;
					}else{
						msj = "Ning&uacute;n cliente asociado";
					}
					$("#ladicional").html("<p style=\'text-align:center;\'>"+msj+"</p>");
				});
			}');

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('grcl');

		$response   = $grid->getData('grcl', array(array()), array(), false, $mWHERE, 'grupo' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT COUNT(*) AS v FROM grcl WHERE grupo=".$this->db->escape($data['grupo']));
				if($check == 0){
					$this->db->insert('grcl', $data);
					echo 'Registro Agregado';
					logusu('grcl','Grupo de Cliente '.$data['grupo'].' INCLUIDO');
				}else{
					echo 'Ya existe un grupo con ese Codigo';
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit') {
			$grupo  = $data['grupo'];
			$grupov = $this->datasis->dameval("SELECT grupo FROM grcl WHERE id=${id}");
			if($grupo <> $grupov){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM grcl WHERE grupo=?", array($grupo));
				$this->db->query("UPDATE scli SET grupo=? WHERE grupo=?", array( $grupo, $grupov ));
				$this->db->where('id', $id);
				$this->db->update('grcl', $data);
				logusu('GRCL',"Grupo Cambiado/Fusionado Nuevo:${grupo} Anterior: ${grupov} MODIFICADO");
				echo 'Grupo Cambiado/Fusionado en clientes';
			}else{
				unset($data['grupo']);
				$this->db->where('id', $id);
				$this->db->update('grcl', $data);
				logusu('GRCL',"Grupo de Cliente ${grupo} MODIFICADO");
				echo 'Grupo Modificado';
			}

		}elseif($oper == 'del'){
			$grupo = $this->datasis->dameval("SELECT grupo FROM grcl WHERE id=${id}");
			$check = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM scli WHERE grupo=".$this->db->escape($grupo));
			if($check > 0){
				echo ' El grupo no puede ser eliminado; tiene clientes asociados ';
			}else{
				$this->db->simple_query("DELETE FROM grcl WHERE id=${id}");
				logusu('GRCL','Grupo de Cliente '.$grupo.' ELIMINADO');
				echo 'Grupo Eliminado';
			}
		}
	}

	//******************************************************************
	//
	//
	function dataedit(){
		$this->rapyd->load('dataedit');

		$qformato=$this->qformato=$this->datasis->formato_cpla();
		$mCPLA=array(
			'tabla'   =>'cpla',
			'columnas'=>array(
				'codigo' =>'C&oacute;digo',
				'descrip'=>'Descripci&oacute;n'),
			'filtro'  =>array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array('codigo'=>'cuenta'),
			'titulo'  =>'Buscar Cuenta',
			'where'=>"codigo LIKE \"$qformato\"",
		);

		$mANTI=array(
			'tabla'    => 'cpla',
			'columnas' => array(
				'codigo'   => 'C&oacute;digo',
				'descrip'  => 'Descripci&oacute;n'),
			'filtro'   => array('codigo'=>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar' => array('codigo'=>'canticipo'),
			'titulo'   => 'Buscar Cuenta',
			'where'    => "codigo LIKE \"${qformato}\"");


		$bcpla = $this->datasis->modbus($mCPLA);
		$banti = $this->datasis->modbus($mANTI,'canticipo');

		$script='
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
			$("#cu_inve").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscacpla').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#cuenta").val(ui.item.codigo);
				}
			});
		});';

		$edit = new DataEdit('', 'grcl');
		$edit->on_save_redirect=false;
		$edit->script($script,'modify');
		$edit->script($script,'create');

		$edit->pre_process( 'delete','_pre_delete' );
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->grupo = new inputField('C&oacute;digo', 'grupo');
		$edit->grupo->mode ='autohide';
		$edit->grupo->rule ='trim|required|max_length[4]|callback_chexiste|alpha_numeric';
		$edit->grupo->size =5;
		$edit->grupo->maxlength =4;

		$edit->clase = new dropdownField('Clase', 'clase');
		$edit->clase->option('','Seleccionar');
		$edit->clase->options(array('C'=> 'Cliente','O'=>'Otros','I'=>'Internos'));
		$edit->clase->rule ='required';
		$edit->clase->style='width:100px;';

		$edit->gr_desc = new inputField('Descripci&oacute;n', 'gr_desc');
		$edit->gr_desc->size =30;
		$edit->gr_desc->maxlength =60;
		$edit->gr_desc->rule= 'required|strtoupper';

		$edit->cuenta = new inputField('Cta. Contable', 'cuenta');
		$edit->cuenta->rule= 'existecpla';
		$edit->cuenta->size =20;
		$edit->cuenta->maxlength =15;
		$edit->cuenta->append($bcpla);

		$edit->canticipo = new inputField('Cta. Anticipo', 'canticipo');
		$edit->canticipo->rule= 'existecpla';
		$edit->canticipo->size =20;
		$edit->canticipo->maxlength =15;
		$edit->canticipo->append($banti);

		$edit->visible = new dropdownField('Visible', 'visible');
		$edit->visible->option('','Seleccionar');
		$edit->visible->options(array('S'=> 'Si','N'=>'No'));
		$edit->visible->rule ='required';
		$edit->visible->style='width:100px;';

		$edit->privado = new dropdownField('Privado', 'privado');
		$edit->privado->option('','Seleccionar');
		$edit->privado->options(array('S'=> 'Si','N'=>'No'));
		$edit->privado->rule ='required';
		$edit->privado->style='width:100px;';

		$edit->publico = new dropdownField('Publico', 'publico');
		$edit->publico->option('','Seleccionar');
		$edit->publico->options(array('S'=> 'Si','N'=>'No'));
		$edit->publico->rule ='required';
		$edit->publico->style='width:100px;';

		//$edit->buttons("modify", "save", "undo", "delete", "back");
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
		}
	}

	function _pre_delete($do) {
		$grupo  =$do->get('grupo');
		$dbgrupo=$this->db->escape($grupo);
		$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scli WHERE grupo=${dbgrupo}"));
		if ($check > 0){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='Grupo con clientes asociados, no puede ser Borrado';
			return false;
		}else	{
			return true;
		}
	}

	function _post_insert($do){
		$codigo=$do->get('grupo');
		logusu('grcl',"GRUPO ${codigo} CREADO");
	}

	function _post_update($do){
		$codigo=$do->get('grupo');
		logusu('grcl',"GRUPO ${codigo} MODIFICADO");
	}

	function _post_delete($do){
		$codigo=$do->get('grupo');
		logusu('grcl',"GRUPO ${codigo} ELIMINADO");
	}

	function chexiste($codigo){
		$codigo  =$this->input->post('grupo');
		$dbcodigo=$this->db->escape($codigo);
		$check=$this->datasis->dameval("SELECT COUNT(*) FROM grcl WHERE grupo=${dbcodigo}");
		if ($check > 0){
			$grupo=$this->datasis->dameval("SELECT gr_desc FROM grcl WHERE grupo=${dbcodigo}");
			$this->validation->set_message('chexiste',"El codigo ${codigo} ya existe para el grupo ${grupo}");
			return false;
		}else {
			return true;
		}
	}

	function canascli($id=null){
		$id=intval($id);
		if($id>0){
			$grupo   = $this->datasis->dameval('SELECT grupo FROM grcl WHERE id='.$id);
			$dbgrupo = $this->db->escape($grupo);
			$cana    = intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM scli WHERE grupo='.$dbgrupo));
			echo $cana;
		}
	}

	function reagr(){
		$rt=array('status'=>'B','msj'=>'');
		$vgrupo = $this->input->post('vgrupo');
		$ngrupo = $this->input->post('ngrupo');
		if($this->datasis->sidapuede('SCLI','MODIFICA%')){
			if($vgrupo!==false && $ngrupo!==false && $ngrupo!=$vgrupo){
				$dbvgrupo = $this->db->escape($vgrupo);
				$dbngrupo = $this->db->escape($ngrupo);
				$cana = intval($this->datasis->dameval('SELECT COUNT(*) FROM grcl WHERE grupo='.$dbngrupo));
				if($cana>0){
					$mSQL = "UPDATE scli SET grupo=${dbngrupo} WHERE grupo=${dbvgrupo}";
					$ban  = $this->db->simple_query($mSQL);
					if($ban){
						$rt['status']='A';
						logusu('grcl','Reasigno los cliente del grupo '.$vgrupo.' al grupo '.$ngrupo);
					}else{
						$rt['msj']='Error realizando el cambio';
					}
				}else{
					$rt['msj']='Grupo '.$ngrupo.' no existe';
				}
			}else{
				$rt['msj']='Error en los datos';
			}
		}else{
			$rt['msj']='No tiene acceso';
		}
		echo json_encode($rt);
	}

	//******************************************************************
	//
	function get_grcl(){
		$grupo = $this->input->post('grupo');
		if($grupo !== false){
			$dbgrupo = $this->db->escape($grupo);
			$ww = "WHERE a.grupo<>${dbgrupo}";
		}else{
			$ww = '';
		}
		$mSQL=$this->db->query("SELECT a.grupo, CONCAT(a.grupo,' - ', a.gr_desc) AS descrip FROM grcl AS a ${ww} ORDER BY a.grupo");
		foreach($mSQL->result() as $fila){
			echo "<option value='".$fila->grupo."'>".htmlspecialchars($fila->descrip)."</option>";
		}
	}

	//******************************************************************
	//
	function instalar(){
		$campos=$this->db->list_fields('grcl');
		if(!in_array('id',$campos)){
			$this->db->query('ALTER TABLE grcl DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE grcl ADD UNIQUE INDEX grupo (grupo)');
			$this->db->query('ALTER TABLE grcl ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		if(!in_array('visible',  $campos)) $this->db->query('ALTER TABLE grcl ADD COLUMN visible   CHAR(1) NOT NULL DEFAULT "S"  AFTER cuenta');
		if(!in_array('privado',  $campos)) $this->db->query('ALTER TABLE grcl ADD COLUMN privado   CHAR(1) NOT NULL DEFAULT "N"  COMMENT "Para que no sean visibles las CxC a todos"');
		if(!in_array('publico',  $campos)) $this->db->query('ALTER TABLE grcl ADD COLUMN publico   CHAR(1) NOT NULL DEFAULT "S"  COMMENT "Grupos que puedan ser asignados al publico en general"');
		if(!in_array('canticipo',$campos)) $this->db->query('ALTER TABLE grcl ADD COLUMN canticipo VARCHAR(15) NULL DEFAULT NULL COMMENT "Cuenta contable de Anticipo" AFTER cuenta');
	}
}
