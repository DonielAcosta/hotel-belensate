<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
function numletra($numero){
	require_once('Numletra.php');

	$numa = new numletra();
	$numa->setNumero($numero);
	return $numa->letra();
}

function numletra_entero($numero){
	require_once('Numletra.php');

	$numa = new numletra();
	$numa->setNumero($numero);
	return $numa->letra_entero();
}