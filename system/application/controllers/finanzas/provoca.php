<?php require_once(BASEPATH.'application/controllers/validaciones.php');
class Provoca extends Controller {
	var $mModulo='PROVOCA';
	var $titp='Proveedores Eventuales';
	var $tits='Proveedores Eventuales';
	var $url ='finanzas/provoca/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PROVOCA', $ventana=0 );
	}

	function index(){
		$this->instalar();
		redirect($this->url.'jqdatag');
	}

	//***************************
	//Layout en la Ventana
	//
	//***************************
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

		$centerpanel = $grid->centerpanel( $id = 'adicional', $param['grids'][0]['gridname'] );


		//$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('PROVOCA', 'JQ');
		$param['otros']       = $this->datasis->otros('PROVOCA', 'JQ');
		$param['centerpanel'] = $centerpanel;
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid      = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('provoca', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'provoca', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'provoca', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('provoca', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '250', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '250', '500' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'true';

		$grid  = new $this->jqdatagrid;

		$grid->addField('rif');
		$grid->label('R.I.F.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:13, maxlength: 13 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 300,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 80 }',
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('260');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 400, height:180, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 400, height:180, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");


		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('PROVOCA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PROVOCA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PROVOCA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PROVOCA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: provocaadd, editfunc: provocaedit, delfunc: provocadel, viewfunc: provocashow");


		$grid->setonSelectRow('
			function(id){
				$.ajax({
					url: "'.base_url().$this->url.'tabla/"+id,
					success: function(msg){$("#adicional").html(msg);}
				});
			}
		');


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

	function dataedit(){
		$this->rapyd->load('dataedit');

		$consulrif=$this->datasis->traevalor('CONSULRIF');

		$script ='
		$(function() {
			$(".inputnum").numeric(".");
		});

		function anomfis(){
			vtiva=$("#tiva").val();
			if(vtiva=="C" || vtiva=="E" || vtiva=="R"){
				$("#tr_nomfis").show();
				$("#tr_riff").show();
			}else{
				$("#nomfis").val("");
				$("#rif").val("");
				$("#tr_nomfis").hide();
				$("#tr_rif").hide();
			}
		}

		function consulrif(){
			vrif=$("#rif").val();
			if(vrif.length==0){
				alert("Debe introducir primero un RIF");
			}else{
				vrif=vrif.toUpperCase();
				$("#rif").val(vrif);
				window.open("'.$consulrif.'"+"?p_rif="+vrif,"CONSULRIF","height=350,width=410");
			}
		}';

		$edit = new DataEdit('', 'provoca');
		$edit->on_save_redirect=false;
		$edit->script($script, 'create');
		$edit->script($script, 'modify');

		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'delete','_pre_delete' );
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$lriffis='<a href="javascript:consulrif();" title="Consultar RIF en el SENIAT" onclick="">Consultar RIF en el SENIAT</a>';
		$edit->rif =  new inputField('RIF', 'rif');
		$edit->rif->mode='autohide';
		$edit->rif->rule = 'strtoupper|required|chrif';
		$edit->rif->append($lriffis);
		$edit->rif->maxlength=10;
		$edit->rif->size = 14;

		$edit->nombre =  new inputField('Nombre', 'nombre');
		$edit->nombre->rule = 'strtoupper|required';
		$edit->nombre->size = 40;
		$edit->nombre->maxlength=80;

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
		$do->set('fecha',date('Y-m-d'));
		return true;
	}

	function _pre_delete($do) {
		$codigo=$this->db->escape($do->get('rif'));
		$check =  $this->datasis->dameval("SELECT COUNT(*) FROM gitser WHERE rif=$codigo");

		if ($check > 0){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede borrar el proveedor porque contiene movimientos';
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$codigo=$do->get('rif');
		$nombre=$do->get('nombre');
		logusu('provoca',"PROVEEDOR OCASIONAL $codigo NOMBRE $nombre CREADO");
	}

	function _post_update($do){
		$codigo=$do->get('rif');
		$nombre=$do->get('nombre');
		logusu('provoca',"PROVEEDOR OCASIONAL $codigo NOMBRE $nombre MODIFICADO");
	}

	function _post_delete($do){
		$codigo=$do->get('rif');
		$nombre=$do->get('nombre');
		logusu('provoca',"PROVEEDOR OCASIONAL $codigo NOMBRE $nombre ELIMINADO");
	}

	function chexiste($codigo){
		$codigo=$this->input->post('codigo');
		$check=$this->datasis->dameval("SELECT COUNT(*) FROM importtgas WHERE codigo='$codigo'");
		if ($check > 0){
			$nombre=$this->datasis->dameval("SELECT nombre FROM importtgas WHERE codigo='$codigo'");
			$this->validation->set_message('chexiste',"El codigo $codigo ya existe para el gasto $nombre");
			return FALSE;
		}else {
		return TRUE;
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('provoca');

		$response   = $grid->getData('provoca', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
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
				$rif = $this->input->post('rif');
				$this->db->insert('provoca', $data);
				echo "Registro Agregado";
				logusu('PROVOCA',"Registro ".$rif." INCLUIDO");
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$rifn = $this->input->post('rif');
			$rifo = $this->datasis->dameval("SELECT rif FROM provoca WHERE id=$id");
			if ( $rifn == $rifo ){
				// No cambio el RIF
				unset($data['rif']);
				$this->db->where('id', $id);
				$this->db->update('provoca', $data);
			} else {
				// Cambio el RIF debe cambiar en gitser
				$this->db->query("UPDATE gitser SET rif=? WHERE rif=?",array($rifn,$rifo));
				// Si el Rif ya existe se Borra
				$this->db->query("DELETE FROM provoca WHERE rif=? AND id<>$id", array($rifn,$rifo));
				$this->db->where('id', $id);
				$this->db->update('provoca', $data);
			}
			logusu('PROVOCA',"Registro ".$rifn." MODIFICADO");
			echo "Registro Modificado";

		} elseif($oper == 'del') {
			$rif   = $this->datasis->dameval("SELECT rif FROM provoca WHERE id=$id");
			$check = $this->datasis->dameval("SELECT COUNT(*) FROM gitser WHERE rif=".$this->db->escape($rif));
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->simple_query("DELETE FROM provoca WHERE id=$id");
				logusu('PROVOCA',"Registro ".$rif." ELIMINADO");
				echo "Registro Eliminado ".$rif;
			}
		};
	}

	function tabla() {
		$id = $this->uri->segment($this->uri->total_segments());

		$rif = $this->datasis->dameval("SELECT rif FROM provoca WHERE id=$id");

		$td1  = "<td style='border-style:solid;border-width:1px;border-color:#78FFFF;' valign='top' align='center'>\n";
		$td1 .= "<table width='98%'>\n<caption style='background-color:#5E352B;color:#FFFFFF;font-style:bold'>";

		// Movimientos Relacionados en Proveedores GASTOS
		$mSQL = "SELECT proveed, numero, fecha, descrip, numfac, iva, importe FROM gitser WHERE rif=? ORDER BY id DESC LIMIT 5";
		$query = $this->db->query($mSQL, array($rif));
		$salida = '<table width="100%"><tr>';
		$saldo  = 0;
		if ( $query->num_rows() > 0 ){
			$salida .= $td1;
			$salida .= "Movimientos Recientes (5)</caption>";
			$salida .= "<tr bgcolor='#E7E3E7'><td>Prov.</td><td>Fecha</td><td>Numero</td><td>Factura</td><td align='center'>Descripcion</td><td align='center'>IVA</td><td align='center'>Monto</td></tr>";
			foreach ($query->result_array() as $row)
			{
				$salida .= "<tr>";
				$salida .= "<td>".$row['proveed']."</td>";
				$salida .= "<td>".dbdate_to_human($row['fecha'])."</td>";
				$salida .= "<td>".$row['numero']."</td>";
				$salida .= "<td>".$row['numfac']."</td>";
				$salida .= "<td>".$row['descrip']."</td>";
				$salida .= "<td align='right'>".nformat($row['iva']).   "</td>";
				$salida .= "<td align='right'>".nformat($row['importe']).   "</td>";
				$salida .= "</tr>";
			}
			$salida .= "</table></td>";
		}
		echo $salida.'</tr></table>';
	}

	function instalar(){
		$campos=$this->db->list_fields('provoca');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE provoca DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE provoca DROP INDEX rif');
			$this->db->simple_query('ALTER TABLE provoca ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id) ');
			$this->db->simple_query('ALTER TABLE provoca ADD UNIQUE INDEX rif (rif)');
		}
		$this->db->simple_query('UPDATE provoca SET rif=TRIM(rif)');
	}

}
