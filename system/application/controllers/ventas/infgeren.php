<?php
/**
 * ProteoERP
 *
 * @autor    Carlos Pina
 * @license  GNU GPL v3
*/
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Infgeren extends Controller {

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('Graphsvg');
	}

	function index(){
		$valores = $this->datasis->damerow("SELECT valor from valores WHERE nombre = 'TITULO1'");
		$data = array();
		$data['titulo1'] = $valores['valor'];
		
		
		
		//Grafico
			$meses=6;
			$this->load->helper('date');
			$settings = array(
				'back_colour'           => '#FFF',
				'stroke_colour'         => '#FFF',
				'back_stroke_width'     => 0,
				'back_stroke_colour'    => '#eee',
				'show_grid'             => false,
				'show_axis_h'           => false,
				'bar_space'             => 0,
				'show_axis_text_h'      => false,
				'show_axis_text_v'      => false,
				'axis_colour'           => '#000',
				'axis_overlap'          => 0,
				'axis_font'             => 'Georgia',
				'axis_font_size'        => 9,
				'axis_text_angle_h'     => -90,
				'axis_text_angle_v'     => -45,
				'grid_colour'           => '#E4E4E4',
				'label_colour'          => '#000',
				'link_base'             => '/',
				'fill_under'            => array(false, false,false),
				'show_data_labels'      => true,
				'data_label_back_colour'=> array('#FFFFFF'),
				'marker_size'           => 3,
				'guideline_colour'      => '#000',
				'grid_subdivision_dash' => '1',
				'grid_dash_h'           => '8,5',
				'grid_dash_v'           => '0',
				'graph_title'           => "Ventas ${meses} meses",
				//'pad_right'             => 0,
				//'pad_left'              => 0,
				//'pad_top'               => 0,
			);

			$selectv  = $values = array();
			for($i=0;$i<$meses;$i++){
				$mk     = mktime(0, 0, 0, date('n')-$i,1);
				$udia   = days_in_month(date('m',$mk),date('Y',$mk));
				$sqdesde= date('Y-m-d',$mk);
				$sqhasta= date('Y-m-' ,$mk).$udia;
				$etiq   = date('m'    ,$mk);
				//cambio aqui
				$selectv[]="COALESCE(SUM((a.cana)*(a.fecha BETWEEN '${sqdesde}' AND '${sqhasta}')),0) AS '${etiq}'";
			}
			$mSQL = "SELECT ";
			$mSQL.= implode(',',$selectv);
			//cambio aqui
			$mSQL.= " FROM sitems AS a WHERE a.codigoa='CG1K' AND a.fecha BETWEEN '${sqhasta}' AND CURDATE()";
			$query = $this->db->query($mSQL);
			$rrow  = $query->row_array();
			$tot   = array_sum(array_values($rrow));
			if($tot>0){
				$values[]=$rrow;
				$graph = $this->graphsvg->instance(200,130,$settings);
				$graph->colours = array(array('green','#002800'));
				$graph->Values($values);
				$igraf=$graph->Fetch('HorizontalBarGraph', false).$graph->FetchJavascript();
			}
			//Fin de Grafico
			
			$data['grafico']= $igraf;
			
			$this->load->view('view_infgeren', $data);
	}
	
	//Efectivo en Caja y Bancos
	function buscar_bancos(){
		$data  	 = array();
		$dbdesde = $this->db->escape($this->input->post('desde'));
		$dbhasta = $this->db->escape($this->input->post('hasta'));
		
		$mSQL = "
			SELECT a.codbanc, b.banco, 
			IF((SELECT SUM(IF(tipo_op IN ('NC', 'DE'), monto, 0)) FROM bmov WHERE fecha < ${dbdesde} AND tipo_op IN ('NC') AND codbanc=a.codbanc)-(SELECT SUM(monto) FROM bmov WHERE fecha < ${dbdesde} AND tipo_op IN ('ND', 'CH') AND codbanc = a.codbanc AND anulado = 'N') IS NULL, 
				0, 
				(SELECT SUM(IF(tipo_op IN ('NC', 'DE'), monto, 0)) FROM bmov WHERE fecha < ${dbdesde} AND tipo_op IN ('NC') AND codbanc=a.codbanc)-(SELECT SUM(monto) FROM bmov WHERE fecha < ${dbdesde} AND tipo_op IN ('ND', 'CH') AND codbanc = a.codbanc AND anulado = 'N')) AS saldoa,
			IF(SUM(IF(a.tipo_op IN ('NC', 'DE'), a.monto, 0)) IS NULL, 
				0, 
				SUM(IF(a.tipo_op IN ('NC', 'DE'), a.monto, 0))) AS ingresos,
			IF((SELECT SUM(monto) FROM bmov WHERE tipo_op IN ('ND', 'CH') AND codbanc = a.codbanc AND fecha BETWEEN ${dbdesde} AND ${dbhasta}) IS NULL, 
				0, 
				(SELECT SUM(monto) FROM bmov WHERE tipo_op IN ('ND', 'CH') AND codbanc = a.codbanc AND fecha BETWEEN ${dbdesde} AND ${dbhasta})) AS egresos,
			IF((((SELECT SUM(IF(tipo_op IN ('NC', 'DE'), monto, 0)) FROM bmov WHERE fecha < ${dbdesde} AND tipo_op IN ('NC') AND codbanc=a.codbanc AND anulado = 'N')-(SELECT SUM(monto) FROM bmov WHERE fecha < ${dbdesde} AND tipo_op IN ('ND', 'CH') AND codbanc = a.codbanc AND anulado = 'N'))+(SUM(IF(a.tipo_op IN ('NC', 'DE'), a.monto, 0))))-((SELECT SUM(monto) FROM bmov WHERE tipo_op IN ('ND', 'CH') AND codbanc = a.codbanc AND fecha BETWEEN ${dbdesde} AND ${dbhasta} AND anulado = 'N')) IS NULL, 
				0,
				(((SELECT SUM(IF(tipo_op IN ('NC', 'DE'), monto, 0)) FROM bmov WHERE fecha < ${dbdesde} AND tipo_op IN ('NC') AND codbanc=a.codbanc AND anulado = 'N')-(SELECT SUM(monto) FROM bmov WHERE fecha < ${dbdesde} AND tipo_op IN ('ND', 'CH') AND codbanc = a.codbanc AND anulado = 'N'))+(SUM(IF(a.tipo_op IN ('NC', 'DE'), a.monto, 0))))-((SELECT SUM(monto) FROM bmov WHERE tipo_op IN ('ND', 'CH') AND codbanc = a.codbanc AND fecha BETWEEN ${dbdesde} AND ${dbhasta} AND anulado = 'N'))) AS saldof
			FROM bmov AS a
			JOIN banc AS b ON b.codbanc = a.codbanc
			WHERE a.fecha BETWEEN ${dbdesde} AND ${dbhasta} AND tipo_op IN ('NC', 'ND', 'CH')
			AND anulado = 'N'
			GROUP BY codbanc
		";
		
		$sql = $this->db->query($mSQL);
		$data['bancos'] = $sql->result();
		
		echo json_encode($data);
	}
	
	//Cuentas por cobrar clientes
	function buscar_cxc(){
		$data  	 = array();
		$dbdesde = $this->db->escape($this->input->post('desde'));
		$dbhasta = $this->db->escape($this->input->post('hasta'));
		/*
		$mSQL = "
			SELECT c.gr_desc, 
			SUM(IF(tipo_doc IN ('FC','GI','ND'), monto, 0)) AS deber, 
			SUM(IF(tipo_doc IN ('FC','GI','ND'), 0, monto)) AS haber,
			SUM(IF(tipo_doc IN ('FC','GI','ND'),1,-1)*monto) AS saldo,
			SUM(IF(tipo_doc IN ('FC','GI','ND'),(monto-abonos), IF(tipo_doc IN ('AN','NC'),(abonos-monto),0))) AS saldodoc
			FROM (smov AS a)
			JOIN scli AS b ON a.cod_cli=b.cliente
			JOIN grcl AS c ON b.grupo = c.grupo
			WHERE a.fecha BETWEEN 20220901 AND 20220930
			GROUP BY c.gr_desc
		";
		*/
		
		$mSQL = "
			SELECT '1' AS orden, b.grupo, c.gr_desc, '' AS tipo_doc, '', SUM(a.monto) AS deber, SUM(a.abonos) AS haber, SUM(monto-abonos) AS saldo, SUM(monto-abonos) AS saldodoc
			FROM (smov AS a)
			JOIN scli AS b ON a.cod_cli=b.cliente
			JOIN grcl AS c ON b.grupo = c.grupo
			WHERE a.fecha >= ${dbdesde} AND a.fecha <= ${dbhasta}
			AND a.tipo_doc IN ('FC','GI','ND')
			GROUP BY b.grupo
			ORDER BY grupo, orden
		";
		
		$sql = $this->db->query($mSQL);
		$data['cxc'] = $sql->result();
		
		$mSQL = "SELECT SUM((monto-abonos)*IF(a.tipo_doc='AB',0,1)*IF(a.tipo_doc IN ('FC','GI','ND'),1,-1)) AS saldodoc
			FROM `smov` AS a
			JOIN `scli` AS b ON a.cod_cli=b.cliente
			WHERE a.fecha < ${dbdesde}
		";
		
		$data['ante'] = $this->datasis->dameval($mSQL);
		
		echo json_encode($data);
	}
	
	//Analisis de vencimiento
	function buscar_vence(){
		$data  	 = array();
		$dbdesde = $this->db->escape($this->input->post('desde'));
		$dbhasta = $this->db->escape($this->input->post('hasta'));
		
		$mSQL = "
			SELECT c.gr_desc,
			IF(a.vence>= CURDATE(), (SUM(a.monto-a.abonos))*IF(a.tipo_doc IN ('AB','AN','NC'),-1,1),0) AS nv, 
			IF(DATEDIFF(CURDATE(),a.vence) BETWEEN 1 AND 15, IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)),0) AS v15, 
			IF(DATEDIFF(CURDATE(),a.vence) BETWEEN 16 AND 30, IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)),0) AS v30, 
			IF(DATEDIFF(CURDATE(),a.vence) BETWEEN 31 AND 45, IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)),0) AS v45, 
			IF(DATEDIFF(CURDATE(),a.vence) BETWEEN 46 AND 60, IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)),0) AS v60, 
			IF(ADDDATE(a.vence, 60)< CURDATE(), IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)), 0) v6060
			FROM (smov AS a)
			LEFT JOIN scli AS b ON a.cod_cli=b.cliente
			LEFT JOIN grcl AS c ON b.grupo=c.grupo
			WHERE a.abonos<>a.monto AND a.tipo_doc IN ('FC','GI','ND','AN','NC')
			AND fecha BETWEEN ${dbdesde} AND ${dbhasta}
			GROUP BY gr_desc
			ORDER BY c.gr_desc
		";
		
		$sql = $this->db->query($mSQL);
		$data['vence'] = $sql->result();
		
		echo json_encode($data);
	}
	
	//Invresu
	function buscar_invresu(){
		$data  	 = array();
		$dbdesde = $this->db->escape($this->input->post('desde'));
		$dbhasta = $this->db->escape($this->input->post('hasta'));
		
		$mSQL = "
			SELECT descrip, SUM(minicial) AS inicial, 
			SUM(mcompras+mconver+mtrans+majuste+mfisico) AS entradas,
			SUM((mventas+mnotas)*-1) AS salidas, 
			SUM(mfinal) AS final
			FROM invresu
			WHERE fecha BETWEEN ${dbdesde} AND ${dbhasta}
			GROUP BY descrip
		";
		
		$sql = $this->db->query($mSQL);
		$data['invresu'] = $sql->result();
		
		echo json_encode($data);
	}
	
	//Ventas
	function buscar_ventas(){
		$data  	 = array();
		$dbdesde = $this->db->escape($this->input->post('desde'));
		$dbhasta = $this->db->escape($this->input->post('hasta'));
		
		$mSQL = "
			SELECT a.descrip,
			SUM(a.tota)*100/17020.65 totad, s.clase, SUM(a.tota) AS tota, 1 AS cont, 
			IF(SUM(a.cana)=0 AND SUM(a.costo)=0, 100- SUM(a.costo*(a.tipo='F'))*100/IF(SUM(a.tota*(a.tipo='F'))=0,1, SUM(a.tota*(a.tipo='F'))),100- SUM(a.costo)*100/IF(SUM(a.tota)=0,1, SUM(a.tota))) AS totap, 
			COUNT(DISTINCT CONCAT(a.tipo,a.numero)) AS transac, 
			SUM(a.cana) AS cana, SUM(a.costo) AS costo, 
			SUM(a.peso) AS peso
			FROM (eventas AS a)
			LEFT JOIN sinv AS s ON a.codigo=s.codigo
			WHERE a.fecha BETWEEN ${dbdesde} AND ${dbhasta}
			GROUP BY a.codigo
			ORDER BY tota DESC
		";
		
		$sql = $this->db->query($mSQL);
		$data['ventas'] = $sql->result();
		
		echo json_encode($data);
	}
	
	//Compras
	function buscar_compras(){
		$data  	 = array();
		$dbdesde = $this->db->escape($this->input->post('desde'));
		$dbhasta = $this->db->escape($this->input->post('hasta'));
		
		$mSQL = "
			SELECT b.descrip, 
			SUM(IF (a.origen='2C', a.monto, 0)) AS importec,
			SUM(IF (a.origen='2C', a.cantidad, 0)) AS kgc,
			SUM(IF (a.origen IN ('3I', '5N'), a.cantidad, 0)) AS kgv,
			SUM(IF (a.origen IN ('3I', '5N'), a.monto, 0)) AS importev
			FROM costos AS a
			JOIN sinv AS b ON a.codigo = b.codigo
			WHERE a.fecha BETWEEN ${dbdesde} AND ${dbhasta}
			GROUP BY a.codigo
		";
		
		$sql = $this->db->query($mSQL);
		$data['compras'] = $sql->result();
		
		echo json_encode($data);
	}
	
	//Sprm
	function buscar_sprm(){
		$data  	 = array();
		$dbdesde = $this->db->escape($this->input->post('desde'));
		$dbhasta = $this->db->escape($this->input->post('hasta'));
		
		$mSQL = "
			SELECT c.gr_desc, 
			(SELECT SUM(monto) FROM sprm AS d JOIN sprv AS e ON d.cod_prv = e.proveed JOIN grpr AS f ON e.grupo = f.grupo WHERE d.fecha < ${dbdesde} AND e.grupo = b.grupo) AS saldoi,
			SUM(IF (a.tipo_doc IN ('AB', 'ND'), a.monto, 0)) AS debitos,
			SUM(IF (a.tipo_doc IN ('FC', 'NC'), a.monto, 0)) AS creditos,
			(SUM(a.monto)-(SELECT SUM(monto) FROM sprm AS d JOIN sprv AS e ON d.cod_prv = e.proveed JOIN grpr AS f ON e.grupo = f.grupo WHERE d.fecha < ${dbdesde} AND e.grupo = b.grupo))*(-1) AS saldof
			FROM sprm AS a
			JOIN sprv AS b ON a.cod_prv = b.proveed
			JOIN grpr AS c ON b.grupo = c.grupo
			WHERE fecha BETWEEN ${dbdesde} AND ${dbhasta}
			GROUP BY c.gr_desc
		";
		
		$sql = $this->db->query($mSQL);
		$data['sprm'] = $sql->result();
		
		echo json_encode($data);
	}
	
	//Sprm
	function buscar_sprm_vence(){
		$data  	 = array();
		$dbdesde = $this->db->escape($this->input->post('desde'));
		$dbhasta = $this->db->escape($this->input->post('hasta'));
		
		$mSQL = "
			SELECT c.gr_desc,
			IF(a.vence>= CURDATE(), (SUM(a.monto-a.abonos))*IF(a.tipo_doc IN ('AB','AN','NC'),-1,1),0) AS nv, 
			IF(DATEDIFF(CURDATE(),a.vence) BETWEEN 1 AND 15, IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)),0) AS v15, 
			IF(DATEDIFF(CURDATE(),a.vence) BETWEEN 16 AND 30, IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)),0) AS v30, 
			IF(DATEDIFF(CURDATE(),a.vence) BETWEEN 31 AND 45, IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)),0) AS v45, 
			IF(DATEDIFF(CURDATE(),a.vence) BETWEEN 46 AND 60, IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)),0) AS v60, 
			IF(ADDDATE(a.vence, 60)< CURDATE(), IF(a.tipo_doc IN ('AB','AN','NC'),-1,1)*(SUM(a.monto-a.abonos)), 0) v6060
			FROM (sprm AS a)
			LEFT JOIN sprv AS b ON a.cod_prv=b.proveed
			LEFT JOIN grpr AS c ON b.grupo=c.grupo
			WHERE a.abonos<>a.monto AND a.tipo_doc IN ('FC','GI','ND','AN','NC')
			AND fecha BETWEEN ${dbdesde} AND ${dbhasta}
			GROUP BY gr_desc
			ORDER BY c.gr_desc
		";
		
		$sql = $this->db->query($mSQL);
		$data['sprmvence'] = $sql->result();
		
		echo json_encode($data);
	}
	
}
?>
