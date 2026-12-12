<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
if (!defined('BASEPATH')) exit('No direct script access allowed');


class Pgrete extends Controller {

	function __construct() {
		parent::__construct();
		$this->load->library('rapyd');
		$this->datasis->modulo_id(532,1);
		$this->load->helper('date');
		
	}

    function index(){
		$this->instalar();
	
	
	redirect('finanzas/pgrete/filteredgrid');

		
		
	
	}

	function filteredgrid(){
		$this->target = $this->datasis->dameval('SELECT target FROM intramenu WHERE ejecutar="/finanzas/pgrete" OR ejecutar="/finanzas/pgrete/"');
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
		$data['content'] = $this->load->view('view_pgrete',$conten,TRUE);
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
		//var_dump($registros);



    // Generar el número CRUC una sola vez
    $numeroc = 'C' . substr($this->datasis->fprox_numero('ncruc'), 1);
    $mNUMERO = 'C' . str_pad(substr($numeroc, (-1) * ($this->datasis->long - 1)), $this->datasis->long - 1, '0', STR_PAD_LEFT);
	$saldoprv = $this->datasis->dameval('SELECT SUM(a.monto*IF(tipo_doc IN ("FC","ND","GI"),1,-1)) as saldo FROM sprm AS a WHERE cod_prv="REIVA"');
    // Verificar si hay registros para procesar
    if (!empty($registros)) {
        foreach ($registros as $registro) {
            // Preparar los datos para cada registro
            $dataRegistro = array();
            $dataRegistro['numero']  = $mNUMERO; // Usar el mismo número CRUC
            $dataRegistro['tipo']    = 'ADE';
            $dataRegistro['onumero'] = 'ND' .$registro['numsprm'];
            $dataRegistro['ofecha']  = date('Y-m-d');
            $dataRegistro['monto']   = $registro['saldo'];

            // Insertar cada registro en la base de datos
            $this->db->insert('itcruc', $dataRegistro);

			$monto= $registro['saldo'];
			$numero=$registro['numsprm'];
			
			$mSQL = "UPDATE sprm SET abonos=abonos+${monto} WHERE tipo_doc='ND' and cod_prv='REIVA' and numero=".$this->db->escape($numero);
			$ban=$this->db->simple_query($mSQL);
				   
		   if ($ban == false) {
		   memowrite($mmSQL, 'sprm');
		   return false;
			}
        }
	}	
		
	 $data=array();
			$data['numero']  = $mNUMERO;
			$data['proveed']  = 'REIVA';
			$data['fecha']    = date('Y-m-d');
			$data['tipo'] = 'P-P';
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
 //Crea NC para la deuda de la retencion de IVA
		$sprm=array();
			$sprm['cod_prv']  = 'REIVA';
			$sprm['nombre']   = 'RETENCION DE I.V.A. POR COMPENSAR';
			$sprm['tipo_doc'] = 'NC';
			$sprm['numero']   = $mnumnc;
			$sprm['fecha']    = date('Y-m-d');
			$sprm['monto']    = $totalSaldo;
			$sprm['impuesto'] = 0;
			$sprm['abonos']   = $totalSaldo;
			$sprm['vence']    = date('Y-m-d');
			$sprm['observa1'] = 'RET/IVA A ND'.$mnumnd;
			//$data['observa2'] = $do->get('concept2');
			//$data['tipo_ref'] = 'CR';
			//$data['num_ref']  = $do->get('numero');
			//$data['montod']    = $montod;
			//$data['abonosd']    = $montod;
			$sprm['codigo']    = 'NOCON';
			$sprm['descrip']   = 'NOTA DE CONTABILIDAD';
			$sprm['montod']      = ROUND(($totalSaldo/$cdolar),2);
			$sprm['abonosd']      = ROUND(($totalSaldo/$cdolar),2);
			$data['estampa']  = date('Y-m-d');
			$data['hora']     = date('H:i:s');
			$sprm['transac']    = $transac;
			$sprm['usuario']    = $usuario;

			$this->db->insert('sprm', $sprm);

		//Crea ND para por deuda de la retencion de IVA
			$sprm['cod_prv']    = 'SENIA';
			$sprm['nombre']     = 'SENIAT-TESORERIA (RETIVA)';
			$sprm['tipo_doc']   = 'ND';
			$sprm['numero']     = $mnumnd;
			$sprm['fecha']      = date('Y-m-d');
			$sprm['monto']      = $totalSaldo;
			$sprm['impuesto']   = 0;
			$sprm['abonos']     = 0;
			//$sprm['abonos']     = $reteiva; //Ver nota de abajo
			$sprm['vence']      = date('Y-m-d');
			//$sprm['tipo_ref']   = $tipo_doc;
			//$sprm['num_ref']    = $mnumero;
			//$sprm['observa1']   = 'RET/IVA A '.$tipo_doc.$mnumero;
			$data['estampa']  = date('Y-m-d');
			$data['hora']     = date('H:i:s');
			$sprm['transac']    = $transac;
			$sprm['usuario']    = $usuario;
			//$sprm['control']    = $mcontrol;
	
			$sprm['codigo']     = 'NOCON';
			$sprm['descrip']    = 'NOTA DE CONTABILIDAD';
			$sprm['montod']      = ROUND(($totalSaldo/$cdolar),2);
			$sprm['abonosd']      = ROUND(($totalSaldo/$cdolar),2);
			$mSQL = $this->db->insert_string('sprm', $sprm);
			$ban=$this->db->simple_query($mSQL);
			if ($ban == false) {
				memowrite($mmSQL, 'sprm');
				return false;
			}
		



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
			$mSQL = "SELECT a.id,
				a.emision,
				a.nrocomp,
				a.clipro,
				a.nombre,
				a.rif,
	CONCAT_WS('' , a.periodo,a.nrocomp) AS compro,
				a.tipo_doc, #doc afecta 
				a.numero,   #doc afecta 

				a.transac,

				b.tipo_doc AS tipodoc,  #REf Proved 
				b.numero AS numsprm,    #REf Proved 
				a.reiva,CONCAT_WS(' - ', a.clipro, a.nombre) AS proveedor,
 			 IF(c.serie IS NULL AND d.serie IS NULL AND c.numero IS NULL AND d.numero IS NULL, 
       a.numero, 
       IF(c.serie IS NULL AND d.serie IS NULL, 
          IF(c.numero IS NOT NULL, c.numero, d.numero), 
          IF(c.serie IS NULL, d.serie, c.serie))) AS serie 
			from riva as a 
			join sprm as b ON a.transac=b.transac 
			LEFT JOIN scst AS c ON a.transac=c.transac
			LEFT JOIN gser AS d ON a.transac=d.transac
			where YEAR(a.emision)<=${year} AND MONTH(a.emision)<=${mes} AND a.tipo_doc <>'AN' AND MID(a.transac, 1, 1)<>'_'
			AND b.cod_prv = 'REIVA' AND b.monto <> b.abonos AND a.emision BETWEEN (SELECT fecha FROM semanas WHERE id = $sema) 
			AND (SELECT fin FROM semanas WHERE id = $sema)";

		}else{
			$mSQL = "SELECT a.id,
			a.emision,
			a.nrocomp,
			a.clipro,
			a.nombre,
			a.rif,CONCAT_WS(' - ', a.clipro, a.nombre) AS proveedor,
				CONCAT_WS('' , a.periodo,a.nrocomp) AS compro,

			a.tipo_doc, #doc afecta 
			a.numero,   #doc afecta 

			a.transac,

			b.tipo_doc AS tipodoc,  #REf Proved 
			b.numero AS numsprm,    #REf Proved 
			a.reiva,  IF(c.serie IS NULL AND d.serie IS NULL AND c.numero IS NULL AND d.numero IS NULL, 
       a.numero, 
       IF(c.serie IS NULL AND d.serie IS NULL, 
          IF(c.numero IS NOT NULL, c.numero, d.numero), 
          IF(c.serie IS NULL, d.serie, c.serie))) AS serie 
			from riva as a 
			join sprm as b ON a.transac=b.transac 
			LEFT JOIN scst AS c ON a.transac=c.transac
			LEFT JOIN gser AS d ON a.transac=d.transac
			where YEAR(a.emision)<=${year}  AND MONTH(a.emision)<=${mes} AND a.tipo_doc <>'AN' AND MID(a.transac, 1, 1)<>'_'
			AND b.cod_prv = 'REIVA' AND b.monto <> b.abonos AND a.emision";
		}
		
		
					
		$sql = $this->db->query($mSQL);
		$data['pgrete'] = $sql->result();
			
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

	function genetxt(){
		$this->load->helper('download');
		$dbnumero   = $this->input->post('dbnumero');

		$periodo = $this->input->post('periodo');
		//$fechah = $this->input->post('fechah');

		$valores = array_column($dbnumero, 'dbnumero');
		
		
				
				$valores_formateados = implode(", ", array_map(function($valor) {
					return "'" . $valor . "'";
				}, $valores));
	
			
				$mSQL="SELECT
					REPLACE(a.periodo,'-','') AS periodo,
					a.nrocomp, a.emision,
					'C' AS ticom,
					IF(a.tipo_doc='FC','01',IF(a.tipo_doc='ND','02',IF(a.tipo_doc='NC','03',0))) AS tipo,
					a.nombre, b.rif, a.numero,
					IF(a.nfiscal<>'',a.nfiscal,'0') AS nfiscal,
					a.general+geneimpu+exento-a.rebamonto AS total,
					a.general AS base,
					(a.reiva/(a.impuesto-a.rebamonto))*(a.geneimpu-a.rebamonto) AS rete,
					if(tipo_doc='FC','0',afecta) AS afecta,
					CONCAT(REPLACE(periodo,'-',''), a.nrocomp) AS comprobante,
					a.exento, a.tasa-a.reduiva AS tasa, '0' as impor, a.fecha, b.reteiva AS porcen
					FROM riva AS a
					JOIN sprv AS b ON a.clipro=b.proveed
					WHERE   a.periodo <='${periodo}' AND a.numero IN ($valores_formateados) AND MID(a.transac,1,1)<>'_'  AND a.tipo_doc<>'AN' AND a.general <> 0
					UNION ALL
					SELECT
					REPLACE(a.periodo,'-','') AS periodo,
					a.nrocomp,a.emision,
					'C' AS ticom,
					IF(a.tipo_doc='FC','01',IF(a.tipo_doc='ND','02',IF(a.tipo_doc='NC','03',0))) AS tipo,
					a.nombre,b.rif, a.numero,
					IF(a.nfiscal<>'',a.nfiscal,'0') AS nfiscal,
					a.reducida+a.reduimpu+exento AS total,
					a.reducida AS base,
					(a.reiva/a.impuesto)*a.reduimpu AS rete,
					if(a.tipo_doc='FC','0',a.afecta) AS afecta ,
					CONCAT(REPLACE(a.periodo,'-',''), a.nrocomp) AS comprobante,
					a.exento, a.tasaredu AS tasa, '0' AS impor, a.fecha, b.reteiva AS porcen
					FROM riva AS a
					JOIN sprv AS b ON a.clipro=b.proveed
					WHERE a.periodo <='${periodo}' AND a.numero IN ($valores_formateados) AND MID(a.transac,1,1)<>'_'  AND a.tipo_doc<>'AN' AND a.reducida <>0
					UNION ALL
					SELECT
					REPLACE(a.periodo,'-','') AS periodo,
					a.nrocomp,a.emision,
					'C' AS ticom,
					IF(a.tipo_doc='FC','01',IF(a.tipo_doc='ND','02',IF(a.tipo_doc='NC','03',0))) AS tipo,
					a.nombre,b.rif,a.numero,
					IF(a.nfiscal<>'',a.nfiscal,'0')AS nfiscal,
					a.adicional+a.adicimpu+exento AS total,
					a.adicional AS base,
					(a.reiva/a.impuesto)*a.adicimpu AS rete,
					IF(tipo_doc='FC','0',afecta) AS afecta ,
					CONCAT(REPLACE(a.periodo,'-',''), a.nrocomp) AS comprobante,
					a.exento, a.tasaadic AS tasa ,'0' AS impor, fecha, b.reteiva AS porcen
				FROM riva AS a
				JOIN sprv AS b ON a.clipro=b.proveed
				WHERE  a.periodo <='${periodo}' AND a.numero IN ($valores_formateados) AND MID(a.transac,1,1)<>'_'  AND a.tipo_doc<>'AN' AND adicional <>0 ORDER BY nrocomp";
			$query=$this->db->query($mSQL);
			$num_rows = $query->num_rows();
			$rem=array('.','-');
			$rif=str_replace($rem,'',$this->datasis->traevalor('RIF'));
			$line=$error='';
			if ($num_rows > 0) {
				foreach ($query->result_array() as $row) {
					$row['afecta']=trim($row['afecta']);
					$line.=trim($rif)."\t";
					$line.=trim($row["periodo"])."\t";
					$line.=trim($row["fecha"])."\t";
					$line.='C'."\t";
					$line.=trim($row["tipo"])."\t";
					$line.=str_replace($rem,'',trim($row['rif']))."\t";
					$line.=trim($row["numero"])."\t";
					$line.=trim($row["nfiscal"])."\t";
					$line.=number_format($row['total'],2,'.','')."\t";
					$line.=number_format($row['base'],2,'.','')."\t";
					$line.=number_format($row['rete'],2,'.','')."\t";
					$line.=(empty($row['afecta']))? '0':$row['afecta'];
					$line.="\t";
					$line.=trim($row['comprobante'])."\t";
					$line.=number_format($row['exento'],2,'.','')."\t";
					$line.=number_format($row['tasa'],2,'.','')."\t";
					$line.=number_format($row['impor'],0,'','');
					$line.="\r\n";
					
				}
			}else{
				$line="\r\n";
			}
			$nombre=str_replace('-','',$periodo);
			$nombre='Reten'.$nombre.'.txt';
			header('Content-Type: text/plain');
			echo($line);
			return ;
			}	
	function instalar(){}
}