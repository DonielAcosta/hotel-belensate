<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * DataSIS Components
 *
 * @author		Andres Hocevar
 * @version		0.1
 * @filesource

funciones
	//FUNCIONES DE BD
	dameval($mpara,$data=array())
	damerow($mSQL,$data=array())
	damereg($mSQL,$data=array())
	traevalor($nombre,$descrip='')
	ponevalor($nombre, $mvalor)
	prox_sql($mcontador, $pad=0)
	existetabla($tabla)
	istabla($tabla)
	iscampo($tabla,$campo)
	isindice($tabla, $indice)                // SI EXISTE EL INDICE
	agregacol($tabla,$columna,$tipo)         // AGREGA COLUMNA A TABLA
	guardasesion($datos)                     // GUARDA DATOS DE SESION EN MYSQL
	modintramenu( $ancho, $alto, $ejecutar ) // Modifica tamano de ventana Intramenu
	creaintramenu( $opcion = array() )    // Crea opcion en el menu

	//FUNCIONES DE FECHA
	adia()                                // ARREGLO DE DIAS
	ames()                                // ARREGLO DE MESES
	aano()                                // ARREGLO DE ANOS
	calendario($forma,$nombre)
	jscalendario()


	//FUNCIONES DE ACCESO
	essuper()                             // ES SUPERVISOR
	login()                               // MARCA LOGGED EN USERDATA
	puede($id)                            // SI TIENE ACCESO A id
	modulo_id( $modulo, $ventana=0 )      // Identifica el modulo y controla el acceso
	modulo_nombre( $modulo, $ventana=0, modulo )  //
	sidapuede($modulo, $opcion)           //
	puede_ejecuta($nombre)                // si tiene acceso a un modulo por nombre de ejecucion


	consularray($mSQL)                    //Convierte una consulta a un array
	form2uri($clase,$metodo,$parametros)  //
	ivaplica($mfecha=NULL)
	get_uri()
	modbus($modbus,$id='',$width=800,$height=600,$puri='')
	p_modbus($modbus,$puri='',$width=800,$height=600,$id='')
	periodo($mTIPO, $mFECHA )
	nivel()
	formato_cpla()                        // Formato de Contabilidad
	prox_numero($mcontador,$usr=NULL)     // Proximo numero
	prox_imenu($mod='')                   // Proxima opcion de menu
	fprox_numero($mcontador,$long=8)      // Proximo numero
	banprox($codban)                      // Proximo documento bancario

	damesesion($id)
	llenacombo($mSQL)
	llenaopciones($mSQL, $todos=false, $id='' )
	llenajqselect($mSQL, $todos=false )
	actusal($codbanc, $fecha, $monto)     // Actualiza saldo en Bancos

	sinvcarga( $mCODIGO, $mALMA, $mCANTIDAD) // CARGA CANTIDAD ACTUALIZANDO MAESTRO Y DETALLE

	listados($modulo, $tipo = 'E')   // Manda los Reportes disponibles
	otros( $modulo, $tipo = 'E' )    // Manda otras funciones
	menuMod()

	jqdata($mSQL,$data)    //  Convierte un SElect a Data JqGrid

	jqtablawest($nombre, $caption, $colModel,  $mSQL, $alto=200, $ancho=190) // Convierte un SElect a Data JqGrid

	extjsfiltro($filtros, $tabla = '')
	codificautf8($query)
	codificautf81($row){

	extjscampos($tabla)
	extultireg($data)
	jqgcampos($mSQL)


	function jsplug($modulo)

**/

class Datasis {
	var $valores;
	var $long;   //Longitud de los contadores

	function __construct(){
		$this->valores=array();
		$this->long=8;
	}
// FUNCIONES DE BD
	// TRAE EL PRIMER CAMPO DEL PRIMER REGISTRO DE LA CONSULTA
	function dameval($mpara,$data=array()){
		$CI =& get_instance();
		$qq = $CI->db->query($mpara,$data);
		$rr = $qq->row_array();
		$aa = each($rr);
		if(!empty($aa)) return $aa[1];
		//return $aa[1];
	}
	// TRAE EL REGISTRO COMPLETO EN UN ARREGLO
	function damerow( $mSQL, $data=array() ){
		$CI =& get_instance();
		$query = $CI->db->query($mSQL,$data);
		$row=array();
		if ($query->num_rows() > 0)
			$row = $query->row_array();
		return $row;
	}

	// TRAE UN ARREGLO CON TODOS LOS REGISTROS
	function damereg($mSQL,$data=array()){
		return $this->damerow($mSQL, $data );
	}

	// TRAE UN ARREGLO CON TODOS LOS REGISTROS
	function dameareg($mSQL,$data=array()){
		$CI =& get_instance();
		$query = $CI->db->query($mSQL,$data);
		$tabla = array();
		if ($query->num_rows() > 0){
			foreach ( $query->result_array() as $row ) $tabla[] = $row;
		}
		return $tabla;
	}

	// TRAE UN ARREGLO DUPLETA
	function dameduple($mSQL,$data=array()){
		$CI =& get_instance();
		$query = $CI->db->query($mSQL,$data);
		$tabla = array();
		if ($query->num_rows() > 0){
			foreach ( $query->result_array() as $row ) $tabla[] = $row;
		}
		return $tabla;
	}



	// Trae valor de la table VALORES
	function traevalor($nombre,$descrip=''){
		$nombre   =  trim($nombre);
		$CI       =& get_instance();
		$dbnombre =  $CI->db->escape($nombre);

		if(isset($this->valores[$nombre])){
			$dbdescrip = $CI->db->escape($descrip);
			if($this->valores[$nombre]['descrip']!=$descrip){
				$CI->db->simple_query("UPDATE valores SET descrip=${dbdescrip} WHERE nombre=${dbnombre}");
			}
			return $this->valores[$nombre]['valor'];
		}

		$qq = $CI->db->query("SELECT valor,descrip FROM valores WHERE nombre=${dbnombre}");
		if($qq->num_rows() > 0){
			$rr = $qq->row_array();
			$rt = $rr['valor'];
			if(!empty($descrip)){
				if($rr['descrip']!=$descrip){
					$dbdescrip = $CI->db->escape($descrip);
					$CI->db->simple_query("UPDATE valores SET descrip=${dbdescrip} WHERE nombre=${dbnombre}");
				}
				$this->valores[$nombre]['valor']   = $rr['valor'];
				$this->valores[$nombre]['descrip'] = $rr['descrip'];
			}
		}else{
			$dbdescri=$CI->db->escape($descrip);
			$CI->db->simple_query("INSERT IGNORE INTO valores SET nombre=${dbnombre}, descrip=${dbdescri}");
			$rt = '';
		}
		return $rt;
	}

	// Pone un valor en la tabla Valores
	function ponevalor($nombre, $mvalor){
		$CI =& get_instance();
		$dbnombre=$CI->db->escape($nombre);
		$CI->db->simple_query("REPLACE INTO valores SET nombre=${dbnombre}, valor=".$CI->db->escape($mvalor));
	}

	// DEVUELVE EL SIGUIENTE NUMERO DEL CONTADOR
	function prox_numero($mcontador,$usr=NULL){
		$CI =& get_instance();
		if (empty($usr))
			$usr=$CI->session->userdata('usuario');
		if(!$CI->db->table_exists($mcontador))
			$CI->db->simple_query("CREATE TABLE ${mcontador} (
			`numero` INT(11) NOT NULL AUTO_INCREMENT,
			`usuario` CHAR(10) NULL DEFAULT NULL,
			`fecha` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (`numero`))");
		$dbusr = $CI->db->escape($usr);
		$CI->db->query("INSERT INTO ${mcontador} VALUES(null, ${dbusr}, NOW())");
		$aa = $CI->db->insert_id();
		return $aa;
	}

	// TRAE EL SIGUIENTE NUMERO FORMATEADO A 8 DIGITOS
	function fprox_numero($mcontador,$long=0){
		if($long<=0) $long=$this->long+$long;
		$numero=$this->prox_numero($mcontador);
		return str_pad($numero, $long, '0', STR_PAD_LEFT);
	}

	// TRAE EL SIGUIENTE NUMERO DEL CONTADOR FORMATEADO A $pad DIGITOS
	function prox_sql($mcontador, $pad=0){
		$aa = $this->prox_numero($mcontador);
		if ( $pad > 0) $aa = str_pad($aa, $pad, '0', STR_PAD_LEFT);
		return $aa;
	}

	// SI EXISTE UNA TABLA DADA
	function existetabla($tabla){
		$CI =& get_instance();
		return $CI->db->table_exists($tabla);
	}

	// SI EXISTEUNA TABLA DADA
	function istabla($tabla){
		$CI =& get_instance();
		return $CI->db->table_exists($tabla);
	}

	// SI EXISTE UN CAMPO EN UNA TABLA
	function iscampo($tabla,$campo){
		$CI =& get_instance();
		$aa = $this->dameval("SHOW FIELDS FROM $tabla WHERE Field ='$campo'");
		if ($aa==$campo) return true ;
		else return false;
	}

	// SI EXISTE UN INDICE EN UNA TABLA
	function isindice($tabla, $indice){
		$CI =& get_instance();
		$query = $CI->db->query("SHOW INDEX FROM $tabla WHERE Key_name = '$indice'");
		if ($query->num_rows()>0) return true ;
		else return false;
	}

	// AGREGA COLUMNA A UNA TABLA SI NO EXISTE
	function agregacol($tabla,$columna,$tipo){
		$CI =& get_instance();
		$existe  = $CI->db->query("DESCRIBE $tabla $columna");
		if ( $existe->num_rows() == 0  )
			$CI->db->query("ALTER TABLE $tabla ADD COLUMN $columna $tipo");
	}

	// ARREGLO DE DIAS 1...31
	function adia(){
		$dias = array();
		for($i=1;$i<=31;$i++) {
			$ind=str_pad($i, 2, '0', STR_PAD_LEFT);
			$dias[$ind]=$ind;
		}
		return $dias;
	}

	// ARREGLO DE MESES 1...12
	function ames(){
		$mes = array(
		'01' => '01 Enero',
		'02' => '02 Febrero',
		'03' => '03 Marzo',
		'04' => '04 Abril',
		'05' => '05 Mayo',
		'06' => '06 Junio',
		'07' => '07 Julio',
		'08' => '08 Agosto',
		'09' => '09 Septiembre',
		'10' => '10 Octubre',
		'11' => '11 Noviembre',
		'12' => '12 Diciembre',
		);
		return $mes;
	}

	// ARREGLO DE ANOS
	function aano( $cuantos = 0 ){
		if ($cuantos == 0 ) $cuantos = 8;
		$actual =  date('Y')+1;
		$ano = array();
		for( $i=1; $i<=$cuantos; $i++ ){
			$ind = $actual-$i;
			$ano[$ind]=$ind;
		}
		return $ano;
	}


	function login(){
		$CI =& get_instance();
		return $CI->session->userdata('logged_in');
	}

	function essuper(){
		$CI =& get_instance();
		$CI->load->database('default',TRUE);
		if ($CI->session->userdata('logged_in')){
			$usuario = $CI->session->userdata['usuario'];
			$dbusuario= $CI->db->escape($usuario);
			// Prueba si es supervisor
			$existe = $CI->datasis->dameval("SELECT COUNT(*) FROM usuario WHERE us_codigo=$dbusuario AND supervisor='S'");
			if ($existe > 0)
				return  true;
		}
		return false;
	}

	function puede($id){
		$CI =& get_instance();
		$CI->load->database('default',TRUE);
		if($CI->session->userdata('logged_in')){
			$usuario  = $CI->session->userdata['usuario'];
			$dbusuario= $CI->db->escape($usuario);
			$dbid     = $CI->db->escape($id);
			$existe   = $CI->datasis->dameval("SELECT COUNT(*) FROM intrasida WHERE usuario=${dbusuario} AND modulo=${dbid} AND acceso='S'");
			if($existe > 0)
				return  true;
		}
		return false;
	}

	// Solo modifique los que creo
	function propio($us){
		$CI =& get_instance();
		if ($CI->session->userdata('logged_in')){
			$usuario  = $CI->session->userdata['usuario'];
			$dbusuario= $CI->db->escape($usuario);
			$propio   = $this->dameval("SELECT propio FROM usuario WHERE us_codigo=${dbusuario}");
			if ($propio == 'S' ){
				if ( $us == $usuario )
					return true;
				else
					return false;
			} else
				return true;
		}
		return false;
	}


	// Verifica acceso en tmenus por funcion a ejecutar
	function puede_ejecuta($nombre, $modulo, $nmodulo = ''){
		$CI        =& get_instance();
		$dbnombre  =  $CI->db->escape($nombre.'%');
		$dbusuario =  $CI->db->escape($CI->session->userdata('usuario'));

		if ($nmodulo == ''){
			$m  =  intval($this->dameval("SELECT codigo FROM tmenus WHERE ejecutar LIKE ${dbnombre}"));
		} else {
			$dbnmodulo = $this->db->escape($nmodulo);
			$m  =  intval($this->dameval("SELECT codigo FROM tmenus WHERE ejecutar LIKE ${dbnombre} AND modulo=${dbnmodulo}"));
		}
		
		if($m > 0){
			$sal = intval($this->dameval("SELECT acceso FROM sida WHERE modulo=${m} AND usuario=${dbusuario}"));
			if($sal == 'S'){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}

	// Verifica acceso a informacion privada
	function puede_privado(){
		return $this->puede_proteo('interna', 'SMOVOTR');
	}
	
	// Verifica acceso en tmenus por funcion a ejecutar en proteo
	function puede_proteo($nombre, $modulo = ''){
		$CI        =& get_instance();
		$dbnombre  =  $CI->db->escape($nombre.'%');
		$dbusuario =  $CI->db->escape($CI->session->userdata('usuario'));

		if ($modulo == ''){
			$m  =  intval($this->dameval("SELECT codigo FROM tmenus WHERE proteo LIKE ${dbnombre}"));
		} else {
			$dbmodulo = $CI->db->escape($modulo);
			$m  =  intval($this->dameval("SELECT codigo FROM tmenus WHERE proteo LIKE ${dbnombre} AND modulo=${dbmodulo}"));
		}

		if($m > 0){
			$sal = trim($this->dameval("SELECT acceso FROM sida WHERE modulo=${m} AND usuario=${dbusuario}"));
			if($sal == 'S'){
				return true;
			}else{
				return false;
			}
		}
		return false;
	}

	// Tipo de usuario
	function tipouser(){
		$CI        =& get_instance();
		$tipo = 'X';
		// los cambios en usuarios
		$campos=$CI->db->list_fields('usuario');
		if(!in_array('uuid',    $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN uuid     VARCHAR(100) NULL DEFAULT NULL COMMENT 'Dispositivo movil para pedidos' AFTER activo");
		if(!in_array('propio',  $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN propio   CHAR(1)      NULL DEFAULT 'N' COMMENT 'Solo puede modificar los registros creado por este usuario' AFTER uuid");
		if(!in_array('remoto',  $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN remoto   CHAR(1)      NULL DEFAULT 'S' COMMENT 'Si permite acceso remoto' AFTER propio");
		if(!in_array('especial',$campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN especial VARCHAR(15)  NULL");
		if(!in_array('pers',    $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN pers     VARCHAR(15)  NULL DEFAULT NULL COMMENT 'Relacion con empleado' AFTER vendedor");

		if(!in_array('emailc',  $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN emailc VARCHAR(100) NULL DEFAULT NULL COMMENT 'Correo Corporativo'");
		if(!in_array('clavec',  $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN clavec VARCHAR(20)  NULL DEFAULT NULL COMMENT 'Clave Correo Corporativo'");
		if(!in_array('emailp',  $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN emailp VARCHAR(100) NULL DEFAULT NULL COMMENT 'Correo Personal'");
		if(!in_array('tele1',   $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN tele1  VARCHAR(20)  NULL DEFAULT NULL COMMENT 'Telefono 1'");
		if(!in_array('tele2',   $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN tele2  VARCHAR(20)  NULL DEFAULT NULL COMMENT 'Telefono 2'");
		if(!in_array('direc',   $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN direc  TEXT         NULL DEFAULT NULL COMMENT 'Direccion'");
		if(!in_array('cedula',  $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN cedula VARCHAR(13)  NULL DEFAULT NULL COMMENT 'Cedula'");
		if(!in_array('tipo',    $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN tipo   VARCHAR(1)   NULL DEFAULT 'U'  COMMENT 'Tipo de Usuario'");
		if(!in_array('clipro',  $campos)) $CI->db->query("ALTER TABLE usuario ADD COLUMN clipro VARCHAR(5)   NULL DEFAULT NULL COMMENT 'Cliente/Proveedor'");


		if($CI->session->userdata('logged_in')){
			$usuario = $CI->session->userdata('usuario');
			$tipo    = $this->dameval('SELECT tipo FROM usuario WHERE us_codigo="'.$usuario.'"');
		}
		return $tipo;
	}

	// Verifica acceso en tmenus por funcion a ejecutar en proteo
	function puede_especial($nombre, $usuario, $clave){
		$CI        =& get_instance();
		$dbnombre  =  $CI->db->escape($nombre.'%');
		$dbusuario =  $CI->db->escape($usuario);
		$dbclave   =  $CI->db->escape($clave);
		if ( strlen($clave) == 0 || strlen($usuario) == 0 )
			return false;

		$m  =  $this->dameval("SELECT count(*) FROM usuario WHERE especial = ${dbclave} AND us_codigo = ${dbusuario}");
		if ( $m == 1){
			$m  =  intval($this->dameval("SELECT codigo FROM tmenus WHERE proteo LIKE ${dbnombre}"));
			if($m > 0){
				$sal = trim($this->dameval("SELECT acceso FROM sida WHERE modulo=${m} AND usuario=${dbusuario}"));
				if($sal == 'S'){
					return true;
				}else{
					return false;
				}
			}
			return false;
		}
		return false;
	}


	// Coloca un input con calendario
	function calendario($forma,$nombre){
		return "<input type=\"text\" name=\"${nombre}\" /><a href=\"#\" onclick=\"return getCalendar(document.$forma.$nombre);\"/><img src='calendar.png' border='0' /></a>";
	}

	// Script con calendario javascript
	function jscalendario(){
		return "<script language=\"Javascript\" src=\"calendar.js\"></script>";
	}

	//Identifica el modulo y controla el acceso
	function modulo_id( $modulo, $ventana=0 ){
		if ($this->essuper()) return true;
		$CI =& get_instance();
		$CI->load->database('default',TRUE);
		$CI->session->set_userdata('last_activity', time());
		if($CI->session->userdata('logged_in')){
			$usr=$CI->session->userdata('usuario');
			$dbusr    = $CI->db->escape($usr);
			$dbmodulo = $CI->db->escape($modulo);
			//$mSQL   = "SELECT COUNT(*) FROM intrasida WHERE id = '$modulo' AND  usuario='$usr' AND acceso='S'"; //Tortuga
			$mSQL   = "SELECT COUNT(*) AS v FROM intrasida WHERE modulo = ${dbmodulo} AND  usuario=${dbusr} AND acceso='S'";   //Proteo
			$cursor = $CI->db->query($mSQL);
			$rr    = $cursor->row_array();
			$sal   = each($rr);
			if ($sal[1] > 0)
				return true;
		}
		$CI->session->set_userdata('estaba', $CI->uri->uri_string());
		if($ventana)
			redirect('/bienvenido/ingresarVentana');
		else
			redirect('/bienvenido/ingresar');
	}

	//******************************************************************
	// Identifica el modulo por nombre admite o niega el acceso
	// Si tiene alguna opcion en S en tmenus-sida pemite entrar
	//
	function modulo_nombre($modulo, $ventana=0, $nombre=''){
		$CI =& get_instance();
		$CI->load->database( 'default',TRUE);

		if(empty($modulo)){
			return false;
		}
		$dbmodulo = $CI->db->escape($modulo);

		// Si es proveedor sale
		if ( $this->tipouser() == 'P' ) redirect('portalprv');
		

		//Si no esta la tabla la crea
		$mSQL = "CREATE TABLE IF NOT EXISTS modulos (modulo VARCHAR(20) NOT NULL DEFAULT '', nombre VARCHAR(50) NULL DEFAULT NULL, id INT(11) NOT NULL AUTO_INCREMENT,PRIMARY KEY (id), UNIQUE INDEX modulo (modulo)) COLLATE='latin1_swedish_ci' ENGINE=MyISAM;";
		$CI->db->query($mSQL);

		// Crea la entrada en la tabla modulos
		$campos = $CI->db->list_fields('modulos');
		if (!in_array('id',$campos)){
			$CI->db->query('ALTER TABLE modulos DROP PRIMARY KEY');
			$CI->db->query('ALTER TABLE modulos ADD UNIQUE INDEX modulo (modulo)');
			$CI->db->query('ALTER TABLE modulos ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		$mSQL  = "INSERT IGNORE INTO modulos SET modulo=${dbmodulo}";
		$CI->db->query($mSQL);

		if($nombre <> ''){
			$mSQL  = 'UPDATE modulos SET nombre='.$CI->db->escape($nombre).' WHERE modulo='.$dbmodulo;
		}else{
			$mSQL  = 'UPDATE modulos SET nombre="Por Definir" WHERE nombre IS NULL AND modulo='.$dbmodulo;
		}
		$CI->db->query($mSQL);

		//Arregla las secuencias si estan mal
		$secu = $CI->datasis->dameval("SELECT SUM(secu) FROM tmenus WHERE modulo='MENUINT'");
		if($secu == 0){
			$mSQL  = "UPDATE tmenus SET secu=1 WHERE titulo='Incluye' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=2 WHERE titulo='Modifica' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=3 WHERE titulo='Prox' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=4 WHERE titulo='Ante' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=5 WHERE titulo='Elimina' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=6 WHERE titulo='Busca' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=7 WHERE titulo='Tabla' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=8 WHERE titulo='Lista' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=9 WHERE titulo='Otros' ";
			$CI->db->query($mSQL);
		}

		// Si no existe lo crea
		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE modulo = ${dbmodulo}";
		if($this->dameval($mSQL)==0){

			$mSQL  = "DELETE FROM tmenus WHERE modulo='' OR modulo IS NULL ";
			$CI->db->query($mSQL);

			//crea elmodulo en tmenus
			$mSQL  = "INSERT INTO tmenus (modulo, secu, titulo, mensaje, ejecutar, proteo) ";
			$mSQL .= "SELECT ${dbmodulo} modulo, secu, titulo, mensaje, ejecutar, proteo ";
			$mSQL .= "FROM tmenus WHERE modulo='MENUINT'";
			$CI->db->query($mSQL);
			// Crea las entradas en sida
			$mSQL  = "INSERT IGNORE INTO sida ( usuario, modulo, acceso ) ";
			$mSQL .= "SELECT b.us_codigo usuario, a.codigo modulo, 'N' acceso ";
			$mSQL .= "FROM tmenus a JOIN usuario b WHERE modulo = ${dbmodulo}";
			$CI->db->query($mSQL);
		};

		if ($this->essuper()) return true;
		$CI->session->set_userdata('last_activity', time());
		if($CI->session->userdata('logged_in')){
			$usr    = $CI->session->userdata('usuario');
			$dbusr  = $CI->db->escape($usr);
			$mSQL   = "SELECT COUNT(*) AS val FROM sida a JOIN tmenus b ON a.modulo=b.codigo WHERE b.modulo = ${dbmodulo} AND  a.usuario=${dbusr} AND a.acceso='S'";   //Proteo
			$cursor = $CI->db->query($mSQL);
			$rr     = $cursor->row_array();
			$sal    = each($rr);
			$sal[1] = intval($sal[1]);
			if($sal[1] > 0)
				return true;
		}
		$CI->session->set_userdata('estaba', $CI->uri->uri_string());
		redirect('/bienvenido/noautorizado/'.$modulo);
	}


	//******************************************************************
	//   Integracion con tmenus
	//
	function sidapuede($modulo, $opcion, $crea=false, $titulo='' ){
		if($this->essuper())
			return true;

		//Si Esta Vacio no da opcion
		if(empty($modulo))
			return false;

		if(empty($opcion))
			return false;

		if($opcion == 'TODOS' ) $crea = false;


		$CI =& get_instance();
		$CI->load->database( 'default',TRUE );
		$CI->session->set_userdata('last_activity', time());

		//Arregla las secuencias si estan mal
		$secu = $CI->datasis->dameval("SELECT SUM(secu) FROM tmenus WHERE modulo='MENUINT'");
		if ($secu == 0 ){
			$mSQL  = "UPDATE tmenus SET secu=1 WHERE titulo='Incluye' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=2 WHERE titulo='Modifica' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=3 WHERE titulo='Prox' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=4 WHERE titulo='Ante' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=5 WHERE titulo='Elimina' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=6 WHERE titulo='Busca' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=7 WHERE titulo='Tabla' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=8 WHERE titulo='Lista' ";
			$CI->db->query($mSQL);
			$mSQL  = "UPDATE tmenus SET secu=9 WHERE titulo='Otros' ";
			$CI->db->query($mSQL);
		}

		if($CI->session->userdata('logged_in')){
			$usuario = $CI->db->escape($CI->session->userdata('usuario'));
			$modulo  = $CI->db->escape( $modulo );
			if(strlen($opcion) > 1){
				if($opcion == 'TODOS' ){
					$mSQL  = "SELECT COUNT(*) ";
					$mSQL .= "FROM sida AS a JOIN tmenus AS b ON b.codigo=a.modulo ";
					$mSQL .= "WHERE a.acceso='S' AND a.usuario=${usuario} AND b.modulo=${modulo}";
					if($CI->datasis->dameval($mSQL) > 0)
						return true;
					else
						return false;
				}else{
					$opcion  = $CI->db->escape( $opcion );
					$mSQL  = "SELECT COUNT(*) ";
					$mSQL .= "FROM sida AS a JOIN tmenus AS b ON b.codigo=a.modulo ";
					$mSQL .= "WHERE a.acceso='S' AND a.usuario=${usuario} AND b.modulo=$modulo ";
					$mSQL .= "AND (TRIM(b.proteo) LIKE ${opcion} OR TRIM(b.ejecutar) LIKE ${opcion})";
					if($CI->datasis->dameval( $mSQL ) > 0)
						return true;
					else {
						/*if ( $crea && !empty($titulo) ){
							$option = str_replace('%','',$opcion)
							$CI->db->query("INSERT INTO tmenus SET modulo='${modulo}', secu=1, titulo='${titulo}', mensaje='${titulo}', ejecutar='${option}', proteo='${option}'");
						}*/
						return false;
					}
				}
			}else{
				$opcion  = $CI->db->escape($opcion);
				$mSQL  = "SELECT COUNT(*) ";
				$mSQL .= "FROM sida AS a JOIN tmenus AS b ON b.codigo=a.modulo ";
				$mSQL .= "WHERE a.acceso='S' AND a.usuario=${usuario} AND b.modulo=${modulo} ";
				$mSQL .= "AND b.secu = ${opcion}";
				if($CI->datasis->dameval($mSQL) > 0)
					return true;
				else
					return false;
			}
		}
	}

	// Crea opcion en tmenus
	function creaentmenus( $modulo, $opcion, $titulo, $mensaje ){
		$CI =& get_instance();
		$mSQL = "SELECT COUNT(*) FROM tmenus WHERE modulo='".$modulo."' AND proteo='".$opcion."'";
		if ( $this->dameval($mSQL) == 0 ) {
			$secu = $this->dameval('SELECT MAX(secu) FROM tmenus WHERE modulo="'.$modulo.'"');
			if ( $secu > 0 ) $secu++; else $secu = 1;
			$CI->db->query("INSERT INTO tmenus SET modulo='".$modulo."', secu=".$secu.", titulo=".$CI->db->escape($titulo).", mensaje=".$CI->db->escape($mensaje).", ejecutar='".$opcion."', proteo='".$opcion."'");
		}
	}


	//Convierte una consulta a un array
	function consularray($mSQL){
		$bote = array();
		$ncampo = array();
		$CI =& get_instance();
		$mc = $CI->db->query($mSQL);
		foreach ($mc->list_fields() as $field)
			array_push($ncampo, $field);
		if ($mc->num_rows() > 0){
			foreach( $mc->result_array() as $row )
				$bote[$row[$ncampo[0]]]=$row[$ncampo[1]];
		}
		return $bote;
	}

	function form2uri($clase,$metodo,$parametros){
		$out='';
		if (is_array($parametros)){
			foreach ($parametros as $value) {
			$out .= "+this.form.$value.value+'/'";
			}
		}else
			$out="+this.form.$parametros.value+'/'";
		$out="'".base_url()."$clase/$metodo/'$out";
		return (" location.href=$out;");
	}

	// Busca iva vigente para la fecha
	function ivaplica($mfecha=NULL){
		if(empty($mfecha)) $mfecha=date('Ymd');
		$CI =& get_instance();
		$dbmfecha = $CI->db->escape($mfecha);
		$qq = $CI->db->query("SELECT 0 exento, tasa, redutasa, sobretasa FROM civa WHERE fecha <= ${dbmfecha} ORDER BY fecha DESC LIMIT 1");
		$rr = $qq->row_array();
		return $rr;
	}

	function get_uri(){
		$CI =& get_instance();
		$arr=array('formatos','reportes');
		if(in_array($CI->router->fetch_class(),$arr))
			$uri=$CI->router->fetch_directory().$CI->router->fetch_class().'/'.$CI->router->fetch_method().'/'.$CI->uri->segment(3);
		else
			$uri=$CI->router->fetch_directory().$CI->router->fetch_class().'/'.$CI->router->fetch_method();
		return $uri;
	}

	function modbus($modbus,$id='',$width=800,$height=600,$puri=''){
		$CI =& get_instance();
		$uri=$this->get_uri();
		//$uri  =$CI->uri->uri_string();
		$tabla=$modbus['tabla'];
		$parametros=serialize($modbus);

		$data=array();
		if(empty($id)) $id=$modbus['tabla'];
		$dbid = $CI->db->escape($id);
		$dburi= $CI->db->escape($uri);

		$idt=$this->dameval("SELECT id FROM modbus WHERE idm=${dbid} AND uri=${dburi}");
		if(!empty($idt)){
			$paradb= $this->dameval("SELECT parametros FROM modbus WHERE id=${idt}");
			if($paradb!=$parametros){
				$dbparametros=$CI->db->escape($parametros);
				$mSQL="UPDATE modbus SET parametros = ${dbparametros} WHERE idm=${dbid} AND uri=${dburi}";
				$CI->db->query($mSQL);
			}
		}else{
			$CI->db->set('uri', $uri);
			$CI->db->set('idm', $id);
			$CI->db->set('parametros', $parametros);
			$CI->db->insert('modbus');
			$idt=$CI->db->insert_id();
		}

		return("<a href='javascript:void(0);'onclick=\"vent=window.open('".site_url("buscar/index/${idt}/${puri}")."','ventbuscar${id}','width=${width},height=${height},scrollbars=Yes,	status=Yes,resizable=Yes,screenx=5,screeny=5');vent.focus();document.body.setAttribute('onUnload','vent.close();');\">".image('system-search.png',$modbus['titulo'],array('border'=>'0')).'</a>');
	}

	function p_modbus($modbus,$puri='',$width=800,$height=600,$id=''){
		$CI =& get_instance();
		$uri=$this->get_uri();
		$tabla=$modbus['tabla'];
		$parametros=serialize($modbus);

		$data=array();
		if(empty($id)) $id=$modbus['tabla'];
		$dbid = $CI->db->escape($id);
		$dburi= $CI->db->escape($uri);

		$idt=$this->dameval("SELECT id FROM modbus WHERE idm=${dbid} AND uri=${dburi}");
		if(!empty($idt)){
			$paradb= $this->dameval("SELECT parametros FROM modbus WHERE id=${idt}");
			if($paradb!=$parametros){
				$dbparametros=$CI->db->escape($parametros);
				$mSQL="UPDATE modbus SET parametros = ${dbparametros} WHERE idm=${dbid} AND uri=${dburi}";
				$CI->db->query($mSQL);
			}
		}else{
			$CI->db->set('uri', $uri);
			$CI->db->set('idm', $id);
			$CI->db->set('parametros', $parametros);
			$CI->db->insert('modbus');
			$idt=$CI->db->insert_id();
		}
		return(
"<a
	href='javascript:void(0);'
	onclick=\"
		vent=window.open(
			'".site_url("buscar/index/${idt}/${puri}")."',
			'ventbuscar${id}',
			'width=$width,height=$height,scrollbars=Yes,status=Yes,resizable=Yes,screenx=5,screeny=5'
		);
		vent.focus();
		document.body.setAttribute(
			'onUnload',
			'if(typeof(vent)==\'object\') vent.close();'
		);

	\"
>".image('system-search.png',$modbus['titulo'],array('border'=>'0')).'</a>');
		//return("<a href='javascript:void(0);' onclick=\"vent=window.open('".site_url("buscar/index/$idt/$puri")."','ventbuscar$id','width=$width,height=$height,scrollbars=Yes,status=Yes,resizable=Yes,screenx=5,screeny=5'); vent.focus();\">".image('system-search.png',$modbus['titulo'],array('border'=>'0')).'</a>');
	}

	function periodo($mTIPO, $mFECHA ) {
		$perido=array(1 =>$mFECHA);
		$mFECHA=explode('-',$mFECHA);

		switch ($mTIPO) {
			case 'S':
				$perido[0]=date("Y-m-d",mktime(0, 0, 0, $mFECHA[1], $mFECHA[2]-7, $mFECHA[0]));
				break;
			case 'B':
				$perido[0]=date("Y-m-d",mktime(0, 0, 0, $mFECHA[1], $mFECHA[2]-13, $mFECHA[0]));
				break;
			case 'Q':
				if ($mFECHA[1]>15)
					$perido[0]=date("Y-m-d",mktime(0, 0, 0, $mFECHA[1], 16, $mFECHA[0]));
				else
					$perido[0]=date("Y-m-d",mktime(0, 0, 0, $mFECHA[1], 1, $mFECHA[0]));
				break;
			case 'M':
				$perido[0]=date("Y-m-d",mktime(0, 0, 0, date("m"), 1, date("Y")));
				break;
			default:
				$perido[0]=$perido[1];
		}
		return $perido;
	}

	//******************************************************************
	//       Total de Niveles en el formato
	//
	function nivel(){
		$formato=$this->dameval('SELECT formato FROM cemp LIMIT 1');
		$formato=explode('.',$formato);
		return count($formato);
	}

	//******************************************************************
	//       Total de caracteres de un nivel
	//
	function lennivel( $n = 1){
		$formato=$this->dameval('SELECT formato FROM cemp LIMIT 1');
		$formato = explode('.',$formato);
		$meco = '';
		if ( $n > count($formato) )
			$n = count($formato);
		$lon = $n;
		if ($n > 1){
			$lon = $lon-1;
			for($i=0; $i < $n ;$i++ ) {
				$lon += strlen($formato[$i]);
				$meco .= $formato[$i].' ';
			}
		} else
			$lon = 1;
		return $lon;
	}


	function formato_cpla(){
		$formato=$this->dameval('SELECT formato FROM cemp LIMIT 0,1');
		$qformato='%';
		for($i=1;$i<substr_count($formato, '.')+1;$i++) $qformato.='.%';
		return $qformato;
	}

	function prox_imenu($mod=''){
		$mSQL  = "SELECT bbb.hexa FROM (";
		$mSQL .= "SELECT max(b.valor+1) siguiente ";
		$mSQL .= "FROM intramenu a JOIN serie b ON a.modulo=b.hexa ";
		if($mod==''){
			$mSQL .= "WHERE length(a.modulo)=1 ) aaa ";
		} else {
			$mSQL .= "WHERE MID(a.modulo,1,1)='$mod' AND length(a.modulo)=3 ) aaa";
		}
		$mSQL .= "JOIN serie bbb WHERE bbb.valor=aaa.siguiente ";

		$return = $this->dameval($mSQL);
	}

	//******************************************************************
	// Proximo Numero de documento en el banco
	//
	function banprox($codban){
		$CI =& get_instance();
		$dbcodban=$CI->db->escape($codban);
		$tipo=$this->dameval("SELECT tbanco FROM banc WHERE codbanc=${dbcodban}");
		if($tipo != 'CAJ'){
			$nom='nBAN'.$codban;
			while(true){
				$numero=$this->fprox_numero($nom,12);
				$dbnumero=$CI->db->escape($numero);
				$mSQL = "SELECT COUNT(*) AS n FROM bmov WHERE numero=${dbnumero}";
				$query= $CI->db->query($mSQL);
				$row  = $query->first_row('array');
				if($row['n']==0) break;
			}
			return $numero;
		}else{
			$mSQL  = "UPDATE banc SET proxch=LPAD(COALESCE(proxch,0)+1,12,'0')  WHERE codbanc=${dbcodban}";
			$CI->db->simple_query($mSQL);
			$numero = $this->dameval("SELECT proxch FROM banc WHERE codbanc=${dbcodban}");
			while(true){
				$mSQL  = "UPDATE banc SET proxch=LPAD(COALESCE(proxch,0)+1,12,'0') WHERE codbanc=${dbcodban}";
				$cana  = intval($this->dameval("SELECT COUNT(*) AS cana FROM bmov WHERE codbanc=${dbcodban} AND numero='${numero}'"));
				if($cana == 0){
					break;
				}
				$mSQL  = "UPDATE banc SET proxch=LPAD(COALESCE(proxch,0)+1,12,'0') WHERE codbanc=${dbcodban}";
				$CI->db->simple_query($mSQL);
				$numero = $CI->datasis->dameval("SELECT proxch FROM banc WHERE codbanc=${dbcodban}");
			}
			return $numero;
		}
		return false;
	}

	//******************************************************************
	// Reversa movimiento de banco
	function reverbmov( $id = 0 ){
		$id = intval($id);
		if ( $id > 0 ){
			$CI =& get_instance();
			$mSQL = "SELECT COUNT(*) FROM bmov WHERE id=${id}";
			if ( $this->dameval($mSQL) == 1 ){
				$reg = $this->damereg("SELECT * FROM bmov WHERE id=${id}");
				if ( $reg['tipo_op'] == 'DE' || $reg['tipo_op'] == 'NC' )
					$this->actusal($reg['fondo'], $reg['fecha'], -$reg['monto'] );
				else
					$this->actusal($reg['fondo'], $reg['fecha'], $reg['monto'] );

				$CI->db->query("DELETE FROM bmov WHERE id=${id}");
			}
		}
	}

	//******************************************************************
	// GUARDA DATOS DE SESION EN MYSQL
	function guardasesion($datos){
		$CI =& get_instance();

		$mSQL = "CREATE TABLE IF NOT EXISTS data_sesion (
			id INT(11) NULL AUTO_INCREMENT,
			sesionid VARCHAR(40) NULL,
			data1 TEXT NULL, data2 TEXT NULL, data3 TEXT NULL, data4 TEXT NULL,
			fecha TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id), UNIQUE INDEX sesion (sesionid)
			)DEFAULT CHARSET 'latin1' ENGINE=MyISAM ";
		$CI->db->simple_query($mSQL);

		$id = $CI->session->userdata('session_id');

		$mSQL = $CI->db->insert_string("data_sesion", array("sesionid"=>$id));
		$CI->db->simple_query($mSQL);

		$mSQL = $CI->db->update_string('data_sesion', $datos, "sesionid='$id'");
		$CI->db->simple_query($mSQL);
		return $this->dameval("SELECT id FROM data_sesion WHERE sesionid='$id'");
	}

	// GUARDA DATOS DE SESION EN MYSQL
	function damesesion($id = 0){
		$CI =& get_instance();
		$mSQL = "CREATE TABLE IF NOT EXISTS data_sesion (
			id INT(11) NULL AUTO_INCREMENT,
			sesionid VARCHAR(40) NULL,
			data1 TEXT NULL, data2 TEXT NULL, data3 TEXT NULL, data4 TEXT NULL,
			fecha TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id), UNIQUE INDEX sesion (sesionid)
			)DEFAULT CHARSET 'latin1' ENGINE=MyISAM ";

		$CI->db->simple_query($mSQL);

		if ( $id == 0)
			$id = $CI->session->userdata('session_id');

		$mSQL = "SELECT data1, data2, data3, data4 FROM data_sesion WHERE sesionid='$id'";
		$query = $CI->db->query($mSQL);
		return $query->row_array();
	}

	function llenacombo($mSQL){
		$CI =& get_instance();
		$query = $CI->db->query($mSQL);
		$coma = '';
		$opciones = '';
		if ($query->num_rows() > 0){
			$colu = array();
			foreach( $query->list_fields() as $campo ) {
				$colu[] = $campo;
			}
			foreach ($query->result_array() as $row){
				$opciones .= $coma."['".trim($row[$colu[0]])."','".trim($row[$colu[1]])."']";
				$coma = ', ';
			}
		}
		$query->free_result();
		return $opciones;
	}

	function llenaopciones($mSQL, $todos=false, $id='', $css='', $seleccion = array() ){
		$CI =& get_instance();
		$query = $CI->db->query($mSQL);
		$opciones = '';
		$colu = array();

		$style  = (!empty($css))? 'style=\''.htmlentities($css).'\'': '' ;
		if(!empty($id)){
			$select = '<select id="'.$id.'" name="'.$id.'" '.$style.'>';
		}else{
			$select = "<select ${style} >";
		}
		foreach( $query->list_fields() as $campo ) {
			$colu[] = $campo;
		}
		if ($query->num_rows() > 0){
			foreach ($query->result_array() as $row){
				if(array_search($row[$colu[0]], $seleccion)===false)
					$opciones .= "<option value=\"". htmlentities($row[$colu[0]])."\">". htmlentities (utf8_encode(trim($row[$colu[1]])))."</option>";
				else
					$opciones .= "<option selected value=\"". htmlentities($row[$colu[0]])."\">". htmlentities (utf8_encode(trim($row[$colu[1]])))."</option>";
			}
		}
		$query->free_result();
		if ( $todos ){
			return $select.'<option value="-">Seleccione</option>'.$opciones.'</select>';
		} else {
			return $select.$opciones.'</select>';
		}
	}

	//******************************************************************
	//
	function llenaopsel($arre, $todos=false, $id='' ){
		$CI =& get_instance();
		$opciones = '';
		$colu = array();
		$select = '<select>';
		if ( !empty($id)) $select = '<select id="'.$id.'" name="'.$id.'">';

		foreach( array_keys($arre) as $campo ) {
			$opciones .= "<option value=\"". htmlentities($campo)."\">". htmlentities(utf8_encode(trim($arre[$campo])))."</option>";
		}

		if ( $todos ){
			return $select.'<option value="-">Seleccione</option>'.$opciones.'</select>';
		} else {
			return $select.$opciones.'</select>';
		}
	}


	function llenadias( $id = "fdias"){
		$select  = "<select id='".$id."' name='".$id."'>";
		$select .= "<option value='2'>Lunes    </option>";
		$select .= "<option value='3'>Martes   </option>";
		$select .= "<option value='4'>Miercoles</option>";
		$select .= "<option value='5'>Jueves   </option>";
		$select .= "<option value='6'>Viernes  </option>";
		$select .= "<option value='7'>Sabado   </option>";
		$select .= "<option value='1'>Domingo  </option>";
		$select .= '</select>';
		return $select;
	}

	function llenajqselect($mSQL, $todos=false, $defe='' ){
		$CI =& get_instance();
		$query = $CI->db->query($mSQL);
		$colu = array();
		if ( $todos )
			$arreglo = '{ "'.$defe.'":"SELECCIONE", ';
		else
			$arreglo = '{ ';
		foreach( $query->list_fields() as $campo ) {
			$colu[] = $campo;
		}
		if($query->num_rows() > 0){
			foreach ($query->result_array() as $row){
				$arreglo .= "\"".addslashes(trim($row[$colu[0]]))."\":\"".addslashes(utf8_encode(trim($row[$colu[1]])))."\", ";
			}
		}
		$query->free_result();
		$arreglo .= ' }';
		return $arreglo;
	}

	function controladores(){
		$CI =& get_instance();
		$CI->load->helper('directory');
		$map = directory_map('./system/application/controllers/', false);
		return $map;

	}

	function actusal($codbanc, $fecha, $monto){
		$CI =& get_instance();

		$fecha = intval(substr(preg_replace('/[^0-9]+/','',trim($fecha)),0,8));
		$anno  = substr($fecha,0,4);
		$dbcodbanc = $CI->db->escape($codbanc);

		// Actualiza el saldo
		$mSQL = "UPDATE banc SET saldo=saldo+(${monto}) WHERE codbanc=${dbcodbanc}";
		$ban  = $CI->db->simple_query($mSQL);
		if($ban==false) memowrite($mSQL,'actusal');

		// SI NO EXISTE LO CREA
		$mSQL = "SELECT COUNT(*) AS cana FROM bsal WHERE codbanc=${dbcodbanc} AND ano=${anno}";
		$cana = $this->dameval($mSQL);
		$cana = intval($cana);
		if($cana == 0){
			$inicial = $this->bsaldant($codbanc,$anno.'01');
			//$mSQL = "INSERT INTO bsal SET codbanc=${dbcodbanc} AND ano=${anno}";
			//$ban  = $CI->db->simple_query($mSQL);
			//if($ban==false) memowrite($mSQL,'actusal');

			//SALDO INICIAL
			//$mSQL   = "SELECT saldo+saldo01+saldo02+saldo03+saldo04+saldo05+saldo06+saldo07+saldo08+saldo09+saldo10+saldo11+saldo12 AS val ";
			//$mSQL  .= "FROM bsal WHERE codbanc=${dbcodbanc} ORDER BY ano DESC";
			//$mSALDO = $this->dameval($mSQL);
		}
		$nomsal = 'saldo'.substr($fecha,4,2);
		$mSQL   = "UPDATE `bsal` SET `${nomsal}`=`${nomsal}`+(${monto}) WHERE `codbanc`=${dbcodbanc} AND `ano`=${anno}";
		$ban    = $CI->db->simple_query($mSQL);
		if($ban==false) memowrite($mSQL,'actusal');
		//$sql='CALL sp_actusal('.$CI->db->escape($banco).",'$fecha',$monto)";
	}



	//******************************************************************
	//  CARGA CANTIDAD ACTUALIZANDO MAESTRO Y DETALLE
	//
	function sinvcarga($mCODIGO, $mALMA, $mCANTIDAD){
		$CI =& get_instance();
		if(empty($mALMA)) $mALMA = $this->traevalor('ALMACEN');
		if(empty($mALMA)) $mALMA = $this->dameval("SELECT ubica FROM caub WHERE gasto='N' AND invfis='N' ORDER BY ubica LIMIT 1");
		$dbmALMA = $CI->db->escape($mALMA);
		$mGASTO  = trim($this->dameval("SELECT gasto FROM caub WHERE ubica=${dbmALMA}"));
		if($mGASTO == 'S'){
			$mSQL = "DELETE FROM itsinv WHERE alma=${dbmALMA}";
			$CI->db->simple_query($mSQL);
			return;
		}
		if($mCANTIDAD==0) return;
		$codigoesc = $CI->db->escape($mCODIGO);

		// Verifica si el articulo es servicio
		$mSQL  = 'SELECT MID(tipo,1,1) AS tipo, enlace, fracci, derivado FROM sinv WHERE codigo='.$codigoesc;
		$query = $CI->db->query($mSQL);
		if($query->num_rows()<=0) return;
		$mREG      = $query->row_array();
		$mTIPO     = strtoupper($mREG['tipo']);
		$mFRACCI   = floatval($mREG['fracci']);
		$mDERIVADO = trim($mREG['derivado']);
		$mENLACE   = trim($mREG['enlace']);
		$dbmENLACE = $CI->db->escape($mENLACE);

		// Servicio no descuenta
		if($mTIPO == 'S') return;

		$mSQL = "UPDATE sinv SET existen=existen+(${mCANTIDAD}) WHERE codigo=${codigoesc}";
		$CI->db->simple_query($mSQL);

		// Revisa si existe en itsinv
		$c = $this->dameval("SELECT COUNT(*) AS c FROM itsinv WHERE codigo=${codigoesc} AND alma=${dbmALMA}");
		$c = intval($c);
		if($c==0){
			$mSQL = $CI->db->query("INSERT INTO itsinv SET codigo=${codigoesc}, alma=${dbmALMA}, existen=0");
			$CI->db->simple_query($mSQL);
		}

		// Actualiza itsinv
		$mSQL = "UPDATE itsinv SET existen=existen+(${mCANTIDAD}) WHERE codigo=${codigoesc} AND alma=${dbmALMA}";
		$CI->db->simple_query($mSQL);

		// Verifica si es menor que 0
		if($mTIPO=='F' && !empty($mENLACE) && $mCANTIDAD<0 && $mFRACCI!=0){
			// Si existe el enlace
			$c = $this->dameval("SELECT COUNT(*) AS c FROM sinv WHERE codigo=${dbmENLACE}");
			$c = intval($c);
			if($c==1){
				$mEXISTEN = $this->dameval("SELECT existen FROM itsinv WHERE codigo=${codigoesc} AND alma=${dbmALMA}");
				$mEXISTEN = floatval($mEXISTEN);
				// Si es menor que 0 calcula la necesidad
				if($mEXISTEN<0){
					// Cuantas necesita?
					if($mFRACCI>0){
						$mNECE = ceil(abs($mEXISTEN)/$mFRACCI);
						$descu = $mNECE*$mFRACCI;
					}else{
						$mNECE = round(abs($mEXISTEN*$mFRACCI),0);
						$descu = $mNECE/abs($mFRACCI);
					}

					// Suma la fraccion
					$mSQL = "UPDATE itsinv SET existen=existen+(${descu}) WHERE codigo=${codigoesc} AND alma=${dbmALMA}";
					$CI->db->simple_query($mSQL);

					$mSQL = "UPDATE sinv SET existen=existen+(${descu}) WHERE codigo=${codigoesc}";
					$CI->db->simple_query($mSQL);

					// Descuenta la caja
					$mSQL = "UPDATE itsinv SET existen=existen-(${mNECE}) WHERE codigo=${dbmENLACE} AND alma=${dbmALMA}";
					$CI->db->simple_query($mSQL);

					$mSQL = "UPDATE sinv SET existen=existen-(${mNECE}) WHERE codigo=${dbmENLACE}";
					$CI->db->simple_query($mSQL);

					// Guarda la transferencia
					$mSQL = "INSERT INTO `trafrac` (`codigo`, `enlace`, `cantidad`, `fraccion`, `alma`,`fecha`) VALUES (${codigoesc},${dbmENLACE},${mNECE},${descu},${dbmALMA}, CURDATE())";
					$CI->db->simple_query($mSQL);
				}
			}
		}
	}

	//******************************************************************
	//      Manda los Reportes
	//
	function listados($modulo, $tipo = 'JQ'){
		$CI         =& get_instance();
		$usuario    =  $CI->session->userdata('usuario');
		$reposcript =  $listados = '';

		if(!$this->sidapuede($modulo,'LISTADO%')) return '';

		$mSQL="UPDATE tmenus SET ejecutar=REPLACE(ejecutar,"."'".'( "'."','".'("'."') WHERE modulo LIKE '%LIS'";
		$CI->db->simple_query($mSQL);

		$mSQL="UPDATE tmenus SET ejecutar=REPLACE(ejecutar,"."'".'" )'."','".'")'."') WHERE modulo LIKE '%LIS'";
		$CI->db->simple_query($mSQL);

		$arr_list = array();
		if($modulo){
			$modulo=strtoupper(trim($modulo));

			$CI->db->_escape_char='';
			$CI->db->_protect_identifiers=false;

			$CI->db->select("a.secu, a.titulo, a.mensaje, MID(a.ejecutar, 10,(LOCATE('\"',a.ejecutar,10)+LOCATE('\\'',a.ejecutar,10))-10) AS nombre");
			$CI->db->from('tmenus    a');
			$CI->db->join('reportes  d',"MID(a.ejecutar, 10,(LOCATE('\"',a.ejecutar,10)+LOCATE('\\'',a.ejecutar,10))-10)=d.nombre");
			$CI->db->where('a.modulo',$modulo.'LIS');
			$CI->db->like('a.ejecutar','REPOSQL', 'after');
			$CI->db->orderby('a.secu');

			if(!$this->essuper()){
				$CI->db->join('sida      b','a.codigo=b.modulo');
				$CI->db->where('b.acceso','S');
				$CI->db->where('b.usuario',$CI->session->userdata('usuario'));
			}

			$i = 0;
			$query = $CI->db->get();
			if($tipo=='E'){ // EXTJ SENCHA
				if($query->num_rows() > 0) {
					foreach ($query->result_array() as $row){
						$listados .= "\t\t{ id:'".$row['secu']."', titulo:'".$row['titulo']."', nombre:'".$row['nombre']."' },\n";
						$i = $row['secu'];
					}
				}

				$query->free_result();
				$CI->db->_protect_identifiers=false;
				$CI->db->select('a.titulo, a.mensaje, TRIM(a.nombre) AS nombre');
				$CI->db->from('intrarepo a');
				$CI->db->join('tmenus    b',"CONCAT(a.modulo,'LIS')=b.modulo AND b.ejecutar LIKE CONCAT('%',a.nombre,'%')",'left');
				$CI->db->where('b.codigo IS NULL');
				$CI->db->where('a.modulo',$modulo);
				$CI->db->where('a.activo','S');
				$CI->db->orderby('a.titulo');
				$query = $CI->db->get();

				if($query->num_rows()>0){
					foreach ($query->result_array() as $row){
						$i++;
						$listados .= "{ id:'".$i."', titulo:'".$row['titulo']."', nombre:'".$row['nombre']."' },";
					}
				}
				$query->free_result();

				$reposcript = "
	var storeListado = Ext.create('Ext.data.ArrayStore', {autoDestroy: true,storeId: 'listadoStore',idIndex: 0,fields: [ 'numero', 'nombre', 'reporte' ],	data: [".$listados."]});
	function renderRepo(value, p, record) {var mreto='';if ( record.data.numero == '-' ){ mreto = '<div style=\'background-color:#BCEFBC;text-weight:bold;align:center;\'>{0}</div>';} else { mreto = '<a href=\'javascript:void(0);\' onclick=\"window.open(\''+urlApp+'reportes/ver/{1}\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx='+mxs+',screeny='+mys+'\');\" heigth=\"600\">{0}</a>';}return Ext.String.format(mreto,value,record.data.reporte);}
	var gridListado = Ext.create('Ext.grid.Panel', {title: 'Listados',store: storeListado,width: '199',columns: [{ header: 'Nro.',   dataIndex: 'numero', width:  30 },{ header: 'Nombre de los Reportes', dataIndex: 'nombre', width: 169, renderer: renderRepo },{ header: 'Rep.',   dataIndex: 'reporte', hidden:  true }]});
";
			}else{  //JQGRID
				if($query->num_rows()>0){
					foreach ($query->result_array() as $row){
						$i = $row['secu'];
						$nombre = trim($row['nombre']);
						if(!in_array($nombre,$arr_list)){
							$arr_list[] = $nombre;
							$listados .= "\t\t{ id:'".$i."', titulo:'".$row['titulo']."', nombre:'".$nombre."' },\n";
						}
					}
				}
				$query->free_result();
				$CI->db->_protect_identifiers=false;
				$CI->db->select('a.titulo, a.mensaje, TRIM(a.nombre) AS nombre');
				$CI->db->from('intrarepo a');
				$CI->db->join('tmenus    b',"CONCAT(a.modulo,'LIS')=b.modulo AND b.ejecutar  REGEXP   CONCAT('[\\'\"]',a.nombre,'[\\'\"]')",'left');
				$CI->db->where('b.codigo IS NULL');
				$CI->db->where('a.modulo',$modulo);
				$CI->db->where('a.activo','S');
				$CI->db->orderby('a.titulo');
				$query = $CI->db->get();

				if($query->num_rows()>0){
					foreach ($query->result_array() as $row){
						$nombre = trim($row['nombre']);
						if(!in_array($nombre,$arr_list)){
							$i++;
							$titulo = (preg_match('//u', $row['titulo']))? $row['titulo'] : utf8_encode($row['titulo']);
							$listados .= "\t\t{ id:'".$i."', titulo:'".$titulo."', nombre:'".$nombre."' },\n";
						}
					}
				}
				if(!empty($listados)){
					$reposcript = "var datalis = [\n".$listados."\n\t];";
				}else{
					$reposcript = '';
				}
				$query->free_result();
			}
		}
		return $reposcript;
	}


	//******************************************************************
	//      Manda Otras Funciones
	//
	function otros( $modulo, $tipo = 'JQ' ){
		$CI =& get_instance();
		$usuario    = trim($CI->session->userdata('usuario'));
		$dbusuario  = $CI->db->escape($usuario);

		if ( !$this->sidapuede($modulo,'OTROS%') ) return '';

		if ( ! $this->iscampo('tmenus','proteo') ) {
			$CI->db->simple_query('ALTER TABLE tmenus ADD COLUMN proteo TEXT NULL');
		}

		$mSQL="UPDATE tmenus SET ejecutar=REPLACE(ejecutar,"."'".'( "'."','".'("'."') WHERE modulo LIKE '%OTR'";
		$CI->db->simple_query($mSQL);

		$mSQL="UPDATE tmenus SET ejecutar=REPLACE(ejecutar,"."'".'" )'."','".'")'."') WHERE modulo LIKE '%OTR'";
		$CI->db->simple_query($mSQL);

		$Otros  = '';
		$Otros1 = '';

		if($modulo){
			$modulo = strtoupper($modulo);
			$CI->db->_escape_char = '';
			$CI->db->_protect_identifiers = false;

			if($this->essuper()){
				$mSQL  = 'SELECT a.secu, a.titulo, a.mensaje, a.proteo ';
				$mSQL .= 'FROM tmenus a ';
				$mSQL .= "WHERE a.modulo='${modulo}OTR' AND CHAR_LENGTH(a.proteo)>1 ORDER BY a.secu";
			}else{
				$mSQL  = 'SELECT a.secu, a.titulo, a.mensaje, a.proteo ';
				$mSQL .= 'FROM tmenus a JOIN sida b ON a.codigo=b.modulo ';
				$mSQL .= "WHERE b.acceso='S' AND b.usuario=${dbusuario}";
				$mSQL .= "AND a.modulo='${modulo}OTR' AND CHAR_LENGTH(a.proteo)>1 ORDER BY a.secu";
			}
			$query = $CI->db->query($mSQL);

			if ($query->num_rows() > 0) {
				foreach ($query->result_array() as $row)
				{
					$Otros .= "\t\t{ id:'".$row['secu']."', titulo:'".trim($row['titulo'])."', proteo: '".trim($row['proteo'])."'},\n";
				}
				$Otros1 = "var dataotr = [\n".$Otros."\t];";
			} else {
				$Otros .= "\t\t{ id:'0',titulo:'No tiene Funciones',proteo:'' }\n";
				$Otros1 = "";
			}
			$query->free_result();
		}
		return $Otros1;
	}

	//******************************************************************
	// Genera un jqgrid Completo
	//
	function jqgridsimplegene($tabla, $contro, $directo, $id){
		$CI =& get_instance();
		$query = $CI->db->query("DESCRIBE $tabla");
		$i = 0;
		if ($query->num_rows() > 0){
			$str  = '$("#'.$id.'").jqGrid({ '."\n";
			$str .= '	url:\''.$directo.'/'.$contro.'/'.$id.'/g\','."\n";
			$str .= '	ajaxGridOptions: { type: "POST"}, '."\n";
			$str .= '	jsonReader: { root: "data", repeatitems: false}, '."\n";
			$str .= '	datatype: "json", '."\n";
			$str .= '	hiddengrid: true,'."\n";
			$str .= '	width: 190,'."\n";
			$str .= '	height: 100,'."\n";
			$str .= '	colNames:[';
			$tieneid = false;
			$cols = '		{name:\'id\',index:\'id\', width:10}, '."\n";
			$str .= "'id'";
			$long = 40;
			foreach ($query->result() as $row){
				if ( $row->Field == 'id')
					$tieneid = false;
				else {
					$str .= ", '".$row->Field."'";
					//Calcula la Longitud
					if ( $row->Type == 'date' or $row->Type == 'timestamp' ) {
						$long = '70'."\n";
					} elseif ( substr($row->Type,0,7) == 'decimal' or substr($row->Type,0,3) == 'int'  ) {
						$long = '70'."\n";
					} elseif ( substr($row->Type,0,7) == 'varchar' or substr($row->Type,0,4) == 'char'  ) {
						$long = str_replace(array('varchar(','char(',')'),"", $row->Type)*7;
						if ( $long > 200 ) $long = 200;
						if ( $long < 40 ) $long = 40;
					} elseif ( $row->Type == 'text' ) {
						$long = 250;
					}
					//Llena las Columnas
					$cols .= '		{name:\''.$row->Field.'\',index:\''.$row->Field.'\', width:'.$long.', editable:true},'."\n";
				}
			}
			$str .= '],'."\n";
			$str .= '	colModel:['."\n";
			$str .= $cols;
			$str .= '	],'."\n";

			$str .= '	rowNum:10,'."\n";
			$str .= '	rowList:[10,20,30],'."\n";
			$str .= '	pager: \'#p'.$id.'\', '."\n";

			$str .= '	sortname: \'id\', '."\n";
			$str .= '	viewrecords: true, '."\n";
			$str .= '	sortorder: "desc", '."\n";
			$str .= '	editurl: \''.$directo.'/'.$contro.'/'.$id.'/s\','."\n";
			$str .= '	caption: "Using navigator" '."\n";
			$str .= '}); '."\n";

			$str .= '$("#'.$id.'").jqGrid(\'navGrid\',"#p'.$id.'",{edit:false,add:false,del:false}); '."\n";
			$str .= '$("#'.$id.'").jqGrid(\'inlineNav\',"#p'.$id.'");'."\n";

			return $str;
		}
	}

	//******************************************************************
	// Genera un jqgrid Completo
	//
	function jqsimpleform($tabla, $contro, $directo, $id){
		$tab1 = "\t";
		$tab2 = "\t\t";
		$tab3 = "\t\t\t";

		$CI =& get_instance();
		$query = $CI->db->query("DESCRIBE $tabla");
		$i = 0;
		if ($query->num_rows() > 0){

			$str = '
		// Boton de Agregar
		$bodyscript .= \'
		$("#'.$id.'").click(function(){
			$.post("\'.site_url(\''.$directo.'/'.$contro.'/'.$id.'form\').\'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 450, width: 510, title: "'.$id.'"});
				$("#fshow").dialog( "open" );
			});
		});\';
			';


			$str .= '
	//******************************************************************
	// Forma de Grupos
	//
	function '.$id.'form(){
		$grid  = new $this->jqdatagrid;
		$editar = \'true\';

		// ejemplos de dropdown
		//$mSQL  = "SELECT id, CONCAT(codigo,\' \',nombre) nombre FROM tabla ORDER BY codigo";
		//$cargo = $this->datasis->llenajqselect($mSQL, true );

		//$activo = \'\'{"S": "Activo", "N": "Inactivo"}\'\';
		';

			$str .= '
		$grid->addField(\'id\');
		$grid->label(\'Id\');
		$grid->params(array(
			\'align\'         => "\'center\'",
			\'hidden\'        => \'true\',
			\'frozen\'        => \'true\',
			\'width\'         => 40,
			\'editable\'      => \'false\',
			\'search\'        => \'false\'
		));
		';

			foreach ($query->result() as $row){
				if ( $row->Field != 'id') {
					$str .= $tab2.'$grid->addField(\''.$row->Field.'\');'."\n";
					$str .= $tab2.'$grid->label(\''.ucfirst($row->Field).'\');'."\n";

					$str .= $tab2.'$grid->params(array('."\n";
					$str .= $tab3.'\'search\'        => \'true\','."\n";
					$str .= $tab3.'\'editable\'      => $editar,'."\n";

					if ( $row->Type == 'date' or $row->Type == 'timestamp' ) {
						$str .= $tab3.'\'width\'         => 80,'."\n";
						$str .= $tab3.'\'align\'         => "\'center\'",'."\n";
						$str .= $tab3.'\'edittype\'      => "\'text\'",'."\n";
						$str .= $tab3.'\'editrules\'     => \'{ required:true,date:true}\','."\n";
						$str .= $tab3.'\'formoptions\'   => \'{ label:"Fecha" }\''."\n";

					} elseif ( substr($row->Type,0,7) == 'decimal' or substr($row->Type,0,3) == 'int'  ) {
						$str .= $tab3.'\'align\'         => "\'right\'",'."\n";
						$str .= $tab3.'\'edittype\'      => "\'text\'",'."\n";
						$str .= $tab3.'\'width\'         => 100,'."\n";
						$str .= $tab3.'\'editrules\'     => \'{ required:true }\','."\n";
						$str .= $tab3.'\'editoptions\'   => \'{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }\','."\n";
						$str .= $tab3.'\'formatter\'     => "\'number\'",'."\n";
						if (substr($row->Type,0,3) == 'int'){
							$str .= $tab3.'\'formatoptions\' => \'{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }\''."\n";
						} else {
							$str .= $tab3.'\'formatoptions\' => \'{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }\''."\n";
						}

					} elseif ( substr($row->Type,0,7) == 'varchar' or substr($row->Type,0,4) == 'char'  ) {
						$long = str_replace(array('varchar(','char(',')'),"", $row->Type)*10;
						$maxlong = $long/10;
						if ( $long > 200 ) $long = 200;
						if ( $long < 40 ) $long = 40;

						$str .= $tab3.'\'width\'         => '.$long.','."\n";
						$str .= $tab3.'\'edittype\'      => "\'text\'",'."\n";
						$str .= $tab3.'\'editrules\'     => \'{ required:true}\','."\n";
						$str .= $tab3.'\'editoptions\'   => \'{ size:'.$maxlong.', maxlength: '.$maxlong.' }\','."\n";

					} elseif ( $row->Type == 'text' ) {
						$long = 250;
						$str .= $tab3.'\'width\'         => '.$long.','."\n";
						$str .= $tab3.'\'edittype\'      => "\'textarea\'",'."\n";
						$str .= $tab3.'\'editoptions\'   => "\'{rows:2, cols:60}\'",'."\n";

					} else {
						$str .= $tab3.'\'width\'         => 140,'."\n";
						$str .= $tab3.'\'edittype\'      => "\'text\'",'."\n";
					}
					$str .= $tab2.'));'."\n\n";
				}
			}

			$str .= '
		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth(\'490\');
		$grid->setHeight(\'280\');

		$grid->setUrlget(site_url(\''.$directo.'/'.$contro.'/'.$id.'get\'));
		$grid->setUrlput(site_url(\''.$directo.'/'.$contro.'/'.$id.'set\'));

		$mgrid = $grid->deploy();

		$msalida  = \'&lt;script type="text/javascript">\'."\n";
		$msalida .= \'
		$("#newapi\'.$mgrid[\'gridname\'].\'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			\'.$mgrid[\'table\'].\'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi\'.$mgrid[\'gridname\'].\'").jqGrid(\\\'navGrid\\\',  "#pnewapi\'.$mgrid[\'gridname\'].\'",{edit:false, add:false, del:true, search: false});
		$("#newapi\'.$mgrid[\'gridname\'].\'").jqGrid(\\\'inlineNav\\\',"#pnewapi\'.$mgrid[\'gridname\'].\'");
		$("#newapi\'.$mgrid[\'gridname\'].\'").jqGrid(\\\'filterToolbar\\\');
		\';

		$msalida .= \'&lt;/script&gt;\';
		$msalida .= \'&lt;div class="anexos">&lt;table id="newapi\'.$mgrid[\'gridname\'].\'">&lt;/table>\';
		$msalida .= \'&lt;div id="pnewapi\'.$mgrid[\'gridname\'].\'">&lt;/div>&lt;/div>\';

		echo $msalida;

	}
			';

			$str .= '
	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function '.$id.'get(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere(\''.$tabla.'\');
		$response   = $grid->getData(\''.$tabla.'\', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

			';

			$str .= '
	//******************************************************************
	// Guarda los cambios
	//
	function '.$id.'set(){
		$this->load->library(\'jqdatagrid\');
		$oper   = $this->input->post(\'oper\');
		$id     = intval($this->input->post(\'id\'));
		$data   = $_POST;
		$mcodp  = \'codigo\';
		$check  = 0;

		unset($data[\'oper\']);
		unset($data[\'id\']);
		if($oper == \'add\'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM '.$tabla.' WHERE codigo=".$this->db->escape($data[\'codigo\'])));
				if($check == 0){
					$this->db->insert(\''.$tabla.'\', $data);
					echo \'Registro Agregado\';

					logusu(\''.$tabla.'\',\'Registro \'.$data[\'descrip\'].\' INCLUIDO\');
				}else{
					echo "Ya existe un cargo con ese codigo";
				}
			}else{
				echo \'Fallo Agregado!!!\';
			}
		}elseif($oper == \'edit\'){
			if($id<=0){
				return false;
			}

			$nuevo  = $data[$mcodp];
			unset($data[$mcodp]);
			$this->db->where(\'id\', $id);
			$this->db->update(\''.$tabla.'\', $data);

			logusu(\''.$tabla.'\',\'Cargos \'.$nuevo.\' MODIFICADO\');
			echo $nuevo." Modificada";

		}elseif($oper == \'del\'){
			if($id<=0){
				return false;
			}
			//$this->db->where(\'id\', $id);
			$this->db->delete(\''.$tabla.'\', $id);

			logusu(\''.$tabla.'\',"Registro ELIMINADO");
			echo \'Registro Eliminado\';
		}
	}
			';

			return $str;
		}
	}


	//******************************************************************
	// Modulos del Menu de DataSIS
	//
	function menuMod(){
		$CI =& get_instance();
		$mSQL = "
		SELECT (a.codigo+10000) AS id, concat(substr(a.modulo,1,4), replace(replace(substr(a.modulo,5,16),'OTR',''),'LIS','')) modulo, -(1) AS secu, (select b.mensaje from tmenus b where ((b.modulo regexp '^[1-9][0-9]*$') and (b.ejecutar like concat('%',substr(a.modulo,1,4),replace(replace(substr(a.modulo,5,16),'OTR',''),'LIS',''),'%'))) limit 1) AS nombre from tmenus a where ((a.modulo <> 'MENUINT') and (not((a.modulo regexp '^[1-9][0-9]*$'))))
		GROUP BY concat(substr(a.modulo,1,4),replace(replace(substr(a.modulo,5,16),'OTR',''),'LIS',''))
		HAVING CONCAT('', modulo * 1 ) <> modulo
		ORDER BY modulo,secu
		";
		$query = $CI->db->query($mSQL);
		$Salida  = '';
		$Salida .= "\t\t{ id:'10000', modulo:'MENUDTS', nombre:'MENUS PRINCIPAL DATASIS' },\n";
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row)
			{
				if (trim($row['modulo']) == 'TMENUS' )
					$Salida .= "\t\t{ id:'".$row['id']."', modulo:'".trim($row['modulo'])."', nombre:'OPCIONES DEL MENUS' },\n";
				elseif (trim($row['modulo']) == 'USERS' )
					$Salida .= "\t\t{ id:'".$row['id']."', modulo:'".trim($row['modulo'])."', nombre:'USUARIOS DEL SISTEMA' },\n";
				else
					$Salida .= "\t\t{ id:'".$row['id']."', modulo:'".trim($row['modulo'])."', nombre:'".trim($row['nombre'])."' },\n";
			}
			$Salida = "var datamenu = [\n".$Salida."\t];";
		}
		$query->free_result();
		return $Salida;
	}


	//******************************************************************
	//  Convierte un Select a Data JqGrid
	//  mSQL : SQL SELECT
	//  data : Variable para colocar local data
	//
	function jqdata($mSQL,$data) {
		$CI =& get_instance();

		$colNames = '';
		$colModel = '';
		$Salida   = '';
		$Tempo    = '';

		$CI->db->_escape_char='';
		$CI->db->_protect_identifiers=false;

		$query = $CI->db->query($mSQL);

		if ($query->num_rows() > 0) {
			$i = 0;
			foreach ($query->result_array() as $row){
				//if(isset($row['id'])){
				//	$i = $row['id'];
				//	unset($row['id']);
				//}

				$titulos = array_keys($row);
				$valores = array_values($row);

				if(empty($colNames)){
					$colNames = "colNames: ['id','".implode("','",$titulos)."'],";
				}
				$Tempo .= "\t\t{ id:'".$i."'";
				$m = 0;
				foreach($titulos as $tt) {

					if(!mb_check_encoding($valores[$m],'UTF-8')){
						$valores[$m]=utf8_encode($valores[$m]);
					}

					$Tempo .= ", ${tt}:'".addslashes(trim(str_replace(array("\n","\t","\r"),'',$valores[$m])))."'";
					$m++;
				}
				$Tempo .= " },\n";
				$i++;
			}
			$Salida = "var $data = [\n".$Tempo."\t];";
		} else {
			$Salida = "";
		}
		$query->free_result();
		return array('data' => $Salida, 'colNames' => $colNames, 'i' => $i+2 ) ;
	}


	//******************************************************************
	//      Convierte un Select a Data JqGrid
	//
	function jqtablawest($nombre, $caption, $colModel,  $mSQL, $alto=200, $ancho=190) {

		$columnas = $this->jqdata($mSQL,$nombre."dat");
		//'.$columnas['colNames'].'
		$Salida = '
	$("#'.$nombre.'").jqGrid({
		datatype: "local",
		height: \''.$alto.'\',
		colModel:[{name:\'id\',index:\'id\', hidden:true},'.$colModel.'],
		multiselect: false,
		shrinkToFit: false,
		hiddengrid: true,
		width: '.$ancho.',
		rowNum:'.$columnas['i'].',
		caption: "'.$caption.'",
	});
	'.$columnas['data'].'
	for(var i=0;i<='.$nombre."dat".'.length;i++) jQuery("#'.$nombre.'").jqGrid(\'addRowData\',i+1,'.$nombre.'dat[i]);
	';
		return $Salida;
	}

	function codificautf8($query){
		$CI =& get_instance();
		if ( $CI->db->char_set == 'utf8' ) {
			$arr = array();
			foreach ( $query as $row )
			{
				$meco = array();
				foreach( $row as $idd=>$campo ) {
					$meco[$idd] = $campo;
				}
				$arr[] = $meco;
			}
		} else {
			$arr = array();
			foreach ( $query as $row)
			{
				$meco = array();
				foreach( $row as $idd=>$campo ) {
					$meco[$idd] = utf8_encode($campo);
				}
				$arr[] = $meco;
			}
		}
		return $arr;
	}

	function codificautf81($row){
			$meco = array();
			foreach( $row as $idd=>$campo ) {
				$meco[$idd] = utf8_encode($campo);
			}
		return $meco;
	}
/*
	function extjscampos($tabla){
		$CI =& get_instance();
		$query = $CI->db->query("DESCRIBE $tabla");
		$i = 0;
		$campos = '';
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				if ( $i == 0 ) {
					$campos = "'".$row->Field."'";
					$i = 1;
				} else {
					$campos .= ",'".$row->Field."'";
				}
			}
		}
		return $campos;
	}

	function extultireg($data){
		if ( array_key_exists( '0', $data['data']) ) {
			$campos = $data['data'][count($data)-1];
		} else {
			$campos = $data['data'];
		}
		return $campos;
	}
*/
	//******************************************************************
	//
	//
	function jqgcampos($mSQL){
		$CI =& get_instance();
		$query = $CI->db->query($mSQL);
		$i = 0;
		$campos = '';
		if ($query->num_rows() > 0){
			foreach ($query->result_array() as $row){
				if ( $i == 0 ) {
					$campos = implode(':',$row);
					$i = 1;
				} else {
					$campos .= ";".implode(':',$row);
				}
			}
		}
		return utf8_encode($campos);
	}

	//******************************************************************
	// Modifica Intramenu
	//
	function modintramenu( $ancho, $alto, $ejecutar, $modulo = '', $nombre = '' ){
		$CI =& get_instance();
		$mSQL = 'UPDATE intramenu SET ancho='.$ancho.', alto='.$alto.' WHERE ejecutar="'.$ejecutar.'" OR ejecutar="'.$ejecutar.'/"';
		$CI->db->query($mSQL);
		if ( $modulo != '' ){
			$tablas = $CI->db->list_tables();
			if(!in_array('modulos',$tablas))
			$CI->db->query("CREATE TABLE modulos (modulo varchar(20) NULL ,nombre varchar(50) NULL, PRIMARY KEY (modulo) ) ENGINE=MyISAM DEFAULT CHARSET=latin1");
			$mSQL = 'REPLACE INTO modulos SET modulo='.$CI->db->escape($modulo).', nombre='.$CI->db->escape($nombre);
			$CI->db->query($mSQL);
		}
	}

	//******************************************************************
	// Modifica Destino en Intramenu
	//
	function targintramenu( $target, $ejecutar ){
		$CI =& get_instance();
		$mSQL = 'UPDATE intramenu SET target="'.$target.'" WHERE ejecutar="'.$ejecutar.'" OR ejecutar="'.$ejecutar.'/"';
		$CI->db->query($mSQL);
	}


	//******************************************************************
	// Inserta Intramenu
	//
	// creaintramenu( $data = array('modulo'=>'148','titulo'=>'Punto de Ventas','mensaje'=>'Punto de Ventas','panel'=>'TRANSACCIONES','ejecutar'=>'ventas/pos','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>800,'alto'=>600)
	function creaintramenu( $data = array() ) {
		$CI =& get_instance();
		if ( !empty($data) ){
			if ( $this->dameval('SELECT COUNT(*) FROM intramenu WHERE ejecutar='.$CI->db->escape($data['ejecutar'])) == 0 ){
				if ( $this->dameval('SELECT COUNT(*) FROM intramenu WHERE modulo='.$CI->db->escape($data['modulo'])) == 0 )
					$CI->db->insert('intramenu', $data);
			}
		}
	}

	//******************************************************************
	// Lee Intramenu
	//
	function getintramenu( $ejecutar ){
		$CI =& get_instance();
		$mSQL = 'SELECT ancho, alto FROM intramenu WHERE ejecutar="'.$ejecutar.'" OR ejecutar="/'.$ejecutar.'"';
		$query = $CI->db->query($mSQL);
		if ( $query->num_rows() > 0 ){
			$row = $query->row();
			return array( $row->ancho, $row->alto );
		} else
			return array();
	}

	//******************************************************************
	// Pop up Ventana de javascript
	//
	function jwinopen($url, $ancho=800, $alto=600){
		return  'window.open(\''.$url.', \'_blank\', \'width='.$ancho.',height='.$alto.',scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-'.($ancho/2).'), screeny=((screen.availWidth/2)-'.($alto/2).')\')';
	}

	//******************************************************************
	// Recalcula Inventario
	//
	function sinvrecalcular( $mTIPO='P', $mcodigo=''){
		$CI =& get_instance();

		$dbmcodigo = $CI->db->escape($mcodigo);
		if($mTIPO == 'P'){
			$mSQL = "UPDATE sinv SET
				precio1=ROUND(pond*(100+iva)/(100-margen1),2),
				precio2=ROUND(pond*(100+iva)/(100-margen2),2),
				precio3=ROUND(pond*(100+iva)/(100-margen3),2),
				precio4=ROUND(pond*(100+iva)/(100-margen4),2),
				base1=ROUND(pond*100/(100-margen1),2),
				base2=ROUND(pond*100/(100-margen2),2),
				base3=ROUND(pond*100/(100-margen3),2),
				base4=ROUND(pond*100/(100-margen4),2)
			WHERE formcal='P' AND (100-margen1)<>0 AND (100-margen2)<>0 AND (100-margen3)<>0 AND (100-margen4)<>0 ";
			if(!empty($mcodigo)) $mSQL .= ' AND codigo = '.$dbmcodigo;
			$CI->db->query($mSQL);

			$mSQL = "UPDATE sinv SET
				precio1=ROUND(ultimo*(100+iva)/(100-margen1),2),
				precio2=ROUND(ultimo*(100+iva)/(100-margen2),2),
				precio3=ROUND(ultimo*(100+iva)/(100-margen3),2),
				precio4=ROUND(ultimo*(100+iva)/(100-margen4),2),
				base1=ROUND(ultimo*100/(100-margen1),2),
				base2=ROUND(ultimo*100/(100-margen2),2),
				base3=ROUND(ultimo*100/(100-margen3),2),
				base4=ROUND(ultimo*100/(100-margen4),2)
			WHERE formcal='U' AND (100-margen1)<>0 AND (100-margen2)<>0 AND (100-margen3)<>0 AND (100-margen4)<>0 ";
			if(!empty($mcodigo)) $mSQL .= ' AND codigo = '.$dbmcodigo;
			$CI->db->query($mSQL);


			$mSQL = "UPDATE sinv SET
				precio1=ROUND(GREATEST(ultimo,pond)*(100+iva)/(100-margen1),2),
				precio2=ROUND(GREATEST(ultimo,pond)*(100+iva)/(100-margen2),2),
				precio3=ROUND(GREATEST(ultimo,pond)*(100+iva)/(100-margen3),2),
				precio4=ROUND(GREATEST(ultimo,pond)*(100+iva)/(100-margen4),2),
				base1=ROUND(GREATEST(ultimo,pond)*100/(100-margen1),2),
				base2=ROUND(GREATEST(ultimo,pond)*100/(100-margen2),2),
				base3=ROUND(GREATEST(ultimo,pond)*100/(100-margen3),2),
				base4=ROUND(GREATEST(ultimo,pond)*100/(100-margen4),2)
			WHERE formcal='M' AND (100-margen1)<>0 AND (100-margen2)<>0 AND (100-margen3)<>0 AND (100-margen4)<>0 ";
			if(!empty($mcodigo)) $mSQL .= ' AND codigo = '.$dbmcodigo;
			$CI->db->query($mSQL);

			$mSQL = "UPDATE sinv SET
				precio1=ROUND(standard*(100+iva)/(100-margen1),2),
				precio2=ROUND(standard*(100+iva)/(100-margen2),2),
				precio3=ROUND(standard*(100+iva)/(100-margen3),2),
				precio4=ROUND(standard*(100+iva)/(100-margen4),2),
				base1=ROUND(standard*100/(100-margen1),2),
				base2=ROUND(standard*100/(100-margen2),2),
				base3=ROUND(standard*100/(100-margen3),2),
				base4=ROUND(standard*100/(100-margen4),2)
			WHERE formcal='S' AND (100-margen1)<>0 AND (100-margen2)<>0 AND (100-margen3)<>0 AND (100-margen4)<>0 ";
			if(!empty($mcodigo)) $mSQL .= ' AND codigo = '.$dbmcodigo;
			$CI->db->query($mSQL);

		}elseif($mTIPO == 'M'){
			$mSQL = "UPDATE sinv SET
				margen1=100-ROUND(pond*100/base1,2),
				margen2=100-ROUND(pond*100/base2,2),
				margen3=100-ROUND(pond*100/base3,2),
				margen4=100-ROUND(pond*100/base4,2)
			WHERE formcal='P' AND base1<>0 AND base2<>0 AND base3<>0 AND base4<>0 ";
			if(!empty($mcodigo)) $mSQL .= ' AND codigo = '.$dbmcodigo;
			$CI->db->query($mSQL);

			$mSQL = "UPDATE sinv SET
				margen1=100-ROUND(ultimo*100/base1,2),
				margen2=100-ROUND(ultimo*100/base2,2),
				margen3=100-ROUND(ultimo*100/base3,2),
				margen4=100-ROUND(ultimo*100/base4,2)
			WHERE formcal='U' AND base1<>0 AND base2<>0 AND base3<>0 AND base4<>0 ";
			if($mcodigo != '') $mSQL .= ' AND codigo = '.$dbmcodigo;
			$CI->db->query($mSQL);

			$mSQL = "UPDATE sinv SET
				margen1=100-ROUND(GREATEST(ultimo,pond)*100/base1,2),
				margen2=100-ROUND(GREATEST(ultimo,pond)*100/base2,2),
				margen3=100-ROUND(GREATEST(ultimo,pond)*100/base3,2),
				margen4=100-ROUND(GREATEST(ultimo,pond)*100/base4,2)
			WHERE formcal='M' AND base1<>0 AND base2<>0 AND base3<>0 AND base4<>0 ";
			if(!empty($mcodigo)) $mSQL .= ' AND codigo = '.$dbmcodigo;
			$CI->db->query($mSQL);

			$mSQL = "UPDATE sinv SET
				margen1=100-ROUND(standard*100/base1,2),
				margen2=100-ROUND(standard*100/base2,2),
				margen3=100-ROUND(standard*100/base3,2),
				margen4=100-ROUND(standard*100/base4,2)
			WHERE formcal='S' AND base1<>0 AND base2<>0 AND base3<>0 AND base4<>0 ";
			if(!empty($mcodigo)) $mSQL .= ' AND codigo = '.$dbmcodigo;
			$CI->db->query($mSQL);
		}
	}

	//******************************************************************
	// Redondear Precios en SINV
	//
	function sinvredondear($codigo = ''){
		$CI =& get_instance();

		$aw='';
		if($codigo!=''){
			$dbcodigo = $CI->db->escape($codigo);
			$aw = ' AND codigo='.$dbcodigo;
		}

		//Redondeo a Centenas
		$mSQL = "UPDATE sinv SET etiqueta='S',
			precio1=IF(precio1>100,TRUNCATE(precio1/100,0)*100+IF(MOD(precio1,100)>70,100,IF(MOD(precio1,100)>30,50,0)),precio1),
			precio2=IF(precio2>100,TRUNCATE(precio2/100,0)*100+IF(MOD(precio2,100)>70,100,IF(MOD(precio2,100)>30,50,0)),precio2),
			precio3=IF(precio3>100,TRUNCATE(precio3/100,0)*100+IF(MOD(precio3,100)>70,100,IF(MOD(precio3,100)>30,50,0)),precio3),
			precio4=IF(precio4>100,TRUNCATE(precio4/100,0)*100+IF(MOD(precio4,100)>70,100,IF(MOD(precio4,100)>30,50,0)),precio4)
		WHERE redecen='C' ${aw}";
		$CI->db->query($mSQL);
		//Fin Redondeo a Centenas

		//Redondeo a Decenas
		$mSQL = "UPDATE sinv SET etiqueta='S',
			precio1=IF(precio1>10,TRUNCATE(precio1/10,0)*10+IF(MOD(precio1,10)>7,10,IF(MOD(precio1,10)>3,5,0)),precio1),
			precio2=IF(precio2>10,TRUNCATE(precio2/10,0)*10+IF(MOD(precio2,10)>7,10,IF(MOD(precio2,10)>3,5,0)),precio2),
			precio3=IF(precio3>10,TRUNCATE(precio3/10,0)*10+IF(MOD(precio3,10)>7,10,IF(MOD(precio3,10)>3,5,0)),precio3),
			precio4=IF(precio4>10,TRUNCATE(precio4/10,0)*10+IF(MOD(precio4,10)>7,10,IF(MOD(precio4,10)>3,5,0)),precio4)
		WHERE redecen='D' ${aw}";
		$CI->db->query($mSQL);
		//Fin Redondeo a Decenas

		//Redondeo sin decimales
		$mSQL = "UPDATE sinv SET etiqueta='S',
			precio1=ROUND(precio1,0),
			precio2=ROUND(precio2,0),
			precio3=ROUND(precio3,0),
			precio4=ROUND(precio4,0)
		WHERE redecen='F' ${aw}";
		$CI->db->query($mSQL);
		//Fin Redondeo sin decimales

		//Redondeo 1 decimal
		$mSQL = "UPDATE sinv SET etiqueta='S',
			precio1=ROUND(precio1,1),
			precio2=ROUND(precio2,1),
			precio3=ROUND(precio3,1),
			precio4=ROUND(precio4,1)
		WHERE redecen='M' ${aw}";
		$CI->db->query($mSQL);
		//Fin Redondeo 1 decimal

		//Actualiza las bases
		$mSQL = "UPDATE sinv SET
			base1=ROUND(precio1*100/(100+iva),2),
			base2=ROUND(precio2*100/(100+iva),2),
			base3=ROUND(precio3*100/(100+iva),2),
			base4=ROUND(precio4*100/(100+iva),2)
		WHERE redecen IN ('M','F','D','C') AND (100+iva)<>0 ${aw}";
		$CI->db->query($mSQL);
		//Fin Actualiza las bases

		//Actualiza los margenes
		$mSQL = "UPDATE sinv SET
			margen1=100-ROUND(IF(formcal='P',pond,IF(formcal='U',ultimo,IF(formcal='S',standard,GREATEST(ultimo,pond))))*100/base1,2)
		WHERE redecen IN ('M','F','D','C') AND base1<>0 ${aw}";
		$CI->db->query($mSQL);
		$mSQL = "UPDATE sinv SET
			margen2=100-ROUND(IF(formcal='P',pond,IF(formcal='U',ultimo,IF(formcal='S',standard,GREATEST(ultimo,pond))))*100/base2,2)
		WHERE redecen IN ('M','F','D','C') AND base2<>0 ${aw}";
		$CI->db->query($mSQL);
		$mSQL = "UPDATE sinv SET
			margen3=100-ROUND(IF(formcal='P',pond,IF(formcal='U',ultimo,IF(formcal='S',standard,GREATEST(ultimo,pond))))*100/base3,2)
		WHERE redecen IN ('M','F','D','C') AND base3<>0 ${aw}";
		$CI->db->query($mSQL);
		$mSQL = "UPDATE sinv SET
			margen4=100-ROUND(IF(formcal='P',pond,IF(formcal='U',ultimo,IF(formcal='S',standard,GREATEST(ultimo,pond))))*100/base4,2)
		WHERE redecen IN ('M','F','D','C') AND base4<>0 ${aw}";
		$CI->db->query($mSQL);
		//Fin Actualiza los margenes
	}


	//******************************************************************
	// Script para revisar RIF y CI
	//
	function validarif( $funcion='chrif'){
		$mandale = '
			function '.$funcion.'(rif){
				rif.toUpperCase();
				var patt=/[EJPGV][0-9]{10} */g;

				if(patt.test(rif)){
					var factor = new Array(4,3,2,7,6,5,4,3,2);
					var v = 0;
					if( rif[0] == "V"){
						v=1;
					}else if(rif[0]=="E"){
						v=2;
					}else if(rif[0]=="J"){
						v=3;
					}else if(rif[0]=="P"){
						v=4;
					}else if(rif[0]=="G"){
						v=5;
					}
					acum=v*factor[0];
					for(i=1;i<9;i++){
						acum = acum+parseInt(rif[i])*factor[i];
					}
					acum=11-acum%11;
					if(acum >= 10 || acum <= 0){
						acum = 0;
					}
					return (acum==parseInt(rif[9]));
				}else{
					return true;
				}
			}
		';

		return $mandale;
	}

	// Trae Nombre del ajax de cedula
	function traenombre(){
		$mandale = '
		function traenombre( rif, campo ){
			if(!chrif(rif)){
				alert("Al parecer el RIF colocado no es correcto, por favor verifique con el SENIAT.");
				return true;
			} else {
				$.ajax({
					type: "POST",
					url: "'.site_url('ajax/traerif').'",
					dataType: "json",
					data: {rifci: rif},
					success: function(data){
						if(data.error==0){
							if($("#"+campo).val()==""){
								$("#"+campo).val(data.nombre);
							}
						}
					}
				});
			}
		};
		';
		return $mandale;
	}

	// Calcula la Edad
	function edad( $mDESDE ){
		$mHASTA = date('Y-m-d');

		$desde = new DateTime($mDESDE);
		$hasta = new DateTime($mHASTA);
		$anti  = $desde->diff($hasta);

		//return array( $anti->format('%y'), $anti->format('%m'), $anti->format('%d') );
		return  $anti->format('%y').' a&ntilde;os '.$anti->format('%m').' meses '.$anti->format('%d').' dias';
	}


	//******************************************************************
	// Unidad Tributaria
	//
	function utri( $fecha = 0){
		if ( $fecha == 0 )
			$valor = $this->dameval("SELECT valor FROM utributa ORDER BY fecha DESC LIMIT 1");
		else
			$valor = $this->dameval("SELECT valor FROM utributa WHERE fecha<=${fecha} ORDER BY fecha DESC LIMIT 1");
		return $valor;
	}

	//******************************************************************
	// ENVIA CORREOS
	//
	function correoenv( $from, $user, $pass, $to, $subject, $body, $tipo='txt', $adjuntos=array(), $embededimage=array(), $siusu=false ){
		$CI =& get_instance();
		if(!@include_once 'Mail.php'){
			$error='Problemas al cargar la clase Mail, probablemente sea necesario instalarla desde PEAR, comuniquese con soporte t&eacute;cnico';
			echo $error;
			return false;
		}
		if(!@include_once 'Mail/mime.php'){
			$error='Problemas al cargar la clase Mail_mime, probablemente sea necesario instalarla desde PEAR, comuniquese con soporte t&eacute;cnico';
			echo $error;
			return false;
		}
		$CI->config->load('notifica');

		$message = new Mail_mime();
		$host = $CI->config->item('mail_smtp_host');
		$port = $CI->config->item('mail_smtp_port');

		$secu = $CI->config->item('mail_smtp_secure');

		$extraheaders =  array (
			'From'    => $from,
			'To'      => $to,
			'Subject' => $subject
		);

		if(count($embededimage)>0){
			foreach($embededimage AS $adj){
				$message->addHTMLImage($adj[0],$adj[1],$adj[2],$adj[3],$adj[4]);
			}
		}

		if(is_array($adjuntos)){
			foreach($adjuntos AS $adj){
				$message->addAttachment($adj);
			}
		}

		$debug = $this->traevalor('MAILDEBUG','DEBUG PARA MAIL:PEAR');
		$debug = true;
		if ( $debug == 'S' )
			$debug = true;

		$parr=array (
			'debug'    => $debug,
			'host'     => $host,
			'port'     => $port,
			'auth'     => true,
			'username' => $user,
			'password' => $pass
		);

		if($tipo=='html'){
			$hbody = '<html><head><title></title>';
			$hbody.= '<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />';
			$hbody.= '</head>';
			$hbody.= '<body>';
			$hbody.= $body;
			$hbody.= '</body></html>';
			$message->setHTMLBody($hbody);
		}else{
			$message->setTXTBody($body);
		}
		$sbody   = $message->get();
		$headers = $message->headers($extraheaders);

		$smtp = Mail::factory('smtp',$parr);
		$mail = $smtp->send($to, $headers, $sbody);
		if (PEAR::isError($mail)) {
			$CI->error = $mail->getMessage();
			return false;
		} else {
			return true;
		}
	}

	//******************************************************************
	// ENVIA CORREOS
	//
	function correo( $to,$subject,$body,$tipo='txt',$adjuntos=array(),$embededimage=array(),$siusu=false){
		$CI =& get_instance();
		$CI->config->load('notifica');

		$usuario = $CI->session->userdata('usuario');
		$usu     = $this->damereg('SELECT us_nombre, emailc, clavec FROM usuario WHERE us_codigo='.$CI->db->escape($usuario));
		if (empty($usu['emailc']) || empty($usu['clavec'])) $siusu=false;

		if ( $siusu ) {
			$from = $usu['us_nombre'].' <'.$usu['emailc'].'>';
			$user = $usu['emailc'];
			$pass = $usu['clavec'];
		} else {
			$from = $CI->config->item('mail_smtp_from');
			$user = $CI->config->item('mail_smtp_usr');
			$pass = $CI->config->item('mail_smtp_pwd');
		}
		$ret = $this->correoenv( $from, $user, $pass, $to, $subject, $body, $tipo, $adjuntos, $embededimage);		
		return $ret;
	}


	//******************************************************************
	// ENVIA CORREOS
	//
	function correo_prueba($to){
		$CI =& get_instance();
		if(!@include_once 'Mail.php'){
			$error='Problemas al cargar la clase Mail, probablemente sea necesario instalarla desde PEAR, comuniquese con soporte t&eacute;cnico';
			return false;
		}
		if(!@include_once 'Mail/mime.php'){
			$error='Problemas al cargar la clase Mail_mime, probablemente sea necesario instalarla desde PEAR, comuniquese con soporte t&eacute;cnico';
			return false;
		}
		$CI->config->load('notifica');

		$message = new Mail_mime();

		$from = $CI->config->item('mail_smtp_from');
		$host = $CI->config->item('mail_smtp_host');
		$port = $CI->config->item('mail_smtp_port');
		$user = $CI->config->item('mail_smtp_usr');
		$pass = $CI->config->item('mail_smtp_pwd');

		$extraheaders =  array (
			'From'    => $from,
			'To'      => $to,
			'Subject' => 'prueba'
		);

		$parr=array (
			'host'     => $host,
			'port'     => $port,
			'auth'     => true,
			'username' => $user,
			'password' => $pass
		);

		$hbody = '<html><head><title></title>';
		$hbody.= '<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />';
		$hbody.= '</head>';
		$hbody.= '<body>';
		$hbody.= '<H1>HOLA</H1>';
		$hbody.= '</body></html>';
		$message->setHTMLBody($hbody);

		$sbody   = $message->get();
		$headers = $message->headers($extraheaders);

		$smtp = Mail::factory('smtp',$parr);
		$mail = $smtp->send($to, $headers, $sbody);
		if (PEAR::isError($mail)) {
			$CI->error=$mail->getMessage();
			return false;
		} else {
			return true;
		}
	}


	//******************************************************************
	// Notificar por Correo
	//
	function mandaemail( $id=0, $forma='', $select='', $variables=array(), $adjunto=array(), $siusu=false){
		$CI =& get_instance();
		if (!$CI->db->table_exists('correos')) {
			$mSQL = "
			CREATE TABLE correos (
				id        INT(6)       UNSIGNED NOT NULL AUTO_INCREMENT,
				direccion VARCHAR(80)  NOT NULL DEFAULT '',
				asunto    VARCHAR(80)  NOT NULL DEFAULT '',
				mensaje   TEXT         NULL,
				remite    VARCHAR(80)  NULL DEFAULT NULL,
				adjuntos  VARCHAR(250) NULL DEFAULT NULL,
				fecha     DATETIME     NULL DEFAULT NULL,
				usuario   VARCHAR(12)  NULL DEFAULT NULL,
				enviado   DATETIME     NULL DEFAULT NULL,
				PRIMARY KEY (id)
			) COMMENT='Correo Electronico' CHARSET=utf8 ENGINE=MyISAM;
			";
			$CI->db->query($mSQL);
		}

		// Revisa si existe el formato
		$mSQL = 'SELECT COUNT(*) FROM fcorreo WHERE nombre='.$CI->db->escape($forma);

		if ( $CI->datasis->dameval($mSQL) == 0 ){
			echo 'Formato no encontrado '.$CI->db->escape($forma).' '.$mSQL;
			return true;
		}

		$adjunto = 'downloads/'.$adjunto;

		$modelo = $this->damereg('SELECT * FROM fcorreo WHERE nombre='.$CI->db->escape($forma));

		if ( $select != '' )
			$varisql = $CI->db->query( $select );

		$msj = 'No se pudo enviar el correo';

		if ( $varisql->num_rows() > 0 ){
			$row      = $varisql->row();
			$notifica = $modelo['mensaje'];
			$asunto   = $modelo['asunto'];
			foreach($varisql->list_fields() as $campo){
				$notifica = str_replace('<#'.$campo.'#>', $row->$campo ,$notifica);
				$asunto   = str_replace('<#'.$campo.'#>', $row->$campo ,$asunto);
			}

			if(!empty($row->correo)){
				$salio = $this->correo($row->correo, $asunto, utf8_decode($notifica), 'html', array($adjunto), array(), $siusu );
				$CI->db->insert('correos',
				array(
					'direccion' => $row->correo,
					'asunto'    => $asunto,
					'adjuntos'  => $adjunto,
					'fecha'     => date('Y-m-d'),
					'enviado'   => date('Y-m-d'),
					'usuario'   => $CI->session->userdata('usuario')
				));
			}

			$msj = 'Correo enviado';
		}
		echo $msj;
		return true;
	}


	//******************************************************************
	//  SUGIERE UN CODIGO DE CLIENTE
	//
	function proxcli( $mrifci='' ){
		$CI =& get_instance();
		$mcliente = '';
		$mvalor   = 0;
		$mmeco    = 0;
		$mrango   = $this->traevalor('SCLIRANGO');
		$mpiso    = '00000';
		$mtecho   = 'ZZZZZ';

		if($mrango == 'S'){
			$mcliente = str_pad($this->numatri($this->prox_sql('ncodcli')),5,'0',STR_PAD_LEFT);
		}else{
			// GENERA POR CONVERSION DE CI
			if ( $mrifci != ''){
				$mmeco    = substr($mrifci,2,15);
				$mcliente = str_pad($this->numatri($mmeco), 5, '0', STR_PAD_LEFT );
			}else
				$mcliente = str_pad($this->numatri($this->prox_sql('ncodcli')),5,'0', STR_PAD_LEFT);
		}
		// REVISA POR SI ESTA REPETIDO
		while(true){
			if ($this->dameval("SELECT COUNT(*) FROM scli WHERE cliente=".$CI->db->escape($mcliente)) == 0 )
				break;
			$mcliente = str_pad($this->numatri($this->prox_sql('ncodcli')),5,'0',STR_PAD_LEFT);
		}
		return $mcliente;
	}


	//******************************************************************
	//  PARA GENERAR CODIGOS
	//
	function numatri(){
		$CI      =& get_instance();
		$numero  =  $this->prox_numero('ncodcli');
		$residuo =  $numero;
		$mbase   =  36;
		$conve   =  '';
		$mtempo  =  $residuo % $mbase;
		while($residuo > $mbase-1){
			$residuo = intval($residuo/$mbase);
			if($mtempo >9 ){
				$conve .= chr($mtempo+55);
			}else{
				$conve .= $mtempo;
			}
			$mtempo  = $residuo % $mbase;
		}
		if($mtempo >9 ){
			$conve .= chr($mtempo+55);
		}else{
			$conve .= $mtempo;
		}
		return str_pad($conve, 5, '0', STR_PAD_LEFT);
	}

	// Trae javascrip desde la bd
	function jsplug($modulo){
		$CI      =& get_instance();
		if (!$CI->db->table_exists('funciones')) {
			$mSQL="
			CREATE TABLE IF NOT EXISTS funciones (
				id      INT(10) NOT  NULL AUTO_INCREMENT,
				modulo  VARCHAR(50)  NULL DEFAULT NULL COMMENT 'Modulo',
				nombre  VARCHAR(100) NULL DEFAULT NULL COMMENT 'Nombre de la Funcion',
				tipo    VARCHAR(1)   NULL DEFAULT NULL COMMENT 'Activa A o I',
				script  TEXT NULL,
				PRIMARY KEY (id)
			) ENGINE=MyISAM  DEFAULT CHARSET=utf8;";
			$CI->db->query($mSQL);
		}
		$mSQL = "SELECT script FROM funciones WHERE tipo='A' AND modulo='".$modulo."'";
		$salida = '';
		$qq = $CI->db->query($mSQL);
		if($qq->num_rows() > 0){
			foreach ($qq->result() as $row)
				$salida .= $row->script;
		}
		$url = "var base_url = ".'"'.base_url().'"'."\n";

		if ( $salida <> '') $salida = "\n<script>\n".$salida."\n</script>\n";
		return $salida;
	}

	function meval($code){
		$CI =& get_instance();
		return eval($code);
	}

	function en_utf8($str){
		$CI      =& get_instance();
		if($CI->config->item('charset')=='UTF-8' && $CI->db->char_set=='latin1'){
			return utf8_encode($str);
		}else{
			return $str;
		}
	}

	//******************************************************************
	//  CARGA EL DEBITO BANCARIO
	//
	function cargaidb( $mcodbanc, $mfecha, $mmonto, $mnumche, $mtransac = '', $benefi = '') {
		$CI =& get_instance();

		$dbcodbanc= $CI->db->escape($mcodbanc);
		$mnumche  = trim($mnumche);
		$acronimo = trim($this->traevalor('IDBCOD','Colocar 3 caracters segun el nombre del Debito Bancario (IDB, IGT)'));
		$acronom  = trim($this->traevalor('IDBNOM','Colocar 3 caracters segun el nombre del Debito Bancario (IDB, IGT)'));

		if ( $acronimo == '' ) $acronimo = 'IDB';
		if ( $acronom  == '' ) $acronom  = 'IMPUESTO A LAS GRANDES TRANSACCIONES FINANCIERAS';

		if ( substr(trim($benefi),0,18) == 'TESORERIA NACIONAL' ) return true;
		if ( substr(trim($benefi),0,15) == 'TESORO NACIONAL'    ) return true;


		if ( strlen( $mnumche ) > 9 )
			$mnumche = $acronimo.substr($mnumche,-9);
		else
			$mnumche = $acronimo.$mnumche;

		$mSQL = "SELECT dbporcen, codbanc, tbanco, numcuent, banco, saldo, codprv, depto, sucur, gastoidb
		FROM banc
		WHERE codbanc=${dbcodbanc}";
		$mREG = $this->damereg($mSQL);

		$mREG['dbporcen'] = floatval($mREG['dbporcen']);
		
		if($mREG['dbporcen'] > 0){
			$montoidb = round($mmonto*$mREG['dbporcen']/100,2);
			$this->actusal( $mcodbanc, $mfecha, (-1)*$montoidb );
			$dbregcodbanc = $CI->db->escape($mREG['codbanc']);
			$dbregcodprv  = $CI->db->escape($mREG['codprv']);


			if ($mREG['tbanco'] != 'CAJ'){
				// mira si ya existe
				do {
					$mnumche   = $acronimo.$this->fprox_numero('nidbancario',9);
					$dbmnumche = $CI->db->escape($mnumche);
					$mSQL      = "SELECT COUNT(*) AS cana FROM bmov WHERE codbanc=${dbregcodbanc} AND tipo_op='ND' AND numero=${dbmnumche}";
					$sigue     = $this->dameval($mSQL);
					$sigue     = intval($sigue);
				} while ( $sigue > 0 );

				$aLISTA = array();
				$aLISTA['codbanc']  = $mREG['codbanc'];
				$aLISTA['numcuent'] = $mREG['numcuent'];
				$aLISTA['banco']    = $mREG['banco'];
				$aLISTA['saldo']    = $mREG['saldo'];
				$aLISTA['fecha']    = $mfecha;
				$aLISTA['tipo_op']  = 'ND';
				$aLISTA['numero']   = $mnumche;
				$aLISTA['concepto'] = $acronom; //'IMPUESTO AL DEBITO BANCARIO';
				$aLISTA['monto']    = $montoidb;
				$aLISTA['clipro']   = 'P';
				$aLISTA['codcp']    = $mREG['codprv'];
				$aLISTA['nombre']   = $acronom; //'IMPUESTO AL DEBITO BANCARIO';
				$aLISTA['benefi']   = $acronom; //'IMPUESTO AL DEBITO BANCARIO';
				$aLISTA['transac']  = $mtransac;
				$aLISTA['estampa']  = date('Ymd');
				$aLISTA['usuario']  = $CI->secu->usuario();
				$aLISTA['hora']     = date('H:i:s');
				$CI->db->insert('bmov',$aLISTA);

			}
			
			
			// AQUI LO MANDA A GASTOS
			$numero = $acronimo.substr($mnumche,-5);
			$mSPR   = $this->dameval('SELECT nombre FROM sprv WHERE proveed='.$dbregcodprv);

			$aLISTA = array();
			$aLISTA['fecha']    = $mfecha;
			$aLISTA['numero']   = $numero;
			$aLISTA['proveed']  = $mREG['codprv'];
			$aLISTA['nombre']   = $mSPR;
			$aLISTA['vence']    = $mfecha;
			$aLISTA['totpre']   = $montoidb;
			$aLISTA['totiva']   = 0;
			$aLISTA['totbruto'] = $montoidb;
			$aLISTA['reten']    = 0;
			$aLISTA['totneto']  = $montoidb;

			if ($mREG['tbanco'] != 'CAJ'){
				$aLISTA['codb1']    = $mcodbanc;
				$aLISTA['tipo1']    = 'D';
				$aLISTA['cheque1']  = $mnumche;
				$aLISTA['monto1']   = $montoidb;
			} else {
				$aLISTA['codb1']    = '';
				$aLISTA['tipo1']    = '';
				$aLISTA['cheque1']  = '';
				$aLISTA['monto1']   = 0.00;
			}

			$aLISTA['codb2']    = '';
			$aLISTA['tipo2']    = '';
			$aLISTA['cheque2']  = '';
			$aLISTA['comprob2'] = '';
			$aLISTA['monto2']   = 0;
			$aLISTA['codb3']    = '';
			$aLISTA['tipo3']    = '';
			$aLISTA['cheque3']  = '';
			$aLISTA['comprob3'] = '';
			$aLISTA['monto3']   = 0;
			$aLISTA['credito']  = 0;
			$aLISTA['anticipo'] = 0;
			$aLISTA['orden']    = '';
			$aLISTA['tipo_doc'] = 'FC';
			$aLISTA['transac']  = $mtransac;
			$aLISTA['estampa']  = date('Ymd');
			$aLISTA['usuario']  = $CI->secu->usuario();
			$aLISTA['hora']     = date('H:i:s');

			$CI->db->insert('gser',$aLISTA);

			$aLISTA = array();
			$aLISTA['fecha']    = $mfecha;
			$aLISTA['numero']   = $numero;
			$aLISTA['proveed']  = $mREG['codprv'];
			$aLISTA['codigo']   = $mREG['gastoidb'];
			$aLISTA['descrip']  = $acronom.' CH/ND NRO. '.$mnumche;
			$aLISTA['precio']   = $montoidb;
			$aLISTA['iva']      = 0;
			$aLISTA['importe']  = $montoidb;
			$aLISTA['unidades'] = 0;
			$aLISTA['fraccion'] = 0;
			$aLISTA['almacen']  = '';
			$aLISTA['departa']  = $mREG['depto'];
			$aLISTA['sucursal'] = $mREG['sucur'];
			$aLISTA['transac']  = $mtransac;
			$aLISTA['estampa']  = date('Ymd');
			$aLISTA['usuario']  = $CI->secu->usuario();
			$aLISTA['hora']     = date('H:i:s');
			$CI->db->insert('gitser',$aLISTA);

			// Si es caja lo manda a CxP
			if ($mREG['tbanco'] == 'CAJ'){
				$data=array();
				$data['cod_prv']    = $mREG['codprv'];
				$data['nombre']     = $mSPR;
				$data['tipo_doc']   = 'FC';
				$data['numero']     = $numero ;
				$data['fecha']      = $mfecha ;

				$data['monto']      = $montoidb;
				$data['impuesto']   = 0.00;
				$data['abonos']     = 0.00;
				$data['vence']      = $mfecha;
				$data['observa1']   = 'IMPUESTO '.$acronimo.' NRO. '.$numero.' PROVEEDOR '.$mSPR;
				$data['reteiva']    = 0.00;
				$data['montasa']    = 0.00;
				$data['monredu']    = 0.00;
				$data['monadic']    = 0.00;
				$data['tasa']       = 0.00;
				$data['reducida']   = 0.00;
				$data['sobretasa']  = 0.00;
				$data['exento']     = $montoidb;
				$data['causado']    = '';

				$data['transac']  = $mtransac;
				$data['estampa']  = date('Ymd');
				$data['usuario']  = $CI->secu->usuario();
				$data['hora']     = date('H:i:s');

				$CI->db->insert('sprm', $data);
			
			}
		}
	}
	//******************************************************************
	//  SALDOS ANTERIORES DE BANCOS
	//
	function bsaldant($codbanc,$anomes){
		$CI =& get_instance();
		$inicial = 0;
		$anomes  = intval(substr(preg_replace('/[^0-9]+/','',trim($anomes)),0,8));
		if(strlen($anomes)==6){
			$hoy = intval(date('Ym'));
		}else{
			$hoy = intval(date('Ymd'));
		}

		$dbcodbanc=$CI->db->escape($codbanc);
		$cana  = $this->dameval("SELECT COUNT(*) AS cana FROM banc WHERE codbanc=${dbcodbanc}");
		$cana  = intval($cana);
		if($cana>0){
			if($anomes<=$hoy){
				$anio  = substr($anomes,0,4);
				$mes   = substr($anomes,4,2);

				$cana  = $this->dameval("SELECT COUNT(*) FROM bsal WHERE ano=${anio} AND codbanc=${dbcodbanc}");
				$cana  = intval($cana);
				if($cana>0){
					$mSQL = "SELECT saldo";
					$nmes = intval($mes)-1;
					if($nmes>0){
						for($i=1;$i<=$nmes;$i++){
							$mSQL .= '+saldo'.str_pad($i,2,'0',STR_PAD_LEFT);
						}
					}
					$mSQL .= " AS inicial FROM bsal WHERE ano=${anio} AND codbanc=${dbcodbanc}";
					$inicial += floatval($this->dameval($mSQL));
				}else{
					$mSQL = "SELECT
						COALESCE(SUM((MONTH(fecha)= 1)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo01,
						COALESCE(SUM((MONTH(fecha)= 2)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo02,
						COALESCE(SUM((MONTH(fecha)= 3)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo03,
						COALESCE(SUM((MONTH(fecha)= 4)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo04,
						COALESCE(SUM((MONTH(fecha)= 5)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo05,
						COALESCE(SUM((MONTH(fecha)= 6)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo06,
						COALESCE(SUM((MONTH(fecha)= 7)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo07,
						COALESCE(SUM((MONTH(fecha)= 8)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo08,
						COALESCE(SUM((MONTH(fecha)= 9)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo09,
						COALESCE(SUM((MONTH(fecha)=10)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo10,
						COALESCE(SUM((MONTH(fecha)=11)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo11,
						COALESCE(SUM((MONTH(fecha)=12)*monto*IF(tipo_op NOT IN ('CH','ND'),1,-1)),0) saldo12
						FROM bmov WHERE fecha BETWEEN ${anio}0101 AND ${anio}1231 AND codbanc=${dbcodbanc} AND anulado <> 'S'";
					$query = $CI->db->query($mSQL);
					if($query->num_rows() == 1){
						$data = $query->row_array();
					}else{
						$data = array(
							'saldo01'=>0, 'saldo02'=>0, 'saldo03'=>0, 'saldo04'=>0,
							'saldo05'=>0, 'saldo06'=>0, 'saldo07'=>0, 'saldo08'=>0,
							'saldo09'=>0, 'saldo10'=>0, 'saldo11'=>0, 'saldo12'=>0
						);
					}

					$aanio    = $anio-1;
					$mSQL     = "SELECT saldo+saldo01+saldo02+saldo03+saldo04+saldo05+saldo06+saldo07+saldo08+saldo09+saldo10+saldo11+saldo12 AS saldo FROM bsal WHERE ano=${aanio} AND codbanc=${dbcodbanc}";
					$bsalinit = $this->dameval($mSQL);
					$bsalinit = floatval($bsalinit);

					$data['saldo']   = $bsalinit;
					$data['codbanc'] = $codbanc;
					$data['ano']     = $anio;
					$CI->db->insert('bsal',$data);

					$inicial += $bsalinit;
					$nmes = intval($mes)-1;
					if($nmes>0){
						for($i=1;$i<=$nmes;$i++){
							$ind = 'saldo'.str_pad($i,2,'0',STR_PAD_LEFT);
							$inicial += $data[$ind];
						}
					}
				}

				if(strlen($anomes)==8){
					$mSQL  = 'SELECT ';
					$mSQL .= 'SUM(monto*((tipo_op NOT IN (\'CH\',\'ND\'))-(tipo_op IN (\'CH\',\'ND\')))) AS saldo ';
					$mSQL .= 'FROM bmov ';
					$mSQL .= "WHERE codbanc=${dbcodbanc} AND fecha<${anomes} ";
					$mSQL .= "AND fecha>=${anio}${mes}01 AND anulado<>'S'";
					$inicial += floatval($this->dameval($mSQL));
				}
			}else{
				$inicial = $this->bsaldant($codbanc,$hoy);
			}
		}
		return $inicial;
	}

	//******************************************************************
	// Actualiza precios de de una NE
	function actuasnte($id){
		$CI =& get_instance();
		$id = intval($id);
		$rowval = $this->damereg("SELECT numero, tipo, transac FROM snte WHERE tipo='E' AND id=${id}");
		if(!empty($rowval)){
			$dbnumero = $CI->db->escape($rowval['numero']);
			//Consulta si tiene abonos
			$abonos = $CI->datasis->dameval('SELECT abonos FROM smov WHERE num_ref = '.$dbnumero);
			if($abonos==0){
				// Actualiza precios en itsnte
				$mSQL = 'UPDATE itsnte a JOIN sinv b ON a.codigo = b.codigo
						SET a.precio = b.base1, a.importe = round(a.cana*b.base1,2)
						WHERE a.numero = '.$dbnumero;
				$CI->db->query($mSQL);
				$mSQL = '
					SELECT 	sum(a.importe) stotal,
							sum(round(a.importe*(a.iva/100),2)) impuesto,
							sum(round(a.importe*(100+a.iva)/100,2)) gtotal
					FROM itsnte a JOIN snte b ON a.numero = b.numero
					WHERE a.numero = '.$dbnumero;
				$snte = $this->damereg($mSQL);
				$impuesto = $snte['gtotal']-$snte['stotal'];
				$mSQL = '
				UPDATE snte a SET
					stotal   = '.$snte['stotal'].',
					gtotal   = '.$snte['gtotal'].',
					impuesto = '.$impuesto.'
				WHERE a.numero = '.$dbnumero;
				$CI->db->query($mSQL);
				//Actualiza precio en smov
				$smov = $this->dameval('SELECT COUNT(*) FROM smov WHERE num_ref = '.$dbnumero.' AND tipo_ref = "NE"');
				if($smov > 0){
					$mSQL = '
					UPDATE smov a SET
						monto       = '.$snte['gtotal'].',
						impuesto    = '.$impuesto.'
					WHERE a.num_ref = '.$dbnumero.' AND tipo_ref = "NE"';
					$CI->db->query($mSQL);
				}
				//Actualiza precios $ en snte
				$dbtransac = $CI->db->escape($rowval['transac']);
				$tasa	   = $this->tasadolar();
				$decimales = $this->decimalesdolar();
				$mSQL="
				UPDATE snte
				SET
				stotald     = ROUND(IF(stotal=0,0,stotal/$tasa),$decimales),
				impuestod   = ROUND(IF(impuesto=0,0,impuesto/$tasa),$decimales),
				gtotald     = ROUND(IF(gtotal=0,0,gtotal/$tasa),$decimales),
				dolarcambio = $tasa
				WHERE transac=$dbtransac";
				$CI->db->query($mSQL);
				//Actualiza precios $ en itsnte
				$mSQL="
				UPDATE itsnte
				SET
				preciod     = ROUND(IF(precio=0,0,precio/$tasa),$decimales),
				imported    = ROUND(IF(importe=0,0,importe/$tasa),$decimales),
				mostradod   = ROUND(IF(mostrado=0,0,mostrado/$tasa),$decimales),
				pondd   	= ROUND(IF(pond=0,0,pond/$tasa),$decimales),
				ultimod   	= ROUND(IF(ultimo=0,0,ultimo/$tasa),$decimales),
				dolarcambio = $tasa
				WHERE transac=$dbtransac";
				$CI->db->query($mSQL);
				//Actualiza precios $ en smov
				$mSQL="
				UPDATE smov
				SET
				montod      = ROUND(IF(monto=0,0,monto/$tasa),$decimales),
				impuestod   = ROUND(IF(impuesto=0,0,impuesto/$tasa),$decimales),
				
				cambiod     = ROUND(IF(cambio=0,0,cambio/$tasa),$decimales),
				reteivad    = ROUND(IF(reteiva=0,0,reteiva/$tasa),$decimales),
				montasad    = ROUND(IF(montasa=0,0,montasa/$tasa),$decimales),
				monredud    = ROUND(IF(monredu=0,0,monredu/$tasa),$decimales),
				monadicd    = ROUND(IF(monadic=0,0,monadic/$tasa),$decimales),
				tasad       = ROUND(IF(tasa=0,0,tasa/$tasa),$decimales),
				reducidad   = ROUND(IF(reducida=0,0,reducida/$tasa),$decimales),
				sobretasad  = ROUND(IF(sobretasa=0,0,sobretasa/$tasa),$decimales),
				exentod     = ROUND(IF(exento=0,0,exento/$tasa),$decimales),
				rebamontod  = ROUND(IF(rebamonto=0,0,rebamonto/$tasa),$decimales),
				dolarcambio = $tasa
				WHERE transac=$dbtransac";
				$CI->db->query($mSQL);
			}else{
				$dolarhoy = $CI->datasis->tasadolar();
				//Nuevo monto en smov
				$mSQL="
				UPDATE smov SET 
				monto = ((((montod-abonosd)*$dolarhoy)+abonos))
				WHERE num_ref=$dbnumero
				";
				$CI->db->query($mSQL);
				//Nueva tasa en snte
				$tasanueva = $CI->datasis->dameval("SELECT monto/montod FROM smov WHERE num_ref=$dbnumero");
				$mSQL="
				UPDATE snte SET 
				dolarcambio = $tasanueva
				WHERE numero=$dbnumero
				";
				$CI->db->query($mSQL);
				//Nuevos precios en snte
				$mSQL="
				UPDATE snte SET
				stotal = stotald*dolarcambio,
				impuesto = impuestod*dolarcambio,
				gtotal = gtotald*dolarcambio
				WHERE numero = $dbnumero
				";
				$CI->db->query($mSQL);
				
				$mSQL="
				UPDATE itsnte SET
				precio = preciod*dolarcambio,
				importe = imported*dolarcambio,
				mostrado = mostradod*dolarcambio
				WHERE numero = $dbnumero
				";
				$CI->db->query($mSQL);
			}
		}
		/*  Por si hace falta cambiar manualmente un grupo
			UPDATE snte b
			JOIN (
			SELECT a.numero, sum(a.importe) stotal, sum(round(a.importe*(a.iva/100),2)) impuesto, sum(round(a.importe*(100+a.iva)/100,2)) gtotal
			FROM itsnte a 
			WHERE a.numero IN ("00005935","00006072","00006239","00006308","00006358")
			GROUP BY numero
			) aa ON aa.numero = b.numero
			SET b.stotal = aa.stotal, b.impuesto = aa.impuesto, b.gtotal = aa.gtotal
		 */
	}

	function ascii_us($str){
		$CI =& get_instance();
		$rt =trim($str);
		if($CI->db->char_set=='latin1'){
			$rt=utf8_encode($rt);
		}
		$rt =str_replace(utf8_encode(chr(165)),chr(165),$rt);
		$rt =str_replace(utf8_encode(chr(164)),chr(164),$rt);
		$rt =str_replace(utf8_encode(chr(166)),chr(166),$rt);
		$rt =str_replace(utf8_encode(chr(167)),chr(167),$rt);
		$rt =str_replace(utf8_encode(chr(194)),chr(167),$rt);
		//$rt =str_replace(utf8_encode(chr(194)),chr(167),$rt);
	
		//Convierte los caracteres de us-ascii
		$rt =str_replace('Ñ',utf8_encode(chr(165)),$rt);
		$rt =str_replace('ñ',utf8_encode(chr(164)),$rt);
		$rt =str_replace('ª',utf8_encode(chr(166)),$rt);
		$rt =str_replace('º',utf8_encode(chr(167)),$rt);
		$rt =str_replace('Ü',utf8_encode(chr(220)),$rt);
		$rt =str_replace('ü',utf8_encode(chr(252)),$rt);
		$rt =str_replace('Nº',utf8_encode('No'),$rt);
		$rt =str_replace(chr(194),utf8_encode(chr(167)),$rt);

		return $rt;
	}

	function us_ascii2html($str){
		$CI =& get_instance();
		$rt =trim($str);

		if($CI->db->char_set=='latin1'){
			$rt=utf8_encode($rt);
		}
		//Convierte los caracteres de us-ascii
		$rt =str_replace(utf8_encode(chr(165)),'Ñ',$rt);
		$rt =str_replace(utf8_encode(chr(164)),'ñ',$rt);
		$rt =str_replace(utf8_encode(chr(166)),'ª',$rt);
		$rt =str_replace(utf8_encode(chr(167)),'º',$rt);

		$rt =htmlspecialchars($rt,ENT_COMPAT,'UTF-8');
		if($CI->config->item('charset')!='UTF-8'){
			$rt= utf8_decode($rt);
		}
		return $rt;
	}

	function formato(){
		$CI =& get_instance();
		$parametros = func_get_args();
		
		$CI->_direccion='';
		$CI->_rootdir   = $_SERVER['DOCUMENT_ROOT'].'/'.trim_slashes($CI->config->item('base_url'));
		if (count($parametros)>0){
			$_fnombre     = array_shift($parametros);
			$_dbfnombre   = $CI->db->escape($_fnombre);
			$query = $CI->db->query('SELECT proteo FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$row = $query->row();
				$forma= $row->proteo;
				ob_start();
					$forma = str_replace('$this->us_ascii2html','$this->datasis->us_ascii2html',$forma);
					$forma = str_replace('$this','$CI',$forma);
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_html=ob_get_contents();
				@ob_end_clean();
				if(strlen($_html)>0){
					$_html = str_replace('src="/',  'src="', $_html);
					$_html = str_replace('href="/', 'href="',$_html);
					$_html = str_replace("src='/",  "src='", $_html);
					$_html = str_replace("href='/", "href='",$_html);
					return $_html;
				}
			}else{
				return '';
			}
		}else{
			return '';
		}
	}

	function incluir($nombre){
		$CI =& get_instance();
		$imagen = base64_encode(file_get_contents('images/logo.jpg'));
		$src    = 'data:jpeg;base64,'.$imagen;
		$rif     = trim($CI->datasis->traevalor('RIF'));
		$titulo1 = trim($CI->datasis->traevalor('TITULO1'));
		$salida = '
		<div>
			<table style="width: 100%;" >
				<tr>
					<td width="150" rowspan="3"><img src="'.$src.'" width="150" alt="Logo"></td>
					<td style="text-align:left;font-size:16pt;font-style:italic;font-weight: bold;">'.$titulo1.'</td>
					<td style="font-size: 10pt;text-align:right;"><b>RIF: '.$rif.'</b></td>
				</tr>
			</table>
		</div>';
		echo $salida; 
	}

	function detectamac(){
		$macAddr=false;
		$arp=`ip n`;
		$lines=explode("\n", $arp);
		foreach($lines as $line){
			$cols=preg_split('/\s+/', trim($line));
			if ($cols[0]==$_SERVER['REMOTE_ADDR']){
				$macAddr=$cols[4];
			}
		}
		return $macAddr;
	}
	
	####################################################################
	# DESDE ACA FUNCIONES DE CARLOS PIÑA							   #
	####################################################################
	
	#####################################
	# TRAE ULTIMA TASA DOLAR DE MONECAM #
	#####################################
	function tasadolar(){
		$resultado=0;
		$CI=& get_instance();
		$CI->db->select('cambio');
		$CI->db->from('monecam');
		$CI->db->where('moneda','USD');
		$CI->db->limit(1);
		$CI->db->order_by('fecha','DESC');
		$consulta=$CI->db->get();
		if($consulta->num_rows()>0){
			foreach($consulta->result() as $row){
				$resultado=$row->cambio;
            }
		}
		return $resultado;
	}
	
	####################################
	# TRAE ULTIMA TASA EURO DE MONECAM #
	####################################
	function tasaeuro(){
		$resultado=0;
		$CI=& get_instance();
		$CI->db->select('cambio');
		$CI->db->from('monecam');
		$CI->db->where('moneda','EUR');
		$CI->db->limit(1);
		$CI->db->order_by('fecha','DESC');
		$consulta=$CI->db->get();
		if($consulta->num_rows()>0){
			foreach($consulta->result() as $row){
				$resultado=$row->cambio;
            }
		}
		return $resultado;
	}
	
	####################################
	# TRAE ULTIMA TASA PESO DE MONECAM #
	####################################
	function tasapeso(){
		$resultado=0;
		$CI=& get_instance();
		$CI->db->select('cambio');
		$CI->db->from('monecam');
		$CI->db->where('moneda','COP');
		$CI->db->limit(1);
		$CI->db->order_by('fecha','DESC');
		$consulta=$CI->db->get();
		if($consulta->num_rows()>0){
			foreach($consulta->result() as $row){
				$resultado=$row->cambio;
            }
		}
		return $resultado;
	}
	
	#########################################
	# COMPRUEBA SI LA TABLA DADA ESTA VACIA #
	#########################################
	function tablavacia($tabla){
		$resultado='';
		$CI=& get_instance();
		$CI->db->select(1);
		$CI->db->from("$tabla");
		$mSQL=$CI->db->get();
		if($mSQL->num_rows()>0)$resultado='X';
		return $resultado;
	}
	
	#####################################################
	# TRAE CANTIDAD DECIMALES A USAR CAMPOS DOLARIZADOS #
	#####################################################
	function decimalesdolar(){
		$resultado=4;
		$CI=& get_instance();
		$CI->db->select('valor');
		$CI->db->from('valores');
		$CI->db->where('nombre','DOLARDECIMAL');
		$mSQL=$CI->db->get();
		if($mSQL->num_rows()>0){
			foreach($mSQL->result() as $row){
				if(!empty($row->valor)){
					$resultado=floatval($row->valor);
					if($resultado>4){
						$resultado=4;
					}
				}
            }
		}
		return $resultado;
	}
	
	####################################################
	# COMPRUEBA SI EXISTE UNA BASE DE DATOS CONSULTADA #
	####################################################
	function dbexiste($db){
		$result='';
		$CI=& get_instance();
		$mSQL=$CI->db->query("SHOW DATABASES like '$db'");
		if($mSQL->num_rows()>0)$result='X';
		return $result;
	}

}
