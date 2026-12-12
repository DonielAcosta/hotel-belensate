<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Layout Helper
 *
 * @package		YATS 1.2 -- The Layout Library
 * @subpackage	Helpers
 * @category	Template
 * @author		Mario Mariani
 * @copyright	Copyright (c) 2006-2007, mariomariani.net All rights reserved.
 * @license		http://svn.mariomariani.net/yats/trunk/license.txt
 */

// ------------------------------------------------------------------------

/*
 * Layout Helper Constants
 */

//Necesario para la version 1.7 de CI
$_FCPATH = (strpos(FCPATH,'index.php')===false) ? FCPATH :dirname(FCPATH);
//-------

$thisobject =& get_instance();
$thisobject->config->load('layout');
define('ASSETS_URL', base_url() . $thisobject->config->item('layout_assets'));
define('ASSETS_PATH', $_FCPATH  . $thisobject->config->item('layout_assets'));
define('THEME_PATH', $thisobject->config->item('layout_default') . '/');
define('SHARED_PATH', $thisobject->config->item('layout_shared'));
define('STYLES_PATH', $thisobject->config->item('layout_styles'));
define('IMAGES_PATH', $thisobject->config->item('layout_images'));
define('SCRIPT_PATH', $thisobject->config->item('layout_script'));

// ------------------------------------------------------------------------

/**
 * Display
 *
 * Tests and outputs a template variable to display it on a view. Its use
 * is recommended directly in the view files.
 *
 * Prototype: display("template-variable", array("library" => "function"));
 * Example:	  display("hello_user", array("agent" => "is_browser"));
 * Note: to execute the validation correctly all validators must 
 *		 return a boolean value -- if FALSE display() will echo NULL. 
 *
 * @access	public
 * @param	string	template variable i.e. data to display
 * @param	array	validation calls
 * @return	mixed	string with data to display or null
 */ 
function display($item, $validators = null)
{
	if (is_array($validators))
	{
		$thisobject =& get_instance();
		foreach ($validators as $key => $value)
		{
			if ($thisobject->$key->$value() === FALSE) return;
		}
	}

	return $item;
}

// ------------------------------------------------------------------------

/**
 * Dump
 *
 * Tests and returns a template variable to display it on a view. 
 *
 * Prototype: dump("template-variable", array("library" => "function"));
 * Example:	  dump("hello_user", array("agent" => "is_browser"));
 * Note: to execute the validation correctly all validators must 
 *		 return a boolean value -- if FALSE dump() will return NULL. 
 *
 * @access	public
 * @param	string	template variable i.e. data to display
 * @param	array	validation calls
 * @return	mixed	string with data to display or null
 */ 
function dump($item, $validators = null)
{
	if (is_array($validators))
	{
		$thisobject =& get_instance();
		foreach ($validators as $key => $value)
		{
			if ($thisobject->$key->$value() === FALSE) return;
		}
	}

	return $item;
}

// ------------------------------------------------------------------------

/**
 * Property
 *
 * Outputs a template property (those config variables started by 'app_').
 *
 * Prototype: property("template-property");
 * Example:	  property("app_title");
 *
 * @access	public
 * @param	string	the property name
 * @return	mixed	string with the property value or null if it's not found
 */ 
function property($item)
{
	$thisobject =& get_instance();
	return (!empty($item) && strstr($item, 'app_') !== FALSE) ? $thisobject->config->item($item) : null;
}

// ------------------------------------------------------------------------

/**
 * Style
 *
 * Outputs a css link tag
 *
 * Prototype: style("archive.css", additional-attributes);
 * Example:	  style("main.css", array('media'=>'screen', 'charset'=>'utf-8'));
 *
 * @access	public
 * @param	string	the filename inside the template's css folder
 * @param	string	array with miscellaneous tag attributes
 * @return	string	string with the property value 
 */ 
function style($file, $attributes = null)
{
	if (empty($file)) return;

	$thisobject =& get_instance();
	if (file_exists(ASSETS_PATH . SHARED_PATH . STYLES_PATH . $file))
	{
		$path2file = ASSETS_URL . SHARED_PATH . STYLES_PATH . $file;
	}
	else
	{
		if (file_exists(ASSETS_PATH . THEME_PATH . STYLES_PATH . $file))
		{
			$path2file = ASSETS_URL . THEME_PATH . STYLES_PATH . $file;
		}
		else
		{
			$path2file = ASSETS_URL . SHARED_PATH . STYLES_PATH . $file;
			log_message('error', 'Unable to load the requested file: ' . $file);
		}
	}
	if (is_array($attributes))
	{
		$retval = '<link rel="stylesheet" href="'. $path2file .'" type="text/css" ';
		foreach ($attributes as $key => $value)
		{
			$retval .= "$key=\"$value\" ";
		}
		$retval .= "/>\n";
	}
	else
	{
		$retval = '<link rel="stylesheet" href="'. $path2file .'" type="text/css" media="all" />' . "\n";
	}

	return $retval;
}

// ------------------------------------------------------------------------


/**
 * Style
 *
 * Outputs a css link tag
 *
 * Prototype: style("archive.css", additional-attributes);
 * Example:	  style("main.css", array('media'=>'screen', 'charset'=>'utf-8'));
 *
 * @access	public
 * @param	string	the filename inside the template's css folder
 * @param	string	array with miscellaneous tag attributes
 * @return	string	string with the property value 
 */ 
function styleup($file, $attributes = null){
	if (empty($file)) return;

	$thisobject =& get_instance();
	$thisobject->load->helper('file');

	if (file_exists(ASSETS_PATH . SHARED_PATH . STYLES_PATH . $file)){
		$path2file = ASSETS_URL . SHARED_PATH . STYLES_PATH . $file;
	} else {
		if (file_exists(ASSETS_PATH . THEME_PATH . STYLES_PATH . $file)){
			$path2file = ASSETS_URL . THEME_PATH . STYLES_PATH . $file;
		} else 	{
			$path2file = ASSETS_URL . SHARED_PATH . STYLES_PATH . $file;
			log_message('error', 'Unable to load the requested file: ' . $file);
		}
	}

	$retval = '<style>'.read_file($path2file).'</style>';

	return $retval;
}

// ------------------------------------------------------------------------


/**
 * Script
 *
 * Outputs a script tag
 *
 * Prototype: script("archive.js");
 * Example:	  script("main.js");
 *
 * @access	public
 * @param	string	the filename inside the template's css folder
 * @return	string	string with the property value
 */ 
function script($file)
{
	if (empty($file)) return;

	$thisobject =& get_instance();
	if (file_exists(ASSETS_PATH . SHARED_PATH . SCRIPT_PATH . $file))
	{
		$path2file = ASSETS_URL . SHARED_PATH . SCRIPT_PATH . $file;
	}
	else
	{
		if (file_exists(ASSETS_PATH . THEME_PATH . SCRIPT_PATH . $file))
		{
			$path2file = ASSETS_URL . THEME_PATH . SCRIPT_PATH . $file;
		}
		else
		{
			log_message('error', 'Unable to load the requested file: ' . $file);
			$path2file = ASSETS_URL . SHARED_PATH . SCRIPT_PATH . $file;
		}
	}
	$charset=$thisobject->config->item('charset');
	return '<script src="'. $path2file .'" type="text/javascript" charset="'.$charset.'"></script>' . "\n";
}


// ------------------------------------------------------------------------

/**
 * Image
 *
 * Outputs a img tag
 *
 * Prototype: image("image.yyz", "alt/title-attribute", "additional-attributes");
 * Example:	  image("movingpictures.jpg", "Moving Pictures", array('style'=>'border:0;float:right;margin:10px;'));
 *
 * @access	public
 * @param	string	the filename inside the template's image folder
 * @param	string	image description
 * @param	string	array with miscelaneous tag attributes
 * @return	string	string with the property value 
 */ 
function image($file, $alt = '#', $attributes = null)
{
	if (empty($file)) return;

	$thisobject =& get_instance();
	if (file_exists(ASSETS_PATH . SHARED_PATH . IMAGES_PATH . $file)){
		$path2file = ASSETS_URL . SHARED_PATH . IMAGES_PATH . $file;
	} else {
		if (file_exists(ASSETS_PATH . THEME_PATH . IMAGES_PATH . $file)){
			$path2file = ASSETS_URL . THEME_PATH . IMAGES_PATH . $file;
		} else {
			log_message('error', 'Unable to load the requested file: ' . $file);
			$path2file = ASSETS_URL . SHARED_PATH . IMAGES_PATH . $file;
		}
	}
	if (isset($path2file)) list($width, $height, $type, $attr) = @getimagesize($path2file);
	$retval = '<img src="'. (isset($path2file) ? $path2file : $file) .'" '. (isset($attr) ? $attr : null) .' alt="'. $alt .'" title="'. $alt .'" ';
	if (is_array($attributes)) {
		foreach ($attributes as $key => $value) $retval .= "$key=\"$value\" ";
	}
	$retval .= "/>";

	return $retval;
}

/**
* FavIcon
*
* Outputs a favorite icon tag
*
* Prototype: favicon("file.ext");
* Example:	 favicon("site-icon.ico");
*
* @access	public
* @param	string	the filename within the template's images folder
* @return	string	string with the property value
*/
function favicon($file)
{
	if (empty($file)) return;

	$thisobject =& get_instance();
	if (file_exists(ASSETS_PATH . SHARED_PATH . IMAGES_PATH . $file)){
		$path2file = ASSETS_URL . SHARED_PATH . IMAGES_PATH . $file;
	} else {
		if (file_exists(ASSETS_PATH . THEME_PATH . IMAGES_PATH . $file)){
			$path2file = ASSETS_URL . THEME_PATH . IMAGES_PATH . $file;
		} else {
			log_message('error', 'Unable to load the requested file: ' . $file);
			$path2file = ASSETS_URL . SHARED_PATH . IMAGES_PATH . $file;
		}
	}
	return '<link rel="shortcut icon" href="'. $path2file .'" type="image/ico" />' . "\n";
}

/**
* Hyperlink
*
* Outputs a link tag to other places on the web
*
* Prototype: hyperlink("url", "link-title", "target-attribute");
* Example:	 hyperlink("http://www.mariomariani.net", "M2/Blog", "blank");
*
* @access	public
* @param	string	the URL
* @param	string	link's title
* @param	string	target window (no underscore before the target)
*					- blank: all the links will open in new windows
* 					- self: all the links will open in the same frame they where clicked (default)
* 					- parent: all the links will open in the parent frameset
* 					- top: all the links will open in the full body of the window
* @param	string	array with miscelaneous tag attributes
* @return	string	string with the property value
*/
function hyperlink($location, $title, $target = 'self', $attributes = null)
{
	if (empty($location) || empty($title)) return;
	
	$retval = '<a href="'. $location .'" target="_'. $target .'" title="'. $title .'"';
	if (is_array($attributes)) 
	{
		foreach ($attributes as $key => $value) $retval .= " $key=\"$value\"";
	}
	$retval .= ">$title</a>\n";

	return $retval;
}

//**********************************************************************
// Envia los estilos directo
// Azul Normal   #2067B5
// Azul obscuro  #2E4B77
// Azul Claro    #2C8EF7
function styledi($file, $attributes = null){
	$CI   =& get_instance();
	$col  = $CI->datasis->estilos();
	$cual = str_replace('.css','',$file);
	$esti = [
		'estilos'    => 'body,html{height:100%}#header h1,#header h2{font-family:Verdana,Arial,Helvetica,sans-serif}#footer,#menu{background-color:'.$col[1].'}#micelanias,#tablemenu{width:182px}#pie,#pielateral,.pie{clear:both;height:66px;text-align:center}#header,#pie,#pielateral,.pie{text-align:center}#header h1,#header h2,#home h1{margin:0;border-color:#000}#ContenedoresDeData table,#header,body{padding:0}body{margin:0}#header{background:url(assets/default/css/templete_01.png) no-repeat '.$col[0].';margin:0}#footer{border:0 solid #afafaf;margin:1px;padding:2px 1px 1px;font-size:.8em;color:#fff}#cambioclave{background-color:#b45f04;margin:1px 0 0;border-radius:5px;font-weight:700;align:center;padding:3px;cursor:pointer}#header #form_usr form input,#header #form_usr form label{font-size:14px;border:0;font-weight:700}#header #form_usr{float:right;width:250px;margin:1px 10px 5px;color:#fff;font-weight:700;font-size:10px}#header #form_usr form input{background-image:url(assets/default/css/form_fon.jpg)}#header h1{color:#794434;font-weight:700}#header h2,#pie,#pielateral,.miniblanco,.pie{color:#fff}#header h2{font-weight:700;font-size:18px}#menu{height:15px}#linea{background-color:#b2b2b2;height:10px}#micelanias{float:left;padding-bottom:10px;padding-top:10px}#aizquierdo{float:left;width:175px;height:80%}#aderecha{float:right;border:1px solid}#acentro{overflow:auto;margin:0 10px}#pie,.pie{background:url(templete_16.jpg) right no-repeat '.$col[1].';font-weight:700;font-size:10px}.miniblanco,.mininegro{font-size:8px;font-family:Verdana,Arial,Helvetica,sans-serif;margin:5px;font-weight:700}#pielateral{background-color:'.$col[1].';font-weight:700;font-size:10px}#contenido{float:left;top:auto;margin-bottom:20px;width:100%;min-width:580px}#home{margin:2px;padding:2px;width:100%;border:3px solid}#home h1{font-family:Verdana,Arial,Helvetica,sans-serif;font-size:20px;color:'.$col[1].';font-weight:700}.miniblanco1{font-family:Verdana,Arial,Helvetica,sans-serif;font-size:9px;margin:5px;font-weight:700;color:#fff}.minipanel{font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px;margin:5px}#ContenedoresDeData{overflow:auto;width:340px;height:300px;border:thin solid #e4e4e4}#ContenedoresDeData table th{background:url(accor_tbg.gif)}#ContenedoresDeData table td{border-bottom:thin solid #e4e4e4}a:link,a:visited{text-decoration:none;font-weight:700;color:'.$col[1].'}a:hover{text-decoration:none;font-weight:700;color:#06f}ul{padding-left:5px}ul ul{padding-left:10px;font-size:12px}.inputsTooltip{border:1px solid #000;background-color:#444;padding:4px;color:#ccc;font-family:Arial,Helvetica,sans-serif;font-size:11px;width:150px}.inputsTooltip #tooltipTitle{font-weight:700}.ui-layout-pane{background:#fff;border:1px solid #bbb;padding:0;overflow:auto}.ui-layout-content{padding:10px;position:relative;overflow:auto}.layout-child-container,.layout-content-container{padding:0;overflow:hidden}.layout-child-container{border:0}.layout-scroll{overflow:auto}.layout-hide,.ui-layout-resizer-sliding .ui-layout-toggler{display:none}.ui-layout-resizer{background:#ddd;border:0 solid #bbb}.ui-layout-resizer-dragging,.ui-layout-resizer-open-hover{background:#c4e1a4}.ui-layout-resizer-dragging{border:1px solid #bbb}.ui-layout-resizer-north-dragging,.ui-layout-resizer-south-dragging,.ui-layout-toggler-east,.ui-layout-toggler-west{border-width:1px 0}.ui-layout-resizer-east-dragging,.ui-layout-resizer-west-dragging,.ui-layout-toggler-north,.ui-layout-toggler-south{border-width:0 1px}.ui-layout-resizer-dragging-limit{background:#e1a4a4}.ui-layout-resizer-closed-hover{background:#ebd5aa}.ui-layout-resizer-sliding{opacity:.1}.ui-layout-resizer-sliding-hover{opacity:1}.ui-layout-resizer-north-sliding-hover{border-bottom-width:1px}.ui-layout-resizer-south-sliding-hover{border-top-width:1px}.ui-layout-resizer-west-sliding-hover{border-right-width:1px}.ui-layout-resizer-east-sliding-hover{border-left-width:1px}.ui-layout-toggler{border:1px solid #bbb;background-color:#bbb}.ui-layout-resizer-hover .ui-layout-toggler{opacity:.6}.ui-layout-resizer-hover .ui-layout-toggler-hover,.ui-layout-toggler-hover{background-color:#fc6;opacity:1}.ui-layout-toggler .content{color:#666;font-size:12px;font-weight:700;width:100%;padding-bottom:.35ex}.ui-layout-mask{border:none!important;padding:0!important;margin:0!important;overflow:hidden!important;position:absolute!important;opacity:0!important;filter:Alpha(Opacity="0")!important}.ui-layout-mask-inside-pane{top:0!important;left:0!important;width:100%!important;height:100%!important}@media print{.ui-layout-pane,body.ui-layout-container{top:auto!important;bottom:auto!important;left:auto!important;right:auto!important}.ui-layout-pane,html{height:auto!important;overflow:visible!important}body.ui-layout-container{position:static!important}.ui-layout-resizer,.ui-layout-toggler{display:none!important}.ui-layout-pane{border:none!important;background:0 0!important;position:relative!important;width:auto!important}}',
		'rapyd'      => '.left,.right{float:left;padding:5px 5px 0}a,h1{background-color:transparent}#content h2,a{font-weight:400}#content{width:100%}.divider{clear:both;width:550px;margin-top:5px;margin-bottom:10px;border-bottom:1px solid #ccc}.left{width:100px;background-color:#eee}.right,body{background-color:#fff}.right{width:640px;margin:0;color:#000;border-left:1px solid #e6e6e6}.line{height:2px;margin:10px 0}.footer{clear:both;color:#999;padding:10px 0;border-top:1px solid #e6e6e6;text-align:center;line-height:13px}.footer a{text-decoration:underline}.code{margin:0 0 20px;font:11px "courier new",Tahoma,Arial,sans-serif;background:#f9f9f9;padding:0;border:1px solid #ddd}.encabe,body{margin-top:0}.note{padding:10px;background-color:#ffc}.note hr{border:0;border-bottom:1px solid #d9d900;height:1px}body{margin-left:0;margin-right:0;font-family:Lucida Grande,Verdana,Sans-serif;font-size:10px;color:#4f5155}a{color:#039}h1{color:#444;border-bottom:1px solid #d0d0d0;font-size:16px;font-weight:700;margin:24px 0 2px;padding:5px 0 6px}#content h2{color:#333;background-color:#efefef;font-size:22px;margin:0 0 15px;padding:3px 2px 3px 10px}.encabe{clear:both;width:100%;margin-bottom:0;background-color:'.$col[0].'}',
		'reportes'   => '.left,.right{float:left;padding:5px 5px 0}a,h1{background-color:transparent}#content h2,a{font-weight:400}#content{width:100%}.divider{clear:both;width:550px;margin-top:5px;margin-bottom:10px;border-bottom:1px solid #ccc}.left{width:100px;background-color:#eee}.right,body{background-color:#fff}.right{width:640px;margin:0;color:#000;border-left:1px solid #e6e6e6}.line{height:2px;margin:10px 0}.footer{clear:both;color:#999;padding:10px 0;border-top:1px solid #e6e6e6;text-align:center;line-height:13px}.footer a{text-decoration:underline}.code{margin:0 0 20px;font:11px "courier new",Tahoma,Arial,sans-serif;background:#f9f9f9;padding:0;border:1px solid #ddd}.encabe,body{margin-top:0}.note{padding:10px;background-color:#ffc}.note hr{border:0;border-bottom:1px solid #d9d900;height:1px}body{margin-left:0;margin-right:0;font-family:Lucida Grande,Verdana,Sans-serif;font-size:10px;color:#4f5155}a{color:#039}h1{color:#444;border-bottom:1px solid #d0d0d0;font-size:16px;font-weight:700;margin:24px 0 2px;padding:5px 0 6px}#content h2{color:#333;background-color:#efefef;font-size:22px;margin:0 0 15px;padding:3px 2px 3px 10px}.encabe{clear:both;width:100%;margin-bottom:0;background-color:'.$col[0].'}',
		'restaurant' => '#micelanias,#tablemenu{width:142px}#form_usr,#pie{text-align:center;font-size:10px;color:#fff}#header h1,#home h1{margin:0;border-color:#000}.miniblanco,.mininegro{font-size:8px}#ContenedoresDeData table,#header,body{padding:0}#home h1,a:link,a:visited{color:'.$col[1].'}a:hover,a:link,a:visited{text-decoration:none;font-weight:700}#form_usr,#form_usr form,#header h1,#home h1,#pie,.miniblanco,.mininegro,a:hover{font-weight:700}body{margin:0;background-image:url(bgrest.jpg)}#container{background:url(vline.jpg) 125px repeat-y;margin:0 auto;top:0;padding:0}#header{background:url(assets/default/css/templete_01.png) no-repeat '.$col[0].';height:77px;text-align:right;margin:0}#header h1{font-family:Verdana,Arial,Helvetica,sans-serif;color:#794434}#menu{background-color:'.$col[1].';height:15px}#linea{background-color:#b2b2b2;height:10px}#micelanias{float:left;padding-bottom:10px;padding-top:10px;height:350px}#pie{clear:both;background:url(templete_16.jpg) right top no-repeat '.$col[1].';height:66px}#contenido{float:left;top:auto;margin-bottom:20px;width:100%;min-width:580px}#form_usr,.miniblanco,.mininegro,.minipanel{font-family:Verdana,Arial,Helvetica,sans-serif;margin:5px}#form_usr{float:right}#form_usr form{margin:0;font-size:12px}#form_usr form input{font-size:inherit;font-weight:inherit;background-image:url(assets/default/css/form_fon.jpg);border:0}#home{margin:2px;padding:2px;width:100%}#home h1{font-family:Verdana,Arial,Helvetica,sans-serif;font-size:20px}.miniblanco{color:#fff}.minipanel{font-size:12px}#ContenedoresDeData{overflow:auto;width:340px;height:300px;border:thin solid #e4e4e4}#ContenedoresDeData table th{background:url(accor_tbg.gif)}#ContenedoresDeData table td{border-bottom:thin solid #e4e4e4}a:hover{color:#06f}ul{padding-left:5px}ul ul{padding-left:10px;font-size:12px}',
		'ventanas'   => '.left,.right{float:left;padding:5px 5px 0}a,h1{background-color:transparent}#content h2,a{font-weight:400}#content,#encabe{width:100%}#encabe,body{margin-top:0}body,ul.tabbernav li a:link{color:#4f5155}.divider{clear:both;width:550px;margin-top:5px;margin-bottom:10px;border-bottom:1px solid #ccc}.left{width:100px;background-color:#eee}.right,body{background-color:#fff}.right{width:640px;margin:0;color:#000;border-left:1px solid #e6e6e6}#smenu{background-color:'.$col[1].';font-size:12px;color:#fff}#smenu a:link,#smenu a:visited{font-size:12px;color:#fff;font-weight:700;-moz-border-radius:7px;-webkit-border-radius:7px;border-radius:7px;-webkit-box-shadow:1px 2px 2px rgba(0,0,0,.6);-moz-box-shadow:1px 2px 2px rgba(0,0,0,.6);box-shadow:1px 2px 2px rgba(0,0,0,.6);background:#2e4877;display:inline-block;padding:2px 12px;outline:0;text-decoration:none}#smenu a:hover{background:#f7be81;color:#000;padding:2px 15px}.line{height:2px;margin:10px 0}.footer{clear:both;color:#999;padding:10px 0;border-top:1px solid #e6e6e6;text-align:center;line-height:13px}.footer a{text-decoration:underline}.code{margin:0 0 20px;font:11px "courier new",Tahoma,Arial,sans-serif;background:#f9f9f9;padding:0;border:1px solid #ddd}.note{padding:10px;background-color:#ffc}.note hr{border:0;border-bottom:1px solid #d9d900;height:1px}body{margin-left:0;margin-right:0;font-family:Lucida Grande,Verdana,Sans-serif}a{color:#039}h1{color:#444;border-bottom:1px solid #d0d0d0;font-size:16px;font-weight:700;margin:24px 0 2px;padding:5px 0 6px}#content h2{color:#333;background-color:#efefef;font-size:22px;margin:0 0 15px;padding:3px 2px 3px 10px}#encabe{background:url(ventana_encab.png) no-repeat '.$col[0].';min-width:40;clear:both;height:40px;margin-bottom:0}#encabe h1{color:#fff;font-weight:700;font-size:18px;text-align:center;margin:0 0 1px;padding:3px 2px 3px 3px;border-bottom:0 solid #d0d0d0}.tabberlive .tabbertab h2,.tabberlive .tabbertab h3,.tabberlive .tabbertabhide{display:none}.tabberlive{margin-top:1em}ul.tabbernav{margin:0;padding:3px 0;border-bottom:1px solid #778;font:bold 12px Verdana,sans-serif}ul.tabbernav li{list-style:none;margin:0;display:inline}ul.tabbernav li a{padding:2px .5em;margin-left:1px;border:1px solid #6e7375;border-bottom:none;background:#e4e4e4;font-weight:700;text-decoration:none}ul.tabbernav li a:visited{color:#778}ul.tabbernav li a:hover{color:#000;background:#999;border-color:#6e7375}ul.tabbernav li.tabberactive a{background-color:#fff;border-bottom:1px solid #fff}ul.tabbernav li.tabberactive a:hover{color:#000;background:#fff;border-bottom:1px solid #fff}.tabberlive .tabbertab{padding:5px;border:1px solid #aaa;border-top:0}.tabberlive#tab2 .tabbertab{height:200px;overflow:auto}',
		'menutab'    => '#ddimagetabs li a,#ddimagetabs ul{padding:3px 9px 2px 5px;margin:0;font:bold 12px Verdana}#ddimagetabs{background-color:'.$col[0].';vertical-align:bottom}#ddimagetabs ul{list-style-type:none;text-align:left}#ddimagetabs li{display:inline;margin:0}#ddimagetabs li a{text-decoration:none;border-left:1px solid #ddd;color:#000;background:'.$col[2].' top right no-repeat}#ddimagetabs li a:visited{color:#000}#ddimagetabs li a.current,#ddimagetabs li a:hover{color:#fff;background:'.$col[1].' top right no-repeat}#tabcontentcontainer{width:100%;height:1.5em;background-color:'.$col[1].';font:bold 12px Verdana;color:#fff}.tabcontent{display:none}'
	];

	if ($cual == 'zzmenutab') 
		return style($file, $attributes);
	else
		return '<style>'.$esti[$cual].'</style>';
}



// EOF
