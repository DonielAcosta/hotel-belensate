<?php
/** * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Metodos extends Controller {
	//Genera las consulta para la contabilidad
	function _hace_regla($modulo, $mCONTROL, $mGRUPO, $mFDESDE=null, $cone='=' ) {
		$pos = strpos($mCONTROL, '.');
		if($pos===false) $mCONTROL = 'a.'.$mCONTROL;
		if($cone=='=') 
			$cwhere = " ${mCONTROL}  ${cone}  '${mGRUPO}'";
		else
			$cwhere = " ${mCONTROL}  ${cone}  ${mGRUPO}";

		$query = $this->db->query("SELECT modulo, regla, tabla, fecha, comprob, origen, condicion, agrupar, cuenta, referen, concepto, debe, haber, ccosto, sucursal, auxiliar FROM reglascont WHERE modulo='${modulo}'  ORDER BY tabla,regla");
		foreach($query->result_array() as $fila){
			if($fila['tabla'] == 'ITCASI'){
				$select = $fila['fecha']."    fecha, "
						 .$fila['comprob']."  comprob,"
						 ."'".$fila['modulo'].$fila['regla']."' clave,"
						 .$fila['cuenta']."   cuenta,"
						 .$fila['referen']."  referen,"
						 .$fila['concepto']." concepto,"
						 .$fila['debe']."     debe,"
						 .$fila['haber']."    haber,"
						 .$fila['sucursal']." sucursal, ";
				if(empty($fila['ccosto']))   
					$select .= "' ' ccosto, ";
				else 
					$select .= "$fila[ccosto] ccosto, ";
					
				if(empty($fila['auxiliar'])) 
					$select .= "' ' auxiliar";
				else 
					$select .= "$fila[auxiliar] auxiliar";
			}else{
				$select =
				 $fila['comprob']."  comprob,"
				.$fila['fecha']."    fecha,"
				.$fila['concepto']." concepto,"
				."'".$modulo."'     origen ";
			}
			$from    = $fila['origen'];
			$where   = (empty($fila['condicion'])? $cwhere:"${cwhere} AND  $fila[condicion] ");
			$groupby = $fila['agrupar'];

			if(!empty($mFDESDE)){
				$dbfdesde = $this->db->escape($mFDESDE);
				$where   .= ' AND '.$fila['fecha']." >= ${dbfdesde}";
			}

			$data ="SELECT ${select} FROM ${from} WHERE ${where}";
			if(!empty($groupby)) $data .= " GROUP BY ${groupby}";
			if ( $fila['tabla'] == 'ITCASI' )
				$itcasi[] = $data;
			else
				$casi[] = $data;
		}
		$areglo['casi']   = $casi;
		$areglo['itcasi'] = $itcasi;
		return $areglo;
	}
}
