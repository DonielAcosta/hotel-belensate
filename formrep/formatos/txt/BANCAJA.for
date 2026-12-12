<?php
$maxlin = 33; //Maximo de lineas de items.

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

$mSQL_1 = $this->db->query("SELECT * FROM bcaj a WHERE a.id=${dbid}");

if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha     = dbdate_to_human($row->fecha);
$numero    = trim($row->numero);

$efectivo  = $row->efectivo;
$cheques   = $row->cheques;
$tarjeta   = $row->tarjeta;
$tdebito   = $row->tdebito;

$comision = $row->comision;
$islr     = $row->islr;

$monto    = $row->monto;
$envia    = $row->envia;
$bancoe   = $row->bancoe;
$tipoe    = $row->tipoe;
$numeroe  = $row->numeroe;
$recibe   = $row->recibe;
$bancor   = $row->bancor;
$tipor    = $row->tipor;
$numeror  = $row->numeror;
$concepto = $row->concepto;
$concep2  = $row->concep2;

$mCTAE = $this->datasis->dameval("SELECT numcuent FROM banc WHERE codbanc='".$envia."' ");
$mCTAR = $this->datasis->dameval("SELECT numcuent FROM banc WHERE codbanc='".$recibe."'");
$titulo1 = $this->datasis->traevalor('TITULO1');
$titulo2 = $this->datasis->traevalor('TITULO2');
$titulo3 = $this->datasis->traevalor('TITULO3');
$rif     = $this->datasis->traevalor('RIF');

//Detalle
$dbdeposito = $this->db->escape($row->numero);
$mSQL = '
SELECT a.deposito, a.cod_cli, MID(b.nombre,1,35) nombre, CONCAT(a.tipo_doc, a.numero) numero, a.num_ref cheque, MID(c.nomb_banc,1,15) banco, a.monto
FROM sfpa a 
JOIN scli b ON a.cod_cli = b.cliente
JOIN tban c ON a.banco = c.cod_banc
WHERE a.tipo = "CH" AND a.deposito='.$dbdeposito;

$mSQL_2 = $this->db->query($mSQL);
$detalle  = $mSQL_2->result();

echo "\n";
echo "       ".chr(15).chr(14).$titulo1.chr(18)."     RIF: ".$rif." \n";
echo "       ".chr(15).        $titulo2." ".$titulo3.chr(18)."\n";
echo "\n";

echo chr(15).chr(14)."        COMPROBANTE DE DEPOSITO No. ".$numero.chr(18)."          FECHA: ".$fecha.chr(18)."\n";

echo chr(15)."       -----------------------------------------------------------------------------------------------------------------------------".CHR(18)."\n";
//echo chr(15).chr(14)."       EFECTIVO CONSIGNADO A BANCOS: ".chr(18)."\n";

//echo "                   Monto en Billetes y Monedas             ".str_pad(nformat($efectivo,2),12,' ',STR_PAD_LEFT).chr(18)."\n";
//echo "                   Monto en Cheques                        ".str_pad(nformat($cheques, 2),12,' ',STR_PAD_LEFT).chr(18)."\n";
//echo "                   Monto en Tarjeta de Credito             ".str_pad(nformat($tarjeta, 2),12,' ',STR_PAD_LEFT).chr(18)."\n";
//echo "                   Monto en Tarjeta de Debito              ".str_pad(nformat($tdebito, 2),12,' ',STR_PAD_LEFT).chr(18)."\n";
//echo chr(15)."       -----------------------------------------------------------------------------------------------------------------------------".CHR(18)."\n";

echo chr(15).chr(14)."                                 MONTO TOTAL DEL DEPOSITO ".str_pad(nformat($efectivo+$cheques+$tarjeta+$tdebito,2),12,' ',STR_PAD_LEFT).chr(18)."\n\n";

//echo chr(15).chr(14)."       MENOS DEDUCCIONES: ".chr(18)."\n";
//echo "                   Por Comision Trajetas                   ".str_pad(nformat($comision,2),12,' ',STR_PAD_LEFT).chr(18)."\n";
//echo "                   Por Retencion I.S.L.R.                  ".str_pad(nformat($islr,2),12,' ',STR_PAD_LEFT).chr(18)."\n";
//echo chr(15)."       -----------------------------------------------------------------------------------------------------------------------------".CHR(18)."\n";

//echo chr(15).chr(14)."                                       Total Deducciones   ".str_pad(nformat($comision+$islr,2),12,' ',STR_PAD_LEFT).chr(18)."\n";
//echo chr(15)."                                                          --------------------------------------------------------------------------".chr(18)."\n";
//echo chr(15).chr(14)."                                 Monto Neto del Deposito   ".str_pad(nformat($monto,2),12,' ',STR_PAD_LEFT).chr(18)."\n";

//echo chr(15)."       -----------------------------------------------------------------------------------------------------------------------------".chr(18)."\n\n";

echo "       CAJA QUE ENVIA      : ".trim($envia)." ".trim($bancoe)."  C.C. No.: ".$mCTAE."\n";
echo "       EGRESO NUMERO       : ".$tipoe.": ".$numeroe."";
$mSalida = "
       BANCO QUE RECIBE    : ".$recibe." ".$bancor."  C.C. No.: ".$mCTAR."
       INGRESO NUMERO      : ".$tipor.": ".$numeror.chr(18)."\n";

//".chr(15)."       -----------------------------------------------------------------------------------------------------------------------------".chr(18)."
//       CONCEPTO            : ".chr(15).trim($concepto)." ".$concep2.chr(18)."
//".chr(15)."       -----------------------------------------------------------------------------------------------------------------------------".chr(18)."\n";

$mSalida .= chr(15)."       -----------------------------------------------------------------------------------------------------------------------------".chr(18)."\n";
	$i = 0; 
	foreach ($detalle as $sfpa){ 
		$i++; 
			$mSalida .=  '     '.chr(15).$sfpa->cod_cli." "; 
			$mSalida .=  str_pad($sfpa->nombre,40,' ')." ";
			$mSalida .=  str_pad($sfpa->numero,12,' ')." "; 
			$mSalida .=  str_pad($sfpa->banco,20," ")." ";  
			$mSalida .=  str_pad($sfpa->cheque,15,' ')." "; 
			$mSalida .=  str_pad(nformat($sfpa->monto),18,' ',STR_PAD_LEFT).chr(18)."\n"; 
	}
	//$mSalida .= '                              TOTAL: '.nformat($cheques)."\n";
$mSalida .= chr(15)."       -----------------------------------------------------------------------------------------------------------------------------".chr(18)."\n";

echo $mSalida;
?>
