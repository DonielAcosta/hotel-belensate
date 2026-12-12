<?php
class Tablero extends Controller {
	var $cant;
	var $maxval  = 0;
	var $maxvalc = 0;

	function __constuct(){
		parent::__constuct();
		$this->cant=10;
	}
	
	function index(){
		$this->load->library('rapyd');
		$this->session->set_userdata('panel', $this->uri->segment(3));
		$data['title']  = 'TABLERO '.date('d/m/Y');
		if ($this->datasis->login()) $data['title']  = 'Tablero '.date('d/m/Y');

		$salida = '
		<marquee width="100%" direction="left" height="20px"><div id="marquez"></div></marquee>
		<table width="100%">
			<tr>
				<td width="800"  valign="top"><div id="pdia" name="pdia"></div></td>
				<td valign="top"><div id="pmes" name="pmes"></div></td>
			</tr><tr>
				<td><div id="ping" name="ping"></div></td>
			</tr>
		</table>
		';
		$script = '
<script>
$(function(){
	var i = busca(0);
});
setInterval("busca()",24000);
function busca(m){
	$.post("'.site_url('tablero/rotativo').'",function(data){ $("#pdia").html(data); });
	$.post("'.site_url('tablero/facturames').'",function(data){ $("#pmes").html(data); });
	$.post("'.site_url('tablero/marquez').'",
		function(data){ 
			if ( data != "N"){
				$("#marquez").html(data); 
			}
		});
	return m+1;
}

</script>
		';


		$data["head"]    = $this->rapyd->get_head().script("jquery.js").$script;
		$data['content'] = $salida;
		//$data['script']  = $script;
		$this->load->view('view_ventanas', $data);
	}

	function rotativo(){
		$table = $this->datasis->dameareg("SELECT * FROM tableros WHERE tablero='01' ORDER BY id");
		$metodo1 = '';
		$metodo  = 'xxxx';
		foreach( $table as $tt ){
			if ($metodo1 == '') $metodo1 = $tt['nombre']; //Guarda el primero
			if ($metodo  == ''){ 
				$metodo  = $tt['nombre'];
				$this->db->query('UPDATE tableros SET turno=0 WHERE tablero="01"');
				$this->db->where('id',$tt['id']);
				$this->db->update('tableros',array('turno'=>1));
				break;
			}
			if ($tt['turno'] > 0 ){
				$this->db->where('id',$tt['id']);
				$this->db->update('tableros',array('turno'=>0));
				$metodo = '';
			}
		}
		if ( $metodo == 'xxxx' ) $metodo = '';
		if ( $metodo == '' ){ 
			$metodo = $metodo1;
			$this->db->query('UPDATE tableros SET turno=0 WHERE tablero="01"');
			$this->db->where('nombre',$metodo);
			$this->db->where('tablero','01');
			$this->db->update('tableros',array('turno'=>1));
		}
		
		echo $this->$metodo();
	}

	function marquez(){
		if ( $this->datasis->dameval('SELECT COUNT(*) FROM tableros WHERE tablero="01" AND turno=id') == 0 ){
			echo 'N';
			return;
		}
		$this->load->library('rapyd');
		$mSQL="
		SELECT monto, sum(unidades) unidades, sum(meta) meta, sum(comp) comp, sum(auto) auto,  sum(fact) fact  
		FROM (
			SELECT c.zona, d.nombre, sum(a.tota) monto, sum(cana) unidades, round(e.cantidad/21,0) meta,
				sum(cana*( b.autoriza='C' )) comp, sum(cana*( b.autoriza='S' )) auto,  0 fact  
			FROM itpfac a 
			JOIN pfac   b ON a.numa = b.numero
			JOIN scli   c ON b.cod_cli = c.cliente
			JOIN zona   d ON c.zona = d.codigo
			LEFT JOIN metzona e ON c.zona = e.zona AND e.mes = YEAR(curdate())*100+month(curdate()) 
			WHERE b.fecha = curdate() AND (b.factura='' OR b.factura IS NULL )
			UNION ALL
			SELECT c.zona, d.nombre, 0 monto, 0 unidades, 0 meta, 0 comp, 0 auto, sum(cana*if(a.tipoa='F',1,-1))  fact  
			FROM sitems  a 
			JOIN sfac    b ON a.numa = b.numero AND a.tipoa=b.tipo_doc
			JOIN scli    c ON b.cod_cli = c.cliente
			JOIN zona    d ON c.zona = d.codigo
			WHERE b.tipo_doc IN ('F','D') AND a.fecha = curdate()
		) meco
		ORDER BY fact DESC
		";
		$tota = $this->datasis->damereg($mSQL);
		$salida = 'Monto: '.nformat($tota['monto']).' Pedidos:'.nformat($tota['unidades']).' Meta: '.nformat($tota['meta']).' Comprometido: '.nformat($tota['comp']).' Autorizado: '.nformat($tota['auto']).' Facturado:'.nformat($tota['fact']);  
		echo $salida;
	}
	
	function facturames(){
		$this->load->library('rapyd');
		$salida = '';

		$mSQL="SELECT sum(cantidad) ccc FROM metzona WHERE mes = EXTRACT(YEAR_MONTH FROM curdate())";
		$metato = $this->datasis->dameval($mSQL);

		$mSQL="
		SELECT a.fecha, sum(a.tota*if(a.tipoa='F',1,-1)) monto, sum(cana*if(a.tipoa='F',1,-1)) unidades
		FROM sitems a 
		WHERE month(a.fecha) = month(curdate()) AND year(a.fecha)=year(curdate())
		AND a.tipoa <> 'X'
		GROUP BY a.fecha ";
		$_query = $this->db->query($mSQL);
		if($_query->num_rows() > 0){
			$salida = '<table style="width:100%;border:1px solid grey;border-collapse:collapse;padding:0px;font-size:10pt;">';
			$salida .= '<caption>Ventas Diarias por mes</caption>';
			$salida .= '<tr style="background:#1A1A1A;color:#DAF5FE;"><th>Dia</th><th>Monto*1000</th><th>Unidades</th><th>Meta</th></tr>';
			$tmonto = 0;
			$tuni   = 0;
			$tmeta  = $metato;
			$i = 0;
			foreach($_query->result() as $_row){
				if ( ($i/2) == intval($i/2))
					$salida .= '<tr>';
				else
					$salida .= '<tr style="background:#F6F6FD;">';

				$salida .= '<td>'.dbdate_to_human($_row->fecha).'</td><td style="text-align:right">'.nformat($_row->monto/1000,0).'</td><td style="text-align:right">'.nformat($_row->unidades,0).'</td><td style="text-align:right">'.nformat($tmeta-$_row->unidades,0).'</td></tr>';
				$tmonto += $_row->monto;
				$tuni   += $_row->unidades;
				$tmeta  -= $_row->unidades;
				$i++;
			}
			$salida .= '<tr style="background:#1A1A1A;color:#DAF5FE;"><td>Totales</td><td style="text-align:right"><b>'.nformat($tmonto/1000,0).'</b></td><td style="text-align:right"><b>'.nformat($tuni,0).'</b></td><td style="text-align:right"><b>'.nformat($tmeta,0).'</b></td></tr>';
			$salida .= '<tr style="background:#64FC0E;text-align:center;font-size:18pt;"><td colspan="5"><b>Logro '.nformat($metato-$tmeta,0).'/'.nformat($metato,0).'</b></td></tr>';
			$salida .= '<tr style="background:#64FC0E;text-align:center;font-size:18pt;"><td colspan="5"><b>Por Alcanzar '.nformat($tmeta, 0).'</b></td></tr>';
			if ($metato > 0){
				$salida .= '<tr style="background:#F8F8DA;text-align:center;font-size:18pt;"><td colspan="5"><b>Cumplido '.nformat(100-(100*$tmeta/$metato),2).'%</b></td></tr>';
			}else{
				$salida .= '<tr style="background:#FC0E0E;text-align:center;font-size:18pt;"><td colspan="5"><b>Cumplido 0.00%</b></td></tr>';
			}

			$salida .= "</table>\n";
		}
		echo $salida;
	}

	function facturadia(){
		$this->load->library('rapyd');
		$salida = '';
		$mSQL="
		SELECT 
		zona, nombre, monto, sum(unidades) unidades, sum(meta) meta, sum(comp) comp, sum(auto) auto,  sum(fact) fact  
		FROM (
			SELECT c.zona, d.nombre, sum(a.tota) monto, sum(cana) unidades, round(e.cantidad/21,0)               meta,
				sum(cana*( b.autoriza='C' )) comp, sum(cana*( b.autoriza='S' )) auto,  0 fact  
			FROM itpfac a 
			JOIN pfac   b ON a.numa = b.numero
			JOIN scli   c ON b.cod_cli = c.cliente
			JOIN zona   d ON c.zona = d.codigo
			LEFT JOIN metzona e ON c.zona = e.zona AND e.mes = YEAR(curdate())*100+month(curdate()) 
			WHERE b.fecha = curdate() AND (b.factura='' OR b.factura IS NULL )
			GROUP BY c.zona
			UNION ALL
			SELECT c.zona, d.nombre, 0 monto, 0 unidades, 0 meta, 0 comp, 0 auto, sum(cana*if(a.tipoa='F',1,-1))  fact  
			FROM sitems  a 
			JOIN sfac    b ON a.numa = b.numero AND a.tipoa=b.tipo_doc
			JOIN scli    c ON b.cod_cli = c.cliente
			JOIN zona    d ON c.zona = d.codigo
			WHERE b.tipo_doc IN ('F','D') AND a.fecha = curdate()
			GROUP BY zona
		) meco
		GROUP BY zona
		ORDER BY fact DESC
		";
		$this->tabula($mSQL,'GESTION DEL DIA POR ZONA');
	}

	function facturazona(){
		$mSQL="
		SELECT 
		zona, nombre, monto, sum(unidades) unidades, sum(meta) meta, sum(comp) comp, sum(auto) auto,  sum(fact) fact  
		FROM (
			SELECT c.zona, d.nombre, sum(a.tota) monto, sum(cana) unidades, round(e.cantidad/21,0)               meta,
				sum(cana*( b.autoriza='C' )) comp, sum(cana*( b.autoriza='S')) auto,  0 fact  
			FROM itpfac a 
			JOIN pfac   b ON a.numa = b.numero
			JOIN scli   c ON b.cod_cli = c.cliente
			JOIN zona   d ON c.zona = d.codigo
			JOIN metzona e ON c.zona = e.zona AND e.mes = YEAR(curdate())*100+month(curdate()) 
			WHERE b.fecha = curdate()  AND (b.factura='' OR b.factura IS NULL )
			GROUP BY c.zona
			UNION ALL
			SELECT c.zona, d.nombre, 0 monto, 0 unidades, 0 meta, 0 comp, 0 auto, sum(cana*if(a.tipoa='F',1,-1))  fact  
			FROM sitems  a 
			JOIN sfac    b ON a.numa = b.numero AND a.tipoa=b.tipo_doc
			JOIN scli    c ON b.cod_cli = c.cliente
			JOIN zona    d ON c.zona = d.codigo
			WHERE b.tipo_doc IN ('F','D') AND a.fecha = curdate()
			GROUP BY c.zona
		) meco
		GROUP BY nombre
		ORDER BY nombre 
		";
		$this->tabula($mSQL,'GESTION DEL DIA ORDENADO POR ZONA');
	}

	function facturaciud(){
		$mSQL="
			SELECT zona,  nombre, monto, sum(unidades) unidades, sum(meta) meta, sum(comp) comp, sum(auto) auto,  sum(fact) fact  
			FROM (
				SELECT c.zona, c.ciudad1 nombre, sum(a.tota) monto, sum(cana) unidades, round(e.cantidad/21,0)               meta,
					sum(cana*( b.autoriza='C')) comp, sum(cana*( b.autoriza='S')) auto,  0 fact  
				FROM itpfac a 
				JOIN pfac   b ON a.numa = b.numero
				JOIN scli   c ON b.cod_cli = c.cliente
				JOIN zona   d ON c.zona = d.codigo
				LEFT JOIN metzona e ON c.zona = e.zona AND e.mes = YEAR(curdate())*100+month(curdate()) 
				WHERE b.fecha = curdate() AND (b.factura='' OR b.factura IS NULL )
				GROUP BY c.ciudad1
				UNION ALL
				SELECT c.zona, c.ciudad1 nombre, 0 monto, 0 unidades, 0 meta, 0 comp, 0 auto, sum(cana*if(a.tipoa='F',1,-1)) fact  
				FROM sitems  a 
				JOIN sfac    b ON a.numa = b.numero AND a.tipoa=b.tipo_doc
				JOIN scli    c ON b.cod_cli = c.cliente
				JOIN zona    d ON c.zona = d.codigo
				WHERE b.tipo_doc IN ('F','D') AND a.fecha = curdate()
				GROUP BY ciudad1
			) meco
			GROUP BY nombre
			ORDER BY fact  desc
			";
		$this->tabula($mSQL,'GESTION DEL DIA POR CIUDAD, LAS 30 MEJORES');
	}

	function facturaprod(){
		$mSQL="
			SELECT zona,  MID(nombre,1,30) nombre, monto, sum(unidades) unidades, sum(meta) meta, sum(comp) comp, sum(auto) auto,  sum(fact) fact  
			FROM (
				SELECT a.codigoa zona, a.desca nombre, sum(a.tota) monto, sum(cana) unidades, 0 meta,
					sum(cana*( b.autoriza='C')) comp, sum(cana*( b.autoriza='S')) auto,  0 fact  
				FROM itpfac a 
				JOIN pfac   b ON a.numa = b.numero
				WHERE b.fecha = curdate() AND (b.factura='' OR b.factura IS NULL )
				GROUP BY a.codigoa
				UNION ALL
				SELECT a.codigoa, a.desca nombre, 0 monto, 0 unidades, 0 meta, 0 comp, 0 auto, sum(cana*if(a.tipoa='F',1,-1)) fact  
				FROM sitems  a 
				JOIN sfac    b ON a.numa = b.numero AND a.tipoa=b.tipo_doc
				WHERE b.tipo_doc IN ('F','D') AND a.fecha = curdate()
				GROUP BY codigoa
			) meco
			GROUP BY nombre
			ORDER BY fact  desc
			";
		$this->tabula($mSQL,'GESTION DEL DIA POR PRODUCTO, LOS 30 MEJORES');
	}

	function facturaprov(){
		$mSQL="
			SELECT zona,  nombre, monto, sum(unidades) unidades, sum(meta) meta, sum(comp) comp, sum(auto) auto,  sum(fact) fact  
			FROM (
				SELECT d.proveed zona, mid(d.nombre,1,30) nombre, sum(a.tota) monto, sum(cana) unidades, 0 meta,
					sum(cana*( b.autoriza='C')) comp, sum(cana*( b.autoriza='S')) auto,  0 fact  
				FROM itpfac a 
				JOIN pfac   b ON a.numa = b.numero
				JOIN sinv   c ON a.codigoa=c.codigo
				JOIN sprv   d ON c.prov1 = d.proveed
				WHERE b.fecha = curdate() AND (b.factura='' OR b.factura IS NULL )
				GROUP BY d.proveed
				UNION ALL
				SELECT d.proveed, mid(d.nombre,1,30) nombre, 0 monto, 0 unidades, 0 meta, 0 comp, 0 auto, sum(cana*if(a.tipoa='F',1,-1)) fact  
				FROM sitems  a 
				JOIN sfac    b ON a.numa = b.numero AND a.tipoa=b.tipo_doc
				JOIN sinv    c ON a.codigoa=c.codigo
				JOIN sprv    d ON c.prov1 = d.proveed
				WHERE b.tipo_doc IN ('F','D') AND a.fecha = curdate()
				GROUP BY d.proveed
			) meco
			GROUP BY nombre
			ORDER BY fact  desc
			";
		$this->tabula($mSQL,'GESTION DEL DIA POR PROVEEDOR, LOS 30 MEJORES');
	}

	function facturacli(){
		$mSQL="
			SELECT zona,  nombre, monto, sum(unidades) unidades, sum(meta) meta, sum(comp) comp, sum(auto) auto,  sum(fact) fact  
			FROM (
				SELECT d.proveed zona, mid(d.nombre,1,30) nombre, sum(a.tota) monto, sum(cana) unidades, 0 meta,
					sum(cana*( b.autoriza='C')) comp, sum(cana*( b.autoriza='S')) auto,  0 fact  
				FROM itpfac a 
				JOIN pfac   b ON a.numa = b.numero
				JOIN sinv   c ON a.codigoa=c.codigo
				JOIN sprv   d ON c.prov1 = d.proveed
				WHERE b.fecha = curdate() AND (b.factura='' OR b.factura IS NULL )
				GROUP BY d.proveed
				UNION ALL
				SELECT d.proveed, mid(d.nombre,1,30) nombre, 0 monto, 0 unidades, 0 meta, 0 comp, 0 auto, sum(cana*if(a.tipoa='F',1,-1)) fact  
				FROM sitems  a 
				JOIN sfac    b ON a.numa = b.numero AND a.tipoa=b.tipo_doc
				JOIN sinv    c ON a.codigoa=c.codigo
				JOIN sprv    d ON c.prov1 = d.proveed
				WHERE b.tipo_doc IN ('F','D') AND a.fecha = curdate()
				GROUP BY d.proveed
			) meco
			GROUP BY nombre
			ORDER BY fact  desc
			";
		$this->tabula($mSQL,'CREDITO POR CLIENTE');
	}

	function anual(){
		$this->load->library('Graphsvg');
		$this->load->helper('date');
		$anio = date('Y');
		$settings = array(
			'back_colour'            => '#FFF',    'stroke_colour'      => '#FFF',
			'back_stroke_width'      => 0,         'back_stroke_colour' => '#eee',
			'axis_colour'            => '#784016', 'axis_overlap'       => 2,
			'axis_font'              => 'Georgia', 'axis_font_size'     => 11,
			'grid_colour'            => '#F5E1AA', 'label_colour'       => '#000',
			'pad_right'              => 5,         'pad_left'           => 0,
			'pad_top'                => 20,
			'fill_under'             => array(false, false,false,false),
			'legend_entries'         => array('Unidades','Vendido','Cobrado'),
			'legend_position'        => 'top left -25 -42',
			'legend_round'           => 0,  'legend_stroke_width'    => 0,
			'legend_shadow_opacity'  => 0,  'legend_title'           => '',
			'legend_stroke_width'    => 0,  'legend_shadow_opacity'  => 0,
			'legend_columns'         => 4,  'line_dataset'           => 2,
			'axis_text_angle_h'      => -45, 'axis_text_angle_v'      => 0,
			'guideline_colour'       => '#784016',
			'grid_subdivision_dash'  => '0',
			'grid_dash_h'            => '8,5',
			'grid_dash_v'            => '0',
			'grid_straight'          => true,
			'axis_text_colour'       => '#000',
			'axis_text_space'        => 10,
			'division_size'          => 5,
			'show_grid_v'            => false,
			'graph_title'            => ' ',
			'graph_title_font_weight'=> 'bold',
			'graph_title_colour'     => '#143457',
			'graph_title_font_size'  => 18,
			'marker_size'            => 6,
			'marker_type'            => array('square','circle','triangle','x'),
			'line_dash'              => array('18,6', '12,6','6,6','1,90000'),
			'label_font_size'        => 13,
			'label_v'                => 'Ventas Bs.',
			'label_colour_v'         => array('#930', '#390'),
			'link_target'            => '_top',
		);

		$values=$values2=$values3=$values4=$values5=$values6=$values7=$values8=$values9=$values10=$links=array();
		$data=$this->_anual(date('Y').'0101',date('Ymd'));
		if(count($data)>0){
			$om  = 1; while($this->maxval/$om>100)  $om = $om*10;
			$om1 = 1; while($this->maxvalc/$om1>100) $om1 = $om1*10;
			foreach($data as $ind => $arr){
				$label = ' '.$arr['mes'];
				$values[0][$label] = $arr['contado']/$om1;
				$values[1][$label] = $arr['credito']/$om;
				$values[2][$label] = $arr['cobrado']/$om;

				$values2[$label]  = ($arr['subtotal']>0)? $arr['subtotal']:0;
				$values3[$label]  = $arr['clientes'];
				$values4[$label]  = $arr['numfac'];
				$values5[$label]  = $arr['ncod'];
				$values6[$label]  = $arr['ngru'];
				$values7[$label]  = $arr['nlin'];
				$values8[$label]  = $arr['ndpt'];
				$values9[$label]  = $arr['totalcana'];
				$values10[$label] = $arr['devolu'];

				$links[$label] = site_url('/ventas/mensuales/index/'.$arr['mes']."/$anio");
			}

			if($om>1){
				$settings['label_v'] = 'Ventas  x'.nformat($om,0).' Bs.';
			}
		}

		$graph = $this->graphsvg->instance(800,400,$settings);
		$graph->colours = array(
				array('#6bc575:0.5','#6bc575:0.5'),
				array('#9466A3:0.5','#9466A3:0.5'),
				array('#6a8ef0:0.5','#6a8ef0:0.5'),
				array('#000000:0.5','#000000:0.5')
			);
		if(count($values)>0){ $graph->Values($values); }
		$graph->links($links);
		echo 'VENTAS Y COBRANZA POR MES'.$graph->Fetch('GroupedBarGraph', false);
		
	}


	function _anual($fechai,$fechaf){
		$this->load->library('rapyd');
		$maxval   = 0;
		$totalven = $this->datasis->dameval("SELECT SUM(totals*IF(tipo_doc='D',-1,1)) AS v FROM sfac WHERE tipo_doc<>'X' AND referen<>'P' AND fecha>='${fechai}' AND fecha<='${fechaf}'");

		$mSQL_1="SELECT DATE_FORMAT(fecha,'%m')AS mes,
		SUM(totals*IF(tipo_doc='D',-1,1)) AS subtotal,
		SUM(iva*IF(tipo_doc='D',-1,1)) AS impuesto,
		SUM(totalg*(referen IN ('E','M'))*IF(tipo_doc='D',-1,1)) AS contado,
		SUM(totalg*(referen NOT IN ('E','M'))*IF(tipo_doc='D',-1,1)) AS credito,
		SUM(tipo_doc='F') AS numfac, COUNT(DISTINCT IF(tipo_doc='F',cod_cli,NULL)) AS clientes,
		AVG(renglones) AS renglones, AVG(totalcana) AS totalcana, SUM(tipo_doc='D') AS devolu,
		AVG(totals) AS promonto
		FROM sfac WHERE tipo_doc<>'X' AND referen<>'P' AND fecha>='${fechai}' AND fecha<='${fechaf}'
		GROUP BY mes
		ORDER BY mes";

		$mSQL_2="SELECT DATE_FORMAT(fecha,'%m') AS mes, SUM(monto) AS cobrado
		FROM sfpa WHERE tipo_doc<>'X' AND fecha>='${fechai}' AND fecha<='${fechaf}' AND tipo_doc IN ('AB','AN')
		GROUP BY mes
		ORDER BY mes";
		$DB2 = $this->load->database('default', TRUE);

		$mSQL_3="SELECT DATE_FORMAT(a.fecha,'%m') AS mes,
		COUNT(DISTINCT b.codigo)  AS ncod,
		COUNT(DISTINCT c.grupo)   AS ngru,
		COUNT(DISTINCT d.linea)   AS nlin,
		COUNT(DISTINCT e.depto)   AS ndpt
		FROM sitems AS a
		JOIN sinv   AS b ON a.codigoa=b.codigo
		JOIN grup   AS c ON b.grupo=c.grupo
		JOIN line   AS d ON c.linea=d.linea
		JOIN dpto   AS e ON d.depto=e.depto
		WHERE a.tipoa='F' AND a.numa NOT LIKE '\_%' AND a.fecha>='${fechai}' AND a.fecha<='${fechaf}'
		GROUP BY mes
		ORDER BY mes";
		$DB3 = $this->load->database('default', TRUE);

		$query_1=$this->db->query($mSQL_1);
		$query_2=$DB2->query($mSQL_2);
		$query_3=$DB2->query($mSQL_3);

		$i_1=$i_2=0;
		$data=$comodin=array();
		$cant_1=$query_1->num_rows();
		$cant_2=$query_2->num_rows();
		if($cant_1>0 || $cant_2>0){
			$row_1 = $query_1->first_row('array');
			$row_2 = $query_2->first_row('array');
			$row_3 = $query_3->first_row('array');
			if($cant_1==0) $row_1['mes']=13;
			if($cant_2==0) $row_2['mes']=13;

			while($i_1<$cant_1 || $i_2<$cant_2){
				if($row_1['mes']==$row_2['mes']){//Meses con ventas y cobranzas
					$comodin['mes']        = $row_1['mes'];
					//$comodin['fecha']      =$row_1['fecha'];
					$comodin['subtotal']   =$row_1['subtotal'];
					$comodin['impuesto']   =$row_1['impuesto'];
					$comodin['contado']    =$row_1['contado'];
					$comodin['credito']    =$row_1['credito'];
					$comodin['cobrado']    =$row_2['cobrado'];
					$comodin['numfac']     =$row_1['numfac'];
					$comodin['clientes']   =$row_1['clientes'];
					$comodin['renglones']  =$row_1['renglones'];
					$comodin['ncod']       =$row_3['ncod'];
					$comodin['ngru']       =$row_3['ngru'];
					$comodin['nlin']       =$row_3['nlin'];
					$comodin['ndpt']       =$row_3['ndpt'];
					$comodin['totalcana']  =$row_1['totalcana'];
					$comodin['devolu']     =$row_1['devolu'];
					$comodin['porcentaje'] =($totalven!=0)? round($row_1['subtotal']*100/$totalven,2):0;
					$row_1 = $query_1->next_row('array');
					$row_2 = $query_2->next_row('array');
					$row_3 = $query_3->next_row('array');
					if($comodin['mes']==$row_2['mes']) $row_2['mes']=13;
					if($comodin['mes']==$row_1['mes']) $row_1['mes']=13;
					$i_1++;
					$i_2++;
				}elseif($row_1['mes'] > $row_2['mes']){ //Meses con solo cobranzas
					$comodin['mes']        =$row_2['mes'];
					//$comodin['fecha']      =$row_2['fecha'];
					$comodin['subtotal']   =0;
					$comodin['impuesto']   =0;
					$comodin['contado']    =0;
					$comodin['credito']    =0;
					$comodin['cobrado']    =$row_2['cobrado'];
					$comodin['numfac']     =0;
					$comodin['clientes']   =0;
					$comodin['renglones']  =0;
					$comodin['ncod']       =0;
					$comodin['ngru']       =0;
					$comodin['nlin']       =0;
					$comodin['ndpt']       =0;
					$comodin['totalcana']  =0;
					$comodin['devolu']     =0;
					$comodin['porcentaje'] =0;
					$row_2 = $query_2->next_row('array');
					if($comodin['mes']==$row_2['mes']) $row_2['mes']=13;
					$i_2++;
				}else{                                //Meses con solo ventas
					$comodin['mes']        = $row_1['mes'];
					//$comodin['fecha']      =$row_1['fecha'];
					$comodin['subtotal']   =$row_1['subtotal'];
					$comodin['impuesto']   =$row_1['impuesto'];
					$comodin['contado']    =$row_1['contado'];
					$comodin['credito']    =$row_1['credito'];
					$comodin['cobrado']    =0;
					$comodin['numfac']     =$row_1['numfac'];
					$comodin['clientes']   =$row_1['clientes'];
					$comodin['renglones']  =$row_1['renglones'];
					$comodin['ncod']       =$row_3['ncod'];
					$comodin['ngru']       =$row_3['ngru'];
					$comodin['nlin']       =$row_3['nlin'];
					$comodin['ndpt']       =$row_3['ndpt'];
					$comodin['totalcana']  =$row_1['totalcana'];
					$comodin['devolu']     =$row_1['devolu'];
					$comodin['porcentaje'] =($totalven!=0)? round($row_1['subtotal']*100/$totalven,2):0;
					$row_1 = $query_1->next_row('array');
					$row_3 = $query_3->next_row('array');
					if($comodin['mes']==$row_1['mes']) $row_1['mes']=13;
					$i_1++;
				}
				if($comodin['contado'] > $maxval) $maxval=$comodin['contado'];
				if($comodin['credito'] > $maxval) $maxval=$comodin['credito'];
				if($comodin['cobrado'] > $maxval) $maxval=$comodin['cobrado'];

				$data[]=$comodin;
				if(count($data)>=13) break;
			}
		}
		$this->maxval=$maxval;
		return($data);
	}

	function mensual(){
		$this->load->library('Graphsvg');
		$this->load->helper('date');
		$anio = date('Y');
		$mes  = date('m');

		$fechai = date("Y-m-d", mktime(0, 0, 0, date('m'),1 ,date("Y")));
		$fechaf = date("Y-m-d", mktime(0, 0, 0, date('m')+1,0,date("Y")));
	
		$settings = array(
			'back_colour'            => '#FFF',
			'stroke_colour'          => '#FFF',
			'back_stroke_width'      => 0,
			'back_stroke_colour'     => '#eee',
			'axis_colour'            => '#784016',
			'axis_overlap'           => 2,
			'axis_font'              => 'Georgia', 
			'axis_font_size'         => 11,
			'grid_colour'            => '#F5E1AA', 
			'label_colour'           => '#000',
			'pad_right'              => 5,
			'pad_left'               => 0,
			'pad_top'                => 20,
			'fill_under'             => array(false, false,false,false),
			'legend_entries'         => array('Unidades','Vendido','Cobrado'),
			'legend_position'        => 'top left -25 -42',
			'legend_round'           => 0,
			'legend_stroke_width'    => 0,
			'legend_shadow_opacity'  => 0,
			'legend_title'           => '',
			'legend_stroke_width'    => 0,
			'legend_shadow_opacity'  => 0,
			'legend_columns'         => 4,
			'line_dataset'           => 2,
			'axis_text_angle_h'      => -45,
			'axis_text_angle_v'      => 0,
			'guideline_colour'       => '#784016',
			'grid_subdivision_dash'  => '0',
			'grid_dash_h'            => '8,5',
			'grid_dash_v'            => '0',
			'grid_straight'          => true,
			'axis_text_colour'       => '#000',
			'axis_text_space'        => 10,
			'division_size'          => 5,
			'show_grid_v'            => false,
			'graph_title'            => 'VENTAS Y COBRANZAS POR DIA',
			'graph_title_font_weight'=> 'bold',
			'graph_title_colour'     => '#143457',
			'graph_title_font_size'  => 18,
			'marker_size'            => 3,
			'marker_type'            => array('square','circle','triangle','x'),
			'line_dash'              => array('18,6', '12,6','6,6','1,90000'),
			'label_font_size'        => 13,
			'label_v'                => 'Ventas Bs.',
			'label_colour_v'         => array('#930', '#390'),
			'link_target'            => '_top',
			//'label_h'                => 'Meses'
			//'show_grid' => false
		);

		$values = $values2 = $values3 = $values4 = $links = array();
		$data=$this->_mensual($fechai,$fechaf);
		if(count($data)>0){
			$om=1;  while($this->maxval/$om>100) $om=$om*10;
			$om1=1; while($this->maxvalc/$om1>100) $om1=$om1*10;
			foreach($data as $ind => $arr){
				$label = ' '.$arr['dia'];
				$values[0][$label] = $arr['contado']/$om1;
				$values[1][$label] = $arr['credito']/$om;
				$values[2][$label] = $arr['cobrado']/$om;

				$values2[$label] = ($arr['subtotal']>0)? $arr['subtotal']:0;
				$values3[$label] = $arr['clientes'];
				$values4[$label] = $arr['numfac'];
			}

			if($om>1){
				$settings['label_v'] = 'Ventas  x'.nformat($om,0).' Bs.';
			}
		}

		$graph = $this->graphsvg->instance(800,450,$settings);
		$graph->colours = array(
				array('#6bc575:0.5','#6bc575:0.5'),
				array('#9466A3:0.5','#9466A3:0.5'),
				array('#6a8ef0:0.5','#6a8ef0:0.5'),
				array('#000000:0.5','#000000:0.5')
			);
		if(count($values)>0){ $graph->Values($values); }
		$graph->links($links);
		echo $graph->Fetch('GroupedBarGraph', false);

	}

	function _mensual($fechai,$fechaf){
		$this->load->library('rapyd');
		$maxval   = 0;
		$maxvalc  = 0;
		$totalven = $this->datasis->dameval("SELECT SUM(totals*IF(tipo_doc='D',-1,1)) AS v FROM sfac WHERE tipo_doc<>'X' AND referen<>'P' AND fecha>='${fechai}' AND fecha<='${fechaf}'");

		$mSQL_1="SELECT fecha, DATE_FORMAT(fecha,'%d') AS dia,
		SUM(totals*IF(tipo_doc='D',-1,1)) AS subtotal,
		SUM(iva*IF(tipo_doc='D',-1,1)) AS impuesto,
		SUM(totalg*(referen IN ('E','M'))*IF(tipo_doc='D',-1,1)) AS contado1,
		SUM((SELECT round(SUM(sitems.cana),0) cana FROM sitems WHERE sitems.transac=sfac.transac) ) contado,
		SUM(totalg*(referen NOT IN ('E','M'))*IF(tipo_doc='D',-1,1)) AS credito,
		SUM(totalg*IF(tipo_doc='D', -1, 1))/COUNT(*)AS porcentaje,
		SUM(tipo_doc='F') AS numfac, COUNT(DISTINCT cod_cli) AS clientes, AVG(renglones) AS renglones
		FROM sfac WHERE tipo_doc<>'X' AND referen<>'P' AND fecha>='${fechai}' AND fecha<='${fechaf}'
		GROUP BY fecha";

		$mSQL_2="
		SELECT fecha, DATE_FORMAT(fecha,'%d') AS dia , SUM(monto) AS cobrado 
		FROM sfpa
		WHERE tipo_doc<>'X' AND fecha>='${fechai}' AND fecha<='${fechaf}' AND tipo_doc='AB'
		GROUP BY fecha ORDER BY fecha";

		$mSQL_3="
		SELECT a.fecha, DATE_FORMAT(a.fecha,'%d') AS dia , SUM(a.cana*if(a.tipoa='F',1,-1)) AS unidades 
		FROM sitems a JOIN sitems ON a.transac=b.transac AND a.numa=b.numero
		WHERE b.tipo_doc<>'X' AND b.fecha>='${fechai}' AND b.fecha<='${fechaf}' 
		GROUP BY fecha ORDER BY fecha";


		$DB2 = $this->load->database('default', TRUE);

		$query_1=$this->db->query($mSQL_1);
		$query_2=$DB2->query($mSQL_2);

		$i_1=$i_2=0;
		$data=$comodin=array();
		$cant_1=$query_1->num_rows();
		$cant_2=$query_2->num_rows();
		if ($cant_1> 0 or  $cant_2> 0)  {
			$row_1 = $query_1->first_row('array');
			$row_2 = $query_2->first_row('array');
			if($cant_1==0) $row_1['dia']=32;
			if($cant_2==0) $row_2['dia']=32;

			while($i_1<$cant_1 or $i_2<$cant_2){
				if ($row_1['dia']==$row_2['dia']){      //Dias con ventas y cobranzas
					$comodin['dia']        = $row_1['dia'];
					$comodin['fecha']      =$row_1['fecha'];
					$comodin['subtotal']   =$row_1['subtotal'];
					$comodin['impuesto']   =$row_1['impuesto'];
					$comodin['contado']    =$row_1['contado'];
					$comodin['credito']    =$row_1['credito'];
					$comodin['cobrado']    =$row_2['cobrado'];
					$comodin['numfac']     =$row_1['numfac'];
					$comodin['clientes']   =$row_1['clientes'];
					$comodin['renglones']  =$row_1['renglones'];
					$comodin['porcentaje'] =($totalven!=0)? round($row_1['subtotal']*100/$totalven,2):0;
					$row_1 = $query_1->next_row('array');
					$row_2 = $query_2->next_row('array');
					if($comodin['dia']==$row_2['dia']) $row_2['dia']=32;
					if($comodin['dia']==$row_1['dia']) $row_1['dia']=32;
					$i_1++;
					$i_2++;
				}elseif($row_1['dia'] > $row_2['dia'] ){ //Dias con solo cobranzas
					$comodin['dia']        = $row_2['dia'];
					$comodin['fecha']      =$row_2['fecha'];
					$comodin['subtotal']   =0;
					$comodin['impuesto']   =0;
					$comodin['contado']    =0;
					$comodin['credito']    =0;
					$comodin['cobrado']    =$row_2['cobrado'];
					$comodin['numfac']     =0;
					$comodin['clientes']   =0;
					$comodin['renglones']  =0;
					$comodin['porcentaje'] =0;
					$row_2 = $query_2->next_row('array');
					if($comodin['dia']==$row_2['dia']) $row_2['dia']=32;
					$i_2++;
				} else {                                 //Dias con solo ventas
					$comodin['dia']        = $row_1['dia'];
					$comodin['fecha']      =$row_1['fecha'];
					$comodin['subtotal']   =$row_1['subtotal'];
					$comodin['impuesto']   =$row_1['impuesto'];
					$comodin['contado']    =$row_1['contado'];
					$comodin['credito']    =$row_1['credito'];
					$comodin['cobrado']    =0;
					$comodin['numfac']     =$row_1['numfac'];
					$comodin['clientes']   =$row_1['clientes'];
					$comodin['renglones']  =$row_1['renglones'];
					$comodin['porcentaje'] =($totalven!=0)? round($row_1['subtotal']*100/$totalven,2):0;
					$row_1 = $query_1->next_row('array');
					if ($comodin['dia']==$row_1['dia']) $row_1['dia']=32;
					$i_1++;
				}
				if($comodin['contado'] > $maxvalc) $maxvalc=$comodin['contado'];
				if($comodin['credito'] > $maxval) $maxval=$comodin['credito'];
				if($comodin['cobrado'] > $maxval) $maxval=$comodin['cobrado'];
				$data[]=$comodin;
				if(count($data)>=32) break;
			}
		}
		$this->maxval=$maxval;
		$this->maxvalc=$maxvalc;
		return($data);
	}

	function __mensualu(){
		$mSQL_3="
		SELECT a.fecha, DATE_FORMAT(a.fecha,'%d') AS dia , SUM(a.cana*if(a.tipoa='F',1,-1)) AS unidades 
		FROM sitems a JOIN sitems ON a.transac=b.transac AND a.numa=b.numero
		WHERE b.tipo_doc<>'X' AND b.fecha>='${fechai}' AND b.fecha<='${fechaf}' 
		GROUP BY fecha ORDER BY fecha";
	}

	function tabula($mSQL,$titulo=''){
		$this->load->library('rapyd');
		$salida = '';

		$_query = $this->db->query($mSQL);
		if($_query->num_rows() > 0){
			$salida = '<table style="width:100%;border:1px solid grey;border-collapse:collapse;padding:0px;font-size:10pt;">';
			$salida .= '<caption>'.$titulo.'</caption>';
			$salida .= '<tr style="background:#E5E5E5;"><th>Zona</th><th>Monto</th><th>Meta</th><th>Pedido</th><th>%</th><th>Comp.</th><th>Autorizado</th><th>Facturado</th></tr>';
			$tmonto = 0;
			$tuni   = 0;
			$tcomp  = 0;
			$tauto  = 0;
			$tfact  = 0;
			$tmeta  = 0;

			$emonto = 0;
			$euni   = 0;
			$ecomp  = 0;
			$eauto  = 0;
			$efact  = 0;
			$emeta  = 0;

			$i      = 0;
			$exede  = 0;
			foreach($_query->result() as $_row){
				if ( $i < 30 ){
					if ( ($i/2) == intval($i/2))
						$salida .= '<tr>';
					else
						$salida .= '<tr style="background:#DCF5F4;">';
					$salida .= '
						<td>'.$_row->nombre.'</td>
						<td style="text-align:right">'.nformat($_row->monto).'</td>
						<td style="text-align:right">'.nformat($_row->meta,0).'</td>
						<td style="text-align:right">'.nformat($_row->unidades,0).'</td>';
					if ($_row->meta > 0)
						$salida .= '<td style="text-align:right">'.nformat($_row->unidades*100/$_row->meta,2).'</td>';
					else
						$salida .= '<td style="text-align:right">0</td>';
					$salida .= '
						<td style="text-align:right"><b>'.nformat($_row->comp,0).'</b></td>
						<td style="text-align:right"><b>'.nformat($_row->auto,0).'</b></td>
						<td style="text-align:right"><b>'.nformat($_row->fact,0).'</b></td>
						</tr>';
				} else {
					$emonto += $_row->monto;
					$euni   += $_row->unidades;
					$ecomp  += $_row->comp;
					$eauto  += $_row->auto;
					$efact  += $_row->fact;
					$emeta  += $_row->meta;
				}
				$tmonto += $_row->monto;
				$tuni   += $_row->unidades;
				$tcomp  += $_row->comp;
				$tauto  += $_row->auto;
				$tfact  += $_row->fact;
				$tmeta  += $_row->meta;

				$i++;
			}
			if ($emonto > 0 ){
			$salida .= '
			<tr style="background:#BFBFBF;">
				<td>Montos menores</td><td style="text-align:right"><b>'.nformat($emonto).'</b></td>
				<td style="text-align:right"><b>'.nformat($emeta,0).'</b></td>
				<td style="text-align:right"><b>'.nformat($euni,0).'</b></td>
				';
			}

			$salida .= '
			<tr style="background:#E5E5E5;">
				<td>Totales</td><td style="text-align:right"><b>'.nformat($tmonto).'</b></td>
				<td style="text-align:right"><b>'.nformat($tmeta,0).'</b></td>
				<td style="text-align:right"><b>'.nformat($tuni,0).'</b></td>
				';

			if ($tmeta > 0)
				$salida .= '<td style="text-align:right"><b>'.nformat($tuni*100/$tmeta,2).'</b></td>';
			else
				$salida .= '<td style="text-align:right"><b>0</b></td>';

				$salida .= '
				<td style="text-align:right"><b>'.nformat($tcomp,0).'</b></td>
				<td style="text-align:right"><b>'.nformat($tauto,0).'</b></td>
				<td style="text-align:right"><b>'.nformat($tfact,0).'</b></td>
				</tr>';
			$salida .= "</table>\n";
		}
		echo $salida;
	}

	function ingresos(){
		$this->load->library('rapyd');
		$salida = '';
		$mSQL="
		SELECT codbanc, a.banco, sum(monto*(tipo_op = 'NC')) monto, sum(monto*(fecha=curdate())*(tipo_op = 'NC')) hoy, sum(monto*(tipo_op = 'ND')) egresos
		FROM bmov a
		WHERE estampa = curdate() AND MID(a.banco,1,4) <> 'CAJA'
		GROUP BY codbanc";
		$_query = $this->db->query($mSQL);
		if($_query->num_rows() > 0){
			$salida = '<table style="width:100%;border:1px solid grey;border-collapse:collapse;padding:0px;font-size:10pt;">';
			$salida .= '<caption>Ingresos/Egresos a Bancos</caption>';
			$salida .= '<tr style="background:#E5E5E5;"><th>Cod</th><th>Banco</th><th>Monto</th><th>I. Hoy</th><th>Egresos</th></tr>';
			$tmonto   = 0;
			$thoy     = 0;
			$tegresos = 0;
			$i = 0;
			foreach($_query->result() as $_row){
				if ( ($i/2) == intval($i/2))
					$salida .= '<tr>';
				else
					$salida .= '<tr style="background:#E0FAE0;">';
				$salida .= '<td>'.$_row->codbanc.'</td><td>'.$_row->banco.'</td><td style="text-align:right">'.nformat($_row->monto).'</td><td style="text-align:right">'.nformat($_row->hoy).'</td><td style="text-align:right">'.nformat($_row->egresos).'</td></tr>';
				$tmonto   += $_row->monto;
				$thoy     += $_row->hoy;
				$tegresos += $_row->egresos;
				$i++;
			}
			$salida .= '<tr style="background:#E5E5E5;"><td colspan="2" style="text-align:right;"><b>Totales</b></td><td style="text-align:right"><b>'.nformat($tmonto).'</b></td><td style="text-align:right"><b>'.nformat($thoy).'</b></td><td style="text-align:right"><b>'.nformat($tegresos).'</b></td></tr>';
			$salida .= '<tr style="background:#E5E5E5;"><td colspan="3">&nbsp;</td><td style="text-align:right;"><b>Saldo:</b></td><td style="text-align:right"><b>'.nformat($tmonto-$tegresos).'</b></td></tr>';
			$salida .= "</table>\n";
		}
		echo $salida;
	}


	function ufactura(){
		$mSQL="SELECT fecha,nombre,totals FROM sfac ORDER BY fecha DESC LIMIT $this->cant ";
		$row=array();
		$query = $this->db->query($mSQL);
		foreach ($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}

	function ucompra() { //scst
		$mSQL="SELECT fecha,recep,numero,nombre,montonet,vence,credito FROM scst ORDER BY fecha DESC LIMIT $this->cant ";
		$row=array();
		$query= $this->db->query($mSQL);
		foreach($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}

	function ulogusu(){ //logusu
		$mSQL="SELECT usuario,fecha,hora,modulo FROM logusu ORDER BY fecha DESC LIMIT $this->cant ";
		$row=array();
		$query= $this->db->query($mSQL);
		foreach($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}

	function ustra(){  //stra
		$mSQL="SELECT numero,fecha,envia,recibe,observ1,observ2,totalg,usuario,hora,transac FROM stra ORDER BY fecha DESC LIMIT $this->cant ";
		$row=array();
		$query= $this->db->query($mSQL);
		foreach($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}
	
	function uscliente(){ //scli
		$mSQL="SELECT cliente,nombre,contacto,grupo,gr_desc,formap,tipo,dire11,dire12,ciudad1,dire21,ciudad2,telefono,telefon2,zona,cuenta,repre,comisio,rifci,tiva,nomfis,riffis FROM scli ORDER BY cliente DESC LIMIT $this->cant ";
		$row=array();
		$query= $this->db->query($mSQL);
		foreach($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}
}
?>
