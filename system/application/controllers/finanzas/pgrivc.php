<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
if (!defined('BASEPATH')) exit('No direct script access allowed');


class Pgrivc extends Controller {

	function __construct() {
		parent::__construct();
		$this->load->library('rapyd');
		$this->datasis->modulo_id(528,1);
		$this->load->helper('date');
		
	}

    function index(){
		$this->instalar();
	
	
	redirect('finanzas/pgrivc/filteredgrid');

		
		
	
	}

	function filteredgrid(){
		$this->target = $this->datasis->dameval('SELECT target FROM intramenu WHERE ejecutar="/finanzas/pgrivc" OR ejecutar="/finanzas/pgrivc/"');
		$contribu= trim($this->datasis->traevalor('CONTRIBUYENTE'));
		$css = ($contribu=='ESPECIAL')? '':'display: none;';

		$conten['form']  =& $edit;
		$data['script']  = script('jquery.js');
		$data['script'] .= script('jquery-ui.js');
		$data['script'] .= script('plugins/jquery.numeric.pack.js');
		$data['script'] .= script('plugins/jquery.floatnumber.js');
		$data['script'] .= script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		$data['script'] .= phpscript('nformat.js');
		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= style('redmond/jquery-ui-1.8.1.custom.css');
	
		$data['title']   = heading('Orden De Pago Retenciones');
		$data['content'] = $this->load->view('view_pgrivc',$conten,TRUE);
		$this->load->view('view_ventanas', $data);

	}

	function getsemanas(){
		$ano   = $this->input->post('ano');
		$mes   = $this->input->post('mes');
		$dbano = intval($ano);
		$dbmes = intval($mes);

		
		echo "<option value='0'>Todo el mes</option>";
		if($dbmes>0 && $dbmes<13 && $dbano>1){
			$sql = 'SELECT id, fecha,fin FROM semanas WHERE YEAR(fecha)='.$dbano.' AND MONTH(fecha)='.$dbmes.'  ORDER BY fecha';
			$mSQL=$this->db->query($sql);
			if($mSQL){
				foreach($mSQL->result() AS $fila ){
					echo "<option value='".$fila->id."'>".dbdate_to_human($fila->fecha).' - '.dbdate_to_human($fila->fin)."</option>";
				}
			}
		} else {
			echo "<option value=''>Sin Semanas</option>";
		}
	}

	function ordenpago(){

		$registros = $this->input->post('registros');
		$totalSaldo = $this->input->post('totalSaldo');
		$usuario  = $this->session->userdata('usuario');
		$transac  = $this->datasis->fprox_numero('ntransa');
		$cdolar = $this->datasis->tasadolar();
		$mnumnc = $this->datasis->fprox_numero('num_nc');
		$mnumnd = $this->datasis->fprox_numero('num_nd');
		$numeroc = 'C' . substr($this->datasis->fprox_numero('ncruc'), 1);

		$mNUMERO = 'C' . str_pad(substr($numeroc, (-1) * ($this->datasis->long - 1)), $this->datasis->long - 1, '0', STR_PAD_LEFT);
		$saldoprv = $this->datasis->dameval('SELECT SUM(a.monto*IF(tipo_doc IN ("FC","ND","GI"),1,-1)) as saldo FROM smov AS a WHERE cod_cli="REIVA"');
		
		
			// Verificar si hay registros para procesar
			if (!empty($registros)) {
				foreach ($registros as $registro) {
					// Preparar los datos para cada registro
					$dataRegistro = array();
					$dataRegistro['numero']  = $mNUMERO; // Usar el mismo número CRUC
					$dataRegistro['tipo']    = 'ADE';
					$dataRegistro['onumero'] = 'ND' . $registro['numsmov'];
					$dataRegistro['ofecha']  = date('Y-m-d');
					$dataRegistro['monto']   = $registro['saldo'];	
					// Insertar cada registro en la base de datos
					$this->db->insert('itcruc', $dataRegistro);

					$monto= $registro['saldo'];
					$numero=$registro['numsmov'];
					
									
					
					$mSQL = "UPDATE smov SET abonos=abonos+${monto}  WHERE tipo_doc='ND' and cod_cli='REIVA' and numero=".$this->db->escape($numero);
					$this->db->query($mSQL);
					$ban=$this->db->simple_query($mSQL);

				if ($ban == false) {
				memowrite($mSQL, 'smov');
				return false;
					}
				}
			}	
	
 		$data=array();
		$data['numero']  = $mNUMERO;
		$data['proveed']  = 'REIVA';
		$data['fecha']    = date('Y-m-d');
		$data['tipo'] = 'C-P';
		$data['nombre']   = 'RETENCION DE I.V.A. POR COMPENSAR';
		$data['saldoa'] = $saldoprv;
		$data['cliente']    = 'SENIA';
		$data['nomcli']     = 'SENIAT-TESORERIA (RETIVA)';
		$data['saldod'] = $saldoprv;
		$data['monto']    = $totalSaldo;
		$data['montod']    = ROUND(($totalSaldo/$cdolar),2);
		$data['concept1'] = 'Orden de Pago REIVA'; 
		$data['estampa']  = date('Y-m-d');
		$data['hora']     = date('H:i:s');
		$data['transac']    = $transac;
		$data['usuario']    = $usuario;

		$this->db->insert('cruc', $data);

		$smov = array();
			$smov['cod_cli']  = 'REIVA';
			$smov['nombre']   = 'RETENCION DE I.V.A. POR COMPENSAR';
			$smov['tipo_doc'] = 'NC';
			$smov['numero']   = $mnumnc;
			$smov['fecha']    = date('Y-m-d');
			$smov['monto']    = $totalSaldo;
			$smov['abonos']   = $totalSaldo;
			$smov['impuesto'] = 0;
			$smov['vence']    = date('Y-m-d');
			$smov['observa1'] = 'RET/IVA A ND'.$mnumnd;
			$smov['montod']    = ROUND(($totalSaldo/$cdolar),2);
			$smov['abonosd']   = ROUND(($totalSaldo/$cdolar),2);
			
			$smov['transac']  = $transac;
			$smov['usuario']  = $usuario;


			$this->db->insert('smov', $smov);

		
			$smov['cod_cli']  = 'SENIA';
			$smov['nombre']   = 'SENIAT-TESORERIA (RETIVA)';
			$smov['tipo_doc'] = 'ND';
			$smov['numero']   = $mnumnd;
			$smov['fecha']    = date('Y-m-d');
			$smov['monto']    = $totalSaldo;
			$smov['abonos']   = 0;
			$smov['vence']    = date('Y-m-d');

			$smov['impuesto'] = 0;

		
			$smov['codigo']   = 'NOCON'; 
			$smov['descrip']    = 'NOTA DE CONTABILIDAD';                
			$smov['montod']    = ROUND(($totalSaldo/$cdolar),2);
			$smov['abonosd']   = 0;
			$smov['transac']  = $transac;
			$smov['usuario']  = $usuario;

			$this->db->insert('smov', $smov);


			 echo json_encode(array('success' => true));
	}
	
	function creadeuda(){	

		$totalSaldo = $this->input->post('totalSaldo');
		$saldo = $this->input->post('saldo');
		$numsprm = $this->input->post('numsprm');
		$numero = $this->input->post('numero');

		$saldoprv = $this->datasis->dameval('SELECT SUM(a.monto*IF(tipo_doc IN ("FC","ND","GI"),1,-1)) as saldo FROM sprm AS a WHERE cod_prv="REIVA"');
		
		$mnumnd = $this->datasis->fprox_numero('num_nd');
		$usuario  = $this->session->userdata('usuario');
		$transac  = $this->datasis->fprox_numero('ntransa');
		$mnumnc = $this->datasis->fprox_numero('num_nc');
		$numeroc = 'C'.substr($this->datasis->fprox_numero('ncruc'),1);
		$cdolar = $this->datasis->tasadolar();
		

	
		// //Crea NC para la deuda de la retencion de IVA
		// $sprm=array();
		// 	$sprm['cod_prv']  = 'REIVA';
		// 	$sprm['nombre']   = 'RETENCION DE I.V.A. POR COMPENSAR';
		// 	$sprm['tipo_doc'] = 'NC';
		// 	$sprm['numero']   = $mnumnc;
		// 	$sprm['fecha']    = date('Y-m-d');
		// 	$sprm['monto']    = $totalSaldo;
		// 	$sprm['impuesto'] = 0;
		// 	$sprm['abonos']   = $totalSaldo;
		// 	$sprm['vence']    = date('Y-m-d');
		// 	$sprm['observa1'] = 'RET/IVA A ND'.$mnumnd;
		// 	//$data['observa2'] = $do->get('concept2');
		// 	//$data['tipo_ref'] = 'CR';
		// 	//$data['num_ref']  = $do->get('numero');
		// 	//$data['montod']    = $montod;
		// 	//$data['abonosd']    = $montod;
		// 	$sprm['codigo']    = 'NOCON';
		// 	$sprm['descrip']   = 'NOTA DE CONTABILIDAD';
		// 	$sprm['montod']      = ROUND(($totalSaldo/$cdolar),2);
		// 	$sprm['abonosd']      = ROUND(($totalSaldo/$cdolar),2);
		// 	$data['estampa']  = date('Y-m-d');
		// 	$data['hora']     = date('H:i:s');
		// 	$sprm['transac']    = $transac;
		// 	$sprm['usuario']    = $usuario;

		// 	$this->db->insert('sprm', $sprm);

		// //Crea ND para por deuda de la retencion de IVA
		// 	$sprm['cod_prv']    = 'SENIA';
		// 	$sprm['nombre']     = 'SENIAT-TESORERIA (RETIVA)';
		// 	$sprm['tipo_doc']   = 'ND';
		// 	$sprm['numero']     = $mnumnd;
		// 	$sprm['fecha']      = date('Y-m-d');
		// 	$sprm['monto']      = $totalSaldo;
		// 	$sprm['impuesto']   = 0;
		// 	$sprm['abonos']     = 0;
		// 	//$sprm['abonos']     = $reteiva; //Ver nota de abajo
		// 	$sprm['vence']      = date('Y-m-d');
		// 	//$sprm['tipo_ref']   = $tipo_doc;
		// 	//$sprm['num_ref']    = $mnumero;
		// 	//$sprm['observa1']   = 'RET/IVA A '.$tipo_doc.$mnumero;
		// 	$data['estampa']  = date('Y-m-d');
		// 	$data['hora']     = date('H:i:s');
		// 	$sprm['transac']    = $transac;
		// 	$sprm['usuario']    = $usuario;
		// 	//$sprm['control']    = $mcontrol;
	
		// 	$sprm['codigo']     = 'NOCON';
		// 	$sprm['descrip']    = 'NOTA DE CONTABILIDAD';
		// 	$sprm['montod']      = ROUND(($totalSaldo/$cdolar),2);
		// 	$sprm['abonosd']      = ROUND(($totalSaldo/$cdolar),2);
		// 	$mSQL = $this->db->insert_string('sprm', $sprm);
		// 	$ban=$this->db->simple_query($mSQL);
		// 	if ($ban == false) {
		// 		memowrite($mmSQL, 'sprm');
		// 		return false;
		// 	}
		
			echo json_encode(array('success' => true));
	}

	function getretenciones(){

		$data	 = array();
		$year = $this->db->escape($this->input->post('ano'));
		$mes = $this->db->escape($this->input->post('mes'));
		$sema = $this->db->escape($this->input->post('sema'));
		
		if($sema>0){
			$mSQL = "SELECT
				a.id,
				a.nrocomp,
				a.cod_cli,
				b.tipo_doc,
				a.nombre,
				a.emision,
				a.transac,
				b.numero AS numsmov,
				b.monto,
				b.abonos,
				(b.monto - b.abonos) AS saldo
				, b.num_ref AS numero,b.tipo_ref
			FROM
			rivc AS a
			JOIN smov AS b ON a.transac = b.transac
			where YEAR(a.emision)=${year} AND MONTH(a.emision)=${mes} AND
			b.tipo_doc='ND'
			AND b.cod_cli = 'REIVA'
			AND b.cod_prv = 'REIVA' AND b.monto <> b.abonos AND a.emision BETWEEN (SELECT fecha FROM semanas WHERE id = $sema) 
			AND (SELECT fin FROM semanas WHERE id = $sema) ORDER BY a.emision asc";

		}else{
			$mSQL = "SELECT a.id,
				a.nrocomp,
				a.cod_cli,
				b.tipo_doc,
				a.nombre,
				a.emision,
				a.transac,
				b.numero AS numsmov,
				b.monto,
				b.abonos,
				(b.monto - b.abonos) AS saldo
				, b.num_ref AS numero,b.tipo_ref
				FROM
			rivc AS a
	
			JOIN smov AS b ON a.transac = b.transac
			where YEAR(a.emision)=${year} AND MONTH(a.emision)=${mes} AND b.tipo_doc='ND'
			AND b.cod_cli = 'REIVA' AND b.monto <> b.abonos AND a.emision ORDER BY a.emision asc ";

		}
		
	
					
		$sql = $this->db->query($mSQL);
		$data['pgrivc'] = $sql->result();
			
		echo json_encode($data);

	}
	
	function valorsemana(){

		$data		= array();
		$sema		= $this->input->post('sema');

		$fechad = $this->datasis->dameval("SELECT fecha FROM semanas where id =$sema");
		$fechah =$this->datasis->dameval("SELECT fin FROM semanas where id = $sema");

		$data['fechad'] = $fechad;
		$data['fechah'] = $fechah;

		echo json_encode($data);
	}

	function genexml(){
		$this->load->helper('download');
		$dbnumero   = $this->input->post('dbnumero');

		$periodo = $this->input->post('periodo');
		//$fechah = $this->input->post('fechah');

		$valores = array_column($dbnumero, 'dbnumero');
		
		
				
				$valores_formateados = implode(", ", array_map(function($valor) {
					return "'" . $valor . "'";
				}, $valores));
	
			
				$mSQL="SELECT a.id,
				a.nrocomp,a.fecha,
				a.cod_cli,
				b.tipo_doc,
				a.nombre,a.rif,
				a.emision,
				a.transac,
				b.numero AS numsmov,
				b.monto,
				b.abonos,
				(b.monto - b.abonos) AS saldo
				, b.num_ref AS numero,b.tipo_ref
				FROM
			rivc AS a
	
			JOIN smov AS b ON a.transac = b.transac
			where a.periodo=$periodo AND b.num_ref IN ($valores_formateados) AND b.tipo_doc='ND'
			AND b.cod_cli = 'REIVA' AND b.monto <> b.abonos AND a.emision ORDER BY a.emision asc";

			$query=$this->db->query($mSQL);
			$num_rows = $query->num_rows();
			$rem=array('.','-');
			

			$rif    = preg_replace('/[^A-Za-z0-9]+/','',trim($this->datasis->traevalor('RIF')));
			//$fechad = preg_replace('/[^0-9]+/','',$fdesde);
			$periodo= substr($periodo,0,6);
	
			$line  = '<?xml version="1.0" encoding="ISO-8859-1"?>'."\r\n";
			$line .= '<RelacionRetencionesISLR RifAgente="'.$rif.'" Periodo="'.$periodo.'">'."\r\n";


			if ($num_rows > 0) {
				foreach ($query->result_array() as $row) {
					$line .= '<DetalleRetencion>'."\r\n";
				$line .= '<RifRetenido>'.preg_replace('/[^A-Za-z0-9]+/','',$row['rif']).'</RifRetenido>'."\r\n";
				$line .= '<NumeroFactura>'.preg_replace('/[^0-9]+/','',(!empty($row['numero']))?$row['numero']:'0').'</NumeroFactura>'."\r\n";
				$line .= '<NumeroControl>'.preg_replace('/[^A-Za-z0-9]+/','',(!empty($row['nrocomp']))?$row['nrocomp']:'0').'</NumeroControl>'."\r\n";
				$line .= '<FechaOperacion>'.dbdate_to_human($row['fecha']).'</FechaOperacion>'."\r\n";
				
				$line .= '<MontoOperacion>'.$row['monto'].'</MontoOperacion>'."\r\n";
				$line .= '<PorcentajeRetencion></PorcentajeRetencion>'."\r\n";
				$line .= '</DetalleRetencion>'."\r\n";
					
				}
			}else{
				$line="\r\n";
			}
			$line .= '</RelacionRetencionesISLR>';
			$name = 'retIslr'.$periodo.'-'.$rif.'.xml';
			header('Content-Type: text/plain');
			echo($line);
			return ;

			}	
	function instalar(){}
}