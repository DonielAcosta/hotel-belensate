<?php
class mpagos extends Model {
	public function validarpagos() {
		$bd=$this->db->query("
			SELECT id, numero, monto, codbanc, fbanco 
			FROM gecli AS a 
			WHERE NOT EXISTS (
				SELECT NULL 
				FROM becu AS b 
				WHERE b.idgecli=a.id) 
					&& a.status='A'
					&& LENGTH(trim(a.numero))>=4
					&& a.fbanco >= (DATE_ADD(CURDATE(), INTERVAL -3 DAY))
					&& a.fbanco <= CURDATE()
			");
		$rows=0;
		foreach ($bd->result_array() as $dt) {
			$bd_referencia = $this->db->query("SELECT id FROM becu WHERE referencia='".$dt['numero']."'
			 && monto='".$dt['monto']."' 
			 && codbanc='".$dt['codbanc']."' 
			 && fecha >= (DATE_ADD(CURDATE(), INTERVAL -4 DAY))
			 && fecha <= CURDATE()
			 && (idgecli IS NULL OR idgecli=0) ");
			if ($bd_referencia->num_rows() > 0){
				$dt_referencia = $bd_referencia->row_array();
				if (isset($dt_referencia)) { 
					$bd_valrepetidos=$this->db->query("SELECT id FROM becu WHERE idgecli='".$dt['id']."'");
					if ($bd_valrepetidos->num_rows() == 0) { 
						$rows++; 
						$this->db->query("UPDATE becu SET idgecli='".$dt['id']."' WHERE id='".$dt_referencia['id']."'"); 
					}
				}
			}

			$bd_transaccion=$this->db->query("SELECT id FROM becu WHERE descrip LIKE '%".$dt['numero']."%' 
			&& monto='".$dt['monto']."' 
			&& codbanc='".$dt['codbanc']."'
			&& fecha >= (DATE_ADD(CURDATE(), INTERVAL -4 DAY))
			&& fecha <= CURDATE()
			&& (idgecli IS NULL OR idgecli=0) ");
			if ($bd_transaccion->num_rows() > 0){
				$dt_transaccion=$bd_transaccion->row_array();
				if (isset($dt_transaccion)) { 
					$bd_valrepetidos=$this->db->query("SELECT NULL FROM becu WHERE idgecli='".$dt['id']."'");
					if ($bd_valrepetidos->num_rows() == 0) { 
						$rows++; 
						$this->db->query("UPDATE becu SET idgecli='".$dt['id']."' WHERE id='".$dt_transaccion['id']."'"); 
					}
				}
			}
			
			$bd_montofech=$this->db->query("SELECT id FROM becu WHERE monto='".$dt['monto']."' 
			&& codbanc='".$dt['codbanc']."' 
			&& fecha='".$dt['fbanco']."' 
			&& (idgecli IS NULL OR idgecli=0) ");
			if ($bd_montofech->num_rows() > 0){
				$dt_montofecha=$bd_montofech->row_array();
				if (isset($dt_montofecha)) { 
					$bd_valrepetidos=$this->db->query("SELECT NULL FROM becu WHERE idgecli='".$dt['id']."'");
					if ($bd_valrepetidos->num_rows() == 0) { 
						$rows++; 
						$this->db->query("UPDATE becu SET idgecli='".$dt['id']."' WHERE id='".$dt_montofecha['id']."'"); 
					}
				}
			}

			$bd_montobanc=$this->db->query("SELECT id FROM becu WHERE monto='".$dt['monto']."' 
			&& codbanc='".$dt['codbanc']."' 
			&& fecha >= (DATE_ADD(CURDATE(), INTERVAL -4 DAY))
			&& fecha <= CURDATE()
			&& (idgecli IS NULL OR idgecli=0) ");
			if ($bd_montobanc->num_rows() > 0){
				$dt_montobanc=$bd_montobanc->row_array();
				if (isset($dt_montobanc)) { 
					$bd_valrepetidos=$this->db->query("SELECT NULL FROM becu WHERE idgecli='".$dt['id']."'");
					if ($bd_valrepetidos->num_rows() == 0) { 
						$rows++; 
						$this->db->query("UPDATE becu SET idgecli='".$dt['id']."' WHERE id='".$dt_montobanc['id']."'"); 
					}
				}
			}
		}
		return $rows;
	}

	public function asistencia($datos) {
		$bd1=$this->db->query("SELECT codigo, cedula FROM pers WHERE uuid='".$datos['imei']."'");
		$dt1=$bd1->row_array();
		if ($bd1->num_rows() > 0) {
			$this->db->query("INSERT INTO cacc (codigo, cedula, fecha, hora, tipo) VALUES ('".$dt1['codigo']."','".$dt1['cedula']."','".$datos['fecha']."','".$datos['hora']."','".$datos['tipo']."')");
			return 1;
		}
	}

	public function imei($datos) {
		$bd1=$this->db->query("SELECT uuid FROM pers WHERE cedula='".$datos['cedula']."'");
		$dt1=$bd1->row_array();
		if ($dt1['uuid']=='NULL' || $dt1['uuid']=='') {
			$this->db->query("UPDATE pers SET uuid='".$datos['imei']."' WHERE cedula='".$datos['cedula']."'");
			return 1;
		} 
	}
}