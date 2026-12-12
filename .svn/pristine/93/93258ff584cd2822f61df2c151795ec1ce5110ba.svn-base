<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
include('system/application/controllers/ventas/sfac.php');

class Sfacscon extends Sfac {
	var $mModulo='SFAC';
	var $titp='Facturaci&oacute;n ';
	var $tits='Facturaci&oacute;n';
	var $url ='inventario/sfacscon/';
	var $genesal   = true;
	var $_creanfac = false;
	var $_modifica = true;  //Modifica la Factura
	var $_sfpadiff = 0;

	function Sfacscon(){
		parent::Sfac();
	}

	function chcananeg($val,$i){
		$tipo_doc = $this->input->post('tipo_doc');
		$almacen  = $this->input->post('almacen');
		$codigo   = trim($this->input->post('codigoa_'.$i));
		$barra    = $this->input->post('itbarra_'.$i);
		$dbcodigo = $this->db->escape($codigo);
		$dbalmacen= $this->db->escape($almacen);

		$rowval   = $this->datasis->damerow("SELECT tipo, vnega, fracci, enlace, maxven, minven FROM sinv WHERE codigo=${dbcodigo}");
		if(empty($rowval)){
			$this->validation->set_message('chcananeg', 'El art&iacute;culo '.htmlspecialchars($codigo).' no fue encontrado');
			return false;
		}

		if($tipo_doc!='D'){
			$maxven = floatval($rowval['maxven']);
			$minven = floatval($rowval['minven']);

			if($maxven>0 && $val>$maxven){
				$this->validation->set_message('chcananeg', 'No puede vender mas de '.$maxven.' unidades del art&iacute;culo '.htmlspecialchars($codigo));
				return false;
			}

			if($minven>0 && $val<$minven){
				$this->validation->set_message('chcananeg', 'No puede vender mmenos de '.$minven.' unidades del art&iacute;culo '.htmlspecialchars($codigo));
				return false;
			}
		}

		return true;
	}

	function _pre_insert($do,$action='I'){
		$tipo_doc = $do->get('tipo_doc');
		if($tipo_doc!='F'){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No se pueden hacer devoluciones por este modulo';
			return false;
		}
		$clipro = $do->get('cod_cli');

		//Impide que se facture mas del saldo
		$enviado=array();
		$dbclipro = $this->db->escape($clipro);
		$mSQL="SELECT TRIM(b.codigo) AS codigo, SUM(b.cana*IF(a.tipod='E',-1, 1)) AS cana
			FROM itscon AS b
			JOIN scon   AS a ON a.id=b.id_scon
			WHERE a.tipod IN ('E', 'R') AND tipo='C' AND clipro=${dbclipro}
			GROUP BY b.codigo
			HAVING cana<0";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() as  $row){
				$enviado[$row->codigo]=floatval(abs($row->cana));
			}
		}
		$cana=$do->count_rel('sitems');
		for($i=0;$i<$cana;$i++){
			$itcodigo  = trim($do->get_rel('sitems','codigoa',$i));
			$itcana    = $do->get_rel('sitems','cana'  ,$i);

			if(isset($enviado[$itcodigo])){
				$maxcana = $enviado[$itcodigo];
				$enviado[$itcodigo] -= $itcana;

				if($enviado[$itcodigo]<0){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Lo máximo que le puede facturar del producto '.$itcodigo.' es '.$maxcana.'.';
					return false;
				}
			}else{
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No se puede facturar el producto '.$itcodigo.' por que no le fue consignado.';
				return false;
			}
		}

		return parent::_pre_insert($do,$action);
	}

	function _post_insert($do,$action='I'){
		$this->_sumainv=false;
		parent::_post_insert($do,$action);

		$maestra = $do->get('maestra');

		//Crea la consignacion de regreso
		$numero = $this->datasis->fprox_numero('nsconc');
		$data=array();
		$data['numero']   =$numero;
		$data['fecha']    =$do->get('fecha');
		$data['tipo']     ='C';
		$data['tipod']    ='R';
		$data['status']   ='T';
		$data['asociado'] =$maestra;
		$data['clipro']   =$do->get('cod_cli');
		$data['almacen']  =$do->get('almacen');
		$data['nombre']   =$do->get('nombre');
		$data['direc1']   =$do->get('direc');
		$data['direc2']   =$do->get('dire1');
		$data['observ1']  ='Por factura '.$maestra;
		$data['stotal']   =$do->get('totals');
		$data['impuesto'] =$do->get('iva');
		$data['gtotal']   =$do->get('totalg');
		$data['peso']     =$do->get('peso');
		$data['origen']   ='C';

		$sql=$this->db->insert_string('scon', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'sfacscon');}
		$id_scon = $this->db->insert_id();

		$cana=$do->count_rel('sitems');
		for($i=0;$i<$cana;$i++){
			$data=array();
			$data['numero']   =$numero;
			$data['codigo']   =$do->get_rel('sitems','codigoa' ,$i);
			$data['desca']    =$do->get_rel('sitems','desca'   ,$i);
			$data['cana']     =$do->get_rel('sitems','cana'    ,$i);
			$data['precio']   =$do->get_rel('sitems','preca'   ,$i);
			$data['importe']  =$do->get_rel('sitems','tota'    ,$i);
			$data['iva']      =$do->get_rel('sitems','iva'     ,$i);
			$data['recibido'] =0;
			$data['id_scon']  =$id_scon;

			$sql=$this->db->insert_string('itscon', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'sfacscon');}
		}

		$dbmaestra = $this->db->escape($maestra);
		$sql = "UPDATE sfac SET entregable='N' WHERE tipo_doc='F' AND maestra=${dbmaestra}";
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'sfacscon');}
		return true;
	}

	function creafromscon($manual,$numero,$status=null){
		$this->_url = $this->url.'dataedit/insert';
		$cprecio = $this->input->post('cprecio');
		$almacen = $this->input->post('almacen');
		if($cprecio <> 'S') $cprecio = 'N';

		$sel=array('a.clipro AS cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','b.mmargen');
		$this->db->select($sel);
		$this->db->from('scon AS a');
		$this->db->join('scli AS b','a.clipro=b.cliente');
		$this->db->where('a.numero',$numero);
		$this->db->where('a.tipo','C');
		$query = $this->db->get();

		if($query->num_rows() > 0 && $status=='create'){
			$row = $query->row();
			if(empty($row->factura) || $row->status=='B'){
				$tipoprec = (intval($row->tipo)>4)? 4 : (intval($row->tipo)==0)? 1 : $row->tipo;
				$_POST=array(
					'btn_submit' => 'Guardar',
					'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
					'cajero'     => trim($this->secu->getcajero()),
					'vd'         => trim($this->secu->getvendedor()),
					'almacen'    => ($almacen!==false)? $almacen : trim($this->secu->getalmacen()),
					'tipo_doc'   => 'F',
					'factura'    => '',
					'cod_cli'    => $row->cod_cli,
					'sclitipo'   => $tipoprec,
					'nombre'     => rtrim($row->nombre),
					'rifci'      => $row->rifci,
					'direc'      => rtrim($row->direc),
					'totals'     => 0,
					'iva'        => 0,
					'totalg'     => 0,
					'pfac'       => $numero,
					'descuento'  => floatval($row->mmargen)
				);

				$dbclipro = $this->db->escape($row->cod_cli);

				$itsel=array('TRIM(c.codigo) AS codigoa','c.descrip AS desca',
					'SUM(a.cana*IF(b.tipod=\'E\',1,-1)) AS cana',
					'a.precio AS preca','a.importe AS tota','c.iva',
					'ROUND(c.precio1*100/(100+c.iva),2) AS precio1',
					'ROUND(c.precio2*100/(100+c.iva),2) AS precio2',
					'ROUND(c.precio3*100/(100+c.iva),2) AS precio3',
					'ROUND(c.precio4*100/(100+c.iva),2) AS precio4','c.tipo','c.peso',
					'c.modides','c.maxven','c.minven'
				);

				$this->db->select($itsel);
				$this->db->from('itscon AS a');
				$this->db->join('scon   AS b','b.id=a.id_scon');
				$this->db->join('sinv   AS c','a.codigo=c.codigo');
				$this->db->where_in('b.tipod',array('E','R'));
				$this->db->where('b.tipo','C');
				$this->db->where('b.clipro',$row->cod_cli);
				$this->db->groupby('c.codigo');
				$this->db->having('cana >','0');

				$orden = $this->datasis->traevalor('SFACORDENIT','ORDEN DE LOS ARTICULOS');
				if($orden == 'alterno'){
					$this->db->orderby('c.alterno');
				}else{
					$this->db->orderby('c.codigo');
				}

				$i=0;
				$qquery = $this->db->get();
				foreach ($qquery->result() as $itrow){
					$_POST["codigoa_${i}"]  = rtrim($itrow->codigoa);
					$_POST["lote_${i}"]     = '0';
					$_POST["desca_${i}"]    = rtrim($itrow->desca);
					$_POST["cana_${i}"]     = $itrow->cana;

					// Actualiza los precios al del dia
					if($cprecio == 'S'){
						$obj='precio'.$tipoprec;
						$_POST["preca_${i}"] = $itrow->$obj;
						$_POST["tota_${i}"]  = $itrow->$obj*$itrow->cana;
					}else{
						$_POST["preca_${i}"] = $itrow->preca;
						$_POST["tota_${i}"]  = $itrow->tota;
					}

					$_POST["precio1_${i}"]  = $itrow->precio1;
					$_POST["precio2_${i}"]  = $itrow->precio2;
					$_POST["precio3_${i}"]  = $itrow->precio3;
					$_POST["precio4_${i}"]  = $itrow->precio4;
					$_POST["descu_${i}"]    = 0;
					$_POST["itiva_${i}"]    = $itrow->iva;
					$_POST["sinvpeso_${i}"] = $itrow->peso;
					$_POST["sinvtipo_${i}"] = $itrow->tipo;
					$_POST["detalle_${i}"]  = '';
					$_POST["combo_$i"]      = '';
					$_POST["sinvmodides_${i}"]  = $itrow->modides;
					$_POST["sinvmaxven_${i}"] = floatval($itrow->maxven);
					$_POST["sinvminven_${i}"] = floatval($itrow->minven);

					$i++;
				}

				// SFAC
				$_POST['bultos'] = '';
				$_POST['origen'] = 'SCON';

				$i=0;
				$_POST["tipo_${i}"]      = '';
				$_POST["num_ref_${i}"]   = '';
				$_POST["banco_${i}"]     = '';
				$_POST["monto_${i}"]     = 0;
				//$_POST["sfpafecha_${i}"] = '';

				$this->_modifica = true;
				$this->dataedit();
			}else{
				echo 'Pedido ya facturado';
			}
		}else{
			echo 'Pedido cerrado o ya fue facturado';
		}
	}

}
