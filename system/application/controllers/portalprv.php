<?php
class Portalprv extends Controller {
	var $cant;
	var $titp    = '';
	var $tits    = '';
	var $url     = 'portalprv/';
	var $clipro  = '';

	function __constuct(){
		parent::__constuct();
		$this->load->library('rapyd');
		$this->load->library('svggraf');
		$this->rapyd->load('datagrid2');
		$this->rapyd->load('dataform');
		$this->cant=10;
		if(!$this->session->userdata('logged_in')){
			$usuario      = $this->session->userdata('usuario');
			$this->clipro = $this->datasis->dameval('SELECT clipro FROM usuario WHERE us_codigo="'.$usuario.'"');
		}
	}

	function index(){
		$this->session->set_userdata('panel', $this->uri->segment(3));
		$data['title']  = 'PORTAL DEL PROVEEDOR';
		if ($this->datasis->login()) $data['title']  = 'PORTAL DEL PROVEEDOR';
		if (!empty($_POST)){
			$user = $this->input->post('user');
			$psw  = $this->input->post('pws');
			$_POST['user'] = $user;
			$_POST['psw'] = $psw;
			redirect('bienvenido/autentimovil');
		}

 		/* $grid = $this->defgrid();
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();
		$grids            = $param['grids'][0]['gridname']; */ 
		

		$usuario = $this->session->userdata('usuario');
		$clipro  = $this->datasis->dameval('SELECT clipro FROM usuario WHERE us_codigo="'.$usuario.'"');

		$salida = '';
		$script = '
		<script>
 		$( function() {
			$( ".widget input[type=submit], .widget a, .widget button" ).button();
			$( "button, input, a" ).click( function( event ) {
				if (this.name == "b1") {
					window.location = "'.site_url('portalprv').'";
				}else if (this.name == "b2"){
					window.open(\'ventas/pfac/cargar/'.$origen="PP".'\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
				}else if (this.name == "b3"){
					window.open(\'/proteoerp/reportes/ver/EVEPROPRV\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
				}else if (this.name == "b4"){
					window.open(\'/proteoerp/reportes/ver/SITEMSPRV\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
				}else if (this.name == "b5"){
					window.open(\'/proteoerp/reportes/ver/COSTOCONP\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
				}else if (this.name == "b6"){
					window.open(\'/proteoerp/reportes/ver/TRAPROV\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
				}else if (this.name == "b7"){
					window.open(\'/proteoerp/reportes/ver/TRAPROV'.'/'.$clipro.'\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
				}else if (this.name == "b8"){
					$.post("'.site_url('portalprv/inventariop').'",
					function(data){
						$("#contexto").html(data);
				});
				}else if (this.name == "b9"){
					//window.open("portalprv/p_grafica", "Ver gráficos", "width=1200,height=800,target=_blank")
					$.post("'.site_url('portalprv/p_grafica').'",
					function(data){
						$("#contexto").html(data);
					});
				}else if (this.name == "b10"){
					// Obtener todas las cookies
					var cookies = document.cookie.split(";");
				
					// Iterar sobre todas las cookies y eliminarlas
					for (var i = 0; i < cookies.length; i++) {
					var cookie = cookies[i];
					var eqPos = cookie.indexOf("=");
					var name = eqPos > -1 ? cookie.substr(0, eqPos) : cookie;
					document.cookie = name + "=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/";
					}
				
					location.reload();
				}
			});
		}); 
		</script>
		';

		if(!$this->session->userdata('logged_in')){
			$this->clipro = '';
			$WestPanel = $this->ingreso();
			$WestPanel2 = '';
			$WestPanel3 = '';
		} else {
			$anchob = '130'; 
			$usuario = $this->session->userdata('usuario');
			$clipro  = $this->datasis->dameval('SELECT clipro FROM usuario WHERE us_codigo="'.$usuario.'"');

			$WestPanel = '';

			$WestPanel2 = '
			<header>
			<div class="interior">
			  <a class="logo" target="blank"><img src="images/web/logonew.png" alt="Logo"></a>
			  <nav class="navegacion">
				<ul>
				  <li><a name="b1" href="#">Inicio</a></li>
				  <li><a name="b2" href="#">Cargar Pedido</a></li>
				  <li class="submenu">
					<a href="#">Reportes</a>
					<ul class="hijos">
					  <li><a name="b3" href="#">Movimiento</a></li>
					  <li><a name="b4" href="#">Ventas</a></li>
					  <li><a name="b5" href="#">Kardex</a></li>
					  <li><a name="b6" href="#">Transferencias</a></li>
					  <li><a name="b7" href="#">Oferta Vol.</a></li>
					</ul>
				  </li>
				  <li><a name="b8" href="#">Inventario</a></li>
				  <li><a name="b9" href="#">Estadísticas</a></li>
				  <li><a name="b10" href="#">Salir</a></li>
				</ul>
			  </nav>
			</div>
		  </header>
			';
	} 

		$adic = array(
			array('id'=>'ventana',  'title'=>'Agregar/Editar Registro'),
		);

		$SouthPanel = $this->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);
		$nombre = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($this->clipro));

		if($this->session->userdata('logged_in'))
			//$data['centerpanel'] = $this->primera();

		$data['script']      = $script;
		$data['SouthPanel']  = $SouthPanel;
		$data['WestPanel']   = $WestPanel;
		$data['WestPanel2']   = $WestPanel2;
		//$data['grids']       = $grids;
		$data['encabeza']    = $nombre;
		$this->load->view('view_portalprv', $data);
	}

	function SouthPanel($leyenda = '', $adic = array() ){
		$SouthPanel = '<div id="BottomPane" class="ui-layout-south ui-widget">
		<table cellpadding="0" cellspacing="0" width="100%">
			<tr>
				<td><span style="font-size:14px;font-weight:bold;">'.$leyenda.'</span></td>
				<td><div id="respuesta"></div></td>
				<td><div id="info_tabla"></div></td>
			</tr>
		</table>
		</div> <!-- #BottomPanel -->';

		foreach( $adic as $me ){
			$SouthPanel .= "<div id='".$me["id"]."' title='".$me["title"]."'></div>\n";
		}
		return $SouthPanel;
	}

 	function ingreso(){
		$cuerpo = '
		<div class="login-content">
			<div class="contenedor-formulario contenedor">
			<div class="imagen-formulario">

			</div>';

		$cuerpo  .= form_open('bienvenido/autentiprv',array('class' => 'formulario','name' => 'formulario','id'=>'formulario'));

		$cuerpo .= '
				<div class="texto-formulario">
					<h2>Bienvenido</h2>
					<p>Ingrese sus credenciales</p>
				</div>
				<div class="input">
					<label for="usuario">Usuario</label>
					<input placeholder="Ingresa tu nombre" type="text" id="user" name="user">
				</div>
				<div class="input">
					<label for="contraseña">Contraseña</label>
					<input placeholder="Ingresa tu contraseña" type="password" id="pws" name="pws">
				</div>
				<div class="input">
					<button type="usr_submit">Entrar</button>
				</div>
			</div>
		</div>';
/* 	
				'.form_submit("usr_submit", "Entrar").'

 */
		$cuerpo .= form_close();
		return $cuerpo;
	} 

	function inicio($clipro){
		$proveed = $this->datasis->damereg('SELECT * FROM sprv WHERE proveed='.$this->db->escape($clipro));
		$cuerpo = "
		<div class='inicio'>
			<h1>Bienvenido ".utf8_encode($proveed['nombre'])."</h1>
		</div>
		";

		return $cuerpo;
	}

	//******************************************************************
	// Funcion de ingreso
	function primera(){
		echo '';
		return;
		$salida1 = '
             <div class="swiper-slide swiper-slide-duplicate" data-swiper-slide-index="1" style="width: 112px;">
                <figure class="swiper-slide-inner">
                   <img class="swiper-slide-image" src="Drocerca/drocerca-234.png" alt="scaled-02">
                </figure>
             </div>
		';
		return $salida;
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
/* 	function defgrid( $deployed = false ){
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$i      = 1;
		$editar = 'false';

		$grid   = new $this->jqdatagrid;

		$grid->addField('activo');
		$grid->label('*');
		$grid->params(array(
			'align'        => '"center"',
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 20,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ value: { "N":"No","S":"Si"},  style:"width:100px"}',
			'formoptions'   => '{label:"Activo"}',
			'formatter'     => 'factivo'
		));

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 110,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('barras');
		$grid->label('Codigo de Barras');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 260,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
		));

		$grid->addField('existen');
		$grid->label('Existencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('url');
		$grid->label('Sitio Web');
		$grid->params(array(
			'align'         => "'left'",
			'frozen'        => 'true',
			'width'         => 100,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('200');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);
		//$grid->setOndblClickRow('');

		#show/hide navigations buttons
		$grid->setAdd(    false ); //$this->datasis->sidapuede('SINV','INCLUIR%' ));
		$grid->setEdit(   false ); //$this->datasis->sidapuede('SINV','MODIFICA%'));
		$grid->setDelete( false ); //$this->datasis->sidapuede('SINV','BORR_REG%'));
		$grid->setSearch( true  ); //$this->datasis->sidapuede('SINV','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: sinvadd, editfunc: sinvedit, delfunc: sinvdel, viewfunc: sinvshow');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	} */


	//******************************************************************
	// Consulta de Inventario
/*  	function inventariop(){
		$MANO    = substr(date("Y"),0,4)+0;
		$mmfecha = mktime( 0, 0, 0,1, 1, $MANO );
		$qfecha  = date( "Ymd", mktime( 0, 0, 0, date("m",$mmfecha), date("d",$mmfecha), date("Y",$mmfecha) ));
		$qfechaf = date("Ymd");

		if(!$this->session->userdata('logged_in')){
			echo '<h1>Usuario no registrado</h1> Usuario='.$this->session->userdata('usuario');die();
		}

		$usuario = $this->session->userdata('usuario');
		$clipro  = $this->datasis->dameval('SELECT clipro FROM usuario WHERE us_codigo="'.$usuario.'"');
		if (empty($clipro)) { echo 'Proveedor sin codigo';die();}

		$mSQL = '
		SELECT codigo, descrip, existen, SUM(pedido) pedido, fecha
		FROM (
			SELECT a.codigo, a.descrip, a.existen, 0 pedido, MID(a.pfecha1,1,10) fecha
			FROM sinv a
			WHERE a.prov1='.$this->db->escape($clipro).'
			UNION ALL
			SELECT b.codigo, b.descrip, b.existen, sum(cana) pedido, MID(b.pfecha1,1,10) fecha
			FROM itpfac a
			JOIN sinv   b ON a.codigoa = b.codigo
			WHERE a.fecha = curdate() AND  b.prov1='.$this->db->escape($clipro).'
			GROUP BY a.codigoa
		) kk
		GROUP BY codigo
		ORDER BY descrip
		';

		$atts = array(
			'width'     =>'800',
			'height'    =>'600',
			'scrollbars'=>'yes',
			'status'    =>'yes',
			'resizable' =>'yes',
			'screenx'   =>'5',
			'screeny'   =>'5');

			$ladata     = '';
			$tcantidad  = 0;
			$tpedido    = 0;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0)
			{
				foreach ($query->result() as $row)
				{
					$ladata .= "{ codigo:'". $row->codigo.  "', ";
					$ladata .= "descrip:'".  $row->descrip. "', ";
					$ladata .= "existen:'".  $row->existen. "', ";
					$ladata .= "pedido:'".   $row->pedido. "', ";
					$ladata .= "fecha:'".    $row->fecha.  "'},\n ";
					$tcantidad  += $row->existen;
					$tpedido    += $row->pedido;
				}
			}

			$grid = '
$("#inventario").jqGrid({
	datatype: "local",
	shrinkToFit: true,
	autowidth: true,
	height: "300",
	colNames:["Codigo", "Descripcion", "Inventario", "Pedido","U.Compra"],
	colModel:[
		{name:"codigo",  index:"codigo",  width: 80, align:"center",sorttype:"text" },
		{name:"descrip", index:"descrip", width:350, align:"left",  sorttype:"text", search:true },
		{name:"existen", index:"existen", width:100, align:"right", sorttype:"float", formatter:"number", formatoptions: {decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }},
		{name:"pedido",  index:"existen", width:100, align:"right", sorttype:"float", formatter:"number", formatoptions: {decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }},
		{name:"fecha",   index:"fecha",   width:100, align:"center",sorttype:"text" }
	],
	multiselect: false,
	footerrow: true,
	loadComplete: function () {
		$(this).jqGrid(\'footerData\',\'set\',
		{fecha:"", descrip:"TOTALES", existen:"'.$tcantidad.'", pedido:"'.$tpedido.'", fecha:"" });
	},
	caption: "Inventario"
});
var mydatag = [ '."\n$ladata];\n";

		$grid .= ' for(var i=0;i<=mydatag.length;i++) $("#inventario").jqGrid(\'addRowData\',i+1,mydatag[i]);'."\n";
		$centerpanel = 	"<table id=\"inventario\"></table>";

		echo  "<script type=\"text/javascript\">".$grid."</script>".$centerpanel;
	}   */
 
	function inventariop(){
		$usuario = $this->session->userdata('usuario');
		$clipro  = $this->datasis->dameval('SELECT clipro FROM usuario WHERE us_codigo="'.$usuario.'"');
		if (empty($clipro)) { $exit = '<h1>Proveedor sin codigo</h1>';die();}

		$mSQL = '
			SELECT codigo, descrip, exism, exisccs, exisori, ROUND(exism+exisccs+exisori,2) exiscon, precio1, preciod1, SUM(pedido) pedido, fecha
			FROM (
			SELECT a.codigo, a.descrip, a.existen exism, 
			(SELECT existen FROM centro.sinv  WHERE codigo = a.codigo) exisccs,
			(SELECT existen FROM oriente.sinv WHERE codigo = a.codigo) exisori,
			a.precio1, ROUND(a.preciod1,2) preciod1,
			0 pedido, MID(a.pfecha1,1,10) fecha
			FROM sinv a
			WHERE a.prov1='.$this->db->escape($clipro).'

			UNION ALL

			SELECT b.codigo, b.descrip, b.existen exism, 0 AS exisccs, 0 AS exisori, b.precio1, ROUND(b.preciod1,2) preciod1, sum(cana) pedido, MID(b.pfecha1,1,10) fecha
			FROM itpfac a
			JOIN sinv   b ON a.codigoa = b.codigo
			WHERE a.fecha = curdate() AND  b.prov1='.$this->db->escape($clipro).'
			GROUP BY a.codigoa
			) kk
			GROUP BY codigo
			ORDER BY descrip
		';

		$query = $this->db->query($mSQL);

		$data['resultados'] = $query->result();

		$this->load->view('view_sinvprv', $data);
	} 


	//********************************************************************************************************************************
	//Abre la ventana de los graficos
	function p_grafica(){
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->rapyd->load('datagrid2');
		$this->load->library('svggraf');
		$this->load->helper('html');
		$this->rapyd->load('dataform');

		$salida= "";
		$usuario = $this->session->userdata('usuario');
		$clipro  = $this->datasis->dameval('SELECT clipro FROM usuario WHERE us_codigo="'.$usuario.'"');
		$nombre  = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed="'.$clipro.'"');

		$data['title']  = 'Análisis de ventas de proveedor';

		$form = new DataForm($this->url.'p_grafica/process');

		$form->fdesde = new DateonlyField('Desde', 'fdesde','d/m/Y');
		$form->fdesde->insertValue = date('Y-m-d');
		$form->fdesde->rule = 'required';
		$form->fdesde->style = 'background-color: #fff; color: #333; border: 1px solid #ccc; border-radius: 4px; font-family: Arial, sans-serif; font-size: 14px; padding: 8px;';
		$form->fdesde->size = 10;
		$form->fdesde->calendar=false;

		$form->fhasta = new DateonlyField('Hasta', 'fhasta','d/m/Y');
		$form->fhasta->insertValue = date('Y-m-d');
		$form->fhasta->rule = 'required';
		$form->fhasta->style = 'background-color: #fff; color: #333; border: 1px solid #ccc; border-radius: 4px; font-family: Arial, sans-serif; font-size: 14px; padding: 8px;';
		$form->fhasta->size = 10;
		$form->fhasta->calendar=false;


		$form->submit('btnsubmit','Buscar');
		$form->build_form();

		$data['content'] = $form->output.$salida;

		if($form->on_success()){
			$desde     = $form->fdesde->newValue;
			$hasta     = $form->fhasta->newValue;
			$param1 = ['desde'=>$desde, 'hasta'=>$hasta, 'proveed'=>$clipro];
			//$salida = "<tr><td colspan='4'><td align='center'".$this->svggraf->solosvg('VENTAXPROV', $param1)."'</td></tr>";
		
			$salida .= '
			<table width="100%">
			<tr>
				<td align="center">'.$this->svggraf->solosvg('VENTAXPROV2',$param1).'</td>
				<td align="center">'.$this->svggraf->solosvg('VENTAXPROV',$param1).'</td>
			</tr>
			</table>';

			$data=$this->_sincrodata($desde,$hasta,$clipro);

			$grid = new DataGrid2('',$data);
			$grid->totalizar('cana');
			$grid->column('C&oacute;digo'    , '<b><#codigo#></b>');
			$grid->column('Descripcion'     , '<utf8Format><#descrip#></utf8Format>'  ,'align=\'left\'');
//			$grid->column('Nombre'       , '<b style=\'color:#6bc575\'><#nombrezona#></b>','align=\'right\'');
			$grid->column('Cant. Vendida', '<b style=\'color:#9466A3\'><nformat><#cana#></nformat></b>','align=\'right\'');
			$grid->build();

			$data['content'] = $form->output.$salida.$grid->output;
		}

		$script= '
		<script>
		$(function(){
			$("#fdesde").datepicker({dateFormat:"dd/mm/yy"});
			$("#fhasta").datepicker({dateFormat:"dd/mm/yy"});
		});
		</script>';

		$data['head']    = $this->rapyd->get_head();
		$data['title']    = heading('Análisis de ventas de proveedor');
		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= style('rapyd.css');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$data['script']  = $script;
		//$data['head']     = script('jquery.pack.js').script('plugins/jquery.numeric.pack.js').script('plugins/jquery.floatnumber.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//********************************************************************************************************************************************************
	//
	function _sincrodata($desde,$hasta,$clipro){
		$maxval   = 0;

		$mSQL_1="SELECT a.codigo, a.descrip, a.zona, z.nombre nombrezona, a.ciudad, s.prov1,
		q.nombre nomprv,SUM(a.cana) AS cana
		FROM (eventas AS a)
		LEFT JOIN sinv AS s ON a.codigo=s.codigo
		LEFT JOIN sc_pactivo AS p ON s.cpactivo=p.id
		LEFT JOIN sprv AS q ON s.prov1=q.proveed
		LEFT JOIN zona AS z ON a.zona=z.codigo
		WHERE a.fecha >= '${desde}' AND a.fecha <= '${hasta}' AND '${clipro}' IN (s.prov1, s.prov2, s.prov3)
		GROUP BY a.codigo
		ORDER BY tota DESC
		";

		$query_1=$this->db->query($mSQL_1);

		$i_1=0;
		$data=$comodin=array();
		$cant_1=$query_1->num_rows();
		if ($cant_1> 0)  {
			$row_1 = $query_1->first_row('array');
			while($i_1<$cant_1){
					$comodin['codigo']        	= $row_1['codigo'];
					$comodin['descrip']      	= utf8_encode($row_1['descrip']);
					$comodin['zona']   			=$row_1['zona'];
					$comodin['nombrezona']   	=utf8_encode($row_1['nombrezona']);
					$comodin['cana']    		=$row_1['cana'];
					$row_1 = $query_1->next_row('array');
					$i_1++;
				$data[]=$comodin;
				//if(count($data)>=32) break;

			}
		}
		$this->maxval=$maxval;
		return($data);
	}

}
?>
