<?php
class Restaurante extends Controller {
	var $errores;
	var $cajFecha;
	var $cajAbierto;
	var $vista1 = 'view_ventanasjqm';
	var $vista2 = 'view_restaurante_jqm';
	var $ruta   = 'hospitalidad/restaurante/';

	function Restaurante(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->errores=false;
		if($this->uri->segment(3)!='autentificar'){
			$this->_chequeo();
		}
		$fecha = $this->datasis->dameval('SELECT curdate() AS fecha ');
		$this->cajFecha=$fecha;
		$this->cajAbierto=TRUE;
		$this->url = $this->ruta;
	}

	function index(){
		$this->instalar();
		$this->rapyd->load('datatable');
		$mesonero = $this->session->userdata['mesonero'];
		$supermes = $this->datasis->dameval('SELECT b.nombre FROM vend a JOIN grvd b ON a.grupo=b.id  WHERE vendedor='.$this->db->escape($mesonero));

		$table = new DataTable(null);
		$table->cell_attributes = 'style="vertical-align:middle; text-align: center;"';

		$table->db->select(array('numero','fecha','orden mesa','hora','vd mesonero','format(totalg,2) totalg', 'nombre'));
		$table->db->from("sfac");
		$table->db->where('referen','P');
		if ( $supermes != 'SUPERVISOR' )
			$table->db->where('vd',$mesonero);
		$table->db->orderby("orden");

		$table->per_row = 4;

		if ( $supermes == 'SUPERVISOR' )
			$table->per_page = $this->datasis->dameval("SELECT COUNT(*) FROM sfac WHERE referen='P'");
		else
			$table->per_page = $this->datasis->dameval("SELECT COUNT(*) FROM sfac WHERE referen='P' AND vd='$mesonero'");

		$table->cell_template = '<div style="background-color: #FFFFFF;"><a href="'.site_url($this->ruta.'gestionar/<#numero#>').'" >'. image('mesa.png','<#nombre#>',array('border'=>0,'align'=>'center')).'</a>'.'<br><b>Mesa <#mesa#></b><br><dbdate_to_human><#fecha#></dbdate_to_human> <#hora#><br><b class="mininegro">Monto: <#totalg#></b></div>';
		$table->build();

		$link  = site_url($this->ruta.'mesa');
		$prop2 = array('type'=>'button','value'=>'Agregar Mesa','name'=>'add'  ,'onclick' => "javascript:window.location = '$link';" ,'style'=>'font-size:18');
		$link  = site_url($this->ruta.'cese');
		$prop1 = array('type'=>'button','value'=>'Cerrar','name'=>'cese'  ,'onclick' => "javascript:window.location = '$link';" ,'style'=>'font-size:18');

		$data['content']  = $table->output;
		$data['content'] .= '<br><center><p>';
		$data['content'] .= form_input($prop2).'</p><p>';
		$data['content'] .= form_input($prop1);
		$data['content'] .= '</p></center>';

		$data['title']   = "Mesonero ${mesonero}";
		$data['head']    = script('keyboard.js');
		$data['head']   .= script('prototype.js');
		$data['head']   .= script('effects.js');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('restaurant.css');
		$data['head']   .= $this->rapyd->get_head();

		//$this->load->view('view_ventanasjqm', $data);
		$this->load->view($this->vista1, $data);
	}

	function cuenta($numero){
		$dbnumero = $this->db->escape($numero);
		$out ='<table id="taCuenta" class="ui-table-nav" cellspacing=0>';
		$out.='<thead><tr><th class="ui-table-nav1">Descripci&oacute;n</th><th>Precio</th><th>Cantidad</th><th>Importe</th><th>Hora</th><th>Devolver</th></tr></thead>';
		$out.='<tbody>';

		$servicio = number_format( 0, 2, ',', '.');
		$importe  = number_format( 0, 2, ',', '.');
		$stotal   = number_format( 0, 2, ',', '.');
		$impuesto = number_format( 0, 2, ',', '.');

		$query = $this->db->query("SELECT servicio, iva, totalg, totals FROM sfac WHERE tipo_doc='F' AND numero='${numero}'");
		if ($query->num_rows() > 0){
			$row = $query->row();
			$servicio = number_format($row->servicio  ,2,',', '.');
			$importe  = number_format($row->totalg+$row->servicio,2,',', '.');
			$stotal   = number_format($row->totals    ,2,',', '.');
			$impuesto = number_format($row->iva  ,2,',', '.');
		}
		$mSQL = "SELECT SUM(tota) AS stotal, SUM(round(tota*(100+iva)/100,2)-tota) AS iva ,SUM((round(tota*(100+iva)/100,2))*servicio/100) AS servicio FROM sitems WHERE tipoa='F' numa = ${dbnumero}";
		$itimporte = $itimpuesto = 0;
		$query = $this->db->query("SELECT codigoa codigo, desca descri1, preca precio, cana cantidad, tota importe, MID(hora,1,5) AS hora, servicio, tota*iva/100 AS cimpuesto FROM sitems WHERE numa=${dbnumero} ORDER BY hora DESC");
		if ($query->num_rows() > 0){ 
			$i=0;
			foreach ($query->result() as $row){$i++;
				$back = site_url($this->url."devolu/1/".$row->codigo."/$numero");
				$prop = array('type'=>'button','value'=>'devolver','name'=>"deb$i" ,'style'=>'font-size:16','onclick'=>"javascript:window.location='$back'");
				if($row->cantidad<0)
					$devolu= '&nbsp;';
				else
				    $devolu="<a href='$back' >".image('process-stop32.png','devolver',array('border'=>0,'vspace'=>7)).'</a>';
					//$devolu= anchor($this->ruta."devolu/1/$row->codigo/$numero",'Devolver');
				$itimporte = number_format($row->importe,2,',', '.');
				$clase= ($i%2==0) ? "class='par'":"class='inpar'";
				$out.="<tr $clase ><td>$row->descri1</td><td align='right'>$row->precio</td><td align='right'>$row->cantidad</td><td align='right'>$itimporte</td><td align='center'>$row->hora</td><td align='center'><p>$devolu</p></td></tr>\n";
			}
		}else{
			$out.="<tr class='par'><td colspan=5 align='center'><b>No se han agregado art&iacute;culos</b></td></tr>\n";
		}

		$out.="
		<tfoot>
		<tr>
			<td colspan=3 align='right'>Sub-total:<br>Impuesto:<br>Servicio:</td>
			<td align='right'>${stotal}<br>${impuesto}<br>${servicio}</td>
			<td>&nbsp</td>
			<td>&nbsp</td>
		</tr>
		<tr>
			<td colspan=3 align='right'><h2>Importe:</h2></td>
			<td align='right'><h2>${importe}</h2></td>
			<td>&nbsp</td>
			<td>&nbsp;</td>
		</tr>
		</tfoot>
		</table>";

		return "<div id='pCuenta' style='overflow:auto;height:400px;'><div class='alert'>".$this->errores."</div>${out}</div>";
	}

	//******************************************************************
	// Genera el Menu
	//
	function menu($numero){
		$this->load->helper('form');
		$tit='';
		$out=$grupo='';

		$mSQL = '
			SELECT a.codigo, a.grupo, b.nom_grup descgru, a.descrip descri1 
			FROM sinv a 
			JOIN grup b ON a.grupo = b.grupo 
			JOIN line c ON b.linea = c.linea AND c.descrip = "MENU"
			WHERE a.activo = "S" AND b.status <> "B"
			ORDER BY grupo
		';

		$query = $this->db->query($mSQL); //"SELECT codigo,grupo, descgru,descri1 FROM menu  WHERE activardia LIKE concat('%',WEEKDAY(CURDATE()),'%') AND activard<=DATE_FORMAT(now(),'%H:%i') AND activarh>=DATE_FORMAT(now(),'%H:%i') ORDER BY grupo");
		foreach ($query->result() as $row){
			if ($grupo!=$row->grupo){
				$tit.="<li><a href='#m$row->grupo'><span>$row->descgru</span></a></li>";
				$out.="</div><div id='m$row->grupo'>";
				$grupo=$row->grupo;
			}
			$value=ucfirst(strtolower($row->descri1));
			$data = array('name' => $row->codigo,
			  'id'      => $row->codigo,
			  'content' => $value,
			  'value'   => $value,
			  'type'    => 'button',
			  'style'   =>'height: 60px;width: 80px;font-size: 12px;float: left',
			  'onClick' => "enviar('$row->codigo')",);
			$out.=form_button($data);
		}
		$cuenta=$this->cuenta($numero);

		$out='<div id="menu"><ul>'.$tit.'</ul><table cellspacing=0><tr><td valign="top">'.$cuenta.'</td><td valign="top">'.substr($out,6).'</td><tr></table></div>';
		return $out;
	}

	function cese(){
		header('Content-Type: application/json');
		$this->secu->cese();
		//echo json_encode(true);
		redirect('hospitalidad/restaurante');
	}

	function chlogin(){
		header('Content-Type: application/json');
		echo json_encode($this->secu->es_logeado());
	}

	function _getcategorias(){

		$mSQL = '
			SELECT a.grupo, b.nom_grup descgru 
			FROM sinv a 
			JOIN grup b ON a.grupo = b.grupo 
			JOIN line c ON b.linea = c.linea AND c.descrip = "MENU"
			WHERE a.activo = "S" AND b.status <> "B"
			GROUP BY a.grupo
			ORDER BY a.grupo
		';


		$query = $this->db->query($mSQL);
		$arr_ret=array();
		foreach ($query->result_array() as $row){
			$row['descgru']= utf8_encode(ucfirst(strtolower(trim($row['descgru']))));
			$arr_ret[]=$row;
		}
		return $arr_ret;
	}

	function getcategorias(){
		$arr_ret = $this->_getcategorias();
		echo json_encode($arr_ret);
	}

	function getmenu($grupo=null){
		if(!empty($grupo)){
			$ww='AND aa.grupo='.$this->db->escape($grupo);
		}else{
			$ww='';
		}

		$mesa = $this->input->post('mesa');
		if($mesa !== false){
			$dbmesa = $this->db->escape($mesa);
			$mSQL = "
			SELECT aa.id,
				aa.codigo, aa.grupo, cc.nom_grup descgru, aa.descrip AS descrip,
				aa.base1 base, aa.precio1 precio, aa.iva impuesto, 10 servicio, COALESCE(bb.cana,0) AS cantidad
			FROM sinv AS aa
			JOIN grup AS cc ON aa.grupo = cc.grupo
			LEFT JOIN 
			(
				SELECT a.codigoa codigo, SUM(a.cana) AS cana
				FROM sitems AS a
				WHERE a.numa = ${dbmesa}
				GROUP BY a.codigoa
			) AS bb ON aa.codigo=bb.codigo
			WHERE aa.activo = 'S' AND cc.status <> 'B'
			${ww}
			ORDER BY aa.grupo, aa.descrip";

		}else{
			$mSQL = "SELECT aa.id,
				aa.codigo, aa.grupo, aa.descgru, aa.descri1 AS descrip,
				aa.base, aa.precio, aa.impuesto, aa.servicio, 0 AS cantidad
			FROM menu AS aa
			WHERE
				aa.activardia LIKE CONCAT('%',WEEKDAY(CURDATE()),'%') AND
				aa.activard<=DATE_FORMAT(NOW(),'%H:%i') AND
				aa.activarh>=DATE_FORMAT(NOW(),'%H:%i')
				${ww}
			ORDER BY grupo,descri1";

			$mSQL = '
				SELECT a.id, a.codigo, a.grupo, b.nom_grup descgru, a.descrip descri1,
				a.base1 base, a.precio1 precio, a.iva, 10 servicio, 0 cantidad 
				FROM sinv a 
				JOIN grup b ON a.grupo = b.grupo 
				JOIN line c ON b.linea = c.linea AND c.descrip = "MENU"
				WHERE a.activo = "S" AND b.status <> "B"
				ORDER BY grupo
			';

		}

		$query  = $this->db->query($mSQL);
		$arr_ret=array();
		foreach ($query->result_array() as $row){
			$row['grupo']  = trim($row['grupo']);
			$row['descgru']= utf8_encode($row['descgru']);
			$row['descrip']= utf8_encode($row['descrip']);
			$arr_ret[]=$row;
		}
		echo json_encode($arr_ret);
	}

	function getcuenta($numero){
		$dbnumero  = $this->db->escape($numero);
		$arr_ret = array();
		$mSQL = "SELECT
				codigoa codigo, desca AS descrip, preca as base, iva,
				ROUND(preca*(100+iva)/100,2) AS precio,
				sum(cana) AS cana, sum(tota) importe,MID(hora,1,5) AS hora,
				servicio, SUM(ROUND(tota*iva/100,2)) AS cimpuesto
			FROM sitems
			WHERE numa=${dbnumero}
			GROUP BY codigoa
			ORDER BY codigoa DESC";
		$query = $this->db->query($mSQL);
		foreach ($query->result_array() as $row){
			$row['descrip']   = utf8_encode($row['descrip']);
			$arr_ret[] = $row;
		}

		echo json_encode($arr_ret);
	}


	//******************************************************************
	//
	function envform($numero){
		$prop =array('name'=> 'codigo','id'=>'codigo','type'=>'hidden');
		$prop2=array('type'=>'button','value'=>' + ','name'=>'mas'  ,'onclick' => 'suma();' ,'style'=>'font-size:28');
		$prop3=array('type'=>'button','value'=>' - ','name'=>'menos','onclick' => 'resta();','style'=>'font-size:28');
		$prop4=array('type'=>'button','value'=>'Guardar','name'=>'guardar','onclick' => 'guardar_pedido();', 'style'=>'font-size:28');

		$form= '<div id="envform" style="display: none; font-family:Verdana, Arial, Helvetica, sans-serif;font-size:28;">';
		$form .= form_open($this->url."registrar/${numero}/");
		$form .= '<div id="pNombre" ></div>';
		$form .= 'Cantidad '.form_input(array('name'=>'cantidad','id'=>'cantidad','value'=>'1','size'=>'4'));
		$form .= form_input($prop);
		$form .= form_input($prop2);
		$form .= form_input($prop3);
		$form .= form_input($prop4);
		$form .= form_close();
		$form .= '</div>';
		return $form;
	}

	function gestionar($mesa){
		$view            = $data=array();
		$view['header']  = '';
		$view['mesa']    = $mesa;
		$view['grupos']  = $this->_getcategorias();
		//$data['content'] = $this->load->view('view_restaurante_jqm', $view,true);
		$data['content'] = $this->load->view($this->vista2, $view,true);

		$data['footer']  = '';
		$data['script']  = '';
		$data['panel']   = '';
		$data['title']   = heading('Pre-factura');
		//$this->load->view('view_ventanasjqm', $data);
		$this->load->view($this->vista1, $data);

	}

	//******************************************************************
	// Modificar
	//
	function modificar($numero){
		$dbnumero=$this->db->escape($numero);
		$this->rapyd->load('fields');

		$menu = $this->menu($numero);
		$regresar=site_url($this->url);
		$form  = '<center>'.$this->envform($numero).'</center>';
		$link  = site_url($this->url."procesar/$numero");
		$link2 = site_url($this->url."cimprin/$numero");
		$link3 = site_url($this->url."impcuenta/$numero");

		$data['script'] =<<<scriptab
		<script type='text/javascript'>
		var aparece=false;
		function enviar(valcod){
			var codigo = document.getElementById('codigo');
			var boton  = document.getElementById(valcod);
			var cana   = document.getElementById('cantidad');
			$("#pNombre").text(boton.value);

			cana.value=1;
			codigo.value=valcod;
			if(!aparece){
				$("#envform").show("slow");
				aparece=true;
			}
		}
		function guardar_pedido(){
			var url = '$link';
			$.ajax({
				type: "POST",
				url: url,
				data: $("input").serialize(),
				success: function(msg){
					//alert(msg);
					$("#envform").hide("slow");
					aparece=false;
					$("#pCuenta").replaceWith(msg);
					$('#taCuenta').Scrollable(400, 400);
				}
			});
		}
		function m_print(){
			var url = '$link2';
			$.ajax({
				url: url,
				success: function(msg){
					//alert(msg);
					window.location='$regresar';
				}
			});
		}
		function cuenta(){
			var url = '$link3';
			$.ajax({
				url: url,
				success: function(msg){
					//alert(msg);
				}
			});
		}
		function suma(){
			var cant = document.getElementById('cantidad');
			if (parseInt(cant.value)+1==0)
				cant.value=parseInt(cant.value)+2;
			else
			  cant.value=parseInt(cant.value)+1;
		}
		function resta(){
			var cant = document.getElementById('cantidad');
			if (parseInt(cant.value)-1==0)
				cant.value=parseInt(cant.value)-2;
			else
			  cant.value=parseInt(cant.value)-1;
		}

		$(function() { $('#menu > ul').tabs();  });
		$(document).ready(function() { $('#taCuenta').Scrollable(400, 400); });

		</script>
scriptab;
		$prop2=array('type'=>'button','value'=>'Regresar','name'=>'mas'  ,'onclick' => 'javascript:m_print();' ,'style'=>'font-size:18');
		$prop3=array('type'=>'button','value'=>'Imprimir Cuenta','name'=>'cuenta' ,'onclick' => 'javascript:cuenta();' ,'style'=>'font-size:18');

		$data['menu']     = $menu;
		$data['extras']   = '';
		$data['content']  = $form.'<br>'.form_input($prop2).form_input($prop3);
		$data['title']    = 'Mesa <b>'.$this->datasis->dameval("SELECT orden FROM sfac WHERE numero=${dbnumero}").'</b>';

		$data['head']   = script('webtoolkit.scrollabletable.js');
		$data['head']  .= script('jquery.pack.js');
		$data['head']  .= script('ui.core.js');
		$data['head']  .= script('ui.tabs.js');
		$data['head']  .= script('webtoolkit.jscrollable.js');
		$data['head']  .= style('ui.css');
		//$data['head']  .= style('ui.tabs.css');
		$data['head']  .= $this->rapyd->get_head();
		$this->load->view('view_restaurante_modi', $data);
	}

	//******************************************************************
	//
	function guardar($numero = ''){

		if ($numero== '') $numero = $this->input->post('numero');

		$cant   = $this->input->post('cantidad');
		$codigo = $this->input->post('codigo');
		$instru = $this->input->post('instruc');

		$id     = $this->input->post('id');
		$dbid   = intval($id);
		if ( empty($codigo) && $dbid > 0 ){
			$codigo  = $this->datasis->dameval('SELECT codigo FROM sinv WHERE id='.$dbid);
		} else {
			$id   = $this->datasis->dameval('SELECT id FROM sinv WHERE codigo='.$dbcodigo);
			$dbid = intval($id);
		}

		$ret    = array('status'=>'A', 'msj'=>'');
		if(empty($numero) || $codigo===false || $cant==false){
			$this->errores= 'Parametros insuficientes o cantidad '.$cant.' numero='.$numero;
			$ret['status']= 'B';
			$ret['msj']   = $this->errores;
			echo json_encode($ret);
			return false;
		}

		$cant     = floatval($cant);
		$dbcodigo = $this->db->escape($codigo);
		$dbnumero = $this->db->escape($numero);
		
		if($cant<0){
			if($this->datasis->puede(8140)){
				$hay = $this->datasis->dameval("SELECT SUM(cana) AS cana FROM sitems WHERE numa=${dbnumero} AND codigoa=${dbcodigo} GROUP BY numa, codigoa");
				if($hay<abs($cant)){
					$this->errores = 'Producto no se ha pedido o devolucion mayor que lo pedido';
					$ret['status'] = 'B';
					$ret['msj']    = $this->errores;
					echo json_encode($ret);
					return false;
				}
			}else{
				$now = mktime();
				$mSQL="SELECT SUM((cana>0)*cana)-SUM((cana<0)*ABS(cana)) AS cana
				FROM sitems
				WHERE  numa=${dbnumero} AND codigoa=${dbcodigo}
					AND (${now}-UNIX_TIMESTAMP(estampa))<=35";

				$this->errores = 'No tiene permisos para devolver';
				$ret['status'] = 'B';
				$ret['msj']    = $this->errores;
				echo json_encode($ret);
				return false;
			}
		}

		$rt = $this->_guardar( $numero, $codigo, $cant, $instru);

		if($rt){
			$ret['status']='A';
			$ret['msj']   ='Registro guardado';
			$ret['cana']  = $this->datasis->dameval("SELECT SUM(cana) AS cana FROM sitems WHERE codigoa=${dbcodigo} AND numa=${dbnumero}");
		}else{
			$ret['status']='B';
			$ret['msj']   =$this->errores;
		}

		echo json_encode($ret);
	}

	function _guardar($numero,$codigo,$cant, $instru){
		$dbnumero = $this->db->escape($numero);
		$dbcodigo = $this->db->escape($codigo);

		$data=$asfac=array();
		$data['tipoa']   = 'F';
		$data['numa']    = $numero;
		$data['codigoa'] = $codigo;
		$data['cana']    = $cant;
		$data['detalle'] = $instru;
		$data['hora']    = date('H:i:s');

		$query = $this->db->query("SELECT cajero, cuentas, orden mesonero, orden mesa, fecha, iva impuesto, servicio, totals, totalg, id, CURDATE() estampa FROM sfac WHERE numero=${dbnumero}");
		if($query->num_rows() > 0){
			$row = $query->row();
			$data['cajero']  = $row->cajero;
			$data['cuenta']  = $row->cuentas;
			$data['recurso'] = $row->mesonero;
			$data['fecha']   = $row->fecha;
			$data['id_sfac'] = $row->id;
			$data['estampa'] = $row->estampa;
			
			$asfac['servicio'] = $row->servicio;
		}
		$query = $this->db->query("SELECT descrip descri1, iva impuesto, 10 servicio, grupo, depto departa, base1 base, precio1 precio, ubica, base1 base FROM sinv WHERE codigo=${dbcodigo}");
		if($query->num_rows() > 0){
			$row = $query->row();
			$data['desca']      = $row->descri1;
			$data['iva']        = $row->impuesto;
			$data['preca']      = $row->base;
			$data['tota']       = $row->base*$cant;
			$data['servicio']   = $row->servicio;
			$asfac['servicio'] += $row->base*$cant*($row->servicio/100);
		}
		$mSQL = $this->db->insert_string('sitems',$data);
		$this->db->query($mSQL);
		$this->totalizasfac($numero);
		return true;
	}

	function totalizasfac($numero){
		// Totaliza la factura
		$dbnumero = $this->db->escape($numero);
		$asfac = array();
		$query = $this->db->query("SELECT sum(tota) base, round(sum(tota+tota*iva/100),2) total,  round(sum(tota+tota*iva/100),2)-sum(tota) impuesto, SUM(tota*(iva=0)) exento FROM sitems WHERE numa=${dbnumero}");
		if($query->num_rows() > 0){
			$row = $query->row();
			$asfac['iva']      = $row->impuesto;
			$asfac['totals']   = $row->base;
			$asfac['totalg']   = $row->total;
			$asfac['montasa']  = $row->base;
			$asfac['tasa']     = $row->impuesto;
			$asfac['exento']   = $row->exento;
		
			$mSQL=$this->db->update_string('sfac',$asfac,"numero=${dbnumero}");
			$this->db->query($mSQL);
		}
	}

	function devolu($cant,$codigo,$numero){
		$this->load->library('table');
		$this->rapyd->load('dataform');
		$back=site_url($this->ruta."modificar/$numero");
		$prop=array('type'=>'button','value'=>RAPYD_BUTTON_BACK,'name'=>'regresar' ,'style'=>'font-size:28','onclick'=>"javascript:window.location='$back'");
		$nombre=$this->datasis->dameval("SELECT descri1 FROM menu WHERE codigo='$codigo'");

		$rform = new DataForm($this->ruta."devolu/$cant/$codigo/$numero/process");

		$rform->usuario = new inputField('Usuario', 'usuario');
		$rform->usuario->rule   = 'callback_chusr';
		$rform->usuario->style  = 'font-size:28';
		$rform->usuario->status = 'modify';
		$rform->usuario->size   = 9;

		$rform->clave = new inputField('Clave', 'clave');
		$rform->clave->encrypt = false;
		$rform->clave->type='password';
		$rform->clave->style='font-size:28';
		$rform->clave->rule = "required";
		$rform->clave->status = "modify";
		$rform->clave->size =6;

		$rform->cant = new inputField('cant', 'cant');
		$rform->cant->insertValue = $cant;
		$rform->cant->type = "hidden";

		$rform->codigo = new inputField("codigo", "codigo");
		$rform->codigo->insertValue = $codigo;
		$rform->codigo->type = "hidden";

		$rform->numero = new inputField("numero", "numero");
		$rform->numero->insertValue = $numero;
		$rform->numero->type = "hidden";

		$rform->build_form();

		if ($rform->on_success()){
			$this->_guardar($numero,$codigo,-1*abs($cant));
			redirect($this->ruta."modificar/$numero");
		}

		$back=site_url('hospitalidad/restaurante');
		$prop4=array('type'=>'submit','value'=>'Aceptar','name'=>'aceptar', 'style'=>'font-size:28');

		$this->table->add_row('<b>Usuario</b>', $rform->usuario->output);
		$this->table->add_row('<b>Clave</b>', $rform->clave->output);
		$this->table->add_row(form_input($prop), form_input($prop4));

		$form= '<center><div class="alert">'.$rform->error_string.'</div><div id="envform" style=" font-family:Verdana, Arial, Helvetica, sans-serif;font-size:28;">';
		$form .= $rform->form_open;
		$form .= 'Devolver '.$cant.' '.$nombre;
		$form .= $this->table->generate();
		$form .= $rform->cant->output.$rform->codigo->output.$rform->numero->output.$rform->form_close;
		$form .= '</div></center>';

		$data['content'] = $form;
		$data['title']   = '';
		$data['head']    = script('jquery.pack.js').script('jquery.keypad.min.js');
		$data['head']   .= style('ventanas.css').style('restaurant.css').style('jquery.rkeypad.css').$this->rapyd->get_head();

		$data['script'] ='<script type="text/javascript">
		$(document).ready(function(){
			$("#usuario").keypad({keypadOnly: false, layout: $.keypad.qwertyLayout});
			$("#clave").keypad({keypadOnly: false, layout: $.keypad.qwertyLayout});
		});
		</script>';

		$this->load->view('view_ventanas_sola', $data);
	}

	function chusr(){
		$usr = $_POST['usuario'];
		$pws = $_POST['clave'];
		$codigo = $this->uri->segment(5);
		$cant   = $this->uri->segment(4);
		$numero = $this->uri->segment(6);
		$val=$this->datasis->dameval("SELECT COUNT(*) FROM usuario AS a JOIN intrasida AS b ON a.us_codigo=b.usuario WHERE b.modulo='8140' AND b.acceso='S' AND a.us_codigo='$usr' AND a.us_clave='$pws'");
		if($val > 0){
			$hay = $this->datasis->dameval("SELECT SUM(cana) FROM sitems WHERE numa='${numero}' AND codigoa='${codigo}' GROUP BY numa, codigoa");
			if ($hay<abs($cant)) {
				$this->validation->set_message('chusr', "Producto no se ha pedido o devoluci&oacute;n mayor que lo pedido hay: $hay ");
				return FALSE;
			}else{
				return TRUE;
			}
		} else {
			$this->validation->set_message('chusr', "Usuario Inv&aacute;lido o no autorizado");
			return FALSE;
		}
	}

	function mesa(){
		$this->load->library('validation');
		$this->rapyd->load('dataform');
		$mesonero=$this->session->userdata['mesonero'];

		$rform = new DataForm($this->url.'mesa/process');
		$rform->mesa = new inputField('Mesa', 'mesa');
		$rform->mesa->rule = 'trim|required|max_length[4]|callback_chmesa';
		$rform->mesa->style='font-size:28';
		$rform->mesa->size=6;
		$rform->mesa->maxlength=4;
		$rform->mesonero= new dropdownField("Mesonero", "mesonero");
		$rform->mesonero->options("SELECT vendedor, nombre FROM vend WHERE vendedor=".$this->db->escape($mesonero)." ORDER BY nombre ");
		$rform->mesonero->status = "modify";
		$rform->mesonero->insertValue = $mesonero;
		$rform->mesonero->style='font-size:28';
		$rform->mesonero->build();
		$rform->submit("btnsubmit","SUBMIT");
		$rform->build_form();

		if ($rform->on_success()){
			$this->_abrirmesa($rform->mesa->newValue);
		}

		$back=site_url('hospitalidad/restaurante');
		$prop3=array('type'=>'button','value'=>'Regresar','name'=>'regresar' ,'style'=>'font-size:28','onclick'=>"javascript:window.location='$back'");
		$prop4=array('type'=>'submit','value'=>RAPYD_BUTTON_SAVE,'name'=>'guardar', 'style'=>'font-size:28');

		$form= '<center><div class="alert">'.$rform->error_string.'</div><div id="envform" style=" font-family:Verdana, Arial, Helvetica, sans-serif;font-size:28;">';
		$form .= $rform->form_open;
		$form .= '<table style="font-size:28"><tr><td>Mesa</td><td>'.$rform->mesa->output.'</td></tr>';
		$form .= '<tr><td>Mesonero</td><td>'.$rform->mesonero->output.'</td></tr>';//form_input($prop3);
		$form .= '<tr><td>'.form_input($prop3).'</td><td align="right">'.form_input($prop4).'</td></tr></table>';
		$form .= $rform->form_close;
		$form .= '</div></center>';

		$data['content'] = '<br><br><br>'.$form;
		$data['title']   = "";
		$data['head']    = script("jquery.pack.js");
		$data['head']   .= script("jquery.keypad.min.js");
		$data['head']   .= style("ventanas.css").style("restaurant.css");
		$data['head']   .= style("jquery.rkeypad.css");
		$data['head']   .= $this->rapyd->get_head();

		$data['script'] ="<script type='text/javascript'> $(document).ready(function() { $('#mesa').keypad(); });</script>";

		$this->load->view($this->vista1, $data);
	}

	function chmesa($mesa){
		$mesa=str_pad($mesa, 4, '0', STR_PAD_LEFT);

		if ($this->cajAbierto){
			$fecha=$this->cajFecha;
		}else{
			$this->validation->set_message('chmesa', 'Debe estar un cajero abierto para esta operaci&oacute;n');
			return FALSE;
		}
		$cant=$this->datasis->dameval("SELECT COUNT(*) FROM sfac WHERE referen='P' AND orden='$mesa' AND fecha='$fecha'");
		if($cant>0){
			$this->validation->set_message('chmesa', 'La %s ya esta abierta');
			return FALSE;
		}else{
			return TRUE;
		}
	}

	function _abrirmesa( $mesa=null ){
		if(empty($mesa)){
			redirect($this->ruta);
		}
		$user=$this->session->userdata('usuario');

		if ($this->cajAbierto){

			$mesa=str_pad($this->input->post('mesa'), 4, '0', STR_PAD_LEFT);
			$numero = '_'.$this->datasis->fprox_numero('nsfacp',7);

			$estampa = $this->datasis->dameval('SELECT curdate() dia, curtime() hora');

			$data['tipo_doc'] = 'F';
			$data['numero']   = $numero;
			$data['estado']   = $numero;
			$data['cod_cli']  = '00001';
			$data['nombre']   = 'CLIENTE DE CONTADO';
			$data['rifci']    = 'V00000000';
			$data['llevar']   = 'N';
			$data['tipo']     = 'P';
			$data['referen']  = 'P';
			$data['cubierto'] = 0;
			$data['cuentas']  = 1;
			$data['hora']     = $estampa['hora'];
			$data['estampa']  = $estampa['dia'];
			$data['fecha']    = $this->cajFecha;
			$data['orden']    = $mesa;
			$data['vd']       = $this->input->post('mesonero');
			$almacen = $this->datasis->dameval('SELECT almacen FROM usuario WHERE us_codigo='.$this->db->escape($this->secu->usuario()));
			$data['almacen']  = $almacen;

			$mSQL=$this->db->insert_string('sfac',$data);
			$this->db->query($mSQL);

			redirect($this->ruta."gestionar/$numero");
		}

		$data['content'] = '<center><br><br>Debe estar abierto un cajero antes de abrir una mesa<br>'.anchor('hospitalidad/restaurante','regresar').'</center>';
		$data['title']   = "";
		$this->load->view('view_ventanas_sola', $data);
	}

	function procesar($numero){
		$codigo  = $this->input->post('codigo');
		$cant    = $this->input->post('cantidad');

		$gguarda = $this->guardar($numero);
		$ccuenta = $this->cuenta($numero);
		echo $ccuenta;
	}

	function autentificar(){
		if($this->cajAbierto){
			$this->rapyd->load('dataform');

			$rform = new DataForm($this->ruta.'autentificar/process');
			$rform->mesonero = new inputField("Password", "mcla");
			$rform->mesonero->encrypt = false;
			//$rform->mesonero->type='password';
			$rform->mesonero->style='font-size:28';
			$rform->mesonero->rule = "required";
			$rform->mesonero->status = "modify";
			$rform->mesonero->size =10;
			$rform->build_form();

			if ($rform->on_success()){
				$this->_autentificar($rform->mesonero->newValue);
			}

			$back=site_url('hospitalidad/restaurante');
			$prop4=array('type'=>'submit','value'=>'Aceptar','name'=>'aceptar', 'style'=>'font-size:28');

			$form= '<center><div class="alert">'.$rform->error_string.'</div><div id="envform" style=" font-family:Verdana, Arial, Helvetica, sans-serif;font-size:28;">';
			$form .= $rform->form_open;
			$form .= $rform->mesonero->output;
			$form .= form_input($prop4);
			$form .= $rform->form_close;
			$form .= '</div></center>';
		}else{
			$url=site_url('hospitalidad/restaurante');
			$prop3=array('type'=>'button','value'=>'Recargar','name'=>'regresar' ,'style'=>'font-size:28','onclick'=>"javascript:window.location='$url'");
			$form= '<center><p><div class="alert">Debe estar al menos un cajero abierto</div></p>'.form_input($prop3).'</center>';
		}

		$data['content'] = $form;
		$data['title']   = "";
		$data["head"]    = script("jquery.pack.js");
		$data["head"]   .= script("jquery.keypad.min.js");
		$data["head"]   .= style("ventanas.css");
		$data["head"]   .= style("restaurant.css");
		$data["head"]   .= style("jquery.rkeypad.css");
		$data["head"]   .= $this->rapyd->get_head();

		$data['script'] ='<script type="text/javascript">
		$(document).ready(function(){
			//$("#mcla").focus();
			$("#mcla").keypad();
		});
		</script>';

		//$this->load->view('view_ventanasjqm', $data);
		$this->load->view($this->vista1, $data);
	}

	function _autentificar($mesoclave){
		$query=$this->db->query("SELECT b.us_codigo,b.us_nombre,a.vendedor mesonero 
		FROM vend AS a JOIN usuario AS b ON b.vendedor=a.vendedor WHERE CONCAT(RPAD(a.vendedor,5,'0'),b.us_clave)='$mesoclave'");
		//die( "SELECT b.us_codigo,b.us_nombre,a.vendedor mesonero FROM vend AS a JOIN usuario AS b ON b.vendedor=a.vendedor WHERE CONCAT(RPAD(a.vendedor,5,'0'),b.us_clave)='$mesoclave'");

		if($query->num_rows() > 0){
			$row = $query->row();
			//$sess_data = array('usuario' => $row->us_codigo,'mesonero' => $row->mesonero,'nombre'=> $row->us_nombre,'rlogged_in'=> TRUE );
			$sess_data = array('usuario' => $row->us_codigo,'mesonero' => $row->mesonero,'nombre'=> $row->us_nombre,'logged_in'=> TRUE,'rlogged_in'=> TRUE );
		} else {
			$sess_data = array('rlogged_in'=> FALSE);
		}
		$this->session->set_userdata($sess_data);
		redirect($this->ruta);
	}

	function _chequeo(){
		if ($this->session->userdata['rlogged_in']==0 OR $this->cajAbierto===FALSE)
			redirect($this->ruta.'autentificar');
	}


	function cimprin($numero){
		// F impreso
		$mesonero = $this->session->userdata['mesonero'];
		$where = "numero = '$numero' AND impstatus = 'E'";
		$mSQL="SELECT COUNT(*) FROM sitems WHERE $where";
		$cant=$this->datasis->dameval($mSQL);

		if($cant>0){
			$data  = array('impstatus' => 'N');
			$mSQL  = $this->db->update_string('sitems', $data, $where);
			$this->db->simple_query($mSQL);
		}
	}

	function impcuenta($numero=''){
		if (empty($numero)) return 0;
		$this->load->helper('file');

		$query = $this->db->query("SELECT servicio,impuesto,gtotal,stotal,mesa,mesonero,CURDATE() AS fecha,CURTIME() AS hora FROM sfac WHERE numero='$numero'");
		if ($query->num_rows() > 0){
			$row = $query->row();
			$servicio = number_format($row->servicio,2,',', '.');
			$importe  = number_format($row->gtotal+$row->servicio,2,',', '.');
			$stotal   = number_format($row->stotal,2,',', '.');
			$impuesto = number_format($row->impuesto,2,',', '.');
			$mesa =$row->mesa;
			$fecha=dbdate_to_human($row->fecha);
			$hora =$row->hora;
			$mesonero =$row->mesonero;
			$piva=number_format(round($row->impuesto*100/$row->stotal,0),2,',', '.');
		}
		$linea =$mesonero."\n";
		$linea.=str_pad($this->datasis->traevalor('TITULO1'), 40, " ", STR_PAD_BOTH)."\n";
		$linea.=str_pad('RIF: '.$this->datasis->traevalor('RIF'), 40, " ", STR_PAD_BOTH)."\n";
		//$linea.=str_pad($this->datasis->traevalor('TITULO2').' '.$this->datasis->traevalor('TITULO3'), 40, " ", STR_PAD_BOTH)."\n";
		$linea.=" Mesa: $mesa Fecha: $fecha $hora\n";
		$linea.="----------------------------------------\n";
		$linea.="  Descrip       Cant  Precio  Importe  \n";
		$linea.="----------------------------------------\n";
		$query = $this->db->query("SELECT codigo,descri1,precio,cantidad,importe,hora,servicio,importe*impuesto/100 AS cimpuesto FROM sitems WHERE numero='$numero'");
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$linea.=str_pad(substr($row->descri1,0,16),16);
				$linea.=str_pad(substr($row->cantidad,0,3),3);
				$linea.=str_pad(number_format($row->precio,2,',', '.'),9,' ',STR_PAD_LEFT);
				$linea.=str_pad(number_format($row->importe,2,',', '.'),10,' ',STR_PAD_LEFT)."\n";
			}
		}else{
			$linea.=str_pad('No se han agregado articulos', 40, " ", STR_PAD_BOTH)."\n";
		}

		$linea.="----------------------------------------\n";
		$linea.="            SUB-TOTAL    : ".str_pad($stotal,11,' ',STR_PAD_LEFT)."\n";
		$linea.="            I.V.A. $piva% : ".str_pad($impuesto,11,' ',STR_PAD_LEFT)."\n";
		$linea.="            SERVICIO 10% : ".str_pad($servicio,11,' ',STR_PAD_LEFT)."\n";
		$linea.="            TOTAL        : ".str_pad($importe,11,' ',STR_PAD_LEFT)."\n";
		$linea.="----------------------------------------\n";
		$linea.="RAZON SOCIAL: \n";
		$linea.="\n";
		$linea.=" ---------------------------------------\n";
		$linea.="RIF:\n";
		$linea.=" ---------------------------------------\n";
		$linea.="DIRECCION Y TELEFONO:\n";

		if (!write_file("./comanda/cuentas/${mesa}.txt", $linea, 'w')){
			echo 'Fallo, no se pudo generar '.$mesa.'.txt';
		}
	}

	function instalar(){
		$campos=$this->db->list_fields('sitems');
		if(!in_array('estampa',$campos)){
			$mSQL = "ALTER TABLE sitems ADD COLUMN estampa TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP";
			$this->db->query($mSQL);
		}
		if(!in_array('cuenta', $campos)) $this->db->query("ALTER TABLE sitems ADD cuenta INT ");

		$campos = $this->db->list_fields('sfac');
		if(!in_array('servicio', $campos)) $this->db->query("ALTER TABLE sfac ADD servicio DECIMAL(17,2) ");
		if(!in_array('estado',   $campos)) $this->db->query("ALTER TABLE sfac ADD estado VARCHAR(8)");
		if(!in_array('llevar',   $campos)) $this->db->query("ALTER TABLE sfac ADD llevar   VARCHAR(1)");
		if(!in_array('tipo',     $campos)) $this->db->query("ALTER TABLE sfac ADD tipo     VARCHAR(1)");
		if(!in_array('cubierto', $campos)) $this->db->query("ALTER TABLE sfac ADD cubierto INT");
		if(!in_array('cuentas',  $campos)) $this->db->query("ALTER TABLE sfac ADD cuentas  INT");

		$campos = $this->db->list_fields('sitems');
		if(!in_array('servicio',$campos)) $this->db->query("ALTER TABLE sitems ADD servicio DECIMAL(17,2) ");


	}
}
