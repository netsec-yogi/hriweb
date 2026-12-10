<?php 
	$path = getcwd() . '/../../'; 
	include_once '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';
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
  if (!userHasRole('Account Administrator') AND !userHasRole('Telephone Directory Editor'))
  {
    $error = 'Sorry, you do not have permission to accesss this page. ';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  } 
  
  $email = $_SESSION['email'];
  	try 
  	{
  		
      		$s = get_member($email); 	
      /*$sql = "SELECT people.id, CONCAT_WS(' ', first_name, middle_name, 
last_name) AS name, users.email
                FROM people
                LEFT JOIN users ON people.id = users.people_id 
                WHERE users.email = :email";
    $s = $pdo->prepare($sql);
    $s->bindValue(':email', $email);
    $s->execute();*/
        	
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
  	include 'tele-directory.html.php'; 
  
