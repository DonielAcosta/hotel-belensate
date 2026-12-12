<?php
class inventario{

	static function invresu($anomes){

		if(strlen($anomes)>6){
			$anomes = substr($anomes,0,6);
		}

		$CI =& get_instance();
		$mes = $anomes;
		$ameses = array( 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic');
		$anomeses = array( '01' => 'ENERO', '02' => 'FEBRERO', '03' => 'MARZO', '04' => 'ABRIL', '05' => 'MAYO', '06' => 'JUNIO', '07' => 'JULIO', '08' => 'AGOSTO', '09' => 'SEPTIEMBRE', '10' => 'OCTBRE', '11' => 'NOVIEMBRE', '12' => 'DICIEMBRE');
		set_time_limit(300);

		$fname = tempnam('/tmp','invresu.xls');
		$CI->load->library('workbook', array('fname'=>$fname));
		$wb =& $CI->workbook;
		$ws =& $wb->addworksheet($mes);

		# ANCHO DE LAS COLUMNAS
		$ws->set_column('A:A',6);
		$ws->set_column('B:B',15);
		$ws->set_column('C:C',37);
		$ws->set_column('D:I',12);
		$ws->set_column('J:W',20);
		//$ws->set_column('Z:Z',12);

		# FORMATOS
		$h       =& $wb->addformat(array( 'bold' => '1', 'size' => '14', 'merge' => '1'));
		$h1      =& $wb->addformat(array( 'bold' => '1', 'size' => '11', 'align' => 'left'));
		$titulo  =& $wb->addformat(array( 'bold' => '1', 'size' =>  '9', 'merge' => '0', 'fg_color' => 'silver' ));
		$ht      =& $wb->addformat(array( 'bold' => '1', 'size' => '11', 'merge' => '1', 'fg_color' => 'silver'));
		$cuerpo  =& $wb->addformat(array( 'size' => '9' ));
		$numero  =& $wb->addformat(array( 'num_format' => '#,##0.00' , 'size' => 9 ));
		$Tnumero =& $wb->addformat(array( 'num_format' => '#,##0.00' , 'size' => 9, 'bold' => 1, 'fg_color' => 'silver' ));
		$Rnumero =& $wb->addformat(array( 'num_format' => '#,##0.00' , 'size' => 9, 'bold' => 1, 'align'    => 'right'  ));

		# COMIENZA A ESCRIBIR
		$nomes = substr($mes,4,2);
		$nomes1 = $anomeses[$nomes];
		$hs = "REGISTRO DE DETALLADO DE ENTRADAS Y SALIDAS DE INVENTARIO DE MERCANCIAS, MATERIAS PRIMAS O PRODUCTOS EN PROCESOS ";
		$hs1 = "CORRESPONDIENTE AL MES DE ".$anomeses[$nomes]." DEL ".substr($mes,0,4);

		$ws->write(1, 0, $CI->datasis->traevalor('TITULO1') , $h1 );
		$ws->write(2, 0, 'RIF: '.$CI->datasis->traevalor('RIF') , $h1 );
		$ws->write(4,0, $hs, $h);
		for($i=1; $i < 15; $i++){
		   $ws->write_blank(4, $i,  $h );
		}
		$ws->write(5, 0, $hs1, $h );
		for($i=1; $i < 15; $i++){
		   $ws->write_blank(5, $i,  $h );
		};

		$mm=6;
		$ws->write_string($mm  ,0, ''           , $titulo );
		$ws->write_string($mm+1,0, ''           , $titulo );
		$ws->write_string($mm+2,0, 'Nro.'       , $titulo );

		$ws->write_string($mm  ,1, ''           , $titulo );
		$ws->write_string($mm+1,1, ''           , $titulo );
		$ws->write_string($mm+2,1, 'Codigo'     , $titulo );

		$ws->write_string($mm  ,2, ''           , $titulo );
		$ws->write_string($mm+1,2, ''           , $titulo );
		$ws->write_string($mm+2,2, 'Descripcion', $titulo );

		//$ws->merge_cells($mm,$mcel,$mm+2,$mcel);
		//$ws->write_string( $mm,   $mcel, 'Fecha', $titulo );

		$ws->merge_cells(6,3,6,8);
		$ws->write($mm,    3, 'UNIDADES', $ht );
		$ws->write_blank($mm+1,  3, $titulo );
		$ws->write_string($mm+2,  3, 'Inicial'  , $titulo );

		$ws->write_blank($mm+1,   4, $titulo );
		$ws->write_string($mm+2,  4, 'Entradas', $titulo );

		$ws->write_blank($mm+1,   5, $titulo );
		$ws->write_string($mm+2,  5, 'Salidas', $titulo );

		$ws->write_blank($mm+1,   6, $titulo );
		$ws->write_string($mm+2,  6, 'Retiros', $titulo );

		$ws->write_string($mm+1,  7,  'Auto', $titulo );
		$ws->write_string($mm+2,  7,  'Consumos', $titulo );

		$ws->write_blank($mm+1,   8,  $titulo );
		$ws->write_string($mm+2,  8,  'Final', $titulo );

		$ws->merge_cells(6,9,6,14);
		$ws->write_string($mm,    9,  'BOLIVARES', $ht );
		$ws->write_blank($mm+1,  9, $titulo );
		$ws->write_string($mm+2,  9,  'Inicial', $titulo );

		$ws->write_blank($mm+1,  10,  $titulo );
		$ws->write_string($mm+2, 10,  'Entradas', $titulo );

		$ws->write_blank($mm+1,  11,  $titulo );
		$ws->write_string($mm+2, 11,  'Salidas', $titulo );

		$ws->write_blank($mm+1,  12,  $titulo );
		$ws->write_string($mm+2, 12,  'Retiros', $titulo );

		$ws->write_string($mm+1, 13,  'Auto', $titulo );
		$ws->write_string($mm+2, 13,  'Consumos', $titulo );

		$ws->write_string($mm+1, 14,  'Valor de', $titulo );
		$ws->write_string($mm+2, 14,  'Final'   , $titulo );

		$mm++;
		$mm++;
		$mm++;

		$ii = 1;
		$mtiva = 'X';
		$mfecha = '2000-00-00';
		$tventas = $texenta = $tbase   = $timpue  = $treiva  = $tperci  = 0 ;
		$dd=$mm;  // desde

		$mSQL = "SELECT
			a.codigo  , b.descrip,
			a.inicial , a.minicial,
			a.entradas, a.mentradas,
			a.salidas , a.msalidas,
			IF(diff>0,diff,0)       AS retiros,
			IF(diff<0,(-1)*diff,0)  AS autos,
			IF(diff>0,mdiff,0)      AS mretiros,
			IF(diff<0,(-1)*mdiff,0) AS mautos,
			a.diff    , a.mdiff,
			a.final   , a.mfinal
		FROM invresu a
		LEFT JOIN sinv b ON a.codigo=b.codigo
		WHERE
			(ABS(inicial)+ABS(entradas)+ABS(salidas)+ABS(diff)+final)>0 AND mes=${mes}";
		$query = $CI->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$ws->write_string($mm,  0, $ii, $cuerpo );
				$ws->write_string($mm,  1, $row->codigo   , $cuerpo );  // codigo
				$ws->write_string($mm,  2, $row->descrip  , $cuerpo );  // descrip
				$ws->write_number($mm,  3, $row->inicial  , $numero );  // inicial
				$ws->write_number($mm,  4, $row->entradas , $numero );  // entradas
				$ws->write_number($mm,  5, $row->salidas  , $numero );  // salidas
				$ws->write_number($mm,  6, $row->retiros  , $numero );  // retiros
				$ws->write_number($mm,  7, $row->autos    , $numero );  // autoconsumos
				$ws->write_number($mm,  8, $row->final    , $numero );  // final
				$ws->write_number($mm,  9, $row->minicial , $numero );  // minicial
				$ws->write_number($mm, 10, $row->mentradas, $numero );  // entradas
				$ws->write_number($mm, 11, $row->msalidas , $numero );  // salidas
				$ws->write_number($mm, 12, $row->mretiros , $numero );  // retiros
				$ws->write_number($mm, 13, $row->mautos   , $numero );  // autoconsumos
				$ws->write_number($mm, 14, $row->mfinal   , $numero );  // final
				$mm++;
				$ii++;
			}
		}

		$celda = $mm+1;
		$fventas = "=J$celda";   // VENTAS
		$fexenta = "=K$celda";   // VENTAS EXENTAS
		$fbase   = "=L$celda";   // BASE IMPONIBLE
		$fiva    = "=N$celda";   // I.V.A.

		$ws->write( $mm, 0,'Totales...',  $Tnumero );
		$ws->write_blank( $mm,  1,  $Tnumero );
		$ws->write_blank( $mm,  2,  $Tnumero );

		/*$ws->write_formula($mm,  3, "=SUM(D$dd:D$mm)", $Tnumero );
		$ws->write_formula($mm,  4, "=SUM(E$dd:E$mm)", $Tnumero );
		$ws->write_formula($mm,  5, "=SUM(F$dd:F$mm)", $Tnumero );
		$ws->write_formula($mm,  6, "=SUM(G$dd:G$mm)", $Tnumero );
		$ws->write_formula($mm,  7, "=SUM(H$dd:H$mm)", $Tnumero );
		$ws->write_formula($mm,  8, "=SUM(I$dd:I$mm)", $Tnumero );*/

		$ws->write_blank(  $mm,  3, $Tnumero );
		$ws->write_blank(  $mm,  4, $Tnumero );
		$ws->write_blank(  $mm,  5, $Tnumero );
		$ws->write_blank(  $mm,  6, $Tnumero );
		$ws->write_blank(  $mm,  7, $Tnumero );
		$ws->write_blank(  $mm,  8, $Tnumero );

		$ws->write_formula($mm,  9, "=SUM(J$dd:J$mm)", $Tnumero );
		$ws->write_formula($mm, 10, "=SUM(K$dd:K$mm)", $Tnumero );
		$ws->write_formula($mm, 11, "=SUM(L$dd:L$mm)", $Tnumero );
		$ws->write_formula($mm, 12, "=SUM(M$dd:M$mm)", $Tnumero );
		$ws->write_formula($mm, 13, "=SUM(N$dd:N$mm)", $Tnumero );
		$ws->write_formula($mm, 14, "=SUM(O$dd:O$mm)", $Tnumero );

		$wb->close();
		header("Content-type: application/x-msexcel; name=\"invresu.xls\"");
		header("Content-Disposition: inline; filename=\"invresu.xls\"");
		$fh=fopen($fname,"rb");
		fpassthru($fh);
		unlink($fname);
	}

	static function geneinvresu($mes){
		$CI =& get_instance();
		$anio= substr($mes,0,4);
		$fom = $mes.'01';
		$lom = date('Ymd', mktime(0, 0, 0, substr($mes,4,2)+1, 0, $anio));

		set_time_limit(600);
		//Revisa que existan los meses anteriores
		$mesantes = date('Ym', mktime(0, 0, 0, substr($mes,4,2)-1, 1, $anio));
		$mSQL = "SELECT COUNT(*) AS cana FROM invresu WHERE mes=${mesantes}";
		$cana = $CI->datasis->dameval($mSQL);
		$cana = intval($cana);
		if($cana==0){
			$costomin = $CI->datasis->dameval('SELECT DATE_FORMAT(MIN(fecha),"%Y%m") AS mes FROM costos');
			$costomin = intval($costomin);
			if($mesantes>=$costomin){
				inventario::geneinvresu($mesantes);
			}
		}

		//Limpia los registros anteriores
		$CI->db->query("DELETE FROM invresu WHERE mes=${mes}");


		$ccosto2 = $CI->db->table_exists('costosprece');
		$f_fac   = ($ccosto2)? -1:1;

		//Carga desde costos
		$mSQL = "
		INSERT INTO invresu (mes, codigo, descrip, anio, inicial, compras, conver, ventas, trans, ajuste, fisico, notas, consigna, final, minicial, mcompras, mconver, mventas, mtrans, majuste, mfisico, mnotas, mconsigna, mfinal, mpventa,copromedio)
		SELECT
			EXTRACT(YEAR_MONTH FROM a.fecha) AS mes, TRIM(a.codigo) AS codigo, b.descrip, YEAR(a.fecha) AS anio,
			0                                                                     AS inicial,
			SUM(a.cantidad*(a.origen IN ('2C','2D'))*IF(a.origen='2D',-1,1))      AS compras,
			SUM(a.cantidad*(a.origen IN ('6C')))                                  AS conver,
			SUM(a.cantidad*(a.origen IN ('3I','3M','3D')))*(${f_fac})             AS ventas,
			0                                                                     AS trans,
			SUM(a.cantidad*(a.origen IN ('5C')))                                  AS ajuste,
			SUM((a.cantidad-a.anteri)*(a.origen IN ('0F','9F')))                  AS fisico,
			SUM(a.cantidad*(a.origen='4N'))*(${f_fac})                            AS notas,
			SUM(a.cantidad*(a.origen='5D'))                                       AS consigna,
			0                                                                     AS final,
			0                                                                     AS minicial,
			SUM(a.monto*(a.origen IN ('2C','2D'))*IF(a.origen='2D',-1,1))         AS mcompras,
			SUM(a.cantidad*ABS(a.promedio)*(a.origen IN ('6C')))                  AS mconver,
			SUM(a.cantidad*ABS(a.promedio)*(a.origen IN ('3I','3M','3D')))        AS mventas,
			0                                                                     AS mtrans,
			SUM(a.cantidad*ABS(a.promedio)*(a.origen IN ('5C')))                  AS majuste,
			SUM((a.cantidad-a.anteri)*ABS(a.promedio)*(a.origen IN ('0F','9F')))  AS mfisico,
			SUM(a.cantidad*ABS(a.promedio)*(a.origen='4N'))                       AS mnotas,
			SUM(a.cantidad*ABS(a.promedio)*(a.origen='5D'))                       AS mconsigna,
			0                                                                     AS mfinal,
			SUM(venta)                                                            AS mpventas,
			ROUND(IF(SUM(ABS(a.cantidad))>0,SUM(ABS(a.cantidad)*ABS(a.promedio))/SUM(ABS(a.cantidad)),0),3) AS copromedio
		FROM costos AS a
		LEFT JOIN sinv AS b ON a.codigo=b.codigo
		WHERE a.fecha BETWEEN ${fom} AND ${lom} AND MID(b.tipo,1,1) != 'S'
		GROUP BY a.codigo";
		$CI->db->query($mSQL);
		//Fin carga desde costos

		//Calcula las tansferencias a gastos
		$mSQL="SELECT ubica FROM caub WHERE gasto='S' AND ubica<>'INFI'";
		$arr_caub = array();
		$query = $CI->db->query($mSQL);
		foreach($query->result() as $row){
			$arr_caub[] = $CI->db->escape($row->ubica);
		}
		$caubs = implode(',',$arr_caub); //Almacenes de ajuste

		if(count($arr_caub)>0){
			$mSQL="SELECT TRIM(a.codigo) AS codigo,SUM(IF(b.recibe IN (${caubs}),-1,1)*a.cantidad) AS cantidad,
				SUM(IF(b.recibe IN (${caubs}),-1,1)*a.cantidad*COALESCE(ABS(a.costo),0)) AS costo
			FROM itstra AS a
			JOIN stra   AS b ON a.numero=b.numero
			WHERE (b.envia IN (${caubs}) OR b.recibe IN (${caubs}))
			AND b.fecha BETWEEN ${fom} AND ${lom}
			GROUP BY a.codigo";
			$query = $CI->db->query($mSQL);
			foreach($query->result() as $row){
				$dbcodigo = $CI->db->escape($row->codigo);
				$data = array('trans' => $row->cantidad, 'mtrans' => $row->costo);
				$mSQL = $CI->db->update_string('invresu', $data, "mes=${mes} AND codigo=${dbcodigo}");
				$CI->db->simple_query($mSQL);
			}
		}
		//Fin de las transferencias a gastos

		//Calcula las transferencias por inventarios fisicos
		$mSQL="SELECT TRIM(a.codigo) AS codigo,SUM(a.cantidad) AS cantidad, SUM(a.cantidad*COALESCE(ABS(a.costo),0)) AS costo
		FROM itstra AS a
		JOIN stra   AS b ON a.numero=b.numero
		WHERE b.envia = 'INFI'
		AND b.fecha BETWEEN ${fom} AND ${lom}
		GROUP BY a.codigo";
		$query = $CI->db->query($mSQL);
		foreach($query->result() as $row){
			$dbcodigo = $CI->db->escape($row->codigo);
			$data = array('fisico' => $row->cantidad, 'mfisico' => $row->costo);
			$mSQL = $CI->db->update_string('invresu', $data, "mes=${mes} AND codigo=${dbcodigo}");
			$CI->db->simple_query($mSQL);
		}
		//Fin de las transferencias por inventarios fisicos


		//Calcula los costos de las ventas
		//$mSQL="SELECT a.codigoa, AVG(ABS(a.costo)) AS costo
		//FROM sitems AS a
		//WHERE a.fecha BETWEEN ${fom} AND ${lom} AND tipo_doc<>'X' AND MID(numero,1,1)<>'_'
		//GROUP BY a.codigoa";
		//$query = $CI->db->query($mSQL);
		//foreach($query->result() as $row){
		//	$dbcodigo = $CI->db->escape($row->codigoa);
		//	$dbcosto  = floatval($row->costo);
        //
		//	$mSQL = "UPDATE invresu SET mventas=ventas*${dbcosto} WHERE mes=${mes} AND codigo=${dbcodigo}";
		//	$CI->db->simple_query($mSQL);
		//}
		//Fin del calculo del costo promedio de las ventas

		// Trae saldos Iniciales
		$mesante = $CI->datasis->dameval("SELECT mes FROM invresu WHERE mes < ${mes} ORDER BY mes DESC LIMIT 1");
		if(!empty($mesante)){
			// Agrega codigos desde los anteriores
			$mSQL = "INSERT IGNORE INTO
			invresu      (mes,    anio, codigo, descrip, inicial,   compras,   conver,   ventas,   trans,   ajuste,   fisico,   notas,   consigna,  final,   minicial,   mcompras,   mconver,   mventas,   mtrans,   majuste,   mfisico,   mnotas,    mfinal,   mconsigna,   mpventa,   entradas,   salidas,   diff,   mdiff)
			SELECT ${mes} mes, ${anio},TRIM(codigo), '',    0 inicial, 0 compras, 0 conver, 0 ventas, 0 trans, 0 ajuste, 0 fisico, 0 notas, 0 consigna,0 final, 0 minicial, 0 mcompras, 0 mconver, 0 mventas, 0 mtrans, 0 majuste, 0 mfisico, 0 mnotas, 0 mfinal, 0 mconsigna, 0 mpventa, 0 entradas, 0 salidas, 0 diff, 0 mdiff
			FROM invresu WHERE mes=${mesante}";
			$CI->db->query($mSQL);
			$afecta = $CI->db->affected_rows();

			// Coloca saldos anteriores
			$mSQL = "UPDATE invresu a JOIN  invresu b ON a.codigo=b.codigo AND a.mes=${mes} AND b.mes=${mesante}
			SET a.inicial=b.final, a.minicial=b.mfinal WHERE b.final>0 AND b.mfinal>0";
			$CI->db->query($mSQL);

			if($afecta>0){
				$mSQL = "UPDATE invresu AS a JOIN sinv AS b ON a.codigo=b.codigo SET a.descrip=b.descrip WHERE a.mes=${mes}";
				$CI->db->query($mSQL);
			}
		}
		//Fin de los saldos iniciales

		//Coloca los saldos finales
		$mSQL = '';
		if($ccosto2){
			$mSQL = "SELECT
				TRIM(bb.codigo) AS codigo,
				aa.salcant,
				(aa.salcant*ABS(aa.promedio)) AS saldo,
				aa.promedio
			FROM (SELECT codigo, SUM(cantidad) AS salcant, ROUND(SUM(promdif),2) AS promedio FROM costos WHERE fecha<=${lom} GROUP BY codigo) AS aa
			JOIN sinv AS bb ON aa.codigo=bb.codigo
			WHERE aa.salcant>=0 AND bb.tipo NOT LIKE 'S%'";
		}else{
			$mSQL = "SELECT
				TRIM(aa.codigo) AS codigo,
				SUM(bb.salcant) AS salcant,
				SUM(bb.salcant*ABS(bb.promedio)) AS saldo,
				SUM(IF(bb.salcant>0,bb.salcant,0)*ABS(bb.promedio))/SUM(IF(bb.salcant>0,bb.salcant,0)) AS promedio
			FROM (
				SELECT a.codigo, MAX(a.fecha) fecha, a.ubica,
					(SELECT MAX(costoint.origen) FROM costos AS costoint WHERE a.codigo=costoint.codigo AND MAX(a.fecha)=costoint.fecha AND a.ubica=costoint.ubica) AS origen
				FROM costos AS a
				WHERE a.fecha<=${lom}
				GROUP BY a.codigo,a.ubica
			) AS aa
			JOIN costos AS bb ON aa.codigo = bb.codigo AND aa.fecha=bb.fecha AND aa.origen=bb.origen AND aa.ubica=bb.ubica AND bb.salcant>=0
			GROUP BY bb.codigo";
		}
		$query = $CI->db->query($mSQL);

		foreach($query->result() as $row){
			$dbcodigo = $CI->db->escape($row->codigo);
			$promedio = floatval($row->promedio);
			if($row->salcant>0){
				$saldo = $row->saldo;
			}else{
				$saldo = 0;
			}

			$data = array('final' => $row->salcant, 'mfinal' => $saldo );
			$mSQL = $CI->db->update_string('invresu', $data, "mes=${mes} AND codigo=${dbcodigo}");
			$CI->db->query($mSQL);
			$afecta = $CI->db->affected_rows();
			if($afecta==0 && $row->salcant>0){
				$datain = array(
					'mes'      =>$mes,
					'anio'     =>substr($mes,0,4),
					'codigo'   =>$row->codigo,
					'descrip'  =>$CI->datasis->dameval("SELECT TRIM(descrip) AS v FROM sinv WHERE codigo=${dbcodigo}"),
					'inicial'  =>0, 'minicial' =>0,
					'compras'  =>0, 'mcompras' =>0,
					'conver'   =>0, 'mconver'  =>0,
					'ventas'   =>0, 'mventas'  =>0,
					'trans'    =>0, 'mtrans'   =>0,
					'ajuste'   =>0, 'majuste'  =>0,
					'fisico'   =>0, 'mfisico'  =>0,
					'notas'    =>0, 'mnotas'   =>0,
					'consigna' =>0, 'mconsigna'=>0,
					'diff'     =>0, 'mdiff'    =>0,
					'entradas' =>0, 'salidas'  =>0,
					'final'    =>$row->salcant,
					'mfinal'   =>$saldo,
					'mpventa'  =>0
				);

				$mSQL = $CI->db->insert_string('invresu', $datain);
				$mSQL.= ' ON DUPLICATE KEY UPDATE final='.$row->salcant.', mfinal='.$saldo;
				$CI->db->query($mSQL);
			}

			$mSQL = "UPDATE invresu SET mtrans=${promedio}*trans WHERE mes=${mes} AND codigo=${dbcodigo} AND trans!=0";
			$CI->db->query($mSQL); //Les agrega costos a las transferencias
			$mSQL = "UPDATE invresu SET mfisico=${promedio}*fisico WHERE mes=${mes} AND codigo=${dbcodigo} AND fisico!=0";
			$CI->db->query($mSQL); //Les agrega costos a los fisicos
		}
		//Fin de los saldos finales

		//Arregla el costos de las transferencias
		$mSQL = "UPDATE invresu SET mtrans=copromedio*trans WHERE mes=${mes} AND trans!=0 AND mtrans=0 AND copromedio>0";
		$CI->db->query($mSQL);
		//Fin del arreglo de costo de las transferencias

		//Arregla el costos de los fisicos
		$mSQL = "UPDATE invresu SET mfisico=copromedio*fisico WHERE mes=${mes} AND fisico!=0 AND mfisico=0 AND copromedio>0";
		$CI->db->query($mSQL);
		//Fin del arreglo de costo de los fisicos


		//Casos aislados para calculo de costo de productos que entraro por fisico y nunca se compraron
		$mSQL = "SELECT codigo FROM invresu WHERE
			mfisico=0 AND fisico<>0 AND ajuste=0   AND
			compras=0 AND notas=0   AND consigna=0 AND
			trans=0   AND inicial=0 AND conver=0   AND
			final>0   AND mfinal=0  AND mes=${mes}";
		$query = $CI->db->query($mSQL);
		foreach($query->result() as $row){
			$dbcodigo = $CI->db->escape($row->codigo);
			$rowval   = $CI->datasis->damerow("SELECT AVG(preca) AS pventa, AVG(costo) AS costo FROM sitems WHERE codigoa=${dbcodigo} AND fecha BETWEEN ${anio}0101 AND ${anio}1231");
			if(!empty($rowval)){
				if($rowval['costo']>0){
					$costo = floatval($rowval['costo']);
				}else{
					$costo = floatval($rowval['pventa']);
				}
				$mSQL = "UPDATE invresu SET mfisico=${costo}*fisico, mfinal=${costo}*final WHERE mes=${mes} AND codigo=${dbcodigo}";
				$CI->db->simple_query($mSQL);
			}
		}
		//Fin casos aislados


		//Calcula las entradas y salidas
		$mSQL = "SELECT TRIM(codigo) AS codigo,
			inicial, compras, conver, ventas, trans, ajuste, fisico, notas, consigna, final,
			minicial, mcompras, mconver, mventas, mtrans, majuste, mfisico, mnotas, mconsigna, mfinal, mpventa
		FROM invresu WHERE mes=${mes}";
		$query = $CI->db->query($mSQL);
		foreach($query->result() as $row){
			$dbcodigo = $CI->db->escape($row->codigo);
			$entradas=$salidas=$mentradas=$msalidas=0;

			$inicial = round(floatval($row->inicial ),3);  if($inicial !=0){ $minicial = floatval($row->minicial ); }else{ $minicial = 0; }
			$compras = round(floatval($row->compras ),3);  if($compras !=0){ $mcompras = floatval($row->mcompras ); }else{ $mcompras = 0; }
			$conver  = round(floatval($row->conver  ),3);  if($conver  !=0){ $mconver  = floatval($row->mconver  ); }else{ $mconver  = 0; }
			$ventas  = round(floatval($row->ventas  ),3);  if($ventas  !=0){ $mventas  = floatval($row->mventas  ); }else{ $mventas  = 0; }
			$trans   = round(floatval($row->trans   ),3);  if($trans   !=0){ $mtrans   = floatval($row->mtrans   ); }else{ $mtrans   = 0; }
			$ajuste  = round(floatval($row->ajuste  ),3);  if($ajuste  !=0){ $majuste  = floatval($row->majuste  ); }else{ $majuste  = 0; }
			$fisico  = round(floatval($row->fisico  ),3);  if($fisico  !=0){ $mfisico  = floatval($row->mfisico  ); }else{ $mfisico  = 0; }
			$notas   = round(floatval($row->notas   ),3);  if($notas   !=0){ $mnotas   = floatval($row->mnotas   ); }else{ $mnotas   = 0; }
			$consigna= round(floatval($row->consigna),3);  if($consigna!=0){ $mconsigna= floatval($row->mconsigna); }else{ $mconsigna= 0; }
			$final   = round(floatval($row->final   ),3);  if($final    >0){ $mfinal   = floatval($row->mfinal   ); }else{ $mfinal   = 0; }

			$salidas += $notas; $msalidas += $mnotas; //Las notas de entrega siempre son de salida
			if($compras >0){ $entradas += $compras;  $mentradas += abs($mcompras); }else{ $salidas  += abs($compras);  $msalidas  += abs($mcompras); }
			if($conver  >0){ $entradas += $conver;   $mentradas += abs($mconver);  }else{ $salidas  += abs($conver);   $msalidas  += abs($mconver);  }
			if($trans   >0){ $entradas += $trans;    $mentradas += abs($mtrans);   }else{ $salidas  += abs($trans);    $msalidas  += abs($mtrans);   }
			if($ajuste  >0){ $entradas += $ajuste;   $mentradas += abs($majuste);  }else{ $salidas  += abs($ajuste);   $msalidas  += abs($majuste);  }
			if($consigna>0){ $entradas += $consigna; $mentradas += abs($mconsigna);}else{ $salidas  += abs($consigna); $msalidas  += abs($mconsigna);}
			if($ventas  >0){ $salidas  += $ventas;   $msalidas  += abs($mventas);  }else{ $entradas += abs($ventas);   $mentradas += abs($mventas);  }

			$cfinal = round($inicial+$entradas-$salidas,3);
			$cmfinal= round($minicial+$mentradas-$msalidas,3);

			$diff  = round($final-$cfinal,3);
			$mdiff = round($mfinal-$cmfinal,3);
			if($diff!=0 && ($diff == $fisico)){
				if($diff >0){ $entradas += $diff;  $mentradas += $mdiff; }else{ $salidas  += abs($diff);  $msalidas  += abs($mdiff); }
				$cfinal = $inicial+$entradas-$salidas;
				$cmfinal= $minicial+$mentradas-$msalidas;

				$diff  = round($final-$cfinal  ,3);
				$mdiff = round($mfinal-$cmfinal,3);
			}


			$data = array(
				'entradas'  => $entradas ,
				'salidas'   => $salidas  ,
				'mentradas' => $mentradas,
				'msalidas'  => $msalidas ,
				'diff'      => $diff     ,
				'mdiff'     => $mdiff
			);

			if($entradas==0 && $salidas==0 && $diff==0){
				$mdiff=0;
				if($minicial==0 && $mes==$anio.'01'){
					$data['mfinal']=$data['final']=0;
				}else{
					$data['mfinal']   = $minicial;
				}
				$data['mentradas']= 0;
				$data['msalidas'] = 0;
				$data['mdiff']    = 0;
			}

			if($diff==0 && $mdiff<>0){
				if($mdiff >0 && $entradas>0){
					$mentradas += $mdiff; $mdiff = 0;
					$data['mentradas']= $mentradas;
					$data['mdiff']    = $mdiff;
				}elseif($mdiff<0 && $msalidas > 0 && ($minicial+$mentradas-$msalidas-abs($mdiff))>0){
					$msalidas  += abs($mdiff); $mdiff = 0;
					$data['msalidas'] = $msalidas;
					$data['mdiff']    = $mdiff;
				}
			}

			if($mentradas<0 || $msalidas<0 || ($diff*$mdiff<0) || ($diff==0 && $mdiff<>0)){ //ohoo
				$posibles = array('inicial','compras','ventas','final');
				foreach($posibles as $cobj){
					$promedio = 0;
					$mobj = 'm'.$cobj;
					if($$mobj!=0 && $$cobj!=0){
						$promedio = abs($$mobj/$$cobj);

						$data['mentradas'] = round($promedio*$entradas,2);
						$data['msalidas']  = round($promedio*$salidas ,2);
						$data['mdiff']     = round($promedio*$diff    ,2);

						$data['mfinal']    = $minicial+$data['mentradas']-$data['msalidas']+$data['mdiff'];
						if($final==0 && $data['mfinal']!=0){
							if($diff!=0 && abs($data['mdiff'])>abs($data['mfinal'])){
								$data['mdiff'] += (-1)*$data['mfinal'];
								$data['mfinal'] = 0;
							}elseif($data['mfinal']>0 && $data['msalidas']>0){
								$data['msalidas'] += $data['mfinal'];
								$data['mfinal'] = 0;
							}elseif($data['mfinal']<0 && $data['mentradas']>0){
								$data['mentradas'] += abs($data['mfinal']);
								$data['mfinal'] = 0;
							}elseif($data['mfinal']>0 && $data['mentradas']>$data['mfinal']){
								$data['mentradas'] -= $data['mfinal'];
								$data['mfinal'] = 0;
							}elseif($data['mfinal']<0 && $data['msalidas']>abs($data['mfinal'])){
								$data['msalidas'] -= abs($data['mfinal']);
								$data['mfinal'] = 0;
							}
						}
						if($data['mentradas']>=0  && $data['msalidas']>=0 && ($data['mdiff']*$data['diff']>=0)) break;
					}
				}
			}

			//Ajusta la diferencia por decimas
			if($diff==0 && $data['mdiff']!=0){
				if($data['mdiff']>0 && $data['msalidas']>0){
					$data['msalidas'] += $data['mdiff'];
					$data['mdiff'] = 0;
				}elseif($data['mdiff']<0 && $data['mentradas']>0){
					$data['mentradas'] -= $data['mdiff'];
					$data['mdiff'] = 0;
				}elseif($data['mdiff']>0 && $data['mentradas']>$data['mdiff']){
					$data['mentradas'] -= $data['mdiff'];
					$data['mdiff'] = 0;
				}elseif($data['mdiff']<0 && $data['msalidas']>abs($data['mdiff'])){
					$data['msalidas'] += $data['mdiff'];
					$data['mdiff'] = 0;
				}
			}
			//Fin del ajuste por diferencia de decimas

			$mSQL = "UPDATE invresu SET fecha = LAST_DAY(CONCAT(mes,'01')) WHERE mes=${mes}";
			$CI->db->query($mSQL);

			$mSQL = $CI->db->update_string('invresu', $data, "mes=${mes} AND codigo=${dbcodigo}");
			$CI->db->query($mSQL);
		}
		//Fin de las entradas y salidas
	}
}
