<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Plancir extends Controller {
	var $mModulo = 'PLANCIR';
	var $titp    = 'Plan Quirurgico';
	var $tits    = 'Plan Quirurgico';
	var $url     = 'medico/plancir/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PLANCIR', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 1024, 768, substr($this->url,0,-1) );
		//redirect($this->url.'jqdatag');
		redirect($this->url.'cale');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function cale( $fecha = '0'){
		// La semana
		$hoy  = $this->datasis->dameval('SELECT curdate()');
		$dhoy = $hoy;
		if ( $fecha != '0' )
			$hoy = $fecha;

		$ayer = Date('Y-m-d', strtotime($hoy.'- 1 days'));

		$dsem = array('Domingo', 'Lunes','Martes','Miercoles','Jueves','Viernes','Sabado');

		$dias = array(
			$hoy, 
			Date('Y-m-d', strtotime($hoy.'+ 1 days')),
			Date('Y-m-d', strtotime($hoy.'+ 2 days')),
			Date('Y-m-d', strtotime($hoy.'+ 3 days')),
			Date('Y-m-d', strtotime($hoy.'+ 4 days')),
			Date('Y-m-d', strtotime($hoy.'+ 5 days')),
			Date('Y-m-d', strtotime($hoy.'+ 6 days'))
		);

		$hora = array('08AM','09AM','10AM','11AM','12AM','01PM','02PM','03PM','04PM','05PM','06PM','07PM','08PM');

		$tabla  = '<table width="100%" style="border-collapse: collapse;">'."\n";
		$tabla .= '<tr><td valign="top">';
		
		$tabla .= '<table width="100%">';
		$tabla .= '<tr><td><a href="#" id="prox"   title="Avanzar">'.img(array('src'=>'images/arrow_right.png', 'width'=>'30')).'</a></td></tr>';
		$tabla .= '<tr><td><a href="#" id="hoy"    title="Hoy">'.img(array('src'=>'images/circulogris.png',  'width'=>'30')).'</a></td></tr>';
		$tabla .= '<tr><td><a href="#" id="ante"   title="Retroceder">'.img(array('src'=>'images/arrow_left.png',  'width'=>'30')).'</a></td></tr>';
		$tabla .= '<tr><td><a href="#" id="agrega" title="Agregar">'.img('images/agrega4.png').'</a></td></tr>';
		$tabla .= '</table>';
		
		$tabla .= '</td><td>'."\n";
		$tabla .= '<table width="100%" style="border-collapse: collapse;">'."\n";
		$tabla .= '<thead>'."\n".'<tr style="border-top: 1px solid black;background:#E5E5E5;">'."\n";
		$tabla .= '<th style="background:#C5C5F5;">&nbsp;</th>'."\n";

		foreach ( $dias AS $mm ){
			$estilo  = alternator("background:#E5E5E5;","background:#E5E505;");
			$tabla .= '<th style="'.$estilo.'">'.$dsem[date('w',strtotime($mm))].'</th>'."\n";
		}
		$tabla .= '</tr>'."\n";

		alternator();

		$tabla .= '<tr style="border-bottom: 1px solid black;background:#C5C5F5;">'."\n";
		$tabla .= '<th>HORA</th>'."\n";
		foreach ( $dias AS $mm ){ 
			$estilo  = alternator("background:#E5E5E5;","background:#E5E505;");
			$tabla .= '<th style="'.$estilo.'">'.dbdate_to_human($mm).'</th>'."\n";
		}
		$tabla .= '</tr></thead><tbody>'."\n";

		$estilo  = alternator();
		foreach ( $hora AS $mm ){
			$i = alternator(true, false);
			if ( $i){
				$estilo  = "background:#C5C5F5;";
				$estilo1 = 'style="vertical-align:top;border-right:1px solid #A9A9A9;background:#E5E5FF;"';
			} else {
				$estilo  = "background:#C5C5F5;";
				$estilo1 = 'style="vertical-align:top;border-right:1px solid #A9A9A9;"';
			}
			$tabla .= '<tr style="height:50px;border-bottom:1px solid #A9A9A9;">';
			$tabla .= '<td style="text-align:center;font-weight:bold;'.$estilo.'">'.$mm.'</td>';

			for ( $i = 0; $i < 7; $i++ ){
				$mSQL = "
				SELECT a.*, b.nombre, c.descrip 
				FROM plancir a 
				JOIN spre    b ON a.presup = b.numero
				JOIN sinv    c ON b.titulo = c.codigo				
				WHERE a.fecha='".$dias[$i]."' AND MID(a.hora,1,2)='".substr($mm,0,2)."' AND MID(a.hora,6,2)='".substr($mm,2,2)."' ORDER BY a.hora";
				$tabla .= '<td '.$estilo1.'><div id="'.$dias[$i].$mm.'">';
				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					$tabla .= '<table style="height:100%;width:100%;border-collapse: collapse;">';
					foreach ($query->result() as $row){
						$tabla .= '<tr><td style="color:#119A37;"><div class="horas" onclick="muestra('.$row->id.')" title="Hora '.$row->hora.'">'.substr($row->hora,3,2).'</div></td>';
						$tabla .= '<td><div class="horas" title="Paciente: '.$row->nombre.' Procedimeinto: '.$row->descrip.'" ondblclick="modifica('.$row->id.')">'.str_pad($row->historia,8,'0',STR_PAD_LEFT).'</div></td>';
						$tabla .= '<td><a href="#" id="prox" onclick="borrar('.$row->id.')" title="Borrar">'.img(array('src'=>'images/delete.png', 'width'=>'13')).'</a></td></tr>';
					}
					$tabla .= '</table>';
				} else {
					//$tabla .= $mSQL; //$row->historia;
				}
				$tabla .= '</div></td>';
			}
			$tabla .= '</tr>'."\n";

		}

		$tabla .= '</tbody></table></td></tr></table>'."\n";
		$script = '
		$(document).ready(function() {
			var xurl="'.site_url('medico/plancir/dataedit').'";
			var xestatus="";
			$("#prox").click( function(){
				window.location.href = "'.site_url($this->url.'cale/'.$dias[1]).'";
			})
		';

		$script .= '
			$("#ante").click( function(){
				window.location.href = "'.site_url($this->url.'cale/'.$ayer).'";
			})
		';

		$script .= '
			$("#hoy").click( function(){
				window.location.href = "'.site_url($this->url.'cale/'.$dhoy).'";
			})
		';

		$script .= '
		$("#agrega").click( function(){
			xestatus = "add";
			$.post(xurl+"/create",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		});
		';


		$script .= '
		$("#fedita").dialog({
			autoOpen: false, height: 450, width: 590, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									$( "#fedita" ).dialog( "close" );
									location.reload();
									return true;
								} else {
									alert(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					})
				},
				"Cancelar": function() {
					$("#fedita").html("");
					$("#fedita").dialog( "close" );
				}
			},
			close: function() {
				$("#fedita").html("");
			}
		});

		$("#fshow").dialog({autoOpen: false, height: 340, width: 490, modal: true});

		})';

		$script .= '
		function modifica(historia){
			var xurl="'.site_url('medico/plancir/dataedit').'";
			var xestatus = "edit";
			$.post(xurl+"/modify/"+historia,
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		}
		';

		$script .= '
		function borrar(historia){
			var xurl="'.site_url('medico/plancir/dataedit').'";
			var xestatus = "edit";
			$.post(xurl+"/delete/"+historia,
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		}
		';


		$script .= '
		function muestra(historia){
			var xurl="'.site_url('medico/plancir/dataedit').'";
			var xestatus = "show";
			$.post(xurl+"/show/"+historia,
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( "open" );
			})
		}
		';


		$script .= '
		$(".horas").tooltip({ 
			show: { effect: "slideDown", delay: 250}
		})
		';


		$style = '';

		$param['style']   = $style;
		$param['script']  = $script;
		$param['tabla']   = $tabla;
		$param['titulo']  = 'Plan de Cirugias';
		$this->load->view('view_dataedit',$param);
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
		//$grid->wbotonadd(array("id"=>"funcion",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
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
		$param['listados']    = $this->datasis->listados('PLANCIR', 'JQ');
		$param['otros']       = $this->datasis->otros('PLANCIR', 'JQ');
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
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('plancir', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'plancir', $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'plancir', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('plancir', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '430', '600' );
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 45,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('historia');
		$grid->label('Historia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('cirugia');
		$grid->label('Cirugia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 300,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('cirujano');
		$grid->label('Cirujano');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('ayudante');
		$grid->label('Ayudante');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('estado');
		$grid->label('Estado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 55,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('nota');
		$grid->label('Nota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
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
		$grid->setAdd(    $this->datasis->sidapuede('PLANCIR','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PLANCIR','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PLANCIR','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PLANCIR','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: planciradd, editfunc: planciredit, delfunc: plancirdel, viewfunc: plancirshow");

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
		$mWHERE = $grid->geneTopWhere('view_plancir');

		$response   = $grid->getData('view_plancir', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM plancir WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('plancir', $data);
					echo "Registro Agregado";

					logusu('PLANCIR',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM plancir WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM plancir WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE plancir SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("plancir", $data);
				logusu('PLANCIR',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('plancir', $data);
				logusu('PLANCIR',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM plancir WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM plancir WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM plancir WHERE id=$id ");
				logusu('PLANCIR',"Registro ????? ELIMINADO");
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
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
			$("#hora").timeEntry({ 
				spinnerImage: "'.site_url("/assets/default/images/spinnerBlue.png").'", 
				spinnerTexts: ["Ahora","<-","->","+","-"] 
			} );
		});
		
		$("#presup").autocomplete({
		delay: 600,
		autoFocus: true,
		source: function( req, add){
			$.ajax({
				url:  "'.site_url('medico/plancir/buscapresup').'",
				type: "POST",
				dataType: "json",
				data: {"q":req.term},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){

						}else{
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
							add(sugiere);
						}
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$("#historia").attr("readonly", "readonly");
			$("#historia").val(ui.item.historia);

			$("#nombre").attr("readonly", "readonly");
			$("#nombre").val(ui.item.nombre);
			
			$("#cirugia").val(ui.item.cirugia);
			// Busca Cirujano
			$.post("'.site_url('medico/plancir/buscacirujano').'",{ presup: ui.item.value}).done(
				function(data){ $("#cirujano").val(data); }
			);
			$.post("'.site_url('medico/plancir/buscaayudante').'",{ presup: ui.item.value}).done(
				function(data){ $("#ayudante").val(data); }
			);
			setTimeout(function() {  $("#presup").removeAttr("readonly"); }, 1500);
		}
		});		
		';

		$do = new DataObject('plancir');
		$do->pointer('spre', 'spre.numero=plancir.presup', 'spre.nombre AS nombre', 'left');

		$edit = new DataEdit('', $do);

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );
		
		$edit->presup = new inputField('Presupuesto','presup');
		//$edit->presup->css_class='inputonlynum';
		$edit->presup->size =10;
		$edit->presup->maxlength =8;
		$edit->presup->rule ='required';
		$edit->presup->when = array('create','show');
		
		$edit->historia = new inputField('Historia','historia');
		$edit->historia->rule='integer';
		$edit->historia->css_class='inputonlynum';
		$edit->historia->size =10;
		$edit->historia->maxlength =8;
		$edit->historia->rule ='required';
		//$edit->historia->mode = 'readonly';

		$edit->nombre = new inputField('Paciente','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =52;
		$edit->nombre->maxlength =100;
		$edit->nombre->pointer     = true;
		//$edit->nombre->type='inputhidden';

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->rule ='required';		

		$edit->hora = new inputField('Hora','hora');
		$edit->hora->size =10;
		$edit->hora->insertValue = '08:00AM';
		$edit->hora->maxlength =8;
		$edit->hora->rule ='required';

		$edit->cirugia = new dropdownField('Cirugia','cirugia');
		$edit->cirugia->option('','Seleccionar');
		$edit->cirugia->options('SELECT a.id, CONCAT(a.id," ",a.descrip) dd FROM sinv a JOIN grup b ON a.grupo=b.grupo WHERE b.nom_grup LIKE "CIRUGIA%" ORDER BY a.descrip');
		$edit->cirugia->rule ='required';
		$edit->cirugia->style='width:300px;';

		$edit->cirujano = new dropdownField('Cirujano','cirujano');
        $edit->cirujano->option('','Seleccionar');
        $edit->cirujano->options('SELECT id, nombre FROM medrec a ORDER BY nombre');
        $edit->cirujano->rule ='required';
        $edit->cirujano->style='width:300px;';

        $edit->ayudante = new dropdownField('Ayudante','ayudante');
        $edit->ayudante->option('','Sin Ayudante');
        $edit->ayudante->options('SELECT id, nombre FROM medrec a ORDER BY nombre');
        //$edit->ayudante->rule ='required';
        $edit->ayudante->style='width:300px;';

        $edit->anestesio = new dropdownField('Anestesiologo','anestesio');
        $edit->anestesio->option('','Sin Anestesiologo');
        $edit->anestesio->options('SELECT id, nombre FROM medrec a ORDER BY nombre');
        $edit->anestesio->style='width:300px;';

		$edit->estado = new dropdownField ('Estado', 'estado');
		$edit->estado->options(array(
			'Programada' => 'Programada',
			'Realizada'  => 'Realizada',
			'Cancelada'  => 'Cancelada',
			'Suspendida' => 'Suspendida',
		));
		$edit->estado->style = 'width:100px;';
		$edit->estado->rule='required';

		$edit->nota = new textareaField('Nota','nota');
		//$edit->nota = new editorField('Nota','nota');s#gsSHpE
		$edit->nota->rule = '';
		$edit->nota->cols = 70;
		$edit->nota->rows =  5;

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			echo $edit->output;
			//$conten['form']  =&  $edit;
			//$data['content']  =  $this->load->view('view_plancir', $conten, false);
		}
	}

	function _pre_insert($do){
		$hora  = $do->get('hora');
		$ampm  =  substr($hora,-2);
		if($ampm == 'AM') {
			if( substr($hora,0,2) < 8 ) $do->set('hora','08:00AM');
		} else {
			if( substr($hora,0,2) > 8 ) $do->set('hora','08:00PM');
			
		}
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$hora  = $do->get('hora');
		$ampm  =  substr($hora,-2);
		if($ampm == 'AM') {
			if( substr($hora,0,2) < 8 ) $do->set('hora','08:00AM');
		} else {
			if( substr($hora,0,2) > 8 ) $do->set('hora','08:00PM');
		}

		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return false;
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

	//**************************************************************
	//  BUSCA EN PRESUPUESTO
	//
	function buscapresup(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qmid  = $this->db->escape($mid);
		$qdb   = $this->db->escape('%'.$mid.'%');

		$data = '[ ]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL = "
				SELECT a.numero, a.fecha, CONCAT(e.descripcion,' ',f.descripcion) nombre, a.titulo, d.descrip, a.id, a.historia, d.id cirugia
				FROM spre         a
				LEFT JOIN plancir b ON a.id = b.presup
				JOIN spregr       c ON a.grupo = c.id
				JOIN sinv         d ON a.titulo = d.codigo
				JOIN medhvisita    e ON a.historia = e.historia AND e.tabula=2
				JOIN medhvisita    f ON a.historia = f.historia AND f.tabula=1
				WHERE b.id IS NULL AND c.grupo LIKE 'CIRUGIA%' AND a.cod_cli<>'' AND a.historia > 0 AND aprobado='S' 
				AND (a.numero LIKE ${qdb} OR a.nombre LIKE ${qdb} OR d.descrip LIKE ${qdb} )
				ORDER BY a.nombre LIMIT 20";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = $this->datasis->en_utf8($row['numero']);
					$retArray['label']    = $this->datasis->en_utf8('('.$row['numero'].') '.$row['nombre'].' '.$row['descrip'].' '.$row['historia']);
					$retArray['nombre']   = $this->datasis->en_utf8($row['nombre']);
					$retArray['descrip']  = $this->datasis->en_utf8($row['descrip']);
					$retArray['historia'] = $this->datasis->en_utf8($row['historia']);
					$retArray['cirugia']  = $this->datasis->en_utf8($row['cirugia']);
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}


	//**************************************************************
	//  BUSCA CIRUJANO
	function buscacirujano(){
		$presup   = $this->input->post('presup');
		$dbpresup = $this->db->escape($presup);
		$cirujano = '';
		if($presup !== false){
			$mSQL="
				SELECT c.codigo
				FROM itspre a
				JOIN sinv   b ON a.codigo  = b.codigo
				JOIN medrec c ON a.recurso = c.codigo
				WHERE MID(b.tipo,1,1)='S' AND b.servidor='S' AND b.descrip LIKE '%CIRUJANO%' AND a.numero=${dbpresup}";
			$cirujano = $this->datasis->dameval($mSQL);
			//echo $mSQL;
		}
		echo $cirujano;
		return true;
	}

	//**************************************************************
	//  BUSCA CIRUJANO
	function buscaayudante(){
		$presup   = $this->input->post('presup');
		$dbpresup = $this->db->escape($presup);
		$cirujano = '';
		if($presup !== false){
			$mSQL="
				SELECT c.codigo
				FROM itspre a
				JOIN sinv   b ON a.codigo  = b.codigo
				JOIN medrec c ON a.recurso = c.codigo
				WHERE MID(b.tipo,1,1)='S' AND b.servidor='S' AND b.descrip LIKE '%AYUDANTE%' AND a.numero=${dbpresup}";
			$cirujano = $this->datasis->dameval($mSQL);
			//echo $mSQL;
		}
		echo $cirujano;
		return true;
	}


	function instalar(){
		if (!$this->db->table_exists('plancir')) {
			$mSQL="CREATE TABLE `plancir` (
			  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `fecha` date DEFAULT NULL,
			  `hora` varchar(10) DEFAULT '0',
			  `historia` int(15) unsigned NOT NULL,
			  `historia` varchar(100) unsigned NOT NULL,
			  `cirugia` varchar(100) NOT NULL,
			  `cirujano` varchar(100) NOT NULL,
			  `ayudante` varchar(100) NOT NULL,
			  `estado` varchar(15) NOT NULL,
			  `nota` text,
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=latin1 COMMENT='Plan de Cirugias'";
			$this->db->query($mSQL);
		}
		$campos = $this->db->list_fields('plancir');
		if(!in_array('presup',   $campos)) $this->db->query('ALTER TABLE plancir ADD COLUMN presup INT NULL COMMENT "Presupuesto" AFTER hora');
		if(!in_array('anestesio',$campos)) $this->db->query('ALTER TABLE plancir ADD COLUMN anestesio INT NULL COMMENT "Anestesiologo" AFTER hora');
	}
}

?>
