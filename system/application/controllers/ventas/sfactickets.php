<?php
require_once('sfac.php');
class sfactickets extends sfac {
	var $mModulo='SFAC';
	var $titp='Facturaci&oacute;n ';
	var $tits='Facturaci&oacute;n';
	var $url ='ventas/sfactickets/';
	var $genesal   = true;
	var $_creanfac = false;
	var $_modifica = true;  //Modifica la Factura
	var $_sfpadiff = 0;

	function sfactickets(){
		parent::sfac();
	}

	function creafromticket($manual,$numero,$status=null){
		$this->_url = $this->url.'dataedit/insert';
		$i = $monto = 0;

		$sel=array('b.cliente AS cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','b.mmargen');
		$this->db->select($sel);
		$this->db->from('ticketitcli AS a');
		$this->db->join('scli AS b','a.cliente=b.cliente');
		$this->db->where('a.id',$numero);
		//$this->db->where('a.estado','A');
		$query = $this->db->get();

		if($query->num_rows() > 0 && $status=='create'){
			$row = $query->row();

			$tipoprec = (intval($row->tipo)>4)? 4 : (intval($row->tipo)==0)? 1 : $row->tipo;
			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'cajero'     => trim($this->secu->getcajero()),
				'vd'         => trim($this->secu->getvendedor()),
				'almacen'    => trim($this->secu->getalmacen()),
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

			$ticcod = $this->datasis->traevalor('SINVTICKET');
			if(!empty($ticcod)){ $ticcod = 'HORAT'; }
			$dbticcod  = $this->db->escape($ticcod);
			$horatrow  = $this->datasis->damerow("SELECT descrip,iva,precio1,precio2,precio3,precio4,tipo FROM sinv WHERE codigo=${dbticcod}");
			$dbcliente = $this->db->escape($row->cod_cli);

			//Marca las que va a facturar
			$sql = "UPDATE ticketitcli SET factura='PENF' WHERE estado='A' AND cliente=${dbcliente}";
			$ban = $this->db->simple_query($sql);

			//Servicio de tickets standar
			$sql = "SELECT SUM(COALESCE(a.montohora*a.hora,0)) AS monto, SUM(a.hora) AS horas
			FROM ticketitcli AS a
			LEFT JOIN sinv AS b ON a.codigo=b.codigo
			WHERE a.estado='A' AND a.cliente=${dbcliente} AND a.factura='PENF' AND b.codigo IS NULL";
			$qquery = $this->db->query($sql);
			if($qquery->num_rows()>0){
				foreach($qquery->result() as $itrrow){
					if($itrrow->horas<=0) continue;
					$preca = round(($itrrow->monto/(1+($horatrow['iva']/100)))/$itrrow->horas,2);

					$_POST['codigoa_'.$i]   = $ticcod;
					$_POST['lote_'.$i]      = 0;
					$_POST['desca_'.$i]     = $horatrow['descrip'];
					$_POST['detalle_'.$i]   = $horatrow['descrip'];
					$_POST['cana_'.$i]      = $itrrow->horas;
					$_POST['preca_'.$i]     = $preca;
					$_POST['tota_'.$i]      = round($preca*$itrrow->horas,2);
					$_POST['precio1_'.$i]   = $horatrow['precio1'];
					$_POST['precio2_'.$i]   = $horatrow['precio2'];
					$_POST['precio3_'.$i]   = $horatrow['precio3'];
					$_POST['precio4_'.$i]   = $horatrow['precio4'];
					$_POST['descu_'.$i]     = 0;
					$_POST['itiva_'.$i]     = $horatrow['iva'];
					$_POST['sinvpeso_'.$i]  = 0;
					$_POST['sinvtipo_'.$i]  = $horatrow['tipo'];

					$monto += round($_POST['tota_'.$i]*(1+($horatrow['iva']/100)),2);
					$i++;
				}
			}

			//Servicios especiales
			$sql = "SELECT  TRIM(b.codigo) AS codigo, TRIM(a.descrip) AS descrip, a.monto, b.descrip AS sinvdescrip,
				b.precio1, b.precio2, b.precio3, b.precio4, b.tipo, b.iva
			FROM ticketitcli AS a
			JOIN sinv AS b ON a.codigo=b.codigo
			WHERE a.estado='A' AND a.monto>0 AND a.factura='PENF' AND a.cliente=${dbcliente}";
			$qquery = $this->db->query($sql);
			if($qquery->num_rows()>0){
				foreach($qquery->result() as $itrrow){
					$preca = round($itrrow->monto/(1+($itrrow->iva/100)),2);

					$_POST['codigoa_'.$i]   = $itrrow->codigo;
					$_POST['lote_'.$i]      = 0;
					$_POST['desca_'.$i]     = $itrrow->sinvdescrip;
					$_POST['detalle_'.$i]   = $itrrow->descrip;
					$_POST['cana_'.$i]      = 1;
					$_POST['preca_'.$i]     = $preca;
					$_POST['tota_'.$i]      = $preca;
					$_POST['precio1_'.$i]   = $itrrow->precio1;
					$_POST['precio2_'.$i]   = $itrrow->precio2;
					$_POST['precio3_'.$i]   = $itrrow->precio3;
					$_POST['precio4_'.$i]   = $itrrow->precio4;
					$_POST['descu_'.$i]     = 0;
					$_POST['itiva_'.$i]     = $itrrow->iva;
					$_POST['sinvpeso_'.$i]  = 0;
					$_POST['sinvtipo_'.$i]  = $itrrow->tipo;

					$monto += round($_POST['tota_'.$i]*(1+($itrrow->iva/100)),2);
					$i++;
				}
			}

			if($monto>0){
				$_POST['tipo_0']      = '';
				$_POST['sfpafecha_0'] = '';
				$_POST['num_ref_0']   = '';
				$_POST['banco_0']     = '';
				$_POST['monto_0']     = $monto;

				$this->_modifica = true;
				$this->dataedit();
			}else{
				echo 'No hay tickets con monto para facturar';
			}
		}else{
			echo 'Ticket invalido';
		}
	}

	function _post_insert($do,$action='I'){
		$numero  = $do->get('numero');
		$tipo_doc= $do->get('tipo_doc');
		$cod_cli = $do->get('cod_cli');

		parent::_post_insert($do,$action);

		if($tipo_doc=='F'){
			$dbnumero = $this->db->escape($numero);
			$dbcod_cli= $this->db->escape($cod_cli);
			$mSQL="UPDATE ticketitcli SET factura=${dbnumero}, estado='F' WHERE factura='PENF' AND estado='A'  AND cliente=${dbcod_cli}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sfac');}
		}

		return true;
	}

}
