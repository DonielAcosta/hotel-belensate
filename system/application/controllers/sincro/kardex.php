<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3


   Lee la data de farmapatria  
*/
class Kardex extends Controller {

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
	}

	function index(){

	}

	// Lee un archivo de inventario json
	function calcoinv(){
		$mSQL  = 'SELECT codigo FROM sinv WHERE MID(tipo,1,1)="A" ORDER BY codigo'; // AND codigo="160040"';
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() AS $sinv){
				echo $sinv->codigo.' ';
				$codigo = $this->db->escape($sinv->codigo);
				$mSQL   = '
				SELECT a.* 
				FROM costos a 
				JOIN sinv        AS b ON a.codigo=b.codigo
				JOIN costosprece AS c ON a.origen=c.origen
				WHERE a.codigo='.$codigo.' ORDER BY a.ubica,a.fecha, c.orden ';
				$query1 = $this->db->query($mSQL);
				if($query1->num_rows() > 0){
					$salcant  = 0;
					$saldo    = 0;
					$salventa = 0;
					$ubica    = 'XXYYXXYYXX';
					$aprome   = 0;
					$asalcant = 0;
					foreach($query1->result() AS $costo){
						$fecha     = $costo->fecha;
						$origen    = $costo->origen;
						$cantidad  = $costo->cantidad;
						$monto     = $costo->monto;
						$promedio  = $costo->promedio;
						$anteri    = $costo->anteri;
						$venta     = $costo->venta;
						$contado   = $costo->contado;
						$cunitario = $costo->cunitario;
						$ucompra   = $costo->fecha;

						if ( $ubica <> $costo->ubica ){
							$ubica    = $costo->ubica;
							$salcant  = 0;
							$saldo    = 0;
							$prome    = 0;
							$salventa = 0;
							$upcompra = 0;
						}

						if ( $cantidad==0 && $monto <> 0 ){
							$monto = 0;
							$mSQL = "UPDATE costos SET monto=0 WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
							$this->db->query($mSQL);
						}
						
						//**** TRANSFERENCIAS ****
						if ( $origen == '0F' || $origen == '1T'){
							if ( $upcompra > 0){
								$mSQL = "UPDATE costos SET promedio=".$upcompra.", cunitario=".$upcompra." WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
								$this->db->query($mSQL);
								$promedio = $upcompra;
							}else{
								if ( $aprome > 0){
									$mSQL = "UPDATE costos SET promedio=".$aprome.", cunitario=".$aprome." WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
									$this->db->query($mSQL);
									//if($fecha=='2018-12-31') echo "\n IF=".$aprome."\n".$mSQL;
								} else {
									$mSQL = "SELECT promedio FROM costos WHERE fecha<='".$fecha."' AND codigo=".$codigo."  AND promedio > 0 ORDER BY fecha DESC LIMIT 1";
									$prec = $this->datasis->dameval($mSQL);
									if( abs($prec) > 0){
										$mSQL = "UPDATE costos SET promedio=".$prec." WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
										$this->db->query($mSQL);
										$promedio = $prec;
									}
								}
							}
						}

						//**** COMPRAS ****
						if ( $origen == '2C' ){
							// Revisa si el promedio coincide
							$mSQL = "UPDATE costos SET promedio=monto/cantidad, cunitario=monto/cantidad WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
							$this->db->query($mSQL);
							$promedio = $monto/$cantidad;
							$upcompra  = $promedio;
						}

						//**** VENTAS ****
						if ( $origen == '3I' || $origen == '3D' ){
							if ( $upcompra > 0 && $upcompra<>$promedio ){
								$mSQL = "UPDATE costos SET monto=".$upcompra."*cantidad, promedio=".$upcompra.", cunitario=".$upcompra." WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
								$this->db->query($mSQL);
								$promedio = $upcompra;
							}else{
								if( $origen == '3D' ) {
									if (  abs(round($monto/$cantidad,3) - $promedio) > 0.1 ){
										$mSQL = "SELECT -SUM(monto)*0.7 monto FROM vieite WHERE fecha='".$fecha."' AND codigo=".$codigo."  AND almacen='".$ubica."'";
										$prec = $this->datasis->dameval($mSQL);
										if( abs($prec) > 0){
											$mSQL = "UPDATE costos SET monto=".$prec.", promedio=".$prec."/cantidad, cunitario=".$prec."/cantidad WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
											$this->db->query($mSQL);
											$promedio  = $prec/$cantidad;
											$cunitario = $promedio;
											$monto     = $prec;
										}
									}
								} else {
									if ( abs($monto) > $venta ){
										$mSQL = "
											SELECT SUM(a.cana*a.costo*IF(b.tipo_doc='F',-1,1)) monto 
											FROM sitems a
											JOIN sfac   b ON a.transac = b.transac
											WHERE b.fecha='".$fecha."' AND a.codigoa=".$codigo."  AND b.almacen='".$ubica."'";
										$prec = $this->datasis->dameval($mSQL);
										if( abs($prec) > 0){
											$mSQL = "UPDATE costos SET monto=".$prec.", promedio=".$prec."/cantidad, cunitario=".$prec."/cantidad WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
											$this->db->query($mSQL);
											$promedio  = $prec/$cantidad;
											$cunitario = $promedio;
											$monto     = $prec;
										}
									}
								}
							}
						}

						//**** NOTAS DE ENTREGA ****
						if ( $origen == '4N' ){
							$mSQL = "UPDATE costos SET promedio=".$aprome.", cunitario=".$aprome." WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
							$this->db->query($mSQL);
						}

						//**** AJUSTES ****
						if ( $origen == '5C' ){
							$mSQL = "UPDATE costos SET promedio=".$aprome.", cunitario=".$aprome." WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
							$this->db->query($mSQL);
						}

						//**** CONVERSIONES ****
						if ( $origen == '6C' ){
							if ( $aprome > 0){
								$mSQL = "UPDATE costos SET promedio=".$aprome.", cunitario=".$aprome." WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
								$this->db->query($mSQL);
							}
						}

						//**** CHECK POINT ****
						if ( $origen == 'CP' ){
							$mSQL = "UPDATE costos SET promedio=".$aprome.", cunitario=".$aprome." WHERE fecha='".$fecha."' AND codigo=".$codigo." AND origen='".$origen."' AND ubica='".$ubica."'";
							$this->db->query($mSQL);
						}
						$aprome   = $promedio;
						$asalcant = $salcant;
					}
				}
			}
		}
	}


	// Lee un archivo de inventario json
	function leeguia($archivo){

	}

	function h_to_db($date) {
		$date = substr($date, 6, 4).substr($date, 3, 2).substr($date, 0, 2);
		return $date;
	}


}
