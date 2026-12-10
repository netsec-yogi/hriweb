<?php 

  if (empty($_GET['page'])) 
  {
  	//header('Location: ?page=home');
  	//user friendly links
  	header('Location: Administration');
  	die();
  } 

  //to display the path of the file
  //die(__FILE__);
  
  /* //to display the path of the directory
  $core_path = dirname(__FILE__);
  die($core_path); */

  $core_path = dirname(__FILE__);

  $pages = scandir("{$core_path}/pages");
  unset($pages[0], $pages[1]);

  foreach ($pages as &$page) {
  	$page = substr($page, 0, strpos($page, '.'));
    
  }

  /* print_r($pages);
  die();
  */

if (!empty($_GET['page']) && ($_GET['page'] != '--') && in_array($_GET['page'], $pages) === false) 
  {
    //check for individual profiles
    $email = $_GET['page']; 

    $path = "/var/www/htdocs/people/Administration/";
   
    include $path . 'profile/profile_responsive.inc.php';
    exit();
  } 
  elseif (in_array($_GET['page'], $pages)) //include the requested page
  { 
  	$include_file = "{$core_path}/pages/{$_GET['page']}.inc.php";

  } 
  else //show the home page of physics
  {
  	$include_file = "{$core_path}/pages/Administration.inc.php";
  }
  
?>
