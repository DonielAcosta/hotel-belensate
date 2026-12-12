<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
if (!defined('BASEPATH')) exit('No direct script access allowed');
class Libros extends Controller {

	function __construct() {
		parent::__construct();
		$this->load->library('rapyd');
		$this->datasis->modulo_id(504,1);
		$this->load->helper('date');
	}

	function index() {
		$this->instalar();
		$this->rapyd->load('datagrid');
		$this->load->helper('fecha');

		for($i=1;$i<=12;$i++){
			$pivot= str_pad($i, 2, '0', STR_PAD_LEFT);
			$mmes[$pivot]=$pivot.'-'.mesLetra($i);
		}
		for($i=date('Y'); $i>=date('Y')-6;$i--) $anhos[$i]=$i;

		$descarga=$genera=array();
		$query = $this->db->query("SELECT * FROM libros WHERE activo='S'");
		foreach ($query->result() as $row){
			if($row->tipo=='D')
				$descarga[]=array('accion'=>$row->metodo, 'nombre' => $row->nombre);
			else
				$genera[]=array('accion'=>$row->metodo, 'nombre' => $row->nombre,'estampa'=>$row->estampa,'fgenera'=>$row->fgenera);
		}

		
		$mk=mktime(0, 0 , 0, date('n')-1,date('j'), date('Y'));

		$msema = array(''=>'Sin Semanas');
		$query = $this->db->query('SELECT id, fecha FROM semanas WHERE YEAR(fecha)='.date('Y',$mk).' AND MONTH(fecha)='.date('m',$mk).'  ORDER BY fecha');
		if($query->num_rows() > 0){
			foreach($query->result() as $row)
				$msema[$row->id] = dbdate_to_human($row->fecha);
		}


		$checkbox="<input type='checkbox' name='generar[]' value='<#accion#>' title='<#accion#>' /> ";
		$submit = form_submit('<#accion#>', 'Generar');
		$sanio  = form_dropdown('year', $anhos, date('Y',$mk));
		$smes   = form_dropdown('mes',  $mmes,  date('m',$mk));
		$sema   = form_dropdown('sema', $msema);


		function obser($gene,$estampa,$metodo){
			if(empty($gene) || empty($estampa)) return "<span id='obs_${metodo}'>Niguna</span>";
			$hestampa=dbdate_to_human($estampa,'d/m/Y h:i a');
			$hgene=substr($gene,4).'/'.substr($gene,0,4);
			return "<span id='obs_${metodo}'>Generado el <b>${hestampa}</b> para el mes <b>${hgene}</b></span>";
		}

		$contribu= trim($this->datasis->traevalor('CONTRIBUYENTE'));
		$css = ($contribu=='ESPECIAL')? '':'display: none;';

		$gene = new DataGrid("Documento para el mes ${smes} del a&ntilde;o ${sanio} <span style='${css}'>Si es por semana indique cual: ${sema}</span>",$genera);
		$gene->use_function('obser');
		$gene->per_page = count($genera);
		$gene->column('Generar'  ,$checkbox);
		$gene->column('Documento','nombre');
		$gene->column('Observaciones','<obser><#fgenera#>|<#estampa#>|<#accion#></obser>');
		$gene->submit('enviar', 'Generar');
		$gene->build();

		$link='<a href="javascript:void(0);" title="<#accion#>" onclick="descarga(\'<#accion#>\');">Descargar</a>';
		$desca = new DataGrid("Descarga de documentos",$descarga);
		$desca->per_page = count($descarga);
		$desca->column('Descargar'  ,$link);
		$desca->column('Documento','nombre');
		$desca->build();

		$link  = site_url('finanzas/libros/generar');
		$link2 = site_url('finanzas/libros/getsemanas');

		$data['script']='<script type="text/javascript">
		$(document).ready(function(){
			$("form").submit(function() {
				geneDoc();
				return false;
			});
			$("#preloader").ready(function() {
				$("#preloader").hide();
			});
			$("select[name=\'mes\']").change(function() { getsem(); });
			$("select[name=\'year\']").change(function() { getsem(); });
			getsem();
		});

		function getsem(){
			ano = $("select[name=\'year\']").val();
			mes = $("select[name=\'mes\']").val();
			$.post("'.$link2.'",{ "ano": ano, "mes": mes },
				function(data){
					$("select[name=\'sema\']").html(data);
			});
		}

		function geneDoc(){
			$("#preloader").fadeIn("slow");
			$("#contenido").fadeOut("slow");
			var url = "'.$link.'";
			$.ajax({
				type: "POST",
				url: url,
				data: $("form").serialize(),
				success: function(msg){
					$("#preloader").fadeOut("slow");
					$("#contenido").fadeIn("slow");
					objs=$(":checked");
					$.each(objs, function() {
						$("#obs_"+this.value).text("Acaba de ser generado");
					});
				}
			});
		}

		function descarga(nombre){
			param=$("select[name=\'year\']").val()+$("select[name=\'mes\']").val()+$("select[name=\'sema\']").val();
			window.location="'.site_url('finanzas/libros').'/"+nombre+"/"+param;
		}
		</script>';

		if($this->secu->essuper()){
			$conf=anchor('finanzas/libros/configurar','Configurar');
		}else{
			$conf='';
		}

		$form=  form_open('/finanzas/libros');
		$data['content'] = $form.$gene->output.form_close().$desca->output.$conf;
		$data['title']   = heading('Generar libros Contables');
		$data['head']    = script('jquery.js').$this->rapyd->get_head();
		$data['extras']  = $this->load->view('view_preloader',array(),true);
		$this->load->view('view_ventanas', $data);
	}

	function getsemanas(){
		$ano   = $this->input->post('ano');
		$mes   = $this->input->post('mes');
		$dbano = intval($ano);
		$dbmes = intval($mes);
		echo "<option value='0'>Todo el mes</option>";
		if($dbmes>0 && $dbmes<13 && $dbano>1){
			$sql = 'SELECT id, fecha,fin FROM semanas WHERE YEAR(fecha)='.$dbano.' AND MONTH(fecha)='.$dbmes.'  ORDER BY fecha';
			$mSQL=$this->db->query($sql);
			if($mSQL){
				foreach($mSQL->result() AS $fila ){
					echo "<option value='".$fila->id."'>".dbdate_to_human($fila->fecha).' - '.dbdate_to_human($fila->fin)."</option>";
				}
			}
		} else {
			echo "<option value=''>Sin Semanas</option>";
		}
	}

	function generar(){
		if(empty($_POST['generar'])) return;
		foreach($_POST['generar'] as $gene){
			$mes  = $_POST['year'].$_POST['mes'];
			$sema = intval($_POST['sema']);

			$this->$gene($mes, $sema);
			$dbgene  = $this->db->escape($gene);
			$dbfgene = $this->db->escape($_POST['year'].$_POST['mes']);

			$mSQL = "UPDATE libros SET estampa=NOW(), fgenera=${dbfgene} WHERE metodo = ${dbgene}";
			$this->db->simple_query($mSQL);

			logusu('libros',"Generado ${gene} ${mes}-${sema}");
			echo "Generado ${gene} ${mes}-${sema}";
		}
	}

	// Calcular las semanas
	function diasEnElMes($year, $month, $day = 'Monday', $daysError = 3) {
		$dateString = 'first '.$day.' of '.$year.'-'.$month;
		if (!strtotime($dateString)) {
			throw new \Exception('"'.$dateString.'" is not a valid strtotime');
		}
		$startDay = new DateTime($dateString);
		if ($startDay->format('j') > $daysError) {
			$startDay->modify('- 7 days');
		}
		$days = array();
		while ($startDay->format('Y-m') <= $year.'-'.str_pad($month, 2, 0, STR_PAD_LEFT)) {
			$days[] = clone($startDay);
			$guarda = $startDay->format('Y-m-d');
			$mSQL   = $this->db->query('INSERT IGNORE INTO semanas SET fecha="'.$guarda.'", fin = DATE_ADD("'.$guarda.'", INTERVAL 6 DAY)');
			$startDay->modify('+ 7 days');
		}

		return $days;
	}

	// Calcular por quincenas
	function quinceEnElMes($year=2020, $month=9) {
		//A ver si ya genero
		$hay = $this->datasis->dameval('SELECT count(*) FROM semanas WHERE fecha=20200831 AND fin=20200915');
		if ($hay == 1){
			return;
		}
		// Borra y genera las nuevas fechas

		$this->db->query('DELETE FROM semanas WHERE fecha>=20200831');
		//Genera toda la vaina
		$this->db->query('INSERT IGNORE INTO semanas SET fecha="20200831", fin = "20200915"');
		$this->db->query('INSERT IGNORE INTO semanas SET fecha="20200916", fin = "20200930"');
		$i = 0;
		$desde = new DateTime('2020-10-01');
		while ( $i < 240 ) {
			$inicio = $desde->format( 'Y-m-d' );
			$hasta  = $desde->format( 'Y-m-15');
			$this->db->query('INSERT IGNORE INTO semanas SET fecha="'.$inicio.'", fin = "'.$hasta.'"');
			$inicio = $desde->format( 'Y-m-16' );
			$hasta  = $desde->format( 'Y-m-t' );
			$this->db->query('INSERT IGNORE INTO semanas SET fecha="'.$inicio.'", fin = "'.$hasta.'"');
			$desde  = $desde->modify('+1 month');
			$i++;
		}
		return;
	}


	//******************************************************************
	// Libros Excell
	function wlcexcel($mes=null) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('compras');
		compras::wlcexcel($mes);
	}
	// libros ventas fiscal
	function wlcexcel3($mes=null) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('compras');
		compras::wlcexcel($mes);
	}

	//libro de ventas basado en cierres z
	function wlvcierrez($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::wlvcierrez($mes);
	}

	//Libro de compras para supermercado
	function wlcsexcel($mes=null) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('comprassuper');
		comprassuper::wlcsexcel($mes);
	}

	//Libro de ventas con pto de ventas contribuyente normal supermercado
	function wlvexcelpdv1($mes=null) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::wlvexcelpdv1($mes);
	}

	function invresu($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('inventario');
		inventario::invresu($mes);
	}

	function wlvexcel($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::wlvexcel($mes,false);
	}

	function wlvexcelguion($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::wlvexcelguion($mes,false);
	}

	function wlvexcelfiscal($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		//parametros $fiscal $agrupa
		ventas::wlvexcel($mes,true);
	}

	function wlvexcelnogrup($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		//parametros $fiscal $agrupa
		ventas::wlvexcel($mes,false,false);
	}

	function wlvexcelnogrupfis($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		//parametros $fiscal $agrupa
		ventas::wlvexcel($mes,true,false);
	}

	//Libro de ventas no agrupados
	function wlvexcel2($mes=null){
		$this->wlvexcelnogrup($mes);
		//if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		//$this->_telefono('ventas');
		//ventas::wlvexcel2($mes);
	}

	//Libro de ventas fiscal
	function wlvexcel3($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::wlvexcel3($mes);
	}
	//Libro de ventas separado por sucursal
	function wlvexcelsucu($mes=null) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::wlvexcelfiscal($mes);
	}

	//Libro de ventas no agrupado
	function wlvexcel1($mes=null) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::wlvexcel1($mes);
	}

	function wlvexcelpdv($mes=null,$modalidad='M'){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::wlvexcelpdv($mes,$modalidad);
	}

	//libro de ventas con punto de ventas primera quincena
	function wlvexcelpdvq1($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::wlvexcelpdv($mes,'Q1');
	}

	//libro de ventas con punto de ventas Segunda quincena
	function wlvexcelpdvq2($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::wlvexcelpdv($mes,'Q2');
	}

	//libro de ventas con punto de ventas fiscal
	function wlvexcelpdvfiscal($mes=null,$modalidad='M'){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::wlvexcelpdvfiscal($mes,$modalidad);
	}

	//libro de ventas con punto de ventas primera quincena
	function wlvexcelpdvfiscalq1($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::wlvexcelpdvfiscal($mes,'Q1');
	}

	//libro de ventas con punto de ventas Segunda quincena
	function wlvexcelpdvfiscalq2($mes=null){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::wlvexcelpdvfiscal($mes,'Q2');
	}

	function wlvexcelpdvfiscal2($mes=null,$modalidad='M'){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::wlvexcelpdvfiscal2($mes,$modalidad);
	}

	//Libro de ventas personalizado
	function wlvpersonal($mes=null) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('personal');
		personal::wlv($mes);
	}

	//Libro de ventas personalizado
	function wlcpersonal($mes=null) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('personal');
		personal::wlc($mes);
	}


	function prorrata($mes=null) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('prorratas');
		$html=prorratas::prorrata($mes);
		$this->load->library('dompdf/cidompdf');
		$this->cidompdf->html2pdf($html,'Prorrata'.$mes,true);
	}


	//******************************************************************
	// GENERACION
	//
	function genecompras($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('compras');
		compras::genecompras($mes, $sema);
	}

	function geneventasfiscalpdv($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::geneventasfiscalpdv($mes, $sema);
	}

	function genesfmay($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::genesfmay($mes, $sema);
	}

	//Genera libro de ventas basado en sfacfiscal para supermercado
	function geneventassfacfiscal($mes=null, $sema=0){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventassuper');
		ventassuper::genesfacfiscalpdv($mes,$sema);
	}

	function geneventasfiscal($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::geneventasfiscal($mes, $sema);
	}

	function genegastos($mes=null, $sema=0){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('gastosycxp');
		gastosycxp::genegastos($mes, $sema);
	}

	function genecxp($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('gastosycxp');
		gastosycxp::genecxp($mes, $sema);
	}

	function genesfac($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::_genesfac($mes,false, $sema);
	}

	function genesfacfiscal($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::_genesfac($mes,true, $sema);
	}

	function genesfaccierrez($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ventas');
		ventas::genesfaccierrez($mes, $sema);
	}

	function genesmov($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ingresos');
		ingresos::genesmov($mes, $sema);
	}

	function geneotin($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('ingresos');
		ingresos::geneotin($mes, $sema);
	}

	function generest($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('hoteleria');
		hoteleria::generest($mes, $sema);
	}

	function genehotel($mes=null, $sema=0) {
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('hoteleria');
		hoteleria::genehotel($mes, $sema);
	}

	function geneinvresu($mes=null, $sema=0){
		if(!$this->_checkfecha($mes)) show_error('Parametro inv&aacute;lido');
		$this->_telefono('inventario');
		inventario::geneinvresu($mes, $sema);
	}

	//******************************************************************
	// METODOS PARA PROBAR
	//
	function depura($par=null){
		$libro=$gene=array();
		$par=(empty($par)) ? date('Ym',mktime(0, 0 , 0, date('n')-1,date('j'), date('Y'))) : $par;
		$reflection = new ReflectionClass('Libros');
		$aMethods = $reflection->getMethods();
		foreach($aMethods as $method){
			if($method->name=='generar') continue;
			if (preg_match("/^wl.*$/i",$method->name)) {
				$libro[]=anchor("finanzas/libros/$method->name/${par}",$method->name);
			}elseif(preg_match("/^gene.*$/i",$method->name)) {
				$gene[]=anchor("finanzas/libros/$method->name/${par}",$method->name);
			}

		}
		$data['content'] = '<table><tr><td>'.ul($libro).'</td><td>'.ul($gene).'</td></tr></table>';
		$data['title']   = heading('Prueba de los libros parametro '.$par);
		$data['head']    = '';
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// METODOS PRIVADOS
	//
	// Arregla montasa en scst
	function scstarretasa($mCONTROL) {
		$m         = 1;
		$mTASA     = $mREDUCIDA = $mSOBRETASA=$mMONTASA = $mMONREDU = $mMONADIC = $mATASAS= $mIVA= $mEXENTO = 0;
		$dbcontrol = $this->db->escape($mCONTROL);
		$query = $this->db->query("SELECT * FROM itscst WHERE control=${dbcontrol}");
		foreach ( $query->result() as $row ){
			if($mATASAS==0) $mATASAS = $this->datasis->ivaplica($row->fecha);
			$mIVA  = $row->iva;
			$mTOTA = $row->importe;
			if ( $mIVA == $mATASAS['tasa']) {
				$mTASA    += round($mTOTA*$mIVA/100,2);
				$mMONTASA += $mTOTA;
			} elseif ( $mIVA == $mATASAS['redutasa']) {
				$mREDUCIDA += round($mTOTA*$mIVA/100,2);
				$mMONREDU  += $mTOTA;
			} elseif ( $mIVA == $mATASAS['sobretasa']) {
				$mSOBRETASA += round($mTOTA*$mIVA/100,2);
				$mMONADIC   += $mTOTA;
			} elseif ( $mIVA == 0 ) {
				$mEXENTO += $mTOTA;
			}
		}
		$mSQL = "UPDATE scst SET exento=${mEXENTO}, tasa=${mTASA},montasa=${mMONTASA},reducida=${mREDUCIDA},monredu=${mMONREDU},sobretasa=${mSOBRETASA},monadic=${mMONADIC} WHERE control=${dbcontrol}";
		$this->db->simple_query($mSQL);
	}

	function _checkfecha($mes){
		$meco = $mes;
		if ( strlen($mes) > 6 )
			$meco = substr($mes,0,6);
		return ($meco>190000 && $meco <999999) ? true : false;
	}

	//Funcion que llama a las clases asociadas
	function _telefono($clase){
		require_once(APPPATH.'/controllers/finanzas/libros/'.$clase.'.php');
	}

	function _tasas($mes){
		$msql  = "SELECT tasa, redutasa, sobretasa FROM civa WHERE fecha<=${mes}01 ORDER BY fecha DESC LIMIT 1";
		$mivas = $this->db->query($msql);
		$mt    = $mivas->row();
		$mtasa['general']   = $mt->tasa;
		$mtasa['reducida']  = $mt->redutasa;
		$mtasa['adicional'] = $mt->sobretasa;
		return $mtasa;
	}

	function _arreglatasa($mTRANSAC){
		$mTASA =$mREDUCIDA=$mSOBRETASA = $mMONTASA =$mMONREDU = $mMONADIC = $mEXENTO= $mIVA= 0;
		$mATASAS   = '';
		$dbtransac = $this->db->escape($mTRANSAC);

		$query = $this->db->query("SELECT * FROM sitems WHERE transac=${dbtransac} AND tipoa<>'X'");
		foreach( $query->result() as $row ){
			if(empty($mATASAS)) $mATASAS = $this->datasis->ivaplica($row->fecha);
			$mIVA  = $row->iva;
			$mTOTA = $row->tota;
			if($mIVA == $mATASAS['tasa']){
				$mTASA    += round($mTOTA*$mIVA/100,2);
				$mMONTASA += $mTOTA;
			}elseif($mIVA == $mATASAS['redutasa']){
				$mREDUCIDA += round($mTOTA*$mIVA/100,2);
				$mMONREDU  += $mTOTA;
			}elseif($mIVA == $mATASAS['sobretasa']){
				$mSOBRETASA += round($mTOTA*$mIVA/100,2);
				$mMONADIC   += $mTOTA;
			}elseif($mIVA == 0){
				$mEXENTO += $mTOTA;
			}
		}
		$mSQL = "UPDATE sfac SET exento=${mEXENTO}, tasa=${mTASA}, montasa=${mMONTASA},reducida=${mREDUCIDA}, monredu=${mMONREDU}, sobretasa=${mSOBRETASA}, monadic=${mMONADIC} WHERE transac=${dbtransac}";
		$this->db->simple_query($mSQL);
	}


	function configurar(){
		$this->rapyd->load('datafilter','datagrid');
		$uri = anchor('finanzas/libros/cedit/show/<#metodo#>','<#nombre#>');
		$link=site_url('/finanzas/libros');
		$grid = new DataGrid('Seleccione las opciones que desea activar para el modulo');
		$grid->use_function('form_checkbox');
		$grid->db->select(array('nombre','IF(tipo="D","Descarga","Generar") AS tipo',' (activo="S") AS activo ','metodo'));
		$grid->db->from('libros');
		$grid->order_by('tipo','asc');
		$grid->column('Activo', '<form_checkbox><#metodo#>|<#metodo#>|<#activo#></form_checkbox>','align="center"');
		$grid->column('Nombre',$uri);
		$grid->column('Tipo'  ,'tipo');
		$grid->add('finanzas/libros/cedit/create');
		$grid->button('back',RAPYD_BUTTON_BACK, "javascript:window.location='${link}'", 'BL');
		$grid->build();
		//echo $grid->db->last_query();

		$link=site_url('/finanzas/libros/activar');
		$data['script']='<script type="text/javascript">
		$(document).ready(function() {
			$(":checkbox").click(function () {
				activar($(this).attr("value"));
			});
		});
		function activar(metodo){
			var url = "'.$link.'"+"/"+metodo;
			$.ajax({
				url: url,
				success: function(msg){
					if(msg=0)
						alert("Error");
				}
			});
		}
		</script>';
		$data['content'] = '<form>'.$grid->output.'</form>';
		$data['title']   = '<h1>Configuraci&oacute;n de libros</h1>';
		$data['head']    = script('jquery-1.2.6.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function activar($metodo){
		$dbmetodo = $this->db->escape($metodo);

		$ant = $this->datasis->dameval("SELECT activo FROM libros WHERE metodo = ${dbmetodo}");
		logusu('libros',"Activo/Desactivo metodo ${metodo}, valor anterior ${ant}");
		$mSQL = "UPDATE libros SET activo=IF(activo='S','N','S') WHERE metodo = ${dbmetodo}";
		echo $this->db->simple_query($mSQL);
	}

	function cedit(){
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Edici&oacute;n de caja', 'libros');
		$edit->back_url = site_url('finanzas/libros/configurar');

		$edit->metodo = new inputField('Metodo', 'metodo');
		$edit->metodo->rule = 'required';
		//$edit->metodo->mode = "autohide";

		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->option('G','Generar' );
		$edit->tipo->option('D','Descarga');

		$edit->activo = new dropdownField('Activo', 'activo');
		$edit->activo->option('S','Si');
		$edit->activo->option('N','No');

		$edit->nombre = new inputField('Nombre', 'nombre');

		$edit->buttons('modify', 'save', 'undo', 'delete', 'back');
		$edit->build();

		$data['content'] = $edit->output;
		$data['title']   = '<h1>Configuraci&oacute;n de libros</h1>';
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function instalar(){
		$mSQL="CREATE TABLE IF NOT EXISTS `libros` (
		  `metodo` varchar(50) NOT NULL default '',
		  `nombre` varchar(150) default NULL,
		  `activo` char(1) default NULL,
		  `tipo` char(1) default NULL,
		  `estampa` timestamp NOT NULL default CURRENT_TIMESTAMP,
		  `fgenera` char(6) default NULL,
		  PRIMARY KEY  (`metodo`)
		) ENGINE=MyISAM DEFAULT CHARSET=latin1";
		$this->db->simple_query($mSQL);


		if(!$this->db->table_exists('semanas')){
			$mSQL="
			CREATE TABLE semanas (
				id 		INT(11) NOT NULL AUTO_INCREMENT,
				fecha 	DATE NULL DEFAULT NULL,
				fin 	DATE NULL DEFAULT NULL,
				PRIMARY KEY (id),
				UNIQUE INDEX fechai (fecha)
			)
			COMMENT='Tabla de semanas'
			CHARSET=latin1
			ENGINE=MyISAM;";
			$this->db->simple_query($mSQL);
			// Generas las semanas si hace falta
			$semanas = $this->diasEnElMes('2018', '09');
			$semanas = $this->diasEnElMes('2018', '10');
			$semanas = $this->diasEnElMes('2018', '11');
			$semanas = $this->diasEnElMes('2018', '12');
			$this->db->simple_query('UPDATE semanas SET fecha="2018-09-01" WHERE fin="2018-09-09"');
		}

		$this->quinceEnElMes(date('Y'), date('m'));

		$data[]=array('metodo'=>'wlvexcelpdv'        ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas PDV');
		$data[]=array('metodo'=>'wlvexcelpdvq1'      ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas PDV Quincenta 1');
		$data[]=array('metodo'=>'wlvexcelpdvq2'      ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas PDV Quincenta 2');
		$data[]=array('metodo'=>'wlvexcelpdvfiscal'  ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas PDV Fiscal');
		$data[]=array('metodo'=>'wlvexcelpdvfiscal2' ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas PDV Fiscal V2');
		$data[]=array('metodo'=>'wlvexcelpdvfiscalq1','activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas PDV Quincenta 1 Fiscal');
		$data[]=array('metodo'=>'wlvexcelpdvfiscalq2','activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas PDV Quincenta 2 Fiscal');
		$data[]=array('metodo'=>'wlvexcel'           ,'activo'=>'S','tipo'=>'D' ,'nombre' => 'Libro de Ventas');
		$data[]=array('metodo'=>'wlvexcelguion'      ,'activo'=>'S','tipo'=>'D' ,'nombre' => 'Libro de Ventas con guiones');
		$data[]=array('metodo'=>'wlvexcelnogrup'     ,'activo'=>'S','tipo'=>'D' ,'nombre' => 'Libro de Ventas no Agrupadas');
		$data[]=array('metodo'=>'wlvexcelfiscal'     ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas Agrupadas Fiscal');
		$data[]=array('metodo'=>'wlvexcelnogrupfis'  ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas no Agrupadas Fiscal');
		$data[]=array('metodo'=>'wlvcierrez'         ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas basado en cierre Z');
		$data[]=array('metodo'=>'wlvexcelsucu'       ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas por Sucursal');
		$data[]=array('metodo'=>'wlvpersonal'        ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas Personalizado');
		$data[]=array('metodo'=>'wlcexcel'           ,'activo'=>'S','tipo'=>'D' ,'nombre' => 'Libro de Compras');
		$data[]=array('metodo'=>'wlcpersonal'        ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Compras Personalizado');
		$data[]=array('metodo'=>'wlcsexcel'          ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Compras Supermercado');
		$data[]=array('metodo'=>'wlvexcele'          ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Ventas  ESPECIAL');
		$data[]=array('metodo'=>'wlcexcele'          ,'activo'=>'N','tipo'=>'D' ,'nombre' => 'Libro de Compras ESPECIAL');
		$data[]=array('metodo'=>'prorrata'           ,'activo'=>'S','tipo'=>'D' ,'nombre' => 'Prorrata');
		$data[]=array('metodo'=>'invresu'            ,'activo'=>'S','tipo'=>'D' ,'nombre' => 'Libro de Inventario');

		$data[]=array('metodo'=>'genecompras'         ,'activo'=>'S','tipo'=>'G' ,'nombre' => 'Generar Libro de compras COMPRAS' );
		$data[]=array('metodo'=>'genesfaccierrez'     ,'activo'=>'N','tipo'=>'G' ,'nombre' => 'Generar Libro de ventas basado en cierre Z' );
		$data[]=array('metodo'=>'genegastos'          ,'activo'=>'S','tipo'=>'G' ,'nombre' => 'Generar Libro de compras GASTOS');
		$data[]=array('metodo'=>'genecxp'             ,'activo'=>'S','tipo'=>'G' ,'nombre' => 'Generar Libro de compras CXP');
		$data[]=array('metodo'=>'genesfac'            ,'activo'=>'S','tipo'=>'G' ,'nombre' => 'Generar Libro de ventas Facturas');
		$data[]=array('metodo'=>'genesfacfiscal'      ,'activo'=>'N','tipo'=>'G' ,'nombre' => 'Generar Libro de ventas Facturas Fiscal' );
		$data[]=array('metodo'=>'geneventasfiscalpdv' ,'activo'=>'N','tipo'=>'G' ,'nombre' => 'Generar Libro de ventas Fiscal PDV'   );
		$data[]=array('metodo'=>'genesfmay'           ,'activo'=>'N','tipo'=>'G' ,'nombre' => 'Generar Libro de ventas Facturas al mayor' );
		$data[]=array('metodo'=>'genesmov'            ,'activo'=>'S','tipo'=>'G' ,'nombre' => 'Generar Libro de ventas CXC');
		$data[]=array('metodo'=>'geneotin'            ,'activo'=>'S','tipo'=>'G' ,'nombre' => 'Generar Libro de ventas O.Ingresos');
		$data[]=array('metodo'=>'generest'            ,'activo'=>'N','tipo'=>'G' ,'nombre'  =>'Generar Libro de ventas Restaurante');
		$data[]=array('metodo'=>'genehotel'           ,'activo'=>'N','tipo'=>'G' ,'nombre'  =>'Generar Libro de ventas Hotel');
		$data[]=array('metodo'=>'geneventassfacfiscal','activo'=>'N','tipo'=>'G' ,'nombre'  =>'Generar Libro de ventas PDV de auditorias');
		$data[]=array('metodo'=>'geneinvresu'         ,'activo'=>'S','tipo'=>'G' ,'nombre' => 'Generar Libro de Inventario');

		foreach($data as $algo){
			$mSQL = $this->db->insert_string('libros', $algo);
			$this->db->simple_query($mSQL);
		}

		$campos = $this->db->list_fields('siva');
		if (!in_array('serie',$campos)){
			$mSQL="ALTER TABLE `siva`  ADD COLUMN `serie` VARCHAR(20) NULL DEFAULT NULL AFTER `serial`;";
			$this->db->simple_query($mSQL);
		}

		if (!in_array('afecta',$campos)){
			$mSQL="ALTER TABLE `siva`  ADD COLUMN `afecta` VARCHAR(10) NULL DEFAULT NULL AFTER `fafecta`";
			$this->db->simple_query($mSQL);
		}

		if (!in_array('cierrez',$campos)){
			$mSQL="ALTER TABLE `siva` ADD COLUMN `cierrez` VARCHAR(15) NULL DEFAULT NULL AFTER `serial`";
			$this->db->simple_query($mSQL);
		}

		if (!in_array('hora',$campos)){
			$mSQL="ALTER TABLE `siva` ADD `hora` TIME DEFAULT '0' NULL";
			$this->db->simple_query($mSQL);
		}

		if (!in_array('manual',$campos)){
			$mSQL="ALTER TABLE `siva` ADD COLUMN `manual` CHAR(1) NULL DEFAULT 'N' COMMENT 'Indica si el documento fue realizado manual o por sistema'";
			$this->db->simple_query($mSQL);
		}

		if (!in_array('reduiva',$campos)){
			$mSQL="ALTER TABLE `siva`
				ADD COLUMN `reduiva` DECIMAL(10,2) NULL DEFAULT '0' AFTER `manual`,
				ADD COLUMN `rebamonto` DECIMAL(17,2) NULL DEFAULT '0' AFTER `reduiva`";
			$this->db->simple_query($mSQL);
		}

		//if (!in_array('semana',$campos)){
		//	$mSQL="ALTER TABLE `siva` ADD COLUMN `semana` INT NOT NULL DEFAULT '0' AFTER `fechal`";
		//	$this->db->simple_query($mSQL);
		//}

		//$mSQL="ALTER TABLE `siva` CHANGE `numero` `numero` VARCHAR(50) NULL";
		//$this->db->simple_query($mSQL);

		//$mSQL="ALTER TABLE `siva` ADD `serial` CHAR(50) NULL";
		//$this->db->simple_query($mSQL);

		//$mSQL="ALTER TABLE `siva`  CHANGE COLUMN `nombre` `nombre` VARCHAR(200) NULL DEFAULT NULL AFTER `clipro`";
		//$this->db->simple_query($mSQL);

		//$mSQL="ALTER TABLE `siva`  CHANGE COLUMN `numero` `numero` VARCHAR(20) NOT NULL DEFAULT '' AFTER `fecha`";
		//$this->db->simple_query($mSQL);


		$campos = $this->db->list_fields('sfac');
		if(!in_array('manual'  ,$campos)){
			$this->db->query("ALTER TABLE `sfac` ADD COLUMN `manual` CHAR(50) NULL DEFAULT 'N'");
		}

		$campos=$this->db->list_fields('invresu');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE invresu DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE `invresu` ADD UNIQUE INDEX `mes_codigo` (`mes`, `codigo`);');
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!in_array('conver',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN conver  DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "CONVERSIONES" AFTER compras');
		}

		if(!in_array('mconver',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN mconver DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "CONVERSIONES" AFTER mcompras');
		}

		if(!in_array('ajuste',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN ajuste  DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "AJUSTES DE INVENTARIO" AFTER trans');
		}

		if(!in_array('majuste',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN majuste DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "AJUSTES DE INVENTARIO" AFTER mtrans ');
		}

		if(!in_array('entradas',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN entradas  DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "ENTRADAS TOTALES DE INVENTARIO"');
		}

		if(!in_array('salidas',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN salidas DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "SALIDAS TOTALES DE INVENTARIO"');
		}

		if(!in_array('mentradas',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN mentradas DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "MONTO ENTRADAS"');
		}

		if(!in_array('msalidas',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN msalidas DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "MONTO SALIDAS"');
		}

		if(!in_array('consigna',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN consigna DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "CONSIGNACIONE DE INVENTARIO"');
		}

		if(!in_array('mconsigna',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN mconsigna DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "MONTO CONSIGNACIONES DE INVENTARIO"');
		}

		if(!in_array('diff',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN diff DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "DIFERENCIA"');
		}

		if(!in_array('mdiff',$campos)){
			$this->db->simple_query('ALTER TABLE invresu ADD COLUMN mdiff DECIMAL(20,3) NULL DEFAULT "0.00" COMMENT "MONTO DIFERENCIA"');
		}

		if(!in_array('copromedio',$campos)){
			$this->db->simple_query('ALTER TABLE `invresu` ADD COLUMN `copromedio` DECIMAL(20,3) NULL DEFAULT "0.000" COMMENT "COSTO PROMEDIO CALCULADO DE COSTOS" AFTER `mdiff`');
		}

		if(!in_array('anio',$campos)){
			$this->db->simple_query('ALTER TABLE `invresu` ADD COLUMN `anio` INT(6) NULL DEFAULT NULL, ADD INDEX `anio` (`anio`)');
			$this->db->simple_query('UPDATE invresu SET anio = MID(mes,1,4)');
		}

		if(!in_array('fecha',$campos)){
			$this->db->simple_query('ALTER TABLE `invresu` ADD COLUMN `fecha` DATE NULL DEFAULT NULL AFTER `anio`');
			$this->db->simple_query('ALTER TABLE `invresu` ADD INDEX `fecha` (`fecha`)');
			$this->db->simple_query('UPDATE invresu SET fecha = LAST_DAY(CONCAT(mes,\'01\'))');
		}

	}
}
