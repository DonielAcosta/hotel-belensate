<?php
class Tableroinv extends Controller {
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
		$data['title']  = 'TABLEROINV '.date('d/m/Y');
		if ($this->datasis->login()) $data['title']  = 'Tableroinv '.date('d/m/Y');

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
		setInterval("busca()",50000);
		function busca(m){
			$.post("'.site_url('tableroinv/rotativo').'",function(data){ $("#pdia").html(data); });
			$.post("'.site_url('tableroinv/facturames').'",function(data){ $("#pmes").html(data); });
			$.post("'.site_url('tableroinv/marquez').'",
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
		$table = $this->datasis->dameareg("SELECT * FROM tablerosinv WHERE tablero='01' ORDER BY id");
		$metodo1 = '';
		$metodo  = 'xxxx';
		foreach( $table as $tt ){
			if ($metodo1 == '') $metodo1 = $tt['nombre']; //Guarda el primero
			if ($metodo  == ''){ 
				$metodo  = $tt['nombre'];
				$this->db->query('UPDATE tablerosinv SET turno=0 WHERE tablero="01"');
				$this->db->where('id',$tt['id']);
				$this->db->update('tablerosinv',array('turno'=>1));
				break;
			}
			if ($tt['turno'] > 0 ){
				$this->db->where('id',$tt['id']);
				$this->db->update('tablerosinv',array('turno'=>0));
				$metodo = '';
			}
		}
		if ( $metodo == 'xxxx' ) $metodo = '';
		if ( $metodo == '' ){ 
			$metodo = $metodo1;
			$this->db->query('UPDATE tablerosinv SET turno=0 WHERE tablero="01"');
			$this->db->where('nombre',$metodo);
			$this->db->where('tablero','01');
			$this->db->update('tablerosinv',array('turno'=>1));
		}


		echo $this->$metodo();
	}

	function facturames(){
		$this->load->library('rapyd');
		$salida = '';

		$mSQL="SELECT sum(cantidad) ccc FROM metzona WHERE mes = EXTRACT(YEAR_MONTH FROM curdate())";
		$metato = $this->datasis->dameval($mSQL);

		$mSQL="
		SELECT o.fecha,o.numero,o.nombre,o.montotot, SUM(i.cantidad) cantidad,DATEDIFF( CURDATE(),o.fecha) dias
		FROM ordc o
		JOIN itordc i ON o.numero = i.numero
		WHERE STATUS = 'PE' AND YEAR(o.fecha) = YEAR(CURDATE()) AND MONTH(o.fecha) >= MONTH(CURDATE())-1 
		GROUP BY o.numero
		HAVING dias < 15
		ORDER BY o.fecha DESC
		LIMIT 30
        ";
		$_query = $this->db->query($mSQL);
		if($_query->num_rows() > 0){
			$salida .= '<table style="width:100%;border:1px solid grey;border-collapse:collapse;padding:0px;font-size:8pt;">';
			$salida .= '<caption>Ordenes de compras (Ultimos dos meses)</caption>';
			$salida .= '<tr style="background:black;color:white;"><th>Fecha</th><th>Numero</th><th>Nombre</th><th>Cantidad</th><th>Dias</th></tr>';
			$tmonto = 0;
			$tuni   = 0;
			$tmeta  = $metato;
			$i = 0;
			foreach($_query->result() as $_row){
				if ( ($i/2) == intval($i/2))
					$salida .= '<tr>';
				else
					$salida .= '<tr style="background:#F6F6FD;">';

				$salida .= '
                <td>'.dbdate_to_human($_row->fecha).'</td>
                <td>'.$_row->numero.'</td>
                <td style="text-align:left">'.$_row->nombre.'</td>
                <td style="text-align:right">'.nformat($_row->cantidad,0).'</td>';

				if ($_row->dias >= 10 ) {
						$salida .= '<td style="text-align:right; background-color: #ff4141">'.$_row->dias.'</td>';
				} else {
					$salida .= '<td style="text-align:right">'.$_row->dias.'</td>';
				}

				$salida .= '</tr>';

				
                $tmonto += $_row->montotot;
				$tuni   += $_row->cantidad;
				$tmeta  -= $_row->cantidad;


				$i++;
			}

			$salida .= '
            <tr style="background:#1A1A1A;color:#DAF5FE;">
            <td>Totales</td><td style="text-align:right"></td>
            <td style="text-align:right"></td>
            <td style="text-align:right"><b>'.nformat($tuni,0).'</b></td>
			<td style="text-align:right"></td></tr>';
			//$salida .= '<tr style="background:#64FC0E;text-align:center;font-size:18pt;"><td colspan="5"><b>Logro '.nformat($metato-$tmeta,0).'/'.nformat($metato,0).'</b></td></tr>';
			//$salida .= '<tr style="background:#64FC0E;text-align:center;font-size:18pt;"><td colspan="5"><b>Por Alcanzar '.nformat($tmeta, 0).'</b></td></tr>';
		
			$salida .= "</table>\n";
		}
		echo $salida;
	}

	function facturadia(){
		$this->load->library('rapyd');
		$salida = '';
		$mSQL="
		SELECT * from
		(SELECT ROW_NUMBER() over (ORDER BY unidades DESC) topp,t.sucursal, t.codigo, t.descrip, t.bs,t.unidades,t.existen,t.promedio,
		t.invsegu,t.diasinv,t.conta,t.proveed,coalesce(t.ordec,0) ordec
		FROM
		(SELECT '01' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (eventas a)
		JOIN sinv b ON a.codigo = b.codigo
		LEFT JOIN sprv e ON b.prov1 = e.proveed
		left JOIN itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '02' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo,a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (centro.eventas a)
		JOIN centro.sinv b ON a.codigo = b.codigo
		LEFT JOIN centro.sprv e ON b.prov1 = e.proveed
		left JOIN centro.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN centro.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '03' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (oriente.eventas a)
		JOIN oriente.sinv b ON a.codigo = b.codigo
		LEFT JOIN oriente.sprv e ON b.prov1 = e.proveed
		left JOIN oriente.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN oriente.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1 
		GROUP BY cons1.codigo) AS t
		HAVING diasinv <= 15
		ORDER BY unidades DESC
		LIMIT 250) tt
		where topp <= 37";

		$this->tabula($mSQL,'TOP DE PRODUCTOS CONSOLIDADOS (ULTIMOS 3 MESES)');
	}

	function facturadia2(){
		$this->load->library('rapyd');
		$salida = '';
		$mSQL="
		SELECT * from
		(SELECT ROW_NUMBER() over (ORDER BY unidades DESC) topp,t.sucursal, t.codigo, t.descrip, t.bs,t.unidades,t.existen,t.promedio,
		t.invsegu,t.diasinv,t.conta,t.proveed,coalesce(t.ordec,0) ordec
		FROM
		(SELECT '01' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (eventas a)
		JOIN sinv b ON a.codigo = b.codigo
		LEFT JOIN sprv e ON b.prov1 = e.proveed
		left JOIN itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '02' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo,a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (centro.eventas a)
		JOIN centro.sinv b ON a.codigo = b.codigo
		LEFT JOIN centro.sprv e ON b.prov1 = e.proveed
		left JOIN centro.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN centro.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '03' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (oriente.eventas a)
		JOIN oriente.sinv b ON a.codigo = b.codigo
		LEFT JOIN oriente.sprv e ON b.prov1 = e.proveed
		left JOIN oriente.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN oriente.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1 
		GROUP BY cons1.codigo) AS t
		HAVING diasinv <= 15
		ORDER BY unidades DESC
		LIMIT 250) tt
		where topp > 37 AND topp <= 75";

		$this->tabula($mSQL,'TOP DE PRODUCTOS CONSOLIDADOS (ULTIMOS 3 MESES)');
	}

	function facturadia3(){
		$this->load->library('rapyd');
		$salida = '';
		$mSQL="
		SELECT * from
		(SELECT ROW_NUMBER() over (ORDER BY unidades DESC) topp,t.sucursal, t.codigo, t.descrip, t.bs,t.unidades,t.existen,t.promedio,
		t.invsegu,t.diasinv,t.conta,t.proveed,coalesce(t.ordec,0) ordec
		FROM
		(SELECT '01' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (eventas a)
		JOIN sinv b ON a.codigo = b.codigo
		LEFT JOIN sprv e ON b.prov1 = e.proveed
		left JOIN itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '02' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo,a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (centro.eventas a)
		JOIN centro.sinv b ON a.codigo = b.codigo
		LEFT JOIN centro.sprv e ON b.prov1 = e.proveed
		left JOIN centro.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN centro.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '03' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (oriente.eventas a)
		JOIN oriente.sinv b ON a.codigo = b.codigo
		LEFT JOIN oriente.sprv e ON b.prov1 = e.proveed
		left JOIN oriente.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN oriente.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1 
		GROUP BY cons1.codigo) AS t
		HAVING diasinv <= 15
		ORDER BY unidades DESC
		LIMIT 250) tt
		WHERE topp > 75 AND topp <= 112";

		$this->tabula($mSQL,'TOP DE PRODUCTOS CONSOLIDADOS (ULTIMOS 3 MESES)');
	}

	function facturadia4(){
		$this->load->library('rapyd');
		$salida = '';
		$mSQL="
		SELECT * from
		(SELECT ROW_NUMBER() over (ORDER BY unidades DESC) topp,t.sucursal, t.codigo, t.descrip, t.bs,t.unidades,t.existen,t.promedio,
		t.invsegu,t.diasinv,t.conta,t.proveed,coalesce(t.ordec,0) ordec
		FROM
		(SELECT '01' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (eventas a)
		JOIN sinv b ON a.codigo = b.codigo
		LEFT JOIN sprv e ON b.prov1 = e.proveed
		left JOIN itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '02' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo,a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (centro.eventas a)
		JOIN centro.sinv b ON a.codigo = b.codigo
		LEFT JOIN centro.sprv e ON b.prov1 = e.proveed
		left JOIN centro.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN centro.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '03' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (oriente.eventas a)
		JOIN oriente.sinv b ON a.codigo = b.codigo
		LEFT JOIN oriente.sprv e ON b.prov1 = e.proveed
		left JOIN oriente.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN oriente.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1 
		GROUP BY cons1.codigo) AS t
		HAVING diasinv <= 15
		ORDER BY unidades DESC
		LIMIT 250) tt
		WHERE topp > 112 AND topp <= 149";

		$this->tabula($mSQL,'TOP DE PRODUCTOS CONSOLIDADOS (ULTIMOS 3 MESES)');
	}

	function facturadia5(){
		$this->load->library('rapyd');
		$salida = '';
		$mSQL="
		SELECT * from
		(SELECT ROW_NUMBER() over (ORDER BY unidades DESC) topp,t.sucursal, t.codigo, t.descrip, t.bs,t.unidades,t.existen,t.promedio,
		t.invsegu,t.diasinv,t.conta,t.proveed,coalesce(t.ordec,0) ordec
		FROM
		(SELECT '01' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (eventas a)
		JOIN sinv b ON a.codigo = b.codigo
		LEFT JOIN sprv e ON b.prov1 = e.proveed
		left JOIN itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '02' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo,a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (centro.eventas a)
		JOIN centro.sinv b ON a.codigo = b.codigo
		LEFT JOIN centro.sprv e ON b.prov1 = e.proveed
		left JOIN centro.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN centro.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '03' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (oriente.eventas a)
		JOIN oriente.sinv b ON a.codigo = b.codigo
		LEFT JOIN oriente.sprv e ON b.prov1 = e.proveed
		left JOIN oriente.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN oriente.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1 
		GROUP BY cons1.codigo) AS t
		HAVING diasinv <= 15
		ORDER BY unidades DESC
		LIMIT 250) tt
		WHERE topp > 149 AND topp <= 186";

		$this->tabula($mSQL,'TOP DE PRODUCTOS CONSOLIDADOS (ULTIMOS 3 MESES)');
	}

	function facturadia6(){
		$this->load->library('rapyd');
		$salida = '';
		$mSQL="
		SELECT * from
		(SELECT ROW_NUMBER() over (ORDER BY unidades DESC) topp,t.sucursal, t.codigo, t.descrip, t.bs,t.unidades,t.existen,t.promedio,
		t.invsegu,t.diasinv,t.conta,t.proveed,coalesce(t.ordec,0) ordec
		FROM
		(SELECT '01' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (eventas a)
		JOIN sinv b ON a.codigo = b.codigo
		LEFT JOIN sprv e ON b.prov1 = e.proveed
		left JOIN itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '02' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo,a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (centro.eventas a)
		JOIN centro.sinv b ON a.codigo = b.codigo
		LEFT JOIN centro.sprv e ON b.prov1 = e.proveed
		left JOIN centro.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN centro.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '03' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (oriente.eventas a)
		JOIN oriente.sinv b ON a.codigo = b.codigo
		LEFT JOIN oriente.sprv e ON b.prov1 = e.proveed
		left JOIN oriente.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN oriente.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1 
		GROUP BY cons1.codigo) AS t
		HAVING diasinv <= 15
		ORDER BY unidades DESC
		LIMIT 250) tt
		WHERE topp > 186 AND topp <= 223";

		$this->tabula($mSQL,'TOP DE PRODUCTOS CONSOLIDADOS (ULTIMOS 3 MESES)');
	}

	function facturadia7(){
		$this->load->library('rapyd');
		$salida = '';
		$mSQL="
		SELECT * from
		(SELECT ROW_NUMBER() over (ORDER BY unidades DESC) topp,t.sucursal, t.codigo, t.descrip, t.bs,t.unidades,t.existen,t.promedio,
		t.invsegu,t.diasinv,t.conta,t.proveed,coalesce(t.ordec,0) ordec
		FROM
		(SELECT '01' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (eventas a)
		JOIN sinv b ON a.codigo = b.codigo
		LEFT JOIN sprv e ON b.prov1 = e.proveed
		left JOIN itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '02' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM centro.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo,a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (centro.eventas a)
		JOIN centro.sinv b ON a.codigo = b.codigo
		LEFT JOIN centro.sprv e ON b.prov1 = e.proveed
		left JOIN centro.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN centro.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1
		GROUP BY cons1.codigo
		
		UNION ALL 
		
		SELECT '03' sucursal,cons1.codigo,cons1.descrip, SUM(tota) Bs, SUM(cons1.cantidad) unidades,cons1.existen,
		ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)) promedio, ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3))*10  invsegu,
		ROUND(cons1.existen/ROUND(SUM(cons1.cantidad)/(SELECT COUNT(DISTINCT fecha) a FROM oriente.sfac WHERE tipo_doc = 'F' and EXTRACT(YEAR_MONTH FROM fecha) >= EXTRACT(YEAR_MONTH FROM CURDATE())-3)  )) diasinv,
		conta,cons1.proveed,cons1.ordec
		FROM (
		SELECT a.tota tota, a.codigo, a.descrip, cana cantidad, 1 conta,e.proveed, e.nombre, i.existen, j.ordec
		FROM (oriente.eventas a)
		JOIN oriente.sinv b ON a.codigo = b.codigo
		LEFT JOIN oriente.sprv e ON b.prov1 = e.proveed
		left JOIN oriente.itsinv i ON a.codigo = i.codigo AND i.alma = '0001'
		LEFT JOIN oriente.ordctop j ON a.codigo = j.codigo
		WHERE YEAR(a.fecha) = year(CURDATE()) AND MONTH(a.fecha) >= MONTH(CURDATE()) -3)AS cons1 
		GROUP BY cons1.codigo) AS t
		HAVING diasinv <= 15
		ORDER BY unidades DESC
		LIMIT 250) tt
		WHERE topp > 223 AND topp <= 250";

		$this->tabula($mSQL,'TOP DE PRODUCTOS CONSOLIDADOS (ULTIMOS 3 MESES)');
	}



	function tabula($mSQL,$titulo=''){
		$this->load->library('rapyd');
		$salida = '';

		$_query = $this->db->query($mSQL);
		if($_query->num_rows() > 0){
            $salida ='' ;
			$salida .= '<b><p style ="text-align: center; size: 10px; margin: 0; padding: 0; font-size:8pt; background:black; color: white;">'.$titulo.'</p></b>';
			$salida .= '
        <style>

		</style>

			<script>

			</script>
			
				<div id="caja" class = "container-fluid">
                	<table id="tabla" style="width:100%;border:1px solid grey;border-collapse:collapse;padding:0px;font-size:8pt;>';
			$salida .= '<tr style="background:#E5E5E5;"><th>Top</th><th>Codigo</th><th>Descripcion</th><th>Existencia</th><th>Promedio</th><th>Inv. Seguridad</th><th>Dias de Inv.</th><th>Ordc</th></tr>';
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
					if ( ($i/2) == intval($i/2))
						$salida .= '<tr>';
					else
						$salida .= '<tr style="background:#DCF5F4;">';

                        if ($_row->diasinv >= 10 && $_row->diasinv <= 15 ) {
                            $salida .= '
							<td style="text-align:left">'.$_row->topp.'</td>
							<td style="text-align:left">'.$_row->codigo.'</td>
							<td style="text-align:left">'.$_row->descrip.'</td>
							<td style="text-align:right">'.$_row->existen.'</td>
							<td style="text-align:right">'.$_row->promedio.'</td>
							<td style="text-align:right">'.$_row->invsegu.'</td>
							<td style="text-align:right; background-color: #ffea50">'.$_row->diasinv.'</td>
							<td style="text-align:right; background-color: #0000">'.$_row->ordec.'</td>';
                        } else if ($_row->diasinv < 10) {
                            $salida .= '
							<td style="text-align:left">'.$_row->topp.'</td>
							<td style="text-align:left">'.$_row->codigo.'</td>
							<td style="text-align:left">'.$_row->descrip.'</td>
							<td style="text-align:right">'.$_row->existen.'</td>
							<td style="text-align:right">'.$_row->promedio.'</td>
							<td style="text-align:right">'.$_row->invsegu.'</td>
							<td style="text-align:right; background-color: #ff4141">'.$_row->diasinv.'</td>
							<td style="text-align:right; background-color: #0000">'.$_row->ordec.'</td>';
                        } else {
							$salida .= '
							<td style="text-align:left">'.$_row->topp.'</td>
							<td style="text-align:left">'.$_row->codigo.'</td>
							<td style="text-align:left">'.$_row->descrip.'</td>
							<td style="text-align:right">'.$_row->existen.'</td>
							<td style="text-align:right">'.$_row->promedio.'</td>
							<td style="text-align:right">'.$_row->invsegu.'</td>
							<td style="text-align:right">'.$_row->ordec.'</td>
							<td style="text-align:right">'.$_row->diasinv.'</td>';
						}
						
					/*if ($_row->meta > 0)
						$salida .= '<td style="text-align:right">'.nformat($_row->unidades*100/$_row->meta,2).'</td>';
					else
						$salida .= '<td style="text-align:right">0</td>';*/

					$salida .= '
						</tr>';
				$i++;
			}
			$salida .= "</ul></table>\n
			</div>";
		}
		echo $salida;
	}
}
?>
