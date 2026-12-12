<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH . 'application/controllers/ventas/pfac.php');
class Dispmoviles extends Controller {

	function __construct(){
		parent::__construct();
		//$this->load->library("rapyd");
		//$this->sucu=$this->datasis->traevalor('NROSUCU');
	}

	function index(){

	}

	//******************************************************************
	//  Interfaces uri
	//
	function uri($clave,$metodo,$vend,$cajero){
		$obj='_'.$metodo;
		if(!method_exists($this,$obj)) show_404('page');
		//$this->$obj($vend);
	}

	function sincro($tabla,$uuid){
		session_write_close();
		header('Cache-Control: no-cache, must-revalidate');
		header('Content-type: application/json');
		if(empty($uuid)){
			echo '[]';
			logusu('dispmoviles',"Acceso prohibido ${uuid} ${tabla}");
			return false; }
		$dbuuid    = $this->db->escape($uuid);
		$pragmaver = intval($this->input->post('pragmaver'));
		$tquick    = $this->input->post('quick');
		if(!function_exists('boolval')){
			if(is_numeric($tquick)){
				$quick = intval($tquick);
			}else{
				$quick = ($tquick=='true');
			}
		}else{
			$quick = boolval($tquick);
		}

		$vend=$this->datasis->dameval('SELECT vendedor FROM usuario WHERE activo=\'S\' AND uuid='.$dbuuid);
		if(empty($vend)){
			echo '[]';
			return false;
		}
		$dbvend = $this->db->escape($vend);

		if($this->db->char_set=='latin1'){
			$escape = function($val){
				if(is_numeric($val) && preg_match('/^((0+\.)|[1-9]+)[0-9]*\.?[0-9]+$/',$val)){
					$val=$val+0;
					if($val==0.0) $val=0;
					if(is_infinite($val))
						return 0;
					else
						return $val;
				}elseif(is_null($val)){
					return '';
				}else{

					//Convierte los caracteres de us-ascii
					$val =str_replace(chr(165),utf8_decode('Ñ'),$val);
					$val =str_replace(chr(164),utf8_decode('ñ'),$val);
					$val =str_replace(chr(166),utf8_decode('º'),$val);
					$val =str_replace(chr(167),utf8_decode('º'),$val);
					$val=utf8_encode($val);
					return $val;
				}
			};
		}else{
			$escape = function($val){
				if(is_numeric($val) && preg_match('/^[0-9]*\.?[0-9]+$/',$val)){
					$val=$val+0;
					if(is_infinite($val))
						return 0;
					else
						return $val;
				}elseif(is_null($val)){
					return '';
				}else{
					//Convierte los caracteres de us-ascii
					$val =str_replace(chr(165),'Ñ',$val);
					$val =str_replace(chr(164),'ñ',$val);
					$val =str_replace(chr(166),'º',$val);
					$val =str_replace(chr(167),'º',$val);
					return $val;
				}
			};
		}

		$nnombre  = trim($this->datasis->dameval('SELECT nombre FROM vend WHERE vendedor='.$dbvend));
		if($tabla=='config'){
			$nombre  = $escape($nnombre);
			$clave   = sha1($this->datasis->traevalor('CLAVESFAC'));
			$minpre  = intval($this->datasis->traevalor('SFACPRECIOMINIMO'));
			if($this->datasis->traevalor('CERIXCAMBIAPRECIO','Permite cambiar los precios en Cerix (S,N)')=='N'){
				$cprecio = 0;
			}else{
				$cprecio = 1;
			}

			$perpre  = 0;
			$rt=array(
				$clave  ,// v_pclave
				$cprecio,// v_cprecio
				$nombre ,// v_nvende
				$minpre ,// v_minpre
				$perpre  // v_perpre
			);
			if($pragmaver>=5){
				$rt[] = $escape(trim($this->datasis->traevalor('TITULO1'))); //titulo
				$rt[] = trim($this->datasis->traevalor('RIF')); //rif
			}

			echo json_encode(array($rt));
			logusu('dispmoviles',"Sincronizo ${vend} ${uuid} ${nnombre} ${tabla} pragmaver:${pragmaver} quick:${tquick}");
			return '';
		}

		$wsinv   = '';
		$almacen = $this->datasis->dameval('SELECT almacen FROM usuario WHERE uuid='.$dbuuid);
		if(empty($almacen)){
			$existen='a.existen';
			$exdes  ='a.exdes';
			$join   ='';
			if($quick){
				$wsinv=' AND a.existen>0';
			}
		}else{
			$existen='COALESCE(b.existen,0)';
			$exdes  = 0;
			if($quick){
				$join  = 'JOIN itsinv AS b ON a.codigo=b.codigo AND b.alma='.$this->db->escape($almacen);
				$wsinv = ' AND b.existen>0';
			}else{
				$join  = 'LEFT JOIN itsinv AS b ON a.codigo=b.codigo AND b.alma='.$this->db->escape($almacen);
			}
		}

		$mSQL = array();
		$sinvadd = '';
		if($pragmaver>=4){
			$sinvadd .= ",a.unidad, a.fracci, SUM(c.sinv_id IS NOT NULL) AS foto";
		}

		if($pragmaver>=6){
			//N = Recien llegado
			//P = Promocionar
			//D = Nada
			$ffec = date('Y-m-d',mktime (0,0,0,date('n'),date('j')-10));
			$sinvadd .= ",IF(COALESCE(a.pfecha1,0)>='${ffec}','N','D') AS promo";
		}

		if($pragmaver>=7){
			$copt = $this->datasis->traevalor('CERIXOPCIONAL','Campo opcional para busqueda en el cerix Ej: CONCAT_WS(\' \',a.modelo,a.alterno)');
			$copt = trim($copt);
			if(empty($copt)){
				$sinvadd .= ',TRIM(a.alterno) AS opcional';
			}else{
				$sinvadd .= ",${copt} AS opcional";
			}
		}

		if($pragmaver>=8){
			$sinvadd .= ",ABS(COALESCE(a.peso,0)) AS peso";
		}

		if($pragmaver>=10){
			$sinvadd .= ",IF(COALESCE(a.minven,0)>0 AND a.minven<a.maxven,a.minven,0) AS minven, IF(COALESCE(a.maxven,0)>0 AND a.minven<a.maxven,a.maxven,0) AS maxven, a.premin ";
		}

		if($pragmaver>=11){
			$sinvadd .= ", a.preciomar AS pvmarcado ";
		}

		$mprecios = "
			ROUND((a.precio1/(1+(a.iva/100))),2) AS base1,
			ROUND((a.precio2/(1+(a.iva/100))),2) AS base2,
			ROUND((a.precio3/(1+(a.iva/100))),2) AS base3,
			ROUND((a.precio4/(1+(a.iva/100))),2) AS base4,
			a.ultimo AS costo,
		";

		$mSQL['sinv'] = "
			SELECT
			a.id,
			TRIM(a.codigo)  AS codigo,
			TRIM(a.descrip) AS descrip,
			${mprecios}
			a.iva    AS iva,
			a.bonifica,
			a.bonicant,
			UNIX_TIMESTAMP(a.fdesde) AS fdesde,
			UNIX_TIMESTAMP(a.fhasta) AS fhasta,
			${existen}*(a.activo='S') AS existen,
			TRIM(a.clave) AS clave,
			a.tdecimal,
			a.activo,
			${exdes} AS pedido,
			a.marca
			${sinvadd}
			FROM sinv AS a ${join}
			LEFT JOIN sinvfot AS c ON a.id=c.sinv_id
			WHERE a.tipo='Articulo' AND a.base1>0 AND a.base2>0 AND a.base3>0 AND a.base3>0 AND a.ultimo>0 AND a.activo='S' ${wsinv}
			GROUP BY a.id";

		$scliadd='';
		if($pragmaver>=3){
			$scliadd = ",GROUP_CONCAT( DISTINCT COALESCE(d.dia,'') SEPARATOR '') AS datencion, a.latitud,a.longitud";
		}

		if($pragmaver>=12){
			$scliadd .= ",
			MAX(IF(d.dia='1' AND e.vende=${dbvend},d.pos,0)) AS d1,
			MAX(IF(d.dia='2' AND e.vende=${dbvend},d.pos,0)) AS d2,
			MAX(IF(d.dia='3' AND e.vende=${dbvend},d.pos,0)) AS d3,
			MAX(IF(d.dia='4' AND e.vende=${dbvend},d.pos,0)) AS d4,
			MAX(IF(d.dia='5' AND e.vende=${dbvend},d.pos,0)) AS d5,
			MAX(IF(d.dia='6' AND e.vende=${dbvend},d.pos,0)) AS d6,
			MAX(IF(d.dia='7' AND e.vende=${dbvend},d.pos,0)) AS d7,
			'S' AS tact";
		}

		$wscli='';
		if($quick){
			$wscli=' AND a.modifi >= '.date('Ymd',mktime(0, 0, 0, date('n'), date('j')-2));
		}

		$mSQL['scli'] = "SELECT DISTINCT a.id,
			TRIM(a.cliente) AS cliente, TRIM(a.nombre) AS nombre,CONCAT_WS('-',TRIM(a.dire11),TRIM(a.dire12)) AS direc,
			TRIM(a.ciudad) AS ciudad,TRIM(a.telefono) AS telefono,TRIM(a.rifci) AS rifci,TRIM(a.email) AS email,
			TRIM(a.repre) AS repre,TRIM(a.tipo) AS tipo,
			COALESCE(SUM(IF(b.tipo_doc IN ('NC','AN'),-1,1)*(b.monto-b.abonos)),0) AS vsaldo,
			a.limite AS csaldo,formap
			,COALESCE((SELECT COUNT(DISTINCT aa.maestra) FROM sfac AS aa WHERE aa.cod_cli=a.cliente AND aa.fecha>=CONCAT(EXTRACT(YEAR_MONTH FROM CURDATE()),'01') AND aa.tipo_doc='F' AND aa.entregable<>'N'),0) AS numfac
			,COALESCE((SELECT COUNT(DISTINCT aa.maestra) FROM sfac AS aa WHERE aa.cod_cli=a.cliente AND aa.fecha>=CONCAT(EXTRACT(YEAR_MONTH FROM CURDATE()),'01') AND aa.tipo_doc='D'),0) AS numdev
			${scliadd}
			FROM scli AS a
			LEFT JOIN smov AS b ON a.cliente=b.cod_cli AND b.tipo_doc NOT IN ('AB') AND b.monto>b.abonos

			LEFT JOIN sclitrut AS d ON a.cliente=d.cliente
			LEFT JOIN sclirut  AS e ON d.ruta=e.ruta

			WHERE (a.vendedor=${dbvend} OR a.cobrador=${dbvend} OR e.vende=${dbvend}) AND a.tipo>0 ${wscli}
			GROUP BY a.cliente
			ORDER BY a.nombre LIMIT 1000";

		$mSQL['tarjeta'] = "SELECT id, TRIM(tipo) AS tipo,TRIM(nombre) AS nombre,tipo IN ('CH','DE') AS pideban FROM tarjeta";

		$mSQL['tban']    = "SELECT a.id,TRIM(cod_banc) AS cod_banc,TRIM(nomb_banc) AS nom_banc FROM tban";

		if($tabla=='ssitems'){
			$id_scli = intval($this->input->post('idscli'));
			if($id_scli>0){
				$cliente  = trim($this->datasis->dameval('SELECT cliente FROM scli WHERE id='.$id_scli));
				$dbcliente= $this->db->escape($cliente);
				$dbfecha  = date('Ymd',mktime(0, 0, 0, date('n'), date('j')-7));
				$mSQL['ssitems']  = "SELECT
					b.descrip,
					CONCAT(a.tipoa,a.numa) AS factura,
					b.codigo, IF(a.tipoa='D',-1,1)*a.cana AS cana, DATE_FORMAT(a.fecha,'%d/%m/%y') AS fecha,c.id
					FROM sitems AS a
					JOIN sinv   AS b ON a.codigoa=b.codigo
					JOIN sfac   AS c ON a.numa=c.numero AND a.tipoa=c.tipo_doc
					WHERE c.cod_cli=${dbcliente} AND a.fecha>=${dbfecha} AND c.referen<>'P' AND a.tipoa<>'X'
					ORDER BY c.id DESC";
			}
		}

		if(!isset($mSQL[$tabla])){ return false; }

		$sql  = $mSQL[$tabla];
		$data = $itdata = array();

		$query  = $this->db->query($sql);
		$ccount = $query->num_rows();

		//$itdata['sql'] = $sqlite[$tabla];
		$cana=0;
		foreach ($query->result_array() as $row){
			$cana++;
			if($tabla=='scli'){
				$tipo=intval($row['tipo']);
				if($tipo<1 || $tipo>4){
					$row['tipo']=1;
				}
			}

			$itdata = array_map($escape,array_values($row));
			if($tabla=='scli'){
				if($row['vsaldo']!=0){
					$dbscli = $this->db->escape($row['cliente']);
					$mSQL = "SELECT CONCAT(tipo_doc,TRIM(numero)) AS Numero,DATE_FORMAT(fecha, '%d/%m/%Y') AS Fecha, IF(tipo_doc IN ('AN','NC'),'-',IF(DATEDIFF(CURDATE(),vence)<0,0,DATEDIFF(CURDATE(),vence))) AS Dias,IF(tipo_doc IN ('AN','NC'),-1,1)*(monto-abonos) AS Saldo FROM smov WHERE tipo_doc NOT IN ('AB') AND monto>abonos AND cod_cli=${dbscli} ORDER BY fecha DESC";
					$qq   = $this->db->query($mSQL);
					$count= $qq->num_rows();
					if($count > 0){
						$itdata[]=json_encode($qq->result());
					}else{
						$itdata[]='';
					}
				}else{
					$itdata[]='';
				}
			}

			$data[] = $itdata;
		}

		echo json_encode($data);
		logusu('dispmoviles',"Sincronizo ${vend} ${uuid} ${nnombre} ${tabla} (${cana}) almacen:${almacen} registros:${ccount} pragmaver:${pragmaver} quick:${tquick}");
	}

	function ping(){
		session_write_close();
		$uuid = $this->input->post('uuid');
		if($uuid===false){ echo '0'; return false;}
		$rt=$this->secu->login_uuidmd5($uuid);
		if($rt===false){
			echo '0';
		}else{
			echo '1';
		}
	}

	//******************************************************************
	//Recibe y guarda los pedidos de Cerix
	function pfac($uuid){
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

		//Para probar
		//$_POST = array(
		//	'idscli'  => 486,
		//	'observa' => '',
		//	'idsinv0' => 5198,
		//	'cana_0'  => 5,
		//	'preca_0' => 141.07
		//);
		//***********

		$sal=array('error'=>'','op'=>false,'numero'=>'');
		$i = 0;
		$rt=$this->secu->login_uuid($uuid);
		if($rt===false){
			$sal['error'] = 'Error de autentificacion.';
			$sal['op']    = false;
			$sal['numero']= '';
			echo json_encode($sal);
			return false;
		}

		$idscli  = $this->input->post('idscli');
		if(empty($idscli)){
			$sal['error']  = 'Error en la data.';
			$sal['op']     = false;
			$sal['numero'] = '';
			echo json_encode($sal);
			return false;
		}

		$dbidscli = $this->db->escape($idscli);
		$mSQL     = "SELECT cliente,nombre,rifci,dire11,tipo FROM scli WHERE id=${dbidscli}";
		$sclirow  = $this->datasis->damerow($mSQL);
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

			//$_POST['cana_'.$i]    = 0;
			//$_POST['preca_'.$i]   = 66.75;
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

		$this->genesal=false;
		ob_start();
			pfac::dataedit();
			$_result=ob_get_contents();
		@ob_end_clean();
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

	function chcodigoa($codigo){
		return pfac::chcodigoa($codigo);
	}

	function chpreca($preca, $ind){
		$pviejo = $this->datasis->traevalor('CERIXPRECIOVIEJO','Permite que cerix pasen pedidos con precios viejos (S/N)');
		if($pviejo=='S'){
			return true;
		}else{
			return pfac::chpreca($preca, $ind);
		}
	}

	function _pre_insert($do){
		$this->load->library('rapyd');
		return pfac::_pre_insert($do);
	}

	function _post_insert($do){
		$this->load->library('rapyd');
		pfac:: _post_insert($do);
	}

	function _pre_update($do){
		$this->load->library('rapyd');
		return false;
	}

	function _post_update($do){
		$this->load->library('rapyd');
		return false;
	}

	function _pre_delete($do){
		$this->load->library('rapyd');
		return false;
	}

	function _post_delete($do){
		return false;
	}

	function foto($id,$pos=0){
		$id =intval($id);
		$pos=intval($pos);
		$nombre=$this->datasis->dameval("SELECT nombre FROM sinvfot WHERE sinv_id=${id} ORDER BY principal DESC LIMIT ${pos},1");

		$this->load->library('path');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/inventario/Image');
		$this->upload_path =$path->getPath().'/';

		$path=new Path();
		$path->setPath($_SERVER['DOCUMENT_ROOT']);
		$path->append($this->upload_path);
		$path->append($nombre);

		if(!empty($nombre) && file_exists($path->getPath())){
			header('Content-type: image/jpg');
			$data = file_get_contents($path->getPath());
		}else{
			header('Content-type: image/jpg');
			$path=new Path();
			$path->setPath($_SERVER['DOCUMENT_ROOT']);
			$path->append($this->config->item('base_url'));
			$path->append('images/ndisp.jpg');
			$data = file_get_contents($path->getPath());
		}
		echo $data;
	}

	function md5foto($id,$pos=0){
		session_write_close();
		header('Cache-Control: no-cache, must-revalidate');
		header('Content-type: application/json');

		$md5     = $this->input->post('md5');
		$md5uuid = $this->input->post('uuid');
		$rt=$this->secu->login_uuidmd5($md5uuid);
		if($rt===false){  return false; }
		if($md5===false){ return false; }
		$id =intval($id);
		$pos=intval($pos);
		$nombre=$this->datasis->dameval("SELECT nombre FROM sinvfot WHERE sinv_id=${id} ORDER BY principal DESC LIMIT ${pos},1");

		$this->load->library('path');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/inventario/Image');
		$this->upload_path =$path->getPath().'/';

		$path=new Path();
		$path->setPath($_SERVER['DOCUMENT_ROOT']);
		$path->append($this->upload_path);
		$path->append($nombre);

		$rt=array('status'=>'N');
		if(!empty($nombre) && file_exists($path->getPath())){
			$md5file = md5_file($path->getPath());
			if($md5file==$md5){
				$rt['status']='S';
			}
		}else{
			$rt['status']='E';
		}
		echo json_encode($rt);
	}

//***********************
// Metodos para exportar
//***********************
	function _data($vend){
		$metodos=array('sinv2','scli','tarjeta','tban');
		foreach($metodos AS $metodo){
			$obj='_'.$metodo;
			$this->$obj($vend);
			echo "{%%}\n";
		}
	}


	function _sinv($vend){
		set_time_limit(600);
		$query = $this->db->query("SELECT  codigo, descrip, precio1,precio2,precio3,precio4,margen1,margen2,margen3,margen4, base1,base2,base3,base4,ultimo AS costo, iva FROM sinv LIMIT 10");
		foreach ($query->result_array() as $row){
			$cadena=implode('{%}',$row)."\n";
			echo $cadena;
		}
	}

	function _sinv2($vend){
		set_time_limit(600);
		$query = $this->db->query("SELECT  codigo, descrip, base1,base2,base3,base4,ultimo AS costo, iva,1 AS bonifica,10 AS bonicant, UNIX_TIMESTAMP(fdesde),UNIX_TIMESTAMP(fhasta) FROM sinv WHERE activo='S' AND tipo='Articulo' AND base1>0 AND base2>0 AND base3>0 AND base3>0 AND ultimo>0  LIMIT 120");
		foreach ($query->result_array() as $row){
			$cadena=implode('{%}',$row)."\n";
			echo $cadena;
		}
	}

	function _scli($vend){
		set_time_limit(600);
		$query = $this->db->query("SELECT cliente, nombre,dire11,ciudad,telefono,rifci,email,repre,tipo, 0 AS vsaldo,0 AS csaldo,formap FROM scli ORDER BY nombre LIMIT 150");
		foreach ($query->result_array() as $row){
			$cadena=implode('{%}',$row)."\n";
			#$cadena=str_replace('','',$cadena);
		echo $cadena;
		}
	}

	function _tarjeta($vend){
		set_time_limit(600);
		$query = $this->db->query("SELECT tipo,nombre,tipo IN ('CH','DE') FROM tarjeta");
		foreach ($query->result_array() as $row){
			$cadena=implode('{%}',$row)."\n";
			echo $cadena;
		}
	}

	function _tban($vend){
		set_time_limit(600);
		$query = $this->db->query("SELECT cod_banc,nomb_banc FROM tban");
		foreach ($query->result_array() as $row){
			$cadena=implode('{%}',$row)."\n";
			echo $cadena;
		}
	}

	//******************************************************************
	// sincro prueba
	function transmitir($tabla,$uuid='321'){
		session_write_close();
		header('Cache-Control: no-cache, must-revalidate');
		header('Content-type: application/json');
/*
		if(empty($uuid)){
			echo '[]';
			logusu('dispmoviles',"Acceso prohibido ${uuid} ${tabla}");
			return false; 
		}
*/
		$dbuuid    = $this->db->escape($uuid);
		$pragmaver = intval($this->input->post('pragmaver'));
		$tquick    = $this->input->post('quick');
		if(!function_exists('boolval')){
			if(is_numeric($tquick)){
				$quick = intval($tquick);
			}else{
				$quick = ($tquick=='true');
			}
		}else{
			$quick = boolval($tquick);
		}

		$vend = $this->datasis->dameval('SELECT vendedor FROM usuario WHERE activo="S" AND us_codigo="321"');
		if(empty($vend)){
			echo '[]';
			return false;
		}
		$dbvend = $this->db->escape($vend);

		if($this->db->char_set=='latin1'){
			$escape = function($val){
				if(is_numeric($val) && preg_match('/^((0+\.)|[1-9]+)[0-9]*\.?[0-9]+$/',$val)){
					$val=$val+0;
					if($val==0.0) $val=0;
					if(is_infinite($val))
						return 0;
					else
						return $val;
				}elseif(is_null($val)){
					return '';
				}else{

					//Convierte los caracteres de us-ascii
					$val =str_replace(chr(165),utf8_decode('Ñ'),$val);
					$val =str_replace(chr(164),utf8_decode('ñ'),$val);
					$val =str_replace(chr(166),utf8_decode('º'),$val);
					$val =str_replace(chr(167),utf8_decode('º'),$val);
					$val=utf8_encode($val);
					return $val;
				}
			};
		}else{
			$escape = function($val){
				if(is_numeric($val) && preg_match('/^[0-9]*\.?[0-9]+$/',$val)){
					$val=$val+0;
					if(is_infinite($val))
						return 0;
					else
						return $val;
				}elseif(is_null($val)){
					return '';
				}else{
					//Convierte los caracteres de us-ascii
					$val =str_replace(chr(165),'Ñ',$val);
					$val =str_replace(chr(164),'ñ',$val);
					$val =str_replace(chr(166),'º',$val);
					$val =str_replace(chr(167),'º',$val);
					return $val;
				}
			};
		}

		$nnombre  = trim($this->datasis->dameval('SELECT nombre FROM vend WHERE vendedor='.$dbvend));
		if($tabla=='config'){
			$nombre  = $escape($nnombre);
			$clave   = sha1($this->datasis->traevalor('CLAVESFAC'));
			$minpre  = intval($this->datasis->traevalor('SFACPRECIOMINIMO'));
			if($this->datasis->traevalor('CERIXCAMBIAPRECIO','Permite cambiar los precios en Cerix (S,N)')=='N'){
				$cprecio = 0;
			}else{
				$cprecio = 1;
			}

			$perpre  = 0;
			$rt=array(
				$clave  ,// v_pclave
				$cprecio,// v_cprecio
				$nombre ,// v_nvende
				$minpre ,// v_minpre
				$perpre  // v_perpre
			);
			if($pragmaver>=5){
				$rt[] = $escape(trim($this->datasis->traevalor('TITULO1'))); //titulo
				$rt[] = trim($this->datasis->traevalor('RIF')); //rif
			}

			echo json_encode(array($rt));
			logusu('dispmoviles',"Sincronizo ${vend} ${uuid} ${nnombre} ${tabla} pragmaver:${pragmaver} quick:${tquick}");
			return '';
		}

		$wsinv   = '';
		$almacen = $this->datasis->dameval('SELECT almacen FROM usuario WHERE us_codigo="321"');
		if(empty($almacen)){
			$existen='a.existen';
			$exdes  ='a.exdes';
			$join   ='';
			if($quick){
				$wsinv=' AND a.existen>0';
			}
		}else{
			$existen='COALESCE(b.existen,0)';
			$exdes  = 0;
			if($quick){
				$join  = 'JOIN itsinv AS b ON a.codigo=b.codigo AND b.alma='.$this->db->escape($almacen);
				$wsinv = ' AND b.existen>0';
			}else{
				$join  = 'LEFT JOIN itsinv AS b ON a.codigo=b.codigo AND b.alma='.$this->db->escape($almacen);
			}
		}

		$mSQL = array();
		$sinvadd = '';
		if($pragmaver>=4){
			$sinvadd .= ",a.unidad, a.fracci, SUM(c.sinv_id IS NOT NULL) AS foto";
		}

		if($pragmaver>=6){
			//N = Recien llegado
			//P = Promocionar
			//D = Nada
			$ffec = date('Y-m-d',mktime (0,0,0,date('n'),date('j')-10));
			$sinvadd .= ",IF(COALESCE(a.pfecha1,0)>='${ffec}','N','D') AS promo";
		}

		if($pragmaver>=7){
			$copt = $this->datasis->traevalor('CERIXOPCIONAL','Campo opcional para busqueda en el cerix Ej: CONCAT_WS(\' \',a.modelo,a.alterno)');
			$copt = trim($copt);
			if(empty($copt)){
				$sinvadd .= ',TRIM(a.alterno) AS opcional';
			}else{
				$sinvadd .= ",${copt} AS opcional";
			}
		}

		if($pragmaver>=8){
			$sinvadd .= ",ABS(COALESCE(a.peso,0)) AS peso";
		}

		if($pragmaver>=10){
			$sinvadd .= ",IF(COALESCE(a.minven,0)>0 AND a.minven<a.maxven,a.minven,0) AS minven, IF(COALESCE(a.maxven,0)>0 AND a.minven<a.maxven,a.maxven,0) AS maxven, a.premin ";
		}

		if($pragmaver>=11){
			$sinvadd .= ", a.preciomar AS pvmarcado ";
		}

		$mprecios = "
			ROUND((a.precio1/(1+(a.iva/100))),2) AS base1,
			ROUND((a.precio2/(1+(a.iva/100))),2) AS base2,
			ROUND((a.precio3/(1+(a.iva/100))),2) AS base3,
			ROUND((a.precio4/(1+(a.iva/100))),2) AS base4,
			a.ultimo AS costo,
		";
$wsinv = '';
		$mSQL['sinv'] = "
			SELECT
			a.id,
			TRIM(a.codigo)  AS codigo,
			TRIM(a.descrip) AS descrip,
			${mprecios}
			a.iva    AS iva,
			a.bonifica,
			a.bonicant,
			UNIX_TIMESTAMP(a.fdesde) AS fdesde,
			UNIX_TIMESTAMP(a.fhasta) AS fhasta,
			${existen}*(a.activo='S') AS existen,
			TRIM(a.clave) AS clave,
			a.tdecimal,
			a.activo,
			${exdes} AS pedido,
			a.marca
			${sinvadd}
			FROM sinv AS a ${join}
			LEFT JOIN sinvfot AS c ON a.id=c.sinv_id
			WHERE MID(a.tipo,1,1)='A' AND a.base1>0 AND a.base2>0 AND a.base3>0 
				  AND a.base3>0 AND a.ultimo>0 AND a.activo='S' 
			GROUP BY a.id";
//print_r($mSQL['sinv']);die();
		$scliadd='';
		if($pragmaver>=3){
			$scliadd = ",GROUP_CONCAT( DISTINCT COALESCE(d.dia,'') SEPARATOR '') AS datencion, a.latitud,a.longitud";
		}

		if($pragmaver>=12){
			$scliadd .= ",
			MAX(IF(d.dia='1' AND e.vende=${dbvend},d.pos,0)) AS d1,
			MAX(IF(d.dia='2' AND e.vende=${dbvend},d.pos,0)) AS d2,
			MAX(IF(d.dia='3' AND e.vende=${dbvend},d.pos,0)) AS d3,
			MAX(IF(d.dia='4' AND e.vende=${dbvend},d.pos,0)) AS d4,
			MAX(IF(d.dia='5' AND e.vende=${dbvend},d.pos,0)) AS d5,
			MAX(IF(d.dia='6' AND e.vende=${dbvend},d.pos,0)) AS d6,
			MAX(IF(d.dia='7' AND e.vende=${dbvend},d.pos,0)) AS d7,
			'S' AS tact";
		}

		$wscli='';
		if($quick){
			$wscli=' AND a.modifi >= '.date('Ymd',mktime(0, 0, 0, date('n'), date('j')-2));
		}

		$mSQL['scli'] = "
			SELECT DISTINCT a.id,
			TRIM(a.cliente) AS cliente, TRIM(a.nombre) AS nombre,CONCAT_WS('-',TRIM(a.dire11),TRIM(a.dire12)) AS direc,
			TRIM(a.ciudad) AS ciudad,TRIM(a.telefono) AS telefono,TRIM(a.rifci) AS rifci,TRIM(a.email) AS email,
			TRIM(a.repre) AS repre,TRIM(a.tipo) AS tipo,
			COALESCE(SUM(IF(b.tipo_doc IN ('NC','AN'),-1,1)*(b.monto-b.abonos)),0) AS vsaldo,
			a.limite AS csaldo,formap
			,COALESCE((SELECT COUNT(DISTINCT aa.maestra) FROM sfac AS aa WHERE aa.cod_cli=a.cliente AND aa.fecha>=CONCAT(EXTRACT(YEAR_MONTH FROM CURDATE()),'01') AND aa.tipo_doc='F' AND aa.entregable<>'N'),0) AS numfac
			,COALESCE((SELECT COUNT(DISTINCT aa.maestra) FROM sfac AS aa WHERE aa.cod_cli=a.cliente AND aa.fecha>=CONCAT(EXTRACT(YEAR_MONTH FROM CURDATE()),'01') AND aa.tipo_doc='D'),0) AS numdev
			FROM scli AS a
			LEFT JOIN smov AS b ON a.cliente=b.cod_cli AND b.tipo_doc NOT IN ('AB') AND b.monto>b.abonos
			LEFT JOIN sclitrut AS d ON a.cliente=d.cliente
			LEFT JOIN sclirut  AS e ON d.ruta=e.ruta
			WHERE (a.vendedor=${dbvend} OR a.cobrador=${dbvend} OR e.vende=${dbvend}) AND a.tipo>0 
			GROUP BY a.cliente
			ORDER BY a.nombre LIMIT 50";

		$mSQL['tarjeta'] = "SELECT id, TRIM(tipo) AS tipo,TRIM(nombre) AS nombre,tipo IN ('CH','DE') AS pideban FROM tarjeta";

		$mSQL['tban']    = "SELECT a.id,TRIM(cod_banc) AS cod_banc,TRIM(nomb_banc) AS nom_banc FROM tban";

		if($tabla=='ssitems'){
			$id_scli = intval($this->input->post('idscli'));
			if($id_scli>0){
				$cliente  = trim($this->datasis->dameval('SELECT cliente FROM scli WHERE id='.$id_scli));
				$dbcliente= $this->db->escape($cliente);
				$dbfecha  = date('Ymd',mktime(0, 0, 0, date('n'), date('j')-7));
				$mSQL['ssitems']  = "SELECT
					b.descrip,
					CONCAT(a.tipoa,a.numa) AS factura,
					b.codigo, IF(a.tipoa='D',-1,1)*a.cana AS cana, DATE_FORMAT(a.fecha,'%d/%m/%y') AS fecha,c.id
					FROM sitems AS a
					JOIN sinv   AS b ON a.codigoa=b.codigo
					JOIN sfac   AS c ON a.numa=c.numero AND a.tipoa=c.tipo_doc
					WHERE c.cod_cli=${dbcliente} AND a.fecha>=${dbfecha} AND c.referen<>'P' AND a.tipoa<>'X'
					ORDER BY c.id DESC";
			}
		}

		if(!isset($mSQL[$tabla])){ return false; }

		$sql  = $mSQL[$tabla];
		$data = $itdata = array();

		$query  = $this->db->query($sql);
		$ccount = $query->num_rows();

		$cana=0;
		foreach ($query->result_array() as $row){
			$cana++;
			if($tabla=='scli'){
				$tipo=intval($row['tipo']);
				if($tipo<1 || $tipo>4){
					$row['tipo']=1;
				}
			}

			$itdata = array_map($escape,array_values($row));
			if($tabla=='scli'){
				if($row['vsaldo']!=0){
					$dbscli = $this->db->escape($row['cliente']);
					$mSQL = "SELECT CONCAT(tipo_doc,TRIM(numero)) AS Numero,DATE_FORMAT(fecha, '%d/%m/%Y') AS Fecha, IF(tipo_doc IN ('AN','NC'),'-',IF(DATEDIFF(CURDATE(),vence)<0,0,DATEDIFF(CURDATE(),vence))) AS Dias,IF(tipo_doc IN ('AN','NC'),-1,1)*(monto-abonos) AS Saldo FROM smov WHERE tipo_doc NOT IN ('AB') AND monto>abonos AND cod_cli=${dbscli} ORDER BY fecha DESC";
					$qq   = $this->db->query($mSQL);
					$count= $qq->num_rows();
					if($count > 0){
						$itdata[]=json_encode($qq->result());
					}else{
						$itdata[]='';
					}
				}else{
					$itdata[]='';
				}
			}

			$data[] = $itdata;
		}

		echo json_encode($data);
		logusu('dispmoviles',"Sincronizo ${vend} ${uuid} ${nnombre} ${tabla} (${cana}) almacen:${almacen} registros:${ccount} pragmaver:${pragmaver} quick:${tquick}");
	}


}
