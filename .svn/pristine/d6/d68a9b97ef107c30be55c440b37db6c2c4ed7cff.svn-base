<?Php
class m_reporteasist extends Model {

    public function reporte() {

            $bd1= $bd=$this->db->query("SELECT DISTINCT a.cedula, CONCAT (b.nombre,' ',b.apellido) nombre  
            FROM cacc AS a JOIN pers AS b ON a.cedula=b.cedula
            WHERE a.fecha=curdate()");

            $html='';

            $html.='

            <table class="w3-table-all w3-hoverable w3-centered">
            <tr>
            <th>Cedula</th>
            <th>Nombre</th>
            <th>Retardo</th>
            <th>Descanso</th>
            </tr>	
            ';

            foreach ($bd1->result_array() as $dt1) {
            
                $bd2=$this->db->query("SELECT fecha, hora, codigo FROM cacc WHERE cedula='".$dt1['cedula']."' && fecha=curdate() && tipo='1'");
                $retardo=0;
                $descanso=0;

                foreach ($bd2->result_array() as $dt2) {


                        if ($dt2['hora']>'08:30:00' && $dt2['hora']<='10:00:00') {     
                            $a = strtotime($dt2['hora']);
                            $b = strtotime("08:30:00");
                            $eretardo=round(abs($a - $b) / 60);
                            $retardo+=$eretardo;
                        } 

                        if ($dt2['hora']>'10:00:00') {
                        
                            $bd3=$this->db->query('SELECT hora FROM cacc WHERE cedula="'.$dt1['cedula'].'" && fecha="'.$dt2['fecha'].'" && tipo="2"');
                        
                            foreach ($bd3->result_array() as $dt3) {

                                if ($dt2['hora']>$dt3['hora']) {
                                    $a = strtotime($dt2['hora']);
                                    $b = strtotime($dt3['hora']);
                                    $dretardo=round(abs($a - $b) / 60);
                                    $descanso += $dretardo; 
                                }

                            }
                        
                        } 

                    

                }


                $this->db->query("INSERT INTO cacctop (codigo,nacional,cedula,fecha,retardo,descanso) VALUES ('".$dt2['codigo']."','V','".$dt1['cedula']."',curdate(),'$retardo','$descanso')");

            }


    }

}