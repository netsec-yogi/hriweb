<?php  
	
	$path = getcwd() . '/../../';
	include_once '/usr/src/_includes/magicquotes.inc.php'; 
	require_once '/usr/src/lib/password_compatibility_library.php';
	require_once '/usr/src/_includes/access.inc.php';


	//log in first!
	if (!userIsLoggedIn()) 
	{
		include $path . 'webadmin/login.html.php'; 
  	exit();
	}

	//only Hindi translators
	if (!userHasRole('Hindi Translator'))
	{
	  $error = 'Only hindi translator can access this page.';
	  include $path . 'webadmin/accessdenied.html.php';
	  exit();
	}

	$pagetitle = 'HRI CONTENT MANAGEMENT SYSTEM FOR HINDI CONTENTS'; 
	include 'hi.html.php';
?>
