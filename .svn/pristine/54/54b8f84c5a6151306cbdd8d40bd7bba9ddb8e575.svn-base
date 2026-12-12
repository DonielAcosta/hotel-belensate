<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
if (!defined('BASEPATH')) exit('No direct script access allowed');
function logusu($modulo,$comentario){
	if(empty($modulo) || empty($comentario)) return false;
	$CI =& get_instance();

	if(!$CI->db->table_exists('logusu')){
		$mSQL="
		CREATE TABLE logusu (
			usuario  VARCHAR(12) NOT NULL DEFAULT '',
			fecha    DATE        NOT NULL DEFAULT '0000-00-00',
			hora     TIME        NOT NULL DEFAULT '00:00:00',
			modulo   VARCHAR(20)     NULL DEFAULT NULL,
			comenta  LONGTEXT        NULL DEFAULT NULL,
			conexion VARCHAR(50)     NULL DEFAULT NULL,
			id       INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			INDEX usuario (usuario),
			INDEX fecha   (fecha),
			INDEX modulo  (modulo)
		)
		COLLATE='utf8_general_ci'
		ENGINE=MyISAM
		";
		$CI->db->simple_query($mSQL);
	}

	$usr=$CI->session->userdata('usuario');
	if(empty($usr)) $usr='#AU#';
	$dbusr       = $CI->db->escape($usr);
	$dbcomentario= $CI->db->escape($comentario);
	$dbmodulo    = $CI->db->escape($modulo);
	if(!$CI->db->field_exists('conexion', 'logusu')){
		$mSQL = "ALTER TABLE `logusu` ADD COLUMN `conexion` VARCHAR(50) NULL AFTER `comenta`";
		$CI->db->simple_query($mSQL);
	}

	if(isset($_SERVER['REMOTE_ADDR'])){
		$dbip = $CI->db->escape($_SERVER['REMOTE_ADDR']);
	}else{
		$dbip='\'\'';
	}

	$mSQL="INSERT INTO logusu (usuario,fecha,hora,modulo,comenta,conexion) VALUES (${dbusr},CURDATE(),CURTIME(),${dbmodulo},${dbcomentario},${dbip})";
	return $CI->db->simple_query($mSQL);
}

function hlogusu($localiza,$observa1,$observa2=''){
	$CI =& get_instance();
	if(!$CI->db->table_exists('hlogusu')){
		$mSQL="
		CREATE TABLE hlogusu (
			localiza VARCHAR(8)  NULL DEFAULT NULL,
			observa1 TEXT        NULL DEFAULT NULL,
			observa2 TEXT        NULL DEFAULT NULL,
			usuario  VARCHAR(12) NULL DEFAULT NULL,
			fecha    DATE        NULL DEFAULT NULL,
			hora     VARCHAR(8)  NULL DEFAULT NULL,
			id       INT(11) NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			INDEX localiza (localiza)
		)
		COMMENT='log de cambios por habitacion'
		ENGINE=MyISAM
		";
		$CI->db->query($mSQL);
	}

	if(empty($localiza) || empty($observa1)) return false;
	$CI =& get_instance();

	$usr=$CI->session->userdata('usuario');
	if(empty($usr)) $usr='#AU#';
	$dbusr       = $CI->db->escape($usr);
	$localiza    = $CI->db->escape($localiza);
	$dbobserva1  = $CI->db->escape($observa1);
	$dbobserva2  = $CI->db->escape($observa2);

	$mSQL="
		INSERT INTO hlogusu (localiza, observa1, observa2, usuario,fecha, hora ) VALUES 
		(${localiza},${dbobserva1},${dbobserva2},${dbusr},CURDATE(),CURTIME())";
	return $CI->db->simple_query($mSQL);
}

// Guarda los valores por usuario
function valorusu($modulo='',$reporte='',$variable='',$valor=''){
	$CI =& get_instance();
	if(!$CI->db->table_exists('valuser')){
		$mSQL="
		CREATE TABLE valuser (
			usuario  VARCHAR(20)  NULL DEFAULT NULL,
			modulo   VARCHAR(20)  NULL DEFAULT NULL,
			reporte  VARCHAR(20)  NULL DEFAULT NULL,
			variable VARCHAR(20)  NULL DEFAULT NULL,
			valor    VARCHAR(254) NULL DEFAULT NULL,
			fecha    DATETIME     NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			maquina  VARCHAR(50)  NULL DEFAULT NULL,
			id       INT(11) NOT  NULL AUTO_INCREMENT,
		PRIMARY KEY (id),
		INDEX usuario (usuario, modulo),
		INDEX reporte (usuario, reporte)
		)
		COMMENT='Valores de Usuarios'
		ENGINE=MyISAM
		ROW_FORMAT=DYNAMIC
		";
		$CI->db->simple_query($mSQL);
	}

	$usr=$CI->session->userdata('usuario');
	if(empty($usr)) $usr='#AU#';
	$dbusr    = $CI->db->escape($usr);
	$modulo   = $CI->db->escape($modulo);
	$reporte  = $CI->db->escape($reporte);
	$variable = $CI->db->escape($variable);
	$valor    = $CI->db->escape($valor);

	$mSQL="SELECT COUNT(*) cana FROM valuser WHERE usuario=${dbusr} AND modulo=${modulo} AND reporte=${reporte} AND variable=${variable} ";
	if ($CI->datasis->dameval($mSQL)==0){
		$mSQL="
		INSERT INTO valuser (usuario, modulo, reporte, variable, valor ) 
		VALUES (${dbusr},${modulo},${reporte},${variable},${valor} )";
	}else{
		$mSQL="
		UPDATE valuser SET valor = ${valor}
		WHERE usuario=${dbusr} AND modulo=${modulo} AND reporte=${reporte} AND variable=${variable}";
	}

	return $CI->db->simple_query($mSQL);
}

// Trae los valores del usuario
function traevalusu($modulo='',$reporte='',$variable=''){
	$CI =& get_instance();
	if(!$CI->db->table_exists('valuser')){
		$mSQL="
		CREATE TABLE valuser (
			usuario  VARCHAR(20)  NULL DEFAULT NULL,
			modulo   VARCHAR(20)  NULL DEFAULT NULL,
			reporte  VARCHAR(20)  NULL DEFAULT NULL,
			variable VARCHAR(20)  NULL DEFAULT NULL,
			valor    VARCHAR(254) NULL DEFAULT NULL,
			fecha    DATETIME     NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			maquina  VARCHAR(50)  NULL DEFAULT NULL,
			id       INT(11) NOT  NULL AUTO_INCREMENT,
		PRIMARY KEY (id),
		INDEX usuario (usuario, modulo),
		INDEX reporte (usuario, reporte)
		)
		COMMENT='Valores de Usuarios'
		ENGINE=MyISAM
		ROW_FORMAT=DYNAMIC
		";
		$CI->db->simple_query($mSQL);
	}

	$usr=$CI->session->userdata('usuario');
	if(empty($usr)) $usr='#AU#';
	$dbusr    = $CI->db->escape($usr);
	$modulo   = $CI->db->escape($modulo);
	$reporte  = $CI->db->escape($reporte);
	$variable = $CI->db->escape($variable);

	$mSQL="SELECT valor FROM valuser WHERE usuario=${dbusr} AND modulo=${modulo} AND reporte=${reporte} AND variable=${variable} ";
	return $CI->datasis->dameval($mSQL);

}


function memowrite($comentario=NULL,$nfile='salida',$modo='wb'){
	if(empty($comentario)) return false;
	$CI =& get_instance();
	$CI->load->helper('file');
	if (!write_file("./system/logs/${nfile}.log", $comentario,$modo)){
		return false;
	}
	return true;
}

function memoborra($nfile='salida'){
	return unlink("./system/logs/${nfile}.log");
}
