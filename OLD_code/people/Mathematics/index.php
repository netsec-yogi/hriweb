<?php 
	$path = getcwd() . '/../../';
	
	include_once '/usr/src/_includes/magicquotes.inc.php';
	include_once '/usr/src/_includes/helpers.inc.php';
	include_once '/usr/src/_includes/functions.inc.php';
	require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';
	include 'core/init.inc.php'; 
	    
	    //check the $include_file using echo
	    //echo $include_file;
	  
	include $include_file; 
?>
