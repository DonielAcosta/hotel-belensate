<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Zona extends Controller {
	var $mModulo='ZONA';
	var $titp='Zonas de ventas';
	var $tits='Zonas de ventas';
	var $url ='ventas/zona/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'ZONA', $ventana=0 );
	}

	function index(){
		$this->instalar();
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 700, 500, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array("id"=>"bmetas",   "img"=>"images/aprecios.gif",  "alt" => "Metas Mensuales", "label"=>"Metas por Mes"));
		$grid->wbotonadd(array("id"=>"actualiza","img"=>"images/engrana.png",  "alt" => "Actualiza las zonas", "label"=>"Actualizar las zonas"));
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
		$param['listados']    = $this->datasis->listados('ZONA', 'JQ');
		$param['otros']       = $this->datasis->otros('ZONA', 'JQ');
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
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('zona', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'zona', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'zona', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('zona', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '450', '450' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '270', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );


		// fecha
		$mSQL = 'SELECT YEAR(curdate()) ano, YEAR(curdate()) mano UNION ALL SELECT YEAR(curdate())-1 ano, YEAR(curdate())-1 mano UNION ALL SELECT YEAR(curdate())+1 ano, YEAR(curdate())+1 mano';
		$mano = $this->datasis->llenaopciones($mSQL, false, 'mano');
		$mano = str_replace('"',"'",$mano);

		$mmes = $this->datasis->llenaopsel($this->datasis->ames(), false, $id='mmes' );
		$mmes = str_replace('"',"'",$mmes);
		

		$bodyscript .= '
		$("#bmetas").click( function(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			$.prompt("<h1>Asignacion de Metas</h1> Fecha: '.$mmes.' / '.$mano.'",{
				buttons: { Aceptar: 1, Salir: 0},
				submit: function(e,v,m,f){
					if ( v == 1 ){
						window.open(\''.site_url($this->url.'zmeta').'/\'+f.mano+f.mmes, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
					}}
			})
		});';
		
		$bodyscript .= '
		$("#actualiza").click( function(){
			$.prompt("<h1>Actualizar todas las zonas?</h1>",{
				buttons: { Aceptar: 1, Salir: 0},
				submit: function(e,v,m,f){
					if ( v == 1 ){
						$.post("'.site_url($this->url.'actzona').'",
						function(data){
							alert(data);
						});
					}
				}
			});

		});
		';

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:90, maxlength: 90 }',
		));

		$grid->addField('deposito');
		$grid->label('Deposito');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('margen');
		$grid->label('Margen');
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

		$grid->addField('area');
		$grid->label('&Aacute;rea');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));

		$grid->addField('vendedor');
		$grid->label('Vendedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));

		$grid->addField('cobrador');
		$grid->label('Cobrador');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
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
		$grid->setHeight('240');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('ZONA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('ZONA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('ZONA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('ZONA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: zonaadd, editfunc: zonaedit, delfunc: zonadel, viewfunc: zonashow');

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
		$mWHERE = $grid->geneTopWhere('zona');

		$response   = $grid->getData('zona', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM zona WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('zona', $data);
					echo "Registro Agregado";

					logusu('ZONA',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM zona WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM zona WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE zona SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("zona", $data);
				logusu('ZONA',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('zona', $data);
				logusu('ZONA',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			echo 'no disponible';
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

		$edit = new DataEdit('', 'zona');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

		$edit->codigo = new inputField('C&oacute;digo','codigo');
		$edit->codigo->mode='autohide';
		$edit->codigo->rule='required|unique';
		$edit->codigo->size =10;
		$edit->codigo->maxlength =8;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='required';
		$edit->nombre->size =30;
		$edit->nombre->maxlength =30;

		$edit->descrip = new textareaField('Descripci&oacute;n','descrip');
		$edit->descrip->rule = 'trim';
		$edit->descrip->cols = 30;
		$edit->descrip->rows =  2;
		$edit->descrip->maxlength = 90;
		$edit->descrip->style = 'width:100%;';

		$edit->margen = new inputField('Margen','margen');
		$edit->margen->rule='numeric';
		$edit->margen->css_class='inputnum';
		$edit->margen->size =7;
		$edit->margen->insertValue='0';
		$edit->margen->maxlength =5;
		$edit->margen->append('%');

		$edit->area = new inputField('C&oacute;digo de &aacute;rea','area');
		$edit->area->rule='trim';
		$edit->area->size =38;
		$edit->area->maxlength =40;

		$edit->deposito = new dropdownField('Deposito','deposito');
		$edit->deposito->option('','Ninguno');
		$edit->deposito->options('SELECT nombre clave, nombre FROM depositos');
		$edit->deposito->style = 'width:250px';

		$edit->vendedor = new dropdownField('Vendedor', 'vendedor');
		$edit->vendedor->option('','Ninguno');
		$edit->vendedor->options('SELECT TRIM(vendedor) AS vd, CONCAT(vendedor,"-",nombre) AS nom FROM vend WHERE tipo IN ("V","A") ORDER BY vendedor');
		$edit->vendedor->style = 'width:250px';
		$edit->vendedor->group = 'Vendedor o cobrador preferido (opcional)';
		
		$edit->cobrador = new dropdownField('Cobrador', 'cobrador');
		$edit->cobrador->option('','Ninguno');
		$edit->cobrador->options('SELECT TRIM(vendedor) AS vd, CONCAT(vendedor,"-",nombre) nombre FROM vend WHERE tipo IN ("C","A") ORDER BY vendedor');
		$edit->cobrador->style = 'width:250px';
		$edit->cobrador->group = 'Vendedor o cobrador preferido (opcional)';

		$edit->dppago = new checkboxField('Aplica descuento pronto pago?', 'dppago', 'S','N');
		$edit->dppago->insertValue='S';
		$edit->dppago->rule='enum[S,N]';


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

	function _pre_insert($do){
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$codigo=$this->db->escape($do->get('codigo'));
		$check = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM scli WHERE zona=${codigo}");
		if(empty($check)){
			return true;
		}else{
			$do->error_message_ar['pre_del']='No se puede eliminar por estar relacionados con clientes';
			return false;
		}
	}

	function _post_insert($do){
		$codigo  = $do->get('codigo');
		//$primary =implode(',',$do->pk);
		logusu($do->table,"Creo zona ${codigo}");
	}

	function _post_update($do){
		$codigo  = $do->get('codigo');
		//$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico zona ${codigo}");
	}

	function _post_delete($do){
		$codigo  = $do->get('codigo');
		//$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino zona ${codigo}");
	}


	//******************************************************************
	// Cuotas por zonas
	//
	function zmeta(){
		$this->rapyd->load('datagrid','dataform','fields');

		$mes = $this->uri->segment(4);
		$mSQL = 'INSERT IGNORE INTO metzona (zona, mes, cantidad, peso, monto, montoref, estampa, usuario) 
		SELECT codigo zona, '.$mes.' mes, 0 cantidad, 0 peso, 0 monto, 0 montoref, now() estampa, '.$this->db->escape($this->session->userdata('usuario')).' usuario
		FROM zona WHERE vendedor>0 OR cobrador>0';
		$this->db->query($mSQL);
		
		$checkbox =  '<input type="checkbox" name="genera[]" value="<#modulo#>" CHECKED>';


		function caja($codigo,$fila,$ccana){
			$campo = new inputField2('Title', 'meta');
			$campo->status   = 'create';
			$campo->css_class='inputnum';
			$campo->size=15;
			$campo->rule='numeric';
			$campo->insertValue = $ccana;
			$campo->name = 'I_'.$codigo;
			$campo->id   = 'I_'.$codigo;
			$campo->onchange = 'totaliza('.$codigo.')';
			$campo->build();
			return $campo->output;
		}

		$grid = new DataGrid('Metas por Zonas '.substr($mes,-2).'-'.substr($mes,0,4));
		$grid->table_id = 'reglastabla';
		$grid->use_function('caja');
		
		$grid->db->select('a.id idzo, a.zona modulo, b.nombre, b.descrip descripcion, a.cantidad');
		$grid->db->from('metzona a');
		$grid->db->join('zona b','a.zona=b.codigo');
		$grid->db->where('a.mes',$mes);
		$grid->db->orderby('nombre');

		$cana = 0;
		$grid->column('Zona'     , 'modulo'     );
		$grid->column('Nombre', 'nombre');
		$grid->column('Descripci&oacute;n', 'descripcion');
		$grid->column('Actual', 'cantidad');
		$grid->column('Meta','<caja><#idzo#>|<#dg_row_id#>|<#cantidad#></caja>');

		$grid->build();

		$data['script']="
		<script type='text/javascript'>
			function nada(){}
			
			function totaliza(idz){
				var sum=0;
				$(\".inputnum\").each(function(){
					if($(this).val() !== '')
						sum += parseInt($(this).val(), 10);   
				});
				$(\"#total\").html(sum);
				$.post( \"".site_url($this->url.'/actual')."\", { midz: idz, monto: $(\"#I_\"+idz).val() } );
			}

			$(\".inputnum\").on(\"blur\", function(){
				alert('aaa');
			});
		
		</script>";

		$data['extras']="<div id='preloader' style='display: none;	position:absolute; left:40%; top:40%; font-family:Verdana, Arial, Helvetica, sans-serif;'>
			<center>".image('loading4.gif')."<br>".image('loadingBarra.gif')."<br>
			<b>Generando . . . </b>
			</center>
		</div>";
		$total = $this->datasis->dameval('SELECT SUM(cantidad) cana FROM metzona WHERE mes='.$mes);
		$data['content'] = $grid->output."<table><tr><td><input type=button value='Salir' onclick='salir()'></td><td>Total Meta del Mes:</td><td><div id='total'>${total}</div></td></tr></table>";
		$data['head']    = $this->rapyd->get_head().'<style type="text/css">#reglastabla tr:hover { background-color: #ffff99; }</style>';
		$data['head']   .= script('jquery.js').script('plugins/jquery.numeric.pack.js');
		$data['title']   = heading('Metas por Zona '.substr($mes,-2).'-'.substr($mes,0,4));
		$this->load->view('view_ventanas', $data);

	}
	//ACTUALIZA LAS ZONAS
	function actzona(){
		
		$mSQL = 'UPDATE scli a JOIN zona b ON a.zona = b.codigo SET a.vendedor = b.vendedor, a.cobrador = b.cobrador
		WHERE a.vendedor<>b.vendedor OR a.cobrador <> b.cobrador';

		$this->db->query($mSQL);

		echo 'Sincronizacion efectuada';
		
	}

	/*
		UPDATE scli a
		JOIN zona b ON a.zona = b.codigo
		SET a.vendedor = b.vendedor, a.cobrador = b.cobrador
		WHERE a.vendedor<>b.vendedor<-->OR a.cobrador <> b.cobrador
	*/ 
	function actual(){
		$midz  = $this->input->post('midz');
		$monto = $this->input->post('monto');
		echo $midz.' '.$monto;
		$this->db->where('id',$midz);
		$this->db->update('metzona', array('cantidad'=>$monto));
	}

	function instalar(){
		 $campos = $this->db->list_fields('zona');
		if (!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE zona DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE zona ADD UNIQUE INDEX codigo (codigo)');
			$this->db->simple_query('ALTER TABLE zona ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if (!in_array('margen',  $campos)) $this->db->query('ALTER TABLE zona ADD COLUMN margen   DECIMAL(5,2) UNSIGNED NOT NULL DEFAULT "0.00"');
		if (!in_array('area',    $campos)) $this->db->query('ALTER TABLE zona ADD COLUMN area     VARCHAR(20)  NULL DEFAULT NULL COMMENT "Codigo de area"');
		if (!in_array('cobrador',$campos)) $this->db->query('ALTER TABLE zona ADD COLUMN cobrador VARCHAR(5)   NULL DEFAULT NULL COMMENT "Vendedor por defecto"');
		if (!in_array('vendedor',$campos)) $this->db->query('ALTER TABLE zona ADD COLUMN vendedor VARCHAR(5)   NULL DEFAULT NULL COMMENT "Cobrador por defecto"');
		if (!in_array('deposito',$campos)) $this->db->query('ALTER TABLE zona ADD COLUMN deposito VARCHAR(20)  NULL DEFAULT NULL COMMENT "Deposito mas cercano"');
		if (!in_array('dppago',  $campos)) $this->db->query('ALTER TABLE zona ADD COLUMN dppago   CHAR(1)      NULL DEFAULT "S"  COMMENT "Aplicar descuento PP general"');

		
		if (!$this->db->table_exists('metzona')) {
			$mSQL="
				CREATE TABLE metzona (
					id       INT(15) UNSIGNED NOT NULL AUTO_INCREMENT,
					zona     VARCHAR(15) NOT NULL DEFAULT '' COMMENT 'Codigo de Zona',
					mes      INT(11) NULL DEFAULT NULL COMMENT 'Anno Mes',
					cantidad DECIMAL(12,3) NULL DEFAULT NULL COMMENT 'Nro de Unidades',
					peso     DECIMAL(12,3) NULL DEFAULT NULL COMMENT 'Peso de la cuota',
					monto    DECIMAL(12,3) NULL DEFAULT NULL COMMENT 'Monto en Moneda Nacional',
					montoref DECIMAL(12,3) NULL DEFAULT NULL COMMENT 'Monto en Moneda de referencia',
					estampa  DATETIME NULL DEFAULT NULL,
					usuario  VARCHAR(12) NOT NULL DEFAULT '',
					tipo     CHAR(1) NOT NULL DEFAULT 'T' COMMENT 'Unidad de medida T=Tonelada',
					PRIMARY KEY (id),
					UNIQUE INDEX codfec (zona, mes)
				)
				COMMENT='Metas por Zonas'
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC
			";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('depositos')) {
			$mSQL="
				CREATE TABLE depositos (
					nombre VARCHAR(50) NULL DEFAULT NULL,
					id     INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id)
				)
				COMMENT='Depositos'
				ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

	}
}
