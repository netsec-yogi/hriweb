<?php 
  if (empty($_GET['page'])) 
  {
  	//user friendly links
  	header('Location: Physics');
  	die();
  } 


  $core_path = dirname(__FILE__);

  $pages = scandir("{$core_path}/pages");
  unset($pages[0], $pages[1]);

  foreach ($pages as &$page) {
  	$page = substr($page, 0, strpos($page, '.'));
    
  }


  if (!empty($_GET['page']) && in_array($_GET['page'], $pages) === false) 
  {
    //check for individual profiles
    $email = html(trim($_GET['page'])); 

    $path = "/var/www/htdocs/people/Physics/";
    include $path . 'profile/profile_responsive.inc.php';
    exit();
  } 
  elseif (in_array($_GET['page'], $pages)) //include the requested page
  { 
  	$include_file = "{$core_path}/pages/{$_GET['page']}.inc.php";

  } 
  /*else //show the home page of physics
  {
  	$include_file = "{$core_path}/pages/Physics.inc.php";
  }*/
  
?>
