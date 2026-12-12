<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * ProteoERP
 *
 * @autor    Carlos Piña
 * @license  GNU GPL v3
*/
class Reconversion extends Controller {
	var $url ='supervisor/';
	
	function __construct(){
		parent::__construct();
		
	}
	
	function index(){
		$this->instalar();
		$data=array();
		$data['namedb'] = $this->db->database;
		$mSQL = 'SELECT COUNT(*) FROM backupdb';
		$query = $this->datasis->dameval($mSQL);
		if($query==0){
			$data['backupdb'] = 'Nunca Realizado';
		}else{
			$dbfecha = $this->datasis->dameval('SELECT date FROM backupdb ORDER BY id DESC');
			$dbhora  = $this->datasis->dameval('SELECT time FROM backupdb ORDER BY id DESC');
			$data['backupdb'] = $dbfecha.' '.$dbhora;
		}
		
		$this->load->view('view_reconversion',$data);
	}
	
	function marktable(){
		$table  = $this->db->escape($this->input->post('numero'));
		$activo = $this->db->escape($this->input->post('activo'));
		$mSQL  = 'UPDATE `reconv` SET `active` = "S" WHERE `table`='.$table; 
		$this->db->query($mSQL);
		$mSQL  = 'UPDATE `itreconv` SET `active` = "S" WHERE `table`='.$table; 
		$this->db->query($mSQL);
	}
	
	function showfields(){
		$table = $this->db->escape($this->input->post('tabla'));
		$data = array();
		$mSQL = 'SELECT `field`, `table`, `active`, `reconver` FROM `itreconv` WHERE `table` ='.$table.'AND `exist` = "S"';
		$query  = $this->db->query($mSQL);
		$result = $query->result();
		$data['valores'] = $result;
		echo json_encode($data);
	}
	
	function alltables(){
		$mSQL = 'UPDATE reconv SET active = "S" WHERE active != "S"';
		$this->db->query($mSQL);
		$mSQL = 'UPDATE itreconv SET active = "S" WHERE active != "S"';
		$this->db->query($mSQL);
	}
	
	function nonetables(){
		$mSQL = 'UPDATE reconv SET active = "N" WHERE active != "N"';
		$this->db->query($mSQL);
		$mSQL = 'UPDATE itreconv SET active = "N" WHERE active != "N"';
		$this->db->query($mSQL);
	}
	
	function getvalue(){
		$data = array();
		$mSQL = 'SELECT `table`, `reconver`, `active` FROM `reconv`';
		$query  = $this->db->query($mSQL);
		$result = $query->result();
		$data['valores'] = $result;
		echo json_encode($data);
	}
	
	function instalar(){
		if(!$this->db->table_exists('reconv')){
			$mSQL="
			CREATE TABLE `reconv` (
			`table` CHAR(20) NOT NULL DEFAULT '',
			`reconver` CHAR(1) NOT NULL DEFAULT 'N',
			`active` CHAR(1) NOT NULL DEFAULT 'N',
			`comment` CHAR(255) NOT NULL,
			`stamp` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (`id`) USING BTREE,
			UNIQUE INDEX `table` (`table`) USING BTREE)
			COMMENT='Reconversion Monetaria'
			ENGINE=MyISAM";
			
			$this->db->query($mSQL);
		}
		
		if(!$this->db->table_exists('itreconv')){
			$mSQL="
			CREATE TABLE `itreconv` (
			`table` CHAR(20) NOT NULL DEFAULT '',
			`field` CHAR(40) NOT NULL DEFAULT '',
			`reconver` CHAR(1) NOT NULL DEFAULT 'N',
			`active` CHAR(1) NOT NULL DEFAULT 'N',
			`exist` CHAR(1) NOT NULL DEFAULT 'N',
			`comment` CHAR(255) NOT NULL,
			`stamp` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (`id`) USING BTREE,
			INDEX `table` (`table`) USING BTREE)
			COMMENT='Campos De Reconversion Monetaria'
			ENGINE=MyISAM";
			
			$this->db->query($mSQL);
		}
		
		if(!$this->db->table_exists('backupdb')){
			$mSQL="
			CREATE TABLE `backupdb` (
			`date` DATE NOT NULL DEFAULT '0000-00-00',
			`time` TIME NOT NULL DEFAULT '00:00:00',
			`stamp` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (`id`) USING BTREE)
			COMMENT='Backup of data'
			ENGINE=MyISAM";
			
			$this->db->query($mSQL);
		}
		
		$mSQL = 'SELECT COUNT(*) FROM reconv';
		$query= $this->datasis->dameval($mSQL);
		if($query==0){
			$mSQL = 'TRUNCATE TABLE itreconv';
			$this->db->query($mSQL);
			
			$data=array();
			$data[] = 'apan';
			$data[] = 'banc';
			$data[] = 'bcaj';
			$data[] = 'bconci';
			$data[] = 'bmov';
			$data[] = 'botr';
			$data[] = 'bsal';
			$data[] = 'casi';
			$data[] = 'conver';
			$data[] = 'costos';
			$data[] = 'cruc';
			$data[] = 'eventas';
			$data[] = 'gereten';
			$data[] = 'gitser';
			$data[] = 'gser';
			$data[] = 'invresu';
			$data[] = 'itbcaj';
			$data[] = 'itcasi';
			$data[] = 'itccli';
			$data[] = 'itconv';
			$data[] = 'itcruc';
			$data[] = 'itordc';
			$data[] = 'itords';
			$data[] = 'itotin';
			$data[] = 'itpfac';
			$data[] = 'itppro';
			$data[] = 'itrcaj';
			$data[] = 'itretc';
			$data[] = 'itrivc';
			$data[] = 'itscon';
			$data[] = 'itscst';
			$data[] = 'itsnte';
			$data[] = 'itspre';
			$data[] = 'itssal';
			$data[] = 'itstra';
			$data[] = 'monecam';
			$data[] = 'nomina';
			$data[] = 'ordc';
			$data[] = 'ords';
			$data[] = 'otin';
			$data[] = 'pfac';
			$data[] = 'pres';
			$data[] = 'prmo';
			$data[] = 'rcaj';
			$data[] = 'reparto';
			$data[] = 'retc';
			$data[] = 'rete';
			$data[] = 'riva';
			$data[] = 'rivc';
			$data[] = 'scaj';
			$data[] = 'scli';
			$data[] = 'scon';
			$data[] = 'scst';
			$data[] = 'sfac';
			$data[] = 'sfpa';
			$data[] = 'sinv';
			$data[] = 'sitems';
			$data[] = 'sitemsaupreca';
			$data[] = 'smov';
			$data[] = 'snte';
			$data[] = 'spre';
			$data[] = 'sprm';
			
			foreach($data as $table){
				if($this->db->table_exists($table)){
					$item=array();
					$item['table'] = $table;
					
					$this->db->insert('reconv',$item);
					
					$this->fields_creation($table);
				}
			}
		}
	}
	
	function fields_creation($table){
		if($table=='apan'){
			$field=array();
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='banc'){
			$field=array();
			$field[] = 'saldo';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='bcaj'){
			$field=array();
			$field[] = 'tarjeta';
			$field[] = 'tdebito';
			$field[] = 'cheques';
			$field[] = 'efectivo';
			$field[] = 'comision';
			$field[] = 'islr';
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='bconci'){
			$field=array();
			$field[] = 'saldoi';
			$field[] = 'saldof';
			$field[] = 'deposito';
			$field[] = 'credito';
			$field[] = 'cheque';
			$field[] = 'debito';
			$field[] = 'cdeposito';
			$field[] = 'ccredito';
			$field[] = 'ccheque';
			$field[] = 'cdebito';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='bmov'){
			$field=array();
			$field[] = 'saldo';
			$field[] = 'monto';
			$field[] = 'bruto';
			$field[] = 'comision';
			$field[] = 'impuesto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='botr'){
			$field=array();
			$field[] = 'precio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='bsal'){
			$field=array();
			$field[] = 'saldo';
			$field[] = 'saldo01';
			$field[] = 'saldo02';
			$field[] = 'saldo03';
			$field[] = 'saldo04';
			$field[] = 'saldo05';
			$field[] = 'saldo06';
			$field[] = 'saldo07';
			$field[] = 'saldo08';
			$field[] = 'saldo09';
			$field[] = 'saldo10';
			$field[] = 'saldo11';
			$field[] = 'saldo12';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='casi'){
			$field=array();
			$field[] = 'total';
			$field[] = 'debe';
			$field[] = 'haber';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='conver'){
			$field=array();
			$field[] = 'pond';
			$field[] = 'cxp';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='costos'){
			$field=array();
			$field[] = 'monto';
			$field[] = 'saldo';
			$field[] = 'promedio';
			$field[] = 'promdif';
			$field[] = 'venta';
			$field[] = 'salventa';
			$field[] = 'contado';
			$field[] = 'cunitario';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='cruc'){
			$field=array();
			$field[] = 'saldoa';
			$field[] = 'saldod';
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='eventas'){
			$field=array();
			$field[] = 'tota';
			$field[] = 'costo';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='gereten'){
			$field=array();
			$field[] = 'base';
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='gitser'){
			$field=array();
			$field[] = 'precio';
			$field[] = 'iva';
			$field[] = 'importe';
			$field[] = 'dacum';
			$field[] = 'residual';
			$field[] = 'montasa';
			$field[] = 'monredu';
			$field[] = 'monadic';
			$field[] = 'tasa';
			$field[] = 'reducida';
			$field[] = 'sobretasa';
			$field[] = 'exento';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='gser'){
			$field=array();
			$field[] = 'totpre';
			$field[] = 'totiva';
			$field[] = 'totbruto';
			$field[] = 'reten';
			$field[] = 'totneto';
			$field[] = 'monto1';
			$field[] = 'monto2';
			$field[] = 'monto3';
			$field[] = 'credito';
			$field[] = 'anticipo';
			$field[] = 'preten';
			$field[] = 'breten';
			$field[] = 'reteiva';
			$field[] = 'montasa';
			$field[] = 'monredu';
			$field[] = 'monadic';
			$field[] = 'tasa';
			$field[] = 'reducida';
			$field[] = 'sobretasa';
			$field[] = 'exento';
			$field[] = 'reteica';
			$field[] = 'retesimple';
			$field[] = 'reteter';
			$field[] = 'reduiva';
			$field[] = 'rebamonto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='invresu'){
			$field=array();
			$field[] = 'inicial';
			$field[] = 'compras';
			$field[] = 'ventas';
			$field[] = 'final';
			$field[] = 'mentradas';
			$field[] = 'msalidas';
			$field[] = 'mconsigna';
			$field[] = 'mdiff';
			$field[] = 'copromedio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itbcaj'){
			$field=array();
			$field[] = 'denomi';
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itcasi'){
			$field=array();
			$field[] = 'debe';
			$field[] = 'haber';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itccli'){
			$field=array();
			$field[] = 'monto';
			$field[] = 'abono';
			$field[] = 'ppago';
			$field[] = 'reten';
			$field[] = 'cambio';
			$field[] = 'mora';
			$field[] = 'reteiva';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itconv'){
			$field=array();
			$field[] = 'salida';
			$field[] = 'entrada';
			$field[] = 'costo';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itcruc'){
			$field=array();
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itordc'){
			$field=array();
			$field[] = 'costo';
			$field[] = 'importe';
			$field[] = 'montoiva';
			$field[] = 'ultimo';
			$field[] = 'precio1';
			$field[] = 'precio2';
			$field[] = 'precio3';
			$field[] = 'precio4';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itords'){
			$field=array();
			$field[] = 'precio';
			$field[] = 'iva';
			$field[] = 'importe';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itotin'){
			$field=array();
			$field[] = 'precio';
			$field[] = 'impuesto';
			$field[] = 'importe';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itpfac'){
			$field=array();
			$field[] = 'preca';
			$field[] = 'tota';
			$field[] = 'costo';
			$field[] = 'pvp';
			$field[] = 'mostrado';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itppro'){
			$field=array();
			$field[] = 'monto';
			$field[] = 'abono';
			$field[] = 'ppago';
			$field[] = 'reten';
			$field[] = 'cambio';
			$field[] = 'mora';
			$field[] = 'breten';
			$field[] = 'reteiva';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itrcaj'){
			$field=array();
			$field[] = 'recibido';
			$field[] = 'sistema';
			$field[] = 'diferencia';
			$field[] = 'cambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itretc'){
			$field=array();
			$field[] = 'base';
			$field[] = 'impuesto';
			$field[] = 'gtotal';
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itrivc'){
			$field=array();
			$field[] = 'exento';
			$field[] = 'general';
			$field[] = 'geneimpu';
			$field[] = 'adicional';
			$field[] = 'adicimpu';
			$field[] = 'reducida';
			$field[] = 'reduimpu';
			$field[] = 'stotal';
			$field[] = 'impuesto';
			$field[] = 'gtotal';
			$field[] = 'reiva';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itscon'){
			$field=array();
			$field[] = 'precio';
			$field[] = 'importe';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itscst'){
			$field=array();
			$field[] = 'costo';
			$field[] = 'importe';
			$field[] = 'montoiva';
			$field[] = 'ultimo';
			$field[] = 'precio1';
			$field[] = 'precio2';
			$field[] = 'precio3';
			$field[] = 'precio4';
			$field[] = 'costor';
			$field[] = 'importer';
			$field[] = 'gastoa';
			$field[] = 'gastop';
			$field[] = 'estima';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itsnte'){
			$field=array();
			$field[] = 'precio';
			$field[] = 'importe';
			$field[] = 'mostrado';
			$field[] = 'dolarcambio';
			$field[] = 'pond';
			$field[] = 'ultimo';
			$field[] = 'standard';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itspre'){
			$field=array();
			$field[] = 'preca';
			$field[] = 'importe';
			$field[] = 'pond';
			$field[] = 'precio4';
			$field[] = 'ultimo';
			$field[] = 'totaorg';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itssal'){
			$field=array();
			$field[] = 'costo';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='itstra'){
			$field=array();
			$field[] = 'precio1';
			$field[] = 'precio2';
			$field[] = 'precio3';
			$field[] = 'precio4';
			$field[] = 'costo';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='monecam'){
			$field=array();
			$field[] = 'cambio';
			$field[] = 'oficial';
			$field[] = 'referencia';
			$field[] = 'mercado1';
			$field[] = 'mercado2';
			$field[] = 'mercado3';
			$field[] = 'mercado4';
			$field[] = 'prenom';
			$field[] = 'basenom';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='nomina'){
			$field=array();
			$field[] = 'valor';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='ordc'){
			$field=array();
			$field[] = 'montotot';
			$field[] = 'montoiva';
			$field[] = 'montonet';
			$field[] = 'montofac';
			$field[] = 'anticipo';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='ords'){
			$field=array();
			$field[] = 'totpre';
			$field[] = 'totiva';
			$field[] = 'totbruto';
			$field[] = 'saldo';
			$field[] = 'anticipo';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='otin'){
			$field=array();
			$field[] = 'totals';
			$field[] = 'iva';
			$field[] = 'totalg';
			$field[] = 'montasa';
			$field[] = 'monredu';
			$field[] = 'monadic';
			$field[] = 'tasa';
			$field[] = 'reducida';
			$field[] = 'sobretasa';
			$field[] = 'exento';
			$field[] = 'reduiva';
			$field[] = 'rebamonto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='pfac'){
			$field=array();
			$field[] = 'totals';
			$field[] = 'iva';
			$field[] = 'totalg';
			$field[] = 'anticipo';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='pres'){
			$field=array();
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='prmo'){
			$field=array();
			$field[] = 'monto';
			$field[] = 'mcuota';
			$field[] = 'interes';
			$field[] = 'cflat';
			$field[] = 'monto1i';
			$field[] = 'gastoadm';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='rcaj'){
			$field=array();
			$field[] = 'recibido';
			$field[] = 'ingreso';
			$field[] = 'parcial';
			$field[] = 'xventa';
			$field[] = 'xviva';
			$field[] = 'xdevo';
			$field[] = 'xdiva';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='reparto'){
			$field=array();
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='retc'){
			$field=array();
			$field[] = 'stotal';
			$field[] = 'impuesto';
			$field[] = 'gtotal';
			$field[] = 'monto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='rete'){
			$field=array();
			$field[] = 'pama1';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='riva'){
			$field=array();
			$field[] = 'exento';
			$field[] = 'general';
			$field[] = 'geneimpu';
			$field[] = 'adicional';
			$field[] = 'adicimpu';
			$field[] = 'reducida';
			$field[] = 'reduimpu';
			$field[] = 'stotal';
			$field[] = 'impuesto';
			$field[] = 'gtotal';
			$field[] = 'reiva';
			$field[] = 'reduiva';
			$field[] = 'rebamonto';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='rivc'){
			$field=array();
			$field[] = 'exento';
			$field[] = 'general';
			$field[] = 'geneimpu';
			$field[] = 'adicional';
			$field[] = 'adicimpu';
			$field[] = 'reducida';
			$field[] = 'reduimpu';
			$field[] = 'stotal';
			$field[] = 'impuesto';
			$field[] = 'gtotal';
			$field[] = 'reiva';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='scaj'){
			$field=array();
			$field[] = 'apertura';
			$field[] = 'cierre';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='scli'){
			$field=array();
			$field[] = 'limite';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='scon'){
			$field=array();
			$field[] = 'stotal';
			$field[] = 'impuesto';
			$field[] = 'gtotal';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='scst'){
			$field=array();
			$field[] = 'montotot';
			$field[] = 'montoiva';
			$field[] = 'montonet';
			$field[] = 'montototr';
			$field[] = 'montoivar';
			$field[] = 'montonetr';
			$field[] = 'anticipo';
			$field[] = 'inicial';
			$field[] = 'credito';
			$field[] = 'flete';
			$field[] = 'otros';
			$field[] = 'reten';
			$field[] = 'ppago';
			$field[] = 'peaje';
			$field[] = 'moriginal';
			$field[] = 'msubtotal';
			$field[] = 'apagar';
			$field[] = 'exento';
			$field[] = 'sobretasa';
			$field[] = 'reducida';
			$field[] = 'tasa';
			$field[] = 'descu';
			$field[] = 'cargos';
			$field[] = 'licor';
			$field[] = 'reteiva';
			$field[] = 'montasa';
			$field[] = 'monredu';
			$field[] = 'monadic';
			$field[] = 'cexento';
			$field[] = 'cgenera';
			$field[] = 'civagen';
			$field[] = 'creduci';
			$field[] = 'civared';
			$field[] = 'cadicio';
			$field[] = 'civaadi';
			$field[] = 'cstotal';
			$field[] = 'ctotal';
			$field[] = 'cimpuesto';
			$field[] = 'crebamonto';
			$field[] = 'margens';
			$field[] = 'reduiva';
			$field[] = 'rebamonto';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='sfac'){
			$field=array();
			$field[] = 'iva';
			$field[] = 'inicial';
			$field[] = 'totals';
			$field[] = 'totalg';
			$field[] = 'comision';
			$field[] = 'comical';
			$field[] = 'exento';
			$field[] = 'tasa';
			$field[] = 'reducida';
			$field[] = 'sobretasa';
			$field[] = 'montasa';
			$field[] = 'monredu';
			$field[] = 'monadic';
			$field[] = 'notcred';
			$field[] = 'reiva';
			$field[] = 'pagacon';
			$field[] = 'basecomi';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='sfpa'){
			$field=array();
			$field[] = 'monto';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='sinv'){
			$field=array();
			$field[] = 'prepro1';
			$field[] = 'prepro2';
			$field[] = 'prepro3';
			$field[] = 'pond';
			$field[] = 'ultimo';
			$field[] = 'base1';
			$field[] = 'base2';
			$field[] = 'base3';
			$field[] = 'base4';
			$field[] = 'precio1';
			$field[] = 'precio2';
			$field[] = 'precio3';
			$field[] = 'precio4';
			$field[] = 'standard';
			$field[] = 'tasadolar';
			$field[] = 'tasad';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='sitems'){
			$field=array();
			$field[] = 'preca';
			$field[] = 'tota';
			$field[] = 'costo';
			$field[] = 'ultimo';
			$field[] = 'pvp';
			$field[] = 'precio4';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='sitemsaupreca'){
			$field=array();
			$field[] = 'preca';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='smov'){
			$field=array();
			$field[] = 'monto';
			$field[] = 'impuesto';
			$field[] = 'abonos';
			$field[] = 'reteiva';
			$field[] = 'montasa';
			$field[] = 'tasa';
			$field[] = 'exento';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='snte'){
			$field=array();
			$field[] = 'stotal';
			$field[] = 'impuesto';
			$field[] = 'gtotal';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='spre'){
			$field=array();
			$field[] = 'iva';
			$field[] = 'incial';
			$field[] = 'totals';
			$field[] = 'totalg';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
		
		if($table=='sprm'){
			$field=array();
			$field[] = 'monto';
			$field[] = 'impuesto';
			$field[] = 'abonos';
			$field[] = 'ppago';
			$field[] = 'reteiva';
			$field[] = 'montasa';
			$field[] = 'monredu';
			$field[] = 'monadic';
			$field[] = 'tasa';
			$field[] = 'reducida';
			$field[] = 'sobretasa';
			$field[] = 'exento';
			$field[] = 'preabono';
			$field[] = 'preppago';
			$field[] = 'dolarcambio';
			
			foreach($field as $row){
				$campo=array();
				$campo['table'] = $table;
				$campo['field'] = $row;
				if($this->db->field_exists($row, $table)){
					$campo['exist'] = 'S';
				}else{
					$campo['exist'] = 'N';
				}
				
				$this->db->insert('itreconv',$campo);
			}
		}
	}
	
	function backup(){
		date_default_timezone_set('America/Caracas');
		//*************************
		//EDITAR LOS PARAMETROS
		//*************************
		$hostname = $this->input->post('hostname');
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$dbName   = $this->db->database;
		$dbResp   = $this->input->post('namebackup');
		
		//****************************
		// Hace el respaldo
		//****************************
		
		$pwd = (!empty($password))? "-p${password}":'';
		
		$conn = new mysqli($hostname, $username, $password);
		if($conn->connect_error){
			echo 'No se pudo conectar al servidor '.$conn->connect_error;
			return true;
		}
		
		/*
		$result=$conn->query("SELECT `valor` FROM `${dbName}`.`valores` WHERE `nombre`='${campovalor}'");
		$errno=$conn->connect_errno;
		
		if($errno!=0){
			echo "ERROR: La Tabla '${dbName}' no parece pertenecer al sistema ProteoERP\n";
			return true;
		}
		
		if($result->num_rows > 0){
			$row = $result->fetch_assoc();
			if($row['valor']=='S'){
				echo "ERROR: Esta respaldando un sistema ya reconvertido\n";
				return true;
			}
		}
		*/
		
		if(!$conn->select_db($dbName)){
			echo "No se pudo seleccionar la Base de Datos ${dbName}";
			return true;
		}
		
		//$conn->real_query("DROP TABLE IF EXISTS `reconv`");
		$conn->real_query("DROP DATABASE IF EXISTS `${dbResp}`");
		$conn->real_query("CREATE DATABASE `${dbResp}`");
		
		//$shell="mysql -h${hostname} -u${username} ${pwd} -D ${dbResp}<reconv.sql";
		//$salida = shell_exec($shell);
		
		//echo "${salida} \n";
		
		if(!$conn->select_db($dbResp)){
			echo "No se pudo seleccionar la Base de Datos de respaldo ${dbResp}";
			return true;
		}
		
		$fecha = date('Y-m-d');
		$hora  = date('H:i:s');
		$dataresp=array();
		$dataresp['date'] = $fecha;
		$dataresp['time'] = $hora;
		
		$this->db->insert('backupdb',$dataresp);
		
		echo "Respaldando en ${dbResp}...";
		
		$result = $conn->query("SHOW TABLES FROM `${dbName}`");
		while($row = $result->fetch_array(MYSQLI_NUM)){
			$tabla=$row[0];
			echo " ${tabla} ";
			$shell="mysqldump -h${hostname} -u${username} ${pwd} --opt ${dbName} ${tabla}|mysql -h${hostname} -u${username} ${pwd} -D ${dbResp}";
			$salida = shell_exec($shell);
		}
		
		echo "\nListo ${salida} \n";
		
		$conn->close();
		
		return false;
	
	}
}
?>
