<?php 
	$pagetitle = "Manage Seminars";
	$path = getcwd() . '/../../../';
	include_once '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  require_once '/usr/src/_includes/access.inc.php';
  include '/usr/src/_includes/db.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php'; 

   $email = '';
   if (!userIsLoggedIn()) 
  {
    include $path . 'webadmin/login.html.php'; 
    exit();
  }

  //Check the role of the user
  if (!userHasRole('Account Administrator') )
  {
    $error = 'Sorry, you do not have permission to accesss this page. ';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  } 
  else 
  { 
  	try 
  	{
  		$email = $_SESSION['email'];
      $s = get_member($email); 		
  	}
  	catch (PDOException $e) 
  	{
  		$error = 'Error fetching the name of the signed in member. ' . $e->getMessage();
  		include $path . '_includes/error.html.php';
  		exit();
  	}

  	$name = '';
		foreach ($s as $row) 
		{
			$user[] = array(
			'id' => $row['id'], 
			'name' => $row['name'], 
			'email' => $row['email']);
		}
  	include 'seminars.html.php'; 
  }
	
?>
