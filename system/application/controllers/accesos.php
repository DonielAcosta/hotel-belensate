<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Accesos extends Controller{
	var $url ='/';

	function __construct(){
		parent::__construct();
	}

	function index(){
		$this->session->set_userdata('panel', 9);
		$this->datasis->modulo_id(904,1);
		$this->datasis->modintramenu( 1000, 540, 'accesos' );
		$this->instalar();
		redirect($this->url.'accesos/crear');
	}

	//******************************************************************
	// Administra los accesos
	//
	function crear(){
		$this->datasis->modulo_id(904,1);

		if(isset($_POST['usuario']))
			$usuario = $_POST['usuario'];
		else
			$usuario = $this->uri->segment(3);
		$dbusuario = $this->db->escape($usuario);

		if(isset($_POST['copia']))
			$copia=$_POST['copia'];
		else
			$copia='';


		$script = $salida = '';
		$mSQL='SELECT us_codigo, CONCAT(us_codigo,\' - \' ,us_nombre) AS nom FROM usuario WHERE supervisor<>"S" ORDER BY us_codigo';
		$dropdown = $this->datasis->consularray($mSQL);
		$dropdown = array(''=>'Seleccionar') + $dropdown;

		$salida .= '<table width="100%"><tr>';
		$salida .= '<td align="right"><label>Usuario: </label></td><td>'.form_dropdown('usuario',$dropdown,$usuario,'id="usuario" style="font-size:12px;"').'</td>';
		$salida .= '<td align="right"><a href="#" onclick="copiaac()">Copiar</a> accesos de: </td><td>'.form_dropdown('copia',  $dropdown,$copia,  'id="copia"   style="font-size:12px;"').'</td>';
		$salida .= '</tr></table>';

		$query = $this->db->query("SELECT us_nombre FROM usuario WHERE us_codigo=${dbusuario}");

		if(!empty($copia)) $acceso = $copia; else $acceso = $usuario;

		// Opciones del Menu
		$mSQL="SELECT a.modulo,a.titulo FROM intramenu AS a
		WHERE MID(a.modulo,1,1)!='0' AND LENGTH(a.modulo) = 1
		ORDER BY a.modulo";
		$mc1 = $this->db->query($mSQL);

		$salida .='<table width="100%"><tr><td>
		<div id=\'ContenedoresTitulo\' style=\'width:140px;\'>
			<table width="100%" cellspacing="0">
			<tr><th>Grupos</th></tr>';

		foreach($mc1->result() as $row){
			$salida .= '<tr><td><a href="#" onclick="traeitem( $(\'#usuario\').val() ,\''.$row->modulo.'\')">'.$row->titulo.'</a></td></tr>';
		}
		$salida .= "</table>\n";
		$salida .= "</div>\n";
		$salida .= "</td><td>\n";

		$salida .= '
		<div id=\'ContenedoresDedata\' style=\'width:270px;\'>
			<p style="font: bold 18px;">Seleccione un Grupo del panel izquierdo</p>
		</div>';
		$salida .= "</td><td>\n";

		// Opciones del Modulos
		$mSQL = "SELECT TRIM(CONCAT(SUBSTR(a.modulo,1,4), REPLACE(REPLACE(SUBSTR(a.modulo,5,16),'OTR',''),'LIS',''))) modulo, b.nombre
		FROM tmenus a JOIN modulos b ON TRIM(a.modulo)=TRIM(b.modulo)
		WHERE (a.modulo <> 'MENUINT') AND a.modulo REGEXP '^[^0-9]+$'
		GROUP BY CONCAT(SUBSTR(a.modulo,1,4),REPLACE(REPLACE(SUBSTR(a.modulo,5,16),'OTR',''),'LIS',''))
		ORDER BY modulo,secu";

		$mc1 = $this->db->query($mSQL);
		$salida .='<table width="100%"><tr><td>
		<div id=\'ContenedoresModulo\' style=\'width:260px;\'>
			<table width="100%" cellspacing="0">
			<tr><th colspan="2">Modulos</th></tr>';

		foreach( $mc1->result() as $row ){
			$salida .= '<tr><td>';
			$salida .= '<a title="Elimina acceso al modulo '.$row->modulo.'" href="#" style="color:red" onclick="eliminatodo(\''.$row->modulo.'\')">X</a> ';
			$salida .= $row->modulo.'</td><td><a style="font:10px;" href="#" onclick="traetmenu( $(\'#usuario\').val() ,\''.$row->modulo.'\')">'.$row->nombre.'</a></td></tr>';
		}
		$salida .= '</table></div></td><td>';
		$salida .= '<div id=\'ContenedoresDatasis\' style=\'width:250px;\'><p style="font: bold 18px;">Seleccione un Modulo del panel izquierdo</p></div>';

		$salida .= '</td></tr></table>';
		$salida .= '</td></tr></table>';


		$salida .= '<div id="geneact" style="font-size:0.7em;text-align:center">Eliminar accesos de TODOS los m&oacute;dulos para las acciones de: ';
		$salida .= '<b onclick="gact(\'add\',\'incluir\')"   style="color:red;cursor:pointer;" title="Eliminar todos los accesos para incluir"  >Incluir</b> ';
		$salida .= '<b onclick="gact(\'upd\',\'modificar\')" style="color:red;cursor:pointer;" title="Eliminar todos los accesos para modificar">Modificar</b> ';
		$salida .= '<b onclick="gact(\'del\',\'eliminar\')"  style="color:red;cursor:pointer;" title="Eliminar todos los accesos para borrar"   >Borrar</b> ';
		$salida .= '</div>';

		$script = '<style type="text/css">
			#ContenedoresDedata {overflow: auto; height: 400px;border: thin solid #E4E4E4;}
			#ContenedoresDedata table td{ border-bottom: thin solid #E4E4E4;}
			#ContenedoresDedata a:link, a:visited{text-decoration: none;font-weight: bold;color: #2E4B70;}
			#ContenedoresDedata a:hover{text-decoration: none;font-weight: bold;color: #0066FF;}
			#ContenedoresDedata table th{background:url(../assets/default/css/accor_tbg.gif);}

			#ContenedoresModulo {overflow: auto; height: 400px;border: thin solid #E4E4E4;}
			#ContenedoresModulo table td{ border-bottom: thin solid #E4E4E4; font-size:11px}
			#ContenedoresModulo a:link, a:visited{text-decoration: none;font-weight: bold;color: #2E4B70;}
			#ContenedoresModulo a:hover{text-decoration: none;font-weight: bold;color: #0066FF;}
			#ContenedoresModulo table th{background:url(../assets/default/css/accor_tbg.gif);}

			#ContenedoresTitulo {overflow: auto; height: 400px;border: thin solid #E4E4E4;}
			#ContenedoresTitulo table td{ border-bottom: thin solid #E4E4E4;}
			#ContenedoresTitulo a:link, a:visited{text-decoration: none;font-weight: bold;color: #2E4B70;}
			#ContenedoresTitulo a:hover{text-decoration: none;font-weight: bold;color: #0066FF;}
			#ContenedoresTitulo table th{background:url(../assets/default/css/accor_tbg.gif);}

			#ContenedoresDatasis {overflow: auto; height: 400px;border: thin solid #E4E4E4;}
			#ContenedoresDatasis table td{ border-bottom: thin solid #E4E4E4;}
			#ContenedoresDatasis a:link, a:visited{text-decoration: none;font-weight: bold;color: #2E4B70;}
			#ContenedoresDatasis a:hover{text-decoration: none;font-weight: bold;color: #0066FF;}
			#ContenedoresDatasis table th{background:url(../assets/default/css/accor_tbg.gif);}

			.overflow { height: 400px; font-size:11px; }
			.select { width:350px;}
			.ui-selectmenu-text { font-size:11px;}
		</style>
		<script type="text/javascript">
		function gact(act,desc){
			var usuario = $(\'#usuario\').val();
			if(usuario==""){
				alert("Debe seleccionar un usuario");
			}else{
				var r = confirm("Seguro desea eliminar todos los accesos para "+desc+" al usuario "+usuario+"?");
				if(r == true) {
					$.post( "'.site_url('accesos/gacceso/').'", { usr: usuario, act: act });
				}
			}
		}
		function eliminatodo(modulo){
			var usuario = $(\'#usuario\').val();
			if(usuario==""){
				alert("Debe seleccionar un usuario");
			}else{
				$.post( "'.site_url('accesos/borraactmod/').'", { usuario: usuario, modulo: modulo });
			}
		}
		function etodo(modulo){
			$.post("'.site_url('accesos/borraacttod/').'", { modulo: modulo});
		}

		function traeitem( usuario, modulo ){
			if(usuario==""){
				alert("Debe seleccionar un usuario");
			}else{
				$.post( "'.site_url('accesos/traeitem/').'", { usuario: usuario, modulo: modulo })
				.done(function( data ) {
					$("#ContenedoresDedata").html(data);
				});
			}
		}
		function traetmenu( usuario, modulo ){
			if(usuario==""){
				alert("Debe seleccionar un usuario");
			}else{
				$.post( "'.site_url('accesos/traetmenu/').'", { usuario: usuario, modulo: modulo })
				.done(function( data ) {
					$("#ContenedoresDatasis").html(data);
				});
			}
		}
		function guardainter(usuario, modulo){
			if(usuario==""){
				alert("Debe seleccionar un usuario");
			}else{
				$.post( "'.site_url('accesos/guardainter/').'", { usuario: usuario, modulo: modulo });
			}
		}
		function guardatmenu(usuario, modulo){
			if(usuario==""){
				alert("Debe seleccionar un usuario");
			}else{
				$.post( "'.site_url('accesos/guardatmenu/').'", { usuario: usuario, modulo: modulo });
			}
		}
		function copiaac(){
			var usuario = $("#usuario").val();
			var copia   = $("#copia").val();
			if(usuario==""){
				alert("Debe seleccionar un usuario");
				return false;
			}
			if(copia==""){
				alert("Debe seleccionar un usuario del cual copiar los accesos");
				return false;
			}
			var temp = {
			state0: {
				html:"<h1>&iquest;Seguro desea copiar los acceso de <span style=\'color:red\'>"+$("#copia").val()+"</span> a <span style=\'color:red\'>"+$("#usuario").val()+"</span>?</h1><p style=\'color:red;text-align:center\'>Tenga en cuenta de que si continua esta operaci&oacute;n podria ser irreversible.</p>",
				buttons: { Cancelar: false, Copiar: true },
				focus: 1,
				submit:function(e,v,m,f){
					if(v){
						e.preventDefault();
						$.post("'.site_url('accesos/copiaac/').'", { usuario: $("#usuario").val(), copia: $("#copia").val() })
						.done(function(data){
							$.prompt.getState("state1").find("#resultado").html(data);
						});
						limpia();
						$.prompt.goToState("state1");
						return false;
					}
					$.prompt.close();
				}
			},
			state1: {
				html:"<span id=\'resultado\'></span>",
				buttons: { Salir: 0 },
				focus: 1,
				submit:function(e,v,m,f){
					e.preventDefault();
					if(v==0)
						$.prompt.close();
					}
				}
			};
			$.prompt(temp);
		}
		function limpia(){
			$("#ContenedoresDedata").html("Seleccione un Grupo");
			$("#ContenedoresDatasis").html("Seleccione un Modulo");
		}

		$(function(){
			//$.post( "'.site_url('accesos/gacceso/').'", { usr: usuario, act: "add" });
			//$.post( "'.site_url('accesos/gacceso/').'", { usr: usuario, act: "del" });
			//$.post( "'.site_url('accesos/gacceso/').'", { usr: usuario, act: "upd" });
		});
		</script>';

		$data['script']  = $script;
		$data['content'] = $salida;
		$data['head']    = script('jquery-min.js');
		$data['head']   .= script('jquery-ui.min.js');
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('jquery-ui.min.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= style('impromptu/default.css');

		$data['title']   = '<h1>Accesos de usuarios</h1>';
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Copia los accesso
	//
	function copiaac(){
		$usuario = $this->input->post('usuario');
		$copia   = $this->input->post('copia');

		if($usuario<>$copia && $usuario<>'' && $copia<>''){
			$dbcopia   = $this->db->escape($copia);
			$ccana = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sida WHERE usuario=${dbcopia}");
			if($ccana>0){
				//Borra los accesos anteriores
				$mSQL = "DELETE FROM sida WHERE usuario=?";
				$this->db->query($mSQL, array($usuario));
				$affec = $this->db->affected_rows();

				$mSQL = "DELETE FROM intrasida WHERE usuario=?";
				$this->db->query($mSQL, array($usuario));
				$affec += $this->db->affected_rows();
				echo "Eliminado Accesos anteriores (${affec})<br>";
				//Fin del borrado

				//Porsia Agrega desde tmenus
				$mSQL = "INSERT IGNORE INTO sida (usuario, modulo, acceso) SELECT ? usuario, codigo modulo, 'N' FROM tmenus";
				$this->db->query($mSQL, array($copia));
				$affec = $this->db->affected_rows();
				echo "Insertados Accesos Faltantes (${affec})<br>";

				//Copia los accesos
				$mSQL = "INSERT IGNORE INTO intrasida (usuario, modulo, acceso) SELECT ? usuario, modulo, acceso FROM intrasida WHERE usuario=? ";
				$this->db->query($mSQL, array($usuario, $copia));
				$affec = $this->db->affected_rows();

				$mSQL = "INSERT INTO sida (usuario, modulo, acceso) SELECT ? usuario, modulo, acceso FROM sida WHERE usuario=? ";
				$this->db->query($mSQL, array($usuario, $copia));
				$affec += $this->db->affected_rows();
				echo "Insertados Nuevos Accesos (${affec})<br>";
				//Fin de la copia

				$dbusuario = $this->db->escape($usuario);
				$cana  = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sida WHERE usuario=${dbusuario} AND acceso='S'");
				$cana += $this->datasis->dameval("SELECT COUNT(*) AS c FROM intrasida WHERE usuario=${dbusuario} AND acceso='S'");

				echo "<h1>El Usuario ${usuario} ahora tiene los accesos de ${copia}</h1>";
				logusu('sida',"Copiado ${cana} accesos del usuario ${copia} al usuario ${usuario}");
			}else{
				echo "<h1>El usuario ${copia} no tiene accesos para copiar</h1>";
			}
		}else{
			echo "<h1>Usuarios origen y destino iguales ${usuario} = ${copia}</h1>";
		}
	}


	//******************************************************************
	// Trae intramenu por ajax
	//
	function traeitem(){
		$usuario = $this->input->post('usuario');
		$modulo  = $this->input->post('modulo');
		$i       = 0;
		$panel   = '';

		$salida = '<table width=100% cellspacing="0" style="font-size:0.8em;">';

		$mSQL="SELECT aa.modulo,aa.titulo, aa.acceso, bb.panel FROM
			(SELECT a.modulo,a.titulo, IFNULL(b.acceso,'N') AS acceso ,a.panel
			FROM intramenu AS a
			LEFT JOIN intrasida AS b ON a.modulo=b.modulo AND b.usuario=".$this->db->escape($usuario)."
			WHERE MID(a.modulo,1,1) = ".$this->db->escape($modulo)." AND LENGTH(TRIM(a.modulo)>1 ) ) AS aa
			JOIN intramenu AS bb ON MID(aa.modulo,1,3)=bb.modulo
			ORDER BY MID(aa.modulo,1,1), IF(LENGTH(aa.modulo)=1,0,1),bb.panel,MID(aa.modulo,2,2), MID(aa.modulo,2)";

		$mc = $this->db->query($mSQL);
		foreach($mc->result() as $row){
			if($row->acceso=='S') $row->acceso='checked'; else $row->acceso='';

			if(strlen($row->modulo)==1) {
				$salida .= '<tr><th colspan=2>'.$row->titulo.'</th></tr>';
				$panel = '';
			}elseif(strlen($row->modulo)==3 ){
				if($panel <> $row->panel){
					$salida .= '<tr><td colspan=2 bgcolor="#CCDDCC">'.$row->panel.'</td></tr>';
					$panel = $row->panel;
				}

				$salida .= '<tr><td>'.$row->modulo.'-'.$row->titulo.'</td><td align="rigth"><input type="checkbox" name="accesos['.$i.']" value="'.$row->modulo.'" '.$row->acceso.' onchange="guardainter(\''.$usuario.'\',\''.$row->modulo.'\')">';
				if($this->datasis->essuper()){
					$salida .= '<a title="Elimina acceso a TODOS los usuarios" href="#" style="color:red" ondblclick="etodo(\''.$row->modulo.'\')">X</a>';
				}
				$salida .= "</td></tr>\n";
				$i++;
			}else{
				$salida .= '<tr><td><b>&nbsp;&nbsp;-&nbsp;</b>'.$row->titulo.'</td><td><input type="checkbox" name="accesos['.$i.']" value="'.$row->modulo.'" '.$row->acceso.' onchange=\'guardainter("'.$usuario.'","'.$row->modulo.'")\'></td></tr>'."\n";
				$i++;
			}
		}
		$salida .='</table>';
		echo $salida;
	}

	function borraactmod(){
		$modulo = $this->input->post('modulo');
		$usuario= $this->input->post('usuario');

		if(empty($modulo) || empty($usuario)){
			return false;
		}

		$dbmodulo  = $this->db->escape($modulo.'%');
		$dbusuario = $this->db->escape($usuario);

		$mSQL = "UPDATE
		sida   AS a
		JOIN tmenus AS b ON a.modulo=b.codigo
		SET a.acceso = 'N'
		WHERE a.usuario = ${dbusuario} AND b.modulo LIKE ${dbmodulo}";
		$this->db->simple_query($mSQL);
	}

	function borraacttod(){
		$modulo = $this->input->post('modulo');
		if(empty($modulo)){ return false; }

		$dbmodulo  = $this->db->escape($modulo);
		$mSQL = "DELETE FROM intrasida WHERE modulo=${dbmodulo}";
		$this->db->simple_query($mSQL);
	}

	//******************************************************************
	// Cambia los accesos
	//
	function guardainter(){
		$usuario = $this->input->post('usuario');
		$modulo  = $this->input->post('modulo');
		$dbusr   = $this->db->escape($usuario);
		$dbmodulo= $this->db->escape($modulo);

		$mSQL = "SELECT COUNT(*) AS cana FROM intrasida WHERE usuario=${dbusr} AND modulo=${dbmodulo}";
		$cana = intval($this->datasis->dameval($mSQL));
		if($cana == 0 ){
			$mSQL="INSERT IGNORE INTO intrasida (usuario,modulo,acceso) VALUES(${dbusr}, ${dbmodulo} ,'S')";
			$this->db->query($mSQL);
		}else{
			$mSQL="UPDATE intrasida SET acceso=IF(acceso='N','S','N') WHERE usuario=${dbusr} AND modulo=${dbmodulo}";
			$this->db->query($mSQL);
		}
		$modprin  =$modulo[0];
		$dbmodprin=$this->db->escape($modprin);
		$dbmodprib=$this->db->escape($modprin.'%');
		$mSQL = "SELECT COUNT(*) AS cana FROM intrasida WHERE usuario=${dbusr} AND modulo LIKE ${dbmodprib} AND acceso='S' AND CHAR_LENGTH(modulo)>1";

		$cana = intval($this->datasis->dameval($mSQL));
		if($cana>0){
			$mSQL="REPLACE INTO intrasida (usuario,modulo,acceso) VALUES(${dbusr},${dbmodprin},'S')";
			$this->db->simple_query($mSQL);
		}else{
			$mSQL="REPLACE INTO intrasida (usuario,modulo,acceso) VALUES(${dbusr},${dbmodprin},'N')";
			$this->db->simple_query($mSQL);
		}

	}

	//******************************************************************
	// Trae intramenu por ajax
	//
	function traetmenu(){
		$usuario = $this->input->post('usuario');
		$modulo  = $this->input->post('modulo');
		$i       = 0;
		$panel   = $modulo;

		$salida = '<table width=100% cellspacing="0" style="font-size:0.8em;">';
		$salida .= '<tr><th colspan=2>'.$modulo.'</th></tr>';

		$mSQL  = "
			SELECT a.codigo, a.modulo, a.secu, a.titulo, b.acceso, b.usuario
			FROM tmenus a LEFT JOIN sida b ON a.codigo = b.modulo
				AND b.usuario=".$this->db->escape($usuario)."
			WHERE a.modulo <> 'MENUINT' AND a.modulo regexp '^[^0-9]+$'
				AND a.modulo IN (".$this->db->escape($modulo).",".$this->db->escape($modulo.'LIS').")
				AND a.titulo NOT IN ('Prox','Ante','Busca','Tabla')
				AND a.ejecutar!=''
			UNION ALL
			SELECT a.codigo, a.modulo, a.secu, a.titulo, b.acceso, b.usuario
			FROM tmenus a LEFT JOIN sida b ON a.codigo = b.modulo
				AND b.usuario=".$this->db->escape($usuario)."
			WHERE a.modulo <> 'MENUINT' AND a.modulo regexp '^[^0-9]+$'
				AND a.modulo IN (".$this->db->escape($modulo.'OTR').")
				AND a.titulo NOT IN ('Prox','Ante','Busca','Tabla')
				AND a.proteo!=''


			ORDER BY modulo,secu";

		$mc = $this->db->query($mSQL);
		foreach( $mc->result() as $row ){
			if($row->acceso=='S') $row->acceso='checked'; else $row->acceso='';
			if( $panel != $row->modulo){
				if ( substr($row->modulo,-3) == 'LIS' )
					$salida .= '<tr><td colspan=2 bgcolor="#CCDDCC">REPORTES</td></tr>';
				else
					$salida .= '<tr><td colspan=2 bgcolor="#CCDDCC">FUNCIONES</td></tr>';

				$panel = $row->modulo;
			}
			$salida .= '<tr><td>'.$row->titulo.'</td><td><input type="checkbox" name="accesos['.$i.']" value="'.$row->modulo.'" '.$row->acceso.' onchange="guardatmenu(\''.$usuario.'\',\''.$row->codigo.'\')"></td></tr>'."\n";
			$i++;
		}
		$salida .='</table>';
		echo $salida;
	}

	//******************************************************************
	// Cambia los accesos
	//
	function guardatmenu(){
		$usuario = $this->input->post('usuario');
		$modulo  = $this->input->post('modulo');

		$mSQL = "SELECT COUNT(*) FROM sida WHERE usuario=".$this->db->escape($usuario)." AND modulo=".$this->db->escape($modulo) ;
		if ( $this->datasis->dameval($mSQL) == 0 ){
			$mSQL="INSERT IGNORE INTO sida (usuario,modulo,acceso) VALUES(".$this->db->escape($usuario).", ".$this->db->escape($modulo)." ,'S')";
			$this->db->query($mSQL);
		} else {
			$mSQL="UPDATE sida SET acceso=IF(acceso='N','S','N') WHERE usuario=".$this->db->escape($usuario)." AND modulo=".$this->db->escape($modulo) ;
			$this->db->query($mSQL);
		}
		echo $mSQL;
	}


	function guardar(){
		$this->datasis->modulo_id(904001);
		$usuario = $this->db->escape($_POST['usuario']);
		$modprin=0;
		$mSQL="DELETE FROM intrasida WHERE usuario=${usuario}";
		$this->db->simple_query($mSQL);

		if (isset($_POST['accesos']) > 0 ){
			foreach( $_POST['accesos'] as $codigo ){
				if($modprin != $codigo[0]){
					$modprin=$codigo[0];
					$mSQL="INSERT INTO intrasida (usuario,modulo,acceso) VALUES($usuario,'$modprin' ,'S')";
					$this->db->simple_query($mSQL);
				}
				$mSQL="INSERT INTO intrasida (usuario,modulo,acceso) VALUES($usuario,'$codigo' ,'S')";
				$this->db->simple_query($mSQL);
			}
		}
		$data['head']    = styledi('estilos.css');
		$data['title']   = heading('Accesos Guardados para el usuario: '.$usuario);
		$data['content'] = anchor('/accesos','Regresar');
		$this->load->view('view_ventanas', $data);
	}

	function gacceso(){
		$usr   = $this->input->post('usr');
		$act   = $this->input->post('act');
		$dbusr = $this->db->escape($usr);
		$ww    = '';

		if($act=='add'){
			$ww = "(tmenus.ejecutar LIKE ('INCLUIR%') OR tmenus.ejecutar LIKE ('PFACINCLU%'))";
		}elseif($act=='upd'){
			$ww = "(tmenus.ejecutar LIKE ('MODIFICA%') OR tmenus.ejecutar LIKE ('SNTEMODI%') OR tmenus.ejecutar LIKE ('SCSTMODI%') OR tmenus.ejecutar LIKE ('SNTEMODI%') OR tmenus.ejecutar LIKE ('GSERMODI%'))";
		}elseif($act=='del'){
			$ww = "(tmenus.ejecutar LIKE ('BORR_REG%') OR tmenus.ejecutar LIKE ('ELIMINA%') OR tmenus.ejecutar LIKE ('SFACANU%'))";
		}else{
			return false;
		}

		$mSQL="UPDATE tmenus
		JOIN sida ON tmenus.codigo=sida.modulo
		SET sida.acceso='N'
		WHERE ${ww} AND sida.usuario = ${dbusr}";

		$ban = $this->db->simple_query($mSQL);
	}

	function instalar(){
		$fields = $this->db->field_data('intrasida','modulo');
		if($fields[1]->type!='string'){
			$mSQL="ALTER TABLE `intrasida`  CHANGE COLUMN `modulo` `modulo` VARCHAR(11) NOT NULL DEFAULT '0' AFTER `usuario`";
			$this->db->simple_query($mSQL);
		}

		// Crea la tabla serie secuencia
		if(!$this->db->table_exists('serie')){
			$mSQL = '
				CREATE TABLE serie (
					valor INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
					hexa  VARCHAR(11) NULL DEFAULT NULL,
					PRIMARY KEY (valor) USING BTREE
				)
				ENGINE=MyISAM
				';
			$this->db->query($mSQL);
		}
		$cuenta = $this->datasis->dameval('SELECT COUNT(*) FROM serie');
		if($cuenta < 65535){
			for($i=1;$i<=65535;$i++) $this->db->query("INSERT IGNORE INTO serie SET hexa=HEX($i)");
		}

		//Si no esta la tabla la crea
		if(!$this->db->table_exists('modulos')){
			$mSQL = '
				CREATE TABLE IF NOT EXISTS modulos (
					modulo VARCHAR(20) NOT NULL DEFAULT "", 
					nombre VARCHAR(50) NULL DEFAULT NULL, 
					id INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id), 
				UNIQUE INDEX modulo (modulo)) 
				ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		// Crea la entrada en la tabla modulos
		$campos = $this->db->list_fields('modulos');
		if (!in_array('id',$campos)){
			$this->db->query('ALTER TABLE modulos DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE modulos ADD UNIQUE INDEX modulo (modulo)');
			$this->db->query('ALTER TABLE modulos ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		$mSQL = "
		INSERT IGNORE INTO modulos (modulo, nombre) VALUES
		('PERS',      'Trabajadores'),
		('SCST',      'Compras de Productos'),
		('SPRV',      'Proveedores'),
		('APAN',      'Aplicacion anticipos'),
		('ARAN',      'Aranceles'),
		('ASIG',      'Asignaciones de Nomina'),
		('AUSU',      'Aumento de Sueldos'),
		('BANC',      'Caja y Bancos'),
		('BCAJ',      'Depositos de caja a bancos'),
		('BCONCI',    'Conciliacion Bancaria'),
		('BMOV',      'Movimiento de Bancos'),
		('BOTR',      'Otros Conceptos de Ingresos y Gastos'),
		('CAJA',      'Parametrizacion de Cajas'),
		('CARG',      'Cargos de trabajadores'),
		('CASI',      'Asientos Contables'),
		('CAUB',      'Almacenes.'),
		('CHOFER',    'Choferes'),
		('CIVA',      'Libros Contables'),
		('CLUB',      'Club de clientes'),
		('CONC',      'Conceptos de Nomina'),
		('CONV',      'Conversion de inventario'),
		('CPLA',      'Plan de Cuentas'),
		('CRUC',      'Cruce de cuentas'),
		('DEPA',      'Departamentos de Nomina'),
		('DIVI',      'Divisiones de Nomina'),
		('DPTO',      'Departamentos de Inventario'),
		('EDGASTO',   'Gastos de Inmobiliaria'),
		('EDINMUE',   'Inmuebles'),
		('EDREC',     'Recibos de cobro'),
		('FLOTA',     'Flota de Vehiculos'),
		('GRCL',      'Grupos de Clientes.'),
		('GRGA',      'Grupos de Gastos.'),
		('GRPR',      'Grupos de Proveedores.'),
		('GRUP',      'Grupos de Inventario.'),
		('GSER',      'Gastos y servicios'),
		('GSERCHI',   'Caja chica'),
		('ICON',      'Conceptos de Ajustes'),
		('INVRESU',   'Libro de Inventario'),
		('LINE',      'Lineas de Inventario.'),
		('MAES',      'Inventario supermercado'),
		('MGAS',      'Maestro de Gastos y Servicios.'),
		('MODPOS',    'POS'),
		('MVCERTI',   'Certificados MV'),
		('NOCO',      'Contratos de Nomina'),
		('NOMI',      'Historico de Nomina'),
		('NOTABU',    'Tabla de Prestaciones'),
		('ORDC',      'Pedido a Proveedores'),
		('ORDS',      'Ordenes de servicio.'),
		('OTIN',      'Otros Ingresos y Notas de Debito Cliente'),
		('PROASISTE', 'Asistencia a Promociones'),
		('PFAC',      'Pedidos de los Clientes.'),
		('PRES',      'Prestamos de Nomina'),
		('PRETAB',    'Prenomina'),
		('PRMO',      'Otros Movimientos de Caja y Bancos'),
		('PROVOCA',   'Proveedores ocacionales'),
		('REPARTO',   'Control de Reparto'),
		('RETE',      'Retenciones de I.S.L.R.'),
		('RIVA',      'Retenciones de IVA a pagos'),
		('RIVC',      'Retenciones de IVA de clientes'),
		('SCAJ',      'Cajeros.'),
		('SCLI',      'Clientes'),
		('SCON',      'Consignaciones'),
		('SFAC',      'Facturacion.'),
		('SINV',      'Inventario y Servicios'),
		('SINVEC',    'Estructura de Costos'),
		('SIVA',      'Movimientos de proveedores.'),
		('SMOV',      'Movimientos de clientes.'),
		('SNOT',      'Notas de despacho'),
		('SNTE',      'Notas de entrega'),
		('SPRE',      'Presupuesto.'),
		('SPREML',    'Presupuesto ML'),
		('SUCU',      'Sucursales'),
		('SPRM',      'Movimientos de proveedores.'),
		('SSAL',      'Ajustes de Inventario'),
		('STRA',      'Transferencia de Inventarios'),
		('TARDET',    'Detalle de forma de pago'),
		('TARJETA',   'Formas de Pago.'),
		('TBAN',      'Instituciones Bancarias'),
		('TMENUS',    'Menus de Datasis'),
		('TMGA',      'Movimiento de inventarios, activos y suministros'),
		('USERS',     'Usuarios'),
		('USOL',      'Transferencia de Inventarios entre Almacenes'),
		('UTRIBUTA',  'Unidades tributarias'),
		('VEND',      'Vendedores.'),
		('ZONA',      'Zonas de Clientes'),
		('ORDI',      'Orden de importacion'),
		('REPARTO',   'Control de repartos'),
		('DEPOMOV',   'Movimientos de deposito'),
		('CCHEQUE',   'Cambio de medios de pago'),
		('CHOFER',    'Choferes'),
		('PROPARTI',  'Participantes en Promociones');";
		$this->db->query($mSQL);

	}

	function usuarios(){
		$mSQL = "SELECT * FROM usuario ORDER BY us_nombre";
		$query = $this->db->query($mSQL);
		$results = $query->num_rows();
		$arr = $this->datasis->codificautf8($query->result_array());
		echo '{success:true, message:"Loaded data" ,results:'. $results.', data:'.json_encode($arr).'}';
	}

}
