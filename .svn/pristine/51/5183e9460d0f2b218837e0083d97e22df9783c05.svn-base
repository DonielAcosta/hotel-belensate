<?php
class Mensuales extends Controller {

	var $maxval;

	function __construct(){
		parent::__construct();
		$this->load->helper('text');
		$this->load->library('rapyd');
	}

	function index(){
		$this->rapyd->load('datagrid2');
		$this->rapyd->load('dataform');
		//$this->load->helper('openflash');
		//$this->load->library('Graphsvg');
		$this->load->library('svggraf');

		if($this->uri->segment(4)) $mes =$this->uri->segment(4); elseif(isset($_POST['mes'] )) $mes =$_POST['mes'] ; else $mes =date('m');
		if($this->uri->segment(5)) $anio=$this->uri->segment(5); elseif(isset($_POST['anio'])) $anio=$_POST['anio']; else $anio=date('Y');

		$script ='$(function(){ $(".inputnum").numeric("."); });';

		$fechai=$anio.str_pad($mes, 2, '0', STR_PAD_LEFT).'01';
		$fechaf=$anio.str_pad($mes, 2, '0', STR_PAD_LEFT).'31';

		$filter = new DataForm('ventas/mensuales');
		$filter->attributes=array('onsubmit'=>"this.action='index/'+this.form.mes.value+'/'+this.form.anio.value+'/';return FALSE;");
		$filter->title('Filtro de ventas mensuales');
		$filter->script($script, 'create');
		$filter->script($script, 'modify');

		$filter->mes = new dropdownField('Mes/A&ntilde;o', 'mes');
		for($i=1;$i<13;$i++)
		$filter->mes->option(str_pad($i, 2, '0', STR_PAD_LEFT),str_pad($i, 2, '0', STR_PAD_LEFT));
		$filter->mes->size=2;
		$filter->mes->style='';
		$filter->mes->insertValue=$mes;

		$filter->anio = new inputField('A&ntilde;o', 'anio');
		$filter->anio->in='mes';
		$filter->anio->size=4;
		$filter->anio->insertValue=$anio;
		$filter->anio->maxlength=4;
		$filter->anio->rule = 'trim';
		$filter->anio->css_class='inputnum';

		$filter->button('btnsubmit', 'Buscar', form2uri(site_url('ventas/mensuales/index'),array('mes','anio')), $position="BL");
		$filter->build_form();

		$settings = array(
			'back_colour'            => '#FFF',    'stroke_colour'      => '#FFF',
			'back_stroke_width'      => 0,         'back_stroke_colour' => '#eee',
			'axis_colour'            => '#784016', 'axis_overlap'       => 2,
			'axis_font'              => 'Georgia', 'axis_font_size'     => 11,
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
			'axis_text_angle_h'      => -45, 'axis_text_angle_v'      => 0,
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
			//'label_h'                => 'Meses'
			//'show_grid' => false
		);

		$values = $values2 = $values3 = $values4 = $links = array();
		$data   = $this->_sincrodata($fechai,$fechaf);
		if(count($data)>0){
			$om=1; while($this->maxval/$om>100) $om=$om*10;
			foreach($data as $ind => $arr){
				$label = ' '.$arr['dia'];
				$values[0][$label] = $arr['contado']/$om;
				$values[1][$label] = $arr['credito']/$om;
				$values[2][$label] = $arr['cobrado']/$om;

				$values2[$label] = ($arr['subtotal']>0)? $arr['subtotal']:0;
				$values3[$label] = $arr['clientes'];
				$values4[$label] = $arr['numfac'];
			}

			if($om>1){
				$settings['label_v'] = 'Ventas  x'.nformat($om,0).' Bs.';
			}
		}

		//$graph = $this->graphsvg->instance(550,300,$settings);
		$colours = array(
				array('#6bc575:0.5','#6bc575:0.5'),
				array('#9466A3:0.5','#9466A3:0.5'),
				array('#6a8ef0:0.5','#6a8ef0:0.5'),
				array('#000000:0.5','#000000:0.5')
			);
		//if(count($values)>0){ $graph->Values($values); }

		//links,ancho,alto,tipo,settings,colores,values;
		$links = '';
//var_dump($values);die();
		$graph = $this->svggraf->graficosvg($links,800,300,'GroupedBarGraph',$settings,$colours,$values);


		$settings2 = array(
			'back_colour' => '#FFFFFF',
			'stroke_colour' => '#000',
			'back_stroke_width' => 0,
			'back_stroke_colour' => '#eee',
			'pad_right' => 20,
			'pad_left' => 20,
			//'link_base' => '/',
			'link_target' => '_top',
			'show_labels' => true,
			'show_label_amount' => false,
			'label_font' => 'Georgia',
			'label_font_size' => '11',
			'label_colour' => '#000',
			'units_before_label' => '%',
			'sort' => false,
			'inner_text' =>'Ventas x Día',
			//'label_position' => 1,
		);
		$colours = array('#fec6a1', '#cafea9', '#feeda8', '#addce9', '#eeb8fd', '#fdfe96', '#fdfe96', '#cca8ff', '#80e4fe', '#fcd3f3', '#e9c4b1', '#c7e8b1');
		//$graph2 = $this->graphsvg->instance(220,300,$settings2);
		//$graph2->colours($colours);
		//if(count($values2)>0){ $graph2->values($values2); }

		$graph2 = ''; //$this->svggraf->graficosvg($links,220,300,'DonutGraph',$settings2,$colours,$values2);

		$settings3 = array(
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

		//$graph3 = $this->graphsvg->instance(370,150,$settings3);
		//$graph3->values($values3);

		//links,ancho,alto,tipo,settings,colores,values;
		$graph3 = $this->svggraf->graficosvg($links,370,150,'LineGraph',$settings3,$colours,$values3);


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

		//$graph4 = $this->graphsvg->instance(370,150,$settings4);
		//$graph4->values($values4);

		//links,ancho,alto,tipo,settings,colores,values;
		$graph4 = $this->svggraf->graficosvg($links,370,150,'LineGraph',$settings4,$colours,$values4);


		$grid = new DataGrid2('',$data);
		$grid->totalizar('impuesto','cobrado','contado','credito','subtotal','numfac');
		$grid->column('D&iacute;a'    , '<b><#dia#></b>');
		$grid->column('Sub-Total'     , '<nformat><#subtotal#></nformat>'  ,'align=\'right\'');
		$grid->column('Impuesto'      , '<nformat><#impuesto#></nformat>'  ,'align=\'right\'');
		$grid->column('Contado'       , '<b style=\'color:#6bc575\'><nformat><#contado#></nformat></b>','align=\'right\'');
		$grid->column('Cr&eacute;dito', '<b style=\'color:#9466A3\'><nformat><#credito#></nformat></b>','align=\'right\'');
		$grid->column('Cobrado'       , '<b style=\'color:#6a8ef0\'><nformat><#cobrado#></nformat></b>','align=\'right\'');
		$grid->column('% Ventas'      , '<nformat><#porcentaje#></nformat>' ,'align=\'right\' title=\'Participaci&oacute;n en ventas\'');
		$grid->column('Cant. Fact'    , '<nformat><#numfac#>|0</nformat>'   ,'align=\'right\' title=\'Factures realizadas\'');
		$grid->column('Act.cli'       , '<nformat><#clientes#>|0</nformat>' ,'align=\'right\' title=\'Clientes activados\'');
		$grid->column('Pr.Reng.'      , '<nformat><#renglones#>|0</nformat>','align=\'right\' title=\'Promedio de renglones por factura\' title=\'Renglones promedio en factura\'');
		$grid->build();

		//$data['content']  =  open_flash_chart_object(680,300, site_url("ventas/mensuales/grafico/$mes/$anio"));
		$data['content']  = '<p style=\'text-align:center\'>';
		$data['content'] .= $graph['grafico'];   //->Fetch('GroupedBarGraph', false);
		//$data['content'] .= $graph2['grafico'];  //->Fetch('DonutGraph', false);
		$data['content'] .= '<br>';
		$data['content'] .= $graph4['grafico'];  //->Fetch('LineGraph', false);
		$data['content'] .= $graph3['grafico'];  //->Fetch('LineGraph', false);
		$data['content'] .= '</p>';
		$data['content'] .= $filter->output.$grid->output;
		$data['title']    = heading('Ventas del Mes');
		$data['head']     = script('jquery.pack.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js').$this->rapyd->get_head();
		$data['head']    .= $graph['graficojs'];
		//$data['head']    .= $graph2->FetchJavascript();
		$data['head']    .= $graph3['graficojs'];
		$data['head']    .= $graph4['graficojs'];
		$this->load->view('view_ventanas', $data);
	}

	function grafico($mes=NULL,$anio=NULL){
		if(empty($mes) && empty($anio)) return;
		$this->load->library('Graph');
		$titulo=$data_1=$data_2=$data_3=$data_tips_1=$data_tips_2=$data_tips_3=array();

		$fechai=$anio.str_pad($mes, 2, '0', STR_PAD_LEFT).'01';
		$fechaf=$anio.str_pad($mes, 2, '0', STR_PAD_LEFT).'31';

		$data=$this->_sincrodata($fechai,$fechaf);
		$om=1; while($this->maxval/$om>100) $om=$om*10;

		foreach($data as $row){
			$titulo[]=$row['dia'];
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

		$odata_3 = new line_hollow( 2, 3, '0x9933CC');
		$odata_3->key( 'Cobranzas a Cr&eacute;dito', 10 );
		$odata_3->data = $data_3;
		$odata_3->tips = $data_tips_3;

		$g = new Graph();
		if($this->maxval>0){
			$g->title( 'Ventas del mes '.$mes.'/'.$anio,'{font-size:18px; color: #d01f3c}');
			$g->set_is_decimal_separator_comma(1);

			$g->data_sets[] = $odata_3;
			$g->data_sets[] = $odata_1;
			$g->data_sets[] = $odata_2;

			$g->set_y_max(ceil($this->maxval/$om));
			$g->y_label_steps( 5 );
			$g->set_x_labels($titulo);
			$ejey=number_format($om,0,'','.');
			$g->set_y_legend( 'Venta X '.$ejey.' (Bs)',14,'0x639F45' );
			$g->set_x_legend( 'D&iacute;as del mes '.$mes, 14,'0x639F45' );
			$g->set_tool_tip( '#key#<br>D&iacute;a: #x_label# <br>Monto: #tip#' );
		}else
			$g->title( 'No existen ventas en la Fecha Seleccionada','{font-size:18px; color: #d01f3c}');
		  $g->bg_colour='#FFFFFF';
		//$g->set_bg_image(site_url('/images/ventafon.png'), 'center', 'middle' );
		echo utf8_encode($g->render());
	}

	//******************************************************************
	//
	function _sincrodata($fechai,$fechaf){
		$maxval   = 0;
		$totalven = $this->datasis->dameval("SELECT SUM(totals*IF(tipo_doc='D',-1,1)) AS v FROM sfac WHERE tipo_doc<>'X' AND referen<>'P' AND fecha>='${fechai}' AND fecha<='${fechaf}'");

		$mSQL_1="
		SELECT fecha, DATE_FORMAT(fecha,'%d') AS dia,
			SUM(totals*IF(tipo_doc='D',-1,1)) AS subtotal,
			SUM(iva*IF(tipo_doc='D',-1,1)) AS impuesto,
			SUM(totalg*(referen IN ('E','M'))*IF(tipo_doc='D',-1,1)) AS contado,
			SUM(totalg*(referen NOT IN ('E','M'))*IF(tipo_doc='D',-1,1)) AS credito,
			SUM(totalg*IF(tipo_doc='D', -1, 1))/COUNT(*)AS porcentaje,
			SUM(tipo_doc='F') AS numfac, COUNT(DISTINCT cod_cli) AS clientes, AVG(renglones) AS renglones
		FROM sfac WHERE tipo_doc<>'X' AND referen<>'P' AND fecha>='${fechai}' AND fecha<='${fechaf}'
		GROUP BY fecha";

		$mSQL_2 ="
		SELECT fecha, DATE_FORMAT(fecha,'%d') AS dia , SUM(monto) AS cobrado 
		FROM sfpa
		WHERE tipo_doc<>'X' AND fecha>='${fechai}' AND fecha<='${fechaf}' AND tipo_doc='AB'
		GROUP BY fecha ORDER BY fecha";

		$DB2 = $this->load->database('default', TRUE);

		$query_1=$this->db->query($mSQL_1);
		$query_2=$DB2->query($mSQL_2);

		$i_1=$i_2=0;
		$data=$comodin=array();
		$cant_1=$query_1->num_rows();
		$cant_2=$query_2->num_rows();
		if ($cant_1> 0 or  $cant_2> 0)  {
			$row_1 = $query_1->first_row('array');
			$row_2 = $query_2->first_row('array');
			if($cant_1==0) $row_1['dia']=32;
			if($cant_2==0) $row_2['dia']=32;

			while($i_1<$cant_1 or $i_2<$cant_2){
				if ($row_1['dia']==$row_2['dia']){      //Dias con ventas y cobranzas
					$comodin['dia']        = $row_1['dia'];
					$comodin['fecha']      =$row_1['fecha'];
					$comodin['subtotal']   =$row_1['subtotal'];
					$comodin['impuesto']   =$row_1['impuesto'];
					$comodin['contado']    =$row_1['contado'];
					$comodin['credito']    =$row_1['credito'];
					$comodin['cobrado']    =$row_2['cobrado'];
					$comodin['numfac']     =$row_1['numfac'];
					$comodin['clientes']   =$row_1['clientes'];
					$comodin['renglones']  =$row_1['renglones'];
					$comodin['porcentaje'] =($totalven!=0)? round($row_1['subtotal']*100/$totalven,2):0;
					$row_1 = $query_1->next_row('array');
					$row_2 = $query_2->next_row('array');
					if($comodin['dia']==$row_2['dia']) $row_2['dia']=32;
					if($comodin['dia']==$row_1['dia']) $row_1['dia']=32;
					$i_1++;
					$i_2++;
				}elseif($row_1['dia'] > $row_2['dia'] ){ //Dias con solo cobranzas
					$comodin['dia']        = $row_2['dia'];
					$comodin['fecha']      =$row_2['fecha'];
					$comodin['subtotal']   =0;
					$comodin['impuesto']   =0;
					$comodin['contado']    =0;
					$comodin['credito']    =0;
					$comodin['cobrado']    =$row_2['cobrado'];
					$comodin['numfac']     =0;
					$comodin['clientes']   =0;
					$comodin['renglones']  =0;
					$comodin['porcentaje'] =0;
					$row_2 = $query_2->next_row('array');
					if($comodin['dia']==$row_2['dia']) $row_2['dia']=32;
					$i_2++;
				} else {                                 //Dias con solo ventas
					$comodin['dia']        = $row_1['dia'];
					$comodin['fecha']      =$row_1['fecha'];
					$comodin['subtotal']   =$row_1['subtotal'];
					$comodin['impuesto']   =$row_1['impuesto'];
					$comodin['contado']    =$row_1['contado'];
					$comodin['credito']    =$row_1['credito'];
					$comodin['cobrado']    =0;
					$comodin['numfac']     =$row_1['numfac'];
					$comodin['clientes']   =$row_1['clientes'];
					$comodin['renglones']  =$row_1['renglones'];
					$comodin['porcentaje'] =($totalven!=0)? round($row_1['subtotal']*100/$totalven,2):0;
					$row_1 = $query_1->next_row('array');
					if ($comodin['dia']==$row_1['dia']) $row_1['dia']=32;
					$i_1++;
				}
				if($comodin['contado'] > $maxval) $maxval=$comodin['contado'];
				if($comodin['credito'] > $maxval) $maxval=$comodin['credito'];
				if($comodin['cobrado'] > $maxval) $maxval=$comodin['cobrado'];
				$data[]=$comodin;
				if(count($data)>=32) break;
			}
		}
		$this->maxval=$maxval;
		return($data);
	}
}
