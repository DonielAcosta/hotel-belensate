<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Bienvenido extends Controller {

	function index(){
		$this->instalar();
		if($this->session->userdata('logged_in')){
			$tipo = $this->datasis->tipouser();
			if ($tipo == 'P')
				redirect('portalprv');
		}

		$this->session->set_userdata('panel', $this->uri->segment(3));

		$data['titulo1'] = '';
		$data['titulo1'] .= '<div id="tumblelog"><div style="text-align:center;">';

		$mes = intval(date('n'));
		$dia = intval(date('d'));
		if($mes==12){
			$anio = intval(date('Y'))+1;
			$data['titulo1'] .= image('portada_grinch.png','Sistema PoteoERP',array('style'=>'width:80%;max-width:590px;'));
			$data['titulo1'] .= '<p style="font-weight:bold;margin:0;padding:8;font-size:0.4em;color:darkgreen">Fel&iacute;z Navidad y pr&oacute;spero a&ntilde;o nuevo '.$anio.'!!</p><p style="font-weight:bold">Para soporte: <a href="mailto:canal-soporte@proteoerp.org">canal-soporte@proteoerp.org</a></p>';
		}elseif($mes==10){
			$anio = intval(date('Y'))+1;
			$data['titulo1'] .= image('portada_brujas.png','Sistema PoteoERP',array('style'=>'width:80%;max-width:590px;'));
			$data['titulo1'] .= '<p style="font-weight:bold;margin:0;padding:8;font-size:0.4em;color:darkgreen">Fel&iacute;z d&iacute;a de brujas!</p><p style="font-weight:bold">Para soporte: <a href="mailto:canal-soporte@proteoerp.org">canal-soporte@proteoerp.org</a></p>';
		}elseif($mes==11 ){
			$anio = intval(date('Y'))+1;
			$data['titulo1'] .= image('portada_muertos.png','Sistema PoteoERP',array('style'=>'width:80%;max-width:590px;'));
			$data['titulo1'] .= '<p style="font-weight:bold;margin:0;padding:8;font-size:10px;color:darkgreen">“El muerto al hoyo y el vivo al bollo”</p><p style="font-weight:bold">Para soporte: <a href="mailto:canal-soporte@proteoerp.org">canal-soporte@proteoerp.org</a></p>';
		}elseif($mes==1 ){
			$anio = intval(date('Y'))+1;
			$data['titulo1'] .= image('portada_fina.png','Sistema PoteoERP',array('style'=>'width:80%;max-width:590px;'));
			$data['titulo1'] .= '<p style="font-weight:bold;margin:0;padding:8;font-size:10px;color:darkgreen">“Feliz inicio de a&ntilde;o ”</p><p style="font-weight:bold">Para soporte: <a href="mailto:canal-soporte@proteoerp.org">canal-soporte@proteoerp.org</a></p>';
		}elseif($mes==3 ){
			$anio = intval(date('Y'))+1;
			$data['titulo1'] .= image('portada_mar1.png','Sistema PoteoERP',array('style'=>'width:80%;max-width:590px;'));
			$data['titulo1'] .= '<p style="font-weight:bold;margin:0;padding:8;font-size:10px;color:darkgreen">“La primavera es el despertar de la tierra. Los vientos de marzo son el bostezo de las mañanas.”</p><p style="font-weight:bold">Para soporte: <a href="mailto:canal-soporte@proteoerp.org">canal-soporte@proteoerp.org</a></p>';
		}elseif($mes==2 ){
			$anio = intval(date('Y'))+1;
			if ($dia<=16){
				$data['titulo1'] .= image('portada_feb1.png','Sistema PoteoERP',array('style'=>'width:80%;max-width:590px;'));
				$data['titulo1'] .= '<p style="font-weight:bold;margin:0;padding:8;font-size:10px;color:darkgreen">“Enamorarte de Proteo es lo mejor que te puede pasar en la vida!”</p><p style="font-weight:bold">Para soporte: <a href="mailto:canal-soporte@proteoerp.org">canal-soporte@proteoerp.org</a></p>';
			}else{
				$data['titulo1'] .= image('portada_feb.png','Sistema PoteoERP',array('style'=>'width:80%;max-width:590px;'));
				$data['titulo1'] .= '<p style="font-weight:bold;margin:0;padding:8;font-size:10px;color:darkgreen">“Todo aquel que piense que la vidas es cruel, debe saber que no es asi que la vida es un carnaval y hay que gozar”</p><p style="font-weight:bold">Para soporte: <a href="mailto:canal-soporte@proteoerp.org">canal-soporte@proteoerp.org</a></p>';
			}
		}else{
			$data['titulo1'] .= image('portada.png','Sistema PoteoERP',array('style'=>'width:80%;max-width:590px;'));
			$data['titulo1'] .= '<p style="font-weight:bold;margin:0;padding:8;font-size:0.3em">Edici&oacute;n F</p><p style="font-weight:bold">Para soporte: <a href="mailto:canal-soporte@proteoerp.org">canal-soporte@proteoerp.org</a></p>';
		}
		$data['titulo1'] .= '</div></div>';

		///MOD BANANA
		$autorizad = $this->datasis->traevalor('AUTORIZADLS');

		$fechaval=date("Y-m-d");
		// Trae los cumpleaneros 
		$this->layout->buildPage('bienvenido/home', $data);
	}

	//******************************************************************
	// Entrar al sistema
	function autentificar(){
		logusu('entro: ','autenti0');
		$this->_autentificar();
		$estaba = $this->session->userdata('estaba');
		if($this->session->userdata('logged_in')){
			// Si es proveedor lo manda a su portal
			$tipo = $this->datasis->tipouser();
			if ($tipo == 'P') $estaba = 'portalprv';
		}
		redirect($estaba);
	}

	//******************************************************************
	// Entrar al sistema
	function autentimovil(){
		$this->_autentificar();
		echo $this->session->userdata('logged_in');
	}

	//******************************************************************
	// Entrar al sistema proveedores
	function autentiprv(){
		$this->_autentificar();
		redirect('portalprv');
		//echo $this->session->userdata('logged_in');
	}

	//******************************************************************
	// Entrar al sistema clientes
	function autenticli(){
		echo 'PortalCLI';
		$this->_autenticli();
		redirect('portalcli');
	}


	//******************************************************************
	// Entrar al sistema proveedores
	function autentivehi(){
		print_r($_POST);die();
		$this->_autentificar();
		redirect('taller/vingreso');
	}

	//******************************************************************
	// Autenticar Clientes 
	function _autenticli(){
		$usr = $_POST['user'];
		if(substr($usr,0,1) == 'W') $usr = substr($usr,1); 
		$usr = $this->db->escape($usr);
		$pws = sha1($_POST['pws']);	

		$cursor = $this->db->query("SELECT a.nombre FROM scli as a JOIN scliuser as b ON a.cliente=b.cliente WHERE b.cliente=${usr} AND SHA(b.clave)='${pws}' AND b.web='S' ");
		$rr = $cursor->row_array();
		if($cursor->num_rows() > 0){
			$sal = $rr[key($rr)]; // each($rr);
			$sess_data = array('usuario' => $_POST['user'],'nombre'  => $sal[1],'logged_in'=> TRUE, 'tipo_u' => 'C' );
		} else {

			$bd=$this->db->query("SELECT nombre FROM scli WHERE cliente=${usr} AND SHA(clave)='${pws}' AND web='S'");
			if($bd->num_rows() > 0) {
			$this->db->query("INSERT INTO scliuser (cliente, clave , web) VALUES ($usr,'".$_POST['pws']."', 'S')");
			$sal = $rr[key($rr)];  // each($rr);
			$sess_data = array('usuario' => $_POST['user'],'nombre'  => $sal[1],'logged_in'=> TRUE, 'tipo_u' => 'C' );
			} else {
				$sess_data = array('logged_in'=> FALSE, 'validar'=> 'no');
			}
		}
		$this->session->set_userdata($sess_data);
		if($sess_data['logged_in']){ 
			logusu('menu','Cliente entro en Proteo IP '.$_SERVER['REMOTE_ADDR']);
		}
	}

	//******************************************************************
	// Autenticar 
/*
	function _autentificarXX(){
		$usr    = $this->db->escape($_POST['user']);
		$pws    = sha1($_POST['pws']);
		if($this->secu->es_interno()){
			$ww='';
		}else{
			$ww=' AND remoto=\'S\'';
		}

		$mSQL = "
			SELECT us_nombre, tipo, cedula, us_codigo 
			FROM usuario 
			WHERE us_codigo=${usr}       AND 
				  SHA(us_clave)='${pws}' AND 
				  activo='S' ${ww}";
		$cursor=$this->db->query($mSQL);
		if($cursor->num_rows() > 0){
			$rr   = $cursor->row_array();
			$sess_data = array('usuario' => $_POST['user'],'nombre'  => $rr['us_codigo'],'logged_in'=> TRUE, 'tipo_u' => $rr['tipo'] );

			// Marca la entrada si no tiene IMEU
			$this->creaingreso($rr['us_codigo'], 1 );
			
		} else {
			$sess_data = array('logged_in'=> FALSE);
		}
		$this->session->set_userdata($sess_data);
		if($sess_data['logged_in']){ 
			logusu('menu','Entro en Proteo IP '.$_SERVER['REMOTE_ADDR']);
		} 
	}
*/

	//******************************************************************
	// Autenticar
	function _autentificar(){
		$usr = $this->db->escape($_POST['user']);
		$pws = $_POST['pws'];
		$ww  = '';
		if(!$this->secu->es_interno()) $ww=' AND remoto=\'S\'';

		$mSQL = "
			SELECT *
			FROM usuario 
			WHERE us_codigo=${usr} AND activo='S' ${ww}";
		$usuario = $this->datasis->damereg($mSQL);
		logusu($mSQL,'autenti');
		
		if(!empty($usuario)){
			// Si no hay clave coloca 123456 por defecto
			if (empty($usuario['us_clave'])){
				$defecto = password_hash("123456", PASSWORD_DEFAULT);
				$this->db->where('us_codigo',$usr);
				$this->db->update('usuario',['us_clave' => $defecto]);
				$this->session->set_flashdata('mensaje', 'Usuario o contraseña incorrectos');
				logusu('menu','LOGIN FALLIDO usuario='.$_POST['user'].' IP '.$_SERVER['REMOTE_ADDR']);
				$sess_data = array('logged_in'=> FALSE);
			} else {
				$clave = $usuario['us_clave'];
				// Verificar que la clave sea hash
				$info = password_get_info($clave);
				if ($info['algo'] === null) { 
					$clave = password_hash($clave, PASSWORD_DEFAULT);
					$this->db->where('us_codigo', $_POST['user']);
					$this->db->update('usuario',['us_clave' => $clave ]);
				}
				// verifica la clave
	            if (password_verify($pws, $clave)) {
					$sess_data = [
									'usuario'  => $_POST['user'],
									'nombre'   => $usuario['us_codigo'],
									'almacen'  => $usuario['almacen'],
									'logged_in'=> TRUE, 
									'tipo_u'   => $usuario['tipo'] 
								 ];
					// Marca la entrada si no tiene IMEU
					$this->creaingreso($usuario['us_codigo'], 1 );
				} else {
					$this->session->set_flashdata('mensaje', 'Usuario o contraseña incorrectos');
					logusu('menu','LOGIN FALLIDO usuario='.$_POST['user'].' IP '.$_SERVER['REMOTE_ADDR']);
					$sess_data = array('logged_in'=> FALSE);
				}
			}
		} else {
			$this->session->set_flashdata('mensaje', 'Usuario o contraseña incorrectos');
			logusu('menu','LOGIN FALLIDO usuario='.$_POST['user'].' IP '.$_SERVER['REMOTE_ADDR']);
			$sess_data = array('logged_in'=> FALSE);
		}
		$this->session->set_userdata($sess_data);
		if($sess_data['logged_in']){ 
			logusu('menu','Entro en Proteo IP '.$_SERVER['REMOTE_ADDR']);
		} 
	}

	//******************************************************************
	// Crea la entrada a 
	function creaingreso($codigo,$tipo){
		$cedula = $this->datasis->dameval('SELECT cedula FROM usuario WHERE us_codigo="'.$codigo.'"');
		$cedula = substr($cedula,1);
		$pers   = $this->datasis->damereg("SELECT codigo, cedula FROM pers WHERE cedula='${cedula}' && (uuid IS NULL OR uuid='')");
		if(!empty($pers)){
			$mSQL = '
				SELECT COUNT(*) 
				FROM cacc 
				WHERE codigo="'.$pers['codigo'].'" AND cedula="'.$pers['cedula'].'" AND fecha=CURDATE() AND tipo="'.$tipo.'" ';

			$ya = $this->datasis->dameval($mSQL);
			if( $ya==0)
				$this->db->query("INSERT INTO cacc (codigo, cedula, fecha, hora, tipo) VALUES ('".$pers['codigo']."','".$pers['cedula']."',CURDATE(),CURTIME(),'".$tipo."')");
		}
	}

	//******************************************************************
	// Salir del sistema
	function cese(){
		$usuario=$this->session->userdata('usuario');
		$data['user']=$usuario;
		// Marca la salida en nomina
		$this->creaingreso($usuario,'2');
		$this->session->sess_destroy();
		redirect();
	}

	//******************************************************************
	// Ingresar
	function ingresar(){
		$viene=$this->session->userdata('estaba');
		$data['titulo1']  = '';
		$data['titulo1'] .= form_open('bienvenido/autentificar', array('name' => 'ingresar_form'));
		$data['titulo1'] .= '
			<table>
				<tr>
					<td>Usuario: </td>
					<td>'.form_input(array('name' => 'user','size' => '6','autocomplete'=>'off')).'</td>
				</tr><tr>
					<td>Clave:  </td>
					<td>'.form_input(array('name' => 'pws','size' => '6','type' => 'password','autocomplete'=>'off')).'</td>
				</tr><tr>
					<td></td>
					<td>'.form_submit('usr_submit', 'Enviar').'</td>
				</tr>
			</table>';
		$data['titulo1'] .= form_close();
		// Build the thing
		$this->layout->buildPage('bienvenido/ingresar', $data);
	}

	//******************************************************************
	// Ingresar Ventana
	function ingresarVentana(){
		$viene=$this->session->userdata('estaba');
		$data['head']    = script('jquery.min.js');
		$data['script']  = '<script type="text/javascript">
		$(document).ready(function(){
			$("#user").focus();
			$("#user").keypress(function(e){
				var val = $("#user").val().trim();
				if(e.which == 13){
					if(val.length>0){
						$("#pws").focus();
					}
					e.preventDefault();
				}
			});

			$("#pws").keypress(function(e){
				if(e.which == 13){
					$("#ingresar_form").submit();
					e.preventDefault();
				}
			});
		});
		</script>';
/*
		$data['cuerpo']  = '
		'.form_open('bienvenido/autentificar',array('name' => 'ingresar_form','id'=>'ingresar_form')).'
		<table>
			<tr>
				<td>Usuario: </td>
				<td>'.form_input(array('name' => 'user','id'=>'user','size' => '6','autocomplete'=>'off')).'</td>
			</tr>
			<tr>
				<td>Clave:</td>
				<td>'.form_input(array('name' => 'pws','id'=>'pws','size' => '6','type' => 'password','autocomplete'=>'off')).'</td>
			</tr><tr>
				<td></td>
				<td>'.form_submit('usr_submit', 'Enviar').'</td>
			</tr>
		</table>' . form_close();
*/
		$data['cuerpo']  = '
		'.form_open('bienvenido/autentificar',array('name' => 'ingresar_form','id'=>'ingresar_form')).'
		<input type="text" name="user" id="user"    placeholder="Usuario" required>
		<input type="password" name="pws" id="pws" placeholder="Contraseña" required>
		<button type="submit" name="usr_submit" value="Enviar" >Ingresar</button>' . form_close();

		$this->load->view('ingreso', $data);
	}

	//******************************************************************
	// Ingresar Movil
	function ingresomovil(){
		$viene=$this->session->userdata('estaba');
		$salida = '
	<section id="login" data-role="page">
		<div data-role="header" style="background:#1F65B0;background-image:url(\''.site_url('images/proteo/logocabeza.png').'\'); background-repeat: no-repeat;background-size: 40px;color:white;">
			<h3>SISTEMA PROTEO ERP</h3>
		</div>
		<article data-role="content">
			<img src="'.site_url('assets/default/images/portada.png').'" alt="image" width="300px;" >
			<form id="form_login" method="post">
				<div data-role="fieldcontain" class="ui-hide-label">
					<label for="txtuser">Usuario:</label>
					<input type="text" name="txtuser" id="txtuser" value="" placeholder="Name" />
				</div>
				<div data-role="fieldcontain" class="ui-hide-label">
					<label for="txtpassword">Contraseña:</label>
					<input type="password" name="txtpassword" id="txtpassword" value="" placeholder="Password" />
				</div>
				<input type="button" value="Login" id="btnLogin">
			</form>
			<!--<div id="errorMsg" style="background-color:red;color: #FFFFFF;">Usuario o Contraseña no valida</div>-->
		</article>
	</section>
    <section id="pageError" data-role="dialog">
        <header data-role="header">
            <h1>Error</h1>
        </header>
        <article data-role="content">
            <p>Usuario o contraseña no valida</p>
            <a href="#" data-role="button" data-rel="back">Aceptar</a>
        </article>
    </section>';

		$salida .= '
		<script>
			$(document).ready(function(){
				$("#errorMsg").hide();
				$("#btnLogin").click(function(){
					var usu = $("#txtuser").val();
					var pass = $("#txtpassword").val();
					$.post("'.site_url('bienvenido/autentimovil').'",
					{ user : usu, pws : pass, usr_submit : "Entrar" },function(respuesta){
						if (respuesta == true) {
							$.mobile.changePage("'.site_url('ventas/reparto/buscarmb').'");
						}
						else{
							$.mobile.changePage("#pageError", "pop", true, true);
						}
					});
				});
			});
		</script>
		';
  
		$data['content'] = $salida;

		$this->load->view('view_ventanasjqm', $data);

	}

	//******************************************************************
	// No Autorizado
	function noautorizado($adicional=''){
		$viene=$this->session->userdata('estaba');
		$data['content'] ='<center>
			<p style="font-size:28pt;color:red;font-weight:bold;">Acceso Denegado</p>
			<p style="width:700px;">
				Lo sentimos pero no tiene suficientes derechos para entrar a esta secci&oacute;n, consulte con el 
				administrador del sistema y haga referencia al c&oacute;digo del m&oacute;dulo o cualquier otra 
				informaci&oacute;n que aparece mas abajo.
			</p>
			<p style="width:700px;"><b>Si Ud. podia entrar a este modulo y ahora no, lo mas probable es que caduco la 
			   sesion del navegador. Para restablecer la sesion vaya a la ventana principal, recarge (F5) y haga 
			   un nuevo login.</b>
			</p>'.
		img(array('src'=>'images/perrotriste.png','width'=>450))
		.'<p>Codigo del  Modulo: <b style="font-size:20pt;">'.$adicional.'</b></p></center>';
		// Build the thing
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Acordion izquierdo
	function accordion($pertenece=NULL){
		if(empty($pertenece)) return;
		$out     = '';
		$utf8c   = ($this->db->char_set=='latin1') && ($this->config->item('charset')=='UTF-8');
		$arreglo = arr_menu(2,$pertenece);
		$arreglo = arr2panel($arreglo);

		if (count($arreglo)>0){
			//$out ='<div id=\'accordion\'>';
			foreach($arreglo as $panel => $opciones ){
				if($panel == 'REPORTES' || $panel == 'CONSULTAS'){
					$out .="<div class='myAccordion-declencheur'><h1>".htmlentities($panel)."</h1></div>\n";
					$out .= "<div class='myAccordion-content'><table width='100%' cellspacing='0' border='0'>\n";
					$color = "#FFFFFF";
					foreach ($opciones as $opcion) {
						$out .= "<tr bgcolor='$color'><td>";
						$out .= arr2link($opcion,$utf8c);
						$out .= "</td></tr>\n";
						if ( $color == "#FFFFFF" ) $color = "#F4F4F4"; else  $color = "#FFFFFF";
					}$out .="</table></div>\n";
				}
			}//$out .='</div>';
		}
		echo $out;
	}

	//******************************************************************
	// Sub menu
	function submenup($pertenece=NULL){
		if(empty($pertenece)) return;
		$out='';
		$utf8c=($this->db->char_set=='latin1') && ($this->config->item('charset')=='UTF-8');
		$arreglo=arr_menu(2,$pertenece);
		$arreglo=arr2panel($arreglo);

		if (count($arreglo)>0){
			//$out ='<div id=\'accordion\'>';
			foreach($arreglo as $panel => $opciones ){
				$out .="<div class='myAccordion-declencheur'><h1>".htmlentities($panel)."</h1></div>\n";
				$out .= "<div class='myAccordion-content'><table width='100%' cellspacing='0' border='0'>\n";
				$color = "#FFFFFF";
				foreach ($opciones as $opcion) {
					$out .= "<tr bgcolor='$color'><td>";
					$out .= arr2link($opcion,$utf8c);
					$out .= "</td></tr>\n";
					if ( $color == "#FFFFFF" ) $color = "#F4F4F4"; else  $color = "#FFFFFF";
				}$out .="</table></div>\n";
			}//$out .='</div>';
		}
		echo $out;
	}

	function error(){
		$this->layout->buildPage('bienvenido/error');
	}

	//******************************************************************
	// Carga el menu interno de la pestana
	function cargapanel($pertenece=NULL) {
		if(empty($pertenece)) return;

		$utf8c=($this->db->char_set=='latin1') && ($this->config->item('charset')=='UTF-8');
		$dbpertenece = $this->db->escape($pertenece);
		$out         = '';
		$arreglo     = arr_menu(2,$pertenece);
		$arreglo     = arr2panel($arreglo);
		if (count($arreglo)>0){
			$desca  = $this->datasis->dameval("SELECT mensaje FROM intramenu WHERE modulo=${dbpertenece}");
			$imagen = $this->datasis->dameval("SELECT TRIM(imagen) imagen  FROM intramenu WHERE modulo=${dbpertenece}");
			$titulo = '';
			if ( substr($imagen,0,7) != 'proteo/'  || $imagen == '' ){
				$titulo = $this->datasis->dameval("SELECT LOWER(TRIM(titulo)) titulo  FROM intramenu WHERE modulo=${dbpertenece}");
				if ( file_exists('./images/proteo/'.$titulo.'.png')){
					$imagen = 'proteo/'.$titulo.'.png';
					$this->db->query("UPDATE intramenu SET imagen='${imagen}' WHERE modulo=${dbpertenece}");
				}
			}
			if($utf8c) $desca= utf8_encode($desca);
			$desca  = htmlentities($desca,ENT_COMPAT,'UTF-8');
			$out   .= '<div style="margin:0px 0px;">';
			$out   .= '<table width="100%" border="0"><tr>';
			if ( strlen($imagen) == 0  )
				$out .= '<td>&nbsp;</td>';
			else
				$out .= '<td width="70">'.img(array('src'=>'images/'.$imagen,'height'=>60)).'</td>';
			$out .= '<td style="font-size:1.4em;font-weigth:bold">'.$desca.'</td>';
			$out .= '</tr></table>';
			$out .= '</div>';
			$out .= '<div id="maso">';
			$i=0;

			foreach($arreglo as $panel => $opciones){
				$i++;
				if($panel != 'REPORTES' && $panel != 'CONSULTAS'){

					if($pertenece == '9')
						$out .= '<div class=\'box col1\' style="color:#FAFAFA;background:#C11B17;"><span style="font-size:1.1em;font-weight:900;margin-bottom:18px">'.htmlentities($panel).'</span>';
					else
						$out .= '<div class=\'box col1\' style="color:#030C3F;background:#COCOCO;"><span style="font-size:1.1em;font-weight:900;margin-bottom:18px">'.htmlentities($panel).'</span>';

					$out .= '<table width=\'100%\' cellspacing=\'1\' border=\'0\'>';
					foreach ($opciones as $id=>$opcion) {
						$color = ($id%2==0)? 'F8F8F8':'FFFFFF';
						$out .= "<tr bgcolor='#${color}'><td>";
						$out .= arr2link($opcion,$utf8c);
						$out .= '</td></tr>';
					}
					$out .='</table></div>';
				}
			}
			$out .= '</div>';
		}
		$out .= '<p style="font-weight:bold;text-align:center;font-size:0.8em;margin-top:10px">Para soporte: <a href="mailto:canal-soporte@proteoerp.org">canal-soporte@proteoerp.org</a></p>';
		echo $out;
	}

	//******************************************************************
	// INSTALAR
	function instalar(){
		$campos = $this->db->list_fields('usuario');
		if(!in_array('activo',$campos)){
			$mSQL = 'ALTER TABLE usuario ADD COLUMN activo CHAR(1) NULL';
			$this->db->query($mSQL);
		}
		if(!in_array('remoto', $campos)) $this->db->query('ALTER TABLE usuario ADD COLUMN remoto CHAR(1)      NULL DEFAULT "S"  COMMENT "Si permite acceso remoto"');
		if(!in_array('tipo',   $campos)) $this->db->query('ALTER TABLE usuario ADD COLUMN tipo   VARCHAR(1)   NULL DEFAULT "U"  COMMENT "Tipo de Usuario"');
		if(!in_array('clipro', $campos)) $this->db->query('ALTER TABLE usuario ADD COLUMN clipro VARCHAR(5)   NULL DEFAULT NULL COMMENT "Cliente/Proveedor"');
		if(!in_array('cedula', $campos)) $this->db->query('ALTER TABLE usuario ADD COLUMN cedula VARCHAR(13)  NULL DEFAULT NULL COMMENT "Cedula"');
		if(!in_array('uuid',   $campos)) $this->db->query('ALTER TABLE usuario ADD COLUMN uuid   VARCHAR(100) NULL DEFAULT NULL COMMENT "Dispositivo movil para pedidos" AFTER activo');
		$this->db->simple_query('UPDATE usuario SET activo="S" WHERE activo <> "N" OR activo IS NULL ');

		$campos = $this->db->list_fields('pers');
		if(!in_array('uuid',         $campos)) $this->db->query('ALTER TABLE pers ADD COLUMN uuid VARCHAR(100) NULL DEFAULT NULL');

		$campos = $this->db->list_fields('cacc');
		if(!in_array('tipo', $campos)) $this->db->query('ALTER TABLE cacc ADD COLUMN tipo INT(11) DEFAULT "0"');

		$campos = $this->db->list_fields('valores');
		if(!in_array('grupo', $campos)) $this->db->query('ALTER TABLE valores ADD COLUMN grupo VARCHAR(20) DEFAULT NULL DEFAULT NULL');

		if (!$this->db->table_exists('noper')) {
			$mSQL='
			CREATE TABLE noper (
				id        INT(11)    NOT NULL AUTO_INCREMENT,
				numero    VARCHAR(8)     NULL DEFAULT NULL,
				lugar     VARCHAR(200)   NULL DEFAULT NULL,
				codigo    VARCHAR(15)    NULL DEFAULT NULL,
				tiposol   VARCHAR(1)     NULL DEFAULT NULL,
				estatus   VARCHAR(1)     NULL DEFAULT NULL,
				tipomot   VARCHAR(50)    NULL DEFAULT NULL,
				finicial  DATE           NULL DEFAULT NULL,
				ffinal    DATE           NULL DEFAULT NULL,
				hsalida   TIME           NULL DEFAULT "00:00:00",
				totald    VARCHAR(10)    NULL DEFAULT "0",
				hingreso  TIME           NULL DEFAULT "00:00:00",
				mot       VARCHAR(200)   NULL DEFAULT NULL,
				hcita     TIME           NULL DEFAULT "00:00:00",
				anexo     VARCHAR(300)   NULL DEFAULT NULL,
				fsolicita DATE           NULL DEFAULT NULL,
				faprob    DATE           NULL DEFAULT NULL,
				usuario   CHAR(10)       NULL DEFAULT NULL,
				estampa   DATE           NULL DEFAULT NULL,
				fllegadar DATE           NULL DEFAULT NULL,
				hllegadar VARCHAR(10)    NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}
		$mSQL = "
			SELECT CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS 
			WHERE TABLE_SCHEMA = '".$this->db->database."' AND TABLE_NAME = 'usuario' AND COLUMN_NAME = 'us_clave' 
			AND DATA_TYPE = 'varchar'";
		if( $this->datasis->dameval($mSQL) < 100 ){
			$this->db->query('ALTER TABLE usuario CHANGE COLUMN us_clave us_clave VARCHAR(100) NULL DEFAULT NULL AFTER us_nombre');
		}
		if(!$this->db->table_exists('meses')){
			$nmese = array('ENERO','FEBRERO','MARZO', 'ABRIL','MAYO', 'JUNIO','JULIO', 'AGOSTO', 'SEPTIEMBRE','OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE');
			$nacro = array('ENE','FEB','MAR', 'ABR','MAY', 'JUN','JUL', 'AGO', 'SEP','OCT', 'NOV', 'DIC');
			$mSQL='
			CREATE TABLE IF NOT EXISTS meses (
				mes INT(11) NOT NULL,
				nombre   VARCHAR(12) NULL DEFAULT NULL,
				acronimo VARCHAR(3) NULL DEFAULT NULL,
				PRIMARY KEY (mes)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		
			foreach($nmese as $id=>$nom){
				$this->db->set('mes'   , $id+1);
				$this->db->set('nombre', $nom);
				$this->db->set('acronimo', $nacro[$id]);
				$this->db->insert('meses');
			}
		}

		
	}

}
