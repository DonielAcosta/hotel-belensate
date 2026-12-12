<?Php
class m_asistencia extends Model {

public function asistencia($datos) {

    $bd1=$this->db->query("SELECT codigo, cedula FROM pers WHERE uuid='".$datos['imei']."'");
    $dt1=$bd1->row_array();

    if ($bd1->num_rows() > 0) {

            $bd2=$this->db->query("SELECT hora, tipo FROM cacc WHERE cedula='".$dt1['cedula']."' && fecha=CURDATE()");

            if ($bd2->num_rows()>0) {
                            
                foreach ($bd2->result_array() as $dt2) {

                    if ($datos['tipo']==1 && !($dt2['tipo']==1 && $dt2['hora']>='07:00:00' && $dt2['hora']<='10:00:00') && !($dt2['tipo']==1 && $dt2['hora']>='11:00:00' && $dt2['hora']<='14:00:00')) {
                        $this->db->query("INSERT INTO cacc (codigo, cedula, fecha, hora, tipo) VALUES ('".$dt1['codigo']."','".$dt1['cedula']."','".$datos['fecha']."','".$datos['hora']."','".$datos['tipo']."')");
                        return 1;
                    } elseif($datos['tipo']==2 && !($dt2['tipo']==2 && $dt2['hora']>='11:00:00' && $dt2['hora']<='14:00:00')) {
                        $this->db->query("INSERT INTO cacc (codigo, cedula, fecha, hora, tipo) VALUES ('".$dt1['codigo']."','".$dt1['cedula']."','".$datos['fecha']."','".$datos['hora']."','".$datos['tipo']."')");
                        return 1;
                    } else {
                        return 1;
                    }
                }

            } else {
                $this->db->query("INSERT INTO cacc (codigo, cedula, fecha, hora, tipo) VALUES ('".$dt1['codigo']."','".$dt1['cedula']."','".$datos['fecha']."','".$datos['hora']."','".$datos['tipo']."')");
                return 1;
                }
        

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