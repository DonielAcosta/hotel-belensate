<?Php
class M_trancerca extends Model {

public function bultos($datos) {
    $cod=$this->db->escape($datos['cod']);
    $bd1=$this->db->query("SELECT codigo FROM pers WHERE uuid='".$datos['uuid']."' && uuid!=''");
    $dt1=$bd1->row_array();

    if ($bd1->num_rows() > 0) {

        $cod_val=substr($cod,2,-8);

        if ($cod_val=='ND' || $cod_val=='NC') {
           
            $this->db->query("UPDATE sfacrep set entregado='".$datos['fecha']."', codigo='".$dt1['codigo']."' WHERE barras=${cod} && entregado IS NULL");
            return 1;
           
        } else {

                    $bd2=$this->db->query("SELECT id, factura, reparto FROM repabulto WHERE CONCAT(sucursal,pedido,bulto)=${cod} && fentrega IS NULL ");
    
                    if ($bd2->num_rows() > 0) {
    
                        foreach ($bd2->result_array() as $datos2) {
                            

                                    $this->db->query("UPDATE repabulto SET fentrega='".$datos['fecha']."', codigo='".$dt1['codigo']."', googlemap='".$datos['location']."' WHERE id='".$datos2['id']."'");
                                    $this->factura($datos2['factura'],$datos['fecha'],$dt1['codigo'],$datos['location'],$datos2['reparto']);
                                    return 1;
                              
                            
                        }
                    } else {return 1;}
    
            } 
        
    } 

}

public function transbordo($datos) {
    $cod=$this->db->escape($datos['cod']);
    
    $bd1=$this->db->query("SELECT codigo FROM pers WHERE uuid='".$datos['uuid']."' && uuid!=''");
    $dt1=$bd1->row_array(); 
    

    if ($bd1->num_rows() > 0) {

        $bd2=$this->db->query("SELECT id FROM repabulto WHERE CONCAT(sucursal,pedido,bulto)=${cod}");

        if ($bd2->num_rows() > 0) {

            foreach ($bd2->result_array() as $datos2) {
                
               

                     $this->db->query("UPDATE repabulto set transbordo='".$datos['fecha']."', codigotras='".$dt1['codigo']."' WHERE id='".$datos2['id']."' ");
                     return 1;
                     
                   
             
            }
        } else {return 1;}        

    }

}

public function uuid($data) {


        $bd1=$this->db->query("SELECT uuid FROM pers WHERE cedula='".$data['cedula']."' && (uuid is NULL && uuid!='')");
        $dt1=$bd1->row_array();

    if ($bd1->num_rows() > 0) {
    
        $this->db->query("UPDATE pers SET uuid='".$data['uuid']."' WHERE cedula='".$data['cedula']."'");
        return 1;
    } else { return 3;}

    }

public function factura($a, $b, $c, $d, $f) {
    
    $bd=$this->db->query("SELECT COUNT(factura) as total FROM repabulto WHERE factura='$a'");
    $dt=$bd->row_array();
    $bd2=$this->db->query("SELECT COUNT(factura) as total2 FROM repabulto WHERE factura='$a' && fentrega IS NOT NULL");
    $dt2=$bd2->row_array();

    if ($dt['total']==$dt2['total2']) {
        $this->db->query("UPDATE sfacrep SET entregado='$b', codigo='$c' WHERE numero='$a' && entregado IS NULL");
        $this->db->query("UPDATE encom SET entregado='$b', codigo='$c', googlemap='$d' WHERE id='$a'");
    }

}

public function log($datos) {
    $cod=$this->db->escape($datos['cod']);
    $bd1=$this->db->query("SELECT codigo FROM pers WHERE uuid='".$datos['uuid']."'");
        $dt1=$bd1->row_array();

    $this->db->query("INSERT INTO logentrega (codigo, cod, fecha, googlemap, estampa) VALUES('".$dt1['codigo']."',${cod},'".$datos['fecha']."','".$datos['location']."', now())");

}


//para el controller rudt
public function regrev1($a){

    $bd=$this->db->query("INSERT INTO rudt (numero, cichofer, flota, fecha, hora, usuario, observ) values ('".$a['num']."','".$a['cedula']."','".$a['flota']."', '".$a['fecha']."','".$a['hora']."','".$a['user']."','".$a['observ']."')");

    return $bd;

}

//para el controller rudt
public function regrev2($datos){

    $bd=$this->db->query("INSERT INTO itrudt (numero, idpudt, condi, fecha) values ('".$datos['num']."','".$datos['id']."','".$datos['condi']."', now())");

    return $bd;

}

public function ordenretiro($datos) {

    $bd=$this->db->query("UPDATE encom SET entregado=now(), codigo='".$datos['user']."', googlemap='".$datos['google']."' WHERE id='".$datos['id']."'");

    return $bd;

}



}