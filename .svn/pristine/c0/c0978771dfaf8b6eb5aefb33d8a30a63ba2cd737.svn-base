<?php

class gfotos extends Controller {

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		set_time_limit(3600);
	}

	function index(){
		redirect('inventario/gfotos/filteredgrid');
	}

	function filteredgrid($para=''){

		$this->rapyd->load('datafilter2','datagrid','dataobject','fields');

		$formato = 'catalogo2';
		$user  = $this->session->userdata('usuario');
		$link2=site_url('inventario/common/get_linea');
		$link3=site_url('inventario/common/get_grupo');
		$link4=site_url('inventario/gfotos/tabla');
		$link5=site_url();

		$script = '
		function atras(){window.location="'.$link5.'/";}

		$(document).ready(function(){
			$("#depto").change(function(){
				$("#objnumero").val("");
				depto();
				$.post("'.$link2.'",{ depto:$(this).val() },function(data){$("#linea").html(data);})
				$.post("'.$link3.'",{ linea:"" },function(data){$("#grupo").html(data);})
			});
			$("#linea").change(function(){
				linea();
				$.post("'.$link3.'",{ linea:$(this).val() },function(data){$("#grupo").html(data);})
			});

			$("#grupo").change(function(){grupo();});
			depto();
			linea();
			grupo();

			$("#generado").click(function () {
				$.blockUI({ message: \'<img src="'.site_url('images/doggydig.gif').'" /><h1>Espere un momento...</h1>\' });
				xpagina();
			});

			$("#envia").click(function () {
				$.blockUI({ message: \'<img src="'.site_url('images/doggydig.gif').'" /><h1>Espere un momento...</h1>\' });
				enviacat();
			});
		';


		$mSQL = 'SELECT id, CONCAT(grupo," ", gr_desc) descrip FROM grcl ORDER BY grupo';
		$grcl = $this->datasis->llenaopciones($mSQL, true, 'mgrcl');
		$grcl = str_replace('"',"'",$grcl);
		$grcl = str_replace("'-'","''",$grcl);
		$grcl = str_replace('Seleccione','Todos',$grcl);

		$script .= '
			$("#correo").click( function (){
				$.prompt( "<h1>Enviar correos a clientes</h1><center>Grupo: '.$grcl.'</center><br/>", {
					buttons: { Aceptar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.blockUI({ message: \'<img src="'.site_url('images/doggydig.gif').'" /><h1>Espere un momento...</h1>\' });
							$.ajax({
								type: "POST",
								url: "'.site_url('inventario/gfotos/email').'",
								data: { "grupo": f.mgrcl },
								complete: function(){
									$.unblockUI();
								}
							});
						}
					}
				});
			});
		});

		function enviacat() {
			var url = "'.site_url('inventario/gfotos/enviacat').'";
			$.post( url, function(data) {
					$.unblockUI();
					$.prompt("<h1>"+data+"</h1>");
				}
			);
		};

		function xpagina() {
			var url = "'.site_url('formatos/pagina/catalogo2').'";
			$.ajax({
				type: "POST",
				url: url,
				data: $("#reporte").serialize(),
					success: function(data) {
						$.unblockUI();
						$.prompt("<h1>Para bajar el <a href=\'"+data+"\'>Catalogo</a></h1>");
				}
			});
		};

		function depto(){
			if($("#depto").val()!=""){
				$("#nom_depto").attr("disabled","disabled");
			}
			else{
				$("#nom_depto").attr("disabled","");
			}
		}

		function linea(){
			if($("#linea").val()!=""){
				$("#nom_linea").attr("disabled","disabled");
			}
			else{
				$("#nom_linea").attr("disabled","");
			}
		}

		function grupo(){
			if($("#grupo").val()!=""){
				$("#nom_grupo").attr("disabled","disabled");
			}
			else{
				$("#nom_grupo").attr("disabled","");
			}
		}';

		$filter = new DataFilter2('');
		$filter->db->_escape_char='';
		$filter->db->_protect_identifiers=false;

		$filter->script($script);

		$filter->descrip = new inputField('Descripci&oacute;n', 'descrip');
		$filter->descrip->db_name='CONCAT_WS(" ",a.descrip,a.descrip2)';
		$filter->descrip->size=25;

		$filter->depto = new dropdownField('Departamento','depto');
		$filter->depto->db_name='d.depto';
		$filter->depto->option('','Seleccione un Departamento');
		$filter->depto->options("SELECT depto, descrip FROM dpto WHERE tipo='I' ORDER BY depto");

		$filter->linea2 = new dropdownField('L&iacute;nea','linea');
		$filter->linea2->db_name='c.linea';
		$filter->linea2->option('','Seleccione un Departamento primero');
		$depto=$filter->getval('depto');
		if($depto!==false){
			$filter->linea2->options("SELECT linea, descrip FROM line WHERE depto='$depto' ORDER BY descrip");
		}else{
			$filter->linea2->option('','Seleccione un Departamento primero');
		}

		$filter->grupo = new dropdownField('Grupo', 'grupo');
		$filter->grupo->db_name='b.grupo';
		$filter->grupo->option('','Seleccione una L&iacute;nea primero');
		$linea=$filter->getval('linea2');
		if($linea!==false){
			$filter->grupo->options("SELECT grupo, CONCAT(grupo,' ',nom_grup) nomg FROM grup WHERE linea='${linea}' ORDER BY nom_grup");
		} else {
			$filter->grupo->option('','Seleccione un Departamento primero');
		}

		$filter->marca = new dropdownField('Marca', 'marca');
		$filter->marca->option('','Todos');
		$filter->marca->options("SELECT TRIM(marca) AS clave, TRIM(marca) AS valor FROM marc ORDER BY marca");
		$filter->marca -> style='width:220px;';

		$filter->almacen= new dropdownField ('Almac&eacute;n', 'alma');
		$filter->almacen->option('','Todos');
		$filter->almacen->options('SELECT ubica,ubides FROM caub WHERE gasto="N" AND invfis="N" AND tipo<>"N" ORDER BY ubides');
		$filter->almacen->style='width:220px;';
		$filter->almacen->db_name='f.alma';

		$filter->aplicacion = new inputField('Aplicaci&oacute;n', 'aplicacion');
		$filter->aplicacion->size=25;
		$filter->aplicacion->clause='';

		$filter->area = new inputField('Area', 'area');
		$filter->area->size=25;
		$filter->area->clause='';

		$filter->existe = new checkboxField('Solo con existencia', 'existe','S','N');
		$filter->existe->clause='';

		$filter->conprecio = new checkboxField('Colocar el precio', 'conprecio','S','N');
		$filter->conprecio->clause='';

		$filter->buttons('reset','search');
		$filter->build();
		$meco  = '<div>';
		$tabla = $fechacat = '';

		$ttitu = 'Lista de Art&iacute;culos';

		$checkmail= $this->config->load('notifica' ,false,true);
		$checkweb = $this->config->load('webconfig',false,true);
		if(file_exists('downloads/catalogo2.pdf')){
			$fechacat = 'Fecha del &uacute;ltimo catalogo '.date('d/m/Y - H:i', filectime('downloads/catalogo2.pdf'));
			$meco  = "<div style='background: #F6E39C;padding: 4px 4px 3px 25px;'>";
			$meco .= "<button onclick=\"location.href='".site_url('downloads/catalogo2.pdf')."'\" style='height:30px;font-weight:bold;background:#B8B8F8;' title='${fechacat}'>Bajar CATALOGO</button>&nbsp;";
			if($checkmail && $checkweb){
				$meco .= "<button id='correo' style='height:30px;font-weight:bold;background:#B8B8B8;'>Enviar por Email</button>&nbsp;";
			}

			if($checkweb){
				$meco .= form_button(array('name'=>'envia','id'=>'envia','content'=>'Enviar a la Web','type'=>'button','style'=>'height:30px;font-weight:bold;background:#FFA500;')).'&nbsp;';
			}
			$ttitu    = $fechacat;
		}

		if($this->rapyd->uri->is_set('search') && $filter->is_valid()){
			$grid = new DataGrid($fechacat);

			$mSQL = "COUNT(*) AS num, GROUP_CONCAT(a.codigo) AS articulos,
			e.sinv_id as sinv_id, e.nombre, e.ruta, e.comentario, e.principal,
			a.tipo AS tipo,a.id,a.codigo AS codigo,a.descrip, a.existen,
			CONCAT(b.grupo,' ',b.nom_grup) AS nom_grup, b.grupo AS grupoid,
			c.descrip AS nom_linea, c.linea, d.descrip AS nom_depto, d.depto,
			a.precio1, a.precio2, a.precio3, a.precio4, a.activo,
			a.base1,   a.base2,   a.base3, a.base4, a.marca, a.fracci, a.ficha,
			a.aplicacion, a.area ";

			$existe    = $filter->existe->newValue;
			$conprecio = $filter->conprecio->newValue;
			$alma      = $filter->almacen->newValue;
			$aplica    = $filter->aplicacion->newValue;
			$area      = $filter->area->newValue;

			if(!empty($alma)){
				$grid->db->join('itsinv AS f','a.codigo=f.codigo');
				$mSQL .= ', f.alma ';
			}

			if(!empty($aplica)){
				$grid->db->regexp('a.aplicacion', $aplica.'|TODOS');
				//$grid->db->or_like('a.aplicacion', 'Todos');
			}

			if(!empty($area)){
				$grid->db->like('a.area', $area);
				$grid->db->or_like('a.area', 'Todos');
			}

			if($existe == 'S'){
				if(!empty($alma)){
					$grid->db->where('f.existen >','0');
				}else{
					$grid->db->where('a.existen >','0');
				}
			}

			$tabla = form_open('forma/ver/'.$formato, array('id'=>'reporte'));

			$grid->db->from('sinv AS a');
			$grid->db->join('grup AS b','a.grupo=b.grupo');
			$grid->db->join('line AS c','b.linea=c.linea');
			$grid->db->join('dpto AS d','c.depto=d.depto');
			$grid->db->join('sinvfot e','e.sinv_id= a.id');

			$grid->db->group_by('a.grupo');
			$grid->db->_escape_char='';
			$grid->db->_protect_identifiers=false;
			$grid->db->where('a.activo', 'S');

			$grid->order_by('b.grupo, a.codigo','asc');
			$grid->db->select($mSQL);

			$grid->use_function('asigna');
			$grid->column_orderby('Departamento', '<#nom_depto#>','nom_depto','align=left');
			$grid->column_orderby('L&iacute;nea', '<#nom_linea#>','nom_linea','align=left');
			$grid->column_orderby('Grupo',        '<#nom_grup#>' ,'nom_grup' ,'align=left');
			$grid->column_orderby('Cantidad',     'num','num');
			$grid->build();

			$consul = $this->db->last_query();
			$mSQL = substr($consul,  strpos($consul,'FROM (sinv AS a)'));
			$mSQL = substr($mSQL, 0, strpos($mSQL,'GROUP BY'));

			$cuantos = $this->datasis->dameval('SELECT COUNT(*) '.$mSQL);
			$cuantos = ceil($cuantos/200);

			$consul = str_replace('GROUP BY a.grupo','GROUP BY a.codigo',$consul);
			$tabla .= form_hidden('consul',    $consul);
			$tabla .= form_hidden('cuantos',   $cuantos);
			$tabla .= form_hidden('existe',    $existe);
			$tabla .= form_hidden('alma',      $alma);
			$tabla .= form_hidden('conprecio', $conprecio);

			if($grid->recordCount>0){
				$meco .= form_button(array('name'=>'reporte','id'=>'generado','content'=>'Generar Nuevo Catalogo','type'=>'button','style'=>'height:30px;font-weight:bold;background:#CDEE1E;'));
				$tabla.= $grid->output.form_submit('mysubmit', 'Descarga directa',"title='formato: ${formato}'");
			}

			$tabla .= form_close();
		}
		$meco .= '</div>';

		$back="<table width='100%'border='0'><tr><td width='80%'></td><td width='20%'><a href='javascript:atras()'><spam id='regresar'align='right'>REGRESAR</spam></a></td></tr></table>";
		$data['content'] = $filter->output.$meco.$tabla; //.$consul;
		$data['title']   = heading('Generar Catalogo');
		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= script('jquery.min.js');
		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.floatnumber.js');
		$data['head']   .= script('plugins/jquery.blockUI.js');
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('impromptu/default.css');
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Envia Catalogo a una direccion url
	//
	function enviacat(){
		$this->config->load('webconfig');

		$fuente  = $this->config->item('ftp_fte');
		$destino = $this->config->item('ftp_dst');
		$url     = $this->config->item('ftp_host');
		$user    = $this->config->item('ftp_usr');
		$pass    = $this->config->item('ftp_pwd');
		$puerto  = $this->config->item('ftp_port');

		$salida = 'Catalogo Enviado exitosamente ';

		$conecta = ssh2_connect( $url, $puerto);
   		ssh2_auth_password($conecta, $user, $pass);

		// Create SFTP session
		$sftp = ssh2_sftp($conecta);
		$sftpStream = @fopen('ssh2.sftp://'.$sftp.$destino, 'w');

		try {
			if (!$sftpStream)
				throw new Exception("No se pudo abrir el ${destino}");
			$data_to_send = @file_get_contents($fuente);
			if ($data_to_send === false)
				throw new Exception("No se pudo abrir el archivo local: ${fuente}.");
			if (@fwrite($sftpStream, $data_to_send) === false)
				throw new Exception("No se pudo enviar el archivo: ${fuente}.");
		} catch (Exception $e) {
			error_log('Exception: ' . $e->getMessage());
			$salida = $e->getMessage();
		}
		fclose($sftpStream);
		echo $salida;
	}

	//******************************************************************
	// Envia Email
	//
	function email(){
		$this->config->load('webconfig');
		$link   = $this->config->item('link');
		$dblink = $this->db->escape($link);

		$id       = 0;
		$forma    = 'CATALOGO';
		$mSQL1    = "
		SELECT nombre, contacto, ${dblink} catalogo, lower(email) correo
		FROM scli
		WHERE email<>'' AND email IS NOT NULL AND tipo <> '0' ";

		$mSQL     = '
		SELECT id, nombre FROM scli
		WHERE email<>"" AND email IS NOT NULL AND tipo <> "0"';
		$query = $this->db->query($mSQL);

		if ( $query->num_rows() > 0 ){
			foreach( $query->result() as $row){
				$mSQL = $mSQL1.' AND id='.$row->id;
				$this->datasis->mandaemail( $row->id, $forma, $mSQL, array(), '' );
			}
		}
	}


	function instalar(){

		if(!$this->db->table_exists('itsinvlist')){
			$mSQL="CREATE TABLE IF NOT EXISTS itsinvlist (
				id      INT(8)   NOT NULL AUTO_INCREMENT,
				numero  INT(8)   NULL DEFAULT NULL,
				codigo  CHAR(15) NULL DEFAULT NULL,
			PRIMARY KEY (id)
			)
			ENGINE=MyISAM
			ROW_FORMAT=DEFAULT";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('sinvlist')){
			$mSQL="CREATE TABLE IF NOT EXISTS sinvlist (
				numero   INT(8) NOT NULL AUTO_INCREMENT,
				nombre   VARCHAR(50) NOT NULL,
				fecha    DATE NOT NULL,
				concepto TEXT NULL,
				usuario  CHAR(50) NULL DEFAULT NULL,
			PRIMARY KEY (numero)
			)
			ENGINE=MyISAM
			ROW_FORMAT=DEFAULT";
			$this->db->simple_query($mSQL);
		}
	}
}
