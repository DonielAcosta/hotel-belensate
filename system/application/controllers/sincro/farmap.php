<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3


   Lee la data de farmapatria  
*/
class Farmap extends Controller {

	function __construt(){
		parent::__construct();
		$this->load->library('rapyd');
	}

	function index(){

	}

	// Lee un archivo de inventario json
	function leeinv($archivo){
		$path = './uploads/farmap/inventario/';
		echo 'Archivo = '.$archivo."\n";
		$contenido = file_get_contents($path.$archivo);
		$json_inv  = json_decode($contenido, true); 
		if (empty($json_inv)) echo "Resultado Vacio\n";
		foreach( $json_inv AS $row ){
			$this->db->replace('farmap.fpinv', $row );
		}
	}

	// Lee un archivo de inventario json
	function leeguia($archivo){
		$path = './uploads/farmap/guias/';
		echo 'Archivo = '.$archivo."\n";
		$contenido = file_get_contents($path.$archivo);

		$sep     = "\n";
		$linea   = strtok($contenido, $sep);
		$finhead = true;
		$nroguia = '';
		while ($linea !== false) {
			$linea = str_replace('&nbsp;','',$linea);
			if (trim($linea)=='Producto') $linea = '';
			if (trim($linea)=='Lote') $linea = '';
			if (trim($linea)=='Cant') $linea = '';
			if ($linea != '' ){
				if ($finhead) {
					if (substr($linea,0,8)=='Nro Guia') {
						$data['numero']=trim(str_replace('Nro Guia:','',$linea));
						//Por si esta repetido
						$hay = $this->datasis->dameval('SELECT COUNT(*) FROM farmap.guiasmov WHERE numero='.$this->db->escape($data['numero']));
						if ( $hay > 0 ) break;
					}
					if (substr($linea,0,8)=='Estatus('){
						$data['estatus']=trim(str_replace('Estatus(','',$linea));
						$data['estatus']=str_replace(')','',$data['estatus']);
					}
					if (substr($linea,0,14)=='Fecha de Emisi')
						$data['fecha']=$this->h_to_db(substr(trim(str_replace('Fecha de Emisión:','',$linea)),0,10));
					
					if (substr($linea,0,21)=='Fecha de Vencimiento:')
						$data['vence']=$this->h_to_db(trim(str_replace('Fecha de Vencimiento:','',$linea)));
	
					if (substr($linea,0,11)=='Documentos:') 
						$data['ndoc']=trim(str_replace('Documentos:','',$linea));
	
					if ( trim($linea) == 'Cod. SICM:') {
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['esicm'] = $linea;
						$linea = strtok( $sep );
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['rsicm'] = $linea;
					}
	
					if ( trim($linea) == 'Razón:') {
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['erazon'] = $linea;
						$linea = strtok( $sep );
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['rrazon'] = $linea;
					}
	
					if ( trim($linea) == 'Rif:') {
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['erif'] = $linea;
						$linea = strtok( $sep );
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['rrif'] = $linea;
					}
	
					if ( trim($linea) == 'Tipo:') {
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['etipo'] = $linea;
						$linea = strtok( $sep );
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['rtipo'] = $linea;
					}
	
					if ( trim($linea) == 'Dirección:') {
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['edirecc'] = $linea;
						$linea = strtok( $sep );
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['rdirecc'] = $linea;
					}
	
					if ( trim($linea) == 'Edo/Ciudad:') {
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['eciudad'] = $linea;
						$linea = strtok( $sep );
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['rciudad'] = $linea;
					}
	
					if ( trim($linea) == 'Contacto:') {
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['econt'] = $linea;
						$linea = strtok( $sep );
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['rcont'] = $linea;
					}
	
					if ( trim($linea) == 'Email:') {
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['eemail'] = $linea;
						$linea = strtok( $sep );
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['remail'] = $linea;
					}

					if ( trim($linea) == 'Telefonos:') {
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['etlf'] = $linea;
						$linea = strtok( $sep );
						$linea = strtok( $sep );
						$linea = str_replace('&nbsp;','',$linea);
						$data['rtlf'] = $linea;
					}

					if (substr($linea,0,7)=='Bultos:') 
						$data['bultos'] = trim(str_replace('Bultos:','',$linea));
	
					if (substr($linea,0,10)=='Renglones:') 
						$data['renglones'] = trim(str_replace('Renglones:','',$linea));
	
					if (substr($linea,0,9)=='Unidades:') {
						$data['unidades'] = trim(str_replace('Unidades:','',$linea));
						$this->db->insert('farmap.guiasmov', $data );
						$nroguia = $data['numero'];
						$data    = array();
						$finhead = false;
					}
				} else {
					// Viene el detalle guiasitem
					if (substr($linea,0,7)=='Bultos:') break;

					$data['numero']   = $nroguia;
					$data['descrip']  = $linea;
					$linea = strtok( $sep );
					$linea = str_replace('&nbsp;','',$linea);
					$data['lote']     = $linea;
					$linea = strtok( $sep );
					$linea = str_replace('&nbsp;','',$linea);
					$data['cantidad'] = $linea;
					$this->db->insert('farmap.guiasitem', $data );
					$data    = array();
				}
				//echo $linea."\n";
			}
			$linea = strtok( $sep );
		}
	}

	// Sincroniza con la bd de farmapatria
	function validafp(){
		$this->db->query('UPDATE sinv SET codfp="0"'); 
		$mSQL = '
		UPDATE sinv a 
		JOIN farmap.fpinv b ON a.barras=b.id
		SET a.codfp = b.id WHERE a.barras>0';
		//$this->db->query($mSQL);

		$mSQL = '
			SELECT a.id, a.descrip 
			FROM sinv a JOIN grup b ON a.grupo=b.grupo
			WHERE MID(a.tipo,1,1)="A" AND a.activo = "S" AND b.linea IN ("01","03","05") 
			AND codigofp = "0"
			ORDER BY codigo';
			
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$mSQL = 'SELECT id FROM farmap.fpinv 
				WHERE MATCH (value) AGAINST ('."'".$row->descrip."'".' IN NATURAL LANGUAGE MODE)
				AND id > 0 AND id IS NOT NULL
				LIMIT 1';
				$cb = $this->datasis->dameval($mSQL);
				if ( !empty($cb)){
					$cb = $this->datasis->ascii_us($cb);
					$cb = $this->db->escape($cb);
					$this->db->query("UPDATE sinv SET codigofp=".$cb." WHERE id=".$row->id);
				}
			}
		}

	}




/*
Crear una nueva guia de movilizacion
http://www.sicm.gob.ve/include/ajax_json.php?acc=2&id_destino=4043&bultos=2&documentos=00014392

Respuesta
<script type='text/javascript'>$('#limp_valu').attr('href',$('#limp_valu').attr('href')+'?nroguia=21099835');</script>        <table width="100%" border="0" cellspacing="1" cellpadding="0">
          <tr>
            <td width="33%" align="center" bgcolor="#FFEEEE">Desde el Cod SICM</td>
            <td width="7%" align="center"><strong>=&gt;</strong></td>
            <td width="31%" align="center" bgcolor="#FBEC88">Hasta el Cod SICM</td>
            <td width="29%" align="center" bgcolor="#C4FFC4">Nro Gu&iacute;a
            <input name="id_guia" type="hidden" id="id_guia" value="21099835" />
			</td>
          </tr>
          <tr class="texto18">
            <td align="center" bgcolor="#FFEEEE">3519</td>
            <td align="center">&nbsp;</td>
            <td align="center" bgcolor="#FBEC88">4043</td>
            <td align="center" bgcolor="#C4FFC4">21099835</td>
          </tr>
        </table>
		

Producto 1
http://www.sicm.gob.ve/include/ajax_json.php?acc=4&id_guia=21099537&id_producto=42469&cantidad=10&lote=123&precio=1.000
Respuesta
!El producto se registró con éxito! 

Actualizacion 1
http://www.sicm.gob.ve/include/ajax_json.php?acc=5&id_guia=21099537
Respuesta
    	<table width="100%" border="0" align="center" cellpadding="0" cellspacing="1" id="rs_tabla">
          <tr>
            <td colspan="2" align="left">&nbsp;</td>
            <td colspan="3" align="right"><div id="monitoreo"></div><strong>
            [1]</strong> Renglones <strong>&nbsp;</strong>
			<input name="reglon" type="hidden" id="reglon" value="1" /></td>
          </tr>
          <tr class="t_campos">
            <td width="6%">&nbsp;</td>
            <td>Producto</td>
            <td>Pre</td>
            <td>Lot</td>
            <td width="12%">Can</td>
          </tr>
                  <div id="fila_271967616">
          <tr  id="" clase="filas">
           <td align="center" id="col_271967616"><a  class="delete" href="#"><img src="images/icons/eliminar.png" border="0"  align="absmiddle" alt="Eliminar" title="Eliminar" vspace="3" hspace="5"./></a></td>
            <td>ABACABIR(COMBIVIR) 100MG X100TAB. TAB</td>
            <td align="right">2.000,00&nbsp;&nbsp;</td>
            <td align="center">123654</td>
            <td align="right">10&nbsp;&nbsp;</td>
          </tr>
        </div>
                  <tr>
            <td colspan="5"><hr /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td width="58%" align="left">&nbsp;</td>
            <td width="12%" align="right">&nbsp;</td>
            <td width="12%" align="right"><strong>Total Unidades</strong></td>
            <td align="right"><strong>10</strong>&nbsp;&nbsp;</td>
          </tr>
        </table>
		<script type="text/javascript">
		$('a.delete').click(function(e) {
			var parent = $(this).parent();
			var id_reg =parent.attr('id').replace('col_','');
			if(confirm('Seguro de Eliminar este registro?')){
				$('#monitoreo').load('include/ajax_json.php?acc=6&id_reg='+id_reg, function(){
																		
																		$('#rs_productos').load('include/ajax_json.php?acc=5&id_guia='+$('#id_guia').val());
																		
																							});
			} else {
			return false;
			}
		});
		</script>
    

Producto 2
http://www.sicm.gob.ve/include/ajax_json.php?acc=4&id_guia=21099537&id_producto=29624&cantidad=20&lote=123&precio=2.000

Actualizacion 2
http://www.sicm.gob.ve/include/ajax_json.php?acc=5&id_guia=21099537

Finalizar y cerrar
http://www.sicm.gob.ve/include/ajax_json.php?acc=7&id_guia=21099537
*/

	function h_to_db($date) {
		$date = substr($date, 6, 4).substr($date, 3, 2).substr($date, 0, 2);
		return $date;
	}


}
