<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH . 'application/controllers/ventas/pfac.php');
class Pfaccerix extends Pfac {

	function __construct(){
		parent::__construct();
		$this->secu->login_uuid($this->uri->segment(4));
	}

	//Recibe y guarda los pedidos de Cerix
	function cpfac($uuid){
		//header('Cache-Control: no-cache, must-revalidate');
		header('Content-type: application/json');
		session_write_close();
		$this->load->library('rapyd');
		$coor=false;
		if(isset($_POST['lat']) && isset($_POST['lon']) && isset($_POST['acc'])){
			$lat = floatval($_POST['lat']);
			$lon = floatval($_POST['lon']);
			$acc = floatval($_POST['acc']);

			unset($_POST['lat']);
			unset($_POST['lon']);
			unset($_POST['acc']);
			$coor=true;
		}

		$sal=array('error'=>'','op'=>false,'numero'=>'');
		$i = 0;
		$rt=$this->secu->login_uuid($uuid);
		if($rt===false){
			$sal['error'] = 'Error de autentificacion.';
			$sal['op']    = false;
			$sal['numero']= '';
			echo json_encode($sal);
			logusu('dispmoviles',$uuid);
			return false;
		}

		$idscli  = $this->input->post('idscli');
		if(empty($idscli)){
			$sal['error'] = 'Error en la data.';
			$sal['op']    = false;
			$sal['numero']= '';
			echo json_encode($sal);
			return false;
		}

		$dbidscli= $this->db->escape($idscli);
		$mSQL="SELECT cliente,nombre,rifci,dire11,tipo FROM scli WHERE id=${dbidscli}";
		$sclirow = $this->datasis->damerow($mSQL);
		if(count($sclirow)!=5){
			$sal['error'] = 'Cliente no existe';
			$sal['op']    = false;
			$sal['numero']= '';
			echo json_encode($sal);
			return false;
		}
		unset($_POST['idscli']);

		if(isset($_POST['observa'])){
			$observa=$_POST['observa'].' '.'Cerix '.substr($uuid,-8);
		}else{
			$observa = '';
		}

		$_POST['btn_submit'] = 'Guardar';
		$_POST['fecha']      = date('d/m/Y');
		$_POST['vd']         = $this->secu->vendedor;
		$_POST['cod_cli']    = $sclirow['cliente'];
		$_POST['sclitipo']   = $sclirow['tipo'];
		$_POST['nombre']     = $sclirow['nombre'];
		$_POST['rifci']      = $sclirow['rifci'];
		$_POST['direc']      = $sclirow['dire11'];
		$_POST['observa']    = $observa;
		$_POST['observ1']    = '';
		$_POST['mmargen']    = 0;
		$_POST['status']     = 'A';

		$_POST['totals'] = $_POST['iva'] = $_POST['totalg'] = $_POST['peso'] = $i = 0;

		while(1){
			if(!isset($_POST['idsinv'.$i])) break;
			$idsinv=$this->db->escape($_POST['idsinv'.$i]);
			unset($_POST['idsinv'.$i]);
			$mSQL="SELECT codigo,descrip,precio1,precio2,precio3,precio4,iva,peso,tipo,ultimo,pond,formcal FROM sinv WHERE id=${idsinv}";
			$sinvrow = $this->datasis->damerow($mSQL);
			if(count($sinvrow)!=12) continue;

			$_POST['codigoa_'.$i] = trim($sinvrow['codigo']);
			$_POST['desca_'.$i]   = $sinvrow['descrip'];
			$_POST['dxapli_'.$i]  = '';
			$_POST['tota_'.$i]    = $_POST['cana_'.$i]*$_POST['preca_'.$i];
			$_POST['precio1_'.$i] = $sinvrow['precio1'];
			$_POST['precio2_'.$i] = $sinvrow['precio2'];
			$_POST['precio3_'.$i] = $sinvrow['precio3'];
			$_POST['precio4_'.$i] = $sinvrow['precio4'];
			$_POST['itiva_'.$i]   = $sinvrow['iva'];
			$_POST['sinvpeso_'.$i]= $sinvrow['peso'];
			$_POST['sinvtipo_'.$i]= $sinvrow['tipo'];
			$_POST['itcosto_'.$i] = $sinvrow['ultimo'];
			$_POST['itpvp_'.$i]   = $sinvrow['precio1'];
			$_POST['mmargen_'.$i] = 0;
			$_POST['pond_'.$i]    = $sinvrow['pond'];
			$_POST['ultimo_'.$i]  = $sinvrow['ultimo'];
			$_POST['formcal_'.$i] = $sinvrow['formcal'];
			$_POST['pm_'.$i]      = 0;
			$_POST['precat_'.$i]  = 0;

			$iva=round($_POST['tota_'.$i] *$_POST['itiva_'.$i]/100,2);
			$_POST['totals']    += $_POST['tota_'.$i]  ;
			$_POST['iva']       += $iva;
			$_POST['totalg']    += $_POST['tota_'.$i]+$iva ;

			$i++;
		}
		if($i==0){
			$sal['error'] = 'Pedido sin productos';
			$sal['op']    = 0;
			$sal['numero']= '';
			echo json_encode($sal);
			return false;
		}
		//memowrite($_POST['cod_cli'].' '.$this->session->userdata('usuario'),'Dispmovil 3');

		$this->genesal=false;
		ob_start();
			parent::dataedit();
			$_result=ob_get_contents();
		@ob_end_clean();
		//memowrite($_result.'  '.$this->session->userdata('usuario'),'Dispmovil');
		$res = json_decode($_result,true);

		if($res['status']=='A'){
			$sal['error'] = '';
			$sal['op']    = 1;
			$sal['numero']= $this->insert_numero;

			if($coor && strlen($this->insert_numero)>0){
				$mSQL = "UPDATE pfac SET lat=${lat}, lon=${lon}, acc=${acc} WHERE numero=".$this->db->escape($this->insert_numero);
				$ban=$this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'dispmoviles'); }
			}

		}else{
			logusu('dispmoviles',"No subio pedido ${uuid} Cliente:".$sclirow['cliente'].' Vendedor: '.$this->secu->vendedor.' Mensaje: '.$res['mensaje']);
			$sal['error'] = $res['mensaje'];
			$sal['op']    = 0;
			$sal['numero']= '';
		}
		echo json_encode($sal);

	}

	function chpreca($preca, $ind){
		$pviejo = $this->datasis->traevalor('CERIXPRECIOVIEJO','Permite que cerix pasen pedidos con precios viejos (S/N)');
		if($pviejo=='S'){
			return true;
		}else{
			return parent::chpreca($preca, $ind);
		}
	}

}
