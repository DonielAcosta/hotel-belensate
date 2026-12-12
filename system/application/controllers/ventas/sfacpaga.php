<?php
class sfacpaga extends Controller {

	var $url='ventas/sfacpaga/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->datasis->modulo_id('12C',1);
	}

	function index(){
		$this->instalar();
		redirect($this->url.'principal');
	}

	function filteredgrid(){
		$this->rapyd->load('datafilter','datagrid');
		$this->load->library('encrypt');
		$this->rapyd->uri->keep_persistence();

		$filter = new DataFilter('Filtro de efectos');
		$select=array('vd','tipo_doc','numero','fecha','vence','pagada','dias','comision','comical','cod_cli','nombre','sepago','totalg');
		$filter->db->select($select);
		$filter->db->from('sfac');
		$filter->db->where('pagada >'   ,'0');
		$filter->db->where('tipo_doc !=','X');
		$filter->db->orderby('fecha');
		$filter->db->_escape_char='';
		$filter->db->_protect_identifiers=false;

		$filter->fechad = new dateonlyField('F.Desde', 'fechad');
		$filter->fechah = new dateonlyField('F.Hasta', 'fechah');
		$filter->fechad->clause  =$filter->fechah->clause='where';
		$filter->fechad->db_name =$filter->fechah->db_name='fecha';
		$filter->fechad->insertValue = date('Y-m-d', mktime(0,0,0,date('n')-1,1));
		$filter->fechah->insertValue = date('Y-m-d', mktime(0,0,0,date('n')  ,0));
		$filter->fechad->rule='required|chfecha';
		$filter->fechah->rule='required|chfecha';
		$filter->fechad->operator='>=';
		$filter->fechah->operator='<=';

		$filter->vd = new dropdownField('Vendedor', 'vd');
		$filter->vd->db_name = 'vd';
		$filter->vd->rule    = 'trim|required';
		$filter->vd->clause  = 'where';
		$filter->vd->operator= '=';
		$filter->vd->options("SELECT vendedor, CONCAT_WS(' ',vendedor,nombre) AS nom FROM vend ORDER BY vendedor");

		$filter->buttons('reset','search');
		$action = "javascript:window.location='".site_url('ventas/sfacpaga/principal')."'";
		$filter->button('btn_regresa', 'Regresar', $action, 'TR');
		$filter->build();

		if(!$this->rapyd->uri->is_set('search')) $filter->db->where('fecha','CURDATE()');
		$seltodos='Seleccionar <a id="todos" href=# >Todos</a> <a id="nada" href=# >Ninguno</a> <a id="alter" href=# >Invertir</a>';

		$tablagrid='';
		if($filter->is_valid()){

			function descheck($numero,$tipo_doc,$sepago){
				$a=$tipo_doc.'AA'.$numero;
				$data = array(
					'name'    => 'sepago[]',
					'id'      => $a,
					'value'   => $a,
					'title'   => 'Marcar si la comisi&oacute;n para esta factura ya fue pagada al vendedor',
					'checked' => $sepago=='S' ? true:false,
				);
				return form_checkbox($data);
			}

			function color($fec1,$fec2,$fpag){
				$datetime1 = new DateTime($fec1);
				$datetime2 = new DateTime($fec2);
				$datetimep = new DateTime($fpag);

				$int1 = $datetime1->diff($datetimep);
				$int2 = $datetime2->diff($datetimep);

				$des = intval($int1->format('%R%a'));
				$has = intval($int2->format('%R%a'));

				if(($des>=0 && $has<=0)){
					return 'black';
				}

				return 'red';
			}

			function colum($tipo_doc){
				if($tipo_doc=='Anulada'){
					return ('<b style="color:red;">'.$tipo_doc.'</b>');
				}else{
					return ($tipo_doc);
				}
			}


			$grid = new DataGrid($seltodos);
			$grid->table_id = 'sfpapagatabla';
			$grid->use_function('descheck');
			$grid->use_function('colum');
			$grid->use_function('color');

			$fechad = $filter->fechad->newValue;
			$fechah = $filter->fechah->newValue;

			//$grid->column('Vendedor' ,'<#vd#>');
			//$grid->column('Tipo'     ,'<colum><#tipo_doc#></colum>');
			$grid->column('N&uacute;mero','<#tipo_doc#><#numero#>');
			$grid->column('F.Emisi&oacute;n','<dbdate_to_human><#fecha#></dbdate_to_human>');
			$grid->column('F.Vencimiento'   ,'<dbdate_to_human><#vence#></dbdate_to_human>');
			$grid->column('F.Pagada'        ,"<span style='font-weight:bold;color:<color>$fechad|$fechah|<#pagada#></color>'><dbdate_to_human><#pagada#></dbdate_to_human></span>");

			$grid->column('D&iacute;as'    ,'<nformat><#dias#>|0|,|.</nformat>'        ,"align='right'");
			$grid->column('Comisi&oacute;n','<nformat><#comision#>|2|,|.</nformat>',"align='right'");
			$grid->column('Comisi&oacute;n Ajutada','<nformat><#comical#>|2|,|.</nformat>'  ,"align='right'");
			$grid->column('Cliente'  ,'<#cod_cli#>');
			$grid->column('Nombre'   ,'<#nombre#>');
			$grid->column('Pagado'   ,"<descheck><#numero#>|<#tipo_doc#>|<#sepago#></descheck>","align=center");
			$grid->build();
			//echo $grid->db->last_query();

			$script ='<script type="text/javascript">
			$(document).ready(function(){
				$("#todos").click(function() { $("#asepago").checkCheckboxes();   });
				$("#nada").click(function()  { $("#asepago").unCheckCheckboxes(); });
				$("#alter").click(function() { $("#asepago").toggleCheckboxes();  });
			});
			</script>';
			$consulta =$grid->db->last_query();
			$mSQL = $this->encrypt->encode($consulta);

			if($grid->recordCount>0){
				$tablagrid = form_open($this->url.'procesar',array('id' => 'asepago'));
				$tablagrid.= form_hidden('ffechad', $filter->fechad->newValue);
				$tablagrid.= form_hidden('ffechah', $filter->fechah->newValue);
				$tablagrid.= form_hidden('vvd'    , $filter->vd->newValue);
				$tablagrid.= $grid->output.form_submit('mysubmit', 'Guardar','class="button"');
				$tablagrid.= form_close();
				$tablagrid.= $script;
			}
		}

		$data['content'] = $filter->output.$tablagrid;
		$data['title'] = '<h1>Marcar Facturas cuya comisi&oacute;n ya fue pagada al vendedor</h1>';
		$data['head']  = script('jquery-1.2.6.pack.js');
		$data['head'] .= script('plugins/jquery.checkboxes.pack.js').$this->rapyd->get_head();
		$data['head'] .= '<style type="text/css">#sfpapagatabla tr:hover { background-color: #ffff99; }</style>';
		$this->load->view('view_ventanas', $data);
	}

	function procesar(){
		$this->rapyd->uri->keep_persistence();
		$persistence = $this->rapyd->session->get_persistence($this->url.'filteredgrid', $this->rapyd->uri->gfid);
		$back = (isset($persistence['back_uri']))? $persistence['back_uri'] : $this->url.'filteredgrid';

		$ffechad = (isset($_POST['ffechad']))? $_POST['ffechad'] : '' ;
		$ffechah = (isset($_POST['ffechah']))? $_POST['ffechah'] : '' ;
		$vvd     = (isset($_POST['vvd']    ))? $_POST['vvd']     : '' ;

		if(!empty($ffechad) && !empty($ffechah) && !empty($vvd)){
			$dbffechad = $this->db->escape($ffechad);
			$dbffechah = $this->db->escape($ffechah);
			$dbvvd     = $this->db->escape($vvd);
			$mSQL = "UPDATE sfac SET sepago='N' WHERE fecha BETWEEN ${dbffechad} AND ${dbffechah} AND vd=${dbvvd}";
			$this->db->simple_query($mSQL);
		}

		if(isset($_POST['sepago']) && is_array($_POST['sepago'])){
			foreach($_POST['sepago'] as $key){
				$a=explode('AA',$key);
				$dbumero=$this->db->escape($a[1]);
				$dbtipo =$this->db->escape($a[0]);
				$mSQL="UPDATE sfac SET sepago='S' WHERE numero=${dbumero} AND tipo_doc=${dbtipo}";
				logusu('sfacpaga',"Marcado el efecto $a[0]-$a[1] como comision pagada");
				$this->db->simple_query($mSQL);
			}
		}

		redirect($back);
	}

	function principal(){
		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0'
		);
		$salida = '';
		$salida .= "<div colspan='2' style='font-size:16pt;'><b>Calculo y Pago de Comisiones</b></div>";


		$salida .= "
		<table style='font-size:10pt;width:95%;' align='center'>
			<tr>
				<td><h3>Relaciones de pagos de Comisiones</h3></td>
			<tr>";
		
		$query = $this->db->query('SELECT * FROM sfacom ORDER BY numero DESC');

		$salida.= "<p></p>";


		$salida.= "
			</tr>
		</table>";


		$salida .= "
		<table style='font-size:10pt;width:95%;' align='center'>
			<tr>
				<td valign='top'>
					<h3>1-.".anchor($this->url.'filteredgrid','Marcar Facturas')."</h3>
					<p>En esta secci&oacute;n puede marca las facturas cuyas comisiones ya fueron pagadas en procesos anteriores.</p>
				</td>";
		$salida .= "
				<td valign='top'>
					<h3>2-.".anchor($this->url.'call','Calcular Comisiones')."</h3>
					<p>Ejecuta un procedimiento que calcula las comisiones por cada factura seg&uacute;n los parametros prestablecidos y busca la fecha del &uacute;ltimo pago para calcular los d&iacute;as efectivamente transcurridos entre la emisi&oacute;n del documento y su respectivo pago.</p>
				</td>";
		$salida .= "
			</tr><tr>";
		$salida .= "
				<td valign='top'>
					<h3>3-.".anchor_popup('ventas/calcomi','Penalizaci&oacute;n',$atts)."</h3>
					<p>Opcional, permite definir y aplicar una sanciones de acuerdo a la efectividad de la cobranza medida por los d&iacute;as transcurridos para el pago de las mismas.</p>
				</td>";
		$salida .= "
				<td valign='top'>
					<h3>4-.".anchor_popup('reportes/ver/SFACCOM/SFAC','Listado de Comisiones',$atts)."</h3>
					<p>Emite un listado para la verificaci&oacute;n y liquidaci&oacute;n.</p>
				</td>
			</tr>
		</table>\n";

		$data['content'] = $salida;
		$data['title']   = '<h1>'.img('/assets/default/images/groups.png',array('border'=>'0')).'Comisiones por Ventas y Cobros</h1>';
		$data['head']    = script('jquery-1.2.6.pack.js');
		$data['head']   .= script('plugins/jquery.checkboxes.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	//
	function call(){
		$bool = $this->db->simple_query('CALL sp_comical()');
		if($bool){
			$salida = 'Se calcularon la comisiones correctamente';
			logusu('sfacpaga','Calculo las comisiones');
		}else{
			$salida = 'No se pudireon calcular la comisiones correctamente';
		}

		$salida.='</br>';
		$salida.=anchor($this->url.'principal','Regresar');
		$salida.='</br>';

		$data['content'] = $salida;
		$data['title']   = heading('C&aacute;lculo de las comisiones');
		$data['head']    = script('jquery-1.2.6.pack.js');
		$data['head']   .= script('plugins/jquery.checkboxes.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}
	
	
	//******************************************************************
	//
	function instalar(){
		if(!$this->db->table_exists('sfacom')){
			$mSQL="
			CREATE TABLE sfacom (
				numero   VARCHAR(8) NULL DEFAULT NULL,
				desde    DATE       NULL DEFAULT NULL,
				hasta    DATE       NULL DEFAULT NULL,
				estampa  TIMESTAMP  NULL DEFAULT NULL,
				usuario  VARCHAR(12) NULL DEFAULT NULL,
				id       INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			)
			COMMENT='Comisiones de Ventas'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
	}
	
}
