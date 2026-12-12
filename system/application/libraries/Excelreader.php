<?php                               
include('XLSXReader.php');                                  
class Excelreader extends XLSXReader{

	function __construct(){
	
	}

	function load($filePath){
		parent::__construct($filePath);
	}

}
