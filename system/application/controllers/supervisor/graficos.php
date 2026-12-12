<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH.'application/controllers/validaciones.php');
//require 'vendor/autoload.php';
class graficos extends validaciones {
	var $genesal=true;

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('svggraf');
		//$this->datasis->modulo_id(307,1);
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'934','titulo'=>'Gestion de Graficos','mensaje'=>'Gestion de Graficos','panel'=>'SOPORTE','ejecutar'=>'supervisor/graficos','target'=>'popu','visible'=>'S','pertenece'=>'9','ancho'=>1024,'alto'=>600));
		redirect('supervisor/graficos/filteredgrid');
	}

	function filteredgrid(){
		$this->rapyd->uri->keep_persistence();
		$this->rapyd->load('datafilter','datagrid');

		$filter = new DataFilter('Filtro por Menu de Gr&aacuteficos','graficos');

		$filter->nombre = new inputField('Nombre', 'nombre');
		$filter->nombre->db_name='nombre';
		$filter->nombre->size=15;
		$filter->nombre->group = 'UNO';

		$filter->grafico = new inputField('Grafico','grafico');
		$filter->grafico->size=30;
		$filter->grafico->db_name='grafico';
		$filter->grafico->group = 'UNO';
/*
		$filter->txt = new inputField('Txt','txt');
		$filter->txt->size=30;
		$filter->txt->db_name='txt';
		$filter->txt->group = 'DOS';
*/

		$filter->buttons('reset','search');
		$filter->build('dataformfiltro');

		$uri  = anchor('supervisor/graficos/dataedit/show/<#nombre#>'   ,'<#nombre#>');
		$uri1 = anchor('supervisor/graficos/grafico/modify/<#nombre#>/' ,'Editar');

		$uri4 = anchor('supervisor/graficos/observa/modify/<#nombre#>/' ,'Editar');
		$uri7 = anchor('supervisor/graficos/txt/modify/<#nombre#>/'     ,'Editar');
		$uri5=anchor_popup('supervisor/graficos/ver/<#nombre#>/'		,'Probar');

		$grid = new DataGrid('Lista de Menu de Gr&aacuteficos');
		$grid->order_by('nombre','asc');
		$grid->per_page = 15;

		$grid->column('Nombre',    $uri);
		$grid->column('Grafico'   ,$uri1);
		$grid->column('txt'      ,$uri7);
		//$grid->column('Ejecutar',$uri5);


		$grid->add('supervisor/graficos/dataedit/create');
		$grid->build();
		//echo $grid->db->last_query();

		$url=site_url('supervisor/graficos/cactivo');
		$data['script']='
		<script type="text/javascript">
		$(document).ready(function() {
			$("form :checkbox").click(function () {
				$.ajax({
					type: "POST",
					url: "'.$url.'",
					data: "codigo="+this.name,
					success: function(msg){
					if (msg==0)
						alert("Ocurrio un problema");
					}
				});
			}).change();
		});
		</script>';
		$data['content'] = '<form>'.$grid->output.'</form>';
		$data['filtro']  = $filter->output;
		$data['title']   = heading('Menu de Gr&aacuteficos');
		$data['head']    = script('jquery.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function observa($nombre){
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Agregar Gr&aacuteficos','graficos');
		$edit->back_url = site_url('supervisor/graficos/filteredgrid');

		$edit->observa= new textareaField('', 'observa');
		$edit->observa->rows =3;
		$edit->observa->cols=70;

		$edit->buttons('modify', 'save', 'undo','back');
		$edit->build();

		$data['content'] = $edit->output;
		$data['title']   = heading('Observaciones');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Muestra el grafico vista previa
	function ver($nombre){
		$dbnombre = $this->db->escape($nombre);
		$mSQL   = 'SELECT grafico FROM graficos WHERE nombre='.$dbnombre;
		$mc     = $this->datasis->dameval($mSQL);
		if(!empty($mc)){
			$svg = $this->svggraf->solosvg($nombre);
			echo $this->svggraf->fetchJs();
			echo '<span style="font-size:24px;font-weight:bold;">'.$nombre.'</span>';
			echo '<div>'.$svg.'</div>';
		} else {
			echo 'Grafico '.$nombre.' no definido para ProteoERP <br>';
		}
	}

	//******************************************************************
	//
	function grafico(){
		$this->rapyd->uri->keep_persistence();
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Grafico', 'graficos');
		$id=$edit->_dataobject->pk['nombre'];
		$script='
		$("#df1").submit(function(){
			$.post("'.site_url('supervisor/graficos/gajax_grafico/update/'.$id).'", {nombre: "'.$id.'", grafico: $("#grafico").val()},
			function(data){
				alert("Grafico guardado" + data);
			},
			"application/x-www-form-urlencoded;charset='.$this->config->item('charset').'");
			return false;
		});

		function guarda(){
			$("#grafico").val(editor.getValue());
			$.post("'.site_url('supervisor/graficos/gajax_grafico/update/'.$id).'", {nombre: "'.$id.'", grafico: $("#grafico").val()},
			function(data){
				alert("Grafico guardado" + data);
			},
			"application/x-www-form-urlencoded;charset='.$this->config->item('charset').'");
			return false;
		};

		function fcargar(){
			$.post("'.site_url('supervisor/graficos/cargar/').'", { nombre:"'.$id.'"},
			function(data){
				if (data){ $("#grafico").val(editor.setValue(data)); } else { alert("Archivo vacio");}
			});
			return false;
		};

		function fguardar(){
			$("#grafico").val(editor.getValue());
			$.post("'.site_url('supervisor/graficos/guardar/').'", {nombre: "'.$id.'", grafico: $("#grafico").val()},
			function(data){
				alert(data);
			});
			return false;
		};';

		$edit->script($script,'modify');
		$edit->back_save  = true;
		$edit->back_cancel= true;
		$edit->back_cancel_save=true;
		$edit->back_url = site_url('supervisor/graficos/filteredgrid');

		$edit->grafico= new textareaField('', 'grafico');
		$edit->grafico->rows =30;
		$edit->grafico->cols =130;
		$edit->grafico->css_class='text-indent:100px;width:90%;11';

		$edit->build();

		if($this->genesal){
			$data['content'] = $edit->output;
			$data['title']   = "$id";
			$data['head']    = $this->rapyd->get_head();

			$this->load->view('view_graficos', $data);
		}else{
			echo $edit->error_string;
		}
	}

	//******************************************************************
	// Lista los graficos
	function enlistar($nombre){
		if(empty($nombre)){
			echo 'Faltan parametros';
			return '';
		}
		$repo=strtoupper($repo);

		$this->rapyd->load('datatable');
		$this->rapyd->config->set_item('theme','clean');

		$mSQL="UPDATE tmenus SET ejecutar=REPLACE(ejecutar,"."'".'( "'."','".'("'."') WHERE modulo LIKE '%LIS'";
		$this->db->simple_query($mSQL);

		$mSQL="UPDATE tmenus SET ejecutar=REPLACE(ejecutar,"."'".'" )'."','".'")'."') WHERE modulo LIKE '%LIS'";
		$this->db->simple_query($mSQL);

		if($repo){
			$opts=array();

			$this->db->_escape_char='';
			$this->db->_protect_identifiers=false;
			$this->db->select(array('TRIM(CONCAT(COALESCE(b.secu,"")," ",a.titulo)) AS titulo','a.mensaje','TRIM(a.nombre) AS nombre','IF(b.secu IS NULL,"P","D") AS siste'));
			$this->db->from('intrarepo AS a');
			$this->db->join('tmenus    AS b',"CONCAT(a.modulo,'LIS')=b.modulo AND b.ejecutar LIKE CONCAT('%(_',a.nombre,'_)%')",'left');
			$this->db->where('a.modulo',$repo );
			$this->db->where('a.activo','S');
			$this->db->orderby('titulo');

			$query = $this->db->get();
			foreach($query->result_array() as $row){
				$opts[]=$row;
			}
		}
		$data['forma']  = '';
		$data['opts']   = $opts;
		$data['head']   = '';
		$data['titulo'] = '';
		$data['repo']   = $repo;
		$this->load->view('view_reportes', $data);
	}

	function txt(){
		$this->rapyd->uri->keep_persistence();
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Txt', 'graficos');
		$id=$edit->_dataobject->pk['nombre'];
		$script='
		$("#df1").submit(function(){
			$.post("'.site_url('supervisor/graficos/gajax_txt/update/'.$id).'", {nombre: "'.$id.'", txt: $("#txt").val()},
			function(data){
				alert("Grafico guardado" + data);
			},
			"application/x-www-form-urlencoded;charset='.$this->config->item('charset').'");
			return false;
		});

		function guarda(){
			$("#txt").val(editor.getValue());
			$.post("'.site_url('supervisor/graficos/gajax_txt/update/'.$id).'", {nombre: "'.$id.'", txt: $("#txt").val()},
			function(data){
				alert("Grafico guardado" + data);
			},
			"application/x-www-form-urlencoded;charset='.$this->config->item('charset').'");
			return false;
		};

		function fcargar(){
			$.post("'.site_url('supervisor/graficos/cargartxt/').'", { nombre:"'.$id.'"},
			function(data){
				if (data){ $("#txt").val(editor.setValue(data)); } else { alert("Archivo vacio");}
			});
			return false;
		};

		function fguardar(){
			$("#txt").val(editor.getValue());
			$.post("'.site_url('supervisor/graficos/guardartxt/').'", {nombre: "'.$id.'", txt: $("#txt").val()},
			function(data){
				alert(data);
			});
			return false;
		};';

		$edit->script($script,'modify');
		$edit->back_save  = true;
		$edit->back_cancel= true;
		$edit->back_cancel_save=true;
		$edit->back_url = site_url('supervisor/graficos/filteredgrid');

		$edit->txt= new textareaField('', 'txt');
		$edit->txt->rows =30;
		$edit->txt->cols =130;
		$edit->txt->css_class='text-indent:100px;width:90%;11';

		$edit->build();

		if($this->genesal){
			$data['content'] = $edit->output;
			$data['title']   = "$id";
			$data['head']    = $this->rapyd->get_head();

			$this->load->view('view_graficostxt', $data);
		}else{
			echo $edit->error_string;
		}
	}

	function guardar(){
		$rs = false;
		$nombre=$this->input->post('nombre');
		$grafico=$this->input->post('grafico');
		if($grafico !== false && $nombre !== false){
			if(stripos($this->config->item('charset'), 'UTF')===false){
				$rs = file_put_contents('formrep/graficos/proteo/'.trim($nombre).'.for', $grafico);
			}
		}
		if ($rs)
			echo 'Greafico Guardado';
		else
			echo 'Error al guardar "formrep/graficos/proteo/'.trim($nombre).'.for"';

	}

	function guardartxt(){
		$rs = false;
		$nombre=$this->input->post('nombre');
		$proteo=$this->input->post('txt');
		if($proteo !== false && $nombre !== false){
			if(stripos($this->config->item('charset'), 'UTF')===false){
				$rs = file_put_contents('formrep/graficos/proteo/'.trim($nombre).'.for', $proteo);
			}
		}
		if ($rs)
			echo 'Grafico Guardado';
		else
			echo 'Error al guardar "formrep/graficos/proteo/'.trim($nombre).'.for"';

	}

	function cargar(){
		$nombre=$this->input->post('nombre');
		if($nombre){
			if(file_exists('formrep/graficos/proteo/'.$nombre.'.for')){
				$leer = file_get_contents('formrep/graficos/proteo/'.$nombre.'.for');
				if($leer) echo $leer;
			}elseif(file_exists('formrep/graficos/proteo/'.$nombre.'.FOR') ){
				$leer = file_get_contents('formrep/graficos/proteo/'.$nombre.'.FOR');
				if($leer) echo $leer;
			}
		}
	}

	function cargartxt(){
		$nombre=$this->input->post('nombre');
		if($nombre){
			if(file_exists('formrep/graficos/proteo/'.$nombre.'.for')){
				$leer = file_get_contents('formrep/graficos/proteo/'.$nombre.'.for');
				if($leer) echo $leer;
			}elseif(file_exists('formrep/graficos/proteo/'.$nombre.'.FOR') ){
				$leer = file_get_contents('formrep/graficos/proteo/'.$nombre.'.FOR');
				if($leer) echo $leer;
			}
		}
	}

	function gajax_grafico(){
		header('Content-Type: text/html; '.$this->config->item('charset'));
		$this->genesal=false;
		$nombre=$this->input->post('nombre');
		$grafico=$this->input->post('grafico');

		if($grafico!==false and $nombre!==false){
			if(stripos($this->config->item('charset'), 'utf')===false){
				$_POST['nombre']=utf8_decode($nombre);
				$_POST['grafico']=utf8_decode($grafico);
			}
			$this->grafico();
		}
	}

	function gajax_txt(){
		header('Content-Type: text/html; '.$this->config->item('charset'));
		$this->genesal=false;
		$nombre=$this->input->post('nombre');
		$txt=$this->input->post('txt');

		if($txt!==false and $nombre!==false){
			if(stripos($this->config->item('charset'), 'utf')===false){
				$_POST['nombre']=utf8_decode($nombre);
				$_POST['txt']=utf8_decode($txt);
			}
			$this->txt();
		}
	}

	function gajax_rtcpdf(){
		header('Content-Type: text/html; '.$this->config->item('charset'));
		$this->genesal=false;
		$nombre=$this->input->post('nombre');
		$tcpdf=$this->input->post('tcpdf');

		if($tcpdf!==false and $nombre!==false){
			if(stripos($this->config->item('charset'), 'utf')===false){
				$_POST['nombre']=utf8_decode($nombre);
				$_POST['tcpdf']=utf8_decode($tcpdf);
			}
			$this->rtcpdf();
		}
	}

	function rdatasis(){
		$nombre=$this->uri->segment(5);
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('DataSIS', 'formatos');
		$edit->back_url = site_url('supervisor/formatos/filteredgrid');

		$edit->grafico= new textareaField('', 'grafico');
		$edit->grafico->rows =30;
		$edit->grafico->cols=130;
		$edit->grafico->rule = 'callback_eollw';

		$edit->buttons('modify', 'save', 'undo','back');
		$edit->build();

		$data['content'] = $edit->output;
		$data['title']   = "<h1>Formato '$nombre'</h1>";
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas_sola', $data);
	}
/*
	function rharbour(){
		$nombre=$this->uri->segment(5);
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Harbour', 'formatos');
		$edit->back_url = site_url('supervisor/formatos/filteredgrid');

		$edit->reporte= new textareaField('', 'harbour');
		$edit->reporte->rows =30;
		$edit->reporte->cols=130;
		$edit->reporte->rule = 'callback_eollw';

		$edit->buttons('modify','save','undo','back');
		$edit->build();

		$data['content'] = $edit->output;
		$data['title']   = "<h1>Formato '$nombre'</h1>";
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas_sola', $data);
	}
*/
	function dataedit(){
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Graficos','graficos');
		$edit->back_url = site_url("supervisor/graficos/filteredgrid");

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule= 'strtoupper|required';
		$edit->nombre->size = 20;

		$edit->buttons('modify', 'save', 'undo', 'delete', 'back');
		$edit->build();

		$data['content'] = $edit->output;
		$data['title']   = heading('Agregar Formatos');
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}


	function cactivo(){
		$codigo=$this->input->post('codigo');
		if(!empty($codigo)){
			$pk=explode('|',$codigo);
			$dbpk1=$this->db->escape($pk[0]);
			$dbpk2=$this->db->escape($pk[1]);
		}else{
			echo 0;
		}
	}


	function _post_insert($do){
		$nombre   = $do->get('nombre');
		$dbnombre = $this->db->escape($nombre);
		$mSQL     = "INSERT IGNORE INTO grafico (nombre) VALUES ($dbnombre)";
		$this->db->query($mSQL);
		logusu('graficos',"CREADO EL GRAFICO $nombre");
	}

	function _post_delete($do){
		$nombre = $do->get('nombre');
		$mSQL   = "DELETE FROM graficos WHERE nombre='$nombre'";
		$this->db->query($mSQL);
		logusu('graficos',"BORRADO EL GRAFICO $nombre");
	}


	function puertos(){
		$this->rapyd->uri->keep_persistence();
		$this->rapyd->load('datafilter','datagrid');

		$sel=array('nombre');
		$filter = new DataFilter('Filtro por Menu de Gr&aacuteficos');
		$filter->db->from('graficos');
		$filter->db->where('LENGTH(forma) > 1');
		$filter->db->select($sel);

		$filter->nombre = new inputField('Nombre', 'nombre');
		$filter->nombre->db_name='nombre';
		$filter->nombre->size=15;
		//$filter->nombre->group = 'UNO';

		$filter->buttons('reset','search');
		$filter->build('dataformfiltro');

		$grid = new DataGrid('Lista de Menu de Gr&aacuteficos');
		$grid->order_by('nombre','asc');
		$grid->per_page = 30;

		$grid->column('Nombre del reporte', 'nombre');
		$grid->column('Acci&oacute;n', $uri);

		$grid->build();
		//echo $grid->db->last_query();

		//$url=site_url('supervisor/graficos/cactivo');
		/*$data['script']='<script type="text/javascript">
		$(document).ready(function() {
			$("form :checkbox").click(function () {
				$.ajax({
					type: "POST",
					url: "'.$url.'",
					data: "codigo="+this.name,
					success: function(msg){
					if (msg==0)
						alert("Ocurrio un problema");
					}
				});
		}).change();
		});
		</script>';*/
		$data['content'] = '<form>'.$grid->output.'</form>';
		$data['filtro']  = $filter->output;
		$data['title']   = heading('Menu de Gr&aacuteficos');
		$data['head']    = script('jquery.pack.js').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function cambiapuerto($nombre,$tipo){
		$this->rapyd->uri->keep_persistence();
		$persistence = $this->rapyd->session->get_persistence('supervisor/graficos/puertos', $this->rapyd->uri->gfid);
		$back= (isset($persistence['back_uri'])) ?$persistence['back_uri'] : 'supervisor/graficos/puertos';

		$dbnombre = $this->db->escape($nombre);
		$grafico  = $this->datasis->dameval("SELECT nombre FROM graficos WHERE nombre=$dbnombre");
		if(empty($grafico)){
			redirect($back);
		}

		redirect($back);
	}

	// Crea la bd si no existe
	function instalar(){
		if (!$this->db->table_exists('graficos')) {
			$mSQL="
			CREATE TABLE graficos (
				nombre  VARCHAR(20) NOT NULL DEFAULT '',
				grafico MEDIUMTEXT NULL DEFAULT NULL,
				proteo  MEDIUMTEXT NULL DEFAULT NULL,
				txt     MEDIUMTEXT NULL DEFAULT NULL,
				PRIMARY KEY (nombre)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
	}
}
