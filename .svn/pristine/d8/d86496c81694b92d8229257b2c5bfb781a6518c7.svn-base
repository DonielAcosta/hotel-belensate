<?php
class Anuales extends Controller {

	var $maxval=0;

	function __construct(){
		parent::__construct();
		$this->load->helper('text');
		$this->load->library("rapyd");
		$this->datasis->modulo_id(110,1);
	}
	function index() {
		$this->rapyd->load('datagrid2');
		$this->rapyd->load('dataform');
		$this->load->helper('date');
		$this->load->library('svggraf');

		$script ='$(function(){ $(".inputnum").numeric("."); });';

		if($this->uri->segment(4)) $anio=$this->uri->segment(4); elseif(isset($_POST['anio'])) $anio=$_POST['anio'];
		if(empty($anio)) $anio=date('Y');

		$fechai=$anio.'0101';
		$fechaf=$anio.'1231';

		$filter = new DataForm('ventas/anuales');
		$filter->title('Filtro de ventas del A&ntilde;o');
		$filter->script($script, 'create');
		$filter->script($script, 'modify');

		$filter->anio = new inputField('A&ntilde;o', 'anio');
		$filter->anio->size=4;
		$filter->anio->insertValue=$anio;
		$filter->anio->maxlength=4;
		$filter->anio->rule = 'trim';
		$filter->anio->css_class='inputnum';

		$filter->button('btnsubmit', 'Buscar', form2uri(site_url('ventas/anuales/index'),array('anio')), $position='BL');
		$filter->build_form();
/*
		$settings = array(
			'back_colour'            => '#FFF',    'stroke_colour'      => '#FFF',
			'back_stroke_width'      => 0,         'back_stroke_colour' => '#eee',

			'axis_colour'            => '#784016', 'axis_overlap'       => 2,
			'axis_font'              => 'Georgia', 'axis_font_size'     => 11,
			'axis_text_angle_h'      => -45, 'axis_text_angle_v'      => 0,

			'grid_colour'            => '#F5E1AA', 'label_colour'       => '#000',
			'pad_right'              => 5,         'pad_left'           => 0,
			'pad_top'                => 20,
			'fill_under'             => array(false, false,false,false),

			'legend_entries'         => array('Contado','Credito','Cobrado'),
			'legend_position'        => 'top left -25 -42',
			'legend_round'           => 0,  'legend_stroke_width'    => 0,
			'legend_shadow_opacity'  => 0,  'legend_title'           => '',
			'legend_stroke_width'    => 0,  'legend_shadow_opacity'  => 0,
			'legend_columns'         => 4,  'line_dataset'           => 2,

			'guideline_colour'       => '#784016',
			'grid_subdivision_dash'  => '0',
			'grid_dash_h'            => '8,5',
			'grid_dash_v'            => '0',
			'grid_straight'          => true,
			
			'axis_text_colour'       => '#000',
			'axis_text_space'        => 10,
			'division_size'          => 5,
			'show_grid_v'            => false,
			'graph_title'            => ' ',
			'graph_title_font_weight'=> 'bold',
			'graph_title_colour'     => '#143457',
			'graph_title_font_size'  => 18,
			'marker_size'            => 6,
			'marker_type'            => array('square','circle','triangle','x'),
			'line_dash'              => array('18,6', '12,6','6,6','1,90000'),
			'label_font_size'        => 13,
			'label_v'                => 'Ventas Bs.',
			'label_colour_v'         => array('#930', '#390'),
			'link_target'            => '_top',
		);
*/
		$values = $values2 = $values3 = $values4 = $values5 = $values6 = $values7 = $values8 = $values9 = $values10 = $links = array();
		$data=$this->_sincrodata($fechai,$fechaf);
		if(count($data)>0){
			$om=1; while($this->maxval/$om>100) $om=$om*10;
			foreach($data as $ind => $arr){
				$label = ' '.$arr['mes'];
				$values[0][$label] = $arr['contado']/$om;
				$values[1][$label] = $arr['credito']/$om;
				$values[2][$label] = $arr['cobrado']/$om;

				$values2[$label]  = ($arr['subtotal']>0)? $arr['subtotal']:0;
				$values3[$label]  = $arr['clientes'];
				$values4[$label]  = $arr['numfac'];
				$values5[$label]  = $arr['ncod'];
				$values6[$label]  = $arr['ngru'];
				$values7[$label]  = $arr['nlin'];
				$values8[$label]  = $arr['ndpt'];
				$values9[$label]  = $arr['totalcana'];
				$values10[$label] = $arr['devolu'];

				$links[$label] = site_url('/ventas/mensuales/index/'.$arr['mes']."/$anio");
			}

			if($om>1){
				$settings['label_v'] = 'Ventas  x'.nformat($om,0).' Bs.';
			}
		}

		$colours = [
				['#6bc575:0.5','#6bc575:0.5'],
				['#9466A3:0.5','#9466A3:0.5'],
				['#6a8ef0:0.5','#6a8ef0:0.5'],
				['#000000:0.5','#000000:0.5']
			];


		//$graph = $this->svggraf->graficosvg($links,500,300,'GroupedBarGraph',$settings,$colours,$values);

		$graph = ['grafico'=>$this->svggraf->genesvg('VENTAXD',['anio'=>$anio]),'graficojs'=>''];


		//$graph1 = $this->svggraf->graficosvg($links,500,300,'GroupedBarGraph',$settings,$colours,$values);

		$graph1 = ['grafico'=>$this->svggraf->genesvg('VENTAXU',['anio'=>$anio]),'graficojs'=>''];

		$settings = array(
			'back_colour' => '#FFFFFF',
			'stroke_colour' => '#000',
			'back_stroke_width' => 0,
			'back_stroke_colour' => '#eee',
			'pad_right' => 20,
			'pad_left' => 20,
			'link_target' => '_top',
			'show_labels' => true,
			'show_label_amount' => false,
			'label_font' => 'Georgia',
			'label_font_size' => '11',
			'label_colour' => '#000',
			'units_before_label' => '%',
			'sort' => false,
			'inner_text' =>'Ventas x Mes',
			//'label_position' => 1,
		);
		$colours = array('#fec6a1', '#cafea9', '#feeda8', '#addce9', '#eeb8fd', '#fdfe96', '#ff9595', '#cca8ff', '#80e4fe', '#fcd3f3', '#e9c4b1', '#c7e8b1');

		$graph2 = $this->svggraf->graficosvg($links,220,300,'DonutGraph',$settings,$colours,$values2);

		$settings = array(
			'back_colour'       => '#FFFFFF',
			'stroke_colour'     => '#00aa00',
			'back_stroke_width' => 0,
			'back_stroke_colour'=> '#eee',
			'axis_colour'       => '#333',
			'axis_overlap'      => 2,
			'axis_font'         => 'Georgia',
			'axis_font_size'    => 10,
			'grid_colour'       => '#faf0d4',
			'label_colour'      => '#000',
			'pad_right'         => 20,
			'pad_left'          => 20,
			//'link_base'         => '/',
			'link_target'       => '_top',
			'fill_under'        => array(false, false),
			'marker_size'       => 3,
			'marker_type'       => array('circle', 'square'),
			'marker_colour'     => array('red', 'red'),
			'label_v'           => 'Clientes activados',
			'label_font_size'    => 13,
			'label_colour_v'    => array('#930', '#390'),
		);

		$graph3 = $this->svggraf->graficosvg($links,360,150,'LineGraph',$settings,$colours,$values3);

		$settings4 = array(
			'back_colour'       => '#FFFFFF',
			'stroke_colour'     => '#5500ff',
			'back_stroke_width' => 0,
			'back_stroke_colour'=> '#eee',
			'axis_colour'       => '#333',
			'axis_overlap'      => 2,
			'axis_font'         => 'Georgia',
			'axis_font_size'    => 10,
			'grid_colour'       => '#faf0d4',
			'label_colour'      => '#000',
			'pad_right'         => 20,
			'pad_left'          => 20,
			//'link_base'         => '/',
			'link_target'       => '_top',
			'fill_under'        => array(false, false),
			'marker_size'       => 3,
			'marker_type'       => array('circle', 'square'),
			'marker_colour'     => array('red', 'red'),
			'label_v'           => 'Num. Facturas',
			'label_font_size'   => 13,
			'label_colour_v'    => array('#930', '#390'),
		);

		//links,ancho,alto,tipo,settings,colores,values;
		$graph4 = $this->svggraf->graficosvg($links,360,150,'LineGraph',$settings,$colours,$values4);

		$settings = array(
			'back_colour'       => '#FFFFFF',
			'stroke_colour'     => '#ff973c',
			'back_stroke_width' => 0,
			'back_stroke_colour'=> '#eee',
			'axis_colour'       => '#333',
			'axis_overlap'      => 2,
			'axis_font'         => 'Georgia',
			'axis_font_size'    => 10,
			'grid_colour'       => '#faf0d4',
			'label_colour'      => '#000',
			'pad_right'         => 20,
			'pad_left'          => 20,
			//'link_base'         => '/',
			'link_target'       => '_top',
			'fill_under'        => array(false, false),
			'marker_size'       => 3,
			'marker_type'       => array('circle', 'square'),
			'marker_colour'     => array('red', 'red'),
			'label_v'           => 'SKU Activados',
			'label_font_size'   => 13,
			'label_colour_v'    => array('#930', '#390'),
		);

		//links,ancho,alto,tipo,settings,colores,values;
		$graph5 = $this->svggraf->graficosvg($links,360,150,'LineGraph',$settings,$colours,$values5);

		$settings = array(
			'back_colour'       => '#FFFFFF',
			'stroke_colour'     => '#aa00ff',
			'back_stroke_width' => 0,
			'back_stroke_colour'=> '#eee',
			'axis_colour'       => '#333',
			'axis_overlap'      => 2,
			'axis_font'         => 'Georgia',
			'axis_font_size'    => 10,
			'grid_colour'       => '#faf0d4',
			'label_colour'      => '#000',
			'pad_right'         => 20,
			'pad_left'          => 20,
			//'link_base'         => '/',
			'link_target'       => '_top',
			'fill_under'        => array(false, false),
			'marker_size'       => 3,
			'marker_type'       => array('circle', 'square'),
			'marker_colour'     => array('red', 'red'),
			'label_v'           => 'Grupos Activados',
			'label_font_size'   => 13,
			'label_colour_v'    => array('#930', '#390'),
		);

		//links,ancho,alto,tipo,settings,colores,values;
		$graph6 = $this->svggraf->graficosvg($links,360,150,'LineGraph',$settings,$colours,$values6);

		$settings = array(
			'back_colour'       => '#FFFFFF',
			'stroke_colour'     => '#aa0000',
			'back_stroke_width' => 0,
			'back_stroke_colour'=> '#eee',
			'axis_colour'       => '#333',
			'axis_overlap'      => 2,
			'axis_font'         => 'Georgia',
			'axis_font_size'    => 10,
			'grid_colour'       => '#faf0d4',
			'label_colour'      => '#000',
			'pad_right'         => 20,
			'pad_left'          => 20,
			//'link_base'         => '/',
			'link_target'       => '_top',
			'fill_under'        => array(false, false),
			'marker_size'       => 3,
			'marker_type'       => array('circle', 'square'),
			'marker_colour'     => array('red', 'red'),
			'label_v'           => 'Líneas Activadas',
			'label_font_size'   => 13,
			'label_colour_v'    => array('#930', '#390'),
		);

		//links,ancho,alto,tipo,settings,colores,values;
		$graph7 = $this->svggraf->graficosvg($links,360,150,'LineGraph',$settings,$colours,$values7);

		$settings = array(
			'back_colour'       => '#FFFFFF',
			'stroke_colour'     => '#9a9a00',
			'back_stroke_width' => 0,
			'back_stroke_colour'=> '#eee',
			'axis_colour'       => '#333',
			'axis_overlap'      => 2,
			'axis_font'         => 'Georgia',
			'axis_font_size'    => 10,
			'grid_colour'       => '#faf0d4',
			'label_colour'      => '#000',
			'pad_right'         => 20,
			'pad_left'          => 20,
			//'link_base'         => '/',
			'link_target'       => '_top',
			'fill_under'        => array(false, false),
			'marker_size'       => 3,
			'marker_type'       => array('circle', 'square'),
			'marker_colour'     => array('red', 'red'),
			'label_v'           => 'Dpto. Activados',
			'label_font_size'   => 13,
			'label_colour_v'    => array('#930', '#390'),
		);

		//links,ancho,alto,tipo,settings,colores,values;
		$graph8 = $this->svggraf->graficosvg($links,360,150,'LineGraph',$settings,$colours,$values8);

		//links,ancho,alto,tipo,settings,colores,values;
		$graph9 = $this->svggraf->graficosvg($links,360,150,'LineGraph',$settings,$colours,$values9);

		$settings = array(
			'back_colour'       => '#FFFFFF',
			'stroke_colour'     => '#ff5500',
			'back_stroke_width' => 0,
			'back_stroke_colour'=> '#eee',
			'axis_colour'       => '#333',
			'axis_overlap'      => 2,
			'axis_font'         => 'Georgia',
			'axis_font_size'    => 10,
			'grid_colour'       => '#faf0d4',
			'label_colour'      => '#000',
			'pad_right'         => 20,
			'pad_left'          => 20,
			//'link_base'         => '/',
			'link_target'       => '_top',
			'fill_under'        => array(false, false),
			'marker_size'       => 3,
			'marker_type'       => array('circle', 'square'),
			'marker_colour'     => array('red', 'red'),
			'label_v'           => 'Num. Devoluciones',
			'label_font_size'   => 13,
			'label_colour_v'    => array('#930', '#390'),
		);

		//links,ancho,alto,tipo,settings,colores,values;
		$graph10 = $this->svggraf->graficosvg($links,360,150,'LineGraph',$settings,$colours,$values10);

		$grid = new DataGrid2('',$data);
		$grid->totalizar('impuesto','cobrado','contado','credito','subtotal','numfac');
		$grid->column('Mes'           , '<b><#mes#></b>','align=\'center\'');
		$grid->column('Sub-Total'     , '<nformat><#subtotal#></nformat>'  ,'align=\'right\'');
		$grid->column('Impuesto'      , '<nformat><#impuesto#></nformat>'  ,'align=\'right\'');
		$grid->column('Contado'       , '<b style=\'color:#6bc575\'><nformat><#contado#></nformat></b>','align=\'right\'');
		$grid->column('Cr&eacute;dito', '<b style=\'color:#9466A3\'><nformat><#credito#></nformat></b>','align=\'right\'');
		$grid->column('Cobrado'       , '<b style=\'color:#6a8ef0\'><nformat><#cobrado#></nformat></b>','align=\'right\'');
		$grid->column('%Ven.'         , '<nformat><#porcentaje#></nformat>' ,'align=\'right\' title=\'Participaci&oacute;n en ventas\'');
		$grid->column('#Fact'         , '<nformat><#numfac#>|0</nformat>'   ,'align=\'right\' title=\'Factures realizadas\'');
		$grid->column('Act.cli'       , '<nformat><#clientes#>|0</nformat>' ,'align=\'right\' title=\'Clientes activados\'');
		$grid->column('Pr.Reng.'      , '<nformat><#renglones#>|0</nformat>','align=\'right\' title=\'Promedio de renglones por factura\' title=\'Renglones promedio en factura\'');
		$grid->build();

		$data['content']  = '<p style=\'text-align:center\'>';
		$data['content'] .= $graph['grafico'];  //->Fetch('GroupedBarGraph', false);
		$data['content'] .= $graph2['grafico']; //->Fetch('DonutGraph', false);
		$data['content'] .= '<br>';
		$data['content'] .= $graph1['grafico'];  //->Fetch('GroupedBarGraph', false);
		$data['content'] .= '<br>';


		$data['content'] .= $graph4['grafico']; //->Fetch('LineGraph', false);
		$data['content'] .= $graph3['grafico']; //->Fetch('LineGraph', false);
		$data['content'] .= '<br>';
		$data['content'] .= $graph5['grafico']; //->Fetch('LineGraph', false);
		$data['content'] .= $graph6['grafico']; //->Fetch('LineGraph', false);
		$data['content'] .= '<br>';
		$data['content'] .= $graph7['grafico']; //->Fetch('LineGraph', false);
		$data['content'] .= $graph8['grafico']; //->Fetch('LineGraph', false);
		$data['content'] .= '<br>';

		$data['content'] .= $graph9['grafico'];  //->Fetch('LineGraph', false);
		$data['content'] .= $graph10['grafico']; //->Fetch('LineGraph', false);
		$data['content'] .= '</p>';
		$data['content'] .= $filter->output.$grid->output;
		$data['title']    = heading('Ventas del A&ntilde;o');
		$data['head']     = script('jquery.pack.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js').$this->rapyd->get_head();
		
		$data['head']    .= $graph['graficojs'].$graph2['graficojs'];
		$data['head']    .= $graph3['graficojs'].$graph4['graficojs'];
		$data['head']    .= $graph5['graficojs'].$graph6['graficojs'];
		$data['head']    .= $graph7['graficojs'].$graph8['graficojs'];
		$data['head']    .= $graph9['graficojs'].$graph10['graficojs'];
		$this->load->view('view_ventanas', $data);
	}

	function grafico($anio=''){
		if (empty($anio)) return;
		$this->load->library('Graph');
		$titulo=$data_1=$data_2=$data_3=$data_tips_1=$data_tips_2=$data_tips_3=array();

		$fechai=$anio.'0101';
		$fechaf=$anio.'1231';

		$data=$this->_sincrodata($fechai,$fechaf);
		$om=1; while($this->maxval/$om>100) $om=$om*10;
		//print_r($data);

		foreach($data as $row){
			$titulo[]=$row['mes'];
			$data_1[]=$row['contado']/$om;
			$data_2[]=$row['credito']/$om;
			$data_3[]=$row['cobrado']/$om;

			$data_tips_1[]=graph::esc(number_format($row['contado'],2,',','.'));
			$data_tips_2[]=graph::esc(number_format($row['credito'],2,',','.'));
			$data_tips_3[]=graph::esc(number_format($row['cobrado'],2,',','.'));
			}

		$odata_1 = new bar_fade( 50, '0xCC3399' );
		$odata_1->key( 'Contado', 10 );
		$odata_1->data = $data_1;
		$odata_1->tips = $data_tips_1;

		$odata_2 = new bar_fade( 50, '0x80a033' );
		$odata_2->key( 'Cr&eacute;dito', 10 );
		$odata_2->data = $data_2;
		$odata_2->tips = $data_tips_2;

		$odata_4 = new line_hollow( 2, 3, '0x9933CC');
		$odata_4->key( 'Cobranzas a Cr&eacute;dito', 10 );
		$odata_4->data = $data_3;
		$odata_4->tips = $data_tips_3;

		for($i=0;$i<count($data_1);$i++ ){
			$mes=$i+1;
			$odata_1->links[]= site_url("/ventas/mensuales/index/$mes/$anio");
			$odata_2->links[]= site_url("/ventas/mensuales/index/$mes/$anio");
			$odata_3->links[]= site_url("/ventas/mensuales/index/$mes/$anio");
		}

		$g = new Graph();
		$g->set_is_decimal_separator_comma(1);

		if($this->maxval>0){
		$g->title( 'Ventas en el a&ntilde;o '.$anio,'{font-size:18px; color: #d01f3c}');

		$g->data_sets[] = $odata_1;
		$g->data_sets[] = $odata_2;
		$g->data_sets[] = $odata_4;

		$g->set_y_max(ceil($this->maxval/$om));
		$g->y_label_steps( 5 );
		$g->set_x_labels($titulo);
		$ejey=number_format($om,0,'',' ');
		$g->set_y_legend( 'Venta X '.$ejey.' (Bs)',14,'0x639F45' );
		$g->set_x_legend( 'Meses',14,'0x639F45' );
		$g->set_tool_tip( '#key#<br>Mes: #x_label# <br>Monto: #tip#');
		}else
		$g->title( 'NO existen ventas en el a&ntilde;o seleccionado','{font-size:18px; color: #d01f3c}');
		$g->bg_colour='#FFFFFF';
		echo utf8_encode($g->render());
	}

	function _sincrodata($fechai,$fechaf){
		$maxval   = 0;
		$totalven = $this->datasis->dameval("SELECT SUM(totals*IF(tipo_doc='D',-1,1)) AS v FROM sfac WHERE tipo_doc<>'X' AND referen<>'P' AND fecha>='${fechai}' AND fecha<='${fechaf}'");

		$mSQL_1="
		SELECT DATE_FORMAT(fecha,'%m')AS mes,
			SUM(totals*IF(tipo_doc='D',-1,1)) AS subtotal,
			SUM(iva*IF(tipo_doc='D',-1,1)) AS impuesto,
			SUM(totalg*(referen IN ('E','M'))*IF(tipo_doc='D',-1,1)) AS contado,
			SUM(totalg*(referen NOT IN ('E','M'))*IF(tipo_doc='D',-1,1)) AS credito,
			SUM(tipo_doc='F') AS numfac, 
			COUNT(DISTINCT IF(tipo_doc='F',cod_cli,NULL)) AS clientes,
			AVG(renglones) AS renglones, 
			AVG(totalcana) AS totalcana, 
			SUM(tipo_doc='D') AS devolu,
			AVG(totalsd) AS promonto
		FROM sfac 
		WHERE tipo_doc<>'X' AND referen<>'P' AND fecha>='${fechai}' AND fecha<='${fechaf}'
		GROUP BY mes
		ORDER BY mes";

		$mSQL_2="
		SELECT DATE_FORMAT(fecha,'%m') AS mes, 
		SUM(monto) AS cobrado
		FROM sfpa 
		WHERE tipo_doc<>'X' AND fecha>='${fechai}' AND fecha<='${fechaf}' AND tipo_doc IN ('AB','AN')
		GROUP BY mes
		ORDER BY mes";
		$DB2 = $this->load->database('default', TRUE);

		$mSQL_3="
		SELECT DATE_FORMAT(a.fecha,'%m') AS mes,
			COUNT(DISTINCT b.codigo)  AS ncod,
			COUNT(DISTINCT c.grupo)   AS ngru,
			COUNT(DISTINCT d.linea)   AS nlin,
			COUNT(DISTINCT e.depto)   AS ndpt
		FROM sitems AS a
		JOIN sinv   AS b ON a.codigoa=b.codigo
		JOIN grup   AS c ON b.grupo=c.grupo
		JOIN line   AS d ON c.linea=d.linea
		JOIN dpto   AS e ON d.depto=e.depto
		WHERE a.tipoa='F' AND a.numa NOT LIKE '\_%' AND a.fecha>='${fechai}' AND a.fecha<='${fechaf}'
		GROUP BY mes
		ORDER BY mes";
		$DB3 = $this->load->database('default', TRUE);

		$query_1 = $this->db->query($mSQL_1);
		$query_2 = $DB2->query($mSQL_2);
		$query_3 = $DB2->query($mSQL_3);

		$i_1=$i_2=0;
		$data=$comodin=array();
		$cant_1=$query_1->num_rows();
		$cant_2=$query_2->num_rows();
		if($cant_1>0 || $cant_2>0){
			$row_1 = $query_1->first_row('array');
			$row_2 = $query_2->first_row('array');
			$row_3 = $query_3->first_row('array');
			if($cant_1==0) $row_1['mes']=13;
			if($cant_2==0) $row_2['mes']=13;

			while($i_1<$cant_1 || $i_2<$cant_2){
				if($row_1['mes']==$row_2['mes']){//Meses con ventas y cobranzas
					$comodin['mes']        = $row_1['mes'];
					//$comodin['fecha']      =$row_1['fecha'];
					$comodin['subtotal']   =$row_1['subtotal'];
					$comodin['impuesto']   =$row_1['impuesto'];
					$comodin['contado']    =$row_1['contado'];
					$comodin['credito']    =$row_1['credito'];
					$comodin['cobrado']    =$row_2['cobrado'];
					$comodin['numfac']     =$row_1['numfac'];
					$comodin['clientes']   =$row_1['clientes'];
					$comodin['renglones']  =$row_1['renglones'];
					$comodin['ncod']       =$row_3['ncod'];
					$comodin['ngru']       =$row_3['ngru'];
					$comodin['nlin']       =$row_3['nlin'];
					$comodin['ndpt']       =$row_3['ndpt'];
					$comodin['totalcana']  =$row_1['totalcana'];
					$comodin['devolu']     =$row_1['devolu'];
					$comodin['porcentaje'] =($totalven!=0)? round($row_1['subtotal']*100/$totalven,2):0;
					$row_1 = $query_1->next_row('array');
					$row_2 = $query_2->next_row('array');
					$row_3 = $query_3->next_row('array');
					if($comodin['mes']==$row_2['mes']) $row_2['mes']=13;
					if($comodin['mes']==$row_1['mes']) $row_1['mes']=13;
					$i_1++;
					$i_2++;
				}elseif($row_1['mes'] > $row_2['mes']){ //Meses con solo cobranzas
					$comodin['mes']        =$row_2['mes'];
					//$comodin['fecha']      =$row_2['fecha'];
					$comodin['subtotal']   =0;
					$comodin['impuesto']   =0;
					$comodin['contado']    =0;
					$comodin['credito']    =0;
					$comodin['cobrado']    =$row_2['cobrado'];
					$comodin['numfac']     =0;
					$comodin['clientes']   =0;
					$comodin['renglones']  =0;
					$comodin['ncod']       =0;
					$comodin['ngru']       =0;
					$comodin['nlin']       =0;
					$comodin['ndpt']       =0;
					$comodin['totalcana']  =0;
					$comodin['devolu']     =0;
					$comodin['porcentaje'] =0;
					$row_2 = $query_2->next_row('array');
					if($comodin['mes']==$row_2['mes']) $row_2['mes']=13;
					$i_2++;
				}else{                                //Meses con solo ventas
					$comodin['mes']        = $row_1['mes'];
					//$comodin['fecha']      =$row_1['fecha'];
					$comodin['subtotal']   =$row_1['subtotal'];
					$comodin['impuesto']   =$row_1['impuesto'];
					$comodin['contado']    =$row_1['contado'];
					$comodin['credito']    =$row_1['credito'];
					$comodin['cobrado']    =0;
					$comodin['numfac']     =$row_1['numfac'];
					$comodin['clientes']   =$row_1['clientes'];
					$comodin['renglones']  =$row_1['renglones'];
					$comodin['ncod']       =$row_3['ncod'];
					$comodin['ngru']       =$row_3['ngru'];
					$comodin['nlin']       =$row_3['nlin'];
					$comodin['ndpt']       =$row_3['ndpt'];
					$comodin['totalcana']  =$row_1['totalcana'];
					$comodin['devolu']     =$row_1['devolu'];
					$comodin['porcentaje'] =($totalven!=0)? round($row_1['subtotal']*100/$totalven,2):0;
					$row_1 = $query_1->next_row('array');
					$row_3 = $query_3->next_row('array');
					if($comodin['mes']==$row_1['mes']) $row_1['mes']=13;
					$i_1++;
				}
				if($comodin['contado'] > $maxval) $maxval=$comodin['contado'];
				if($comodin['credito'] > $maxval) $maxval=$comodin['credito'];
				if($comodin['cobrado'] > $maxval) $maxval=$comodin['cobrado'];

				$data[]=$comodin;
				if(count($data)>=13) break;
			}
		}
		$this->maxval=$maxval;
		return($data);
	}
}
