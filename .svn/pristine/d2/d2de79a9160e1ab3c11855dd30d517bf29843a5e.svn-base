<?php
class Restaurante extends Controller {
	var $errores;
	var $cajFecha;
	var $cajAbierto;
	var $vista1 = 'view_ventanasjqm';
	var $vista2 = 'view_restaurante_jqm';
	var $ruta   = 'hospitalidad/restaurante/';
	var $eurodolar = 'N';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->errores = false;
		if($this->uri->segment(3)!='autentificar'){
			$this->_chequeo();
		}
		$fecha = $this->datasis->dameval('SELECT curdate() AS fecha ');
		$this->cajFecha   = $fecha;
		$this->cajAbierto = TRUE;
		$this->url        = $this->ruta;
		$this->eurodolar  = $this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
		if ($this->eurodolar<>'S') $this->eurodolar = 'N';

	}

	//******************************************************************
	//
	function index(){
		redirect($this->ruta.'principal');
	}

	//******************************************************************
	//
	function principal($cuenta=''){
		// Cierra al salir de la mesa
		//if ($cuenta<>''){ 
			//$this->secu->cese();
			//redirect('hospitalidad/restaurante/autentificar');
			//return;
		//}

		if( !$this->_chequeo() ) return;
		
		$this->instalar();
		$this->rapyd->load('datatable');
		$mesonero = $this->session->userdata['mesonero'];
		$supermes = $this->datasis->dameval('SELECT b.nombre FROM vend a JOIN grvd b ON a.grupo=b.id  WHERE vendedor='.$this->db->escape($mesonero));

		$table = $this->genetabla();

		$link  = site_url($this->ruta.'mesa');
		$prop2 = array('type'=>'button','value'=>'Agregar Mesa','name'=>'add'  ,'onclick' => "javascript:window.location = '$link';" ,'style'=>'font-size:18');
		$link  = site_url($this->ruta.'cese');
		$prop1 = array('type'=>'button','value'=>'Cerrar','name'=>'cese'  ,'onclick' => "javascript:window.location = '$link';" ,'style'=>'font-size:18');
		

		// Para activar las comandas
		$numa = $this->uri->segment($this->uri->total_segments());
		$mSQL = $numa;
		if (substr($numa,0,1)=='_' && strlen($numa)==8 ){
			// Coloca numero
			$mSQL = '
			SELECT if(c.zonares="AMBAS",d.zonares, c.zonares) zonares, a.id 
			FROM sitems a 
			JOIN sinv   b ON a.codigoa=b.codigo
			JOIN grup   c ON b.grupo = c.grupo
			JOIN vend   d ON a.vendedor=d.vendedor
			WHERE 	a.fecha    = CURDATE() AND 
					a.vendedor = "'.$mesonero.'" AND 
					a.comanda  = 0   AND 
					a.numcoma  = ""  AND
					a.numa='.$this->db->escape($numa).'
			ORDER BY a.numa, a.hora';

			$qco = $this->db->query($mSQL);
			if ( $qco->num_rows() > 0 ){
				foreach( $qco->result() AS $row ){
					$zn = $row->zonares;
					if(empty($zn)) $zn = 'comanda';
					$num = $this->datasis->fprox_numero('n'.$zn);
					$this->db->query('UPDATE sitems SET numcoma=? WHERE id=?',[$num, $row->id]);
				}
			}
			$mSQL = '
			UPDATE sitems SET comanda=1 
			WHERE fecha    = curdate() AND 
				  vendedor = "'.$mesonero.'" AND 
				  comanda  = 0 AND 
				  numa     = '.$this->db->escape($numa);
			$this->db->query($mSQL);
		}

		$style = '
		<style>
		.mesas-abiertas {display: flex;}
		.mesas {
			float: left;
			background-color: #f1f1f1;
			margin: 1px;
			padding: 2px;
			font-size: 8px;
		}
		</style>'		;

		$titulo = $this->datasis->traevalor('TITULO1');
		$nomven = '  '.$this->datasis->dameval('SELECT nombre FROM vend WHERE vendedor="'.$mesonero.'"');

		$tiempo = "
		<script>
		setTimeout(function(){window.location = '${link}';}, 20000);
		</script>
		";

		$tiempo = "";

		$cinti  = '
		<div class="ui-grid-a">
			<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;background:#2E4B77;color:#F0F0FD;"><h1>'.$titulo.'</h1></div></div>
			<div class="ui-block-b"><div class="ui-bar ui-bar-a" style="height:20px;background:#2E4B77;color:#FFFF00;text-align:center;">Usuario: '.$nomven.'</div></div>
		</div>';

		$data['content']  = $cinti; //"<div style='background:#2E4B77'><h2 style='color:#F0F0FD;'>${nomven}</h2></div>";
		$data['content'] .= $table;
		$data['content'] .= '<br><center><p>';
		$data['content'] .= form_input($prop2).'</p><p>';
		$data['content'] .= form_input($prop1);
		$data['content'] .= '</p></center>'.$tiempo;

		$data['title']    = "Mesero ${mesonero}";
		$data['head']     = script('keyboard.js');
		$data['head']    .= script('prototype.js');
		$data['head']    .= script('effects.js');
		$data['head']    .= styledi('ventanas.css');
		$data['head']    .= styledi('restaurant.css');
		$data['head']    .= $this->rapyd->get_head();

		$this->load->view($this->vista1, $data);
	}

	//******************************************************************
	// Genera la tabla con las mesas
	function genetabla(){
		$col = 6;

		$mesonero = $this->session->userdata['mesonero'];
		$zonares = $this->datasis->dameval('SELECT zonares FROM vend WHERE vendedor="'.$mesonero.'"');

		$mSQL = '
		SELECT numero, fecha, orden mesa, hora, vd mesonero, format(totalg,2) totalg, nombre, zonares, bloquea
		FROM sfac
		WHERE referen="P" AND orden <> "" AND orden IS NOT NULL AND zonares="'.$zonares.'"
		ORDER BY zonares, orden
		';

		$zonac = $this->datasis->dameareg('SELECT codigo, color FROM zonarest');
		$color = array();
		foreach ( $zonac as $row ){
			$color[$row['codigo']] = $row['color'];
		}

		$query = $this->db->query($mSQL);
		$salida = '<div class="mesas_abiertas">';
		if ( $query->num_rows() > 0 ){
			$i = 0;
			$zona  = 'AAABBBCCC';
			foreach( $query->result() AS $row ){
				if ($zona <> $row->zonares){
					if($zona  != 'AAABBBCCC') {
						if ( $i<=3 ) $salida .= '</tr>';
						$salida .= '</table>';
						
					}
					$salida .= '<table width="100%">';
					$i = 0;
					$zona = $row->zonares;
				}

				if ($i == 0)
					$salida .= '<tr>';

				$totalg = $row->totalg;
				if(empty($totalg)){
					$totalg = 0.00;
				}

				$salida .= '
				<td>
				<div class="mesas">
					<table style="text-align:center;width:100pt;background:#F7F4C4;border-collapse:collapse;padding:0px;border:1pt solid #'.$color[$row->zonares].';">
						<tr>
							<td style="background:#2E4B77;color:white;background:#'.$color[$row->zonares].'"><b>'.$row->zonares.'-'.$row->mesa.'</b></td>
						</tr><tr>
						';
				if ($row->bloquea=='S'){
					$salida .= '
							<td align="center">'.image('mesa.png',$row->nombre,array('border'=>0,'align'=>'center','width'=>'50px')).'</td>
						</tr><tr>
							<td style="font-size:0.8em;background:red;color:white;"><b>**EN COBRO**</b></td>
						</tr><tr>
							<td style="background:red;"><b class="mininegro">Bs: '.nformat($totalg).'</b></td>
						';
				} else {
					$salida .= '
							<td align="center"><a href="'.site_url($this->ruta.'gestionar/'.$row->numero).'" >'.image('mesa.png',$row->nombre,array('border'=>0,'align'=>'center','width'=>'50px')).'</a></td>
						</tr><tr>
							<td style="font-size:0.8em;">'.substr(dbdate_to_human($row->fecha),0,5).'-'.$row->hora.'</td>
						</tr><tr>
							<td><b class="mininegro">Bs: '.nformat($totalg).'</b></td>
						';
				}

				$salida .= '
						</tr>
					</table>
				</div>
				</td>';

				$i++;
				if ($i>=$col){
					$salida .= '</tr>';
					$i = 0;
				}
			}
		}
		$salida .= '</table></div>';

		//return $table->output;
		return $salida;
		
	}


	//******************************************************************
	//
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
				$tit.="<li><a href='#m$row->grupo'><span>".$this->datasis->carapecial($row->descgru)."</span></a></li>";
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

	//******************************************************************
	// Finaliza
	function cese(){
		header('Content-Type: application/json');
		$this->secu->cese();
		redirect('hospitalidad/restaurante');
	}

	function chlogin(){
		header('Content-Type: application/json');
		echo json_encode($this->secu->es_logeado());
	}

	//******************************************************************
	//
	function _getcategorias($mesa){
		// Items or grupo
		$mgrupo = '
		SELECT truncate(SUM(a.cana),0) cana FROM sitems a
		JOIN sinv   b ON a.codigoa = b.codigo
		WHERE a.tipoa="F" AND a.numa = "'.$mesa.'" ';

		$mSQL = '
			SELECT a.grupo, b.nom_grup descgru, b.ordena
			FROM sinv a 
			JOIN grup b ON a.grupo = b.grupo 
			JOIN line c ON b.linea = c.linea AND c.descrip = "MENU"
			WHERE a.activo = "S" AND b.status <> "B"
			GROUP BY a.grupo
			ORDER BY b.ordena, b.nom_grup
		';

		$query = $this->db->query($mSQL);
		$arr_ret=array();
		foreach ($query->result_array() as $row){
			$row['descgru']= utf8_encode(ucfirst(strtolower(trim($row['descgru']))));
			$row['ordena']= utf8_encode(ucfirst(strtolower(trim($row['ordena']))));
			$cana = $this->datasis->dameval($mgrupo.'AND b.grupo="'.$row['grupo'].'"');
			if ($cana>0) $row['descgru'] .= ' ('.$cana.')';
			$arr_ret[]=$row;
		}
		return $arr_ret;
	}

	//******************************************************************
	function getcategorias(){
		$arr_ret = $this->_getcategorias();
		echo json_encode($arr_ret);
	}

	//******************************************************************
	// Trae los productos comandados
	function getmenu($grupo=null){
		// Si Usa el EURO
		$usaeu = $this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
		
		$ww='';
		if(!empty($grupo)) 
			$ww=' AND aa.grupo='.$this->db->escape($grupo);


		$mesa = $this->input->post('mesa');
		if(!empty($mesa)){
			$dbmesa = $this->db->escape($mesa);
			$mSQL = '
			SELECT aa.id,
				aa.codigo, aa.grupo, cc.nom_grup descgru, aa.descrip AS descrip,
				aa.base1 base, aa.precio1 precio, aa.iva impuesto, 10 servicio, 
				COALESCE(bb.cana,0) AS cantidad, preciod1 preciod, based1 base
			FROM sinv AS aa
			JOIN grup AS cc ON aa.grupo = cc.grupo
			LEFT JOIN 
			(
				SELECT a.codigoa codigo, SUM(a.cana) AS cana
				FROM sitems AS a
				WHERE a.numa = '.$dbmesa.'
				GROUP BY a.codigoa
			) AS bb ON aa.codigo=bb.codigo
			WHERE aa.activo = "S" AND cc.status <> "B"
			'.$ww.'
			ORDER BY cantidad DESC, aa.modelo, aa.descrip';
		}else{
			$mSQL = '
				SELECT  a.id, a.codigo, a.grupo, b.nom_grup descgru, a.descrip descri1,
						a.base1 base, a.precio1 precio, a.iva, 10 servicio, 0 cantidad,
						preciod1 preciod, based1 base 
				FROM sinv a 
				JOIN grup b ON a.grupo = b.grupo 
				JOIN line c ON b.linea = c.linea AND c.descrip = "MENU"
				WHERE a.activo = "S" AND b.status <> "B"
				ORDER BY b.nom_grup, a.descrip
			';
		}

		$query   = $this->db->query($mSQL);
		$arr_ret = array();
		foreach ($query->result_array() as $row){
			$row['grupo']   = trim($row['grupo']);
			$row['descgru'] = $this->datasis->carapecial($row['descgru']);
			$row['descrip'] = $this->datasis->carapecial($row['descrip']);

			$arr_ret[]=$row;
		}
		echo json_encode($arr_ret);
	}

	//******************************************************************
	// Trae la cuenta
	function getcuenta($numero){
		$dbnumero  = $this->db->escape($numero);
		$arr_ret = array();
		$mSQL = "
		SELECT
			codigoa codigo, desca AS descrip, iva,
			preca as base, 
			ROUND(preca*(100+iva)/100,2) AS precio,
			precad as based, 
			ROUND(precad*(100+iva)/100,2) AS preciod,
			sum(cana) AS cana, 
			sum(tota) importe, sum(totad) imported,
			MID(hora,1,5) AS hora,
			servicio, 
			SUM(ROUND(tota*iva/100,2)) AS cimpuesto,
			SUM(ROUND(totad*iva/100,2)) AS cimpuestod
		FROM sitems
		WHERE numa=${dbnumero}
		GROUP BY codigoa
		HAVING cana<>0
		ORDER BY codigoa DESC";
		$query = $this->db->query($mSQL);
		foreach ($query->result_array() as $row){
			$row['descrip']= $this->datasis->carapecial($row['descrip']);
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

	//******************************************************************
	// 
	function gestionar($mesa){
		$sfac = $this->datasis->damereg('SELECT * FROM sfac WHERE tipo_doc="F" AND numero="'.$mesa.'"');

		// Si esta bloqueada regresa
		if($sfac['bloquea'] == 'S') redirect($this->ruta.'principal');

		$view            = $data=array();
		$view['header']  = '';
		$view['mesa']    = $mesa;
		$view['nmesa']    = $sfac['orden'];
		$view['usuario'] = $this->session->userdata('usuario');

		$view['nombreu'] = $this->datasis->dameval('SELECT us_nombre FROM usuario WHERE us_codigo="'.$view['usuario'].'"');

		$view['ruta']    = $this->ruta; 
		$view['grupos']  = $this->_getcategorias($mesa);
		$data['content'] = $this->load->view($this->vista2, $view,true);

		$data['footer']  = '';
		$data['script']  = '';
		$data['panel']   = '';
		$data['title']   = heading('Pre-factura');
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
			var url = '${link}';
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
			var url = '${link2}';
			$.ajax({
				url: url,
				success: function(msg){
					//alert(msg);
					window.location='${regresar}';
				}
			});
		}
		function cuenta(){
			var url = '${link3}';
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
	// Guarda el articulo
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

		$ret = array('status'=>'A', 'msj'=>'');
		if(empty($numero) || $codigo===false || $cant==false){
			$this->errores = 'Parametros insuficientes o cantidad '.$cant.' numero='.$numero;
			$ret['status'] = 'B';
			$ret['msj']    = $this->errores;
			echo json_encode($ret);
			return false;
		}

		$cant     = floatval($cant);
		$dbcodigo = $this->db->escape($codigo);
		$dbnumero = $this->db->escape($numero);
		
		if( $cant < 0 ){
			// Revisa si no ha sido impresa la anterior y la borra
			$mSQL = "
				SELECT id 
				FROM sitems 
				WHERE tipoa   = 'F' AND 
					  numa    = ${dbnumero} AND 
					  codigoa = ${dbcodigo} AND 
					  comanda = 0 
				ORDER BY id DESC LIMIT 1";

			$hay = $this->datasis->dameval($mSQL);
			if ($hay > 0 ){
				// Elimina uno
				$this->db->query("DELETE FROM sitems WHERE id=${hay}");				
				$this->totalizasfac($numero);
				$this->db->query("DELETE FROM comandas WHERE id_sitems = ${hay}");
				//$this->db->query("DELETE FROM comandas WHERE numa=${dbnumero} AND codigoa=${dbcodigo} ORDER BY id DESC LIMIT 1");

				$ret['status'] = 'A';
				$ret['msj']    = '1 Registro Eliminado';
				$ret['cana']   = $this->datasis->dameval("SELECT SUM(cana) cana FROM sitems WHERE codigoa=${dbcodigo} AND numa=${dbnumero}");
				echo json_encode($ret);
				return true;
			} else {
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

	//******************************************************************
	// Guarda consumo
	function _guardar( $numero, $codigo, $cant, $instru){
		$dbnumero = $this->db->escape($numero);
		$dbcodigo = $this->db->escape($codigo);
		$mdolar   = $this->datasis->tasafechaeu('','oficial');
		$vende    = $this->secu->getvendedor();

		$data=$asfac=array();
		$data['tipoa']    = 'F';
		$data['numa']     = $numero;
		$data['codigoa']  = $codigo;
		$data['cana']     = $cant;
		$data['detalle']  = $instru;
		$data['hora']     = date('H:i:s');
		$data['vendedor'] = $vende;

		$mSQL  = "SELECT cajero, cuentas, orden mesonero, orden mesa, fecha, iva impuesto, 
				         servicio, totals, totalg, id, CURDATE() estampa 
				  FROM sfac 
				  WHERE numero=${dbnumero}";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$row = $query->row();
			$data['cajero']    = $row->cajero;
			$data['cuenta']    = $row->cuentas;
			$data['recurso']   = $row->mesonero;
			$data['fecha']     = $row->fecha;
			$data['id_sfac']   = $row->id;
			$data['estampa']   = $row->estampa;
			$asfac['servicio'] = $row->servicio;
		}
		
		$mSQL  = "SELECT descrip descri1, iva impuesto, 10 servicio, grupo, depto departa, 
						 base1 base,   precio1 precio, 
				         based1 based, preciod1 preciod, 
				         ubica, moneda 
				  FROM sinv 
				  WHERE codigo=${dbcodigo}";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$row = $query->row();
			$data['desca']      = $row->descri1;
			$data['iva']        = $row->impuesto;
			$data['servicio']   = $row->servicio;
			if ($row->moneda = 'USD'){
				$data['preca']      = round($row->based*$mdolar,2);
				$data['tota']       = round($row->based*$cant*$mdolar,2);
				$data['precad']     = round($row->based,2);
				$data['totad']      = round($row->based*$cant,2);
			} else {
				$data['preca']      = $row->base;
				$data['tota']       = $row->base*$cant;
				$data['precad']     = round($row->base/$mdolar,2);
				$data['totad']      = round($row->base*$cant/$mdolar,2);
			}
			$asfac['servicio'] += $row->base*$cant*($row->servicio/100);

			$data['preca']      = $row->base;
			$data['tota']       = $row->base*$cant;
			$data['precad']     = round($row->based,2);
			$data['totad']      = round($row->based*$cant,2);
			
		}

		$sfac = $this->datasis->damereg('SELECT zonares, orden FROM sfac WHERE tipo_doc="F" AND numero=?',$numero);

		// Aplica descuentos por listas
		$mSQL = '
			SELECT a.porcent
			FROM itlistai a
			JOIN listai   b ON a.numero=b.numero
			WHERE b.fecha <= CURDATE() AND 
			      b.vence >= CURDATE() AND 
			      a.codigo="'.$codigo.'"
			';
		$porcent = intval($this->datasis->dameval($mSQL));
		if ($porcent > 0){
			$data['preca']      = round($data['preca']*(100-$porcent)/100,2);
			$data['tota']       = $data['preca']*$cant;
			$data['precad']     = round($data['precad']*(100-$porcent)/100,2);
			$data['totad']      = $data['precad']*$cant;
		}

		// Descuentos por zona hora
		$mSQL = '
			SELECT porcent
			FROM comades a
			WHERE 
				desde  <= CURDATE() AND hasta  >= CURDATE() AND
				hdesde <= CURTIME() AND hhasta >= CURTIME() AND 
				zonares="'.$sfac['zonares'].'" AND
				activo = "S"';
				
		$porcent = intval($this->datasis->dameval($mSQL));
		if ($porcent > 0){
			$data['preca']      = round($data['preca']*(100-$porcent)/100,2);
			$data['tota']       = $data['preca']*$cant;
			$data['precad']     = round($data['precad']*(100-$porcent)/100,2);
			$data['totad']      = $data['precad']*$cant;
		}

		$mSQL = $this->db->insert_string('sitems',$data);
		$this->db->query($mSQL);
		$idsitems = $this->db->insert_id();
		
		$this->totalizasfac($numero);

		//Guarda la comanda
		unset($data['tipoa']);
		$data['zonares']   = $sfac['zonares'];
		$data['mesa']      = $sfac['orden'];
		$data['id_sitems'] = $idsitems;

		$this->db->insert('comandas',$data);
		
		return true;
	}

	//******************************************************************
	// Totaliza 
	function totalizasfac($numero){
		// Totaliza la factura
		$dbnumero = $this->db->escape($numero);
		$asfac = array();
		$mSQL = "
		SELECT 
			sum(tota) base, 
			round(sum(tota+tota*iva/100),2) total, 
			round(sum(tota+tota*iva/100),2)-sum(tota) impuesto, 
			SUM(tota*(iva=0)) exento, 
			sum(totad) based, 
			round(sum(totad+totad*iva/100),2) totald, 
			round(sum(totad+totad*iva/100),2)-sum(totad) impuestod, 
			SUM(totad*(iva=0)) exentod 
		FROM sitems 
		WHERE numa=${dbnumero}";
		$query = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			$row = $query->row();
			// En Bolivares
			$asfac['iva']      = $row->impuesto;
			$asfac['totals']   = $row->base;
			$asfac['totalg']   = $row->total;
			$asfac['montasa']  = $row->base;
			$asfac['tasa']     = $row->impuesto;
			$asfac['exento']   = $row->exento;
			// En Dolares
			$asfac['ivad']      = $row->impuestod;
			$asfac['totalsd']   = $row->based;
			$asfac['totalgd']   = $row->totald;
			$asfac['montasad']  = $row->based;
			$asfac['tasad']     = $row->impuestod;
			$asfac['exentod']   = $row->exentod;

			$asfac['almacen']  = '0001';
		
			$mSQL=$this->db->update_string('sfac',$asfac,"numero=${dbnumero}");
			$this->db->query($mSQL);
		}
	}

	//******************************************************************
	//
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
		$data['head']   .= styledi('ventanas.css').styledi('restaurant.css').style('jquery.rkeypad.css').$this->rapyd->get_head();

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

	//******************************************************************
	// Pide la mesa
	function mesa(){
		$this->load->library('validation');
		$this->rapyd->load('dataform');
		$mesonero = $this->session->userdata['mesonero'];
		
		$zonares = $this->datasis->dameval('SELECT zonares FROM vend WHERE vendedor="'.$mesonero.'"');

		$rform = new DataForm($this->url.'mesa/process');
		$rform->mesa = new inputField('Mesa'.$mesonero, 'mesa');
		$rform->mesa->rule = 'trim|required|max_length[10]|callback_chmesa';
		$rform->mesa->style='font-size:28';
		$rform->mesa->size=10;
		$rform->mesa->maxlength=10;

		$rform->zonares = new dropdownField('Zona Restaurant ', 'zonares');
		$rform->zonares->db_name     = 'zonares';
		$rform->zonares->rule        = 'required';
		$rform->zonares->insertValue = $zonares;
		$rform->zonares->options("SELECT codigo, CONCAT( codigo, '-',nombre) descrip FROM zonarest WHERE codigo='${zonares}' ORDER BY codigo");

		$rform->mesonero= new hiddenField('Mesonero', 'mesonero');
		$rform->mesonero->status = 'modify';
		$rform->mesonero->insertValue = $mesonero;

		$rform->submit('btnsubmit','SUBMIT');
		$rform->build_form();

		if ($rform->on_success()){
			$this->_abrirmesa($rform->mesa->newValue, $rform->zonares->newValue);
		}

		$back=site_url('hospitalidad/restaurante');
		$prop3=array('type'=>'button','value'=>'Regresar','name'=>'regresar' ,'style'=>'font-size:28','onclick'=>"javascript:window.location='$back'");
		$prop4=array('type'=>'submit','value'=>RAPYD_BUTTON_SAVE,'name'=>'guardar', 'style'=>'font-size:28');

		$form= '<center><div class="alert">'.$rform->error_string.'</div><div id="envform" style=" font-family:Verdana, Arial, Helvetica, sans-serif;font-size:28;">';
		$form .= $rform->form_open;
		$form .= '<table style="font-size:28"><tr><td>Mesa</td><td>'.$rform->mesa->output.'</td></tr>';
		$form .= '<tr><td>Zona</td><td>'.$rform->zonares->output.'</td></tr>';
		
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

	//******************************************************************
	// Valida la Mesa
	function chmesa($mesa){
		$mesa=str_pad($mesa, 4, '0', STR_PAD_LEFT);

		if ($this->cajAbierto){
			$fecha=$this->cajFecha;
		}else{
			$this->validation->set_message('chmesa', 'Debe estar un cajero abierto para esta operaci&oacute;n');
			return FALSE;
		}

		$cant=0; //$this->datasis->dameval("SELECT COUNT(*) FROM sfac WHERE referen='P' AND orden='$mesa' AND fecha='$fecha'");
		if($cant>0){
			$this->validation->set_message('chmesa', 'La %s ya esta abierta');
			return FALSE;
		}else{
			return TRUE;
		}
	}

	//******************************************************************
	// Abrir Mesa
	function _abrirmesa( $mesa=null ){
		if(empty($mesa)){
			redirect($this->ruta);
			return;
		}
		$zonares = $this->input->post('zonares');
		$mesa    = strtoupper(trim($this->input->post('mesa')));
		
		$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sfac WHERE MID(numero,1,1)="_" AND orden="'.$mesa.'" AND zonares="'.$zonares.'"');

		if ( $esta > 0){
			redirect($this->ruta);
			return;
		}
		
		$user  = $this->session->userdata('usuario');
		$vende = $this->secu->getvendedor();
		if ($this->cajAbierto){

			$numero = '_'.$this->datasis->fprox_numero('nsfacp',7);

			$estampa = $this->datasis->damereg('SELECT curdate() dia, curtime() hora');

			$data['tipo_doc'] = 'F';
			$data['numero']   = $numero;
			$data['estado']   = $numero;
			$data['cod_cli']  = '00000';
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
			$data['vd']       = $vende;
			$data['zonares']  = $zonares;
			$data['usuario']  = $user;
			$almacen = $this->datasis->dameval('SELECT almacen FROM usuario WHERE us_codigo='.$this->db->escape($this->secu->usuario()));
			if(empty($almacen)) 
				$data['almacen']  = '0001';
			else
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

	//******************************************************************
	//
	function autentificar(){
		if($this->cajAbierto){
			$this->rapyd->load('dataform');

			$rform = new DataForm($this->ruta.'autentificar/process');
			$rform->mesonero = new inputField("Password", "mcla");
			$rform->mesonero->encrypt = false;
			$rform->mesonero->type='password';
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

			$form = '
			<table style="background:#2E4B77;" data-role="table" data-mode="columntoggle:none" id="cintillo1">
				<tr>
					<td>'.img(array('src'=>'images/proteo/proteocintillo.png','height'=>20,'alt'=>'ProteoERP','title'=>'Proteoerp','border'=>'0')).'</td>
					<td><h2 style="color:#E5E5E5;">INGRESO DE COMANDAS</h2> </td>
				</tr>
			</table>';

			$form .= '<center><div class="alert">'.$rform->error_string.'</div><div id="envform" style=" font-family:Verdana, Arial, Helvetica, sans-serif;font-size:28;">';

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

		$rif             = trim($this->datasis->traevalor('RIF'));
		$cintillo_titulo1= trim($this->datasis->traevalor('TITULO1'));
		$cintillo_titulo2= trim($this->datasis->traevalor('TITULO2'));
		$cintillo_titulo3= trim($this->datasis->traevalor('TITULO3'));

		$cintillo_titulo2= preg_replace('/[Rr][Ii][Ff] *:? *[VJPGvjpg][0-9\-]+/', ' ', $cintillo_titulo2);
		$cintillo_titulo3= preg_replace('/[Rr][Ii][Ff] *:? *[VJPGvjpg][0-9\-]+/', ' ', $cintillo_titulo3);

		// Logos de comanda
		$bajo = $this->datasis->dameval('SELECT proteo FROM formatos WHERE nombre="X_LOGOSRES" ');
		if(!empty($bajo))
			$bajo = str_replace('<#site_url#>',site_url(''),$bajo);
		$form .= $bajo;

		// Consultas de Precios 
		$linea =$this->datasis->dameval('SELECT linea FROM line WHERE descrip = "MENU"');

		$data['content'] = $form;
		$data['title']   = "";
 		$data['head']    = script("jquery.pack.js");
		$data['head']   .= script("jquery.keypad.min.js");
		$data['head']   .= style("ventanas.css");
		$data['head']   .= style("restaurant.css");
		$data['head']   .= style("jquery.rkeypad.css");
		$data['head']   .= $this->rapyd->get_head();

		//$data['script'] =
		
		$data['content'] .=
		'<script type="text/javascript">
		$(document).ready(function(){
			$("#mcla").keypad();
		});
		</script>';
		$this->load->view('view_ventanas_sola', $data);

		//$this->load->view($this->vista1, $data);
	}

	//******************************************************************
	// Ingreso al sistema
	function _autentificar($mesoclave){
		$mSQL = "
		SELECT b.us_codigo,b.us_nombre,a.vendedor mesonero
		FROM vend    a 
		JOIN usuario b ON a.vendedor=b.vendedor
		WHERE a.clave = '$mesoclave'";

		//die( "SELECT b.us_codigo,b.us_nombre,a.vendedor mesonero FROM vend AS a JOIN usuario AS b ON b.vendedor=a.vendedor WHERE CONCAT(RPAD(a.vendedor,5,'0'),b.us_clave)='$mesoclave'");

		$query=$this->db->query($mSQL);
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

	//******************************************************************
	//
	function _chequeo(){
		//var_dump($this->session->userdata);
		if ($this->session->userdata['rlogged_in']=='') {
				redirect($this->ruta.'autentificar');
				return false;
		} else{
			if ($this->session->userdata['rlogged_in']==0 OR $this->cajAbierto===FALSE){
				redirect($this->ruta.'autentificar');
				return false;
			} else {
				return true;	
			}
		}
	}

	//******************************************************************
	//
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

	//******************************************************************
	//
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

	//******************************************************************
	// Arregla las tablas
	function instalar(){
		$this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');

		$campos=$this->db->list_fields('sitems');
		if(!in_array('estampa',$campos)){
			$mSQL = "ALTER TABLE sitems ADD COLUMN estampa TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP";
			$this->db->query($mSQL);
		}
		if(!in_array('cuenta',  $campos)) $this->db->query('ALTER TABLE sitems ADD cuenta   INT ');
		if(!in_array('servicio',$campos)) $this->db->query('ALTER TABLE sitems ADD servicio DECIMAL(17,2) ');
		if(!in_array('numcoma', $campos)) $this->db->query('ALTER TABLE sitems ADD numcoma  VARCHAR(8) NULL DEFAULT ""');

		$campos = $this->db->list_fields('sfac');
		if(!in_array('servicio', $campos)) $this->db->query('ALTER TABLE sfac ADD servicio DECIMAL(17,2) ');
		if(!in_array('estado',   $campos)) $this->db->query('ALTER TABLE sfac ADD estado VARCHAR(8)');
		if(!in_array('llevar',   $campos)) $this->db->query('ALTER TABLE sfac ADD llevar   VARCHAR(1)');
		if(!in_array('tipo',     $campos)) $this->db->query('ALTER TABLE sfac ADD tipo     VARCHAR(1)');
		if(!in_array('cubierto', $campos)) $this->db->query('ALTER TABLE sfac ADD cubierto INT');
		if(!in_array('cuentas',  $campos)) $this->db->query('ALTER TABLE sfac ADD cuentas  INT');
		if(!in_array('zonares',  $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN zonares  VARCHAR(8) NULL DEFAULT NULL COMMENT "Zona de Restaurante"');
		if(!in_array('bloquea',  $campos)) $this->db->query('ALTER TABLE sfac ADD COLUMN bloquea  VARCHAR(1) NULL DEFAULT "N" COMMENT "No permite mas cambios"');

		$campos = $this->db->list_fields('grup');
		if(!in_array('ordena',  $campos)) $this->db->query('ALTER TABLE grup ADD COLUMN ordena VARCHAR(50) NULL DEFAULT NULL COMMENT "Orden para Desplegar"');

		if (!$this->db->table_exists('zonarest')) {
			$mSQL='
			CREATE TABLE zonarest (
				 codigo    VARCHAR(8) NOT NULL DEFAULT "",
				 nombre    VARCHAR(30) NULL DEFAULT NULL,
				 descrip   TEXT        NULL DEFAULT NULL,
				 prefijo   CHAR(1) NOT NULL              COMMENT "Prefijo de mesas",
				 deposito  VARCHAR(20) NULL DEFAULT NULL COMMENT "Deposito mas cercano",
				 activa    VARCHAR(1)  NULL DEFAULT "S"  COMMENT "Activa Si o No",
				 icocina   VARCHAR(20) NULL DEFAULT NULL COMMENT "Impresora de Cocina",
				 ibar      VARCHAR(20) NULL DEFAULT NULL COMMENT "Impresora de Bar",
				 cod_gas   VARCHAR(4)  NULL DEFAULT NULL COMMENT "Codigo en hgas",
				 color     VARCHAR(6)  NULL DEFAULT NULL COMMENT "Color de presentacion",
				 id        INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigo (codigo)
			)
			COMMENT="Zonas de Restaurante"
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC
			';
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('zonarest');
		if(!in_array('cod_gas', $campos)) $this->db->query('ALTER TABLE zonarest ADD COLUMN cod_gas VARCHAR(4) NULL DEFAULT NULL COMMENT "Codigo en hgas" AFTER ibar');
		if(!in_array('color',   $campos)) $this->db->query('ALTER TABLE zonarest ADD COLUMN color   VARCHAR(4) NULL DEFAULT NULL COMMENT "Color de presentacion" AFTER cod_gas');

		// Log de comandas
		if (!$this->db->table_exists('comandas')) {
			$mSQL="
			CREATE TABLE comandas (
					numa     VARCHAR(8)    NULL DEFAULT NULL,
					codigoa  VARCHAR(15)   NULL DEFAULT NULL,
					desca    VARCHAR(40)   NULL DEFAULT NULL,
					cana     DECIMAL(12,3) NULL DEFAULT '0',
					preca    DECIMAL(18,2) NULL DEFAULT '0',
					tota     DECIMAL(18,2) NULL DEFAULT '0',
					iva      DECIMAL(6,2)  NULL DEFAULT '0',
					fecha    DATE          NULL DEFAULT NULL,
					vendedor VARCHAR(5)    NULL DEFAULT NULL,
					cajero   VARCHAR(5)    NULL DEFAULT NULL,
					estampa  DATE          NULL DEFAULT NULL,
					hora     VARCHAR(5)    NULL DEFAULT NULL,
					detalle  MEDIUMTEXT    NULL DEFAULT NULL,
					recurso  VARCHAR(10)   NULL DEFAULT NULL,
					servicio DECIMAL(17,2) NULL DEFAULT NULL,
					cuenta   VARCHAR(12)   NULL DEFAULT NULL,
					comanda  INT(11)       NULL DEFAULT '0',
					precad   DECIMAL(19,4) NULL DEFAULT '0',
					totad    DECIMAL(19,4) NULL DEFAULT '0',
					zonares  VARCHAR(8)    NULL DEFAULT NULL,
					mesa     VARCHAR(4)    NULL DEFAULT NULL,
					id_sfac  INT(11)       NULL DEFAULT NULL,
					id       INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX numero (numa),
				INDEX codigo (codigoa),
				INDEX fecha  (fecha)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		// Descuentos por horas
		if (!$this->db->table_exists('comades')) {
			$mSQL='
			CREATE TABLE comades (
				fecha   DATE          NULL DEFAULT NULL,
				zonares VARCHAR(8)    NULL DEFAULT NULL,
				activo  CHAR(1)   NOT NULL DEFAULT "S",
				descrip CHAR(40)      NULL DEFAULT NULL,
				desde   DATE          NULL DEFAULT NULL,
				hasta   DATE          NULL DEFAULT NULL,
				hdesde  TIME          NULL DEFAULT NULL,
				hhasta  TIME          NULL DEFAULT NULL,
				porcent DECIMAL(10,2) NULL DEFAULT "0.00",
				id      INT(11)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX fecha (fecha)
			)
			COMMENT="Descuento por hora"
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		$campos = $this->db->list_fields('comandas');
		if(!in_array('zonares',   $campos)) $this->db->query('ALTER TABLE comandas ADD COLUMN zonares    VARCHAR(8) NULL DEFAULT NULL ');
		if(!in_array('mesa',      $campos)) $this->db->query('ALTER TABLE comandas ADD COLUMN mesa       VARCHAR(4) NULL DEFAULT NULL ');
		if(!in_array('id_sitems', $campos)) $this->db->query('ALTER TABLE comandas ADD COLUMN id_sitems  INT(11)    NULL DEFAULT "0" AFTER id_sfac');

		if (!$this->db->table_exists('listai')) {
			$mSQL='
			CREATE TABLE listai (
				numero  VARCHAR(8)  NOT NULL DEFAULT "",
				titulo  VARCHAR(50) NOT NULL DEFAULT "",
				fecha   DATE            NULL DEFAULT NULL,
				totals  DECIMAL(12,2)   NULL DEFAULT NULL,
				iva     DECIMAL(12,2)   NULL DEFAULT NULL,
				totalg  DECIMAL(12,2)   NULL DEFAULT NULL,
				observa TEXT            NULL DEFAULT NULL,
				peso    DECIMAL(12,2)   NULL DEFAULT NULL,
				vence   DATE            NULL DEFAULT NULL,
				usuario CHAR(12)        NULL DEFAULT NULL,
				id      INT(11)     NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX numero (numero)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('itlistai')) {
			$mSQL='
			CREATE TABLE itlistai (
				numero    VARCHAR(8)        NULL DEFAULT NULL,
				codigo    VARCHAR(15)       NULL DEFAULT NULL,
				descrip   VARCHAR(40)       NULL DEFAULT NULL,
				cantidad  DECIMAL(10,3)     NULL DEFAULT NULL,
				porcent   DECIMAL(12,3) NOT NULL DEFAULT "0.000" COMMENT "Porcentaje o valor adicional",
				id        INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX numero (numero, codigo)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}
		
		//$this->db->query('ALTER TABLE comandas CHANGE COLUMN mesa mesa VARCHAR(10) AFTER zonares');

	}
}
/*
	1- Estadisticas de productos 
	2- Division de cuentas       **** LISTO      
	3- No dejar mesas abiertas 
	4- Bloquear Mesas            **** LISTO
	5- Consulta de Precios
	6- Separar zonas             
	6- Ordenar Grupos            **** LISTO
*/
