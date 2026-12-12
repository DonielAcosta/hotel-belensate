<?php
$_arch_nombre='cclinc.fis';

$tipo_iva = 'A'; //'I' manda iva incluido, 'A' manda el iva adicional
$chancho  = 40 ; //cantidad de caracteres por lines (40 Bixolon, 33 aclas)


//*********************************
//Cantidad de decimales en los items
// 2 para la mayoria de las impresoras
// 0 para bixolon 350 v03 flag 21=12 y 63=01
// 1 para bixolon 350 v03 flag 21=11 y 63=01
// 3 para bixolon 812, Tally1125 flag 21=30 y 63=01 (2 decimales y montos 14 cifras)
$deci_item=2;

//*********************************
//Tipo de formato para las NC
// '1':formato viejo (Bixolon 350, 270, aclas)
// '2':formato nuevo (DT-230, 812)
$tipo_for = '1';

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);


$sel=array('a.tipo_doc','a.numero','a.cod_cli','a.fecha','a.monto','a.abonos','a.exento','a.montasa','a.tasa'
,'a.monredu','a.reducida','a.monadic','a.sobretasa','c.nombre AS concep','a.nfiscal'
,'b.nombre','TRIM(b.nomfis) AS nomfis','CONCAT_WS(\'\',TRIM(b.dire11),b.dire12) AS direc','b.rifci','b.telefono'
,'CONCAT_WS(\' \',observa1,observa2) AS observa','b.rifci','a.transac','a.codigo','a.descrip');
$this->db->select($sel);
$this->db->from('smov AS a');
$this->db->join('scli AS b' ,'a.cod_cli=b.cliente');
$this->db->join('botr AS c' ,'a.codigo=c.codigo','left');
$this->db->where('a.id'   , $id);
$this->db->where('a.tipo_doc','NC');
$mSQL_1 = $this->db->get();

if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha    = dbdate_to_human($row->fecha);
$vence    = '';
$numero   = $row->numero;
$cod_cli  = trim($row->cod_cli);
$rifci    = trim($row->rifci);
$nfiscal  = trim($row->nfiscal);
$nombre   = (empty($row->nomfis))? trim($row->nombre) : $row->nomfis;
$gtotal   = nformat($row->monto);
$direccion= wordwrap(trim($row->direc),$chancho,"\n");
$tipo_doc = $row->tipo_doc;
$telefono = trim($row->telefono);
$nomvend  = '';
$factura  = ($tipo_doc=='D')? $row->factura :'';
$base     = floatval($row->montasa);
$concep   = trim($row->concep);

if(!empty($nfiscal)) show_error('NC ya impresa');

$exento   = floatval($row->exento);
$tasa     = floatval($row->tasa);
$reducida = floatval($row->reducida);
$montasa  = floatval($row->montasa);
$monredu  = floatval($row->monredu);
$monadic  = floatval($row->monadic);
$sobretasa= floatval($row->sobretasa);

$observa  = wordwrap(str_replace(',',', ',$row->observa),$chancho, "\n");
$codigo   = trim($row->codigo);
$descrip  = trim($row->descrip);
$monto    = nformat($row->monto);

$dd=explode("\n",$direccion);
foreach($dd as $iid=>$val){
	$obj ='direc'.$iid;
	$$obj=$val;
}
if(!isset($direc1)){
	$direc1='';
}

$dbtipo_doc = $this->db->escape($tipo_doc);
$dbnumero   = $this->db->escape($numero);

$lineas = 0;
$uline  = array();

$sel=array('b.tipo_doc','b.numero','b.fecha','b.monto','b.abono','b.reten','b.ppago','b.cambio','b.mora','b.reteiva');
$this->db->select($sel);
$this->db->from('smov AS a');
$this->db->join('itccli AS b','a.tipo_doc = b.tipoccli AND a.numero=b.numccli AND a.cod_cli=b.cod_cli');
$this->db->where('a.cod_cli' ,$row->cod_cli);
$this->db->where('a.tipo_doc',$row->tipo_doc);
$this->db->where('a.numero'  ,$row->numero);
$this->db->where('a.fecha'   ,$row->fecha);
$mSQL_2 = $this->db->get();
$detalle  = $mSQL_2->result();
$art_cana = $mSQL_2->num_rows();

if($art_cana==0){
	$sel=array('b.tipo_doc','b.numero','b.fecha','b.totalg AS monto','a.monto AS abono');
	$this->db->select($sel);
	$this->db->from('smov AS a');
	$this->db->join('sfac AS b','b.tipo_doc = a.tipo_ref AND b.numero=a.num_ref AND a.cod_cli=b.cod_cli');
	$this->db->where('a.cod_cli' ,$row->cod_cli);
	$this->db->where('a.tipo_doc',$row->tipo_doc);
	$this->db->where('a.numero'  ,$row->numero);
	$this->db->where('a.fecha'   ,$row->fecha);
	$this->db->limit(1);
	$mSQL_2 = $this->db->get();
	$detalle  = $mSQL_2->result();
	$art_cana = $mSQL_2->num_rows();
}

if($tipo_for=='2'){
	$afecta   = $detalle[0]->numero;
	$dbafecta = $this->db->escape($afecta);
	$derow    = $this->datasis->damerow("SELECT nfiscal,maqfiscal,fecha FROM sfac WHERE tipo_doc='F' AND numero=${dbafecta}");
	if(empty($derow)){
		show_error('Factura inexistente');
	}
}

$doc   = 'd';
$gtasa = '1';
$gredu = '2';
$gadic = '3';
$gexeb = '0';

$encab  = 'CLIENTE: '.str_pad($cod_cli,9).' REF.:NC'.$numero."\n";
if($tipo_for=='1'){
	$encab .= $nombre."\n";
	$encab .= 'RIF:'.str_pad($rifci,14)."\n";
}
$encab .= $direccion."\n";
$encab .= "IMPUTABLE A: ${descrip}\n";
$encab .= 'POR CONCEPTO DE:'.$observa;

$encab  = wordwrap($encab,$chancho ,"\n");
$arr_lin= explode("\n",$encab);
foreach($arr_lin as $i=>$linea){
	$o=$i+1;
	if(strlen(trim($linea))>0){
		echo 'i'.str_pad($o,2,'0', STR_PAD_LEFT).$linea."\n";
	}
}

if($tipo_for=='2'){
	echo 'iR*'.$rifci."\n";
	echo 'iS*'.$nombre."\n";
	echo 'iF*'.trim($derow['nfiscal'])."\n";
	echo 'iI*'.trim($derow['maqfiscal'])."\n";
	echo 'iD0'.dbdate_to_human($derow['fecha'],'d/m/y')."\n";
}

$arr_montasas = array('montasa','monradu','monadic');
$arr_tasas    = array('tasa','reducida','sobretasa');
foreach ($detalle as $items){

	$dbtipo_doc= $this->db->escape(substr($items->tipo_doc,0,1));
	$dbnumero  = $this->db->escape($items->numero);

	//Descripcion
	$nnfiscal= $this->datasis->dameval("SELECT nfiscal FROM sfac WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero}");
	$descrip = 'Factura:'.$nnfiscal.' Ref.:'.trim($items->numero);

	$ctt=$ctr=$cta=$cte=true;
	for($ii=0;$ii<3;$ii++){
		$vtasa = 0;
		$vmonto= 0;
		if($exento>0 && $cte){
			echo $doc.$gexeb;
			$vtasa = 0;
			$vmonto= $exento;
			$cte = false;
		}else if($tasa>0 && $ctt){
			echo $doc.$gtasa;
			$vtasa = $tasa;
			$vmonto= $montasa;
			$ctt = false;
		}else if($reducida >0 && $ctr){
			echo $doc.$gredu;
			$vtasa = $reducida;
			$vmonto= $monredu;
			$ctr = false;
		}else if($sobretasa>0 && $cta){
			echo $doc.$gadic;
			$vtasa = $sobretasa;
			$vmonto= $monadic;
			$cta = false;
		}

		if($tipo_iva=='I'){
			$precio = number_format($vtasa+$vmonto,$deci_item,'','');
		}else{
			$precio = number_format($vmonto,$deci_item,'','');
		}

		$cana   = number_format(1,3,'','');
		if($vtasa+$vmonto>0){
			echo str_pad($precio,10,'0',0).str_pad($cana,8,'0',0);
			echo substr($descrip,0,38)."\n";
		}
	}
}
echo "101\n";
?>
