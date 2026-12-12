<?php 
class M_cliente_movil extends Model {

	function __construct(){
		parent::__construct();
	}

    public function login($data) {
        $user=substr($data['user'],1);
        $bd=$this->db->query("SELECT a.nombre FROM scli as a JOIN scliuser as b ON a.cliente=b.cliente WHERE b.cliente='$user' AND b.clave='".$data['pass']."' AND b.web='S' ");
        $dt=$bd->row_array();
        if ($bd->num_rows() > 0) {
            
            $resp=array(
                "rows" => 1,
                "codigo" => $user,
                "nombre" => $dt['nombre']
            );
            
            return $resp;
        } else {
			$bd=$this->db->query("SELECT us_nombre, us_codigo FROM usuario WHERE us_codigo='".$data['user']."' AND us_clave='".$data['pass']."' AND activo='S'");
       		 $dt=$bd->row_array();
			if ($bd->num_rows() > 0) {
				
				$resp=array(
					"rows" => 1,
					"codigo" => $dt['us_codigo'],
					"nombre" => $dt['us_nombre']
				);
				
				return $resp;
			} else {
				$resp=array(
					"rows" => 2
				);
				return $resp;
			}
		}

    }

	public function loginprov($data) {
        	
			$bd=$this->db->query("SELECT us_nombre, us_codigo, vendedor FROM usuario WHERE us_codigo='".$data['user']."' AND us_clave='".$data['pass']."' AND activo='S'");
       		 $dt=$bd->row();
			if ($bd->num_rows() > 0) {
				$lab=$this->db->query("SELECT cliente FROM vend WHERE vendedor='$dt->vendedor'")->row();
				$resp=array(
					"rows" => 1,
					"codigo" => $dt->us_codigo,
					"nombre" => $dt->us_nombre,
					"lab" => $lab->cliente
				);
				
				return $resp;
			} else {
				$resp=array(
					"rows" => 2
				);
				return $resp;
			}


    }

	public function codlab($a) {
		$bd=$this->db->query("SELECT proveed FROM sprv WHERE nombre='$a'")->row();
		return $bd->proveed;
	}

	public function filters(){
		$bd=$this->db->query("SELECT DISTINCT grupo as cod_tipo, nom_grup as tipo FROM grup ORDER BY nom_grup")->result();
		$bd1=$this->db->query("SELECT b.nombre FROM sinv AS a JOIN sprv AS b ON (a.prov1=b.proveed || a.prov2=b.proveed || a.prov3=b.proveed)
		GROUP BY b.nombre")->result();
		$bd2=$this->db->query("SELECT a.proveed, a.dcredito  FROM sprv AS a GROUP BY a.dcredito;")->result();
		$bd3=$this->db->query("SELECT DISTINCT descrip FROM sc_pactivo ORDER BY descrip")->result();
		$bd4=$this->db->query("SELECT DISTINCT marca FROM sinv ORDER BY marca")->result();

		$html='<td>
		<select class="w3-select" id="id_tipo" name="id_tipo" onchange="limpiar();search_med()" required>
			<option value="" disabled selected>Todo</option>
			<option value="">Todo</option>
			<option value="zonag">OFERTAS!!!</option>
			'; foreach($bd as $dt) { 
				$html.='<option value="'.$dt->cod_tipo.'">'.$dt->tipo.'</option>';
			} $html.='
		</select>
	</td>
	<td>
		<select class="w3-select" id="dcredito" name="dcredito" onchange="limpiar();search_med()" required>
			<option value="" disabled selected>Dias</option>
			<option value="">Todos</option>
			'; foreach($bd2 as $dt2) { 
				$html.='<option value="'.$dt2->proveed.'">'.$dt2->dcredito.'</option>';
			} $html.='
		</select>
	</td>
	<td>
		<input type="text" id="lab" class="w3-input2" onchange="search_med();" value="" placeholder="Laboratorio..." list="listlab">
		<datalist id="listlab">
		'; foreach($bd1 as $dt1) { 
			$html.='<option value="'.$dt1->nombre.'">'.$dt1->nombre.'</option>';
		} $html.='
		</datalist></td>
	<td>
		<input type="text" id="id_marca" class="w3-input2" onchange="search_med();" value="" placeholder="Marca..." list="listmarca">
		<datalist id="listmarca">
		'; foreach($bd4 as $dt4) {
			$html.='<option value="'.$dt4->nombre.'">'.$dt4->nombre.'</option>';
		} $html.='
		</datalist></td>
	<td><input type="text" id="id_cpactivo" class="w3-input2" onchange="search_med();" value="" placeholder="Principio Activo..." list="pactivo">
		<datalist id="pactivo">
		'; foreach($bd3 as $dt3) { 
			$html.='<option value="'.$dt3->descrip.'">'.$dt3->descrip.'</option>';
		} $html.='
		</datalist>
	</td>';

	return $html;
	}

	public function filtersprov(){
		$bd=$this->db->query("SELECT DISTINCT grupo as cod_tipo, nom_grup as tipo FROM grup ORDER BY nom_grup")->result();
		$bd1=$this->db->query("SELECT b.nombre FROM sinv AS a JOIN sprv AS b ON (a.prov1=b.proveed || a.prov2=b.proveed || a.prov3=b.proveed)
		GROUP BY b.nombre")->result();
		$bd2=$this->db->query("SELECT a.proveed, a.dcredito  FROM sprv AS a GROUP BY a.dcredito;")->result();
		$bd3=$this->db->query("SELECT DISTINCT descrip FROM sc_pactivo ORDER BY descrip")->result();
		$bd4=$this->db->query("SELECT DISTINCT marca FROM sinv ORDER BY marca")->result();

		$html='<td>
		<select class="w3-select" id="id_tipo" name="id_tipo" onchange="limpiar();search_med()" required>
			<option value="" disabled selected>Todo</option>
			<option value="">Todo</option>
			<option value="zonag">OFERTAS!!!</option>
			'; foreach($bd as $dt) { 
				$html.='<option value="'.$dt->cod_tipo.'">'.$dt->tipo.'</option>';
			} $html.='
		</select>
	</td>
	<td>
		<select class="w3-select" id="dcredito" name="dcredito" onchange="limpiar();search_med()" required>
			<option value="" disabled selected>Dias</option>
			<option value="">Todos</option>
			'; foreach($bd2 as $dt2) { 
				$html.='<option value="'.$dt2->proveed.'">'.$dt2->dcredito.'</option>';
			} $html.='
		</select>
	</td>
	<td><input type="text" id="id_cpactivo" class="w3-input2" onchange="search_med();" value="" placeholder="Principio Activo..." list="pactivo">
		<datalist id="pactivo">
		'; foreach($bd3 as $dt3) { 
			$html.='<option value="'.$dt3->descrip.'">'.$dt3->descrip.'</option>';
		} $html.='
		</datalist>
	</td>';

	return $html;
	}

    public function facturas($data){
        $this->load->library('rapyd');
		$cod_cli=$data['user'];
		$saldoe = 0;
		$salida = ""; 
		
		$scli = $this->datasis->damerow("SELECT * FROM scli WHERE cliente='$cod_cli'");
		

		$td1 = "<table class=\"w3-table-all w3-hoverable w3-tiny\" id=\"table\">\n";

		$mSQL = "
		SELECT a.cod_cli, a.tipo_doc, a.fecha, a.transac, a.monto, a.impuesto, a.numero, a.vence, 
			   a.abonos, b.cliente, b.nombre, DATEDIFF(CURDATE(),a.vence) AS dv, b.rifci, a.id,
			   (monto)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS monto2, (a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldo, (a.montod-a.abonosd)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldod,
			   (a.vence < curdate())*(a.tipo_doc IN ('FC','ND')) vencida, DATEDIFF( curdate(),a.vence) dias, a.transac, c.entregado
		FROM      smov  a 
		JOIN      scli  b ON a.cod_cli=b.cliente 
		LEFT JOIN sfac  c ON a.transac = c.transac AND a.numero = c.numero
		WHERE a.abonos<>a.monto AND a.tipo_doc IN ('AN','FC','ND','GI','NC') AND b.cliente='$cod_cli'
		ORDER BY b.nombre, a.cod_cli, a.fecha, a.transac";

		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= '<caption class="w3-drogriso w3-large">EFECTOS POR PAGAR</caption>';
			$salida .= "
			<tr class=\"w3-drogriso\">
				<td align='center'>N&uacute;mero</td>
				<td align='center'>Vence</td>
				<td align='center'>Dias</td>
				<td align='center'>Monto</td>
				<td align='center'>Iva</td>
				<td align='center'>Aplicado</td>
				<td align='center'>Saldo</td>
				<td align='center'>Actualizado</td>
				<td align='center'>Saldo $</td>
			</tr>";

			$saldot  = 0;  // Saldo Total
			$saldotd  = 0;  // Saldo Total en Dolares
			$saldoi  = 0;  // Saldo Impuesto
			$saldos  = 0;  // Saldo sub total
			$saldoa  = 0;  // Saldo abonado
			$saldoad  = 0;  // Saldo abonado Dolar
			$saldov  = 0;  // Saldo Vencido
			$saldovd = 0;  // Saldo Vencido en $
			$facvea  = 0;  // Saldo de anticipos o NC por aplicar
			$sactua  = 0;  // Saldo Actualizado al cambio
			$vencida = 0;

			$cout=0;
			foreach ($query->result_array() as $row){
				$titu   = 'Factura no Vencida ';
				$actual = $this->datasis->saldocli($row['id']);
				$emidolar = $this->datasis->tasafecha($row['fecha']);
				$cout++;
				$tipo_doc='tipo_doc'.$cout.'';
				$numero='numero'.$cout.'';
				$monto='monto'.$cout.'';
				$dolar='dolar'.$cout.'';

				if($row['tipo_doc'] <> 'FC' ){  //Verde
					$color   = "#04F1C3";
					$color1  = "#10C29F";
					$saldoe += $row['saldo'];
					$titu    = 'Otros movimientos ';
				}

				$salida .= '<tr>'."\n";

				$sfacid = $this->datasis->dameval('SELECT id FROM sfac WHERE transac="'.$row['transac'].'"');
				$salida.='<input type="hidden" value="'.$row['tipo_doc'].'" name="tipo_doc">';
				$salida.='<input type="hidden" value="'.$row['numero'].'" name="numero">';
				$salida.='<input type="hidden" value="'.round($row['saldo'],2).'" name="monto">';
				$salida.='<input type="hidden" value="'.number_format(($row['saldo']/$emidolar),'2','.','').'" name="dolar">';
				$salida .= '<td class="w3-text-black w3-center">'.$row['tipo_doc'].$row['numero'].' <input type="checkbox" id="btn_fac" onclick="aggfac();" name="check" value="s"></td>'."\n";
				$salida .= '<td class="w3-text-black" align="center">'.dbdate_to_human($row['vence']).'</td>'."\n";
				$salida .= '<td class="w3-text-black" align="center">'.$row['dias'].'</td>'."\n";
				$salida .= '<td class="w3-text-black" align=\'right\'><b>'.nformat($row['monto']).'</b></td>'."\n";
				$salida .= '<td class="w3-text-black" align=\'right\' ><b>'.nformat($row['impuesto']).'</b></td>'."\n";
				$salida .= '<td class="w3-text-black" align=\'right\' ><b>'.nformat($row['abonos']).'</b></td>'."\n";
				if ( $row['dias'] >= 0 ){
					$salida .= '<td class="w3-text-black" align=\'right\' style="background-color:#FF0000;color:#FFFFFF;"><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td class="w3-text-black" align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td class="w3-text-black" align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";
				} else {
					$salida .= '<td class="w3-text-black" align=\'right\' ><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td class="w3-text-black" align=\'right\' ><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td class="w3-text-black" align=\'right\' ><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";


				}


				$salida .= '</tr>'."\n";
				$saldot  += $row['saldo'];
				$saldotd  += $row['saldo']/$emidolar;
				$saldoi  += $row['impuesto'];
				$sactua  += $actual;
				
				$vencida += $row['vencida'];
				if ( $row['vencida'] == 1) {
					$saldov += $row['saldo']; 
					$saldovd += $row['saldo']/$emidolar;
				}
				if ($row['tipo_doc']=='AN' || $row['tipo_doc'] == 'NC') {
					$saldoa += $row['saldo']; 
					$saldoad += $row['saldo']/$emidolar;
				}
				
			}
			if ( $saldot > 0 ){
				if( $scli['tiva'] == 'E' ){
					$salida .= '<tr class="w3-drogriso">'."\n";
					$salida .= '
					<td  colspan="3">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Disponible: '.nformat($scli['limite']-$saldot).'</td>
					<td colspan="3"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td              ><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3" ><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				} else {
					$salida .= '<tr class="w3-drogriso">'."\n";
					$salida .= '
					<td colspan="3">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Cred. Disponible: <b>'.nformat($scli['limite']-$saldot).'</b></td>
					<td colspan="3"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3"><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				}
			}
			$salida .= '</table>'."\n";

			
		} else {
			$salida .= '<b><p class="w3-text-white">No hay efectos que mostrar</p></b>';
		}
		$salida .= "\n";
		
		return $salida;
	}

	public function regpagado($data,$b){
		$user=$data['user'];
		$id=$this->db->query("SELECT id FROM scli WHERE cliente='$user'")->row();
		if($b=='bs'){ $totd=0; $totbs=$data['tot']; } else {  $totd=$data['tot']; $totbs=0; } 
		
		$datos = array(
			'cliente'  => $id->id,
			'descrip'  => $data['descrip'],
			'bancocli' => $data['bancocli'],
			'codbanc'  => $data['codbanc'],
			'monto'    => $totbs,
			'numero'   => $data['numero'],
			'fbanco'   => $data['fbanco'],
			'mdolar'   => $totd,
			'status'   => 'A',
			'usuario' => 'TWEB '.$data['usuario'].''
		 );
		 $did=$this->db->query("SELECT max(id) id FROM wecli")->row(); $id=0; $id=$did->id+1;
		 $this->db->insert('wecli', $datos);
		 if($this->db->affected_rows()>0) {
			 $tipfac=$data['tipfac'];  $fac=$data['fac'];  $monto=$data['mfac'];
			 $this->rvend(''.$data['usuario'].'',''.$user.'','PAGO',''.$data['google'].'',date('Y-m-d H:i:s'));
			$row=count($fac);
			for($i=0;$i<$row;$i++) {
				$tasa=$this->db->query("SELECT oficial FROM monecam b WHERE b.fecha IN (SELECT a.fecha FROM sfac a WHERE a.numero LIKE '%$fac[$i]%')")->row();
				if($b=='bs'){ $mdfac=0; $mfac=$monto[$i]; } else {   $mdfac=$monto[$i]; $mfac=$monto[$i]*$tasa->oficial; } 
				$data=array('idwecli'=>$id,'tipo_doc'=>$tipfac[$i],'numero'=>$fac[$i],'preabono'=>$mfac,'dcambio'=>$mdfac);
				$this->db->insert('itwecli',$data);
			}		
		 }
		 return $this->db->affected_rows();
	}

	public function listarpedidos($a){
		$usuario = $this->session->userdata('usuario');
		if($a=='') { $user    = substr($usuario,1); } else { $user=$a; }
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$mSQL="
		SELECT a.id_pedido,b.descrip, a.cod_cli,
		IF(iva!=0,ROUND(b.base1*((iva/100)+1),2),b.base1) precio, 
		IF(iva!=0,ROUND(b.based1*((iva/100)+1),2),b.based1) preciod, b.iva, a.id_pedido, a.cant,
		ROUND(IF(b.iva!=0,((b.base1*((b.iva/100)+1))*a.cant)-ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)-ROUND(IF(a.cant>=b.escala1 && a.cant<b.escala2,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant)-(ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)*(b.pescala1/100)), 2),IF(a.cant>=b.escala2 && a.cant<b.escala3,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant)-(ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)*(b.pescala2/100)), 2),IF(a.cant>=b.escala3,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant)-(ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)*(b.pescala3/100)), 2),0))),2),0),2),(b.base1*a.cant)-ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)-ROUND(IF(a.cant>=b.escala1 && a.cant<b.escala2,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant)-(ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)*(b.pescala1/100)), 2),IF(a.cant>=b.escala2 && a.cant<b.escala3,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant)-(ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)*(b.pescala2/100)), 2),IF(a.cant>=b.escala3,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant)-(ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)*(b.pescala3/100)), 2),0))),2),0),2)), 2) totalbs, 
		ROUND(IF(iva!=0,((b.base1*b.iva)/100)*a.cant,0),2) tivabs,
		ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)-ROUND(IF(a.cant>=b.escala1 && a.cant<b.escala2,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant)-(ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)*(b.pescala1/100)), 2),IF(a.cant>=b.escala2 && a.cant<b.escala3,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant)-(ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)*(b.pescala2/100)), 2),IF(a.cant>=b.escala3,ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant)-(ROUND(IF(b.iva!=0,(b.base1*((b.iva/100)+1))*a.cant,b.base1*a.cant), 2)*(b.pescala3/100)), 2),0))),2),0),2) tdescbs,
		ROUND(IF(b.iva!=0,((b.based1*((b.iva/100)+1))*a.cant)-ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)-ROUND(IF(a.cant>=b.escala1 && a.cant<b.escala2,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant)-(ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)*(b.pescala1/100)), 2),IF(a.cant>=b.escala2 && a.cant<b.escala3,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant)-(ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)*(b.pescala2/100)), 2),IF(a.cant>=b.escala3,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant)-(ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)*(b.pescala3/100)), 2),0))),2),0),2),(b.based1*a.cant)-ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)-ROUND(IF(a.cant>=b.escala1 && a.cant<b.escala2,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant)-(ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)*(b.pescala1/100)), 2),IF(a.cant>=b.escala2 && a.cant<b.escala3,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant)-(ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)*(b.pescala2/100)), 2),IF(a.cant>=b.escala3,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant)-(ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)*(b.pescala3/100)), 2),0))),2),0),2)), 2) totald, 
		ROUND(IF(iva!=0,((b.based1*b.iva)/100)*a.cant,0),2) tivad,
		ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)-ROUND(IF(a.cant>=b.escala1 && a.cant<b.escala2,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant)-(ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)*(b.pescala1/100)), 2),IF(a.cant>=b.escala2 && a.cant<b.escala3,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant)-(ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)*(b.pescala2/100)), 2),IF(a.cant>=b.escala3,ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant)-(ROUND(IF(b.iva!=0,(b.based1*((b.iva/100)+1))*a.cant,b.based1*a.cant), 2)*(b.pescala3/100)), 2),0))),2),0),2) tdescd,
		ROUND(b.base1*a.cant,2) bssiniva, ROUND(b.based1*a.cant,2) dsiniva,
		IF(c.mmargen>0,ROUND((c.mmargen/100)*(b.base1*a.cant),2),'0.00') dvipbs
		FROM tem_pedido AS a 
		JOIN sinv AS b ON b.codigo=a.id_med
		JOIN scli AS c ON c.cliente=a.cod_cli 
		WHERE a.cod_cli='$cod_cli' 
		ORDER BY b.descrip
		";
		$bd=$this->db->query($mSQL);
		
		return $bd->result();
	}

	public function totalmed($data){
		$codprp=$this->datasis->dameval("SELECT id FROM sc_pactivo WHERE descrip='".$data['id_cpactivo']."'");
		if (($data['id_marca']=='') AND ($data['id_cpactivo']=='') AND ($data['like_med']=='') AND ($data['id_tipo']=='') && ($data['lab']=='')) {
			$search='';
		}elseif (($data['id_marca']=='') AND ($data['id_cpactivo']=='') && ($data['lab']=='')) {
			if ($data['id_tipo']=='') {
				$search="AND a.descrip LIKE '%".$data['like_med']."%'";
			} elseif ($data['like_med']=='') {
				$search="AND a.grupo='".$data['id_tipo']."'";
			}else {
				$search="AND a.grupo='".$data['id_tipo']."' AND a.descrip LIKE '%".$data['like_med']."%'";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_marca']=='') && ($data['lab']=='')) {
			if ($data['id_cpactivo']=='') {
				$search="AND a.descrip LIKE '%".$data['like_med']."%'";
			}else {
				$search="AND a.cpactivo='$codprp' AND a.descrip LIKE '%".$data['like_med']."%'";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_cpactivo']=='') && ($data['lab']=='')) {
			if ($data['id_marca']=='') {
				$search="AND a.descrip LIKE '%".$data['like_med']."%'";
			}else {
				$search="AND a.marca='".$data['id_marca']."' AND a.descrip LIKE '%".$data['like_med']."%'";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_cpactivo']=='') && ($data['id_marca']=='')) {
			if ($data['lab']=='') {
				$search="AND a.descrip LIKE '%".$data['like_med']."%'";
			}else {
				$search="AND (a.prov1='".$data['lab']."' || a.prov2='".$data['lab']."' || a.prov3='".$data['lab']."') AND a.descrip LIKE '%".$data['like_med']."%'";
			}
		}elseif (($data['id_tipo']=='') OR ($data['id_marca']=='') OR ($data['id_cpactivo']=='')) {
			if ($data['id_tipo']=='') {
				if ($data['like_med']=='') {
			$search="AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp'";
				} else {
				$search="AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp' AND a.descrip LIKE '%".$data['like_med']."%'";
				}
			} elseif ($data['id_marca']=='') {
				if ($data['like_med']=='') {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.cpactivo='$codprp'";
				} else {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.cpactivo='$codprp' AND a.descrip LIKE '%".$data['like_med']."%'"; }
			} elseif ($data['id_cpactivo']=='') {
				if ($data['like_med']=='') {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.marca='".$data['id_marca']."'";
				} else {
					$search="AND a.grupo='".$data['id_tipo']."' AND	 a.marca='".$data['id_marca']."' AND a.descrip LIKE '%".$data['like_med']."%'"; 
				}
			}
		} else {
			$search="AND a.grupo='".$data['id_tipo']."' AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp' AND a.descrip LIKE '%".$data['like_med']."%'";
		}

		if ($data['id_tipo']=='zonag') { 
			$mSQL = "
			SELECT COUNT(*) FROM (
				SELECT a.codigo
				FROM sinv as a  
				JOIN datasis.grup     as b ON a.grupo  = b.grupo 
				LEFT JOIN datasis.dpto     as c ON b.depto  = c.depto 
				LEFT JOIN datasis.line     as d ON b.linea  = d.linea 
				LEFT JOIN datasis.sc_pactivo  e ON a.cpactivo=e.id 
				JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001' 
				LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo
				LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001' 
				LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed 
				WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0 )  AND a.activo = 'S'
				&& (a.bonifica>0 || a.bonicant>0 || a.pescala1>0)
				GROUP BY b.orden, b.depto, b.linea, b.grupo, a.codigo 
			) aa
		";
		} 
		elseif($data['id_tipo']=='new') {
			$mSQL = "
		SELECT COUNT(*) FROM (
			SELECT a.codigo
			FROM sinv as a 
			JOIN datasis.grup     as b ON a.grupo  = b.grupo 
			LEFT JOIN datasis.dpto     as c ON b.depto  = c.depto 
			LEFT JOIN datasis.line     as d ON b.linea  = d.linea 
			LEFT JOIN datasis.sc_pactivo  e ON a.cpactivo=e.id 
			JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001' 
			LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo
			LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001' 
			LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed 
			WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0)  AND a.activo = 'S' 
			&& a.fechac>=DATE_ADD(CURDATE(),INTERVAL -3 DAY)
			GROUP BY b.orden, b.depto, b.linea, b.grupo, a.codigo 
		) aa
		";
		} 	elseif($data['dcredito']!='') {
			$mSQL = "
		SELECT COUNT(*) FROM (
			SELECT a.codigo
			FROM sinv as a  
			JOIN datasis.grup     as b ON a.grupo  = b.grupo 
			LEFT JOIN datasis.dpto     as c ON b.depto  = c.depto 
			LEFT JOIN datasis.line     as d ON b.linea  = d.linea 
			LEFT JOIN datasis.sc_pactivo  e ON a.cpactivo=e.id 
			JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001' 
			LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo
			LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001' 
			LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed 
			WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0 )  AND a.activo = 'S'
			&& j.dcredito='".$data['dcredito']."'
			".$search."
			GROUP BY b.orden, b.depto, b.linea, b.grupo, a.codigo 
		) aa
		";
		} 
		else {
			$mSQL = "
			SELECT COUNT(*) FROM (
				SELECT a.codigo
				FROM sinv as a 
				JOIN datasis.grup     as b ON a.grupo  = b.grupo 
				LEFT JOIN datasis.dpto     as c ON b.depto  = c.depto 
				LEFT JOIN datasis.line     as d ON b.linea  = d.linea 
				LEFT JOIN datasis.sc_pactivo  e ON a.cpactivo=e.id 
				JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001' 
				LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo AND i.alma='0001'
				LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001' 
				LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed 
				WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0 )  AND a.activo = 'S'
				".$search."
				GROUP BY b.orden, b.depto, b.linea, b.grupo, a.codigo 
			) aa
		";
		}

		
		return $this->datasis->dameval($mSQL);
	}

	public function mostrarmed($data){
		$codprp=$this->datasis->dameval("SELECT id FROM sc_pactivo WHERE descrip='".$data['id_cpactivo']."'");
		if (($data['id_marca']=='') AND ($data['id_cpactivo']=='') AND ($data['like_med']=='') AND ($data['id_tipo']=='') && ($data['lab']=='')) {
			$search='';
		}elseif (($data['id_marca']=='') AND ($data['id_cpactivo']=='') && ($data['lab']=='')) {
			if ($data['id_tipo']=='') {
				$search="AND a.descrip LIKE '%".$data['like_med']."%'";
			} elseif ($data['like_med']=='') {
				$search="AND a.grupo='".$data['id_tipo']."'";
			}else {
				$search="AND a.grupo='".$data['id_tipo']."' AND a.descrip LIKE '%".$data['like_med']."%'";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_marca']=='') && ($data['lab']=='')) {
			if ($data['id_cpactivo']=='') {
				$search="AND a.descrip LIKE '%".$data['like_med']."%'";
			}else {
				$search="AND a.cpactivo='$codprp' AND a.descrip LIKE '%".$data['like_med']."%'";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_cpactivo']=='') && ($data['lab']=='')) {
			if ($data['id_marca']=='') {
				$search="AND a.descrip LIKE '%".$data['like_med']."%'";
			}else {
				$search="AND a.marca='".$data['id_marca']."' AND a.descrip LIKE '%".$data['like_med']."%'";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_cpactivo']=='') && ($data['id_marca']=='')) {
			if ($data['lab']=='') {
				$search="AND a.descrip LIKE '%".$data['like_med']."%'";
			}else {
				$search="AND (a.prov1='".$data['lab']."' || a.prov2='".$data['lab']."' || a.prov3='".$data['lab']."') AND a.descrip LIKE '%".$data['like_med']."%'";
			}
		}elseif (($data['id_tipo']=='') OR ($data['id_marca']=='') OR ($data['id_cpactivo']=='')) {
			if ($data['id_tipo']=='') {
				if ($data['like_med']=='') {
			$search="AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp'";
				} else {
				$search="AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp' AND a.descrip LIKE '%".$data['like_med']."%'";
				}
			} elseif ($data['id_marca']=='') {
				if ($data['like_med']=='') {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.cpactivo='$codprp'";
				} else {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.cpactivo='$codprp' AND a.descrip LIKE '%".$data['like_med']."%'"; }
			} elseif ($data['id_cpactivo']=='') {
				if ($data['like_med']=='') {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.marca='".$data['id_marca']."'";
				} else {
					$search="AND a.grupo='".$data['id_tipo']."' AND	 a.marca='".$data['id_marca']."' AND a.descrip LIKE '%".$data['like_med']."%'"; 
				}
			}
		} else {
			$search="AND a.grupo='".$data['id_tipo']."' AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp' AND a.descrip LIKE '%".$data['like_med']."%'";
		}
		
		$compag=$data['num_pag'];
		$CantidadMostrar=$data['CantidadMostrar'];

		if ($data['id_tipo']=='zonag') {
			$bd=$this->db->query("
			SELECT a.codigo, a.id, a.descrip, 
			IF(f.existen<=0,0,ROUND(f.existen,0))*if(c.depto IN ('01','02','07', '0A') AND f.existen<1,0,1)  existen, 
			IF(i.existen<=0,0,ROUND(i.existen,0))*if(c.depto IN ('01','02','07', '0A') AND i.existen<1,0,1) exccs, 
			IF(ori.existen<=0,0,ROUND(ori.existen,0))*if(c.depto IN ('01','02','07', '0A') AND ori.existen<1,0,1) exori,  a.grupo, a.marca, a.activo, 
				a.precio1 AS precio, a.iva, a.preciod1 as preciod, 
				b.nom_grup, a.cpactivo, a.fechac, IF(a.pmarcado='S', CONCAT('Bs: ', a.preciomar),' ') preciomar,
				CONCAT(IF( CURDATE()>=a.fdesde AND CURDATE()<=a.fhasta, CONCAT( IF( a.pescala1>0, CONCAT('Desc: ',format(a.pescala1,0),'% X ',format(a.escala1,0)),''), IF( a.bonifica>0 AND a.bonicant>0, CONCAT('Bonif: ',format(a.bonicant,0),'X',format(a.bonifica,0)),'')),'') ) as dias, 
				' ' pedido, ' ' importe, COALESCE(e.descrip,'Z') padesc, b.orden, 
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.precio1*(100-a.pescala1)/100,2),a.precio1) predescu,
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.preciod1*(100-a.pescala1)/100,2),a.preciod1) predescud,
				if(j.codigo='' OR j.codigo IS NULL,'10',j.codigo) credprv 
			FROM sinv as a 
			JOIN datasis.grup     as b ON a.grupo  = b.grupo 
			LEFT JOIN datasis.dpto     as c ON b.depto  = c.depto 
			LEFT JOIN datasis.line     as d ON b.linea  = d.linea 
			LEFT JOIN datasis.sc_pactivo  e ON a.cpactivo=e.id 
			     JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001'  
			LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo AND i.alma='0001'
			LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001'
			LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed 
			WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0 )  AND a.activo = 'S' 
			&& (curdate()>=a.fdesde && curdate()<=a.fhasta)
			&& (a.bonifica>0 || a.bonicant>0 || a.pescala1>0) && a.prov1 NOT IN  ('5698','640','00071','20999','6019','41139','39911','5736','8404','5874','8500','4446','6800','6800','7743','9313','7048','4175','1171')
			GROUP BY b.orden, b.depto, b.linea, b.grupo, a.codigo 
			ORDER BY orden, grupo, descrip LIMIT ".(($compag-1)*$CantidadMostrar)." , ".$CantidadMostrar."
			");
			return $bd->result_array();	
		} elseif($data['id_tipo']=='new') {
			$bd=$this->db->query("
			SELECT a.codigo, a.id, a.descrip, 
			IF(f.existen<=0,0,ROUND(f.existen,0))*if(c.depto IN ('01','02','07', '0A') AND f.existen<1,0,1)  existen, 
			IF(i.existen<=0,0,ROUND(i.existen,0))*if(c.depto IN ('01','02','07', '0A') AND i.existen<1,0,1) exccs, 
			IF(ori.existen<=0,0,ROUND(ori.existen,0))*if(c.depto IN ('01','02','07', '0A') AND ori.existen<1,0,1) exori, a.grupo, a.marca, a.activo, 
				a.precio1 AS precio, a.iva, a.preciod1 as preciod, 
				b.nom_grup, a.cpactivo, a.fechac, IF(a.pmarcado='S', CONCAT('Bs: ', a.preciomar),' ') preciomar,
				IF(DATEDIFF(CURDATE(),a.fechac)<3,'Nuevo!!! ',' ') as dias, 
				' ' pedido, ' ' importe, COALESCE(e.descrip,'Z') padesc, b.orden, 
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.precio1*(100-a.pescala1)/100,2),a.precio1) predescu,
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.preciod1*(100-a.pescala1)/100,2),a.preciod1) predescud,
				if(j.codigo='' OR j.codigo IS NULL,'10',j.codigo) credprv 
			FROM sinv as a  
			JOIN datasis.grup     as b ON a.grupo  = b.grupo 
			LEFT JOIN datasis.dpto     as c ON b.depto  = c.depto 
			LEFT JOIN datasis.line     as d ON b.linea  = d.linea 
			LEFT JOIN datasis.sc_pactivo  e ON a.cpactivo=e.id 
			JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001'  
			LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo AND i.alma='0001'
			LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001'
			LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed 
			WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0 )  AND a.activo = 'S' 
			&& a.fechac>=DATE_ADD(CURDATE(),INTERVAL -3 DAY) && a.prov1 NOT IN  ('5698','640','00071','20999','6019','41139','39911','5736','8404','5874','8500','4446','6800','6800','7743','9313','7048','4175','1171')
			GROUP BY b.orden, b.depto, b.linea, b.grupo, a.codigo 
			ORDER BY orden, grupo, descrip LIMIT ".(($compag-1)*$CantidadMostrar)." , ".$CantidadMostrar."
			");
			return $bd->result_array();	
		} elseif($data['dcredito']!='') {
			$bd=$this->db->query("
			SELECT a.codigo, a.id, a.descrip, 
			IF(f.existen<=0,0,ROUND(f.existen,0))*if(c.depto IN ('01','02','07', '0A') AND f.existen<1,0,1)  existen, 
			IF(i.existen<=0,0,ROUND(i.existen,0))*if(c.depto IN ('01','02','07', '0A') AND i.existen<1,0,1) exccs,  
			IF(ori.existen<=0,0,ROUND(ori.existen,0))*if(c.depto IN ('01','02','07', '0A') AND ori.existen<1,0,1) exori, a.grupo, a.marca, a.activo, 
				a.precio1 AS precio, a.iva, a.preciod1 as preciod, 
				b.nom_grup, a.cpactivo, a.fechac, IF(a.pmarcado='S', CONCAT('Bs: ', a.preciomar),' ') preciomar, 
				CONCAT( IF(DATEDIFF(CURDATE(),a.fechac)<3,'Nuevo!!! ',' '), IF( CURDATE()>=a.fdesde AND CURDATE()<=a.fhasta, CONCAT( IF( a.pescala1>0, CONCAT('Desc: ',format(a.pescala1,0),'% X ',format(a.escala1,0)),''), IF( a.bonifica>0 AND a.bonicant>0, CONCAT('Bonif: ',format(a.bonicant,0),'X',format(a.bonifica,0)),'')),'') ) as dias, 
				' ' pedido, ' ' importe, COALESCE(e.descrip,'Z') padesc, b.orden, 
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.precio1*(100-a.pescala1)/100,2),a.precio1) predescu,
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.preciod1*(100-a.pescala1)/100,2),a.preciod1) predescud,
				if(j.codigo='' OR j.codigo IS NULL,'10',j.codigo) credprv 
			FROM sinv as a 
			JOIN datasis.grup     as b ON a.grupo  = b.grupo 
			LEFT JOIN datasis.dpto     as c ON b.depto  = c.depto 
			LEFT JOIN datasis.line     as d ON b.linea  = d.linea 
			LEFT JOIN datasis.sc_pactivo  e ON a.cpactivo=e.id 
			JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001' 
			LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo AND i.alma='0001'
			LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001'
			LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed 
			WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0 )  AND a.activo = 'S' 
			&& a.prov1 NOT IN  ('5698','640','00071','20999','6019','41139','39911','5736','8404','5874','8500','4446','6800','6800','7743','9313','7048','4175','1171')
			&& j.dcredito='".$data['dcredito']."'
			".$search."
			GROUP BY b.orden, b.depto, b.linea, b.grupo, a.codigo 
			ORDER BY orden, grupo, descrip LIMIT ".(($compag-1)*$CantidadMostrar)." , ".$CantidadMostrar."
			");
			return $bd->result_array();	
		} else {
			
			$bd=$this->db->query("
			SELECT a.codigo, a.id, a.descrip, 
			IF(f.existen<=0,0,ROUND(f.existen,0))*if(c.depto IN ('01','02','07', '0A') AND f.existen<1,0,1)  existen, 
			IF(i.existen<=0,0,ROUND(i.existen,0))*if(c.depto IN ('01','02','07', '0A') AND i.existen<1,0,1) exccs,  
			IF(ori.existen<=0,0,ROUND(ori.existen,0))*if(c.depto IN ('01','02','07', '0A') AND ori.existen<1,0,1) exori, a.grupo, a.marca, a.activo, 
				a.precio1 AS precio, a.iva, a.preciod1 as preciod, 
				b.nom_grup, a.cpactivo, a.fechac, IF(a.pmarcado='S', CONCAT('Bs: ', a.preciomar),' ') preciomar, 
				CONCAT( IF(DATEDIFF(CURDATE(),a.fechac)<3,'Nuevo!!! ',' '), IF( CURDATE()>=a.fdesde AND CURDATE()<=a.fhasta, CONCAT( IF( a.pescala1>0, CONCAT('Desc: ',format(a.pescala1,0),'% X ',format(a.escala1,0)),''), IF( a.bonifica>0 AND a.bonicant>0, CONCAT('Bonif: ',format(a.bonicant,0),'X',format(a.bonifica,0)),'')),'') ) as dias, 
				' ' pedido, ' ' importe, COALESCE(e.descrip,'Z') padesc, b.orden, 
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.precio1*(100-a.pescala1)/100,2),a.precio1) predescu,
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.preciod1*(100-a.pescala1)/100,2),a.preciod1) predescud,
				if(j.codigo='' OR j.codigo IS NULL,'10',j.codigo) credprv 
			FROM sinv as a  
			JOIN datasis.grup     as b ON a.grupo  = b.grupo 
			LEFT JOIN datasis.dpto     as c ON b.depto  = c.depto 
			LEFT JOIN datasis.line     as d ON b.linea  = d.linea 
			LEFT JOIN datasis.sc_pactivo  e ON a.cpactivo=e.id 
			JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001' 
			LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo AND i.alma='0001' 
			LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001' 
			LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed 
			WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0 )  AND a.activo = 'S' 
			&& a.prov1 NOT IN  ('5698','640','00071','20999','6019','41139','39911','5736','8404','5874','8500','4446','6800','6800','7743','9313','7048','4175','1171')
			".$search."
			GROUP BY b.orden, b.depto, b.linea, b.grupo, a.codigo 
			ORDER BY orden, grupo, descrip LIMIT ".(($compag-1)*$CantidadMostrar)." , ".$CantidadMostrar."
			");
			return $bd->result_array();	
		}
	}
	
	public function publicidad($a) {
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente="'.$a.'"');
		$sql=$this->db->query("SELECT zona, socio FROM scli WHERE cliente='$cod_cli'");
		$dtl=$sql->row_array();
		if($sql->num_rows()>0) {
			$bd=$this->db->query("SELECT nom, tip, area FROM imgpublic WHERE (curdate()>=fd && curdate()<=fh) && (codcli='$cod_cli' || socio='".$dtl['socio']."' || zona='".$dtl['zona']."')"); 
			if($bd->num_rows()==0) { 
				$bd=$this->db->query("SELECT nom, tip, area FROM imgpublic WHERE curdate()>=fd && curdate()<=fh");
			 }
		} else {
			$bd=$this->db->query("SELECT nom, tip, area FROM imgpublic WHERE curdate()>=fd && curdate()<=fh");
		}
		$data=array('publicidad'=>$bd->result_array());
		return $data;
	}

	public function historial($a){
		$usuario = $this->session->userdata('usuario');
		if($a=='') { $user    = substr($usuario,1); } else { $user=$a; }
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$bd=$this->db->query("
			SELECT id, fecha, totals, iva, totalg, unidades, numero, status 
			FROM wfac 
			WHERE cod_cli='$cod_cli' 
			ORDER BY fecha DESC LIMIT 10");
		return $bd->result_array();
	}

	public function valnoenvia($a){
		$user=$a['user'];
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$bd=$this->db->query("SELECT status FROM wfac WHERE cod_cli='$cod_cli' AND status='C'");
		return $bd->num_rows();

	}

	public function regpedido($data){

		$user=$data['user'];
		$cli = $this->db->query("SELECT cliente, rifci, nombre, dire11, dire12 FROM scli WHERE cliente='$user'")->row();

		/*$mSQL = "
				SELECT SUM(a.monto-a.abonos) AS saldo 
				FROM smov AS a 
				LEFT JOIN sfac b ON a.transac=b.transac 
				WHERE 
				a.tipo_doc NOT IN ('NC','AB','AN') AND 
				DATE_ADD(a.vence,	INTERVAL 2 DAY)<=CURDATE() AND 
				a.monto>a.abonos AND 
				IF(b.transac IS NULL, 1, if(coalesce(b.entregado,ADDDATE(a.fecha, INTERVAL -2 DAY)) >= b.fecha,1,0 )) 
				AND a.cod_cli='$cli->cliente'
			";

			$vencido = $this->datasis->dameval($mSQL);
			$vencido = floatval($vencido);

		if($vencido==0 || $vencido==null) {*/

		$bd=$this->db->query("SELECT * FROM tem_pedido WHERE cod_cli='$cli->cliente'");
		$hoy=date("Y-m-d");
		$numero=$this->datasis->prox_numero('nwfac');

		$totals=0; $total_cant=0; $totalg=0; $tiva=0; $iva=0; $i=0;

		foreach ($bd->result_array() as $dt){
			$cant=$dt['cant'];
			$cod_med=$dt['id_med'];
			$resp=0;

			$bd_precio=$this->db->query("SELECT descrip,precio1,precio4, base1,preciod1, based1, iva FROM sinv WHERE codigo='$cod_med'");

			foreach ($bd_precio->result() as $dt_precio){
				$base1   = $dt_precio->base1;
				$precio1 = $dt_precio->precio1;
				$precio4 = $dt_precio->precio4;
				$based1  = $dt_precio->based1;
				$preciod1= $dt_precio->preciod1;
				$civa    = $dt_precio->iva;
				$desca=$dt_precio->descrip;
			}
			$tbase1=$base1*$cant;
			if ($civa != '0' ) {
				$tiva = ($base1*0.16)*$cant;
			}
			$tprecio1    = $precio1*$cant;
			$totals     += $tbase1;
			$totalg     += $tprecio1;
			$iva        += $tiva;
			$total_cant += $cant;

			$this->db->query("INSERT INTO itwfac (numa, codigoa, desca, preca, pvp, cana, tota, fecha) VALUES ('$numero','$cod_med','$desca','$precio1','$precio4','$cant','$tprecio1','$hoy')");
			if($this->db->affected_rows()>0) $i++;

		}
		if ($i > 0) {
			if($data['org']>0) { $prom=$data['prom']; $usuario='TWEB '.$data['usuario'].''; 
				$this->rvend($usuario,$cli->cliente,'PEDIDO',$data['google'],date('Y-m-d H:i:s'));
			} else { $prom='MO'; $usuario='TWEB '.$cli->cliente.''; }
			
			$this->db->query("INSERT INTO wfac (numero, fecha, cod_cli, rifci, nombre, direc, dire1, totals, iva, totalg, unidades, status,usuario,promotor,origen) VALUES ('$numero', '$hoy', '$cli->cliente','$cli->rifci', '$cli->nombre', 'n/a', 'n/a','$totals', '$iva','$totalg', '$total_cant','C','$usuario','$prom','MOVIL')");
			if($this->db->affected_rows() > 0) {
				$this->db->query("DELETE FROM tem_pedido WHERE cod_cli='$cli->cliente'");
				return $this->db->affected_rows();
			}
		}

		/*} else {
			$datos=array('tipo'=>'Moroso','cliente'=>$cod_cli,'fecha'=>date('Y-m-d H:i:s'));
			$this->db->insert('avisos',$datos);
		}*/
		
	}

	public function regpedidoprov($data){

		$user=$data['user'];
		$cli = $this->db->query("SELECT cliente, rifci, nombre, dire11, dire12 FROM scli WHERE cliente='$user'")->row();

		/*$mSQL = "
				SELECT SUM(a.monto-a.abonos) AS saldo 
				FROM smov AS a 
				LEFT JOIN sfac b ON a.transac=b.transac 
				WHERE 
				a.tipo_doc NOT IN ('NC','AB','AN') AND 
				DATE_ADD(a.vence,	INTERVAL 2 DAY)<=CURDATE() AND 
				a.monto>a.abonos AND 
				IF(b.transac IS NULL, 1, if(coalesce(b.entregado,ADDDATE(a.fecha, INTERVAL -2 DAY)) >= b.fecha,1,0 )) 
				AND a.cod_cli='$cli->cliente'
			";

			$vencido = $this->datasis->dameval($mSQL);
			$vencido = floatval($vencido);

		if($vencido==0 || $vencido==null) {*/

		$bd=$this->db->query("SELECT * FROM tem_pedido WHERE cod_cli='$cli->cliente'");
		$hoy=date("Y-m-d");
		$numero=$this->datasis->prox_numero('nwfac');

		$totals=0;
		$total_cant=0;
		$totalg=0;
		$tiva=0;
		$iva=0;

		foreach ($bd->result_array() as $dt){
			$cant=$dt['cant'];
			$cod_med=$dt['id_med'];
			$resp=0;

			$bd_precio=$this->db->query("SELECT descrip,precio1,precio4, base1,preciod1, based1, iva FROM sinv WHERE codigo='$cod_med'");

			foreach ($bd_precio->result() as $dt_precio){
				$base1   = $dt_precio->base1;
				$precio1 = $dt_precio->precio1;
				$precio4 = $dt_precio->precio4;
				$based1  = $dt_precio->based1;
				$preciod1= $dt_precio->preciod1;
				$civa    = $dt_precio->iva;
				$desca=$dt_precio->descrip;
			}
			$tbase1=$base1*$cant;
			if ($civa != '0' ) {
				$tiva = ($base1*0.16)*$cant;
			}
			$tprecio1    = $precio1*$cant;
			$totals     += $tbase1;
			$totalg     += $tprecio1;
			$iva        += $tiva;
			$total_cant += $cant;

			$resp=$this->db->query("INSERT INTO itwfac (numa, codigoa, desca, preca, pvp, cana, tota, fecha) VALUES ('$numero','$cod_med','$desca','$precio1','$precio4','$cant','$tprecio1','$hoy')");

			 if ($resp > 0) {
				$this->db->query("DELETE FROM tem_pedido WHERE cod_cli='$cli->cliente'");
			}
		}
		if ($resp > 0) {
			if($data['org']>0) { 
				$vend=$this->db->query("SELECT vendedor FROM usuario WHERE us_codigo='".$data['usuario']."'")->row();
				$prom=$vend->vendedor; $usuario='TWEB '.$data['usuario'].''; 
				$this->rvend($usuario,$cli->cliente,'PEDIDO','N/A',date('Y-m-d H:i:s'));
			} else { $prom='MO'; $usuario='TWEB '.$cli->cliente.''; }
			
			$this->db->query("INSERT INTO wfac (numero, fecha, cod_cli, rifci, nombre, direc, dire1, totals, iva, totalg, unidades, status,usuario,promotor,origen) VALUES ('$numero', '$hoy', '$cli->cliente','$cli->rifci', '$cli->nombre', 'n/a', 'n/a','$totals', '$iva','$totalg', '$total_cant','C','$usuario','$prom','MOVIL')");
			if($this->db->affected_rows() > 0) {
				return 1;
			}
		}

		/*} else {
			$datos=array('tipo'=>'Moroso','cliente'=>$cod_cli,'fecha'=>date('Y-m-d H:i:s'));
			$this->db->insert('avisos',$datos);
		}*/
		
	}

		public function eliminarpedido($data){
			$this->db->query("DELETE FROM tem_pedido WHERE id_pedido='".$data['id']."'");
		}


		public function editarfac($data){

			$cod_cli = $data['user'];
	
			$bd=$this->db->query("SELECT numa, codigoa, cana FROM itmfac WHERE numa='".$data['id']."'");
			foreach ($bd->result_array() as $item) {
				$bd1=$this->db->query("SELECT cant FROM tem_mpedido WHERE cod_cli='$cod_cli' AND id_med='".$item['codigoa']."'");
				if ($bd1->num_rows() > 0) {
					foreach ($bd1->result() as $dt1 ) {
						$totalcant=$item['cana']+$dt1->cant;
						$this->db->query("DELETE FROM tem_mpedido WHERE cod_cli='$cod_cli' AND id_med='".$item['codigoa']."'");
					}
					$bd2=$this->db->query("INSERT INTO tem_mpedido (id_med, cod_cli, cant) VALUES ('".$item['codigoa']."','$cod_cli','$totalcant')");
				} else {
					$bd2=$this->db->query("INSERT INTO tem_mpedido (id_med, cod_cli, cant) VALUES ('".$item['codigoa']."','$cod_cli','".$item['cana']."')");
				}
			}
	
			if ($bd2 > 0) {
				$bd3=$this->db->query("DELETE FROM mfac WHERE numero='".$data['id']."'");
				if ($bd3 > 0) {
					$this->db->query("DELETE FROM itmfac WHERE numa='".$data['id']."'");
				}
			}
		}

		public function elimmfac($data){
		
			$bd=$this->db->query("DELETE FROM mfac WHERE numero='$data'");
			if ($bd > 0) {
				$this->db->query("DELETE FROM itmfac WHERE numa='$data'");
			}
		}

		public function mveritmfac($data) {
			$bd=$this->db->query("SELECT a.cana, a.tota, b.descrip FROM itmfac as a INNER JOIN sinv as b ON a.codigoa=b.codigo WHERE a.numa='".$data['id']."'");
			return $bd->result_array();
		}

		public function mcuenta($bduser) {
			$bd=$this->db->query("SELECT cod_banc, nomb_banc from tban");
			return $bd->result_array();
		}

		public function bancos() {
			$bd=$this->db->query("SELECT codbanc as cod_banc, banco as nomb_banc from banc WHERE tipocta='C'");
			return $bd->result_array(); 
		}

		public function bancos2() {
			$bd=$this->db->query("SELECT codbanc as cod_banc, banco as nomb_banc from banc WHERE tipocta='C' && moneda='USD'");
			return $bd->result_array(); 
		}

		public function bancoscli() {
			$bd=$this->db->query("SELECT DISTINCT nomb_banc, cod_banc  from tban");
			return $bd->result_array(); 
		}
		
		public function regcuenta($data){
			$cod_cli = $data['user'];
			$bd=$this->db->query("INSERT INTO sclicuent (cliente, banco, cuenta) values ('$cod_cli','".$data['banco']."','".$data['cuenta']."')");
			return $bd;
		}
	
		public function elimcuenta($data){
			$bd=$this->db->query("DELETE FROM sclicuent WHERE id='".$data['id']."'");
		}

		public function historial_pagos($bduser){
			$cod_cli = $bduser['user'];
			$id=$this->db->query("SELECT id FROM scli WHERE cliente='$cod_cli'")->row();
			$bd=$this->db->query("SELECT id, fbanco, descrip, numero, monto, mdolar, status FROM wecli WHERE cliente='$id->id' ORDER BY fbanco LIMIT 10");
			return $bd->result_array();
		}

		public function valnoenvia2($bduser){
			$cod_cli = $bduser['user'];
			$bd=$this->db->query("SELECT status FROM wecli WHERE cliente='$cod_cli' AND status='C'");
			return $bd->num_rows();
	
		}

		public function eliminarpago($data){
			$this->db->query("DELETE FROM wecli WHERE id='".$data['id']."'");
		}

		public function mveritwfac($data) {
			$bd=$this->db->query("SELECT a.cana, a.tota, b.descrip FROM itmfac as a INNER JOIN sinv as b ON a.codigoa=b.codigo WHERE a.numa='".$data['id']."'");
			return $bd->result_array();
		}

		public function clientes($a){
			$bdcli=$this->db->query("SELECT DISTINCT a.cliente, a.nombre FROM scli AS a")->result();
			$html='<input type="text" class="w3-input2" id="idcli" list="listcli" placeholder="Codigo de cliente" value="" onchange="nomcli();carsped();search_med();"/> <input type="text" class="w3-input2 w3-tiny" id="nomcli" disabled/>
			<datalist id="listcli">';
			foreach ($bdcli as $dtcli) {
				$html.='<option value="'.$dtcli->cliente.'">'.$dtcli->nombre.'</option>';
			}
			$html.='</datalist>';
			return $html; 
		}

		public function validarcant($data){
			$mSQL = "
			SELECT
				IF(f.existen<=0,0,ROUND(f.existen,0)) existen, 
				IF(i.existen<=0,0,ROUND(i.existen,0)) exccs, 
				IF(ori.existen<=0,0,ROUND(ori.existen,0)) exori 
			FROM sinv as a 
			JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001' 
			LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo 
			LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001' 
			WHERE (f.existen > 0 OR i.existen >0 || ori.existen>0)  AND a.activo = 'S' 
			AND a.codigo = '".$data['id_med']."'";
			$bd=$this->db->query($mSQL);
			return $bd->row();	
		}

		public function regpedidotemp($data){
			$user=$data['user'];
			$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
	
			if($cod_cli!=null && $cod_cli!='') {
	
				$bd=$this->db->query("SELECT * FROM tem_pedido WHERE cod_cli='$cod_cli' AND id_med='".$data['id_med']."'");
	
			if ($bd->num_rows() == 0) {
				$dato = array(
					'id_med' => ''.$data['id_med'].'' ,
					'cant' => ''.$data['cant'].'' ,
					'cod_cli' => ''.$cod_cli.''
				 );
				 $this->db->insert('tem_pedido', $dato);} else { return 'no';}
			}
	
		}

		public function enviasedelocal($a){
		
			$bd = $this->db->query("SELECT * FROM wfac WHERE cod_cli='$a' && status='C' ORDER BY fecha DESC");
		
			if($bd->num_rows()>0) {
				$dt=$bd->row_array();
				$bd2 = $this->db->query("SELECT * FROM itwfac WHERE numa='".$dt['numero']."'");
				if($bd2->num_rows()>0) {
					$data=array('pfac'=>$dt,'itpfac'=>$bd2->result_array());
					$this->db->query("UPDATE wfac set status='L' WHERE cod_cli='$a' && status='C' ORDER BY fecha DESC");
					return $data;
				}
			}
		
		}

		public function enviasede($a){
		
			$bd = $this->db->query("SELECT * FROM wfac WHERE cod_cli='$a' && status='C' ORDER BY fecha DESC");

			if($bd->num_rows()>0) {
				$dt=$bd->row_array();
				$bd2 = $this->db->query("SELECT * FROM itwfac WHERE numa='".$dt['numero']."'");
				if($bd2->num_rows()>0) {
					$data=array('pfac'=>$dt,'itpfac'=>$bd2->result_array());
					$this->db->query("UPDATE wfac set status='E' WHERE cod_cli='$a' && status='C' ORDER BY fecha DESC");
					return $data;
				}
			}

	}

	public function rvend($a,$b,$c,$d,$e){
		$datos=array('usuario'=>$a,'cliente'=>$b,'evento'=>$c,'google'=>$d,'fecha'=>$e);
		$this->db->insert('rvend',$datos);
		return $this->db->affected_rows();
	}

	

}
