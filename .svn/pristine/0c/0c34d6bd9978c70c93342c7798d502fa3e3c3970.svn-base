<?php  error_reporting(0);
class Portalcli extends Controller {
	var $cant;
	var $titp    = '';
	var $tits    = '';
	var $url     = 'portalcli/';
	var $clipro  = '';

	function __constuct(){
		parent::__constuct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->rapyd->load('dataform');
		
		$this->datasis->modulo_nombre( 'PORTALCLI', $ventana=0 );
		//$this->escliente();
		$this->cant=10;
		if($this->session->userdata('logged_in')){ 
			$usuario      = $this->session->userdata('usuario');
			$this->clipro = substr($usuario,1);
		} 
	}

	function index(){
		$this->instalar();
		//$this->escliente();
		$this->session->set_userdata('panel', $this->uri->segment(3));
		$data['title']  = 'PORTAL DEL CLIENTE';
		if ($this->datasis->login()) $data['title']  = 'PORTAL DEL CLIENTE';
		if (!empty($_POST)){
			$user = $this->input->post('user');
			$psw  = $this->input->post('pws');
			$_POST['user'] = $user;
			$_POST['psw'] = $psw;
			redirect('bienvenido/autenticli');
		}

		$grid = $this->defgrid();
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();
		$grids            = $param['grids'][0]['gridname'];

		$salida = '';
		$script = '
		<script>
		$( function() {
			$( ".widget input[type=submit], .widget a, .widget button" ).button();
			$( "button, input, a" ).click( function( event ) {
				//event.preventDefault();
				if (this.name == "b1") {
					window.location = "'.site_url('portalcli').'";
				}else if (this.name == "b2") {
					$.post("'.site_url('portalcli/pedido').'",
						function(data){
							$("#contexto").html(data);
					});
				}else if (this.name == "b3"){
					$.post("'.site_url('portalcli/pagos').'",
						function(data){
							$("#contexto").html(data);
					});
				}else if (this.name == "b4"){
					$.post("'.site_url('portalcli/consultas').'",
						function(data){
							$("#contexto").html(data);
					});
				}else if (this.name == "b5"){
					$.post("'.site_url('portalcli/sugiere').'",
						function(data){
							$("#contexto").html(data);
					});
				}else if (this.name == "b6"){
					$.post("'.site_url('portalcli/cuenta').'",
						function(data){
							$("#contexto").html(data);
					});
				}
					else if (this.name == "b7"){
					$.post("'.site_url('portalcli/ayuda').'",
						function(data){
							$("#contexto").html(data);
					});
				}
				else if (this.name == "b9"){
					$.post("'.site_url('bienvenido/cese').'", function(data){
						location.reload(); 
					});
				}
				else if (this.name == "v1"){
					$.post("'.site_url('portalcli/pedidovend').'",
						function(data){
							$("#contexto").html(data);
					});
				}
			});
		});		
		function boton(nro){
			alert("aaa");
		}
		</script>
		';

		if(!$this->session->userdata('logged_in') ){ 
			$data['formlogin']=$this->ingreso();
			
			if($this->session->userdata('validar')=='no') { 
				$data['alert']='<script>swal(\';(\',\'El usuario o clave son incorrectos, por favor verifique nuevamente o comunicarse con soporte!\',\'error\');</script>';
				$this->session->unset_userdata('validar');
			}
			
			$this->load->view('v_login.php',$data);

		} else {
			
			if($this->session->userdata('tipo_u')=='C') {
			
			$anchob       = '130';
			$usuario      = $this->session->userdata('usuario');
			$this->load->model('m_pedido'); $user=substr($usuario,1);
			//$this->m_pedido->enviarfac2($user);
			$this->clipro = substr($usuario,1);  //$this->datasis->dameval('SELECT clipro FROM usuario WHERE us_codigo="'.$usuario.'"');
			$WestPanel    = '
			<head><link rel="stylesheet" href="assets/css/w3.css"><head>
			<div class="w3-hide-small">
			<div class="w3-sidebar w3-bar-block w3-animate-left w3-drogriso" style="display:none;width:150px;" id="leftMenu">
			<div style="width:150px;" class="w3-droazulo"><img src="'.base_url().'images/web/logonew.png" alt="Drocerca" title="Drocerca" style="width:150px;border:0;"></div>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b1"><img src="images/web/homenew.png" width="20">Inicio</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b6"><img src="images/web/perfilnew.png" width="20">Perfil</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b2"><img src="images/web/pedidonew.png" width="20">Pedidos</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b3"><img src="images/web/pagosnew.png" width="20">Pagos</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b4"><img src="images/web/consnew.png" width="20">Consultas</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b5"><img src="images/web/sugenew.png" width="20">Sugerencias</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b7"><img src="images/web/ayudanew.png" width="20">Ayuda</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b9"><img src="images/web/salirsidebar.png" width="20">Salir</a>
			</div>

			<div class="w3-bar w3-droverdec">
			<button class="w3-button w3-xlarge w3-left w3-droverdec w3-text-droverde w3-hover-droazulc" onclick="w3.toggleShow(\'#leftMenu\');$(\'#bars-hamb\').css(\'margin-left\',\'7%\');w3.toggleShow(\'#bars-hamb\');">&#9776;</button>
			<button class="w3-button w3-xlarge w3-left w3-droverdec w3-text-droverde w3-hover-droazulc" id="bars-hamb" style="display:none;" onclick="w3.toggleShow(\'#leftMenu\');w3.toggleShow(\'#bars-hamb\');">&#9776;</button>
			<img src="images/web/nomcli.png" width="40"> <label class="w3-medium w3-text-droblack">'.$this->session->userdata('nombre').'</label>
			<a class="w3-button w3-bar-item w3-right w3-xlarge w3-droverdeo w3-hover-droazulc" name="b9"><img src="images/web/salirnew.png" width="30"><label class="w3-medium">Salir</label></a>
		   </div>
			</div>

			<div class="w3-hide-large w3-hide-medium">
			<div class="w3-sidebar w3-bar-block w3-animate-left w3-drogriso" style="display:none;width:150px;" id="leftMenu2">
			<div style="width:150px;" class="w3-droazulo"><img src="'.base_url().'images/web/logonew.png" alt="Drocerca" title="Drocerca" style="width:150px;border:0;"></div>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b1" onclick="w3.hide(\'#leftMenu2\');w3.hide(\'#bars-hamb2\');"><img src="images/web/homenew.png" width="20">Inicio</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b6" onclick="w3.hide(\'#leftMenu2\');w3.hide(\'#bars-hamb2\');"><img src="images/web/perfilnew.png" width="20">Perfil</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b2" onclick="w3.hide(\'#leftMenu2\');w3.hide(\'#bars-hamb2\');"><img src="images/web/pedidonew.png" width="20">Pedidos</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b3" onclick="w3.hide(\'#leftMenu2\');w3.hide(\'#bars-hamb2\');"><img src="images/web/pagosnew.png" width="20">Pagos</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b4" onclick="w3.hide(\'#leftMenu2\');w3.hide(\'#bars-hamb2\');"><img src="images/web/consnew.png" width="20">Consultas</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b5" onclick="w3.hide(\'#leftMenu2\');w3.hide(\'#bars-hamb2\');"><img src="images/web/sugenew.png" width="20">Sugerencias</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b7" onclick="w3.hide(\'#leftMenu2\');w3.hide(\'#bars-hamb2\');"><img src="images/web/ayudanew.png" width="20">Ayuda</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b9" onclick="w3.hide(\'#leftMenu2\');w3.hide(\'#bars-hamb2\');"><img src="images/web/salirsidebar.png" width="20">Salir</a>
			</div>

			<div class="w3-bar w3-droverdec">
			<button class="w3-button w3-xlarge w3-left w3-droverdec w3-text-droverde w3-hover-droazulc" onclick="w3.toggleShow(\'#leftMenu2\');$(\'#bars-hamb2\').css(\'margin-left\',\'25%\');w3.toggleShow(\'#bars-hamb2\');w3.hide(\'#imgnom\');w3.hide(\'#lbnom\');">&#9776;</button>
			<button class="w3-button w3-xlarge w3-left w3-droverdec w3-text-droverde w3-hover-droazulc" id="bars-hamb2" style="display:none;" onclick="w3.toggleShow(\'#leftMenu2\');w3.toggleShow(\'#bars-hamb2\');">&#9776;</button>
			<img src="images/web/nomcli.png" width="30" id="imgnom"> <label class="w3-tiny w3-text-droblack" id="lbnom">'.$this->session->userdata('nombre').'</label>
			<a class="w3-button w3-bar-item w3-right w3-tiny w3-droverdeo w3-hover-droazulc" name="b9"><img src="images/web/salirnew.png" width="30"><label class="w3-tiny">Salir</label></a>
		   </div>
			</div>
		   

			<script>
			var baseUrl= "'.base_url().'";
            $(document).ready(function(){
				$(\'#imgzonag\').show();
			});
			</script>
			';
			} 
			
			if($this->session->userdata('tipo_u')!='C')  {	

			$anchob       = '130';
			$usuario      = $this->session->userdata('usuario');
			$this->clipro = substr($usuario,1);  //$this->datasis->dameval('SELECT clipro FROM usuario WHERE us_codigo="'.$usuario.'"');
			$WestPanel    = '
			<head><link rel="stylesheet" href="assets/css/w3.css"><head>
		   <div class="w3-sidebar w3-bar-block w3-animate-left w3-drogriso" style="display:none;width:150px;" id="leftMenu">
			<div style="width:150px;" class="w3-droazulo"><img src="'.base_url().'images/web/logonew.png" alt="Drocerca" title="Drocerca" style="width:150px;border:0;"></div>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b1"><img src="images/web/homenew.png" width="20">Inicio</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="v1"><img src="images/web/pedidonew.png" width="20">Pedidos</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b7"><img src="images/web/ayudanew.png" width="20">Ayuda</a>
			<a class="w3-button w3-hover-droazulc w3-bar-item" name="b9"><img src="images/web/salirsidebar.png" width="20">Salir</a>
			</div>

			<div class="w3-bar w3-droverdec">
			<button class="w3-button w3-xlarge w3-left w3-droverdec w3-text-droverde w3-hover-droazulc" onclick="w3.toggleShow(\'#leftMenu\');$(\'#bars-hamb\').css(\'margin-left\',\'7%\');w3.toggleShow(\'#bars-hamb\');">&#9776;</button>
			<button class="w3-button w3-xlarge w3-left w3-droverdec w3-text-droverde w3-hover-droazulc" id="bars-hamb" style="display:none;" onclick="w3.toggleShow(\'#leftMenu\');w3.toggleShow(\'#bars-hamb\');">&#9776;</button>
			<img src="images/web/nomcli.png" width="40"> <label class="w3-medium w3-text-droblack">'.$this->session->userdata('nombre').'</label>
			<a class="w3-button w3-bar-item w3-right w3-xlarge w3-droverdeo w3-hover-droazulc" name="b9"><img src="images/web/salirnew.png" width="30"><label class="w3-medium">Salir</label></a>
		   </div>

			<script>
			var baseUrl= "'.base_url().'";
            $(document).ready(function(){
				$(\'#imgzonag\').show();
			});
			</script>
			';

			}
		}

		$adic = array(
			array('id'=>'ventana',  'title'=>'Agregar/Editar Registro'),
		);

		$SouthPanel = $this->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);
		$nombre = $this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$this->db->escape($this->clipro));

		if($this->session->userdata('logged_in')) {
			$data['centerpanel'] = $this->primera();
		}

		$data['script']      = $script;
		$data['SouthPanel']  = $SouthPanel;
		$data['WestPanel']   = $WestPanel;
		$data['grids']       = $grids;
		$data['encabeza']    = $nombre;
		if($this->session->userdata('logged_in')) $this->load->view('view_portalcli', $data);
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
	
		$cuerpo  = form_open('bienvenido/autenticli',array('name' => 'ingresar_form','id'=>'ingresar_form'));
		$cuerpo .= '
		<label for="username">Usuario</label>
		<input type="text" class="w3-input" id="user" name="user" placeholder="Ingrese usuario" maxlength="50">
		<label for="password">Contraseña</label>
		<input type="password" class="w3-input" id="pws" name="pws" placeholder="Ingrese contraseña">
		<input type="submit" class="w3-btn" id="btn-login" value="Entrar">
		<a class="w3-btn" onclick="w3.show(\'#inforeg\')"><img class="w3-image" src="images/web/unlocklogin.png" style="width:30px;">Solicitar Clave</a><br>
		<!--<a onclick="w3.show(\'#info_reguser\')"> Registrarse </a>-->';
		$cuerpo .= form_close();
		return $cuerpo;
	}

	
	//******************************************************************
	// Funcion es cliente
	function escliente(){
		if($this->session->userdata('logged_in')) {
			$usuario   = $this->session->userdata('usuario');
			$dbusuario = $this->db->escape($usuario);
			$busca = $this->datasis->dameval('SELECT COUNT(*) FROM usuario WHERE us_codigo='.$dbusuario);
			if ($busca > 0 ) $this->cese();
		} 

	}

	function validalogin() {
		if(!$this->session->userdata('logged_in')) {
			redirect('portalcli/');
		} 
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
		return $salida1;
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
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
	}


	//******************************************************************
	// Pedido
	//
	function pedido(){
		$this->validalogin();
		$this->load->model('m_pedido');
		$data['tipmed']     = $this->m_pedido->tip_med();
		$data['labmed']     = $this->m_pedido->lab_med();
		$data['marcmed']    = $this->m_pedido->marc_med();
		$data['pactivo']    = $this->m_pedido->pactivo();
		$data['dtcredito']  = $this->m_pedido->dcredito();
		$data['pedidostemp']= $this->m_pedido->listarpedidos($_POST['idcli']);
		$data['historial']  = $this->m_pedido->historial($_POST['idcli']);
		$usuario = $this->session->userdata('usuario');
		$cliente = substr($usuario,1);
		$data['saldo']      = $this->leemat($cliente);
		$this->load->view('v_pedido', $data); 
	}

	function pedidovend(){
		$this->instalar();
		$this->load->model('m_pedido');
		$data['tipmed']=$this->m_pedido->tip_med();
		$data['labmed']=$this->m_pedido->lab_med();
		$data['marcmed']=$this->m_pedido->marc_med();
		$data['pactivo']=$this->m_pedido->pactivo();
		$data['pedidostemp']=$this->m_pedido->listarpedidos($_POST['idcli']);
		$data['historial']=$this->m_pedido->historial($_POST['idcli']);
		$data['clientes']=$this->m_pedido->clientes();
		$data['dtcredito']=$this->m_pedido->dcredito();
    	$this->load->view('v_pedidovend', $data); 
	}

	function fac_centro(){
		$this->validalogin();
		$this->load->library('rapyd');
		$usuario=$this->session->userdata('usuario');
		$user=substr($usuario,1);
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM centro.scli WHERE cliente='.$this->db->escape($user));
		$saldoe = 0;
		$salida = ""; 
		
		$scli = $this->datasis->damerow("SELECT * FROM centro.scli WHERE cliente='$cod_cli'");
		

		$td1 = "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;' border='0'>\n";

		$mSQL = "
		SELECT a.cod_cli, a.tipo_doc, a.fecha, a.transac, a.monto, a.impuesto, a.numero, a.vence, 
			   a.abonos, b.cliente, b.nombre, DATEDIFF(CURDATE(),a.vence) AS dv, b.rifci, a.id,
			   (monto)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS monto2, (a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldo, (a.montod-a.abonosd)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldod,
			   (a.vence < curdate())*(a.tipo_doc IN ('FC','ND')) vencida, DATEDIFF( curdate(),a.vence) dias, a.transac, c.entregado
		FROM      centro.smov  a 
		JOIN      centro.scli  b ON a.cod_cli=b.cliente 
		LEFT JOIN centro.sfac  c ON a.transac = c.transac AND a.numero = c.numero
		WHERE a.abonos<>a.monto AND a.tipo_doc IN ('AN','FC','ND','GI','NC') AND b.cliente='$cod_cli'
		ORDER BY b.nombre, a.cod_cli, a.fecha, a.transac";

		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= '<caption style="background-color:#21538B;color:#FFFFFF;font-size:12pt;font-weight:bold">EFECTOS POR PAGAR</caption>';
			$salida .= "
			<tr bgcolor='#E7E3E7'>
				<td align='center'>N&uacute;mero</td>
				<td align='center'>Vence</td>
				<td align='center'>Dias</td>
				<td align='center'>Monto</td>
				<td align='center'>Iva</td>
				<td align='center'>Aplicado</td>
				<td align='center'>Saldo</td>
				<td align='center'>Actualizado</td>
				<td align='center'>Saldo $</td>
			</tr>";

			$saldot  = 0;  // Saldo Total
			$saldotd  = 0;  // Saldo Total en Dolares
			$saldoi  = 0;  // Saldo Impuesto
			$saldos  = 0;  // Saldo sub total
			$saldoa  = 0;  // Saldo abonado
			$saldoad  = 0;  // Saldo abonado Dolar
			$saldov  = 0;  // Saldo Vencido
			$saldovd = 0;  // Saldo Vencido en $
			$facvea  = 0;  // Saldo de anticipos o NC por aplicar
			$sactua  = 0;  // Saldo Actualizado al cambio
			$vencida = 0;

			$cout=0;
			foreach ($query->result_array() as $row){
				$titu   = 'Factura no Vencida ';
				$color  = "#FFFFFF";
				$color1 = "#FFFFFF";
				$actual = $this->datasis->saldocli($row['id']);
				$emidolar = $this->datasis->tasafecha($row['fecha']);
				$cout++;
				$tipo_doc='tipo_doc'.$cout.'';
				$numero='numero'.$cout.'';
				$monto='monto'.$cout.'';
				$dolar='dolar'.$cout.'';

				if($row['tipo_doc'] <> 'FC' ){  //Verde
					$color   = "#04F1C3";
					$color1  = "#10C29F";
					$saldoe += $row['saldo'];
					$titu    = 'Otros movimientos ';
				}

				$salida .= '<tr style="background-color:'.$color.'" title="'.$titu.'">'."\n";

				$sfacid = $this->datasis->dameval('SELECT id FROM sfac WHERE transac="'.$row['transac'].'"');
				$salida.='<input type="hidden" value="'.$row['tipo_doc'].'" name="tipo_doc" id="'.$tipo_doc.'">';
				$salida.='<input type="hidden" value="'.$row['numero'].'" name="numero" id="'.$numero.'">';
				$salida.='<input type="hidden" value="'.ROUND($row['saldo'],2).'" name="monto" id="'.$monto.'">';
				$salida.='<input type="hidden" value="'.number_format(($row['saldo']/$emidolar),'2','.','').'" name="dolar" id="'.$dolar.'">';
				$salida .= '<td>'.$row['tipo_doc'].$row['numero'].' <input type="checkbox" onclick="aggfac();" name="check" id="check"> </td>'."\n";
				$salida .= '<td align="center">'.dbdate_to_human($row['vence']).'</td>'."\n";
				$salida .= '<td align="center">'.$row['dias'].'</td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['monto']).'</b></td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['impuesto']).'</b></td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['abonos']).'</b></td>'."\n";
				if ( $row['dias'] >= 0 ){
					$salida .= '<td align=\'right\' style="background-color:#FF0000;color:#FFFFFF;"><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";
				} else {
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";


				}


				$salida .= '</tr>'."\n";
				$saldot  += $row['saldo'];
				$saldotd  += $row['saldo']/$emidolar;
				$saldoi  += $row['impuesto'];
				$sactua  += $actual;
				
				$vencida += $row['vencida'];
				if ( $row['vencida'] == 1) {
					$saldov += $row['saldo']; 
					$saldovd += $row['saldo']/$emidolar;
				}
				if ($row['tipo_doc']=='AN' || $row['tipo_doc'] == 'NC') {
					$saldoa += $row['saldo']; 
					$saldoad += $row['saldo']/$emidolar;
				}
				
			}
			if ( $saldot > 0 ){
				if( $scli['tiva'] == 'E' ){
					$salida .= '<tr style="background-color:#8F8F8F;">'."\n";
					$salida .= '
					<td  colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:center;font-weight:bold;">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Disponible: '.nformat($scli['limite']-$saldot).'</td>
					<td colspan="3"  style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td              style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right;font-weight:bold;"><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right;font-weight:bold;"><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				} else {
					$salida .= '<tr style="background-color:#21538B;font-size:12px;">'."\n";
					$salida .= '
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:center;font-weight:bold;">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Cred. Disponible: <b>'.nformat($scli['limite']-$saldot).'</b></td>
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td             style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				}
			}
			$salida .= '</table>'."\n";

			$salida .= "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;'><tr><td width='70%'>\n";
			$salida .= '<table style="border-collapse:collapse;padding:0px;">'."\n";
			$salida .= '<tr><td>Direccion:</td><td style="font-size:10px;">'.$this->datasis->us_ascii2html($scli['dire11'].' '.$scli['dire12']).'</td>'."\n</tr>\n";

			if($this->datasis->puede_proteo('sclilimite','SCLIOTR')){
				$salida .= '
				<tr>
					<td>Email:</td>
					<td>
						'.$scli['email'].' 
						<button onclick="limitecli('.$scli['id'].')">Cambiar Limite</button>
					</td>
				</tr>'."\n";
			}else{
				$salida .= '<tr><td>Email:</td><td>'.$scli['email'].' </td></tr>'."\n";
			}

			$salida .= '<tr><td>Contribuyente:</td><td>'."\n";
			$salida .= ($scli['tiva']=='E') ? '<b style="color:red;">&nbsp;**ESPECIAL**&nbsp;</b>':'ORDINARIO';
			$salida .= '</td>'."\n</tr>\n";

			$salida .= '<tr><td>Vencidas:</td><td> '.$vencida.' Facturas por un  Monto de Bs. '.nformat($saldov).' / $. '.nformat($saldovd).'</td>'."\n</tr>\n";

			$salida .= "</table>\n</td><td>\n";


			$td1 = "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;'>\n";
			$salida .= $td1;

			$salida .= "<tr style='background-color:#EAEAEA;'>\n";
			$salida .= '<td><b>Sub Total: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoi).'</b></td>'."\n";
			$salida .= '</tr>'."\n";

			$salida .= '<tr>'."\n";
			$salida .= '<td><b>I.V.A.: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldoi).'</b></td>'."\n";
			$salida .= '</tr>';

			$salida .= "<tr style='background-color:#EAEAEA;'>\n";
			$salida .= '<td><b>Saldo Total: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoa).'</b></td>'."\n";
			$salida .= '</tr>'."\n";

			if ( $scli['tiva'] == 'E'){
				$salida .= '<tr>'."\n";
				$salida .= '<td><b>Retenciones: </b></td>'."\n";
				$salida .= '<td style="text-align:right;"><b>'.nformat($saldoi*0.75).'</b></td>'."\n";
				$salida .= '</tr>'."\n";
				$salida .= "<tr style='background-color:#EAEAEA;'>\n";
				$salida .= '<td><b>Monto Neto: </b></td>'."\n";
				$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoi*0.75).'</b></td>'."\n";
				$salida .= '</tr>'."\n";
			}
			$salida .= '</table></td></tr>'."\n";

			if ( $vencida > 0 ) {
				$salida .= "<tr><td colspan='2'>\n";
				$salida .= "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;'>\n";
				$salida .= '
				<tr>
					<td style="background-color:#F60505;color:#FFFFFF;font-size:16pt;font-weight:bold;text-align:center;">';
				$salida .= 'Tiene '.$vencida.' efectos vencidos por un <br> Monto de Bs. '.nformat($saldov).' (Act. '.nformat($sactua).') / $'.nformat($saldovd)."\n";
				$salida .= "</table>\n";
			}
			$salida .= "\n</table>\n";
			$salida .= '<div id="feditcr" title="Cambia Limite de Credito"></div>';
		} else {
			$salida .= '<h1>No hay efectos que mostrar</h1>';
		}
		$salida .= "\n";
		return $salida;
	}

	function fac_oriente(){
		$this->validalogin();
		$this->load->library('rapyd');
		$usuario=$this->session->userdata('usuario');
		$user=substr($usuario,1);
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM oriente.scli WHERE cliente='.$this->db->escape($user));
		$saldoe = 0;
		$salida = ""; 
		
		$scli = $this->datasis->damerow("SELECT * FROM oriente.scli WHERE cliente='$cod_cli'");
		

		$td1 = "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;' border='0'>\n";

		$mSQL = "
		SELECT a.cod_cli, a.tipo_doc, a.fecha, a.transac, a.monto, a.impuesto, a.numero, a.vence, 
			   a.abonos, b.cliente, b.nombre, DATEDIFF(CURDATE(),a.vence) AS dv, b.rifci, a.id,
			   (monto)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS monto2, (a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldo, (a.montod-a.abonosd)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldod,
			   (a.vence < curdate())*(a.tipo_doc IN ('FC','ND')) vencida, DATEDIFF( curdate(),a.vence) dias, a.transac, c.entregado
		FROM      oriente.smov  a 
		JOIN      oriente.scli  b ON a.cod_cli=b.cliente 
		LEFT JOIN oriente.sfac  c ON a.transac = c.transac AND a.numero = c.numero
		WHERE a.abonos<>a.monto AND a.tipo_doc IN ('AN','FC','ND','GI','NC') AND b.cliente='$cod_cli'
		ORDER BY b.nombre, a.cod_cli, a.fecha, a.transac";

		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= '<caption style="background-color:#21538B;color:#FFFFFF;font-size:12pt;font-weight:bold">EFECTOS POR PAGAR</caption>';
			$salida .= "
			<tr bgcolor='#E7E3E7'>
				<td align='center'>N&uacute;mero</td>
				<td align='center'>Vence</td>
				<td align='center'>Dias</td>
				<td align='center'>Monto</td>
				<td align='center'>Iva</td>
				<td align='center'>Aplicado</td>
				<td align='center'>Saldo</td>
				<td align='center'>Actualizado</td>
				<td align='center'>Saldo $</td>
			</tr>";

			$saldot  = 0;  // Saldo Total
			$saldotd  = 0;  // Saldo Total en Dolares
			$saldoi  = 0;  // Saldo Impuesto
			$saldos  = 0;  // Saldo sub total
			$saldoa  = 0;  // Saldo abonado
			$saldoad  = 0;  // Saldo abonado Dolar
			$saldov  = 0;  // Saldo Vencido
			$saldovd = 0;  // Saldo Vencido en $
			$facvea  = 0;  // Saldo de anticipos o NC por aplicar
			$sactua  = 0;  // Saldo Actualizado al cambio
			$vencida = 0;

			$cout=0;
			foreach ($query->result_array() as $row){
				$titu   = 'Factura no Vencida ';
				$color  = "#FFFFFF";
				$color1 = "#FFFFFF";
				$actual = $this->datasis->saldocli($row['id']);
				$emidolar = $this->datasis->tasafecha($row['fecha']);
				$cout++;
				$tipo_doc='tipo_doc'.$cout.'';
				$numero='numero'.$cout.'';
				$monto='monto'.$cout.'';
				$dolar='dolar'.$cout.'';

				if($row['tipo_doc'] <> 'FC' ){  //Verde
					$color   = "#04F1C3";
					$color1  = "#10C29F";
					$saldoe += $row['saldo'];
					$titu    = 'Otros movimientos ';
				}

				$salida .= '<tr style="background-color:'.$color.'" title="'.$titu.'">'."\n";

				$sfacid = $this->datasis->dameval('SELECT id FROM sfac WHERE transac="'.$row['transac'].'"');
				$salida.='<input type="hidden" value="'.$row['tipo_doc'].'" name="tipo_doc" id="'.$tipo_doc.'">';
				$salida.='<input type="hidden" value="'.$row['numero'].'" name="numero" id="'.$numero.'">';
				$salida.='<input type="hidden" value="'.ROUND($row['saldo'],2).'" name="monto" id="'.$monto.'">';
				$salida.='<input type="hidden" value="'.number_format(($row['saldo']/$emidolar),'2','.','').'" name="dolar" id="'.$dolar.'">';
				$salida .= '<td>'.$row['tipo_doc'].$row['numero'].' <input type="checkbox" onclick="aggfac();" name="check" id="check"></td>'."\n";
				$salida .= '<td align="center">'.dbdate_to_human($row['vence']).'</td>'."\n";
				$salida .= '<td align="center">'.$row['dias'].'</td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['monto']).'</b></td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['impuesto']).'</b></td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['abonos']).'</b></td>'."\n";
				if ( $row['dias'] >= 0 ){
					$salida .= '<td align=\'right\' style="background-color:#FF0000;color:#FFFFFF;"><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";
				} else {
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";


				}


				$salida .= '</tr>'."\n";
				$saldot  += $row['saldo'];
				$saldotd  += $row['saldo']/$emidolar;
				$saldoi  += $row['impuesto'];
				$sactua  += $actual;
				
				$vencida += $row['vencida'];
				if ( $row['vencida'] == 1) {
					$saldov += $row['saldo']; 
					$saldovd += $row['saldo']/$emidolar;
				}
				if ($row['tipo_doc']=='AN' || $row['tipo_doc'] == 'NC') {
					$saldoa += $row['saldo']; 
					$saldoad += $row['saldo']/$emidolar;
				}
				
			}
			if ( $saldot > 0 ){
				if( $scli['tiva'] == 'E' ){
					$salida .= '<tr style="background-color:#8F8F8F;">'."\n";
					$salida .= '
					<td  colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:center;font-weight:bold;">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Disponible: '.nformat($scli['limite']-$saldot).'</td>
					<td colspan="3"  style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td              style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right;font-weight:bold;"><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right;font-weight:bold;"><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				} else {
					$salida .= '<tr style="background-color:#21538B;font-size:12px;">'."\n";
					$salida .= '
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:center;font-weight:bold;">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Cred. Disponible: <b>'.nformat($scli['limite']-$saldot).'</b></td>
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td             style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				}
			}
			$salida .= '</table>'."\n";

			$salida .= "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;'><tr><td width='70%'>\n";
			$salida .= '<table style="border-collapse:collapse;padding:0px;">'."\n";
			$salida .= '<tr><td>Direccion:</td><td style="font-size:10px;">'.$this->datasis->us_ascii2html($scli['dire11'].' '.$scli['dire12']).'</td>'."\n</tr>\n";

			if($this->datasis->puede_proteo('sclilimite','SCLIOTR')){
				$salida .= '
				<tr>
					<td>Email:</td>
					<td>
						'.$scli['email'].' 
						<button onclick="limitecli('.$scli['id'].')">Cambiar Limite</button>
					</td>
				</tr>'."\n";
			}else{
				$salida .= '<tr><td>Email:</td><td>'.$scli['email'].' </td></tr>'."\n";
			}

			$salida .= '<tr><td>Contribuyente:</td><td>'."\n";
			$salida .= ($scli['tiva']=='E') ? '<b style="color:red;">&nbsp;**ESPECIAL**&nbsp;</b>':'ORDINARIO';
			$salida .= '</td>'."\n</tr>\n";

			$salida .= '<tr><td>Vencidas:</td><td> '.$vencida.' Facturas por un  Monto de Bs. '.nformat($saldov).' / $. '.nformat($saldovd).'</td>'."\n</tr>\n";

			$salida .= "</table>\n</td><td>\n";


			$td1 = "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;'>\n";
			$salida .= $td1;

			$salida .= "<tr style='background-color:#EAEAEA;'>\n";
			$salida .= '<td><b>Sub Total: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoi).'</b></td>'."\n";
			$salida .= '</tr>'."\n";

			$salida .= '<tr>'."\n";
			$salida .= '<td><b>I.V.A.: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldoi).'</b></td>'."\n";
			$salida .= '</tr>';

			$salida .= "<tr style='background-color:#EAEAEA;'>\n";
			$salida .= '<td><b>Saldo Total: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoa).'</b></td>'."\n";
			$salida .= '</tr>'."\n";

			if ( $scli['tiva'] == 'E'){
				$salida .= '<tr>'."\n";
				$salida .= '<td><b>Retenciones: </b></td>'."\n";
				$salida .= '<td style="text-align:right;"><b>'.nformat($saldoi*0.75).'</b></td>'."\n";
				$salida .= '</tr>'."\n";
				$salida .= "<tr style='background-color:#EAEAEA;'>\n";
				$salida .= '<td><b>Monto Neto: </b></td>'."\n";
				$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoi*0.75).'</b></td>'."\n";
				$salida .= '</tr>'."\n";
			}
			$salida .= '</table></td></tr>'."\n";

			if ( $vencida > 0 ) {
				$salida .= "<tr><td colspan='2'>\n";
				$salida .= "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;'>\n";
				$salida .= '
				<tr>
					<td style="background-color:#F60505;color:#FFFFFF;font-size:16pt;font-weight:bold;text-align:center;">';
				$salida .= 'Tiene '.$vencida.' efectos vencidos por un <br> Monto de Bs. '.nformat($saldov).' (Act. '.nformat($sactua).') / $'.nformat($saldovd)."\n";
				$salida .= "</table>\n";
			}
			$salida .= "\n</table>\n";
			$salida .= '<div id="feditcr" title="Cambia Limite de Credito"></div>';
		} else {
			$salida .= '<h1>No hay efectos que mostrar</h1>';
		}
		$salida .= "\n";
		return $salida;
	}

	function pagos(){
		$this->validalogin();
		$this->load->library('rapyd');
		$usuario=$this->session->userdata('usuario');
		$user=substr($usuario,1);
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));
		$saldoe = 0;
		$salida = "<h3 class=\"w3-center\">Merida</h3>"; 
		
		$scli = $this->datasis->damerow("SELECT * FROM scli WHERE cliente='$cod_cli'");
		

		$td1 = "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;' border='0'>\n";

		$mSQL = "
		SELECT a.cod_cli, a.tipo_doc, a.fecha, a.transac, a.monto, a.impuesto, a.numero, a.vence, 
			   a.abonos, b.cliente, b.nombre, DATEDIFF(CURDATE(),a.vence) AS dv, b.rifci, a.id,
			   (monto)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS monto2, (a.monto-a.abonos)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldo, (a.montod-a.abonosd)*IF(a.tipo_doc IN ('AN','NC'),-1,1) AS saldod,
			   (a.vence < curdate())*(a.tipo_doc IN ('FC','ND')) vencida, DATEDIFF( curdate(),a.vence) dias, a.transac, c.entregado
		FROM      smov  a 
		JOIN      scli  b ON a.cod_cli=b.cliente 
		LEFT JOIN sfac  c ON a.transac = c.transac AND a.numero = c.numero
		WHERE a.abonos<>a.monto AND a.tipo_doc IN ('AN','FC','ND','GI','NC') AND b.cliente='$cod_cli'
		ORDER BY b.nombre, a.cod_cli, a.fecha, a.transac";

		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= '<caption style="background-color:#21538B;color:#FFFFFF;font-size:12pt;font-weight:bold">EFECTOS POR PAGAR</caption>';
			$salida .= "
			<tr bgcolor='#E7E3E7'>
				<td align='center'>N&uacute;mero</td>
				<td align='center'>Vence</td>
				<td align='center'>Dias</td>
				<td align='center'>Monto</td>
				<td align='center'>Iva</td>
				<td align='center'>Aplicado</td>
				<td align='center'>Saldo</td>
				<td align='center'>Actualizado</td>
				<td align='center'>Saldo $</td>
			</tr>";

			$saldot  = 0;  // Saldo Total
			$saldotd  = 0;  // Saldo Total en Dolares
			$saldoi  = 0;  // Saldo Impuesto
			$saldos  = 0;  // Saldo sub total
			$saldoa  = 0;  // Saldo abonado
			$saldoad  = 0;  // Saldo abonado Dolar
			$saldov  = 0;  // Saldo Vencido
			$saldovd = 0;  // Saldo Vencido en $
			$facvea  = 0;  // Saldo de anticipos o NC por aplicar
			$sactua  = 0;  // Saldo Actualizado al cambio
			$vencida = 0;

			$cout=0;
			foreach ($query->result_array() as $row){
				$titu   = 'Factura no Vencida ';
				$color  = "#FFFFFF";
				$color1 = "#FFFFFF";
				$actual = $this->datasis->saldocli($row['id']);
				$emidolar = $this->datasis->tasafecha($row['fecha']);
				$cout++;
				$tipo_doc='tipo_doc'.$cout.'';
				$numero='numero'.$cout.'';
				$monto='monto'.$cout.'';
				$dolar='dolar'.$cout.'';

				if($row['tipo_doc'] <> 'FC' ){  //Verde
					$color   = "#04F1C3";
					$color1  = "#10C29F";
					$saldoe += $row['saldo'];
					$titu    = 'Otros movimientos ';
				}

				$salida .= '<tr style="background-color:'.$color.'" title="'.$titu.'">'."\n";

				$sfacid = $this->datasis->dameval('SELECT id FROM sfac WHERE transac="'.$row['transac'].'"');
				$salida.='<input type="hidden" value="'.$row['tipo_doc'].'" name="tipo_doc" id="'.$tipo_doc.'">';
				$salida.='<input type="hidden" value="'.$row['numero'].'" name="numero" id="'.$numero.'">';
				$salida.='<input type="hidden" value="'.ROUND($row['saldo'],2).'" name="monto" id="'.$monto.'">';
				$salida.='<input type="hidden" value="'.number_format(($row['saldo']/$emidolar),'2','.','').'" name="dolar" id="'.$dolar.'">';
				$salida .= '<td>'.$row['tipo_doc'].$row['numero'].' <input type="checkbox" onclick="aggfac();" name="check" id="check"></td>'."\n";
				$salida .= '<td align="center">'.dbdate_to_human($row['vence']).'</td>'."\n";
				$salida .= '<td align="center">'.$row['dias'].'</td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['monto']).'</b></td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['impuesto']).'</b></td>'."\n";
				$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['abonos']).'</b></td>'."\n";
				if ( $row['dias'] >= 0 ){
					$salida .= '<td align=\'right\' style="background-color:#FF0000;color:#FFFFFF;"><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:#F8E0E0;color:#000000;"><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";
				} else {
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['saldo']).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($actual).'</b></td>'."\n";
					$salida .= '<td align=\'right\' style="background-color:'.$color1.'"><b>'.nformat($row['saldo']/$emidolar).'</b></td>'."\n";


				}


				$salida .= '</tr>'."\n";
				$saldot  += $row['saldo'];
				$saldotd  += $row['saldo']/$emidolar;
				$saldoi  += $row['impuesto'];
				$sactua  += $actual;
				
				$vencida += $row['vencida'];
				if ( $row['vencida'] == 1) {
					$saldov += $row['saldo']; 
					$saldovd += $row['saldo']/$emidolar;
				}
				if ($row['tipo_doc']=='AN' || $row['tipo_doc'] == 'NC') {
					$saldoa += $row['saldo']; 
					$saldoad += $row['saldo']/$emidolar;
				}
				
			}
			if ( $saldot > 0 ){
				if( $scli['tiva'] == 'E' ){
					$salida .= '<tr style="background-color:#8F8F8F;">'."\n";
					$salida .= '
					<td  colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:center;font-weight:bold;">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Disponible: '.nformat($scli['limite']-$saldot).'</td>
					<td colspan="3"  style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td              style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right;font-weight:bold;"><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right;font-weight:bold;"><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				} else {
					$salida .= '<tr style="background-color:#21538B;font-size:12px;">'."\n";
					$salida .= '
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:center;font-weight:bold;">Dias de Credito: '.$scli['formap'].' Limite: '.nformat($scli['limite']).' Cred. Disponible: <b>'.nformat($scli['limite']-$saldot).'</b></td>
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>Saldo Total: '.nformat($saldot).'</b></td>'."\n".'
					<td             style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>'.nformat($sactua).'</b></td>'."\n".'
					<td colspan="3" style="background-color:#21538B;color:#FFFFFF;font-size:9pt;text-align:right; font-weight:bold;"><b>Total $: '.nformat($saldotd).'</b></td>'."\n";
					$salida .= '</tr>'."\n";
				}
			}
			$salida .= '</table>'."\n";

			$salida .= "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;'><tr><td width='70%'>\n";
			$salida .= '<table style="border-collapse:collapse;padding:0px;">'."\n";
			$salida .= '<tr><td>Direccion:</td><td style="font-size:10px;">'.$this->datasis->us_ascii2html($scli['dire11'].' '.$scli['dire12']).'</td>'."\n</tr>\n";

			if($this->datasis->puede_proteo('sclilimite','SCLIOTR')){
				$salida .= '
				<tr>
					<td>Email:</td>
					<td>
						'.$scli['email'].' 
						<button onclick="limitecli('.$scli['id'].')">Cambiar Limite</a>
					</td>
				</tr>'."\n";
			}else{
				$salida .= '<tr><td>Email:</td><td>'.$scli['email'].' </td></tr>'."\n";
			}

			$salida .= '<tr><td>Contribuyente:</td><td>'."\n";
			$salida .= ($scli['tiva']=='E') ? '<b style="color:red;">&nbsp;**ESPECIAL**&nbsp;</b>':'ORDINARIO';
			$salida .= '</td>'."\n</tr>\n";

			$salida .= '<tr><td>Vencidas:</td><td> '.$vencida.' Facturas por un  Monto de Bs. '.nformat($saldov).' / $. '.nformat($saldovd).'</td>'."\n</tr>\n";

			$salida .= "</table>\n</td><td>\n";


			$td1 = "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;'>\n";
			$salida .= $td1;

			$salida .= "<tr style='background-color:#EAEAEA;'>\n";
			$salida .= '<td><b>Sub Total: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoi).'</b></td>'."\n";
			$salida .= '</tr>'."\n";

			$salida .= '<tr>'."\n";
			$salida .= '<td><b>I.V.A.: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldoi).'</b></td>'."\n";
			$salida .= '</tr>';

			$salida .= "<tr style='background-color:#EAEAEA;'>\n";
			$salida .= '<td><b>Saldo Total: </b></td>'."\n";
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoa).'</b></td>'."\n";
			$salida .= '</tr>'."\n";

			if ( $scli['tiva'] == 'E'){
				$salida .= '<tr>'."\n";
				$salida .= '<td><b>Retenciones: </b></td>'."\n";
				$salida .= '<td style="text-align:right;"><b>'.nformat($saldoi*0.75).'</b></td>'."\n";
				$salida .= '</tr>'."\n";
				$salida .= "<tr style='background-color:#EAEAEA;'>\n";
				$salida .= '<td><b>Monto Neto: </b></td>'."\n";
				$salida .= '<td style="text-align:right;"><b>'.nformat($saldot-$saldoi*0.75).'</b></td>'."\n";
				$salida .= '</tr>'."\n";
			}
			$salida .= '</table></td></tr>'."\n";

			if ( $vencida > 0 ) {
				$salida .= "<tr><td colspan='2'>\n";
				$salida .= "<table align='center' style='font-size:10px;width:95%;border-collapse:collapse;padding:0px;'>\n";
				$salida .= '
				<tr>
					<td style="background-color:#F60505;color:#FFFFFF;font-size:16pt;font-weight:bold;text-align:center;">';
				$salida .= 'Tiene '.$vencida.' efectos vencidos por un <br> Monto de Bs. '.nformat($saldov).' (Act. '.nformat($sactua).') / $'.nformat($saldovd)."\n";
				$salida .= "</table>\n";
			}
			$salida .= "\n</table>\n";
			$salida .= '<div id="feditcr" title="Cambia Limite de Credito"></div>';
		} else {
			$salida .= '<h1>No hay efectos que mostrar</h1>';
		}
		$salida .= "\n
		<h3 class=\"w3-center\">Centro</h3>";
		$salida.=$this->fac_centro();
		$salida .= "\n
		<h3 class=\"w3-center\">Oriente</h3>";
		$salida.=$this->fac_oriente();
		$data['content'] = $salida;
		$this->load->model('m_pedido');
		$user=substr($usuario,1);
		$bduser['user']=$user;
		$data['bancos']=$this->m_pedido->listarbancoscli($bduser);
		$data['bancosd']=$this->m_pedido->bancos();
		$usuario=$this->session->userdata('usuario');
		$data['historialpagos']=$this->m_pedido->historial_pagos($bduser);
		$data['valnoenvia']=$this->m_pedido->valnoenvia2($bduser);
    	$this->load->view('v_pagado',$data); 
	}

	function cuenta(){
		$this->validalogin();
		$this->load->model('m_pedido');
		$usuario=$this->session->userdata('usuario');
		$user=substr($usuario,1);
		$bduser['user']=$user;
		$data['mcliente']=$this->m_pedido->mcliente($bduser);
		$data['mcuenta']=$this->m_pedido->mcuenta($bduser);
		$data['banco']=$this->m_pedido->bancoscli();
		$this->load->view('v_cuenta',$data);
	}

	function consultas(){
			$this->validalogin();
			$this->load->model('m_pedido');
			$usuario=$this->session->userdata('usuario');
			$user=substr($usuario,1);
			$data['user']=$user;
			$data['compras']=$this->m_pedido->datosgrafica($data);
			$this->load->view('v_consultas', $data);
	}
	
	//****************************************
	// SUGERENCIAS
	//
	function sugiere(){
		$this->validalogin();
		/*$this->load->library('rapyd');
		$this->rapyd->load("dataedit");  
		$usuario=$this->session->userdata('usuario');
		$user=substr($usuario,1);
		$cod_cli = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$this->db->escape($user));

		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});

	';

		$edit = new DataEdit('Sugerencias', 'sugiere');
    
		//$edit->back_url = site_url($this->url.'filteredgrid');

    
		$edit->on_save_redirect=false;

		$edit->sugiere = new textareaField('Sugerencia', 'sugerencia');
		$edit->sugiere->rule = 'required';
		$edit->sugiere->cols =122;
		$edit->sugiere->rows =20;

		$edit->codcli = new inputField('Cliente', 'cod_cli');
		$edit->codcli->rule = 'required';
		$edit->codcli->insertValue =$cod_cli;

		$edit->button('guarda', 'Guardar', 'save', 'TL');  
		//$edit->buttons('save');  
	
		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado'
				//'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			//echo $edit->output;
			$conten['form']  =&  $edit;
			$data['script']  = $script;
			$data['content'] =  $this->load->view('view_sugiere', $conten, false);
		}*/

		$this->load->view('v_suger');

	}

	function ayuda(){
		$this->validalogin();
		$this->load->view('v_ayuda');
	}

	function llena(){
		// DB table to use
		$table = 'datatables_demo';
		
		// Table's primary key
		$primaryKey = 'id';
		
		// Array of database columns which should be read and sent back to DataTables.
		// The `db` parameter represents the column name in the database, while the `dt`
		// parameter represents the DataTables column identifier. In this case simple
		// indexes
		$columns = array(
			array( 'db' => 'first_name', 'dt' => 0 ),
			array( 'db' => 'last_name',  'dt' => 1 ),
			array( 'db' => 'position',   'dt' => 2 ),
			array( 'db' => 'office',     'dt' => 3 ),
			array(
				'db'        => 'start_date',
				'dt'        => 4,
				'formatter' => function( $d, $row ) {
					return date( 'jS M y', strtotime($d));
				}
			),
			array(
				'db'        => 'salary',
				'dt'        => 5,
				'formatter' => function( $d, $row ) {
					return '$'.number_format($d);
				}
			)
		);
		
		// SQL server connection information
		$sql_details = array(
			'user' => '',
			'pass' => '',
			'db'   => '',
			'host' => ''
		);

		/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
		* If you just want to use the basic configuration for DataTables with PHP
		* server-side, there is no need to edit below this line.
		*/
		
		require( 'ssp.class.php' );
		
		echo json_encode(
			SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns )
		);		
		

	}

	function cese(){
		$this->session->sess_destroy();
		redirect('portalcli');
	}

	//******************************************************************
	// Instalar
	function instalar(){
		if (!$this->db->table_exists('sugiere')) {
			$mSQL="CREATE TABLE `sugiere` (
			`id` INT(11) NOT NULL AUTO_INCREMENT,
			`sugerencia` TEXT NOT NULL COLLATE 'utf8mb4_general_ci',
			`cod_cli` VARCHAR(50) NOT NULL COLLATE 'utf8mb4_general_ci',
			PRIMARY KEY (`id`) 
			)
			COLLATE='utf8mb4_general_ci' ENGINE=MyISAM AUTO_INCREMENT=1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('victima');
		//if(!in_array('<#campo#>',$campos)){ }
	
	
		if (!$this->db->table_exists('tem_pedido')) {
			$mSQL="		
			CREATE TABLE tem_pedido (
			id_pedido INT(11)     NOT NULL AUTO_INCREMENT,
			id_med    VARCHAR(15) NOT NULL DEFAULT '',
			cod_cli   VARCHAR(5)  NOT NULL DEFAULT '',
			cant      INT(11)     NOT NULL,
			PRIMARY KEY (id_pedido),
			INDEX FK_tem_pedido_scli (cod_cli),
			INDEX FK_tem_pedido_sinv (id_med)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('wecli')) {
			$mSQL="		
			CREATE TABLE wecli (
			cliente 	VARCHAR(5) NOT NULL COMMENT 'Id Origen',
			tabla   	VARCHAR(15) NULL DEFAULT '',
			descrip 	VARCHAR(255) NOT NULL,
			codbanc 	CHAR(3) NOT NULL,
			tipo_op 	CHAR(2) NOT NULL,
			monto   	DECIMAL(19,2) NOT NULL,
			numero  	VARCHAR(30) NOT NULL,
			fbanco  	DATE NOT NULL,
			status  	CHAR(1) NULL DEFAULT 'A' COMMENT 'Abierto,  Cerrado, Nulo',
			usuario 	VARCHAR(20) NOT NULL,
			sigue   	DATE NOT NULL,
			fecha   	TIMESTAMP NOT NULL DEFAULT current_timestamp(),
			bancocli    VARCHAR(30) NOT NULL,
			respuesta   MEDIUMTEXT NOT NULL,
			frespuesta  DATETIME NOT NULL,
			mdolar      DECIMAL(10,2) NULL DEFAULT '0.00',
			id      	INT(11) NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			INDEX   FK_wecli_scli (cliente) 
			)
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('wfac')) {
			$mSQL="		
			CREATE TABLE `wfac` (
				`numero` CHAR(8) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
				`fecha` DATE NULL DEFAULT '0000-00-00',
				`vence` DATE NULL DEFAULT NULL,
				`vd` CHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`cod_cli` CHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`rifci` CHAR(13) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`nombre` CHAR(40) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`direc` CHAR(40) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`dire1` CHAR(40) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`referen` CHAR(12) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`totals` DECIMAL(18,2) NULL DEFAULT NULL,
				`iva` DECIMAL(18,2) NULL DEFAULT NULL,
				`totalg` DECIMAL(18,2) NULL DEFAULT NULL,
				`status` CHAR(1) NOT NULL DEFAULT 'T' COLLATE 'utf8_general_ci',
				`observa` CHAR(50) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`observ1` CHAR(50) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`cajero` CHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`peso` DECIMAL(17,2) NULL DEFAULT NULL,
				`factura` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`snte` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`usuario` CHAR(12) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`estampa` DATE NULL DEFAULT NULL,
				`hora` CHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`transac` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`zona` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`ciudad` CHAR(40) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`presup` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`anticipo` DOUBLE(17,2) NULL DEFAULT '0.00',
				`entregar` DATE NULL DEFAULT '0000-00-00',
				`numant` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`ftoma` DATE NULL DEFAULT '0000-00-00',
				`fenvia` DATE NULL DEFAULT '0000-00-00' COMMENT 'fecha en que el vendedor termino el pedido',
				`faplica` DATE NULL DEFAULT '0000-00-00' COMMENT 'fecha en que se aplicaron los descuentos',
				`reserva` CHAR(1) NOT NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`bultos` INT(10) NULL DEFAULT '1',
				`autoriza` CHAR(1) NOT NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
				`producir` CHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Enviar a Produccion' COLLATE 'utf8_general_ci',
				`ordprod` VARCHAR(8) NOT NULL DEFAULT '' COMMENT 'Nro de orden de Produccion' COLLATE 'utf8_general_ci',
				`impresa` VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Si fue impresa' COLLATE 'utf8_general_ci',
				`lat` FLOAT NULL DEFAULT NULL,
				`lon` FLOAT NULL DEFAULT NULL,
				`acc` FLOAT NULL DEFAULT NULL,
				`cprecio` CHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
				`prepara` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
				`imprepa` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
				`fprepa` DATETIME NULL DEFAULT NULL COMMENT 'Hora de Preparacion',
				`fimpre` DATETIME NULL DEFAULT NULL COMMENT 'Hora de impresion de hoja de picking',
				`impfis` VARCHAR(1) NULL DEFAULT 'N' COMMENT 'Si esta en fisico' COLLATE 'utf8_general_ci',
				`preparador` INT(11) NULL DEFAULT NULL COMMENT 'Preparador de Pedidos',
				`errores` INT(11) NULL DEFAULT NULL COMMENT 'Preparador de Pedidos',
				`piquero` VARCHAR(20) NULL DEFAULT NULL COMMENT 'Usuario piquero' COLLATE 'utf8_general_ci',
				`piqini` DATETIME NULL DEFAULT NULL COMMENT 'inicio de pique',
				`piqfin` DATETIME NULL DEFAULT NULL COMMENT 'fin de pique',
				`descuento` DECIMAL(10,2) NULL DEFAULT '0.00',
				`aprobado` VARCHAR(1) NULL DEFAULT 'N' COMMENT 'Aprobado por supervisor' COLLATE 'utf8_general_ci',
				`hautoriza` DATETIME NULL DEFAULT NULL COMMENT 'Hora de autorizacion',
				`promotor` VARCHAR(5) NULL DEFAULT NULL COMMENT 'Promotor' COLLATE 'utf8_general_ci',
				`unidades` DECIMAL(10,2) NULL DEFAULT '0.00',
				PRIMARY KEY (`id`) ,
				UNIQUE INDEX `numero` (`numero`) ,
				INDEX `factura` (`factura`) ,
				INDEX `cliente` (`cod_cli`) 
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM;
			
			";
			$this->db->query($mSQL);
		}


		if (!$this->db->table_exists('itwfac')) {
			$mSQL="		
			CREATE TABLE `itwfac` (
				`tipoa`   CHAR(1) NULL ,
				`numa`    CHAR(8) NOT NULL ,
				`codigoa` CHAR(15) NOT NULL,
				`desca`   CHAR(45) NULL,
				`cana`    DECIMAL(12,3) NOT NULL,
				`preca`   DECIMAL(19,2) NULL,
				`tota`    DECIMAL(19,2) NOT NULL,
				`iva`     DECIMAL(6,2) NULL,
				`fecha`   DATE NOT NULL,
				`vendedor` CHAR(5) NULL,
				`costo` DECIMAL(19,2) NULL,
				`entregado` DECIMAL(13,2) NULL,
				`pos` INT(3) NULL,
				`pvp` DECIMAL(19,2) NULL,
				`comision` DECIMAL(5,2) NULL,
				`cajero` CHAR(5) NULL,
				`mostrado` DECIMAL(19,2) NULL,
				`usuario` CHAR(12) NULL,
				`estampa` DATE NULL,
				`hora` CHAR(8) NULL,
				`transac` CHAR(8) NULL,
				`id` INT(11) UNSIGNED NULL AUTO_INCREMENT,
				`dxapli` VARCHAR(20) NULL COMMENT 'descuento por aplicar',
				`producido` DECIMAL(12,3) NULL,
				`lote` VARCHAR(12) NULL COMMENT 'Lote',
				`bonifica` DECIMAL(12,3) NULL COMMENT 'Bonificacion por unidades',
				`combo` VARCHAR(15) NULL COMMENT 'Codigo del Combo',
				PRIMARY KEY (`id`),
				INDEX `codigo` (`codigoa`),
				INDEX `numa` (`numa`, `codigoa`)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('imgpublic')) {
			$mSQL="CREATE TABLE `imgpublic` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`nom` VARCHAR(100) NOT NULL COLLATE 'utf8mb4_general_ci',
				`tip` VARCHAR(3) NOT NULL COLLATE 'utf8mb4_general_ci',
				`area` CHAR(1) NOT NULL COLLATE 'utf8mb4_general_ci',
				`codcli` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
				`socio` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`zona` VARCHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
				`fd` DATE NOT NULL,
				`fh` DATE NOT NULL,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `nom` (`nom`)
			)
			COLLATE='utf8mb4_general_ci'
			ENGINE=MyISAM
			;
			";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('scliuser')) {
			$mSQL="		
			CREATE TABLE `scliuser` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`cliente` VARCHAR(5) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
				`clave` VARCHAR(50) NULL DEFAULT NULL COMMENT 'clave para entrar al portal de clientes' COLLATE 'utf8_general_ci',
				`web` VARCHAR(1) NULL DEFAULT 'N' COMMENT 'Habilitar acceso a WEB' COLLATE 'utf8_general_ci',
				PRIMARY KEY (`id`),
				UNIQUE INDEX `cliente` (`cliente`)
			)
			COLLATE='utf8mb4_general_ci'
			ENGINE=MyISAM
			;
			
			
			";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('avisos')) {
			$mSQL="		
			CREATE TABLE `avisos` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`tipo` VARCHAR(100) NOT NULL ,
				`cliente` VARCHAR(5) NOT NULL,
				fecha datetime NOT NULL,
				PRIMARY KEY (`id`)
			)
			COLLATE='utf8mb4_general_ci'
			ENGINE=MyISAM
			;
			
			
			";
			$this->db->query($mSQL);
		}

		$campos = $this->db->list_fields('imgpublic');

		if(!in_array('socio',$campos)){
			$mSQL = "ALTER TABLE `imgpublic`  ADD COLUMN `socio` VARCHAR(5) NULL";
			$this->db->query($mSQL);
		}


		if(!in_array('zona',$campos)){
			$mSQL = "ALTER TABLE `imgpublic`  ADD COLUMN `zona` VARCHAR(8) NULL";
			$this->db->query($mSQL);
		}
		
		$clientenotnull=$this->db->list_fields('tem_pedido');
		if(in_array('cod_cli',$clientenotnull)){
			$mSQL = "ALTER TABLE `tem_pedido`
			CHANGE COLUMN `cod_cli` `cod_cli` VARCHAR(5) NOT NULL DEFAULT '' COLLATE 'utf8mb4_general_ci' AFTER `id_med`;";
			$this->db->query($mSQL);
		}

    }

	function leemat($cliente){
		$saldo = file_get_contents('http://drocerca.proteoerp.org:8085/proteoerp/sincro/pfacweb/saldocli/'.$cliente);
		//echo $saldo;
		return 0;
	}

	function morosospv($cliente){
		$saldo = file_get_contents('http://192.168.230.99/proteoerp/sincro/pfacweb/saldocli/'.$cliente);
		echo $saldo;
	}

}

?>
