<?php
/**
 * ProteoERP
 *
 * @autor    Ender Ochoa, Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH . 'application/controllers/validaciones.php');
class pfaccli extends validaciones{
	var $genesal= true;
	var $limit  = 200;
	var $url    = 'ventas/pfaccli/';

	function pfaccli(){
		parent :: Controller();
		$this->load->library('rapyd');
	}

	function index(){
		if($this->session->userdata('logged_in'))
			redirect($this->url.'pcliente');
		else
			redirect($this->url.'ingresar');
	}

	function ingresar(){
		$viene  = $this->session->userdata('estaba');
		$script = '';

		$salida  = '';
		$salida .= form_open($this->url.'autentificar', array('name' => 'ingresar_form'));


		$salida .= '
		<table align="center">
			<tr><td colspan="2" style="text-align:center;font-size:18pt;">Introduzca sus Datos</td></tr>
			<tr><td style="font-size:12pt;">Usuario: </td><td>'.form_input(array('name' => 'user','size' => '12','autocomplete'=>'off')).'</td></tr>
			<tr><td style="font-size:12pt;">Clave:   </td><td>'.form_input(array('name' => 'pws', 'size' => '12','type' => 'password','autocomplete'=>'off')).'</td></tr>
			<tr><td></td><td>'.form_submit('usr_submit', 'Enviar').'</td></tr>
		</table>';
		$salida .= form_close();

		$data['content'] = $salida;
		$data['title']   = '<h1>Portal de Clientes</h1>';

		$data['head']    = style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= styledi('rapyd.css');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');

		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.floatnumber.js');
		$data['head']   .= script('plugins/jquery.maskedinput.min.js');
		$data['head']   .= script('jquery.plugin.js');
		$data['head']   .= script('jquery.timeentry.min.js');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= script('i18n/grid.locale-es.js');
		$data['head']   .= script('jquery.jqGrid.min.js');

		$data['script']  = $script;
		// Build the thing

		$this->load->view('view_ventanas', $data);
	}

	function autentificar(){
		//if($sess_data['logged_in']) redirect($this->url.'portal/'.$this->session->userdata('cliente'));

		$usr = $this->db->escape($_POST['user']);
		$pws = sha1($_POST['pws']);

		// BUSCA SI EXISTE EL CLIENTE GENERAL
		$esta = $this->datasis->dameval('SELECT COUNT(*) FROM usuario WHERE us_codigo="PCLIENTE" ');
		if ( $esta == 0){
			$data = array();
			$data['us_codigo']  = 'PCLIENTE';
			$data['us_nombre']  = 'PORTAL DE CLIENTES';
			$data['us_clave']   = 'PCLIENTE';
			$data['supervisor'] = 'N';
			$data['vendedor']   = '';
			$data['uuid']       = '';
			$data['propio']     = 'N';
			$data['remoto']     = 'S';
			$data['activo']     = 'S';
			$data['cajero']     = '';
			$data['almacen']    = '';
			$this->db->insert('usuario',$data);
		}
		$cursor = $this->datasis->damereg("SELECT login, clave, cliente, nombre FROM scli WHERE login=${usr} AND SHA(clave)='${pws}' AND tipo > 0 ");
		if( !empty($cursor)){
			$sess_data = array('usuario' => 'PCLIENTE', 'cliente' => $cursor['login'], 'nombre' => $cursor['nombre'], 'logged_in'=> TRUE );
		} else {
			$sess_data = array('logged_in'=> FALSE);
		}
		$this->session->set_userdata($sess_data);
		if($sess_data['logged_in']){ 
			logusu('menu','Entro el Cliente '.$cursor['cliente'].' IP '.$_SERVER['REMOTE_ADDR']);
			redirect($this->url.'pcliente/'.$cursor['cliente']);
		}
	}

	function pcliente(){
		//if( !$sess_data['logged_in'] ) redirect($this->url.'ingresar');
		if ( $this->session->userdata('cliente') )
			$cliente = $this->session->userdata('cliente');
		else
			redirect($this->url.'/ingresar');
			
		
		$dbcliente = $this->db->escape($cliente);
/*		
		$sel=array('TRIM(a.codigo) AS codigo','a.descrip'
		,'a.precio1','a.precio2','a.precio3','a.precio4','a.exdes'
		,'b.existen','a.iva','a.peso','a.preciomar','a.fracci','a.id');

		$this->db->from('sinv AS a');
		$this->db->where('a.activo','S');
		$this->db->where('a.tipo'  ,'Articulo');
		$this->db->group_by('a.codigo');
		$this->db->limit($this->limit);

		$gpfaclite = $this->datasis->traevalor('PFACLITEGRUP','Agrupamiento en pedidos ligeros, Ej. MARCA SPRV');
		if($gpfaclite=='SPRV'){
			$this->db->join('sprv AS e','a.prov1=e.proveed','LEFT');
			$sel[] = 'COALESCE(e.nombre,\'SIN PROVEEDOR\') AS marca';
			$this->db->order_by('e.nombre , a.descrip , a.peso');
		}elseif($gpfaclite=='DESCRIP2'){
			$sel[] = 'a.descrip2 AS marca';
			$this->db->order_by('a.descrip2, a.descrip, a.peso');
		}else{
			$sel[] = 'a.marca';
			$this->db->order_by('a.marca , a.descrip , a.peso');
		}

		$this->db->join('itsinv AS b','a.codigo=b.codigo AND b.alma="0001"');
		//$this->db->where('b.existen > 0');

		$this->db->select($sel);
		$sinv = $this->db->get();

		$sinv=$sinv->result_array();
		$sinv_arr=array();
*/
		$producto = '
		<table id="productos" class="display nowrap dataTable dtr-inline collapsed" style="width:100%">
			<thead>
			<tr>
				<th>Codigo</th>
				<th>Descripcion</th>
				<th>IVA</th>
				<th><b>Cantidad</b></th>
				<th>Precio</th>
			</tr>
			</thead>
			<tfoot>
			<tr>
				<th colspan="4"></th>
			</tr>
			</tfoot>
		';

		$producto .= '</table>';
		$script  = '
<script>
	$(document).ready(function() {
		var tprod = $("#productos").DataTable( {
			"scrollY": 300,
			"scrollX": true,
			"processing": true,
			"serverSide": true,
			"info": false,
			"ajax": {
				"url": "'.site_url('ventas/pfaccli/getdata').'",
				"type": "POST"
			},
			"language":{
				"sProcessing":     "Procesando...",
				"sLengthMenu":     "Mostrar _MENU_ registros",
				"sZeroRecords":    "No se encontraron resultados",
				"sEmptyTable":     "Ningún dato disponible en esta tabla",
				"sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
				"sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
				"sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
				"sInfoPostFix":    "",
				"sSearch":         "Buscar:",
				"sUrl":            "",
				"sInfoThousands":  ",",
				"sLoadingRecords": "Cargando...",
				"oPaginate": {"sFirst":"Primero","sLast":"Último","sNext":"Siguiente","sPrevious":"Anterior"},
				"oAria": {
					"sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
					"sSortDescending": ": Activar para ordenar la columna de manera descendente"
				}
			},
			"columns": [
				{ "data": "codigo"  },
				{ "data": "descrip"  },
				{ "data": "iva",     className: "dt-center" },
				{ "data": "existen", className: "dt-right"  },
				{ "data": "precio1", className: "dt-right"  }
			]
		});

		$("#productos tbody").on( "click", "tr", function () {
			var rowData = tprod.row( this ).data();
			$("#pedido").html("Codigo: "+rowData.codigo);
			if ( $(this).hasClass("selected") ) {
				$(this).removeClass("selected");
			} else {
				tprod.$("tr.selected").removeClass("selected");
				$(this).addClass("selected");
			}
		});

		$("#productos tbody").on("dblclick", "tr", function () {
			$.prompt("Agregar producto");
		});
		
		$("#ucompra").DataTable({ 
			"scrollY": "200px", "scrollCollapse": true, "searching": false,	"paging": false, "info": false 
		});
		
	});		
</script>
		';
		$salida  = '';

		$scli = $this->datasis->damereg('SELECT * FROM scli WHERE login='.$dbcliente);
		$dbcod_cli = $this->db->escape($scli['cliente']);
		$salida .= '
<table width="100%" border="1">
	<tr style="background:#1D5FAD;font-size:16pt;text-align:center;color:#FFFFFF;">
		<td colspan="2">BIENVENIDO <b>'.$scli['nombre'].'</b> ('.$scli['cliente'].')</td>
	</tr>
	<tr>
		<td style="width:60%;">
			'.$producto.'
		</td>
		<td>
			<div id="pedido">
			</div>
		</td>
	</tr>
	<tr>
		<td>';
		$mSQL = '
		SELECT max(a.fecha) fecha, max(numa) numero, a.codigoa codigo, desca, sum(cana*if(a.tipoa="F",1,-1)) cana 
		FROM sitems a JOIN sfac   b
		WHERE a.tipoa<>"X" AND b.fecha >= DATE_ADD(CURDATE(), INTERVAL -90 DAY) AND b.cod_cli='.$dbcod_cli.' 
		GROUP BY a.codigoa HAVING cana > 0 ORDER BY a.fecha DESC LIMIT 20
		';
		$ufact = $this->datasis->dameareg($mSQL);
		$salida .= '<table id="ucompra" class="display compact">';
		$salida .= '<thead>';
		$salida .= '<tr>';
		$salida .= '<th>Fecha</th>';
		$salida .= '<th>Numero</th>';
		$salida .= '<th>Codigo</th>';
		$salida .= '<th>Descripcion</th>';
		$salida .= '<th>Cantidad</th>';
		$salida .= '</tr>';
		$salida .= '</thead>';
		$salida .= '<tbody>';

		foreach( $ufact as $linea ){
			$salida .= '<tr>';
			$salida .= '<td>'.$linea['fecha'].'</td>';
			$salida .= '<td>'.$linea['numero'].'</td>';
			$salida .= '<td>'.$linea['codigo'].'</td>';
			$salida .= '<td>'.$linea['desca'].'</td>';
			$salida .= '<td style="text-align:right;">'.$linea['cana'].'</td>';
			$salida .= '</tr>';
		}
		$salida .= '</tbody>';
/*
		$salida .= '<tfoot>';
		$salida .= '<tr>';
		$salida .= '<th>fecha</th>';
		$salida .= '<th>numero</th>';
		$salida .= '<th>codigo</th>';
		$salida .= '<th>desca</th>';
		$salida .= '<th>cana</th>';
		$salida .= '</tr>';
		$salida .= '</tfoot>';
*/


		$salida .= '</table>';

		$salida .= '</td>
		<td>
		</td>
	</tr>
</table>
		';


		$style = '
<style>
	.datagrid table { border-collapse: collapse; text-align: left; width: 100%; } 
	.datagrid {font: normal 12px/150% Arial, Helvetica, sans-serif; background: #fff; overflow: hidden; border: 1px solid #006699; -webkit-border-radius: 3px; -moz-border-radius: 3px; border-radius: 3px; }
	.datagrid table td, .datagrid table th { padding: 3px 10px; }
	.datagrid table thead th {background:-webkit-gradient( linear, left top, left bottom, color-stop(0.05, #006699), color-stop(1, #00557F) );background:-moz-linear-gradient( center top, #006699 5%, #00557F 100% );filter:progid:DXImageTransform.Microsoft.gradient(startColorstr="#006699", endColorstr="#00557F");background-color:#006699; color:#FFFFFF; font-size: 15px; font-weight: bold; border-left: 1px solid #0070A8; } 
	.datagrid table thead th:first-child { border: none; }
	.datagrid table tbody td { color: #00496B; border-left: 1px solid #E1EEF4;font-size: 12px;font-weight: normal; }
	.datagrid table tbody .alt td { background: #E1EEF4; color: #00496B; }
	.datagrid table tbody td:first-child { border-left: none; }
	.datagrid table tbody tr:last-child td { border-bottom: none; }
	.datagrid table tfoot td div { border-top: 1px solid #006699;background: #E1EEF4;} 
	.datagrid table tfoot td { padding: 0; font-size: 12px } 
	.datagrid table tfoot td div{ padding: 2px; }
	.datagrid table tfoot td ul { margin: 0; padding:0; list-style: none; text-align: right; }
	.datagrid table tfoot  li { display: inline; }
	.datagrid table tfoot li a { text-decoration: none; display: inline-block;  padding: 2px 8px; margin: 1px;color: #FFFFFF;border: 1px solid #006699;-webkit-border-radius: 3px; -moz-border-radius: 3px; border-radius: 3px; background:-webkit-gradient( linear, left top, left bottom, color-stop(0.05, #006699), color-stop(1, #00557F) );background:-moz-linear-gradient( center top, #006699 5%, #00557F 100% );filter:progid:DXImageTransform.Microsoft.gradient(startColorstr="#006699", endColorstr="#00557F");background-color:#006699; }
	.datagrid table tfoot ul.active, .datagrid table tfoot ul a:hover { text-decoration: none;border-color: #006699; color: #FFFFFF; background: none; background-color:#00557F;}div.dhtmlx_window_active, div.dhx_modal_cover_dv { position: fixed !important; }
</style>';

		$style = '';

		$data['content'] = $salida;
		$data['head']    = '';
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery-impromptu.js');

		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.floatnumber.js');
		$data['head']   .= script('plugins/jquery.maskedinput.min.js');
		$data['head']   .= script('jquery.plugin.js');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= script('i18n/grid.locale-es.js');

		$data['head']   .= style('dataTables.jqueryui.min.css');
		
		$data['head']   .= script('datatables.min.js');

		$data['script']  = $script;
		$data['style']   = $style;
		// Build the thing

		$this->load->view('view_ventanas', $data);
	}


	function getdata(){
		$this->load->library('ssp');
		$table  = 'sinv';
		$filtro = ' activo = "S" ';
 
		// Table's primary key
		$primaryKey = 'id';
 
		// Array of database columns which should be read and sent back to DataTables.
		// The `db` parameter represents the column name in the database, while the `dt`
		// parameter represents the DataTables column identifier. In this case object
		// parameter names
		$columns = array(
			array( 'db' => 'codigo',  'dt' => 'codigo'  ),
			array( 'db' => 'descrip', 'dt' => 'descrip' ),
			array( 'db' => 'iva',     'dt' => 'iva',     'formatter' => function( $d, $row ) { return number_format($d).'%';}),
			array( 'db' => 'existen', 'dt' => 'existen', 'formatter' => function( $d, $row ) { return number_format($d);}),
			array( 'db' => 'precio1', 'dt' => 'precio1', 'formatter' => function( $d, $row ) { return number_format($d);})
		);
 
		echo json_encode(
			$this->ssp->simple( $_POST, $table, $primaryKey, $columns, $filtro  )
		);		
	}


	function vencepedido($dias=null){
		if (empty($dias)){
			$dias=5;
		}

		$sel=array('b.codigoa','SUM(IF(b.cana>b.entregado,b.cana-b.entregado,0)) AS cana');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->join('itpfac AS b','a.numero=b.numa');
		$this->db->where('a.fecha < DATE_SUB(CURDATE(),INTERVAL '.$dias.' DAY)');
		$this->db->where_in('a.status',array('P','B','A'));
		$this->db->where('b.codigoa IS NOT NULL');
		$this->db->group_by('b.codigoa');
		$query=$this->db->get();

		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$dbcodigo= $this->db->escape($row->codigoa);
				$itcana  = floatval($row->cana);
				if($itcana>0){
					$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes>=${itcana} , 0 , exdes-${itcana}) WHERE codigo=${dbcodigo}";
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'pfaccli'); }
				}
			}
		}

		$mSQL="UPDATE pfac SET status='C', vence=CURDATE() WHERE fecha < DATE_SUB(CURDATE(),INTERVAL ${dias} DAY) AND status IN ('P','B','A')";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'pfaccli'); }

		//Arregla la exdes
		$sel=array('b.codigoa','SUM(IF(b.cana>b.entregado,b.cana-b.entregado,0)) AS cana');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->join('itpfac AS b','a.numero=b.numa');
		$this->db->where_in('a.status',array('P','B','A'));
		$this->db->where('b.codigoa IS NOT NULL');
		$this->db->group_by('b.codigoa');
		$query=$this->db->get();

		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$dbcodigo= $this->db->escape($row->codigoa);
				$itcana  = floatval($row->cana);
				if($itcana>0){
					$mSQL = "UPDATE sinv SET exdes=${itcana} WHERE codigo=${dbcodigo}";
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'pfaccli'); }
				}
			}
		}
		//Fin del arreglo de las exdes
	}

	//Cierra el backorder
	function cierraba(){
		$sel=array('b.codigoa','SUM(b.cana) AS cana');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->join('itpfac AS b','a.numero=b.numa');
		$this->db->where_in('a.status',array('B'));
		$this->db->where('b.codigoa IS NOT NULL');
		$this->db->group_by('b.codigoa');
		$query=$this->db->get();

		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$dbcodigo= $this->db->escape($row->codigoa);
				$itcana  = $row->cana;

				$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes>=${itcana} , 0 , exdes-${itcana}) WHERE codigo=${dbcodigo}";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'pfaccli'); }
			}
		}

		$mSQL="UPDATE pfac SET status='C', vence=CURDATE() WHERE status IN ('B')";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'pfaccli'); }

		//Arregla la exdes
		$sel=array('b.codigoa','SUM(b.cana) AS cana');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->join('itpfac AS b','a.numero=b.numa');
		$this->db->where('a.status','P');
		$this->db->where('b.codigoa IS NOT NULL');
		$this->db->group_by('b.codigoa');
		$query=$this->db->get();

		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$dbcodigo= $this->db->escape($row->codigoa);
				$itcana  = $row->cana;

				$mSQL = "UPDATE sinv SET exdes=${itcana} WHERE codigo=${dbcodigo}";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'pfaccli'); }
			}
		}
		//Fin del arreglo de las exdes
	}


	function dataedit($cliente='',$status='',$id=''){
		//$this->datasis->modulo_id(143,1);

		if(!$this->_exitescli($cliente)) redirect($this->url.'filterscli');

		$this->db->select_sum('a.monto*IF(tipo_doc IN ("FC","ND","GI"),1,-1)','saldo');
		$this->db->from('smov AS a');
		$this->db->where('a.cod_cli',$cliente);
		$q=$this->db->get();
		$row = $q->row_array();
		$saldo = (empty($row['saldo']))? 0: $row['saldo'];

		$dbcliente=$this->db->escape($cliente);
		$dbfini=$this->db->escape(date('Y-m-d', mktime(0, 0, 0, date('n'),1)));

		$activados = array();
		$sql = "SELECT TRIM(a.codigoa) AS codigo, SUM(IF(a.tipoa='F',1,-1)*a.cana) AS cana FROM sitems AS a JOIN sfac AS b ON b.id=a.id_sfac  WHERE b.cod_cli=${dbcliente} AND a.fecha>=${dbfini} AND a.tipoa<>'X' AND MID(a.numa,1,1)<>'_' GROUP BY a.codigoa";
		$qquery = $this->db->query($sql);
		foreach($qquery->result() as $rrow){
			$ccana = floatval($rrow->cana);
			if($ccana>0){
				$activados[$rrow->codigo]=$ccana;
			}
		}

		$row = $this->datasis->damereg("SELECT limite, nombre, diastole, TRIM(fpago) AS fpago, TRIM(sada) AS sada FROM scli WHERE cliente=${dbcliente}");
		if(!empty($row)){
			$nombre   = trim($row['nombre']);
			$credito  = floatval($row['limite']);
			$diastole = intval($row['diastole']);
			$fpago    = $row['fpago'];
			$sada     = (!empty($row['sada']))? 'Sada: '.$row['sada']:'';
		}else{
			show_error('Cliente no disponible');
		}

		$vencido = $this->datasis->dameval("SELECT SUM(a.monto-a.abonos) AS saldo FROM smov AS a WHERE a.tipo_doc NOT IN ('NC','AB','AN') AND DATE_ADD(vence,INTERVAL ${diastole} DAY)<=CURDATE() AND monto>abonos AND cod_cli=${dbcliente}");
		$vencido = floatval($vencido);


		$this->rapyd->load('dataobject', 'datadetails');
		$this->load->helper('form');

		$vd   = $this->secu->getvendedor();
		$dbvd = $this->db->escape($vd);

		$do = new DataObject('pfac');
		$do->rel_one_to_many('itpfac', 'itpfac', array('numero' => 'numa'));
		$do->pointer('scli' , 'scli.cliente=pfac.cod_cli', 'scli.tipo AS sclitipo', 'left');
		$do->rel_pointer('itpfac', 'sinv', 'itpfac.codigoa=sinv.codigo', '
			sinv.iva AS sinviva,
			sinv.existen AS pexisten,
			sinv.marca AS pmarca,
			sinv.descrip AS pdesca,
			sinv.peso AS ppeso');
		$do->order_by('itpfac','sinv.marca',' ');
		$do->order_by('itpfac','sinv.descrip',' ');

		$edit = new DataDetails('Pedidos', $do);
		$edit->back_url = site_url('ventas/pfaccli/filteredgrid');
		$edit->set_rel_title('itpfac', 'Producto <#o#>');

		$edit->pre_process( 'insert', '_pre_insert' );
		$edit->pre_process( 'update', '_pre_update' );
		$edit->pre_process( 'delete', '_pre_delete' );
		$edit->post_process('insert', '_post_insert');
		$edit->post_process('update', '_post_update');
		$edit->post_process('delete', '_post_delete');

		$fenvia  =strtotime($edit->get_from_dataobjetct('fenvia'));
		$faplica =strtotime($edit->get_from_dataobjetct('faplica'));
		$hoy     =strtotime(date('Y-m-d'));

		$edit->fecha = new inputField('Fecha', 'fecha');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->mode = 'autohide';
		$edit->fecha->size = 10;

		$edit->mmargen = new inputField('mmargen', 'mmargen');

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode = 'autohide';
		$edit->numero->maxlength = 8;
		$edit->numero->apply_rules = false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when = array('show', 'modify');

		$edit->cliente = new hiddenField('Cliente', 'cod_cli');
		$edit->cliente->insertValue=$cliente;
		$edit->cliente->rule='required';

		$edit->nombre = new freeField('Nombre','nombre',$nombre);

		$edit->observa = new inputField('Observaciones', 'observa');
		$edit->observa->size = 40;

		// Campos para el detalle
		$edit->codigoa = new inputField('C&oacute;digo <#o#>', 'codigoa_<#i#>');
		$edit->codigoa->size = 12;
		$edit->codigoa->db_name = 'codigoa';
		$edit->codigoa->rel_id  = 'itpfac';
		$edit->codigoa->rule    = 'callback_chcodigoa';
		$edit->codigoa->type    = 'inputhidden';

		$edit->pdesca = new inputField('Descripci&oacute;n <#o#>', 'pdesca_<#i#>');
		$edit->pdesca->size      = 32;
		$edit->pdesca->db_name   = 'desca';
		$edit->pdesca->maxlength = 50;
		$edit->pdesca->readonly  = true;
		$edit->pdesca->rel_id    = 'itpfac';
		$edit->pdesca->type      = 'inputhidden';
		$edit->pdesca->pointer   = true;

		$edit->itdesca = new hiddenField('descrip', 'itdesca_<#i#>');
		$edit->itdesca->insertValue = '';
		$edit->itdesca->db_name     = 'desca';
		$edit->itdesca->rel_id      = 'itpfac';

		$edit->pexisten = new inputField('Existencia <#o#>', 'pexisten_<#i#>');
		$edit->pexisten->size    = 10;
		$edit->pexisten->db_name = 'pexisten';
		$edit->pexisten->rel_id  = 'itpfac';
		$edit->pexisten->type    = 'inputhidden';
		$edit->pexisten->pointer = true;

		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->db_name = 'cana';
		$edit->cana->css_class = 'inputnum';
		$edit->cana->rel_id = 'itpfac';
		$edit->cana->maxlength = 10;
		$edit->cana->size = 4;
		$edit->cana->rule = 'positive|numeric|callback_chcana[<#i#>]';
		$edit->cana->autocomplete = false;
		$edit->cana->onkeyup = 'total(\'<#i#>\')';
		$edit->cana->style ="height: 30px; font-size: 18px;";

		$edit->preca = new dropdownField('Precio <#o#>', 'preca_<#i#>');
		$edit->preca->db_name   = 'preca';
		$edit->preca->css_class = 'inputnum';
		$edit->preca->rel_id    = 'itpfac';
		$edit->preca->rule      = 'positive|callback_chpreca[<#i#>]';

		$edit->itiva = new hiddenField('', 'itiva_<#i#>');
		$edit->itiva->db_name = 'iva';
		$edit->itiva->rel_id  = 'itpfac';

		$edit->pmarca = new inputField('', 'pmarca_<#i#>');
		$edit->pmarca->db_name = 'pmarca';
		$edit->pmarca->rel_id  = 'itpfac';
		$edit->pmarca->pointer = true;
		// fin de campos para detalle

		$edit->totalg = new hiddenField('Monto Total', 'totalg');
		$edit->totalg->css_class = 'inputnum';
		$edit->totalg->readonly = true;
		$edit->totalg->size = 10;

		$edit->iva = new hiddenField('Impuesto', 'iva');
		$edit->iva->css_class = 'inputnum';
		$edit->iva->readonly = true;
		$edit->iva->size = 10;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'), $this->session->userdata('usuario'));
		$edit->estampa = new autoUpdateField('estampa',date('Ymd')  , date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'   ,date('H:i:s'), date('H:i:s'));

		$control=$this->rapyd->uri->get_edited_id();

		if($edit->getstatus()=='show'){
			$action = "javascript:window.location='".site_url($this->url.'filterscli')."'";
			$edit->button('btn_add', 'Incluir nuevo pedido', $action, 'TR');
		}

		$iusr= $edit->get_from_dataobjetct('usuario');
		if(($fenvia < $hoy) && ($iusr == $this->secu->usuario())){
			$edit->buttons('modify', 'save', 'delete', 'undo', 'back','add_rel');
			$PFACRESERVA=$this->datasis->traevalor('PFACRESERVA','indica si un pedido descuenta de inventario los producto');
			if($PFACRESERVA=='S'){
				$accion="javascript:window.location='".site_url('ventas/pfaccli/reserva/'.$control)."/pfaccli'";
				$edit->button_status('btn_envia','Enviar Pedido',$accion,'TR','show');
			}
		}else{
			$edit->buttons('save', 'undo', 'back', 'add_rel');
		}

		$alma     = $this->secu->getalmacen();
		$dbalma   = $this->db->escape($alma);
		$tiposcli = $this->datasis->dameval("SELECT tipo FROM scli WHERE cliente=${dbcliente}");
		if($tiposcli<1) $tiposcli=1; elseif($tiposcli>4) $tiposcli=4;

		$sel=array('TRIM(a.codigo) AS codigo','a.descrip'
		,'a.precio1','a.precio2','a.precio3','a.precio4','a.exdes'
		,'b.existen','a.iva','a.peso','a.preciomar','a.fracci');

		$this->db->from('sinv AS a');
		$this->db->where('a.activo','S');
		$this->db->where('a.tipo'  ,'Articulo');
		$this->db->group_by('a.codigo');
		$this->db->limit($this->limit);

		$gpfaclite = $this->datasis->traevalor('PFACLITEGRUP','Agrupamiento en pedidos ligeros, Ej. MARCA SPRV');
		if($gpfaclite=='SPRV'){
			$this->db->join('sprv AS e','a.prov1=e.proveed','LEFT');
			$sel[] = 'COALESCE(e.nombre,\'SIN PROVEEDOR\') AS marca';
			$this->db->order_by('e.nombre , a.descrip , a.peso');
		}elseif($gpfaclite=='DESCRIP2'){
			$sel[] = 'a.descrip2 AS marca';
			$this->db->order_by('a.descrip2, a.descrip, a.peso');
		}else{
			$sel[] = 'a.marca';
			$this->db->order_by('a.marca , a.descrip , a.peso');
		}

		$act_meta=false;
		if($status=='create' || $status=='insert'){
			$this->db->join('itsinv AS b','a.codigo=b.codigo AND b.alma='.$dbalma);
			$this->db->where('b.existen > 0');
			if($this->db->table_exists('metas')){
				$pmargen=$this->datasis->dameval('SELECT pmargen FROM vend WHERE vendedor='.$dbvd);
				if(empty($pmargen)){
					$pmargen=0;
				}else{
					$pmargen=$pmargen/100;
				}
				$mmes=date('Ym');
				$uday=days_in_month(substr($mmes,4),substr($mmes,0,4));
				$this->db->join('metas  AS c','a.codigo=c.codigo AND c.fecha='.$mmes,'left');
				$this->db->join('sitems AS d','d.codigoa=c.codigo AND vendedor='.$dbvd.' AND d.fecha BETWEEN '.$mmes.'01 AND '.$mmes.$uday,'left');
				$sel[]="COALESCE(c.cantidad,0)*${pmargen} AS meta";
				$sel[]='COALESCE(SUM(d.cana*IF(tipoa=\'D\',-1,1)),0) AS vendido';
				$act_meta=true;
			}
		}elseif($status=='show'){
			$this->db->join('itsinv AS b','a.codigo=b.codigo');
		}else{
			$this->db->where('b.existen > 0');
			$this->db->join('itsinv AS b','a.codigo=b.codigo AND b.alma='.$dbalma);
		}
		$this->db->select($sel);
		$sinv=$this->db->get();

		$sinv=$sinv->result_array();
		$sinv_arr=array();
		foreach($sinv as $k=>$v){
			$pmar = floatval($v['preciomar']);
			$frac = ($v['fracci']>1)? ' x'.$v['fracci'].' ':'';
			$sinv_arr[$v['codigo']]=array(
				 'descrip' => $v['descrip'].$frac.(($pmar>0)? ' PVP: <b>'.nformat($pmar).'</b>':'')
				,'precio1' => $v['precio1']*100/(100+$v['iva'])
				,'precio2' => $v['precio2']*100/(100+$v['iva'])
				,'precio3' => $v['precio3']*100/(100+$v['iva'])
				,'precio4' => $v['precio4']*100/(100+$v['iva'])
				,'marca'   => $v['marca']
				,'existen' => $v['existen']
				,'iva'     => $v['iva']
				,'peso'    => $v['peso']
				,'codigo'  => $v['codigo']
				,'exdes'   => $v['exdes']
			);
			if($act_meta){
				$sinv_arr[$v['codigo']]['meta']   = $v['meta'];
				$sinv_arr[$v['codigo']]['vendido']= $v['vendido'];
			}
		}

		$pedido=array();
		if($status=='create' || $status=='insert' || $status=='modify'  || $status=='update'){
			$vds=array();
			$mmSQL="SELECT TRIM(vendedor) AS vd FROM usuario WHERE almacen=${dbalma}";
			$qquery = $this->db->query($mmSQL);
			foreach($qquery->result() as $rrow){ $vds[]=$this->db->escape($rrow->vd); }
			$vds=implode(',',$vds);
			$mmSQL="SELECT TRIM(a.codigoa) AS codigo,SUM(a.cana) AS cana
				FROM itpfac AS a
				JOIN pfac AS b ON b.numero=a.numa
			WHERE b.status='P' AND b.vd IN (${vds})
			GROUP BY a.codigoa";
			$qquery = $this->db->query($mmSQL);
			foreach($qquery->result() as $rrow){
				$pedido[$rrow->codigo]=$rrow->cana;
			}
		}

		if($edit->getstatus()=='update'){
			$pfacnum  =$edit->get_from_dataobjetct('numero');
			$dbpfacnum=$this->db->escape($pfacnum);
			$mmSQL="SELECT TRIM(a.codigoa) AS codigo,SUM(a.cana) AS cana
				FROM itpfac AS a
			WHERE a.numa=${dbpfacnum}
			GROUP BY a.codigoa";
			$qquery = $this->db->query($mmSQL);
			foreach($qquery->result() as $rrow){
				$lleva[$rrow->codigo]=floatval($rrow->cana);
			}
		}else{
			$lleva=array();
		}

		if($this->genesal){
			$edit->build();

			$conten['lleva']   = $lleva;
			$conten['status']  = $status;
			$conten['pedido']  = $pedido;
			$conten['activados']=$activados;
			$conten['saldo']   = $saldo;
			$conten['vencido'] = $vencido;
			$conten['credito'] = $credito;
			$conten['fpago']   = $fpago;
			$conten['sada']    = $sada;
			$conten['act_meta']= $act_meta;
			$conten['tiposcli']= $tiposcli;
			$conten['form']    = & $edit;
			$conten['sinv']    = $sinv_arr;
			$data['content']   = $this->load->view('view_pfaclite', $conten,true);
			$data['head']      = style('mayor/estilo.css');
			//$data['title']     = heading('Pedidos No. '.$edit->numero->value);
			$data['title']     = heading('Pedidos ligeros');
			$this->load->view('view_ventanas_lite', $data);
		}else{
			$edit->on_save_redirect=false;
			$edit->build();

			if($edit->on_success()){
				$numero=$edit->_dataobject->get('numero');
				$rt = 'Pedido del cliente '.$edit->cliente->value.' - '.$edit->nombre->value.' ha sido guardado bajo el n&uacute;mero '.$numero.'.';
			}elseif($edit->on_error()){
				$rt = html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string));
			}else{
				$rt='';
			}
			return $rt;
		}
	}

	function chcana($cana,$i){
		$codigo   = $this->input->post('codigoa_'.$i);
		$dbcodigo = $this->db->escape($codigo);
		$alma     = $this->secu->getalmacen();
		$dbalma   = $this->db->escape($alma);

		//return false;
		//$udp=$this->rapyd->uri->is_set('update');
		//if($udp){
		//	$arrurl = $this->uri->segment_array();
		//	$id     = array_pop($arrurl);
		//	$numa   = $this->datasis->dameval("SELECT numero FROM pfac WHERE id=".$this->db->escape($id));
		//	$dbnuma = $this->db->escape($numa);
        //
		//	$mSQL="SELECT  COALESCE(b.existen,0)-COALESCE(a.exdes,0)+COALESCE(c.cana,0) AS cana
		//	FROM sinv AS a
		//	LEFT JOIN itsinv AS b ON a.codigo=b.codigo
		//	LEFT JOIN itpfac AS c ON a.codigo=c.codigoa AND c.numa=${dbnuma}
		//	WHERE a.codigo=${dbcodigo} AND b.alma=${dbalma}";
		//}else{
		//	$mSQL="SELECT  COALESCE(b.existen,0)-COALESCE(a.exdes,0) AS cana
		//	FROM sinv AS a
		//	LEFT JOIN itsinv AS b ON a.codigo=b.codigo
		//	WHERE a.codigo=${dbcodigo} AND b.alma=${dbalma}";
		//}
		$mSQL="SELECT  COALESCE(b.existen,0) AS cana, a.clave, a.minven, a.maxven
			FROM sinv AS a
			LEFT JOIN itsinv AS b ON a.codigo=b.codigo
			WHERE a.codigo=${dbcodigo} AND b.alma=${dbalma}";
		$rowval = $this->datasis->damerow($mSQL);
		if(empty($rowval)){
			$this->validation->set_message('chcana', 'Codigo inexsitente '.$codigo);
			return false;
		}

		if($cana>0){
			$minven = floatval($rowval['minven']);
			if($minven>0 && $minven>$cana){
				$this->validation->set_message('chcana', "La cantidad del producto ${codigo} debe ser minimo de ".$minven);
				return false;
			}

			$maxven = floatval($rowval['maxven']);
			if($maxven>0 && $cana>$maxven){
				$this->validation->set_message('chcana', "La cantidad del producto ${codigo} debe ser maxima de ".$maxven);
				return false;
			}

			$clave = trim($rowval['clave']);
			if(preg_match('/VX(?P<esc>\d+)/', $clave, $matches)>0){
				if($cana % $matches['esc'] != 0){
					$this->validation->set_message('chcana', "La cantidad del producto $codigo debe ser multiplo de ".$matches['esc']);
					return false;
				}
			}
		}

		$this->validation->set_message('chcana', 'No existe cantidad suficiente para el art&iacute;culo '.$codigo);
		$hay=floatval($rowval['cana']);
		if(empty($hay)){
			$obj='codigoa_'.$i;   unset($_POST[$obj]);
			$obj='pdesca_'.$i;    unset($_POST[$obj]);
			$obj='itdesca_'.$i;   unset($_POST[$obj]);
			$obj='pexisten_'.$i;  unset($_POST[$obj]);
			$obj='cana_'.$i;      unset($_POST[$obj]);
			$obj='preca_'.$i;     unset($_POST[$obj]);
			$obj='itiva_'.$i;     unset($_POST[$obj]);
			$obj='pmarca_'.$i;    unset($_POST[$obj]);

			return false;
		}
		if($cana > $hay) return false;
		return true;
	}

	function _exitescli($cliente){
		$dbscli= $this->db->escape($cliente);
		$mSQL  = "SELECT COUNT(*) AS cana FROM scli WHERE cliente=${dbscli}";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$row = $query->row();
			if( $row->cana>0) return true; else return false;
		}else{
			return false;
		}
	}

	function _pre_insert($do){
		$numero  = $do->get('numero');
		$usuario = $do->get('usuario');
		$estampa = $do->get('estampa');
		$hora    = $do->get('hora');
		$modoiva = $this->datasis->traevalor('MODOIVA');

		$tcana=0;
		for($i = 0;$i < $do->count_rel('itpfac');$i++){
			$itcana  = floatval($do->get_rel('itpfac', 'cana', $i));
			if($itcana>0){
				$tcana++;
			}
		}
		if($tcana<=0){
			$do->error_message_ar['pre_ins']='No puede guardar un pedido sin productos.';
			return false;
		}

		$cod_cli  = $do->get('cod_cli');
		$dbcod_cli= $this->db->escape($cod_cli);
		$scli     = $this->datasis->damerow("SELECT rifci,nombre,CONCAT(TRIM(dire11),' ',TRIM(dire12)) direc,CONCAT(TRIM(dire21),' ',TRIM(dire22)) dire1,zona,ciudad1 AS ciudad FROM scli WHERE cliente=${dbcod_cli}");
		if(empty($scli)){
			$do->error_message_ar['pre_ins']='Cliente inexistente.';
			return false;
		}

		$vven=$this->datasis->traevalor('PFACNVENCIDO','Bloquea el pedido al tener saldo vencido (S/N)');
		if($vven=='S'){
			$diastole = $this->datasis->dameval("SELECT diastole FROM scli WHERE cliente=${dbcod_cli}");
			$diastole = intval($diastole);

			$vencido = $this->datasis->dameval("SELECT SUM(a.monto-a.abonos) AS saldo FROM smov AS a WHERE a.tipo_doc NOT IN ('NC','AB','AN') AND DATE_ADD(vence,INTERVAL ${diastole} DAY)<=CURDATE() AND monto>abonos AND cod_cli=${dbcod_cli}");
			$vencido = floatval($vencido);
			if($vencido > 0){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El cliente tiene un saldo vencido de '.nformat($vencido);
				return false;
			}
		}

		if(empty($numero)){
			$numero = $this->datasis->fprox_numero('npfac');
			$do->set('numero', $numero);
			$ntransac = $this->datasis->fprox_numero('ntransa');
			$do->set('transac', $ntransac);
			$fecha = date('%Y%m%d');
		}else{
			$fecha=$do->get('fecha');
		}

		$do->set('rifci' ,$scli['rifci'] );
		$do->set('nombre',$scli['nombre']);
		$do->set('direc' ,$scli['direc'] );
		$do->set('dire1' ,$scli['dire1'] );
		$do->set('zona'  ,trim($scli['zona']));
		$do->set('ciudad',trim($scli['ciudad']));
		$do->set('status','P');

		$vd=$this->input->post('vd');
		if(empty($vd)) $vd=$this->secu->getvendedor();
		$do->set('vd',$vd);

		$transac = $do->get('transac');

		$iva = $totals = $tpeso =0;
		$borrar=array();
		for($i = 0;$i < $do->count_rel('itpfac');$i++){
			$itcana  = $do->get_rel('itpfac', 'cana', $i);
			if($itcana>0){
				$itcodigo= trim($do->get_rel('itpfac','codigoa',$i));
				if(empty($itcodigo)){
					$borrar[$i]=$i;
					continue;
				}

				$rowval = $this->datasis->damerow('SELECT descrip,pond, base1,precio4,peso FROM sinv WHERE codigo='.$this->db->escape($itcodigo));
				if(!empty($rowval)){
					$do->set_rel('itpfac', 'desca'    , $rowval['descrip'] , $i);
					$do->set_rel('itpfac', 'pvp'      , $rowval['base1'] , $i);
					$tpeso += floatval($rowval['peso'])*$itcana;
				}else{
					$borrar[$i]=$i;
					continue;
				}


				$itpreca = $do->get_rel('itpfac','preca'  ,$i);
				$itiva   = $do->get_rel('itpfac','iva'    ,$i)/100;

				$ittota  = $itpreca*$itcana;

				if($modoiva=='N'){
					$mostrado= $itpreca;
				}else{
					$mostrado= round($itpreca*(1+$itiva),2);
				}

				$do->set_rel('itpfac', 'tota'    , $ittota  , $i);
				$do->set_rel('itpfac', 'fecha'   , $fecha   , $i);
				$do->set_rel('itpfac', 'vendedor', $vd      , $i);
				$do->set_rel('itpfac', 'mostrado', $mostrado, $i);

				$do->set_rel('itpfac', 'transac', $transac , $i);
				$do->set_rel('itpfac', 'usuario', $usuario , $i);
				$do->set_rel('itpfac', 'estampa', $estampa , $i);
				$do->set_rel('itpfac', 'hora'   , $hora    , $i);

				$iva    += $ittota*$itiva;
				$totals += $ittota;
			}else{
				$borrar[$i]=$i;
			}
		}
		$borrar=array_reverse($borrar,true);
		foreach($borrar as $value){
			array_splice($do->data_rel['itpfac'],$value,1);
		}
		$totalg = $totals + $iva;

		$do->set('totals' , round($totals , 2));
		$do->set('totalg' , round($totalg , 2));
		$do->set('iva'    , round($iva    , 2));
		$do->set('peso'   , round($tpeso  , 2));
		return true;
	}

	function _post_insert($do){
		$cana = $do->count_rel('itpfac');
		for($i = 0;$i < $cana;$i++){
			$itcodigo= $do->get_rel('itpfac', 'codigoa', $i);
			$itcana  = floatval($do->get_rel('itpfac', 'cana', $i));
			$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${itcana},exdes+${itcana}) WHERE codigo=".$this->db->escape($itcodigo);

			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pfaccli'); }
		}
		$codigo  = $do->get('numero');
		$dbcodigo= $this->db->escape($codigo);

		//Guarda el peso del pedido
		$sql='SELECT SUM(b.peso*a.cana) AS peso
		FROM itpfac AS a
		JOIN sinv   AS b ON a.codigoa=b.codigo
		WHERE a.numa='.$dbcodigo;
		$peso = $this->datasis->dameval($sql);
		$sql = "UPDATE pfac SET peso=${peso} WHERE numero=${dbcodigo}";
		$ban = $this->db->simple_query($sql);
		//Fin del peso del pedido

		logusu('pfac', "Pedido ligero ${codigo} CREADO");
	}

	function _pre_update($do){
		$factura= trim($do->get('factura'));
		if(!empty($factura)){
			$do->error_message_ar['pre_upd']='El pedido ya fue facturado con el n&uacute;mero '.$factura.' no puede modificarlo';
			return false;
		}
		if($do->get('status') != 'P'){
			$do->error_message_ar['pre_upd']='Pedido ya procesado, no puede ser modificado';
			return false;
		}

		$numa   = $do->get('numero');
		$dbnuma = $this->db->escape($numa);

		$sql="UPDATE itpfac AS c JOIN sinv   AS d ON d.codigo=c.codigoa
		SET d.exdes=IF(d.exdes IS NULL OR c.cana>=d.exdes OR d.exdes<0, 0, d.exdes-c.cana)
		WHERE c.numa = ${dbnuma}";
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'pfaccli'); $error++;}

		return $this->_pre_insert($do);
	}

	function _post_update($do){
		$cana = $do->count_rel('itpfac');
		for($i = 0;$i < $cana;$i++){
			$itcodigo= $do->get_rel('itpfac', 'codigoa', $i);
			$itcana  = floatval($do->get_rel('itpfac', 'cana', $i));

			$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${itcana},exdes+${itcana}) WHERE codigo=".$this->db->escape($itcodigo);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pfaccli'); }
		}
		$codigo  = $do->get('numero');
		$dbcodigo= $this->db->escape($codigo);

		//Guarda el peso del pedido
		$sql='SELECT SUM(b.peso*a.cana) AS peso
		FROM itpfac AS a
		JOIN sinv   AS b ON a.codigoa=b.codigo
		WHERE a.numa='.$dbcodigo;
		$peso = $this->datasis->dameval($sql);
		$sql = "UPDATE pfac SET peso=${peso} WHERE numero=${dbcodigo}";
		$ban = $this->db->simple_query($sql);
		//Fin del peso del pedido


		logusu('pfac', "Pedido ligero ${codigo} MODIFICADO");
	}

	function _pre_delete($do){
		$status = $do->get('status');
		$codigo = $do->get('numero');
		$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede eliminar este pedido';
		if($status!='P'){
			return false;
		}
		if($status!='C'){
			$mSQL='UPDATE sinv JOIN itpfac ON sinv.codigo=itpfac.codigoa SET sinv.exdes=IF(sinv.exdes>(itpfac.cana-itpfac.entregado),sinv.exdes-(itpfac.cana-itpfac.entregado),0) WHERE itpfac.numa='.$this->db->escape($codigo);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pfaccli'); }
		}
		return true;
	}

	function _post_delete($do){
		$codigo = $do->get('numero');
		logusu('pfaccli', "Pedido ligero ${codigo} ELIMINADO");
	}

	function load(){
		$this->datasis->modulo_id(143,1);
		$this->load->library('path');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm('ventas/pfaccli/load/insert');
		$form->title('Cargar Archivo de Productos (xls)');

		$form->archivo = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'xls';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		$form->archivo->append("Solo archivos en formato xls (Excel 97-2003)");

		$accion="javascript:window.location='".site_url('ventas/pfaccli/filteredgrid')."'";
		$form->button('btn_pfl','Regresar',$accion,'TR');

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti='';
		if ($form->on_success()){
			$arch= '/tmp/'.$form->archivo->upload_data['file_name'];
			$rt=$this->nread($arch);
			$rti="<p>$rt</p>";
		}

		$data['content'] = $rti.$form->output;
		$data['title']   = heading('Cargar Pedido desde Excel');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas_lite', $data);
	}

	function nread($arch){
		$this->load->library('Spreadsheet_Excel_Reader');
		$rt='';
		$this->spreadsheet_excel_reader->setOutputEncoding('CP1251');
		$this->spreadsheet_excel_reader->read($arch);
		array_shift($this->spreadsheet_excel_reader->sheets);
		$hojas=count($this->spreadsheet_excel_reader->sheets);
		for($i=0;$i<$hojas;$i++){
			$o=0;
			$genefec ='';
			$msjfalla=array();
			foreach($this->spreadsheet_excel_reader->sheets[$i]['cells'] as $id=>$row){

				if($id==1){
					$genefec=(isset($row[8]))?$row[8]:'';
					$vd =(preg_match('/^.*\((?P<vd>\w+)\).*$/',$row[1], $matches)>0)? $matches['vd'] : $this->secu->getvendedor();
				}elseif($id==2){
					$_POST['cod_cli']=(isset($row[1]))?$row[1]:'';
				}elseif($id>3){
					if(empty($_POST['cod_cli'])) continue;
					$codigo  =trim($row[8]);
					if(empty($codigo)) continue;
					if(empty($row[9]) || $row[9]<1) continue;
					$dbcodigo=$this->db->escape($codigo);

					$mSQL="SELECT  COALESCE(b.existen,0)-COALESCE(a.exdes,0) AS cana
						FROM sinv AS a
						LEFT JOIN itsinv AS b ON a.codigo=b.codigo
						WHERE a.codigo=$dbcodigo";
					$hay=$this->datasis->dameval($mSQL);

					if($hay<=0){
						$msjfalla[]="Producto $codigo sin existencia, no se registro, cliente $_POST[cod_cli].";
						continue;
					}

					$iva = $this->datasis->dameval('SELECT iva FROM sinv WHERE codigo='.$dbcodigo);
					$_POST['codigoa_'.$o] = $codigo;

					if($row[9]>$hay){
						$_POST['cana_'.$o] = $hay;
						$msjfalla[]="Producto $codigo entro en falla, se pidio $row[9] y se registro $hay, cliente $_POST[cod_cli].";
					}else{
						$_POST['cana_'.$o] = $row[9];
					}
					$_POST['preca_'.$o]   = $row[5];
					$_POST['iva_'.$o]     = $iva;
					$o++;
				}else{
					continue;
				}
			}

			$_POST['vd'] = $vd;
			$_POST['observa']='Fuera de linea, Hoja del '.$genefec;
			if(!empty($_POST['cod_cli']) && $o>0){
				$this->genesal=false;
				$rrt=$this->dataedit($_POST['cod_cli'],'','');
				$rt.=$rrt.'<br />';
			}
			if(count($msjfalla)>0){
				$rt.=implode(br(),$msjfalla).br();
			}
			$_POST=array();
		}

		if(file_exists($arch)){
			unlink($arch);
		}
		return $rt;
	}

	function reserv($id){
		$error='';
		$PFACRESERVA=$this->datasis->traevalor('PFACRESERVA','indica si un pedido descuenta de inventario los producto');
		if($PFACRESERVA=='S'){
			$usr=$this->session->userdata('usuario');
			$vd['vendedor']=$this->datasis->dameval("SELECT vendedor FROM usuario WHERE us_codigo='$usr'");
			$vd['almacen'] =$this->datasis->dameval("SELECT almacen FROM usuario WHERE us_codigo='$usr'");

			$this->rapyd->load('dataobject');
			$do = new DataObject('pfac');
			$do->rel_one_to_many('itpfac', 'itpfac', array('numero' => 'numa'));
			$do->load($id);

			$sinv=$this->db->query("SELECT * FROM sinv");
			$sinv=$sinv->result_array();
			$sinv2=array();
			$sinviva=array();
			foreach($sinv as $k=>$v){
				$sinv2[$v['codigo']]=$v;
			}
			$sinv=$sinv2;
			unset($sinv2);
			$iva = $totals = 0;
			for($i=0;$i < $do->count_rel('itpfac');$i++){
				$codigoa  = $do->get_rel('itpfac','codigoa'  ,$i);
				$cana     = $do->get_rel('itpfac','cana'     ,$i);

				$existen  =$this->datasis->dameval("SELECT existen FROM itsinv WHERE alma='".$vd['almacen']."' AND codigo='$codigoa'");
				if($cana>$existen){
					$error.="ERROR. La cantidad solicitada(".nformat($cana).") es mayor a la existente (".nformat($existen).") para ($codigoa).</br>";
				}
				$codigoae = $this->db->escape($codigoa);
				$sinv   =$this->datasis->damerow("SELECT precio1,iva FROM sinv WHERE codigo=$codigoae");
				$precio1=$sinv['precio1'];
				$itiva  =$sinv['iva'];
				$do->set_rel('itpfac','preca',$precio1,$i);
				$ittota  = $precio1 * $cana;
				$do->set_rel('itpfac', 'tota'    , $ittota, $i);

				$iva    += $ittota * ($itiva / 100);
				$totals += $ittota;
				$do->set_rel('itpfac', 'mostrado', $iva + $ittota, $i);
			}
			$totalg = $totals + $iva;

			$do->set('totals' , round($totals , 2));
			$do->set('totalg' , round($totalg , 2));
			$do->set('iva'    , round($iva    , 2));

			if(empty($error)){
				for($i=0;$i < $do->count_rel('itpfac');$i++){
					$codigoa  = $do->get_rel('itpfac','codigoa'  ,$i);
					$cana     = $do->get_rel('itpfac','cana'     ,$i);
					$this->datasis->sinvcarga( $codigoa, $vd['almacen'], -1*$cana);
					$this->datasis->sinvcarga( $codigoa, 'PEDI', $cana);
				}
			}
			$fenvia=date('Ymd');
			$do->set('reserva','S');
			$do->set('fenvia' ,$fenvia);
			if(empty($error))
				$do->save();
			else
			return $error;
		}
	}

	function reserva($id,$dir='pfac'){
		$error='';
		$error.=$this->reserv($id);
		if(empty($error)){
			logusu('pfaccli',"Reservo pedido $id");
			redirect("ventas/$dir/dataedit/show/$id");
		}else{
			$error="<div class='alert'>$error</div>";
			logusu('pfaccli',"Reservo pedido $id. con ERROR:$error ");
			$data['content'] = $error.anchor("ventas/pfaccli/dataedit/show/$id",'Regresar');
			$data['title']   = " Pedidos ";
			$data['head']    = $this->rapyd->get_head();
			$this->load->view('view_ventanas', $data);
		}
	}

	function pfl(){
		if(!extension_loaded('perl')) show_error('Se necesita la extenci&oacute;n perl, comuniquese con soporte t&eacute;cnico');
		$this->datasis->modulo_id(143,1);

		$vd   = $this->secu->getvendedor();
		$vnom = $this->datasis->dameval('SELECT nombre FROM vend WHERE vendedor='.$this->db->escape($vd));
		$dbvd = $this->db->escape($vd);

		$db   = $this->db->database;
		$host = $this->db->hostname;
		$usr  = $this->db->username;
		$pwd  = $this->db->password;
		$fname= 'pfl_'.date('d-m-Y').'.xls';
		$comp = $this->datasis->traevalor('TITULO1');
		$rif  = $this->datasis->traevalor('RIF');
		$key  = $this->datasis->traevalor('RIF');
		$prot = ''; //Colocar # para desactivar

		header("Content-type: application/x-msexcel; name=\"${fname}\"");
		header("Content-Disposition: inline; filename=\"${fname}\"");

		$pl=<<<PERL_END
use strict;
use DBI();
use Spreadsheet::WriteExcel;

my \$workbook   = Spreadsheet::WriteExcel->new(\\*STDOUT);
\$workbook->compatibility_mode();
\$workbook->set_properties(
	title    => 'Hoja de pedidos fuera de linea',
	company  => '$comp',
	comments => 'firma',
);

my \$worksheet0 = \$workbook->add_worksheet("clientes");
#\$worksheet0->hide_gridlines(2);
$prot\$worksheet0->protect('clientes');
my \$dbh = DBI->connect("DBI:mysql:database=$db;host=$host","$usr", "$pwd",{'RaiseError' => 1});
my \$mSQL="SELECT TRIM(cliente) AS cliente, TRIM(nombre) AS nombre ,TRIM(rifci) AS rifci,tipo
FROM scli
WHERE vendedor=$dbvd
ORDER BY cliente  LIMIT 300";

my \$mfil= 2;
my \$scli;
my \$count_scli=\$mfil;
my \$sth = \$dbh->prepare(\$mSQL);
\$sth->execute();

my \$lock = \$workbook->add_format();
\$lock->set_locked(1);
\$lock->set_hidden();

my \$unlock = \$workbook->add_format();
\$unlock->set_locked(0);

my \$ftit = \$workbook->add_format();
\$ftit->set_align('merge');
\$ftit->set_valign('vcenter');
\$ftit->set_fg_color(23);
\$ftit->set_color(1);
\$ftit->set_bold();
\$ftit->set_locked(1);

\$worksheet0->write_string(0, 0 ,'$comp $rif');
\$worksheet0->set_column(0,0, 8 );
\$worksheet0->set_column(1,1, 46);
\$worksheet0->set_column(2,2, 12);
\$worksheet0->set_column(3,3, 5 );

\$worksheet0->write_string( \$mfil, 0,'Codigo',\$ftit);
\$worksheet0->write_string( \$mfil, 1,'Nombre',\$ftit);
\$worksheet0->write_string( \$mfil, 2,'Rif'   ,\$ftit);
\$worksheet0->write_string( \$mfil, 3,'Tipo'  ,\$ftit);
\$mfil++;

while(my \$row = \$sth->fetchrow_hashref()){
	if(\$count_scli<3){ \$scli=\$row->{'cliente'}; }
	\$count_scli++;
	\$worksheet0->write_string( \$mfil, 0,\$row->{'cliente'},\$lock);
	\$worksheet0->write_string( \$mfil, 1,\$row->{'nombre'} ,\$lock);
	\$worksheet0->write_string( \$mfil, 2,\$row->{'rifci'}  ,\$lock);
	\$worksheet0->write( \$mfil, 3,\$row->{'tipo'},\$lock);
	\$mfil++;
}
\$count_scli++;
\$workbook->define_name('DpScli', '=clientes!\$A\$4:\$A$'.\$count_scli);

my \$ffot = \$workbook->add_format();
\$ffot->set_fg_color(23);
\$ffot->set_color(1);
\$ffot->set_bold();
\$ffot->set_locked(1);

my \$fbod0 = \$workbook->add_format();
\$fbod0->set_locked(1);
\$fbod0->set_border(1);
\$fbod0->set_hidden();

my \$fbod1 = \$workbook->add_format();
\$fbod1->set_locked(1);
\$fbod1->set_border(1);

my \$fbod2 = \$workbook->add_format();
\$fbod2->set_locked(1);
\$fbod2->set_border(1);

\$mfil=0;

\$fbod0->set_fg_color(26);
\$fbod1->set_fg_color(41);
\$fbod2->set_fg_color(42);

my \$fcod = \$workbook->add_format();
\$fcod->set_locked(1);
\$fcod->set_border(1);
\$fcod->set_bold();

my \$fedi = \$workbook->add_format(locked => 0);
\$fedi->set_fg_color(31);
\$fedi->set_border(1);
#\$fedi->set_locked(0);

my \$fgru = \$workbook->add_format();
\$fgru->set_fg_color(32);
\$fgru->set_locked(1);
\$fgru->set_color(1);
\$fgru->set_bold();

my \$fpre = \$workbook->add_format();
\$fpre->set_locked();
\$fpre->set_bold();

my @months = qw(Ene Feb Mar Abr May Jun Jul Ago Sep Oct Nov Dic);
my @weekDays = qw(Domingo Lunes Martes Miercoles Jueves Viernes Sabado Domingo);
my \$second;
my \$minute;
my \$hour;
my \$dayOfMonth;
my \$month;
my \$yearOffset;
my \$dayOfWeek;
my \$dayOfYear;
my \$daylightSavings;
(\$second, \$minute, \$hour, \$dayOfMonth, \$month, \$yearOffset, \$dayOfWeek, \$dayOfYear, \$daylightSavings) = localtime();
my \$year = 1900 + \$yearOffset;
my \$theTime = "\$weekDays[\$dayOfWeek] \$dayOfMonth/\$month/\$year \$hour:\$minute:\$second";
my \$mmfil= \$mfil+1;
my \$grup = '';

my \$formula = "=IF(ISNA(VLOOKUP(A2,clientes!A4:D\$count_scli,200,0)),1,VLOOKUP(A2,clientes!A4:D\$count_scli,200,0))";
my \$fformul = "=IF(ISNA(VLOOKUP(A2,clientes!A4:D\$count_scli,200,0)),\"Seleccione el cliente en la celda A2\",VLOOKUP(A2,clientes!A4:D\$count_scli,200,0))";
my \$count;
my \$sinv_cant;
my \$i=0;
my \$worksheet;

for (\$count = 1; \$count <= 10; \$count++) {
	\$worksheet = \$workbook->add_worksheet(\$count);
	\$worksheet->hide_gridlines(2);

	my \$vlookup = \$worksheet->store_formula(\$formula);
	@\$vlookup = map {s/_ref2d/_ref2dV/;\$_} @\$vlookup;

	my \$vvlookup = \$worksheet->store_formula(\$fformul);
	@\$vvlookup = map {s/_ref2d/_ref2dV/;\$_} @\$vvlookup;

	$prot\$worksheet->protect("00\$count");
	\$worksheet->set_zoom(75);
	\$worksheet->set_column(0,0, 30);
	\$worksheet->set_column(1,2, 5 );
	\$worksheet->set_column(5,5, 15);
	\$worksheet->set_column(6,6, 8 );
	\$worksheet->set_column(7,7, 15);

	\$worksheet->write_string(0, 0,'Representante: ($vd) $vnom',\$lock);
	\$worksheet->write_string(0, 7,\$theTime ,\$lock);
	\$worksheet->write_blank(1, 0,\$unlock);

	\$worksheet->repeat_formula('I2',\$vlookup,\$lock,('200','4') x 2);
	\$worksheet->repeat_formula('B2',\$vvlookup,\$lock,('200','2') x 2);

	\$mfil=2;
	\$worksheet->write_string(\$mfil, 0,'Producto' ,\$ftit);
	\$worksheet->write_string(\$mfil, 1,'Presenta' ,\$ftit);
	\$worksheet->write_blank(\$mfil , 2,\$ftit);
	\$worksheet->write_string(\$mfil, 3,'Peso'     ,\$ftit);
	\$worksheet->write_string(\$mfil, 4,'Precio'   ,\$ftit);
	\$worksheet->write_string(\$mfil, 5,'Total Bs.',\$ftit);
	\$worksheet->write_string(\$mfil, 6,'Exis.'    ,\$ftit);
	\$worksheet->write_string(\$mfil, 7,'Cod. SAP' ,\$ftit);
	\$worksheet->write_string(\$mfil, 8,'Pedido'   ,\$ftit);
	\$worksheet->freeze_panes(\$mfil+1,0,\$mfil+1,0);
	\$worksheet->set_row(\$mfil, 22);
}
\$mfil++;
\$mmfil= \$mfil+1;
\$grup = '';

\$mSQL = "SELECT a.peso, a.codigo, a.descrip, a.marca AS grupo, a.marca AS nom_grup, a.unidad, IF(a.existen<a.exdes,0,a.existen-a.exdes) AS existen,
	round(a.precio1*100/(100+a.iva),2) AS base1,
	round(a.precio2*100/(100+a.iva),2) AS base2,
	round(a.precio3*100/(100+a.iva),2) AS base3,
	round(a.precio4*100/(100+a.iva),2) AS base4
FROM sinv AS a
JOIN grup AS b ON a.grupo=b.grupo
WHERE a.activo='S' AND a.tipo='Articulo'
ORDER BY a.marca, a.descrip LIMIT 500";

\$sth  = \$dbh->prepare(\$mSQL);
\$sth->execute();


while(my \$row = \$sth->fetchrow_hashref()){
	\$mmfil=\$mfil+1;
	if(\$grup ne \$row->{'grupo'}){
		foreach \$worksheet (\$workbook->sheets()) {
			if(\$worksheet->get_name() eq 'clientes'){ next; }
			\$worksheet->write_string(\$mfil, 0,\$row->{'nom_grup'},\$fgru);
			\$worksheet->write_blank( \$mfil, 1,\$fgru);
			\$worksheet->write_blank( \$mfil, 2,\$fgru);
			\$worksheet->write_blank( \$mfil, 3,\$fgru);
			\$worksheet->write_blank( \$mfil, 4,\$fgru);
			\$worksheet->write_blank( \$mfil, 5,\$fgru);
			\$worksheet->write_blank( \$mfil, 6,\$fgru);
			\$worksheet->write_blank( \$mfil, 7,\$fgru);
			\$worksheet->write_blank( \$mfil, 8,\$fgru);
		}
		\$mfil++;
		\$mmfil=\$mfil+1;
		\$grup=\$row->{'grupo'};
	}

	foreach \$worksheet (\$workbook->sheets()){
		if(\$worksheet->get_name() eq 'clientes'){ next; }
		\$worksheet->write_string( \$mfil, 0,\$row->{'descrip'} ,\$fbod0);
		\$worksheet->write( \$mfil, 1,\$row->{'peso'}    ,\$fbod0);
		\$worksheet->write_string( \$mfil, 2,\$row->{'unidad'}  ,\$fbod0);
		\$worksheet->write_formula(\$mfil, 3,"=I\$mmfil*B\$mmfil",\$fbod0,90);
		\$worksheet->write_formula(\$mfil, 4,'=IF(\$I\$2=2,'.\$row->{'base2'}.',IF(\$I\$2=3,'.\$row->{'base3'}.',IF(\$I\$2=4,'."\$row->{'base4'},\$row->{'base1'})))",\$fbod0);
		\$worksheet->write_formula(\$mfil, 5,"=I\$mmfil*E\$mmfil",\$fbod0);
		\$worksheet->write( \$mfil, 6,\$row->{'existen'}   ,\$fbod0 );
		\$worksheet->write_string( \$mfil, 7,\$row->{'codigo'}   ,\$fcod );
		\$worksheet->write_number( \$mfil, 8,0                   ,\$fedi );
		\$worksheet->data_validation(\$mfil, 8, {
			validate => 'integer',
			criteria => '>=',
			value    => 0,
		});
	}
	\$mfil++;
}
\$sinv_cant=\$mfil;
\$sth->finish();

foreach \$worksheet (\$workbook->sheets()) {
	if(\$worksheet->get_name() eq 'clientes'){ next; }
	\$worksheet->write_string( \$mfil, 0,'Totales...'     ,\$ffot);
	\$worksheet->write_blank(  \$mfil, 1,\$ffot);
	\$worksheet->write_blank(  \$mfil, 2,\$ffot);
	\$worksheet->write_formula(\$mfil, 3,"=SUM(D4:D\$mfil)",\$ffot);
	\$worksheet->write_blank(  \$mfil, 4,\$ffot);
	\$worksheet->write_formula(\$mfil, 5,"=SUM(F4:F\$mfil)",\$ffot);
	\$worksheet->write_blank(  \$mfil, 6 ,\$ffot);
	\$worksheet->write_blank(  \$mfil, 7 ,\$ffot);
	\$worksheet->write_formula(\$mfil, 8,"=SUM(I4:I\$mfil)",\$ffot);

	\$worksheet->data_validation(1, 0, {
		validate      => 'list',
		dropdown      => 1,
		input_title   => 'Cliente',
		input_message => 'Seleccione el cliente al cual se le va a realizar el pedido',
		value         => '=DpScli',
	});
}

#\$worksheet->autofilter(2, 0,\$mfil ,7);
\$dbh->disconnect();
\$workbook->sheets(1)->activate();
\$workbook->close();

__END__

PERL_END;

		//file_put_contents('excel.pl', $pl);
		$perl = new Perl();
		$pobj = $perl->eval($pl);
	}

	function instalar(){
		$query="ALTER TABLE `pfac`  ADD COLUMN `id` INT NULL AUTO_INCREMENT AFTER `fenvia`,
		ADD PRIMARY KEY (`id`),  ADD UNIQUE INDEX `numero` (`numero`)";
		$this->db->simple_query($query);
	}
}
