<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Scliclub extends Controller {
	var $mModulo = 'SCLICLUB';
	var $titp    = 'Modulo Socios Club';
	var $tits    = 'Modulo Socios Club';
	var $url     = 'ventas/scliclub/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->load->library('pi18n');
		$this->datasis->modulo_nombre( 'SCLICLUB', $ventana=0, $this->titp  );
		
		$this->load->library('path');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/clubfotos');
		$this->upload_path =$path->getPath().'/';
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'160','titulo'=>'Socios Club','mensaje'=>'Socios Club','panel'=>'CLUB','ejecutar'=>'ventas/scliclub','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>600,'alto'=>800));
		$this->datasis->modintramenu( 1200, 900, substr($this->url,0,-1) );
		$this->instalar();
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		if($this->datasis->sidapuede('SCLICLUB','BORR_REG%')){
			$grid->wbotonadd(array('id'=>'scliclubdel', 'img'=>'images/face-crying.png', 'alt'=>'Eliminar Socio', 'label'=>'Eliminar Socio', 'tema'=>'anexos'));
		}		
		
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);
		$funciones  = $this->funciones( $param['grids'][0]['gridname']);

		$param['WestPanel']   = $WestPanel;
		$param['funciones']   = $funciones;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SCLICLUB', 'JQ');
		$param['otros']       = $this->datasis->otros('SCLICLUB', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}
	
	//******************************************************************
	//   Funciones
	//
	function funciones($grid0){
		$ngrid = '#newapi'.$grid0;
		
		// Fotos
		$funciones = '
		function verfotos(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				window.open(\''.site_url('ventas/fotosclub/dataedit').'/\'+id+\'/create\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Por favor Seleccione un Producto</h1>");
			}
		};
		';
		
		return $funciones;
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('scliclub', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'scliclub', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'scliclub', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('scliclub', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);
		
		$bodyscript .= '
		$("#scliclubdel").click(function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				xestatus = "del";
				if(confirm(" Seguro desea eliminar el registroo?")){
					var ret    = $("'.$ngrid.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'eliminar').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								$.prompt("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise(json.mensaje);
							}
						}catch(e){
							$("#fborra").html(data);
							$("#fborra").dialog( "open" );
						}
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '810', '1000' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		
		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('accion');
		$grid->label('Accion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));
		
		$grid->addField('codcli');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));
		
		$grid->addField('apellidos');
		$grid->label('Apellidos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('nombres');
		$grid->label('Nombres');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('cedula');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:9, maxlength: 9 }',
		));

		$grid->addField('relacion');
		$grid->label('Relacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));
		
		$grid->addField('derivado');
		$grid->label('Derivado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));

		$grid->addField('fechai');
		$grid->label('Fechai');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('sede');
		$grid->label('Sede');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('otros');
		$grid->label('Otros');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('genero');
		$grid->label('Genero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('nacionalidad');
		$grid->label('Nacionalidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('fechan');
		$grid->label('Fechan');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('edad');
		$grid->label('Edad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('edocivil');
		$grid->label('Edocivil');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('fijo');
		$grid->label('Fijo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('movil');
		$grid->label('Movil');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('email');
		$grid->label('Email');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('direccion');
		$grid->label('Direccion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('profesion');
		$grid->label('Profesion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('ocupacion');
		$grid->label('Ocupacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('arte');
		$grid->label('Arte');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('empresa');
		$grid->label('Empresa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('telefono');
		$grid->label('Telefono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('cargo');
		$grid->label('Cargo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('direclab');
		$grid->label('Direclab');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		
		$grid->setOnSelectRow('
		function(id){
			if (id){
				var msg = "";
				var ret = $(gridId1).jqGrid(\'getRowData\',id);
				var uve = " U. Venta "+ret.fecha2;
				if(ret.fecha2==""){
					uve = "";
				}

				$(gridId1).jqGrid("setCaption", ret.nombre+uve);
				$.ajax({
					url: "'.base_url().$this->url.'resumen/"+id,
					success: function(msg){
						msg += "<center><img src=\''.site_url($this->url.'vcard').'/'.'"+id+"\' alt=\'vCard\' height=\'130\' width=\'130\'></center>";
						$("#ladicional").html(msg);
					}
				});
				
				var url= "'.site_url('ventas/fotosclub/thumbnail').'/"+id;
				var sitio = "";
				var hhtml = "";
				
				hhtml = "<div style=\'text-align:center\'><img src=\'"+url+"\' width=\'180\' height=\'140\' ondblclick=\'verfotos()\' ><br>"+sitio+"</div><div id=\'textofoto\' style=\'text-align:center;\'></div>";
				$("#ladicional2").html(hhtml);
				
			}
		},
		afterInsertRow: function( rid, aData, rowe){
			if(aData.tipo=="0"){
				$(this).jqGrid( "setCell", rid, "cliente","", {color:"#FFFFFF", \'background-color\':"#AF1001" });
				$(this).jqGrid( "setCell", rid, "nombre", "", {color:"#FFFFFF", \'background-color\':"#AF1001" });
			}
		}',
		
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		/*
		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SCLICLUB','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SCLICLUB','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SCLICLUB','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SCLICLUB','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');*/

		$grid->setOndblClickRow('');
		$grid->setAdd(true);
		$grid->setEdit(true);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: scliclubadd, editfunc: scliclubedit, delfunc: scliclubdel, viewfunc: scliclubshow");

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}
	
	//Foto en miniatura
	function thumbnail($id){
		$dbid=$this->db->escape($id);
		$nombre=$this->datasis->dameval("SELECT nombre FROM clubfot WHERE socio_id=${dbid} ORDER BY principal DESC LIMIT 1");
		if(!empty($nombre)) $this->_creathum($nombre);
		//$this->mostrar($nombre);
		$this->mostrar('th_'.$nombre);
	}
	
	// Crea el Thumbnail
	function _creathum($nombre){
		$path=new Path();
		$path->setPath($_SERVER['DOCUMENT_ROOT']);
		$path->append($this->upload_path);
		$exten = substr(trim($nombre),-3);
		$vert  =true;//Para fijar el ancho
		$medida=300;
		$tm=$path->getPath().'/th_'.$nombre;
		$or=$path->getPath().'/'.$nombre;
		$a = "/home/carlos/Descargas/foto/".$nombre;
		//if (!file_exists($tm) && file_exists($or)){
			if ($exten == 'jpg')
				$image = imagecreatefromjpeg($tm);
			else
				$image = imagecreatefrompng($or);
			
			$oancho= imagesx($image);
			$oalto = imagesy($image);
			if($vert){
				$ancho=$medida;
				$alto  = round($ancho*$oalto/$oancho);
			}else{
				$alto = $medida;
				$ancho=round($alto*$oancho/$oalto);
			}
			$im = imagecreatetruecolor($ancho, $alto);
			imagecopyresampled($im, $image, 0, 0, 0, 0, $ancho, $alto, $oancho, $oalto);
			if ($exten == 'jpg')
				imagejpeg($im,$tm);
			else
				imagepng($im,$tm);
		//}
	}
	
	// Devuelve l foto como imagen
	function mostrar($nombre){
		//$nombre = substr(trim($nombre),-3);
		$path=new Path();
		$path->setPath($_SERVER['DOCUMENT_ROOT']);
		$path->append($this->upload_path);
		$path->append($nombre);
		
		$tipo =$this->datasis->traevalor('SINVIMG','Especifica el tipo de imagenes jpg o png');
		if(empty($tipo)) $tipo='jpg';
		
		if(!empty($nombre) && file_exists($path->getPath())){
			header('Content-type: image/'.$tipo);
			$data = file_get_contents($path->getPath());
		}else{
			header('Content-type: image/'.$tipo);
			$path=new Path();
			$path->setPath($_SERVER['DOCUMENT_ROOT']);
			$path->append($this->config->item('base_url'));
			$path->append('images/ndisp.jpg');
			$data = file_get_contents($path->getPath());
		}
		echo $data;
	}
	
	//******************************************************************
	//  Resumen rapido
	//
	function resumen() {
		$id = $this->uri->segment($this->uri->total_segments());
		$salida = $this->_resumen($id);
		echo $salida;
	}

	//******************************************************************
	//  Resumen rapido
	//
	function _resumen($id, $solicita=0){
		$id   = intval($id);
		$mSQL = "SELECT codcli FROM scliclub WHERE id=${id}";
		$cli  = $this->db->escape($this->datasis->dameval($mSQL));
		$mSQL = "SELECT id FROM scli WHERE cliente=${cli}";
		$id   = $this->datasis->dameval($mSQL);
		
		if($id <= 0){return false; }
		$row = $this->datasis->damereg("SELECT cliente, credito, formap, limite, tolera, maxtole, observa, tipo FROM scli WHERE id=${id}");
		if(empty($row)) return false;

		$cod_cli  = $row['cliente'];
		$credito  = $row['credito'];
		$formap   = $row['formap'];
		$limite   = floatval($row['limite']);
		$tolera   = floatval($row['tolera']);
		$maxtole  = floatval($row['maxtole']);
		$observa  = $row['observa'];
		$tipo     = $row['tipo'];

		$dbcod_cli = $this->db->escape($cod_cli);

		if($credito == 'S'){
			$mcredito = 'Activo';
		}elseif($credito == 'N'){
			$mcredito = '<span style=\'color:red\'>Suspendido</span>';
		}elseif($credito == 'A'){
			$mcredito = 'Variable';
		}else{
			$mcredito = 'Otro';
		}

		$saldo    = floatval($this->datasis->dameval("SELECT SUM(monto*IF(tipo_doc IN ('FC','ND','GI'),1,-1)) saldo FROM smov WHERE cod_cli=${dbcod_cli}"));
		$pedido   = floatval($this->datasis->dameval("SELECT SUM(totalg) saldo FROM pfac WHERE status NOT IN('C','B') AND cod_cli=${dbcod_cli}"));
		$pedidokg = floatval($this->datasis->dameval("SELECT SUM(peso)   saldo FROM pfac WHERE status NOT IN('C','B') AND cod_cli=${dbcod_cli}"));
		$pauto    = floatval($this->datasis->dameval("SELECT SUM(totalg) saldo FROM pfac WHERE status NOT IN('C','B') AND autoriza='S' AND cod_cli=${dbcod_cli}"));
		$backorder= floatval($this->datasis->dameval("SELECT SUM(IF(b.cana-b.entregado>0,b.cana-b.entregado,0)*b.preca*(1+(b.iva/100))) saldo FROM pfac AS a JOIN itpfac AS b ON a.numero=b.numa WHERE a.status='B' AND a.cod_cli=${dbcod_cli}"));

		$salida = '<style>@keyframes blink { to { background-color: yellow;} }</style>';
		$rutas = $this->datasis->dameval("SELECT GROUP_CONCAT(ruta) AS ruta FROM sclitrut WHERE cliente=${dbcod_cli}");
		if(!empty($rutas)){
			$trut='';
			$arrutas = explode(',',$rutas);
			foreach($arrutas as $rut){
				$trut.='<a href="#" onclick="$(\'#rutactual\').val(\''.addslashes($rut).'\');$(\'#verutas\').click();return false;">'.$rut.'</a> ';
			}
			$salida  .= '<table width="100%" cellspacing="0"><tr><td>Rutas: '.$trut.'</td></tr></table>';
		}

		$salida .= '<table width="100%" cellspacing="0">';
		$salida .= '<br><tr style="background-color:#5A788E; color:#FFFFFF; font-size:14px;font-weight:bold;"><td colspan="2" align="center">MOV. DEL CLIENTE</td></tr>'."\n";
		if($tipo == '0'){
			$salida .= '<tr style="background-color:#AF1001; color:#FFFFFF; font-size:14px;font-weight:bold;"><td colspan="2" align="center">CLIENTE INACTIVO</td></tr>'."\n";
		}

		if($tipo == 'S'){
			$salida .= "<tr style='background-color:#AAEEAA;'><td colspan='2' align='center'><b>Cr&eacute;dito ${mcredito}</b> (${cod_cli})</td></tr>\n";
		}else{
			$salida .= "<tr style='background-color:#CCCCBB;'><td colspan='2' align='center'><b>Cr&eacute;dito ${mcredito}</b> (${cod_cli})</td></tr>\n";
		}

		$salida .= "<tr style='background-color:#FFFFFF;'><td>L&iacute;mite     </td><td align='right'>".nformat($limite)."  </td></tr>\n";
		$salida .= "<tr style='background-color:#EEEEEE;'><td>Tolerancia        </td><td align='right'>${tolera}% <b>/</b> ${maxtole}%  </td></tr>\n";
		$salida .= "<tr style='background-color:#EEEEEE;'><td>Saldo Actual      </td><td align='right'>".nformat($saldo)."   </td></tr>\n";
		$salida .= "<tr style='background-color:#FBEC88;'><td>Cr&eacute;dito Disponible</td><td align='right'><b>".nformat($limite-$saldo)."</b></td></tr>\n";

		if($solicita > 0 ){
			if ($limite-$saldo >= $solicita)
				$salida .= "<tr style='background-color:#008000;color:#FFFFFF'><td>Tiene Disponible</td><td align='right' style='font-weight:bold;font-size:1.1em'>".nformat($limite-$saldo-$solicita)."</td></tr>\n";
			else
				$salida .= "<tr style='background-color:#FF0000;'><td>No tiene Disponibilidad</td><td align='right' style='font-weight:bold;font-size:1.1em'>".nformat($limite-$saldo-$solicita)."</td></tr>\n";
		}

		if($pedido <> 0){
			$salida .= "<tr style='background-color:#FFFFFF;'><td>Pedidos         </td><td align='right'>".nformat($pedido)."  </td></tr>\n";
			if($pedidokg>0){
				$salida .= "<tr style='background-color:#FFFFFF;'><td>Pedidos Kg.     </td><td align='right'>".nformat($pedidokg)."  </td></tr>\n";
			}

			$cssval = ($limite<$saldo+$pedido)? 'background-color: red; animation: blink 1s steps(2, start) infinite;':'background-color:#FAA78F;';
			$salida .= "<tr style='${cssval}'><td>Saldo - Pedidos </td><td align='right' style='font-weight:bold;font-size:1.1em'>".nformat($limite-$saldo-$pedido)."</td></tr>\n";
		}

		if($backorder>0){
			$salida .= "<tr style='background-color:#FFFFFF;'><td>Backorder         </td><td align='right'>".nformat($backorder)."  </td></tr>\n";
		}

		if($pauto <> 0){
			$salida .= "<tr style='background-color:#FFFFFF;'><td>Pedidos Autorizado</td><td align='right'>".nformat($pauto)."  </td></tr>\n";
			$salida .= "<tr style='background-color:#FAD78F;'><td>Saldo Disponible   </td><td align='right'>".nformat($limite-$saldo-$pauto)."  </td></tr>\n";
		}


		$salida .= "</table>\n";

		$mSQL="SELECT a.numero,a.totalg,DATE_FORMAT(a.fecha,'%d/%m/%Y') AS fecha,DATEDIFF(CURDATE(),a.fecha) AS dias
			FROM sfac AS a JOIN smov AS b ON a.numero=b.numero AND a.transac=b.transac
			WHERE b.monto>b.abonos AND b.tipo_doc='FC' AND b.cod_cli=${dbcod_cli}";
		$_query = $this->db->query($mSQL);
		if($_query->num_rows() > 0){
			$salida .= '<table>';
			foreach($_query->result() as $_row){
				$salida .= '<tr><td>'.$_row->numero.'</td><td>'.$_row->fecha.'-<b style="color:blue" title="D&iacute;as">'.$_row->dias.'</b></td><td style="text-align:right">'.nformat($_row->totalg).'</td></tr>';
			}
			$salida .= "</table>\n";
		}

		$meses=3;
		$fdesde = date('Ymd',mktime(0, 0, 0, date('n')-$meses,1));
		$fhasta = date('Ymd',mktime(0, 0, 0, date('n'), 0));
		$mSQL="SELECT DATE_FORMAT(fecha,'%m-%Y') AS fval,
			SUM(totals*(referen ='C')*IF(tipo_doc='D',-1,1)) AS cre,
			SUM(totals*(referen<>'C')*IF(tipo_doc='D',-1,1)) AS con
		FROM sfac
		WHERE fecha BETWEEN ${fdesde} AND ${fhasta} AND cod_cli=${dbcod_cli} AND tipo_doc<>'X' AND referen<>'P'
		GROUP BY fval";
		$_query = $this->db->query($mSQL);
		if($_query->num_rows() > 0){
			$salida .= '<table><tr><th colspan="3">&Uacute;ltimas ventas ('.$meses.' meses)</th></tr>';
			$salida .= '<tr style="font-size:0.9em"><td>Mes</td><td style="text-align:right">Cr&eacute;dito</td><td style="text-align:right">Contado</td></tr>';
			foreach($_query->result() as $_row){
				$salida .= '<tr><td>'.$_row->fval.'</td><td style="text-align:right">'.nformat($_row->cre).'</td><td style="text-align:right">'.nformat($_row->con).'</td></tr>';
			}
			$minfech = $this->datasis->dameval("SELECT MIN(fecha) AS v FROM sfac WHERE cod_cli=${dbcod_cli} AND tipo_doc='F'");
			if(!empty($minfech) && $minfech!='0000-00-00'){
				$salida .= '<tr><td colspan="3" style="text-align:center;font-size:0.9em">Primera compra: <b>'.dbdate_to_human($minfech).'</b></td></tr>';
			}
			$salida .= "</table>\n";
		}


		if(!empty($observa)){
			$salida .= "<br><b>Observaciones:</b><textarea cols='25' rows='4' readonly='readonly'>${observa}</textarea>\n";
		}

		// Agregar que tan buen pagador es colocando los dias 
		// 0-11 AZUL   12-20 amarillo 21-30 mostaza  31+ rojo
		// ultimo 3 meses por factura
		// 


		return $salida;
	}
	
	function vcard($id_socio){
		$dbid_socio = $this->db->escape($id_socio);
		$mSQL = "SELECT codcli FROM scliclub WHERE id=${dbid_socio}";
		$dbcodcli = $this->db->escape($this->datasis->dameval($mSQL));
		$mSQL = "SELECT id FROM scli WHERE cliente=${dbcodcli}";
		$dbid = $this->db->escape($this->datasis->dameval($mSQL));
		
		$scli=$this->datasis->damerow("SELECT id,cliente,contacto,nombre,telefono,telefon2,dire11 FROM scli WHERE id=$dbid");
		if(!empty($scli)){
			$this->load->library('Qr');
			$idclient=trim($scli['id']);
			$cliente =trim($scli['cliente']);
			$contacto=trim($scli['contacto']);
			$nombre  =trim($scli['nombre']);
			$telf1   =trim($scli['telefono']);
			$telf2   =trim($scli['telefon2']);
			$direc   =trim($scli['dire11']);
			if(!empty($contacto)){
				$empresa=$nombre;
				$nombre =$contacto;
			}else{
				$empresa='';
			}
			$text = "BEGIN:VCARD\n";
			$text.= "VERSION:2.1\n";
			$text.= "N:$nombre\n";
			$text.= "FN:$nombre\n";
			if(!empty($empresa)) $text.= "ORG:$empresa\n";
			//$text.= "TITLE:$cargo\n";
			if(!empty($telf1)) $text.= "TEL;WORK;VOICE:$telf1\n";
			if(!empty($telf2)) $text.= "TEL;WORK;VOICE:$telf2\n";
			$text.= "ADR;WORK:$direc\n";
			$text.= "END:VCARD";
			$this->qr->imgcode($text);
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('scliclub');

		$response   = $grid->getData('scliclub', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "??????";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM scliclub WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('scliclub', $data);
					echo "Registro Agregado";

					logusu('SCLICLUB',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM scliclub WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM scliclub WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE scliclub SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("scliclub", $data);
				logusu('SCLICLUB',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('scliclub', $data);
				logusu('SCLICLUB',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM scliclub WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM scliclub WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM scliclub WHERE id=$id ");
				logusu('SCLICLUB',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fechai").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechan").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechad").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechar").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'scliclub');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );

		$edit->accion = new inputField('N° ACCION: ','accion');
		$edit->accion->rule='trim|required';
		$edit->accion->style = 'font-size:14pt;height:30px;width:90%;color:#A52A2A;font-weight:bold;text-align:center;';
		$edit->accion->maxlength =5;
		$edit->accion->onchange = 'acciones();';
		
		$edit->carnet = new inputField('N° CARNET: ','carnet');
		$edit->carnet->rule='trim';
		$edit->carnet->style = 'font-size:14pt;height:30px;width:90%;color:#A52A2A;font-weight:bold;text-align:center;';
		$edit->carnet->maxlength =5;
		
		$edit->accion2 = new hiddenField('N° ACCION: ','accion2');
		$edit->accion2->rule='trim';
		$edit->accion2->style = 'width:5px;color:#A52A2A;font-weight:bold;text-align:center;';
		$edit->accion2->maxlength =5;
		
		$edit->origen = new dropdownField('ORIGEN', 'origen');
		$edit->origen->rule = 'trim';
		$edit->origen->option('','Seleccionar');
		$edit->origen->options('SELECT TRIM(accion) AS codigo, CONCAT(accion," ", nombres) nombre FROM scliclub WHERE relacion = "PROPIETARIO" AND tipo NOT IN("USUFRUCTO", "TRANSEUNTE", "FAMILIAR") AND status="A" ORDER BY nombre');
		$edit->origen->style = 'width:99%;';
		$edit->origen->onchange = 'origenes();';

		$edit->status = new dropdownField('STATUS', 'status');
		$edit->status->rule = 'trim|required';
		$edit->status->option('A','ACTIVO');
		$edit->status->option('I','INACT.');
		$edit->status->option('S','SANCION');
		$edit->status->option('R','RETIRADO');
		$edit->status->style = 'width:98%;text-align:center;';
		
		$edit->tipo = new dropdownField('TIPO', 'tipo');
		$edit->tipo->rule = 'trim|required';
		$edit->tipo->option('','Seleccionar');
		$edit->tipo->option('COMPRA','COMPRA');
		$edit->tipo->option('CESION','CESION');
		$edit->tipo->option('HERENCIA','HERENCIA');
		$edit->tipo->option('TRASPASO','TRASPASO');
		$edit->tipo->option('USUFRUCTO','USUFRUCTO');
		$edit->tipo->option('TRANSEUNTE','TRANSEUNTE');
		$edit->tipo->option('FAMILIAR','FAMILIAR');
		$edit->tipo->style = 'width:98%;';
		$edit->tipo->onchange = 'tipos();';
		
		$edit->relacion = new dropdownField('CONDICION', 'relacion');
		$edit->relacion->rule = 'trim|required';
		$edit->relacion->option('','Seleccionar');
		$edit->relacion->option('PROPIETARIO','PROPIETARIO');
		$edit->relacion->option('CONYUGUE','CONYUGUE');
		$edit->relacion->option('MADRE','MADRE');
		$edit->relacion->option('PADRE','PADRE');
		$edit->relacion->option('HIJO','HIJO');
		$edit->relacion->option('SUEGRO','SUEGRO');
		$edit->relacion->option('SUEGRA','SUEGRA');
		$edit->relacion->option('USUFRUCTO','USUFRUCTO');
		$edit->relacion->style = 'width:99%;text-align:center;';
		$edit->relacion->onchange = 'relaciones();';
		$edit->relacion->insertValue = 'PROPIETARIO';
		
		$edit->codcli = new inputField('CODIGO','codcli');
		$edit->codcli->rule='';
		$edit->codcli->style = 'width:90%;';
		$edit->codcli->maxlength =30;
		
		/*
		$edit->derivado = new dropdownField('DERIVADO', 'derivado');
		$edit->derivado->rule = 'trim';
		$edit->derivado->option('','Seleccionar');
		$edit->derivado->options('SELECT TRIM(accion) AS codigo, CONCAT(accion," ", nombres) nombre FROM scliclub WHERE paraderiv="S" ORDER BY nombre');
		$edit->derivado->style = 'width:99%;';
		$edit->derivado->onchange = 'derivados();';
		*/
		
		$edit->derivado = new inputField('DERIVADO','derivado');
		$edit->derivado->rule='trim';
		$edit->derivado->style = 'width:96%;';
		$edit->derivado->maxlength =40;
		$edit->derivado->autocomplete=false;
		$edit->derivado->onchange = 'derivados();';

		$edit->fechai = new dateonlyField('FECHA DE COMPRA','fechai', 'd/m/Y');
		$edit->fechai->rule='chfecha';
		$edit->fechai->calendar=false;
		$edit->fechai->style = 'width:98%;text-align:center;';
		$edit->fechai->maxlength =10;
		$edit->fechai->insertValue = date('Y-m-d');
		
		$edit->fechar = new dateonlyField('FECHA DE REGISTRO','fechar');
		$edit->fechar->rule='required';
		$edit->fechar->calendar=false;
		$edit->fechar->style = 'width:98%;text-align:center;';
		$edit->fechar->maxlength =10;
		$edit->fechar->insertValue = date('Y-m-d');
		
		$edit->fechad = new dateonlyField('FECHA DE DEFUNCION','fechad', 'd/m/Y');
		$edit->fechad->rule='chfecha';
		$edit->fechad->calendar=false;
		$edit->fechad->style = 'width:96%;text-align:center;';
		$edit->fechad->maxlength =10;

		$edit->sede = new dropdownField('SEDE', 'sede');
		$edit->sede->rule = 'trim|required';
		$edit->sede->option('','Seleccionar');
		$edit->sede->options('SELECT TRIM(codigo) AS codigo, CONCAT(codigo," ", entidad) nombre FROM estado ORDER BY nombre');
		$edit->sede->style = 'width:98%;';

		$edit->otros = new inputField('PERTENECE A OTROS CLUBES?','otros');
		$edit->otros->rule='';
		$edit->otros->style = 'width:94%;text-transform: uppercase;';
		$edit->otros->maxlength =100;
		
		$edit->apellidos = new inputField('APELLIDOS','apellidos');
		$edit->apellidos->rule='required';
		$edit->apellidos->style = 'width:98%;text-transform: uppercase;';
		$edit->apellidos->maxlength =30;

		$edit->nombres = new inputField('NOMBRES','nombres');
		$edit->nombres->rule='required';
		$edit->nombres->style = 'width:98%;text-transform: uppercase;';
		$edit->nombres->maxlength =30;

		$edit->cedula = new inputField('CEDULA','cedula');
		//$edit->cedula->rule='required';
		$edit->cedula->style = 'width:90%;text-transform: uppercase;';
		$edit->cedula->maxlength =9;
		$edit->cedula->onkeyup ='cedulas();';

		$edit->genero = new dropdownField('GENERO', 'genero');
		$edit->genero->rule = 'trim|required';
		$edit->genero->option('','Seleccionar');
		$edit->genero->option('M','MASCULINO');
		$edit->genero->option('F','FEMENINO');
		$edit->genero->style = 'width:98%;';
		
		$edit->nacionalidad = new dropdownField('NACIONALIDAD', 'nacionalidad');
		$edit->nacionalidad->rule = 'trim|required';
		$edit->nacionalidad->option('','Seleccionar');
		$edit->nacionalidad->option('ALEMANA','ALEMANA');
		$edit->nacionalidad->option('ARGENTINA','ARGENTINA');
		$edit->nacionalidad->option('CHILENA','CHILENA');
		$edit->nacionalidad->option('CHINA','CHINA');
		$edit->nacionalidad->option('COLOMBIANA','COLOMBIANA');
		$edit->nacionalidad->option('ESLOVENO','ESLOVENO');
		$edit->nacionalidad->option('ESPANOLA','ESPANOLA');
		$edit->nacionalidad->option('ESTADOUNIDENSE','ESTADOUNIDENSE');
		$edit->nacionalidad->option('GRIEGA','GRIEGA');
		$edit->nacionalidad->option('INGLESA','INGLESA');
		$edit->nacionalidad->option('ITALIANA','ITALIANA');
		$edit->nacionalidad->option('JAPONESA','JAPONESA');
		$edit->nacionalidad->option('LIBANESA','LIBANESA');
		$edit->nacionalidad->option('PERUANA','PERUANA');
		$edit->nacionalidad->option('PORTUGUESA','PORTUGUESA');
		$edit->nacionalidad->option('SIRIA','SIRIA');
		$edit->nacionalidad->option('VENEZOLANA','VENEZOLANA');
		
		$edit->nacionalidad->style = 'width:98%;';

		$edit->fechan = new DateonlyField('FECHA DE NACIMIENTO','fechan', 'd/m/Y');
		$edit->fechan->rule='required|chfecha';
		$edit->fechan->calendar=false;
		$edit->fechan->style = 'width:98%;text-align:center;width:60px;';
		$edit->fechan->maxlength =8;
		$edit->fechan->insertValue = date('Y-m-d');

		$edit->edad = new inputField('EDAD','edad');
		$edit->edad->rule='required|integer';
		$edit->edad->css_class='inputnum';
		$edit->edad->style = 'width:90px;text-align:center;width:20px;';
		$edit->edad->maxlength =4;
		$edit->edad->onclick = 'edades();';

		$edit->edocivil = new dropdownField('ESTADO CIVIL', 'edocivil');
		$edit->edocivil->rule = 'trim|required';
		$edit->edocivil->option('','Seleccionar');
		$edit->edocivil->option('1','SOLTERO');
		$edit->edocivil->option('2','CASADO');
		$edit->edocivil->option('3','DIVORCIADO');
		$edit->edocivil->option('4','CONCUBINATO');
		$edit->edocivil->option('5','U. ESTABLE');
		$edit->edocivil->option('6','VIUDO');
		$edit->edocivil->style = 'width:98%;';

		$edit->fijo = new inputField('TELEFONO FIJO','fijo');
		$edit->fijo->rule='required';
		$edit->fijo->style = 'width:96%;text-transform: uppercase;';
		$edit->fijo->maxlength =12;
		$edit->fijo->css_class='inputnum';

		$edit->movil = new inputField('TELEFONO MOVIL','movil');
		$edit->movil->rule='required';
		$edit->movil->style = 'width:98%;text-transform: uppercase;';
		$edit->movil->maxlength =12;
		$edit->movil->css_class='inputnum';

		$edit->email = new inputField('CORREO ELECTRONICO','email');
		$edit->email->rule='required';
		$edit->email->style = 'width:98%;text-transform: uppercase;';
		$edit->email->maxlength =50;

		$edit->direccion = new inputField('DIRECCION','direccion');
		$edit->direccion->rule='required';
		$edit->direccion->style = 'width:679px;text-transform: uppercase;';
		
		$edit->profesion = new dropdownField('PROFESION', 'profesion');
		$edit->profesion->rule = 'trim';
		$edit->profesion->option('','Seleccionar');
		$edit->profesion->options('SELECT TRIM(codigo) AS codigo, CONCAT(codigo," ", profesion) nombre FROM prof ORDER BY nombre');
		$edit->profesion->style = 'width:98%;';

		$edit->ocupacion = new inputField('OCUPACION','ocupacion');
		$edit->ocupacion->rule='';
		$edit->ocupacion->maxlength =30;
		$edit->ocupacion->style = 'text-transform: uppercase;width:98%;';
		
		$edit->deporte = new inputField('DEPORTE','deporte');
		$edit->deporte->rule='';
		$edit->deporte->maxlength =30;
		$edit->deporte->style = 'text-transform: uppercase;width:98%;';

		$edit->arte = new inputField('ARTE','arte');
		$edit->arte->rule='';
		$edit->arte->maxlength =100;
		$edit->arte->style = 'text-transform: uppercase;width:98%;';
		
		$edit->social = new inputField('SOCIAL','social');
		$edit->social->rule='';
		$edit->social->maxlength =100;
		$edit->social->style = 'text-transform: uppercase;width:96%;';
		
		$edit->idiomas = new inputField('IDIOMAS','idiomas');
		$edit->idiomas->rule='';
		$edit->idiomas->maxlength =100;
		$edit->idiomas->style = 'text-transform: uppercase;width:98%;';

		$edit->empresa = new inputField('EMPRESA O INSTITUCION','empresa');
		$edit->empresa->rows = 1;
		$edit->empresa->style = 'width:98%;text-transform: uppercase;';

		$edit->telefono = new inputField('TELEFONOS','telefono');
		$edit->telefono->rule='';
		$edit->telefono->style = 'width:98%;text-transform: uppercase;';
		$edit->telefono->maxlength =12;
		$edit->telefono->css_class='inputnum';

		$edit->cargo = new inputField('CARGO LABORAL','cargo');
		$edit->cargo->rule='';
		$edit->cargo->style = 'width:220px;text-transform: uppercase;width:98%;';
		$edit->cargo->maxlength =30;

		$edit->direclab = new inputField('DIRECCION LABORAL','direclab');
		$edit->direclab->rule='';
		$edit->direclab->style = ';text-transform: uppercase;width:99%;';
		
		/*
		$tipo = 'jpg';
		$edit->foto = new uploadField('foto', 'foto');
		$edit->foto->upload_path   = $this->upload_path;
		$edit->foto->allowed_types = $tipo;
		$edit->foto->delete_file   =false;
		$codigo = $edit->accion->newValue;
		$edit->foto->file_name = url_title($codigo).'_.'.$tipo;*/
		
		$edit->sangre = new dropdownField('TIPO DE SANGRE', 'sangre');
		$edit->sangre->rule = 'trim';
		$edit->sangre->option('','Seleccionar');
		$edit->sangre->option('A+','A+');
		$edit->sangre->option('A-','A-');
		$edit->sangre->option('B+','B+');
		$edit->sangre->option('B-','B-');
		$edit->sangre->option('AB+','AB+');
		$edit->sangre->option('AB-','AB-');
		$edit->sangre->option('O+','O+');
		$edit->sangre->option('O-','O-');
		$edit->sangre->style = 'width:98%;';
		
		$edit->alergias = new inputField('ALERGIAS','alergias');
		$edit->alergias->style = 'width:98%;text-transform: uppercase;';
		
		$edit->patologias = new inputField('PATOLOGIAS','patologias');
		$edit->patologias->style = 'width:98%;text-transform: uppercase;';
		
		$edit->medicamentos = new inputField('TOMA MEDICAMENTOS','medicamentos');
		$edit->medicamentos->style = 'width:98%;text-transform: uppercase;';
		
		$edit->destrezas = new inputField('DESTREZAS Y SERVICIOS','destrezas');
		$edit->destrezas->style = 'width:99%;text-transform: uppercase;';

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			//echo $edit->output;
			$conten['msj']	 = $edit->error_string;
			$conten['form']  =&  $edit;
			$data['content'] =  $this->load->view('view_scliclub', $conten, false);
		}
	}

	function _pre_insert($do){
		$dbaccion 	= $this->db->escape($do->get('accion'));
		$dbcedula 	= $this->db->escape($do->get('cedula'));
		$cedula 	= $do->get('cedula');
		$origen 	= $do->get('origen');
		$tipo 		= $do->get('tipo');
		$relacion 	= $do->get('relacion');
		$fechai 	= $do->get('fechai');
		$edad	 	= $do->get('edad');
		
		//Valida nro de accion duplicada
		$mSQL = "SELECT COUNT(*) FROM scliclub WHERE accion = ${dbaccion}";
		$cana = $this->datasis->dameval($mSQL);
		if($cana > 0){
			$do->error_message_ar['pre_ins']='El numero de accion ya se encuentra registrado';
			return false;
		}
		
		//Valida cedula para menores
		if($edad>9 && empty($cedula)){
			$do->error_message_ar['pre_ins']='El niño tiene edad para tener cedula, debe introducir la cedula';
			return false;
		}
		
		//Valida cedula duplicada
		$mSQL = "SELECT COUNT(*) FROM scliclub WHERE cedula = ${dbcedula}";
		$cana = $this->datasis->dameval($mSQL);
		if($cana > 0){
			$do->error_message_ar['pre_ins']='La cedula ya se encuentra registrada';
			return false;
		}
		
		//Fecha compra
		if($relacion=='PROPIETARIO' && empty($fechai)){
			$do->error_message_ar['pre_ins']='Debe ingresar una fecha de compra';
			return false;
		}
		
		//Valida formato de cedula
		if (preg_match("/((^[CVEJG][0-9]+[[:blank:]]*$)|(^[P][A-Z0-9]+[[:blank:]]*$))|(^[[:blank:]]*$)/", $cedula)>0){
			return true;
		}else {
			$do->error_message_ar['pre_ins']="El campo <b>Cedula</b> debe tener el siguiente formato V=Venezolano(a), E=Extranjero(a), G=Gobierno, P=Pasaporte, J=Juridico o C=Consejo Comunal. Como primer caracter seguido del n&uacute;mero de documento. Ej: V123456, J5555555, P56H454";
			return false;
		}
		
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}
	
	function eliminar(){
		$id   = $this->uri->segment($this->uri->total_segments());
		$dbid = intval($id);
		
		$mSQL 		= "SELECT codcli, accion FROM scliclub WHERE id=${dbid}";
		$rows		= $this->datasis->damerow($mSQL);
		$dbcodcli 	= $this->db->escape($rows['codcli']);
		$dbaccion 	= $this->db->escape($rows['accion']);
		
		//Valida que no tenga historial
		$mSQL	= "SELECT COUNT(*) FROM sfac WHERE cod_cli=${dbcodcli}";
		$cana	= $this->datasis->dameval($mSQL);
		if($cana > 0){
			$rt=array('status' => 'B', 'mensaje' => 'El socio tiene historial como cliente', 'pk' => null);
			echo json_encode($rt);
			return false;
		}
		
		//Valida que no tenga derivados
		$mSQL	= "SELECT COUNT(*) FROM scliclub WHERE derivado=${dbaccion}";
		$cana	= $this->datasis->dameval($mSQL);
		if($cana > 0){
			$rt=array('status' => 'B', 'mensaje' => 'El socio tiene derivados', 'pk' => null);
			echo json_encode($rt);
			return false;
		}
		
		//Valida que accion no este dada en comodato
		$mSQL	= "SELECT COUNT(*) FROM scliclub WHERE origen=${dbaccion}";
		$cana	= $this->datasis->dameval($mSQL);
		if($cana > 0){
			$rt=array('status' => 'B', 'mensaje' => 'La accion esta dada en comodato o en usufructo', 'pk' => null);
			echo json_encode($rt);
			return false;
		}
		
		//Elimina socio y cliente
		$mSQL = "DELETE FROM scliclub WHERE id=${dbid}";
		$this->db->query($mSQL);
		$mSQL = "DELETE FROM scli WHERE cliente=${dbcodcli}";
		$this->db->query($mSQL);
		
		$rt=array('status' =>'A', 'mensaje'=>'Socio Eliminado','pk' => null);
		echo json_encode($rt);
	}

	function _pre_delete($do){
		
	}

	function _post_insert($do){
		$id 			= $do->get('id');
		$dbid			= $this->db->escape($do->get('id'));
		$accion 		= $do->get('accion');
		$tipo 			= $do->get('tipo');
		$relacion		= $do->get('relacion');
		$fechai 		= $do->get('fechai');
		$sede 			= $do->get('sede');
		$otros 			= $do->get('otros');
		$apellidos 		= $do->get('apellidos');
		$nombres 		= $do->get('nombres');
		$cedula 		= $do->get('cedula');
		$genero 		= $do->get('genero');
		$nacionalidad 	= $do->get('nacionalidad');
		$fechan 		= $do->get('fechan');
		$edad 			= $do->get('edad');
		$edocivil 		= $do->get('edocivil');
		$fijo 			= $do->get('fijo');
		$movil 			= $do->get('movil');
		$email 			= $do->get('email');
		$direccion 		= $do->get('direccion');
		$profesion 		= $do->get('profesion');
		$ocupacion 		= $do->get('ocupacion');
		$arte 			= $do->get('arte');
		$empresa 		= $do->get('empresa');
		$telefono 		= $do->get('telefono');
		$direclab 		= $do->get('direclab');
		$derivado		= $do->get('derivado');
		$dbderivado 	= $this->db->escape($do->get('derivado'));
		$dbrelacion 	= $this->db->escape($do->get('relacion'));
		$relacion 		= $do->get('relacion');
		
		//Genera codigo de cliente
		$i=0;
		$encon=false;
		do{
			$codcli  = $this->datasis->numatri();
			$dbcodcli= $this->db->escape($codcli );
			$mSQL = "SELECT COUNT(*) AS cana FROM scli WHERE cliente=${dbcodcli}";
			$cana = intval($this->datasis->dameval($mSQL));
			if($cana==0){
				$encon = true;
				break;
			}
			$i++;
		} while ($i<100);
		
		//Crea el cliente en scli
		$data = array();
		$data['cliente'] 	= $codcli;
		$data['nombre'] 	= $nombres.' '.$apellidos;
		$data['formap'] 	= 0;
		$data['tipo'] 		= '1';
		$data['limite'] 	= 0;
		$data['dire11'] 	= $direccion;
		$data['ciudad'] 	= $sede;
		$data['telefono'] 	= $fijo;
		$data['telefon2'] 	= $movil;
		$data['pais'] 		= $nacionalidad;
		$data['email'] 		= $email;
		$data['rifci'] 		= $cedula;
		$data['tiva'] 		= 'C';
		$data['nomfis'] 	= $nombres.' '.$apellidos;
		$data['riffis'] 	= $cedula;
		$data['credito'] 	= 'S';
		
		$this->db->insert('scli', $data);
		
		//Asigna codigo de cliente en ficha de socio
		$mSQL = "UPDATE scliclub SET codcli = ${dbcodcli} WHERE id = ${dbid}";
		$this->db->query($mSQL);
		
		//Asigna status
		if($relacion!='PROPIETARIO'){
			$mSQL 		= "SELECT status FROM scliclub WHERE accion=${dbderivado}";
			$stpadre 	= $this->datasis->dameval($mSQL);
			
			$this->db->set('status', "$stpadre");
			$this->db->where('id', $id);
			$this->db->update('scliclub');
		}
		
		//Determina si es apto para derivado
		if($relacion=='PROPIETARIO'){
			$this->db->set('paraderiv', 'S');
			$this->db->where('id', $id);
			$this->db->update('scliclub');
		}
		
		//Llena origen caso usufructo
		if($relacion=='USUFRUCTO' && $tipo=='USUFRUCTO'){
			$this->db->set('origen', $derivado);
			$this->db->where('id', $id);
			$this->db->update('scliclub');
		}
		
		//Fecha compra si no es propietario
		if($relacion!='PROPIETARIO'){
			$mSQL	= "SELECT fechai FROM scliclub WHERE accion=${dbderivado}";
			$feipro = $this->datasis->dameval($mSQL);
			$this->db->set('fechai', $feipro);
			$this->db->where('id', $id);
			$this->db->update('scliclub');
		}
		
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		
	}
	
	//Cambia a asociado familiar
	function cambiofam(){
		$data		= array();
		$dbaccion 	= $this->db->escape($this->input->post('accion'));
		$accion 	= $this->input->post('accion');
		$cadena 	= substr($accion, 0, -1);
		$nuevo		= 'AF'.$cadena;
		$dbnuevo	= $this->db->escape($nuevo);
		$mSQL		= "UPDATE scliclub SET accion=${dbnuevo}, status='F', paraderiv='S', tipo='FAMILIAR' WHERE accion=${dbaccion}";
		if(!$this->db->simple_query($mSQL)){
			$data['msj']='E';
		}else{
			$data['msj']='A';
		}
		echo json_encode($data);
	}
	
	//Devuelve padre del socio
	function verpadre(){
		$data				= array();
		$dbaccion 			= $this->db->escape($this->input->post('accion'));
		$mSQL				= "SELECT accion, genero, cedula, apellidos, nombres FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'PADRE'";
		$sql				= $this->db->query($mSQL);
		$data['padre'] 		= $sql->result();
		
		echo json_encode($data);
	}
	
	//Devuelve madre del socio
	function vermadre(){
		$data				= array();
		$dbaccion 			= $this->db->escape($this->input->post('accion'));
		$mSQL				= "SELECT accion, genero, cedula, apellidos, nombres FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'MADRE'";
		$sql				= $this->db->query($mSQL);
		$data['madre'] 	= $sql->result();
		
		echo json_encode($data);
	}
	
	//Devuelve conyugue del socio
	function verconyugue(){
		$data				= array();
		$dbaccion 			= $this->db->escape($this->input->post('accion'));
		$mSQL				= "SELECT accion, genero, cedula, apellidos, nombres FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'CONYUGUE'";
		$sql				= $this->db->query($mSQL);
		$data['conyugue'] 	= $sql->result();
		
		echo json_encode($data);
	}
	
	//Devuelve hijos del socio
	function verhijos(){
		$data			= array();
		$dbaccion 		= $this->db->escape($this->input->post('accion'));
		$mSQL			= "SELECT accion, genero, cedula, apellidos, nombres, status, edad FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'HIJO'";
		$sql			= $this->db->query($mSQL);
		$data['hijos'] 	= $sql->result();
		
		echo json_encode($data);
	}

	//Devuelve suegro del socio
	function versuegro(){
		$data				= array();
		$dbaccion 			= $this->db->escape($this->input->post('accion'));
		$mSQL				= "SELECT accion, genero, cedula, apellidos, nombres FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'SUEGRO'";
		$sql				= $this->db->query($mSQL);
		$data['suegro'] 	= $sql->result();
		
		echo json_encode($data);
	}

	//Devuelve suegra del socio
	function versuegra(){
		$data				= array();
		$dbaccion 			= $this->db->escape($this->input->post('accion'));
		$mSQL				= "SELECT accion, genero, cedula, apellidos, nombres FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'SUEGRA'";
		$sql				= $this->db->query($mSQL);
		$data['suegra'] 	= $sql->result();
		
		echo json_encode($data);
	}
	
	//Devuelve accion para derivado
	function busca_accion(){
		$data				= array();
		$dbaccion 			= $this->db->escape($this->input->post('accion'));
		$relacion			= $this->input->post('relacion');
		$accion				= $this->input->post('accion');

		$data['madre'] 		= 0;
		$data['padre'] 		= 0;
		$data['pareja'] 	= 0;
		$data['suegro'] 	= 0;
		$data['suegra'] 	= 0;


		if($relacion=='HIJO'){
			$mSQL = "SELECT COUNT(*) FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'HIJO'";
			$cana = $this->datasis->dameval($mSQL);
			$cana = $cana+1;
		}

		if($relacion=='MADRE'){
			$mSQL		= "SELECT COUNT(*) FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'MADRE'";
			$canamadre	= $this->datasis->dameval($mSQL);
			$data['madre'] = $canamadre;
		}

		if($relacion=='PADRE'){
			$mSQL		= "SELECT COUNT(*) FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'PADRE'";
			$canapadre	= $this->datasis->dameval($mSQL);
			$data['padre'] = $canapadre;
		}

		if($relacion=='CONYUGUE'){
			$mSQL		= "SELECT COUNT(*) FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'CONYUGUE'";
			$canapareja	= $this->datasis->dameval($mSQL);
			$data['pareja'] = $canapareja;
		}
		
		if($relacion=='SUEGRO'){
			$mSQL		= "SELECT COUNT(*) FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'SUEGRO'";
			$canasuegro	= $this->datasis->dameval($mSQL);
			$data['suegro'] = $canasuegro;
		}
		
		if($relacion=='SUEGRA'){
			$mSQL		= "SELECT COUNT(*) FROM scliclub WHERE derivado=${dbaccion} AND relacion = 'SUEGRA'";
			$canasuegra	= $this->datasis->dameval($mSQL);
			$data['suegra'] = $canasuegra;
		}

		
		$mSQL				= "SELECT fechai FROM scliclub WHERE accion=${dbaccion}";
		$fechaisocio		= $this->datasis->dameval($mSQL);
		$mSQL				= "SELECT COUNT(*) FROM scliclub WHERE accion=${dbaccion}";
		$canapropi			= $this->datasis->dameval($mSQL);
		
		
		
		//$data['rowmadre'] 	= $sql->result();
		
		$fecha = "$fechaisocio";
		$fecha = str_replace("-", "/", $fecha); 
		$newDate = date("d/m/Y", strtotime($fecha)); 
		$data['fechai'] 	= $newDate;
		
		$data['canapropi'] 	= $canapropi;
		
		if($relacion == 'CONYUGUE'){
			$data['numero'] = $accion.'C';
		}
		
		if($relacion == 'MADRE'){
			$data['numero'] = $accion.'M';
		}
		
		if($relacion == 'PADRE'){
			$data['numero'] = $accion.'P';
		}
		
		if($relacion == 'HIJO'){
			$data['numero'] = $accion.'-'.$cana.'H';
		}
		
		if($relacion == 'USUFRUCTO'){
			$data['numero'] = 'U'.$accion;
		}

		if($relacion == 'SUEGRO'){
			$data['numero'] = $accion.'SO';
		}

		if($relacion == 'SUEGRA'){
			$data['numero'] = $accion.'SA';
		}
		
		$mSQL = "SELECT tipo, sede FROM scliclub WHERE accion = ${dbaccion}";
		$sql  = $this->datasis->damerow($mSQL);
		$data['tipo'] = $sql['tipo'];
		$data['sede'] = $sql['sede'];
		
		echo json_encode($data);
	}
	
	function edad(){
		$data		= array();
		$fechaing	= $this->input->post('fechaing');
		$fecha	 	= preg_replace("/(\d+)\D+(\d+)\D+(\d+)/","$3-$2-$1",$fechaing);
		$cumpleanos = new DateTime($fecha);
		$hoy 		= new DateTime();
		$annos 		= $hoy->diff($cumpleanos);
		$data['edad'] =  $annos->y;
		
		echo json_encode($data);
	}
	
	function setfoto(){
		//Graba en la tabla clubfut
		$archivo  	= $this->input->post('archivo');
		$dbaccion   = $this->db->escape($this->input->post('accion'));
		$mSQL 		= "SELECT COUNT(*) FROM clubfot WHERE accion=${dbaccion}";
		$existe		= $this->datasis->dameval($mSQL);
		if($existe==0){
			$mSQL = "INSERT INTO clubfot (accion, ruta)
					VALUES (${dbaccion}, './uploads/clubfotos/$archivo')";
		}else{
			$mSQL = "UPDATE clubfot SET ruta='./uploads/clubfotos/$archivo' WHERE accion=${dbaccion}";
		}
		$this->db->query($mSQL);
		
		//Copia la foto a la carpeta correcta
		$this->_setfotoprueba($archivo);
	}
	
	function buscafoto(){
		$data		= array();
		$dbaccion   = $this->db->escape($this->input->post('accion'));
		$mSQL 		= "SELECT COUNT(*) FROM clubfot WHERE codigo=${dbaccion}";
		$existe		= $this->datasis->dameval($mSQL);
		if($existe!=0){
			$mSQL   = "SELECT ruta FROM clubfot WHERE codigo=${dbaccion}";
			$foto   = $this->datasis->dameval($mSQL);
			$mSQL   = "SELECT nombre FROM clubfot WHERE codigo=${dbaccion}";
			$nombre = $this->datasis->dameval($mSQL);
			$data['foto'] = $foto.'/'.$nombre;
		}else{
			$foto = "0";
			$data['foto'] = $foto;
		}
		echo json_encode($data);
	}
	
	function _setfotoprueba($nombre){
		$path=new Path();
		$path->setPath($_SERVER['DOCUMENT_ROOT']);
		$path->append($this->upload_path);
		$exten = substr(trim($nombre),-3);
		$vert  =true;//Para fijar el ancho
		$medida=300;

		$tm=$path->getPath().'/th_'.$nombre;
		$or=$path->getPath().'/'.$nombre;
		$a = "/home/carlos/Descargas/foto/".$nombre;
		//if (!file_exists($tm) && file_exists($or)){
			if ($exten == 'jpg')
				$image = imagecreatefromjpeg($a);
			else
				$image = imagecreatefrompng($or);
			
			$oancho= imagesx($image);
			$oalto = imagesy($image);
			if($vert){
				$ancho=$medida;
				$alto  = round($ancho*$oalto/$oancho);
			}else{
				$alto = $medida;
				$ancho=round($alto*$oancho/$oalto);
			}
			$im = imagecreatetruecolor($ancho, $alto);
			imagecopyresampled($im, $image, 0, 0, 0, 0, $ancho, $alto, $oancho, $oalto);
			if ($exten == 'jpg')
				imagejpeg($im,$tm);
			else
				imagepng($im,$tm);
		//}
	}
	
	function traenombre(){
		$data		= array();
		$dbderivado	= $this->db->escape($this->input->post('derivado'));
		$mSQL		= "SELECT CONCAT(apellidos, ' ', nombres) AS nombre FROM scliclub WHERE accion=${dbderivado}";
		$data['nom']= $this->datasis->dameval($mSQL);
		echo json_encode($data);
	}

	function migra(){
		$mSQL	= "SELECT * FROM test.excel2";
		$sql	= $this->db->query($mSQL);
		$i		= 1;

		foreach($sql->result() as $row){
			$accion 	= trim($row->accion);
			$nombre 	= trim($row->nombre);
			$cedula		= trim($row->cedula);
			$tipo		= trim($row->tipo);
			$relacion	= trim($row->relacion);
			$fecha 		= trim($row->fecha);
			$edad 		= trim($row->edad);
			$genero 	= trim($row->genero);

			if($tipo=='Accionista'){
				$tipo = 'COMPRA';
			}elseif($tipo=='Beneficiario'){
				$tipo = 'COMPRA';
			}elseif($tipo=='Comodatario'){
				$tipo = 'USUFRUCTO';
			}elseif($tipo=='Contribuyente'){
				$tipo = 'FAMILIAR';
			}else{
				$tipo = 'OTRO';
			}

			if($relacion=='Accionista'){
				$relacion = 'PROPIETARIO';
			}elseif($relacion=='Comodatario'){
				$relacion = 'USUFRUCTO';
			}elseif($relacion=='Contribuyente'){
				$relacion = 'PROPIETARIO';
			}elseif($relacion=='Conyuge'){
				$relacion = 'CONYUGUE';
			}elseif($relacion=='Espos@'){
				$relacion = 'CONYUGUE';
			}elseif($relacion=='Esposa'){
				$relacion = 'CONYUGUE';
			}elseif($relacion=='GERENTE'){
				$relacion = 'PROPIETARIO';
			}elseif($relacion=='H'){
				$relacion = 'HIJO';
			}elseif($relacion=='Hij@'){
				$relacion = 'HIJO';
			}elseif($relacion=='Hija'){
				$relacion = 'HIJO';
			}elseif($relacion=='Hijo'){
				$relacion = 'HIJO';
			}elseif($relacion=='Invitado Fijo'){
				$relacion = 'PROPIETARIO';
			}elseif($relacion=='Madre'){
				$relacion = 'MADRE';
			}elseif($relacion=='N/A'){
				$relacion = 'USUFRUCTO';
			}elseif($relacion=='Niet@'){
				$relacion = 'HIJO';
			}elseif($relacion=='Padre'){
				$relacion = 'PADRE';
			}elseif($relacion=='Propietario'){
				$relacion = 'PROPIETARIO';
			}elseif($relacion=='Sobrin@'){
				$relacion = 'HIJO';
			}elseif($relacion=='Suegr@'){
				$relacion = 'SUEGRO';
			}elseif($relacion=='Suegra'){
				$relacion = 'SUEGRA';
			}elseif($relacion=='' || empty($relacion)){
				$relacion = 'PROPIETARIO';
			}else{
				$relacion = 'PROPIETARIO';
			}

			$cedula = 'V'.$cedula;

			$deri = '';
			if($relacion!='PROPIETARIO' && $relacion!='USUFRUCTO'){
				$mSQL = "SELECT accion FROM test.excel2 WHERE accion LIKE '%$accion%' AND (tipo='Accionista' OR tipo='Comodatario')";
				$deri = trim($this->datasis->dameval($mSQL));
			}

			$data = array();
			$data['accion'] 	= $accion;
			$data['nombres'] 	= $nombre;
			$data['cedula'] 	= $cedula;
			$data['tipo'] 		= $tipo;
			$data['relacion'] 	= $relacion;
			$data['fechan'] 	= $fecha;
			$data['edad'] 		= $edad;
			$data['genero'] 	= $genero;
			$data['derivado'] 	= $deri;
			if($relacion=='PROPIETARIO' || $relacion=='USUFRUCTO'){
				$cod_cli = str_pad($i, 5, '0', STR_PAD_LEFT);
				$data['codcli'] = trim($cod_cli);
			}

			$this->db->insert('scliclub', $data);

			//Crea cliente
			if($relacion=='PROPIETARIO' || $relacion=='USUFRUCTO'){
				$data = array();
				$data['cliente'] 	= trim($cod_cli);
				$data['nombre']		= $nombre.' '.'('.$accion.')';;
				$data['grupo']		= 'PROP';
				$data['gr_desc']	= 'SOCIO PROPIETARIO';
				$data['cuenta']		= '1.1.2.02.01';
				$data['canticipo']	= '2.1.2.05.01';
				$data['tipo']		= '1';
				$data['zona']		= '01';
				$data['estado']		= 5;
				$data['pais']		= 'VENEZUELA';
				$data['ciudad']		= 'BARINAS';
				$data['rifci']		= $cedula;
				$data['tiva']		= 'C';
				$data['nomfis']		= $nombre.' '.'('.$accion.')';;
				$data['sucursal']	= '01';
				$data['credito']	= 'N';
				$data['municipio']	= 0;
				$data['socclub']	= $accion;

				$this->db->insert('scli', $data);

				$i++;
			}
		}
	}

	function instalar(){
		$path = "./uploads/clubfotos/";
		if (!file_exists($path)) {
			mkdir($path, 0777, true);
		}
		
		if (!$this->db->table_exists('clubfot')) {
			$mSQL = "CREATE TABLE `clubfot` (
				`id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
				`socio_id` INT(10) UNSIGNED NOT NULL,
				`codigo` VARCHAR(15) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nombre` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`alto_px` SMALLINT(5) UNSIGNED NULL DEFAULT NULL,
				`ancho_px` SMALLINT(6) NULL DEFAULT NULL,
				`ruta` VARCHAR(100) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`comentario` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`principal` VARCHAR(3) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`md5sum` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `id` (`id`) USING BTREE,
				UNIQUE INDEX `foto` (`codigo`, `nombre`) USING BTREE,
				INDEX `id_2` (`id`, `codigo`) USING BTREE,
				INDEX `socio_id` (`socio_id`) USING BTREE)
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria
					";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('scliclub')) {
			$mSQL="CREATE TABLE `scliclub` (
			  `accion` char(10) NOT NULL DEFAULT '' COMMENT 'Nro de accion del socio',
			  `carnet` char(10) NOT NULL DEFAULT '' COMMENT 'Nro de carnet del socio',
			  `tipo` CHAR(20) NOT NULL DEFAULT 'COMPRA' COMMENT '1-Compra, 2-Cesion, 3-Herencia, 4-Traspaso, 5-Usufructo, 6-Transeunte, 7-Asociado Familiar',
			  `relacion` CHAR(20) NOT NULL DEFAULT 'SOCIO' COMMENT '1-Propietario, 2-Madre, 3-Padre, 4-Hijo',
			  `codcli` CHAR(5) NOT NULL DEFAULT '' COMMENT 'Codigo de cliente',
			  `derivado` CHAR(10) NOT NULL DEFAULT '' COMMENT 'Numero de accion derivado',
			  `paraderiv` CHAR(10) NOT NULL DEFAULT 'N' COMMENT '(S/N) apto para derivado',
			  `fechai` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de ingreso al club',
			  `fechar` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de registro al club',
			  `fechad` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de defuncion',
			  `sede` char(2) NOT NULL DEFAULT '12' COMMENT 'Estado de la sede a la que pertenece, sale da la tabla estado',
			  `origen` CHAR(8) NOT NULL DEFAULT '' COMMENT 'Numero de accion origen en caso usufructo',
			  `status` CHAR(1) NOT NULL DEFAULT 'A' COMMENT 'Status de la accion (A)activo, (U)dada usufructo',
			  `otros` char(100) NOT NULL DEFAULT 'N' COMMENT 'Pertenece a otros clubes (S)Si, (N)No',
			  `apellidos` char(30) NOT NULL DEFAULT '' COMMENT 'Apellidos del socio',
			  `nombres` char(30) NOT NULL DEFAULT '' COMMENT 'Nombres del socio',
			  `cedula` char(9) NOT NULL DEFAULT '' COMMENT 'Cedula del socio',
			  `genero` char(1) NOT NULL DEFAULT 'M' COMMENT '(M)Masculino, (F)Femenino',
			  `nacionalidad` char(20) NOT NULL DEFAULT 'VENEZOLANA' COMMENT 'Nacionalidad del socio',
			  `fechan` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de nacimiento',
			  `edad` tinyint(4) NOT NULL DEFAULT 0 COMMENT 'Edad del socio',
			  `edocivil` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1-Soltero, 2-Casado, 3-Divorciado, 4-Concubinato, 5-Union Estable',
			  `fijo` char(12) NOT NULL DEFAULT '' COMMENT 'Telefono fijo del socio',
			  `movil` char(12) NOT NULL DEFAULT '' COMMENT 'Telefono movil del socio',
			  `email` char(50) NOT NULL DEFAULT '' COMMENT 'Correo electronico del socio',
			  `direccion` text NOT NULL DEFAULT '' COMMENT 'Direccion de habitacion',
			  `profesion` char(8) NOT NULL DEFAULT '' COMMENT 'Profesion del socio, sale de la tabla prof',
			  `ocupacion` char(30) NOT NULL DEFAULT '' COMMENT 'Ocupacion del socio',
			  `deporte` CHAR(50) NOT NULL DEFAULT '' COMMENT 'Deporte que practica',
			  `arte` text NOT NULL DEFAULT '' COMMENT 'Disciplina artistica del socio',
			  `social` TEXT NOT NULL DEFAULT '' COMMENT 'Actividad social',
			  `idiomas` text NOT NULL DEFAULT '' COMMENT 'Idiomas hablasdos por el socio',
			  `empresa` text NOT NULL DEFAULT '' COMMENT 'Empresa o institucion donde labora el socio',
			  `telefono` char(12) NOT NULL DEFAULT '' COMMENT 'Telefono de trabajo',
			  `cargo` char(30) NOT NULL DEFAULT '' COMMENT 'Cargo que ocupa en la empresa',
			  `direclab` text NOT NULL DEFAULT '' COMMENT 'Direccion laboral',
			  `sangre` char(10) NOT NULL DEFAULT '' COMMENT 'Tipo de sangre',
			  `alergias` char(200) NOT NULL DEFAULT '' COMMENT 'Alergias a',
			  `patologias` char(200) NOT NULL DEFAULT '' COMMENT 'Patologias',
			  `medicamentos` char(200) NOT NULL DEFAULT '' COMMENT 'Medicamentos que toma',
			  `destrezas` char(200) NOT NULL DEFAULT '' COMMENT 'Destrezas del socio',
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `accion` (`accion`),
			  UNIQUE KEY `cedula` (`cedula`)
			) 
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		$campos=$this->db->list_fields('scli');
		if(!in_array('socclub', 	 $campos))$this->db->query('ALTER TABLE scli ADD COLUMN `socclub` char(20) NOT NULL DEFAULT "" COMMENT "Nro de accion del socio caso club"');

		$campos=$this->db->list_fields('scliclub');
		if(!in_array('carnet', 		 $campos))$this->db->query('ALTER TABLE scliclub ADD COLUMN `carnet` char(10) NOT NULL DEFAULT "" COMMENT "Nro de carnet del socio"');
		if(!in_array('sangre', 		 $campos))$this->db->query('ALTER TABLE scliclub ADD COLUMN `sangre` char(10) NOT NULL DEFAULT "" COMMENT "Tipo de sangre"');
		if(!in_array('alergias', 	 $campos))$this->db->query('ALTER TABLE scliclub ADD COLUMN `alergias` char(200) NOT NULL DEFAULT "" COMMENT "Alergias a"');
		if(!in_array('patologias', 	 $campos))$this->db->query('ALTER TABLE scliclub ADD COLUMN `patologias` char(200) NOT NULL DEFAULT "" COMMENT "Patologias"');
		if(!in_array('medicamentos', $campos))$this->db->query('ALTER TABLE scliclub ADD COLUMN `medicamentos` char(200) NOT NULL DEFAULT "" COMMENT "Medicamentos que toma"');
		if(!in_array('destrezas', 	 $campos))$this->db->query('ALTER TABLE scliclub ADD COLUMN `destrezas` char(200) NOT NULL DEFAULT "" COMMENT "Destrezas del socio"');
		
		//Modifica campo
		$this->db->query('ALTER TABLE tmenus MODIFY modulo VARCHAR(15) NULL DEFAULT NULL');

		//Funcion para fotos
		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE proteo='verfotos' AND modulo='SCLICLUBOTR' AND ejecutar LIKE 'SCLICLUBFOTO%'";
		$foto = $this->datasis->dameval($mSQL);
		if($foto==0){
			$data = array();
			$data['modulo'] 	= 'SCLICLUBOTR';
			$data['secu']		= 0;
			$data['titulo'] 	= 'verfotos';
			$data['mensaje'] 	= 'verfotos';
			$data['proteo']		= 'verfotos';
			$data['ejecutar']	=  'SCLICLUBFOTO()';
			
			$this->db->insert('tmenus', $data);
		}
	}
}

?>
