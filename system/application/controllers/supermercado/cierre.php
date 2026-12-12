<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Cierre extends Controller {

	function __construct(){
		parent::__construct();
		$this->load->helper('text');
		$this->load->library("rapyd");
		$this->datasis->modulo_id('108',1);
		//$this->rapyd->set_connection('supermer');
		//$this->load->database('supermer',TRUE);
	}

	function index() {
		$this->instala();

		$this->rapyd->load("datagrid");
		$this->rapyd->load("datafilter");
		$atts = array(
			'width'      => '800',
			'height'     => '600',
			'scrollbars' => 'yes',
			'status'     => 'yes',
			'resizable'  => 'yes',
			'screenx'    => '0',
			'screeny'    => '0');
		$titulo  = anchor_popup('supermercado/lresumen', ' Ver Resumen de caja',$atts)." <---> ";
		$titulo .= anchor_popup('supermercado/lresumen/indext',' Ver Resumen de todas las cajas',$atts);

		$filter = new DataFilter($titulo);
		$filter->fecha = new dateonlyField("Fecha","fecha","d/m/Y");
		$filter->fecha->size =11;
		$filter->fecha->clause="where";
		$filter->fecha->operator="=";
		$filter->fecha->insertValue=date("Y-m-d");

		$filter->buttons("reset","search");
		$filter->build();
		$data['content'] = $filter->output;

		function iconcaja($caja,$cajero,$fecha){
			$CI =& get_instance();
			$cerrado = $CI->datasis->dameval("SELECT numero FROM dine WHERE caja='$caja' AND cajero='$cajero' AND fecha='$fecha' ");
			$atts=array('align'=>'LEFT','border'=>'0');
			$fecha=str_replace('-','',$fecha);
			$reversar = anchor('supermercado/cierre/reverso/'.$cerrado, 'Reversar');

			$atRI = array(
				'width'     => '800','height' => '600',
				'scrollbars'=> 'yes','status' => 'yes',
				'resizable' => 'yes','screenx'=> '0',
				'screeny'   => '0');
			if (!empty($cerrado))
				return image('caja_cerrada.gif',"Caja Cerrada: $caja",$atts)."<h3>Caja: $caja</h3><br><center>".anchor_popup("/supermercado/cierre/doccierre/$cerrado",'Ver Cuadre',$atRI).' '.anchor_popup("/supermercado/cierre/ventasdia/$fecha/$caja",'Detalle de Ventas',$atRI).' '.$reversar.'</center>';
			else
				return image('caja_abierta.gif',"Caja Abierta: $caja",$atts)."<h3>Caja: $caja</h3>".'<center><a href='.site_url("supermercado/cierre/forcierre/$caja/$cajero/$fecha").'>Cerrar Cajero</a></center>';
		}
		$data['forma'] ='';
		if($this->rapyd->uri->is_set("search") AND !empty($filter->fecha->value)){
			$fecha=$filter->fecha->value;
			$grid = new DataGrid('Cierre de cajas para la fecha: '.$filter->fecha->value);
			$select=array('viefac.caja', 'viefac.cajero', 'fecha as qfecha' ,'SUM(viefac.gtotal) monto', 'scaj.nombre as name', 'sum(TRUNCATE(gtotal/60000,0)) cupon');
			$grid->db->select($select);
			$grid->db->from('viefac');
			$grid->db->join('scaj','scaj.cajero=viefac.cajero','LEFT');
			$grid->db->groupby("viefac.caja,viefac.cajero");
			$grid->use_function('iconcaja','number_format');
			$grid->column("Status/Caja" ,"<iconcaja><#caja#>|<#cajero#>|<#qfecha#></iconcaja>",'align="RIGHT"');
			$grid->column("Cajero"      ,"cajero",'align="RIGHT"');
			$grid->column("Nombre"      ,"name");
			$grid->column("Ventas Bs"   ,"<number_format><#monto#>|2|,|.</number_format>",'align="RIGHT"');
			$grid->column("Cupones"     ,"<number_format><#cupon#>|0|,|.</number_format>",'align="RIGHT"');
			$grid->build();
			$data['content'] .= $grid->output;
			//echo $grid->db->last_query();
		}
		$data['title']   = "<h1>Cierre de Caja</h1>";
		$data["head"]    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Cierre
	function forcierre() {
		$this->rapyd->load("datagrid2");
		$this->rapyd->load("datagrid");
		$this->rapyd->load("fields");

		$caja    = $this->uri->segment(4);
		$cajero  = $this->uri->segment(5);
		$qfecha  = $this->uri->segment(6);
		if (!$caja or !$cajero or !$qfecha ) redirect('/supermercado/cierre');

		$numfor = "',','.'";  //formato de numeros
		
		$tefectivo = 0;
		
		$tasad  = $this->datasis->tasafecha($qfecha,'oficial','USD');
		$tasae  = $this->datasis->tasafecha($qfecha,'oficial','EUR');
		$tasap  = $this->datasis->tasafecha($qfecha,'oficial','COP');

		$efectivo=array();
		$atts    =array('class'=>'inputnum','size'=>'15','align'=>'right');
		$attsr   =array('class'=>'inputnum','size'=>'15','align'=>'right','readonly'=>'readonly');
		$catts   =array('class'=>'inputnum','size'=>'15' ,'align'=>'right');

		$mSQL  = '
		SELECT a.tipo, 1 denomina, a.moneda,
		if(a.moneda="VES",1,(SELECT oficial FROM monecam WHERE monecam.moneda=a.moneda AND monecam.fecha<="'.$qfecha.'" ORDER BY monecam.fecha DESC LIMIT 1)) equivalencia, 
		round((SELECT SUM(monto) FROM viepag WHERE viepag.caja="'.$caja.'" AND viepag.cajero="'.$cajero.'" AND viepag.f_factura="'.$qfecha.'" AND viepag.tipo=a.tipo ORDER BY viepag.fecha DESC LIMIT 1),2) sistema,
		a.nombre
		FROM tarjeta a
		WHERE efectivo = "S" AND activo="S" 
		ORDER BY a.moneda DESC
		';

		$i=0;
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			if($row->moneda=='VES') $valor=1;
			if($row->moneda=='EUR') $valor=$tasae;
			if($row->moneda=='COP') $valor=1/$tasap;
			if($row->moneda=='USD') $valor=$tasad;

			// Monto
			//$catts['name']=$catts['id']=$row->tipo.$row->denomina;
			$catts['name']      = 'EFE'.$i;
			$catts['id']        = 'EFE'.$i; 
			$catts['onKeyDown'] = $catts['onKeyUp']="opera($valor,'".$catts['id']."');";
			$monto              = form_input($catts);

			//Segun sistema
			$attsr['name']  = $attsr['id']='TEFE'.$i;
			$attsr['value'] = 0.00;
			$sistema        = form_input($attsr);

			$att_p=array('class'=>'input','size'=>'5','align'=>'center','readonly'=>'readonly');
			$att_p['name']  = 'ETIPO'.$i;
			$att_p['value'] = $row->tipo;
			$denom=form_input($att_p);

			$pasa=array();
			$pasa['denom']    = $denom; //$row->tipo.' '.$row->nombre;
			$pasa['monto']    = $monto;
			$pasa['sistema']  = $sistema;
			$pasa['montosis'] = nformat($row->sistema);
		
			if($row->moneda=='VES')
				$pasa['tipo'] = 'EFECTIVO ';
			else                     
				$pasa['tipo'] = 'DIVISAS';

			$efectivo[] = $pasa;
			$tefectivo += $row->sistema;
			$i++;
		}

		$query->free_result();
		$efe_filas = $i;
		$pasa=array();

		$atts['name']=$atts['id'] = 'TOTRAS';
		$atts['onChange']="montosolo('".$atts['name']."');tefectivo();";
		$total = form_input($atts);

		$pasa['denom']    = 'Monto';
		$pasa['cant']     = '';
		$pasa['sistema']  = $total;
		$pasa['montosis'] = '';
		$pasa['monto']    = '';
		$pasa['tipo']     = 'Otras Denominaciones';
		$efectivo[]       = $pasa;

		$pasa=array();
		$atts['name'] = $atts['id']='TFONDO';
		$total        = form_input($atts);

		$pasa['denom']    = 'Fondo de Caja';
		$pasa['sistema']  = $total;
		$pasa['montosis'] = '';
		$pasa['monto']    = '';
		$pasa['tipo']     = 'Fondo de caja (-)';
		$efectivo[]       = $pasa;

		$pasa=array();
		$attsr['name'] = $attsr['id']='EFETOTAL';
		$total         = form_input($attsr);

		$pasa['denom']    = 'TOTAL';
		$pasa['sistema']  = $total;
		$pasa['montosis'] = '';
		$pasa['monto']    = '';
		$pasa['tipo']     = 'Total Efectivo';
		$efectivo[]       = $pasa;

		$pasa=array();
		$msistema=$tefectivo;  //$this->datasis->dameval("SELECT sum(monto) FROM viepag WHERE caja=$caja AND cajero=$cajero AND fecha=$qfecha AND tipo IN ('EF','DP') AND SUBSTRING(numero,1,1)<>'X' ");
		$attsr['value']   = number_format($msistema,'2');
		$attsr['name']    = $attsr['id']='EFESISTEMA';
		$total            = form_input($attsr);

		$pasa['denom']    ='SISTEMA';
		$pasa['sistema']  = $total;
		$pasa['montosis'] ='';
		$pasa['monto']    = '';
		$pasa['tipo']     ='Total Efectivo';
		$efectivo[]       = $pasa;
		$attsr['value']   = '';
		$query->free_result();
		//fin efectivo
		
		
//print_r($efectivo);die();

		$mSQL="
		SELECT a.concepto, a.descrip, sum(b.monto) sistema
		FROM tardet a JOIN viepag b ON b.banco=a.concepto
		WHERE a.tarjeta='CT' AND b.tipo='CT' AND b.caja='$caja' AND b.cajero='$cajero' AND b.fecha='${qfecha}' AND SUBSTRING(b.numero,1,1)<>'X'
		GROUP BY a.concepto 
		UNION ALL
		SELECT concepto, descrip, '0' sistema 
		FROM tardet 
		WHERE tarjeta='CT' AND concepto NOT IN (
			SELECT a.concepto FROM tardet a JOIN viepag b ON b.banco=a.concepto
			WHERE a.tarjeta='CT' AND b.tipo='CT' AND b.caja='$caja' AND b.cajero='$cajero' AND b.fecha='${qfecha}'  AND SUBSTRING(b.numero,1,1)<>'X'
			GROUP BY a.concepto
		)
		ORDER BY concepto";
		$i           = 0;
		$ctsistema   = 0;
		$js_cesArray = array();
		$cestatiket  = array();
		$query       = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$catts['name']    = $catts['id']='CCESTA'.$row->concepto;
			$cantidad         = form_input($catts);

			$atts['name']     = $atts['id']='TCESTA'.$row->concepto;
			$js_cesArray[]    = $row->concepto;
			$atts['onChange'] = "montosolo('".$atts['name']."'); tcestatiket();";
			$monto            = form_input($atts).form_hidden('TCESTA_T'.$i,$row->concepto);

			$attsr['name']    = $attsr['id']='SCESTA'.$row->concepto;
			$attsr['value']   = number_format($row->sistema,'2');
			$sistema          = form_input($attsr);
			$attsr['value']   = '';

			$pasa=array();
			$pasa['descrip']  = '<b>'.$row->concepto.'</b> '.$row->descrip;
			$pasa['cant']     = $cantidad;
			$pasa['monto']    = $monto;
			$pasa['sistema']  = $sistema;
			$i++;
			$cestatiket[] = $pasa;
			$ctsistema   += $row->sistema;
		}
		$ces_filas=$i;
		$query->free_result();

		$mSQL="
		SELECT a.tipo,a.nombre, round(sum(b.monto),2) sistema
		FROM tarjeta a 
		JOIN viepag b ON a.tipo=b.tipo
		WHERE a.tipo NOT IN ('CT','NC','ND', 'DE','IR','DP') AND 
			  b.caja = '$caja' AND b.cajero='$cajero' AND 
			  b.fecha = '${qfecha}' AND 
			  SUBSTRING(b.numero,1,1)<>'X' AND 
			  a.efectivo<>'S'
		GROUP BY a.tipo 
		UNION ALL 
		SELECT tipo,nombre, '0' sistema  
		FROM tarjeta
		WHERE tipo NOT IN (
			SELECT tipo 
			FROM  viepag 
			WHERE caja='$caja' AND cajero='$cajero' AND fecha='${qfecha}' 
			GROUP BY tipo
		)
		AND tipo NOT IN ('CT','NC','ND', 'DE','IR','DP') 
		AND efectivo<>'S'
		ORDER BY tipo
		";
		$i=0;
		$fpsistema=0;
		$tarjetas=array();
		$js_ofpArray=array();
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$catts['name']=$catts['id']='COFP'.$row->tipo;
			$cantidad = form_input($catts);

			$atts['name']=$atts['id']='TOFP'.$row->tipo;
			$atts['values']=0;
			$js_ofpArray[]=$row->tipo;
			$atts['onChange']="montosolo('".$atts['name']."'); totrasfpa();";
			$monto = form_input($atts).form_hidden('TOFP_T'.$i,$row->tipo);

			$attsr['name']=$attsr['id']='SOFP'.$row->tipo;
			$attsr['value']=number_format($row->sistema,'2');
			$sistema = form_input($attsr);
			$attsr['value']='';

			$pasa=array();
			$pasa['descrip']='<b>CA'.$row->tipo.'</b> '.$row->nombre;
			$pasa['cant']   =$cantidad;
			$pasa['monto']  =$monto;
			$pasa['sistema']=$sistema;
			$fpsistema+=$row->sistema;
			$tarjetas[]=$pasa;
			$i++;
		}
		$otr_filas=$i;
		$query->free_result();

		$attsr   =array('class'=>'inputnum','size'=>'20','align'=>'right','readonly'=>'readonly');

		$attRecEfe=$attSisEfe=$attDifEfe=$attsr;
		$attRecEfe['name']=$attRecEfe['id']='EFERECI';
		$attSisEfe['name']=$attSisEfe['id']='EFESIST';
		$attDifEfe['name']=$attDifEfe['id']='EFEDIFE';
		$attSisEfe['value']=number_format($msistema,'2');

		$attRecCtk=$attSisCtk=$attDifCtk=$attsr;
		$attRecCtk['name']=$attRecCtk['id']='CTKRECI';
		$attSisCtk['name']=$attSisCtk['id']='CTKSIST';
		$attDifCtk['name']=$attDifCtk['id']='CTKDIFE';
		$attSisCtk['value']=number_format($ctsistema,'2');

		$attRecOtr=$attSisOtr=$attDifOtr=$attsr;
		$attRecOtr['name']=$attRecOtr['id']='OTRRECI';
		$attSisOtr['name']=$attSisOtr['id']='OTRSIST';
		$attDifOtr['name']=$attDifOtr['id']='OTRDIFE';
		$attSisOtr['value']=number_format($fpsistema,'2');

		$attRecRec=$attSisRec=$attDifRec=$attsr;
		$attRecRec['name']=$attRecRec['id']='RECRECI';
		$attSisRec['name']=$attSisRec['id']='RECSIST';
		$attDifRec['name']=$attDifRec['id']='RECDIFE';
		$attSisRec['value']=number_format($fpsistema+$ctsistema+$msistema,'2');

		$resumen=array(
			0 => array(
				'descrip' =>'Efectivo',
				'recibido'=>form_input($attRecEfe).form_hidden('QEFEGLOBAL'),
				'sistema' =>form_input($attSisEfe).form_hidden('QEFESISTEMA',$msistema),
				'diferen' =>form_input($attDifEfe),
				),
			1 => array(
				'descrip' =>'Cesta Tickets',
				'recibido'=>form_input($attRecCtk),
				'sistema' =>form_input($attSisCtk).form_hidden('QCESSISTEMA',$ctsistema),
				'diferen' =>form_input($attDifCtk),
				),
			3 => array(
				'descrip' =>'Otros',
				'recibido'=>form_input($attRecOtr),
				'sistema' =>form_input($attSisOtr).form_hidden('QOTRSISTEMA',$fpsistema),
				'diferen' =>form_input($attDifOtr),
				),
			4 => array(
				'descrip' =>'Recibido',
				'recibido'=>form_input($attRecRec),
				'sistema' =>form_input($attSisRec).form_hidden('QTOTSISTEMA',$fpsistema+$ctsistema+$msistema),
				'diferen' =>form_input($attDifRec),
				)
		);

		$script="<script type='text/javascript'>
		function caldiferencia() {
			var pre=new Array('EFE','CTK','OTR','REC');
			var i=0,acumulador=0;
			for(i=0;i<3;i++){
				recibid=des_number_format(document.getElementById(    pre[i]+'RECI').value,${numfor});
				sistema=des_number_format(document.getElementById(    pre[i]+'SIST').value,${numfor});
				document.getElementById(pre[i]+'DIFE').value=number_format(recibid-sistema,${numfor});
				console.log('acum='+acumulador+' recib='+recibid);
				acumulador=acumulador+recibid;
			}
			document.getElementById(pre[i]+'RECI').value=        number_format(acumulador,${numfor});
			sistema=des_number_format(       document.getElementById(pre[i]+'SIST').value,${numfor});
			document.getElementById(pre[i]+'DIFE').value=number_format(acumulador-sistema,${numfor});
		}

		function opera(valor,traeid) {
			console.log('opera: V='+valor+' T='+traeid);
			cantidad = document.getElementById(traeid);
			valori   = des_number_format(cantidad.value,${numfor});
			recibe   = document.getElementById('T'+traeid)
			recibe.value = number_format(valori*valor,${numfor});
			//cantidad.value=number_format(valori,${numfor});
			tefectivo();
		}
		function tefectivo() {
			var i=0,acumulador=0;
			for(i=0;i<$efe_filas;i++){
				valor      = des_number_format(document.getElementById('TEFE'+i).value,${numfor});
				acumulador = acumulador+valor;
			}
			totras         = des_number_format(document.getElementById('TOTRAS').value,${numfor});
			tfondo         = des_number_format(document.getElementById('TFONDO').value,${numfor});
			total          = document.getElementById('EFETOTAL');
			total.value    = number_format(acumulador+totras-tfondo,${numfor});
			recibido       = document.getElementById('EFERECI');
			recibido.value = number_format(acumulador+totras-tfondo,${numfor});
			caldiferencia();
		}
		function montosolo(traeid){
			elemento=document.getElementById(traeid);
			valor = des_number_format(elemento.value,${numfor});
			elemento.value=number_format(valor,${numfor});
		}
		function tcestatiket() {
			var pre = new Array('".join("','",$js_cesArray)."');
			var i=0,acumulador=0;
			for(i=0;i<$ces_filas;i++){
				valor = des_number_format(document.getElementById('TCESTA'+pre[i]).value,${numfor});
				acumulador=acumulador+valor;
			}
			recibido = document.getElementById('CTKRECI');
			recibido.value=number_format(acumulador,${numfor});
			caldiferencia();
		}
		function totrasfpa() {
			var pre=new Array('".join("','",$js_ofpArray)."');
			var i=0,acumulador=0;
			for(i=0;i<$otr_filas;i++){
				valor=des_number_format(document.getElementById('TOFP'+pre[i]).value,${numfor});
				acumulador=acumulador+valor;
			}
			recibido=document.getElementById('OTRRECI');
			recibido.value=number_format(acumulador,${numfor});
			caldiferencia();
		}
		</script>";

		$att_pcf=array('class'=>'input','size'=>'30','align'=>'right');;
		$att_pcf['name']='controlp';
		$pcfiscal=form_input($att_pcf);

		$att_ucf=array('class'=>'input','size'=>'30','align'=>'right');;
		$att_ucf['name']='controlf';
		$ucfiscal=form_input($att_ucf);

		$att_obs=array('class'=>'input','rows'=>'2','align'=>'right');;
		$att_obs['name']='observaciones';
		$observa=form_textarea($att_obs);

		$efegrid = new DataGrid2('Efectivo',$efectivo);
		$efegrid->agrupar(' ', 'tipo');
		$efegrid->per_page = count($efectivo);
		$efegrid->column("Denominacion","<#denom#>",   'align="center"');
		$efegrid->column("Divisas",     "<#monto#>",   'align="RIGHT"');
		$efegrid->column("Monto Bs",    "<#sistema#>", 'align="RIGHT"');
		$efegrid->column("Sistema",     "montosis",    'align="RIGHT"');
		$efegrid->build();
		$data['listai'] = $efegrid->output;

		$targrid = new DataGrid('Otras Formas de Pago',$tarjetas);
		$targrid->per_page = count($tarjetas);
		$targrid->column("Descripcion","<#descrip#>");
		$targrid->column("Cantidad"   ,"<#cant#>"   ,'align="RIGHT"');
		$targrid->column("Monto"      ,"<#monto#>"  ,'align="RIGHT"');
		$targrid->column("Sistema"    ,"<#sistema#>",'align="RIGHT"');
		$targrid->build();
		$data['listad'] = $targrid->output;

		$cestagrid = new DataGrid('Cesta Tiket',$cestatiket);
		$cestagrid->per_page = count($cestatiket);
		$cestagrid->column("Descripcion","<#descrip#>");
		$cestagrid->column("Cantidad"   ,"<#cant#>",'align="RIGHT"');
		$cestagrid->column("Monto"      ,"<#monto#>"   ,'align="RIGHT"');
		$cestagrid->column("Sistema"    ,"<#sistema#>" ,'align="RIGHT"');
		$cestagrid->build();
		$data['listad'] .= $cestagrid->output;

		$resugrid = new DataGrid('Resumen',$resumen);
		$resugrid->per_page = count($resumen);
		$resugrid->column("Descripcion","<#descrip#>");
		$resugrid->column("Recibido"   ,"<#recibido#>",'align="RIGHT"');
		$resugrid->column("Sistema"    ,"<#sistema#>" ,'align="RIGHT"');
		$resugrid->column("Diferencia" ,"<#diferen#>" ,'align="RIGHT"');
		$resugrid->build();

		$data['listab']  = $resugrid->output;
		$data['listab'] .= 'Primer control Fiscal '.$pcfiscal;
		$data['listab'] .= '<br>Ultimo control Fiscal '.$ucfiscal;
		$data['listab'] .= '<br>Observaciones<br>'.$observa;

		$data['submit']=form_submit('mysubmit', 'Guardar');

		$atts=array('onsubmit'=>"return confirm('Seguro que desea Guardar')");

		$hidden = array('otr_filas' => $otr_filas, 'ces_filas' => $ces_filas);
		//$data['form']=form_open("supermercado/cierre/guardar/$caja/$cajero/$qfecha",$atts,$hidden);

		//$data['titulo'] = $script.$this->rapyd->get_head()."<center><h2>Cierre de Caja $caja Cajero $cajero</h2></center>\n";
		//$this->layout->buildPage('supermercado/view_cierre', $data);

		//$ddata['content'] = form_open("supermercado/cierre/guardar/$caja/$cajero/$qfecha",$atts,$hidden);
		$ddata['content'] = form_open("supermercado/cierre/guardar/$caja/$cajero/$qfecha",$atts,$hidden);
		$ddata['content'].= $this->load->view('view_cierre', $data, true);
		$ddata['content'].= '<center>'.form_submit('mysubmit', 'Guardar').'</center>';
		$ddata['content'].= form_close();
		$ddata['title']   = "<h1>Cierre de caja $caja Cajero $cajero USD:".$tasad.' COP:'.$tasap.'  EUR:'.$tasae.'</h1>';
		$ddata["head"]    = $this->rapyd->get_head().script('nformat.js').$script;
		$this->load->view('view_ventanas', $ddata);
	}

	//******************************************************************
	// Valida si puede guardar el cierre
	function guardar(){
		//$this->load->database('supermer',TRUE);
		$caja    = $this->uri->segment(4);
		$cajero  = $this->uri->segment(5);
		$qfecha  = $this->uri->segment(6);

		$data['content']='<center>';
		$mSQL = "SELECT COUNT(*) FROM dine WHERE caja='$caja' AND cajero='$cajero' AND fecha=$qfecha";
		if ($this->datasis->dameval($mSQL) == 0)
			$data['content'] .= $this->_guardar( $caja, $cajero, $qfecha);
		else
			$data['content'] .= "<BR><H2>CIERRE YA GUARDADO</H2><BR><BR>\n";

		$data['title']   = '';
		$data["head"]    = '';
		$this->load->view('view_ventanas', $data);
	}

	//******f************************************************************
	// Guarda el cierre
	function _guardar($caja,$cajero,$qfecha) {
		$fecha    = strtotime($qfecha);
		$numero   = str_pad($this->datasis->prox_sql('ndine'),   $this->datasis->long, "0", STR_PAD_LEFT) ;
		$transac  = str_pad($this->datasis->prox_sql('ntransa'), $this->datasis->long, "0", STR_PAD_LEFT) ;
		$nrocaja  = "CAJAPOS".$caja{0};
		
		//$banco    = $this->datasis->dameval("SELECT valor   FROM valores WHERE nombre='$nrocaja'");
		$banco    = $this->datasis->dameval("SELECT caja FROM scaj WHERE cajero='$cajero'");

		$almacen  = $this->datasis->dameval("SELECT almacen FROM caja    WHERE caja='$caja'");
		$_POST['EFERECI']=(empty($_POST['EFERECI'])) ? 0 : $_POST['EFERECI'];
		$efgloval = floatval(str_replace(",",'.',str_replace(".","",$_POST['EFERECI'])));
		$sistema  = (empty($_POST['QEFESISTEMA'])) ? 0 : floatval($_POST['QEFESISTEMA']);

		// Crea las cajas por si acaso
		$this->db->query("INSERT IGNORE INTO banc SET codbanc='DF', tbanco='CAJ', banco='DIFERENCIA EN CAJA', moneda='Bs', saldo=0");
		$this->db->query("INSERT IGNORE INTO banc SET codbanc='$banco', tbanco='CAJ', moneda='Bs', saldo=0");

		// Las crea en bsal
		$this->db->query("INSERT IGNORE INTO bsal SET codbanc='$banco', ano='" . substr($qfecha,0,4) ."' ");
		$this->db->query("INSERT IGNORE INTO bsal SET codbanc='DF',     ano='" . substr($qfecha,0,4) ."' ");

		// Ahora Carga el efectivo
		$billete = $efgloval;
		$cana = $this->datasis->dameval('SELECT COUNT(*) cana FROM tarjeta WHERE efectivo="S"');
		for ( $i=0;$i<$cana;$i++ ){
			// ETIPO  EFE   TEFE
			if(!empty($_POST["TEFE".$i])){
				$mmonto = $_POST["TEFE".$i];
				$mmonto = $this->arreformato($mmonto);
				if ($mmonto <> 0){
					$tipo     = $_POST["ETIPO".$i];
					$mmontod  = $this->arreformato($_POST["EFE".$i]);
					$msistema = $this->datasis->dameval('SELECT SUM(monto) FROM viepag WHERE caja="'.$caja.'" AND cajero="'.$cajero.'" AND f_factura="'.$qfecha.'" AND tipo="'.$tipo.'"');
					$can      = 0;
					$nombre   = $this->datasis->dameval('SELECT nombre FROM tarjeta WHERE tipo="'.$tipo.'" ');
					if ($mmonto<>0 ){
						$mSQL = "INSERT INTO itdine ( numero, tipo, concepto, referen, cantidad, denomi, denomid, compuca, compumo, total )
								VALUES (                ?,     ? ,   '   ',      ? ,      ?,        ?,      ?,       1 ,     ? ,      ?)";
						$this->db->query($mSQL,array($numero, $tipo,          $nombre,  $can,    $mmonto, $mmontod,       $msistema,$mmonto));
					}
				}
			}
		}

		// Carga Cesta Tickets
		$cesta = 0;
		$query = $this->db->query("SELECT concepto, descrip FROM tardet WHERE tarjeta='CT'");
		foreach ($query->result() as $row){
			//$mmonto    = (empty($_POST["TCESTA".$row->concepto])) ? 0 : $_POST["TCESTA".$row->concepto];
			//$mmonto    = $_POST["TCESTA".$row->concepto];
			$mmonto    = $this->__post("TCESTA".$row->concepto); //$_POST["TCESTA".$row->concepto];
			$msistema  = $_POST["SCESTA".$row->concepto];
			$can       = intval($_POST["CCESTA".$row->concepto]);

			//$mmonto    = floatval(str_replace(",",".",str_replace(".","",$mmonto)));
			//$msistema  = floatval(str_replace(",",".",str_replace(".","",$msistema)));

			$mmonto    = $this->arreformato($mmonto);
			$msistema  = $this->arreformato($msistema);

			if ($mmonto<>0 or $msistema<>0) {
				$query="INSERT INTO itdine ( numero, tipo, concepto, referen, cantidad, denomi, compuca, compumo,  total )
				        VALUES   (?, 'CT', ? , ? , ?, ?, 1, ?, ?)";
				$this->db->query($query,array($numero,$row->concepto,$row->descrip,$can,$mmonto,$msistema,$mmonto));
				$mSQL = "UPDATE tardet SET saldo=saldo+".$mmonto." WHERE tarjeta='CT' AND concepto= ?";
				$this->db->query($mSQL,array($row->concepto));
				$cesta += $mmonto;
			}
		};
		//$query->free_result();

		// Otras formas de Pago
		$mSQL = '
			SELECT tipo,nombre FROM tarjeta 
			WHERE tipo NOT IN ("CT","NC","ND", "DE", "IR","DP","PI") 
			AND efectivo<>"S"
			ORDER BY tipo';
		$query = $this->db->query($mSQL);
		$efectos = 0;
		foreach ( $query->result() as $row ){
			$mmonto    = (empty($_POST["TOFP".$row->tipo])) ? 0 : $_POST["TOFP".$row->tipo];
			$msistema  = (empty($_POST["SOFP".$row->tipo])) ? 0 : $_POST["SOFP".$row->tipo];
			$can       = (empty($_POST["COFP".$row->tipo])) ? 0 : $_POST["COFP".$row->tipo];
			$can       = intval($can);

			$mmonto    = $this->arreformato($mmonto);
			$msistema  = $this->arreformato($msistema);

			if ($mmonto<>0 || $msistema<>0 ){
				$mSQL = "INSERT INTO itdine ( numero, tipo, concepto, referen, cantidad, denomi, compuca, compumo, total )
				         VALUES (?, ? ,'   ', ? , ?, ?, 1 , ? , ?)";
				$this->db->query($mSQL,array($numero,$row->tipo,$row->nombre,$can,$mmonto,$msistema,$mmonto));
				$efectos += $mmonto;
			}
		}
		$query->free_result();

		//$mmonto1 = $this->arreformato($_POST['RECRECI']);
		//$this->datasis->agregacol("dine","observa","TEXT");

		if (empty($_POST['TFONDO'])) $fondo=0; else $fondo=$_POST['TFONDO'];

		$msistema = $this->datasis->dameval('SELECT SUM(monto) FROM viepag WHERE caja="'.$caja.'" AND cajero="'.$cajero.'" AND f_factura="'.$qfecha.'"');
		$mmonto1  = $this->arreformato($_POST['RECRECI']); //$billete+$efectos+$cesta;
		$mmonto2  = $mmonto1-$msistema;

		// Guarda DINE
		$mSQL = "
		INSERT INTO dine ( 
			numero, fecha, cajero, caja, corte, monedas, parcial,trecibe, recibido, computa, 
			diferen, usuario, codbanc, fondo, nfiscal, estampa, hora, transac, observa ,ifiscal)
			VALUES(?,?,?,?,'F',?,0,?,?,?,?,?, ?, ?,?, CURDATE(),CURTIME(), ?, ?, ? )";

		$this->db->query($mSQL,array(
			$numero, $qfecha, $cajero, $caja, $billete, $mmonto1, $mmonto1, $msistema,
			$mmonto2, $this->secu->usuario(), $banco, $fondo, $_POST['controlf'],
			$transac, $_POST['observaciones'], $_POST['controlp'])
		);

		$mSQLBA = "
		INSERT INTO bmov (
			codbanc, moneda, numcuent, banco, saldo, tipo_op, numero, fecha, clipro,
			codcp, nombre, monto, montod, concepto, enlace, liable, transac, usuario, estampa,
			hora, anulado, caja, cajero
			)";

		$cargab = "
			SELECT if(a.tipo='EF','${banco}',b.caja) banco, b.moneda, CONCAT('ARCA',a.numero) numero, c.fecha,
			CONCAT('INGRESOS CUADRE DE CAJA ', c.caja) nombre, a.denomi monto, a.denomid montod
			FROM  itdine a
			JOIN tarjeta b ON a.tipo=b.tipo
			JOIN    dine c ON a.numero = c.numero
			WHERE b.efectivo='S' AND  a.numero = '${numero}'
		";
		
		$query = $this->db->query($cargab);
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$mSQL = $mSQLBA."
				VALUES (
					?, ?, 'CAJA POS','CAJA POS',0, 'NC',?,?,'O','VENT',
					?,?,?,'INGRESO ARQUEO CAJA ${caja} CAJERO ${cajero} FECHA ${fecha}',
					'${cajero}','S','${transac}', '".$this->secu->usuario()."', 
					CURDATE(), CURTIME(),'N', '${caja}', '${cajero}' 
				)
				";
				$campos = array(
					$row->banco,
					$row->moneda,
					$row->numero,
					$row->fecha,
					$row->nombre,
					$row->monto,
					$row->montod
				);
				$this->db->query($mSQL,$campos);
				$this->datasis->actusal($row->banco, $qfecha, $row->monto, $row->montod);
			}
		}

		// CARGA DIFERENCIAS EN CAJA
		if ($mmonto2 < 0){
			$mSQL = $mSQLBA."
			 VALUES ( 
				'DF', 'VES', 'DIFERENCIA EN CAJA','DIFERENCIA EN CAJA',0, 'NC','ARDF${numero}',${qfecha},'O',
				'VENT', 'INGRESOS CUADRE DE CAJA ${caja}',".($msistema-$mmonto1).", ".($msistema-$mmonto1).",
				'FALTANTE ARQUEO DE CAJA $caja CAJERO ${cajero} FECHA ${fecha}',
				'${cajero}','S','${transac}', '".$this->secu->usuario()."', CURDATE(),CURTIME(),'N',
				'${caja}', '${cajero}' 
			) ";
			$this->db->query($mSQL);
			$this->datasis->actusal('DF', $qfecha, $msistema-$mmonto1, $msistema-$mmonto1);

			//$this->db->query("UPDATE banc SET saldo=saldo+".($msistema-$mmonto1)." WHERE codbanc='DF'");
			//$this->db->query("UPDATE bsal SET saldo".substr($qfecha,4,2)."= saldo".substr($qfecha,4,2) ."+". ($msistema-$mmonto1) . " WHERE codbanc='DF' AND ano='" . substr($qfecha,0,4) ."' ");
		}elseif (($mmonto1-$msistema)>0) {
			$mSQL = $mSQLBA."
			VALUES (
				'DF', 'VES', 'DIFERENCIA EN CAJA', 'DIFERENCIA EN CAJA',0, 'ND','ARDF${numero}',${qfecha},'O',
				'VENT','INGRESOS CUADRE DE CAJA ${caja}',".($mmonto1-$msistema).",".($msistema-$mmonto1).",
				'SOBRANTE ARQUEO DE CAJA ${caja} CAJERO ${cajero} FECHA ${fecha}',
				'${cajero}','S','${transac}', '".$this->secu->usuario()."', CURDATE(), CURTIME(),'N',
				'${caja}', '${cajero}' 
			) ";
			$this->db->query($mSQL);
			$this->datasis->actusal('DF', $qfecha, $msistema-$mmonto1, $mmonto1-$msistema);

//			$this->db->query("UPDATE banc SET saldo=saldo-" . ($mmonto1-$msistema) . " WHERE codbanc='DF'");
//			$this->db->query("UPDATE bsal SET saldo" . substr($qfecha,4,2) ."= saldo" . substr($qfecha,4,2) ."+". ($mmonto1-$msistema) . " WHERE codbanc='DF' AND ano='" . substr($qfecha,0,4) ."' ");
		}
		
		$atRI = array(
       'width'     => '800','height' => '600',
       'scrollbars'=> 'yes','status' => 'yes',
       'resizable' => 'yes','screenx'=> '0',
       'screeny'   => '0');
		$salida ="<center><h2>CIERRE GUARDADO $numero</h2><br>Para Imprimir haga click ".anchor_popup("/supermercado/cierre/doccierre/$numero",'AQUI',$atRI).'<br>';
		$salida.=anchor('supermercado/cierre/index/search/osp','Regresar').'</center>';
		logusu('cierrep',"Cierre guardado por proteo de la caja ${caja} numero ${numero}");
		return $salida;
	}

	//******************************************************************
	// Reverso
	function reverso($numero){
		$this->_reverso($numero);
	}

	//******************************************************************
	// Arregla formato
	function arreformato($mmonto){
		if (strpos($mmonto, ',') === false){
			return round(floatval($mmonto),2);
		} else {
			$mmonto = str_replace(',','',$mmonto);
			$mmonto = str_replace('.','',$mmonto);
			$mmonto = round($mmonto/100,2);
			return $mmonto;
		}
	}

	function _reverso($numero){
		$dbnumero = $this->db->escape($numero);
		$cana     = $this->datasis->dameval("SELECT COUNT(*) FROM dine WHERE numero=${dbnumero}");
		$caja     = $this->datasis->traevalor("CAJAPOS");

		if($cana == 1){
			$mSQL= "SELECT fecha, cajero, caja, corte, monedas, parcial,trecibe, recibido, computa, diferen,transac FROM dine WHERE numero=${dbnumero}";
			$row = $this->datasis->damerow($mSQL);

			$transac = $row['transac'];
			$mSQL="DELETE FROM dine WHERE numero=${dbnumero}";
			$this->db->query($mSQL);
			$mSQL="DELETE FROM itdine WHERE numero=${dbnumero}";
			$this->db->query($mSQL);

			//Elimina las transferencias
			$query = $this->db->query('SELECT codbanc, fecha, monto, id FROM bmov WHERE transac="'.$transac.'"');
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $bmovo ) {
					$this->datasis->actusal( $bmovo['codbanc'], $bmovo['fecha'], -$bmovo['monto']);
					$this->db->query('DELETE FROM bmov WHERE id='.$bmovo['id']);
				}
			}
		}else{
			return false;
		}
	}


	//******************************************************************
	//
	function doccierre() {
		$numero = $this->uri->segment(4);
		$titulo = $this->datasis->traevalor('TITULO1');
		$rif    = $this->datasis->traevalor('RIF');

		$mSQL    = "SELECT * FROM dine WHERE numero=${numero} ";
		$query   = $this->db->query($mSQL);
		$row     = $query->row();
		$observa = $row->observa;
		$dine    = $this->datasis->damereg($mSQL);

		$this->load->library('fpdf');
		$esta = & $this->fpdf;
		$esta->AddPage();
		$esta->image($_SERVER['DOCUMENT_ROOT'].base_url().'images/logotipo.jpg',10,8,40);
		$esta->ln(5);
		$esta->SetFont('Arial','B',16);
		$esta->cell(0,5,"ARQUEO  DE  CAJA  Nro. $numero", 0, 2, 'C');
		$esta->ln(1);
		$esta->SetFont('Arial','B',10);
		$esta->cell(0,5,"  RIF: ".$rif, 0, 2, 'L');
		$esta->ln(1);

		$esta->SetFont('Arial','',10);
		$esta->cell(13,5,"Caja", 1, 0, 'C');
		$esta->cell(58,5,"Cajero Entrega(".$row->cajero.")", 1, 0, 'C');
		$esta->cell(58,5,"Cajero Principal", 1, 0, 'C');
		$esta->cell(20,5,"Fecha", 1, 0, 'C');
		$esta->cell(20,5,"Realizado", 1, 0, 'C');
		$esta->cell(21,5,"N. Fiscal", 1, 2, 'C');

		$nomcaja = $this->datasis->dameval("SELECT nombre FROM scaj WHERE cajero='".$row->cajero."'");
		$usuario = $this->datasis->dameval("SELECT us_nombre FROM usuario WHERE us_codigo='".$row->usuario."'");
		$esta->ln(0);
		$esta->SetFont('Arial','B',10);
		$esta->cell(13,7,$row->caja, 1, 0, 'C');
		$esta->cell(58,7,substr($nomcaja,0,22), 1, 0, 'C');
		$esta->cell(58,7,substr($usuario,0,22), 1, 0, 'C');
		$esta->cell(20,7,dbdate_to_human($row->fecha), 1, 0, 'C');
		$esta->cell(20,7,dbdate_to_human($row->estampa), 1, 0, 'C');
		$esta->cell(21,7,$row->nfiscal, 1, 2, 'C');
		$esta->ln(1);

		// NC y Anulaciones
		$devol  = $this->datasis->dameval("SELECT sum(gtotal) FROM viefac WHERE caja='".$row->caja."' AND fecha='".$row->fecha."' AND MID(numero,1,2)='NC' AND cajero='".$row->cajero."' ");
		$devolc = $this->datasis->dameval("SELECT COUNT(*)    FROM viefac WHERE caja='".$row->caja."' AND fecha='".$row->fecha."' AND MID(numero,1,2)='NC' AND cajero='".$row->cajero."' ");
		$anul   = $this->datasis->dameval("SELECT sum(gtotal) FROM viefac WHERE caja='".$row->caja."' AND fecha='".$row->fecha."' AND MID(numero,1,1)='X'  AND cajero='".$row->cajero."' ");
		$anulc  = $this->datasis->dameval("SELECT COUNT(*)    FROM viefac WHERE caja='".$row->caja."' AND fecha='".$row->fecha."' AND MID(numero,1,1)='X'  AND cajero='".$row->cajero."' ");

		$esta->SetFont('Arial','B',12);
		$esta->cell(30,7,"Devoluciones", 0, 0, 'C');
		$esta->cell(12,7,number_format($devolc,0), 0, 0, 'R');
		$esta->cell(10,7,"Bs.:", 0, 0, 'C');
		$esta->cell(25,7,number_format($devol,2), 0, 0, 'R');
		
		$esta->cell(36,7,"", 0, 0, 'C');
		$esta->cell(30,7,"Anulaciones", 0, 0, 'C');
		$esta->cell(12,7,number_format($anulc,0), 0, 0, 'R');
		$esta->cell(10,7,"Bs.:", 0, 0, 'C');
		$esta->cell(25,7,number_format($anul,2), 0, 2, 'R');

		$esta->ln(1);
		$esta->SetFont('Arial','B',12);
		$esta->cell(0,10,"RESULTADO:", "T", 0, 'L');

		$esta->ln(6);
		$esta->cell(20,10,'  ',0,0);
		$esta->SetFont('Arial','',12);
		$esta->cell(50,10,"Recaudado segun Sistema (a): ", 0, 0, 'R');
		$esta->SetFont('Arial','B',14);
		$esta->cell(30,10,number_format($row->computa,2), 0, 0, 'R');

		$esta->ln(6);
		$esta->cell(20,10,'  ',0,0);
		$esta->SetFont('Arial','',12);
		$esta->cell(50,10,"Entregado por el Cajero (b): ", 0, 0, 'R');
		$esta->SetFont('Arial','B',14);
		$esta->cell(30,10,number_format($row->recibido,2), 0, 0, 'R');

		//$esta->ln(8);
		//$esta->cell(90,1,'',0,0);
		//$esta->cell(40,1,'','B',0);

		$esta->ln(0);
		$esta->cell(70,10,'  ',0,0);
		$esta->SetFont('Arial','',12);
		$esta->cell(80,10,"Diferencia (a-b): ", 0, 0, 'R');
		$esta->SetFont('Arial','B',14);
		$esta->cell(20,10,number_format($row->computa-$row->recibido,2), 0, 0, 'R');

		$esta->ln(10);
		$esta->SetFont('Arial','B',12);
		$esta->cell(0,6,"DETALLE DE LO RECAUDADO", "T", 0, 'L');
		$esta->ln(5);

		$esta->cell(1,5,'  ',0,0);
		
		$esta->SetFont('Arial','BI',10);
		$esta->cell(40,5,'FORMAS DE PAGO', 'B', 0, 'R');
		$esta->cell(17,5,'Cant.',          'B', 0, 'R');
		$esta->cell(22,5,'Sistema',        'B', 0, 'R');
		$esta->cell(30,5,'Recibido',       'B', 0, 'R');
		$esta->cell(30,5,'Diferencia',     'B', 0, 'R');
		$esta->cell(30,5,'Divisas',        'B', 0, 'R');
		$esta->cell(20,5,'  ',             'B', 0);
		
		$esta->ln(5);

		$mSQL = "
		SELECT referen,sum(compumo) compumo, sum(total) total, sum(if(a.denomid=a.total,0,a.denomid)) divisa, tipo 
		FROM itdine a
		WHERE numero='${numero}' AND tipo<>'CT' 
		GROUP BY tipo
		HAVING   compumo <> 0 OR total <> 0
		ORDER BY referen";
		$query->free_result();
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach ($query->result() as $rowi){
				$esta->cell(10,5,'  ',0,0);
				$esta->SetFont('Arial','',10);
				$esta->cell(35,5,$rowi->referen, 0, 0, 'R');
				$esta->SetFont('Arial','B',10);
				$cant = $this->datasis->dameval("SELECT COUNT(*) cant FROM viepag WHERE caja='".$row->caja."' AND fecha='".$row->fecha."' AND tipo='".$rowi->tipo."' AND cajero='".$row->cajero."' ");
				$esta->cell(10,5,number_format($cant,0), 0, 0, 'R');
				$esta->cell(25,5,number_format($rowi->compumo,2), 0, 0, 'R');
				$esta->cell(30,5,number_format($rowi->total,2), 0, 0, 'R');
				$esta->cell(30,5,number_format($rowi->compumo-$rowi->total,2), 0, 0, 'R');
				$esta->cell(40,5,number_format($rowi->divisa,2), 0, 0, 'R');
				$esta->ln(5);
			}
		}
		$esta->ln(3);

		$mSQL = "SELECT referen,sum(compumo) compumo, sum(total) total FROM itdine WHERE numero='${numero}' AND tipo='CT' GROUP BY referen ";
		$query->free_result();
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$esta->cell(20,5,'  ',0,0);
			$esta->SetFont('Arial','BI',10);
			$esta->cell(50,5,"CESTA TICKETS", "B", 0, 'R');
			$esta->cell(30,5,"Sistema", "B", 0, 'R');
			$esta->cell(30,5,"Recibido", "B", 0, 'R');
			$esta->cell(30,5,"Diferencia", "B", 0, 'R');
			$esta->ln(5);
			
			foreach ($query->result() as $row){
				$esta->cell(20,5,'',0,0, 'R');
				$esta->SetFont('Arial','',10);
				$esta->cell(50,5,$row->referen, 0, 0, 'R');
				$esta->SetFont('Arial','B',10);
				$esta->cell(30,5,number_format($row->compumo,2), 0, 0, 'R');
				$esta->cell(30,5,number_format($row->total,2), 0, 0, 'R');
				$esta->cell(30,5,number_format($row->compumo-$row->total,2), 0, 0, 'R');
				$esta->ln(5);
			}
		}

		$esta->ln(1);
		$esta->SetFont('Arial','B',12);
		$esta->cell(0,6,"DETALLE DE LOS MOVIMIENTOS EN CAJAS", "T", 0, 'L');
		$esta->ln(5);

		$mSQL = "SELECT TRIM(b.banco) banco, a.moneda, a.monto, if(a.monto=a.montod,0, a.montod ) montod, ROUND(if(a.moneda='COP',a.montod/a.monto,a.monto/a.montod),2) tasa FROM bmov a JOIN banc b ON a.codbanc=b.codbanc WHERE a.transac='".$dine['transac']."' ";
		$query->free_result();
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$esta->cell(1,5,'  ',0,0);
			$esta->SetFont('Arial','BI',10);
			$esta->cell(30,5, "Caja Receptora", "B", 0, 'C');
			$esta->cell(45,5, "Moneda",   "B", 0, 'R');
			$esta->cell(30,5, "Monto",    "B", 0, 'C');
			$esta->cell(54,5, "Divisa",   "B", 0, 'C');
			$esta->cell(30,5,'Tasa',        "B",0);
			$esta->ln(5);
			
			foreach ($query->result() as $row){
				$esta->cell(15,5,' ',0,0, 'R');
				$esta->SetFont('Arial','',10);
				$esta->cell(30,5,$row->banco,                   0, 0, 'R');
				$esta->SetFont('Arial','B',10);
				$esta->cell(30,5,$row->moneda,                  0, 0, 'R');
				$esta->cell(30,5,number_format($row->monto,2),  0, 0, 'R');
				$esta->cell(40,5,number_format($row->montod,2), 0, 0, 'R');
				$esta->cell(30,5,number_format($row->tasa,2), 0, 0, 'R');
				$esta->ln(5);
			}
		}

		$esta->ln(5);
		$esta->SetFont('Arial','B',12);
		$esta->cell(0,10,"OBSERVACIONES:", "T", 0, 'L');
		$esta->ln(10);
		$esta->SetFont('Arial','',10);
		$esta->cell(20,5,'',0,0, 'R');
		$esta->multicell(130,5,$observa,0);
		$esta->ln(5);

		$esta->SetFont('Arial','B',12);
		$esta->cell(0,1,"FIRMAS:", 0, 0, 'L');

		$esta->ln(15);
		$esta->SetFont('Arial','',8);
		$esta->cell(15,5,'',0,0, 'R');
		$esta->cell(60,5,$nomcaja,"T", 0, 'C');
		$esta->cell(10,5,'',0,0, 'R');
		$esta->cell(60,5,$usuario,"T", 0, 'C');
		$esta->Output();
	}

	//******************************************************************
	function ventasdia() {
		$fecha  = $this->uri->segment(4);
		$caja   = $this->uri->segment(5);

		$titulo = $this->datasis->traevalor('TITULO1');
		$rif    = $this->datasis->traevalor('RIF');

		$this->load->library('lpdf',array('caja'=>$caja, 'fecha'=>$fecha));
		$esta = &$this->lpdf;

		$esta->AliasNbPages();
		$esta->AddPage();
		$esta->SetFont('Times','',12);
		$esta->caja = $caja;
		$esta->fecha = $fecha;
		$esta->SetFont('Arial','B',10);

		$mSQL = "SELECT SUM(a.monto*(a.impuesto=0)) AS exento, b.numero, b.tipo ,
			    b.fecha, b.cajero, b.caja, b.cliente, concat(rtrim(c.nombres),' ',
			    rtrim(c.apellidos))  AS nombre, b.impuesto,b.gtotal, c.cedula, c.cod_tar,
			    IF(d.tipo='RI' , d.monto,0)  AS ivarete , d.tipo
			FROM vieite AS a
			LEFT JOIN viefac AS b ON a.numero = b.numero AND a.caja = b.caja AND a.fecha=b.fecha
			LEFT JOIN club AS c ON b.cliente = c.cod_tar
			LEFT JOIN viepag AS d ON a.numero=d.numero AND d.tipo='RI' AND a.fecha=d.fecha AND a.caja=b.caja
			WHERE b.fecha = $fecha AND b.caja=$caja
			GROUP BY a.numero
			ORDER BY  b.caja, b.numero  ";

		$query = $this->db->query($mSQL);
		$i=$exento=$base=$impuesto=$ivarete=$gtotal=0;

		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$esta->SetFillColor(255,255,255);
/*
				if ($i) {
					$esta->SetFillColor(255,255,255);
					$i--;
				}else{
					$esta->SetFillColor(230,255,230);
					$i++;
				}
*/
			$esta->SetFont('Arial','',8);
			$esta->cell(15,3,$row->numero, 0, 0, 'L',1);
			$esta->cell(18,3,$row->cedula, 0, 0, 'L',1);
			$esta->cell(45,3,$row->nombre, 0, 0, 'L',1);
			$esta->cell(24,3,number_format($row->exento,2), 0, 0, 'R',1);
			$esta->cell(24,3,number_format($row->gtotal - $row->impuesto - $row->exento, 2), 0, 0, 'R',1);
			$esta->cell(24,3,number_format($row->impuesto,2), 0, 0, 'R',1);
			$esta->cell(20,3,number_format($row->ivarete,2), 0, 0, 'R',1);
			$esta->cell(24,3,number_format($row->gtotal,2), 0, 0, 'R',1);
			$esta->ln(3);

			$exento   += $row->exento;
			$base     += $row->gtotal - $row->impuesto - $row->exento;
			$impuesto += $row->impuesto;
			$ivarete  += $row->ivarete;
			$gtotal   += $row->gtotal;
			}
		}
		$esta->SetFillColor(255,255,255);

		$esta->SetFont('Arial','B',10);
		$esta->cell(53,5,"TOTALES ", "LT", 0, 'R',1);
		$esta->cell(29,5,"Exento", "LT", 0, 'C',1);
		$esta->cell(29,5,"Base", "LT", 0, 'C',1);
		$esta->cell(29,5,"Impuesto", "LT", 0, 'C',1);
		$esta->cell(25,5,"Ret. IVA", "LT", 0, 'C',1);
		$esta->cell(29,5,"Total", "LTR", 0, 'C',1);
		$esta->ln(5);

		$esta->cell(53,5,"", 'LB', 0, 'R',1);
		$esta->cell(29,5,number_format($exento,2), "LB", 0, 'R',1);
		$esta->cell(29,5,number_format($base,2), "LB", 0, 'R',1);
		$esta->cell(29,5,number_format($impuesto,2), "LB", 0, 'R',1);
		$esta->cell(25,5,number_format($ivarete,2), "LB", 0, 'R',1);
		$esta->cell(29,5,number_format($gtotal,2), "LBR", 0, 'R',1);
		$esta->ln(10);

		$esta->SetFont('Arial','B',14);
		$esta->cell(45,7,"CONTROL FISCAL", 0, 0, 'R');
		$esta->cell(25,7,"INICIAL", 0, 0, 'R');
		$esta->cell(40,7,"", 1, 0, 'R');
		$esta->cell(30,7,"FINAL", 0, 0, 'R');
		$esta->cell(40,7,"", 1, 0, 'R');

		$esta->Output();
	}

	function __post($nom){
		$pivo=($this->input->post($nom)===FALSE) ? 0 : $this->input->post($nom);
		return (empty($pivo)) ? 0 : $pivo;
	}

	function instala(){
		$campos = $this->db->list_fields('itdine');
		if(!in_array('id',$campos)){
			$this->db->query('ALTER TABLE itdine ADD INDEX numero (numero)');
			$this->db->query('ALTER TABLE itdine ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
			$this->db->query('ALTER TABLE itdine ADD COLUMN denomid DECIMAL(17,2) NULL DEFAULT "0" AFTER denomi');
		}

		$campos=$this->db->list_fields('bmov');
		if(!in_array('caja',    $campos)) $this->db->query("ALTER TABLE bmov ADD COLUMN caja    CHAR(3)       NULL DEFAULT NULL");
		if(!in_array('cajero',  $campos)) $this->db->query("ALTER TABLE bmov ADD COLUMN cajero  VARCHAR(5)    NULL DEFAULT NULL");
	}

}
