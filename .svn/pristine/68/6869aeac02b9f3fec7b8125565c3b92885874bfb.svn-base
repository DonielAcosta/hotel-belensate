<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Noper extends Controller {
	var $mModulo = 'NOPER';
	var $titp    = 'Solicitud de Permisos';
	var $tits    = 'Solicitud de permiso';
	var $url     = 'nomina/noper/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		//$this->datasis->modulo_nombre( 'NOPER', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'720','titulo'=>'Solicitud de permisos','mensaje'=>'Solicitud de permisos','panel'=>'SOLICITUDES','ejecutar'=>'nomina/noper','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		// Si no es empleado no le sale
		//$usuario = $this->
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
		$grid->wbotonadd(array("id"=>"imprimir",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Imp. Solicitud"));
		$grid->wbotonadd(array('id'=>'brazon',    'img'=>'images/checklist.png',   'alt' => 'Razon' ,    'label'=>'Razon'));

		if($this->datasis->sidapuede('NOPEROTR','bsupervisor%')){
			$grid->wbotonadd(array('id'=>'bsupervisor', 'img'=>'images/acuerdo.png',   'alt' => 'Supervisor' , 'label'=>'Aporb. Supervisor'));
		}

		if($this->datasis->sidapuede('NOPEROTR','baprobar%') || $this->datasis->sidapuede('NOPEROTR','brechazar%')){
			$grid->wbotonadd(array('id'=>'baprobar',  'img'=>'images/RedoGreen.png', 'alt' => 'Aprobar' ,  'label'=>'Aprobar'));
			$grid->wbotonadd(array('id'=>'brechazar', 'img'=>'images/RedoRed.png',   'alt' => 'Rechazar' , 'label'=>'Rechazar'));

		}


		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('NOPER', 'JQ');
		$param['otros']       = $this->datasis->otros('NOPER', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0 ){

		$this->datasis->creaentmenus( 'NOPEROTR', 'baprobar',   'Aprobar  solicitudes',  'Aprobar solicitudes de permiso' );
		$this->datasis->creaentmenus( 'NOPEROTR', 'bsupervisor','Aprueba  Supervisor',   'Aprobacion del supervisor inmediato' );
		$this->datasis->creaentmenus( 'NOPEROTR', 'brechazar',  'Rechazar solicitudes',  'Rechazar solicitudes de permiso' );

		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('noper', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'noper', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'noper', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('noper', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '380', '610' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';
		// IMPRIME LA RETENCION DE IVA
		$bodyscript .= '
		$("#imprimir").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				window.open(\''.site_url('formatos/ver/NOPER/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Por favor Seleccione una solicitud</h1>");
			}
		});';

		
		$bodyscript .= '
		$("#baprobar").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.supervisor == "A"){
					$.prompt("<h1>Aprobar Solicitud de Permiso "+ret.nombre+"</h1><b>Comentario :</b><br><textarea id=\'comenta\' name=\'comenta\' cols=\'50\'></textarea>",{
						buttons: { "Aceptar": true},
						submit: function(e,v,m,f){
							$.post("'.site_url($this->url.'aprobar').'",{mid: id, razon: f.comenta}, 
							function(data){
								alert("Solicitud Aprobada");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							});
						}
					});
				}else{
					alert("El supervisor inmediato no ha aprobado la solicitud");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione una solicitud1</h1>");
			}
		});
		';

		$bodyscript .= '
		$("#brechazar").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Rechazar Solicitud de Permiso "+ret.nombre+"</h1><b>Comentario :</b><br><textarea id=\'comenta\' name=\'comenta\' cols=\'50\'></textarea>",{
					buttons: { "Aceptar": true},
					submit: function(e,v,m,f){
						$.post("'.site_url($this->url.'rechazar').'",{mid: id, razon: f.comenta }, 
						function(data){
							alert("Solicitud rechazada");

						});
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una solicitud</h1>");
			}
		});
		';

		$bodyscript .= '
		$("#brazon").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Razon "+ret.nombre+"</h1><b>Comentario :</b><br><textarea id=\'comenta\' name=\'comenta\' cols=\'50\'></textarea>",{
					buttons: { "Aceptar": true},
					submit: function(e,v,m,f){
						$.post("'.site_url($this->url.'razon').'",{mid: id, razon: f.comenta }, 
						function(data){
							alert("Razon Ingresada");

						});
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una solicitud</h1>");
			}
		});
		';

		$bodyscript .= '
		$("#bsupervisor").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Aprobar Por Supervisor la solicitud de "+ret.nombre+"</h1>",{
					buttons: { "Aceptar": true},
					submit: function(e,v,m,f){
						$.post("'.site_url($this->url.'supervisor').'",{mid: id}, 
						function(data){
							alert("Solicitud Aprobada por supervisor");
							$("#newapi'.$grid0.'").trigger("reloadGrid");
						});
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una solicitud</h1>");
			}
		});
		';

		$bodyscript .= '
		$(function() {
			$("#bsupervisor").hide();
			$("#baprobar").hide();
			$("#brechazar").hide();
			
		});';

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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('supervisor');
		$grid->label('Supervisor');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'true'
		));

		$grid->addField('estatus');
		$grid->label('Estatus');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'true'
		));


		$grid->addField('tiposol');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('fsolicita');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('apellido');
		$grid->label('Apellido');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		
		$grid->addField('lugar');
		$grid->label('Lugar');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
		
		));



		$grid->addField('finicial');
		$grid->label('Fecha inicial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('ffinal');
		$grid->label('Fecha final');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hsalida');
		$grid->label('Hora de salida');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('hingreso');
		$grid->label('Hora de ingreso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('mot');
		$grid->label('Motivo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('hcita');
		$grid->label('Hora de la cita');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('anexo');
		$grid->label('Anexo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:300, maxlength: 300 }',
		));


		$grid->addField('faprob');
		$grid->label('Aprobacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('NOPER','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('NOPER','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('NOPER','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('NOPER','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setOnSelectRow('
			function(id){
				if(id){
					var ret = $(gridId1).jqGrid(\'getRowData\',id);
					
					if(ret.estatus=="" ){
						$("#bsupervisor").show();
						$("#baprobar").show();
						$("#brechazar").show();
						
					}else{
						$("#bsupervisor").hide();
						$("#baprobar").hide();
						$("#brechazar").hide();
						
					}
					
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				} 
			}
		');


		$grid->setBarOptions("addfunc: noperadd, editfunc: noperedit, delfunc: noperdel, viewfunc: nopershow");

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

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('noper');
		
		 $i = 0;
		 if ($mWHERE){
			foreach( $mWHERE as $meco ){
				if ($meco[1] == 'nombre') 
					$mWHERE[$i][1] = 'pers.nombre';
				elseif ($meco[1] == 'apellido') 
					$mWHERE[$i][1] = 'pers.apellido';
				else
					$mWHERE[$i][1] = 'noper.'.$meco[1];
				$i++;
			}
		}
		 
		//print_r($mWHERE);DIE();
		//$response   = $grid->getData('noper', array(array()), array(), false, $mWHERE, 'estatus,fsolicita','desc' );
		$response = $grid->getData('noper', array(array("table" => "pers", "join" => "noper.codigo=pers.codigo", "fields" => array("nombre","apellido"))), array(), false, $mWHERE, 'estatus,fsolicita','desc' );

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
				$check = $this->datasis->dameval("SELECT count(*) FROM noper WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('noper', $data);
					echo "Registro Agregado";

					logusu('NOPER',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM noper WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM noper WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE noper SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("noper", $data);
				logusu('NOPER',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('noper', $data);
				logusu('NOPER',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM noper WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM noper WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM noper WHERE id=$id ");
				logusu('NOPER',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$user   = $this->db->escape($this->session->userdata('usuario'));
		$codigo = $this->db->escape($this->datasis->dameval('SELECT a.codigo FROM pers a JOIN usuario b on CONCAT(a.nacional,a.cedula) = b.cedula WHERE b.us_codigo ='.$user));
		$numsol = $this->datasis->dameval("SELECT COUNT(*) FROM noper  WHERE fsolicita >= CONCAT(MID(CURDATE(),1,4), MID(CURDATE(),6,2), '01') AND fsolicita <= CONCAT(MID(CURDATE(),1,4), MID(CURDATE(),6,2), '31') AND codigo = ".$codigo);
		
		if($numsol >= 3){
			$query = $this->db->query("SELECT a.numero, a.fsolicita, a.mot as motivo, b.nombre, IF(a.estatus = 'A', 'Aprobada', IF(a.estatus = 'R', 'Rechazada', 'Sin aprobar aun')) estatus FROM noper a JOIN pers b on a.codigo = b.codigo WHERE a.fsolicita >= CONCAT(MID(CURDATE(),1,4), MID(CURDATE(),6,2), '01') AND a.fsolicita <= CONCAT(MID(CURDATE(),1,4), MID(CURDATE(),6,2), '31') AND a.codigo = ".$codigo." ORDER BY a.id desc LIMIT 3");
			$salida  = '<h4>No se pueden pedir mas de 3 solicitudes al mes</h4>';
			$salida .="
			<div style = 'margin:2px'>
			<table width='100%'>
				<tr>
					<td style='height:20px;text-align:center;font-size:16pt;background:#2067B5;color:white;'><strong>Ultimas Solicitudes</strong></td>
				</tr>
			</table>
			<div style= 'background: #f9f9f9'>
			<table width='100%' style='border: 1px solid #dcdcdc;'>
				
				<tr>
					<th style = 'text-align: center; font-size: 12px;'>Numero</th>
					<th style = 'text-align: center; font-size: 12px;'>Estatus</th>
					<th style = 'text-align: center; font-size: 12px;'>Nombre</th>
					<th style = 'text-align: center; font-size: 12px;'>Fecha</th>
					<th style = 'text-align: center; font-size: 12px;'>Motivo</th>
					
				</tr>";
				
			if ($query->num_rows() > 0) {
				foreach( $query->result_array() as  $row ) {
					$salida .= "<tr>";
					$salida .= "<td style = 'font-size:10px;'>".$row['numero'].    "</td>";
					$salida .= "<td style = 'font-size:10px;'>".$row['estatus'].   "</td>";
					$salida .= "<td style = 'font-size:10px;'>".$row['nombre'].    "</td>";
					$salida .= "<td style = 'font-size:10px;'>".$row['fsolicita']. "</td>";
					$salida .= "<td style = 'font-size:10px;'>".$row['motivo'].     "</td>";
					$salida .= "</tr>";
				}
				$salida .= "</table>
				</div>
				</div>";
			echo $salida;
			return; 
		}
	}
		
		$this->rapyd->load('dataedit');
		// Para cuando es el usuario y trabajador
		$usu = $this->input->post('usu');
		if (empty($usu)) $usu = 0;

		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#finicial").datepicker({dateFormat:"dd/mm/yy"});
			$("#ffinal").datepicker({dateFormat:"dd/mm/yy"});
			$("#fsolicita").datepicker({dateFormat:"dd/mm/yy"});
			$("#faprob").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		';


		$script .= '
			$("#codigo").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscapers').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#nombre").val("");
									$("#nombre_val").text("");
								}else{
									$.each(data,
										function(i, val){
											sugiere.push( val );
										}
									);
								}
								add(sugiere);
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#codigo").attr("readonly", "readonly");

					$("#nombre").val(ui.item.nombre);
					$("#nombre_val").text(ui.item.nombre);

					setTimeout(function() {  $("#codigo").removeAttr("readonly"); }, 1500);
				}
			});
		';

		$script .= '
		});';

		$edit = new DataEdit('', 'noper');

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

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->readonly=true;
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;
		
		$edit->lugar = new textareaField('Lugar','lugar');
		$edit->lugar->rule='required';
		$edit->lugar->cols =85;
		$edit->lugar->rows =1;

		if (!empty($pers)){
			$edit->codigo = new inputField('Trabajador','codigo');
			$edit->codigo->size = 12;
			$edit->codigo->readonly=true;
			$edit->codigo->mode='autohide';
			$edit->codigo->maxlength=15;
			//$edit->codigo->insertValue = $pers['codigo'];
			$edit->codigo->rule='callback_chexiste';
	
			$edit->nombre =  new inputField('Nombre', 'nombre');
			$edit->nombre->size =40;
			$edit->nombre->insertValue = $pers['nombre'].' '.$pers['apellido'];
			$edit->nombre->maxlength=30;
			$edit->nombre->type='inputhidden';
			$edit->nombre->readonly=true;
		} else {
			$edit->codigo = new inputField('Trabajador','codigo');
			$edit->codigo->readonly=true;
			$edit->codigo->size = 12;
			$edit->codigo->mode='autohide';
			$edit->codigo->maxlength=15;
			$edit->codigo->rule='callback_chexiste';
	
			$edit->nombre =  new inputField('Nombre', 'nombre');
			$edit->nombre->size =40;
			$edit->nombre->maxlength=30;
			$edit->nombre->type='inputhidden';
		}

		$edit->tiposol = new dropdownField("Tipo de solicitud", "tiposol");
		$edit->tiposol->option("P",'Permiso');
		$edit->tiposol->option("A",'Ausencia');
		$edit->tiposol->style = 'width:100px';
		
		$edit->totald = new inputField('Horas','totald');
		$edit->totald->rule='required';
		$edit->totald->size =10;
		$edit->totald->maxlength =8;
		
		//$edit->estatus = new checkboxField("Aprobado", "estatus", "S","N");
		
		$edit->tipomot = new radiogroupField('Motivo de la solicitud','tipomot', array('M' => 'Medico', 'O' => 'Otro'));
		$edit->tipomot->rule = 'required';		
		
		$edit->finicial = new dateonlyField('Fecha','finicial');
		$edit->finicial->rule='chfecha';
		$edit->finicial->rule = 'required';
		$edit->finicial->insertValue = date('Y-m-d');
		$edit->finicial->calendar=false;
		$edit->finicial->size =10;
		$edit->finicial->maxlength =8;

		$edit->ffinal = new dateonlyField('Fecha','ffinal');
		$edit->ffinal->insertValue = date('Y-m-d');
		$edit->ffinal->rule='chfecha';
		$edit->ffinal->rule = 'required';
		$edit->ffinal->calendar=false;
		$edit->ffinal->size =10;
		$edit->ffinal->maxlength =8;

		$edit->hsalida = new inputField('Hora','hsalida');
		$edit->hsalida->rule='required';
		$edit->hsalida->size =10;
		$edit->hsalida->maxlength =8;
		$edit->hsalida->style = 'width:40px';

		$edit->hingreso = new inputField('Hora','hingreso');
		$edit->hingreso->rule='required';
		$edit->hingreso->size =10;
		$edit->hingreso->maxlength =8;
		$edit->hingreso->style = 'width:40px';

		$edit->mot = new textareaField('Descripcion del motivo','mot');
		$edit->mot->rule='required';
		$edit->mot->col =70;
		$edit->mot->rows =3;

		$edit->razon = new textareaField('Razon','razon');
		//$edit->razon->rule='required';
		$edit->razon->col =70;
		$edit->razon->rows =3;

		$edit->hcita = new inputField('Hora de la cita','hcita');
		$edit->hcita->rule='';
		$edit->hcita->size =10;
		$edit->hcita->maxlength =8;

		/*$edit->anexo = new textareaField('Soportes Anexo','anexo');
		$edit->anexo->rule='';
		$edit->anexo->col =1;
		$edit->anexo->rows =2;*/

		$edit->fsolicita = new dateonlyField('Fecha de solicitud','fsolicita');
		$edit->fsolicita->insertValue = date('Y-m-d');
		$edit->fsolicita->readonly=true;
		//$edit->fsolicita->rule='';
		$edit->fsolicita->size =10;
		$edit->fsolicita->maxlength =8;

		$edit->usuario   = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		/*$edit->faprob = new inputField('Fecha de aprobacion','faprob');
		$edit->faprob->rule='required';
		$edit->faprob->size =10;
		$edit->faprob->maxlength =8;*/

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
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_noper', $conten, false);
		}
	}

	function aprobar(){
		$id      = $this->input->post('mid');
		$razon   = $this->db->escape($this->input->post('razon'));
		$numero  = $this->datasis->dameval('SELECT numero FROM noper WHERE id='.$id);
		$super   = $this->datasis->dameval('SELECT supervisor FROM noper WHERE numero ='.$numero);
		
		if($super == 'A'){
			echo $super;
			$this->db->query('UPDATE noper SET estatus = "A", faprob = curdate(), anexo = '.$razon. ' WHERE numero ='.$numero);
		}else{
			echo 'El supervisor inmediato no ha aprobado la solicitud';
		}
	}

	function supervisor(){
		$id      = $this->input->post('mid');
		$numero  = $this->datasis->dameval('SELECT numero FROM noper WHERE id='.$id);
		$usuario = $this->db->escape($this->session->userdata('usuario'));

		$this->db->query('UPDATE noper SET supervisor = "A", super = '.$usuario.' WHERE numero ='.$numero);
	}

	function rechazar(){
		$id      = $this->input->post('mid');
		$razon   = $this->db->escape($this->input->post('razon'));
		$numero  = $this->datasis->dameval('SELECT numero FROM noper WHERE id='.$id);
		//$usuario = $this->db->escape($this->session->userdata('usuario'));

		$this->db->query('UPDATE noper SET estatus = "R", faprob = curdate(), anexo = '.$razon. ' WHERE numero ='.$numero);
	}

	function razon(){
		$id      = $this->input->post('mid');
		$razon   = $this->db->escape($this->input->post('razon'));
		$numero  = $this->datasis->dameval('SELECT numero FROM noper WHERE id='.$id);
		//$usuario = $this->db->escape($this->session->userdata('usuario'));

		$this->db->query('UPDATE noper SET razon = '.$razon. ' WHERE numero ='.$numero);
	}

	//******************************************************************
	// Genera la lista de permisos
	function lista(){

		if($this->datasis->sidapuede('NOPEROTR','baprobar%') || $this->datasis->sidapuede('NOPEROTR','brechazar%') || $this->datasis->sidapuede('NOPEROTR','bsupervisor%')){
			$salida = '';

			if($this->db->table_exists('noper')){
				$mSQL = "SELECT a.estatus, a.numero, a.lugar, b.nombre, a.fsolicita, 'P' as tsol FROM noper a JOIN pers b ON a.codigo = b.codigo WHERE a.estatus IS NULL ORDER BY numero DESC LIMIT 10";
				$query = $this->db->query($mSQL);
				$saldo = 0;
				if($query->num_rows() > 0){
					$salida .= '<table width=\'100%\'>';
					$i = 1;
					foreach ($query->result_array() as $row){
						if ( $i == 0){
							$salida .= '<tr>';
							$i=1;
						}else{
							$salida .= '<tr style="background:#DDDDDD;">';
							$i=0;
						}
						$salida .= '<td>'.$row['tsol'].   '</td>';
						$salida .= '<td>'.$row['numero'].   '</td>';
						$salida .= '<td>'.$row['nombre'].   '</td>';
						//$salida .= '<td>'.$row['lugar'].'</td>';
						$salida .= '<td>'.$row['fsolicita'].   '</td>';
						$salida .= '</tr>';
						
					}
					$salida .= '</table>';
				}
				$query->free_result();
			}

			if($this->db->table_exists('solivaca')){
				$mSQL = "SELECT a.estatus, a.numero, b.nombre, a.fsolicita, 'V' as tsol FROM solivaca a JOIN pers b ON a.codigo = b.codigo WHERE a.estatus IS NULL ORDER BY numero DESC LIMIT 10";
				$query = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					$salida .= '<table width=\'100%\'>';
					$i = 1;
					foreach ($query->result_array() as $row){
						if ( $i == 0){
							$salida .= '<tr>';
							$i=1;
						}else{
							$salida .= '<tr style="background:#DDDDDD;">';
							$i=0;
						}
						$salida .= '<td>'.$row['tsol'].   '</td>';
						$salida .= '<td>'.$row['numero'].   '</td>';
						$salida .= '<td>'.$row['nombre'].   '</td>';
						$salida .= '<td>'.$row['fsolicita'].   '</td>';
						$salida .= '</tr>';
						
					}
					$salida .= '</table>';
				}
				$query->free_result();
			}

			if($this->db->table_exists('soliclini')){
				$mSQL = "SELECT a.estatus, a.numero, a.nombre, DATE(a.estampa) fsolicita, 'M' as tsol FROM soliclini a WHERE a.estatus = 'N' ORDER BY id DESC LIMIT 10";
				$query = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					$salida .= '<table width=\'100%\'>';
					$i = 1;
					foreach ($query->result_array() as $row){
						if ( $i == 0){
							$salida .= '<tr>';
							$i=1;
						}else{
							$salida .= '<tr style="background:#DDDDDD;">';
							$i=0;
						}
						$salida .= '<td>'.$row['tsol'].   '</td>';
						$salida .= '<td>'.$row['numero'].   '</td>';
						$salida .= '<td>'.$row['nombre'].   '</td>';
						$salida .= '<td>'.$row['fsolicita'].   '</td>';
						$salida .= '</tr>';
						
					}
					$salida .= '</table>';
				}
				$query->free_result();
			}
			echo $salida;
		}else{
			echo "No tiene permisos suficientes";
		}
	}

	//******************************************************************
	// Estatus de solicitudes
	function estatus(){
		$solicitudes = '';
		$usuario = $this->db->escape($this->secu->usuario());
		$mSQL = "SELECT * FROM noper WHERE estatus = '' ORDER BY id DESC LIMIT 15";
		$query = $this->db->query($mSQL);
		if ( $query->num_rows() > 0 ) {
			foreach( $query->result() as $row ) {
				$solicitudes = "<div class='msgln'>(".$row->numero.") <b>".$row->usuario."</b>:<br></div>\n".$solicitudes;
			}
		}
		echo strlen($solicitudes);
	}

	function check(){
		$user   = $this->db->escape($this->session->userdata('usuario'));
		$codigo = $this->datasis->dameval('SELECT a.codigo FROM pers a JOIN usuario b on CONCAT(a.nacional,a.cedula) = b.cedula WHERE b.us_codigo ='.$user);
		$numsol = $this->datasis->dameval("SELECT COUNT(*) FROM noper  WHERE fsolicita >= solicita >= CONCAT(MID(CURDATE(),1,4), MID(CURDATE(),6,2), '01') AND fsolicita <= CONCAT(MID(CURDATE(),1,4), MID(CURDATE(),6,2), '31') AND codigo = ".$codigo);

		if($numsol >= 3){
			echo 'Ya ha pedido 3 solicitudes este mes';
		}
	}


	function _pre_insert($do){
		$numero   = $this->datasis->fprox_numero('nnoper');
		$user     = $this->db->escape($this->session->userdata('usuario'));
		$codigo   = $this->datasis->dameval('SELECT a.codigo FROM pers a JOIN usuario b on CONCAT(a.nacional,a.cedula) = b.cedula WHERE b.us_codigo ='.$user);

		$do->set('codigo',$codigo);
		$do->set('numero',$numero);
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return true;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	function instalar(){
		if (!$this->db->table_exists('noper')) {
			$mSQL="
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
				hsalida   TIME           NULL DEFAULT '00:00:00',
				totald    VARCHAR(10)    NULL DEFAULT '0',
				hingreso  TIME           NULL DEFAULT '00:00:00',
				mot       VARCHAR(200)   NULL DEFAULT NULL,
				hcita     TIME           NULL DEFAULT '00:00:00',
				anexo     VARCHAR(300)   NULL DEFAULT NULL,
				fsolicita DATE           NULL DEFAULT NULL,
				faprob    DATE           NULL DEFAULT NULL,
				usuario   CHAR(10)       NULL DEFAULT NULL,
				estampa   DATE           NULL DEFAULT NULL,
				fllegadar DATE           NULL DEFAULT NULL,
				hllegadar VARCHAR(10)    NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('noper');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
