<?php
/**
 * ProteoERP
 *
 * @autor    Doniel Acosta
 * @license  GNU GPL v3
 */

defined('BASEPATH') or exit('No direct script access allowed');
class Facdigital {
	var $ci;
	
	function __construct(){
		$this->ci =& get_instance();
	}

	//******************************************************************
	// Cuerpo de la factura
	function cuerpo_factura($numero){
		$fecha = $this->ci->datasis->dameval('SELECT fecha FROM sfac WHERE tipo_doc="F" AND numero="'.$numero.'"');
		$dolar = $this->ci->datasis->tasafecha($fecha,'oficial');
		$mSQL = "
		SELECT 
			(SELECT valor FROM valores WHERE nombre='RIF') rif,
			a.id                         trackingid,
			a.nombre                     nombrecliente,
			a.rifci                      rifcedulacliente,
			b.email                      emailcliente,
			if(MID(b.rifci,1,1)='J',3,1) idtipocedulacliente, 
			1                            idtipodocumento,
			MID(REPLACE(b.dire11,'\n',' '),1,200)   direccioncliente,
			MID(b.telefono,1,20)         telefonocliente, 
			a.totals     subtotal, 
			a.exento     exento, 
			i.tasa       tasag, 
			a.montasa    baseg, 
			a.tasa       impuestog,
			i.redutasa   tasar, 
			a.monredu    baser, 
			a.reducida   impuestor,
			i.sobretasa  tasaa, 
			a.monadic    basea, 
			a.sobretasa  impuestoa,
			0.00         tasaigtf,  
			0.00         baseigtf,  
			0.00         impuestoigtf,
			a.totalg     total,
			if(b.email>'',1,0) sendmail,
			NULL relacionado,
			NULL sucursal,
			a.numero numerointerno, 
			${dolar} tasacambio,
			replace(COALESCE(c.observa,''), '\n', ' ') observacion,
			''                     campo_1,
			''                     campo_2,
			''                     campo_3,
			''                     campo_4,
			''                     campo_5,
			''                     campo_6,
			''                     campo_7,
			d.ruta                 campo_8,
			h.nombre               campo_9,
			c.numero               campo_10,
			c.ordprod              campo_11,
			''                     campo_12,
			a.vence                campo_13,
			a.cod_cli              campo_14,
			COALESCE(c.observa,'') campo_15,
			COALESCE(b.sicm,'')    campo_16,
			'' cuerpofactura,
			'' formasdepago
		FROM sfac a
			 JOIN scli     b ON a.cod_cli  = b.cliente
		LEFT JOIN pfac     c ON c.factura  = a.maestra
		LEFT JOIN sclitrut d ON d.cliente  = b.cliente
		LEFT JOIN vend     h ON h.vendedor = b.vendedor
		     JOIN (SELECT * FROM civa ORDER BY fecha DESC LIMIT 1) i 
		WHERE a.numero='${numero}' AND a.tipo_doc='F'";
		$sfac = $this->ci->datasis->damereg($mSQL);
		
		if(empty($sfac)) die($mSQL);
		// Transforma a numero los que lo requieran
		$sfac['idtipodocumento'] = $sfac['idtipodocumento']+0;
		return $sfac;
		
	}

	//******************************************************************
	// Detalle de la factura
	function detalle_factura($numero){
		$mSQL= "
			SELECT
				a.codigoa                             codigo, 
				a.desca                               descripcion,
				''                                    comentario,
				round(a.totali/(a.cana-a.bonifica),2) precio,
				ROUND(a.cana-a.bonifica,0)            cantidad,
				a.iva                                 tasa,
				round(a.preca*a.iva/100,2)            impuesto,
				0                                     descuento,
				IF(a.iva=0,'False','True')            exento,
				a.totali                              monto
			FROM sitems2 a
			WHERE a.tipoa='F' AND a.numa = '${numero}'";
		return $this->ci->datasis->dameareg($mSQL);
	}

	//******************************************************************
	// Revisar la factura
	function totales_fac($tipo, $numero){
		$mSQL = "
		SELECT 
			a.fecha, b.cod_cli, a.tipoa, a.numa, b.referen, 
			b.totalg ftotalg,
			GROUP_CONCAT(a.lote)           campo_1,
			GROUP_CONCAT(a.desc1)          campo_2,
			GROUP_CONCAT(a.desc2)          campo_3,
			GROUP_CONCAT(a.desc3)          campo_4,
			GROUP_CONCAT(MID(a.vence,1,7)) campo_5,
			GROUP_CONCAT(a.desc4)          campo_6,
			GROUP_CONCAT(a.bonifica)       campo_7,
			GROUP_CONCAT(a.pvp)            campo_12,
			sum(a.tota)                          totals,    
			sum(ROUND(tota*(100+a.iva)/100,2))   totalg, 
			sum(ROUND(tota*(100+a.iva)/100,2))-sum(a.tota) impuesto, 
			sum(a.tota*(a.iva<>0))                         montasa,
			sum(a.tota*(a.iva=0))                          exento
		FROM sitems2 a 
		JOIN sfac b ON a.numa=b.numero AND a.tipoa=b.tipo_doc 
		WHERE a.tipoa = '${tipo}' AND a.numa ='${numero}'
		GROUP BY a.numa";
		return $this->ci->datasis->damereg($mSQL);
	}

	//******************************************************************
	// Facturacion
	public function digifactu($numero){
		$inicio = microtime(true);
		// Encabezado de la factura
		$sfac = $this->cuerpo_factura($numero);

		// Totales de detalle
		$itemstota = $this->totales_fac('F', $numero);

		// Genera el array del detalle
		$items = $this->detalle_factura($numero);

		// Llena los campos listas
		$sfac['campo_1']  = $itemstota['campo_1'];
		$sfac['campo_2']  = $itemstota['campo_2'];
		$sfac['campo_3']  = $itemstota['campo_3'];
		$sfac['campo_4']  = $itemstota['campo_4'];
		$sfac['campo_5']  = $itemstota['campo_5'];
		$sfac['campo_6']  = $itemstota['campo_6'];
		$sfac['campo_7']  = $itemstota['campo_7'];
		$sfac['campo_12'] = $itemstota['campo_12'];

		$sfac['cuerpofactura'] = $items;

		if($itemstota['campo_1']=='C')
			$sfac['formasdepago'] = [['forma'=>'Credito','valor'=>$itemstota['ftotalg'] ]];
		else 
			$sfac['formasdepago'] = [['forma'=>'Contado','valor'=>$itemstota['ftotalg'] ]];

		$url    = "https://api-test.novusfactura.net/facturacion/v2";
		$resurl = $this->envianovus($url,$sfac);
		$salida = '';
		// Cierra la solicitud de la peticion a la api
		if ($resurl['error']) {
			$salida = "Error en la solicitud: ".$resurl['error'];
		} else {
			// Verifica si la respuesta fue exitosa
			if($resurl['status'] === 200 ) {
				$response = json_decode($resurl['response'], true);

				$numdoc   = $response['data']['numerodocumento'];
				$ident    = $response['data']['identificador'];
				$corelat  = $response['data']['corelativo'];
				$dhora    = $response['data']['datatime'];
				$fecha    = $response['data']['fecha'];
				$hora     = $response['data']['hora'];

				$mSQL = "UPDATE sfac SET nfiscal='${numdoc}' WHERE tipo_doc='F' AND numero='${numero}'";
				$this->ci->db->query($mSQL);

				$mSQL = "UPDATE smov SET nfiscal='${numdoc}' WHERE tipo_doc='F' AND numero='${numero}'";
				$this->ci->db->query($mSQL);

				$fin = microtime(true);

				$tardo = round($fin-$inicio,3);

				logusu('FACDIGITAL',"Numero ${numdoc} de control a la factura ${numero} Tiempo: ".$tardo );
				$salida =           "Numero ${numdoc} de control a la factura ${numero} Tiempo: ".$tardo;
			} else {
				$response = json_decode($resurl['response'], true);
				$salida   = $resurl['response']; //$response['message']['error']['message'];
				logusu('FACFIGITAL',"Error: ".$resurl['response'] );
			}
		}
		return $salida;
    }


	//******************************************************************
	// Anular Factura
	public function digianulafac($numero){
		$rif = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$num = $this->ci->datasis->damereg("SELECT nfiscal, COALESCE(observa,'') observa FROM sfac WHERE numero='${numero}' ");

		$data = array(
			"numerodocumento" => $num['nfiscal'],
			"observacion"     => $num['observa'],
			"rif"             => $rif
		);
		$url    = "https://api-test.novusfactura.net/anulacion/v2";
		$resurl = $this->envianovus($url,$data);

		$salida = '';
		// Cierra la solicitud de la peticion a la api
		if ($resurl['error']) {
			$salida = "Error en la solicitud: ".$resurl['error'];
			//echo "Error en la solicitud: " . $err;
		} else {
			$response_data = json_decode($response, true);
			// Verifica si la respuesta fue exitosa
			if($http_status === 200 ) {
				// Guarda los campos de data en variables o en tu base de datos
				logusu('FACFIGITAL',"Se anulo el documento ${numero} C/Fiscal ".$num['nfiscal'] );
				$salida = "Se anulo el documento ${numero} C/Fiscal ".$num['nfiscal'];
			} else {
				$response = json_decode($resurl['response'], true);
				$salida   = $response['message']['error']['message'];
				logusu('FACFIGITAL',"Error: ".$response['message']['error']['message'] );
			}
		}
		return $salida;
	}

	//******************************************************************
	// Cuerpo de la devolucion
	function cuerpo_devo($numero){
		$fecha = $this->ci->datasis->dameval('SELECT fecha FROM sfac WHERE tipo_doc="F" AND numero="'.$numero.'"');
		$dolar = $this->ci->datasis->tasafecha($fecha,'oficial');
		$mSQL = "
		SELECT 
			(SELECT valor FROM valores WHERE nombre='RIF') rif,
			a.id                          trackingid,
			a.nombre                      nombrecliente,
			a.rifci                       rifcedulacliente,
			b.email                       emailcliente,
			if(MID(b.rifci,1,1)='J',3,1)  idtipocedulacliente, 
			3                             idtipodocumento,
			MID(replace(b.dire11,'\n',' '),1,200)    direccioncliente,
			MID(b.telefono,1,20)          telefonocliente, 
			a.totals                      subtotal, 
			a.exento                      exento, 
			i.tasa                        tasag, 
			a.montasa                     baseg, 
			a.tasa                        impuestog,
			i.redutasa                    tasar, 
			a.monredu                     baser, 
			a.reducida                    impuestor,
			i.sobretasa                   tasaa, 
			a.monadic                     basea, 
			a.sobretasa                   impuestoa,
			0.00                          tasaigtf,  
			0.00                          baseigtf,  
			0.00                          impuestoigtf,
			a.totalg                      total,
			if(b.email>'',1,0)            sendmail,
			if(w.nfiscal>'',w.nfiscal,w.numero) relacionado,
			NULL                          sucursal,
			a.numero                      numerointerno, 
			${dolar}                      tasacambio,
			replace(a.observa, '\n', ' ') observacion,
			''                            campo_1,
			''                            campo_2,
			''                            campo_3,
			''                            campo_4,
			''                            campo_5,
			''                            campo_6,
			''                            campo_7,
			d.ruta                        campo_8,
			h.nombre                      campo_9,
			COALESCE(c.numero,'')         campo_10,
			COALESCE(c.ordprod,'')        campo_11,
			''                            campo_12,
			a.vence                       campo_13,
			a.cod_cli                     campo_14,
			COALESCE(c.observa,'')        campo_15,
			COALESCE(b.sicm,'')           campo_16,
			1                             tipoformato,
			''                            cuerpofactura,
			''                            formasdepago
		FROM sfac a
		     JOIN scli b     ON a.cod_cli  = b.cliente
		LEFT JOIN sclitrut d ON d.cliente  = b.cliente
		     JOIN sfac w     ON a.factura  = w.numero AND w.tipo_doc ='F'
		LEFT JOIN pfac c     ON c.factura  = w.maestra
		LEFT JOIN vend h     ON h.vendedor = b.vendedor
		     JOIN (SELECT * FROM civa ORDER BY fecha DESC LIMIT 1) i 
		WHERE a.numero='${numero}' AND a.tipo_doc='D'";

		$sfac = $this->ci->datasis->damereg($mSQL);
		
		// Transforma a numero los que lo requieran
		$sfac['idtipodocumento'] = $sfac['idtipodocumento']+0;
		$sfac['tipoformato']     = $sfac['tipoformato']+0;
		return $sfac;
	}

	//******************************************************************
	// Detalle de la factura
	function detalle_devo($numero){
		$mSQL= "
			SELECT
				a.codigoa                             codigo, 
				a.desca                               descripcion,
				''                                    comentario,
				ROUND(a.totali/(a.cana-a.bonifica),2) precio,
				ROUND(a.cana-a.bonifica,0)            cantidad,
				a.iva                                 tasa,
				ROUND(a.preca*a.iva/100,2)            impuesto,
				0                                     descuento,
				IF(a.iva=0,'False','True')            exento,
				a.totali                              monto
			FROM sitems2 a
			WHERE a.tipoa='D' AND a.numa = '${numero}'";
		return $this->ci->datasis->dameareg($mSQL);
	}

	//******************************************************************
	// Totales de la devolucion
	function totales_devo($tipo, $numero){
		$mSQL = "
		SELECT 
			a.fecha, b.cod_cli, a.tipoa, a.numa, b.referen, 
			b.totalg ftotalg,
			GROUP_CONCAT(a.lote)                           campo_1,
			GROUP_CONCAT(a.desc1)                          campo_2,
			GROUP_CONCAT(a.desc2)                          campo_3,
			GROUP_CONCAT(a.desc3)                          campo_4,
			GROUP_CONCAT(MID(a.vence,1,7))                 campo_5,
			GROUP_CONCAT(a.desc4)                          campo_6,
			GROUP_CONCAT(a.bonifica)                       campo_7,
			GROUP_CONCAT(a.pvp)                            campo_12,
			sum(a.tota)                                    totals,    
			sum(ROUND(tota*(100+a.iva)/100,2))             totalg, 
			sum(ROUND(tota*(100+a.iva)/100,2))-sum(a.tota) impuesto, 
			sum(a.tota*(a.iva<>0))                         montasa,
			sum(a.tota*(a.iva=0))                          exento
		FROM sitems2 a 
		JOIN sfac b ON a.numa=b.numero AND a.tipoa=b.tipo_doc 
		WHERE a.tipoa = '${tipo}' AND a.numa ='${numero}'
		GROUP BY a.numa";
		$tota = $this->ci->datasis->damereg($mSQL); 

		return $tota;
	}

	//******************************************************************
	// Devolucion
	public function digidevo($numero){
		$inicio = microtime(true);
		$rif  = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$sfac = $this->cuerpo_devo($numero);

		// Totales de detalle
		$itemstota = $this->totales_devo('D', $numero);

		// Genera el array del detalle
		$items = $this->detalle_devo($numero);

		// Llena los campos listas
		$sfac['campo_1']  = $itemstota['campo_1'];
		$sfac['campo_2']  = $itemstota['campo_2'];
		$sfac['campo_3']  = $itemstota['campo_3'];
		$sfac['campo_4']  = $itemstota['campo_4'];
		$sfac['campo_5']  = $itemstota['campo_5'];
		$sfac['campo_6']  = $itemstota['campo_6'];
		$sfac['campo_7']  = $itemstota['campo_7'];
		$sfac['campo_12'] = $itemstota['campo_12'];

		$sfac['cuerpofactura'] = $items;

		if($itemstota['campo_1']=='C')
			$sfac['formasdepago'] = [['forma'=>'Credito','valor'=>$itemstota['ftotalg'] ]];
		else 
			$sfac['formasdepago'] = [['forma'=>'Contado','valor'=>$itemstota['ftotalg'] ]];

		$url    = "https://api-test.novusfactura.net/facturacion/v2";
		$resurl = $this->envianovus($url,$sfac);
		$salida = '';
		// Cierra la solicitud de la peticion a la api
		if ($resurl['error']) {
			$salida = "Error en la solicitud: ".$resurl['error'];
		} else {
			// Verifica si la respuesta fue exitosa
			if($resurl['status'] === 200 ) {
				$response = json_decode($resurl['response'], true);

				$numdoc   = $response['data']['numerodocumento'];
				$ident    = $response['data']['identificador'];
				$corelat  = $response['data']['corelativo'];
				$dhora    = $response['data']['datatime'];
				$fecha    = $response['data']['fecha'];
				$hora     = $response['data']['hora'];

				$mSQL = "UPDATE sfac SET nfiscal='${numdoc}' WHERE tipo_doc='D' AND numero='${numero}'";
				$this->ci->db->query($mSQL);

				$mSQL = "UPDATE smov SET nfiscal='${numdoc}' WHERE tipo_doc='D' AND numero='${numero}'";
				$this->ci->db->query($mSQL);

				$fin = microtime(true);

				$tardo = round($fin-$inicio,3);

				logusu('FACDIGITAL',"Numero ${numdoc} de control a la devolucion ${numero} Tiempo: ".$tardo );
				$salida =           "Numero ${numdoc} de control a la devolucion ${numero} Tiempo: ".$tardo;
			} else {
				$response = json_decode($resurl['response'], true);
				$salida   = var_export($response,true);
				logusu('FACFIGITAL',"Error: ".var_export($response,true) );
			}
		}
		return $salida;
	}

	//******************************************************************
	// Anulacion de nota de credito por devolucion
	public function digianuladevo($numero){
		$rif  = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$sfac = $this->ci->datasis->damereg("SELECT nfiscal,COALESCE(observa,'') observa FROM sfac WHERE numero='${numero}'");
		$data = array(
			"numerodocumento" => $sfac['nfiscal'],
			"observacion"     => $sfac['observa'],
			"rif"             => $rif
		);
		$json_data = json_encode($data);
	
		$url    = "https://api-test.novusfactura.net/anulacion/v2";
		$resurl = $this->envianovus($url,$sfac);

		if ($resurl['error']) {
			$salida = "Error en la solicitud: ".$resurl['error'];
		} else {
			// Verifica si la respuesta fue exitosa
			if($resurl['status'] === 200 ) {
				$response = json_decode($resurl['response'], true);
				// Guarda los campos de data en variables o en tu base de datos
				$mensaje = $response_data['data']['message'];
				logusu('FACDIGITAL',"Anulada ${numdoc} de control a la devolucion ${numero} Tiempo: " );
				$salida =           "Numero ${numdoc} de control a la devolucion ${numero} Tiempo: ";
			} else {
				$response = json_decode($resurl['response'], true);
				$salida   = var_export($response,true);
				logusu('FACFIGITAL',"Error: ".var_export($response,true) );
			}
		}
		return $salida;
	}
	
	//******************************************************************
	// Nota de credito financiera
	public function diginotacred($numero){
		$num_ref = $this->ci->datasis->dameval("SELECT a.num_ref FROM smov a WHERE a. numero='$numero' AND a.tipo_doc='NC'AND a.tipo_ref='AB'");
		$num_ref = empty($num_ref) ? '' : $num_ref;
	
		$rif        = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$ivapri     = $this->ci->datasis->dameval('SELECT tasa  FROM civa ORDER BY fecha DESC LIMIT 1');
		$tasadolar  = $this->ci->datasis->tasafecha('oficial'); //dolar del dia
		$data       = array();
		$cuerpofactura = array();
/*
		$mSQL= "
		SELECT a.id ide, a.cod_cli, d.nombre, d.rifci,
			CASE
			WHEN SUBSTRING(d.rifci, 1, 1) = 'J' THEN 3
			WHEN SUBSTRING(d.rifci, 1, 1) = 'V' THEN 1
			WHEN SUBSTRING(d.rifci, 1, 1) = 'E' THEN 1
			WHEN SUBSTRING(d.rifci, 1, 1) = 'C' THEN 1
			ELSE SUBSTRING(d.rifci, 1, 1) END AS tipo,
			d.dire11, d.telefono, d.email, d.sicm, f.nfiscal fiscalsfac, a.nfiscal as fiscalsmov,a.numero as numI,
			CASE
			WHEN a.tipo_doc = 'NC' THEN 3 END AS tipo_doc,
			a.exento, a.montasa, a.impuesto AS iva, (a.monto-impuesto) AS subtotal, a.monto AS total, h.ruta, if(c.tipo_doc = 'D',
			if(c.factura is null, bb.numero, c.factura), if(bb.numero is null, gg.numero, 'N/A')) AS afectada, bb.numero as afe,
			CONCAT(if(bb.control IS NULL,'',bb.control),if(gg.control IS NULL,'', gg.control)) AS control, a.descrip,
			bb.abono,IF(c.referen='P', 'Prepagado',IF(c.referen='E', 'Efectivo',IF(c.referen='C', 'Crédito',IF(c.referen='M',
			'Mixto', 'OtraCondición')))) AS referen, a.num_ref
			FROM smov a
			JOIN scli d ON a.cod_cli=d.cliente
			LEFT JOIN sclitrut h ON h.cliente=d.cliente
			LEFT JOIN sfac c ON a.numero = c.numero AND c.tipo_doc = 'D'
			LEFT JOIN sfac f ON c.factura = f.numero AND f.tipo_doc = 'F'
			LEFT JOIN (SELECT j.nfiscal control, b.tipo_doc, b.numero, j.monto, j.fecha, sum(b.abono) as abono, b.numccli numnc, b.transac, b.id FROM itccli b
			join smov j ON b.numero = j.numero and b.tipo_doc = j.tipo_doc AND j.tipo_doc in('FC','ND') LEFT JOIN sfac k ON b.numero = k.numero AND k.tipo_doc = 'F'
			WHERE b.tipoccli ='NC' AND b.numccli ='$numero' GROUP BY b.tipo_doc, b.numero) bb ON a.numero = bb.numnc AND a.transac = bb.transac
			LEFT JOIN (SELECT k.nfiscal control, g.numero, h.monto, h.fecha, g.transac, g.numccli, g.id FROM itccli g join smov h ON
			g.numero = h.numero AND h.tipo_doc IN ('FC') LEFT JOIN sfac k ON g.numero = k.numero AND k.tipo_doc = 'F' WHERE g.tipoccli
			='AB' AND g.numccli ='$num_ref' ORDER BY g.id DESC LIMIT 1) gg ON a.num_ref = gg.numccli and a.transac = gg.transac
			WHERE a.numero='$numero' AND a.tipo_doc='NC'
			GROUP BY bb.id";
*/

		$mSQL= "
		SELECT a.id ide, a.cod_cli, d.nombre, d.rifci, if(MID(d.rifci,1,1)='J',3,1) AS tipo, d.dire11, d.telefono, 
			d.email, d.sicm, f.nfiscal fiscalsfac, a.nfiscal as fiscalsmov,a.numero as numI, 3 tipo_doc, a.exento, 
			a.montasa, a.impuesto iva, (a.monto-impuesto) AS subtotal, a.monto total, h.ruta, 
			if(c.tipo_doc = 'D', if(c.factura is null, bb.numero, c.factura), if(bb.numero is null, gg.numero, 'N/A')) afectada, 
			bb.numero afe, CONCAT(if(bb.control IS NULL,'',bb.control),if(gg.control IS NULL,'', gg.control)) control, 
			a.descrip, bb.abono,
			ELT(FIND_IN_SET(COALESCE(c.referen,'O'),'P,E,C,M,O'),'Proforma','Contado','Crédito','Contado','Otra') referen,
			a.num_ref
		FROM smov a
		JOIN scli d ON a.cod_cli=d.cliente
		LEFT JOIN sclitrut h ON h.cliente=d.cliente
		LEFT JOIN sfac c ON a.numero = c.numero AND c.tipo_doc = 'D'
		LEFT JOIN sfac f ON c.factura = f.numero AND f.tipo_doc = 'F'
		LEFT JOIN (
			SELECT j.nfiscal control, b.tipo_doc, b.numero, j.monto, j.fecha, sum(b.abono) as abono, b.numccli numnc, b.transac, b.id 
			FROM itccli b
			JOIN smov j ON b.numero = j.numero and b.tipo_doc = j.tipo_doc AND j.tipo_doc in('FC','ND') 
			LEFT JOIN sfac k ON b.numero = k.numero AND k.tipo_doc = 'F'
			WHERE b.tipoccli ='NC' AND b.numccli ='${numero}' GROUP BY b.tipo_doc, b.numero
		) bb ON a.numero = bb.numnc AND a.transac = bb.transac
		LEFT JOIN (
			SELECT k.nfiscal control, g.numero, h.monto, h.fecha, g.transac, g.numccli, g.id 
			FROM itccli g 
				 JOIN smov h ON g.numero=h.numero AND h.tipo_doc='FC' 
			LEFT JOIN sfac k ON g.numero=k.numero AND k.tipo_doc='F' 
			WHERE g.tipoccli='AB' AND g.numccli ='${num_ref}' 
			ORDER BY g.id DESC LIMIT 1
		) gg ON a.num_ref = gg.numccli and a.transac = gg.transac
		WHERE a.numero='${numero}' AND a.tipo_doc='NC'
		GROUP BY bb.id";

		$datas = $this->ci->datasis->dameareg($mSQL);
		$rela  =''; $trakinid='';$nombre =''; $abono1 ='';  $hay_iva = 0; $rifC=''; $email=''; $tipo='';$tipo_doc =''; $direc =''; $telefono= '';$subtotal='';$exento='';$montasa =''; $iva ='';$total='';$numeroI ='';$descripcion=''; $ruta =''; $cliente =''; $sicm='';$relacionado =''; $referen='';
	
		foreach ($datas as $data) {
			$trakinid    = $data['ide'];
			$nombre      = $data['nombre'];
			$codigo      = $data['cod_cli'];
			$rifC        = $data['rifci'];
			$email       = $data['email'];
			$tipo        = $data['tipo'];
			$tipo_doc    = $data['tipo_doc'];
			$direc       = $data['dire11'];
			$telefono    = $data['telefono'];
			$subtotal    = floatval(str_replace(',', '.', $data['subtotal']));
			$exento      = floatval(str_replace(',', '.', $data['exento']));
			$montasa     = floatval(str_replace(',', '.', $data['montasa']));
			$total       = floatval(str_replace(',', '.', $data['total']));
			$iva         = floatval(str_replace(',', '.', $data['iva']));
			$descripcion = $data['descrip'];
			$ruta        = $data['ruta'];
			$cliente     = $data['cod_cli'];
			$sicm        = $data['sicm'];
			$rela       .= ($data['control'] !== '' ? ',' : '') . $data['control'];
			$abono1     .= ($data['abono'] !== '' ? ',' : '') . $data['abono'];
			$numeroI     = $data['numI'];
		
			if ($iva > 0) {
				$hay_iva = 1; // Indica que hay al menos un producto con IVA para poner en el cuerpo principal
			}
		
		}
		//impuesto para corregir 
		$montoF =round((($montasa*1.16)-$montasa),2);
		
		if($iva ===$montoF){
			$ivaC = $iva;
		}else{
			$ivaC = $montoF;
			$sql  = "UPDATE smov SET tasa='${ivaC}',impuesto='${ivaC}' WHERE numero='${numero}' AND tipo_doc='NC'";
			$this->ci->db->query($sql);
		}
		$totalF   = round(($montasa+$exento+$ivaC),2);
		$emailF   = !empty($email) ? 1 : 0;
		$referen  = 'Crédito';

		// Verifica si hay productos con IVA 
		$ivap = ($hay_iva == 1) ? floatval(str_replace(',', '.', $ivapri)) : 0;
		$abono = (strpos($abono1, ',') === 0) ? substr($abono1, 1) : $abono1;
	
		if(empty($abono)){
			$abono =$subtotal;
		}
	
		$rela1 = (strpos($rela, ',') === 0) ? substr($rela, 1) : $rela;
		//para que los numeros esten limpios
		$telefonoC = preg_match("/^(02|04)\d+$/",$telefono) ? $telefono : '';
		//direccion validando que maximo sea 200 caractees 
		$direc = str_replace("\n", '', $direc);
		$direc = mb_substr($direc, 0, 200);
	
		$data = array(
			"rif"                 =>  $rif,
			"trackingid"          =>  $trakinid,
			"nombrecliente"       =>  $nombre,
			"rifcedulacliente"    =>  $rifC,
			"emailcliente"        =>  $email,
			"idtipocedulacliente" =>  $tipo,
			"idtipodocumento"     =>  intval($tipo_doc),
			"direccioncliente"    =>  $direc,
			"telefonocliente"     =>  $telefonoC, 
			"subtotal"            =>  $subtotal,// restar monto ejempl 1251.5-70.92
			"relacionado"         =>  $rela1,
			"exento"              =>  $exento,
			"tasag"               =>  $ivap,// tasa es 16%
			"baseg"               =>  $montasa,//aqui va montsa
			"impuestog"           =>  $ivaC,
			"tasar"               => 0.00,//
			"baser"               => 0.00,
			"impuestor"           => 0.00,
			"tasaa"               => 0.00,
			"basea"               => 0.00,
			"impuestoa"           => 0.00,
			"tasaigtf"            => 0.00,
			"baseigtf"            => 0.00,
			"impuestoigtf"        => 0.00,
			"total"               => $totalF,
			"sendmail"            => $emailF,
			"sucursal"            => null,
			"numerointerno"       => $numeroI,
			"tasacambio"          => $tasadolar,
			"observacion"         => '',// observacion
			"campo_1"             => $descripcion,
			"campo_2"             => $abono, //abono
			"campo_3"             => $ruta, //ruta
			"campo_4"             => $cliente, //iva de los documentos afectados 
			"campo_5"             =>  $sicm, //sicm
			// "campo_6"             =>  $cliente, //cliente
			"tipoformato"         =>2,
			"cuerpofactura"       =>$cuerpofactura,
			"formasdepago" => array(
				array(
					"forma" => $referen,
					"valor" => $totalF
				)
			)
		);
	
		$json_data = json_encode($data);
		// Token de NOVUS
		$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7ImlkIjoiNDYiLCJyaWYiOiJKLTMxNDM1NjI3LTUiLCJyYXpvbnNvY2lhbCI6IkRST0dVRVJJQSBDRVIgQ09NUEFOSUEgQU5PTklNQSBEUk9DRVJDQSIsImRpcmVjY2lvbiI6IkNhbGxlIGxhIE9ycXVpZGVhIExvY2FsIE5ybyA4LCBTZWN0b3IgUGlvIFgsIFVyYmFuaXphY2lvbiBMYSBQZWRyZWdvc2EiLCJlbWFpbCI6ImFkbWluaXN0cmFjaW9uQGRyb2NlcmNhLmNvbSIsInRlbGVmb25vIjoiKzU4Mjc0MjY2NDcwMyJ9LCJpYXQiOjE3MDk4MjgzNzR9.XsNaTbnrSY6jmp3b5AktzMbMVhfS2cTewGe8NdRxZnw";
	
		// Configura la solicitud cURL
		$curl = curl_init();
	
		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://api-test.novusfactura.net/facturacion/v2",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => $json_data,
			CURLOPT_HTTPHEADER => array(
				"Content-Type: application/json",
				"Authorization: Bearer $token", 
			),
		));
	
		// Ejecuta la solicitud a la api de NOVUS
		$response    = curl_exec($curl);
		$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$err         = curl_error($curl);
	
		echo $response;
	
		// Cierra la solicitud de la peticion a la api
		curl_close($curl);
	
		if ($err) {
			echo "Error en la solicitud: " . $err;
		} else {
			$response_data = json_decode($response, true);
	
			// Verifica si la respuesta fue exitosa
			if($http_status === 200 ) {
				// Guarda los campos de data en variables o en tu base de datos
				$numerodocumento = $response_data['data']['numerodocumento'];
				$identificador   = $response_data['data']['identificador'];
				$corelativo      = $response_data['data']['corelativo'];
				$datatime        = $response_data['data']['datatime'];
				$fecha           = $response_data['data']['fecha'];
				$hora            = $response_data['data']['hora'];
	
				$mSQL = "UPDATE smov SET nfiscal='${numerodocumento}' WHERE numero='${numero}' AND tipo_doc='NC'";
				$this->ci->db->query($sql);
				logusu('SMOV',"se guardo el numero de control a la NOTA DE CREDITO FINANCIERA".$numero ." con el numero de control ".$numerodocumento );
			}
		}
	}

	//******************************************************************
	// ANULACION DE NOTA DE CREDITO FINANCIERA
	public function crednotefcancell($numero){
		$rif = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$num = $this->ci->datasis->damereg("SELECT nfiscal, COALESCE(observa1,'') observa1 FROM smovanula  WHERE numero='${numero}'");
	
		$data = array(
			"numerodocumento" => $num['nfiscal'],
			"observacion"     => $num['observa1'],
			"rif"             => $rif
		);
		// $this->output->set_output(json_encode($data));// esto es para pruebas internas con postman 
		$json_data = json_encode($data);
	
		// Token de NOVUS
		$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7ImlkIjoiNDYiLCJyaWYiOiJKLTMxNDM1NjI3LTUiLCJyYXpvbnNvY2lhbCI6IkRST0dVRVJJQSBDRVIgQ09NUEFOSUEgQU5PTklNQSBEUk9DRVJDQSIsImRpcmVjY2lvbiI6IkNhbGxlIGxhIE9ycXVpZGVhIExvY2FsIE5ybyA4LCBTZWN0b3IgUGlvIFgsIFVyYmFuaXphY2lvbiBMYSBQZWRyZWdvc2EiLCJlbWFpbCI6ImFkbWluaXN0cmFjaW9uQGRyb2NlcmNhLmNvbSIsInRlbGVmb25vIjoiKzU4Mjc0MjY2NDcwMyJ9LCJpYXQiOjE3MDk4MjgzNzR9.XsNaTbnrSY6jmp3b5AktzMbMVhfS2cTewGe8NdRxZnw";
	
		// Configura la solicitud cURL
		$curl = curl_init();
	
		curl_setopt_array($curl, array(
			CURLOPT_URL            => "https://api-test.novusfactura.net/anulacion/v2",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING       => "",
			CURLOPT_MAXREDIRS      => 10,
			CURLOPT_TIMEOUT        => 30,
			CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST  => "POST",
			CURLOPT_POSTFIELDS     => $json_data,
			CURLOPT_HTTPHEADER     => array(
				"Content-Type: application/json",
				"Authorization: Bearer $token"
			),
		));
		
		// Ejecuta la solicitud a la api de NOVUS
		$response    = curl_exec($curl);
		$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$err         = curl_error($curl);
		echo $response;
	
		// Cierra la solicitud de la peticion a la api
		curl_close($curl);
	
		if ($err) {
			echo "Error en la solicitud: " . $err;
		} else {
			$response_data = json_decode($response, true);
			// Verifica si la respuesta fue exitosa
			if($http_status === 200 ) {
				// Guarda los campos de data en variables o en tu base de datos
				$mensaje = $response_data['data']['message'];
				logusu('SMOV',"se anulo ".$numero.' '.$num['nfiscal']);
			}
		}
	}

	//******************************************************************
	// NOTA DE DEBITO FINANCIERA 
	public function debinote($numero){
		$rif       = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$ivapri    = $this->ci->datasis->dameval('SELECT tasa  FROM civa ORDER BY fecha DESC LIMIT 1');
		$tasadolar = $this->ci->datasis->tasafecha('oficial'); //dolar del dia
		$data = array();
		$cuerpofactura = array();
		$mSQL= "SELECT b.nombre,b.rifci,b.cliente, 
			CASE
			WHEN SUBSTRING(b.rifci, 1, 1) = 'J' THEN 3
			WHEN SUBSTRING(b.rifci, 1, 1) = 'V' THEN 1
			WHEN SUBSTRING(b.rifci, 1, 1) = 'E' THEN 1
			WHEN SUBSTRING(b.rifci, 1, 1) = 'C' THEN 1
				ELSE SUBSTRING(b.rifci, 1, 1)
			END AS tipo,b.dire11,b.telefono,
			CASE
			WHEN a.tipo_doc = 'ND' THEN 2
			END AS tipo_doc,b.email,b.sicm,a.totals,a.totalg,a.exento,a.montasa,a.iva AS impuesto,a.tipo_doc AS tipo_docF,d.importe,
			a.id,a.numero,c.ruta, d.descrip,d.larga, IF (a.afecta is null OR a.afecta = '', CONCAT(SUBSTRING(d.descrip, 43, 8), a.afecta), a.afecta) afecta, h.nfiscal
		FROM otin a 
		JOIN itotin d ON a.numero=d.numero and a.tipo_doc = d.tipo_doc and a.transac = d.transac
		JOIN scli b ON b.cliente=a.cod_cli
		LEFT JOIN sclitrut c ON c.cliente=b.cliente
		LEFT JOIN sfac h ON  h.numero = CONCAT(SUBSTRING(d.descrip, 43, 8), a.afecta) and h.tipo_doc = 'F'
		WHERE a.numero='$numero'";
	
		$query = $this->db->query($mSQL);
		$datas = $query->result_array();
		$rela =''; $trakinid='';$nombre =''; $abono1 ='';  $hay_iva = 0; $rifC=''; $email=''; $tipo='';$tipo_doc =''; $direc =''; $telefono= '';$subtotal='';$exento='';$montasa =''; $iva ='';$total='';$numeroI ='';$descripcion=''; $ruta =''; $cliente =''; $sicm=''; $referen='';
		foreach ($datas as $data) {
	
			$trakinid    = $data['id'];
			$nombre      = $data['nombre'];
			$rifC        = $data['rifci'];
			$email       = $data['email'];
			$tipo        = $data['tipo'];
			$tipo_doc    = $data['tipo_doc'];
			$direc       = $data['dire11'];
			$telefono    = $data['telefono'];
			$subtotal    = floatval(str_replace(',', '.', $data['totals']));
			$exento      = floatval(str_replace(',', '.', $data['exento']));
			$montasa     = floatval(str_replace(',', '.', $data['montasa']));
			$total       = floatval(str_replace(',', '.', $data['totalg']));
			$numeroI     = $data['numero'];
			$descripci   = $data['descrip'];
			$larga       = $data['larga'];
			$descripcion = empty($descripci) ? $larga : $descripci;
			$ruta        = $data['ruta'];
			$cliente     = $data['cliente'];
			$sicm        = $data['sicm'];
			$iva         = floatval(str_replace(',', '.', $data['impuesto']));
	
			$rela     .= ($data['nfiscal'] !== '' ? ',' : '') . $data['nfiscal'];
			$abono1   .= ($data['importe'] !== '' ? ',' : '') . $data['importe'];
	
			if ($iva > 0) {
				$hay_iva = 1; // Indica que hay al menos un producto con IVA para poner en el cuerpo principal
			}
	
		}
		$emailF = !empty($email) ? 1 : 0;
	
		// Verifica si hay productos con IVA 
		$ivap = ($hay_iva == 1) ? floatval(str_replace(',', '.', $ivapri)) : 0;
	
		$rela1 = (strpos($rela, ',') === 0) ? substr($rela, 1) : $rela;
	
		$abono = (strpos($abono1, ',') === 0) ? substr($abono1, 1) : $abono1;
	
		$referen     = 'Crédito';
		//para que los numeros esten limpios
		$telefonoC = preg_match("/^(02|04)\d+$/",$telefono) ? $telefono : '';
		//direccion validando que maximo sea 200 caractees 
		$direc = str_replace("\n", '', $direc);
		$direc = mb_substr($direc, 0, 180);
	
		$data = array(
			"rif"                 =>  $rif,
			"trackingid"          =>  $trakinid,
			"nombrecliente"       =>  $nombre,
			"rifcedulacliente"    =>  $rifC,
			"emailcliente"        =>  $email,
			"idtipocedulacliente" =>  $tipo,
			"idtipodocumento"     =>  intval($tipo_doc),
			"direccioncliente"    =>  $direc,
			"telefonocliente"     =>  $telefonoC,
			"subtotal"            =>  $subtotal,// restar monto ejempl 1251.5-70.92
			"relacionado"         =>  $rela1, //facturas que fueron afectadas
			"exento"              =>  $exento,
			"tasag"               =>  $ivap,// tasa es 16%
			"baseg"               =>  $montasa,//aqui va montsa
			"impuestog"           =>  $iva,
			"tasar"               => 0.00,//
			"baser"               => 0.00,
			"impuestor"           => 0.00,
			"tasaa"               => 0.00,
			"basea"               => 0.00,
			"impuestoa"           => 0.00,
			"tasaigtf"            => 0.00,
			"baseigtf"            => 0.00,
			"impuestoigtf"        => 0.00,
			"total"               => $total,
			"sendmail"            => $emailF,
			"sucursal"            => null,
			"numerointerno"       => $numeroI,
			"tasacambio"          => $tasadolar,
			"observacion"         =>  '',// observacion
			"campo_1"             => $descripcion, // concepto no lo usamos
			"campo_2"             => $ruta, //ruta
			"campo_3"             => $abono, //abono
			"campo_4"             => '', //iva
			"campo_5"             => $sicm, //sicm
			"campo_6"             => $cliente, //cliente
			"tipoformato"         =>2,
			"cuerpofactura"       =>$cuerpofactura,
			"formasdepago" => array(
				array(
					"forma" => $referen,
					"valor" => $total
				)
			)
		);
		// $this->output->set_output(json_encode($data));// esto es para pruebas internas con postman 
		
		$json_data = json_encode($data);
		// Token de NOVUS
		$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7ImlkIjoiNDYiLCJyaWYiOiJKLTMxNDM1NjI3LTUiLCJyYXpvbnNvY2lhbCI6IkRST0dVRVJJQSBDRVIgQ09NUEFOSUEgQU5PTklNQSBEUk9DRVJDQSIsImRpcmVjY2lvbiI6IkNhbGxlIGxhIE9ycXVpZGVhIExvY2FsIE5ybyA4LCBTZWN0b3IgUGlvIFgsIFVyYmFuaXphY2lvbiBMYSBQZWRyZWdvc2EiLCJlbWFpbCI6ImFkbWluaXN0cmFjaW9uQGRyb2NlcmNhLmNvbSIsInRlbGVmb25vIjoiKzU4Mjc0MjY2NDcwMyJ9LCJpYXQiOjE3MDk4MjgzNzR9.XsNaTbnrSY6jmp3b5AktzMbMVhfS2cTewGe8NdRxZnw";
	
		// Configura la solicitud cURL
		$curl = curl_init();
	
		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://api-test.novusfactura.net/facturacion/v2",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => $json_data,
			CURLOPT_HTTPHEADER => array(
				"Content-Type: application/json",
				"Authorization: Bearer $token", // Aquí se incluye el token de autenticación
			),
		));
	
		// Ejecuta la solicitud a la api de NOVUS
		$response = curl_exec($curl);
		$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$err = curl_error($curl);
	
		echo $response;
	
		// Cierra la solicitud de la peticion a la api
		curl_close($curl);
	
		if ($err) {
			echo "Error en la solicitud: " . $err;
		} else {
			$response_data = json_decode($response, true);
	
			// Verifica si la respuesta fue exitosa
			if($http_status === 200 ) {
				$numerodocumento = $response_data['data']['numerodocumento'];
				$identificador   = $response_data['data']['identificador'];
				$corelativo      = $response_data['data']['corelativo'];
				$datatime        = $response_data['data']['datatime'];
				$fecha           = $response_data['data']['fecha'];
				$hora            = $response_data['data']['hora'];
	
				$sql = "UPDATE otin SET
				nfiscal = '$numerodocumento'
				WHERE numero = '$numero'";
	
				$this->db->query($sql);
				$sql1 = "UPDATE smov SET
				nfiscal = '$numerodocumento'
				WHERE numero = '$numero'";

				$this->db->query($sql1);
				logusu('OTIN',"se guardo el numero de control a la NOTA DE DEBITO FINANCIERA".$numero ." con el numero de control ".$numerodocumento );

			}
		}
	}
	
	//******************************************************************
	//ANULACION DE NOTA DE DEBITO FINANCIERA
	public function debinotecancell($numero){
		$rif = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$num = $this->ci->db->query("SELECT nfiscal,observa1 FROM otin a WHERE a.numero='$numero' AND a.tipo_doc ='ND' ")->row();
	
		$data = array(
			"numerodocumento" => $num->nfiscal,
			"observacion"     => ($num->observa1 !== null ? $num->observa1 : ''),
			"rif"             => $rif
		);
		// $this->output->set_output(json_encode($data));// esto es para pruebas internas con postman 
		$json_data = json_encode($data);
	
		// Token de NOVUS
		$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7ImlkIjoiNDYiLCJyaWYiOiJKLTMxNDM1NjI3LTUiLCJyYXpvbnNvY2lhbCI6IkRST0dVRVJJQSBDRVIgQ09NUEFOSUEgQU5PTklNQSBEUk9DRVJDQSIsImRpcmVjY2lvbiI6IkNhbGxlIGxhIE9ycXVpZGVhIExvY2FsIE5ybyA4LCBTZWN0b3IgUGlvIFgsIFVyYmFuaXphY2lvbiBMYSBQZWRyZWdvc2EiLCJlbWFpbCI6ImFkbWluaXN0cmFjaW9uQGRyb2NlcmNhLmNvbSIsInRlbGVmb25vIjoiKzU4Mjc0MjY2NDcwMyJ9LCJpYXQiOjE3MDk4MjgzNzR9.XsNaTbnrSY6jmp3b5AktzMbMVhfS2cTewGe8NdRxZnw";
	
		// Configura la solicitud cURL
		$curl = curl_init();
	
		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://api-test.novusfactura.net/anulacion/v2",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => $json_data,
			CURLOPT_HTTPHEADER => array(
				"Content-Type: application/json",
				"Authorization: Bearer $token",
			),
		));
		
		// Ejecuta la solicitud a la api de NOVUS
		$response    = curl_exec($curl);
		$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$err         = curl_error($curl);
		echo $response;
	
		// Cierra la solicitud de la peticion a la api
		curl_close($curl);
	
		if ($err) {
			echo "Error en la solicitud: " . $err;
		} else {
			$response_data = json_decode($response, true);
	
			// Verifica si la respuesta fue exitosa
			if($http_status === 200 ) {
				// Guarda los campos de data en variables o en tu base de datos
				$mensaje = $response_data['data']['message'];
				logusu('OTIN',"se anulo ".$numero );
	
			}
		}
	}
	
	//******************************************************************
	// ENVIAR CORREO POR FACTURA O ANULACION
	public function sendemailF($numero){
		$rif  = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$mSQL = "
			SELECT a.nfiscal,b.email 
			FROM sfac a
			JOIN scli b ON b.cliente=a.cod_cli
			WHERE numero='${numero}' AND  a.tipo_doc ='F'";

		$num = $this->ci->datasis->damereg($mSQL);
		$data = array(
			"numerodocumento" => $num->nfiscal,
			"rif"             => $rif,
			"email"           => $num->email,
		);
		$json_data = json_encode($data);
	
		// Token de NOVUS
		$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7ImlkIjoiNDYiLCJyaWYiOiJKLTMxNDM1NjI3LTUiLCJyYXpvbnNvY2lhbCI6IkRST0dVRVJJQSBDRVIgQ09NUEFOSUEgQU5PTklNQSBEUk9DRVJDQSIsImRpcmVjY2lvbiI6IkNhbGxlIGxhIE9ycXVpZGVhIExvY2FsIE5ybyA4LCBTZWN0b3IgUGlvIFgsIFVyYmFuaXphY2lvbiBMYSBQZWRyZWdvc2EiLCJlbWFpbCI6ImFkbWluaXN0cmFjaW9uQGRyb2NlcmNhLmNvbSIsInRlbGVmb25vIjoiKzU4Mjc0MjY2NDcwMyJ9LCJpYXQiOjE3MDk4MjgzNzR9.XsNaTbnrSY6jmp3b5AktzMbMVhfS2cTewGe8NdRxZnw";
	
		// Configura la solicitud cURL
		$curl = curl_init();
	
		curl_setopt_array($curl, array(
			CURLOPT_URL            => "https://api-test.novusfactura.net/email/v2",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING       => "",
			CURLOPT_MAXREDIRS      => 10,
			CURLOPT_TIMEOUT        => 30,
			CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST  => "POST",
			CURLOPT_POSTFIELDS     => $json_data,
			CURLOPT_HTTPHEADER     => array(
				"Content-Type: application/json",
				"Authorization: Bearer $token"
			),
		));

		// Ejecuta la solicitud a la api de NOVUS
		$response = curl_exec($curl);
		$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$err = curl_error($curl);
		echo $response;
	
		curl_close($curl);
	
		if ($err) {
			echo "Error en la solicitud: " . $err;
		} else {
			$response_data = json_decode($response, true);
			// Verifica si la respuesta fue exitosa
			if($http_status === 200 ) {
				// Guarda los campos de data en variables o en tu base de datos
				$mensaje = $response_data['data']['message'];
			}
		}
	} 

	//******************************************************************
	// ENVIAR CORREO POR FACTURA O ANULACION
	public function sendemailNCD($numero){
		$rif  = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$mSQL = "
			SELECT a.nfiscal,b.email 
			FROM sfac a
			JOIN scli b ON b.cliente=a.cod_cli
			WHERE numero='${numero}' AND  a.tipo_doc ='D'";
		$num  = $this->ci->datasis->damereg($mSQL);
		$data = array(
			"numerodocumento" => $num['nfiscal'],
			"rif"             => $rif,
			"email"           => $num['email'],
		);
		$json_data = json_encode($data);
	
		// Token de NOVUS
		$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7ImlkIjoiNDYiLCJyaWYiOiJKLTMxNDM1NjI3LTUiLCJyYXpvbnNvY2lhbCI6IkRST0dVRVJJQSBDRVIgQ09NUEFOSUEgQU5PTklNQSBEUk9DRVJDQSIsImRpcmVjY2lvbiI6IkNhbGxlIGxhIE9ycXVpZGVhIExvY2FsIE5ybyA4LCBTZWN0b3IgUGlvIFgsIFVyYmFuaXphY2lvbiBMYSBQZWRyZWdvc2EiLCJlbWFpbCI6ImFkbWluaXN0cmFjaW9uQGRyb2NlcmNhLmNvbSIsInRlbGVmb25vIjoiKzU4Mjc0MjY2NDcwMyJ9LCJpYXQiOjE3MDk4MjgzNzR9.XsNaTbnrSY6jmp3b5AktzMbMVhfS2cTewGe8NdRxZnw";
	
		// Configura la solicitud cURL
		$curl = curl_init();
	
		curl_setopt_array($curl, array(
			CURLOPT_URL            => "https://api-test.novusfactura.net/email/v2",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING       => "",
			CURLOPT_MAXREDIRS      => 10,
			CURLOPT_TIMEOUT        => 30,
			CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST  => "POST",
			CURLOPT_POSTFIELDS     => $json_data,
			CURLOPT_HTTPHEADER     => array(
				"Content-Type: application/json",
				"Authorization: Bearer $token"
			),
		));
		
		// Ejecuta la solicitud a la api de NOVUS
		$response    = curl_exec($curl);
		$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$err         = curl_error($curl);
		echo $response;
	
		curl_close($curl);
	
		if ($err) {
			echo "Error en la solicitud: " . $err;
		} else {
			$response_data = json_decode($response, true);
			// Verifica si la respuesta fue exitosa
			if($http_status === 200 ) {
				// Guarda los campos de data en variables o en tu base de datos
				$mensaje = $response_data['data']['message'];
			}
		}
	} 
	
	//******************************************************************
	// ENVIAR CORREO POR NOTA DE CREDITO
	public function sendemailN($numero){
		$rif = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$mSQL = "
			SELECT a.nfiscal,b.email 
			FROM smov a
			JOIN scli b ON b.cliente=a.cod_cli
			WHERE numero='${numero}' AND a.tipo_doc='NC'";
		$num = $this->ci->datasis->damereg($mSQL);
	
		$data = array(
			"numerodocumento" => $num['nfiscal'],
			"rif"             => $rif,
			"email"           => $num['email']
		);
		// $this->output->set_output(json_encode($data));// esto es para pruebas internas con postman 
		$json_data = json_encode($data);
	
		// Token de NOVUS
		$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7ImlkIjoiNDYiLCJyaWYiOiJKLTMxNDM1NjI3LTUiLCJyYXpvbnNvY2lhbCI6IkRST0dVRVJJQSBDRVIgQ09NUEFOSUEgQU5PTklNQSBEUk9DRVJDQSIsImRpcmVjY2lvbiI6IkNhbGxlIGxhIE9ycXVpZGVhIExvY2FsIE5ybyA4LCBTZWN0b3IgUGlvIFgsIFVyYmFuaXphY2lvbiBMYSBQZWRyZWdvc2EiLCJlbWFpbCI6ImFkbWluaXN0cmFjaW9uQGRyb2NlcmNhLmNvbSIsInRlbGVmb25vIjoiKzU4Mjc0MjY2NDcwMyJ9LCJpYXQiOjE3MDk4MjgzNzR9.XsNaTbnrSY6jmp3b5AktzMbMVhfS2cTewGe8NdRxZnw";
	
		// Configura la solicitud cURL
		$curl = curl_init();
	
		curl_setopt_array($curl, array(
			CURLOPT_URL            => "https://api-test.novusfactura.net/email/v2",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING       => "",
			CURLOPT_MAXREDIRS      => 10,
			CURLOPT_TIMEOUT        => 30,
			CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST  => "POST",
			CURLOPT_POSTFIELDS     => $json_data,
			CURLOPT_HTTPHEADER     => array(
				"Content-Type: application/json",
				"Authorization: Bearer $token",
			),
		));
		
		// Ejecuta la solicitud a la api de NOVUS
		$response    = curl_exec($curl);
		$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$err         = curl_error($curl);
		echo $response;
	
		curl_close($curl);
	
		if ($err) {
			echo "Error en la solicitud: " . $err;
		} else {
			$response_data = json_decode($response, true);
		}
	}  
	
	//******************************************************************
	// ENVIAR CORREO POR NOTA DE DEBITO
	public function sendemailND($numero){
		$rif = $this->ci->datasis->dameval('SELECT valor FROM valores WHERE nombre ="RIF" ');
		$mSQL = "
			SELECT a.nfiscal,b.email 
			FROM smov a
			JOIN scli b ON b.cliente=a.cod_cli
			WHERE numero='${numero}' AND a.tipo_doc='ND' ";
		$num = $this->ci->db->datasis->damereg($mSQL);
	
		$data = array(
			"numerodocumento" => $num['nfiscal'],
			"rif"             => $rif,
			"email"           => $num['email'],
		);
		$json_data = json_encode($data);
	
		// Token de NOVUS
		$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7ImlkIjoiNDYiLCJyaWYiOiJKLTMxNDM1NjI3LTUiLCJyYXpvbnNvY2lhbCI6IkRST0dVRVJJQSBDRVIgQ09NUEFOSUEgQU5PTklNQSBEUk9DRVJDQSIsImRpcmVjY2lvbiI6IkNhbGxlIGxhIE9ycXVpZGVhIExvY2FsIE5ybyA4LCBTZWN0b3IgUGlvIFgsIFVyYmFuaXphY2lvbiBMYSBQZWRyZWdvc2EiLCJlbWFpbCI6ImFkbWluaXN0cmFjaW9uQGRyb2NlcmNhLmNvbSIsInRlbGVmb25vIjoiKzU4Mjc0MjY2NDcwMyJ9LCJpYXQiOjE3MDk4MjgzNzR9.XsNaTbnrSY6jmp3b5AktzMbMVhfS2cTewGe8NdRxZnw";
	
		// Configura la solicitud cURL
		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://api-test.novusfactura.net/email/v2",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => $json_data,
			CURLOPT_HTTPHEADER => array(
				"Content-Type: application/json",
				"Authorization: Bearer $token"
			),
		));
		
		// Ejecuta la solicitud a la api de NOVUS
		$response    = curl_exec($curl);
		$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$err         = curl_error($curl);
		echo $response;
	
		// Cierra la solicitud de la peticion a la api
		curl_close($curl);
	
		if ($err) {
			echo "Error en la solicitud: " . $err;
		} else {
			$response_data = json_decode($response, true);
	
			// Verifica si la respuesta fue exitosa
			if($http_status === 200 ) {
				// Guarda los campos de data en variables o en tu base de datos
				// $mensaje = $response_data['data']['message'];
				// $sql = "UPDATE smovanula SET
				// observ1 = '$mensaje'
				// WHERE numero = '$numero'";
	
				// $this->db->query($sql);
				// logusu('SFAC',"se anulo ".$numero );
				// // Si la respuesta no fue exitosa, maneja el error aquí
				// echo "Error en la respuesta de la API: " . $response_data['error'];
			}
		}
	} 

	//******************************************************************
	// Envia a Novus
	function envianovus($url,$data){
		$jsond = json_encode($data);
		// Token de NOVUS
		$token = $this->ci->datasis->traevalor('NOVUS','Token de Novus impresora digital','FACDIGITAL');
		if(empty($token))
			$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7ImlkIjoiNDYiLCJyaWYiOiJKLTMxNDM1NjI3LTUiLCJyYXpvbnNvY2lhbCI6IkRST0dVRVJJQSBDRVIgQ09NUEFOSUEgQU5PTklNQSBEUk9DRVJDQSIsImRpcmVjY2lvbiI6IkNhbGxlIGxhIE9ycXVpZGVhIExvY2FsIE5ybyA4LCBTZWN0b3IgUGlvIFgsIFVyYmFuaXphY2lvbiBMYSBQZWRyZWdvc2EiLCJlbWFpbCI6ImFkbWluaXN0cmFjaW9uQGRyb2NlcmNhLmNvbSIsInRlbGVmb25vIjoiKzU4Mjc0MjY2NDcwMyJ9LCJpYXQiOjE3MDk4MjgzNzR9.XsNaTbnrSY6jmp3b5AktzMbMVhfS2cTewGe8NdRxZnw";

		// Configura la solicitud cURL
		$curlconf = 
		[
			CURLOPT_URL            => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING       => "",
			CURLOPT_MAXREDIRS      => 10,
			CURLOPT_TIMEOUT        => 30,
			CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST  => "POST",
			CURLOPT_POSTFIELDS     => $jsond,
			CURLOPT_HTTPHEADER     => [
				"Content-Type: application/json",
				"Authorization: Bearer $token"
			]
		];
		
		$curl = curl_init();
		curl_setopt_array($curl, $curlconf);

		// Ejecuta la solicitud a la api de NOVUS
		$response = curl_exec($curl);
		$status   = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$error    = curl_error($curl);
		curl_close($curl);

		return ['response'=>$response, 'status'=>$status, 'error'=>$error];

	}


}

?>
