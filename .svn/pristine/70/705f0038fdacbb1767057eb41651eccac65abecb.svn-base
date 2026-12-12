<?php 

class M_pedido extends Model {

	function __construct(){
		parent::__construct();
	}

	public function tip_med(){
		$bd=$this->db->query("SELECT DISTINCT grupo as cod_tipo, nom_grup as tipo FROM grup ORDER BY nom_grup");
		return $bd->result_array();
	}

	public function lab_med(){
		$bd=$this->db->query("SELECT b.nombre FROM sinv AS a JOIN sprv AS b ON (a.prov1=b.proveed || a.prov2=b.proveed || a.prov3=b.proveed)
		GROUP BY b.nombre");
		return $bd->result_array();
	}

	public function dcredito(){
		$bd=$this->db->query("SELECT a.proveed, a.dcredito  FROM sprv AS a GROUP BY a.dcredito;");
		return $bd->result_array();
	}

	public function codlab($a) {
		$bd=$this->db->query("SELECT proveed FROM sprv WHERE nombre='$a'")->row();
		return $bd->proveed;
	}

	public function marc_med(){
		$bd=$this->db->query("SELECT DISTINCT marca FROM sinv ORDER BY marca");
		return $bd->result_array();
	}
	
	 public function pactivo(){
		$bd=$this->db->query("SELECT DISTINCT descrip FROM sc_pactivo ORDER BY descrip");
		return $bd->result_array();
	}

	public function clientes(){
		
		$bdcli=$this->db->query("SELECT DISTINCT a.cliente, a.nombre FROM scli AS a")->result();
		$html='<input type="text" class="w3-input2" id="idcli" list="listcli" placeholder="Codigo de cliente" value="" onchange="nomcli();carsped();search_med();"/> <input type="text" class="w3-input2 w3-tiny" id="nomcli" disabled/>
		<datalist id="listcli">';
		foreach ($bdcli as $dtcli) {
			$html.='<option value="'.$dtcli->cliente.'">'.$dtcli->nombre.'</option>';
		}
		$html.='</datalist>';
		return $html; 
	}

	public function listarpedidos($a){
		$usuario = $this->session->userdata('usuario');
		if($a=='') { $user    = substr($usuario,1); } else { $user=$a; }
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$mSQL="
		SELECT a.id_pedido,b.descrip, a.cod_cli,
		IF(iva!=0,ROUND(b.base1*((iva/100)+1),2),b.base1) precio, 
		IF(iva!=0,ROUND(b.based1*((iva/100)+1),2),b.based1) preciod, b.iva, a.id_pedido, a.cant,
		ROUND((b.precio1*a.cant)-(ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,IF(a.cant>=b.escala1 && a.cant<b.escala2,(precio1*cant)*(b.pescala1/100),IF(a.cant>=b.escala2 && a.cant<b.escala3,(precio1*cant)*(b.pescala2/100),IF(a.cant>=b.escala3,(precio1*cant)*(b.pescala3/100),0))),0),2)),2) totalbs, 
		ROUND(IF(iva!=0,((b.base1*b.iva)/100)*a.cant,0),2) tivabs,
		ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,IF(a.cant>=b.escala1 && a.cant<b.escala2,(precio1*cant)*(b.pescala1/100),IF(a.cant>=b.escala2 && a.cant<b.escala3,(precio1*cant)*(b.pescala2/100),IF(a.cant>=b.escala3,(precio1*cant)*(b.pescala3/100),0))),0),2) tdescbs,
		ROUND((b.preciod1*a.cant)-(ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,IF(a.cant>=b.escala1 && a.cant<b.escala2,(preciod1*cant)*(b.pescala1/100),IF(a.cant>=b.escala2 && a.cant<b.escala3,(preciod1*cant)*(b.pescala2/100),IF(a.cant>=b.escala3,(preciod1*cant)*(b.pescala3/100),0))),0),2)),2) totald, 
		ROUND(IF(iva!=0,((b.based1*b.iva)/100)*a.cant,0),2) tivad,
		ROUND(IF(curdate()>=b.fdesde && curdate()<=b.fhasta,IF(a.cant>=b.escala1 && a.cant<b.escala2,(preciod1*cant)*(b.pescala1/100),IF(a.cant>=b.escala2 && a.cant<b.escala3,(preciod1*cant)*(b.pescala2/100),IF(a.cant>=b.escala3,(preciod1*cant)*(b.pescala3/100),0))),0),2) tdescd,
		ROUND(b.base1*a.cant,2) bssiniva, ROUND(b.based1*a.cant,2) dsiniva,
		ROUND(IF(c.mmargen>0,(c.mmargen/100)*(b.precio1*a.cant),0),2) dvipbs
		FROM tem_pedido AS a 
		JOIN sinv AS b ON b.codigo=a.id_med
		JOIN scli AS c ON c.cliente=a.cod_cli 
		WHERE a.cod_cli='$cod_cli' 
		ORDER BY b.descrip;
		";
		$bd=$this->db->query($mSQL);
		
		return $bd->result();
	}

	public function historial($a){
		$usuario = $this->session->userdata('usuario');
		if($a=='nada') { $user    = substr($usuario,1); } else { $user=$a; }
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$bd=$this->db->query("
			SELECT id, fecha, totals, iva, totalg, unidades, numero, status 
			FROM wfac 
			WHERE cod_cli='$cod_cli' 
			ORDER BY fecha DESC LIMIT 10");
		return $bd->result_array();
	}

	public function consultapedidos($data){
		$usuario=$this->session->userdata('usuario');
		$user    = substr($usuario,1);
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$desde   = $data['desde'];
		$hasta   = $data['hasta'];
		$bd=$this->db->query("
			SELECT id, fecha, totals, iva, totalg, unidades, numero 
			FROM wfac 
			WHERE cod_cli='$cod_cli' AND fecha >= '$desde' AND fecha <= '$hasta' 
			ORDER BY fecha");
		return $bd->result_array();
	}

	public function totalmed($data){
		$codprp=$this->datasis->dameval("SELECT id FROM sc_pactivo WHERE descrip='".$data['id_cpactivo']."'");
		if (($data['id_marca']=='') AND ($data['id_cpactivo']=='') AND ($data['like_med']=='') AND ($data['id_tipo']=='') && ($data['lab']=='')) {
			$search='';
		}elseif (($data['id_marca']=='') AND ($data['id_cpactivo']=='') && ($data['lab']=='')) {
			if ($data['id_tipo']=='') {
				$search="AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			} elseif ($data['like_med']=='') {
				$search="AND a.grupo='".$data['id_tipo']."'";
			}else {
				$search="AND a.grupo='".$data['id_tipo']."' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_marca']=='') && ($data['lab']=='')) {
			if ($data['id_cpactivo']=='') {
				$search="AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}else {
				$search="AND a.cpactivo='$codprp' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_cpactivo']=='') && ($data['lab']=='')) {
			if ($data['id_marca']=='') {
				$search="AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}else {
				$search="AND a.marca='".$data['id_marca']."' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_cpactivo']=='') && ($data['id_marca']=='')) {
			if ($data['lab']=='') {
				$search="AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}else {
				$search="AND (a.prov1='".$data['lab']."' || a.prov2='".$data['lab']."' || a.prov3='".$data['lab']."') AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}
		}elseif (($data['id_tipo']=='') OR ($data['id_marca']=='') OR ($data['id_cpactivo']=='')) {
			if ($data['id_tipo']=='') {
				if ($data['like_med']=='') {
			$search="AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp'";
				} else {
				$search="AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
				}
			} elseif ($data['id_marca']=='') {
				if ($data['like_med']=='') {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.cpactivo='$codprp'";
				} else {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.cpactivo='$codprp' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')"; }
			} elseif ($data['id_cpactivo']=='') {
				if ($data['like_med']=='') {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.marca='".$data['id_marca']."'";
				} else {
					$search="AND a.grupo='".$data['id_tipo']."' AND	 a.marca='".$data['id_marca']."' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')"; 
				}
			}
		} else {
			$search="AND a.grupo='".$data['id_tipo']."' AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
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
				&& (curdate()>=a.fdesde && curdate()<=a.fhasta)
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
		} elseif($data['id_tipo']=='Mejor') {
			$mSQL = "
			SELECT COUNT(*) FROM (
				SELECT a.codigo
				FROM sinv as a 
			   JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001'  
				LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo
				LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001'  
				JOIN mafarta.CATALOGO b1 ON a.barras=SUBSTR(b1.D004,1,13)
				JOIN dronena.inventario c1 ON c1.BARRAS=a.barras
				JOIN drolanca.inventario d1 ON d1.D005=a.barras
				WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0)  AND a.activo = 'S' 
				&& a.precio1 < b1.D102 && a.precio1 < c1.PRECIO && a.precio1 < d1.D006
				GROUP BY a.grupo, a.codigo 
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
				$search="AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			} elseif ($data['like_med']=='') {
				$search="AND a.grupo='".$data['id_tipo']."'";
			}else {
				$search="AND a.grupo='".$data['id_tipo']."' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_marca']=='') && ($data['lab']=='')) {
			if ($data['id_cpactivo']=='') {
				$search="AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}else {
				$search="AND a.cpactivo='$codprp' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_cpactivo']=='') && ($data['lab']=='')) {
			if ($data['id_marca']=='') {
				$search="AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}else {
				$search="AND a.marca='".$data['id_marca']."' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}
		} elseif (($data['id_tipo']=='') AND ($data['id_cpactivo']=='') && ($data['id_marca']=='')) {
			if ($data['lab']=='') {
				$search="AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}else {
				$search="AND (a.prov1='".$data['lab']."' || a.prov2='".$data['lab']."' || a.prov3='".$data['lab']."') AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
			}
		}elseif (($data['id_tipo']=='') OR ($data['id_marca']=='') OR ($data['id_cpactivo']=='')) {
			if ($data['id_tipo']=='') {
				if ($data['like_med']=='') {
			$search="AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp'";
				} else {
				$search="AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
				}
			} elseif ($data['id_marca']=='') {
				if ($data['like_med']=='') {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.cpactivo='$codprp'";
				} else {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.cpactivo='$codprp' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')"; }
			} elseif ($data['id_cpactivo']=='') {
				if ($data['like_med']=='') {
					$search="AND a.grupo='".$data['id_tipo']."' AND a.marca='".$data['id_marca']."'";
				} else {
					$search="AND a.grupo='".$data['id_tipo']."' AND	 a.marca='".$data['id_marca']."' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')"; 
				}
			}
		} else {
			$search="AND a.grupo='".$data['id_tipo']."' AND a.marca='".$data['id_marca']."' AND a.cpactivo='$codprp' AND (a.descrip LIKE '%".$data['like_med']."%' || a.codigo='".$data['like_med']."')";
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
		} else if($data['id_tipo']=='Mejor') {
			$bd=$this->db->query("
			SELECT a.codigo, a.id, a.descrip, 
			IF(f.existen<=0,0,ROUND(f.existen,0))*if(f.existen<1,0,1)  existen, 
			IF(i.existen<=0,0,ROUND(i.existen,0))*if(i.existen<1,0,1) exccs,  
			IF(ori.existen<=0,0,ROUND(ori.existen,0))*if(ori.existen<1,0,1) exori, a.grupo, a.marca, a.activo, 
				a.precio1 AS precio, a.iva, a.preciod1 as preciod, a.cpactivo, a.fechac, IF(a.pmarcado='S', CONCAT('Bs: ', a.preciomar),' ') preciomar, 
				CONCAT('Mejor Precio!!! ',IF(DATEDIFF(CURDATE(),a.fechac)<3,'Nuevo!!! ',' '), IF( CURDATE()>=a.fdesde AND CURDATE()<=a.fhasta, CONCAT( IF( a.pescala1>0, CONCAT('Desc: ',format(a.pescala1,0),'% X ',format(a.escala1,0)),''), IF( a.bonifica>0 AND a.bonicant>0, CONCAT('Bonif: ',format(a.bonicant,0),'X',format(a.bonifica,0)),'')),'') ) as dias, 
				' ' pedido, ' ' importe, 
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.precio1*(100-a.pescala1)/100,2),a.precio1) predescu,
				if(curdate()>=a.fdesde AND curdate()<=a.fhasta && a.pescala1>0,ROUND(a.preciod1*(100-a.pescala1)/100,2),a.preciod1) predescud,
				if(j.codigo='' OR j.codigo IS NULL,'10',j.codigo) credprv 
			FROM sinv as a   
			JOIN datasis.itsinv      f ON a.codigo = f.codigo AND f.alma='0001' 
			LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo AND i.alma='0001' 
			LEFT JOIN oriente.itsinv      ori ON a.codigo = ori.codigo AND ori.alma='0001' 
			LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed
			JOIN mafarta.CATALOGO b1 ON a.barras=SUBSTR(b1.D004,1,13)
			JOIN dronena.inventario c1 ON c1.BARRAS=a.barras
			JOIN drolanca.inventario d1 ON d1.D005=a.barras 
			WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0 )  AND a.activo = 'S' 
			&& a.prov1 NOT IN  ('5698','640','00071','20999','6019','41139','39911','5736','8404','5874','8500','4446','6800','6800','7743','9313','7048','4175','1171')
			&& a.precio1 < b1.D102 && a.precio1 < c1.PRECIO && a.precio1 < d1.D006
			GROUP BY a.grupo, a.codigo 
			ORDER BY a.grupo, a.descrip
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

	public function mostrarmed2(){
		$bd=$this->db->query("
			SELECT a.codigo, a.id, a.descrip, 
			IF(f.existen<=0,0,ROUND(f.existen,0))*if(c.depto IN ('01','02','07', '0A') AND f.existen<1,0,1)  existen, 
			IF(i.existen<=0,0,ROUND(i.existen,0))*if(c.depto IN ('01','02','07', '0A') AND i.existen<1,0,1) exccs,  a.grupo, a.marca, a.activo, 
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
			LEFT JOIN centro.itsinv       i ON a.codigo = i.codigo 
			LEFT JOIN datasis.sprv       j ON a.prov1 = j.proveed 
			WHERE (f.existen > 0 OR i.existen > 0 || ori.existen>0 )  AND a.activo = 'S' 
			|| a.fechac>=DATE_ADD(CURDATE(),INTERVAL -3 DAY)
			&& (a.bonifica>0 || a.bonicant>0 || a.pescala1>0)
			GROUP BY b.orden, b.depto, b.linea, b.grupo, a.codigo 
			ORDER BY orden, grupo, descrip;
		");
		
		return $bd->result_array();	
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
			 $this->db->insert('tem_pedido', $dato);		} else { return 'no';}
		}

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

			$bd=$this->db->query("SELECT *, COUNT(*) row FROM tem_pedido WHERE cod_cli='$cli->cliente' GROUP BY id_med");
			$hoy=date("Y-m-d");
			$numero=$this->datasis->prox_numero('nwfac');

			$totals=0; $total_cant=0; $totalg=0; $tiva=0; $iva=0; $i=0;

			foreach ($bd->result_array() as $dt){
				$cant=$dt['cant'];
				$cod_med=$dt['id_med'];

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
				if($data['org']>0) { if($data['prom']!='') { $prom=$data['prom']; $usuario='WEB '.$cli->cliente.''; $origen='WEB'; } else { $prom='55'; $usuario=$this->session->userdata('usuario'); $origen='PVTA'; } } else { $prom='IN'; $usuario='WEB '.$cli->cliente.''; $origen='WEB'; }
				$this->db->query("INSERT INTO wfac (numero, fecha, cod_cli, rifci, nombre, direc, dire1, totals, iva, totalg, unidades, status,usuario,promotor,origen) VALUES ('$numero', '$hoy', '$cli->cliente','$cli->rifci', '$cli->nombre', 'n/a', 'n/a','$totals', '$iva','$totalg', '$total_cant','C','$usuario','$prom','$origen')");
				if($this->db->affected_rows()>0) {
						$this->db->query("DELETE FROM tem_pedido WHERE cod_cli='$cli->cliente'");
						return $this->db->affected_rows();
				}
			}

			/*} else {
				$datos=array('tipo'=>'Moroso','cliente'=>$cod_cli,'fecha'=>date('Y-m-d H:i:s'));
				$this->db->insert('avisos',$datos);
			}*/
			
		}

		public function enviarfac2($a){
			$con = $this->merida = $this->load->database('merida',TRUE);
			if ($con){
				$query = $this->db->query("SELECT numero, fecha, cod_cli, totals, iva, totalg, status FROM wfac WHERE cod_cli='$a' && status='C' && fecha>=20220215");
				$dt   = $query->result();
	
				// Conetar a Merida
				foreach ($dt as $row) {
	
				$bd=$this->merida->query("SELECT NULL FROM wfac WHERE numero='$row->numero'");
	
				if($bd->num_rows() > 0) {
					$this->db->query("UPDATE wfac SET status='E' WHERE numero='$row->numero'");
					return '1';
				} else {
	
					$datos=array(
						'numero' =>$row->numero,
						'fecha'  =>$row->fecha,
						'cod_cli'=>$row->cod_cli,
						'totals' =>$row->totals,
						'iva'    =>$row->iva,
						'totalg' =>$row->totalg,
						'status' =>$row->status
					);
	
					$this->merida->insert('wfac',$datos);  // Pasa wfac
	
					$query2 = $this->db->query("SELECT numa, codigoa, cana, tota, fecha FROM itwfac WHERE numa='$row->numero'");
					if ($query2->num_rows() > 0){
						foreach ($query2->result() as $row2){
							$datos2=array(
								'numa' =>$row2->numa,
								'codigoa' =>$row2->codigoa,
								'cana' =>$row2->cana,
								'tota' =>$row2->tota,
								'fecha' =>$row2->fecha
							);
							$this->merida->insert('itwfac',$datos2);  //Pasa itwfac
						}
					}
					$this->db->query("UPDATE wfac SET status='E' WHERE numero='$row->numero'");
					return '1';
				}
	
				}
	
	
			} else {
				return '2';
			}
		}

	public function eliminarpedido($data){
		$this->db->query("DELETE FROM tem_pedido WHERE id_pedido='".$data['id']."'");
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

	public function regpagado($data,$b){
		$user=$data['user'];
		$id=$this->db->query("SELECT id FROM scli WHERE cliente='$user'")->row();
		if($b=='bs'){ $totd=0; $totbs=$data['tot']; } else {  $totd=$data['tot']; $totbs=0; } 
		
		$datos = array(
			'cliente'  => $id->id,'descrip'  => $data['descrip'],'bancocli' => $data['bancocli'],'codbanc'  => $data['codbanc'],'monto'    => $totbs,'numero'   => $data['numero'],'fbanco'   => $data['fbanco'],'mdolar'   => $totd,'status'   => 'A','usuario' => 'TWEB '.$data['usuario'].''
		 );
		 $did=$this->db->query("SELECT max(id) id FROM wecli")->row(); $id=0; $id=$did->id+1; 
		 $this->db->insert('wecli', $datos);
		 if($this->db->affected_rows()>0) {
			 $tipfac=$data['tipfac'];  $fac=$data['fac'];  $monto=$data['mfac'];
			$row=count($fac);
			for($i=0;$i<$row;$i++) {
				if($b=='bs'){ $mdfac=0; $mfac=$monto[$i]; } else {   $mdfac=$monto[$i]; $mfac=0; } 
				$data=array('idwecli'=>$id,'tipo_doc'=>$tipfac[$i],'numero'=>$fac[$i],'preabono'=>$mfac,'dcambio'=>$mdfac);
				$this->db->insert('itwecli',$data);
			}		
		 }
		 return $this->db->affected_rows();
	}

	public function listarbancoscli($bduser){
	
			$bd=$this->db->query("SELECT cod_banc, nomb_banc from tban");
			return $bd->result_array();
	}

	public function historial_pagos($bduser){
		$user=$bduser['user'];
		$cod_cli = $this->datasis->dameval('SELECT id FROM scli WHERE cliente='.$this->db->escape($user));
		$bd=$this->db->query("SELECT id, fbanco, descrip, numero, monto, mdolar, status FROM wecli WHERE cliente='$cod_cli' ORDER BY fbanco LIMIT 10");
		return $bd->result_array();
	}

	public function historialpagosfull($data){
		$user=$data['user'];
		$desde=$data['desde'];
		$hasta=$data['hasta'];
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$bd=$this->db->query("SELECT id, fbanco, descrip, numero, monto, mdolar FROM wecli WHERE cliente='$cod_cli' AND fbanco >= '$desde' AND fbanco <= '$hasta' ORDER BY fbanco");
		return $bd->result_array();
	}

	public function eliminarpago($data){
		$this->db->query("DELETE FROM wecli WHERE id='".$data['id']."'");
	}

	public function elimwfac($data){
		$bd=$this->db->query("DELETE FROM wfac WHERE numero='$data'");
		if ($bd > 0) {
			$this->db->query("DELETE FROM itwfac WHERE numa='$data'");
		}
	}

	public function enviarfac($a){
		$con = $this->merida = $this->load->database('merida',TRUE);
		if ($con){
			$query = $this->db->query("SELECT numero, fecha, cod_cli, totals, iva, totalg, status FROM wfac WHERE cod_cli='$a' && status='C' ORDER BY fecha DESC");
			$row   = $query->row();

			// Conetar a Merida
			$bd=$this->merida->query("SELECT NULL FROM wfac WHERE numero='$row->numero'");

			if($bd->num_rows() > 0) {
				$this->db->query("UPDATE wfac SET status='E' WHERE numero='$row->numero'");
				return '1';
			} else {

				$datos=array(
					'numero' =>$row->numero,
					'fecha'  =>$row->fecha,
					'cod_cli'=>$row->cod_cli,
					'totals' =>$row->totals,
					'iva'    =>$row->iva,
					'totalg' =>$row->totalg,
					'status' =>$row->status
				);

				$this->merida->insert('wfac',$datos);  // Pasa wfac

				$query2 = $this->db->query("SELECT numa, codigoa, cana, tota, fecha FROM itwfac WHERE numa='$row->numero'");
				if ($query2->num_rows() > 0){
					foreach ($query2->result() as $row2){
						$datos2=array(
							'numa' =>$row2->numa,
							'codigoa' =>$row2->codigoa,
							'cana' =>$row2->cana,
							'tota' =>$row2->tota,
							'fecha' =>$row2->fecha
						);
						$this->merida->insert('itwfac',$datos2);  //Pasa itwfac
					}
				}
				$this->db->query("UPDATE wfac SET status='E' WHERE numero='$row->numero'");
				return '1';
			}

		} else {
			return '2';
		}
	}

	public function envpgo($a){
		$did=$this->db->query("SELECT id FROM scli WHERE cliente='$a'")->row();
		$bd = $this->db->query("SELECT * FROM wecli WHERE cliente='$did->id' && status='A'");

		if($bd->num_rows()>0) {
			$dt=$bd->row_array();
			$bd2 = $this->db->query("SELECT * FROM itwecli WHERE idwecli='".$dt['id']."'");
			if($bd2->num_rows()>0) {
				$data=array('wecli'=>$dt,'itwecli'=>$bd2->result_array());
				$this->db->query("UPDATE wecli set status='E' WHERE cliente='$did->id' && status='A' ORDER BY fecha DESC");
				return $data;
			}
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

	public function enviasede2($a){
		
		$bd = $this->db->query("SELECT * FROM wfac WHERE numero='$a' ORDER BY fecha DESC");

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

	public function enviarpago($data){
		$con = $this->merida = $this->load->database('merida',TRUE);
		if ($con){
			$this->db->query("UPDATE wecli SET status='E' WHERE id='".$data['id']."'");

			$query = $this->db->query("SELECT cliente, descrip, codbanc, monto, numero, fbanco, fecha, bancocli FROM wecli WHERE id='".$data['id']."'");
			$row   = $query->row();

			$this->merida->query("SELECT NULL FROM wecli WHERE cliente='$row->cliente' && monto='$row->monto' && fecha='$row->'");

			// Conetar a Merida
			$this->merida->insert('wecli',$row);  // Pasa wfac
	
			return '1';
		} else {
			return '2';
		}
	}

	public function editarfac($data){
		$user=$data['user'];
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));

		$bd=$this->db->query("SELECT numa, codigoa, cana FROM itwfac WHERE numa='".$data['id']."'");
		foreach ($bd->result_array() as $item) {
			$bd1=$this->db->query("SELECT cant FROM tem_pedido WHERE cod_cli='$cod_cli' AND id_med='".$item['codigoa']."'");
			if ($bd1->num_rows() > 0) {
				foreach ($bd1->result() as $dt1 ) {
					$totalcant=$item['cana']+$dt1->cant;
					$this->db->query("DELETE FROM tem_pedido WHERE cod_cli='$cod_cli' AND id_med='".$item['codigoa']."'");
				}
				$bd2=$this->db->query("INSERT INTO tem_pedido (id_med, cod_cli, cant) VALUES ('".$item['codigoa']."','$cod_cli','$totalcant')");
			} else {
				$bd2=$this->db->query("INSERT INTO tem_pedido (id_med, cod_cli, cant) VALUES ('".$item['codigoa']."','$cod_cli','".$item['cana']."')");
			}
		}

		if ($bd2 > 0) {
			$bd3=$this->db->query("DELETE FROM wfac WHERE numero='".$data['id']."'");
			if ($bd3 > 0) {
				$this->db->query("DELETE FROM itwfac WHERE numa='".$data['id']."'");
			}
		}
	}

	public function mcliente($bduser) {
		$user=$bduser['user'];
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));

		$bd=$this->db->query("SELECT a.cliente, a.nombre, a.rifci, a.contacto, a.telefono, a.email, b.clave from scli as a join scliuser as b on a.cliente=b.cliente WHERE a.cliente='$cod_cli' ");
		return $bd->result_array();
	}

	public function mcuenta($bduser) {
		$user=$bduser['user'];
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));

		$bd=$this->db->query("SELECT b.nomb_banc, a.cuenta, a.id from sclicuent as a inner join tban as b on a.banco=b.cod_banc WHERE a.cliente='$cod_cli' ");
		return $bd->result_array();
	}

	public function bancos() {
		$bd=$this->db->query("SELECT codbanc as cod_banc, banco as nomb_banc from banc WHERE tipocta='C'");
		return $bd->result_array(); 
	}

	public function bancoscli() {
		$bd=$this->db->query("SELECT DISTINCT nomb_banc, cod_banc  from tban");
		return $bd->result_array(); 
	}

	public function regmcuenta($data){
		$user=$data['user'];
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$this->db->query("INSERT INTO sclicuent (cliente, banco, cuenta) values ('$cod_cli','".$data['banco']."','".$data['cuenta']."')");
	}

	public function elimcuentam($data){
		$bd=$this->db->query("DELETE FROM sclicuent WHERE id='".$data['id']."'");
	}

	public function mveritwfac($data) {
		$bd=$this->db->query("SELECT a.cana, a.tota, b.descrip FROM itwfac as a INNER JOIN sinv as b ON a.codigoa=b.codigo WHERE a.numa='".$data['id']."'");
		return $bd->result_array();
	}

	public function pdfpedido($id) {
		
		$bd=$this->db->query("SELECT a.cana, a.tota, b.descrip, c.id, c.fecha, c.totals, c.iva, c.totalg, c.unidades, c.numero FROM itwfac as a INNER JOIN sinv as b ON a.codigoa=b.codigo INNER JOIN wfac as c ON a.numa=c.numero WHERE c.numero='".$id['id']."'");
		return $bd->result_array();
	}

	public function regsugire($data){
		$user=$data['user'];
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$bd=$this->db->query("INSERT INTO sugiere (sugerencia, cod_cli) values ('".$data['a']."','$cod_cli')");
		return $bd;
	}

	public function valnoenvia2($bduser){
		$user=$bduser['user'];
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$bd=$this->db->query("SELECT status FROM wecli WHERE cliente='$cod_cli' AND status='C'");
		return $bd->num_rows();
	}

	public function publicidad() {
		$usuario=$this->session->userdata('usuario');
		$user=substr($usuario,1);
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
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

	public function datosgrafica($data) {
		$user=$data['user'];
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$bd=$this->db->query("SELECT
		SUM(IF(MONTH(fecha)=1, unidades, 0)) AS enero,
		SUM(IF(MONTH(fecha)=2, unidades, 0)) AS febrero,
		SUM(IF(MONTH(fecha)=3, unidades, 0)) AS marzo,
		SUM(IF(MONTH(fecha)=4, unidades, 0)) AS abril,
		SUM(IF(MONTH(fecha)=5, unidades, 0)) AS mayo,
		SUM(IF(MONTH(fecha)=6, unidades, 0)) AS junio,
		SUM(IF(MONTH(fecha)=7, unidades, 0)) AS julio,
		SUM(IF(MONTH(fecha)=8, unidades, 0)) AS agosto,
		SUM(IF(MONTH(fecha)=9, unidades, 0)) AS septiembre,
		SUM(IF(MONTH(fecha)=10, unidades, 0)) AS octubre,
		SUM(IF(MONTH(fecha)=11, unidades, 0)) AS noviembre,
		SUM(IF(MONTH(fecha)=12, unidades, 0)) AS diciembre
		FROM sfac WHERE cod_cli='$cod_cli' && fecha>=DATE_ADD(CURDATE(),INTERVAL -1 YEAR) && fecha<=CURDATE();");
		return $bd->row_array();
	}

	public function asist($data) {
		$bd=$this->db->query("SELECT cedula FROM usuario WHERE us_codigo='".$data['user']."'");
		$dt=$bd->row_array();
		$cedula=substr($dt['cedula'],1);
		$bd2=$this->db->query("SELECT codigo, cedula FROM pers WHERE cedula='$cedula' && uuid IS NULL");
		$dt2=$bd2->row_array();
		if($bd2->num_rows() > 0) {
			$fecha=date('Y-m-d');
			$hora=date('h:i:s');
			$this->db->query("INSERT INTO cacc (codigo, cedula, fecha, hora, tipo) VALUES ('".$dt2['codigo']."','".$dt2['cedula']."',CURDATE(),CURTIME(),'1')");
		}
	}

	public function asist_salida($data) {

		$bd = $this->db->query("SELECT cedula FROM usuario WHERE us_codigo='".$data['user']."'"); $dt = $bd->row_array(); $cedula = substr($dt['cedula'],1);
		$bd2=$this->db->query("SELECT codigo, cedula FROM pers WHERE cedula='$cedula' && uuid IS NULL");
		$dt2=$bd2->row_array();

		if( !empty($bd2)) {
			$this->db->query("INSERT INTO cacc (codigo, cedula, fecha, hora, tipo) VALUES ('".$dt2['codigo']."','".$dt2['cedula']."',CURDATE(),CURTIME(),'2')");
		}
	}

}
