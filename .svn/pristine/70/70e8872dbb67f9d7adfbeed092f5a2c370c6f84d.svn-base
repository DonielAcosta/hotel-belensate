<?php
class sfacpaga extends Controller {

	var $url='ventas/sfacpaga/';

	function sfacpaga(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->datasis->modulo_id('12C',1);
	}

	function index(){
		$this->instalar();
		$this->call_snte();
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
	
	####################
	# NOTAS DE ENTREGA #
	####################
	function filteredgrid2(){
		$this->rapyd->load('datafilter','datagrid');
		$this->load->library('encrypt');
		$this->rapyd->uri->keep_persistence();

		$filter = new DataFilter('Filtro de efectos');
		$select=array('vende','tipo','numero','fecha',' ','pagada',' ','comision','0','cod_cli','nombre','sepago','gtotal','dias');
		$filter->db->select($select);
		$filter->db->from('snte');
		$filter->db->where('pagada >'   ,'0');
		$filter->db->where('tipo !=','C');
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

		$filter->vd = new dropdownField('Vendedor', 'vende');
		$filter->vd->db_name = 'vende';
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
			$grid->column('Tipo'     ,'<colum><#tipo#></colum>');
			$grid->column('N&uacute;mero','<#tipo#><#numero#>');
			$grid->column('F.Emisi&oacute;n','<dbdate_to_human><#fecha#></dbdate_to_human>');
			//$grid->column('F.Vencimiento'   ,'<dbdate_to_human><#vence#></dbdate_to_human>');
			$grid->column('F.Pagada'        ,"<span style='font-weight:bold;color:<color>$fechad|$fechah|<#pagada#></color>'><dbdate_to_human><#pagada#></dbdate_to_human></span>");

			$grid->column('D&iacute;as'    ,'<nformat><#dias#>|0|,|.</nformat>'        ,"align='right'");
			$grid->column('Comisi&oacute;n','<nformat><#comision#>|2|,|.</nformat>',"align='right'");
			//$grid->column('Comisi&oacute;n Ajutada','<nformat><#comical#>|2|,|.</nformat>'  ,"align='right'");
			$grid->column('Cliente'  ,'<#cod_cli#>');
			$grid->column('Nombre'   ,'<#nombre#>');
			$grid->column('Pagado'   ,"<descheck><#numero#>|<#tipo#>|<#sepago#></descheck>","align=center");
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
				$tablagrid = form_open($this->url.'procesar2',array('id' => 'asepago'));
				$tablagrid.= form_hidden('ffechad', $filter->fechad->newValue);
				$tablagrid.= form_hidden('ffechah', $filter->fechah->newValue);
				$tablagrid.= form_hidden('vvd'    , $filter->vd->newValue);
				$tablagrid.= $grid->output.form_submit('mysubmit', 'Guardar','class="button"');
				$tablagrid.= form_close();
				$tablagrid.= $script;
			}
		}

		$data['content'] = $filter->output.$tablagrid;
		$data['title'] = '<h1>Marcar Notas cuya comisi&oacute;n ya fue pagada al vendedor</h1>';
		$data['head']  = script('jquery-1.2.6.pack.js');
		$data['head'] .= script('plugins/jquery.checkboxes.pack.js').$this->rapyd->get_head();
		$data['head'] .= '<style type="text/css">#sfpapagatabla tr:hover { background-color: #ffff99; }</style>';
		$this->load->view('view_ventanas', $data);
	}
	
	####################
	# NOTAS DE ENTREGA #
	####################
	function procesar2(){
		$this->rapyd->uri->keep_persistence();
		$persistence = $this->rapyd->session->get_persistence($this->url.'filteredgrid2', $this->rapyd->uri->gfid);
		$back = (isset($persistence['back_uri']))? $persistence['back_uri'] : $this->url.'filteredgrid2';

		$ffechad = (isset($_POST['ffechad']))? $_POST['ffechad'] : '' ;
		$ffechah = (isset($_POST['ffechah']))? $_POST['ffechah'] : '' ;
		$vvd     = (isset($_POST['vvd']    ))? $_POST['vvd']     : '' ;

		if(!empty($ffechad) && !empty($ffechah) && !empty($vvd)){
			$dbffechad = $this->db->escape($ffechad);
			$dbffechah = $this->db->escape($ffechah);
			$dbvvd     = $this->db->escape($vvd);
			$mSQL = "UPDATE snte SET sepago='N' WHERE fecha BETWEEN ${dbffechad} AND ${dbffechah} AND vende=${dbvvd}";
			$this->db->query($mSQL);
		}

		if(isset($_POST['sepago']) && is_array($_POST['sepago'])){
			foreach($_POST['sepago'] as $key){
				$a=explode('AA',$key);
				$dbumero=$this->db->escape($a[1]);
				$dbtipo =$this->db->escape($a[0]);
				$mSQL="UPDATE snte SET sepago='S' WHERE numero=${dbumero} AND tipo=${dbtipo}";
				logusu('sfacpaga',"Marcado el efecto $a[0]-$a[1] como comision pagada");
				$this->db->query($mSQL);
			}
		}

		redirect($back);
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
		
		if($this->datasis->traevalor('REPARTOSNTE','(S)Permite agregar N.E. al reparto')=='S'){
			$salida = "<table width='95%'>
			<tr>
				<td colspan='2'><h1>Pasos para el pago de comisiones</h1></td>
			</tr>
			<tr><td valign='top'>";
			$salida.= "<h2>1-.".anchor($this->url.'filteredgrid','Marcar Facturas')."</h2>";
			$salida.= "<p>En esta secci&oacute;n puede marca las facturas cuyas comisiones ya fueron pagadas en procesos anteriores.</p>";
	
			$salida.= "</td><td valign='top'>";
	
			$salida.= "<h2>2-.".anchor($this->url.'filteredgrid2','Marcar Notas')."</h2>";
			$salida.= "<p>En esta secci&oacute;n puede marca las notas cuyas comisiones ya fueron pagadas en procesos anteriores.</p>";
	
			$salida.= "</td></tr><tr><td valign='top'>";
			
			$salida.= "<h2>3-.".anchor($this->url.'call','Calcular Comisiones')."</h2>";
			$salida.= "<p>Ejecuta un procedimiento que calcula las comisiones por cada factura seg&uacute;n los parametros prestablecidos y busca la fecha del &uacute;ltimo pago para calcular los d&iacute;as efectivamente transcurridos entre la emisi&oacute;n del documento y su respectivo pago.</p>";
	
			$salida.= "</td><td valign='top'>";
	
			$salida.= "<h2>4-.".anchor_popup('ventas/calcomi','Penalizaci&oacute;n',$atts)."</h2>";
			$salida.= "<p>Opcional, permite definir y aplicar una sanciones de acuerdo a la efectividad de la cobranza medida por los d&iacute;as transcurridos para el pago de las mismas.</p>";
			$salida.= "</td></tr><tr></tr><td valign='top'>";
			
			$salida.= "<h2>5-.".anchor_popup('reportes/ver/SFACCON/SFAC','Listado de Comisiones Notas',$atts)."</h2>";
			$salida.= "<p>Emite un listado para la verificaci&oacute;n y liquidaci&oacute;n.</p>";
			$salida.= "</td><td valign='top'>";
			
			$salida.= "<h2>6-.".anchor_popup('reportes/ver/SFACCOM/SFAC','Listado de Comisiones Facturas',$atts)."</h2>";
			$salida.= "<p>Emite un listado para la verificaci&oacute;n y liquidaci&oacute;n.</p>";
			$salida.= "</td></tr></table>\n";
		}else{
			$salida = "<table width='95%'>
			<tr>
				<td colspan='2'><h1>Pasos para el pago de comisiones</h1></td>
			</tr>
			<tr><td valign='top'>";
			$salida.= "<h2>1-.".anchor($this->url.'filteredgrid','Marcar Facturas')."</h2>";
			$salida.= "<p>En esta secci&oacute;n puede marca las facturas cuyas comisiones ya fueron pagadas en procesos anteriores.</p>";
	
			$salida.= "</td><td valign='top'>";
			
			$salida.= "<h2>2-.".anchor($this->url.'call','Calcular Comisiones')."</h2>";
			$salida.= "<p>Ejecuta un procedimiento que calcula las comisiones por cada factura seg&uacute;n los parametros prestablecidos y busca la fecha del &uacute;ltimo pago para calcular los d&iacute;as efectivamente transcurridos entre la emisi&oacute;n del documento y su respectivo pago.</p>";
	
			$salida.= "</td></tr><tr><td valign='top'>";
	
			$salida.= "<h2>3-.".anchor_popup('ventas/calcomi','Penalizaci&oacute;n',$atts)."</h2>";
			$salida.= "<p>Opcional, permite definir y aplicar una sanciones de acuerdo a la efectividad de la cobranza medida por los d&iacute;as transcurridos para el pago de las mismas.</p>";
			$salida.= "</td><td valign='top'>";
	
			$salida.= "<h2>4-.".anchor_popup('reportes/ver/SFACCOM/SFAC','Listado de Comisiones',$atts)."</h2>";
			$salida.= "<p>Emite un listado para la verificaci&oacute;n y liquidaci&oacute;n.</p>";
			$salida.= "</td></tr></table>\n";
		}

		$data['content'] = $salida;
		$data['title']   = '<h1>'.img('/assets/default/images/groups.png',array('border'=>'0')).'Comisiones por Ventas y Cobros</h1>';
		$data['head']    = script('jquery-1.2.6.pack.js');
		$data['head']   .= script('plugins/jquery.checkboxes.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function call(){
		$bool = $this->db->query('CALL sp_comical()');
		if($bool){
			$salida = 'Se calcularon la comisiones correctamente';
			logusu('sfacpaga','Calculo las comisiones');
			
			//Calculos para campos de snte
			if($this->datasis->traevalor('REPARTOSNTE','(S)Permite agregar N.E. al reparto')=='S'){
				$this->call_snte();
			}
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
	
	###############################################
	# CALCULO DE COMISIONES PARA NOTAS DE ENTREGA #
	###############################################
	function call_snte(){
		//Fecha de inicio del recalculo
		$date_now = date('d-m-Y');
		$mfecha   = strtotime('-240 day', strtotime($date_now));
		$mfecha   = date('Y-m-d', $mfecha);
		
		//Marca como entrado las snte huerfanas
		$mSQL = "
				SELECT b.id, b.entregado
				FROM snte As a
				JOIN reparto AS b
				ON a.reparto=b.id
				WHERE a.entregado IS NULL
				AND a.fecha > '$mfecha'";
		
		$query = $this->db->query($mSQL);
		
		//Recorre snte huerfanas
		foreach ($query->result() as $row){
			$dbidreparto  = $row->id;
			$dbentregado  = $row->entregado;
			
			//Actualica el campo entregado
			$this->db->query("UPDATE snte SET entregado='$dbentregado' WHERE reparto='$dbidreparto'");
		}
		
		//Prepara la data
		$this->db->query("UPDATE snte SET pagada='0000-00-00' WHERE pagada IS NULL");
		
		//Calcula el monto de comisiones
		$this->db->query("UPDATE snte SET basecomi=gtotal  WHERE fecha>='$mfecha' AND sepago='N'");
		
		//Calcula las comisiones para Notas de Entrega
		$mSQL = "
				UPDATE snte aa JOIN
				(
					SELECT d.tipo,a.numero, SUM(a.importe*(COALESCE(c.comision,0)+ COALESCE(c.comicob,0)+ COALESCE(e.comicob,0)+ 
					COALESCE(b.comision,0))/100) AS comision
					FROM itsnte AS a
					JOIN sinv AS b ON a.codigo=b.codigo
					JOIN grup AS c ON b.grupo=c.grupo
					JOIN snte AS d ON a.numero=d.numero
					JOIN vend AS e ON d.vende=e.vendedor
					WHERE d.fecha>='$mfecha' AND d.sepago='N' AND d.tipo = 'E'
					GROUP BY a.numero,b.tipo
				) bb
				ON aa.numero=bb.numero
				SET aa.comision=ROUND(bb.comision,2)";
		
		$this->db->query($mSQL);
		
		//Marca las fechas de pago
		
		//Ubica las notas de entrega canceladas
		$mSQL = $this->db->query("SELECT numero FROM smov WHERE monto=abonos AND tipo_ref='NE' AND tipo_doc='ND'");
		
		//Las recorre
		foreach ($mSQL->result() as $row){
			//Asigna numero de ND a variable
			$dbnumero = $row->numero;
			
			//Ubica el numero en itccli y obtiene fecha del AB
			$fabono = $this->datasis->dameval("SELECT estampa FROM itccli WHERE numero='$dbnumero'");
			
			//Obtiene numero de transac en smov
			$ntransac = $this->datasis->dameval("SELECT transac FROM smov WHERE numero='$dbnumero'");
			
			//Asigna fecha de abono a campo pagada de snte
			$this->db->set('pagada', $fabono);
			$this->db->where('transac', $ntransac);
			$this->db->update('snte');
		}
		
		//Calculo de dias basado en el reparto
		$mSQL = "
				SELECT a.numero, DATEDIFF(a.pagada,a.entregado) AS dias, b.id, a.reparto
				FROM snte AS a
				LEFT JOIN reparto AS b ON a.reparto=b.id
				WHERE a.sepago='N' AND a.pagada>=a.fecha AND a.fecha>=$mfecha 
				AND a.entregado>=a.fecha
				";
				
		$query = $this->db->query($mSQL);
		
		//Recorre query y marca los dias
		foreach ($query->result() as $row){
			$dbnumero = $row->numero;
			$dbdias   = $row->dias;

			//Actualica el campo entregado
			$this->db->query("UPDATE snte SET dias='$dbdias' WHERE numero='$dbnumero'");
		}
	}
	
	function instalar(){
	    $campos = $this->db->list_fields('snte');
	    if(!in_array('reparto'    , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN reparto INT(11) NULL DEFAULT 0");
	    if(!in_array('pedido'     , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN pedido VARCHAR(8) NULL DEFAULT NULL AFTER factura");
	    if(!in_array('dolar'      , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN dolar DECIMAL(18,4) NULL DEFAULT '0'");
    	if(!in_array('dolarcambio', $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN dolarcambio DECIMAL(18,4) NULL DEFAULT '0'");
	    if(!in_array('comision'   , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN comision DECIMAL(17,2) NULL DEFAULT NULL");
	    if(!in_array('basecomi'   , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN basecomi DECIMAL(17,2) NULL DEFAULT '0'");
	    if(!in_array('referen'    , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN referen CHAR(1) NULL DEFAULT NULL");
	    if(!in_array('sepago'     , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN sepago CHAR(1) NOT NULL DEFAULT 'N'");
	    if(!in_array('pagada'     , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN pagada DATE NULL DEFAULT NULL");
	    if(!in_array('dias'       , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN dias DECIMAL(8,2) NULL DEFAULT '0'");
	    if(!in_array('penaporc'   , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN penaporc DECIMAL(8,2) NULL DEFAULT '0' COMMENT 'Porcentaje penalizado'");
	    if(!in_array('penabs'     , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN penabs DECIMAL(18,2) NULL DEFAULT '0' COMMENT 'Bs penalizado'");
	    if(!in_array('origen'     , $campos)) $this->db->query("ALTER TABLE snte ADD COLUMN origen VARCHAR(8) NULL DEFAULT NULL COMMENT 'Numero de nota devuelta'");
	}
}
