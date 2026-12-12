/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
$this->rapyd->load('datafilter2');
$this->rapyd->load('datatable');
$scli=array(
	'tabla'   =>'scli',
	'columnas'=>array(
		'cliente' =>'Código Cliente',
		'nombre'=>'Nombre',
		'contacto'=>'Contacto'),
	'filtro'  =>array('cliente'=>'Código Cliente','nombre'=>'Nombre'),
	'retornar'=>array('cliente'=>'cod_cli'),
	'titulo'  =>'Buscar Cliente');

$mSOCIO=array(
	'tabla'   =>'scli',
	'columnas'=>array(
		'cliente' =>'Código Cliente',
		'nombre'=>'Nombre',
		'contacto'=>'Contacto'),
	'filtro'  =>array('cliente'=>'Código Cliente','nombre'=>'Nombre'),
	'retornar'=>array('cliente'=>'socio'),
	'titulo'  =>'Buscar Cliente');

$cboton=$this->datasis->modbus($scli);
$bsocio=$this->datasis->modbus($mSOCIO,'socio');

if(!empty($_POST['socio'])) $_POST['cod_cli']='';

$filter = new DataFilter2('Filtro del Reporte');
$filter->attributes=array('onsubmit'=>'is_loaded()');

$filter->db->from('smov AS a');
$filter->db->join('scli AS b','a.cod_cli=b.cliente');
$filter->db->join('grcl AS c','b.grupo=c.grupo', 'left');
$filter->db->join('zona AS e','b.zona=e.codigo', 'left');
$filter->db->where("a.abonos<>a.monto AND a.tipo_doc IN ('AN','FC','ND','GI','NC')");

$filter->cod_cli = new inputField('Cliente', 'cod_cli');
$filter->cod_cli->clause='where';
$filter->cod_cli->db_name='cod_cli';
$filter->cod_cli->operator='=';
$filter->cod_cli->size = 11;
$filter->cod_cli->append($cboton);

$filter->socio = new inputField('Socio', 'socio');
$filter->socio->clause ='in';
$filter->socio->size = 11;
$filter->socio->db_name='(b.socio,b.cliente) ';
$filter->socio->append($bsocio.' No se tomará en cuenta el cliente');

$filter->field = new containerField('F0','');
$filter->field->clause='';
$filter->activos = new checkboxField('Clientes activos', 'activos', 'S','N');
$filter->activos->insertValue='N';
$filter->activos->rule='enum[S,N]';
$filter->activos->in='field';
$filter->activos->clause='';
$filter->field1 = new containerField('F1','Solo clientes activos ');
$filter->field1->clause='';
$filter->field1->in='field';

$filter->vencido = new checkboxField('Solo saldos Vencidos', 'vencidos', 'S','N');
$filter->vencido->insertValue='N';
$filter->vencido->rule='enum[S,N]';
$filter->vencido->in='field';
$filter->vencido->clause='';
$filter->field2 = new containerField('F2','Saldos Vencidos ');
$filter->field2->clause='';
$filter->field2->in='field';

$filter->tipo = new dropdownField('Tipo de Documento', 'tipo_doc[]');
$filter->tipo->option('','Todos');
$filter->tipo->option('FC','Facturas');
$filter->tipo->option('GI','Giros');
$filter->tipo->option('ND','Notas de Deb.');
$filter->tipo->option('AN','Anticipos');
$filter->tipo->option('NC','Notas de Crédito');
$filter->tipo->clause='';
$filter->tipo->style='width:120px';
$filter->tipo->multiple=true;
$filter->tipo->clause = '';

$tvend = $this->input->post('tvend');
$fvend ='b.vendedor';
if($tvend!==false){ $fvend =$tvend; }
$arr_agrupa=array(
	'b.cliente' => array( //Agrupado
		array('TRIM(b.cliente)  AS cod_cli', 'TRIM(b.nombre) AS nombre', 'TRIM(b.rifci) AS rifci'), //Select
		'Cliente (<#cod_cli#>) <#nombre#> <#rifci#>',                                //Etiqueta del grupo
		'cod_cli',                                                                   //Primera columna (Cuando es totalizado)
		'Cliente'),                                                                  //Etiqueta (Cuando es totalizado)
	$fvend => array(
		array('TRIM(COALESCE(d.vendedor,\'\')) AS cod_ven', 'TRIM(COALESCE(d.nombre,\'Sin Vendedor\')) AS nombre'),
		'Vendedor <#cod_ven#> <#nombre#>',
		'cod_ven',
		'Vendedor'),
	'c.grupo' => array(
		array('TRIM(COALESCE(c.grupo,\'\')) AS cod_gru', 'TRIM(COALESCE(c.gr_desc,\'Sin Grupo\')) AS nombre'),
		'Grupo de cliente <#cod_gru#> <#nombre#>',
		'cod_gru',
		'Grupo'),
	'e.codigo' => array(
		array('TRIM(COALESCE(e.codigo,\'\')) AS cod_zon', 'TRIM(COALESCE(e.nombre,\'Sin Zona\')) AS nombre'),
		'Zona de cliente <#cod_zon#> <#nombre#>',
		'cod_zon',
		'Zona'),
);
$arr_agkeys = array_keys($arr_agrupa);
$filter->agrupado = new dropdownField('Agrupado por', 'agrupado');
$filter->agrupado->clause='';
$filter->agrupado->operator='';
foreach($arr_agrupa as $ind=>$arr){
	$filter->agrupado->option($ind, $arr[3]);
}
$filter->agrupado->rule='required|enom['.implode(',',$arr_agkeys).']';
$filter->agrupado->insertValue=$arr_agkeys[0];
$filter->agrupado->style='width:120px';

$filter->totalizado = new checkboxField('Totalizado', 'totalizado', 'S','N');
$filter->totalizado->insertValue='N';
$filter->totalizado->rule='enum[S,N]';
$filter->totalizado->in='agrupado';
$filter->totalizado->clause='';
$filter->field3 = new containerField('F3','Totalizado ');
$filter->field3->in='agrupado';
$filter->field3->clause='';

$filter->bolivares = new checkboxField('Bolivares', 'bs', 'S','N');
$filter->bolivares->insertValue='N';
$filter->bolivares->rule='enum[S,N]';
$filter->bolivares->in='agrupado';
$filter->bolivares->clause='';
$filter->field5 = new containerField('F3','Bolivares ');
$filter->field5->in='agrupado';
$filter->field5->clause='';

$filter->zona = new dropdownField('Zona', 'zona');
$filter->zona->db_name='b.zona';
$filter->zona->clause='where';
$filter->zona->operator='=';
$filter->zona->option('','Todas');
$filter->zona->options('SELECT codigo, TRIM(nombre) AS l FROM zona ORDER BY nombre');
$filter->zona->group='Cliente';

$filter->ciudad = new dropdownField('Ciudad', 'ciudad');
$filter->ciudad->db_name='b.ciudad1';
$filter->ciudad->clause='where';
$filter->ciudad->operator='=';
$filter->ciudad->option('','Todos');
$filter->ciudad->options('SELECT ciudad, TRIM(ciudad) AS l FROM ciud ORDER BY ciudad');
$filter->ciudad->group='Cliente';

$filter->grupo = new dropdownField('Grupo', 'grupo');
$filter->grupo->db_name='b.grupo';
$filter->grupo->clause='where';
$filter->grupo->operator='=';
$filter->grupo->option('','Todos');
$filter->grupo->options('SELECT grupo, TRIM(gr_desc) AS v FROM grcl ORDER BY gr_desc');
$filter->grupo->group='Cliente';

$filter->vendedor = new dropdownField('Vendedor', 'vendedor');
$filter->vendedor->db_name=$fvend;
$filter->vendedor->clause='where';
$filter->vendedor->operator='=';
$filter->vendedor->option('','Todos');
$filter->vendedor->options('SELECT vendedor, TRIM(nombre) AS v FROM vend WHERE tipo<>\'I\' ORDER BY nombre');
$filter->vendedor->style='width:180px;';
$filter->vendedor->group='Cliente';

$filter->tvend = new dropdownField('Tipo de Fecha','tfecha');
$filter->tvend->option('a.vendedor', 'Ficha de cliente');
$filter->tvend->option('b.vendedor', 'Movimiento');
$filter->tvend->rule='required|enum[a.vendedor,b.vendedor]';
$filter->tvend->style='width:110px;';
$filter->tvend->insertValue='a.vendedor';
$filter->tvend->clause='';
$filter->tvend->in='vendedor';

$filter->clase = new dropdownField('Clase', 'clase');
$filter->clase->db_name='c.clase';
$filter->clase->clause='where';
$filter->clase->operator='=';
$filter->clase->option('','Todos');
$filter->clase->options(array('C'=> 'Cliente','O'=>'Otros','I'=>'Internos'));
$filter->clase->group='Cliente';

$filter->salformat = new radiogroupField('Formato de salida','salformat');
$filter->salformat->options($this->opciones);
$filter->salformat->insertValue ='PDF';
$filter->salformat->clause = '';
$filter->salformat->group = 'Salida';

$filter->buttons('search');
$filter->build();

if($this->rapyd->uri->is_set('search')){

	$totalizado = $filter->totalizado->newValue;
	$bolivares = $filter->bolivares->newValue;
	$agrupado  = $filter->agrupado->newValue;

	$dtipos= '';
	$tipos = $_POST['tipo_doc'];

	if(is_array($tipos) && count($tipos)>0  && !empty($tipos)){
		$dbtipos = array();
		foreach($tipos as $tt){
			if(!empty($tt)){
				$dbtipos[]=$this->db->escape($tt);
			}
		}
		if(count($dbtipos)>0){
			$filter->db->where('a.tipo_doc IN ('.implode(',',$dbtipos).')');
			$dtipos = implode(', ',$tipos);
		}
	}

	$filter->db->join('vend AS d','d.vendedor='.$fvend, 'left');

	if($filter->activos->newValue=='S'){ $filter->db->where('b.tipo > 0'); }
	if($filter->vencido->newValue=='S'){ $filter->db->where('CURDATE() >= a.vence'); }

	$filter->db->orderby('nombre');
	$sel = $arr_agrupa[$agrupado][0];
	if($totalizado=='S'){
		$sel[] = "(SUM((a.monto)*IF(a.tipo_doc IN ('AN','NC'),-1,1))/
				a.dolarcambio AS monto";
				   
		$sel[] = "(SUM((a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1))/
		 		a.dolarcambio AS saldo";

		$sel[] = "((a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1)/a.dolarcambio AS saldob";
		$sel[] = "(SELECT cambio FROM monecam WHERE moneda = 'USD' ORDER BY fecha DESC LIMIT 1) AS tasahoy";	
		$sel[] = "(SELECT cambio FROM monecam WHERE moneda = 'USD' AND SUBSTRING(fecha, 1, 10)=a.fecha ORDER BY id DESC LIMIT 1) AS tasa";
		$sel[] = "a.dolarcambio AS tasadoc";
					 
		$sel[] = "(a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1)/
		(IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)=a.fecha AND moneda = 'USD' LIMIT 1) IS NULL,
				  (SELECT cambio FROM monecam WHERE fecha < a.fecha AND moneda = 'USD' ORDER BY fecha DESC LIMIT 1),
				  (SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)=a.fecha AND moneda = 'USD' LIMIT 1)))*

					(SELECT cambio FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1) AS saldob";

		
		$filter->db->group_by($agrupado);
	}else{
		if($agrupado!='b.cliente'){
			$sel[] = 'TRIM(b.cliente) AS cod_cli';
			$sel[] = 'TRIM(b.nombre)  AS sclinombre';
			$sel[] = 'TRIM(b.rifci) AS rifci';
			$filter->db->orderby('sclinombre');
		}
		$sel[] = "IF(a.tipo_ref='NE','NE',a.tipo_doc) AS tipo_doc";
		$sel[] = 'a.fecha';
		$sel[] = 'a.numero';
		$sel[] = 'a.vence';
		$sel[] = 'a.abonos';
		$sel[] = 'DATEDIFF(CURDATE(),a.vence) AS dv';
		$sel[] = "(a.monto)*IF(a.tipo_doc IN ('AN','NC'),-1,1)/
				a.dolarcambio AS monto";

		$sel[] = "(a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1)/
				a.dolarcambio AS saldo";
					 
		$sel[] = "(a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1)/
					(IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)=a.fecha AND moneda = 'USD' LIMIT 1) IS NULL,
				  (SELECT cambio FROM monecam WHERE fecha < a.fecha AND moneda = 'USD' ORDER BY fecha DESC LIMIT 1),
				  (SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)=a.fecha AND moneda = 'USD' LIMIT 1)))*

					(SELECT cambio FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1) AS saldob";
					 
		$sel[] = "(SELECT cambio FROM monecam WHERE moneda = 'USD' ORDER BY fecha DESC LIMIT 1) AS tasahoy";
		$sel[] = "(SELECT cambio FROM monecam WHERE moneda = 'USD' AND SUBSTRING(fecha, 1, 10)=a.fecha ORDER BY id DESC LIMIT 1) AS tasa";
		$sel[] = "a.dolarcambio AS tasadoc";
					 
		
					 
		
	}
	$filter->db->orderby('a.fecha,a.transac');
	$filter->db->select($sel);

	$mSQL=$this->rapyd->db->_compile_select();
	//echo $mSQL; exit();

 	$sobretabla='';
 	if(!empty($filter->cod_cli->newValue))  $sobretabla.='  Cliente : ('.$filter->cod_cli->newValue.') '.$this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$this->db->escape($filter->cod_cli->newValue));
 	if(!empty($filter->socio->newValue))    $sobretabla.='  Socio: ('.$filter->socio->newValue.') '.$this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$this->db->escape($filter->socio->newValue));
	if(!empty($filter->zona->newValue))     $sobretabla.='  Zona: '.$filter->zona->description;
	if(!empty($filter->ciudad->newValue))   $sobretabla.='  Ciudad: '.$filter->ciudad->description;
	if(!empty($filter->grupo->newValue))    $sobretabla.='  Grupo: '.$filter->grupo->description;
	if(!empty($filter->vendedor->newValue)) $sobretabla.='  Vend.: '.$filter->vendedor->description.' '.$filter->tvend->description;
	if(!empty($filter->clase->newValue))    $sobretabla.='  Clase: '.$filter->clase->description;
	if(!empty($agrupado)) $sobretabla.='  '.(($totalizado=='S')?'Totalizado':'Agrupado').' por: '.$filter->agrupado->description.' '.(($agrupado==$fvend)? 'en '.strtolower($filter->tvend->description) :'');
	if(!empty($dtipos))   $sobretabla.=' Tipo de doc.: '.$dtipos;

	$pdf = new PDFReporte($mSQL);
	$pdf->setHeadValores('TITULO1');
	$pdf->setSubHeadValores('TITULO2','TITULO3');
	$pdf->setTitulo('Efectos Pendientes');
	$pdf->setSubTitulo("Para la fecha: ".date("d-m-Y"));


	$subtitu=array();
	if($filter->activos->newValue=='S'){ $subtitu[] = 'Solo clientes activo'; }
	if($filter->vencido->newValue=='S'){ $subtitu[] = 'Solo saldos vencidos'; }
	//if($totalizado=='S'){ $subtitu[] = 'Totalizado'; }

	if(count($subtitu)>0){ $pdf->setSubTitulo(implode(', ',$subtitu)); }

  	$pdf->setSobreTabla($sobretabla,9);
   	$pdf->AddPage();
	$pdf->setTableTitu(10,'Times');

	if($totalizado=='N'){
		$pdf->AddCol('tipo_doc',12,'Tipo',     'L',9);
		$pdf->AddCol('numero'  ,21,'Número' ,  'L',9);
		$pdf->AddCol('fecha'   ,20,'Emisión',  'C',9);
		$pdf->AddCol('vence'   ,20,'Vence',    'C',9);
		$pdf->AddCol('dv'      ,10,'Días',     'R',9);
	}else{
		$pdf->AddCol($arr_agrupa[$agrupado][2] ,15,$arr_agrupa[$agrupado][3] ,'C',8);
		$pdf->AddCol('nombre'  ,80,'Nombre'    ,'L',7);
		$pdf->AddCol('rifci'   ,22,'Rif'       ,'L',8);
	}
	$pdf->AddCol('monto'   ,25,'Importe$',  'R',9);
 	$pdf->AddCol('saldo'   ,25,'Saldo$',    'R',9);
    
	if($bolivares=='S'){
		$pdf->AddCol('tasadoc'  ,25,'TASA DOC',        'R',9);
		$pdf->AddCol('tasahoy'  ,25,'TASA HOY',        'R',9);
		$pdf->AddCol('saldob'   ,25,'SaldoBs Actualizado',    'R',9);
	}

	if($totalizado=='N'){
		if($agrupado!='b.cliente'){
			$pdf->setGrupoLabel(array($arr_agrupa[$agrupado][1], 'Cliente (<#cod_cli#>) <#sclinombre#> <#rifci#>'));
			$pdf->setGrupo(array($arr_agrupa[$agrupado][2], 'cod_cli'));
		}else{
			$pdf->setGrupoLabel($arr_agrupa[$agrupado][1]);
			$pdf->setGrupo($arr_agrupa[$agrupado][2]);
		}
	}

	if($bolivares=='S'){
		$pdf->setTotalizar('monto','saldo','saldob');
	}else{
		$pdf->setTotalizar('monto','saldo');
	}

	$pdf->Table();
	$pdf->Output();

}else{
	if(strlen($filter->error_string)) $data['error']=$filter->error_string;
	$data['filtro'] = $filter->output;
	$data['titulo'] = '<h2 class="mainheader">Efectos Pendientes</h2>';
	$data['head'] = $this->rapyd->get_head();
	$this->load->view('view_freportes', $data);
}
