<?php
class gastosycxp{

	static function genegastos($mes, $sema=0){
		$CI     =& get_instance();
		$udia   = days_in_month(substr($mes,4),substr($mes,0,4));
		$fdesde = $mes.'01';
		$fhasta = $mes.$udia;

		if($sema > 0){
			$fese = $CI->datasis->damerow("SELECT fecha, fin FROM semanas WHERE id=${sema}");
			if(!empty($fese)){
				$fdesde = $fese['fecha'];
				$fhasta = $fese['fin'];
			}
		}

		$dbfdesde = $CI->db->escape($fdesde);
		$dbfhasta = $CI->db->escape($fhasta);

		//Procesando Compras gser
		$CI->db->query("UPDATE gser SET cajachi='N' WHERE cajachi='' OR cajachi IS NULL");
		$CI->db->query("DELETE FROM siva WHERE fechal=${dbfdesde} AND fuente='GS' ");
		$CI->db->query("UPDATE sprv SET nomfis=nombre WHERE nomfis='' OR nomfis IS NULL ");

		// REVISA GSER A VER SI HAY PROBLEMAS
		$CI->db->simple_query("UPDATE gser SET exento=totbruto WHERE exento<>totbruto AND totiva=0");
		$CI->db->simple_query("UPDATE gser SET cnd='S' WHERE cnd IS NULL OR cnd=''");

		if($CI->db->field_exists('serie', 'gser')){
			$iserie =',serie';
			$serie =',a.serie';
		}else{
			$iserie =$serie='';
		}

		$con = $CI->datasis->ivaplica($mes.'02');
		$t  = $con['tasa']; 
		$rt = $con['redutasa']; 
		$st = $con['sobretasa'];
		$tt = $st-$t;

		$fciva=$CI->datasis->dameval('SELECT MAX(fecha) AS f FROM civa');
		$fciva=str_replace('-', '', $fciva);
		// Procesando Gastos
		$mSQL = "INSERT INTO siva
			(id, libro, tipo, fuente, sucursal, fecha, numero, numhasta,  caja, nfiscal,  nhfiscal,
			referen, planilla, clipro, nombre, contribu, rif, registro,
			nacional, exento, general, geneimpu,
			adicional, adicimpu,  reducida,  reduimpu, stotal, impuesto,
			gtotal, reiva, fechal, fafecta,reduiva, rebamonto ${iserie})
			SELECT 0 AS id,
			'C' AS libro,
			a.tipo_doc AS tipo,
			'GS' AS fuente,
			'00' AS sucursal,
			a.ffactura,
			a.numero,
			'' AS numhasta,
			'' AS caja,
			a.nfiscal,
			'' AS nhfiscal,
			IF(a.tipo_doc='ND', a.afecta,'  ') AS referen,
			'' AS planilla,
			a.proveed AS clipro,
			c.nomfis  AS nombre,
			'CO' AS contribu,
			c.rif,
			IF(a.ffactura >= ${fciva},'01','05') AS registro,
			'S' AS nacional,
			IF(a.cnd='N',a.totbruto,a.exento) AS exento,
			IF(a.cnd='N',0,a.montasa  ) AS general,
			IF(a.cnd='N',0,a.tasa+round(a.monadic*${t}/100,2)     ) AS geneimpu,
			IF(a.cnd='N',0,a.monadic  ) AS adicional,
			IF(a.cnd='N',0,a.sobretasa-round(a.monadic*${t}/100,2)) AS adicimpu,
			IF(a.cnd='N',0,a.monredu  ) AS reducida,
			IF(a.cnd='N',0,a.reducida ) AS reduimpu,
			a.totpre    AS stotal,
			a.totiva    AS impuesto,
			a.totbruto-COALESCE(a.rebamonto,0)  AS gtotal,
			a.reteiva   AS reiva,
			${dbfdesde} AS fechal,
			a.fafecta   AS fafecta,
			a.reduiva,
			a.rebamonto
			${serie}
			FROM gser AS a
			LEFT JOIN sprv AS c ON a.proveed=c.proveed
			WHERE a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta}
			AND a.cajachi='N' AND tipo_doc NOT IN ('XX','RE')
			AND (c.tipo NOT IN ('5') OR a.totiva<>0 )
			ORDER BY a.fecha, a.proveed, a.numero";
		$flag=$CI->db->simple_query($mSQL);
		if(!$flag) memowrite($mSQL,'genegastos');

		// GASTOS DE  CAJACHICA
		$mATASAS = $CI->datasis->ivaplica($mes.'02');
		$tolerancia=0.03;
		$mSQL = "INSERT INTO siva
			(id, libro, tipo, fuente, sucursal, fecha, numero, numhasta,  caja, nfiscal,  nhfiscal,
			referen, planilla, clipro, nombre, contribu, rif, registro,
			nacional, exento, general, geneimpu,
			adicional, adicimpu,  reducida,  reduimpu, stotal, impuesto,
			gtotal, reiva, fechal, fafecta,reduiva, rebamonto)
			SELECT 0 AS id,
			'C' AS libro,
			'FC' AS tipo,
			'GS' AS fuente,
			'00' AS sucursal,
			a.fechafac,
			a.numfac,
			'' AS numhasta,
			'' AS caja,
			a.nfiscal,
			'' AS nhfiscal,
			'' AS referen,
			'' AS planilla,
			'' AS clipro,
			a.proveedor,
			'CO' AS contribu,
			a.rif,
			IF(a.iva=0,'01',IF((ABS((a.iva*100/a.precio)-".$mATASAS['tasa'].")<".$mATASAS['tasa']*$tolerancia.") OR (ABS((a.iva*100/a.precio)-".$mATASAS['sobretasa'].")<".$mATASAS['sobretasa']*$tolerancia.") OR (ABS((a.iva*100/a.precio)-".$mATASAS['redutasa'].")<".$mATASAS['redutasa']*$tolerancia."),'01','05')) AS registro,
			'S' AS nacional,
			IF(b.cnd='N',a.importe,a.exento) AS exento,
			IF(b.cnd='N',0,IF(ABS((a.tasa*100/a.montasa)-".$mATASAS['tasa']          .")<".$mATASAS['tasa']*$tolerancia     .",1,0)*a.precio) AS general,
			IF(b.cnd='N',0,IF(ABS((a.tasa*100/a.montasa)-".$mATASAS['tasa']          .")<".$mATASAS['tasa']*$tolerancia     .",1,0)*a.iva   ) AS geneimpu,
			IF(b.cnd='N',0,IF(ABS((a.sobretasa*100/a.monadic)-".$mATASAS['sobretasa'].")<".$mATASAS['sobretasa']*$tolerancia.",1,0)*a.precio) AS adicional,
			IF(b.cnd='N',0,IF(ABS((a.sobretasa*100/a.monadic)-".$mATASAS['sobretasa'].")<".$mATASAS['sobretasa']*$tolerancia.",1,0)*a.iva   ) AS adicimpu,
			IF(b.cnd='N',0,IF(ABS((a.reducida*100/a.monredu)-".$mATASAS['redutasa']  .")<".$mATASAS['redutasa']*$tolerancia .",1,0)*a.precio) AS reducida,
			IF(b.cnd='N',0,IF(ABS((a.reducida*100/a.monredu)-".$mATASAS['redutasa']  .")<".$mATASAS['redutasa']*$tolerancia .",1,0)*a.iva   ) AS reduimpu,
			a.precio AS stotal,
			a.iva AS impuesto,
			a.importe AS gtotal,
			0 AS reiva,
			${dbfdesde} AS fechal,
			0 AS fafecta,
			0 AS reduiva,
			0 AS rebamonto
			FROM gitser AS a
			JOIN gser   AS b ON a.fecha=b.fecha AND a.proveed=b.proveed AND a.numero=b.numero
			JOIN sprv   AS c ON a.proveed = c.proveed
			WHERE b.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} AND (COALESCE(a.montasa,0)+COALESCE(a.monadic,0)+COALESCE(a.monredu,0))>0
			AND b.tipo_doc IN ('FC','GA') AND b.cajachi='S'
			AND (c.tipo <> '5' OR a.iva<>0 )
			ORDER BY a.fecha";
		$flag=$CI->db->simple_query($mSQL);
		if(!$flag) memowrite($mSQL,'genegastoscchi');

		//Para conservar compatibilidad con la caja chica de DataSIS
		// GASTOS DE  CAJACHICA DATASIS
		$mATASAS = $CI->datasis->ivaplica($mes.'02');
		$tolerancia=0.03;
		$mSQL = "INSERT INTO siva
			(id, libro, tipo, fuente, sucursal, fecha, numero, numhasta,  caja, nfiscal,  nhfiscal,
			referen, planilla, clipro, nombre, contribu, rif, registro,
			nacional, exento, general, geneimpu,
			adicional, adicimpu,  reducida,  reduimpu, stotal, impuesto,
			gtotal, reiva, fechal, fafecta,reduiva, rebamonto)
			SELECT 0 AS id,
			'C' AS libro,
			'FC' AS tipo,
			'GS' AS fuente,
			'00' AS sucursal,
			a.fechafac,
			a.numfac,
			' ' AS numhasta,
			' ' AS caja,
			a.nfiscal,
			'  ' AS nhfiscal,
			'  ' AS referen,
			'  ' AS planilla,
			'  ' AS clipro,
			a.proveedor,
			'CO' AS contribu,
			a.rif,
			IF(a.iva=0,'01',IF((ABS((a.iva*100/a.precio)-".$mATASAS['tasa'].")<".$mATASAS['tasa']*$tolerancia.") OR (ABS((a.iva*100/a.precio)-".$mATASAS['sobretasa'].")<".$mATASAS['sobretasa']*$tolerancia.") OR (ABS((a.iva*100/a.precio)-".$mATASAS['redutasa'].")<".$mATASAS['redutasa']*$tolerancia."),'01','05')) AS registro,
			'S' AS nacional,
			IF(b.cnd='N', a.importe, IF(a.iva=0,1,0)*a.importe) AS exento,
			IF(b.cnd='N',0,IF(ABS((a.iva*100/a.precio)-".$mATASAS['tasa']     .")<".$mATASAS['tasa']*$tolerancia     .",1,0)*a.precio) AS general,
			IF(b.cnd='N',0,IF(ABS((a.iva*100/a.precio)-".$mATASAS['tasa']     .")<".$mATASAS['tasa']*$tolerancia     .",1,0)*a.iva   ) AS geneimpu,
			IF(b.cnd='N',0,IF(ABS((a.iva*100/a.precio)-".$mATASAS['sobretasa'].")<".$mATASAS['sobretasa']*$tolerancia.",1,0)*a.precio) AS adicional,
			IF(b.cnd='N',0,IF(ABS((a.iva*100/a.precio)-".$mATASAS['sobretasa'].")<".$mATASAS['sobretasa']*$tolerancia.",1,0)*a.iva   ) AS adicimpu,
			IF(b.cnd='N',0,IF(ABS((a.iva*100/a.precio)-".$mATASAS['redutasa'] .")<".$mATASAS['redutasa']*$tolerancia .",1,0)*a.precio) AS reducida,
			IF(b.cnd='N',0,IF(ABS((a.iva*100/a.precio)-".$mATASAS['redutasa'] .")<".$mATASAS['redutasa']*$tolerancia .",1,0)*a.iva   ) AS reduimpu,
			a.precio AS stotal,
			a.iva AS impuesto,
			a.importe AS gtotal,
			0 AS reiva,
			${dbfdesde} AS fechal,
			0 AS fafecta,
			0 AS reduiva,
			0 AS rebamonto
			FROM gitser AS a
			JOIN gser   AS b ON a.fecha=b.fecha AND a.proveed=b.proveed AND a.numero=b.numero
			JOIN sprv   AS c ON a.proveed = c.proveed
			WHERE b.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} AND (COALESCE(a.montasa,0)+COALESCE(a.monadic,0)+COALESCE(a.monredu,0))=0
			AND b.tipo_doc IN ('FC','GA') AND b.cajachi='S'
			AND (c.tipo <> '5' OR a.iva<>0 )
			ORDER BY a.fecha";
		$flag=$CI->db->simple_query($mSQL);
		if(!$flag) memowrite($mSQL,'genegastoscchi');

		$mSQL = "UPDATE siva SET gtotal=exento+general+geneimpu+adicional+reduimpu+reducida+adicimpu-COALESCE(rebamonto,0)
			WHERE
				fuente='GS' AND libro='C'
				AND registro!='05'
				AND fecha BETWEEN ${dbfdesde} AND ${dbfhasta}
				AND general+geneimpu+adicional+adicimpu+reducida+reduimpu>0 AND exento<>gtotal";

		$CI->db->simple_query($mSQL);
	}

	static function genecxp($mes, $sema = 0) {
		$CI =& get_instance();
		$udia=days_in_month(substr($mes,4),substr($mes,0,4));
		$fdesde=$mes.'01';
		$fhasta=$mes.$udia;
		if($sema > 0){
			$fese = $CI->datasis->damerow("SELECT fecha, fin FROM semanas WHERE id=${sema}");
			if(!empty($fese)){
				$fdesde=$fese['fecha'];
				$fhasta=$fese['fin'];
			}
		}
		$dbfdesde = $CI->db->escape($fdesde);
		$dbfhasta = $CI->db->escape($fhasta);

		$CI->db->simple_query("DELETE FROM siva WHERE fechal = ${dbfdesde} AND fuente='MP'");
		$CI->db->simple_query("UPDATE sprv SET nomfis=nombre WHERE nomfis='' OR nomfis IS NULL");
		$mFECHAF = $CI->datasis->dameval("SELECT MAX(fecha) FROM civa WHERE fecha<=${dbfdesde}");
		$mFECHAF = preg_replace('/[^0-9]+/','', $mFECHAF);

		$mSQL = "
		SELECT a.cod_prv, a.tipo_doc, a.numero,a.nfiscal,a.transac,a.montasa,a.tasa,a.monredu,a.reducida,a.monadic,
		a.sobretasa, a.exento, a.impuesto, a.monto, a.reteiva, a.fecha, a.fecapl, b.rif, b.nomfis,
		GROUP_CONCAT(TRIM(c.numero)) AS afecta,a.codigo,a.serie,a.reduiva,a.rebamonto
		FROM sprm AS a
		LEFT JOIN sprv AS b ON a.cod_prv=b.proveed
		JOIN itppro  AS c ON a.numero=c.numppro AND a.tipo_doc=c.tipoppro AND c.cod_prv=a.cod_prv
		JOIN scst AS d ON c.tipo_doc=d.tipo_doc AND c.numero=d.numero AND a.cod_prv=d.proveed
		WHERE a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} AND b.tipo<>'5'
		AND a.tipo_doc='NC' AND a.codigo NOT IN ('NOCON','')
		GROUP BY cod_prv,tipo_doc,numero
		UNION ALL
		SELECT a.cod_prv, a.tipo_doc, a.numero,a.nfiscal,a.transac,a.montasa,a.tasa,a.monredu,a.reducida,a.monadic,
		a.sobretasa, a.exento, a.impuesto, a.monto, a.reteiva, a.fecha, a.fecapl, b.rif, b.nomfis,
		GROUP_CONCAT(TRIM(c.numero)) AS afecta,a.codigo,a.serie,a.reduiva,a.rebamonto
		FROM sprm AS a
		LEFT JOIN sprv AS b ON a.cod_prv=b.proveed
		JOIN itppro  AS c ON a.numero=c.numppro AND a.tipo_doc=c.tipoppro AND c.cod_prv=a.cod_prv
		JOIN gser AS d ON c.tipo_doc=d.tipo_doc AND c.numero=d.numero AND a.cod_prv=d.proveed
		WHERE a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} AND b.tipo<>'5'
		AND a.tipo_doc='NC' AND a.codigo NOT IN ('NOCON','')
		GROUP BY cod_prv,tipo_doc,numero";
		$query = $CI->db->query($mSQL);

		if($query->num_rows() > 0){
			foreach( $query->result() as $row ) {
				if($row->impuesto == 0 && empty($row->codigo) ) continue;
				$referen = $CI->datasis->dameval("SELECT numero FROM itppro WHERE transac=".$row->transac." LIMIT 1") ;
				$fafecta = $CI->datasis->dameval("SELECT fecha  FROM itppro WHERE transac=".$row->transac." LIMIT 1") ;
				$stotal  = $row->monto-$row->impuesto;
				$fecha   = ($row->fecapl==null) ? $row->fecha : $row->fecapl;
				$fecha   = preg_replace('/[^0-9]+/', '',$fecha);

				$data=array();
				$data['libro']    = 'C';
				$data['tipo']     = $row->tipo_doc;
				$data['fuente']   = 'MP';
				$data['sucursal'] = '00';
				$data['fecha']    = $fecha;
				$data['numero']   = trim($row->numero);
				$data['serie']    = trim($row->serie);
				$data['clipro']   = $row->cod_prv;
				$data['nombre']   = $row->nomfis;
				$data['contribu'] = 'CO';
				$data['rif']      = $row->rif;
				$data['registro'] = ($fecha<$mFECHAF)? '04':'01';
				$data['nacional'] =  'S';
				$data['nfiscal']  = $row->nfiscal;
				$data['general']  = (empty($row->montasa  ))? 0: $row->montasa  ;
				$data['geneimpu'] = (empty($row->tasa     ))? 0: $row->tasa     ;
				$data['reducida'] = (empty($row->monredu  ))? 0: $row->monredu  ;
				$data['reduimpu'] = (empty($row->reducida ))? 0: $row->reducida ;
				$data['adicional']= (empty($row->monadic  ))? 0: $row->monadic  ;
				$data['adicimpu'] = (empty($row->sobretasa))? 0: $row->sobretasa;
				$data['exento']   = (empty($row->exento   ))? 0: $row->exento   ;
				$data['impuesto'] = (empty($row->impuesto ))? 0: $row->impuesto ;
				$data['gtotal']   = (empty($row->monto    ))? 0: $row->monto    ;
				$data['stotal']   = (empty($stotal        ))? 0: $stotal        ;
				$data['fechal']   = $fdesde;
				$data['referen']  = $referen;
				$data['reiva']    = $row->reteiva;
				$data['afecta']   = $row->afecta;
				$data['fafecta']  = $fafecta;
				$data['reduiva']  = floatval($row->reduiva);
				$data['rebamonto']= floatval($row->rebamonto);

				$mSQL = $CI->db->insert_string('siva', $data);
				$flag=$CI->db->simple_query($mSQL);
				if(!$flag) memowrite($mSQL,'genecxp');
			}
		}

		//Carga los descuentos por pronto pago
		$mSQL="SELECT a.cod_prv, a.tipo_doc, a.numero,a.nfiscal,a.transac,
			a.montasa,
			a.tasa,
			a.monredu,
			a.reducida,
			a.monadic,
			a.sobretasa,
			a.exento,
			ROUND(IF(a.impuesto>0, a.impuesto*(c.ppago/c.monto),0),2) AS impuesto,
			c.ppago AS monto,
			c.reteiva, a.fecha, a.fecapl, b.rif, b.nomfis ,TRIM(c.numero) AS afecta,a.codigo,a.reduiva,a.rebamonto
			FROM sprm AS a
			LEFT JOIN sprv AS b ON a.cod_prv=b.proveed
			JOIN itppro AS c ON a.transac=c.transac
			WHERE a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} AND b.tipo<>'5' AND a.tipo_doc='NC' AND a.codigo='DESPP' AND c.ppago>0";

		$query = $CI->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach( $query->result() as $row ) {
				if($row->impuesto == 0 && empty($row->codigo) ) continue;
				$stotal = $row->monto-$row->impuesto;
				$fecha  = ($row->fecapl==null) ? $row->fecha : $row->fecapl;
				$fecha  = preg_replace('/[^0-9]+/', '',$fecha);

				$data=array();
				$data['libro']    = 'C';
				$data['tipo']     = $row->tipo_doc;
				$data['fuente']   = 'MP';
				$data['sucursal'] = '00';
				$data['fecha']    = $fecha;
				$data['numero']   = $row->numero;
				$data['clipro']   = $row->cod_prv;
				$data['nombre']   = $row->nomfis;
				$data['contribu'] = 'CO';
				$data['rif']      = $row->rif;
				$data['registro'] = ($fecha<$mFECHAF)? '04':'01';
				$data['nacional'] =  'S';
				$data['nfiscal']  = $row->nfiscal;
				$data['general']  = (empty($row->montasa  ))? 0: $row->montasa  ;
				$data['geneimpu'] = (empty($row->tasa     ))? 0: $row->tasa     ;
				$data['reducida'] = (empty($row->monredu  ))? 0: $row->monredu  ;
				$data['reduimpu'] = (empty($row->reducida ))? 0: $row->reducida ;
				$data['adicional']= (empty($row->monadic  ))? 0: $row->monadic  ;
				$data['adicimpu'] = (empty($row->sobretasa))? 0: $row->sobretasa;
				$data['exento']   = (empty($row->exento   ))? 0: $row->exento   ;
				$data['impuesto'] = (empty($row->impuesto ))? 0: $row->impuesto ;
				$data['gtotal']   = (empty($row->monto    ))? 0: $row->monto    ;
				$data['stotal']   = (empty($stotal        ))? 0: $stotal        ;
				$data['fechal']   = $fdesde;
				$data['referen']  = '';
				$data['reiva']    = $row->reteiva;
				$data['afecta']   = $row->afecta;
				$data['fafecta']  = '';
				$data['reduiva']  = floatval($row->reduiva);
				$data['rebamonto']= floatval($row->rebamonto);

				$mSQL = $CI->db->insert_string('siva', $data);
				$flag=$CI->db->simple_query($mSQL);
				if(!$flag) memowrite($mSQL,'genecxp');
			}
		}

		//Carga las NC no aplicadas
		$mSQL="SELECT a.cod_prv, a.tipo_doc, a.numero,a.nfiscal,a.transac,
			a.montasa,
			a.tasa,
			a.monredu,
			a.reducida,
			a.monadic,
			a.sobretasa,
			a.exento,
			a.impuesto,
			a.monto,
			a.reteiva, a.fecha, a.fecapl, b.rif, b.nomfis,
			TRIM(a.afecta) AS afecta,a.codigo,
			a.serie,
			a.reduiva,
			a.rebamonto
			FROM sprm AS a
			LEFT JOIN sprv AS b ON a.cod_prv=b.proveed
			LEFT JOIN itppro AS c ON a.numero=c.numppro AND a.tipo_doc=c.tipoppro AND a.cod_prv=c.cod_prv
			WHERE a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} AND b.tipo<>'5' AND a.tipo_doc='NC' AND a.codigo<>'NOCON' AND c.transac IS NULL";

		$query = $CI->db->query($mSQL);
		if ( $query->num_rows() > 0 ){
			foreach( $query->result() as $row ) {
				if($row->impuesto == 0 && empty($row->codigo) ) continue;
				$stotal = $row->monto-$row->impuesto;
				$fecha  = ($row->fecapl==null) ? $row->fecha : $row->fecapl;
				$fecha  = preg_replace('/[^0-9]+/', '',$fecha);

				$data=array();
				$data['libro']    = 'C';
				$data['tipo']     = $row->tipo_doc;
				$data['fuente']   = 'MP';
				$data['sucursal'] = '00';
				$data['fecha']    = $fecha;
				$data['numero']   = $row->numero;
				$data['clipro']   = $row->cod_prv;
				$data['nombre']   = $row->nomfis;
				$data['contribu'] = 'CO';
				$data['rif']      = $row->rif;
				$data['registro'] = ($fecha<$mFECHAF)? '04':'01';
				$data['nacional'] =  'S';
				$data['nfiscal']  = $row->nfiscal;
				$data['general']  = (empty($row->montasa  ))? 0: $row->montasa  ;
				$data['geneimpu'] = (empty($row->tasa     ))? 0: $row->tasa     ;
				$data['reducida'] = (empty($row->monredu  ))? 0: $row->monredu  ;
				$data['reduimpu'] = (empty($row->reducida ))? 0: $row->reducida ;
				$data['adicional']= (empty($row->monadic  ))? 0: $row->monadic  ;
				$data['adicimpu'] = (empty($row->sobretasa))? 0: $row->sobretasa;
				$data['exento']   = (empty($row->exento   ))? 0: $row->exento   ;
				$data['impuesto'] = (empty($row->impuesto ))? 0: $row->impuesto ;
				$data['gtotal']   = (empty($row->monto    ))? 0: $row->monto    ;
				$data['stotal']   = (empty($stotal        ))? 0: $stotal        ;
				$data['fechal']   = $fdesde;
				$data['referen']  = '';
				$data['reiva']    = $row->reteiva;
				$data['afecta']   = $row->afecta;
				$data['fafecta']  = '';
				$data['serie']    = $row->serie;
				$data['reduiva']  = floatval($row->reduiva);
				$data['rebamonto']= floatval($row->rebamonto);

				$mSQL = $CI->db->insert_string('siva', $data);
				$flag=$CI->db->simple_query($mSQL);
				if(!$flag) memowrite($mSQL,'genecxp');
			}
		}
		//Fin de la carga de NC no aplicadas

		// Ajusta los montos
		$mSQL = "UPDATE siva SET gtotal=exento+general+geneimpu+adicional+reduimpu+reducida+adicimpu-COALESCE(rebamonto,0)
				WHERE fuente='MP' AND libro='C'";
		$CI->db->simple_query($mSQL);
	}
}
